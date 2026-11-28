<?php
// ========================================================
// SISTEM LMS & CMS SEKOLAH - DATABASE CONFIGURATION
// Mendukung MySQL / MariaDB (XAMPP) dengan fallback otomatis
// ========================================================

function getDB(): PDO {
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    if (file_exists(__DIR__ . '/config.local.php')) {
        require_once __DIR__ . '/config.local.php';
    }

    $dbHost = defined('DB_HOST') ? DB_HOST : (getenv('DB_HOST') ?: '127.0.0.1');
    $dbPort = defined('DB_PORT') ? DB_PORT : (getenv('DB_PORT') ?: '3306');
    $dbName = defined('DB_NAME') ? DB_NAME : (getenv('DB_NAME') ?: 'db_lms_sekolah');
    $dbUser = defined('DB_USER') ? DB_USER : (getenv('DB_USER') ?: 'root');
    $dbPass = defined('DB_PASS') ? DB_PASS : (getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');

    try {
        $dsn = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        $pdo = new PDO($dsn, $dbUser, $dbPass, $options);
        return $pdo;
    } catch (PDOException $e) {
        // Fallback SQLite lokal jika MySQL dihentikan
        $sqlitePath = __DIR__ . '/../../database/lms_fallback.sqlite';
        $dsn = "sqlite:" . $sqlitePath;
        $pdo = new PDO($dsn, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        return $pdo;
    }
}

/**
 * Memastikan setiap mata pelajaran kelas memiliki 16 sesi pertemuan akademik.
 * Jika belum ada, otomatis membuat ke-16 sesi dari Sesi 1 s.d. 16.
 */
function ensureClassSessions(int $classCourseId): array {
    if ($classCourseId <= 0) return [];
    $db = getDB();
    $stmtSessions = $db->prepare("SELECT * FROM class_sessions WHERE class_course_id = ? ORDER BY session_number ASC");
    $stmtSessions->execute([$classCourseId]);
    $sessions = $stmtSessions->fetchAll();

    if (empty($sessions)) {
        $stmtIns = $db->prepare("
            INSERT INTO class_sessions (class_course_id, session_number, title, topic_description, date)
            VALUES (?, ?, ?, ?, DATE_ADD(CURDATE(), INTERVAL ? WEEK))
        ");
        for ($i = 1; $i <= 16; $i++) {
            $title = ($i === 8) ? "Ujian Tengah Semester (UTS)" : (($i === 16) ? "Ujian Akhir Semester (UAS)" : "Pertemuan {$i}: Modul Materi Ke-{$i}");
            $desc = "Sesi tatap muka, diskusi studi kasus, dan praktikum pertemuan ke-{$i}";
            $stmtIns->execute([$classCourseId, $i, $title, $desc, $i]);
        }
        $stmtSessions->execute([$classCourseId]);
        $sessions = $stmtSessions->fetchAll();
    }

    return $sessions;
}
