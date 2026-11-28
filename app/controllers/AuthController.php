<?php
// app/controllers/AuthController.php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

class AuthController {
    public function showLogin() {
        if (isLoggedIn()) {
            redirectToDashboard(currentUser()['role']);
        }
        $pageTitle = "Masuk ke Sistem - Multi-Role";
        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function handleLogin() {
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($email) || empty($password)) {
            setFlash('error', 'Silakan masukkan email dan password.');
            header("Location: index.php?page=login");
            exit;
        }

        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            if (!$user['is_active']) {
                $reason = !empty($user['status_notes']) ? " (Alasan/Keterangan: " . htmlspecialchars($user['status_notes']) . ")" : "";
                setFlash('error', "Akun Anda berstatus NONAKTIF{$reason}. Anda tidak dapat lagi mengakses sistem ini. Silakan hubungi bagian Tata Usaha (TU) sekolah.");
                header("Location: index.php?page=login");
                exit;
            }

            loginUser($user);
            setFlash('success', "Selamat datang kembali, {$user['name']}!");
            redirectToDashboard($user['role']);
        } else {
            setFlash('error', 'Email atau kata sandi salah. Silakan periksa kembali kredensial resmi Anda.');
            header("Location: index.php?page=login");
            exit;
        }
    }

    public function handleSwitchRole(string $role) {
        setFlash('error', 'Fitur peralihan role cepat telah dinonaktifkan demi keamanan. Silakan login secara resmi sesuai wewenang akun Anda.');
        header("Location: index.php?page=login");
        exit;
    }

    public function handleLogout() {
        logoutUser();
        setFlash('info', 'Anda telah berhasil keluar dari sistem LMS & CMS SMKN 1 Takalar.');
        header("Location: index.php?page=login");
        exit;
    }
}
