<?php
// app/config/storage.php
// Konfigurasi Penyimpanan Berkas LMS SMKN 1 Takalar
// Mendukung Cloudflare R2 (Utama) & Local Storage (Cadangan Otomatis)

if (!defined('APP_INIT')) die('Direct access not permitted');

// 1. Baca berkas .env secara langsung (independen dari putenv yang dimatikan di shared hosting)
$env = [];
$envCandidates = [
    __DIR__ . '/../../.env',
    __DIR__ . '/../.env',
    __DIR__ . '/.env',
    (!empty($_SERVER['DOCUMENT_ROOT']) ? rtrim(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']), '/') . '/.env' : ''),
    (!empty($_SERVER['SCRIPT_FILENAME']) ? rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_FILENAME'])), '/') . '/.env' : ''),
];

foreach ($envCandidates as $candidate) {
    if (!empty($candidate) && file_exists($candidate) && is_readable($candidate)) {
        $lines = file($candidate, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) continue;
            if (strpos($line, '=') !== false) {
                list($key, $val) = explode('=', $line, 2);
                $key = trim($key);
                $val = trim($val, " \t\n\r\0\x0B\"'");
                if (!isset($env[$key])) {
                    $env[$key] = $val;
                }
                @putenv("{$key}={$val}");
                $_ENV[$key] = $val;
            }
        }
        break;
    }
}

// Helper untuk membaca nilai env dengan aman
$getEnvVal = function(string $key, string $default = '') use ($env): string {
    if (isset($env[$key]) && $env[$key] !== '') {
        return (string)$env[$key];
    }
    $sysVal = getenv($key);
    if ($sysVal !== false && $sysVal !== '') {
        return (string)$sysVal;
    }
    if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
        return (string)$_ENV[$key];
    }
    return $default;
};

return [
    // Driver aktif: 'r2' (Cloudflare R2 Object Storage)
    'driver' => $getEnvVal('STORAGE_DRIVER', 'r2'),

    // Kredensial Cloudflare R2
    'r2' => [
        'account_id'        => $getEnvVal('R2_ACCOUNT_ID', '074b14dd046cebead6f236f5ab9712e1'),
        'access_key_id'    => $getEnvVal('R2_ACCESS_KEY_ID', '0c7eaf2234a0806605d507b13445507c'),
        'secret_access_key'=> $getEnvVal('R2_SECRET_ACCESS_KEY', '867b1c8b1a4c594ce9915282e8393f5be77add4792d0b45985fa6fed25282faa'),
        'bucket_name'      => $getEnvVal('R2_BUCKET_NAME', 'smkn1takalar-lms'),
        // Domain publik R2 jika diaktifkan (opsional, jika kosong sistem menggunakan AWS4 Presigned URL otomatis)
        'public_url'       => $getEnvVal('R2_PUBLIC_URL', ''),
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
