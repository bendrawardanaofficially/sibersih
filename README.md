# SiBersih

Aplikasi web layanan publik yang transparan, akuntabel, dan bebas pungli.

Warga bisa mengajukan permohonan layanan administrasi dan memantau prosesnya dengan kode lacak. Warga juga bisa melaporkan dugaan korupsi secara anonim, dan siapa pun bisa memeriksa bahwa catatan proses layanan tidak diubah diam-diam.

> Karya untuk **Techcomfest 2027, Lomba Web Application**
> Sub-Tema 1: *Smart Governance & Public Service*, mendukung **SDG 16** (Perdamaian, Keadilan, dan Kelembagaan yang Tangguh), target 16.5, 16.6, dan 16.10.

🌐 **Demo:** https://wardanalecturer.biz.id/sibersih

---

## Masalah yang dijawab

| Masalah di lapangan | Jawaban SiBersih |
|---|---|
| Warga tidak tahu sampai mana berkasnya diproses, sehingga muncul celah "uang pelicin" | Setiap permohonan punya **kode lacak** (`PRM-XXXXXXXX`) dan **tenggat SLA**. Status dan linimasanya bisa dicek publik tanpa login. |
| Catatan proses bisa diubah atau dihapus oleh oknum | **Jejak audit berantai-hash (SHA-256).** Setiap catatan mengunci catatan sebelumnya, sehingga perubahan satu baris saja memutus rantai dan langsung terlihat di halaman Transparansi. |
| Pelapor korupsi takut identitasnya terbongkar | **Pengaduan anonim**: tanpa akun, tanpa `user_id`, tanpa IP. Pelapor memantau tindak lanjut dengan kode `ADU-XXXXXXXX`. |
| Kinerja layanan tidak terukur | **Pusat Transparansi** menampilkan rekap jumlah permohonan, keterlambatan dari SLA, ketepatan waktu, dan tindak lanjut pengaduan. Isinya hanya angka agregat, tanpa data pribadi. |

## Fitur

**Untuk warga**
- Daftar dan masuk dengan NIK. NIK disimpan terenkripsi, dan keunikannya dicek lewat HMAC tanpa membuka NIK.
- Mengajukan permohonan layanan (KTP-el, KK, Akta Kelahiran, NIB, Surat Domisili) dengan lampiran PDF/JPG/PNG.
- Mengunggah berkas pelengkap saat petugas meminta kekurangan dokumen.
- Melacak permohonan (`/lacak`) dan pengaduan (`/pengaduan/lacak`) dengan kode.

**Untuk petugas dan admin**
- Status permohonan berjalan satu arah: `diajukan → diverifikasi → diproses → selesai/ditolak`, dengan tahap `perlu dilengkapi` sebelum verifikasi. Tahap yang sudah lewat tidak bisa dipilih lagi, dan status akhir mengunci permohonan.
- Alasan wajib diisi saat permohonan ditolak atau diminta dilengkapi.
- Admin menelaah dan menanggapi pengaduan anonim. Statusnya juga satu arah, dan penguncian baris mencegah dua admin bertabrakan.
- Halaman audit memeriksa ulang seluruh rantai hash dari blok pertama.

**Keamanan**
- Uraian permohonan dan pengaduan dienkripsi di database.
- URL memakai kode lacak, bukan ID berurutan, untuk mencegah enumerasi.
- Lampiran disimpan di luar folder publik dan hanya bisa diunduh pemiliknya atau petugas. Setiap akses lampiran ikut tercatat di audit.
- Header keamanan: CSP ketat, `X-Frame-Options`, `nosniff`, `Referrer-Policy`, `Permissions-Policy`, dan HSTS di HTTPS.
- Rate limiting untuk login, pendaftaran, pengaduan, dan pelacakan.
- Relasi audit dikunci: permohonan yang sudah punya jejak audit tidak bisa dihapus.

## Teknologi

- **Laravel 13** (PHP ≥ 8.3), MySQL/MariaDB, atau SQLite untuk pengujian
- Blade, CSS/JS murni di `public/assets`, Vite + Tailwind CSS 4
- PHPUnit (6 berkas feature test)

## Menjalankan secara lokal

Prasyarat: PHP 8.3 atau lebih baru, Composer, Node.js, dan MySQL.

```bash
git clone https://github.com/bendrawardanaofficially/sibersih.git
cd sibersih

composer install
cp .env.example .env
php artisan key:generate
```

Atur koneksi database di `.env`:

```dotenv
DB_CONNECTION=mysql
DB_DATABASE=sibersih
DB_USERNAME=root
DB_PASSWORD=
```

Lalu siapkan database dan aset frontend:

```bash
php artisan migrate --seed                          # tabel + layanan + akun admin/petugas
php artisan db:seed --class=ContohDataSeeder        # opsional: data demo
npm install && npm run build
php artisan serve
```

Buka http://localhost:8000.

### Alternatif: impor dump SQL data demo

Tanpa menjalankan migrasi dan seeder, database bisa diisi langsung dari [`database/sibersih_demo.sql`](database/sibersih_demo.sql). Isinya 7 akun, 9 permohonan, 4 pengaduan, dan 47 catatan audit, semuanya fiktif.

```bash
mysql -u root -p -e "CREATE DATABASE sibersih CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
mysql -u root -p sibersih < database/sibersih_demo.sql
```

Data terenkripsi (NIK dan uraian) hanya terbaca bila `APP_KEY` di `.env` sama dengan **APP_KEY demo** yang tertulis di bagian atas file dump. Key itu khusus demo dan tidak boleh dipakai di server produksi. Akun warga demo (`*@contoh.test`) memakai kata sandi `ContohWarga#2026`.

### Akun bawaan (hanya untuk lokal)

`DatabaseSeeder` membuat dua akun dengan kata sandi `GantiSegera#2026`:

| Peran | Email |
|---|---|
| Admin | `admin@sibersih.test` |
| Petugas | `petugas@sibersih.test` |

> ⚠️ Kata sandi ini tercantum di kode sumber. **Wajib diganti** sebelum dipakai di server publik.

Warga mendaftar sendiri lewat halaman `/daftar`.

## Pengujian

```bash
php artisan test
```

Test menggunakan SQLite in-memory (lihat `phpunit.xml`), jadi tidak menyentuh database lokal. Cakupannya meliputi alur permohonan dan pengaduan, kelengkapan berkas, integritas rantai audit, halaman transparansi, header keamanan, dan seeder data contoh.

## Struktur singkat

```
app/
  Http/Controllers/   PublikController, PermohonanController, PengaduanController,
                      TransparansiController, AuthController
  Http/Middleware/    RoleMiddleware (warga/petugas/admin), SecurityHeaders
  Models/             Permohonan, Pengaduan, LogAudit (rantai hash), Layanan, User, BerkasTambahan
database/
  migrations/         skema layanan, permohonan, pengaduan, log audit
  seeders/            DatabaseSeeder (data inti), ContohDataSeeder (data demo)
resources/views/      halaman Blade
public/assets/        CSS, JS, font, dan gambar
```

## Halaman utama

| URL | Akses | Isi |
|---|---|---|
| `/` | Publik | Beranda dan statistik layanan |
| `/transparansi` | Publik | Integritas rantai audit dan rekap pengaduan |
| `/lacak` | Publik | Lacak permohonan (`PRM-…`) |
| `/pengaduan` | Publik | Kirim pengaduan anonim |
| `/pengaduan/lacak` | Publik | Lacak pengaduan (`ADU-…`) |
| `/permohonan` | Login | Daftar dan pengajuan permohonan |
| `/admin/pengaduan` | Admin | Telaah dan tanggapi pengaduan |
| `/admin/audit` | Admin | Jejak audit dan verifikasi rantai |

## Lisensi

Dirilis di bawah [Lisensi MIT](LICENSE).
