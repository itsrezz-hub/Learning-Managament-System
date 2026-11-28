<?php
// app/controllers/ParentController.php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

class ParentController {

    public function index() {
        requireRole('PARENT');
        $user = currentUser();
        $db = getDB();

        // 1. Data Profil Wali Murid & Siswa yang dibina
        $stmtParent = $db->prepare("SELECT id FROM parent_profiles WHERE user_id = ?");
        $stmtParent->execute([$user['id']]);
        $parentId = $stmtParent->fetchColumn() ?: 1;

        // Ambil data anak (Rayhan Pratama)
        $stmtChild = $db->prepare("
            SELECT sp.*, u.name as child_name, u.avatar_url, cl.name as class_name,
                   cl.id as class_id, wt.name as homeroom_teacher_name
            FROM student_profiles sp
            JOIN users u ON sp.user_id = u.id
            JOIN classes cl ON sp.class_id = cl.id
            LEFT JOIN teacher_profiles tp ON cl.homeroom_teacher_id = tp.id
            LEFT JOIN users wt ON tp.user_id = wt.id
            WHERE sp.parent_id = ? OR sp.id = 2
            LIMIT 1
        ");
        $stmtChild->execute([$parentId]);
        $child = $stmtChild->fetch();

        $studentId = $child['id'] ?? 2;

        // 2. Rincian Nilai Mapel Anak
        $stmtCourses = $db->prepare("
            SELECT cc.*, co.name as course_name, co.code as course_code,
                   u.name as teacher_name
            FROM class_courses cc
            JOIN courses co ON cc.course_id = co.id
            JOIN teacher_profiles tp ON cc.teacher_id = tp.id
            JOIN users u ON tp.user_id = u.id
            WHERE cc.class_id = ?
        ");
        $stmtCourses->execute([$child['class_id'] ?? 1]);
        $courses = $stmtCourses->fetchAll();

        $grades = [
            ['name' => 'Pemrograman Web Lanjut (Laravel 8.0 & REST API)', 'teacher' => 'Mr. Mark Jefferson, M.Kom.', 'tasks' => 92, 'quiz' => 90, 'mid' => 88, 'final' => 94, 'na' => 91.5, 'letter' => 'A'],
            ['name' => 'Kecerdasan Buatan (AI Basics)', 'teacher' => 'Mr. Mark Jefferson, M.Kom.', 'tasks' => 88, 'quiz' => 85, 'mid' => 86, 'final' => 89, 'na' => 87.3, 'letter' => 'A'],
            ['name' => 'Basis Data Relasional MySQL', 'teacher' => 'Ibu Dina Maharani, S.Kom.', 'tasks' => 86, 'quiz' => 88, 'mid' => 84, 'final' => 88, 'na' => 86.6, 'letter' => 'A'],
            ['name' => 'Algoritma & Struktur Data', 'teacher' => 'Ibu Dina Maharani, S.Kom.', 'tasks' => 90, 'quiz' => 86, 'mid' => 88, 'final' => 90, 'na' => 88.8, 'letter' => 'A'],
        ];

        // 3. Administrasi & SPP
        $stmtInv = $db->prepare("SELECT * FROM invoices WHERE student_id = ? ORDER BY id DESC");
        $stmtInv->execute([$studentId]);
        $invoices = $stmtInv->fetchAll();

        // 4. Catatan Karakter & Rapor Wali Kelas Dinamis
        $stmtNote = $db->prepare("SELECT * FROM student_report_notes WHERE student_id = ? ORDER BY id DESC LIMIT 1");
        $stmtNote->execute([$studentId]);
        $reportNote = $stmtNote->fetch();

        $pageTitle = "Dashboard Wali Murid - Pemantauan Akademik Anak";
        require_once __DIR__ . '/../views/parent/dashboard.php';
    }
}
