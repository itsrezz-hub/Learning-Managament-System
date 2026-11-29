<?php
// public/index.php
// Front Controller & Unified Router

define('APP_INIT', true);

$appPath = is_dir(__DIR__ . '/../app') ? __DIR__ . '/../app' : (is_dir(__DIR__ . '/app') ? __DIR__ . '/app' : __DIR__);

// Auto-detect fresh installation for new users
if (!file_exists($appPath . '/config/installed.lock') && file_exists(__DIR__ . '/install.php')) {
    $reqUri = $_SERVER['REQUEST_URI'] ?? '';
    if (!str_contains($reqUri, 'install.php') && !str_contains($reqUri, 'assets/')) {
        header('Location: install.php');
        exit;
    }
}

require_once $appPath . '/config/database.php';
require_once $appPath . '/config/auth.php';
require_once $appPath . '/config/school.php';

// Localhost documentation & screenshot capture helper
if (in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1', 'localhost']) && !empty($_GET['dev_preview_role'])) {
    $devRole = strtoupper(trim($_GET['dev_preview_role']));
    $db = getDB();
    $roleIdentifier = match ($devRole) {
        'ADMIN', 'SUPER_ADMIN' => 'admin@smkn1takalar.sch.id',
        'TEACHER' => 'guru@smkn1takalar.sch.id',
        'STUDENT' => '0081234567',
        'PARENT' => 'parent_test',
        default => null
    };
    $u = null;
    if ($roleIdentifier) {
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$roleIdentifier]);
        $u = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    if (!$u) {
        $stmt = $db->prepare("SELECT * FROM users WHERE role = ? AND is_active = 1 LIMIT 1");
        $stmt->execute([$devRole === 'ADMIN' ? 'SUPER_ADMIN' : $devRole]);
        $u = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    if ($u) {
        loginUser($u);
    }
}

// Controllers
require_once $appPath . '/controllers/AuthController.php';
require_once $appPath . '/controllers/StudentController.php';
require_once $appPath . '/controllers/TeacherController.php';
require_once $appPath . '/controllers/AdminController.php';
require_once $appPath . '/controllers/ParentController.php';
require_once $appPath . '/controllers/PrintController.php';
require_once $appPath . '/controllers/HomeController.php';

$action = $_GET['action'] ?? '';
$page = $_GET['page'] ?? '';

if ($page === 'logout') {
    $action = 'logout';
}

// Universal File Viewer & Fallback Streamer (untuk foto dokumentasi, cover, dan lampiran)
if ($action === 'view_file' || $action === 'view_doc') {
    $file = trim($_GET['file'] ?? '');
    $file = str_replace(['..', "\0", "\r", "\n"], '', $file);
    $file = ltrim($file, '/\\');

    if (!empty($file)) {
        $searchDirs = [
            __DIR__,
            dirname(__DIR__),
            __DIR__ . '/public',
            dirname(__DIR__) . '/public',
        ];

        $found = null;
        foreach ($searchDirs as $dir) {
            $test = rtrim(str_replace('\\', '/', $dir), '/') . '/' . $file;
            if (file_exists($test) && is_file($test)) {
                $found = $test;
                break;
            }
        }

        if ($found) {
            $ext = strtolower(pathinfo($found, PATHINFO_EXTENSION));
            $mimes = [
                'webp' => 'image/webp',
                'jpg'  => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'png'  => 'image/png',
                'gif'  => 'image/gif',
                'svg'  => 'image/svg+xml',
                'pdf'  => 'application/pdf',
                'zip'  => 'application/zip',
            ];
            $mime = $mimes[$ext] ?? (function_exists('mime_content_type') ? mime_content_type($found) : 'application/octet-stream');
            
            header("Content-Type: $mime");
            header("Content-Length: " . filesize($found));
            header("Cache-Control: public, max-age=86400");
            header("X-Content-Type-Options: nosniff");
            readfile($found);
            exit;
        }
    }
    http_response_code(404);
    die("File tidak ditemukan.");
}

// Pemetaan URL Bersih (Clean URLs) seperti /admin, /login, /teacher, /student
if (empty($page) && empty($action)) {
    $requestPath = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    $cleanPath = preg_replace('/^index\.php\/?/', '', $requestPath);
    if ($cleanPath === 'admin' || $cleanPath === 'admin_dashboard') {
        $page = 'admin_dashboard';
    } elseif ($cleanPath === 'login') {
        $page = 'login';
    } elseif ($cleanPath === 'logout') {
        $action = 'logout';
    } elseif ($cleanPath === 'teacher' || $cleanPath === 'teacher_dashboard') {
        $page = 'teacher_dashboard';
    } elseif ($cleanPath === 'student' || $cleanPath === 'student_dashboard') {
        $page = 'student_dashboard';
    } elseif ($cleanPath === 'courses' || $cleanPath === 'student_courses') {
        $page = 'student_courses';
    } elseif ($cleanPath === 'parent' || $cleanPath === 'parent_dashboard') {
        $page = 'parent_dashboard';
    }
}

// 1. Action Routing (POST / State Changes)
if (!empty($action)) {
    switch ($action) {
        case 'check_session_health':
            header('Content-Type: application/json');
            $uid = (int)($_SESSION['user']['id'] ?? 0);
            $localToken = $_SESSION['session_token'] ?? '';
            
            if ($uid <= 0 || empty($localToken)) {
                echo json_encode(['status' => 'unauthenticated', 'message' => 'Belum login.']);
                exit;
            }

            // 1. Cek batas inaktif sesi (15 Menit)
            if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_IDLE_TIMEOUT)) {
                logoutUser();
                echo json_encode([
                    'status' => 'timeout',
                    'title' => 'Sesi Kedaluwarsa',
                    'message' => 'Sesi Anda telah berakhir secara otomatis karena tidak ada aktivitas selama 15 menit.'
                ]);
                exit;
            }

            // 2. Cek apakah ada perangkat kedua yang login (Single Session Concurrency)
            try {
                $db = getDB();
                $stmt = $db->prepare("SELECT current_session_token, is_active FROM users WHERE id = ? LIMIT 1");
                $stmt->execute([$uid]);
                $dbUser = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$dbUser || (int)$dbUser['is_active'] !== 1) {
                    logoutUser();
                    echo json_encode([
                        'status' => 'disabled',
                        'title' => 'Akun Dinonaktifkan',
                        'message' => 'Status akun Anda tidak valid atau dinonaktifkan.'
                    ]);
                    exit;
                }

                $dbToken = $dbUser['current_session_token'] ?? '';
                if (!empty($dbToken) && !hash_equals($dbToken, $localToken)) {
                    // Sesi telah diambil alih oleh perangkat kedua!
                    logoutUser();
                    echo json_encode([
                        'status' => 'kicked',
                        'title' => 'Sesi Berakhir di Perangkat Ini',
                        'message' => 'Akun Anda baru saja masuk dari perangkat atau peramban lain. Sesi di perangkat ini telah diakhiri otomatis demi keamanan.'
                    ]);
                    exit;
                }

                // Sesi valid: perbarui aktivitas
                $_SESSION['last_activity'] = time();
                echo json_encode(['status' => 'active', 'remaining' => SESSION_IDLE_TIMEOUT]);
                exit;
            } catch (Exception $e) {
                echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
                exit;
            }
            break;
        case 'login':
            (new AuthController())->handleLogin();
            break;
        case 'logout':
            (new AuthController())->handleLogout();
            break;
        case 'switch_role':
            (new AuthController())->handleSwitchRole($_GET['role'] ?? 'STUDENT');
            break;
        case 'submit_task':
            (new StudentController())->submitTask();
            break;
        case 'grade_submission':
            (new TeacherController())->gradeSubmission();
            break;
        case 'quick_grade':
            (new TeacherController())->quickGrade();
            break;
        case 'teacher_attendance_self':
            (new TeacherController())->handleAttendanceSelf();
            break;
        case 'teacher_attendance_class':
            (new TeacherController())->handleAttendanceClass();
            break;
        case 'teacher_contract':
            (new TeacherController())->handleContract();
            break;
        case 'update_student_grades':
            (new TeacherController())->updateStudentGrades();
            break;
        case 'create_assignment':
            (new TeacherController())->createAssignment();
            break;
        case 'upload_material':
            (new TeacherController())->uploadMaterial();
            break;
        case 'delete_material':
            (new TeacherController())->deleteMaterial();
            break;
        case 'update_session_journal':
            (new TeacherController())->updateSessionJournal();
            break;
        case 'delete_session_doc':
            (new TeacherController())->deleteSessionDoc();
            break;
        case 'save_post':
            (new AdminController())->handleSavePost();
            break;
        case 'save_principal_message':
            (new AdminController())->handleSavePrincipalMessage();
            break;
        case 'delete_post':
            (new AdminController())->handleDeletePost();
            break;
        case 'quick_generate_calendar':
            (new AdminController())->handleQuickGenerateCalendar();
            break;
        case 'import_calendar_document':
            (new AdminController())->handleImportCalendarDocument();
            break;
        case 'save_calendar_event':
            (new AdminController())->handleSaveCalendarEvent();
            break;
        case 'delete_calendar_event':
            (new AdminController())->handleDeleteCalendarEvent();
            break;
        case 'clear_calendar':
            (new AdminController())->handleClearCalendar();
            break;
        case 'upload_calendar_pdf':
            (new AdminController())->handleUploadCalendarPdf();
            break;
        case 'download_calendar_template':
            (new AdminController())->downloadCalendarTemplate();
            break;
        case 'create_user':
            (new AdminController())->handleCreateUser();
            break;
        case 'edit_user':
            (new AdminController())->handleEditUser();
            break;
        case 'toggle_user_status':
            (new AdminController())->handleToggleUserStatus();
            break;
        case 'create_course':
            (new AdminController())->handleCreateCourse();
            break;
        case 'edit_course':
            (new AdminController())->handleEditCourse();
            break;
        case 'delete_course':
            (new AdminController())->handleDeleteCourse();
            break;
        case 'start_academic_session':
            (new AdminController())->handleStartAcademicSession();
            break;
        case 'close_academic_session':
            (new AdminController())->handleCloseAcademicSession();
            break;
        case 'create_class':
            (new AdminController())->handleCreateClass();
            break;
        case 'edit_class':
            (new AdminController())->handleEditClass();
            break;
        case 'delete_class':
            (new AdminController())->handleDeleteClass();
            break;
        case 'assign_class_students':
            (new AdminController())->handleAssignClassStudents();
            break;
        case 'remove_class_student':
            (new AdminController())->handleRemoveClassStudent();
            break;
        case 'assign_class_course':
            (new AdminController())->handleAssignClassCourse();
            break;
        case 'update_tracer_study':
            (new StudentController())->updateTracerStudy();
            break;
        case 'graduate_final_students':
            (new AdminController())->handleGraduateFinalStudents();
            break;
        case 'promote_lower_students':
            (new AdminController())->handlePromoteLowerStudents();
            break;
        case 'admin_promotion':
            (new AdminController())->handlePromotion();
            break;
        case 'import_students':
            (new AdminController())->handleImportStudents();
            break;
        case 'import_teachers':
            (new AdminController())->handleImportTeachers();
            break;
        case 'download_student_template':
            (new AdminController())->downloadStudentTemplate();
            break;
        case 'download_teacher_template':
            (new AdminController())->downloadTeacherTemplate();
            break;
        case 'save_report_note':
            (new TeacherController())->saveReportNote();
            break;
        default:
            header("Location: index.php");
            exit;
    }
    exit;
}

// 2. Page Routing (Views)
switch ($page) {
    case 'login':
        (new AuthController())->showLogin();
        break;

    // Siswa
    case 'student':
    case 'student_dashboard':
        (new StudentController())->index();
        break;
    case 'student_courses':
        (new StudentController())->courses();
        break;
    case 'course_detail':
    case 'student_course_detail':
        (new StudentController())->courseDetail();
        break;

    // Guru
    case 'teacher':
    case 'teacher_dashboard':
        (new TeacherController())->index();
        break;
    case 'teacher_submissions':
        (new TeacherController())->submissionsList();
        break;
    case 'teacher_sessions':
        (new TeacherController())->manageSessions();
        break;
    case 'teacher_attendance_self':
        (new TeacherController())->attendanceSelf();
        break;
    case 'teacher_attendance_class':
        (new TeacherController())->attendanceClass();
        break;
    case 'teacher_contract':
        (new TeacherController())->contract();
        break;
    case 'teacher_gradebook':
        (new TeacherController())->gradebook();
        break;
    case 'teacher_homeroom_reports':
        (new TeacherController())->homeroomReports();
        break;

    // Admin & TU
    case 'admin':
    case 'admin_dashboard':
        (new AdminController())->index();
        break;
    case 'admin_sessions':
        (new AdminController())->academicSessions();
        break;
    case 'admin_classes':
        (new AdminController())->classes();
        break;
    case 'admin_class_detail':
        (new AdminController())->classDetail();
        break;
    case 'admin_courses':
        (new AdminController())->courses();
        break;
    case 'admin_cms':
        (new AdminController())->cms();
        break;
    case 'admin_users':
        (new AdminController())->users();
        break;
    case 'admin_promotion':
        (new AdminController())->promotion();
        break;
    case 'admin_teacher_attendance':
        (new AdminController())->teacherAttendanceMonitor();
        break;

    // Wali Murid
    case 'parent':
    case 'parent_dashboard':
        (new ParentController())->index();
        break;

    // Cetak Dokumen Resmi
    case 'print_report':
        (new PrintController())->printReport();
        break;
    case 'print_attendance':
        (new PrintController())->printAttendance();
        break;
    case 'print_skl':
        (new PrintController())->printSKL();
        break;
    case 'print_transcript':
        (new PrintController())->printTranscript();
        break;

    // Halaman Landing Page Publik (Default Web App)
    case '':
    case 'home':
    case 'landing':
        (new HomeController())->index();
        break;

    // Default Entry (Jika route tidak ditemukan, tampilkan landing page)
    default:
        (new HomeController())->index();
        break;
}
