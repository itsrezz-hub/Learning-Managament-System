<?php
/**
 * ====================================================================
 * EduCore LMS & CMS - Interactive Setup & Installation Wizard
 * ====================================================================
 * Memandu instalasi sistem akademik tanpa perlu mengubah kode sumber.
 */

$appPath = is_dir(__DIR__ . '/../app') ? __DIR__ . '/../app' : (is_dir(__DIR__ . '/app') ? __DIR__ . '/app' : __DIR__);
$lockFile = $appPath . '/config/installed.lock';
$configFile = $appPath . '/config/config.local.php';
$schoolFile = $appPath . '/config/school.php';

// Handle AJAX Endpoints
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action'])) {
    header('Content-Type: application/json');

    $action = $_GET['action'];

    // 1. AJAX Test Database Connection
    if ($action === 'test_db') {
        $host = trim($_POST['db_host'] ?? '127.0.0.1');
        $port = trim($_POST['db_port'] ?? '3306');
        $user = trim($_POST['db_user'] ?? 'root');
        $pass = $_POST['db_pass'] ?? '';

        try {
            $dsn = "mysql:host={$host};port={$port};charset=utf8mb4";
            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_TIMEOUT => 4
            ]);
            echo json_encode(['status' => 'success', 'message' => 'Koneksi ke MySQL Server berhasil! Server siap digunakan.']);
        } catch (Exception $e) {
            echo json_encode(['status' => 'error', 'message' => 'Gagal terhubung ke MySQL: ' . $e->getMessage()]);
        }
        exit;
    }

    // 2. AJAX Execute Installation
    if ($action === 'execute') {
        // Prevent re-install if locked
        if (file_exists($lockFile)) {
            echo json_encode(['status' => 'error', 'message' => 'Sistem telah terinstal sebelumnya. Hapus berkas app/config/installed.lock jika ingin menginstal ulang.']);
            exit;
        }

        $dbHost = trim($_POST['db_host'] ?? '127.0.0.1');
        $dbPort = trim($_POST['db_port'] ?? '3306');
        $dbName = trim($_POST['db_name'] ?? 'db_lms_sekolah');
        $dbUser = trim($_POST['db_user'] ?? 'root');
        $dbPass = $_POST['db_pass'] ?? '';

        $schoolName = trim($_POST['school_name'] ?? 'SMK Negeri 1 Indonesia');
        $schoolShort = trim($_POST['school_short'] ?? 'SMKN 1');
        $schoolLevel = trim($_POST['school_level'] ?? 'Sekolah Menengah Kejuruan (SMK)');
        $schoolNpsn = trim($_POST['school_npsn'] ?? '40301000');
        $schoolAccred = trim($_POST['school_accred'] ?? 'A');
        $principalName = trim($_POST['principal_name'] ?? 'Kepala Sekolah, M.Pd.');
        $principalNip = trim($_POST['principal_nip'] ?? '197501012000011001');
        $schoolCity = trim($_POST['school_city'] ?? 'Kota / Kabupaten');
        $schoolProv = trim($_POST['school_prov'] ?? 'Provinsi');
        $schoolEmail = trim($_POST['school_email'] ?? 'info@sekolah.sch.id');

        $adminUser = trim($_POST['admin_user'] ?? 'admin');
        $adminName = trim($_POST['admin_name'] ?? 'Administrator Tata Usaha');
        $adminEmail = trim($_POST['admin_email'] ?? 'admin@sekolah.sch.id');
        $adminPass = trim($_POST['admin_pass'] ?? 'password123');

        $installMode = trim($_POST['install_mode'] ?? 'sample'); // 'sample' or 'clean'

        if (empty($adminUser) || empty($adminPass)) {
            echo json_encode(['status' => 'error', 'message' => 'Username dan Password Administrator TU wajib diisi.']);
            exit;
        }

        try {
            // A. Connect to MySQL server & create database
            $dsnServer = "mysql:host={$dbHost};port={$dbPort};charset=utf8mb4";
            $pdoServer = new PDO($dsnServer, $dbUser, $dbPass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            $pdoServer->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");

            // B. Connect to Target Database
            $dsnDB = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4";
            $pdo = new PDO($dsnDB, $dbUser, $dbPass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);

            // C. Import Schema & Data
            $sqlFile = __DIR__ . '/../database_lms_smkn1takalar.sql';
            if (!file_exists($sqlFile)) {
                $sqlFile = __DIR__ . '/../database/schema.sql';
            }

            if (!file_exists($sqlFile)) {
                throw new Exception("Berkas skema database SQL tidak ditemukan di server.");
            }

            $sqlContent = file_get_contents($sqlFile);
            
            // Remove single-line comments
            $sqlClean = preg_replace('/^--.*$/m', '', $sqlContent);

            $queries = explode(";\n", $sqlClean);
            $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
            
            foreach ($queries as $q) {
                $qTrim = trim($q);
                if (empty($qTrim)) continue;

                // If user selected clean mode, skip sample INSERT statements for users, students, courses
                if ($installMode === 'clean') {
                    if (preg_match('/^INSERT\s+INTO\s+`(users|student_profiles|teacher_profiles|parent_profiles|classes|courses|class_courses|class_sessions|schedules|attendance|assignments|submissions)`/i', $qTrim)) {
                        continue;
                    }
                }

                try {
                    $pdo->exec($qTrim);
                } catch (Exception $qe) {
                    // Ignore non-fatal duplicates during schema generation
                }
            }
            $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");

            // D. Insert or Update Primary Admin TU Account
            $hashedPass = password_hash($adminPass, PASSWORD_BCRYPT);
            
            // Check if admin user exists
            $checkAdmin = $pdo->prepare("SELECT id FROM users WHERE username = ? OR role = 'ADMIN' LIMIT 1");
            $checkAdmin->execute([$adminUser]);
            $existingAdmin = $checkAdmin->fetch();

            if ($existingAdmin) {
                $updateAdmin = $pdo->prepare("UPDATE users SET username = ?, email = ?, password_hash = ?, full_name = ?, role = 'ADMIN', is_active = 1 WHERE id = ?");
                $updateAdmin->execute([$adminUser, $adminEmail, $hashedPass, $adminName, $existingAdmin['id']]);
            } else {
                $insertAdmin = $pdo->prepare("INSERT INTO users (username, email, password_hash, full_name, role, is_active) VALUES (?, ?, ?, ?, 'ADMIN', 1)");
                $insertAdmin->execute([$adminUser, $adminEmail, $hashedPass, $adminName]);
            }

            // E. Write config.local.php
            $configContent = "<?php\n"
                . "// ========================================================\n"
                . "// EduCore LMS - Local Database Configuration\n"
                . "// Dihasilkan otomatis oleh Setup Wizard pada " . date('Y-m-d H:i:s') . "\n"
                . "// ========================================================\n\n"
                . "define('DB_HOST', " . var_export($dbHost, true) . ");\n"
                . "define('DB_PORT', " . var_export($dbPort, true) . ");\n"
                . "define('DB_NAME', " . var_export($dbName, true) . ");\n"
                . "define('DB_USER', " . var_export($dbUser, true) . ");\n"
                . "define('DB_PASS', " . var_export($dbPass, true) . ");\n";

            file_put_contents($configFile, $configContent);

            // F. Write updated school.php
            $schoolContent = "<?php\n"
                . "// app/config/school.php\n"
                . "// Konfigurasi Profil Satuan Pendidikan - Dihasilkan oleh Setup Wizard\n\n"
                . "function schoolInfo(): array {\n"
                . "    return [\n"
                . "        'name'            => " . var_export($schoolName, true) . ",\n"
                . "        'short_name'      => " . var_export($schoolShort, true) . ",\n"
                . "        'level'           => " . var_export($schoolLevel, true) . ",\n"
                . "        'status'          => 'Negeri',\n"
                . "        'npsn'            => " . var_export($schoolNpsn, true) . ",\n"
                . "        'accreditation'   => " . var_export($schoolAccred, true) . ",\n"
                . "        'province'        => " . var_export($schoolProv, true) . ",\n"
                . "        'regency'         => " . var_export($schoolCity, true) . ",\n"
                . "        'curriculum'      => 'Kurikulum Merdeka',\n"
                . "        'address'         => " . var_export("Alamat Resmi " . $schoolName . ", " . $schoolCity . ", " . $schoolProv, true) . ",\n"
                . "        'phone'           => '(021) 1234567',\n"
                . "        'email'           => " . var_export($schoolEmail, true) . ",\n"
                . "        'website'         => 'https://sekolah.sch.id',\n"
                . "        'logo_url'        => 'assets/img/logo_smkn1takalar.png',\n"
                . "        'principal_name'  => " . var_export($principalName, true) . ",\n"
                . "        'principal_nip'   => " . var_export($principalNip, true) . ",\n"
                . "        'kop_dept'        => " . var_export("DINAS PENDIDIKAN PROVINSI " . strtoupper($schoolProv), true) . ",\n"
                . "        'kop_office'      => 'CABANG DINAS PENDIDIKAN WILAYAH SETEMPAT',\n"
                . "        'kop_school'      => " . var_export(strtoupper($schoolName), true) . ",\n"
                . "    ];\n"
                . "}\n";

            file_put_contents($schoolFile, $schoolContent);

            // G. Write installed.lock
            $lockData = json_encode([
                'installed_at' => date('c'),
                'version' => '2.4.0',
                'school_name' => $schoolName,
                'admin_user' => $adminUser,
                'db_name' => $dbName,
                'install_mode' => $installMode
            ], JSON_PRETTY_PRINT);
            file_put_contents($lockFile, $lockData);

            echo json_encode([
                'status' => 'success',
                'message' => 'Instalasi EduCore LMS berhasil 100%! Sistem siap digunakan.',
                'school_name' => $schoolName,
                'admin_user' => $adminUser
            ]);

        } catch (Exception $e) {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menjalankan instalasi: ' . $e->getMessage()]);
        }
        exit;
    }
}

// System Requirements Checks
$phpVersion = phpversion();
$phpOk = version_compare($phpVersion, '8.2.0', '>=');
$pdoOk = extension_loaded('pdo_mysql');
$curlOk = extension_loaded('curl');
$mbOk = extension_loaded('mbstring');
$uploadDirOk = is_writable(__DIR__ . '/uploads') || is_writable(__DIR__);
$configDirOk = is_writable($appPath . '/config');
$allRequirementsMet = $phpOk && $pdoOk && $curlOk && $mbOk && $configDirOk;

$isAlreadyInstalled = file_exists($lockFile);
?>
<!DOCTYPE html>
<html lang="id" class="bg-slate-950 text-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalasi & Konfigurasi Cepat - EduCore LMS</title>
    <link rel="icon" type="image/png" href="assets/img/logo_smkn1takalar.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .wizard-step { display: none; }
        .wizard-step.active { display: block; animation: stepFade 0.3s ease-out; }
        @keyframes stepFade { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="min-h-screen bg-slate-950 flex flex-col justify-between p-4 md:p-8">

    <!-- Top Header -->
    <header class="max-w-4xl w-full mx-auto flex items-center justify-between pb-6 border-b border-slate-800">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-sky-500 to-indigo-600 flex items-center justify-center shadow-lg shadow-sky-500/20 text-white">
                <i class="fas fa-graduation-cap text-lg"></i>
            </div>
            <div>
                <h1 class="text-lg font-bold text-white tracking-tight">EduCore LMS Setup Wizard</h1>
                <p class="text-xs text-slate-400">Instalasi & Konfigurasi Mandiri Satuan Pendidikan</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <span class="text-xs font-mono px-3 py-1 rounded-full bg-sky-500/10 text-sky-400 border border-sky-500/20">Versi 2.4.0</span>
        </div>
    </header>

    <!-- Main Wizard Card Container -->
    <main class="max-w-4xl w-full mx-auto my-8">

        <?php if ($isAlreadyInstalled): ?>
            <!-- Already Installed Screen -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-8 text-center max-w-lg mx-auto shadow-2xl">
                <div class="w-16 h-16 rounded-2xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center mx-auto mb-4 text-2xl">
                    <i class="fas fa-shield-check"></i>
                </div>
                <h2 class="text-xl font-bold text-white mb-2">Sistem Sudah Terpasang!</h2>
                <p class="text-xs text-slate-400 leading-relaxed mb-6">
                    EduCore LMS telah berhasil dikonfigurasi dan dikunci untuk alasan keamanan. Untuk menjalankan instalasi ulang, hapus berkas:
                    <code class="block mt-2 p-2 rounded bg-slate-950 border border-slate-800 text-sky-400 font-mono text-[11px]">app/config/installed.lock</code>
                </p>
                <div class="flex flex-col gap-2">
                    <a href="index.php?page=login" class="w-full py-2.5 rounded-xl bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold transition shadow-lg shadow-sky-600/30">
                        Buka Halaman Login Portal
                    </a>
                    <a href="index.php" class="w-full py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition border border-slate-700">
                        Halaman Beranda Sekolah
                    </a>
                </div>
            </div>
        <?php else: ?>

            <!-- Interactive Stepper Indicator -->
            <div class="mb-8">
                <div class="flex items-center justify-between text-xs font-semibold text-slate-400 px-2 mb-3">
                    <span id="step-label-1" class="text-sky-400 font-bold"><i class="fas fa-server mr-1"></i> 1. Cek Sistem</span>
                    <span id="step-label-2"><i class="fas fa-database mr-1"></i> 2. Database MySQL</span>
                    <span id="step-label-3"><i class="fas fa-school mr-1"></i> 3. Identitas Sekolah</span>
                    <span id="step-label-4"><i class="fas fa-user-shield mr-1"></i> 4. Akun Admin TU</span>
                    <span id="step-label-5"><i class="fas fa-circle-check mr-1"></i> 5. Selesai</span>
                </div>
                <div class="w-full h-1.5 bg-slate-800 rounded-full overflow-hidden">
                    <div id="wizard-progress-bar" class="h-full bg-gradient-to-r from-sky-500 to-indigo-500 w-1/5 transition-all duration-300"></div>
                </div>
            </div>

            <!-- Form Container -->
            <form id="installer-form" class="bg-slate-900 border border-slate-800 rounded-2xl p-6 md:p-8 shadow-2xl relative overflow-hidden">

                <!-- STEP 1: SYSTEM HEALTH CHECK -->
                <div id="step-1" class="wizard-step active">
                    <h2 class="text-xl font-bold text-white mb-2 flex items-center gap-2">
                        <i class="fas fa-stethoscope text-sky-400"></i> Pemeriksaan Kesiapan Server
                    </h2>
                    <p class="text-xs text-slate-400 mb-6">Memastikan modul PHP dan perizinan direktori siap menjalankan EduCore LMS:</p>

                    <div class="space-y-3 mb-6 text-xs">
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-950 border border-slate-800">
                            <div>
                                <span class="font-bold text-slate-200">PHP Version (>= 8.2)</span>
                                <span class="text-slate-500 block text-[11px]">Terdeteksi: PHP <?= $phpVersion ?></span>
                            </div>
                            <?php if ($phpOk): ?>
                                <span class="px-2.5 py-1 rounded-full bg-emerald-500/10 text-emerald-400 font-bold border border-emerald-500/20"><i class="fas fa-check mr-1"></i> Memenuhi</span>
                            <?php else: ?>
                                <span class="px-2.5 py-1 rounded-full bg-rose-500/10 text-rose-400 font-bold border border-rose-500/20"><i class="fas fa-times mr-1"></i> Diperlukan >= 8.2</span>
                            <?php endif; ?>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-950 border border-slate-800">
                            <div>
                                <span class="font-bold text-slate-200">Ekstensi PDO MySQL</span>
                                <span class="text-slate-500 block text-[11px]">Untuk koneksi database berkecepatan tinggi</span>
                            </div>
                            <?php if ($pdoOk): ?>
                                <span class="px-2.5 py-1 rounded-full bg-emerald-500/10 text-emerald-400 font-bold border border-emerald-500/20"><i class="fas fa-check mr-1"></i> Aktif</span>
                            <?php else: ?>
                                <span class="px-2.5 py-1 rounded-full bg-rose-500/10 text-rose-400 font-bold border border-rose-500/20"><i class="fas fa-times mr-1"></i> Tidak Aktif</span>
                            <?php endif; ?>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-950 border border-slate-800">
                            <div>
                                <span class="font-bold text-slate-200">Ekstensi cURL & Mbstring</span>
                                <span class="text-slate-500 block text-[11px]">Untuk integrasi multi-byte dan komunikasi API</span>
                            </div>
                            <?php if ($curlOk && $mbOk): ?>
                                <span class="px-2.5 py-1 rounded-full bg-emerald-500/10 text-emerald-400 font-bold border border-emerald-500/20"><i class="fas fa-check mr-1"></i> Aktif</span>
                            <?php else: ?>
                                <span class="px-2.5 py-1 rounded-full bg-rose-500/10 text-rose-400 font-bold border border-rose-500/20"><i class="fas fa-times mr-1"></i> Periksa php.ini</span>
                            <?php endif; ?>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-950 border border-slate-800">
                            <div>
                                <span class="font-bold text-slate-200">Izin Tulis Direktori Konfigurasi (`app/config`)</span>
                                <span class="text-slate-500 block text-[11px]">Untuk menyimpan berkas konfigurasi otomatis</span>
                            </div>
                            <?php if ($configDirOk): ?>
                                <span class="px-2.5 py-1 rounded-full bg-emerald-500/10 text-emerald-400 font-bold border border-emerald-500/20"><i class="fas fa-check mr-1"></i> Writable</span>
                            <?php else: ?>
                                <span class="px-2.5 py-1 rounded-full bg-rose-500/10 text-rose-400 font-bold border border-rose-500/20"><i class="fas fa-times mr-1"></i> Perlu Izin 775</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="flex justify-end pt-4 border-t border-slate-800">
                        <button type="button" onclick="goToStep(2)" <?= !$allRequirementsMet ? 'disabled' : '' ?> class="px-6 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-500 disabled:opacity-50 disabled:cursor-not-allowed text-white text-xs font-bold transition flex items-center gap-2 shadow-lg shadow-sky-600/30">
                            Lanjut ke Konfigurasi Database <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>

                <!-- STEP 2: DATABASE CONFIGURATION -->
                <div id="step-2" class="wizard-step">
                    <h2 class="text-xl font-bold text-white mb-2 flex items-center gap-2">
                        <i class="fas fa-database text-sky-400"></i> Sambungan Database MySQL
                    </h2>
                    <p class="text-xs text-slate-400 mb-6">Masukkan kredensial server MySQL Anda (Local XAMPP / Hosting cPanel):</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4 text-xs">
                        <div>
                            <label class="block text-slate-300 font-semibold mb-1">Database Host</label>
                            <input type="text" name="db_host" id="db_host" value="127.0.0.1" required class="w-full px-3 py-2.5 rounded-xl bg-slate-950 border border-slate-800 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 text-white font-mono">
                            <span class="text-[10px] text-slate-500">Gunakan <code>127.0.0.1</code> atau host cPanel Anda</span>
                        </div>
                        <div>
                            <label class="block text-slate-300 font-semibold mb-1">Port</label>
                            <input type="text" name="db_port" id="db_port" value="3306" required class="w-full px-3 py-2.5 rounded-xl bg-slate-950 border border-slate-800 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 text-white font-mono">
                            <span class="text-[10px] text-slate-500">Port standar MySQL adalah <code>3306</code></span>
                        </div>
                        <div>
                            <label class="block text-slate-300 font-semibold mb-1">Nama Database</label>
                            <input type="text" name="db_name" id="db_name" value="db_lms_sekolah" required class="w-full px-3 py-2.5 rounded-xl bg-slate-950 border border-slate-800 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 text-white font-mono">
                            <span class="text-[10px] text-slate-500">Akan dibuat otomatis jika belum ada</span>
                        </div>
                        <div>
                            <label class="block text-slate-300 font-semibold mb-1">Username MySQL</label>
                            <input type="text" name="db_user" id="db_user" value="root" required class="w-full px-3 py-2.5 rounded-xl bg-slate-950 border border-slate-800 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 text-white font-mono">
                            <span class="text-[10px] text-slate-500">Username user database</span>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-slate-300 font-semibold mb-1">Password MySQL</label>
                            <input type="password" name="db_pass" id="db_pass" placeholder="(Kosongkan jika default XAMPP)" class="w-full px-3 py-2.5 rounded-xl bg-slate-950 border border-slate-800 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 text-white font-mono">
                        </div>
                    </div>

                    <div class="mb-6 flex items-center justify-between">
                        <button type="button" onclick="testDatabaseConnection()" class="px-3.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-sky-400 border border-slate-700 text-xs font-semibold transition flex items-center gap-1.5">
                            <i class="fas fa-plug"></i> Uji Koneksi Database
                        </button>
                        <span id="db-test-result" class="text-xs font-medium"></span>
                    </div>

                    <div class="flex justify-between pt-4 border-t border-slate-800">
                        <button type="button" onclick="goToStep(1)" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </button>
                        <button type="button" onclick="goToStep(3)" class="px-6 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold transition flex items-center gap-2 shadow-lg shadow-sky-600/30">
                            Lanjut ke Identitas Sekolah <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>

                <!-- STEP 3: SCHOOL IDENTITY -->
                <div id="step-3" class="wizard-step">
                    <h2 class="text-xl font-bold text-white mb-2 flex items-center gap-2">
                        <i class="fas fa-school text-sky-400"></i> Identitas Satuan Pendidikan
                    </h2>
                    <p class="text-xs text-slate-400 mb-6">Sesuaikan nama sekolah, jenjang, dan data profil instansi Anda:</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6 text-xs">
                        <div class="md:col-span-2">
                            <label class="block text-slate-300 font-semibold mb-1">Nama Lengkap Sekolah</label>
                            <input type="text" name="school_name" id="school_name" value="SMK Negeri 1 Takalar" required class="w-full px-3 py-2.5 rounded-xl bg-slate-950 border border-slate-800 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 text-white">
                            <span class="text-[10px] text-slate-500">Contoh: <code>SMK Negeri 1 Surabaya</code> atau <code>SMA Negeri 2 Bandung</code></span>
                        </div>
                        <div>
                            <label class="block text-slate-300 font-semibold mb-1">Nama Singkat / Panggilan</label>
                            <input type="text" name="school_short" id="school_short" value="SMKN 1 Takalar" required class="w-full px-3 py-2.5 rounded-xl bg-slate-950 border border-slate-800 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 text-white">
                        </div>
                        <div>
                            <label class="block text-slate-300 font-semibold mb-1">Jenjang Pendidikan</label>
                            <select name="school_level" id="school_level" class="w-full px-3 py-2.5 rounded-xl bg-slate-950 border border-slate-800 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 text-white">
                                <option value="Sekolah Menengah Kejuruan (SMK)" selected>Sekolah Menengah Kejuruan (SMK)</option>
                                <option value="Sekolah Menengah Atas (SMA)">Sekolah Menengah Atas (SMA)</option>
                                <option value="Madrasah Aliyah (MA)">Madrasah Aliyah (MA)</option>
                                <option value="Sekolah Menengah Pertama (SMP)">Sekolah Menengah Pertama (SMP)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-slate-300 font-semibold mb-1">NPSN</label>
                            <input type="text" name="school_npsn" id="school_npsn" value="40301565" required class="w-full px-3 py-2.5 rounded-xl bg-slate-950 border border-slate-800 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 text-white font-mono">
                        </div>
                        <div>
                            <label class="block text-slate-300 font-semibold mb-1">Status Akreditasi</label>
                            <select name="school_accred" id="school_accred" class="w-full px-3 py-2.5 rounded-xl bg-slate-950 border border-slate-800 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 text-white">
                                <option value="A" selected>Akreditasi "A" (Unggul)</option>
                                <option value="B">Akreditasi "B" (Baik)</option>
                                <option value="C">Akreditasi "C"</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-slate-300 font-semibold mb-1">Nama Kepala Sekolah</label>
                            <input type="text" name="principal_name" id="principal_name" value="Drs. H. Sahabuddin, M.Pd." required class="w-full px-3 py-2.5 rounded-xl bg-slate-950 border border-slate-800 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 text-white">
                        </div>
                        <div>
                            <label class="block text-slate-300 font-semibold mb-1">NIP Kepala Sekolah</label>
                            <input type="text" name="principal_nip" id="principal_nip" value="196908121995121002" class="w-full px-3 py-2.5 rounded-xl bg-slate-950 border border-slate-800 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 text-white font-mono">
                        </div>
                        <div>
                            <label class="block text-slate-300 font-semibold mb-1">Kabupaten / Kota</label>
                            <input type="text" name="school_city" id="school_city" value="Kabupaten Takalar" required class="w-full px-3 py-2.5 rounded-xl bg-slate-950 border border-slate-800 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 text-white">
                        </div>
                        <div>
                            <label class="block text-slate-300 font-semibold mb-1">Provinsi</label>
                            <input type="text" name="school_prov" id="school_prov" value="Sulawesi Selatan" required class="w-full px-3 py-2.5 rounded-xl bg-slate-950 border border-slate-800 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 text-white">
                        </div>
                    </div>

                    <div class="flex justify-between pt-4 border-t border-slate-800">
                        <button type="button" onclick="goToStep(2)" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </button>
                        <button type="button" onclick="goToStep(4)" class="px-6 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold transition flex items-center gap-2 shadow-lg shadow-sky-600/30">
                            Lanjut ke Akun Admin TU <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>

                <!-- STEP 4: ADMIN ACCOUNT & MODE -->
                <div id="step-4" class="wizard-step">
                    <h2 class="text-xl font-bold text-white mb-2 flex items-center gap-2">
                        <i class="fas fa-user-shield text-sky-400"></i> Akun Utama Administrator Tata Usaha
                    </h2>
                    <p class="text-xs text-slate-400 mb-6">Akun ini memiliki hak akses penuh mengatur jadwal, rombel, guru, dan master data sekolah:</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6 text-xs">
                        <div>
                            <label class="block text-slate-300 font-semibold mb-1">Nama Lengkap Admin</label>
                            <input type="text" name="admin_name" id="admin_name" value="Administrator Tata Usaha" required class="w-full px-3 py-2.5 rounded-xl bg-slate-950 border border-slate-800 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 text-white">
                        </div>
                        <div>
                            <label class="block text-slate-300 font-semibold mb-1">Username Login</label>
                            <input type="text" name="admin_user" id="admin_user" value="admin" required class="w-full px-3 py-2.5 rounded-xl bg-slate-950 border border-slate-800 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 text-white font-mono">
                        </div>
                        <div>
                            <label class="block text-slate-300 font-semibold mb-1">Email Administrator</label>
                            <input type="email" name="admin_email" id="admin_email" value="admin@sekolah.sch.id" required class="w-full px-3 py-2.5 rounded-xl bg-slate-950 border border-slate-800 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 text-white font-mono">
                        </div>
                        <div>
                            <label class="block text-slate-300 font-semibold mb-1">Password Administrator</label>
                            <input type="text" name="admin_pass" id="admin_pass" value="password123" required class="w-full px-3 py-2.5 rounded-xl bg-slate-950 border border-slate-800 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 text-white font-mono">
                            <span class="text-[10px] text-slate-500">Anda dapat mengubah password ini kapan saja</span>
                        </div>
                    </div>

                    <!-- Dataset Selection Mode -->
                    <div class="p-4 rounded-xl bg-slate-950 border border-slate-800 mb-6 text-xs">
                        <label class="block text-white font-bold mb-3 flex items-center gap-2">
                            <i class="fas fa-layer-group text-amber-400"></i> Pilih Mode Data Awal (Dataset Mode):
                        </label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <label class="flex items-start gap-3 p-3 rounded-lg border border-sky-500/30 bg-sky-950/20 cursor-pointer">
                                <input type="radio" name="install_mode" value="sample" checked class="mt-1 text-sky-500">
                                <div>
                                    <span class="font-bold text-white block">Pasang Dataset Sampel Riil (Rekomendasi)</span>
                                    <span class="text-slate-400 text-[11px] block mt-0.5 leading-relaxed">
                                        Menyertakan 627 siswa Dapodik, 27 rombel, 12 jurusan, dan akun guru sampel untuk uji coba instan.
                                    </span>
                                </div>
                            </label>

                            <label class="flex items-start gap-3 p-3 rounded-lg border border-slate-800 bg-slate-900 cursor-pointer">
                                <input type="radio" name="install_mode" value="clean" class="mt-1 text-sky-500">
                                <div>
                                    <span class="font-bold text-white block">Mulai Bersih (Clean Start)</span>
                                    <span class="text-slate-400 text-[11px] block mt-0.5 leading-relaxed">
                                        Hanya membuat struktur tabel dan 1 akun Admin TU Anda. Data rombel dan siswa diisi manual dari nol.
                                    </span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div id="install-error-box" class="hidden mb-4 p-3 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-400 text-xs"></div>

                    <div class="flex justify-between pt-4 border-t border-slate-800">
                        <button type="button" onclick="goToStep(3)" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </button>
                        <button type="button" id="btn-run-install" onclick="executeInstallation()" class="px-8 py-3 rounded-xl bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white text-xs font-bold transition flex items-center gap-2 shadow-lg shadow-sky-500/30">
                            <i class="fas fa-rocket"></i> Mulai Instalasi Sekarang
                        </button>
                    </div>
                </div>

                <!-- STEP 5: SUCCESS SCREEN -->
                <div id="step-5" class="wizard-step text-center py-6">
                    <div class="w-16 h-16 rounded-2xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center mx-auto mb-4 text-3xl animate-bounce">
                        <i class="fas fa-circle-check"></i>
                    </div>
                    <h2 class="text-2xl font-black text-white mb-2">Instalasi EduCore Berhasil 100%!</h2>
                    <p class="text-xs text-slate-300 max-w-md mx-auto mb-6 leading-relaxed">
                        Sistem akademik untuk <strong id="success-school-name" class="text-sky-400 font-bold">SMKN 1</strong> telah aktif dan terhubung ke database.
                    </p>

                    <div class="max-w-sm mx-auto p-4 rounded-xl bg-slate-950 border border-slate-800 text-xs text-left mb-6 space-y-2 font-mono">
                        <div class="flex justify-between text-slate-400">
                            <span>Username Admin:</span>
                            <strong id="success-admin-user" class="text-white">admin</strong>
                        </div>
                        <div class="flex justify-between text-slate-400">
                            <span>Peran Akses:</span>
                            <span class="text-emerald-400 font-bold">ADMIN (Tata Usaha)</span>
                        </div>
                    </div>

                    <div class="flex justify-center gap-3">
                        <a href="index.php?page=login" class="px-6 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold transition shadow-lg shadow-sky-600/30">
                            Masuk ke Dashboard Admin <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                        <a href="index.php" class="px-6 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition border border-slate-700">
                            Lihat Portal Publik
                        </a>
                    </div>
                </div>

            </form>

        <?php endif; ?>

    </main>

    <!-- Footer Copyright -->
    <footer class="max-w-4xl w-full mx-auto text-center text-xs text-slate-500 pt-6 border-t border-slate-800">
        EduCore LMS & Academic CMS Platform © 2026. Zero-Code Setup Engine.
    </footer>

    <script>
        let currentStep = 1;

        function goToStep(step) {
            document.querySelectorAll('.wizard-step').forEach(el => el.classList.remove('active'));
            const targetEl = document.getElementById('step-' + step);
            if (targetEl) targetEl.classList.add('active');

            // Update Stepper Progress Bar & Labels
            const progressBar = document.getElementById('wizard-progress-bar');
            if (progressBar) progressBar.style.width = (step * 20) + '%';

            for (let i = 1; i <= 5; i++) {
                const label = document.getElementById('step-label-' + i);
                if (label) {
                    if (i === step) {
                        label.className = 'text-sky-400 font-bold';
                    } else if (i < step) {
                        label.className = 'text-emerald-400 font-medium';
                    } else {
                        label.className = 'text-slate-500';
                    }
                }
            }

            currentStep = step;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        async function testDatabaseConnection() {
            const resultEl = document.getElementById('db-test-result');
            resultEl.innerHTML = '<span class="text-slate-400"><i class="fas fa-spinner fa-spin mr-1"></i> Menguji koneksi...</span>';

            const formData = new FormData();
            formData.append('db_host', document.getElementById('db_host').value);
            formData.append('db_port', document.getElementById('db_port').value);
            formData.append('db_user', document.getElementById('db_user').value);
            formData.append('db_pass', document.getElementById('db_pass').value);

            try {
                const res = await fetch('install.php?action=test_db', {
                    method: 'POST',
                    body: formData
                });
                const data = await res.json();
                if (data.status === 'success') {
                    resultEl.innerHTML = '<span class="text-emerald-400 font-bold"><i class="fas fa-circle-check mr-1"></i> ' + data.message + '</span>';
                } else {
                    resultEl.innerHTML = '<span class="text-rose-400 font-bold"><i class="fas fa-circle-xmark mr-1"></i> ' + data.message + '</span>';
                }
            } catch (err) {
                resultEl.innerHTML = '<span class="text-rose-400 font-bold"><i class="fas fa-circle-xmark mr-1"></i> Gagal menghubungi endpoint server</span>';
            }
        }

        async function executeInstallation() {
            const btn = document.getElementById('btn-run-install');
            const errBox = document.getElementById('install-error-box');
            errBox.classList.add('hidden');

            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1.5"></i> Sedang Memasang Database & Mengonfigurasi...';

            const form = document.getElementById('installer-form');
            const formData = new FormData(form);

            try {
                const res = await fetch('install.php?action=execute', {
                    method: 'POST',
                    body: formData
                });
                const data = await res.json();

                if (data.status === 'success') {
                    document.getElementById('success-school-name').textContent = data.school_name;
                    document.getElementById('success-admin-user').textContent = data.admin_user;
                    goToStep(5);
                } else {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-rocket mr-1.5"></i> Mulai Instalasi Sekarang';
                    errBox.textContent = data.message;
                    errBox.classList.remove('hidden');
                }
            } catch (err) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-rocket mr-1.5"></i> Mulai Instalasi Sekarang';
                errBox.textContent = 'Terjadi kesalahan jaringan atau waktu eksekusi terputus: ' + err.message;
                errBox.classList.remove('hidden');
            }
        }
    </script>
</body>
</html>
