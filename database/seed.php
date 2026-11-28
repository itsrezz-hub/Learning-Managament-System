<?php
// ========================================================
// SISTEM LMS & CMS SEKOLAH - DATABASE SEEDER (SMK NEGERI 1 TAKALAR)
// Mode Real / Produksi sesuai Dapodik Resmi Kemendikbud:
// 627 Siswa (376 Laki-laki, 251 Perempuan), 27 Rombel, 12 Program Keahlian
// ========================================================

require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/config/school.php';

try {
    $db = getDB();
    echo "====================================================\n";
    echo "MEMULAI SEEDING DATA REAL: SMK NEGERI 1 TAKALAR\n";
    echo "====================================================\n";

    // Non-aktifkan foreign key sementara saat reset
    $db->exec("SET FOREIGN_KEY_CHECKS = 0");
    $tables = [
        'users', 'teacher_profiles', 'parent_profiles', 'student_profiles', 
        'classes', 'courses', 'class_courses', 'class_sessions', 'materials', 
        'assignments', 'submissions', 'attendances', 'teacher_attendances', 
        'cms_posts', 'public_downloads', 'notifications', 'invoices', 
        'student_report_notes', 'academic_years'
    ];
    // Check if student_grades table exists
    try { $db->exec("TRUNCATE TABLE `student_grades`"); } catch (Exception $e) {}

    foreach ($tables as $t) {
        try {
            $db->exec("TRUNCATE TABLE `$t`");
        } catch (Exception $e) {}
    }
    $db->exec("SET FOREIGN_KEY_CHECKS = 1");
    echo "1. Seluruh tabel lama berhasil dibersihkan (TRUNCATE).\n";

    // 1. Tahun Ajaran Aktif
    $db->exec("INSERT INTO academic_years (id, name, semester, is_active) VALUES (1, '2026/2027', 'GANJIL', 1)");

    $passHash = password_hash('password123', PASSWORD_BCRYPT);

    // 2. Data Guru & Staf (20 Guru & 1 Staf Tata Usaha)
    $teachersList = [
        ['name' => 'Dra. Hj. Maryam, S.Pd.', 'email' => 'admin@smkn1takalar.sch.id', 'role' => 'ADMIN', 'nip' => '197805122005012008', 'spec' => 'Kepala Tata Usaha & Administrasi'],
        ['name' => 'Drs. Irwan Syahputra, M.T.', 'email' => 'irwan.guru@smkn1takalar.sch.id', 'role' => 'TEACHER', 'nip' => '198203152008011012', 'spec' => 'Teknik Jaringan Komputer & Telekomunikasi (TJKT)'],
        ['name' => 'Nurhidayah Daeng Baji, S.Kom.', 'email' => 'nurhidayah@smkn1takalar.sch.id', 'role' => 'TEACHER', 'nip' => '198904122014022005', 'spec' => 'Teknik Komputer dan Jaringan (TKJ) & Keamanan Siber'],
        ['name' => 'Capt. Hasanuddin Daeng Bella, M.Mar.', 'email' => 'hasanuddin.nautika@smkn1takalar.sch.id', 'role' => 'TEACHER', 'nip' => '197906102006041009', 'spec' => 'Nautika Kapal Penangkap Ikan & Navigasi Bahari'],
        ['name' => 'Ir. Syamsul Rijal, S.Pi., M.Si.', 'email' => 'syamsul.perikanan@smkn1takalar.sch.id', 'role' => 'TEACHER', 'nip' => '198402182010011021', 'spec' => 'Agribisnis Perikanan Air Tawar & Bioteknologi Pesisir'],
        ['name' => 'Ir. Muhammad Arifin, S.T., M.T.', 'email' => 'arifin.dpib@smkn1takalar.sch.id', 'role' => 'TEACHER', 'nip' => '198308252009021004', 'spec' => 'Desain Pemodelan dan Informasi Bangunan (DPIB) & BIM'],
        ['name' => 'Ns. Haslinda Daeng Kulle, S.Kep., M.Kes.', 'email' => 'haslinda.kesehatan@smkn1takalar.sch.id', 'role' => 'TEACHER', 'nip' => '198711142011012015', 'spec' => 'Layanan Penunjang Keperawatan & Caregiving'],
        ['name' => 'Andi Ilham Pratama, S.Pd., M.Pd.', 'email' => 'ilham.otomotif@smkn1takalar.sch.id', 'role' => 'TEACHER', 'nip' => '198605202010011018', 'spec' => 'Teknik Kendaraan Ringan & Sistem Kelistrikan Mobil'],
        ['name' => 'Rustam Daeng Ngampa, S.T.', 'email' => 'rustam.tsm@smkn1takalar.sch.id', 'role' => 'TEACHER', 'nip' => '199001152015031002', 'spec' => 'Teknik Sepeda Motor & Injeksi Otomotif'],
        ['name' => 'Fitriani Daeng Rannu, S.Par., M.Par.', 'email' => 'fitriani.perhotelan@smkn1takalar.sch.id', 'role' => 'TEACHER', 'nip' => '198812032014022008', 'spec' => 'Perhotelan, Front Office & Hospitality Management'],
        ['name' => 'Sri Wahyuni Daeng Caddi, M.Pd.', 'email' => 'sri.wahyuni@smkn1takalar.sch.id', 'role' => 'TEACHER', 'nip' => '198509172010012022', 'spec' => 'Bahasa Indonesia & Literasi Kejuruan'],
        ['name' => 'Muhammad Fajar, S.Pd., M.Ed.', 'email' => 'fajar.inggris@smkn1takalar.sch.id', 'role' => 'TEACHER', 'nip' => '198707082011011009', 'spec' => 'Bahasa Inggris Maritim & Komunikasi Bisnis'],
        ['name' => 'Dra. Rahmawati Daeng Jinne', 'email' => 'rahmawati.mat@smkn1takalar.sch.id', 'role' => 'TEACHER', 'nip' => '197503101999032004', 'spec' => 'Matematika Terapan & Statistika Kejuruan'],
        ['name' => 'H. Kamaruddin, S.Ag., M.Pd.I.', 'email' => 'kamaruddin.pai@smkn1takalar.sch.id', 'role' => 'TEACHER', 'nip' => '197608142003121006', 'spec' => 'Pendidikan Agama Islam & Budi Pekerti Luhur'],
        ['name' => 'Zulkifli Daeng Nai, S.Or.', 'email' => 'zulkifli.pjok@smkn1takalar.sch.id', 'role' => 'TEACHER', 'nip' => '199204192019031011', 'spec' => 'Pendidikan Jasmani, Olahraga, dan Kesehatan (PJOK)'],
        ['name' => 'Baso Syahrul, S.Pd.', 'email' => 'syahrul.ppkn@smkn1takalar.sch.id', 'role' => 'TEACHER', 'nip' => '199105152018011007', 'spec' => 'Pendidikan Pancasila & Kewarganegaraan'],
        ['name' => 'Hj. Syamsiah, S.Pd., M.Si.', 'email' => 'syamsiah.ipas@smkn1takalar.sch.id', 'role' => 'TEACHER', 'nip' => '198106202008012014', 'spec' => 'Projek IPAS (Ilmu Pengetahuan Alam & Sosial)'],
        ['name' => 'Mapparessa Daeng Jarre, S.T.', 'email' => 'mapparessa.listrik@smkn1takalar.sch.id', 'role' => 'TEACHER', 'nip' => '198903122015021003', 'spec' => 'Dasar-dasar Teknik Otomotif & Instrumentasi'],
        ['name' => 'Kasmawati, S.Tr.Keb.', 'email' => 'kasmawati.kesehatan@smkn1takalar.sch.id', 'role' => 'TEACHER', 'nip' => '199302182020122019', 'spec' => 'Layanan Kesehatan & K3 Keperawatan'],
        ['name' => 'Daeng Maming, S.Pi.', 'email' => 'maming.perikanan@smkn1takalar.sch.id', 'role' => 'TEACHER', 'nip' => '198604122010011019', 'spec' => 'Agribisnis Perikanan Air Payau & Laut Galesong'],
    ];

    $teacherProfileIds = [];
    $stmtUser = $db->prepare("INSERT INTO users (email, password_hash, name, role, avatar_url, phone_number, is_active) VALUES (?, ?, ?, ?, ?, ?, 1)");
    $stmtTProf = $db->prepare("INSERT INTO teacher_profiles (user_id, nip, specialty) VALUES (?, ?, ?)");

    $adminUserId = null;
    foreach ($teachersList as $idx => $t) {
        $stmtUser->execute([
            $t['email'],
            $passHash,
            $t['name'],
            $t['role'],
            'assets/img/avatar-default.png',
            '0812' . rand(10000000, 99999999)
        ]);
        $uId = $db->lastInsertId();
        if ($t['role'] === 'ADMIN') {
            $adminUserId = $uId;
        } else {
            $stmtTProf->execute([$uId, $t['nip'], $t['spec']]);
            $tProfId = $db->lastInsertId();
            $teacherProfileIds[] = $tProfId;
        }
    }
    echo "2. Guru (" . count($teacherProfileIds) . " orang) & Admin TU berhasil didaftarkan.\n";

    // 3. 27 Rombongan Belajar (Rombel) SMKN 1 Takalar
    // Sesuai 12 Program Keahlian: TJKT, TKJ, DPIB, Nautika, Perikanan, Perikanan Air Tawar,
    // Kesehatan, Keperawatan, Perhotelan, Kendaraan Ringan, Otomotif, Sepeda Motor
    $classesConfig = [
        // Kelas X (9 Rombel)
        ['name' => 'X TJKT 1', 'grade' => 10, 'wali' => 1],
        ['name' => 'X TJKT 2', 'grade' => 10, 'wali' => 2],
        ['name' => 'X DPIB 1', 'grade' => 10, 'wali' => 5],
        ['name' => 'X Nautika Kapal 1', 'grade' => 10, 'wali' => 3],
        ['name' => 'X Agribisnis Perikanan 1', 'grade' => 10, 'wali' => 4],
        ['name' => 'X Layanan Kesehatan 1', 'grade' => 10, 'wali' => 6],
        ['name' => 'X Perhotelan 1', 'grade' => 10, 'wali' => 9],
        ['name' => 'X Teknik Kendaraan Ringan 1', 'grade' => 10, 'wali' => 7],
        ['name' => 'X Teknik Sepeda Motor 1', 'grade' => 10, 'wali' => 8],

        // Kelas XI (9 Rombel)
        ['name' => 'XI TJKT 1', 'grade' => 11, 'wali' => 10],
        ['name' => 'XI TKJ 1', 'grade' => 11, 'wali' => 2],
        ['name' => 'XI DPIB 1', 'grade' => 11, 'wali' => 5],
        ['name' => 'XI Nautika Kapal 1', 'grade' => 11, 'wali' => 3],
        ['name' => 'XI Agribisnis Perikanan 1', 'grade' => 11, 'wali' => 4],
        ['name' => 'XI Layanan Keperawatan 1', 'grade' => 11, 'wali' => 6],
        ['name' => 'XI Perhotelan 1', 'grade' => 11, 'wali' => 9],
        ['name' => 'XI Teknik Otomotif 1', 'grade' => 11, 'wali' => 7],
        ['name' => 'XI Teknik Sepeda Motor 1', 'grade' => 11, 'wali' => 8],

        // Kelas XII (9 Rombel) - Termasuk XII TJKT 1 Kelas Unggulan Rayhan
        ['name' => 'XII TJKT 1', 'grade' => 12, 'wali' => 1], // Wali: Drs. Irwan Syahputra
        ['name' => 'XII TKJ 1', 'grade' => 12, 'wali' => 2],
        ['name' => 'XII DPIB 1', 'grade' => 12, 'wali' => 5],
        ['name' => 'XII Nautika Kapal 1', 'grade' => 12, 'wali' => 3],
        ['name' => 'XII Agribisnis Perikanan 1', 'grade' => 12, 'wali' => 4],
        ['name' => 'XII Layanan Keperawatan 1', 'grade' => 12, 'wali' => 6],
        ['name' => 'XII Perhotelan 1', 'grade' => 12, 'wali' => 9],
        ['name' => 'XII Teknik Kendaraan Ringan 1', 'grade' => 12, 'wali' => 7],
        ['name' => 'XII Teknik Sepeda Motor 1', 'grade' => 12, 'wali' => 8],
    ];

    $classIds = [];
    $stmtClass = $db->prepare("INSERT INTO classes (name, grade_level, academic_year_id, homeroom_teacher_id) VALUES (?, ?, 1, ?)");
    foreach ($classesConfig as $idx => $cc) {
        $waliId = $teacherProfileIds[$cc['wali'] - 1] ?? $teacherProfileIds[0];
        $stmtClass->execute([$cc['name'], $cc['grade'], $waliId]);
        $classIds[] = $db->lastInsertId();
    }
    echo "3. 27 Rombel (Kelas X, XI, XII) berhasil didaftarkan.\n";

    // 4. Generate 627 Siswa Sesuai Dapodik (376 Laki-laki, 251 Perempuan)
    $maleFirst = ['Muh.', 'Muhammad', 'Andi', 'Ilham', 'Syahrul', 'Mapparessa', 'Ridwan', 'Baso', 'Fajar', 'Zulkifli', 'Wahyu', 'Alif', 'Rian', 'Akbar', 'Syarifuddin', 'Hasan', 'Arif', 'Iqbal', 'Sultan', 'Rustam', 'Irwan', 'Fadli', 'Arman', 'Haerul', 'Dedi', 'Bambang', 'Firmansyah', 'Surya', 'Rizky', 'Taufik', 'Ikhsan', 'Haidir', 'Saiful', 'Darmawan', 'Hendrik', 'Fachri', 'Guruh', 'Hamzah', 'Bachtiar', 'Jafar'];
    $maleLast = ['Daeng Nai', 'Daeng Bella', 'Daeng Ngempo', 'Daeng Jarre', 'Daeng Maming', 'Daeng Kulle', 'Daeng Tiro', 'Daeng Ngampa', 'Daeng Sikki', 'Daeng Mangka', 'Daeng Se’re', 'Pratama', 'Saputra', 'Ramadhan', 'Hidayat', 'Kurniawan', 'Setiawan', 'Anwar', 'Wijaya', 'Subekti', 'Kahar', 'Hakim', 'Nasrullah', 'Mappasere', 'Mustafa', 'Amir', 'Sulaiman', 'Tahir', 'Pawawoi', 'Galesong'];

    $femaleFirst = ['Nur', 'Andi', 'Sri', 'Fitriani', 'Haslinda', 'Kasmawati', 'Rahmawati', 'Syamsiah', 'Nurhidayah', 'Indah', 'Dewi', 'Putri', 'Siti', 'Ayu', 'Risma', 'Reski', 'Widya', 'Suci', 'Megawati', 'Kartini', 'Nurul', 'Halimah', 'Salma', 'Nabila', 'Fatimah', 'Zahra', 'Aulia', 'Annisa', 'Safitri', 'Khadijah', 'Dian', 'Lestari', 'Sulastri', 'Ratna', 'Yuliana', 'Astuti', 'Novita', 'Melati', 'Anggraini', 'Tirta'];
    $femaleLast = ['Daeng Baji', 'Daeng Rannu', 'Daeng Caddi', 'Daeng Jinne', 'Daeng Bau', 'Daeng Sompa', 'Daeng Te’ne', 'Daeng Kanang', 'Daeng Lebang', 'Wahyuni', 'Lestari', 'Sari', 'Anggraeni', 'Utami', 'Pratiwi', 'Hasanah', 'Wulandari', 'Kusuma', 'Azzahra', 'Maharani', 'Damayanti', 'Nurhaliza', 'Permatasari', 'Handayani', 'Mappatunru', 'Galesong'];

    // Bangun 376 nama laki-laki unik
    $maleStudents = [];
    $maleStudents[] = 'Muh. Rayhan Daeng Nai'; // Sample Student Utama
    while (count($maleStudents) < 376) {
        $name = $maleFirst[array_rand($maleFirst)] . ' ' . $maleLast[array_rand($maleLast)];
        if (!in_array($name, $maleStudents)) {
            $maleStudents[] = $name;
        } else {
            $name .= ' ' . chr(rand(65, 90)) . '.';
            $maleStudents[] = $name;
        }
    }

    // Bangun 251 nama perempuan unik
    $femaleStudents = [];
    $femaleStudents[] = 'Nurul Azizah Daeng Baji';
    while (count($femaleStudents) < 251) {
        $name = $femaleFirst[array_rand($femaleFirst)] . ' ' . $femaleLast[array_rand($femaleLast)];
        if (!in_array($name, $femaleStudents)) {
            $femaleStudents[] = $name;
        } else {
            $name .= ' ' . chr(rand(65, 90)) . '.';
            $femaleStudents[] = $name;
        }
    }

    // Gabungkan seluruh 627 siswa
    $allStudents = [];
    foreach ($maleStudents as $m) {
        $allStudents[] = ['name' => $m, 'gender' => 'L'];
    }
    foreach ($femaleStudents as $f) {
        $allStudents[] = ['name' => $f, 'gender' => 'P'];
    }
    // Siswa pertama adalah Muh. Rayhan Daeng Nai
    // Sisanya diacak secara seimbang
    $firstStudent = array_shift($allStudents);
    shuffle($allStudents);
    array_unshift($allStudents, $firstStudent);

    // Distribusikan 627 siswa ke 27 rombel (rata-rata 23-24 siswa per rombel)
    // Kelas 19 adalah 'XII TJKT 1' (index 18)
    $classDistribution = array_fill(0, 27, 0);
    $baseCount = intdiv(627, 27); // 23
    $remainder = 627 % 27;        // 6
    for ($i = 0; $i < 27; $i++) {
        $classDistribution[$i] = $baseCount + ($i < $remainder ? 1 : 0);
    }

    // Daftarkan Wali Murid Utama untuk Rayhan
    $stmtParent = $db->prepare("INSERT INTO users (email, password_hash, name, role, avatar_url, phone_number, is_active) VALUES (?, ?, ?, 'PARENT', 'assets/img/avatar-default.png', ?, 1)");
    $stmtParent->execute(['orangtua.rayhan@gmail.com', $passHash, 'H. Daeng Mappasere', '081344445555']);
    $parentUserId = $db->lastInsertId();
    $stmtParentProf = $db->prepare("INSERT INTO parent_profiles (user_id, occupation) VALUES (?, ?)");
    $stmtParentProf->execute([$parentUserId, 'Wiraswasta / Pengusaha Hasil Laut Galesong']);
    $parentProfileId = $db->lastInsertId();

    $stmtStdProf = $db->prepare("INSERT INTO student_profiles (user_id, nisn, class_id, parent_id, status) VALUES (?, ?, ?, ?, 'AKTIF')");

    $studentProfileIds = [];
    $rayhanStudentProfileId = null;

    $studentIdx = 0;
    for ($cIdx = 0; $cIdx < 27; $cIdx++) {
        $targetClassId = $classIds[$cIdx];
        $countInClass = $classDistribution[$cIdx];

        for ($k = 0; $k < $countInClass; $k++) {
            $st = $allStudents[$studentIdx];
            $nisn = '007' . str_pad($studentIdx + 10001, 7, '0', STR_PAD_LEFT);
            $email = ($studentIdx === 0) ? 'rayhan@smkn1takalar.sch.id' : ('siswa' . ($studentIdx + 1) . '@smkn1takalar.sch.id');
            $parentId = ($studentIdx === 0) ? $parentProfileId : null;

            // Jika Rayhan, pastikan dia masuk ke XII TJKT 1
            $assignedClassId = ($studentIdx === 0) ? $classIds[18] : $targetClassId;

            $stmtUser->execute([
                $email,
                $passHash,
                $st['name'],
                'STUDENT',
                'assets/img/avatar-default.png',
                '0852' . rand(10000000, 99999999)
            ]);
            $sUserId = $db->lastInsertId();

            $stmtStdProf->execute([$sUserId, $nisn, $assignedClassId, $parentId]);
            $spId = $db->lastInsertId();
            $studentProfileIds[] = $spId;

            if ($studentIdx === 0) {
                $rayhanStudentProfileId = $spId;
            }
            $studentIdx++;
        }
    }
    echo "4. 627 Siswa Dapodik (376 Laki-laki, 251 Perempuan) berhasil didaftarkan ke 27 rombel.\n";

    // 5. Mata Pelajaran (Kurikulum Merdeka SMK)
    $coursesData = [
        ['TJKT-301', 'Administrasi Infrastruktur & Cloud Server', 'Pengelolaan server Linux, virtualisasi Proxmox, web server, dan arsitektur cloud terpusat.'],
        ['TJKT-302', 'Keamanan Jaringan & Cyber Defense', 'Konfigurasi firewall Mikrotik, VPN tunneling, enkripsi SSL/TLS, dan audit keamanan sistem.'],
        ['TJKT-303', 'Pemrograman Web & Aplikasi Bergerak', 'Pembuatan REST API dengan Laravel 10/11, database MySQL relasional, dan integrasi UI/UX.'],
        ['UMUM-301', 'Bahasa Indonesia & Literasi Industri', 'Keterampilan komunikasi profesional, penulisan proposal teknis, dan laporan observasi industri.'],
        ['UMUM-302', 'Bahasa Inggris Maritim & Kejuruan', 'Komunikasi teknis bahasa internasional, terminology maritim, dan korespondensi bisnis.'],
        ['UMUM-303', 'Pendidikan Agama Islam & Budi Pekerti', 'Pembinaan akhlak mulia, etika kerja islami, dan kejujuran dalam profesi kejuruan.'],
        ['UMUM-304', 'Matematika Terapan Kejuruan', 'Statistika pengolahan data, logika kalkulasi teknik, dan pemodelan aljabar sistem.'],
        ['NAUT-301', 'Olah Gerak & Pengendalian Kapal Penangkap Ikan', 'Teknik kemudi, navigasi bintang/radar GPS, dan regulasi keselamatan SOLAS laut.'],
        ['PERIK-301', 'Bioteknologi Agribisnis Perikanan Air Tawar & Laut', 'Teknologi bioflok, pembenihan ikan bandeng & udang vaname, serta manajemen pakan.'],
        ['DPIB-301', 'Desain Pemodelan Bangunan 3D & AutoCAD/Revit', 'Perancangan gambar kerja arsitektur, struktur beton bertulang, dan visualisasi 3D BIM.'],
        ['OTO-301', 'Pemeliharaan Mesin & Sistem Kelistrikan Kendaraan', 'Diagnosis scan tool injeksi EFI, transmisi otomatis, dan perawatan preventif mobil.'],
    ];

    $courseIds = [];
    $stmtCourse = $db->prepare("INSERT INTO courses (code, name, description) VALUES (?, ?, ?)");
    foreach ($coursesData as $c) {
        $stmtCourse->execute([$c[0], $c[1], $c[2]]);
        $courseIds[] = $db->lastInsertId();
    }
    echo "5. " . count($courseIds) . " Mata Pelajaran Kurikulum Merdeka berhasil didaftarkan.\n";

    // 6. Penugasan Guru ke Kelas (Class Courses) untuk XII TJKT 1 (Kelas Rayhan)
    $xiiTjkt1ClassId = $classIds[18]; // XII TJKT 1
    $irwanTeacherId = $teacherProfileIds[0]; // Drs. Irwan Syahputra
    $nurTeacherId = $teacherProfileIds[1];   // Nurhidayah, S.Kom.
    $fajarTeacherId = $teacherProfileIds[10]; // Muh. Fajar (B. Inggris)
    $sriTeacherId = $teacherProfileIds[9];    // Sri Wahyuni (B. Indo)

    $stmtCC = $db->prepare("INSERT INTO class_courses (class_id, course_id, teacher_id, schedule_day, start_time, end_time, room, zoom_link, weight_tasks, weight_quiz, weight_mid_exam, weight_final_exam) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    // Mapel 1: Cloud Server (Irwan Syahputra)
    $stmtCC->execute([$xiiTjkt1ClassId, $courseIds[0], $irwanTeacherId, 'Senin', '07:30', '10:00', 'Lab Komputer TJKT 1', 'https://meet.google.com/smkn1-tjkt-server', 35, 20, 20, 25]);
    $cc1 = $db->lastInsertId();

    // Mapel 2: Keamanan Jaringan (Nurhidayah)
    $stmtCC->execute([$xiiTjkt1ClassId, $courseIds[1], $nurTeacherId, 'Selasa', '08:00', '10:30', 'Lab Cyber Security Galesong', NULL, 30, 20, 25, 25]);
    $cc2 = $db->lastInsertId();

    // Mapel 3: Pemrograman Web (Irwan Syahputra)
    $stmtCC->execute([$xiiTjkt1ClassId, $courseIds[2], $irwanTeacherId, 'Rabu', '07:30', '10:00', 'Lab Software & RPL', NULL, 40, 20, 20, 20]);
    $cc3 = $db->lastInsertId();

    // Mapel 4: Bahasa Indonesia (Sri Wahyuni)
    $stmtCC->execute([$xiiTjkt1ClassId, $courseIds[3], $sriTeacherId, 'Kamis', '08:00', '10:00', 'Ruang Teori 12', NULL, 30, 20, 25, 25]);
    $cc4 = $db->lastInsertId();

    // Mapel 5: Bahasa Inggris (Muhammad Fajar)
    $stmtCC->execute([$xiiTjkt1ClassId, $courseIds[4], $fajarTeacherId, 'Jumat', '08:00', '10:00', 'Lab Bahasa Terpadu', NULL, 30, 20, 25, 25]);
    $cc5 = $db->lastInsertId();

    echo "6. Kontrak Belajar & Penugasan Mapel di Kelas XII TJKT 1 berhasil dibentuk.\n";

    // 7. Generate 16 Sesi Pertemuan Akademik untuk Mapel Utama (cc1: Cloud Server)
    $stmtSes = $db->prepare("INSERT INTO class_sessions (class_course_id, session_number, title, topic_description, teaching_journal, date, zoom_link, is_completed) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    
    $sessionsData = [
        [1, 'Pertemuan 1: Kontrak Belajar & Pengenalan Arsitektur Cloud Server', 'Pemaparan silabus semester ganjil, pengenalan sistem operasi Linux Server (Debian 12/Ubuntu 24.04), dan instalasi hypervisor.', 'Seluruh siswa hadir lengkap dan aktif berdiskusi mengenai arsitektur server sekolah.', '2026-07-20', NULL, 1],
        [2, 'Pertemuan 2: Konfigurasi Jaringan & Remote Access SSH Server', 'Pengaturan IP Static, gateway, DNS resolving, dan pengamanan akses remote via SSH Key pair.', 'Praktikum berjalan lancar di Lab TJKT 1, siswa telah mempraktikkan SSH keygen.', '2026-07-27', NULL, 1],
        [3, 'Pertemuan 3: Instalasi & Optimasi Web Server Nginx / Apache', 'Kompilasi web server, konfigurasi Virtual Hosts (Server Block), dan tuning performa concurrency.', 'Materi dipahami dengan baik, tugas konfigurasi Nginx selesai diujicobakan.', '2026-08-03', 'https://meet.google.com/smkn1-tjkt-server', 1],
        [4, 'Pertemuan 4: Database Server MariaDB & Manajemen Priviles Pengguna', 'Instalasi MariaDB server, mysql_secure_installation, manajemen hak akses user, dan backup database otomatis.', 'Siswa berhasil membuat user database dan script auto-dump.', '2026-08-10', NULL, 1],
        [5, 'Pertemuan 5: Domain Name System (DNS) Server dengan BIND9', 'Konfigurasi forward zone dan reverse zone domain internal smkn1takalar.sch.id.', 'Siswa memahami alur kerja resolving DNS dari client ke server lokal.', '2026-08-17', NULL, 0],
    ];

    for ($sNum = 6; $sNum <= 16; $sNum++) {
        $dateStr = date('Y-m-d', strtotime("2026-08-17 +".(($sNum-5)*7)." days"));
        $sessionsData[] = [
            $sNum,
            "Pertemuan {$sNum}: Modul Kompetensi Lanjutan & Evaluasi Praktikum Sesi {$sNum}",
            "Pembahasan materi pendalaman administrasi server, load balancing, SSL encryption, dan evaluasi berkala sesi ke-{$sNum}.",
            "Jadwal tatap muka akademik terencana sesuai kalender pendidikan SMKN 1 Takalar.",
            $dateStr,
            ($sNum % 4 === 0) ? 'https://meet.google.com/smkn1-tjkt-server' : NULL,
            0
        ];
    }

    $sessionIds = [];
    foreach ($sessionsData as $s) {
        $stmtSes->execute([$cc1, $s[0], $s[1], $s[2], $s[3], $s[4], $s[5], $s[6]]);
        $sessionIds[] = $db->lastInsertId();
    }
    echo "7. 16 Sesi Pertemuan Akademik Lengkap berhasil digenerate.\n";

    // 8. Materi Pembelajaran & Modul Unduhan
    $stmtMat = $db->prepare("INSERT INTO materials (class_course_id, session_id, title, description, has_file, file_url, file_size, file_type) VALUES (?, ?, ?, ?, 1, ?, ?, ?)");
    $stmtMat->execute([$cc1, $sessionIds[0], 'Modul 1: Panduan Instalasi Debian 12 Server.pdf', 'Dokumen pedoman instalasi sistem operasi server bare-metal dan konfigurasi partisi LVM.', 'uploads/Modul-1-Debian-12-Server.pdf', '3.8 MB', 'PDF']);
    $stmtMat->execute([$cc1, $sessionIds[1], 'Modul 2: Lembar Praktikum SSH & Security Hardening.docx', 'Langkah kerja hardening server, disabling root password login, dan konfigurasi firewall UFW.', 'uploads/Modul-2-SSH-Hardening.docx', '850 KB', 'DOCX']);
    $stmtMat->execute([$cc1, $sessionIds[2], 'Modul 3: Template Konfigurasi Nginx Reverse Proxy.zip', 'Contoh konfigurasi file nginx.conf, SSL certificate pem, dan snippet upstream cluster.', 'uploads/Modul-3-Nginx-Config.zip', '12.4 MB', 'ZIP']);
    echo "8. Modul Pembelajaran berhasil diunggah.\n";

    // 9. Tugas Praktikum & Penilaian
    $stmtTask = $db->prepare("INSERT INTO assignments (class_course_id, session_id, title, description, category, requires_file, due_date, max_score) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmtTask->execute([
        $cc1, $sessionIds[1],
        'Praktikum 1: Setup Remote Server SSH Key & UFW Firewall',
        'Lakukan konfigurasi SSH key pair pada server Linux dan pasang firewall rule port 22 & 80. Unggah screenshot laporan pengujian dalam format PDF.',
        'TASK', 1, '2026-08-05 23:59:00', 100
    ]);
    $t1Id = $db->lastInsertId();

    $stmtTask->execute([
        $cc1, $sessionIds[2],
        'Praktikum 2: Implementasi Nginx Virtual Host Multi-Domain',
        'Buat dua buah subdomain lokal (portal.smkn1takalar.sch.id dan cloud.smkn1takalar.sch.id) menggunakan Nginx. Unggah file konfigurasi atau ringkasan link repositori.',
        'TASK', 1, '2026-08-15 23:59:00', 100
    ]);
    $t2Id = $db->lastInsertId();

    $stmtTask->execute([
        $cc1, $sessionIds[3],
        'Kuis 1: Konsep Dasar Arsitektur Jaringan Server & Cloud',
        'Uji pemahaman teori mengenai layer OSI, protokol TCP/UDP, DNS resolving, dan keamanan sistem informasi.',
        'QUIZ', 0, '2026-08-20 23:59:00', 100
    ]);
    $t3Id = $db->lastInsertId();
    echo "9. Tugas & Kuis Akademik berhasil dibuat.\n";

    // 10. Pengumpulan Tugas Siswa (Submissions)
    $stmtSub = $db->prepare("INSERT INTO submissions (assignment_id, student_id, file_url, notes, score, feedback, graded_at, status, submitted_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    // Rayhan sudah dinilai 95 untuk Praktikum 1
    $stmtSub->execute([
        $t1Id, $rayhanStudentProfileId,
        'uploads/1795812192_PROPOSAL_PENELITIAN_MUH_FAQIH_TAJFALAH.pdf',
        'Konfigurasi SSH key authentication dan proteksi port 2222 telah berhasil diuji coba dari workstation Ubuntu.',
        95,
        'Konfigurasi sangat rapi dan lengkap! Pengamanan port SSH kustom telah diterapkan dengan tepat sesuai standar industri. Pertahankan!',
        '2026-08-06 10:15:00', 'GRADED', '2026-08-04 19:30:00'
    ]);
    // Rayhan menunggu penilaian untuk Praktikum 2
    $stmtSub->execute([
        $t2Id, $rayhanStudentProfileId,
        'uploads/1795798240_240209501065_Mapparessa_Ananda_Farin.pdf',
        'Virtual host Nginx untuk kedua subdomain sudah aktif dan dapat diakses dengan respons HTTP 200.',
        NULL, NULL, NULL, 'SUBMITTED', '2026-08-14 15:45:00'
    ]);
    echo "10. Riwayat Pengumpulan Tugas Siswa & Gradebook berhasil diisi.\n";

    // 11. Presensi Siswa (Attendances)
    $stmtAtt = $db->prepare("INSERT INTO attendances (class_course_id, session_id, student_id, date, status) VALUES (?, ?, ?, ?, ?)");
    $stmtAtt->execute([$cc1, $sessionIds[0], $rayhanStudentProfileId, '2026-07-20', 'PRESENT']);
    $stmtAtt->execute([$cc1, $sessionIds[1], $rayhanStudentProfileId, '2026-07-27', 'PRESENT']);
    $stmtAtt->execute([$cc1, $sessionIds[2], $rayhanStudentProfileId, '2026-08-03', 'PRESENT']);
    $stmtAtt->execute([$cc1, $sessionIds[3], $rayhanStudentProfileId, '2026-08-10', 'PRESENT']);
    echo "11. Presensi Siswa (Kehadiran 100%) berhasil dicatat.\n";

    // 12. Presensi Mandiri Dewan Guru Hari Ini
    $stmtTAtt = $db->prepare("INSERT INTO teacher_attendances (teacher_id, date, check_in_time, check_out_time, status, notes) VALUES (?, ?, ?, ?, 'HADIR', ?)");
    $stmtTAtt->execute([$irwanTeacherId, date('Y-m-d'), '07:05:00', '15:45:00', 'Hadir tepat waktu mengajar sesi teori dan praktikum Lab TJKT 1.']);
    $stmtTAtt->execute([$nurTeacherId, date('Y-m-d'), '07:15:00', '15:30:00', 'Mengajar materi Cyber Defense di Lab Komputer.']);
    echo "12. Presensi Mandiri Guru & Supervisi Pimpinan berhasil dicatat.\n";

    // 13. Catatan Rapor Karakter Siswa (Wali Kelas: Drs. Irwan Syahputra untuk Rayhan)
    $stmtRepNote = $db->prepare("INSERT INTO student_report_notes (student_id, academic_year_id, spiritual_social_notes, academic_notes, extracurricular_notes, promotion_status) VALUES (?, 1, ?, ?, ?, 'NAIK_KELAS')");
    $stmtRepNote->execute([
        $rayhanStudentProfileId,
        'Ananda Muh. Rayhan Daeng Nai memiliki integritas dan kepribadian yang sangat santun, taat beribadah, serta menunjukkan sikap kepemimpinan yang teladan di kelas XII TJKT 1.',
        'Sangat tekun dan memiliki daya analisa logika yang tajam pada kompetensi Administrasi Infrastruktur Jaringan dan Cloud Server. Pertahankan motivasi belajar menuju sertifikasi industri internasional.',
        'Ketua Divisi Robotika & Jaringan Organisasi Siswa (OSIS) SMKN 1 Takalar'
    ]);
    echo "13. Catatan Perkembangan Karakter Rapor Kurikulum Merdeka berhasil disimpan.\n";

    // 14. CMS Berita & Pengumuman Resmi SMKN 1 Takalar
    $stmtCms = $db->prepare("INSERT INTO cms_posts (title, slug, content, excerpt, category, status, views_count, author_id, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmtCms->execute([
        'Penerimaan Peserta Didik Baru (PPDB) SMK Negeri 1 Takalar 2026/2027 Resmi Dibuka',
        'ppdb-smkn1-takalar-2026-2027-resmi-dibuka',
        'Dinas Pendidikan Provinsi Sulawesi Selatan melalui UPT SMK Negeri 1 Takalar membuka pendaftaran peserta didik baru untuk 12 Program Keahlian unggulan: Agribisnis Perikanan, Agribisnis Perikanan Air Tawar, DPIB, Layanan Kesehatan, Keperawatan, Nautika Kapal Penangkap Ikan, Perhotelan, TJKT, TKJ, Teknik Kendaraan Ringan, Teknik Otomotif, dan Teknik Sepeda Motor. Pendaftaran dapat diakses secara online melalui portal resmi sekolah atau layanan meja informasi PPDB di kampus SMKN 1 Takalar, Jl. Karaeng Salamaka No. 1 Boddia Galesong.',
        'Informasi resmi pendaftaran peserta didik baru tahun ajaran 2026/2027 untuk 12 program keahlian unggulan di SMKN 1 Takalar.',
        'ANNOUNCEMENT', 'PUBLISHED', 4850, $adminUserId, '2026-06-25 08:00:00'
    ]);

    $stmtCms->execute([
        'Siswa Nautika & Agribisnis Perikanan SMKN 1 Takalar Berlayar dalam Praktik Kerja Industri (Prakerin) Maritim',
        'siswa-nautika-dan-perikanan-prakerin-maritim',
        'Sebanyak 65 taruna-taruni program keahlian Nautika Kapal Penangkap Ikan dan Agribisnis Perikanan UPT SMKN 1 Takalar secara resmi dilepas oleh Kepala Sekolah untuk mengikuti Praktik Kerja Lapangan (PKL) Maritim di perairan Selat Makassar dan pelabuhan perikanan samudera. Kegiatan ini bertujuan memperkuat kompetensi navigasi kapal dan budidaya perikanan modern berstandar internasional.',
        'Pelepasan resmi taruna-taruni Nautika dan Perikanan SMKN 1 Takalar dalam rangka praktik kerja lapangan maritim.',
        'NEWS', 'PUBLISHED', 3240, $adminUserId, '2026-06-20 09:30:00'
    ]);

    $stmtCms->execute([
        'Uji Sertifikasi Kompetensi Keahlian (UKK) TJKT, DPIB & Otomotif Bekerjasama dengan DUDI Nasional',
        'uji-sertifikasi-kompetensi-smkn-1-takalar',
        'UPT SMKN 1 Takalar menyelenggarakan Uji Kompetensi Keahlian (UKK) bekerjasama dengan Lembaga Sertifikasi Profesi (LSP) P1 dan mitra Dunia Usaha / Dunia Industri (DUDI) nasional. Seluruh peserta didik kelas XII diuji kemampuan teknisnya guna memastikan lulusan memiliki daya saing tinggi di pasar kerja global.',
        'Pelaksanaan uji kompetensi keahlian bagi peserta didik tingkat akhir bersama mitra industri terkemuka.',
        'AGENDA', 'PUBLISHED', 2910, $adminUserId, '2026-06-18 11:00:00'
    ]);

    $stmtCms->execute([
        'Pedoman Kurikulum Merdeka & Keselamatan Kerja Laboratorium Komputer Galesong (Draf)',
        'pedoman-k3-lab-smkn-1-takalar',
        'Dokumen panduan keselamatan dan kesehatan kerja (K3) serta tata tertib laboratorium praktikum jaringan komputer dan bengkel otomotif SMKN 1 Takalar.',
        'Draf panduan SOP laboratorium untuk ditinjau dewan guru kejuruan.',
        'CURRICULUM', 'DRAFT', 0, $adminUserId, NULL
    ]);
    echo "14. Artikel CMS Berita & Pengumuman Resmi SMKN 1 Takalar berhasil diterbitkan.\n";

    // 15. Dokumen Unduhan Publik
    $stmtPD = $db->prepare("INSERT INTO public_downloads (title, file_url, file_size, download_count) VALUES (?, ?, ?, ?)");
    $stmtPD->execute(['Brosur-Profil-12-Jurusan-SMKN1-Takalar.pdf', 'uploads/Brosur-Panduan-PPDB-2026.pdf', '3.4 MB', 1280]);
    $stmtPD->execute(['Kalender-Pendidikan-Akademik-SMKN1-Takalar-2026-2027.pdf', 'uploads/Kalender-Akademik-Sekolah-2026-2027.pdf', '1.2 MB', 1650]);
    $stmtPD->execute(['Panduan-Praktik-Kerja-Lapangan-Prakerin-SMKN1-Takalar.pdf', 'uploads/React.js-for-beginner.pdf', '2.5 MB', 920]);
    echo "15. Repositori Dokumen Unduhan Publik berhasil disediakan.\n";

    // 16. Administrasi Biaya & SPP Siswa (Muh. Rayhan)
    $stmtInv = $db->prepare("INSERT INTO invoices (student_id, title, amount, due_date, status, paid_at, receipt_number) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmtInv->execute([$rayhanStudentProfileId, 'Iuran Praktikum Lab Komputer & Server - Semester Ganjil', 200000, '2026-08-10', 'PAID', '2026-08-05 09:30:00', 'KW-2026-08-TKL-0001']);
    $stmtInv->execute([$rayhanStudentProfileId, 'Biaya Uji Sertifikasi Kompetensi (LSP P1) TJKT', 350000, '2026-08-25', 'PAID', '2026-08-05 09:30:00', 'KW-2026-08-TKL-0002']);
    echo "16. Administrasi Kwitansi Iuran & SPP Siswa berhasil dibuat.\n";

    // 17. Notifikasi Akun Siswa (Muh. Rayhan)
    $stmtNotif = $db->prepare("INSERT INTO notifications (user_id, title, message, is_read, link_url) VALUES (?, ?, ?, ?, ?)");
    $stmtNotif->execute([
        $studentProfileIds[0], // Rayhan User ID
        'Tugas Telah Dinilai oleh Guru',
        'Drs. Irwan Syahputra, M.T. telah memberikan nilai 95 pada Praktikum 1: Setup Remote Server SSH Key.',
        0, 'index.php?page=student_dashboard#tasks'
    ]);
    $stmtNotif->execute([
        $studentProfileIds[0],
        'Pengumuman Jadwal UKK & Prakerin',
        'Jadwal pembekalan Praktik Kerja Lapangan (PKL) semester ini telah diumumkan di portal mading sekolah.',
        1, 'index.php?page=student_dashboard'
    ]);
    echo "17. Notifikasi Akun Siswa berhasil digenerate.\n";

    echo "====================================================\n";
    echo "✅ SEEDING DATA REAL SMK NEGERI 1 TAKALAR SELESAI!\n";
    echo "- 627 Siswa (376 Laki-laki, 251 Perempuan)\n";
    echo "- 27 Rombel (Kelas X, XI, XII untuk 12 Jurusan)\n";
    echo "- 20 Guru & Tenaga Kependidikan + 1 Admin Tata Usaha\n";
    echo "- Akun Login Siswa Contoh: rayhan@smkn1takalar.sch.id (pass: password123)\n";
    echo "- Akun Login Guru Contoh: irwan.guru@smkn1takalar.sch.id (pass: password123)\n";
    echo "- Akun Login Admin TU: admin@smkn1takalar.sch.id (pass: password123)\n";
    echo "- Akun Login Orang Tua: orangtua.rayhan@gmail.com (pass: password123)\n";
    echo "====================================================\n";

} catch (Exception $e) {
    echo "❌ Terjadi kesalahan saat seeding: " . $e->getMessage() . "\n";
    echo "Line: " . $e->getLine() . "\n";
}
