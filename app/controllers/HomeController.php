<?php
// app/controllers/HomeController.php
// Controller untuk Halaman Landing Page Publik SMK Negeri 1 Takalar

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/school.php';

class HomeController {
    public function index() {
        $db = getDB();
        $school = schoolInfo();

        // Ambil 3 Berita & Pengumuman Resmi Terbit Terkini
        $posts = [];
        try {
            $stmtPosts = $db->query("
                SELECT p.*, u.name as author_name 
                FROM cms_posts p
                LEFT JOIN users u ON p.author_id = u.id
                WHERE p.status = 'PUBLISHED'
                ORDER BY p.published_at DESC 
                LIMIT 3
            ");
            $posts = $stmtPosts->fetchAll();
        } catch (Exception $e) {}

        // Ambil Dokumen Unduhan Publik
        $downloads = [];
        try {
            $stmtDL = $db->query("SELECT * FROM public_downloads ORDER BY id DESC LIMIT 4");
            $downloads = $stmtDL->fetchAll();
        } catch (Exception $e) {}

        // Hitung Statistik Sekolah Riil dari Database
        $stats = [
            'students' => 627,
            'classes' => 27,
            'teachers' => 20,
            'majors' => 12
        ];
        try {
            $cntStd = $db->query("SELECT COUNT(*) FROM student_profiles WHERE status = 'AKTIF'")->fetchColumn();
            if ($cntStd > 0) $stats['students'] = $cntStd;

            $cntCls = $db->query("SELECT COUNT(*) FROM classes")->fetchColumn();
            if ($cntCls > 0) $stats['classes'] = $cntCls;

            $cntTch = $db->query("SELECT COUNT(*) FROM teacher_profiles")->fetchColumn();
            if ($cntTch > 0) $stats['teachers'] = $cntTch;
        } catch (Exception $e) {}

        $currentUser = currentUser();

        require_once __DIR__ . '/../views/home/landing.php';
    }
}
