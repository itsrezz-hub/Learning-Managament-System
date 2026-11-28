# 🎓 Learning Management System (LMS) & CMS — SMK Negeri 1 Takalar
### *Enterprise Vocational Edition (v2.4.0)*

[![PHP Version](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![Database](https://img.shields.io/badge/MySQL-8.0%20%2F%20MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com)
[![Web Server](https://img.shields.io/badge/Nginx-FastCGI-009639?style=for-the-badge&logo=nginx&logoColor=white)](https://nginx.org)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind-CSS%203.4-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![Security Status](https://img.shields.io/badge/Security-Single--Session%20%7C%20Bcrypt-059669?style=for-the-badge&logo=shield&logoColor=white)](#-keamanan--session-guardian)
[![Build Status](https://img.shields.io/badge/Status-Production--Ready-0284c7?style=for-the-badge)](#)

---

## 📌 Ringkasan Ekosistem Sekolah

Platform terpadu pembelajaran digital (*Learning Management System*) dan tata kelola akademik institusional yang dirancang khusus menjawab kebutuhan vokasi **SMK Negeri 1 Takalar, Sulawesi Selatan**:
* **627 Siswa Dapodik** aktif dari 27 Rombongan Belajar (Rombel).
* **12 Konsentrasi Keahlian Kejuruan:** Teknik Jaringan Komputer & Telekomunikasi (TJKT), Desain Komunikasi Visual (DKV), Rekayasa Perangkat Lunak (RPL), Akuntansi, Manajemen Perkantoran, Teknik Otomotif (TBSM), Agribisnis Perikanan, Nautika Kapal Penangkap Ikan (NKPI), dan lainnya.
* **50+ Dewan Pendidik & Tenaga Kependidikan.**
* **Portal 4-in-1 Berbasis Peran:** Administrator Tata Usaha, Guru Pengampu, Siswa Kejuruan, dan Orang Tua / Wali Murid.

---

## 🌟 Fitur Unggulan Sistem

### 1. 🛡️ Algoritma Pencegahan Bentrok Jadwal Otomatis (*Anti-Schedule Conflict*)
Validasi multi-dimensi secara deterministik di level database sebelum jadwal disimpan:
* Mencegah satu guru mengajar di dua rombel pada jam yang sama.
* Mencegah satu laboratorium/bengkel praktik dipakai oleh dua kelas secara bertabrakan.
* Memberikan notifikasi feedback instan mengenai ruang, guru, atau rombel yang berkonflik.

### 2. 📚 Silabus 16 Pertemuan Modular Per Mata Pelajaran
* Tampilan terpusat per mata pelajaran (*course-first view*), bukan daftar pertemuan yang panjang.
* Setiap mapel memiliki **accordion 16 pertemuan terstruktur** berisi materi/jobsheet, tugas praktikum, kuis, dan absensi kehadiran.

### 3. 🔒 Enterprise Single-Session Guardian & Auto-Logout Inactivity
* **Single Device Concurrency:** Setiap login menghasilkan token sesi unik di database (`users.current_session_token`). Jika akun dibuka di perangkat baru, sesi di perangkat lama otomatis diputus dengan dialog peringatan interseptor.
* **Auto-Logout Inactivity (15 Menit):** Sesi kadaluarsa otomatis jika peramban ditinggalkan tanpa aktivitas untuk melindungi keamanan data sekolah.
* **Heartbeat AJAX (Setiap 8 Detik):** Memastikan keabsahan sesi secara *background* tanpa me-refresh halaman.

### 4. 👨‍👩‍👧 Portal Monitoring Orang Tua Real-Time
* Akses transparan bagi wali murid untuk memantau kehadiran harian putra-putri mereka (Hadir, Sakit, Izin, Alpha) serta riwayat nilai tugas secara langsung dari ponsel.

### 5. 💾 Otomatisasi Backup & Pemulihan Bencana 1-Langkah
* Skrip CLI otomatis (`bin/backup_database.php`) yang mengekspor seluruh 20 tabel dengan **validasi Checksum SHA256** dan auto-rotasi (menjaga 10 arsip terakhir).
* Pemulihan database instan via `bin/restore_database.php`.

### 6. 🎬 Seamless Fullscreen Loading Curtain
* Transisi halaman halus (*app-like transition*) dengan tirai navy, logo resmi sekolah, dual-ring spinner, dan progress bar tanpa flicker/restart ganda.

---

## 🏗️ Arsitektur & Teknologi

* **Runtime:** PHP 8.2+ Native (Arsitektur Model-View-Controller Single Entry Point).
* **Database:** MySQL 8.0 / MariaDB 10.6+ (InnoDB Engine dengan 100% PDO Prepared Statements).
* **Styling & UI:** Tailwind CSS, FontAwesome 6, Lucide Icons, Glassmorphism Slate Navy Theme.
* **Zero-Framework Bloat:** Waktu inisialisasi server < 3 milidetik per request, konsumsi RAM < 12 MB (sangat hemat biaya server sekolah).

---

## 📂 Struktur Direktori

```text
COURSE&LEARNING MANAGEMENT SYSTEM/
├── app/
│   ├── config/              # Konfigurasi DB, Auth, Profil Sekolah
│   │   ├── database.php     # PDO connection & session helpers
│   │   ├── auth.php         # RBAC, Single-Session & Inactivity Guard
│   │   ├── school.php       # Informasi Dapodik & Jurusan SMKN 1 Takalar
│   │   └── config.local.php # (Opsional) Override kredensial DB hosting
│   ├── controllers/         # Logika Controller MVC
│   │   ├── AdminController.php
│   │   ├── TeacherController.php
│   │   ├── StudentController.php
│   │   ├── ParentController.php
│   │   └── AuthController.php
│   └── views/               # Antarmuka Pengguna (Blade-like PHP)
│       ├── layouts/         # Header, Footer, Sidebar, Navbar
│       ├── admin/           # Dashboard TU, Jadwal, Master Data
│       ├── teacher/         # Silabus 16 Sesi, Tugas, Rekap Presensi
│       ├── student/         # Kursus Mapel, Jobsheet, Nilai
│       ├── parent/          # Monitoring Wali Murid
│       ├── home/            # Landing Page Publik Sekolah
│       └── auth/            # Halaman Login Resmi
├── bin/                     # Skrip Otomasi Pemeliharaan & CLI
│   ├── backup_database.php  # Auto-backup MySQL dengan SHA256
│   ├── restore_database.php # Auto-restore database 1-perintah
│   └── backup_db.bat        # Runner batch Windows
├── backups/                 # Arsip cadangan SQL otomatis terverifikasi
├── public/                  # Document Root Publik Web Server
│   ├── assets/              # CSS, JS, Gambar, Logo Sekolah
│   ├── uploads/             # Berkas tugas dan jobsheet siswa
│   ├── presentation.html    # Slide deck presentasi interaktif (10 Slide)
│   ├── index.php            # Front Controller & Unified Router
│   └── .htaccess            # Aturan rewrite Apache/LiteSpeed
├── database_lms_smkn1takalar.sql # Dump SQL awal (20 tabel lengkap)
├── DEPLOYMENT_GUIDE_SMKN1_TAKALAR.md # Panduan instalasi Ubuntu Nginx & cPanel
├── KREDENSIAL_AKUN_SMKN1_TAKALAR.md  # Daftar lengkap kredensial seluruh role
├── PITCH_DECK_LMS_SMKN1_TAKALAR.md   # Slide presentasi Marp/PowerPoint
└── README.md
```

---

## 🚀 Panduan Instalasi Lokal (Quick Start)

### 1. Prasyarat Sistem
* **PHP:** Versi 8.2 atau lebih baru (ekstensi: `pdo_mysql`, `mbstring`, `curl`, `gd`).
* **Database:** MySQL 8.0 atau MariaDB (dapat menggunakan XAMPP / Laragon).
* **Peramban:** Google Chrome, Mozilla Firefox, atau Microsoft Edge versi terbaru.

### 2. Kloning Repositori
```bash
git clone https://github.com/USERNAME/lms-smkn1-takalar.git
cd lms-smkn1-takalar
```

### 3. Setup Database MySQL
Buka MySQL CLI atau phpMyAdmin di komputer Anda, lalu buat database:
```sql
CREATE DATABASE db_lms_sekolah CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Impor seluruh tabel dan data Dapodik awal menggunakan engine otomatis bawaan:
```bash
php bin/restore_database.php
```
*Atau impor berkas `database_lms_smkn1takalar.sql` langsung melalui phpMyAdmin.*

### 4. Konfigurasi Lingkungan (Jika Menggunakan Kredensial Khusus)
Jika database Anda menggunakan username/password berbeda dari default XAMPP (`root` tanpa password), buat berkas `app/config/config.local.php`:
```php
<?php
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'db_lms_sekolah');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### 5. Jalankan Server Pengembangan
```bash
php -S 127.0.0.1:8000 -t public
```
Buka peramban dan akses: **`http://127.0.0.1:8000`**

---

## 🔑 Kredensial Pengujian Akun Bawaan

*Seluruh akun menggunakan Master Password default:* `password123`

| Peran (Role) | Username | Password | Deskripsi Wewenang |
| :--- | :--- | :--- | :--- |
| **Admin Tata Usaha** | `admin` | `password123` | Kelola master data Dapodik, 27 rombel, jadwal anti-bentrok, backup |
| **Guru Produktif (TJKT)** | `hasanuddin` | `password123` | Kelola 16 pertemuan silabus, jobsheet modul, koreksi nilai |
| **Guru DKV** | `fadly.dkv` | `password123` | Desain media interaktif, tugas portofolio |
| **Siswa (XII TJKT 1)** | `andi.pratama` | `password123` | Akses mapel kejuruan, kerjakan kuis, absensi mandiri |
| **Orang Tua / Wali** | `wali.andi` | `password123` | Pantau presensi harian & nilai Andi Pratama |

*Daftar lengkap kredensial seluruh 50 guru dan rombel tersedia pada berkas [KREDENSIAL_AKUN_SMKN1_TAKALAR.md](KREDENSIAL_AKUN_SMKN1_TAKALAR.md).*

---

## 🌐 Panduan Deployment ke Server Produksi

Panduan konfigurasi menyeluruh untuk lingkungan hosting sekolah tersedia pada dokumen:
* 📄 **[DEPLOYMENT_GUIDE_SMKN1_TAKALAR.md](DEPLOYMENT_GUIDE_SMKN1_TAKALAR.md)** (Konfigurasi VPS Ubuntu 22.04/24.04 Nginx + FastCGI, tuning PHP OPcache untuk ujian serentak, cron job backup otomatis).
* 📄 **[PANDUAN_HOSTING_GRATIS_INFINITYFREE.md](PANDUAN_HOSTING_GRATIS_INFINITYFREE.md)** (Panduan deploy gratis ke cloud hosting cPanel / InfinityFree).

---

## 📊 Slide Presentasi Proyek (Pitch Deck)

Materi presentasi resmi untuk Kepala Sekolah dan Dewan Penguji:
* **Web Deck Interaktif:** Buka `http://127.0.0.1:8000/presentation.html`
* **Marp / PowerPoint Ready:** Berkas `PITCH_DECK_LMS_SMKN1_TAKALAR.md` (dapat diekspor ke format `.pptx` via VS Code Marp Extension).

---

## 📄 Lisensi & Hak Cipta

Dikembangkan untuk **SMK Negeri 1 Takalar, Kabupaten Takalar, Sulawesi Selatan**.  
Hak Cipta © 2026 Tim Pengembang Sistem Informasi & Rekayasa Perangkat Lunak SMKN 1 Takalar. Dilindungi Undang-Undang.
