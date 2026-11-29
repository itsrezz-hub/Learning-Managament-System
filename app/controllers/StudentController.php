<?php
// app/controllers/StudentController.php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../services/StorageService.php';

class StudentController {
    
    public function index() {
        requireRole('STUDENT');
        $user = currentUser();
        $db = getDB();

        // 1. Data Profil Siswa, Kelas & Wali Kelas (LEFT JOIN agar siswa alumni LULUS tetap terbaca)
        $stmtProfile = $db->prepare("
            SELECT sp.*, c.name as class_name, c.grade_level,
                   u_wali.name as homeroom_teacher_name,
                   u_wali.phone_number as homeroom_teacher_phone,
                   tp_wali.nip as homeroom_teacher_nip,
                   tp_wali.specialty as homeroom_teacher_specialty
            FROM student_profiles sp
            LEFT JOIN classes c ON sp.class_id = c.id
            LEFT JOIN teacher_profiles tp_wali ON c.homeroom_teacher_id = tp_wali.id
            LEFT JOIN users u_wali ON tp_wali.user_id = u_wali.id
            WHERE sp.user_id = ?
            LIMIT 1
        ");
        $stmtProfile->execute([$user['id']]);
        $studentProfile = $stmtProfile->fetch();

        $studentId = $studentProfile['id'] ?? 1;

        // JIKA SISWA TELAH LULUS (ALUMNI), TAMPILKAN PORTAL ALUMNI & DOKUMEN DIGITAL RESMI
        if ($studentProfile && $studentProfile['status'] === 'LULUS') {
            $pageTitle = "Portal Alumni & Dokumen Kelulusan - " . htmlspecialchars($user['name']);
            require_once __DIR__ . '/../views/student/alumni_dashboard.php';
            return;
        }

        // 2. Kursus / Mata Pelajaran Terdaftar
        $stmtCourses = $db->prepare("
            SELECT cc.*, c.name as course_name, c.code as course_code, c.description,
                   u.name as teacher_name, tp.specialty as teacher_specialty
            FROM class_courses cc
            JOIN courses c ON cc.course_id = c.id
            JOIN teacher_profiles tp ON cc.teacher_id = tp.id
            JOIN users u ON tp.user_id = u.id
            WHERE cc.class_id = ?
        ");
        $stmtCourses->execute([$studentProfile['class_id'] ?? 1]);
        $enrolledCourses = $stmtCourses->fetchAll();

        // 3. Tugas & Praktikum Mendatang (To-do List)
        $stmtTasks = $db->prepare("
            SELECT a.*, c.name as course_name,
                   s.status as submission_status, s.score, s.submitted_at
            FROM assignments a
            JOIN class_courses cc ON a.class_course_id = cc.id
            JOIN courses c ON cc.course_id = c.id
            LEFT JOIN submissions s ON s.assignment_id = a.id AND s.student_id = ?
            WHERE cc.class_id = ?
            ORDER BY a.due_date ASC
            LIMIT 5
        ");
        $stmtTasks->execute([$studentId, $studentProfile['class_id'] ?? 1]);
        $upcomingTasks = $stmtTasks->fetchAll();

        // 4. Statistik Akademik
        $totalSessions = 16;
        $attendedCount = 12; // default realistic or calculate
        $stmtAtt = $db->prepare("SELECT COUNT(*) FROM attendances WHERE student_id = ? AND status = 'PRESENT'");
        $stmtAtt->execute([$studentId]);
        $attCountDB = $stmtAtt->fetchColumn();
        if ($attCountDB > 0) $attendedCount = $attCountDB;

        $stats = [
            'attendance_rate' => 80, // %
            'task_progress' => 70,   // %
            'average_score' => 85,   // Nilai
            'total_progress' => 75,  // % Circular Gauge
        ];

        $pageTitle = "Dashboard Siswa - Pembelajaran & Tugas";
        require_once __DIR__ . '/../views/student/dashboard.php';
    }

    public function courses() {
        requireRole('STUDENT');
        $user = currentUser();
        $db = getDB();

        // 1. Profil siswa & rombel
        $stmtProfile = $db->prepare("
            SELECT sp.*, c.name as class_name, c.grade_level,
                   u_wali.name as homeroom_teacher_name,
                   u_wali.phone_number as homeroom_teacher_phone,
                   tp_wali.nip as homeroom_teacher_nip,
                   tp_wali.specialty as homeroom_teacher_specialty
            FROM student_profiles sp
            LEFT JOIN classes c ON sp.class_id = c.id
            LEFT JOIN teacher_profiles tp_wali ON c.homeroom_teacher_id = tp_wali.id
            LEFT JOIN users u_wali ON tp_wali.user_id = u_wali.id
            WHERE sp.user_id = ?
            LIMIT 1
        ");
        $stmtProfile->execute([$user['id']]);
        $studentProfile = $stmtProfile->fetch();

        $classId = $studentProfile['class_id'] ?? 1;

        // 2. Seluruh mata pelajaran kelas ini
        $stmtCourses = $db->prepare("
            SELECT cc.*, c.name as course_name, c.code as course_code, c.description,
                   u.name as teacher_name, u.avatar_url as teacher_avatar, tp.nip as teacher_nip, tp.specialty as teacher_specialty,
                   (SELECT COUNT(*) FROM class_sessions WHERE class_course_id = cc.id) as total_sessions,
                   (SELECT COUNT(*) FROM materials WHERE class_course_id = cc.id) as total_materials,
                   (SELECT COUNT(*) FROM assignments WHERE class_course_id = cc.id) as total_assignments
            FROM class_courses cc
            JOIN courses c ON cc.course_id = c.id
            JOIN teacher_profiles tp ON cc.teacher_id = tp.id
            JOIN users u ON tp.user_id = u.id
            WHERE cc.class_id = ?
            ORDER BY cc.id ASC
        ");
        $stmtCourses->execute([$classId]);
        $enrolledCourses = $stmtCourses->fetchAll();

        foreach ($enrolledCourses as $ec) {
            ensureClassSessions((int)$ec['id']);
        }

        $pageTitle = "Mata Pelajaran Kelas " . ($studentProfile['class_name'] ?? '');
        require_once __DIR__ . '/../views/student/courses.php';
    }

    public function courseDetail() {
        requireRole('STUDENT');
        $user = currentUser();
        $db = getDB();

        $courseId = intval($_GET['id'] ?? 1);

        // Fetch Course & Class Course details
        $stmtCC = $db->prepare("
            SELECT cc.*, c.name as course_name, c.code as course_code, c.description,
                   cl.name as class_name,
                   u.name as teacher_name, u.avatar_url as teacher_avatar, u.phone_number as teacher_phone, tp.nip as teacher_nip, tp.specialty as teacher_specialty
            FROM class_courses cc
            JOIN courses c ON cc.course_id = c.id
            JOIN classes cl ON cc.class_id = cl.id
            JOIN teacher_profiles tp ON cc.teacher_id = tp.id
            JOIN users u ON tp.user_id = u.id
            WHERE cc.id = ?
        ");
        $stmtCC->execute([$courseId]);
        $course = $stmtCC->fetch();

        if (!$course) {
            setFlash('error', 'Mata pelajaran tidak ditemukan.');
            header("Location: index.php?page=student_dashboard");
            exit;
        }

        // Student Profile
        $stmtSp = $db->prepare("SELECT sp.*, cl.name as class_name FROM student_profiles sp LEFT JOIN classes cl ON sp.class_id = cl.id WHERE sp.user_id = ?");
        $stmtSp->execute([$user['id']]);
        $studentProfile = $stmtSp->fetch() ?: ['id' => 1, 'nisn' => '-'];
        $studentId = (int)($studentProfile['id'] ?? 1);

        // Fetch all 16 Sessions (pastikan 16 sesi terinisialisasi)
        ensureClassSessions($courseId);
        $stmtSessions = $db->prepare("
            SELECT cs.*,
                   (
                       SELECT att.status 
                       FROM attendances att 
                       WHERE att.class_course_id = cs.class_course_id 
                         AND (att.session_id = cs.id OR att.session_id = cs.session_number)
                         AND att.student_id = ?
                       ORDER BY (att.session_id = cs.id) DESC, att.id DESC 
                       LIMIT 1
                   ) as attendance_status
            FROM class_sessions cs
            WHERE cs.class_course_id = ?
            ORDER BY cs.session_number ASC
        ");
        $stmtSessions->execute([$studentId, $courseId]);
        $sessions = $stmtSessions->fetchAll();
        foreach ($sessions as &$s) {
            $s['documentation_display_url'] = !empty($s['documentation_url']) ? StorageService::getFileUrl($s['documentation_url']) : null;
        }
        unset($s);

        // Rekapitulasi Presensi 16 Pertemuan untuk Siswa (Read-Only)
        $attSummary = [
            'total'      => count($sessions),
            'present'    => 0,
            'sick'       => 0,
            'permission' => 0,
            'absent'     => 0,
            'unrecorded' => 0,
            'rate'       => 100
        ];

        foreach ($sessions as $s) {
            $st = $s['attendance_status'] ?? null;
            if ($st === 'PRESENT') {
                $attSummary['present']++;
            } elseif ($st === 'SICK') {
                $attSummary['sick']++;
            } elseif ($st === 'PERMISSION') {
                $attSummary['permission']++;
            } elseif ($st === 'ABSENT') {
                $attSummary['absent']++;
            } else {
                $attSummary['unrecorded']++;
            }
        }

        $recordedCount = $attSummary['present'] + $attSummary['sick'] + $attSummary['permission'] + $attSummary['absent'];
        if ($recordedCount > 0) {
            $attSummary['rate'] = round(($attSummary['present'] / $recordedCount) * 100);
        } else {
            $attSummary['rate'] = 100;
        }

        // Fetch Materials for this course
        $stmtMats = $db->prepare("SELECT * FROM materials WHERE class_course_id = ?");
        $stmtMats->execute([$courseId]);
        $materials = $stmtMats->fetchAll();
        $materialsBySession = [];
        foreach ($materials as $m) {
            $materialsBySession[$m['session_id']][] = $m;
        }

        // Fetch Assignments for this course
        $stmtAsg = $db->prepare("
            SELECT a.*, s.status as sub_status, s.score as sub_score, s.feedback as sub_feedback, s.file_url as sub_file
            FROM assignments a
            LEFT JOIN submissions s ON s.assignment_id = a.id AND s.student_id = ?
            WHERE a.class_course_id = ?
        ");
        $stmtAsg->execute([$studentId, $courseId]);
        $assignments = $stmtAsg->fetchAll();
        $assignmentsBySession = [];
        foreach ($assignments as $a) {
            $assignmentsBySession[$a['session_id']][] = $a;
        }

        $pageTitle = "Detail Kelas & 16 Pertemuan: {$course['course_name']}";
        require_once __DIR__ . '/../views/student/course_detail.php';
    }

    public function submitTask() {
        requireRole('STUDENT');
        $user = currentUser();
        $db = getDB();

        $assignmentId = intval($_POST['assignment_id'] ?? 0);
        $notes = trim($_POST['notes'] ?? '');
        $fileLink = trim($_POST['file_url'] ?? '');
        $redirectUrl = $_POST['redirect_url'] ?? 'index.php?page=student_dashboard';

        // Fetch assignment detail & requirement
        $stmtAsg = $db->prepare("SELECT id, title, requires_file FROM assignments WHERE id = ?");
        $stmtAsg->execute([$assignmentId]);
        $assignment = $stmtAsg->fetch();

        if (!$assignment) {
            setFlash('error', 'Penugasan tidak ditemukan.');
            header("Location: {$redirectUrl}");
            exit;
        }

        $requiresFile = !empty($assignment['requires_file']);

        // Fetch student profile ID
        $stmtSp = $db->prepare("SELECT id FROM student_profiles WHERE user_id = ?");
        $stmtSp->execute([$user['id']]);
        $studentId = $stmtSp->fetchColumn() ?: 1;

        $hasUploadedFile = false;
        // Check if file uploaded via StorageService (Handles sensible limit, auto-compress WebP, and R2 Cloud)
        if (isset($_FILES['task_file']) && $_FILES['task_file']['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploadResult = StorageService::processUpload($_FILES['task_file'], 'submissions', 'STUDENT');
            if (!$uploadResult['success']) {
                setFlash('error', $uploadResult['error']);
                header("Location: {$redirectUrl}");
                exit;
            }
            $fileLink = $uploadResult['url'];
            $hasUploadedFile = true;
        }

        // Cek submission sebelumnya
        $stmtCheck = $db->prepare("SELECT id, file_url FROM submissions WHERE assignment_id = ? AND student_id = ?");
        $stmtCheck->execute([$assignmentId, $studentId]);
        $existing = $stmtCheck->fetch();

        // Validasi: Jika guru mewajibkan file, dan siswa belum melampirkan berkas
        if ($requiresFile && !$hasUploadedFile) {
            // Jika sebelumnya sudah pernah upload berkas, pertahankan
            if ($existing && !empty($existing['file_url'])) {
                $fileLink = $existing['file_url'];
            } else {
                setFlash('error', "Gagal mengumpulkan: Guru mewajibkan lampiran berkas dokumen tugas untuk '" . htmlspecialchars($assignment['title']) . "'. Silakan pilih berkas file Anda (PDF/ZIP/DOCX) sebelum mengumpulkan!");
                header("Location: {$redirectUrl}");
                exit;
            }
        }

        // Jika tidak mewajibkan file dan tidak upload file
        if (!$requiresFile && !$hasUploadedFile && empty($fileLink)) {
            $fileLink = null;
        }

        // Validasi minimum: siswa harus menyertakan file, link, atau catatan
        if (empty($fileLink) && empty($notes)) {
            setFlash('error', 'Harap lampirkan berkas atau isi catatan pengerjaan tugas Anda sebelum mengumpulkan.');
            header("Location: {$redirectUrl}");
            exit;
        }

        if ($existing) {
            $stmtUp = $db->prepare("
                UPDATE submissions 
                SET file_url = ?, notes = ?, status = 'SUBMITTED', submitted_at = NOW()
                WHERE id = ?
            ");
            $stmtUp->execute([$fileLink, $notes, $existing['id']]);
        } else {
            $stmtIn = $db->prepare("
                INSERT INTO submissions (assignment_id, student_id, file_url, notes, status, submitted_at)
                VALUES (?, ?, ?, ?, 'SUBMITTED', NOW())
            ");
            $stmtIn->execute([$assignmentId, $studentId, $fileLink, $notes]);
        }

        setFlash('success', "Tugas '" . htmlspecialchars($assignment['title']) . "' berhasil dikumpulkan dan menunggu penilaian guru.");
        header("Location: {$redirectUrl}");
        exit;
    }

    public function updateTracerStudy() {
        requireRole('STUDENT');
        $user = currentUser();
        $db = getDB();

        $tracerStatus = trim($_POST['tracer_status'] ?? 'KULIAH');
        $tracerDetail = trim($_POST['tracer_detail'] ?? '');
        $phone = trim($_POST['phone_number'] ?? '');

        if (!empty($phone)) {
            $db->prepare("UPDATE users SET phone_number = ? WHERE id = ?")->execute([$phone, $user['id']]);
        }

        $stmt = $db->prepare("UPDATE student_profiles SET tracer_status = ?, tracer_detail = ? WHERE user_id = ?");
        $stmt->execute([$tracerStatus, $tracerDetail, $user['id']]);

        setFlash('success', 'Data Pelacakan Alumni (Tracer Study) berhasil diperbarui! Terima kasih telah berkontribusi bagi akreditasi sekolah.');
        header("Location: index.php?page=student_dashboard");
        exit;
    }
}
