<?php
// bin/backup_database.php
// Script Pencadangan Database Otomatis (Automatic MySQL Database Backup Engine)
// LMS & CMS Terpadu SMK Negeri 1 Takalar

define('APP_INIT', true);
require_once __DIR__ . '/../app/config/database.php';

date_default_timezone_set('Asia/Jakarta');

$backupDir = __DIR__ . '/../backups/';
if (!is_dir($backupDir)) {
    mkdir($backupDir, 0755, true);
    // Tambahkan file .htaccess untuk keamanan agar berkas backup tidak bisa diakses publik langsung via URL
    file_put_contents($backupDir . '.htaccess', "Deny from all\n");
}

$db = getDB();
$dbName = 'db_lms_sekolah';
$timestamp = date('Y-m-d_His');
$filename = "backup_db_lms_sekolah_{$timestamp}.sql";
$filepath = $backupDir . $filename;

echo "========================================================================\n";
echo " PUSAT PENCADANGAN DATABASE (MYSQL BACKUP ENGINE)\n";
echo " UPT SMK NEGERI 1 TAKALAR\n";
echo "========================================================================\n";
echo "Memulai pencadangan database '{$dbName}'...\n";
echo "Waktu: " . date('d F Y, H:i:s') . " WITA\n\n";

$startTime = microtime(true);

// Header SQL
$sql = "-- ========================================================\n";
$sql .= "-- CADANGAN DATABASE LMS & CMS SMK NEGERI 1 TAKALAR\n";
$sql .= "-- Tanggal Backup : " . date('Y-m-d H:i:s') . " WITA\n";
$sql .= "-- Host Server    : 127.0.0.1 (Local MySQL / Production)\n";
$sql .= "-- Versi Database : " . $db->getAttribute(PDO::ATTR_SERVER_VERSION) . "\n";
$sql .= "-- ========================================================\n\n";
$sql .= "SET FOREIGN_KEY_CHECKS = 0;\n";
$sql .= "SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';\n";
$sql .= "SET time_zone = '+08:00';\n\n";

// Ambil semua tabel
$tables = [];
$stmtTables = $db->query("SHOW TABLES");
while ($row = $stmtTables->fetch(PDO::FETCH_NUM)) {
    $tables[] = $row[0];
}

$totalTables = count($tables);
$totalRows = 0;

echo "Ditemukan {$totalTables} tabel dalam database:\n";

foreach ($tables as $idx => $table) {
    // 1. Ekspor Struktur Tabel (CREATE TABLE)
    $stmtCreate = $db->query("SHOW CREATE TABLE `{$table}`");
    $createRow = $stmtCreate->fetch(PDO::FETCH_NUM);
    $createTableSql = $createRow[1];

    $sql .= "-- --------------------------------------------------------\n";
    $sql .= "-- Struktur Tabel `{$table}`\n";
    $sql .= "-- --------------------------------------------------------\n";
    $sql .= "DROP TABLE IF EXISTS `{$table}`;\n";
    $sql .= $createTableSql . ";\n\n";

    // 2. Ekspor Data Tabel (INSERT INTO)
    $stmtData = $db->query("SELECT * FROM `{$table}`");
    $rows = $stmtData->fetchAll(PDO::FETCH_ASSOC);
    $rowCount = count($rows);
    $totalRows += $rowCount;

    if ($rowCount > 0) {
        $sql .= "-- Dumping data untuk tabel `{$table}` ({$rowCount} baris)\n";
        
        // Chunk inserts per 100 baris agar efisien
        $chunks = array_chunk($rows, 100);
        foreach ($chunks as $chunk) {
            $columnNames = array_map(function($col) { return "`{$col}`"; }, array_keys($chunk[0]));
            $sql .= "INSERT INTO `{$table}` (" . implode(', ', $columnNames) . ") VALUES\n";
            
            $valueLines = [];
            foreach ($chunk as $r) {
                $values = [];
                foreach ($r as $val) {
                    if ($val === null) {
                        $values[] = "NULL";
                    } else {
                        $values[] = $db->quote($val);
                    }
                }
                $valueLines[] = "(" . implode(', ', $values) . ")";
            }
            $sql .= implode(",\n", $valueLines) . ";\n";
        }
        $sql .= "\n";
    }

    echo "  [" . str_pad($idx + 1, 2, ' ', STR_PAD_LEFT) . "/{$totalTables}] Tabel `{$table}`: {$rowCount} baris berhasil diekspor.\n";
}

$sql .= "SET FOREIGN_KEY_CHECKS = 1;\n";
$sql .= "-- Selesai pencadangan seluruh tabel.\n";

// Simpan ke file
file_put_contents($filepath, $sql);

// Buat Checksum SHA-256 untuk verifikasi integritas file
$checksum = hash_file('sha256', $filepath);
file_put_contents($filepath . '.sha256', $checksum . "  " . $filename . "\n");

$fileSizeKB = round(filesize($filepath) / 1024, 2);
$duration = round(microtime(true) - $startTime, 3);

// -------------------------------------------------------------
// ROTASI PENCADANGAN OTOMATIS (Retention: Simpan 10 Terakhir)
// -------------------------------------------------------------
$allBackups = glob($backupDir . "backup_db_lms_sekolah_*.sql");
rsort($allBackups); // Urutkan dari yang terbaru ke terlama
$retentionLimit = 10;

$purged = 0;
if (count($allBackups) > $retentionLimit) {
    for ($i = $retentionLimit; $i < count($allBackups); $i++) {
        $oldFile = $allBackups[$i];
        @unlink($oldFile);
        @unlink($oldFile . '.sha256');
        $purged++;
    }
}

echo "\n========================================================================\n";
echo " STATUS PENCADANGAN: [SUKSES BERHASIL]\n";
echo "========================================================================\n";
echo "- Lokasi Berkas   : backups/{$filename}\n";
echo "- Ukuran Berkas   : {$fileSizeKB} KB\n";
echo "- Total Tabel     : {$totalTables} tabel\n";
echo "- Total Baris Data: {$totalRows} rekaman data\n";
echo "- Checksum SHA-256: {$checksum}\n";
echo "- Durasi Proses   : {$duration} detik\n";
echo "- Rotasi Arsip    : Menjaga {$retentionLimit} cadangan terakhir (Dibersihkan: {$purged} berkas lawas)\n";
echo "========================================================================\n";
