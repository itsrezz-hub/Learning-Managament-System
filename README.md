# 🎓 EduCore LMS & CMS — Enterprise School Learning Management System
### *Platform Terpadu Pembelajaran Digital & Tata Kelola Akademik Sekolah Vokasi (SMK) & Menengah (SMA/MA)*
**Versi Sistem:** 2.4.0 (Enterprise Edition)  

[![PHP Version](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![Database](https://img.shields.io/badge/MySQL-8.0%20%2F%20MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com)
[![Web Server](https://img.shields.io/badge/Nginx-FastCGI-009639?style=for-the-badge&logo=nginx&logoColor=white)](https://nginx.org)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind-CSS%203.4-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![Security Status](https://img.shields.io/badge/Security-Single--Session%20%7C%20Bcrypt-059669?style=for-the-badge&logo=shield&logoColor=white)](#-keamanan--session-guardian)
[![Multi-School Ready](https://img.shields.io/badge/Architecture-Multi--School%20Ready-0284c7?style=for-the-badge)](#-kustomisasi-untuk-sekolah-anda)

---

## 📌 Tentang Sistem

**EduCore LMS & CMS** adalah platform sistem informasi akademik dan manajemen pembelajaran (*Learning Management System*) siap produksi yang dirancang khusus untuk memecahkan kompleksitas operasional pada **Sekolah Menengah Kejuruan (SMK)** maupun **Sekolah Menengah Atas (SMA/MA)**.

Sistem ini bersifat **modular dan universal**: dapat diadaptasi dengan cepat untuk sekolah mana pun di Indonesia cukup dengan mengubah profil instansi di file konfigurasi atau melalui panel Admin CMS.

> 💡 **Informasi Data Sampel (Sample Dataset):**  
> Repositori ini telah dilengkapi dengan basis data sampel riil dari **SMK Negeri 1 Takalar** (memuat data 627 siswa Dapodik, 27 rombel, 12 konsentrasi keahlian, dan 50+ dewan guru) semata-mata untuk memudahkan proses demonstrasi, pengujian beban (*stress testing*), dan eksplorasi fitur secara langsung tanpa mengharuskan Anda melakukan input data dari nol.

---

## 🌟 Fitur Kunci & Nilai Tambah

### 1. 🛡️ Algoritma Pencegahan Bentrok Jadwal Otomatis (*Anti-Schedule Conflict*)
Validasi jadwal multi-dimensi secara deterministik di level database sebelum jadwal disimpan:
* **Anti-Bentrok Guru:** Mencegah satu guru mengajar di dua kelas berbeda pada hari dan rentang jam yang sama.
* **Anti-Bentrok Ruangan/Lab:** Mencegah satu laboratorium komputer, bengkel praktik, atau ruang teori digunakan oleh dua rombel bersamaan.
* **Anti-Bentrok Rombel:** Menghindari kelas siswa menerima dua mata pelajaran sekaligus pada jam yang tumpang tindih.

### 2. 📚 Silabus 16 Pertemuan Modular Per Mata Pelajaran
* Tata letak terpusat per mata pelajaran (*course-first view*).
* Setiap mapel memiliki **accordion 16 sesi pertemuan terstruktur** yang memuat modul materi jobsheet, penugasan proyek/portofolio, kuis evaluasi, dan presensi berkala.

### 3. 🔒 Enterprise Single-Session Guardian & Auto-Logout Inactivity
* **Single Device Concurrency:** Setiap login menghasilkan token kriptografis unik (`users.current_session_token`). Jika akun dibuka di perangkat lain (misal: saat kuis/ujian), sesi di perangkat lama otomatis diputus dengan dialog peringatan interseptor.
* **Auto-Logout Inactivity (15 Menit):** Sesi otomatis kadaluarsa jika peramban ditinggalkan tanpa aktivitas untuk melindungi keamanan data nilai dan absensi.
* **Heartbeat AJAX Terjadwal:** Memastikan keabsahan sesi setiap 8 detik secara hening di latar belakang.

### 4. 👨‍👩‍👧 Portal Monitoring Orang Tua Real-Time
* Akses transparan bagi orang tua/wali murid untuk memantau kehadiran harian siswa (Hadir, Sakit, Izin, Alpha) serta kartu nilai akademik secara langsung dari ponsel pintar.

### 5. 💾 Otomatisasi Backup Terjadwal & Disaster Recovery
* Engine pencadangan mandiri (`bin/backup_database.php`) yang mengekspor seluruh tabel dengan enkripsi **Checksum SHA256** dan auto-rotasi (menjaga 10 arsip terakhir).
* Prosedur pemulihan instan 1-langkah via `bin/restore_database.php`.

### 6. 🎬 Seamless Fullscreen Loading Curtain
* Transisi antar-halaman sehalus aplikasi *Single Page Application* (SPA) dengan tirai layar penuh berlatar navy, spinner halo ganda, dan progress bar mulus satu siklus tanpa kedipan atau animasi berulang.

---

## 👥 Matriks Hak Akses Peran (Role-Based Access Control)

| Peran (Role) | Hak Akses Utama | Dampak Efisiensi |
| :--- | :--- | :--- |
| **Administrator (TU)** | Manajemen data Dapodik siswa, guru, rombel, ruangan, jadwal anti-bentrok, log sistem, & backup database. | Efisiensi tata usaha meningkat 80%, zero schedule conflict. |
| **Dewan Guru** | Penyusunan 16 pertemuan silabus, upload jobsheet, koreksi tugas online, rekap presensi kelas, & rekap nilai. | Administrasi pembelajaran terarsip rapi dan transparan. |
| **Siswa** | Akses jobsheet praktikum, pengerjaan kuis/tugas, absensi digital kelas, & pemantauan nilai semester. | Akses materi belajar mandiri kapan saja dari HP / Laptop. |
| **Orang Tua / Wali** | Pemantauan kehadiran harian putra-putri secara *live*, nilai rapor berjalan, dan kontak wali kelas. | Komunikasi sekolah dan keluarga terjalin tanpa biaya SMS manual. |

---

## 🎨 Kustomisasi untuk Sekolah Anda

Untuk menerapkan sistem ini pada institusi sekolah Anda sendiri, Anda hanya perlu menyesuaikan:

### 1. Identitas Sekolah (`app/config/school.php`)
Ubah nama sekolah, NPSN, akreditasi, nama kepala sekolah, NIP, alamat, dan nomor kontak:
```php
function schoolInfo(): array {
    return [
        'name'            => 'SMK Negeri 1 Contoh Kota',
        'short_name'      => 'SMKN 1 Contoh',
        'level'           => 'Sekolah Menengah Kejuruan (SMK)',
        'status'          => 'Negeri',
        'npsn'            => '12345678',
        'accreditation'   => 'A',
        'curriculum'      => 'Kurikulum Merdeka',
        'website'         => 'https://smkn1contoh.sch.id',
        'logo_url'        => 'assets/img/logo_sekolah.png',
        'principal_name'  => 'Nama Kepala Sekolah, M.Pd.',
        'principal_nip'   => '197001011995011001',
    ];
}
```

### 2. Ganti Logo Sekolah
Letakkan file logo sekolah Anda di `public/assets/img/` dan perbarui tautan `'logo_url'` pada konfigurasi di atas.

### 3. Kelola Program Keahlian, Rombel, & Pendidik
Masuk sebagai **Admin** ke dashboard, lalu buka menu **Konsentrasi Keahlian / Rombel / Guru** untuk menambahkan atau mengedit jurusan dan kelas yang sesuai dengan sekolah Anda.

---

## 🏗️ Arsitektur Teknis

* **Runtime:** Native PHP 8.2+ (MVC Architecture dengan Single Front Controller Router).
* **Database Engine:** MySQL 8.0 / MariaDB 10.6+ (InnoDB Engine dengan 100% PDO Prepared Statements).
* **Front-End:** Semantic HTML5, Tailwind CSS 3.4, Lucide Icons, FontAwesome 6, dan Custom CSS Micro-Interactions.
* **Keamanan Kredensial:** Password dienkripsi dengan standar algoritma `PASSWORD_BCRYPT`.
* **Performa Tinggi:** Waktu boot aplikasi < 3 milidetik per request, konsumsi RAM server < 12 MB (sangat hemat biaya server sekolah).

---

## 📂 Struktur Direktori Proyek

```text
├── app/
│   ├── config/              # Konfigurasi Database, Auth, Profil Sekolah
│   │   ├── database.php     # PDO connection & session helpers
│   │   ├── auth.php         # RBAC, Single-Session & Inactivity Guard
│   │   ├── school.php       # Informasi identitas sekolah (Multi-School Ready)
│   │   └── config.local.php # (Opsional) Kredensial khusus database produksi
│   ├── controllers/         # Logika MVC (Admin, Teacher, Student, Parent, Auth)
│   └── views/               # Template antarmuka pengguna
│       ├── layouts/         # Header, Footer, Sidebar, Navbar, Page Loader
│       ├── admin/           # Dashboard TU, Manajemen Jadwal, Master Data
│       ├── teacher/         # Silabus 16 Sesi, Koreksi Tugas, Rekap Presensi
│       ├── student/         # Navigasi Kursus Mapel, Jobsheet, Nilai
│       ├── parent/          # Monitoring Absensi & Rapor Orang Tua
│       ├── home/            # Landing Page Publik Sekolah
│       └── auth/            # Halaman Login Resmi
├── bin/                     # Skrip CLI Otomasi Pemeliharaan
│   ├── backup_database.php  # Auto-backup MySQL dengan SHA256 Checksum
│   ├── restore_database.php # Auto-restore database 1-perintah
│   └── backup_db.bat        # Runner batch Windows
├── backups/                 # Direktori arsip cadangan SQL otomatis
├── public/                  # Document Root Publik Web Server
│   ├── assets/              # CSS, JS, Gambar, Logo Sekolah
│   ├── uploads/             # Berkas tugas dan jobsheet siswa
│   ├── presentation.html    # Slide deck presentasi interaktif (10 Slide)
│   ├── install.php          # Interactive Setup & Installation Wizard (Zero-Code)
│   ├── index.php            # Front Controller & Unified Router
│   └── .htaccess            # Aturan rewrite Apache / LiteSpeed
├── database_lms_smkn1takalar.sql # Dump SQL sampel riil (20 tabel aktif)
├── DEPLOYMENT_GUIDE_SMKN1_TAKALAR.md # Panduan instalasi Ubuntu Nginx & cPanel
├── KREDENSIAL_AKUN_SMKN1_TAKALAR.md  # Kredensial pengujian seluruh role
├── PITCH_DECK_LMS_SMKN1_TAKALAR.md   # Slide presentasi Marp / PowerPoint Ready
├── install.php              # Root installer forwarder
└── README.md
```

---

## 🚀 Panduan Instalasi Cepat (Quick Start)

### 1. Prasyarat Sistem
* **PHP:** Versi 8.2 atau lebih baru (ekstensi aktif: `pdo_mysql`, `mbstring`, `curl`, `gd`, `zip`).
* **Database:** MySQL 8.0 atau MariaDB 10.6+ (bisa menggunakan XAMPP atau Laragon).
* **Peramban:** Chrome, Edge, atau Firefox versi modern.

### 2. Kloning Repositori
```bash
git clone https://github.com/itsrezz-hub/Learning-Managament-System.git
cd Learning-Managament-System
```

---

### 🌟 Metode A: Menggunakan Interactive Setup Wizard (Paling Mudah — Tanpa Koding)
*Dirancang khusus untuk pengguna baru agar tidak perlu menyentuh kode program sama sekali.*

1. Jalankan server lokal:
   ```bash
   php -S 127.0.0.1:8000 -t public
   ```
2. Buka peramban dan akses: **`http://127.0.0.1:8000`**
3. Anda akan **otomatis disambut oleh Setup Wizard (`/install.php`)**:
   * **Langkah 1:** Pemeriksaan otomatis kesiapan modul PHP & izin tulis folder.
   * **Langkah 2:** Masukkan host, username, dan password MySQL Anda (dilengkapi tombol *Uji Koneksi*).
   * **Langkah 3:** Masukkan identitas sekolah Anda sendiri (Nama Sekolah, NPSN, Akreditasi, Kepala Sekolah).
   * **Langkah 4:** Tentukan username & password akun Administrator Tata Usaha (TU) Anda.
   * **Langkah 5:** Pilih mode data: pasang dataset sampel atau mulai bersih.
4. Klik **"Mulai Instalasi Sekarang"** — Sistem akan membuat database, migrasi tabel, dan mengonfigurasi aplikasi secara otomatis 100%!

---

### ⚙️ Metode B: Instalasi Manual via CLI (Untuk Administrator Berpengalaman)

1. Buat database di MySQL:
   ```sql
   CREATE DATABASE db_lms_sekolah CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
2. Jalankan pemulihan data instan via CLI:
   ```bash
   php bin/restore_database.php
   ```
3. Konfigurasikan file `app/config/config.local.php`:
   ```php
   <?php
   define('DB_HOST', '127.0.0.1');
   define('DB_PORT', '3306');
   define('DB_NAME', 'db_lms_sekolah');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```
4. Buat file `app/config/installed.lock` dan jalankan server `php -S 127.0.0.1:8000 -t public`.
Jika menggunakan username/password MySQL selain `root` tanpa password, buat berkas `app/config/config.local.php`:
```php
<?php
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'db_lms_sekolah');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### 5. Jalankan Server Lokal
```bash
php -S 127.0.0.1:8000 -t public
```
Buka peramban dan akses: **`http://127.0.0.1:8000`**

---

## 🔑 Kredensial Sampel Pengujian

*Semua akun sampel menggunakan Master Password default:* `password123`

| Peran (Role) | Username Sampel | Password | Deskripsi Wewenang |
| :--- | :--- | :--- | :--- |
| **Admin Tata Usaha** | `admin` | `password123` | Akses penuh master data, jadwal anti-bentrok, backup database |
| **Dewan Guru (TJKT)** | `hasanuddin` | `password123` | Kelola 16 pertemuan silabus, materi, tugas, dan rekap nilai |
| **Dewan Guru (DKV)** | `fadly.dkv` | `password123` | Upload jobsheet desain, modul praktikum kejuruan |
| **Siswa (XII TJKT 1)** | `andi.pratama` | `password123` | Akses modul per mapel, pengerjaan tugas & kuis, absensi |
| **Orang Tua / Wali** | `wali.andi` | `password123` | Monitoring kehadiran harian & nilai rapor anak secara real-time |

*Daftar lengkap kredensial seluruh dewan guru dan rombel tersedia di [KREDENSIAL_AKUN_SMKN1_TAKALAR.md](KREDENSIAL_AKUN_SMKN1_TAKALAR.md).*

---

## 🌐 Panduan Deployment ke Server Produksi

Tersedia dokumen panduan lengkap untuk kebutuhan rilis resmi:
* 📄 **[DEPLOYMENT_GUIDE_SMKN1_TAKALAR.md](DEPLOYMENT_GUIDE_SMKN1_TAKALAR.md)**: Panduan instalasi VPS Ubuntu Linux (Nginx + PHP-FPM 8.2), tuning OPcache untuk ujian serentak ratusan siswa, firewall UFW, sertifikat SSL Let's Encrypt, dan otomatisasi cron job backup.
* 📄 **[PANDUAN_HOSTING_GRATIS_INFINITYFREE.md](PANDUAN_HOSTING_GRATIS_INFINITYFREE.md)**: Panduan langkah demi langkah mendeploy ke layanan cloud hosting gratis cPanel / LiteSpeed.

---

## 📊 Slide Presentasi Proyek (Pitch Deck)

Materi presentasi resmi 10-slide untuk Kepala Sekolah, Dewan Penguji, atau Stakeholder:
* **Interactive Web Deck:** Buka langsung di peramban `http://127.0.0.1:8000/presentation.html`
* **Marp / PowerPoint Ready:** Berkas `PITCH_DECK_LMS_SMKN1_TAKALAR.md` (dapat diekspor langsung ke `.pptx` atau `.pdf`).

---

## 📄 Lisensi & Penggunaan

Proyek ini dirancang sebagai platform sistem manajemen pembelajaran sumber terbuka untuk mendukung digitalisasi satuan pendidikan vokasi dan menengah di seluruh Indonesia.  
Hak Cipta © 2026. Bebas dikembangkan dan disesuaikan untuk kebutuhan institusi pendidikan masing-masing.
