<?php
// app/controllers/AdminController.php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../services/StorageService.php';

class AdminController {

    public function index() {
        requireRole('ADMIN');
        $db = getDB();

        // 1. Metrics
        $totalStudents = $db->query("SELECT COUNT(*) FROM student_profiles WHERE status = 'AKTIF'")->fetchColumn();
        $totalTeachers = $db->query("SELECT COUNT(*) FROM teacher_profiles")->fetchColumn();
        $totalClasses = $db->query("SELECT COUNT(*) FROM classes")->fetchColumn();
        $totalPosts = $db->query("SELECT COUNT(*) FROM cms_posts")->fetchColumn();

        $stats = [
            'students' => $totalStudents,
            'teachers' => $totalTeachers,
            'classes' => $totalClasses,
            'posts' => $totalPosts,
        ];

        // 2. Recent CMS Posts
        $recentPosts = $db->query("SELECT * FROM cms_posts ORDER BY id DESC LIMIT 5")->fetchAll();

        // 3. Today's Teacher Attendance Overview
        $today = date('Y-m-d');
        $stmtTAtt = $db->query("
            SELECT tp.*, u.name as teacher_name, u.avatar_url,
                   ta.check_in_time, ta.check_out_time, ta.status as att_status, ta.notes,
                   ta.latitude, ta.longitude, ta.location_address, ta.device_info
            FROM teacher_profiles tp
            JOIN users u ON tp.user_id = u.id
            LEFT JOIN teacher_attendances ta ON ta.teacher_id = tp.id AND ta.date = '{$today}'
        ");
        $teacherAttendances = $stmtTAtt->fetchAll();

        $pageTitle = "Dashboard Admin Tata Usaha (TU) & CMS";
        require_once __DIR__ . '/../views/admin/dashboard.php';
    }

    public function cms() {
        requireRole('ADMIN');
        $db = getDB();

        $category = $_GET['cat'] ?? 'ALL';
        $activeTab = $_GET['tab'] ?? 'posts'; // 'posts' or 'calendar'

        if ($category !== 'ALL') {
            $stmt = $db->prepare("SELECT p.*, u.name as author_name FROM cms_posts p JOIN users u ON p.author_id = u.id WHERE p.category = ? ORDER BY p.id DESC");
            $stmt->execute([$category]);
        } else {
            $stmt = $db->query("SELECT p.*, u.name as author_name FROM cms_posts p JOIN users u ON p.author_id = u.id ORDER BY p.id DESC");
        }
        $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Map storage URLs for posts (Cover images & Attachments)
        foreach ($posts as &$p) {
            $p['cover_image_url'] = !empty($p['cover_image']) ? StorageService::getFileUrl($p['cover_image']) : null;
            $p['attachment_url'] = !empty($p['attachment_file']) ? StorageService::getFileUrl($p['attachment_file']) : null;
        }
        unset($p);

        // Ambil Data Kalender Akademik
        $calendarEvents = $db->query("SELECT * FROM academic_calendar_events ORDER BY start_date ASC")->fetchAll(PDO::FETCH_ASSOC);
        
        // Ambil Pengaturan Kalender (PDF resmi dll)
        $calendarSettings = $db->query("SELECT * FROM academic_calendar_settings LIMIT 1")->fetch(PDO::FETCH_ASSOC);
        if ($calendarSettings && !empty($calendarSettings['official_pdf_url'])) {
            $calendarSettings['pdf_download_url'] = StorageService::getFileUrl($calendarSettings['official_pdf_url']);
        }

        // Ambil Data Profil & Sambutan Kepala Sekolah
        $principalMessage = principalMessage();

        $pageTitle = "CMS, Berita, Kalender & Sambutan Sekolah";
        require_once __DIR__ . '/../views/admin/cms.php';
    }

    /**
     * Menyimpan perubahan profil dan amanat sambutan Kepala Sekolah
     */
    public function handleSavePrincipalMessage() {
        requireRole('ADMIN');
        $db = getDB();

        $name = trim($_POST['principal_name'] ?? '');
        $nip = trim($_POST['principal_nip'] ?? '');
        $title = trim($_POST['principal_title'] ?? 'Kepala UPT SMK Negeri 1 Takalar');
        $speechTitle = trim($_POST['speech_title'] ?? '');
        $speechContent = trim($_POST['speech_content'] ?? '');
        $removePhoto = !empty($_POST['remove_photo']);

        if (empty($name) || empty($speechTitle) || empty($speechContent)) {
            setFlash('error', 'Nama Kepala Sekolah, Judul Amanat, dan Isi Sambutan wajib diisi.');
            header("Location: index.php?page=admin_cms&tab=principal");
            exit;
        }

        $photoUrl = null;
        if (!empty($_FILES['principal_photo']) && $_FILES['principal_photo']['error'] === UPLOAD_ERR_OK) {
            $upload = StorageService::processUpload($_FILES['principal_photo'], 'principal', 'ADMIN');
            if ($upload['success']) {
                $photoUrl = $upload['url'];
            } else {
                setFlash('error', 'Gagal upload foto kepala sekolah: ' . $upload['error']);
                header("Location: index.php?page=admin_cms&tab=principal");
                exit;
            }
        }

        // Cek foto lama
        $old = $db->query("SELECT photo_url FROM principal_message WHERE id = 1 LIMIT 1")->fetch(PDO::FETCH_ASSOC);
        $finalPhotoUrl = $old['photo_url'] ?? null;
        if ($removePhoto) {
            $finalPhotoUrl = null;
        } elseif ($photoUrl !== null) {
            $finalPhotoUrl = $photoUrl;
        }

        $stmt = $db->prepare("
            UPDATE principal_message 
            SET principal_name = ?, principal_nip = ?, principal_title = ?,
                speech_title = ?, speech_content = ?, photo_url = ?
            WHERE id = 1
        ");
        $stmt->execute([$name, $nip, $title, $speechTitle, $speechContent, $finalPhotoUrl]);

        setFlash('success', 'Profil dan Amanat Sambutan Kepala Sekolah berhasil diperbarui dan langsung tampil di landing page.');
        header("Location: index.php?page=admin_cms&tab=principal");
        exit;
    }

    public function handleSavePost() {
        requireRole('ADMIN');
        $db = getDB();
        $user = currentUser();

        $postId = intval($_POST['post_id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $category = $_POST['category'] ?? 'NEWS';
        $status = $_POST['status'] ?? 'PUBLISHED';
        $excerpt = trim($_POST['excerpt'] ?? '');
        $content = trim($_POST['content'] ?? '');

        // Slug generator
        $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $title));
        $slug = trim($slug, '-');
        if (empty($slug)) {
            $slug = 'post-' . time();
        }

        // 1. Handle Cover Image Upload
        $coverImage = null;
        if (!empty($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
            $uploadCover = StorageService::processUpload($_FILES['cover_image'], 'cms_covers', 'ADMIN');
            if ($uploadCover['success']) {
                $coverImage = $uploadCover['url'];
            } else {
                setFlash('error', 'Gagal upload gambar sampul: ' . $uploadCover['error']);
                header("Location: index.php?page=admin_cms&tab=posts");
                exit;
            }
        }

        // 2. Handle Attachment File Upload (PDF/Dokumen Pengumuman)
        $attachmentFile = null;
        $attachmentName = null;
        if (!empty($_FILES['attachment_file']) && $_FILES['attachment_file']['error'] === UPLOAD_ERR_OK) {
            $uploadAtt = StorageService::processUpload($_FILES['attachment_file'], 'cms_attachments', 'ADMIN');
            if ($uploadAtt['success']) {
                $attachmentFile = $uploadAtt['url'];
                $attachmentName = $uploadAtt['original_name'];
            } else {
                setFlash('error', 'Gagal upload dokumen lampiran: ' . $uploadAtt['error']);
                header("Location: index.php?page=admin_cms&tab=posts");
                exit;
            }
        }

        if ($postId > 0) {
            // Ambil data lama jika tidak ada upload baru
            $stmtOld = $db->prepare("SELECT cover_image, attachment_file, attachment_name FROM cms_posts WHERE id = ?");
            $stmtOld->execute([$postId]);
            $oldPost = $stmtOld->fetch(PDO::FETCH_ASSOC);

            if ($coverImage === null && $oldPost) {
                $coverImage = $oldPost['cover_image'];
            }
            if ($attachmentFile === null && $oldPost) {
                $attachmentFile = $oldPost['attachment_file'];
                $attachmentName = $oldPost['attachment_name'];
            }

            $stmt = $db->prepare("
                UPDATE cms_posts 
                SET title = ?, slug = ?, category = ?, status = ?, excerpt = ?, content = ?,
                    cover_image = ?, attachment_file = ?, attachment_name = ?
                WHERE id = ?
            ");
            $stmt->execute([$title, $slug, $category, $status, $excerpt, $content, $coverImage, $attachmentFile, $attachmentName, $postId]);
            setFlash('success', 'Artikel atau pengumuman berhasil diperbarui.');
        } else {
            $publishedAt = ($status === 'PUBLISHED') ? date('Y-m-d H:i:s') : null;
            $stmt = $db->prepare("
                INSERT INTO cms_posts (title, slug, content, excerpt, category, status, views_count, author_id, published_at, cover_image, attachment_file, attachment_name)
                VALUES (?, ?, ?, ?, ?, ?, 0, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$title, $slug, $content, $excerpt, $category, $status, $user['id'], $publishedAt, $coverImage, $attachmentFile, $attachmentName]);
            setFlash('success', 'Artikel atau pengumuman berhasil dipublikasikan ke portal sekolah.');
        }

        header("Location: index.php?page=admin_cms&tab=posts");
        exit;
    }

    public function handleDeletePost() {
        requireRole('ADMIN');
        $db = getDB();
        $postId = intval($_GET['id'] ?? 0);
        if ($postId > 0) {
            $stmt = $db->prepare("DELETE FROM cms_posts WHERE id = ?");
            $stmt->execute([$postId]);
            setFlash('success', 'Artikel berhasil dihapus.');
        }
        header("Location: index.php?page=admin_cms&tab=posts");
        exit;
    }

    // ================= KALENDER AKADEMIK HANDLERS =================

    public function handleQuickGenerateCalendar() {
        requireRole('ADMIN');
        $db = getDB();

        $mode = $_POST['mode'] ?? 'append'; // 'replace' or 'append'
        if ($mode === 'replace') {
            $db->exec("TRUNCATE TABLE academic_calendar_events");
        }

        $standardEvents = [
            [
                'title' => 'Masa Pengenalan Lingkungan Sekolah (MPLS) Siswa Baru',
                'description' => 'Orientasi budaya vokasi, pengenalan 12 program keahlian, dan tata tertib kampus SMKN 1 Takalar.',
                'start_date' => '2026-07-13',
                'end_date' => '2026-07-17',
                'category' => 'ACTIVITY',
                'target_audience' => 'STUDENT'
            ],
            [
                'title' => 'Awal Pembelajaran Efektif Semester Ganjil TA 2026/2027',
                'description' => 'Awal perkuliahan dan pembelajaran teori/praktikum sesi 1 untuk seluruh tingkatan kelas X, XI, XII.',
                'start_date' => '2026-07-20',
                'end_date' => null,
                'category' => 'ACADEMIC',
                'target_audience' => 'ALL'
            ],
            [
                'title' => 'Upacara Peringatan HUT RI Ke-81 & Karnaval Budaya',
                'description' => 'Upacara bendera kenegaraan dan gelar karya seni siswa di lapangan utama sekolah.',
                'start_date' => '2026-08-17',
                'end_date' => null,
                'category' => 'ACTIVITY',
                'target_audience' => 'ALL'
            ],
            [
                'title' => 'Penilaian Tengah Semester (PTS / STS) Ganjil',
                'description' => 'Evaluasi capaian sesi 1-8 menggunakan Computer Based Test (CBT) dan LMS.',
                'start_date' => '2026-09-21',
                'end_date' => '2026-09-26',
                'category' => 'EXAM',
                'target_audience' => 'STUDENT'
            ],
            [
                'title' => 'Pelepasan Praktik Kerja Lapangan (PKL) Industri Gelombang I',
                'description' => 'Penempatan siswa kelas XII di industri maritim, perikanan, telekomunikasi, dan bengkel rekanan.',
                'start_date' => '2026-10-05',
                'end_date' => '2026-10-09',
                'category' => 'VOCATIONAL',
                'target_audience' => 'GRADE_12'
            ],
            [
                'title' => 'Penilaian Akhir Semester (PAS / SAS) Ganjil',
                'description' => 'Ujian akhir semester ganjil seluruh mata pelajaran umum dan kompetensi keahlian.',
                'start_date' => '2026-12-01',
                'end_date' => '2026-12-10',
                'category' => 'EXAM',
                'target_audience' => 'STUDENT'
            ],
            [
                'title' => 'Rapat Pleno Dewan Guru & Pengolahan Nilai Rapor',
                'description' => 'Verifikasi rekapitulasi nilai akhir mata pelajaran dan penentuan catatan sikap siswa.',
                'start_date' => '2026-12-14',
                'end_date' => '2026-12-17',
                'category' => 'ACADEMIC',
                'target_audience' => 'TEACHER'
            ],
            [
                'title' => 'Penyerahan Lembar Rapor Digital Semester Ganjil',
                'description' => 'Penerimaan rapor resmi ganjil oleh orang tua/wali murid kepada masing-masing wali kelas.',
                'start_date' => '2026-12-18',
                'end_date' => null,
                'category' => 'ACADEMIC',
                'target_audience' => 'ALL'
            ],
            [
                'title' => 'Libur Akhir Semester Ganjil TA 2026/2027',
                'description' => 'Libur resmi akhir semester ganjil untuk seluruh siswa SMKN 1 Takalar.',
                'start_date' => '2026-12-21',
                'end_date' => '2027-01-02',
                'category' => 'HOLIDAY',
                'target_audience' => 'STUDENT'
            ],
            [
                'title' => 'Hari Pertama Masuk Sekolah Semester Genap TA 2026/2027',
                'description' => 'Awal kegiatan belajar mengajar semester genap dan penertiban administrasi kelas.',
                'start_date' => '2027-01-04',
                'end_date' => null,
                'category' => 'ACADEMIC',
                'target_audience' => 'ALL'
            ],
            [
                'title' => 'Uji Kompetensi Keahlian (UKK) Mandiri & BNSP LSP-P1',
                'description' => 'Ujian praktik kejuruan standar industri penguji eksternal DUDI untuk siswa tingkat akhir kelas XII.',
                'start_date' => '2027-02-15',
                'end_date' => '2027-02-27',
                'category' => 'VOCATIONAL',
                'target_audience' => 'GRADE_12'
            ],
            [
                'title' => 'Asesmen Bakat Minat & Ujian Sekolah (US) Kelas XII',
                'description' => 'Ujian akhir sekolah terstandar bagi seluruh calon lulusan tahun ajaran 2026/2027.',
                'start_date' => '2027-03-15',
                'end_date' => '2027-03-24',
                'category' => 'EXAM',
                'target_audience' => 'GRADE_12'
            ],
            [
                'title' => 'Libur Hari Raya Idul Fitri 1448 H',
                'description' => 'Libur bersama hari raya keagamaan bagi seluruh civitas akademika.',
                'start_date' => '2027-03-29',
                'end_date' => '2027-04-09',
                'category' => 'HOLIDAY',
                'target_audience' => 'ALL'
            ],
            [
                'title' => 'Penilaian Akhir Tahun (PAT / Kenaikan Kelas) Genap',
                'description' => 'Evaluasi kenaikan kelas bagi peserta didik kelas X dan XI.',
                'start_date' => '2027-05-31',
                'end_date' => '2027-06-09',
                'category' => 'EXAM',
                'target_audience' => 'STUDENT'
            ],
            [
                'title' => 'Wisuda Pelepasan Alumni & Penyerahan Ijazah Kelas XII',
                'description' => 'Rapat paripurna kelulusan dan upacara pelepasan alumni angkatan 2026/2027.',
                'start_date' => '2027-06-16',
                'end_date' => null,
                'category' => 'ACTIVITY',
                'target_audience' => 'GRADE_12'
            ],
            [
                'title' => 'Penyerahan Rapor Kenaikan Kelas & Libur Akhir Tahun',
                'description' => 'Pembagian rapor akhir tahun ajaran genap dan pengumuman kenaikan kelas.',
                'start_date' => '2027-06-18',
                'end_date' => '2027-07-10',
                'category' => 'HOLIDAY',
                'target_audience' => 'STUDENT'
            ]
        ];

        $stmt = $db->prepare("
            INSERT INTO academic_calendar_events (title, description, start_date, end_date, category, target_audience)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $count = 0;
        foreach ($standardEvents as $ev) {
            $stmt->execute([
                $ev['title'],
                $ev['description'],
                $ev['start_date'],
                $ev['end_date'],
                $ev['category'],
                $ev['target_audience']
            ]);
            $count++;
        }

        setFlash('success', "⚡ Berhasil meng-generate otomatis {$count} agenda Kalender Akademik SMKN 1 Takalar!");
        header("Location: index.php?page=admin_cms&tab=calendar");
        exit;
    }

    public function handleImportCalendarDocument() {
        requireRole('ADMIN');
        $db = getDB();

        if (empty($_FILES['calendar_file']) || $_FILES['calendar_file']['error'] !== UPLOAD_ERR_OK) {
            setFlash('error', 'Silakan pilih berkas dokumen kalender (CSV / Text / Spreadsheet).');
            header("Location: index.php?page=admin_cms&tab=calendar");
            exit;
        }

        $tmpFile = $_FILES['calendar_file']['tmp_name'];
        $fileName = $_FILES['calendar_file']['name'];
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $lines = [];
        $content = file_get_contents($tmpFile);
        $content = preg_replace('/^\xEF\xBB\xBF/', '', $content);
        $rawLines = preg_split("/\r\n|\n|\r/", $content);
        foreach ($rawLines as $l) {
            if (!empty(trim($l))) {
                $lines[] = $l;
            }
        }

        if (empty($lines)) {
            setFlash('error', 'Dokumen kosong atau format tidak dapat dibaca.');
            header("Location: index.php?page=admin_cms&tab=calendar");
            exit;
        }

        $mode = $_POST['import_mode'] ?? 'append';
        if ($mode === 'replace') {
            $db->exec("TRUNCATE TABLE academic_calendar_events");
        }

        $stmt = $db->prepare("
            INSERT INTO academic_calendar_events (title, description, start_date, end_date, category, target_audience)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $imported = 0;
        foreach ($lines as $idx => $line) {
            if ($idx === 0 && (stripos($line, 'tanggal') !== false || stripos($line, 'title') !== false || stripos($line, 'kegiatan') !== false)) {
                continue;
            }

            $delimiter = ',';
            if (strpos($line, ';') !== false && substr_count($line, ';') >= 2) {
                $delimiter = ';';
            } elseif (strpos($line, "\t") !== false) {
                $delimiter = "\t";
            }

            $cols = str_getcsv($line, $delimiter);
            if (count($cols) < 2) continue;

            $startDateRaw = trim($cols[0] ?? '');
            $endDateRaw = trim($cols[1] ?? '');
            $title = trim($cols[2] ?? '');
            $catRaw = strtoupper(trim($cols[3] ?? ''));
            $desc = trim($cols[4] ?? '');
            $audience = strtoupper(trim($cols[5] ?? 'ALL'));

            if (!preg_match('/\d/', $startDateRaw) && preg_match('/\d/', $title)) {
                $temp = $startDateRaw;
                $startDateRaw = $title;
                $title = $temp;
            }

            $startDate = null;
            $timeStart = strtotime($startDateRaw);
            if ($timeStart) {
                $startDate = date('Y-m-d', $timeStart);
            } else {
                if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})$/', $startDateRaw, $m)) {
                    $startDate = sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
                }
            }

            if (empty($startDate) || empty($title)) {
                continue;
            }

            $endDate = null;
            if (!empty($endDateRaw)) {
                $timeEnd = strtotime($endDateRaw);
                if ($timeEnd) {
                    $endDate = date('Y-m-d', $timeEnd);
                } elseif (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})$/', $endDateRaw, $m)) {
                    $endDate = sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
                }
            }

            $allowedCats = ['EXAM', 'HOLIDAY', 'ACADEMIC', 'VOCATIONAL', 'ACTIVITY'];
            if (!in_array($catRaw, $allowedCats)) {
                $lowerTitle = strtolower($title);
                if (str_contains($lowerTitle, 'ujian') || str_contains($lowerTitle, 'pas') || str_contains($lowerTitle, 'pts') || str_contains($lowerTitle, 'sts') || str_contains($lowerTitle, 'pat') || str_contains($lowerTitle, 'cbt')) {
                    $catRaw = 'EXAM';
                } elseif (str_contains($lowerTitle, 'libur') || str_contains($lowerTitle, 'cuti') || str_contains($lowerTitle, 'hari raya')) {
                    $catRaw = 'HOLIDAY';
                } elseif (str_contains($lowerTitle, 'pkl') || str_contains($lowerTitle, 'prakerin') || str_contains($lowerTitle, 'ukk') || str_contains($lowerTitle, 'industri') || str_contains($lowerTitle, 'kejuruan')) {
                    $catRaw = 'VOCATIONAL';
                } elseif (str_contains($lowerTitle, 'upacara') || str_contains($lowerTitle, 'mpls') || str_contains($lowerTitle, 'pentas') || str_contains($lowerTitle, 'wisuda') || str_contains($lowerTitle, 'peringatan')) {
                    $catRaw = 'ACTIVITY';
                } else {
                    $catRaw = 'ACADEMIC';
                }
            }

            $allowedAudience = ['ALL', 'STUDENT', 'TEACHER', 'GRADE_12'];
            if (!in_array($audience, $allowedAudience)) {
                $audience = 'ALL';
            }

            $stmt->execute([$title, $desc, $startDate, $endDate, $catRaw, $audience]);
            $imported++;
        }

        setFlash('success', "📄 Berhasil mengimpor {$imported} agenda kegiatan kalender dari dokumen!");
        header("Location: index.php?page=admin_cms&tab=calendar");
        exit;
    }

    public function handleSaveCalendarEvent() {
        requireRole('ADMIN');
        $db = getDB();

        $id = intval($_POST['event_id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $startDate = trim($_POST['start_date'] ?? '');
        $endDate = !empty(trim($_POST['end_date'] ?? '')) ? trim($_POST['end_date']) : null;
        $category = $_POST['category'] ?? 'ACADEMIC';
        $targetAudience = $_POST['target_audience'] ?? 'ALL';

        if (empty($title) || empty($startDate)) {
            setFlash('error', 'Judul kegiatan dan tanggal mulai wajib diisi.');
            header("Location: index.php?page=admin_cms&tab=calendar");
            exit;
        }

        if ($id > 0) {
            $stmt = $db->prepare("
                UPDATE academic_calendar_events 
                SET title = ?, description = ?, start_date = ?, end_date = ?, category = ?, target_audience = ?
                WHERE id = ?
            ");
            $stmt->execute([$title, $description, $startDate, $endDate, $category, $targetAudience, $id]);
            setFlash('success', 'Agenda kalender berhasil diperbarui.');
        } else {
            $stmt = $db->prepare("
                INSERT INTO academic_calendar_events (title, description, start_date, end_date, category, target_audience)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$title, $description, $startDate, $endDate, $category, $targetAudience]);
            setFlash('success', 'Agenda kalender baru berhasil ditambahkan.');
        }

        header("Location: index.php?page=admin_cms&tab=calendar");
        exit;
    }

    public function handleDeleteCalendarEvent() {
        requireRole('ADMIN');
        $db = getDB();
        $id = intval($_GET['id'] ?? 0);
        if ($id > 0) {
            $stmt = $db->prepare("DELETE FROM academic_calendar_events WHERE id = ?");
            $stmt->execute([$id]);
            setFlash('success', 'Agenda kalender berhasil dihapus.');
        }
        header("Location: index.php?page=admin_cms&tab=calendar");
        exit;
    }

    public function handleClearCalendar() {
        requireRole('ADMIN');
        $db = getDB();
        $db->exec("TRUNCATE TABLE academic_calendar_events");
        setFlash('success', 'Seluruh agenda kalender akademik berhasil dibersihkan.');
        header("Location: index.php?page=admin_cms&tab=calendar");
        exit;
    }

    public function handleUploadCalendarPdf() {
        requireRole('ADMIN');
        $db = getDB();

        if (empty($_FILES['calendar_pdf']) || $_FILES['calendar_pdf']['error'] !== UPLOAD_ERR_OK) {
            setFlash('error', 'Silakan pilih berkas dokumen PDF Kalender Resmi.');
            header("Location: index.php?page=admin_cms&tab=calendar");
            exit;
        }

        $upload = StorageService::processUpload($_FILES['calendar_pdf'], 'calendar_docs', 'ADMIN');
        if ($upload['success']) {
            $pdfUrl = $upload['url'];
            $semester = $_POST['semester'] ?? 'GANJIL';
            $academicYear = $_POST['academic_year'] ?? '2026/2027';

            $stmtCheck = $db->query("SELECT id FROM academic_calendar_settings LIMIT 1");
            $settId = $stmtCheck->fetchColumn();

            if ($settId) {
                $stmt = $db->prepare("UPDATE academic_calendar_settings SET official_pdf_url = ?, semester = ?, academic_year = ? WHERE id = ?");
                $stmt->execute([$pdfUrl, $semester, $academicYear, $settId]);
            } else {
                $stmt = $db->prepare("INSERT INTO academic_calendar_settings (official_pdf_url, semester, academic_year) VALUES (?, ?, ?)");
                $stmt->execute([$pdfUrl, $semester, $academicYear]);
            }

            setFlash('success', 'Dokumen PDF Kalender Pendidikan resmi berhasil diunggah.');
        } else {
            setFlash('error', 'Gagal mengunggah dokumen PDF: ' . $upload['error']);
        }

        header("Location: index.php?page=admin_cms&tab=calendar");
        exit;
    }

    public function downloadCalendarTemplate() {
        requireRole('ADMIN');

        $filename = "template_kalender_akademik_smkn1takalar.csv";
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $out = fopen('php://output', 'w');
        fputs($out, "\xEF\xBB\xBF");

        fputcsv($out, ['Tanggal Mulai (YYYY-MM-DD)', 'Tanggal Selesai (YYYY-MM-DD / Boleh Kosong)', 'Nama Kegiatan / Agenda', 'Kategori (EXAM / HOLIDAY / ACADEMIC / VOCATIONAL / ACTIVITY)', 'Deskripsi Kegiatan Lengkap', 'Sasaran (ALL / STUDENT / TEACHER / GRADE_12)']);

        fputcsv($out, ['2026-07-13', '2026-07-17', 'Masa Pengenalan Lingkungan Sekolah (MPLS)', 'ACTIVITY', 'Pengenalan lingkungan dan kultur vokasi untuk siswa baru kelas X', 'STUDENT']);
        fputcsv($out, ['2026-07-20', '', 'Hari Pertama Pembelajaran Semester Ganjil', 'ACADEMIC', 'Awal masuk efektif kegiatan belajar mengajar TA 2026/2027', 'ALL']);
        fputcsv($out, ['2026-09-21', '2026-09-26', 'Penilaian Tengah Semester (PTS / STS) Ganjil', 'EXAM', 'Evaluasi capaian sesi 1-8 menggunakan CBT online', 'STUDENT']);
        fputcsv($out, ['2026-10-05', '2026-10-09', 'Pelepasan Praktik Kerja Lapangan (PKL) Gelombang I', 'VOCATIONAL', 'Penempatan industri untuk siswa kelas XII', 'GRADE_12']);
        fputcsv($out, ['2026-12-01', '2026-12-10', 'Penilaian Akhir Semester (PAS / SAS) Ganjil', 'EXAM', 'Ujian akhir semester ganjil seluruh rombel', 'STUDENT']);
        fputcsv($out, ['2026-12-18', '', 'Penyerahan Rapor Digital Semester Ganjil', 'ACADEMIC', 'Pembagian rapor resmi kepada orang tua siswa', 'ALL']);
        fputcsv($out, ['2026-12-21', '2027-01-02', 'Libur Semester Ganjil TA 2026/2027', 'HOLIDAY', 'Libur sekolah akhir semester ganjil', 'STUDENT']);

        fclose($out);
        exit;
    }

    public function users() {
        requireRole('ADMIN');
        $db = getDB();

        $statusFilter = $_GET['status'] ?? 'ALL'; // ALL, ACTIVE, INACTIVE
        $roleFilter = $_GET['role'] ?? 'ALL';     // ALL, STUDENT, TEACHER, ADMIN, PARENT
        $search = trim($_GET['q'] ?? '');

        $sql = "
            SELECT u.*, 
                   sp.id as student_profile_id, sp.nisn, sp.class_id, cl.name as student_class, sp.parent_id,
                   tp.id as teacher_profile_id, tp.nip, tp.specialty,
                   pp.id as parent_profile_id, pp.occupation,
                   pu.name as parent_user_name, pu.email as parent_user_email
            FROM users u
            LEFT JOIN student_profiles sp ON sp.user_id = u.id
            LEFT JOIN classes cl ON sp.class_id = cl.id
            LEFT JOIN teacher_profiles tp ON tp.user_id = u.id
            LEFT JOIN parent_profiles pp ON pp.user_id = u.id
            LEFT JOIN parent_profiles spp ON sp.parent_id = spp.id
            LEFT JOIN users pu ON spp.user_id = pu.id
            WHERE 1=1
        ";
        $params = [];

        if ($statusFilter === 'ACTIVE') {
            $sql .= " AND u.is_active = 1";
        } elseif ($statusFilter === 'INACTIVE') {
            $sql .= " AND u.is_active = 0";
        }

        if ($roleFilter !== 'ALL') {
            $sql .= " AND u.role = ?";
            $params[] = $roleFilter;
        }

        if (!empty($search)) {
            $sql .= " AND (u.name LIKE ? OR u.email LIKE ? OR sp.nisn LIKE ? OR tp.nip LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $sql .= " ORDER BY u.id ASC";

        $stmtUsers = $db->prepare($sql);
        $stmtUsers->execute($params);
        $users = $stmtUsers->fetchAll();

        // Classes list for dropdown
        $classes = $db->query("SELECT * FROM classes ORDER BY grade_level ASC, name ASC")->fetchAll();

        // Stats for quick filter tabs
        $totalUsers = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
        $totalActive = $db->query("SELECT COUNT(*) FROM users WHERE is_active = 1")->fetchColumn();
        $totalInactive = $db->query("SELECT COUNT(*) FROM users WHERE is_active = 0")->fetchColumn();

        $pageTitle = "Master Akun & Manajemen Pengguna Sekolah";
        require_once __DIR__ . '/../views/admin/users.php';
    }

    public function handleCreateUser() {
        requireRole('ADMIN');
        $db = getDB();

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $role = $_POST['role'] ?? 'STUDENT';
        $phone = trim($_POST['phone_number'] ?? '');
        $password = trim($_POST['password'] ?? 'password123');
        $passHash = password_hash($password, PASSWORD_BCRYPT);

        if (empty($name) || empty($email)) {
            setFlash('error', 'Nama dan Email wajib diisi.');
            header("Location: index.php?page=admin_users");
            exit;
        }

        try {
            $db->beginTransaction();

            // Cek apakah email sudah terdaftar
            $stmtCheck = $db->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
            $stmtCheck->execute([$email]);
            if ($stmtCheck->fetch()) {
                throw new Exception("Email '{$email}' sudah terdaftar dalam sistem.");
            }

            $stmtU = $db->prepare("INSERT INTO users (email, password_hash, name, role, phone_number, is_active) VALUES (?, ?, ?, ?, ?, 1)");
            $stmtU->execute([$email, $passHash, $name, $role, $phone]);
            $newUserId = $db->lastInsertId();

            if ($role === 'STUDENT') {
                $nisn = trim($_POST['nisn'] ?? '2021' . rand(1000, 9999));
                $classId = intval($_POST['class_id'] ?? 1);
                $parentId = null;

                // Fitur: Pendaftaran Siswa Baru Sekaligus Akun Orang Tua/Wali Terhubung
                $parentName = trim($_POST['parent_name'] ?? '');
                $parentEmail = trim($_POST['parent_email'] ?? '');
                $parentPhone = trim($_POST['parent_phone'] ?? '');
                $parentOccupation = trim($_POST['parent_occupation'] ?? 'Wiraswasta');
                $parentRel = trim($_POST['parent_relationship'] ?? 'Orang Tua / Wali');
                $parentPassword = trim($_POST['parent_password'] ?? 'password123');

                if (!empty($parentName) && !empty($parentEmail)) {
                    // Cek jika akun orang tua dengan email tersebut sudah ada
                    $stmtCheckParent = $db->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
                    $stmtCheckParent->execute([$parentEmail]);
                    $existingParentUserId = $stmtCheckParent->fetchColumn();

                    if ($existingParentUserId) {
                        // Hubungkan ke profil orang tua yang sudah ada
                        $stmtPpExist = $db->prepare("SELECT id FROM parent_profiles WHERE user_id = ? LIMIT 1");
                        $stmtPpExist->execute([$existingParentUserId]);
                        $parentId = $stmtPpExist->fetchColumn();
                        if (!$parentId) {
                            $stmtPpCreate = $db->prepare("INSERT INTO parent_profiles (user_id, occupation) VALUES (?, ?)");
                            $stmtPpCreate->execute([$existingParentUserId, $parentOccupation]);
                            $parentId = $db->lastInsertId();
                        }
                    } else {
                        // Buat Akun Pengguna Baru untuk Orang Tua / Wali
                        $parentPassHash = password_hash($parentPassword, PASSWORD_BCRYPT);
                        $fullNameParent = $parentName . (!empty($parentRel) ? " ({$parentRel})" : "");
                        $stmtUPar = $db->prepare("INSERT INTO users (email, password_hash, name, role, phone_number, is_active) VALUES (?, ?, ?, 'PARENT', ?, 1)");
                        $stmtUPar->execute([$parentEmail, $parentPassHash, $fullNameParent, $parentPhone]);
                        $newParentUserId = $db->lastInsertId();

                        // Buat Profil Wali Murid
                        $stmtPp = $db->prepare("INSERT INTO parent_profiles (user_id, occupation) VALUES (?, ?)");
                        $stmtPp->execute([$newParentUserId, $parentOccupation]);
                        $parentId = $db->lastInsertId();
                    }
                }

                $stmtSp = $db->prepare("INSERT INTO student_profiles (user_id, nisn, class_id, parent_id, status) VALUES (?, ?, ?, ?, 'AKTIF')");
                $stmtSp->execute([$newUserId, $nisn, $classId, $parentId]);

                $linkedMsg = $parentId ? " & Akun Orang Tua/Wali '{$parentName}' ({$parentEmail}) berhasil dibuat serentak dan saling terhubung!" : " berhasil didaftarkan.";
                $db->commit();
                setFlash('success', "Akun Siswa '{$name}'{$linkedMsg}");
                header("Location: index.php?page=admin_users");
                exit;
            } elseif ($role === 'TEACHER') {
                $nip = trim($_POST['nip'] ?? '1990' . rand(100000, 999999));
                $specialty = trim($_POST['specialty'] ?? 'Umum');
                $stmtTp = $db->prepare("INSERT INTO teacher_profiles (user_id, nip, specialty) VALUES (?, ?, ?)");
                $stmtTp->execute([$newUserId, $nip, $specialty]);
            } elseif ($role === 'PARENT') {
                $occupation = trim($_POST['occupation'] ?? 'Wiraswasta');
                $stmtPp = $db->prepare("INSERT INTO parent_profiles (user_id, occupation) VALUES (?, ?)");
                $stmtPp->execute([$newUserId, $occupation]);
            }

            $db->commit();
            setFlash('success', "Akun {$role} '{$name}' berhasil didaftarkan secara terpusat oleh Admin.");
        } catch (Exception $e) {
            $db->rollBack();
            setFlash('error', "Gagal mendaftarkan akun: " . $e->getMessage());
        }

        header("Location: index.php?page=admin_users");
        exit;
    }

    public function handleEditUser() {
        requireRole('ADMIN');
        $db = getDB();

        $userId = intval($_POST['user_id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone_number'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if ($userId <= 0 || empty($name) || empty($email)) {
            setFlash('error', 'Nama dan Email tidak boleh kosong.');
            header("Location: index.php?page=admin_users");
            exit;
        }

        try {
            $db->beginTransaction();

            // Cek duplikasi email pada user lain
            $stmtCheck = $db->prepare("SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1");
            $stmtCheck->execute([$email, $userId]);
            if ($stmtCheck->fetch()) {
                throw new Exception("Email '{$email}' telah digunakan oleh akun lain.");
            }

            // Ambil role akun
            $stmtU = $db->prepare("SELECT role FROM users WHERE id = ?");
            $stmtU->execute([$userId]);
            $role = $stmtU->fetchColumn();

            if (!empty($password)) {
                $passHash = password_hash($password, PASSWORD_BCRYPT);
                $stmtUp = $db->prepare("UPDATE users SET name = ?, email = ?, phone_number = ?, password_hash = ? WHERE id = ?");
                $stmtUp->execute([$name, $email, $phone, $passHash, $userId]);
            } else {
                $stmtUp = $db->prepare("UPDATE users SET name = ?, email = ?, phone_number = ? WHERE id = ?");
                $stmtUp->execute([$name, $email, $phone, $userId]);
            }

            if ($role === 'STUDENT') {
                $nisn = trim($_POST['nisn'] ?? '');
                $classId = intval($_POST['class_id'] ?? 0);
                if ($classId > 0) {
                    $stmtSp = $db->prepare("UPDATE student_profiles SET nisn = ?, class_id = ? WHERE user_id = ?");
                    $stmtSp->execute([$nisn, $classId, $userId]);
                } else {
                    $stmtSp = $db->prepare("UPDATE student_profiles SET nisn = ? WHERE user_id = ?");
                    $stmtSp->execute([$nisn, $userId]);
                }
            } elseif ($role === 'TEACHER') {
                $nip = trim($_POST['nip'] ?? '');
                $specialty = trim($_POST['specialty'] ?? '');
                $stmtTp = $db->prepare("UPDATE teacher_profiles SET nip = ?, specialty = ? WHERE user_id = ?");
                $stmtTp->execute([$nip, $specialty, $userId]);
            } elseif ($role === 'PARENT') {
                $occupation = trim($_POST['occupation'] ?? '');
                $stmtPp = $db->prepare("UPDATE parent_profiles SET occupation = ? WHERE user_id = ?");
                $stmtPp->execute([$occupation, $userId]);
            }

            $db->commit();
            setFlash('success', "Data akun {$role} '{$name}' berhasil diperbarui.");
        } catch (Exception $e) {
            $db->rollBack();
            setFlash('error', "Gagal memperbarui data akun: " . $e->getMessage());
        }

        header("Location: index.php?page=admin_users");
        exit;
    }

    public function handleToggleUserStatus() {
        requireRole('ADMIN');
        $db = getDB();
        $currentUser = currentUser();

        $userId = intval($_POST['user_id'] ?? 0);
        $isActive = intval($_POST['is_active'] ?? 0); // 0 = NONAKTIF, 1 = AKTIF
        $statusNotes = trim($_POST['status_notes'] ?? '');

        if ($userId <= 0) {
            setFlash('error', 'ID Pengguna tidak valid.');
            header("Location: index.php?page=admin_users");
            exit;
        }

        if ($userId === $currentUser['id']) {
            setFlash('error', 'Anda tidak dapat menonaktifkan akun Admin Anda sendiri demi keamanan sistem!');
            header("Location: index.php?page=admin_users");
            exit;
        }

        // Ambil info user
        $stmtU = $db->prepare("SELECT name, role FROM users WHERE id = ?");
        $stmtU->execute([$userId]);
        $targetUser = $stmtU->fetch();

        if (!$targetUser) {
            setFlash('error', 'Akun pengguna tidak ditemukan.');
            header("Location: index.php?page=admin_users");
            exit;
        }

        if ($isActive === 0) {
            if (empty($statusNotes)) {
                $statusNotes = 'Dinonaktifkan oleh Administrator TU (Keluar/Pensiun/Mutasi/Resign).';
            }
            $stmt = $db->prepare("UPDATE users SET is_active = 0, status_notes = ? WHERE id = ?");
            $stmt->execute([$statusNotes, $userId]);
            setFlash('success', "Akun {$targetUser['role']} '{$targetUser['name']}' berhasil DINONAKTIFKAN. Keterangan: '{$statusNotes}'. Seluruh arsip nilai, presensi, dan data historis tetap aman tersimpan.");
        } else {
            $stmt = $db->prepare("UPDATE users SET is_active = 1, status_notes = NULL WHERE id = ?");
            $stmt->execute([$userId]);
            setFlash('success', "Akun {$targetUser['role']} '{$targetUser['name']}' berhasil DIAKTIFKAN KEMBALI. Pengguna dapat login kembali ke sistem.");
        }

        header("Location: index.php?page=admin_users");
        exit;
    }

    public function promotion() {
        requireRole('ADMIN');
        $db = getDB();

        $sourceClassId = intval($_GET['source_class'] ?? 1);

        $classes = $db->query("SELECT * FROM classes ORDER BY grade_level ASC, name ASC")->fetchAll();

        // Students in source class
        $stmtSt = $db->prepare("
            SELECT sp.*, u.name as student_name
            FROM student_profiles sp
            JOIN users u ON sp.user_id = u.id
            WHERE sp.class_id = ? AND sp.status = 'AKTIF'
            ORDER BY u.name ASC
        ");
        $stmtSt->execute([$sourceClassId]);
        $students = $stmtSt->fetchAll();

        $pageTitle = "Kenaikan Kelas & Kelulusan Massal - Admin";
        require_once __DIR__ . '/../views/admin/class_promotion.php';
    }

    public function handlePromotion() {
        requireRole('ADMIN');
        $db = getDB();

        $targetAction = $_POST['target_action'] ?? 'PROMOTE'; // 'PROMOTE' or 'GRADUATE'
        $targetClassId = intval($_POST['target_class_id'] ?? 0);
        $studentIds = $_POST['selected_students'] ?? [];

        if (empty($studentIds)) {
            setFlash('error', 'Pilih minimal satu siswa untuk diproses.');
            header("Location: index.php?page=admin_promotion");
            exit;
        }

        try {
            $db->beginTransaction();

            if ($targetAction === 'GRADUATE') {
                // Tandai sebagai alumni/lulus
                $inQuery = implode(',', array_map('intval', $studentIds));
                $db->exec("UPDATE student_profiles SET status = 'LULUS' WHERE id IN ($inQuery)");
                setFlash('success', count($studentIds) . " siswa kelas akhir berhasil diluluskan menjadi Alumni.");
            } else {
                // Pindah rombel kelas baru
                $inQuery = implode(',', array_map('intval', $studentIds));
                $stmt = $db->prepare("UPDATE student_profiles SET class_id = ? WHERE id IN ($inQuery)");
                $stmt->execute([$targetClassId]);
                setFlash('success', count($studentIds) . " siswa berhasil dinaikkan ke kelas baru.");
            }

            $db->commit();
        } catch (Exception $e) {
            $db->rollBack();
            setFlash('error', "Gagal memproses kenaikan kelas: " . $e->getMessage());
        }

        header("Location: index.php?page=admin_promotion");
        exit;
    }

    public function teacherAttendanceMonitor() {
        requireRole('ADMIN');
        $db = getDB();

        $selectedDate = $_GET['date'] ?? date('Y-m-d');

        $stmtTAtt = $db->prepare("
            SELECT tp.*, u.name as teacher_name, u.email as teacher_email, u.phone_number,
                   ta.check_in_time, ta.check_out_time, ta.status as att_status, ta.notes,
                   ta.latitude, ta.longitude, ta.location_address, ta.device_info
            FROM teacher_profiles tp
            JOIN users u ON tp.user_id = u.id
            LEFT JOIN teacher_attendances ta ON ta.teacher_id = tp.id AND ta.date = ?
            ORDER BY u.name ASC
        ");
        $stmtTAtt->execute([$selectedDate]);
        $teacherAttendances = $stmtTAtt->fetchAll();

        $pageTitle = "Pantauan Presensi Dewan Guru - Kepala Sekolah & TU";
        require_once __DIR__ . '/../views/admin/teacher_attendance_monitor.php';
    }

    public function classes() {
        requireRole('ADMIN');
        $db = getDB();

        // 1. Ambil seluruh data rombel kelas beserta relasi wali kelas dan tahun ajaran
        $stmt = $db->query("
            SELECT c.*, 
                   ay.name as academic_year_name, ay.semester as academic_semester,
                   u.name as homeroom_teacher_name, u.email as homeroom_teacher_email,
                   tp.nip as homeroom_teacher_nip, tp.specialty as homeroom_teacher_specialty,
                   (SELECT COUNT(*) FROM student_profiles sp WHERE sp.class_id = c.id AND sp.status = 'AKTIF') as student_count,
                   (SELECT COUNT(*) FROM class_courses cc WHERE cc.class_id = c.id) as course_count
            FROM classes c
            JOIN academic_years ay ON c.academic_year_id = ay.id
            LEFT JOIN teacher_profiles tp ON c.homeroom_teacher_id = tp.id
            LEFT JOIN users u ON tp.user_id = u.id
            ORDER BY c.grade_level ASC, c.name ASC
        ");
        $classes = $stmt->fetchAll();

        // 2. Daftar Dewan Guru untuk pilihan Wali Kelas
        $teachers = $db->query("
            SELECT tp.id as teacher_profile_id, u.name, tp.nip, tp.specialty
            FROM teacher_profiles tp
            JOIN users u ON tp.user_id = u.id
            WHERE u.is_active = 1
            ORDER BY u.name ASC
        ")->fetchAll();

        // 3. Daftar Tahun Ajaran
        $academicYears = $db->query("
            SELECT * FROM academic_years ORDER BY id DESC
        ")->fetchAll();

        // 4. Daftar Siswa yang Belum Memiliki Kelas (atau siap ditempatkan)
        $unassignedStudents = $db->query("
            SELECT sp.id, sp.nisn, u.name as student_name
            FROM student_profiles sp
            JOIN users u ON sp.user_id = u.id
            WHERE sp.class_id IS NULL AND sp.status = 'AKTIF'
            ORDER BY u.name ASC
        ")->fetchAll();

        // Ringkasan Statistik
        $totalClasses = count($classes);
        $totalStudentsInClass = $db->query("SELECT COUNT(*) FROM student_profiles WHERE class_id IS NOT NULL AND status = 'AKTIF'")->fetchColumn();
        $totalUnassignedStudents = count($unassignedStudents);

        $pageTitle = "Kelola Kelas & Rombongan Belajar (Rombel)";
        require_once __DIR__ . '/../views/admin/classes.php';
    }

    public function classDetail() {
        requireRole('ADMIN');
        $db = getDB();

        $classId = intval($_GET['id'] ?? 1);

        // 1. Data Kelas Utama
        $stmtC = $db->prepare("
            SELECT c.*, 
                   ay.name as academic_year_name, ay.semester as academic_semester,
                   u.name as homeroom_teacher_name, u.email as homeroom_teacher_email,
                   tp.nip as homeroom_teacher_nip, tp.specialty as homeroom_teacher_specialty
            FROM classes c
            JOIN academic_years ay ON c.academic_year_id = ay.id
            LEFT JOIN teacher_profiles tp ON c.homeroom_teacher_id = tp.id
            LEFT JOIN users u ON tp.user_id = u.id
            WHERE c.id = ?
        ");
        $stmtC->execute([$classId]);
        $class = $stmtC->fetch();

        if (!$class) {
            setFlash('error', 'Kelas tidak ditemukan.');
            header("Location: index.php?page=admin_classes");
            exit;
        }

        // 2. Anggota Siswa dalam Kelas Ini
        $stmtSt = $db->prepare("
            SELECT sp.*, u.name as student_name, u.email as student_email, u.phone_number,
                   pu.name as parent_name, pu.phone_number as parent_phone
            FROM student_profiles sp
            JOIN users u ON sp.user_id = u.id
            LEFT JOIN parent_profiles pp ON sp.parent_id = pp.id
            LEFT JOIN users pu ON pp.user_id = pu.id
            WHERE sp.class_id = ?
            ORDER BY u.name ASC
        ");
        $stmtSt->execute([$classId]);
        $enrolledStudents = $stmtSt->fetchAll();

        // 3. Siswa Calon / Yang Dapat Ditambahkan ke Kelas Ini
        $stmtCandidates = $db->prepare("
            SELECT sp.id, sp.nisn, u.name as student_name, sp.class_id, cl.name as current_class_name
            FROM student_profiles sp
            JOIN users u ON sp.user_id = u.id
            LEFT JOIN classes cl ON sp.class_id = cl.id
            WHERE (sp.class_id IS NULL OR sp.class_id != ?) AND sp.status = 'AKTIF'
            ORDER BY sp.class_id IS NULL DESC, u.name ASC
        ");
        $stmtCandidates->execute([$classId]);
        $candidateStudents = $stmtCandidates->fetchAll();

        // 4. Mata Pelajaran yang Diajarkan di Kelas Ini Beserta Guru Pengajarnya
        $stmtCc = $db->prepare("
            SELECT cc.*, co.name as course_name, co.code as course_code,
                   u.name as teacher_name, tp.nip as teacher_nip
            FROM class_courses cc
            JOIN courses co ON cc.course_id = co.id
            JOIN teacher_profiles tp ON cc.teacher_id = tp.id
            JOIN users u ON tp.user_id = u.id
            WHERE cc.class_id = ?
            ORDER BY cc.schedule_day ASC, cc.start_time ASC
        ");
        $stmtCc->execute([$classId]);
        $classCourses = $stmtCc->fetchAll();

        // 5. Data Referensi Tambahan: Seluruh Mapel & Dewan Guru
        $allCourses = $db->query("SELECT * FROM courses ORDER BY name ASC")->fetchAll();
        $allTeachers = $db->query("
            SELECT tp.id as teacher_profile_id, u.name, tp.nip, tp.specialty 
            FROM teacher_profiles tp 
            JOIN users u ON tp.user_id = u.id 
            WHERE u.is_active = 1 
            ORDER BY u.name ASC
        ")->fetchAll();
        $academicYears = $db->query("SELECT * FROM academic_years ORDER BY id DESC")->fetchAll();

        $pageTitle = "Detail Rombel: {$class['name']}";
        require_once __DIR__ . '/../views/admin/class_detail.php';
    }

    public function handleCreateClass() {
        requireRole('ADMIN');
        $db = getDB();

        $name = trim($_POST['name'] ?? '');
        $gradeLevel = intval($_POST['grade_level'] ?? 10);
        $academicYearId = intval($_POST['academic_year_id'] ?? 1);
        $homeroomTeacherId = !empty($_POST['homeroom_teacher_id']) ? intval($_POST['homeroom_teacher_id']) : null;
        $studentIds = $_POST['student_ids'] ?? [];

        if (empty($name)) {
            setFlash('error', 'Nama / Judul kelas wajib diisi.');
            header("Location: index.php?page=admin_classes");
            exit;
        }

        try {
            $db->beginTransaction();

            $stmt = $db->prepare("
                INSERT INTO classes (name, grade_level, academic_year_id, homeroom_teacher_id)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$name, $gradeLevel, $academicYearId, $homeroomTeacherId]);
            $newClassId = $db->lastInsertId();

            $placedCount = 0;
            if (!empty($studentIds) && is_array($studentIds)) {
                $inIds = implode(',', array_map('intval', $studentIds));
                $stmtPl = $db->prepare("UPDATE student_profiles SET class_id = ? WHERE id IN ($inIds)");
                $stmtPl->execute([$newClassId]);
                $placedCount = count($studentIds);
            }

            $db->commit();
            $msg = "Rombel Kelas '{$name}' berhasil dibuat!";
            if ($placedCount > 0) $msg .= " Sebanyak {$placedCount} siswa berhasil langsung ditempatkan ke kelas ini.";
            setFlash('success', $msg);
        } catch (Exception $e) {
            $db->rollBack();
            setFlash('error', "Gagal membuat kelas: " . $e->getMessage());
        }

        header("Location: index.php?page=admin_classes");
        exit;
    }

    public function handleEditClass() {
        requireRole('ADMIN');
        $db = getDB();

        $classId = intval($_POST['class_id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $gradeLevel = intval($_POST['grade_level'] ?? 10);
        $academicYearId = intval($_POST['academic_year_id'] ?? 1);
        $homeroomTeacherId = !empty($_POST['homeroom_teacher_id']) ? intval($_POST['homeroom_teacher_id']) : null;

        if ($classId <= 0 || empty($name)) {
            setFlash('error', 'Data kelas tidak valid.');
            header("Location: index.php?page=admin_classes");
            exit;
        }

        $stmt = $db->prepare("
            UPDATE classes 
            SET name = ?, grade_level = ?, academic_year_id = ?, homeroom_teacher_id = ?
            WHERE id = ?
        ");
        $stmt->execute([$name, $gradeLevel, $academicYearId, $homeroomTeacherId, $classId]);

        setFlash('success', "Informasi Rombel Kelas '{$name}' berhasil diperbarui.");
        $redirect = $_POST['redirect_url'] ?? "index.php?page=admin_classes";
        header("Location: {$redirect}");
        exit;
    }

    public function handleDeleteClass() {
        requireRole('ADMIN');
        $db = getDB();

        $classId = intval($_POST['class_id'] ?? 0);

        try {
            $db->beginTransaction();

            // Lepaskan siswa dari kelas ini (tidak dihapus akunnya)
            $db->prepare("UPDATE student_profiles SET class_id = NULL WHERE class_id = ?")->execute([$classId]);

            // Hapus penugasan jadwal mapel kelas
            $db->prepare("DELETE FROM class_courses WHERE class_id = ?")->execute([$classId]);

            // Hapus kelas
            $db->prepare("DELETE FROM classes WHERE id = ?")->execute([$classId]);

            $db->commit();
            setFlash('success', "Rombel kelas berhasil dihapus. Siswa yang sebelumnya terdaftar kini berstatus belum memiliki kelas dan dapat dialokasikan ke kelas lain.");
        } catch (Exception $e) {
            $db->rollBack();
            setFlash('error', "Gagal menghapus kelas: " . $e->getMessage());
        }

        header("Location: index.php?page=admin_classes");
        exit;
    }

    public function handleAssignClassStudents() {
        requireRole('ADMIN');
        $db = getDB();

        $classId = intval($_POST['class_id'] ?? 0);
        $studentIds = $_POST['student_ids'] ?? [];

        if ($classId <= 0 || empty($studentIds)) {
            setFlash('error', 'Pilih minimal satu siswa untuk dimasukkan ke kelas.');
            header("Location: index.php?page=admin_class_detail&id={$classId}");
            exit;
        }

        $inIds = implode(',', array_map('intval', $studentIds));
        $stmt = $db->prepare("UPDATE student_profiles SET class_id = ? WHERE id IN ($inIds)");
        $stmt->execute([$classId]);

        setFlash('success', count($studentIds) . " siswa berhasil ditambahkan ke kelas ini.");
        header("Location: index.php?page=admin_class_detail&id={$classId}");
        exit;
    }

    public function handleRemoveClassStudent() {
        requireRole('ADMIN');
        $db = getDB();

        $studentProfileId = intval($_POST['student_profile_id'] ?? 0);
        $classId = intval($_POST['class_id'] ?? 0);

        if ($studentProfileId > 0 && $classId > 0) {
            $stmt = $db->prepare("UPDATE student_profiles SET class_id = NULL WHERE id = ? AND class_id = ?");
            $stmt->execute([$studentProfileId, $classId]);
            setFlash('success', 'Siswa berhasil dikeluarkan dari kelas ini.');
        }

        header("Location: index.php?page=admin_class_detail&id={$classId}");
        exit;
    }

    public function handleAssignClassCourse() {
        requireRole('ADMIN');
        $db = getDB();

        $classId = intval($_POST['class_id'] ?? 0);
        $courseId = intval($_POST['course_id'] ?? 0);
        $teacherId = intval($_POST['teacher_id'] ?? 0);
        $scheduleDay = trim($_POST['schedule_day'] ?? 'Senin');
        $startTime = trim($_POST['start_time'] ?? '08:00');
        $endTime = trim($_POST['end_time'] ?? '10:00');
        $room = trim($_POST['room'] ?? 'Ruang Kelas');

        if ($classId <= 0 || $courseId <= 0 || $teacherId <= 0) {
            setFlash('error', 'Semua bidang mata pelajaran, guru, dan kelas wajib dipilih.');
            header("Location: index.php?page=admin_class_detail&id={$classId}");
            exit;
        }

        // 1. Validasi waktu: Jam mulai harus lebih awal daripada jam selesai
        if (strtotime($startTime) >= strtotime($endTime)) {
            setFlash('error', "Jadwal Tidak Valid: Jam mulai ({$startTime}) harus lebih awal daripada jam selesai ({$endTime}).");
            header("Location: index.php?page=admin_class_detail&id={$classId}");
            exit;
        }

        // 2. Cek Duplikasi: Mata pelajaran tidak boleh didaftarkan ganda pada kelas yang sama
        $stmtDupCourse = $db->prepare("SELECT id FROM class_courses WHERE class_id = ? AND course_id = ?");
        $stmtDupCourse->execute([$classId, $courseId]);
        if ($stmtDupCourse->fetch()) {
            setFlash('error', 'Peringatan: Mata pelajaran ini sudah terdaftar di kelas ini. Anda tidak dapat menambahkan mapel yang sama dua kali.');
            header("Location: index.php?page=admin_class_detail&id={$classId}");
            exit;
        }

        // 3. Deteksi Tabrakan Jadwal GURU (Guru tidak boleh mengajar di kelas lain pada hari & jam bertabrakan)
        $stmtConflictTeacher = $db->prepare("
            SELECT cc.*, cl.name as class_name, co.name as course_name, u.name as teacher_name
            FROM class_courses cc
            JOIN classes cl ON cc.class_id = cl.id
            JOIN courses co ON cc.course_id = co.id
            JOIN teacher_profiles tp ON cc.teacher_id = tp.id
            JOIN users u ON tp.user_id = u.id
            WHERE cc.teacher_id = ?
              AND cc.schedule_day = ?
              AND cc.start_time < ?
              AND cc.end_time > ?
            LIMIT 1
        ");
        $stmtConflictTeacher->execute([$teacherId, $scheduleDay, $endTime, $startTime]);
        $conflictTeacher = $stmtConflictTeacher->fetch();

        if ($conflictTeacher) {
            $confClass = $conflictTeacher['class_name'];
            $confCourse = $conflictTeacher['course_name'];
            $confTime = substr($conflictTeacher['start_time'], 0, 5) . ' - ' . substr($conflictTeacher['end_time'], 0, 5);
            $teacherName = $conflictTeacher['teacher_name'];
            setFlash('error', "Jadwal Bentrok (Guru): {$teacherName} sudah memiliki jadwal mengajar mapel '{$confCourse}' di kelas {$confClass} pada hari {$scheduleDay} pukul {$confTime}. Silakan atur jam lain atau pilih pengajar yang bersedia.");
            header("Location: index.php?page=admin_class_detail&id={$classId}");
            exit;
        }

        // 4. Deteksi Tabrakan RUANGAN / LAB (Ruangan tidak boleh dipakai kelas lain pada hari & jam bertabrakan)
        if (!empty($room)) {
            $stmtConflictRoom = $db->prepare("
                SELECT cc.*, cl.name as class_name, co.name as course_name
                FROM class_courses cc
                JOIN classes cl ON cc.class_id = cl.id
                JOIN courses co ON cc.course_id = co.id
                WHERE LOWER(TRIM(cc.room)) = LOWER(TRIM(?))
                  AND cc.schedule_day = ?
                  AND cc.start_time < ?
                  AND cc.end_time > ?
                LIMIT 1
            ");
            $stmtConflictRoom->execute([$room, $scheduleDay, $endTime, $startTime]);
            $conflictRoom = $stmtConflictRoom->fetch();

            if ($conflictRoom) {
                $confClass = $conflictRoom['class_name'];
                $confCourse = $conflictRoom['course_name'];
                $confTime = substr($conflictRoom['start_time'], 0, 5) . ' - ' . substr($conflictRoom['end_time'], 0, 5);
                setFlash('error', "Jadwal Bentrok (Ruangan): Ruangan/Lab '{$room}' sudah digunakan oleh kelas {$confClass} untuk mapel '{$confCourse}' pada hari {$scheduleDay} pukul {$confTime}. Silakan pilih ruangan lain.");
                header("Location: index.php?page=admin_class_detail&id={$classId}");
                exit;
            }
        }

        // 5. Deteksi Tabrakan KELAS (Kelas yang sama tidak boleh memiliki dua mapel pada hari & jam bertabrakan)
        $stmtConflictClass = $db->prepare("
            SELECT cc.*, co.name as course_name, u.name as teacher_name
            FROM class_courses cc
            JOIN courses co ON cc.course_id = co.id
            JOIN teacher_profiles tp ON cc.teacher_id = tp.id
            JOIN users u ON tp.user_id = u.id
            WHERE cc.class_id = ?
              AND cc.schedule_day = ?
              AND cc.start_time < ?
              AND cc.end_time > ?
            LIMIT 1
        ");
        $stmtConflictClass->execute([$classId, $scheduleDay, $endTime, $startTime]);
        $conflictClass = $stmtConflictClass->fetch();

        if ($conflictClass) {
            $confCourse = $conflictClass['course_name'];
            $confTime = substr($conflictClass['start_time'], 0, 5) . ' - ' . substr($conflictClass['end_time'], 0, 5);
            $confTeacher = $conflictClass['teacher_name'];
            setFlash('error', "Jadwal Bentrok (Kelas): Kelas ini sudah memiliki jadwal belajar mapel '{$confCourse}' bersama {$confTeacher} pada hari {$scheduleDay} pukul {$confTime}.");
            header("Location: index.php?page=admin_class_detail&id={$classId}");
            exit;
        }

        // 6. Lolos seluruh validasi: Simpan ke database
        $stmt = $db->prepare("
            INSERT INTO class_courses (class_id, course_id, teacher_id, schedule_day, start_time, end_time, room, weight_tasks, weight_quiz, weight_mid_exam, weight_final_exam)
            VALUES (?, ?, ?, ?, ?, ?, ?, 30, 20, 25, 25)
        ");
        $stmt->execute([$classId, $courseId, $teacherId, $scheduleDay, $startTime, $endTime, $room]);
        $newCCId = (int)$db->lastInsertId();

        // Otomatis pastikan 16 sesi terinisialisasi
        ensureClassSessions($newCCId);

        setFlash('success', 'Mata pelajaran berhasil ditambahkan! Jadwal guru dan ruangan terverifikasi aman tanpa bentrok (16 sesi pertemuan telah disiapkan).');
        header("Location: index.php?page=admin_class_detail&id={$classId}");
        exit;
    }

    public function courses() {
        requireRole('ADMIN');
        $db = getDB();

        // Daftar seluruh mata pelajaran beserta rombel kelas & guru pengajar
        $stmt = $db->query("
            SELECT c.*,
                   COUNT(DISTINCT cc.class_id) as class_count,
                   GROUP_CONCAT(DISTINCT cl.name SEPARATOR ' • ') as assigned_class_names,
                   GROUP_CONCAT(DISTINCT u.name SEPARATOR ' • ') as assigned_teacher_names
            FROM courses c
            LEFT JOIN class_courses cc ON cc.course_id = c.id
            LEFT JOIN classes cl ON cc.class_id = cl.id
            LEFT JOIN teacher_profiles tp ON cc.teacher_id = tp.id
            LEFT JOIN users u ON tp.user_id = u.id
            GROUP BY c.id
            ORDER BY c.id ASC
        ");
        $courses = $stmt->fetchAll();

        // Seluruh rombel kelas untuk pilihan checkbox
        $classes = $db->query("SELECT * FROM classes ORDER BY grade_level ASC, name ASC")->fetchAll();

        // Seluruh dewan guru untuk pilihan guru pengampu
        $teachers = $db->query("
            SELECT tp.id as teacher_profile_id, u.name, tp.nip, tp.specialty 
            FROM teacher_profiles tp 
            JOIN users u ON tp.user_id = u.id 
            WHERE u.is_active = 1 
            ORDER BY u.name ASC
        ")->fetchAll();

        $pageTitle = "Kelola Mata Pelajaran & Penugasan Guru";
        require_once __DIR__ . '/../views/admin/courses.php';
    }

    public function handleCreateCourse() {
        requireRole('ADMIN');
        $db = getDB();

        $name = trim($_POST['name'] ?? '');
        $code = trim($_POST['code'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $teacherId = intval($_POST['teacher_id'] ?? 0);
        $classIds = $_POST['class_ids'] ?? []; // Array dari checkbox!
        $scheduleDay = trim($_POST['schedule_day'] ?? 'Senin');
        $startTime = trim($_POST['start_time'] ?? '08:00');
        $endTime = trim($_POST['end_time'] ?? '10:00');
        $room = trim($_POST['room'] ?? 'Lab Komputer');

        if (empty($name)) {
            setFlash('error', 'Nama Mata Pelajaran wajib diisi.');
            header("Location: index.php?page=admin_courses");
            exit;
        }

        if (empty($code)) {
            $code = 'MP-' . rand(100, 999);
        }

        try {
            $db->beginTransaction();

            $stmt = $db->prepare("INSERT INTO courses (code, name, description) VALUES (?, ?, ?)");
            $stmt->execute([$code, $name, $description]);
            $newCourseId = $db->lastInsertId();

            $assignedCount = 0;
            if (!empty($classIds) && is_array($classIds) && $teacherId > 0) {
                $stmtCc = $db->prepare("
                    INSERT INTO class_courses (class_id, course_id, teacher_id, schedule_day, start_time, end_time, room, weight_tasks, weight_quiz, weight_mid_exam, weight_final_exam)
                    VALUES (?, ?, ?, ?, ?, ?, ?, 30, 20, 25, 25)
                ");
                foreach ($classIds as $clsId) {
                    $clsId = intval($clsId);
                    if ($clsId > 0) {
                        $stmtCc->execute([$clsId, $newCourseId, $teacherId, $scheduleDay, $startTime, $endTime, $room]);
                        $assignedCount++;
                    }
                }
            }

            $db->commit();
            $msg = "Mata Pelajaran '{$name}' ({$code}) berhasil ditambahkan!";
            if ($assignedCount > 0) {
                $msg .= " Langsung didistribusikan ke {$assignedCount} rombel kelas sekaligus.";
            }
            setFlash('success', $msg);
        } catch (Exception $e) {
            $db->rollBack();
            setFlash('error', "Gagal menambahkan mata pelajaran: " . $e->getMessage());
        }

        header("Location: index.php?page=admin_courses");
        exit;
    }

    public function handleEditCourse() {
        requireRole('ADMIN');
        $db = getDB();

        $courseId = intval($_POST['course_id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $code = trim($_POST['code'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($courseId <= 0 || empty($name)) {
            setFlash('error', 'Nama mata pelajaran tidak valid.');
            header("Location: index.php?page=admin_courses");
            exit;
        }

        $stmt = $db->prepare("UPDATE courses SET name = ?, code = ?, description = ? WHERE id = ?");
        $stmt->execute([$name, $code, $description, $courseId]);

        setFlash('success', "Informasi Mata Pelajaran '{$name}' berhasil diperbarui.");
        header("Location: index.php?page=admin_courses");
        exit;
    }

    public function handleDeleteCourse() {
        requireRole('ADMIN');
        $db = getDB();

        $courseId = intval($_POST['course_id'] ?? 0);

        try {
            $db->beginTransaction();
            $db->prepare("DELETE FROM class_courses WHERE course_id = ?")->execute([$courseId]);
            $db->prepare("DELETE FROM courses WHERE id = ?")->execute([$courseId]);
            $db->commit();
            setFlash('success', 'Mata pelajaran berhasil dihapus dari kurikulum sekolah.');
        } catch (Exception $e) {
            $db->rollBack();
            setFlash('error', 'Gagal menghapus mata pelajaran: ' . $e->getMessage());
        }

        header("Location: index.php?page=admin_courses");
        exit;
    }

    public function academicSessions() {
        requireRole('ADMIN');
        $db = getDB();

        // 1. Sesi Akademik yang sedang AKTIF
        $stmtActive = $db->query("SELECT * FROM academic_years WHERE is_active = 1 LIMIT 1");
        $activeSession = $stmtActive->fetch();

        // 2. Daftar Riwayat Sesi Masa Lalu (Arsip)
        $stmtPast = $db->query("SELECT * FROM academic_years WHERE is_active = 0 ORDER BY id DESC");
        $pastSessions = $stmtPast->fetchAll();

        // 3. Statistik Sesi Aktif Saat Ini
        $activeYearId = $activeSession['id'] ?? 1;
        $totalClasses = $db->query("SELECT COUNT(*) FROM classes WHERE academic_year_id = {$activeYearId}")->fetchColumn();
        $totalStudents = $db->query("SELECT COUNT(*) FROM student_profiles WHERE class_id IS NOT NULL AND status = 'AKTIF'")->fetchColumn();
        $totalCourses = $db->query("SELECT COUNT(*) FROM courses")->fetchColumn();

        // 4. Data Pengecekan Wajib Kelulusan & Kenaikan Kelas (Gatekeeper Checklist)
        // Siswa Kelas 12 yang masih AKTIF (Wajib CLEAR sebelum tahun ajaran baru)
        $stmtFinal = $db->query("
            SELECT sp.*, u.name as student_name, u.email as student_email, cl.name as class_name
            FROM student_profiles sp
            JOIN users u ON sp.user_id = u.id
            JOIN classes cl ON sp.class_id = cl.id
            WHERE cl.grade_level = 12 AND sp.status = 'AKTIF'
            ORDER BY u.name ASC
        ");
        $finalGradeStudents = $stmtFinal->fetchAll();

        // Siswa Kelas 10 & 11 yang masih AKTIF (Perlu diproses kenaikan kelas)
        $stmtLower = $db->query("
            SELECT sp.*, u.name as student_name, cl.name as class_name, cl.grade_level
            FROM student_profiles sp
            JOIN users u ON sp.user_id = u.id
            JOIN classes cl ON sp.class_id = cl.id
            WHERE cl.grade_level IN (10, 11) AND sp.status = 'AKTIF'
            ORDER BY cl.grade_level DESC, u.name ASC
        ");
        $lowerGradeStudents = $stmtLower->fetchAll();

        // Total Alumni yang telah LULUS
        $alumniCount = $db->query("SELECT COUNT(*) FROM student_profiles WHERE status = 'LULUS'")->fetchColumn();

        $pageTitle = "Sesi Akademik & Konfigurasi Awal Semester";
        require_once __DIR__ . '/../views/admin/sessions.php';
    }

    public function handleGraduateFinalStudents() {
        requireRole('ADMIN');
        $db = getDB();

        // Ambil sesi aktif
        $stmtActive = $db->query("SELECT name FROM academic_years WHERE is_active = 1 LIMIT 1");
        $activeYear = $stmtActive->fetchColumn() ?: '2026/2027';

        // Luluskan semua siswa kelas 12 yang aktif
        $stmt = $db->prepare("
            UPDATE student_profiles sp
            JOIN classes cl ON sp.class_id = cl.id
            SET sp.status = 'LULUS',
                sp.alumni_year = ?,
                sp.class_id = NULL,
                sp.certificate_no = CONCAT('421.5/SKL-', sp.nisn, '/SMKN1-TKL/', SUBSTRING(?, 1, 4))
            WHERE cl.grade_level = 12 AND sp.status = 'AKTIF'
        ");
        $stmt->execute([$activeYear, $activeYear]);
        $affected = $stmt->rowCount();

        $openWizard = (isset($_POST['from_wizard']) || isset($_GET['from_wizard'])) ? '&open_wizard=1' : '';
        setFlash('success', "Sebanyak {$affected} siswa Kelas 12 berhasil diluluskan menjadi Alumni resmi! Status kelulusan CLEAR.");
        header("Location: index.php?page=admin_sessions" . $openWizard);
        exit;
    }

    public function handlePromoteLowerStudents() {
        requireRole('ADMIN');
        $db = getDB();

        // Cari rombel jenjang berikutnya
        $cls12 = $db->query("SELECT id FROM classes WHERE grade_level = 12 LIMIT 1")->fetchColumn();
        $cls11 = $db->query("SELECT id FROM classes WHERE grade_level = 11 LIMIT 1")->fetchColumn();

        $promotedCount = 0;
        if ($cls12) {
            $stmt11 = $db->prepare("UPDATE student_profiles sp JOIN classes cl ON sp.class_id = cl.id SET sp.class_id = ? WHERE cl.grade_level = 11 AND sp.status = 'AKTIF'");
            $stmt11->execute([$cls12]);
            $promotedCount += $stmt11->rowCount();
        }
        if ($cls11) {
            $stmt10 = $db->prepare("UPDATE student_profiles sp JOIN classes cl ON sp.class_id = cl.id SET sp.class_id = ? WHERE cl.grade_level = 10 AND sp.status = 'AKTIF'");
            $stmt10->execute([$cls11]);
            $promotedCount += $stmt10->rowCount();
        }

        $openWizard = (isset($_POST['from_wizard']) || isset($_GET['from_wizard'])) ? '&open_wizard=1' : '';
        setFlash('success', "Sebanyak {$promotedCount} siswa Kelas 10 & 11 berhasil dipromosikan ke jenjang berikutnya! Status kenaikan kelas CLEAR.");
        header("Location: index.php?page=admin_sessions" . $openWizard);
        exit;
    }

    public function handleStartAcademicSession() {
        requireRole('ADMIN');
        $db = getDB();

        $name = trim($_POST['name'] ?? '2026/2027');
        $semester = $_POST['semester'] ?? 'GANJIL';
        $transitionMode = $_POST['transition_mode'] ?? 'COPY_OLD'; // 'COPY_OLD' or 'NEW_YEAR'

        try {
            $db->beginTransaction();

            if ($transitionMode === 'NEW_YEAR') {
                // Verifikasi Gatekeeper: Jika masih ada siswa kelas 12 aktif, otomatis luluskan agar CLEAR!
                $stmtGrad = $db->prepare("
                    UPDATE student_profiles sp
                    JOIN classes cl ON sp.class_id = cl.id
                    SET sp.status = 'LULUS',
                        sp.alumni_year = ?,
                        sp.class_id = NULL,
                        sp.certificate_no = CONCAT('421.5/SKL-', sp.nisn, '/SMKN1-TKL/', SUBSTRING(?, 1, 4))
                    WHERE cl.grade_level = 12 AND sp.status = 'AKTIF'
                ");
                $stmtGrad->execute([$name, $name]);

                // Naikkan kelas 11 ke 12 dan kelas 10 ke 11
                $cls12 = $db->query("SELECT id FROM classes WHERE grade_level = 12 LIMIT 1")->fetchColumn();
                $cls11 = $db->query("SELECT id FROM classes WHERE grade_level = 11 LIMIT 1")->fetchColumn();
                if ($cls12) {
                    $db->prepare("UPDATE student_profiles sp JOIN classes cl ON sp.class_id = cl.id SET sp.class_id = ? WHERE cl.grade_level = 11 AND sp.status = 'AKTIF'")->execute([$cls12]);
                }
                if ($cls11) {
                    $db->prepare("UPDATE student_profiles sp JOIN classes cl ON sp.class_id = cl.id SET sp.class_id = ? WHERE cl.grade_level = 10 AND sp.status = 'AKTIF'")->execute([$cls11]);
                }
            }

            // 1. Bekukan / nonaktifkan seluruh sesi sebelumnya ke arsip
            $db->exec("UPDATE academic_years SET is_active = 0");

            // 2. Buat sesi akademik baru
            $stmtIn = $db->prepare("INSERT INTO academic_years (name, semester, is_active) VALUES (?, ?, 1)");
            $stmtIn->execute([$name, $semester]);
            $newSessionId = $db->lastInsertId();

            // Kaitkan kelas-kelas aktif ke sesi baru ini
            $db->prepare("UPDATE classes SET academic_year_id = ?")->execute([$newSessionId]);

            $db->commit();
            $msg = ($transitionMode === 'NEW_YEAR') 
                ? "Tahun Ajaran Baru {$name} Semester {$semester} berhasil dibuka! Seluruh kelulusan kelas 12 dan kenaikan kelas 10-11 telah CLEAR diproses, dan semester sebelumnya resmi dibekukan ke arsip."
                : "Sesi Baru {$name} Semester {$semester} berhasil dibuka! Seluruh siswa tetap berada di rombel kelasnya dan nilai semester lalu resmi dibekukan ke arsip.";
            setFlash('success', $msg);
        } catch (Exception $e) {
            $db->rollBack();
            setFlash('error', 'Gagal membuka sesi baru: ' . $e->getMessage());
        }

        header("Location: index.php?page=admin_sessions");
        exit;
    }

    public function handleCloseAcademicSession() {
        requireRole('ADMIN');
        $db = getDB();

        $db->exec("UPDATE academic_years SET is_active = 0 WHERE is_active = 1");
        setFlash('success', 'Sesi akademik semester berhasil ditutup dan dibekukan ke dalam Tab Arsip.');
        header("Location: index.php?page=admin_sessions");
        exit;
    }

    // ========================================================
    // FITUR IMPORT MASSAL DARI EXCEL / CSV (PPDB & GURU BARU)
    // ========================================================

    public function downloadStudentTemplate() {
        requireRole('ADMIN');
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=Template_Import_Siswa_LMS.csv');
        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM UTF-8 for Excel
        fputcsv($output, ['Nama Siswa', 'Email Siswa', 'NISN', 'Nama Kelas', 'Nama Orang Tua', 'Email Orang Tua', 'No HP Wali', 'Pekerjaan Wali']);
        fputcsv($output, ['Ahmad Rizky Pratama', 'ahmad.rizky@sekolah.sch.id', '20261001', 'X Rekayasa Perangkat Lunak 1', 'Haji Pratama', 'pratama.wali@gmail.com', '081234567890', 'Wiraswasta']);
        fputcsv($output, ['Nabila Putri Cahyani', 'nabila.putri@sekolah.sch.id', '20261002', 'X Rekayasa Perangkat Lunak 1', 'Budi Irawan', 'budi.irawan@gmail.com', '081298765432', 'Pegawai BUMN']);
        fclose($output);
        exit;
    }

    public function downloadTeacherTemplate() {
        requireRole('ADMIN');
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=Template_Import_Guru_LMS.csv');
        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        fputcsv($output, ['Nama Guru', 'Email', 'NIP', 'Spesialisasi Mapel', 'No HP']);
        fputcsv($output, ['Ahmad Syukron, S.Pd.', 'ahmad.syukron@sekolah.sch.id', '198705122011011003', 'Matematika Terapan & Statistika', '081234567888']);
        fputcsv($output, ['Dewi Sartika, S.Kom.', 'dewi.sartika@sekolah.sch.id', '199004152015022004', 'Pemrograman Berorientasi Objek', '081299887766']);
        fclose($output);
        exit;
    }

    public function handleImportStudents() {
        requireRole('ADMIN');
        $db = getDB();

        if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
            setFlash('error', 'Silakan pilih berkas CSV/Excel template yang valid.');
            header("Location: index.php?page=admin_users");
            exit;
        }

        $fileTmp = $_FILES['csv_file']['tmp_name'];
        $handle = fopen($fileTmp, 'r');
        if (!$handle) {
            setFlash('error', 'Gagal membaca berkas CSV.');
            header("Location: index.php?page=admin_users");
            exit;
        }

        $header = fgetcsv($handle, 1000, ",");
        $delimiter = ($header && count($header) === 1 && strpos($header[0], ';') !== false) ? ';' : ',';
        if ($delimiter === ';') {
            rewind($handle);
            $header = fgetcsv($handle, 1000, ";");
        }

        $passHash = password_hash('password123', PASSWORD_BCRYPT);
        $importedCount = 0;
        $skippedCount = 0;
        $parentCount = 0;

        // Ambil pemetaan kelas
        $classes = $db->query("SELECT id, name FROM classes")->fetchAll(PDO::FETCH_KEY_PAIR);
        $classMap = [];
        foreach ($classes as $id => $name) {
            $classMap[strtolower(trim($name))] = $id;
        }

        try {
            $db->beginTransaction();

            $stmtCheckUser = $db->prepare("SELECT id FROM users WHERE email = ?");
            $stmtCheckNISN = $db->prepare("SELECT id FROM student_profiles WHERE nisn = ?");
            
            $stmtInUser = $db->prepare("INSERT INTO users (email, password_hash, name, role, phone_number, is_active) VALUES (?, ?, ?, ?, ?, 1)");
            $stmtInParent = $db->prepare("INSERT INTO parent_profiles (user_id, occupation) VALUES (?, ?)");
            $stmtInStudent = $db->prepare("INSERT INTO student_profiles (user_id, nisn, class_id, parent_id, status) VALUES (?, ?, ?, ?, 'AKTIF')");

            while (($row = fgetcsv($handle, 1000, $delimiter)) !== false) {
                if (empty($row) || empty(trim($row[0] ?? ''))) continue;

                $studentName = trim($row[0] ?? '');
                $studentEmail = trim($row[1] ?? '');
                $nisn = trim($row[2] ?? '');
                $className = trim($row[3] ?? '');
                $parentName = trim($row[4] ?? '');
                $parentEmail = trim($row[5] ?? '');
                $parentPhone = trim($row[6] ?? '');
                $parentJob = trim($row[7] ?? 'Wiraswasta / Karyawan');

                if (empty($studentName) || empty($studentEmail) || empty($nisn)) {
                    $skippedCount++;
                    continue;
                }

                // Cek duplikasi email siswa & NISN
                $stmtCheckUser->execute([$studentEmail]);
                if ($stmtCheckUser->fetch()) {
                    $skippedCount++;
                    continue;
                }
                $stmtCheckNISN->execute([$nisn]);
                if ($stmtCheckNISN->fetch()) {
                    $skippedCount++;
                    continue;
                }

                // Cari ID Kelas yang cocok
                $classId = null;
                $lowCls = strtolower($className);
                if (isset($classMap[$lowCls])) {
                    $classId = $classMap[$lowCls];
                } else {
                    foreach ($classMap as $cName => $cId) {
                        if (strpos($cName, $lowCls) !== false || strpos($lowCls, $cName) !== false) {
                            $classId = $cId;
                            break;
                        }
                    }
                    if (!$classId && !empty($classMap)) {
                        $classId = reset($classMap);
                    }
                }

                // 1. Pembuatan / Penghubungan Akun Orang Tua (Wali Murid)
                $parentId = null;
                if (!empty($parentName) && !empty($parentEmail)) {
                    $stmtCheckUser->execute([$parentEmail]);
                    $existingParent = $stmtCheckUser->fetch();
                    if ($existingParent) {
                        $stmtGetPProf = $db->prepare("SELECT id FROM parent_profiles WHERE user_id = ?");
                        $stmtGetPProf->execute([$existingParent['id']]);
                        $parentId = $stmtGetPProf->fetchColumn();
                    } else {
                        $stmtInUser->execute([$parentEmail, $passHash, $parentName, 'PARENT', $parentPhone]);
                        $parentUserId = $db->lastInsertId();
                        $stmtInParent->execute([$parentUserId, $parentJob]);
                        $parentId = $db->lastInsertId();
                        $parentCount++;
                    }
                }

                // 2. Pembuatan Akun Siswa & Profil
                $stmtInUser->execute([$studentEmail, $passHash, $studentName, 'STUDENT', $parentPhone]);
                $studentUserId = $db->lastInsertId();
                $stmtInStudent->execute([$studentUserId, $nisn, $classId, $parentId]);
                $importedCount++;
            }

            $db->commit();
            fclose($handle);

            $msg = "Import data siswa massal sukses! Berhasil menambahkan {$importedCount} Siswa Baru dan {$parentCount} Akun Wali Murid terkait.";
            if ($skippedCount > 0) {
                $msg .= " ({$skippedCount} data dilewati karena email/NISN sudah terdaftar).";
            }
            setFlash('success', $msg);
        } catch (Exception $e) {
            $db->rollBack();
            fclose($handle);
            setFlash('error', "Gagal memproses import data: " . $e->getMessage());
        }

        header("Location: index.php?page=admin_users");
        exit;
    }

    public function handleImportTeachers() {
        requireRole('ADMIN');
        $db = getDB();

        if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
            setFlash('error', 'Silakan pilih berkas CSV/Excel template yang valid.');
            header("Location: index.php?page=admin_users");
            exit;
        }

        $fileTmp = $_FILES['csv_file']['tmp_name'];
        $handle = fopen($fileTmp, 'r');
        if (!$handle) {
            setFlash('error', 'Gagal membaca berkas CSV.');
            header("Location: index.php?page=admin_users");
            exit;
        }

        $header = fgetcsv($handle, 1000, ",");
        $delimiter = ($header && count($header) === 1 && strpos($header[0], ';') !== false) ? ';' : ',';
        if ($delimiter === ';') {
            rewind($handle);
            $header = fgetcsv($handle, 1000, ";");
        }

        $passHash = password_hash('password123', PASSWORD_BCRYPT);
        $importedCount = 0;
        $skippedCount = 0;

        try {
            $db->beginTransaction();

            $stmtCheckUser = $db->prepare("SELECT id FROM users WHERE email = ?");
            $stmtCheckNIP = $db->prepare("SELECT id FROM teacher_profiles WHERE nip = ?");
            $stmtInUser = $db->prepare("INSERT INTO users (email, password_hash, name, role, phone_number, is_active) VALUES (?, ?, ?, 'TEACHER', ?, 1)");
            $stmtInTeacher = $db->prepare("INSERT INTO teacher_profiles (user_id, nip, specialty) VALUES (?, ?, ?)");

            while (($row = fgetcsv($handle, 1000, $delimiter)) !== false) {
                if (empty($row) || empty(trim($row[0] ?? ''))) continue;

                $name = trim($row[0] ?? '');
                $email = trim($row[1] ?? '');
                $nip = trim($row[2] ?? '');
                $specialty = trim($row[3] ?? 'Tenaga Pendidik Produktif');
                $phone = trim($row[4] ?? '');

                if (empty($name) || empty($email) || empty($nip)) {
                    $skippedCount++;
                    continue;
                }

                $stmtCheckUser->execute([$email]);
                if ($stmtCheckUser->fetch()) {
                    $skippedCount++;
                    continue;
                }

                $stmtCheckNIP->execute([$nip]);
                if ($stmtCheckNIP->fetch()) {
                    $skippedCount++;
                    continue;
                }

                $stmtInUser->execute([$email, $passHash, $name, $phone]);
                $userId = $db->lastInsertId();
                $stmtInTeacher->execute([$userId, $nip, $specialty]);
                $importedCount++;
            }

            $db->commit();
            fclose($handle);

            $msg = "Import dewan guru massal sukses! Berhasil menambahkan {$importedCount} Tenaga Pendidik Baru.";
            if ($skippedCount > 0) {
                $msg .= " ({$skippedCount} data dilewati karena email/NIP sudah terdaftar).";
            }
            setFlash('success', $msg);
        } catch (Exception $e) {
            $db->rollBack();
            fclose($handle);
            setFlash('error', "Gagal memproses import guru: " . $e->getMessage());
        }

        header("Location: index.php?page=admin_users");
        exit;
    }
}
