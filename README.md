# Sistem Absensi Karyawan Berbasis Geotagging

Aplikasi web untuk mengelola absensi karyawan, validasi lokasi kehadiran, pengajuan cuti, dan laporan administrasi karyawan. Proyek ini dibangun menggunakan Laravel 12 dengan antarmuka Blade, Tailwind CSS, dan Vite.

Repository ini menggunakan data demo sehingga aman digunakan untuk pembelajaran, pengembangan, dan portofolio tanpa menyertakan data perusahaan asli.

## Ringkasan

Sistem ini menyediakan dua peran utama, yaitu admin dan karyawan. Admin dapat mengelola data master, memantau absensi, mengatur area geotagging, memproses pengajuan cuti, dan mencetak laporan. Karyawan dapat melakukan absensi masuk/keluar berdasarkan lokasi, melihat riwayat kehadiran, serta mengajukan cuti.

## Fitur Utama

- Autentikasi pengguna dengan pembagian peran admin dan karyawan.
- Dashboard terpisah untuk admin dan karyawan.
- Manajemen divisi dan data karyawan.
- Absensi masuk dan keluar berbasis lokasi.
- Validasi geotagging menggunakan koordinat kantor dan radius yang dapat dikonfigurasi.
- Deteksi keterlambatan masuk dan pulang lebih awal.
- Riwayat absensi karyawan dengan filter periode.
- Laporan absensi harian, rentang tanggal, dan bulanan.
- Cetak laporan absensi ke PDF.
- Pengajuan cuti dengan jenis cuti, saldo cuti, validasi tanggal, dan dokumen pendukung.
- Persetujuan atau penolakan cuti oleh admin.
- Laporan cuti dan ekspor PDF.
- Audit log untuk aktivitas penting pada modul cuti.

## Teknologi

- PHP 8.2+
- Laravel 12
- Laravel Breeze
- Laravel Sanctum
- MySQL atau MariaDB
- Blade Template
- Tailwind CSS
- Alpine.js
- Vite
- DomPDF
- PHPUnit

## Persyaratan Sistem

Pastikan environment lokal sudah memiliki:

- PHP 8.2 atau lebih baru
- Composer
- Node.js dan npm
- MySQL atau MariaDB
- Ekstensi PHP yang umum dibutuhkan Laravel

## Instalasi

Clone repository:

```bash
git clone https://github.com/USERNAME/absensi-karyawan.git
cd absensi-karyawan
```

Install dependency PHP dan JavaScript:

```bash
composer install
npm install
```

Salin file environment:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=database_name
DB_USERNAME=root
DB_PASSWORD=
```

Konfigurasi data perusahaan dan lokasi kantor jika diperlukan:

```env
COMPANY_NAME="PT Contoh Teknologi Indonesia"
COMPANY_ADDRESS="Jl. Contoh No. 123, Pekanbaru"
COMPANY_EMAIL=admin@example.com
COMPANY_PHONE="0812-3456-7890"
OFFICE_LATITUDE=-0.5070677
OFFICE_LONGITUDE=101.4477793
MAX_ATTENDANCE_RADIUS_METERS=100
```

Jalankan migration dan seeder:

```bash
php artisan migrate --seed
```

Buat symbolic link untuk storage:

```bash
php artisan storage:link
```

Jalankan aplikasi:

```bash
php artisan serve
```

Pada terminal lain, jalankan Vite:

```bash
npm run dev
```

Aplikasi dapat diakses melalui:

```txt
http://127.0.0.1:8000
```

## Akun Demo

Seeder menyediakan akun demo berikut:

| Peran | Nama | Email | Password |
| --- | --- | --- | --- |
| Admin | Admin Demo | admin@example.com | password |
| Karyawan | Budi Santoso | budi@example.com | password |
| Karyawan | Siti Rahma | siti@example.com | password |
| Karyawan | Andi Wijaya | andi@example.com | password |
| Karyawan | Rina Putri | rina@example.com | password |

## Data Awal Seeder

Seeder akan membuat data awal untuk:

- Divisi: Manajemen, Administrasi, Teknisi Lapangan, Gudang, dan Helpdesk.
- Jenis cuti: Cuti Tahunan, Cuti Sakit, Izin Penting, dan Cuti Melahirkan.
- Akun admin dan beberapa akun karyawan demo.
- Pengaturan awal geotagging kantor.

## Perintah Penting

```bash
# Menjalankan test
php artisan test

# Build asset untuk produksi
npm run build

# Membersihkan cache konfigurasi
php artisan config:clear
```

## Struktur Direktori

```txt
app/
  Http/Controllers/      Controller admin, karyawan, absensi, cuti, dan laporan
  Models/                Model Eloquent untuk user, absensi, divisi, cuti, dan audit log
config/                  Konfigurasi aplikasi dan profil perusahaan
database/
  migrations/            Struktur tabel database
  seeders/               Data awal aplikasi
public/                  Entry point aplikasi dan aset publik
resources/
  views/                 Blade template
  css/                   Styling aplikasi
  js/                    Entry JavaScript
routes/                  Definisi route web, auth, API, dan console
tests/                   Feature test aplikasi
```

## Modul Aplikasi

### Admin

- Dashboard ringkasan.
- Manajemen divisi.
- Manajemen data karyawan.
- Pengaturan lokasi dan radius geotagging.
- Monitoring dan laporan absensi.
- Persetujuan, penolakan, dan laporan cuti.

### Karyawan

- Dashboard karyawan.
- Absensi masuk dan keluar dengan validasi lokasi.
- Riwayat kehadiran.
- Pengajuan cuti.
- Pembatalan pengajuan cuti yang masih pending.

## Pengujian

Project ini menyertakan feature test untuk autentikasi, profil, absensi/laporan, dan manajemen cuti.

Jalankan seluruh test dengan:

```bash
php artisan test
```

## Catatan Keamanan

Repository ini tidak menyertakan data sensitif seperti:

- File `.env`
- Kredensial asli
- Database dump
- Data perusahaan asli
- File upload pengguna
- Cache aplikasi
- Folder `vendor/`
- Folder `node_modules/`

Gunakan `.env.example` sebagai acuan konfigurasi lokal dan sesuaikan nilai rahasia pada environment masing-masing.

## Lisensi

Project ini dibuat untuk kebutuhan pembelajaran, pengembangan, dan portofolio. Jika digunakan untuk produksi, lakukan penyesuaian keamanan, audit kode, dan konfigurasi deployment sesuai kebutuhan organisasi.
