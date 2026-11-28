<?php
// app/views/auth/login.php
if (!defined('APP_INIT')) die('Direct access not permitted');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Portal LMS & CMS - SMK Negeri 1 Takalar</title>
    <link rel="icon" type="image/png" href="assets/img/logo_smkn1takalar.png">
    <!-- Smooth Page Transition Styles & Script -->
    <link rel="stylesheet" href="assets/css/page_transition.css">
    <script src="assets/js/page_transition.js" defer></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0f7ff',
                            100: '#e0effe',
                            600: '#005bb5', // Takalar Ocean Cobalt
                            700: '#004791',
                            800: '#072847', // Deep Nautical Navy
                            900: '#04172c',
                            950: '#020d1a',
                        },
                        takalarGold: {
                            400: '#fbbf24',
                            500: '#f59e0b', // Maritime Brass Gold
                            600: '#d97706',
                        }
                    },
                    fontFamily: {
                        sans: ['-apple-system', 'BlinkMacSystemFont', '"SF Pro Display"', '"SF Pro Text"', '"Plus Jakarta Sans"', 'Inter', 'system-ui', 'sans-serif'],
                        mono: ['"SF Mono"', '"JetBrains Mono"', 'monospace'],
                    },
                    boxShadow: {
                        'crisp': '0 1px 3px 0 rgba(0, 0, 0, 0.05), 0 1px 2px -1px rgba(0, 0, 0, 0.05)',
                        'ambient': '0 16px 36px -8px rgba(7, 40, 71, 0.12), 0 4px 12px -2px rgba(7, 40, 71, 0.04)',
                        'glass': '0 24px 48px -12px rgba(0, 0, 0, 0.45), inset 0 1px 1px 0 rgba(255, 255, 255, 0.3)',
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "SF Pro Text", "Plus Jakarta Sans", "Inter", sans-serif;
            letter-spacing: -0.012em;
        }
        .btn-press {
            transition: transform 0.12s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.15s ease, background-color 0.15s ease;
        }
        .btn-press:active {
            transform: scale(0.97) translateY(1px);
        }
        @keyframes springPop {
            0% { opacity: 0; transform: scale(0.95) translateY(6px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }
        .animate-spring-pop {
            animation: springPop 0.25s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
</head>
<body class="bg-[#030914] min-h-screen flex items-center justify-center p-4 selection:bg-brand-600 selection:text-white relative overflow-hidden">

    <!-- Fluid Aurora Orbs in Background -->
    <div class="w-[450px] h-[450px] bg-cyan-500/20 blur-[130px] rounded-full absolute -top-20 -left-20 pointer-events-none"></div>
    <div class="w-[450px] h-[450px] bg-indigo-600/25 blur-[140px] rounded-full absolute -bottom-20 -right-20 pointer-events-none"></div>
    <div class="absolute inset-0 bg-[radial-gradient(#ffffff0a_1px,transparent_1px)] [background-size:24px_24px] pointer-events-none"></div>

    <!-- Flash Toast -->
    <?php $flash = getFlash(); if ($flash): ?>
    <div id="flash-toast" class="fixed top-5 right-5 z-50 flex items-center gap-3 px-4 py-3 rounded-2xl shadow-ambient backdrop-blur-xl border border-white/20 animate-spring-pop <?= $flash['type'] === 'success' ? 'bg-emerald-600/95 text-white' : 'bg-rose-600/95 text-white' ?>">
        <i data-lucide="<?= $flash['type'] === 'success' ? 'check-circle-2' : 'alert-triangle' ?>" class="w-5 h-5 shrink-0"></i>
        <span class="text-xs font-semibold"><?= htmlspecialchars($flash['message']) ?></span>
    </div>
    <script>
        setTimeout(() => {
            const el = document.getElementById('flash-toast');
            if (el) el.style.opacity = '0';
            setTimeout(() => el?.remove(), 300);
        }, 4000);
    </script>
    <?php endif; ?>

    <div class="max-w-4xl w-full liquid-glass-dark rounded-3xl shadow-[0_30px_90px_-20px_rgba(0,0,0,0.85)] border border-white/15 overflow-hidden grid grid-cols-1 md:grid-cols-12 relative z-10 backdrop-blur-3xl text-white">
        
        <!-- Left Side: Visual & Policy Info (5 cols) -->
        <div class="md:col-span-5 bg-gradient-to-br from-brand-950/90 via-slate-950/85 to-indigo-950/90 p-8 text-white flex flex-col justify-between relative overflow-hidden border-b md:border-b-0 md:border-r border-white/10 backdrop-blur-2xl">
            <div class="absolute inset-0 bg-[radial-gradient(#ffffff0a_1px,transparent_1px)] [background-size:20px_20px] pointer-events-none"></div>

            <div class="relative z-10">
                <div class="flex items-center gap-3.5 mb-6">
                    <div class="w-12 h-12 rounded-2xl bg-white/10 p-1.5 shadow-crisp shrink-0 flex items-center justify-center border border-white/20 backdrop-blur-md">
                        <img src="assets/img/logo_smkn1takalar.png" alt="Logo SMKN 1 Takalar" class="w-9 h-9 object-contain">
                    </div>
                    <div>
                        <h1 class="font-black text-sm tracking-tight leading-tight uppercase text-white">SMK NEGERI 1 TAKALAR</h1>
                        <p class="text-[11px] text-takalarGold-400 font-mono font-bold">NPSN: 40301565 &bull; Akreditasi A</p>
                    </div>
                </div>

                <div class="inline-block px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[10px] font-mono font-bold text-takalarGold-400 uppercase tracking-widest mb-2 backdrop-blur-md">
                    Kurikulum Merdeka SMK
                </div>
                <h2 class="text-lg font-black tracking-tight leading-snug mb-2 text-white">Sistem Pembelajaran & Manajemen Terpadu</h2>
                <p class="text-xs text-slate-300 leading-relaxed mb-4">
                    Melayani 12 Program Keahlian: TJKT, TKJ, DPIB, Nautika Kapal Penangkap Ikan, Agribisnis Perikanan, Keperawatan, Kesehatan, Perhotelan, Otomotif, dan Sepeda Motor.
                </p>
            </div>

            <!-- School Identity & Policy -->
            <div class="space-y-3 relative z-10">
                <div class="bg-white/[0.05] backdrop-blur-md rounded-2xl p-3.5 border border-white/10 text-xs">
                    <div class="flex items-center gap-2 font-bold text-takalarGold-400 mb-1">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                        <span>Kampus SMKN 1 Takalar</span>
                    </div>
                    <p class="text-slate-300 text-[11px] leading-tight">
                        Jl. Karaeng Salamaka No. 1, Boddia, Galesong, Kab. Takalar, Sulawesi Selatan 92254
                    </p>
                </div>

                <div class="pt-3 border-t border-white/10 text-[11px] text-slate-400 flex items-center justify-between font-mono">
                    <span>&copy; 2026 UPT SMKN 1 Takalar</span>
                    <span class="text-emerald-400 font-bold">Dapodik 627 Siswa</span>
                </div>
            </div>
        </div>

        <!-- Right Side: Clean & Secure Login Form (7 cols - Dark Liquid Glass) -->
        <div class="md:col-span-7 p-7 sm:p-10 flex flex-col justify-center bg-white/[0.02] backdrop-blur-3xl text-white">
            
            <div class="mb-5">
                <a href="index.php" class="btn-press inline-flex items-center gap-1.5 text-xs text-sky-400 hover:text-sky-300 font-bold mb-3 transition-colors">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5 text-sky-400"></i>
                    <span>Kembali ke Beranda Sekolah</span>
                </a>
                <h3 class="text-2xl font-black text-white tracking-tight">Masuk ke Portal LMS</h3>
                <p class="text-xs text-slate-300 mt-1">Masukkan alamat email resmi dan kata sandi Anda untuk mengakses akun.</p>
            </div>

            <!-- Special Security Reason Alert Banner -->
            <?php 
            $kickReason = $_GET['reason'] ?? ($_SESSION['kick_reason'] ?? null);
            unset($_SESSION['kick_reason']);
            ?>

            <?php if ($kickReason === 'concurrent_login' || $kickReason === 'kicked'): ?>
            <div class="mb-5 p-4 rounded-2xl border border-rose-500/40 bg-rose-950/60 text-rose-200 animate-spring-pop space-y-2 shadow-2xl backdrop-blur-md">
                <div class="flex items-center gap-2 font-black text-xs text-rose-300">
                    <span class="w-6 h-6 rounded-lg bg-rose-500/20 text-rose-300 border border-rose-400/30 flex items-center justify-center shrink-0">
                        <i data-lucide="shield-alert" class="w-3.5 h-3.5"></i>
                    </span>
                    <span>Sesi Berakhir: Login di Perangkat Lain Terdeteksi</span>
                </div>
                <p class="text-[11px] leading-relaxed text-rose-300/90 font-medium">
                    Akun Anda baru saja digunakan untuk masuk dari perangkat atau peramban lain. Sesuai kebijakan keamanan tunggal (single-session) SMKN 1 Takalar, sesi di perangkat sebelumnya telah dihentikan secara otomatis. Masukkan kembali email dan password jika Anda ingin mengaktifkan sesi di perangkat ini.
                </p>
            </div>
            <?php elseif ($kickReason === 'timeout'): ?>
            <div class="mb-5 p-4 rounded-2xl border border-amber-500/40 bg-amber-950/60 text-amber-200 animate-spring-pop space-y-2 shadow-2xl backdrop-blur-md">
                <div class="flex items-center gap-2 font-black text-xs text-amber-300">
                    <span class="w-6 h-6 rounded-lg bg-amber-500/20 text-takalarGold-300 border border-amber-400/30 flex items-center justify-center shrink-0">
                        <i data-lucide="clock-alert" class="w-3.5 h-3.5"></i>
                    </span>
                    <span>Sesi Berakhir Karena Batas Waktu Inaktivitas (15 Menit)</span>
                </div>
                <p class="text-[11px] leading-relaxed text-amber-300/90 font-medium">
                    Sistem secara otomatis menutup sesi Anda setelah 15 menit tanpa aktivitas untuk melindungi kerahasiaan data sekolah. Silakan masukkan kredensial resmi Anda untuk melanjutkan.
                </p>
            </div>
            <?php endif; ?>

            <!-- In-form Alert Banner -->
            <?php if ($flash && empty($kickReason)): ?>
            <div class="mb-5 p-3.5 rounded-2xl flex items-start gap-2.5 border animate-spring-pop backdrop-blur-md <?= $flash['type'] === 'success' ? 'bg-emerald-950/60 border-emerald-500/40 text-emerald-200' : 'bg-rose-950/60 border-rose-500/40 text-rose-200' ?>">
                <i data-lucide="<?= $flash['type'] === 'success' ? 'check-circle-2' : 'shield-alert' ?>" class="w-4 h-4 shrink-0 mt-0.5 <?= $flash['type'] === 'success' ? 'text-emerald-400' : 'text-rose-400' ?>"></i>
                <div class="text-xs leading-relaxed font-semibold">
                    <?= htmlspecialchars($flash['message']) ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Standard Authentication Form -->
            <form action="index.php?action=login" method="POST" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-200 mb-1.5">Alamat Email Resmi Sekolah</label>
                    <div class="relative">
                        <i data-lucide="mail" class="w-4 h-4 text-sky-400 absolute left-3.5 top-3.5"></i>
                        <input type="email" id="login_email" name="email" required placeholder="nama@smkn1takalar.sch.id" class="w-full pl-10 pr-4 py-3 bg-white/[0.06] border border-white/15 rounded-2xl text-xs font-medium text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/30 focus:border-sky-400 focus:bg-white/[0.09] transition-all backdrop-blur-md">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-200 mb-1.5">Kata Sandi Akun</label>
                    <div class="relative">
                        <i data-lucide="lock" class="w-4 h-4 text-sky-400 absolute left-3.5 top-3.5"></i>
                        <input type="password" id="login_password" name="password" required placeholder="••••••••" class="w-full pl-10 pr-4 py-3 bg-white/[0.06] border border-white/15 rounded-2xl text-xs font-medium text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/30 focus:border-sky-400 focus:bg-white/[0.09] transition-all backdrop-blur-md">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="btn-press w-full bg-gradient-to-r from-blue-600 via-indigo-600 to-sky-500 hover:from-blue-500 hover:to-sky-400 text-white font-black py-3.5 rounded-2xl text-xs transition-all shadow-[0_10px_30px_-5px_rgba(37,99,235,0.5),inset_0_1px_1px_rgba(255,255,255,0.4)] flex items-center justify-center gap-2 border border-white/20">
                        <i data-lucide="log-in" class="w-4 h-4 text-takalarGold-400"></i>
                        <span>Masuk ke Akun Sekarang</span>
                    </button>
                </div>
            </form>

            <div class="mt-8 pt-4 border-t border-white/10 text-center text-[11px] text-slate-400 font-medium">
                <p>Kendala akun atau lupa kata sandi? Hubungi staf <strong class="text-slate-300">Tata Usaha (TU)</strong> SMKN 1 Takalar.</p>
            </div>
        </div>

    </div>

    <script>
    lucide.createIcons();
    </script>
</body>
</html>
