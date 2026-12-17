<?php

namespace Database\Seeders;

use App\Models\Layanan;
use App\Models\LogAudit;
use App\Models\Pengaduan;
use App\Models\Permohonan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

/**
 * Data contoh untuk demo: warga fiktif, permohonan di berbagai tahap, dan pengaduan anonim.
 *
 * Semua aktivitas dicatat lewat LogAudit::catat() dengan waktu yang dimundurkan bertahap,
 * sehingga rantai hash tetap sah dan linimasa terlihat realistis. Jalankan sekali dengan:
 * php artisan db:seed --class=ContohDataSeeder
 */
class ContohDataSeeder extends Seeder
{
    private const KATA_SANDI_CONTOH = 'ContohWarga#2026';

    /** @var list<array{waktu: Carbon, urut: int, aksi: \Closure}> */
    private array $antrean = [];

    private Carbon $sekarang;

    public function run(): void
    {
        if (Permohonan::where('kode_lacak', 'PRM-CONTOH01')->exists()) {
            $this->command?->warn('Data contoh sudah ada, tidak ditambahkan lagi.');

            return;
        }

        $this->call(DatabaseSeeder::class);

        $petugas = User::where('role', 'petugas')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();
        $layanan = Layanan::pluck('id', 'nama');
        $this->sekarang = now();
        $mulai = $this->sekarang->copy()->subDays(21)->setTime(8, 15);

        try {
            $warga = $this->daftarkanWarga($mulai);

            foreach ($this->skenarioPermohonan() as $i => $skenario) {
                $this->jadwalkanPermohonan($i + 1, $skenario, $warga, $layanan, $petugas, $mulai);
            }

            foreach ($this->skenarioPengaduan() as $i => $skenario) {
                $this->jadwalkanPengaduan($i + 1, $skenario, $admin, $mulai);
            }

            $this->jalankanAntrean();
        } finally {
            Carbon::setTestNow();
            Auth::forgetUser();
        }

        foreach (['stat.publik', 'stat.integritas', 'stat.pengaduan'] as $kunci) {
            Cache::forget($kunci);
        }

        $this->command?->info('Data contoh dibuat. Rantai audit: '.(LogAudit::rantaiValid() ? 'utuh' : 'TERPUTUS'));
    }

    /**
     * @return array<string, User>
     */
    private function daftarkanWarga(Carbon $mulai): array
    {
        $daftar = [
            'rahma' => ['Siti Rahmawati', 'siti.rahma@contoh.test', '3201014505900001', 0],
            'budi' => ['Budi Santoso', 'budi.santoso@contoh.test', '3201011203850002', 1],
            'agus' => ['Agus Pratama', 'agus.pratama@contoh.test', '3201010907920003', 2],
            'dewi' => ['Dewi Lestari', 'dewi.lestari@contoh.test', '3201015811950004', 4],
            'hasan' => ['H. Hasan Basri', 'hasan.basri@contoh.test', '3201010102550005', 6],
        ];

        $warga = [];
        foreach ($daftar as $kunci => [$nama, $email, $nik, $hari]) {
            $user = new User([
                'name' => $nama, 'email' => $email, 'password' => self::KATA_SANDI_CONTOH,
                'role' => 'warga', 'nik' => $nik, 'nik_hash' => User::hashNik($nik),
            ]);
            $this->jadwalkan($mulai->copy()->addDays($hari)->addMinutes(40 * count($warga)), function () use ($user): void {
                $user->save();
                Auth::setUser($user);
                LogAudit::catat('akun.daftar', 'Akun warga baru terdaftar');
            });
            $warga[$kunci] = $user;
        }

        return $warga;
    }

    /**
     * Setiap skenario: pemohon, layanan, hari pengajuan (sejak mulai), perihal, uraian,
     * lalu daftar [jeda hari, status baru, catatan].
     *
     * @return list<array{warga: string, layanan: string, hari: int, perihal: string, uraian: string, langkah: list<array{0: float, 1: string, 2?: string}>}>
     */
    private function skenarioPermohonan(): array
    {
        return [
            ['warga' => 'rahma', 'layanan' => 'Kartu Keluarga', 'hari' => 1, 'perihal' => 'Penambahan anggota keluarga (kelahiran anak kedua)',
                'uraian' => 'Mohon penambahan anak kedua ke dalam Kartu Keluarga. Akta kelahiran sudah terbit dari rumah sakit.',
                'langkah' => [[0.2, 'diverifikasi'], [1.1, 'diproses'], [2.3, 'selesai', 'KK baru dapat diambil di loket 2.']]],
            ['warga' => 'budi', 'layanan' => 'Izin Usaha Mikro (NIB)', 'hari' => 2, 'perihal' => 'Pendaftaran NIB warung makan',
                'uraian' => 'Saya membuka warung makan rumahan dan membutuhkan Nomor Induk Berusaha untuk mendaftar program UMKM.',
                'langkah' => [[0.1, 'diverifikasi'], [0.9, 'diproses'], [1.8, 'selesai', 'NIB terbit, salinan dikirim ke email pemohon.']]],
            ['warga' => 'agus', 'layanan' => 'Surat Keterangan Domisili', 'hari' => 3, 'perihal' => 'Surat domisili untuk melamar kerja',
                'uraian' => 'Membutuhkan surat keterangan domisili sebagai syarat lamaran kerja di pabrik dekat rumah.',
                'langkah' => [[0.1, 'diverifikasi'], [0.4, 'diproses'], [0.9, 'selesai']]],
            ['warga' => 'dewi', 'layanan' => 'Akta Kelahiran', 'hari' => 5, 'perihal' => 'Akta kelahiran anak pertama',
                'uraian' => 'Pengurusan akta kelahiran anak pertama yang lahir di puskesmas kecamatan bulan lalu.',
                'langkah' => [[0.3, 'diverifikasi'], [2.0, 'diproses'], [6.5, 'selesai', 'Akta kelahiran sudah ditandatangani pejabat.']]],
            ['warga' => 'hasan', 'layanan' => 'KTP Elektronik', 'hari' => 7, 'perihal' => 'Penggantian KTP-el rusak',
                'uraian' => 'KTP elektronik saya retak dan chip tidak terbaca saat di bank. Mohon dicetak ulang.',
                'langkah' => [[0.2, 'diverifikasi'], [1.5, 'diproses']]],
            ['warga' => 'rahma', 'layanan' => 'Akta Kelahiran', 'hari' => 9, 'perihal' => 'Perbaikan nama ibu pada akta',
                'uraian' => 'Terdapat salah ketik pada nama ibu di akta kelahiran anak. Mohon perbaikan sesuai KTP ibu.',
                'langkah' => [[0.5, 'ditolak', 'Lampirkan salinan buku nikah agar perbaikan bisa diproses.']]],
            ['warga' => 'budi', 'layanan' => 'Kartu Keluarga', 'hari' => 12, 'perihal' => 'Pindah alamat dalam satu kecamatan',
                'uraian' => 'Keluarga kami pindah rumah ke RT sebelah. Mohon pembaruan alamat pada Kartu Keluarga.',
                'langkah' => [[0.3, 'diverifikasi'], [1.0, 'diproses']]],
            ['warga' => 'agus', 'layanan' => 'Izin Usaha Mikro (NIB)', 'hari' => 14, 'perihal' => 'NIB usaha servis elektronik',
                'uraian' => 'Usaha servis elektronik di garasi rumah, perlu NIB untuk kerja sama dengan toko suku cadang.',
                'langkah' => [[0.6, 'diverifikasi']]],
            ['warga' => 'dewi', 'layanan' => 'Surat Keterangan Domisili', 'hari' => 19, 'perihal' => 'Domisili untuk pendaftaran sekolah anak',
                'uraian' => 'Surat domisili dibutuhkan untuk pendaftaran sekolah dasar jalur zonasi.',
                'langkah' => []],
        ];
    }

    /**
     * @param  array{warga: string, layanan: string, hari: int, perihal: string, uraian: string, langkah: list<array{0: float, 1: string, 2?: string}>}  $s
     * @param  array<string, User>  $warga
     * @param  Collection<string, int>  $layanan
     */
    private function jadwalkanPermohonan(int $nomor, array $s, array $warga, $layanan, User $petugas, Carbon $mulai): void
    {
        $waktu = $mulai->copy()->addDays($s['hari'])->addHours(1 + $nomor % 5);
        $pemohon = $warga[$s['warga']];
        $jenis = Layanan::findOrFail($layanan[$s['layanan']]);
        $permohonan = new Permohonan([
            'kode_lacak' => sprintf('PRM-CONTOH%02d', $nomor),
            'layanan_id' => $jenis->id,
            'perihal' => $s['perihal'],
            'uraian' => $s['uraian'],
        ]);

        $this->jadwalkan($waktu, function () use ($pemohon, $permohonan, $jenis): void {
            Auth::setUser($pemohon);
            LogAudit::catat('akun.masuk', 'Login berhasil');
            $permohonan->fill(['user_id' => $pemohon->id, 'tenggat' => now()->addDays($jenis->sla_hari)])->save();
            LogAudit::catat('permohonan.dibuat', "Permohonan {$permohonan->kode_lacak} diajukan (target {$jenis->sla_hari} hari)", $permohonan->id);
        });

        foreach ($s['langkah'] as $langkah) {
            $waktu = $waktu->copy()->addMinutes((int) round($langkah[0] * 24 * 60));
            $this->jadwalkan($waktu, function () use ($petugas, $permohonan, $langkah): void {
                Auth::setUser($petugas);
                $lama = $permohonan->status ?? Permohonan::STATUS_AWAL;
                $permohonan->update(['status' => $langkah[1]]);
                $catatan = $langkah[2] ?? null;
                LogAudit::catat('permohonan.status', "Status {$lama} → {$langkah[1]}".($catatan ? ". Catatan: {$catatan}" : ''), $permohonan->id);
            });
        }
    }

    /**
     * @return list<array{kategori: string, instansi: string, uraian: string, hari: int, langkah: list<array{0: float, 1: string, 2?: string}>}>
     */
    private function skenarioPengaduan(): array
    {
        return [
            ['kategori' => 'Pungutan liar', 'instansi' => 'Loket pelayanan KTP kecamatan', 'hari' => 4,
                'uraian' => 'Saat mengambil KTP, petugas meminta uang Rp50.000 sebagai "biaya cetak", padahal layanan ini gratis.',
                'langkah' => [[0.5, 'ditelaah'], [3.0, 'ditindaklanjuti', 'Petugas terkait sudah dipanggil dan diberi pembinaan.'], [6.0, 'selesai', 'Sanksi administratif dijatuhkan. Terima kasih atas laporannya.']]],
            ['kategori' => 'Pelayanan lambat disengaja', 'instansi' => 'Bagian perizinan usaha', 'hari' => 8,
                'uraian' => 'Berkas izin usaha saya ditahan lebih dari sebulan tanpa alasan dan disarankan memakai jasa calo.',
                'langkah' => [[1.0, 'ditelaah'], [4.0, 'ditindaklanjuti', 'Inspektorat sedang memeriksa antrean berkas perizinan.']]],
            ['kategori' => 'Suap / gratifikasi', 'instansi' => 'Kantor kelurahan', 'hari' => 13,
                'uraian' => 'Ada oknum yang menawarkan surat keterangan bisa selesai hari itu juga jika membayar di luar tarif resmi.',
                'langkah' => [[0.8, 'ditelaah']]],
            ['kategori' => 'Penyalahgunaan wewenang', 'instansi' => 'Pos pelayanan terpadu', 'hari' => 18,
                'uraian' => 'Kendaraan dinas pos pelayanan dipakai untuk keperluan pribadi pada akhir pekan.',
                'langkah' => []],
        ];
    }

    /**
     * @param  array{kategori: string, instansi: string, uraian: string, hari: int, langkah: list<array{0: float, 1: string, 2?: string}>}  $s
     */
    private function jadwalkanPengaduan(int $nomor, array $s, User $admin, Carbon $mulai): void
    {
        $waktu = $mulai->copy()->addDays($s['hari'])->addHours(3 + $nomor);
        $pengaduan = new Pengaduan([
            'kode_lacak' => sprintf('ADU-CONTOH%02d', $nomor),
            'kategori' => $s['kategori'],
            'instansi' => $s['instansi'],
            'uraian' => $s['uraian'],
        ]);

        $this->jadwalkan($waktu, function () use ($pengaduan): void {
            Auth::forgetUser();
            $pengaduan->save();
        });

        foreach ($s['langkah'] as $langkah) {
            $waktu = $waktu->copy()->addMinutes((int) round($langkah[0] * 24 * 60));
            $this->jadwalkan($waktu, function () use ($admin, $pengaduan, $langkah): void {
                Auth::setUser($admin);
                $lama = $pengaduan->status ?? Pengaduan::STATUS_AWAL;
                $pengaduan->update(['status' => $langkah[1], 'tanggapan' => $langkah[2] ?? $pengaduan->tanggapan]);
                LogAudit::catat('pengaduan.ditanggapi', "Pengaduan {$pengaduan->kode_lacak}: {$lama} → {$langkah[1]}");
            });
        }
    }

    private function jadwalkan(Carbon $waktu, \Closure $aksi): void
    {
        $this->antrean[] = ['waktu' => $waktu->min($this->sekarang), 'urut' => count($this->antrean), 'aksi' => $aksi];
    }

    /**
     * Jalankan semua kejadian berurutan waktu, agar nomor blok audit naik seiring tanggalnya.
     */
    private function jalankanAntrean(): void
    {
        usort($this->antrean, fn (array $a, array $b): int => [$a['waktu'], $a['urut']] <=> [$b['waktu'], $b['urut']]);

        foreach ($this->antrean as $kejadian) {
            Carbon::setTestNow($kejadian['waktu']);
            ($kejadian['aksi'])();
        }
    }
}
