<?php

namespace Tests\Feature;

use App\Models\Layanan;
use App\Models\LogAudit;
use App\Models\Pengaduan;
use App\Models\Permohonan;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TransparansiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_public_page_shows_intact_chain_and_aggregate_complaints_without_private_content(): void
    {
        LogAudit::catat('akun.daftar', 'Akun warga baru terdaftar');
        LogAudit::catat('akun.masuk', 'Login berhasil');

        $this->post(route('pengaduan.store'), [
            'kategori' => 'Pungutan liar',
            'instansi' => 'Kantor Rahasia Kecamatan Uji',
            'uraian' => 'Petugas meminta uang tambahan di luar tarif resmi saat pengurusan berkas.',
        ])->assertRedirect();

        $this->get(route('transparansi'))
            ->assertOk()
            ->assertSee('Rantai audit utuh')
            ->assertSee('Akun warga terdaftar')
            ->assertSee('Pungutan liar')
            ->assertDontSee('Kantor Rahasia Kecamatan Uji')
            ->assertDontSee('Petugas meminta uang tambahan');
    }

    public function test_tampered_audit_log_is_detected_publicly(): void
    {
        LogAudit::catat('akun.daftar', 'Akun warga baru terdaftar');
        LogAudit::catat('akun.masuk', 'Login berhasil');
        $pertama = LogAudit::orderBy('id')->first();
        DB::table('log_audits')->where('id', $pertama->id)->update(['keterangan' => 'Diubah diam-diam']);
        Cache::flush();

        $hasil = LogAudit::periksaRantai();
        $this->assertFalse($hasil['valid']);
        $this->assertSame($pertama->id, $hasil['putus_di']);

        $this->get(route('transparansi'))
            ->assertOk()
            ->assertSee('Rantai audit terputus')
            ->assertSee("catatan #{$pertama->id}");
    }

    public function test_complaint_summary_counts_follow_up_progress(): void
    {
        foreach (['diterima', 'ditelaah', 'selesai', 'selesai'] as $i => $status) {
            Pengaduan::create([
                'kode_lacak' => 'ADU-TEST000'.$i, 'kategori' => 'Suap / gratifikasi',
                'instansi' => 'Unit uji', 'uraian' => 'Uraian uji yang cukup panjang untuk validasi.', 'status' => $status,
            ]);
        }

        $rekap = Pengaduan::rekapPublik();

        $this->assertSame(4, $rekap['total']);
        $this->assertSame(75, $rekap['ditindaklanjuti']);
        $this->assertSame(50, $rekap['selesai']);
        $this->assertSame(4, $rekap['kategori']['Suap / gratifikasi']);
        $this->assertSame(0, $rekap['kategori']['Pungutan liar']);
    }

    public function test_homepage_presents_sdg_16_commitment(): void
    {
        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('SDG 16')
            ->assertSee('Target 16.5')
            ->assertSee('Target 16.6')
            ->assertSee('Target 16.10')
            ->assertSee('Jejak audit utuh')
            ->assertSee(route('transparansi'));
    }

    public function test_homepage_shows_latest_audit_blocks_without_private_details(): void
    {
        LogAudit::catat('akun.daftar', 'Keterangan rahasia pertama');
        foreach (range(1, 4) as $i) {
            LogAudit::catat('akun.masuk', "Keterangan rahasia {$i}");
        }
        $terbaru = LogAudit::latest('id')->first();
        $tertua = LogAudit::oldest('id')->first();

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Jejak audit berantai hash')
            ->assertSee("#{$terbaru->id}")
            ->assertSee(substr($terbaru->hash, 0, 10))
            ->assertDontSee(substr($tertua->hash, 0, 10))
            ->assertDontSee('Keterangan rahasia');
    }

    public function test_application_with_audit_trail_cannot_be_deleted_so_chain_stays_intact(): void
    {
        $layanan = Layanan::create(['nama' => 'Kartu Keluarga', 'sla_hari' => 7]);
        $warga = User::create([
            'name' => 'Warga Uji', 'email' => 'warga.audit@example.test', 'password' => 'SandiAman#2026',
            'role' => 'warga', 'nik' => '3201010101010077', 'nik_hash' => User::hashNik('3201010101010077'),
        ]);
        $permohonan = Permohonan::create([
            'kode_lacak' => 'PRM-AUDIT001', 'user_id' => $warga->id, 'layanan_id' => $layanan->id,
            'perihal' => 'Uji', 'uraian' => 'Uraian permohonan uji audit.', 'tenggat' => now()->addDays(7),
        ]);
        LogAudit::catat('permohonan.dibuat', 'Permohonan PRM-AUDIT001 diajukan', $permohonan->id);

        try {
            $permohonan->delete();
            $this->fail('Permohonan dengan jejak audit seharusnya tidak dapat dihapus.');
        } catch (QueryException) {
            $this->assertDatabaseHas('permohonans', ['id' => $permohonan->id]);
        }

        $this->assertTrue(LogAudit::rantaiValid());
    }
}
