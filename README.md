# 🎓 EduCore LMS
### Enterprise School Learning Management System & Digital Academic Portal

<p align="center">
  <strong>One Integrated Ecosystem. Every Academic Journey.</strong>
  <br>
  Sistem Informasi Akademik, Portal Sekolah, dan Learning Management System Terpadu.
</p>

<p align="center">
  <a href="http://edu-core-smkn-1-takalar.page.gd">
    <img src="https://img.shields.io/badge/LIVE_DEMO-Visit_Website-2563EB?style=for-the-badge&logo=googlechrome&logoColor=white" alt="Live Demo">
  </a>
  <a href="https://github.com/itsrezz-hub/Learning-Managament-System">
    <img src="https://img.shields.io/badge/GITHUB-Source_Code-181717?style=for-the-badge&logo=github&logoColor=white" alt="GitHub">
  </a>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat-square&logo=php&logoColor=white">
  <img src="https://img.shields.io/badge/MySQL-8.0%2B-4479A1?style=flat-square&logo=mysql&logoColor=white">
  <img src="https://img.shields.io/badge/Tailwind_CSS-3.4-38B2AC?style=flat-square&logo=tailwindcss&logoColor=white">
  <img src="https://img.shields.io/badge/Storage-Cloudflare_R2-F38020?style=flat-square&logo=cloudflare&logoColor=white">
  <img src="https://img.shields.io/badge/Architecture-MVC-64748B?style=flat-square">
  <img src="https://img.shields.io/badge/Status-Production_Deployment-16A34A?style=flat-square">
</p>

---

## 📖 About EduCore

**EduCore LMS** adalah platform digital pendidikan terpadu yang menggabungkan sistem informasi akademik, manajemen pembelajaran (*Learning Management System*), administrasi sekolah, dan portal informasi publik dalam satu ekosistem.

Dirancang untuk kebutuhan operasional **Sekolah Menengah Kejuruan (SMK), SMA, dan institusi pendidikan lainnya**, EduCore menghadirkan pengalaman digital yang menghubungkan seluruh elemen pendidikan: administrator, tenaga pendidik, peserta didik, hingga orang tua.

Dibangun menggunakan **Native PHP 8.2 dengan arsitektur MVC modern**, MySQL, dan Tailwind CSS 3.4. Sistem dirancang agar tetap ringan, modular, serta dapat dijalankan pada lingkungan lokal maupun layanan hosting berbasis PHP.

### 🏫 Official Implementation

| Informasi | Detail |
|---|---|
| Platform | EduCore LMS |
| Institusi Implementasi | SMK Negeri 1 Takalar |
| Versi | v2.5.0 |
| Release Channel | Production Deployment |
| Teknologi Backend | Native PHP 8.2+ |
| Database | MySQL 8.0 / MariaDB 10.4+ |
| Frontend | Tailwind CSS 3.4 |
| Object Storage | Cloudflare R2 |
| Hosting | InfinityFree |
| Domain | [edu-core-smkn-1-takalar.page.gd](http://edu-core-smkn-1-takalar.page.gd) |

---

## ✨ System Highlights

> A single platform to manage the entire school ecosystem.

<table>
<tr>
<td width="50%">
<h3>🏛️ Public School Portal</h3>
Portal informasi sekolah dengan profil institusi, berita, pengumuman, kalender akademik, dan katalog program keahlian.
</td>
<td width="50%">
<h3>⚙️ Administration Center</h3>
Panel administrasi terpadu untuk pengelolaan pengguna, kelas, rombongan belajar, data akademik, dan CMS.
</td>
</tr>
<tr>
<td width="50%">
<h3>👨‍🏫 Teacher Workspace</h3>
Ruang kerja guru untuk presensi, pengelolaan pembelajaran, distribusi materi, tugas, dan penilaian.
</td>
<td width="50%">
<h3>🎓 Student Learning Space</h3>
Portal siswa untuk mengakses jadwal, materi, jobsheet, mengumpulkan tugas, dan memantau hasil belajar.
</td>
</tr>
<tr>
<td width="50%">
<h3>👨‍👩‍👧 Parent Monitoring</h3>
Fasilitas bagi orang tua untuk memantau kehadiran dan perkembangan akademik peserta didik.
</td>
<td width="50%">
<h3>☁️ Cloud File Infrastructure</h3>
Integrasi Cloudflare R2 untuk pengelolaan dokumen pembelajaran, lampiran, dan berkas unggahan.
</td>
</tr>
</table>

---

## 📸 Interface Showcase

Visualisasi beberapa bagian utama EduCore.


### 01. Public Information Portal

Landing page sekolah dengan desain modern, informasi institusi, berita, dan sambutan kepala sekolah.

![Public Portal](docs/screenshots/gambar.jpg)


### 02. Administration Dashboard

Monitoring data akademik dan aktivitas operasional sekolah dalam satu dashboard.

![Admin Dashboard](docs/screenshots/admin_dashboard.png)


### 03. Vocational Programs

Katalog interaktif 12 program keahlian yang dikelompokkan berdasarkan rumpun kompetensi kejuruan.

![Vocational Programs](docs/screenshots/landing_majors_slider.jpg)

---

## 🧩 Core Modules & Features

### 01 — Public Information Portal

Pusat informasi digital yang dapat diakses masyarakat tanpa harus masuk ke sistem.

**Features:**
- Dynamic school profile and institutional information.
- Running news ticker untuk informasi penting.
- Katalog 12 program keahlian vokasi.
- Informasi akreditasi, NPSN, dan kontak sekolah.
- Sambutan kepala sekolah melalui CMS.
- Berita, artikel, dan pengumuman sekolah.
- Detail berita melalui interactive modal.
- News views counter.
- Unduhan dokumen dan surat edaran.
- Kalender akademik tahun ajaran 2026/2027.

### 02 — Administration & Super Admin

Pusat kendali seluruh aktivitas administrasi dan pengelolaan sistem.

**Features:**
- Centralized user management.
- Role-based account management.
- Pengelolaan data siswa, guru, admin, dan wali murid.
- Manajemen 28 rombongan belajar.
- Pengaturan wali kelas.
- Student enrollment management.
- Automatic class promotion engine.
- Graduation and alumni management.
- Monitoring presensi guru & radar GPS real-time (koordinat latitude/longitude dan preview interaktif Google Maps).
- School CMS management.
- Institutional configuration.

### 03 — Teacher Academic Portal

Ruang kerja digital bagi tenaga pendidik untuk mengelola aktivitas pembelajaran.

**Features:**
- Teacher daily check-in dengan geolokasi GPS otomatis & peta interaktif Google Maps.
- Automatic attendance timestamp.
- Activity and classroom notes.
- 16 structured learning sessions per subject dengan unggah foto bukti dokumentasi KBM (tatap muka kelas / Zoom) dan pratinjau Lightbox layar penuh.
- Learning materials management.
- Syllabus and teaching module uploads.
- Practical worksheets (Jobsheet).
- Student attendance management.
- Assignment management.
- Digital grading system.
- UTS, UAS, and assignment scores.
- Electronic report card generation.

### 04 — Student Learning Portal

Ruang belajar digital yang memungkinkan siswa mengakses kebutuhan akademik secara terpusat.

**Features:**
- Personal academic dashboard.
- Weekly class schedules.
- Teacher and classroom information.
- Inspeksi bukti KBM dan materi 16 sesi pertemuan.
- Digital learning materials.
- Jobsheet downloads.
- Online assignment submission.
- PDF and ZIP file uploads.
- Internship / PKL report submission.
- Digital academic records.
- Semester report cards.
- Alumni academic documents.

### 05 — Parent & Guardian Portal

Transparansi informasi akademik antara sekolah dan orang tua.

**Features:**
- Student attendance monitoring.
- Daily attendance records.
- Academic progress monitoring.
- Student grade information.
- Parent access to student academic records.

---

## 🔐 Security & Infrastructure

EduCore mengimplementasikan sejumlah mekanisme keamanan untuk melindungi sesi pengguna, akses sistem, dan pengelolaan dokumen.

| Security Layer | Implementation |
|---|---|
| Authentication | Secure password hashing with Bcrypt |
| Session Guardian | Single-session token validation |
| Session Timeout | Automatic logout after 15 minutes of inactivity |
| Database | PDO prepared statements |
| Access Protection | `.htaccess` directory restrictions |
| File Storage | Cloudflare R2 integration |
| Configuration | Separated local configuration |
| Application Structure | Public web root separation |

### Single-Session Protection

Sistem menggunakan token sesi unik yang divalidasi terhadap database.

Ketika akun yang sama melakukan login melalui perangkat lain, sesi sebelumnya dapat dinonaktifkan dan pengguna akan menerima notifikasi.

### Automatic Inactivity Logout

Sistem menerapkan batas waktu aktivitas selama 15 menit untuk mengurangi risiko penyalahgunaan akun ketika perangkat ditinggalkan.

### Cloudflare R2 Integration

Penyimpanan objek berbasis S3-compatible untuk mendukung pengelolaan:

- Learning materials.
- Student assignments.
- Teaching modules.
- News attachments.
- School images and documents.

### Protected Application Directories

Direktori dan file sensitif seperti konfigurasi aplikasi, database, file `.env`, file SQL, dan log tidak ditujukan untuk akses langsung melalui browser.

**Catatan:** Konfigurasi keamanan tetap harus diuji pada lingkungan hosting sebenarnya. Penggunaan `.htaccess` saja tidak menjamin seluruh risiko akses file dapat dicegah.

---

## 📊 Deployment Dataset

Implementasi EduCore untuk SMK Negeri 1 Takalar dilengkapi dataset operasional yang digunakan sebagai data awal sistem.

| Dataset | Jumlah |
|---|---:|
| Total Registered Users | 650 |
| Student Profiles | 628 |
| Active Dapodik Students | 605 |
| Class Groups (Rombel) | 28 |
| Vocational Programs | 12 |
| Curriculum Learning Sessions | 112 |
| Teacher Accounts | 20 |

<sub>Data di atas merupakan keterangan dataset implementasi yang disertakan dalam proyek. Jumlah data dapat berubah mengikuti pembaruan database.</sub>

---

## 🛠️ Technology Stack

| Layer | Technology | Purpose |
|---|---|---|
| Backend | PHP 8.2+ | Application logic |
| Architecture | Native MVC | Application organization |
| Database | MySQL 8.0+ | Relational data management |
| Alternative DB | MariaDB 10.4+ | Database compatibility |
| Frontend | Tailwind CSS 3.4 | Interface styling |
| JavaScript | Vanilla JavaScript | Interactive components |
| Storage | Cloudflare R2 | Cloud object storage |
| Web Server | Apache | HTTP server and rewrite |
| Local Development | XAMPP / Laragon | Local environment |
| Deployment | InfinityFree | Public hosting |

**Development Philosophy:**
- Native PHP without heavy backend frameworks.
- Modular MVC architecture.
- Lightweight application structure.
- Responsive user interface.
- Centralized database management.
- External object storage integration.

---

## 🏗️ Application Architecture

EduCore menggunakan pendekatan MVC (Model-View-Controller) untuk memisahkan tanggung jawab aplikasi.

```text
          USER / BROWSER
                 |
                 v
        PUBLIC FRONT CONTROLLER
                 |
                 v
          APPLICATION ROUTER
                 |
                 v
        +-------------------+
        |     CONTROLLER    |
        +-------------------+
                 |
          +------+------+
          |             |
          v             v
       MODEL          SERVICE
          |             |
          v             v
       DATABASE     CLOUD STORAGE
          |
          v
       MYSQL DB

          CONTROLLER
               |
               v
             VIEW
               |
               v
        USER INTERFACE
```

---

## 📂 Project Structure

```text
Learning-Managament-System/
│
├── app/
│   ├── config/
│   │   ├── auth.php
│   │   ├── database.php
│   │   ├── school.php
│   │   └── storage.php
│   │
│   ├── controllers/
│   │   ├── AdminController.php
│   │   ├── AuthController.php
│   │   ├── HomeController.php
│   │   ├── TeacherController.php
│   │   └── StudentController.php
│   │
│   ├── models/
│   ├── services/
│   │   └── StorageService.php
│   │
│   └── views/
│       ├── admin/
│       ├── auth/
│       ├── home/
│       ├── layouts/
│       ├── print/
│       ├── student/
│       └── teacher/
│
├── backups/
│   └── smkn1takalar_db_export.sql
│
├── bin/
│
├── docs/
│   └── screenshots/
│
├── public/
│   ├── assets/
│   ├── uploads/
│   ├── .htaccess
│   └── index.php
│
├── .gitignore
└── README.md
```

---

## 🚀 Installation Guide

EduCore menyediakan dua metode instalasi: melalui GUI Setup Wizard atau konfigurasi manual.

### System Requirements

| Component | Minimum Requirement |
|---|---|
| PHP | 8.2+ |
| MySQL | 8.0+ |
| MariaDB | 10.4+ |
| Web Server | Apache |
| PHP Extensions | PDO, PDO MySQL, cURL, mbstring, OpenSSL |
| Storage | Local storage / Cloudflare R2 |

### Method 01 — Automatic Web Installer

**Recommended for new installations.**

**Step 1. Clone Repository**

```bash
git clone https://github.com/itsrezz-hub/Learning-Managament-System.git

cd Learning-Managament-System
```

**Step 2. Start Development Server**

```bash
php -S 127.0.0.1:8000 -t public
```

**Step 3. Open Browser**

```text
http://127.0.0.1:8000
```

Sistem akan mendeteksi instalasi baru dan mengarahkan pengguna menuju `install.php`.

**Step 4. Complete Setup Wizard**

Wizard instalasi menyediakan lima tahapan:

1. **System Requirements** — Memeriksa versi PHP dan ekstensi yang dibutuhkan.
2. **Database Configuration** — Mengatur host, port, username, password, dan database.
3. **School Profile** — Mengisi identitas dan informasi institusi.
4. **Super Admin Account** — Membuat akun administrator utama.
5. **Installation Mode** — Memilih Sample Data atau Clean Slate.

**Step 5. Initialize Installation**

Klik tombol **Mulai Instalasi Sistem** untuk menjalankan proses instalasi, membuat konfigurasi lokal, menginisialisasi database, dan membuat installation lock.

### Method 02 — Manual Database Installation

Untuk developer yang ingin mengimpor database secara langsung.

**Step 1. Create Database**

```sql
CREATE DATABASE db_lms_sekolah
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

**Step 2. Import Database**

```bash
mysql -u root -p db_lms_sekolah < backups/smkn1takalar_db_export.sql
```

**Step 3. Create Local Configuration**

Buat file:

```text
app/config/config.local.php
```

Isi konfigurasi:

```php
<?php

define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'db_lms_sekolah');
define('DB_USER', 'root');
define('DB_PASS', '');
```

**Step 4. Create Installation Lock**

Windows PowerShell:

```powershell
New-Item -ItemType File app/config/installed.lock
```

Linux / macOS:

```bash
touch app/config/installed.lock
```

**Step 5. Run Application**

```bash
php -S 127.0.0.1:8000 -t public
```

Buka:

```text
http://127.0.0.1:8000
```

---

## 🌐 Live Deployment

<p align="center">
  <a href="http://edu-core-smkn-1-takalar.page.gd">
    <img src="https://img.shields.io/badge/EDUCORE-LIVE_APPLICATION-2563EB?style=for-the-badge&logo=googlechrome&logoColor=white">
  </a>
</p>

**Production URL:**

http://edu-core-smkn-1-takalar.page.gd

Platform telah di-deploy menggunakan layanan hosting InfinityFree.

### Demo Account Information

Untuk kebutuhan pengujian, gunakan akun demo yang disiapkan oleh administrator.

| Role | Username | Password |
|---|---|---|
| Super Admin / TU | `admin@smkn1takalar.sch.id` | `password123` |
| Teacher | `guru@smkn1takalar.sch.id` | `password123` |
| Student | NISN akun demo | `password123` |

> ⚠️ **Security Notice:** Kredensial di atas hanya untuk demonstrasi. Jangan gunakan password default untuk akun produksi. Pastikan akun demo dibatasi, data siswa dilindungi, dan kredensial diganti sebelum sistem digunakan secara operasional.

---

## 🧪 Development & Customization

EduCore dirancang agar dapat dikembangkan lebih lanjut sesuai kebutuhan masing-masing institusi.

Beberapa area pengembangan yang dapat dilakukan:

- Penambahan modul akademik.
- Integrasi sistem PPDB.
- Pengembangan dashboard statistik.
- Integrasi notifikasi WhatsApp.
- Pengembangan API akademik.
- Integrasi sistem pembayaran sekolah.
- Pengembangan mobile application.
- Integrasi sistem sertifikasi kompetensi.
- Pengembangan laporan dan analitik pendidikan.

---

## 🔒 Data Privacy & Deployment Checklist

Sebelum melakukan deployment publik atau distribusi repositori:

- [ ] Hapus atau anonimisasi data pribadi siswa.
- [ ] Jangan mengunggah NISN, nomor telepon, dan informasi sensitif.
- [ ] Jangan menyimpan password produksi dalam repository.
- [ ] Pastikan file konfigurasi lokal masuk `.gitignore`.
- [ ] Batasi akses database dan backup SQL.
- [ ] Periksa izin akses file dan direktori.
- [ ] Gunakan HTTPS pada domain produksi.
- [ ] Nonaktifkan installer setelah instalasi selesai.
- [ ] Ganti seluruh kredensial akun demonstrasi.
- [ ] Uji keamanan autentikasi dan otorisasi setiap role.

---

## 🗺️ Project Roadmap

Pengembangan EduCore dapat diarahkan pada beberapa tahap berikut.

| Module | Development Direction |
|---|---|
| Academic System | Advanced academic analytics |
| Learning Management | Interactive learning tools |
| Teacher Portal | Teaching activity reporting |
| Student Portal | Improved learning experience |
| Parent Portal | Integrated notifications |
| Infrastructure | Improved cloud deployment |
| Mobile | Progressive Web App |
| Integration | External academic APIs |

---

## 🤝 Contributing

Kontribusi pengembangan sangat terbuka untuk membantu meningkatkan kualitas EduCore.

Developer yang ingin berkontribusi dapat mengikuti alur berikut:

1. Fork repository.
2. Buat branch pengembangan baru.
3. Implementasikan perubahan.
4. Lakukan pengujian.
5. Submit Pull Request.

```bash
git checkout -b feature/new-module

git add .

git commit -m "feat: add new academic module"

git push origin feature/new-module
```

---

## 📄 License & Copyright

**EduCore LMS — School Digital Ecosystem**

Dikembangkan untuk mendukung transformasi digital pendidikan vokasi di Indonesia.

Copyright © 2026 EduCore Systems Development.

Seluruh hak cipta dilindungi undang-undang.

Ketentuan penggunaan, distribusi, dan modifikasi mengikuti lisensi yang ditetapkan oleh pemilik repositori.

---

<p align="center">
  <strong>EDUCORE LMS</strong>
  <br>
  <sub>Empowering Education Through Integrated Technology.</sub>
  <br><br>
  <a href="http://edu-core-smkn-1-takalar.page.gd">Live Application</a>
  &nbsp;·&nbsp;
  <a href="https://github.com/itsrezz-hub/Learning-Managament-System">GitHub Repository</a>
  <br><br>
  <sub>Built for the Future of Vocational Education 🇮🇩</sub>
</p>
