<?php

namespace Tests\Feature;

use App\Models\Layanan;
use App\Models\LogAudit;
use App\Models\Permohonan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KelengkapanBerkasTest extends TestCase
{
    use RefreshDatabase;

    private User $warga;
    private User $lain;
    private User $petugas;
    private Permohonan $p;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        Storage::fake('local');
        Layanan::create(['nama' => 'Kartu Keluarga', 'sla_hari' => 7]);

        $buat = fn (string $nama, string $email, string $role, string $nik) => User::create([
            'name' => $nama, 'email' => $email, 'password' => 'SandiAman#2026',
            'role' => $role, 'nik' => $nik, 'nik_hash' => User::hashNik($nik),
        ]);
        $this->warga = $buat('Warga Uji', 'warga.lengkap@example.test', 'warga', '3201010101010041');
        $this->lain = $buat('Warga Lain', 'lain.lengkap@example.test', 'warga', '3201010101010043');
        $this->petugas = $buat('Petugas Uji', 'petugas.lengkap@example.test', 'petugas', '3201010101010042');

        $this->p = Permohonan::create([
            'kode_lacak' => 'PRM-LENGKAP1', 'user_id' => $this->warga->id, 'layanan_id' => Layanan::firstOrFail()->id,
            'perihal' => 'Uji lengkapi', 'uraian' => 'Uraian permohonan uji yang cukup panjang.',
            'tenggat' => now()->addDays(7), 'lampiran' => 'lampiran/awal.pdf',
        ]);
        Storage::disk('local')->put('lampiran/awal.pdf', 'awal');
    }

    private function berkas(string $nama = 'ktp.pdf'): UploadedFile
    {
        return UploadedFile::fake()->create($nama, 100, 'application/pdf');
    }

    private function ubah(string $status, ?string $catatan = null)
    {
        return $this->actingAs($this->petugas)->post(route('permohonan.status', $this->p), array_filter(['status' => $status, 'catatan' => $catatan]));
    }

    public function test_petugas_meminta_kelengkapan_dan_pemohon_mengunggah_berkas_pelengkap(): void
    {
        // Belum diminta: pemohon tidak bisa mengunggah
        $this->actingAs($this->warga)->post(route('permohonan.lengkapi', $this->p), ['berkas' => [$this->berkas()]])
            ->assertSessionHasErrors('berkas');
        $this->assertSame(0, $this->p->berkasTambahan()->count());

        // Catatan wajib saat meminta dilengkapi
        $this->ubah('perlu_dilengkapi')->assertSessionHasErrors('catatan');
        $this->ubah('perlu_dilengkapi', 'Fotokopi KTP belum ada.')->assertSessionHasNoErrors();
        $this->assertSame('perlu_dilengkapi', $this->p->fresh()->status);

        // Selama menunggu berkas, petugas tidak bisa memverifikasi atau memproses
        $this->ubah('diverifikasi')->assertSessionHasErrors('status');
        $this->ubah('diproses')->assertSessionHasErrors('status');
        $this->assertSame('perlu_dilengkapi', $this->p->fresh()->status);

        // Halaman pemohon menampilkan catatan petugas dan form unggah
        $this->actingAs($this->warga)->get(route('permohonan.show', $this->p))
            ->assertOk()->assertSee('Fotokopi KTP belum ada.')->assertSee('Kirim berkas pelengkap')->assertSee('name="berkas[]"', false);
        // Pelacakan publik tetap tampil tanpa error
        $this->get(route('lacak', ['kode' => 'PRM-LENGKAP1']))->assertOk()->assertSee('Perlu dilengkapi');

        // Hanya pemilik yang boleh; berkas harus valid
        $this->actingAs($this->lain)->post(route('permohonan.lengkapi', $this->p), ['berkas' => [$this->berkas()]])->assertForbidden();
        $this->actingAs($this->petugas)->post(route('permohonan.lengkapi', $this->p), ['berkas' => [$this->berkas()]])->assertForbidden();
        $this->actingAs($this->warga)->post(route('permohonan.lengkapi', $this->p), [])->assertSessionHasErrors('berkas');
        $this->actingAs($this->warga)->post(route('permohonan.lengkapi', $this->p), ['berkas' => [UploadedFile::fake()->create('x.exe', 10)]])->assertSessionHasErrors('berkas.0');
        $this->actingAs($this->warga)->post(route('permohonan.lengkapi', $this->p), ['berkas' => [UploadedFile::fake()->create('besar.pdf', 3000, 'application/pdf')]])->assertSessionHasErrors('berkas.0');
        $enam = array_map(fn ($i) => $this->berkas("b{$i}.pdf"), range(1, 6));
        $this->actingAs($this->warga)->post(route('permohonan.lengkapi', $this->p), ['berkas' => $enam])->assertSessionHasErrors('berkas');
        $this->assertSame('perlu_dilengkapi', $this->p->fresh()->status);
        $this->assertSame(0, $this->p->berkasTambahan()->count());

        // Unggah dua berkas: status jadi dilengkapi, lampiran awal tetap utuh
        $this->actingAs($this->warga)->post(route('permohonan.lengkapi', $this->p), [
            'berkas' => [$this->berkas('ktp.pdf'), $this->berkas('kk-lama.pdf')], 'catatan' => 'Sudah saya lampirkan.',
        ])->assertSessionHasNoErrors()->assertSessionHas('ok');
        $p = $this->p->fresh();
        $this->assertSame('dilengkapi', $p->status);
        $this->assertSame('lampiran/awal.pdf', $p->lampiran);
        Storage::disk('local')->assertExists('lampiran/awal.pdf');
        $this->assertSame(2, $p->berkasTambahan()->count());
        foreach ($p->berkasTambahan as $b) Storage::disk('local')->assertExists($b->path);

        // Unggah kedua ditolak: status sudah bukan perlu_dilengkapi, dan tidak ada berkas yatim
        $jumlahFile = count(Storage::disk('local')->allFiles('lampiran'));
        $this->actingAs($this->warga)->post(route('permohonan.lengkapi', $this->p), ['berkas' => [$this->berkas()]])->assertSessionHasErrors('berkas');
        $this->assertCount($jumlahFile, Storage::disk('local')->allFiles('lampiran'));

        // Petugas melihat berkas pelengkap & bisa mengunduhnya; pihak lain tidak
        $bt = $p->berkasTambahan->first();
        $this->actingAs($this->petugas)->get(route('permohonan.show', $this->p))->assertOk()->assertSee('Berkas pelengkap: ktp.pdf')->assertSee('Sudah dilengkapi');
        $this->actingAs($this->petugas)->get(route('permohonan.berkas', [$this->p, $bt]))->assertOk()->assertDownload('ktp.pdf');
        $this->actingAs($this->warga)->get(route('permohonan.berkas', [$this->p, $bt]))->assertOk();
        $this->actingAs($this->lain)->get(route('permohonan.berkas', [$this->p, $bt]))->assertForbidden();

        // Berkas permohonan lain tidak bisa diakses lewat permohonan ini
        $q = Permohonan::create([
            'kode_lacak' => 'PRM-LENGKAP2', 'user_id' => $this->warga->id, 'layanan_id' => Layanan::firstOrFail()->id,
            'perihal' => 'Lain', 'uraian' => 'Uraian permohonan uji yang cukup panjang.', 'tenggat' => now()->addDays(7),
        ]);
        $this->actingAs($this->warga)->get(route('permohonan.berkas', [$q, $bt]))->assertNotFound();

        // Petugas melanjutkan; setelah diverifikasi tidak bisa meminta dilengkapi lagi (alur satu arah)
        $this->ubah('diverifikasi')->assertSessionHasNoErrors();
        $this->ubah('perlu_dilengkapi', 'x')->assertSessionHasErrors('status');
        $this->ubah('diajukan')->assertSessionHasErrors('status');
        $this->assertSame('diverifikasi', $this->p->fresh()->status);

        $this->assertTrue(LogAudit::rantaiValid());
        $this->assertTrue(LogAudit::where('aksi', 'permohonan.dilengkapi')->exists());
    }

    public function test_petugas_boleh_meminta_lagi_jika_berkas_masih_kurang_sebelum_diverifikasi(): void
    {
        $this->ubah('perlu_dilengkapi', 'KTP belum ada.')->assertSessionHasNoErrors();
        $this->actingAs($this->warga)->post(route('permohonan.lengkapi', $this->p), ['berkas' => [$this->berkas()]])->assertSessionHasNoErrors();
        $this->assertSame('dilengkapi', $this->p->fresh()->status);

        $this->ubah('perlu_dilengkapi', 'Foto KTP buram, unggah ulang.')->assertSessionHasNoErrors();
        $this->assertSame('perlu_dilengkapi', $this->p->fresh()->status);
        $this->actingAs($this->warga)->post(route('permohonan.lengkapi', $this->p), ['berkas' => [$this->berkas('ktp2.pdf')]])->assertSessionHasNoErrors();
        $this->assertSame(2, $this->p->berkasTambahan()->count());
        $this->assertSame('dilengkapi', $this->p->fresh()->status);
    }

    public function test_permohonan_yang_menunggu_berkas_bisa_ditolak_dan_terkunci(): void
    {
        $this->ubah('perlu_dilengkapi', 'Surat pengantar belum ada.')->assertSessionHasNoErrors();
        $this->ubah('ditolak', 'Berkas tidak dilengkapi.')->assertSessionHasNoErrors();
        $this->assertSame('ditolak', $this->p->fresh()->status);

        foreach (['diajukan', 'perlu_dilengkapi', 'dilengkapi', 'diverifikasi', 'diproses', 'selesai'] as $s) {
            $this->ubah($s, 'ubah paksa')->assertSessionHasErrors('status');
        }
        $this->actingAs($this->warga)->post(route('permohonan.lengkapi', $this->p), ['berkas' => [$this->berkas()]])->assertSessionHasErrors('berkas');
        $this->assertSame('ditolak', $this->p->fresh()->status);

        // Pemohon bisa mengajukan ulang dengan formulir terisi
        $this->actingAs($this->warga)->get(route('permohonan.show', $this->p))->assertOk()->assertSee('Ajukan ulang');
        $this->actingAs($this->warga)->get(route('permohonan.create', ['ulang' => 'PRM-LENGKAP1']))
            ->assertOk()->assertSee('Uji lengkapi')->assertSee('Uraian permohonan uji yang cukup panjang.');
        // Orang lain tidak bisa menyalin permohonan milik pemohon
        $this->actingAs($this->lain)->get(route('permohonan.create', ['ulang' => 'PRM-LENGKAP1']))->assertOk()->assertDontSee('Uji lengkapi');
    }

    public function test_halaman_daftar_dan_beranda_menampilkan_status_baru_tanpa_error(): void
    {
        $this->ubah('perlu_dilengkapi', 'KTP belum ada.')->assertSessionHasNoErrors();
        $this->actingAs($this->petugas)->get(route('permohonan.index'))->assertOk()->assertSee('Perlu dilengkapi');
        $this->actingAs($this->petugas)->get(route('permohonan.index', ['status' => 'perlu_dilengkapi']))->assertOk()->assertSee('PRM-LENGKAP1');
        $this->actingAs($this->warga)->get(route('permohonan.index'))->assertOk()->assertSee('Perlu dilengkapi');
        $this->get('/')->assertOk();
        $this->get('/transparansi')->assertOk();
    }
}