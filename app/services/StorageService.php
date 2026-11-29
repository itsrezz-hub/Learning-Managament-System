<?php
// app/services/StorageService.php
// Layanan Penyimpanan Terpadu LMS SMKN 1 Takalar
// Mendukung: Validasi Ketat, Kompresi Citra WebP Otomatis, Local Fallback, dan Cloudflare R2

if (!defined('APP_INIT')) die('Direct access not permitted');

class StorageService {
    private static ?array $config = null;

    /**
     * Muat konfigurasi storage
     */
    private static function getConfig(): array {
        if (self::$config === null) {
            self::$config = require __DIR__ . '/../config/storage.php';
        }
        return self::$config;
    }

    /**
     * Cek apakah Cloudflare R2 terkonfigurasi lengkap
     */
    public static function isR2Ready(): bool {
        $cfg = self::getConfig();
        $r2 = $cfg['r2'] ?? [];
        return !empty($r2['account_id']) && 
               !empty($r2['access_key_id']) && 
               !empty($r2['secret_access_key']) && 
               !empty($r2['bucket_name']);
    }

    /**
     * Tentukan driver yang aktif ('r2' atau 'local')
     */
    public static function getActiveDriver(): string {
        $cfg = self::getConfig();
        $preferred = $cfg['driver'] ?? 'auto';

        if ($preferred === 'r2') {
            return self::isR2Ready() ? 'r2' : 'local';
        }

        if ($preferred === 'auto') {
            return self::isR2Ready() ? 'r2' : 'local';
        }

        return 'local';
    }

    /**
     * Validasi berkas upload sebelum disimpan
     */
    public static function validate(array $file, string $role = 'STUDENT'): array {
        $cfg = self::getConfig();

        // 1. Cek status upload PHP
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            $errCode = $file['error'] ?? UPLOAD_ERR_NO_FILE;
            $msg = match ($errCode) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Ukuran berkas melebihi batas upload server (upload_max_filesize).',
                UPLOAD_ERR_PARTIAL => 'Berkas hanya terunggah sebagian. Silakan coba kembali.',
                UPLOAD_ERR_NO_FILE => 'Tidak ada berkas yang dipilih.',
                default => 'Terjadi kesalahan sistem saat mengunggah berkas (Kode: ' . $errCode . ').',
            };
            return ['valid' => false, 'error' => $msg];
        }

        $fileName = $file['name'] ?? '';
        $fileSize = $file['size'] ?? 0;
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        // 2. Cek apakah ada file video mentah besar
        $videoExtensions = ['mp4', 'mkv', 'avi', 'mov', 'webm', 'flv', 'wmv'];
        if (in_array($fileExt, $videoExtensions)) {
            return [
                'valid' => false,
                'error' => "⚠️ Berkas video (".strtoupper($fileExt).") tidak dapat diunggah langsung ke server LMS untuk menjaga kecepatan sistem. Silakan unggah rekaman video Anda ke Google Drive (Setel: Akses Siapa Saja) atau YouTube (Unlisted), lalu tempelkan tautannya pada kolom 'Tautan Repositori GitHub / Cloud Drive'."
            ];
        }

        // 3. Cek Whitelist Ekstensi
        $allowedExts = $cfg['allowed_extensions'] ?? [];
        if (!in_array($fileExt, $allowedExts)) {
            $allowedList = implode(', ', array_slice($allowedExts, 0, 10)) . '...';
            return [
                'valid' => false,
                'error' => "Format berkas '." . htmlspecialchars($fileExt) . "' tidak diizinkan! Format yang didukung: " . $allowedList
            ];
        }

        // 4. Cek Batasan Ukuran Berkas
        $maxBytes = ($role === 'TEACHER' || $role === 'ADMIN') 
            ? ($cfg['limits']['teacher_max_bytes'] ?? (30 * 1024 * 1024))
            : ($cfg['limits']['student_max_bytes'] ?? (15 * 1024 * 1024));

        if ($fileSize > $maxBytes) {
            $maxMb = round($maxBytes / (1024 * 1024));
            $actualMb = round($fileSize / (1024 * 1024), 1);
            return [
                'valid' => false,
                'error' => "Ukuran berkas terlalu besar ({$actualMb} MB)! Batas maksimal untuk " . ($role === 'TEACHER' ? 'Dewan Guru' : 'Siswa') . " adalah {$maxMb} MB. Untuk berkas besar, silakan simpan di Google Drive dan tempelkan link tautannya."
            ];
        }

        return ['valid' => true, 'extension' => $fileExt];
    }

    /**
     * Kompresi otomatis gambar HP ke WebP (Mengurangi 90-95% ukuran)
     */
    public static function compressImageIfNeeded(string $sourcePath, string $ext): array {
        $cfg = self::getConfig();
        $compressionCfg = $cfg['image_compression'] ?? [];

        if (empty($compressionCfg['enabled']) || !extension_loaded('gd')) {
            return ['path' => $sourcePath, 'extension' => $ext, 'compressed' => false];
        }

        $imageExtensions = ['jpg', 'jpeg', 'png'];
        if (!in_array(strtolower($ext), $imageExtensions)) {
            return ['path' => $sourcePath, 'extension' => $ext, 'compressed' => false];
        }

        // Buat resource gambar dengan GD
        $img = null;
        if ($ext === 'jpg' || $ext === 'jpeg') {
            $img = @imagecreatefromjpeg($sourcePath);
        } elseif ($ext === 'png') {
            $img = @imagecreatefrompng($sourcePath);
        }

        if (!$img) {
            return ['path' => $sourcePath, 'extension' => $ext, 'compressed' => false];
        }

        $origW = imagesx($img);
        $origH = imagesy($img);
        $maxDim = $compressionCfg['max_dimension'] ?? 1600;

        // Hitung skala resize jika melebihi batas dimensi maksimal
        $newW = $origW;
        $newH = $origH;
        if ($origW > $maxDim || $origH > $maxDim) {
            if ($origW >= $origH) {
                $newW = $maxDim;
                $newH = (int) round(($origH / $origW) * $maxDim);
            } else {
                $newH = $maxDim;
                $newW = (int) round(($origW / $origH) * $maxDim);
            }

            $resized = imagecreatetruecolor($newW, $newH);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $img, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
            imagedestroy($img);
            $img = $resized;
        }

        // Konversi ke WebP
        $targetWebpPath = tempnam(sys_get_temp_dir(), 'lms_webp_') . '.webp';
        $quality = $compressionCfg['quality'] ?? 82;
        $saved = imagewebp($img, $targetWebpPath, $quality);
        imagedestroy($img);

        if ($saved && file_exists($targetWebpPath)) {
            return ['path' => $targetWebpPath, 'extension' => 'webp', 'compressed' => true];
        }

        return ['path' => $sourcePath, 'extension' => $ext, 'compressed' => false];
    }

    /**
     * Upload berkas ke Cloudflare R2 menggunakan AWS Signature V4 murni
     */
    public static function uploadToR2(string $localFilePath, string $remoteKey, string $mimeType): array {
        $cfg = self::getConfig();
        $r2 = $cfg['r2'];

        $accountId = $r2['account_id'];
        $accessKey = $r2['access_key_id'];
        $secretKey = $r2['secret_access_key'];
        $bucket = $r2['bucket_name'];
        $region = $r2['region'] ?? 'auto';

        $host = "{$accountId}.r2.cloudflarestorage.com";
        $endpoint = "https://{$host}/{$bucket}/{$remoteKey}";

        $fileData = file_get_contents($localFilePath);
        $payloadHash = hash('sha256', $fileData);

        $amzDate = gmdate('Ymd\THis\Z');
        $dateStamp = gmdate('Ymd');

        // Canonical Request
        $canonicalUri = "/{$bucket}/{$remoteKey}";
        $canonicalHeaders = "host:{$host}\nx-amz-content-sha256:{$payloadHash}\nx-amz-date:{$amzDate}\n";
        $signedHeaders = "host;x-amz-content-sha256;x-amz-date";
        $canonicalRequest = "PUT\n{$canonicalUri}\n\n{$canonicalHeaders}\n{$signedHeaders}\n{$payloadHash}";

        // String to Sign
        $credentialScope = "{$dateStamp}/{$region}/s3/aws4_request";
        $stringToSign = "AWS4-HMAC-SHA256\n{$amzDate}\n{$credentialScope}\n" . hash('sha256', $canonicalRequest);

        // Signing Key
        $kSecret = 'AWS4' . $secretKey;
        $kDate = hash_hmac('sha256', $dateStamp, $kSecret, true);
        $kRegion = hash_hmac('sha256', $region, $kDate, true);
        $kService = hash_hmac('sha256', 's3', $kRegion, true);
        $kSigning = hash_hmac('sha256', 'aws4_request', $kService, true);

        $signature = hash_hmac('sha256', $stringToSign, $kSigning);

        $authorization = "AWS4-HMAC-SHA256 Credential={$accessKey}/{$credentialScope}, SignedHeaders={$signedHeaders}, Signature={$signature}";

        // Kirim via cURL
        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST => 'PUT',
            CURLOPT_POSTFIELDS => $fileData,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 60,
            CURLOPT_HTTPHEADER => [
                "Host: {$host}",
                "x-amz-content-sha256: {$payloadHash}",
                "x-amz-date: {$amzDate}",
                "Authorization: {$authorization}",
                "Content-Type: {$mimeType}",
            ]
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($httpCode >= 200 && $httpCode < 300) {
            $publicUrl = !empty($r2['public_url']) 
                ? rtrim($r2['public_url'], '/') . '/' . $remoteKey
                : "https://{$host}/{$bucket}/{$remoteKey}";

            return ['success' => true, 'url' => $publicUrl];
        }

        return [
            'success' => false, 
            'error' => "Gagal upload ke Cloudflare R2 (HTTP {$httpCode}): " . ($curlError ?: $response)
        ];
    }

    /**
     * Metode Eksekusi Utama: Upload berkas dari form input
     *
     * @param array $fileArray $_FILES['nama_field']
     * @param string $folder Subfolder ('submissions', 'modules', dll)
     * @param string $role 'STUDENT', 'TEACHER', 'ADMIN'
     * @return array ['success' => bool, 'url' => string, 'driver' => string, 'error' => string]
     */
    public static function processUpload(array $fileArray, string $folder = 'submissions', string $role = 'STUDENT'): array {
        // 1. Validasi
        $val = self::validate($fileArray, $role);
        if (!$val['valid']) {
            return ['success' => false, 'error' => $val['error']];
        }

        $ext = $val['extension'];
        $tmpPath = $fileArray['tmp_name'];
        $origName = basename($fileArray['name']);

        // 2. Kompresi gambar jika berupa foto HP
        $comp = self::compressImageIfNeeded($tmpPath, $ext);
        $uploadSourcePath = $comp['path'];
        $finalExt = $comp['extension'];

        // 3. Bentuk nama berkas acak yang bersih dan aman
        $safeBase = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', pathinfo($origName, PATHINFO_FILENAME));
        $uniqueName = date('Ymd_His') . '_' . substr(bin2hex(random_bytes(4)), 0, 8) . '_' . $safeBase . '.' . $finalExt;
        $remoteKey = trim($folder, '/') . '/' . $uniqueName;

        // 4. Tentukan Driver Penyimpanan
        $driver = self::getActiveDriver();

        if ($driver === 'r2') {
            $mimeType = mime_content_type($uploadSourcePath) ?: 'application/octet-stream';
            $r2Result = self::uploadToR2($uploadSourcePath, $remoteKey, $mimeType);

            // Bersihkan file kompresi sementara jika ada
            if ($comp['compressed'] && file_exists($uploadSourcePath)) {
                @unlink($uploadSourcePath);
            }

            if ($r2Result['success']) {
                return [
                    'success'       => true,
                    'url'           => $r2Result['url'],
                    'driver'        => 'r2',
                    'original_name' => $origName,
                    'is_compressed' => $comp['compressed'],
                ];
            }

            // Jika R2 gagal karena koneksi, fallback aman ke penyimpanan lokal
            error_log("StorageService: Gagal R2, fallback ke lokal: " . ($r2Result['error'] ?? ''));
        }

        // Dapatkan direktori penyimpanan uploads secara dinamis (mendukung shared hosting htdocs dan lokal)
        $baseUploadDir = self::getUploadsBasePath();
        $targetDir = rtrim($baseUploadDir, '/') . '/' . trim($folder, '/') . '/';
        if (!is_dir($targetDir)) {
            @mkdir($targetDir, 0777, true);
        }

        $targetPath = $targetDir . $uniqueName;
        $saved = false;

        if ($comp['compressed']) {
            $saved = copy($uploadSourcePath, $targetPath);
            @unlink($uploadSourcePath);
        } else {
            $saved = move_uploaded_file($uploadSourcePath, $targetPath);
        }

        if ($saved) {
            // Cermin berkas ke direktori alternatif (public/uploads <-> uploads) agar selalu dapat diakses
            $altDir = str_contains($targetDir, '/public/uploads/')
                ? str_replace('/public/uploads/', '/uploads/', $targetDir)
                : str_replace('/uploads/', '/public/uploads/', $targetDir);
            if (!is_dir($altDir)) {
                @mkdir($altDir, 0777, true);
            }
            if (is_dir($altDir)) {
                @copy($targetPath, $altDir . $uniqueName);
            }

            $localUrl = 'uploads/' . trim($folder, '/') . '/' . $uniqueName;
            return [
                'success'       => true,
                'url'           => $localUrl,
                'driver'        => 'local',
                'original_name' => $origName,
                'is_compressed' => $comp['compressed'],
            ];
        }

        return ['success' => false, 'error' => 'Gagal memindahkan berkas ke folder penyimpanan server.'];
    }

    /**
     * Dapatkan path fisik direktori uploads yang aktif di server
     */
    public static function getUploadsBasePath(): string {
        // 1. Cek dari folder script entry point (web request)
        if (!empty($_SERVER['SCRIPT_FILENAME'])) {
            $webRoot = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_FILENAME'])), '/');
            if (is_dir($webRoot . '/uploads')) {
                return $webRoot . '/uploads';
            }
        }

        // 2. Cek DOCUMENT_ROOT jika tersedia
        if (!empty($_SERVER['DOCUMENT_ROOT'])) {
            $docRoot = rtrim(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']), '/');
            if (is_dir($docRoot . '/uploads')) {
                return $docRoot . '/uploads';
            }
        }

        // 3. Fallback struktur direktori proyek
        $projectRoot = rtrim(str_replace('\\', '/', dirname(__DIR__, 2)), '/');
        if (is_dir($projectRoot . '/uploads')) {
            return $projectRoot . '/uploads';
        }
        if (is_dir($projectRoot . '/public/uploads')) {
            return $projectRoot . '/public/uploads';
        }

        return $projectRoot . '/uploads';
    }

    /**
     * Dapatkan URL unduh / lihat berkas (Presigned URL otomatis jika bucket R2 private)
     */
    public static function getFileUrl(?string $storedUrl, int $expiresSeconds = 3600): string {
        if (empty($storedUrl)) return '';

        $cfg = self::getConfig();
        $r2 = $cfg['r2'] ?? [];

        // Jika URL tersimpan adalah R2 endpoint internal
        if (strpos($storedUrl, 'r2.cloudflarestorage.com') !== false) {
            // Jika ada domain publik R2.dev yang dikonfigurasi, arahkan ke sana
            if (!empty($r2['public_url'])) {
                $bucket = $r2['bucket_name'];
                $pattern = "#https://[^/]+/{$bucket}/#";
                return preg_replace($pattern, rtrim($r2['public_url'], '/') . '/', $storedUrl);
            }

            // Jika belum ada public URL, buat Presigned GET URL otomatis!
            return self::createPresignedGetUrl($storedUrl, $expiresSeconds);
        }

        // Normalisasi path jika tersimpan dengan prefix 'public/'
        if (str_starts_with($storedUrl, 'public/uploads/')) {
            $storedUrl = substr($storedUrl, 7);
        }

        return $storedUrl;
    }

    /**
     * Buat Presigned URL GET bertanda tangan AWS SigV4 untuk Cloudflare R2
     */
    public static function createPresignedGetUrl(string $r2Url, int $expiresSeconds = 3600): string {
        $cfg = self::getConfig();
        $r2 = $cfg['r2'] ?? [];

        $accountId = $r2['account_id'] ?? '';
        $accessKey = $r2['access_key_id'] ?? '';
        $secretKey = $r2['secret_access_key'] ?? '';
        $bucket = $r2['bucket_name'] ?? '';
        $region = 'auto';

        if (empty($accountId) || empty($accessKey) || empty($secretKey)) {
            return $r2Url;
        }

        $parsed = parse_url($r2Url);
        $path = $parsed['path'] ?? '';
        $host = "{$accountId}.r2.cloudflarestorage.com";

        $amzDate = gmdate('Ymd\THis\Z');
        $dateStamp = gmdate('Ymd');

        $credential = "{$accessKey}/{$dateStamp}/{$region}/s3/aws4_request";
        $query = [
            'X-Amz-Algorithm' => 'AWS4-HMAC-SHA256',
            'X-Amz-Credential' => $credential,
            'X-Amz-Date' => $amzDate,
            'X-Amz-Expires' => $expiresSeconds,
            'X-Amz-SignedHeaders' => 'host',
        ];
        ksort($query);
        $canonicalQuery = http_build_query($query, '', '&', PHP_QUERY_RFC3986);

        $canonicalHeaders = "host:{$host}\n";
        $signedHeaders = "host";
        $payloadHash = 'UNSIGNED-PAYLOAD';

        $canonicalRequest = "GET\n{$path}\n{$canonicalQuery}\n{$canonicalHeaders}\n{$signedHeaders}\n{$payloadHash}";
        $stringToSign = "AWS4-HMAC-SHA256\n{$amzDate}\n{$dateStamp}/{$region}/s3/aws4_request\n" . hash('sha256', $canonicalRequest);

        $kSecret = 'AWS4' . $secretKey;
        $kDate = hash_hmac('sha256', $dateStamp, $kSecret, true);
        $kRegion = hash_hmac('sha256', $region, $kDate, true);
        $kService = hash_hmac('sha256', 's3', $kRegion, true);
        $kSigning = hash_hmac('sha256', 'aws4_request', $kService, true);

        $signature = hash_hmac('sha256', $stringToSign, $kSigning);

        return "https://{$host}{$path}?{$canonicalQuery}&X-Amz-Signature={$signature}";
    }
}
