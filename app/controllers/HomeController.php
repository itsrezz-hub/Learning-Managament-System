<?php
// app/controllers/HomeController.php
// Controller untuk Halaman Landing Page Publik SMK Negeri 1 Takalar

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/school.php';
require_once __DIR__ . '/../services/StorageService.php';

class HomeController {
    public function index() {
        $db = getDB();
        $school = schoolInfo();

        // 1. Ambil Berita & Pengumuman Resmi Terbit Terkini
        $posts = [];
        try {
            $stmtPosts = $db->query("
                SELECT p.*, u.name as author_name 
                FROM cms_posts p
                LEFT JOIN users u ON p.author_id = u.id
                WHERE p.status = 'PUBLISHED'
                ORDER BY p.published_at DESC 
                LIMIT 6
            ");
            $posts = $stmtPosts->fetchAll(PDO::FETCH_ASSOC);

            // Format URL Cover & Lampiran (R2 Presigned atau Local)
            foreach ($posts as &$p) {
                $p['cover_image_url'] = !empty($p['cover_image']) ? StorageService::getFileUrl($p['cover_image']) : null;
                $p['attachment_url'] = !empty($p['attachment_file']) ? StorageService::getFileUrl($p['attachment_file']) : null;
            }
            unset($p);
        } catch (Exception $e) {}

        // 2. Ambil Agenda Kalender Akademik Resmi
        $calendarEvents = [];
        try {
            $stmtCal = $db->query("SELECT * FROM academic_calendar_events ORDER BY start_date ASC");
            $calendarEvents = $stmtCal->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {}

        // 3. Ambil Pengaturan Kalender (Download PDF Resmi)
        $calendarSettings = [
            'semester' => 'GANJIL',
            'academic_year' => '2026/2027',
            'official_pdf_url' => null,
            'pdf_download_url' => null
        ];
        try {
            $stmtSet = $db->query("SELECT * FROM academic_calendar_settings LIMIT 1");
            $dbSet = $stmtSet->fetch(PDO::FETCH_ASSOC);
            if ($dbSet) {
                $calendarSettings = array_merge($calendarSettings, $dbSet);
                if (!empty($calendarSettings['official_pdf_url'])) {
                    $calendarSettings['pdf_download_url'] = StorageService::getFileUrl($calendarSettings['official_pdf_url']);
                }
            }
        } catch (Exception $e) {}

        // 4. Ambil Dokumen Unduhan Publik
        $downloads = [];
        try {
            $stmtDL = $db->query("SELECT * FROM public_downloads ORDER BY id DESC LIMIT 4");
            $downloads = $stmtDL->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {}

        // 5. Hitung Statistik Sekolah Riil dari Database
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
        $principalMessage = principalMessage();

        require_once __DIR__ . '/../views/home/landing.php';
    }
}
