# PANDUAN LENGKAP HOSTING GRATIS LMS SMKN 1 TAKALAR
## Menggunakan Layanan Cloud Hosting InfinityFree (100% Free Lifetime)
**Target Aplikasi:** Learning Management System (LMS) SMK Negeri 1 Takalar (PHP 8.2 + MySQL)  
**Estimasi Waktu Pengerjaan:** 5 - 10 Menit  
**Biaya:** Rp 0,- (Gratis Selamanya, Tanpa Kartu Kredit)  

---

## MENGAPA INFINITYFREE?
1. **Dukungan PHP 8.2 & MySQL Penuh:** Kompatibel 100% dengan native engine LMS SMKN 1 Takalar.
2. **Subdomain Gratis Aktif Seketika:** Contoh: `https://lms-smkn1takalar.infinityfreeapp.com` atau `https://smkn1takalar.rf.gd`.
3. **Penyimpanan & Bandwidth Tak Terbatas:** Cukup untuk menampung seluruh berkas modul dan 627 data siswa.
4. **Dilengkapi Control Panel (vPanel) & phpMyAdmin:** Memudahkan impor database 1-klik.
5. **Sertifikat SSL (HTTPS) Gratis:** Koneksi web terenkripsi otomatis dengan gembok hijau aman.

---

## BERKAS YANG TELAH DISIAPKAN DI KOMPUTER ANDA
Seluruh berkas siap pakai telah dibuat dan tersedia di folder proyek Anda:
1. 📦 **Paket Berkas Siap Upload:** [lms-smkn1takalar-production.zip](file:///c:/Users/DAC/Downloads/COURSE&LEARNING%20MANAGEMENT%20SYSTEM/lms-smkn1takalar-production.zip)
2. 🗄️ **Database Siap Impor:** [database_lms_smkn1takalar.sql](file:///c:/Users/DAC/Downloads/COURSE&LEARNING%20MANAGEMENT%20SYSTEM/database_lms_smkn1takalar.sql) (20 tabel lengkap dengan data 627 siswa Dapodik).
3. 🔑 **Template Konfigurasi DB:** [app/config/config.local.example.php](file:///c:/Users/DAC/Downloads/COURSE&LEARNING%20MANAGEMENT%20SYSTEM/app/config/config.local.example.php)
4. 🔐 **Tabel Kredensial Login Akun:** [KREDENSIAL_AKUN_SMKN1_TAKALAR.md](file:///c:/Users/DAC/Downloads/COURSE&LEARNING%20MANAGEMENT%20SYSTEM/KREDENSIAL_AKUN_SMKN1_TAKALAR.md)

---

## PANDUAN LANGKAH DEMI LANGKAH (STEP-BY-STEP)

### LANGKAH 1: Buat Akun Gratis di InfinityFree
1. Buka browser dan kunjungi: **[https://www.infinityfree.com](https://www.infinityfree.com)**
2. Klik tombol **"Register"** atau **"Sign Up Now"**.
3. Masukkan alamat email aktif Anda dan buat password, lalu centang syarat ketentuan.
4. Buka email Anda, lalu klik tautan verifikasi yang dikirimkan oleh InfinityFree.

---

### LANGKAH 2: Buat Hosting Account & Pilih Subdomain Gratis
1. Di halaman utama dashboard InfinityFree, klik tombol **"Create Account"** (+).
2. Pada pilihan domain:
   - Pilih **Domain Type:** `Custom Domain` (jika punya domain sekolah sendiri) atau **`Free Subdomain`** (rekomendasi).
   - Masukkan nama subdomain yang diinginkan pada kolom *Subdomain*, contoh:
     `lms-smkn1takalar`
   - Pilih ekstensi domain di sebelah kanannya, misalnya: `.infinityfreeapp.com` atau `.rf.gd`.
   - Klik tombol **"Check Availability"**.
3. Jika tersedia, buat label akun (misal: `LMS SMKN 1 Takalar`). Password akun bisa dibiarkan terisi otomatis.
4. Klik tombol **"Create Account"**.

---

### LANGKAH 3: Catat Kredensial MySQL Database
1. Klik akun hosting yang baru saja dibuat.
2. Di halaman ringkasan akun (*Account Details*), cari panel **"MySQL Details"**:
   - **MySQL Hostname:** *(Contoh: `sql304.infinityfree.com`)*
   - **MySQL Username:** *(Contoh: `if0_38123456`)*
   - **MySQL Password:** *(Klik ikon mata atau 'Show' untuk melihat password)*
3. Sekarang, buat database MySQL baru:
   - Klik tombol **"Control Panel" (vPanel)**.
   - Jika muncul persetujuan "Notice", klik **"I Approve"**.
   - Cari dan klik menu **"MySQL Databases"**.
   - Pada kolom *Create New Database*, ketik nama database misalnya: `db_lms`
   - Klik **"Create Database"**.
   - Nama database lengkap Anda akan menjadi format: `if0_38123456_db_lms`. Catat nama ini!

---

### LANGKAH 4: Impor Database `database_lms_smkn1takalar.sql` via phpMyAdmin
1. Kembali ke Control Panel (vPanel) InfinityFree.
2. Cari dan klik menu **"phpMyAdmin"**.
3. Pada baris database yang baru Anda buat (`if0_38123456_db_lms`), klik tombol **"Connect phpMyAdmin"**.
4. Jendela phpMyAdmin akan terbuka. Pastikan nama database Anda di panel sebelah kiri telah terpilih.
5. Klik tab menu **"Import"** di bilah atas.
6. Klik tombol **"Choose File" / "Pilih Berkas"**, lalu arahkan ke berkas:
   `C:\Users\DAC\Downloads\COURSE&LEARNING MANAGEMENT SYSTEM\database_lms_smkn1takalar.sql`
7. Biarkan opsi lainnya default, lalu gulir ke bawah dan klik tombol **"Import"** (atau **"Go"**).
8. Tunggu beberapa detik sampai muncul notifikasi hijau:  
   *`Import has been successfully finished, 75 queries executed.`*  
   *(Seluruh 20 tabel sistem pembelajaran telah aktif di server cloud!)*

---

### LANGKAH 5: Atur Kredensial Database di Proyek
1. Di folder komputer Anda, buka folder `app/config/`.
2. Salin berkas `config.local.example.php` dan beri nama baru: `config.local.php`.
3. Buka `config.local.php` dengan Notepad atau editor teks, lalu isi sesuai data yang Anda catat pada Langkah 3:
   ```php
   <?php
   define('DB_HOST', 'sql304.infinityfree.com'); // Sesuaikan dengan MySQL Hostname Anda
   define('DB_PORT', '3306');
   define('DB_NAME', 'if0_38123456_db_lms');    // Sesuaikan dengan nama DB lengkap Anda
   define('DB_USER', 'if0_38123456');           // Sesuaikan dengan MySQL Username Anda
   define('DB_PASS', 'PasswordVpanelAnda');     // Password vPanel Anda
   ```
4. Simpan berkas `config.local.php`.

---

### LANGKAH 6: Upload Berkas Aplikasi ke Folder `htdocs`
Ada dua cara mudah untuk mengunggah berkas:

#### Cara A: Menggunakan Online File Manager (Paling Praktis)
1. Di Control Panel InfinityFree, klik menu **"Online File Manager"**.
2. Masuk ke folder **`htdocs/`** dengan klik ganda.
3. Hapus berkas default yang ada di dalam `htdocs/` (misalnya `index2.html` atau `DO NOT UPLOAD FILES HERE`).
4. Ekstrak isi berkas [lms-smkn1takalar-production.zip](file:///c:/Users/DAC/Downloads/COURSE&LEARNING%20MANAGEMENT%20SYSTEM/lms-smkn1takalar-production.zip) di komputer Anda, lalu upload seluruh folder (`app`, `public`, `bin`, `index.php`, `.htaccess`) ke dalam `htdocs/`.
5. Pastikan berkas `config.local.php` yang baru saja Anda buat di Langkah 5 juga terunggah ke dalam `htdocs/app/config/`.

#### Cara B: Menggunakan FileZilla (FTP)
Jika koneksi internet Anda membutuhkan upload resume yang stabil:
- Host FTP: `ftpupload.net`
- Port: `21`
- Username & Password: Gunakan username & password akun InfinityFree Anda.
- Upload seluruh isi proyek ke folder remote `/htdocs/`.

---

### LANGKAH 7: Mengaktifkan SSL HTTPS Gratis (Gembok Hijau)
1. Di dashboard InfinityFree, klik menu **"Free SSL Certificates"**.
2. Klik tombol **"New SSL Certificate"**.
3. Pilih domain/subdomain yang tadi Anda buat (misal: `lms-smkn1takalar.infinityfreeapp.com`).
4. Pilih provider: **Let's Encrypt** atau **ZeroSSL** (Recommended: Let's Encrypt).
5. Klik **"Create Order"** → Klik **"Setup CNAME Records Automatically"**.
6. Tunggu beberapa menit hingga status menjadi *Ready*, lalu klik **"Install SSL Certificate Automatically"**.
7. Website Anda kini aman terenkripsi dengan sertifikat HTTPS resmi!

---

### LANGKAH 8: Selesai! Akses & Uji Coba Website Online
Buka browser dari laptop, tablet, atau smartphone Anda:
🔗 **`https://lms-smkn1takalar.infinityfreeapp.com`**

1. **Halaman Publik**: Portal resmi sekolah, profil 12 kejuruan, dan visi-misi akan tampil cepat.
2. **Login Admin TU**:
   - Username: `admin`
   - Password: `password123`
3. **Login Guru Pengampu**:
   - Username: `hasanuddin` *(Guru TJKT)*
   - Password: `password123`
4. **Login Siswa Rombel**:
   - Username: `andi.pratama` *(Siswa XII TJKT 1)*
   - Password: `password123`
5. **Login Orang Tua / Wali**:
   - Username: `wali.andi`
   - Password: `password123`

---
*Dokumen ini disusun untuk memastikan proses hosting LMS SMKN 1 Takalar berjalan lancar, mandiri, dan bebas biaya.*
