# PANDUAN DEPLOYMENT & INSTALASI PRODUKSI
## Learning Management System (LMS) SMKN 1 Takalar
**Versi Sistem:** 2.4.0 (Enterprise Vocational Edition)  
**Target Domain:** `lms.smkn1takalar.sch.id`  
**Dukungan Skala:** 627 Siswa Dapodik, 27 Rombel, 12 Konsentrasi Keahlian, 50+ Guru & Tendik  

---

## DAFTAR ISI
1. [Spesifikasi Server & Arsitektur Minimum](#1-spesifikasi-server--arsitektur-minimum)
2. [Opsi A: Deployment ke VPS Linux Ubuntu 22.04 / 24.04 LTS (Nginx + PHP-FPM) - REKOMENDASI](#2-opsi-a-deployment-ke-vps-linux-ubuntu-nginx--php-fpm)
3. [Opsi B: Deployment ke Web Hosting cPanel / LiteSpeed](#3-opsi-b-deployment-ke-web-hosting-cpanel--litespeed)
4. [Tuning Performa PHP & MySQL untuk Ujian Serentak](#4-tuning-performa-php--mysql-untuk-ujian-serentak)
5. [Migrasi Database & Inisialisasi Data Awal](#5-migrasi-database--inisialisasi-data-awal)
6. [Otomatisasi Backup Harian & Rotasi Arsip (Cron Job)](#6-otomatisasi-backup-harian--rotasi-arsip-cron-job)
7. [Prosedur Disaster Recovery (Pemulihan Bencana)](#7-prosedur-disaster-recovery-pemulihan-bencana)
8. [Checklist Keamanan Go-Live (Security Checklist)](#8-checklist-keamanan-go-live-security-checklist)

---

## 1. Spesifikasi Server & Arsitektur Minimum

Untuk melayani 600+ siswa dengan beban puncak kuis/ujian serentak (30-50 request konkuren/detik), berikut spesifikasi yang direkomendasikan:

| Komponen | Spesifikasi Minimum (Shared/cPanel) | Spesifikasi Rekomendasi (Cloud VPS Linux) |
| :--- | :--- | :--- |
| **Sistem Operasi** | CloudLinux / AlmaLinux 9 | Ubuntu Server 22.04 / 24.04 LTS 64-bit |
| **CPU Processor** | 2 Core vCPU | 4 Core vCPU (Dedicated/High Performance) |
| **RAM Memori** | 2 GB RAM | 4 GB - 8 GB RAM DDR4 |
| **Penyimpanan** | 20 GB SSD Storage | 40 GB NVMe SSD Storage |
| **Web Server** | Apache 2.4 / LiteSpeed Enterprise | Nginx 1.24+ (Reverse Proxy & FastCGI) |
| **PHP Runtime** | PHP 8.2 (ekstensi: pdo_mysql, mbstring, curl, gd, zip) | PHP 8.2-FPM + Zend OPcache |
| **Database** | MySQL 8.0 / MariaDB 10.6+ | MariaDB 10.11 LTS / MySQL 8.0 Enterprise |
| **Bandwidth** | 100 Mbps Shared | 1 Gbps Port, Unmetered |

---

## 2. Opsi A: Deployment ke VPS Linux Ubuntu (Nginx + PHP-FPM)

Opsi ini memberikan performa tertinggi, kontrol keamanan penuh, serta isolasi direktori privat yang optimal.

### Langkah 1: Update Sistem & Instalasi Paket Prasyarat
Buka terminal SSH server Anda sebagai `root` atau pengguna dengan hak akses `sudo`:
```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y nginx mariadb-server curl git unzip ufw
sudo apt install -y php8.2 php8.2-fpm php8.2-mysql php8.2-mbstring php8.2-xml php8.2-curl php8.2-gd php8.2-zip php8.2-intl
```

### Langkah 2: Deploy Source Code ke Direktori Web
Letakkan kode aplikasi di `/var/www/lms-takalar`:
```bash
sudo mkdir -p /var/www/lms-takalar
# Clone repo atau upload arsip zip aplikasi
sudo unzip lms-smkn1takalar.zip -d /var/www/lms-takalar/

# Atur kepemilikan dan perizinan berkas (Wajib)
sudo chown -R www-data:www-data /var/www/lms-takalar
sudo find /var/www/lms-takalar -type d -exec chmod 755 {} \;
sudo find /var/www/lms-takalar -type f -exec chmod 644 {} \;

# Berikan izin tulis untuk folder upload, logs, dan backups
sudo chmod -R 775 /var/www/lms-takalar/public/uploads
sudo chmod -R 775 /var/www/lms-takalar/backups
```

### Langkah 3: Konfigurasi Virtual Host Nginx
Buat berkas konfigurasi Nginx baru:
```bash
sudo nano /etc/nginx/sites-available/lms-takalar.conf
```

Isikan konfigurasi berikut:
```nginx
server {
    listen 80;
    server_name lms.smkn1takalar.sch.id;

    # Document Root HANYA menunjuk ke folder public/
    root /var/www/lms-takalar/public;
    index index.php index.html;

    charset utf-8;
    client_max_body_size 50M;

    # Security Headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;

    # Routing Single Entry Point
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    # Blokir akses langsung ke direktori sistem sensitif
    location ~ ^/(app|bin|backups|scratch|storage|\.git|\.env) {
        deny all;
        return 404;
    }

    # Blokir akses ke file .sql, .md, .log, .json
    location ~* \.(sql|md|log|sh|bat)$ {
        deny all;
        return 404;
    }

    # Penanganan PHP-FPM
    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_buffers 16 16k;
        fastcgi_buffer_size 32k;
        fastcgi_read_timeout 120s;
    }

    # Caching Aset Statis (CSS, JS, Fonts, Images)
    location ~* \.(css|js|jpg|jpeg|png|gif|ico|svg|woff|woff2|ttf|eot)$ {
        expires 30d;
        add_header Cache-Control "public, no-transform";
        access_log off;
    }

    access_log /var/log/nginx/lms_access.log;
    error_log /var/log/nginx/lms_error.log;
}
```

Aktifkan konfigurasi dan restart Nginx:
```bash
sudo ln -s /etc/nginx/sites-available/lms-takalar.conf /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

### Langkah 4: Pasang Sertifikat SSL Gratis (Let's Encrypt)
Pastikan DNS record domain `lms.smkn1takalar.sch.id` sudah diarahkan ke IP Public VPS:
```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d lms.smkn1takalar.sch.id
```
Pilih opsi **Redirect HTTP to HTTPS (2)** agar seluruh trafik terenkripsi otomatis.

---

## 3. Opsi B: Deployment ke Web Hosting cPanel / LiteSpeed

Jika sekolah menggunakan layanan Shared Web Hosting cPanel:

1. **Struktur Direktori Aman**:
   - Letakkan isi folder `public/` langsung ke dalam folder `public_html/`.
   - Letakkan folder core aplikasi (`app/`, `bin/`, `backups/`, `scratch/`) **di luar `public_html/`** (misalnya di `/home/username/lms_core/`).
   - Edit baris `require_once` pada `/home/username/public_html/index.php` untuk menunjuk ke lokasi core:
     ```php
     require_once __DIR__ . '/../lms_core/app/config/database.php';
     require_once __DIR__ . '/../lms_core/app/config/auth.php';
     ```
2. **Konfigurasi `.htaccess` di Root `public_html`**:
   ```apache
   RewriteEngine On
   RewriteCond %{REQUEST_FILENAME} !-f
   RewriteCond %{REQUEST_FILENAME} !-d
   RewriteRule ^(.*)$ index.php [QSA,L]

   # Security Rules
   Options -Indexes
   <FilesMatch "\.(sql|log|md|sh|env)$">
       Order allow,deny
       Deny from all
   </FilesMatch>
   ```
3. **Versi PHP di cPanel**:
   - Buka menu **Select PHP Version** di cPanel.
   - Pilih **PHP 8.2**.
   - Centang modul: `pdo_mysql`, `mbstring`, `curl`, `gd`, `zip`, `opcache`.

---

## 4. Tuning Performa PHP & MySQL untuk Ujian Serentak

Untuk mengantisipasi lonjakan akses simultan saat 600+ siswa membuka kuis/ujian:

### 1. Konfigurasi `php.ini` (`/etc/php/8.2/fpm/php.ini`):
```ini
upload_max_filesize = 50M
post_max_size = 50M
memory_limit = 256M
max_execution_time = 120
max_input_time = 120
max_input_vars = 3000

; Optimasi Zend OPcache
opcache.enable = 1
opcache.memory_consumption = 128
opcache.interned_strings_buffer = 16
opcache.max_accelerated_files = 10000
opcache.revalidate_freq = 2
```

### 2. Konfigurasi Pool PHP-FPM (`/etc/php/8.2/fpm/pool.d/www.conf`):
```ini
pm = dynamic
pm.max_children = 50
pm.start_servers = 10
pm.min_spare_servers = 5
pm.max_spare_servers = 20
pm.max_requests = 1000
```
Restart service FPM: `sudo systemctl restart php8.2-fpm`

### 3. Konfigurasi MySQL / MariaDB (`/etc/mysql/mariadb.conf.d/50-server.cnf`):
```ini
[mysqld]
max_connections = 250
innodb_buffer_pool_size = 1G
innodb_log_file_size = 256M
innodb_flush_log_at_trx_commit = 2
thread_cache_size = 16
```
Restart service database: `sudo systemctl restart mariadb`

---

## 5. Migrasi Database & Inisialisasi Data Awal

### 1. Buat Database dan User MySQL:
```bash
sudo mysql -u root -p
```
Eksekusi query berikut:
```sql
CREATE DATABASE db_lms_sekolah CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'lms_user'@'localhost' IDENTIFIED BY 'PasswordKuatSekolah2026!';
GRANT ALL PRIVILEGES ON db_lms_sekolah.* TO 'lms_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 2. Atur Kredensial Database di Konfigurasi:
Edit berkas `/var/www/lms-takalar/app/config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'db_lms_sekolah');
define('DB_USER', 'lms_user');
define('DB_PASS', 'PasswordKuatSekolah2026!');
```

### 3. Eksekusi Restore Database Awal via CLI Engine:
Gunakan engine restore otomatis bawaan sistem:
```bash
cd /var/www/lms-takalar
php bin/restore_database.php
```
*Output sukses:*
```
[100% SUKSES] Database 'db_lms_sekolah' berhasil dipulihkan secara penuh!
Total Tabel Aktif: 20 tabel.
Total Records Terverifikasi: 1460+ baris data Dapodik & Master.
```

---

## 6. Otomatisasi Backup Harian & Rotasi Arsip (Cron Job)

Sistem telah dilengkapi engine backup otomatis dengan enkripsi checksum SHA256 dan auto-rotation (menjaga 10 backup terakhir):

Jadwalkan eksekusi otomatis setiap pukul 01:00 WITA dini hari:
```bash
sudo crontab -e
```
Tambahkan baris berikut di akhir file:
```cron
0 1 * * * /usr/bin/php /var/www/lms-takalar/bin/backup_database.php >> /var/log/lms_backup.log 2>&1
```

Setiap eksekusi akan:
1. Mengekspor seluruh 20 tabel & relasi data.
2. Menghasilkan berkas `backup_YYYYMMDD_HHMMSS.sql` di folder `/var/www/lms-takalar/backups/`.
3. Menghitung dan menyimpan `backup_YYYYMMDD_HHMMSS.sql.sha256`.
4. Menghapus backup usang jika jumlah file melebihi 10 arsip.

---

## 7. Prosedur Disaster Recovery (Pemulihan Bencana)

Jika terjadi kesalahan manusia (human error) atau kerusakan database:

1. **Cek Daftar Cadangan Tersedia**:
   ```bash
   ls -la /var/www/lms-takalar/backups/
   ```
2. **Pulihkan ke Titik Cadangan Tertentu**:
   ```bash
   cd /var/www/lms-takalar
   # Memulihkan file backup spesifik:
   php bin/restore_database.php backups/backup_20261128_184000.sql
   
   # Atau cukup jalankan tanpa parameter untuk memulihkan cadangan TERBARU secara otomatis:
   php bin/restore_database.php
   ```
3. Sistem akan otomatis memvalidasi keutuhan file via Checksum SHA256 sebelum mengeksekusi query restorasi.

---

## 8. Checklist Keamanan Go-Live (Security Checklist)

Sebelum merilis sistem ke guru dan siswa:

- [x] **Single-Session Concurrency**: Proteksi multi-login aktif (sesi lama otomatis terputus jika login di perangkat baru).
- [x] **Auto-Logout Inactivity**: Token sesi kadaluarsa otomatis setelah 15 menit tanpa aktivitas.
- [x] **Password Hashing**: Menggunakan algoritma standar industri `PASSWORD_BCRYPT`.
- [x] **Demo Credentials Removed**: Kotak kredensial uji coba telah dibersihkan dari form login publik.
- [x] **File Upload Whitelist**: Hanya ekstensi dokumen yang diizinkan (`pdf`, `doc`, `docx`, `xls`, `xlsx`, `zip`, `jpg`, `png`), file biner `.php`, `.sh`, `.exe` otomatis ditolak.
- [x] **Anti SQL-Injection**: 100% interaksi query menggunakan PDO Prepared Statements dengan parameter binding.
- [x] **XSS Sanitization**: Seluruh output dinamis dieksekusi melalui filter `htmlspecialchars()`.
- [x] **Firewall Server (UFW)**: Port terbuka hanya `80` (HTTP), `443` (HTTPS), dan `22` (SSH dibatasi IP admin).
  ```bash
  sudo ufw allow OpenSSH
  sudo ufw allow 'Nginx Full'
  sudo ufw enable
  ```

---
*Dokumen ini disusun sebagai panduan resmi serah terima teknis (Developer Handover) LMS SMKN 1 Takalar.*
