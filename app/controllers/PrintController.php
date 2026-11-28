<?php
// app/controllers/PrintController.php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

class PrintController {

    public function printReport() {
        requireAuth();
        $db = getDB();
        $user = currentUser();

        $studentId = intval($_GET['student_id'] ?? 1);

        // Keamanan Hak Akses: Siswa & Wali Murid hanya boleh mengakses rapor miliknya sendiri
        if ($user['role'] === 'STUDENT') {
            $stmtMySp = $db->prepare("SELECT id FROM student_profiles WHERE user_id = ?");
            $stmtMySp->execute([$user['id']]);
            $studentId = (int)$stmtMySp->fetchColumn();
        } elseif ($user['role'] === 'PARENT') {
            $stmtMyChild = $db->prepare("SELECT sp.id FROM student_profiles sp JOIN parent_profiles pp ON sp.parent_id = pp.id WHERE pp.user_id = ?");
            $stmtMyChild->execute([$user['id']]);
            $studentId = (int)$stmtMyChild->fetchColumn();
        }

        // Fetch Student Data
        $stmtSt = $db->prepare("
            SELECT sp.*, u.name as student_name, u.avatar_url, cl.name as class_name,
                   cl.grade_level, wt.name as homeroom_teacher_name, tp.nip as homeroom_teacher_nip
            FROM student_profiles sp
            JOIN users u ON sp.user_id = u.id
            LEFT JOIN classes cl ON sp.class_id = cl.id
            LEFT JOIN teacher_profiles tp ON cl.homeroom_teacher_id = tp.id
            LEFT JOIN users wt ON tp.user_id = wt.id
            WHERE sp.id = ?
        ");
        $stmtSt->execute([$studentId]);
        $student = $stmtSt->fetch();

        if (!$student) {
            die("Data siswa tidak ditemukan.");
        }

        // Ambil Catatan Karakter & Rapor Wali Kelas Dinamis dari Database
        $stmtNote = $db->prepare("
            SELECT * FROM student_report_notes 
            WHERE student_id = ? 
            ORDER BY id DESC LIMIT 1
        ");
        $stmtNote->execute([$studentId]);
        $reportNote = $stmtNote->fetch();

        // Subject Grades List
        $grades = [
            [
                'code' => 'CS-301',
                'name' => 'Pemrograman Web Lanjut (Laravel 8.0 & REST API)',
                'teacher' => 'Mr. Mark Jefferson, M.Kom.',
                'kkm' => 75,
                'score' => ($studentId == 2) ? 91.5 : 88.0,
                'letter' => 'A',
                'description' => 'Sangat mahir dalam mengimplementasikan konsep arsitektur MVC, database migration, routing RESTful API, dan otentikasi Sanctum.'
            ],
            [
                'code' => 'CS-302',
                'name' => 'Kecerdasan Buatan (AI Basics)',
                'teacher' => 'Mr. Mark Jefferson, M.Kom.',
                'kkm' => 75,
                'score' => ($studentId == 2) ? 87.3 : 84.5,
                'letter' => 'A',
                'description' => 'Memahami dengan baik konsep dasar machine learning, feedforward neural network, dan visualisasi data pengenalan pola.'
            ],
            [
                'code' => 'CS-303',
                'name' => 'Basis Data Relasional MySQL',
                'teacher' => 'Ibu Dina Maharani, S.Kom.',
                'kkm' => 75,
                'score' => ($studentId == 2) ? 86.6 : 85.0,
                'letter' => 'A',
                'description' => 'Mampu merancang skema ERD kompleks, normalisasi 3NF, dan query aggregation tingkat lanjut dengan sangat baik.'
            ],
            [
                'code' => 'CS-304',
                'name' => 'Algoritma & Struktur Data',
                'teacher' => 'Ibu Dina Maharani, S.Kom.',
                'kkm' => 75,
                'score' => ($studentId == 2) ? 88.8 : 92.0,
                'letter' => 'A',
                'description' => 'Sangat menguasai analisis efisiensi kompleksitas waktu O(n log n) pada algoritma QuickSort dan MergeSort.'
            ]
        ];

        // Attendance Recap
        $attendanceRecap = [
            'sick' => ($studentId == 1) ? 1 : 0,
            'permission' => 0,
            'absent' => 0,
            'presence_pct' => ($studentId == 1) ? 80 : 96,
        ];

        require_once __DIR__ . '/../views/print/report_card.php';
    }

    public function printAttendance() {
        requireRole(['TEACHER', 'ADMIN']);
        $db = getDB();

        $courseId = intval($_GET['course_id'] ?? 0);

        $stmtCC = $db->prepare("
            SELECT cc.*, co.name as course_name, co.code as course_code, cl.name as class_name,
                   u.name as teacher_name, tp.nip as teacher_nip
            FROM class_courses cc
            JOIN courses co ON cc.course_id = co.id
            JOIN classes cl ON cc.class_id = cl.id
            JOIN teacher_profiles tp ON cc.teacher_id = tp.id
            JOIN users u ON tp.user_id = u.id
            WHERE cc.id = ?
        ");
        $stmtCC->execute([$courseId]);
        $course = $stmtCC->fetch();

        if (!$course) {
            // Fallback: ambil kelas/mata pelajaran aktif pertama
            $stmtFallback = $db->query("
                SELECT cc.*, co.name as course_name, co.code as course_code, cl.name as class_name,
                       u.name as teacher_name, tp.nip as teacher_nip
                FROM class_courses cc
                JOIN courses co ON cc.course_id = co.id
                JOIN classes cl ON cc.class_id = cl.id
                JOIN teacher_profiles tp ON cc.teacher_id = tp.id
                JOIN users u ON tp.user_id = u.id
                LIMIT 1
            ");
            $course = $stmtFallback->fetch();
        }

        // Students in this class
        $classId = $course['class_id'] ?? 0;
        $stmtSt = $db->prepare("
            SELECT sp.*, u.name as student_name
            FROM student_profiles sp
            JOIN users u ON sp.user_id = u.id
            WHERE sp.class_id = ?
            ORDER BY u.name ASC
        ");
        $stmtSt->execute([$classId]);
        $students = $stmtSt->fetchAll();

        require_once __DIR__ . '/../views/print/attendance_matrix.php';
    }

    public function printSKL() {
        requireAuth();
        $db = getDB();
        $user = currentUser();

        $studentId = intval($_GET['student_id'] ?? 1);

        // Keamanan Hak Akses: Siswa & Wali Murid hanya boleh mengakses SKL miliknya sendiri
        if ($user['role'] === 'STUDENT') {
            $stmtMySp = $db->prepare("SELECT id FROM student_profiles WHERE user_id = ?");
            $stmtMySp->execute([$user['id']]);
            $studentId = (int)$stmtMySp->fetchColumn();
        } elseif ($user['role'] === 'PARENT') {
            $stmtMyChild = $db->prepare("SELECT sp.id FROM student_profiles sp JOIN parent_profiles pp ON sp.parent_id = pp.id WHERE pp.user_id = ?");
            $stmtMyChild->execute([$user['id']]);
            $studentId = (int)$stmtMyChild->fetchColumn();
        }

        $stmtSt = $db->prepare("
            SELECT sp.*, u.name as student_name, u.avatar_url, u.email as student_email,
                   cl.name as class_name, cl.grade_level,
                   pu.name as parent_name
            FROM student_profiles sp
            JOIN users u ON sp.user_id = u.id
            LEFT JOIN classes cl ON sp.class_id = cl.id
            LEFT JOIN parent_profiles pp ON sp.parent_id = pp.id
            LEFT JOIN users pu ON pp.user_id = pu.id
            WHERE sp.id = ?
        ");
        $stmtSt->execute([$studentId]);
        $student = $stmtSt->fetch();

        if (!$student) {
            die("Data siswa alumni tidak ditemukan.");
        }

        // Sertifikat / SKL Nomor
        $sklNumber = $student['certificate_no'] ?: ("421.5/SKL-" . $student['nisn'] . "/SMKN1-TKL/" . ($student['alumni_year'] ? substr($student['alumni_year'], 0, 4) : date('Y')));
        $graduationDate = "15 Mei " . ($student['alumni_year'] ? substr($student['alumni_year'], 0, 4) : date('Y'));
        $avgScore = 88.75; // Nilai Rata-rata Ujian Sekolah & Rapor

        require_once __DIR__ . '/../views/print/skl.php';
    }

    public function printTranscript() {
        requireAuth();
        $db = getDB();
        $user = currentUser();

        $studentId = intval($_GET['student_id'] ?? 1);

        // Keamanan Hak Akses: Siswa & Wali Murid hanya boleh mengakses transkrip miliknya sendiri
        if ($user['role'] === 'STUDENT') {
            $stmtMySp = $db->prepare("SELECT id FROM student_profiles WHERE user_id = ?");
            $stmtMySp->execute([$user['id']]);
            $studentId = (int)$stmtMySp->fetchColumn();
        } elseif ($user['role'] === 'PARENT') {
            $stmtMyChild = $db->prepare("SELECT sp.id FROM student_profiles sp JOIN parent_profiles pp ON sp.parent_id = pp.id WHERE pp.user_id = ?");
            $stmtMyChild->execute([$user['id']]);
            $studentId = (int)$stmtMyChild->fetchColumn();
        }

        $stmtSt = $db->prepare("
            SELECT sp.*, u.name as student_name, u.avatar_url, u.email as student_email,
                   cl.name as class_name, cl.grade_level,
                   pu.name as parent_name
            FROM student_profiles sp
            JOIN users u ON sp.user_id = u.id
            LEFT JOIN classes cl ON sp.class_id = cl.id
            LEFT JOIN parent_profiles pp ON sp.parent_id = pp.id
            LEFT JOIN users pu ON pp.user_id = pu.id
            WHERE sp.id = ?
        ");
        $stmtSt->execute([$studentId]);
        $student = $stmtSt->fetch();

        if (!$student) {
            die("Data siswa alumni tidak ditemukan.");
        }

        // Transkrip Lengkap Semester 1 - 6
        $subjects = [
            ['cat' => 'A. Muatan Nasional', 'code' => 'MN-01', 'name' => 'Pendidikan Agama dan Budi Pekerti', 'sem' => [88, 89, 90, 89, 91, 92], 'us' => 90, 'na' => 90.0, 'pred' => 'A'],
            ['cat' => 'A. Muatan Nasional', 'code' => 'MN-02', 'name' => 'Pendidikan Pancasila dan Kewarganegaraan', 'sem' => [85, 86, 88, 87, 89, 90], 'us' => 88, 'na' => 87.8, 'pred' => 'A'],
            ['cat' => 'A. Muatan Nasional', 'code' => 'MN-03', 'name' => 'Bahasa Indonesia', 'sem' => [87, 88, 89, 88, 90, 91], 'us' => 89, 'na' => 88.9, 'pred' => 'A'],
            ['cat' => 'A. Muatan Nasional', 'code' => 'MN-04', 'name' => 'Matematika Terapan', 'sem' => [82, 84, 85, 87, 88, 90], 'us' => 88, 'na' => 86.0, 'pred' => 'A'],
            ['cat' => 'A. Muatan Nasional', 'code' => 'MN-05', 'name' => 'Bahasa Inggris & Komunikasi Internasional', 'sem' => [89, 90, 92, 91, 93, 94], 'us' => 93, 'na' => 92.0, 'pred' => 'A'],
            ['cat' => 'B. Muatan Peminatan Kejuruan (RPL)', 'code' => 'CS-301', 'name' => 'Pemrograman Web Lanjut (Laravel & REST API)', 'sem' => [90, 92, 93, 91, 94, 96], 'us' => 95, 'na' => 93.5, 'pred' => 'A'],
            ['cat' => 'B. Muatan Peminatan Kejuruan (RPL)', 'code' => 'CS-302', 'name' => 'Kecerdasan Buatan (Artificial Intelligence)', 'sem' => [88, 89, 90, 91, 92, 94], 'us' => 92, 'na' => 91.0, 'pred' => 'A'],
            ['cat' => 'B. Muatan Peminatan Kejuruan (RPL)', 'code' => 'CS-303', 'name' => 'Basis Data Relasional & Cloud Computing', 'sem' => [86, 88, 89, 90, 91, 93], 'us' => 91, 'na' => 89.8, 'pred' => 'A'],
            ['cat' => 'B. Muatan Peminatan Kejuruan (RPL)', 'code' => 'CS-304', 'name' => 'Algoritma & Struktur Data Kompleks', 'sem' => [85, 87, 88, 89, 90, 92], 'us' => 90, 'na' => 88.5, 'pred' => 'A'],
            ['cat' => 'B. Muatan Peminatan Kejuruan (RPL)', 'code' => 'PK-01', 'name' => 'Produk Kreatif dan Kewirausahaan (PKK)', 'sem' => [88, 90, 91, 92, 93, 95], 'us' => 94, 'na' => 92.2, 'pred' => 'A'],
        ];

        $totalNA = array_sum(array_column($subjects, 'na'));
        $cumulativeGPA = round($totalNA / count($subjects), 2);

        require_once __DIR__ . '/../views/print/transcript.php';
    }
}
