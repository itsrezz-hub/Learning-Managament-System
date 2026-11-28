-- ========================================================
-- SISTEM LMS & CMS SEKOLAH TERPADU
-- Relational Database Schema (MySQL / MariaDB & SQLite Compatible)
-- ========================================================

CREATE DATABASE IF NOT EXISTS `db_lms_sekolah` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_lms_sekolah`;

-- 1. Tabel Users (Multi-Role Gateway)
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `email` VARCHAR(191) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `name` VARCHAR(191) NOT NULL,
  `role` ENUM('STUDENT', 'TEACHER', 'ADMIN', 'PARENT') NOT NULL DEFAULT 'STUDENT',
  `avatar_url` VARCHAR(255) NULL,
  `phone_number` VARCHAR(50) NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `status_notes` VARCHAR(255) NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Tabel Tahun Ajaran
CREATE TABLE IF NOT EXISTS `academic_years` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(50) NOT NULL, -- Contoh: "2026/2027"
  `semester` ENUM('GANJIL', 'GENAP') NOT NULL DEFAULT 'GANJIL',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Tabel Profil Guru
CREATE TABLE IF NOT EXISTS `teacher_profiles` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL UNIQUE,
  `nip` VARCHAR(50) NULL UNIQUE,
  `specialty` VARCHAR(191) NULL, -- Contoh: "Pemrograman Web & Kecerdasan Buatan"
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Tabel Kelas (Rombel)
CREATE TABLE IF NOT EXISTS `classes` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL, -- Contoh: "XII Rekayasa Perangkat Lunak 1"
  `grade_level` INT NOT NULL, -- 10, 11, 12
  `academic_year_id` INT NOT NULL,
  `homeroom_teacher_id` INT NULL,
  FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`homeroom_teacher_id`) REFERENCES `teacher_profiles`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Tabel Profil Wali Murid
CREATE TABLE IF NOT EXISTS `parent_profiles` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL UNIQUE,
  `occupation` VARCHAR(100) NULL,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Tabel Profil Siswa
CREATE TABLE IF NOT EXISTS `student_profiles` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL UNIQUE,
  `nisn` VARCHAR(50) NOT NULL UNIQUE,
  `class_id` INT NULL,
  `parent_id` INT NULL,
  `status` ENUM('AKTIF', 'MUTASI_KELUAR', 'LULUS', 'TINGGAL_KELAS') NOT NULL DEFAULT 'AKTIF',
  `alumni_year` VARCHAR(20) NULL,
  `certificate_no` VARCHAR(100) NULL,
  `tracer_status` VARCHAR(50) NULL,
  `tracer_detail` VARCHAR(255) NULL,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`class_id`) REFERENCES `classes`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`parent_id`) REFERENCES `parent_profiles`(`id`) ON DELETE SET NULL,
  INDEX `idx_nisn` (`nisn`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 7. Tabel Mata Pelajaran (Courses)
CREATE TABLE IF NOT EXISTS `courses` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(50) NOT NULL UNIQUE,
  `name` VARCHAR(191) NOT NULL,
  `description` TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 8. Tabel Penugasan Guru ke Kelas & Mapel (Many-to-Many Multi-Mapel)
CREATE TABLE IF NOT EXISTS `class_courses` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `class_id` INT NOT NULL,
  `course_id` INT NOT NULL,
  `teacher_id` INT NOT NULL,
  `schedule_day` VARCHAR(20) NULL, -- "Senin", "Selasa"
  `start_time` VARCHAR(10) NULL,   -- "12:00"
  `end_time` VARCHAR(10) NULL,     -- "14:30"
  `room` VARCHAR(100) NULL,        -- "Lab Komputer 3"
  `zoom_link` VARCHAR(255) NULL,   -- Tautan Virtual Meeting
  -- Konfigurasi Kontrak Pembelajaran Mandiri Guru (Total = 100%)
  `weight_tasks` INT NOT NULL DEFAULT 30,
  `weight_quiz` INT NOT NULL DEFAULT 20,
  `weight_mid_exam` INT NOT NULL DEFAULT 25,
  `weight_final_exam` INT NOT NULL DEFAULT 25,
  FOREIGN KEY (`class_id`) REFERENCES `classes`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`teacher_id`) REFERENCES `teacher_profiles`(`id`) ON DELETE CASCADE,
  UNIQUE KEY `unique_class_course` (`class_id`, `course_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 9. Tabel Sesi Pertemuan Kelas (16 - 19 Sesi per Semester)
CREATE TABLE IF NOT EXISTS `class_sessions` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `class_course_id` INT NOT NULL,
  `session_number` INT NOT NULL, -- 1 s.d. 19
  `title` VARCHAR(191) NOT NULL, -- "Pertemuan 1: Pengenalan HTML & CSS"
  `topic_description` TEXT NULL,
  `teaching_journal` TEXT NULL,  -- Jurnal Mengajar Guru
  `date` DATE NOT NULL,
  `zoom_link` VARCHAR(255) NULL,
  `is_completed` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`class_course_id`) REFERENCES `class_courses`(`id`) ON DELETE CASCADE,
  UNIQUE KEY `unique_session` (`class_course_id`, `session_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 10. Tabel Materi & Modul Unduhan
CREATE TABLE IF NOT EXISTS `materials` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `class_course_id` INT NOT NULL,
  `session_id` INT NULL,
  `title` VARCHAR(191) NOT NULL,
  `description` TEXT NULL,
  `file_url` VARCHAR(255) NOT NULL,
  `file_size` VARCHAR(50) NOT NULL, -- "4.5 MB"
  `file_type` VARCHAR(20) NOT NULL, -- "PDF", "XLS", "DOCX"
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`class_course_id`) REFERENCES `class_courses`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`session_id`) REFERENCES `class_sessions`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 11. Tabel Tugas (Assignments)
CREATE TABLE IF NOT EXISTS `assignments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `class_course_id` INT NOT NULL,
  `session_id` INT NULL,
  `title` VARCHAR(191) NOT NULL,
  `description` TEXT NOT NULL,
  `category` ENUM('TASK', 'QUIZ', 'MID_EXAM', 'FINAL_EXAM') NOT NULL DEFAULT 'TASK',
  `due_date` DATETIME NOT NULL,
  `max_score` INT NOT NULL DEFAULT 100,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`class_course_id`) REFERENCES `class_courses`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`session_id`) REFERENCES `class_sessions`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 12. Tabel Pengumpulan Tugas (Submissions & Gradebook)
CREATE TABLE IF NOT EXISTS `submissions` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `assignment_id` INT NOT NULL,
  `student_id` INT NOT NULL,
  `file_url` VARCHAR(255) NOT NULL,
  `notes` TEXT NULL,
  `score` INT NULL,
  `feedback` TEXT NULL,
  `graded_at` DATETIME NULL,
  `status` ENUM('SUBMITTED', 'GRADED', 'OVERDUE') NOT NULL DEFAULT 'SUBMITTED',
  `submitted_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`assignment_id`) REFERENCES `assignments`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`student_id`) REFERENCES `student_profiles`(`id`) ON DELETE CASCADE,
  UNIQUE KEY `unique_student_assignment` (`assignment_id`, `student_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 13. Tabel Presensi Siswa (Eksklusif Diisi Guru)
CREATE TABLE IF NOT EXISTS `attendances` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `class_course_id` INT NOT NULL,
  `session_id` INT NULL,
  `student_id` INT NOT NULL,
  `date` DATE NOT NULL,
  `status` ENUM('PRESENT', 'SICK', 'PERMISSION', 'ABSENT') NOT NULL DEFAULT 'PRESENT',
  FOREIGN KEY (`class_course_id`) REFERENCES `class_courses`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`session_id`) REFERENCES `class_sessions`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`student_id`) REFERENCES `student_profiles`(`id`) ON DELETE CASCADE,
  INDEX `idx_att_date` (`class_course_id`, `date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 14. Tabel Presensi Mandiri Dewan Guru & Supervisi Pimpinan
CREATE TABLE IF NOT EXISTS `teacher_attendances` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `teacher_id` INT NOT NULL,
  `date` DATE NOT NULL,
  `check_in_time` TIME NULL,
  `check_out_time` TIME NULL,
  `status` ENUM('HADIR', 'SAKIT', 'IZIN', 'DINAS_LUAR') NOT NULL DEFAULT 'HADIR',
  `notes` TEXT NULL,
  FOREIGN KEY (`teacher_id`) REFERENCES `teacher_profiles`(`id`) ON DELETE CASCADE,
  UNIQUE KEY `unique_teacher_date` (`teacher_id`, `date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 15. Tabel CMS Berita & Pengumuman Sekolah
CREATE TABLE IF NOT EXISTS `cms_posts` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `content` TEXT NOT NULL,
  `excerpt` TEXT NULL,
  `category` ENUM('NEWS', 'ANNOUNCEMENT', 'AGENDA', 'CURRICULUM') NOT NULL DEFAULT 'NEWS',
  `status` ENUM('DRAFT', 'PUBLISHED') NOT NULL DEFAULT 'DRAFT',
  `cover_image` VARCHAR(255) NULL,
  `views_count` INT NOT NULL DEFAULT 0,
  `author_id` INT NOT NULL,
  `published_at` DATETIME NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`author_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 16. Tabel Repositori Dokumen Unduhan Publik
CREATE TABLE IF NOT EXISTS `public_downloads` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(191) NOT NULL,
  `file_url` VARCHAR(255) NOT NULL,
  `file_size` VARCHAR(50) NOT NULL,
  `download_count` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 17. Tabel Notifikasi
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `title` VARCHAR(191) NOT NULL,
  `message` TEXT NOT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `link_url` VARCHAR(255) NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  INDEX `idx_user_read` (`user_id`, `is_read`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 18. Tabel Administrasi Biaya & SPP
CREATE TABLE IF NOT EXISTS `invoices` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `student_id` INT NOT NULL,
  `title` VARCHAR(191) NOT NULL,
  `amount` INT NOT NULL,
  `due_date` DATE NOT NULL,
  `status` ENUM('UNPAID', 'PAID', 'CANCELLED') NOT NULL DEFAULT 'UNPAID',
  `paid_at` DATETIME NULL,
  `receipt_number` VARCHAR(100) NULL UNIQUE,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`student_id`) REFERENCES `student_profiles`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 19. Tabel Catatan Rapor & Karakter Siswa (Wali Kelas)
CREATE TABLE IF NOT EXISTS `student_report_notes` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `student_id` INT NOT NULL,
  `academic_year_id` INT NOT NULL,
  `spiritual_social_notes` TEXT NULL,
  `academic_notes` TEXT NULL,
  `extracurricular_notes` VARCHAR(255) NULL,
  `promotion_status` ENUM('NAIK_KELAS', 'TINGGAL_KELAS', 'LULUS', 'PROSES') NOT NULL DEFAULT 'NAIK_KELAS',
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `unique_student_year` (`student_id`, `academic_year_id`),
  FOREIGN KEY (`student_id`) REFERENCES `student_profiles`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
