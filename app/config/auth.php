<?php
// ========================================================
// SISTEM LMS & CMS SEKOLAH - AUTHENTICATION & RBAC HELPER
// SMKN 1 TAKALAR - STRICT SECURITY & TIMEOUT ENFORCEMENT
// ========================================================

date_default_timezone_set('Asia/Jakarta');

// Versi sistem keamanan autentikasi (mengeliminasi semua sesi lawas)
define('AUTH_SYSTEM_VERSION', '2026.11.28.v4');

// Durasi batas inaktif sesi (15 Menit = 900 Detik)
define('SESSION_IDLE_TIMEOUT', 900);

if (session_status() === PHP_SESSION_NONE) {
    // Pengaturan Keamanan Cookie Sesi PHP
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_samesite', 'Lax');
    ini_set('session.gc_maxlifetime', '1800'); // 30 menit server garbage collection
    session_start();
}

require_once __DIR__ . '/database.php';

// Invalidation Check 1: Hapus sesi lawas tanpa verifikasi keamanan baru
if (!empty($_SESSION['user']) && (empty($_SESSION['auth_version']) || $_SESSION['auth_version'] !== AUTH_SYSTEM_VERSION)) {
    logoutUser();
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    setFlash('info', 'Pembaruan Keamanan Sistem: Sesi lawas Anda telah diakhiri. Silakan masukkan kata sandi resmi Anda untuk melanjutkan.');
}

// Invalidation Check 2: Batas Waktu Inaktivitas Sesi (Auto-Logout 15 Menit Tanpa Aktivitas)
if (!empty($_SESSION['user'])) {
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_IDLE_TIMEOUT)) {
        $uid = (int)($_SESSION['user']['id'] ?? 0);
        $tok = $_SESSION['session_token'] ?? '';
        if ($uid > 0 && !empty($tok)) {
            try {
                $db = getDB();
                $db->prepare("UPDATE users SET current_session_token = NULL WHERE id = ? AND current_session_token = ?")->execute([$uid, $tok]);
            } catch (Exception $e) {}
        }
        logoutUser();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['kick_reason'] = 'timeout';
        setFlash('error', 'Sesi Kedaluwarsa: Sesi Anda telah berakhir secara otomatis karena tidak ada aktivitas selama 15 menit. Silakan masuk kembali.');
        header("Location: index.php?page=login&reason=timeout");
        exit;
    }
    // Perbarui penanda waktu aktivitas terakhir
    $_SESSION['last_activity'] = time();
}

/**
 * Mendapatkan data pengguna yang sedang login dengan verifikasi langsung ke database
 * Memeriksa status keaktifan akun serta mendeteksi Login Ganda (Single Session Concurrency)
 */
function currentUser(): ?array {
    if (empty($_SESSION['user']['id'])) {
        return null;
    }

    // Cache per-request agar tidak membebani query database berulang
    static $cachedUser = null;
    if ($cachedUser !== null) {
        return $cachedUser;
    }

    try {
        $db = getDB();
        $stmt = $db->prepare("SELECT id, name, email, role, is_active, avatar_url, phone_number, current_session_token FROM users WHERE id = ? LIMIT 1");
        $stmt->execute([$_SESSION['user']['id']]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Jika akun di database tidak ditemukan atau dinonaktifkan
        if (!$row || (int)$row['is_active'] !== 1) {
            logoutUser();
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            setFlash('error', 'Status akun tidak valid atau dinonaktifkan oleh administrator. Silakan hubungi Tata Usaha.');
            header("Location: index.php?page=login");
            exit;
        }

        // DETEKSI LOGIN GANDA DI PERANGKAT KEDUA (CONCURRENT LOGIN DETECTOR)
        // Jika token sesi di database berbeda dari token di sesi lokal, berarti akun telah login di perangkat/jendela lain
        $dbSessionToken = $row['current_session_token'] ?? null;
        $localSessionToken = $_SESSION['session_token'] ?? null;

        if (!empty($dbSessionToken) && !empty($localSessionToken) && !hash_equals($dbSessionToken, $localSessionToken)) {
            logoutUser();
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['kick_reason'] = 'concurrent_login';
            setFlash('error', 'Sesi Berakhir: Akun Anda baru saja masuk di perangkat atau peramban lain. Sesuai protokol keamanan, sesi di perangkat ini telah diakhiri secara otomatis.');
            header("Location: index.php?page=login&reason=concurrent_login");
            exit;
        }

        // Sinkronkan data sesi dengan data resmi database
        $_SESSION['user']['role'] = $row['role'];
        $_SESSION['user']['name'] = $row['name'];
        $_SESSION['user']['email'] = $row['email'];
        $_SESSION['user']['avatar_url'] = $row['avatar_url'] ?? 'assets/img/avatar-default.png';
        $_SESSION['user']['phone_number'] = $row['phone_number'] ?? '';

        $cachedUser = $_SESSION['user'];
        return $cachedUser;
    } catch (Exception $e) {
        return $_SESSION['user'] ?? null;
    }
}

/**
 * Memeriksa apakah pengguna memiliki sesi login aktif yang sah
 */
function isLoggedIn(): bool {
    $user = currentUser();
    return !empty($user) && !empty($_SESSION['auth_verified_at']);
}

/**
 * Wajibkan autentikasi login sebelum mengakses halaman
 */
function requireAuth() {
    if (!isLoggedIn()) {
        setFlash('error', 'Akses Terproteksi: Halaman ini memerlukan autentikasi resmi. Silakan masukkan email dan kata sandi Anda.');
        header("Location: index.php?page=login");
        exit;
    }
}

/**
 * Wajibkan role tertentu (misal: ADMIN, TEACHER, STUDENT)
 */
function requireRole($roles) {
    requireAuth();
    if (is_string($roles)) {
        $roles = [$roles];
    }
    $user = currentUser();
    if (!$user || !in_array($user['role'], $roles, true)) {
        setFlash('error', 'Peringatan Hak Akses: Anda tidak memiliki izin untuk mengakses halaman tersebut.');
        redirectToDashboard($user['role'] ?? 'LOGIN');
        exit;
    }
}

/**
 * Mengarahkan pengguna ke dashboard yang sesuai dengan role resminya
 */
function redirectToDashboard(string $role) {
    switch ($role) {
        case 'STUDENT':
            header("Location: index.php?page=student_dashboard");
            break;
        case 'TEACHER':
            header("Location: index.php?page=teacher_dashboard");
            break;
        case 'ADMIN':
            header("Location: index.php?page=admin_dashboard");
            break;
        case 'PARENT':
            header("Location: index.php?page=parent_dashboard");
            break;
        default:
            header("Location: index.php?page=login");
            break;
    }
    exit;
}

/**
 * Melakukan proses registrasi sesi login yang aman dengan regenerasi Session ID
 * Menghasilkan unique session_token dan memperbarui ke database users
 */
function loginUser(array $user) {
    // Regenerasi Session ID untuk menangkal Session Fixation Attacks
    if (!headers_sent() && session_status() === PHP_SESSION_ACTIVE) {
        session_regenerate_id(true);
    }

    // Buat token sesi acak unik 64 karakter heksadesimal
    $sessionToken = bin2hex(random_bytes(32));

    $_SESSION['auth_version'] = AUTH_SYSTEM_VERSION;
    $_SESSION['auth_verified_at'] = time();
    $_SESSION['last_activity'] = time();
    $_SESSION['login_time'] = time();
    $_SESSION['session_token'] = $sessionToken;

    $_SESSION['user'] = [
        'id' => (int)$user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'role' => $user['role'],
        'avatar_url' => $user['avatar_url'] ?? 'assets/img/avatar-default.png',
        'phone_number' => $user['phone_number'] ?? '',
    ];

    // Sidik jari browser untuk keamanan tambahan
    $_SESSION['user_fingerprint'] = hash('sha256', ($_SERVER['HTTP_USER_AGENT'] ?? ''));

    // Daftarkan token sesi aktif ke database (menginvalisir sesi di perangkat lain)
    try {
        $db = getDB();
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $device = substr($_SERVER['HTTP_USER_AGENT'] ?? 'Perangkat Browser', 0, 255);
        $stmt = $db->prepare("
            UPDATE users 
            SET current_session_token = ?,
                last_login_at = NOW(),
                last_activity_at = NOW(),
                last_login_ip = ?,
                last_login_device = ?
            WHERE id = ?
        ");
        $stmt->execute([$sessionToken, $ip, $device, (int)$user['id']]);
    } catch (Exception $e) {}
}

/**
 * Membersihkan seluruh sesi dan menghapus cookie secara menyeluruh
 */
function logoutUser() {
    $uid = (int)($_SESSION['user']['id'] ?? 0);
    $tok = $_SESSION['session_token'] ?? '';

    if ($uid > 0 && !empty($tok)) {
        try {
            $db = getDB();
            $db->prepare("UPDATE users SET current_session_token = NULL WHERE id = ? AND current_session_token = ?")->execute([$uid, $tok]);
        } catch (Exception $e) {}
    }

    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
}

function switchRole(string $targetRole) {
    setFlash('error', 'Fitur peralihan role cepat dinonaktifkan demi keamanan. Silakan login menggunakan akun resmi Anda.');
    header("Location: index.php?page=login");
    exit;
}

function setFlash(string $type, string $message) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['flash'] = [
        'type' => $type, // 'success', 'error', 'info', 'warning'
        'message' => $message
    ];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCsrfToken(?string $token): bool {
    return !empty($token) && hash_equals($_SESSION['csrf_token'] ?? '', $token);
}
