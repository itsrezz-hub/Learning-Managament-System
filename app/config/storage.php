<?php
// app/config/storage.php
// Konfigurasi Penyimpanan Berkas LMS SMKN 1 Takalar
// Mendukung Local Storage & Cloudflare R2 (S3-Compatible Object Storage)

if (!defined('APP_INIT')) die('Direct access not permitted');

// Muat berkas .env lokal jika tersedia
$envFile = __DIR__ . '/../../.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) continue;
        if (strpos($line, '=') !== false) {
            list($key, $val) = explode('=', $line, 2);
            $key = trim($key);
            $val = trim($val, " \t\n\r\0\x0B\"'");
            if (!getenv($key)) {
                putenv("{$key}={$val}");
                $_ENV[$key] = $val;
            }
        }
    }
}

return [
    // Driver aktif: 'auto', 'r2', atau 'local'
    // 'auto': Jika kredensial R2 terisi, otomatis gunakan R2. Jika kosong, fallback ke local storage.
    'driver' => getenv('STORAGE_DRIVER') ?: 'auto',

    // Kredensial Cloudflare R2 (Bisa diset via environment variable atau langsung di sini)
    'r2' => [
        'account_id'        => getenv('R2_ACCOUNT_ID') ?: '',
        'access_key_id'    => getenv('R2_ACCESS_KEY_ID') ?: '',
        'secret_access_key'=> getenv('R2_SECRET_ACCESS_KEY') ?: '',
        'bucket_name'      => getenv('R2_BUCKET_NAME') ?: 'smkn1takalar-lms',
        // Domain publik R2 (Contoh: https://pub-xxxxxxxx.r2.dev atau https://cdn.smkn1takalar.sch.id)
        'public_url'       => getenv('R2_PUBLIC_URL') ?: '',
        'region'           => 'auto', // Cloudflare R2 selalu menggunakan 'auto'
    ],

    // Batasan Ukuran Berkas yang Masuk Akal (Sensible Limits)
    'limits' => [
        // Siswa: Max 15 MB (Sangat cukup untuk PDF 100 halaman, berkas Word, atau ZIP praktikum kode)
        'student_max_bytes' => 15 * 1024 * 1024, // 15 MB
        // Guru: Max 30 MB (Cukup untuk modul ajar 16 sesi, presentasi slide PPTX, PDF tebal)
        'teacher_max_bytes' => 30 * 1024 * 1024, // 30 MB
    ],

    // Whitelist Ekstensi File yang Diizinkan
    'allowed_extensions' => [
        // Dokumen Akademik
        'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'csv', 'rtf',
        // Arsip & Tugas Praktikum Pemrograman/Kejuruan
        'zip', 'rar', '7z', 'tar', 'gz',
        // Citra & Foto Lembar Tugas
        'jpg', 'jpeg', 'png', 'webp', 'svg',
    ],

    // Konfigurasi Kompresi Citra Otomatis (WebP Engine)
    'image_compression' => [
        'enabled'        => true,
        'max_dimension'  => 1600, // Lebar/tinggi maksimal dalam piksel (menjaga teks tetap tajam)
        'quality'        => 82,   // Kualitas WebP 82% (ukuran berkurang 90-95% tanpa distorsi teks)
    ],
];
