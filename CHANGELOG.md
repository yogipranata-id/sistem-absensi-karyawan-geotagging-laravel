# Changelog

Semua perubahan penting pada proyek ini akan didokumentasikan dalam file ini.

Format berdasarkan [Keep a Changelog](https://keepachangelog.com/en/1.0.0/), dan proyek ini mematuhi [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added
- **Riwayat Absensi Karyawan**:
  - Standardisasi Fitur Filter: Mengimplementasikan sistem filter yang identik dengan Admin, mencakup mode Rekap Bulanan, Rentang Tanggal, dan Harian.
  - UI/UX Konsisten: Menggunakan komponen mode switcher yang sama dengan panel Admin untuk pengalaman pengguna yang seragam.
  - Validasi Eksplisit: Filter dieksekusi melalui tombol manual dengan validasi input tanggal yang tepat.
  - Card statistik real-time: Total Hari Masuk (disesuaikan dengan filter tanggal yang aktif).
  - Indikator loading saat memproses filter.
- **Rekap Laporan Admin**:
  - Fitur Pencarian Karyawan berdasarkan Nama.
  - Implementasi Filter Eksklusif (Mode-based): User sekarang dapat memilih antara mode "Rekap Bulanan", "Rentang Tanggal", atau "Harian". Filter ini bersifat saling eksklusif (OR) untuk mencegah tabrakan data.
  - UI/UX Modern: Menambahkan tombol switch mode filter dengan feedback visual (highlight warna) dan auto-reset/disable input yang tidak relevan dengan mode aktif.
  - Validasi Eksplisit: Menghapus fitur auto-submit; filter kini hanya dieksekusi saat tombol "Filter Data" diklik secara manual, sesuai dengan standar aplikasi e-commerce besar.
  - Penanganan Data Kosong: Menampilkan pesan error/informasi yang jelas jika tidak ada data absensi yang ditemukan untuk periode yang dipilih.
  - Indikator loading saat memproses filter.
- **Export PDF**:
  - Perbaikan pada struktur data cetak PDF untuk mendukung tampilan riwayat yang dikelompokkan per karyawan.
  - Layout PDF dioptimalkan dengan margin standar (45mm/20mm/15mm) dan ukuran kertas A4 Portrait (210x297mm).
  - Implementasi *repeating table header* agar judul kolom muncul di setiap halaman laporan multi-halaman.
  - Penyesuaian CSS Header & Footer untuk mencegah elemen terpotong (safe area handling) dan overlap data pada halaman kedua dan seterusnya.
  - Penomoran halaman otomatis dan timestamp cetak pada footer.
  - Penambahan fitur "Preview PDF" untuk melihat tampilan laporan langsung di browser sebelum mengunduh.
  - Dukungan Export PDF untuk semua mode filter (Bulanan, Range, Harian).
- **UI/UX**:
  - Penghapusan seluruh card Persentase Kehadiran untuk menyederhanakan antarmuka.
  - Optimasi layout statistik menjadi terpusat (Centered).
- **Technical**:
  - Refactor `LaporanController` dengan logika `mode` filter yang lebih bersih dan mudah di-maintain.
  - Update Unit Tests untuk mencakup skenario filter eksklusif dan transisi antar mode.
### Changed
- **LaporanController**: Optimasi query dengan filter independen dan dukungan pencarian nama.
- **RiwayatController**: Penambahan logika perhitungan hari kerja dinamis berdasarkan bulan yang dipilih.

### Fixed
- **Bug Fix**:
  - Memperbaiki error "Undefined variable $leaveTypes" pada halaman Manajemen Cuti Admin dengan menambahkan passing variable `leaveTypes` dari Controller.
- Isu layout tabel yang tidak responsif pada perangkat mobile.
- Inkonsistensi warna dan tipografi antara modul admin dan karyawan.

## [1.0.0] - 2026-01-29
### Added
- Fitur dasar pengajuan cuti karyawan.
- Fitur dasar persetujuan cuti admin.
- Integrasi file upload dokumen pendukung.
