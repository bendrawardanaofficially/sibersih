<?php

namespace Tests\Feature;

use App\Models\Layanan;
use App\Models\LogAudit;
use App\Models\Pengaduan;
use App\Models\Permohonan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class SiBersihFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        Layanan::create(['nama' => 'Kartu Keluarga', 'sla_hari' => 7]);
        Layanan::create(['nama' => 'KTP Elektronik', 'sla_hari' => 14]);
    }

    public function test_homepage_distinguishes_zero_from_uncomputable_and_updates_from_live_data(): void
    {
        $layananKK = Layanan::where('nama', 'Kartu Keluarga')->firstOrFail();

        // 0 permohonan total -> counts are 0, averages/percentages are uncomputable
        $res0 = $this->get('/');
        $res0->assertOk()
            ->assertSee('Lacak permohonan layanan')
            ->assertSee('Lacak pengaduan anonim')
            ->assertSee('PRM-AB12CD34')
            ->assertSee('ADU-AB12CD34')
            ->assertSee('Belum dapat dihitung');

        // Create 1 active (uncompleted) permohonan on KK -> KK shows 0%, KTP shows Belum dapat dihitung
        $warga = User::create([
            'name' => 'Warga Uji',
            'email' => 'warga.uji@example.test',
            'password' => 'SandiAman#2026',
            'role' => 'warga',
            'nik' => '3201010101010099',
            'nik_hash' => User::hashNik('3201010101010099'),
        ]);

        $this->actingAs($warga)->post(route('permohonan.store'), [
            'layanan_id' => $layananKK->id,
            'perihal' => 'Pembaruan data kartu keluarga uji',
            'uraian' => 'Permohonan pembaruan data anggota keluarga untuk keperluan administrasi.',
        ])->assertRedirect();

        $res1 = $this->get('/');
        $res1->assertOk()
            ->assertSee('0 dari 1')
            ->assertSee('0%')
            ->assertSee('Belum dapat dihitung (belum ada yang selesai)');

        // Complete the permohonan on time -> average & on-time % become computable (100%)
        $petugas = User::create([
            'name' => 'Petugas Uji',
            'email' => 'petugas.uji@example.test',
            'password' => 'SandiAman#2026',
            'role' => 'petugas',
            'nik' => '3201010101010098',
            'nik_hash' => User::hashNik('3201010101010098'),
        ]);

        $permohonan = Permohonan::firstOrFail();
        $this->actingAs($petugas)->post(route('permohonan.status', $permohonan), [
            'status' => 'selesai',
            'catatan' => 'Berkas selesai tepat waktu.',
        ])->assertRedirect();

        $res2 = $this->get('/');
        $res2->assertOk()
            ->assertSee('1 dari 1')
            ->assertSee('100%')
            ->assertDontSee('Belum dapat dihitung (belum ada yang selesai)');

        $this->assertTrue(LogAudit::rantaiValid());
    }

    public function test_guest_application_redirects_with_guidance_and_returns_to_form_after_registration(): void
    {
        $this->get(route('permohonan.create'))
            ->assertRedirect(route('login'));

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Perlu akun untuk mengajukan permohonan');

        $this->get(route('daftar'))
            ->assertOk()
            ->assertSee('Lanjut ke formulir setelah daftar');

        $this->post('/daftar', [
            'name' => 'Budi Santoso',
            'email' => 'budi.uji@example.test',
            'nik' => '3273010101010001',
            'password' => 'Rahasia#2026A',
            'password_confirmation' => 'Rahasia#2026A',
        ])->assertRedirect(route('permohonan.create'));
    }

    public function test_prm_tracking_preserves_input_on_error_not_found_and_cross_prefix(): void
    {
        // Direct visit without query
        $this->get(route('lacak'))
            ->assertOk()
            ->assertSee('Lacak status permohonan')
            ->assertSee('PRM-AB12CD34')
            ->assertDontSee('The kode field is required');

        // Malformed format preserves input
        $this->get(route('lacak', ['kode' => 'prm-123']))
            ->assertStatus(422)
            ->assertSee('Format kode permohonan harus PRM-')
            ->assertSee('value="PRM-123"', false);

        // Not found preserves input
        $this->get(route('lacak', ['kode' => 'PRM-ABCD1234']))
            ->assertOk()
            ->assertSee('Kode permohonan tidak ditemukan')
            ->assertSee('value="PRM-ABCD1234"', false);

        // ADU code entered in PRM lookup gives one-click link to pengaduan tracker
        $this->get(route('lacak', ['kode' => 'ADU-AB12CD34']))
            ->assertStatus(422)
            ->assertSee('kode pengaduan anonim (ADU)')
            ->assertSee(route('pengaduan.lacak', ['kode' => 'ADU-AB12CD34']), false);
    }

    public function test_anonymous_complaint_submission_and_adu_tracking_flows(): void
    {
        // Guest submits anonymous complaint
        $res = $this->post(route('pengaduan.store'), [
            'kategori' => Pengaduan::KATEGORI[0],
            'instansi' => 'Loket Pelayanan Uji',
            'uraian' => 'Terjadi permintaan biaya tidak resmi saat pengurusan dokumen pada pagi hari.',
        ]);
        $res->assertRedirect(route('pengaduan.create'));
        $kode = session('kode');
        $this->assertMatchesRegularExpression('/^ADU-[A-Z0-9]{8}$/', (string) $kode);

        // Track valid ADU code
        $this->get(route('pengaduan.lacak', ['kode' => $kode]))
            ->assertOk()
            ->assertSee($kode)
            ->assertSee('Diterima');

        // Direct visit without query
        $this->get(route('pengaduan.lacak'))
            ->assertOk()
            ->assertSee('Lacak status pengaduan anonim')
            ->assertDontSee('The kode field is required');

        // Invalid format preserves input
        $this->get(route('pengaduan.lacak', ['kode' => 'adu-99']))
            ->assertStatus(422)
            ->assertSee('Format kode pengaduan harus ADU-')
            ->assertSee('value="ADU-99"', false);

        // Not found preserves input
        $this->get(route('pengaduan.lacak', ['kode' => 'ADU-ZZZZ9999']))
            ->assertOk()
            ->assertSee('Kode pengaduan tidak ditemukan')
            ->assertSee('value="ADU-ZZZZ9999"', false);

        // PRM code entered in ADU lookup offers direct link to PRM tracker
        $this->get(route('pengaduan.lacak', ['kode' => 'PRM-AB12CD34']))
            ->assertStatus(422)
            ->assertSee('kode permohonan layanan (PRM)')
            ->assertSee(route('lacak', ['kode' => 'PRM-AB12CD34']), false);
    }

    public function test_authorization_and_admin_controls_are_preserved(): void
    {
        $layanan = Layanan::firstOrFail();
        $warga1 = User::create([
            'name' => 'Warga Satu',
            'email' => 'w1@example.test',
            'password' => 'SandiAman#2026',
            'role' => 'warga',
            'nik' => '3201010101010011',
            'nik_hash' => User::hashNik('3201010101010011'),
        ]);
        $warga2 = User::create([
            'name' => 'Warga Dua',
            'email' => 'w2@example.test',
            'password' => 'SandiAman#2026',
            'role' => 'warga',
            'nik' => '3201010101010012',
            'nik_hash' => User::hashNik('3201010101010012'),
        ]);
        $admin = User::create([
            'name' => 'Admin Uji',
            'email' => 'admin.uji@example.test',
            'password' => 'SandiAman#2026',
            'role' => 'admin',
            'nik' => '3201010101010013',
            'nik_hash' => User::hashNik('3201010101010013'),
        ]);

        $permohonan = Permohonan::create([
            'kode_lacak' => 'PRM-TEST1234',
            'user_id' => $warga1->id,
            'layanan_id' => $layanan->id,
            'perihal' => 'Uji akses',
            'uraian' => 'Uraian panjang lebih dari dua puluh karakter untuk uji.',
            'tenggat' => now()->addDays(7),
        ]);

        $this->actingAs($warga2)->get(route('permohonan.show', $permohonan))->assertForbidden();
        $this->actingAs($warga1)->get(route('admin.audit'))->assertForbidden();
        $this->actingAs($warga1)->get(route('admin.pengaduan'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.audit'))->assertOk()->assertSee('Integritas rantai hash terverifikasi');
    }

    public function test_pengaduan_status_is_forward_only_and_locked_when_selesai(): void
    {
        $admin = User::create([
            'name' => 'Admin Uji', 'email' => 'admin.status@example.test', 'password' => 'SandiAman#2026',
            'role' => 'admin', 'nik' => '3201010101010021', 'nik_hash' => User::hashNik('3201010101010021'),
        ]);
        $a = Pengaduan::create([
            'kode_lacak' => 'ADU-STATUS01', 'kategori' => Pengaduan::KATEGORI[0],
            'instansi' => 'Loket Uji', 'uraian' => 'Uraian pengaduan uji yang cukup panjang untuk validasi.',
        ]);
        $kirim = fn (array $d) => $this->actingAs($admin)->post(route('admin.pengaduan.tanggapi', $a), $d);

        $kirim(['status' => 'ditelaah'])->assertSessionHasNoErrors();
        $this->assertSame('ditelaah', $a->fresh()->status);

        // Mundur ke tahap sebelumnya ditolak
        $kirim(['status' => 'diterima'])->assertSessionHasErrors('status');
        $this->assertSame('ditelaah', $a->fresh()->status);

        // Status sama tetap boleh (memperbarui tanggapan), begitu pula maju
        $kirim(['status' => 'ditelaah', 'tanggapan' => 'Sedang ditelaah.'])->assertSessionHasNoErrors();
        $kirim(['status' => 'ditindaklanjuti'])->assertSessionHasNoErrors();
        $this->assertSame('ditindaklanjuti', $a->fresh()->status);
        $kirim(['status' => 'ditelaah'])->assertSessionHasErrors('status');
        $kirim(['status' => 'diterima'])->assertSessionHasErrors('status');
        $this->assertSame('ditindaklanjuti', $a->fresh()->status);

        // Selesai = terkunci
        $kirim(['status' => 'selesai', 'tanggapan' => 'Tuntas.'])->assertSessionHasNoErrors();
        $this->assertSame('selesai', $a->fresh()->status);
        foreach (['diterima', 'ditelaah', 'ditindaklanjuti', 'selesai'] as $s) {
            $kirim(['status' => $s, 'tanggapan' => 'Ubah paksa'])->assertSessionHasErrors('status');
        }
        $this->assertSame('selesai', $a->fresh()->status);
        $this->assertSame('Tuntas.', $a->fresh()->tanggapan);
        $this->actingAs($admin)->get(route('admin.pengaduan'))->assertOk()->assertSee('tidak dapat diubah lagi');
    }

    public function test_permohonan_status_is_forward_only_and_locked_when_final(): void
    {
        $warga = User::create([
            'name' => 'Warga Uji', 'email' => 'warga.status@example.test', 'password' => 'SandiAman#2026',
            'role' => 'warga', 'nik' => '3201010101010031', 'nik_hash' => User::hashNik('3201010101010031'),
        ]);
        $petugas = User::create([
            'name' => 'Petugas Uji', 'email' => 'petugas.status@example.test', 'password' => 'SandiAman#2026',
            'role' => 'petugas', 'nik' => '3201010101010032', 'nik_hash' => User::hashNik('3201010101010032'),
        ]);
        $buat = fn (string $kode) => Permohonan::create([
            'kode_lacak' => $kode, 'user_id' => $warga->id, 'layanan_id' => Layanan::firstOrFail()->id,
            'perihal' => 'Uji status', 'uraian' => 'Uraian permohonan uji yang cukup panjang.', 'tenggat' => now()->addDays(7),
        ]);

        $p = $buat('PRM-STATUS01');
        $kirim = fn (Permohonan $x, array $d) => $this->actingAs($petugas)->post(route('permohonan.status', $x), $d);

        $kirim($p, ['status' => 'diverifikasi'])->assertSessionHasNoErrors();
        $kirim($p, ['status' => 'diajukan'])->assertSessionHasErrors('status');
        $this->assertSame('diverifikasi', $p->fresh()->status);

        $kirim($p, ['status' => 'diproses'])->assertSessionHasNoErrors();
        $kirim($p, ['status' => 'diverifikasi'])->assertSessionHasErrors('status');
        $kirim($p, ['status' => 'diajukan'])->assertSessionHasErrors('status');
        $this->assertSame('diproses', $p->fresh()->status);

        // Selesai = terkunci, tidak bisa mundur maupun dialihkan ke ditolak
        $kirim($p, ['status' => 'selesai'])->assertSessionHasNoErrors();
        foreach (['diajukan', 'diverifikasi', 'diproses', 'ditolak', 'selesai'] as $s) {
            $kirim($p, ['status' => $s, 'catatan' => 'Ubah paksa'])->assertSessionHasErrors('status');
        }
        $this->assertSame('selesai', $p->fresh()->status);
        $this->actingAs($petugas)->get(route('permohonan.show', $p))->assertOk()->assertSee('tidak dapat diubah lagi');

        // Ditolak juga status akhir
        $q = $buat('PRM-STATUS02');
        $kirim($q, ['status' => 'ditolak', 'catatan' => 'Berkas tidak lengkap.'])->assertSessionHasNoErrors();
        foreach (['diajukan', 'diverifikasi', 'diproses', 'selesai'] as $s) {
            $kirim($q, ['status' => $s])->assertSessionHasErrors('status');
        }
        $this->assertSame('ditolak', $q->fresh()->status);
        $this->assertTrue(LogAudit::rantaiValid());
    }

    public function test_register_errors_show_one_indonesian_message_per_field(): void
    {
        $this->from(route('daftar'))->followingRedirects()->post('/daftar', [
            'name' => 'Uji',
            'email' => 'salah',
            'nik' => '123',
            'password' => 'pendek',
            'password_confirmation' => 'pendek',
        ])
            ->assertOk()
            ->assertSeeText('Format email tidak valid.')
            ->assertSeeText('NIK harus 16 digit angka.')
            ->assertDontSeeText('Format NIK tidak valid.')
            ->assertSeeText('Kata sandi min. 10 karakter dengan huruf besar, huruf kecil, angka, dan simbol.')
            ->assertDontSee('The password field');
    }
}
