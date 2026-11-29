<?php
// database/migrate_gps_and_docs.php
// Migrasi penambahan kolom Geolokasi GPS (Presensi Guru) dan Dokumentasi Pembelajaran (16 Sesi KBM)

require_once __DIR__ . '/../app/config/database.php';

function columnExists(PDO $db, string $table, string $column): bool {
    $stmt = $db->query("SHOW COLUMNS FROM `$table` LIKE '$column'");
    return $stmt->rowCount() > 0;
}

echo "=== Memulai Migrasi Database: GPS Presensi & Dokumentasi KBM ===\n";

try {
    $db = getDB();
    $driver = $db->getAttribute(PDO::ATTR_DRIVER_NAME);
    echo "Koneksi database aktif. Driver: $driver\n\n";

    if ($driver !== 'mysql') {
        die("Migrasi ini dirancang untuk database MySQL / MariaDB.\n");
    }

    // 1. Periksa dan tambahkan kolom pada `teacher_attendances`
    echo "1. Memeriksa tabel `teacher_attendances`...\n";
    $taCols = [
        'latitude' => "ALTER TABLE `teacher_attendances` ADD COLUMN `latitude` DECIMAL(10, 8) NULL DEFAULT NULL AFTER `notes`",
        'longitude' => "ALTER TABLE `teacher_attendances` ADD COLUMN `longitude` DECIMAL(11, 8) NULL DEFAULT NULL AFTER `latitude`",
        'location_address' => "ALTER TABLE `teacher_attendances` ADD COLUMN `location_address` VARCHAR(255) NULL DEFAULT NULL AFTER `longitude`",
        'device_info' => "ALTER TABLE `teacher_attendances` ADD COLUMN `device_info` VARCHAR(255) NULL DEFAULT NULL AFTER `location_address`"
    ];

    foreach ($taCols as $col => $sql) {
        if (!columnExists($db, 'teacher_attendances', $col)) {
            echo " - Menambahkan kolom `$col`... ";
            $db->exec($sql);
            echo "OK\n";
        } else {
            echo " - Kolom `$col` sudah ada (Skip).\n";
        }
    }

    // 2. Periksa dan tambahkan kolom pada `class_sessions`
    echo "\n2. Memeriksa tabel `class_sessions`...\n";
    $csCols = [
        'documentation_url' => "ALTER TABLE `class_sessions` ADD COLUMN `documentation_url` VARCHAR(255) NULL DEFAULT NULL AFTER `zoom_link`",
        'documentation_caption' => "ALTER TABLE `class_sessions` ADD COLUMN `documentation_caption` VARCHAR(255) NULL DEFAULT NULL AFTER `documentation_url`",
        'documentation_type' => "ALTER TABLE `class_sessions` ADD COLUMN `documentation_type` ENUM('CLASSROOM','ZOOM','LAB','OTHER') DEFAULT 'CLASSROOM' AFTER `documentation_caption`",
        'documentation_uploaded_at' => "ALTER TABLE `class_sessions` ADD COLUMN `documentation_uploaded_at` DATETIME NULL DEFAULT NULL AFTER `documentation_type`"
    ];

    foreach ($csCols as $col => $sql) {
        if (!columnExists($db, 'class_sessions', $col)) {
            echo " - Menambahkan kolom `$col`... ";
            $db->exec($sql);
            echo "OK\n";
        } else {
            echo " - Kolom `$col` sudah ada (Skip).\n";
        }
    }

    echo "\n=== Migrasi Database Berhasil 100%! ===\n";

} catch (Exception $e) {
    echo "Terjadi kesalahan saat migrasi: " . $e->getMessage() . "\n";
    exit(1);
}
