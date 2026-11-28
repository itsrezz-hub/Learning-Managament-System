# 🎓 EduCore LMS & Portal Informasi Sekolah Vokasi Terpadu
### *Next-Gen Enterprise School Learning Management System & Digital Academic Portal*
**Edisi Resmi:** SMK Negeri 1 Takalar &bull; **Versi:** v2.5.0 Production-Ready  
**Domain Publik Live:** [http://edu-core-smkn-1-takalar.page.gd](http://edu-core-smkn-1-takalar.page.gd)

---

[![PHP Version](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![Database](https://img.shields.io/badge/MySQL-8.0%20%2F%20MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind-CSS%203.4-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![Object Storage](https://img.shields.io/badge/Cloudflare-R2%20Storage-F38020?style=for-the-badge&logo=cloudflare&logoColor=white)](https://www.cloudflare.com)
[![Security Status](https://img.shields.io/badge/Security-Single--Session%20%7C%20Bcrypt-059669?style=for-the-badge&logo=shield&logoColor=white)](#-keamanan--session-guardian)
[![Hosting](https://img.shields.io/badge/Deployment-InfinityFree%20Live-6366F1?style=for-the-badge)](http://edu-core-smkn-1-takalar.page.gd)

---

## 📌 Sekilas Tentang Sistem

**EduCore LMS & Portal Informasi** adalah ekosistem sistem informasi akademik, portal publik sekolah, dan manajemen pembelajaran digital (*Course & Learning Management System*) komprehensif yang dirancang untuk menjawab kebutuhan operasional **Sekolah Menengah Kejuruan (SMK)** dan **Sekolah Menengah Atas (SMA/MA)** modern.

Dibangun dengan arsitektur **Pure Native PHP 8.2 (MVC Modern)** berkinerja tinggi tanpa dependensi berat, dipadukan dengan desain antarmuka **Apple Dark Liquid Glass** berbasis Tailwind CSS 3.4, sistem ini dapat berjalan sangat ringan di server lokal (XAMPP) maupun di hosting cloud publik 24/7.

> 💡 **Dataset Riil Siap Pakai:**  
> Repositori ini telah dilengkapi dengan data operasional riil dari **SMK Negeri 1 Takalar (Galesong, Sulawesi Selatan)**: 650 pengguna terdaftar, 628 profil siswa (605 siswa aktif Dapodik), 28 rombel kelas dari jenjang X s.d. XII, 12 program keahlian vokasi, dan 112 sesi kurikulum pembelajaran.

---

## 📸 Galeri Antarmuka (Screenshots)

### 1. Dashboard Admin Tata Usaha (TU) & Manajemen Terpadu
> *Monitoring data 605 siswa aktif, 20 guru, 28 rombel, pantauan presensi guru real-time, dan kenaikan kelas otomatis.*
![Dashboard Admin](docs/screenshots/admin_dashboard.png)

### 2. Portal Publik & Amanat Kepala Sekolah
> *Tampilan liquid-glass modern, running news ticker, sambutan kepala sekolah dinamis yang dapat diedit langsung via CMS.*
![Portal Publik & Amanat Kepala Sekolah](docs/screenshots/landing_hero_principal.jpg)

### 3. Slider Interaktif 12 Program Keahlian Vokasi
> *Katalog keahlian Kemaritiman, Rekayasa Teknologi, Otomotif, dan Layanan Perhotelan dengan transisi halus dan responsif.*
![Slider 12 Program Keahlian](docs/screenshots/landing_majors_slider.jpg)

### 4. Presensi Mandiri Guru (Mobile Responsive UI)
> *Sistem check-in guru harian berbasis waktu real-time WIB dengan penguncian otomatis dan catatan ruang mengajar.*
<p align="center">
  <img src="docs/screenshots/mobile_teacher_attendance.jpg" alt="Presensi Mandiri Guru Mobile" width="420" style="border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.5);">
</p>

### 5. Dialog Publikasi CMS Berita & Pengumuman
> *Formulir publikasi berita resmi, unggah cover gambar, dan lampiran dokumen PDF yang terintegrasi ke Cloudflare R2.*
![Dialog Publikasi CMS](docs/screenshots/admin_cms_publisher.jpg)

---

## ✨ Fitur-Fitur Utama

### 🏛️ 1. Portal Publik & Profil Sekolah
* **Running Ticker Berita (Marquee):** Menampilkan warta resmi, pengumuman PPDB 2026/2027, info akreditasi "A", NPSN, dan kontak TU yang bergerak dinamis di bagian atas layar.
* **Katalog 12 Program Keahlian:** Disusun ke dalam 4 rumpun kejuruan (Kemaritiman & Kelautan, TIK, Rekayasa & Otomotif, Bisnis & Pariwisata) dilengkapi tab navigasi dan kontrol geser (slider).
* **Amanat Kepala Sekolah Terintegrasi:** Kutipan amanat, foto profil pimpinan, NIP, dan jabatan yang dapat disunting sewaktu-waktu oleh Admin melalui menu CMS.
* **Warta & Pengumuman Sekolah:** Kartu berita responsif dengan pop-up modal detail, counter jumlah pembaca (*views count*), dan tautan unduh dokumen edaran resmi.
* **Kalender Akademik Vokasi:** Menampilkan 11 agenda resmi tahun ajaran 2026/2027 (MPLS, KBM Efektif, PTS, PKL Maritim, PAS, UKK Sertifikasi LSP).

### 🛠️ 2. Panel Administrator Tata Usaha (TU) & Super Admin
* **Master Pengguna Terpusat:** Pengelolaan data akun Admin, Guru, Siswa, dan Wali Murid dengan pencarian instan dan filter status.
* **Manajemen 28 Rombongan Belajar (Kelas):** Pembagian kelas X, XI, dan XII pada seluruh program keahlian lengkap dengan penunjukan Wali Kelas.
* **Kenaikan Kelas Massal Otomatis (*Class Promotion Engine*):** Memindahkan seluruh siswa kelas X ke XI, XI ke XII, dan meluluskan kelas XII menjadi alumni hanya dengan 1 klik.
* **Pemantauan Presensi Guru Harian:** Rekapitulasi waktu check-in seluruh dewan guru secara real-time setiap hari.
* **CMS Berita & Informasi Instansi:** Pengelolaan artikel, warta sekolah, lampiran berkas resmi, dan pengaturan sambutan kepala sekolah.

### 👨‍🏫 3. Portal Akademik Dewan Guru
* **Presensi Mandiri Guru (Check-In Harian):** Pencatatan kehadiran mengajar mandiri dengan stempel waktu WIB akurat dan input catatan ruangan/kegiatan.
* **Struktur 16 Sesi Pertemuan KBM:** Setiap mata pelajaran otomatis dilengkapi 16 sesi terstruktur (materi, jobsheet praktikum, tugas, dan evaluasi).
* **Manajemen Kontrak Kuliah & Modul Ajar:** Unggah dokumen silabus dan materi pendukung ke cloud storage.
* **Buku Nilai & Input Nilai Rapor:** Rekapitulasi nilai tugas, UTS, UAS, dan generate e-rapor siswa.
* **Rekap Presensi Siswa Kelas:** Pencatatan absensi siswa (Hadir, Sakit, Izin, Alpha) per pertemuan.

### 🎓 4. Portal Siswa & Ruang Belajar Digital
* **Jadwal Pelajaran Real-Time:** Tampilan jadwal mata pelajaran mingguan dengan informasi guru pengampu dan ruangan kelas.
* **Unduh Jobsheet & Materi Ajar:** Akses modul materi teori dan instruksi kerja praktikum laboratorium / bengkel.
* **Pengumpulan Tugas Online:** Siswa dapat mengunggah berkas lembar kerja / laporan PKL dalam format PDF/ZIP.
* **Rapor Nilai Digital & Transkrip:** Kartu nilai per semester dan sertifikat kelulusan bagi alumni.

### 👨‍👩‍👧 5. Portal Orang Tua / Wali Murid
* **Monitoring Kehadiran Anak:** Pemantauan status kehadiran harian siswa secara transparan dari ponsel orang tua.
* **Pantauan Nilai Akademik:** Melihat kemajuan belajar putra-putri tanpa perlu menunggu buku rapor fisik akhir semester.

---

## 🔒 Keamanan & Infrastruktur Tingkat Tinggi

1. **Enterprise Single-Session Concurrency:**  
   Setiap kali pengguna login, token unik di-generate di database. Jika akun dibuka di perangkat lain (misalnya saat ujian online), sesi lama otomatis terputus dan memunculkan dialog peringatan interseptor.
2. **Auto-Logout Inactivity (15 Menit):**  
   Melindungi sesi akademik jika perangkat ditinggalkan tanpa pengawasan.
3. **Cloudflare R2 Object Storage Integration:**  
   Penyimpanan berkas gambar cover, tugas siswa, modul ajar, dan lampiran pengumuman tersimpan di Cloudflare R2 (S3-compatible) berlatensi ultra-rendah dan hemat kuota server hosting.
4. **Pencegahan Akses Berkas Sensitif via `.htaccess`:**  
   Direktori sistem (`app/`, `database/`, `.env`, file `.sql`, `.log`) terlindungi 100% dari akses langsung peramban dengan respons 403 Forbidden.

---

## 🌐 Akses Server Produksi (Live Demo)

Website telah di-deploy dan aktif 24 jam di cloud hosting gratis InfinityFree:  
🔗 **[http://edu-core-smkn-1-takalar.page.gd](http://edu-core-smkn-1-takalar.page.gd)**

### Kredensial Akun Pengujian:

| Peran (Role) | Username / Email | Password Default | Keterangan |
| :--- | :--- | :--- | :--- |
| **Super Admin / TU** | `admin@smkn1takalar.sch.id` | `password123` | Akses penuh seluruh panel kontrol & CMS |
| **Dewan Guru** | `guru@smkn1takalar.sch.id` | `password123` | Guru Kejuruan (Check-In & 16 Pertemuan) |
| **Siswa Aktif** | *NISN Siswa* (misal: `0081234567`) | `password123` | Dashboard siswa, jadwal, tugas & nilai |

---

## 🚀 Panduan Instalasi Lokal (Localhost Development)

### Prasyarat Sistem:
* **PHP:** Versi 8.2 atau lebih tinggi (ekstensi `pdo_mysql`, `curl`, `mbstring`, `openssl`).
* **Web Server:** Apache (XAMPP / Laragon) atau PHP Built-in Server.
* **Database:** MySQL 8.0+ atau MariaDB 10.4+.

---

### 🌟 Metode 1: Web Installer Otomatis / GUI Setup Wizard (Sangat Direkomendasikan)

Sistem EduCore dilengkapi dengan fitur **Auto-Detect Fresh Installation**. Karena berkas penanda `app/config/installed.lock` dan `config.local.php` sengaja diabaikan oleh Git (`.gitignore`), maka **setiap pengguna baru yang mengkloning repositori ini akan langsung dialihkan secara otomatis ke wizard instalasi visual (`install.php`) saat pertama kali membuka web**.

1. **Clone Repositori:**
   ```bash
   git clone https://github.com/itsrezz-hub/Learning-Managament-System.git
   cd Learning-Managament-System
   ```

2. **Jalankan Server Lokal:**
   ```bash
   php -S 127.0.0.1:8000 -t public
   ```

3. **Buka Browser:**
   Akses **`http://127.0.0.1:8000`**. Sistem akan mendeteksi instalasi baru dan langsung membuka **Interactive Setup Wizard**:
   * **Langkah 1 (Cek Sistem):** Memeriksa versi PHP 8.2+ dan ekstensi PDO/cURL/OpenSSL.
   * **Langkah 2 (Koneksi Database):** Masukkan host (`127.0.0.1`), user (`root`), password, & nama database. Dilengkapi tombol *Tes Koneksi* otomatis.
   * **Langkah 3 (Profil Sekolah):** Masukkan nama sekolah, NPSN, akreditasi, dan nama Kepala Sekolah.
   * **Langkah 4 (Akun Super Admin TU):** Buat akun username, email, dan password administrator baru sesuai preferensi Anda.
   * **Langkah 5 (Pilihan Mode Data):**
     * **Mode Sample Data:** Menyertakan 627 data siswa Dapodik, 28 rombel, dan 20 guru SMKN 1 Takalar siap pakai.
     * **Mode Bersih (Clean Slate):** Menyiapkan tabel bersih untuk langsung dipakai sekolah Anda dari nol.
   * Klik **"Mulai Instalasi Sistem"** &mdash; sistem akan membuat database, konfigurasi `config.local.php`, mengunci status instalasi (`installed.lock`), dan langsung mengarahkan Anda ke Dashboard!

---

### ⚡ Metode 2: Manual Developer Import (CLI Quick Start)

Bagi pengembang yang ingin langsung menggunakan master dataset SMKN 1 Takalar tanpa melalui wizard:

1. **Buat Database MySQL:**
   ```sql
   CREATE DATABASE db_lms_sekolah CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. **Impor Basis Data Master:**
   ```bash
   mysql -u root -p db_lms_sekolah < backups/smkn1takalar_db_export.sql
   ```

3. **Buat File Konfigurasi Lokal:**
   Salin atau buat file `app/config/config.local.php`:
   ```php
   <?php
   define('DB_HOST', '127.0.0.1');
   define('DB_PORT', '3306');
   define('DB_NAME', 'db_lms_sekolah');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

4. **Kunci Status Instalasi:**
   Buat file kosong `app/config/installed.lock` agar sistem tidak mengarahkan ke halaman instalasi:
   ```bash
   # Windows PowerShell
   New-Item -ItemType File app/config/installed.lock
   # Linux / macOS
   touch app/config/installed.lock
   ```

5. **Jalankan Server:**
   ```bash
   php -S 127.0.0.1:8000 -t public
   ```

---

## ☁️ Panduan Deployment ke InfinityFree (Free Cloud Hosting)

1. **Daftar & Buat Akun:** Buka [InfinityFree](https://dash.infinityfree.com), daftarkan subdomain gratis (contoh: `edu-core-smkn-1-takalar.page.gd`).
2. **Aktifkan Akun:** Buka menu **Control Panel (VistaPanel)** sekali untuk menginisialisasi server FTP.
3. **Buat Database:** Di menu **MySQL Databases**, buat database baru (misal: `lms`, menghasilkan `if0_xxxx_lms`).
4. **Unggah Berkas ke `/htdocs`:**
   * Letakkan seluruh isi folder `public/` langsung di direktori remote `/htdocs/`.
   * Letakkan folder `app/` di dalam `/htdocs/app/`.
5. **Konfigurasi Database Produksi:**  
   Buat berkas `/htdocs/app/config/config.local.php` yang mengarah ke host MySQL InfinityFree (misal: `sql302.infinityfree.com`).
6. **Impor Data:** Impor dump database `smkn1takalar_db_export.sql` melalui phpMyAdmin di cPanel hosting Anda.

---

## 📂 Struktur Direktori Proyek

```text
├── app/
│   ├── config/              # Konfigurasi database, auth, profil sekolah & storage
│   │   ├── auth.php         # Single-session token guardian & verifikasi login
│   │   ├── database.php     # PDO connection engine & session auto-seeder
│   │   ├── school.php       # Profil identitas sekolah & amanat kepala sekolah
│   │   └── storage.php      # Integrasi Cloudflare R2 & fallback lokal
│   ├── controllers/         # Controller MVC (Admin, Auth, Home, Teacher, Student, dll.)
│   ├── models/              # Model data interaksi tabel
│   ├── services/            # Service penyimpanan berkas (StorageService.php)
│   └── views/               # Template antarmuka tampilan (Tailwind Dark Liquid Glass)
│       ├── admin/           # Dashboard TU, CMS, Kenaikan Kelas, Master User
│       ├── auth/            # Halaman login modern
│       ├── home/            # Landing page publik, running ticker, 12 jurusan
│       ├── layouts/         # Header, navbar, sidebar, modal, footer
│       ├── print/           # Cetak buku rapor, kartu hasil studi, SKL
│       ├── student/         # Portal belajar & jadwal siswa
│       └── teacher/         # Presensi mandiri guru, 16 sesi KBM, buku nilai
├── backups/
│   └── smkn1takalar_db_export.sql  # Database master lengkap siap pakai
├── bin/                     # Skrip utilitas CLI & portabel
├── docs/
│   └── screenshots/         # Dokumentasi tangkapan layar tampilan sistem
├── public/                  # Web root direktori publik
│   ├── assets/              # Aset CSS transisi, JS, font, dan logo sekolah
│   ├── uploads/             # Direktori berkas unggahan lokal
│   ├── .htaccess            # Konfigurasi Apache URL rewrite & security headers
│   └── index.php            # Unified Front Controller & Application Router
├── .gitignore               # Konfigurasi pengabaian berkas Git
└── README.md                # Dokumentasi utama repositori
```

---

## 📝 Lisensi & Hak Cipta

Dikembangkan untuk kemajuan pendidikan vokasi di Indonesia.  
Hak Cipta &copy; 2026 **UPT SMK Negeri 1 Takalar & EduCore Systems**. Seluruh hak cipta dilindungi undang-undang.
