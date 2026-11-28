<?php
// app/views/home/landing.php
// Landing Page Resmi & Portal Informasi Publik SMK Negeri 1 Takalar
// Style: Modern Maritime Editorial & Interactive Bento
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($school['name']) ?> - Portal Informasi & Pembelajaran Terpadu</title>
    <link rel="icon" type="image/png" href="assets/img/logo_smkn1takalar.png">
    <!-- Smooth Page Transition Styles & Script -->
    <link rel="stylesheet" href="assets/css/page_transition.css">
    <script src="assets/js/page_transition.js" defer></script>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0f7ff',
                            100: '#e0effe',
                            200: '#bae0fd',
                            500: '#0c82ea',
                            600: '#005bb5', // Takalar Ocean Cobalt
                            700: '#004791',
                            800: '#072847', // Deep Nautical Navy
                            900: '#04172c',
                            950: '#020d1a',
                        },
                        takalarRed: {
                            500: '#ef4444',
                            600: '#dc2626',
                            700: '#b91c1c',
                        },
                        takalarGold: {
                            400: '#fbbf24',
                            500: '#f59e0b', // Maritime Brass Gold
                            600: '#d97706',
                        }
                    },
                    fontFamily: {
                        sans: ['-apple-system', 'BlinkMacSystemFont', '"SF Pro Display"', '"SF Pro Text"', '"Plus Jakarta Sans"', 'Inter', 'system-ui', 'sans-serif'],
                        mono: ['"SF Mono"', '"JetBrains Mono"', 'monospace']
                    },
                    boxShadow: {
                        'crisp': '0 1px 3px 0 rgba(0, 0, 0, 0.04), 0 1px 2px -1px rgba(0, 0, 0, 0.04)',
                        'ambient': '0 16px 36px -8px rgba(7, 40, 71, 0.08), 0 4px 12px -2px rgba(7, 40, 71, 0.04)',
                        'lift': '0 24px 48px -12px rgba(7, 40, 71, 0.16)',
                        'glass-dark': '0 30px 60px -12px rgba(0, 0, 0, 0.55), inset 0 1px 1px 0 rgba(255, 255, 255, 0.3)',
                        'glass-light': '0 20px 40px -15px rgba(2, 13, 26, 0.08), inset 0 1px 1px 0 rgba(255, 255, 255, 0.85)',
                    }
                }
            }
        }
    </script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { 
            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "SF Pro Text", "Plus Jakarta Sans", "Inter", sans-serif;
            letter-spacing: -0.012em;
        }

        /* Global Color Scheme Dark */
        :root, html, body {
            color-scheme: dark !important;
        }

        /* Select & Option Dropdowns */
        select {
            color-scheme: dark !important;
            background-color: #0b1329 !important;
            color: #ffffff !important;
        }
        select option,
        select optgroup {
            background-color: #0b1329 !important;
            color: #f8fafc !important;
            font-size: 13px !important;
            padding: 8px 12px !important;
        }
        select option:checked,
        select option:hover {
            background-color: #0284c7 !important;
            color: #ffffff !important;
        }

        /* Modal News Reader Enforcement (Never White) */
        #modal-landing-news > div {
            background-color: #0b1329 !important;
            color: #ffffff !important;
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
            box-shadow: 0 30px 90px -20px rgba(0, 0, 0, 0.9) !important;
        }
        #modal-landing-news h3 {
            color: #ffffff !important;
        }
        #modal-landing-news #news-modal-content {
            color: #e2e8f0 !important;
        }

        /* Liquid Glass iPhone / iOS Master Utilities */
        .liquid-glass {
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            background: rgba(255, 255, 255, 0.85);
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 12px 36px -8px rgba(15, 23, 42, 0.06), inset 0 1px 1px 0 rgba(255, 255, 255, 0.95);
        }

        .liquid-glass-dark {
            backdrop-filter: blur(28px);
            -webkit-backdrop-filter: blur(28px);
            background: rgba(15, 23, 42, 0.65);
            border: 1px solid rgba(255, 255, 255, 0.16);
            box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.6), inset 0 1px 1px 0 rgba(255, 255, 255, 0.28);
        }

        .glass-pill {
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: inset 0 1px 1px 0 rgba(255, 255, 255, 0.25);
        }
        
        .card-bento {
            backdrop-filter: blur(28px) saturate(180%);
            -webkit-backdrop-filter: blur(28px) saturate(180%);
            background: rgba(11, 19, 41, 0.92);
            border: 1px solid rgba(255, 255, 255, 0.16);
            box-shadow: 0 30px 80px -15px rgba(0, 0, 0, 0.8), inset 0 1px 1px 0 rgba(255, 255, 255, 0.25);
            color: #ffffff;
            transition: transform 0.24s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.24s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.2s ease;
        }
        .card-bento:hover {
            transform: translateY(-4px);
            box-shadow: 0 35px 90px -12px rgba(0, 0, 0, 0.85), inset 0 1px 1px 0 rgba(255, 255, 255, 0.35);
            border-color: rgba(56, 189, 248, 0.45);
        }

        /* Pure Scrollbar Hide Utilities */
        .no-scrollbar::-webkit-scrollbar {
            display: none !important;
            width: 0 !important;
            height: 0 !important;
        }
        .no-scrollbar {
            -ms-overflow-style: none !important;
            scrollbar-width: none !important;
            overflow: hidden !important;
            overflow-x: hidden !important;
            overflow-y: hidden !important;
        }
        .ticker-bar-container {
            overflow: hidden !important;
            overflow-x: hidden !important;
            overflow-y: hidden !important;
            scrollbar-width: none !important;
            -ms-overflow-style: none !important;
        }
        .ticker-bar-container::-webkit-scrollbar {
            display: none !important;
            width: 0 !important;
            height: 0 !important;
        }

        .btn-press {
            transition: transform 0.14s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.15s ease, background-color 0.15s ease;
        }
        .btn-press:active {
            transform: scale(0.97) translateY(1px);
        }

        @keyframes pulseGlow {
            0%, 100% { opacity: 1; transform: scale(1); filter: drop-shadow(0 0 8px rgba(52, 211, 153, 0.8)); }
            50% { opacity: 0.6; transform: scale(1.3); filter: drop-shadow(0 0 14px rgba(52, 211, 153, 1)); }
        }
        .pulse-dot {
            animation: pulseGlow 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }
        .animate-float {
            animation: floatSlow 5s ease-in-out infinite;
        }

        /* Seamless Infinite Marquee Ticker (Right to Left) */
        @keyframes marqueeLeft {
            0% { transform: translate3d(0, 0, 0); }
            100% { transform: translate3d(-50%, 0, 0); }
        }
        .animate-marquee-left {
            display: inline-flex;
            white-space: nowrap;
            animation: marqueeLeft 34s linear infinite;
            will-change: transform;
        }
        .animate-marquee-left:hover {
            animation-play-state: paused;
        }
        .mask-gradient-x {
            mask-image: linear-gradient(to right, transparent, black 3%, black 97%, transparent);
            -webkit-mask-image: linear-gradient(to right, transparent, black 3%, black 97%, transparent);
        }

        /* Smooth Carousel Transitions for 12 Program Keahlian */
        .jurusan-slide {
            transition: opacity 0.5s cubic-bezier(0.16, 1, 0.3, 1), transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .jurusan-slide.slide-active {
            opacity: 1;
            transform: translateY(0) scale(1);
            position: relative;
            pointer-events: auto;
        }
        .jurusan-slide.slide-hidden {
            opacity: 0;
            transform: translateY(12px) scale(0.98);
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            pointer-events: none;
            display: none;
        }
    </style>
</head>
<body class="bg-[#030914] text-slate-100 antialiased selection:bg-brand-500 selection:text-white relative overflow-x-hidden min-h-screen">

    <!-- Global Fluid Aurora Mesh Underlay (Seamless across the ENTIRE Landing Page) -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <div class="w-[700px] h-[700px] bg-cyan-500/15 blur-[150px] rounded-full absolute -top-40 -right-20"></div>
        <div class="w-[650px] h-[650px] bg-indigo-600/20 blur-[160px] rounded-full absolute top-1/4 -left-32"></div>
        <div class="w-[600px] h-[600px] bg-amber-400/10 blur-[140px] rounded-full absolute top-1/2 right-1/4"></div>
        <div class="w-[700px] h-[700px] bg-sky-500/15 blur-[150px] rounded-full absolute top-3/4 -left-20"></div>
        <div class="w-[650px] h-[650px] bg-emerald-500/15 blur-[160px] rounded-full absolute -bottom-40 right-10"></div>
        <div class="absolute inset-0 bg-[radial-gradient(#ffffff0a_1px,transparent_1px)] [background-size:24px_24px]"></div>
    </div>

    <!-- 1. TOP RUNNING TICKER BAR (SEAMLESS INFINITE MARQUEE DARI KANAN KE KIRI) -->
    <div class="ticker-bar-container no-scrollbar bg-slate-950/95 text-white text-[11px] h-10 border-b border-white/10 relative z-50 backdrop-blur-md select-none flex items-center">
        <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 flex items-center ticker-bar-container no-scrollbar">
            
            <!-- Fixed Badge di Kiri -->
            <div class="shrink-0 flex items-center gap-2 pr-4 bg-slate-950/95 z-10 shadow-[8px_0_20px_rgba(2,6,23,0.95)]">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-takalarGold-500/20 text-takalarGold-400 font-bold uppercase tracking-wider border border-takalarGold-400/35 text-[10px] font-mono shadow-[0_0_12px_rgba(251,191,36,0.25)]">
                    <span class="w-2 h-2 rounded-full bg-takalarGold-400 pulse-dot"></span>
                    <span>WARTA SEKOLAH</span>
                </span>
            </div>

            <!-- Running News Marquee Track (Bergerak Mulus dari Kanan ke Kiri Tanpa Scrollbar) -->
            <div class="ticker-bar-container no-scrollbar relative flex-1 mask-gradient-x cursor-pointer flex items-center" title="Arahkan kursor atau sentuh untuk menjeda warta">
                <div class="animate-marquee-left flex items-center gap-12 font-medium text-slate-200">
                    
                    <!-- Sequence A (Asli) -->
                    <div class="flex items-center gap-10 shrink-0">
                        <span class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded-md bg-amber-500/20 text-takalarGold-300 font-bold text-[10px] border border-amber-400/30">📢 PPDB 2026/2027</span>
                            <span>Penerimaan Peserta Didik Baru Resmi Dibuka! 12 Program Keahlian Vokasi Industri Maritim, Teknologi & Otomotif.</span>
                        </span>
                        <span class="text-takalarGold-400/60 font-black">&bull;</span>
                        <span class="flex items-center gap-2 text-emerald-300 font-mono">
                            <i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-400"></i>
                            <span>Akreditasi "A" (Unggul) BAN-SM &bull; NPSN: <?= htmlspecialchars($school['npsn']) ?></span>
                        </span>
                        <span class="text-takalarGold-400/60 font-black">&bull;</span>
                        <span class="flex items-center gap-2 text-sky-300">
                            <i data-lucide="anchor" class="w-3.5 h-3.5 text-sky-400"></i>
                            <span>Pusat Keunggulan Kemaritiman Galesong & Kerjasama Praktik Industri (PKL) Nasional</span>
                        </span>
                        <span class="text-takalarGold-400/60 font-black">&bull;</span>
                        <span class="flex items-center gap-2 text-slate-300 font-mono">
                            <i data-lucide="phone" class="w-3.5 h-3.5 text-takalarGold-400"></i>
                            <span>Layanan Informasi TU: <?= htmlspecialchars($school['phone']) ?> &bull; <?= htmlspecialchars($school['email']) ?></span>
                        </span>
                        <span class="text-takalarGold-400/60 font-black">&bull;</span>
                        <span class="flex items-center gap-2 text-amber-200">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5 text-takalarGold-400"></i>
                            <span>Kampus: <?= htmlspecialchars($school['address']) ?>, Galesong, Kab. Takalar</span>
                        </span>
                        <span class="text-takalarGold-400/60 font-black">&bull;</span>
                        <span class="flex items-center gap-2 text-indigo-300 font-mono">
                            <i data-lucide="cpu" class="w-3.5 h-3.5 text-indigo-400"></i>
                            <span>LMS Terpadu: 16 Sesi Pembelajaran & Cetak E-Rapor Digital Resmi</span>
                        </span>
                    </div>

                    <!-- Sequence B (Duplikat untuk Looping Sempurna Tanpa Jeda) -->
                    <div class="flex items-center gap-10 shrink-0" aria-hidden="true">
                        <span class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded-md bg-amber-500/20 text-takalarGold-300 font-bold text-[10px] border border-amber-400/30">📢 PPDB 2026/2027</span>
                            <span>Penerimaan Peserta Didik Baru Resmi Dibuka! 12 Program Keahlian Vokasi Industri Maritim, Teknologi & Otomotif.</span>
                        </span>
                        <span class="text-takalarGold-400/60 font-black">&bull;</span>
                        <span class="flex items-center gap-2 text-emerald-300 font-mono">
                            <i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-400"></i>
                            <span>Akreditasi "A" (Unggul) BAN-SM &bull; NPSN: <?= htmlspecialchars($school['npsn']) ?></span>
                        </span>
                        <span class="text-takalarGold-400/60 font-black">&bull;</span>
                        <span class="flex items-center gap-2 text-sky-300">
                            <i data-lucide="anchor" class="w-3.5 h-3.5 text-sky-400"></i>
                            <span>Pusat Keunggulan Kemaritiman Galesong & Kerjasama Praktik Industri (PKL) Nasional</span>
                        </span>
                        <span class="text-takalarGold-400/60 font-black">&bull;</span>
                        <span class="flex items-center gap-2 text-slate-300 font-mono">
                            <i data-lucide="phone" class="w-3.5 h-3.5 text-takalarGold-400"></i>
                            <span>Layanan Informasi TU: <?= htmlspecialchars($school['phone']) ?> &bull; <?= htmlspecialchars($school['email']) ?></span>
                        </span>
                        <span class="text-takalarGold-400/60 font-black">&bull;</span>
                        <span class="flex items-center gap-2 text-amber-200">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5 text-takalarGold-400"></i>
                            <span>Kampus: <?= htmlspecialchars($school['address']) ?>, Galesong, Kab. Takalar</span>
                        </span>
                        <span class="text-takalarGold-400/60 font-black">&bull;</span>
                        <span class="flex items-center gap-2 text-indigo-300 font-mono">
                            <i data-lucide="cpu" class="w-3.5 h-3.5 text-indigo-400"></i>
                            <span>LMS Terpadu: 16 Sesi Pembelajaran & Cetak E-Rapor Digital Resmi</span>
                        </span>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <!-- 2. NAVBAR UTAMA (STICKY DARK LIQUID GLASSPANE) -->
    <header class="sticky top-0 z-50 bg-[#030914]/80 backdrop-blur-2xl border-b border-white/10 shadow-2xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
            <!-- Brand Identity -->
            <a href="index.php" class="flex items-center gap-3 group">
                <div class="w-11 h-11 rounded-2xl bg-white/10 p-1 border border-white/20 shadow-crisp flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform backdrop-blur-md">
                    <img src="assets/img/logo_smkn1takalar.png" alt="Logo SMK Negeri 1 Takalar" class="w-9 h-9 object-contain">
                </div>
                <div>
                    <h1 class="font-black text-white text-sm leading-tight tracking-tight uppercase group-hover:text-takalarGold-400 transition-colors">
                        SMK NEGERI 1 TAKALAR
                    </h1>
                    <p class="text-[11px] text-takalarGold-400 font-bold tracking-wide flex items-center gap-1">
                        <span>Galesong, Sulawesi Selatan</span>
                        <span class="text-slate-500">&bull;</span>
                        <span class="text-emerald-400">Akreditasi A</span>
                    </p>
                </div>
            </a>

            <!-- Nav Links -->
            <nav class="hidden lg:flex items-center gap-7 text-xs font-bold text-slate-300">
                <a href="#beranda" class="text-white hover:text-takalarGold-400 transition-colors">Beranda</a>
                <a href="#keunggulan" class="hover:text-white transition-colors">Peran & Fitur</a>
                <a href="#profil" class="hover:text-white transition-colors">Profil Sekolah</a>
                <a href="#jurusan" class="hover:text-white transition-colors">12 Program Keahlian</a>
                <a href="#berita" class="hover:text-white transition-colors">Berita & CMS</a>
                <a href="#kalender" class="hover:text-white transition-colors">Kalender Akademik</a>
                <a href="#kontak" class="hover:text-white transition-colors">Kontak</a>
            </nav>

            <!-- Action Button -->
            <div class="flex items-center gap-3">
                <?php if (!empty($currentUser)): ?>
                    <a href="index.php?page=<?= strtolower($currentUser['role']) ?>_dashboard" class="btn-press px-4 py-2.5 rounded-2xl bg-gradient-to-r from-brand-700 to-indigo-700 hover:from-brand-600 hover:to-indigo-600 text-white text-xs font-bold shadow-ambient flex items-center gap-2 border border-white/20">
                        <i data-lucide="layout-dashboard" class="w-3.5 h-3.5 text-takalarGold-400"></i>
                        <span>Dashboard (<?= htmlspecialchars($currentUser['name']) ?>)</span>
                    </a>
                    <a href="index.php?action=logout" class="btn-press p-2 rounded-xl border border-white/10 hover:bg-rose-500/20 hover:text-rose-300 text-slate-400 transition-colors" title="Keluar">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                    </a>
                <?php else: ?>
                    <a href="index.php?page=login" class="btn-press px-5 py-2.5 rounded-2xl bg-gradient-to-r from-brand-600 via-indigo-600 to-sky-500 hover:from-brand-500 hover:to-sky-400 text-white text-xs font-black shadow-[0_10px_25px_-5px_rgba(37,99,235,0.4),inset_0_1px_1px_rgba(255,255,255,0.3)] flex items-center gap-2 border border-white/20">
                        <i data-lucide="lock" class="w-3.5 h-3.5 text-takalarGold-400"></i>
                        <span>Masuk ke Portal LMS</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- 3. HERO SECTION (LIQUID GLASS ALA IPHONE & VISIONOS SHOWCASE) -->
    <section id="beranda" class="relative overflow-hidden bg-[#030914] text-white py-20 lg:py-28 border-b border-slate-800/80">
        <!-- Fluid Aurora Orbs in Background -->
        <div class="w-[500px] h-[500px] bg-cyan-500/20 blur-[130px] rounded-full absolute -top-40 -right-20 pointer-events-none"></div>
        <div class="w-[450px] h-[450px] bg-indigo-600/25 blur-[140px] rounded-full absolute top-20 -left-20 pointer-events-none"></div>
        <div class="w-[420px] h-[420px] bg-amber-400/15 blur-[110px] rounded-full absolute -bottom-20 left-1/3 pointer-events-none"></div>
        <div class="absolute inset-0 bg-[radial-gradient(#ffffff0f_1px,transparent_1px)] [background-size:24px_24px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-14 items-center">
                
                <!-- Left Column: Visionary Headline & Value Proposition (7 cols) -->
                <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                    
                    <!-- Dynamic Island iOS Pill -->
                    <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full glass-pill text-xs font-mono font-bold text-sky-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 shadow-[0_0_8px_#34d399] animate-pulse"></span>
                        <span>Portal Pembelajaran Terpadu &bull; TA 2026/2027</span>
                    </div>

                    <!-- Tight-Tracking Editorial Headline with Fluid Gradient -->
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl xl:text-6xl font-black tracking-[-0.035em] leading-[1.12]">
                        Pusat Keunggulan Vokasi, <br class="hidden sm:inline">
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-white via-sky-100 to-amber-200">
                            Terintegrasi dalam Satu Ekosistem Digital.
                        </span>
                    </h1>

                    <p class="text-xs sm:text-sm lg:text-base text-slate-300/90 leading-relaxed max-w-xl mx-auto lg:mx-0 font-normal">
                        Platform akademik modern untuk 12 Program Keahlian: mulai dari perencanaan 16 sesi terstruktur, presensi guru & siswa sah, pengumpulan tugas digital, konsultasi WhatsApp real-time, hingga cetak rapor resmi berstandar nasional.
                    </p>

                    <!-- Tactile Liquid Glass Action Buttons -->
                    <div class="flex flex-wrap items-center justify-center lg:justify-start gap-3.5 pt-2">
                        <?php if (empty($currentUser)): ?>
                            <a href="index.php?page=login" class="btn-press px-6 py-3.5 rounded-2xl bg-gradient-to-r from-blue-600 via-indigo-600 to-sky-500 hover:from-blue-500 hover:to-sky-400 text-white font-black text-xs shadow-[0_12px_28px_-6px_rgba(37,99,235,0.5),inset_0_1px_1px_rgba(255,255,255,0.4)] flex items-center gap-2.5 border border-white/20">
                                <i data-lucide="lock" class="w-4 h-4 text-takalarGold-400"></i>
                                <span>Masuk ke Portal LMS</span>
                                <i data-lucide="arrow-right" class="w-4 h-4 text-white/70"></i>
                            </a>
                        <?php else: ?>
                            <a href="index.php?page=<?= strtolower($currentUser['role']) ?>_dashboard" class="btn-press px-6 py-3.5 rounded-2xl bg-gradient-to-r from-blue-600 via-indigo-600 to-sky-500 hover:from-blue-500 hover:to-sky-400 text-white font-black text-xs shadow-[0_12px_28px_-6px_rgba(37,99,235,0.5),inset_0_1px_1px_rgba(255,255,255,0.4)] flex items-center gap-2.5 border border-white/20">
                                <i data-lucide="layout-dashboard" class="w-4 h-4 text-takalarGold-400"></i>
                                <span>Buka Dashboard Saya</span>
                                <i data-lucide="arrow-right" class="w-4 h-4 text-white/70"></i>
                            </a>
                        <?php endif; ?>

                        <a href="#jurusan" class="btn-press px-5 py-3.5 rounded-2xl bg-white/[0.08] hover:bg-white/[0.14] text-white font-bold text-xs backdrop-blur-xl border border-white/20 shadow-[inset_0_1px_1px_rgba(255,255,255,0.2)] flex items-center gap-2">
                            <i data-lucide="compass" class="w-4 h-4 text-takalarGold-400"></i>
                            <span>Jelajahi 12 Program Keahlian</span>
                        </a>
                    </div>

                    <!-- Social Proof Bar with Stacked Avatars -->
                    <div class="pt-6 flex flex-wrap items-center justify-center lg:justify-start gap-4 text-xs text-slate-300 border-t border-white/10">
                        <div class="flex -space-x-2 shrink-0">
                            <div class="w-7 h-7 rounded-full bg-emerald-500 text-white text-[10px] font-bold flex items-center justify-center ring-2 ring-[#030914] shadow-sm">IS</div>
                            <div class="w-7 h-7 rounded-full bg-sky-500 text-white text-[10px] font-bold flex items-center justify-center ring-2 ring-[#030914] shadow-sm">MJ</div>
                            <div class="w-7 h-7 rounded-full bg-amber-500 text-white text-[10px] font-bold flex items-center justify-center ring-2 ring-[#030914] shadow-sm">FA</div>
                            <div class="w-7 h-7 rounded-full bg-indigo-500 text-white text-[10px] font-bold flex items-center justify-center ring-2 ring-[#030914] shadow-sm">KS</div>
                        </div>
                        <p class="text-[11px] text-slate-300 font-medium">
                            Dipercaya oleh <strong class="text-white font-bold">620+ Siswa</strong> & <strong class="text-white font-bold">48 Dewan Pendidik</strong> &bull; Akreditasi A Unggul
                        </p>
                    </div>

                </div>

                <!-- Right Column: Floating Liquid Glass Viewport Device Window (5 cols) -->
                <div class="lg:col-span-5 relative">
                    
                    <!-- Floating Island Top-Right: WhatsApp Real-Time Badge -->
                    <div class="absolute -top-4 -right-2 sm:-right-4 z-30 animate-float">
                        <div class="px-3.5 py-2 rounded-2xl bg-slate-900/90 backdrop-blur-xl border border-emerald-500/50 shadow-2xl flex items-center gap-2.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 shadow-[0_0_10px_#34d399] animate-pulse"></span>
                            <div class="text-left">
                                <p class="text-[10px] font-bold text-white leading-none">Konsultasi WhatsApp</p>
                                <p class="text-[9px] text-emerald-300 font-mono mt-0.5">Tersinkron Real-Time</p>
                            </div>
                            <i data-lucide="message-circle" class="w-4 h-4 text-emerald-400 ml-1"></i>
                        </div>
                    </div>

                    <!-- Floating Island Bottom-Left: Official Report Card Badge -->
                    <div class="absolute -bottom-5 -left-2 sm:-left-4 z-30">
                        <div class="px-3.5 py-2 rounded-2xl bg-slate-900/90 backdrop-blur-xl border border-amber-400/50 shadow-2xl flex items-center gap-2.5">
                            <i data-lucide="printer" class="w-4 h-4 text-takalarGold-400"></i>
                            <div class="text-left">
                                <p class="text-[10px] font-bold text-white leading-none">E-Rapor Resmi Siswa</p>
                                <p class="text-[9px] text-amber-200 font-mono mt-0.5">Format PDF & TTD Kepala Sekolah</p>
                            </div>
                        </div>
                    </div>

                    <!-- Master Glass Viewport Window (Apple iPad/macOS squircle window) -->
                    <div class="rounded-3xl liquid-glass-dark p-5 sm:p-6 border border-white/20 shadow-2xl space-y-4 relative overflow-hidden">
                        <!-- Liquid light reflection sweep -->
                        <div class="absolute -top-32 -left-32 w-64 h-64 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>

                        <!-- macOS / iPad Window Chrome Bar -->
                        <div class="flex items-center justify-between pb-3 border-b border-white/10 text-xs relative z-10">
                            <div class="flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-rose-500/80"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-500/80"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500/80"></span>
                            </div>
                            <div class="px-3 py-0.5 rounded-full bg-white/10 text-[10px] font-mono text-slate-300 border border-white/15 flex items-center gap-1.5">
                                <i data-lucide="shield-check" class="w-3 h-3 text-emerald-400"></i>
                                <span>lms.smkn1takalar.sch.id</span>
                            </div>
                            <div class="w-8"></div>
                        </div>

                        <!-- Mini Bento Widgets Inside Glass Viewport -->
                        <div class="grid grid-cols-2 gap-3 pt-1 relative z-10">
                            
                            <!-- Widget 1: Apple Fitness Ring Attendance Metric -->
                            <div class="col-span-2 p-4 rounded-2xl bg-white/[0.06] border border-white/15 flex items-center justify-between gap-3 shadow-inner">
                                <div class="space-y-1">
                                    <span class="text-[9px] font-mono text-sky-300 uppercase tracking-widest block font-bold">Presensi Akademik</span>
                                    <h4 class="text-xl font-black text-white font-mono leading-tight">94% Hadir Sah</h4>
                                    <p class="text-[10px] text-emerald-400 font-medium flex items-center gap-1">
                                        <i data-lucide="check" class="w-3 h-3"></i> 16 Sesi Terverifikasi Guru
                                    </p>
                                </div>
                                <!-- Progress Circular Ring -->
                                <div class="relative w-14 h-14 shrink-0 flex items-center justify-center">
                                    <svg class="w-14 h-14 -rotate-90" viewBox="0 0 36 36">
                                        <path class="text-white/10" stroke-width="3.5" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                        <path class="text-emerald-400" stroke-dasharray="94, 100" stroke-width="3.5" stroke-linecap="round" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                    </svg>
                                    <span class="absolute text-[11px] font-black font-mono text-white">94%</span>
                                </div>
                            </div>

                            <!-- Widget 2: Live Corrected Assignment -->
                            <div class="p-3.5 rounded-2xl bg-white/[0.06] border border-white/15 text-left shadow-inner">
                                <span class="text-[9px] font-mono text-amber-300 uppercase tracking-wider block font-bold">Tugas Terkoreksi</span>
                                <h5 class="text-xs font-bold text-white mt-1 leading-snug truncate">Lab Server TJKT</h5>
                                <div class="mt-2 flex items-center gap-1.5">
                                    <span class="px-2 py-0.5 rounded-md bg-emerald-500/20 text-emerald-300 text-[10px] font-mono font-bold border border-emerald-400/30">Grade A</span>
                                    <span class="text-xs font-mono font-black text-white">95/100</span>
                                </div>
                            </div>

                            <!-- Widget 3: 16 Structured Sessions -->
                            <div class="p-3.5 rounded-2xl bg-white/[0.06] border border-white/15 text-left shadow-inner">
                                <span class="text-[9px] font-mono text-purple-300 uppercase tracking-wider block font-bold">Struktur Belajar</span>
                                <h5 class="text-xs font-bold text-white mt-1 leading-snug">16 Pertemuan</h5>
                                <p class="text-[10px] text-slate-300 mt-2 font-mono flex items-center gap-1">
                                    <i data-lucide="layers" class="w-3 h-3 text-takalarGold-400"></i> Silabus Lengkap
                                </p>
                            </div>

                            <!-- Widget 4: Real-time Telemetry Pill Counters -->
                            <div class="col-span-2 pt-2 border-t border-white/10 flex items-center justify-between text-center text-xs">
                                <div>
                                    <span class="block text-sm font-black font-mono text-white count-up" data-target="<?= $stats['students'] ?>"><?= $stats['students'] ?></span>
                                    <span class="text-[9px] text-slate-400">Siswa Aktif</span>
                                </div>
                                <div class="w-px h-6 bg-white/10"></div>
                                <div>
                                    <span class="block text-sm font-black font-mono text-takalarGold-400 count-up" data-target="<?= $stats['classes'] ?>"><?= $stats['classes'] ?></span>
                                    <span class="text-[9px] text-slate-400">Rombel</span>
                                </div>
                                <div class="w-px h-6 bg-white/10"></div>
                                <div>
                                    <span class="block text-sm font-black font-mono text-sky-400 count-up" data-target="<?= $stats['majors'] ?>"><?= $stats['majors'] ?></span>
                                    <span class="text-[9px] text-slate-400">Program</span>
                                </div>
                                <div class="w-px h-6 bg-white/10"></div>
                                <div>
                                    <span class="block text-sm font-black font-mono text-emerald-400 count-up" data-target="<?= $stats['teachers'] ?>"><?= $stats['teachers'] ?></span>
                                    <span class="text-[9px] text-slate-400">Dewan Guru</span>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- 4. STATISTIK TELEMETRY DOKUMENTER (HORIZONTAL DARK LIQUID GLASS TICKER) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3.5 liquid-glass-dark rounded-3xl p-6 sm:p-7 shadow-2xl border border-white/15">
            <div class="p-3 text-center border-r border-white/10 last:border-0">
                <span class="text-2xl sm:text-3xl font-black text-sky-400 font-mono block drop-shadow-[0_0_12px_rgba(56,189,248,0.4)]"><?= htmlspecialchars($stats['students']) ?></span>
                <span class="text-xs font-extrabold text-white mt-1 block">Siswa Binaan Aktif</span>
                <span class="text-[10px] text-slate-400 font-medium">376 Laki-laki &bull; 251 Perempuan</span>
            </div>
            <div class="p-3 text-center border-r border-white/10 last:border-0">
                <span class="text-2xl sm:text-3xl font-black text-takalarGold-400 font-mono block drop-shadow-[0_0_12px_rgba(251,191,36,0.4)]"><?= htmlspecialchars($stats['classes']) ?></span>
                <span class="text-xs font-extrabold text-white mt-1 block">Rombel Terdaftar</span>
                <span class="text-[10px] text-slate-400 font-medium">Tingkat X, XI, & XII</span>
            </div>
            <div class="p-3 text-center border-r border-white/10 last:border-0">
                <span class="text-2xl sm:text-3xl font-black text-emerald-400 font-mono block drop-shadow-[0_0_12px_rgba(52,211,153,0.4)]">100%</span>
                <span class="text-xs font-extrabold text-white mt-1 block">Akreditasi "A"</span>
                <span class="text-[10px] text-slate-400 font-medium">BAN-SM Provinsi Sulsel</span>
            </div>
            <div class="p-3 text-center">
                <span class="text-2xl sm:text-3xl font-black text-indigo-400 font-mono block drop-shadow-[0_0_12px_rgba(129,140,248,0.4)]">16 Sesi</span>
                <span class="text-xs font-extrabold text-white mt-1 block">Struktur Modul LMS</span>
                <span class="text-[10px] text-slate-400 font-medium">Terintegrasi E-Rapor Resmi</span>
            </div>
        </div>
    </section>

    <!-- 4.5 INTERACTIVE ROLE SHOWCASE SECTION (KEUNGGULAN SESUAI PERAN PENGGUNA) -->
    <section id="keunggulan" class="pt-24 pb-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto space-y-2.5 mb-10">
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand-500/15 border border-brand-400/30 text-sky-300 text-[11px] font-mono font-bold uppercase tracking-wider backdrop-blur-md">
                <i data-lucide="sparkles" class="w-3.5 h-3.5 text-takalarGold-400"></i>
                <span>Pengalaman Digital Terpadu</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-black text-white tracking-tight">
                Dirancang Khusus untuk Setiap Peran Sekolah
            </h2>
            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                Pilih peran di bawah ini untuk melihat fitur utama yang dirancang untuk mempermudah kegiatan akademik harian Anda.
            </p>

            <!-- Role Selector Pill Switcher -->
            <div class="flex flex-wrap items-center justify-center gap-2 pt-4">
                <button onclick="switchRoleShowcase('student')" id="btn-role-student" class="role-switch-btn px-4 py-2 rounded-xl text-xs font-bold transition-all bg-brand-600 text-white shadow-[0_0_20px_rgba(37,99,235,0.45)] border border-white/20">
                    👨‍🎓 Siswa Mandiri
                </button>
                <button onclick="switchRoleShowcase('teacher')" id="btn-role-teacher" class="role-switch-btn px-4 py-2 rounded-xl text-xs font-bold transition-all bg-white/10 text-slate-300 hover:bg-white/15 border border-white/15 backdrop-blur-md">
                    👨‍🏫 Dewan Guru
                </button>
                <button onclick="switchRoleShowcase('parent')" id="btn-role-parent" class="role-switch-btn px-4 py-2 rounded-xl text-xs font-bold transition-all bg-white/10 text-slate-300 hover:bg-white/15 border border-white/15 backdrop-blur-md">
                    👨‍👩‍👦 Orang Tua / Wali
                </button>
                <button onclick="switchRoleShowcase('admin')" id="btn-role-admin" class="role-switch-btn px-4 py-2 rounded-xl text-xs font-bold transition-all bg-white/10 text-slate-300 hover:bg-white/15 border border-white/15 backdrop-blur-md">
                    🏛️ Tata Usaha / Admin
                </button>
            </div>
        </div>

        <!-- Dynamic Role Content Card (Dark Liquid Glass) -->
        <div class="liquid-glass-dark rounded-3xl p-6 sm:p-8 border border-white/15 shadow-2xl">
            <!-- 1. Student Content -->
            <div id="role-panel-student" class="role-panel grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-5 rounded-2xl bg-white/[0.05] border border-white/10 space-y-2 hover:bg-white/[0.08] transition-all text-white">
                    <div class="w-10 h-10 rounded-xl bg-sky-500/20 text-sky-300 border border-sky-400/30 flex items-center justify-center font-bold">
                        <i data-lucide="book-open" class="w-5 h-5"></i>
                    </div>
                    <h4 class="font-extrabold text-sm text-white">16 Sesi Pembelajaran & Modul</h4>
                    <p class="text-xs text-slate-300 leading-relaxed">Akses modul PDF, materi praktikum, silabus, dan presensi per pertemuan yang terstruktur rapi.</p>
                </div>
                <div class="p-5 rounded-2xl bg-white/[0.05] border border-white/10 space-y-2 hover:bg-white/[0.08] transition-all text-white">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 flex items-center justify-center font-bold">
                        <i data-lucide="message-circle" class="w-5 h-5"></i>
                    </div>
                    <h4 class="font-extrabold text-sm text-white">Konsultasi Langsung WhatsApp</h4>
                    <p class="text-xs text-slate-300 leading-relaxed">Hubungi wali kelas atau guru mapel secara langsung dengan identitas & topik pertanyaan otomatis.</p>
                </div>
                <div class="p-5 rounded-2xl bg-white/[0.05] border border-white/10 space-y-2 hover:bg-white/[0.08] transition-all text-white">
                    <div class="w-10 h-10 rounded-xl bg-amber-500/20 text-takalarGold-300 border border-amber-400/30 flex items-center justify-center font-bold">
                        <i data-lucide="printer" class="w-5 h-5"></i>
                    </div>
                    <h4 class="font-extrabold text-sm text-white">Cetak Rapor Digital Resmi</h4>
                    <p class="text-xs text-slate-300 leading-relaxed">Unduh lembar rapor resmi semester ganjil lengkap dengan kop sekolah, rekap nilai, dan pengesahan.</p>
                </div>
            </div>

            <!-- 2. Teacher Content -->
            <div id="role-panel-teacher" class="role-panel hidden grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-5 rounded-2xl bg-white/[0.05] border border-white/10 space-y-2 hover:bg-white/[0.08] transition-all text-white">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 flex items-center justify-center font-bold">
                        <i data-lucide="user-check" class="w-5 h-5"></i>
                    </div>
                    <h4 class="font-extrabold text-sm text-white">Presensi Kelas Cepat</h4>
                    <p class="text-xs text-slate-300 leading-relaxed">Sistem checklist presensi pertemuan 1–16 dengan opsi Hadir, Izin, Sakit, atau Alpa hanya dalam beberapa detik.</p>
                </div>
                <div class="p-5 rounded-2xl bg-white/[0.05] border border-white/10 space-y-2 hover:bg-white/[0.08] transition-all text-white">
                    <div class="w-10 h-10 rounded-xl bg-indigo-500/20 text-indigo-300 border border-indigo-400/30 flex items-center justify-center font-bold">
                        <i data-lucide="check-square" class="w-5 h-5"></i>
                    </div>
                    <h4 class="font-extrabold text-sm text-white">Koreksi & Bobot Kontrak Belajar</h4>
                    <p class="text-xs text-slate-300 leading-relaxed">Atur mandiri persentase penilaian (Tugas, Kuis, UTS, UAS) dan berikan skor serta umpan balik kepada siswa.</p>
                </div>
                <div class="p-5 rounded-2xl bg-white/[0.05] border border-white/10 space-y-2 hover:bg-white/[0.08] transition-all text-white">
                    <div class="w-10 h-10 rounded-xl bg-sky-500/20 text-sky-300 border border-sky-400/30 flex items-center justify-center font-bold">
                        <i data-lucide="clipboard-check" class="w-5 h-5"></i>
                    </div>
                    <h4 class="font-extrabold text-sm text-white">Presensi Mandiri GPS Dewan Guru</h4>
                    <p class="text-xs text-slate-300 leading-relaxed">Catat kehadiran harian dewan guru dengan geotagging radius sekolah dan riwayat jam masuk-pulang.</p>
                </div>
            </div>

            <!-- 3. Parent Content -->
            <div id="role-panel-parent" class="role-panel hidden grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-5 rounded-2xl bg-white/[0.05] border border-white/10 space-y-2 hover:bg-white/[0.08] transition-all text-white">
                    <div class="w-10 h-10 rounded-xl bg-purple-500/20 text-purple-300 border border-purple-400/30 flex items-center justify-center font-bold">
                        <i data-lucide="heart" class="w-5 h-5"></i>
                    </div>
                    <h4 class="font-extrabold text-sm text-white">Pemantauan Presensi Anak</h4>
                    <p class="text-xs text-slate-300 leading-relaxed">Orang tua dapat memantau secara real-time apakah anak hadir, izin, sakit, atau tidak masuk sekolah.</p>
                </div>
                <div class="p-5 rounded-2xl bg-white/[0.05] border border-white/10 space-y-2 hover:bg-white/[0.08] transition-all text-white">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 flex items-center justify-center font-bold">
                        <i data-lucide="award" class="w-5 h-5"></i>
                    </div>
                    <h4 class="font-extrabold text-sm text-white">Transparansi Nilai & Tugas</h4>
                    <p class="text-xs text-slate-300 leading-relaxed">Lihat perkembangan nilai akademik seluruh mata pelajaran dan tugas yang telah diselesaikan anak.</p>
                </div>
                <div class="p-5 rounded-2xl bg-white/[0.05] border border-white/10 space-y-2 hover:bg-white/[0.08] transition-all text-white">
                    <div class="w-10 h-10 rounded-xl bg-sky-500/20 text-sky-300 border border-sky-400/30 flex items-center justify-center font-bold">
                        <i data-lucide="phone-call" class="w-5 h-5"></i>
                    </div>
                    <h4 class="font-extrabold text-sm text-white">Komunikasi Wali Kelas</h4>
                    <p class="text-xs text-slate-300 leading-relaxed">Akses cepat nomor WhatsApp resmi wali kelas untuk konsultasi perkembangan karakter putra-putri.</p>
                </div>
            </div>

            <!-- 4. Admin Content -->
            <div id="role-panel-admin" class="role-panel hidden grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-5 rounded-2xl bg-white/[0.05] border border-white/10 space-y-2 hover:bg-white/[0.08] transition-all text-white">
                    <div class="w-10 h-10 rounded-xl bg-amber-500/20 text-takalarGold-300 border border-amber-400/30 flex items-center justify-center font-bold">
                        <i data-lucide="users" class="w-5 h-5"></i>
                    </div>
                    <h4 class="font-extrabold text-sm text-white">Master Data Akun & Siswa</h4>
                    <p class="text-xs text-slate-300 leading-relaxed">Kelola ratusan akun siswa, guru, rombel kelas, serta sinkronisasi nomor WhatsApp kontak guru secara real-time.</p>
                </div>
                <div class="p-5 rounded-2xl bg-white/[0.05] border border-white/10 space-y-2 hover:bg-white/[0.08] transition-all text-white">
                    <div class="w-10 h-10 rounded-xl bg-rose-500/20 text-rose-300 border border-rose-400/30 flex items-center justify-center font-bold">
                        <i data-lucide="newspaper" class="w-5 h-5"></i>
                    </div>
                    <h4 class="font-extrabold text-sm text-white">Mading Digital & CMS Berita</h4>
                    <p class="text-xs text-slate-300 leading-relaxed">Publikasikan pengumuman PPDB, artikel prestasi sekolah, dan agenda kegiatan langsung ke portal publik.</p>
                </div>
                <div class="p-5 rounded-2xl bg-white/[0.05] border border-white/10 space-y-2 hover:bg-white/[0.08] transition-all text-white">
                    <div class="w-10 h-10 rounded-xl bg-teal-500/20 text-teal-300 border border-teal-400/30 flex items-center justify-center font-bold">
                        <i data-lucide="activity" class="w-5 h-5"></i>
                    </div>
                    <h4 class="font-extrabold text-sm text-white">Monitoring Presensi Guru Real-Time</h4>
                    <p class="text-xs text-slate-300 leading-relaxed">Pantau ketertiban absensi seluruh guru dan tenaga pendidik setiap hari kerja dengan radius GPS akurat.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. 12 PROGRAM KEAHLIAN BENTO SLIDER CAROUSEL (DARK LIQUID GLASS) -->
    <section id="jurusan" class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center max-w-2xl mx-auto space-y-2.5 mb-10">
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand-500/15 border border-brand-400/30 text-sky-300 text-[11px] font-mono font-bold uppercase tracking-wider backdrop-blur-md">
                <i data-lucide="layers" class="w-3.5 h-3.5 text-takalarGold-400"></i>
                <span>Kurikulum Vokasi Industri</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-black text-white tracking-tight">
                12 Program Keahlian Unggulan
            </h2>
            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                Dirancang untuk memenuhi kebutuhan ketenagakerjaan sektor industri maritim, teknologi telekomunikasi, rekayasa mesin, hingga kesehatan masyarakat.
            </p>
        </div>

        <?php
        $slidesData = [
            0 => [
                'cluster' => 'Kemaritiman & Kelautan',
                'icon' => 'anchor',
                'badge' => 'bg-sky-500/20 text-sky-300 border-sky-400/30',
                'short' => 'Kemaritiman',
                'items' => [
                    ['title' => 'Nautika Kapal Penangkap Ikan', 'code' => 'NKPI', 'desc' => 'Navigasi kompas, radar maritim, teknik olah gerak kapal penangkap ikan, dan regulasi keselamatan laut internasional (SOLAS).'],
                    ['title' => 'Agribisnis Perikanan Air Tawar', 'code' => 'APAT', 'desc' => 'Teknologi bioflok modern, pembenihan dan pembesaran ikan ekonomis tinggi, serta formulasi pakan ramah lingkungan.'],
                    ['title' => 'Agribisnis Perikanan', 'code' => 'AGRI-IKAN', 'desc' => 'Manajemen budidaya komoditas pesisir, teknik pasca-panen olahan laut Galesong, dan pemasaran produk maritim.'],
                ]
            ],
            1 => [
                'cluster' => 'Teknologi Informasi & Rancang Bangun',
                'icon' => 'network',
                'badge' => 'bg-indigo-500/20 text-indigo-300 border-indigo-400/30',
                'short' => 'Teknologi & Desain',
                'items' => [
                    ['title' => 'Teknik Komputer dan Jaringan (TKJ)', 'code' => 'TKJ', 'desc' => 'Keamanan siber, konfigurasi firewall Mikrotik/Cisco, VPN tunneling, perakitan perangkat keras, dan topologi WAN.'],
                    ['title' => 'Teknik Jaringan Komputer & Telekomunikasi', 'code' => 'TJKT', 'desc' => 'Administrasi server Linux, penyambungan fiber optic FTTH, arsitektur cloud AWS/GCP, dan infrastruktur transmisi data.'],
                    ['title' => 'Desain Pemodelan & Informasi Bangunan (DPIB)', 'code' => 'DPIB', 'desc' => 'Perancangan arsitektur CAD 2D/3D, pemodelan BIM Revit, perhitungan estimasi volume RAB, dan survei pemetaan kontur tanah.'],
                ]
            ],
            2 => [
                'cluster' => 'Teknik Rekayasa Mesin & Otomotif',
                'icon' => 'wrench',
                'badge' => 'bg-amber-500/20 text-takalarGold-300 border-amber-400/30',
                'short' => 'Mesin & Otomotif',
                'items' => [
                    ['title' => 'Teknik Otomotif', 'code' => 'OTO', 'desc' => 'Diagnostik engine scan komputerisasi, analisis emisi gas buang, perbaikan sistem transmisi hidraulis dan mekanikal alat berat.'],
                    ['title' => 'Teknik Kendaraan Ringan', 'code' => 'TKR', 'desc' => 'Perawatan berkala mesin mobil bensin/diesel EFI, sistem kelistrikan bodi, pengereman ABS, dan overhaul motor bakar.'],
                    ['title' => 'Teknik Sepeda Motor', 'code' => 'TSM', 'desc' => 'Tune-up injeksi PGM-FI, diagnosis kelistrikan modul ECU, servis transmisi CVT matic, dan manajemen bengkel resmi APM.'],
                ]
            ],
            3 => [
                'cluster' => 'Layanan Kesehatan & Hospitality Pariwisata',
                'icon' => 'heart-pulse',
                'badge' => 'bg-rose-500/20 text-rose-300 border-rose-400/30',
                'short' => 'Kesehatan & Hotel',
                'items' => [
                    ['title' => 'Layanan Kesehatan', 'code' => 'KES', 'desc' => 'Pemeriksaan tanda vital dasar, edukasi higienitas sanitasi lingkungan, administrasi farmasi, dan pertolongan pertama (P3K).'],
                    ['title' => 'Layanan Penunjang Keperawatan & Caregiving', 'code' => 'KEP-CARE', 'desc' => 'Pendampingan kebutuhan dasar lansia dan pasien rawat inap, etika keperawatan profesional, serta pemenuhan nutrisi terapi.'],
                    ['title' => 'Perhotelan & Pariwisata', 'code' => 'HOTEL', 'desc' => 'Standar operasional front office, tata graha (housekeeping), food & beverage service berstandar hotel bintang, dan public speaking.'],
                ]
            ],
        ];
        ?>

        <!-- Carousel Toolbar: Cluster Tabs & Navigation Controls -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            
            <!-- Quick Cluster Tabs -->
            <div class="flex items-center gap-2 overflow-x-auto pb-1 custom-scrollbar">
                <?php foreach ($slidesData as $idx => $s): ?>
                    <button onclick="goToJurusanSlide(<?= $idx ?>)" id="btn-jurusan-tab-<?= $idx ?>" class="jurusan-tab-btn px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 shrink-0 <?= $idx === 0 ? 'bg-sky-500/25 text-sky-300 border border-sky-400/40 shadow-sm' : 'bg-white/[0.06] text-slate-300 hover:text-white border border-white/10' ?>">
                        <i data-lucide="<?= $s['icon'] ?>" class="w-3.5 h-3.5 text-takalarGold-400"></i>
                        <span><?= $s['short'] ?> (3)</span>
                    </button>
                <?php endforeach; ?>
            </div>

            <!-- Slide Navigation Controls (Tombol Kiri / Kanan & Dots) -->
            <div class="flex items-center gap-3 self-end md:self-auto shrink-0">
                
                <!-- Tombol Kiri (<) -->
                <button onclick="prevJurusanSlide()" class="btn-press w-10 h-10 rounded-2xl bg-white/10 hover:bg-sky-500/25 hover:text-sky-300 text-white border border-white/15 flex items-center justify-center transition-all shadow-md group" title="Program Sebelumnya">
                    <i data-lucide="chevron-left" class="w-5 h-5 group-hover:-translate-x-0.5 transition-transform"></i>
                </button>

                <!-- Indicator Dots & Counter -->
                <div class="flex items-center gap-2 px-3.5 py-2 rounded-2xl bg-white/[0.06] border border-white/10 backdrop-blur-md">
                    <span id="jurusan-counter-label" class="text-[11px] font-mono font-bold text-slate-300">1 / 4</span>
                    <div class="flex items-center gap-1.5 ml-1">
                        <?php for ($i = 0; $i < 4; $i++): ?>
                            <button onclick="goToJurusanSlide(<?= $i ?>)" id="jurusan-dot-<?= $i ?>" class="jurusan-dot w-2 h-2 rounded-full transition-all <?= $i === 0 ? 'w-5 bg-sky-400' : 'bg-white/20 hover:bg-white/40' ?>" title="Ke Slide <?= $i + 1 ?>"></button>
                        <?php endfor; ?>
                    </div>
                </div>

                <!-- Tombol Kanan (>) -->
                <button onclick="nextJurusanSlide()" class="btn-press w-10 h-10 rounded-2xl bg-white/10 hover:bg-sky-500/25 hover:text-sky-300 text-white border border-white/15 flex items-center justify-center transition-all shadow-md group" title="Program Berikutnya">
                    <i data-lucide="chevron-right" class="w-5 h-5 group-hover:translate-x-0.5 transition-transform"></i>
                </button>

            </div>
        </div>

        <!-- Carousel Content Slides Container (Hanya 3 Ditampilkan Bergantian) -->
        <div id="jurusan-carousel-container" class="relative overflow-hidden min-h-[380px] transition-all duration-300" onmouseenter="pauseJurusanAutoPlay()" onmouseleave="resumeJurusanAutoPlay()" ontouchstart="pauseJurusanAutoPlay()" ontouchend="resumeJurusanAutoPlay()">
            
            <?php foreach ($slidesData as $idx => $s): ?>
                <div id="jurusan-slide-<?= $idx ?>" class="jurusan-slide space-y-4 <?= $idx === 0 ? 'slide-active' : 'slide-hidden' ?>">
                    
                    <!-- Cluster Label Header -->
                    <div class="flex items-center justify-between pb-2 border-b border-white/10">
                        <div class="flex items-center gap-2.5">
                            <i data-lucide="<?= $s['icon'] ?>" class="w-4 h-4 text-sky-400"></i>
                            <h3 class="text-sm font-black text-white uppercase tracking-wider"><?= $s['cluster'] ?></h3>
                        </div>
                        <span class="text-[10px] font-mono font-bold px-2.5 py-0.5 rounded-lg border <?= $s['badge'] ?>">
                            3 Program Keahlian
                        </span>
                    </div>

                    <!-- 3 Cards Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php foreach ($s['items'] as $m): ?>
                            <div class="liquid-glass-dark p-6 rounded-3xl flex flex-col justify-between border border-white/15 hover:border-sky-400/50 text-white hover:bg-white/[0.08] transition-all group shadow-xl">
                                <div>
                                    <div class="flex items-center justify-between mb-3.5">
                                        <span class="font-mono text-[10px] font-black px-2.5 py-1 rounded-xl bg-white/10 text-takalarGold-300 border border-white/15 shadow-inner">
                                            <?= $m['code'] ?>
                                        </span>
                                        <span class="text-[10px] text-emerald-400 font-bold flex items-center gap-1 drop-shadow-[0_0_8px_rgba(52,211,153,0.3)]">
                                            <i data-lucide="check-circle" class="w-3.5 h-3.5"></i>
                                            <span>Siap Kerja & Kuliah</span>
                                        </span>
                                    </div>
                                    <h4 class="font-extrabold text-sm sm:text-base text-white leading-snug mb-2.5 group-hover:text-sky-300 transition-colors">
                                        <?= htmlspecialchars($m['title']) ?>
                                    </h4>
                                    <p class="text-xs text-slate-300 leading-relaxed">
                                        <?= htmlspecialchars($m['desc']) ?>
                                    </p>
                                </div>
                                <div class="pt-4 mt-4 border-t border-white/10 flex items-center justify-between text-[11px] font-bold text-sky-400 group-hover:translate-x-1 transition-transform">
                                    <span class="text-slate-400 font-normal">Kurikulum Merdeka SMK</span>
                                    <span class="flex items-center gap-1 font-bold text-takalarGold-400">
                                        <span>Lihat Silabus</span>
                                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                </div>
            <?php endforeach; ?>

        </div>

    </section>

    <!-- 6. SAMBUTAN PIMPINAN SEKOLAH (SEAMLESS DARK LIQUID GLASS) -->
    <?php $pm = $principalMessage ?? principalMessage(); ?>
    <section id="profil" class="py-20 border-y border-white/10 bg-white/[0.02] text-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-4 flex flex-col items-center text-center p-7 rounded-3xl liquid-glass-dark border border-white/15 shadow-2xl">
                    <?php if (!empty($pm['photo_display_url'])): ?>
                        <img src="<?= htmlspecialchars($pm['photo_display_url']) ?>" alt="<?= htmlspecialchars($pm['principal_name']) ?>" class="w-32 h-32 rounded-3xl object-cover shadow-[0_0_30px_rgba(37,99,235,0.35)] border border-white/20 mb-4">
                    <?php else: ?>
                        <div class="w-32 h-32 rounded-3xl bg-gradient-to-tr from-brand-900 via-brand-800 to-sky-700 text-takalarGold-400 flex items-center justify-center font-black text-3xl shadow-[0_0_30px_rgba(37,99,235,0.35)] border border-white/20 mb-4">
                            KS
                        </div>
                    <?php endif; ?>
                    <h4 class="font-extrabold text-sm text-white leading-tight"><?= htmlspecialchars($pm['principal_name']) ?></h4>
                    <p class="text-xs text-takalarGold-400 font-bold mt-1"><?= htmlspecialchars($pm['principal_title'] ?? 'Kepala UPT SMK Negeri 1 Takalar') ?></p>
                    <p class="text-[10px] text-slate-400 font-mono mt-0.5">NIP: <?= htmlspecialchars($pm['principal_nip']) ?></p>
                </div>
                <div class="lg:col-span-8 space-y-4">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-500/15 text-sky-300 text-[11px] font-mono font-bold uppercase tracking-wider border border-brand-400/30 backdrop-blur-md">
                            <i data-lucide="message-square" class="w-3.5 h-3.5 text-takalarGold-400"></i>
                            <span>Amanat Pimpinan Sekolah</span>
                        </div>
                        <?php if (!empty($currentUser) && $currentUser['role'] === 'ADMIN'): ?>
                            <a href="index.php?page=admin_cms&tab=principal" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-500/20 text-takalarGold-300 hover:text-white hover:bg-amber-500/30 text-[11px] font-bold border border-amber-400/30 transition-all shadow-sm group" title="Kelola sambutan dan foto kepala sekolah di CMS">
                                <i data-lucide="edit-3" class="w-3 h-3 text-takalarGold-400 group-hover:scale-110 transition-transform"></i>
                                <span>Edit Bagian Ini</span>
                            </a>
                        <?php endif; ?>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-black tracking-tight text-white leading-tight">
                        <?= htmlspecialchars($pm['speech_title']) ?>
                    </h2>
                    <?php 
                    $paragraphs = preg_split('/\r\n\r\n|\n\n/', trim($pm['speech_content'] ?? ''));
                    foreach ($paragraphs as $para): 
                        if (empty(trim($para))) continue;
                    ?>
                        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed text-justify">
                            <?= nl2br(htmlspecialchars($para)) ?>
                        </p>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. BERITA & PENGUMUMAN CMS (DARK LIQUID GLASS DENGAN COVER & LAMPIRAN) -->
    <section id="berita" class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <span class="text-[10px] font-mono text-takalarGold-400 uppercase tracking-widest font-bold block mb-1">Mading Sekolah Digital</span>
                <h2 class="text-2xl sm:text-3xl font-black text-white tracking-tight">Warta & Pengumuman Terbaru</h2>
                <p class="text-xs text-slate-300 mt-1">Informasi resmi kegiatan, prestasi vokasi, dan surat edaran sekolah SMKN 1 Takalar.</p>
            </div>
            <a href="index.php?page=login" class="text-xs font-bold text-sky-400 hover:text-sky-300 flex items-center gap-1.5 self-start sm:self-auto group">
                <span>Arsip Pengumuman Lengkap</span>
                <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
            </a>
        </div>

        <?php if (!empty($posts)): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($posts as $p): ?>
                    <article onclick="openLandingNewsModal(<?= htmlspecialchars(json_encode($p)) ?>)" class="liquid-glass-dark rounded-3xl overflow-hidden flex flex-col justify-between border border-white/15 hover:border-sky-400/50 text-white hover:bg-white/[0.08] transition-all group shadow-xl cursor-pointer">
                        
                        <!-- Cover Image / Fallback Header -->
                        <div class="relative w-full h-48 bg-slate-900/80 overflow-hidden border-b border-white/10">
                            <?php if (!empty($p['cover_image_url'])): ?>
                                <img src="<?= htmlspecialchars($p['cover_image_url']) ?>" alt="<?= htmlspecialchars($p['title']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" onerror="this.classList.add('hidden'); if(this.nextElementSibling) this.nextElementSibling.classList.remove('hidden');">
                                <div class="hidden w-full h-full bg-gradient-to-br from-brand-900/50 via-slate-900 to-indigo-950/60 flex flex-col items-center justify-center p-6 text-center space-y-2">
                                    <div class="w-12 h-12 rounded-2xl bg-white/10 border border-white/15 flex items-center justify-center text-takalarGold-400 shadow-inner">
                                        <i data-lucide="<?= $p['category'] === 'ANNOUNCEMENT' ? 'bell' : ($p['category'] === 'AGENDA' ? 'calendar' : 'newspaper') ?>" class="w-6 h-6"></i>
                                    </div>
                                    <span class="text-[10px] font-mono text-slate-400 uppercase tracking-widest">Portal Informasi SMKN 1 Takalar</span>
                                </div>
                            <?php else: ?>
                                <div class="w-full h-full bg-gradient-to-br from-brand-900/50 via-slate-900 to-indigo-950/60 flex flex-col items-center justify-center p-6 text-center space-y-2">
                                    <div class="w-12 h-12 rounded-2xl bg-white/10 border border-white/15 flex items-center justify-center text-takalarGold-400 shadow-inner">
                                        <i data-lucide="<?= $p['category'] === 'ANNOUNCEMENT' ? 'bell' : ($p['category'] === 'AGENDA' ? 'calendar' : 'newspaper') ?>" class="w-6 h-6"></i>
                                    </div>
                                    <span class="text-[10px] font-mono text-slate-400 uppercase tracking-widest">Portal Informasi SMKN 1 Takalar</span>
                                </div>
                            <?php endif; ?>

                            <!-- Floating Category Badge -->
                            <div class="absolute top-3 left-3">
                                <span class="px-2.5 py-1 rounded-xl font-bold uppercase text-[10px] backdrop-blur-md shadow-md <?= $p['category'] === 'ANNOUNCEMENT' ? 'bg-amber-500/80 text-white border border-amber-300/40' : 'bg-brand-600/80 text-white border border-sky-300/40' ?>">
                                    <?= htmlspecialchars($p['category']) ?>
                                </span>
                            </div>

                            <!-- Floating Date -->
                            <div class="absolute top-3 right-3">
                                <span class="px-2.5 py-1 rounded-xl font-mono text-[10px] text-slate-200 bg-black/60 backdrop-blur-md border border-white/15">
                                    <?= date('d M Y', strtotime($p['published_at'] ?? $p['created_at'])) ?>
                                </span>
                            </div>
                        </div>

                        <!-- Content Body -->
                        <div class="p-6 space-y-3 flex-1 flex flex-col justify-between">
                            <div class="space-y-2">
                                <h3 class="font-extrabold text-sm text-white leading-snug line-clamp-2 group-hover:text-sky-300 transition-colors">
                                    <?= htmlspecialchars($p['title']) ?>
                                </h3>
                                <p class="text-xs text-slate-300 leading-relaxed line-clamp-3">
                                    <?= htmlspecialchars($p['excerpt'] ?: strip_tags($p['content'])) ?>
                                </p>
                            </div>

                            <!-- Lampiran Indicator -->
                            <?php if (!empty($p['attachment_url'])): ?>
                                <div class="pt-2">
                                    <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-sky-500/15 border border-sky-400/30 text-sky-300 text-[11px] font-bold group-hover:bg-sky-500/25 transition-colors max-w-full truncate">
                                        <i data-lucide="paperclip" class="w-3.5 h-3.5 text-sky-400 shrink-0"></i>
                                        <span class="truncate">Lampiran: <?= htmlspecialchars($p['attachment_name'] ?: 'Dokumen.pdf') ?></span>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Meta Footer -->
                            <div class="pt-3 border-t border-white/10 flex items-center justify-between text-[11px] text-slate-400 mt-2">
                                <span class="flex items-center gap-1.5">
                                    <i data-lucide="user" class="w-3.5 h-3.5 text-sky-400"></i>
                                    <span><?= htmlspecialchars($p['author_name'] ?? 'Admin TU') ?></span>
                                </span>
                                <span class="flex items-center gap-1 text-takalarGold-400 font-bold group-hover:translate-x-0.5 transition-transform">
                                    <span>Baca Lengkap</span>
                                    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                                </span>
                            </div>
                        </div>

                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="p-12 text-center text-xs text-slate-400 liquid-glass-dark rounded-3xl border border-white/15 space-y-2">
                <i data-lucide="newspaper" class="w-8 h-8 mx-auto text-slate-500"></i>
                <p>Belum ada pengumuman yang dipublikasikan saat ini.</p>
            </div>
        <?php endif; ?>
    </section>

    <!-- 8. KALENDER AKADEMIK & AGENDA PENDIDIKAN (DARK LIQUID GLASS) -->
    <section id="kalender" class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 border-t border-white/10">
        
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
            <div class="space-y-2 max-w-2xl">
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 text-[11px] font-mono font-bold uppercase tracking-wider backdrop-blur-md">
                    <i data-lucide="calendar" class="w-3.5 h-3.5 text-emerald-400"></i>
                    <span>Agenda & Kalender Pendidikan</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-black text-white tracking-tight">
                    Kalender Akademik TA <?= htmlspecialchars($calendarSettings['academic_year'] ?? '2026/2027') ?>
                </h2>
                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                    Jadwal resmi pembelajaran teori & praktikum 16 sesi, pekan asesmen (PTS/PAS), pelepasan PKL industri maritim, hingga pembagian rapor dan libur semester SMKN 1 Takalar.
                </p>
            </div>

            <!-- Download Official PDF Button -->
            <div class="flex flex-wrap items-center gap-3">
                <?php if (!empty($calendarSettings['pdf_download_url'])): ?>
                    <a href="<?= htmlspecialchars($calendarSettings['pdf_download_url']) ?>" target="_blank" download class="btn-press px-5 py-3 rounded-2xl bg-gradient-to-r from-emerald-600 via-teal-600 to-sky-600 hover:from-emerald-500 hover:to-sky-500 text-white text-xs font-black shadow-[0_10px_25px_-5px_rgba(16,185,129,0.4)] flex items-center gap-2 border border-emerald-400/30 transition-all">
                        <i data-lucide="download-cloud" class="w-4 h-4 text-takalarGold-400"></i>
                        <span>Unduh Dokumen Kalender Resmi (PDF)</span>
                    </a>
                <?php else: ?>
                    <div class="px-4 py-2.5 rounded-2xl bg-white/[0.06] border border-white/10 text-xs text-slate-300 flex items-center gap-2 backdrop-blur-md">
                        <i data-lucide="check-circle" class="w-4 h-4 text-emerald-400"></i>
                        <span>Kalender Terverifikasi Sistem</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Month Filter Tabs -->
        <div class="flex items-center gap-2 overflow-x-auto pb-4 custom-scrollbar mb-8">
            <button onclick="filterLandingCalendar('ALL')" class="landing-cal-tab px-4 py-2 rounded-xl text-xs font-bold transition-all bg-emerald-500/25 text-emerald-300 border border-emerald-400/40 shadow-sm shrink-0" data-month="ALL">
                Semua Agenda (<?= count($calendarEvents) ?>)
            </button>
            <?php
            $monthsMap = [
                '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
                '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
                '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
                '04' => 'April', '05' => 'Mei', '06' => 'Juni'
            ];
            foreach ($monthsMap as $mNum => $mName):
            ?>
                <button onclick="filterLandingCalendar('<?= $mNum ?>')" class="landing-cal-tab px-3.5 py-2 rounded-xl text-xs font-bold transition-all bg-white/[0.06] text-slate-300 hover:text-white border border-white/10 shrink-0" data-month="<?= $mNum ?>">
                    <?= $mName ?>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Calendar Events Grid (Dark Liquid Glass) -->
        <?php if (!empty($calendarEvents)): ?>
            <div id="landing-cal-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                <?php foreach ($calendarEvents as $ev): 
                    $catColor = match($ev['category']) {
                        'EXAM' => 'bg-sky-500/20 text-sky-300 border-sky-400/30',
                        'HOLIDAY' => 'bg-rose-500/20 text-rose-300 border-rose-400/30',
                        'VOCATIONAL' => 'bg-emerald-500/20 text-emerald-300 border-emerald-400/30',
                        'ACTIVITY' => 'bg-amber-500/20 text-takalarGold-300 border-amber-400/30',
                        default => 'bg-indigo-500/20 text-indigo-300 border-indigo-400/30',
                    };

                    $catName = match($ev['category']) {
                        'EXAM' => 'Ujian & Asesmen',
                        'HOLIDAY' => 'Libur Semester',
                        'VOCATIONAL' => 'Vokasi & PKL / UKK',
                        'ACTIVITY' => 'Aktivitas Sekolah',
                        default => 'Akademik & KBM',
                    };

                    $mCode = date('m', strtotime($ev['start_date']));
                    $dayStart = date('d', strtotime($ev['start_date']));
                    $monStart = strtoupper(date('M', strtotime($ev['start_date'])));

                    $dateRangeLabel = date('d M Y', strtotime($ev['start_date']));
                    if (!empty($ev['end_date']) && $ev['end_date'] !== $ev['start_date']) {
                        $dateRangeLabel .= ' s.d ' . date('d M Y', strtotime($ev['end_date']));
                    }
                ?>
                    <div class="landing-cal-card liquid-glass-dark p-5 rounded-3xl border border-white/15 hover:border-emerald-400/40 text-white transition-all hover:bg-white/[0.08] shadow-xl space-y-4 flex flex-col justify-between"
                         data-month="<?= $mCode ?>">
                        
                        <div class="space-y-3">
                            <div class="flex items-start justify-between gap-3">
                                <div class="px-3.5 py-2 rounded-2xl bg-white/10 border border-white/15 flex flex-col items-center justify-center shrink-0 text-center shadow-inner">
                                    <span class="text-base font-black text-white leading-tight font-mono"><?= $dayStart ?></span>
                                    <span class="text-[9px] font-bold text-takalarGold-400 uppercase font-mono tracking-wider"><?= $monStart ?></span>
                                </div>

                                <div class="flex flex-col items-end gap-1.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border <?= $catColor ?>">
                                        <?= $catName ?>
                                    </span>
                                    <span class="text-[10px] font-mono text-slate-400 flex items-center gap-1">
                                        <i data-lucide="clock" class="w-3 h-3 text-sky-400"></i>
                                        <span><?= $dateRangeLabel ?></span>
                                    </span>
                                </div>
                            </div>

                            <div class="space-y-1.5">
                                <h4 class="font-extrabold text-sm text-white leading-snug">
                                    <?= htmlspecialchars($ev['title']) ?>
                                </h4>
                                <p class="text-xs text-slate-300 leading-relaxed line-clamp-3">
                                    <?= htmlspecialchars($ev['description'] ?? 'Agenda kegiatan resmi SMKN 1 Takalar.') ?>
                                </p>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-white/10 flex items-center justify-between text-[11px] text-slate-400">
                            <span class="flex items-center gap-1.5">
                                <i data-lucide="users" class="w-3.5 h-3.5 text-takalarGold-400"></i>
                                <span>Sasaran: <strong><?= $ev['target_audience'] === 'ALL' ? 'Semua Sivitas' : ($ev['target_audience'] === 'GRADE_12' ? 'Khusus Kelas XII' : ($ev['target_audience'] === 'TEACHER' ? 'Dewan Guru' : 'Seluruh Siswa')) ?></strong></span>
                            </span>
                            <span class="text-[10px] font-mono text-emerald-400 font-bold">Resmi</span>
                        </div>

                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Empty Month Message -->
            <div id="landing-cal-empty" class="hidden p-12 text-center text-xs text-slate-400 liquid-glass-dark rounded-3xl border border-white/15 space-y-2">
                <i data-lucide="calendar-x" class="w-8 h-8 mx-auto text-slate-500"></i>
                <p>Tidak ada agenda khusus pada bulan yang dipilih.</p>
                <button type="button" onclick="filterLandingCalendar('ALL')" class="px-3 py-1 bg-emerald-500/20 text-emerald-300 hover:bg-emerald-500/30 rounded-lg font-bold border border-emerald-400/30 text-xs">
                    Tampilkan Semua Agenda
                </button>
            </div>
        <?php else: ?>
            <div class="p-12 text-center text-xs text-slate-400 liquid-glass-dark rounded-3xl border border-white/15 space-y-2">
                <i data-lucide="calendar" class="w-8 h-8 mx-auto text-slate-500"></i>
                <p>Jadwal kalender akademik sedang disinkronkan oleh pihak kurikulum sekolah.</p>
            </div>
        <?php endif; ?>

    </section>

    <!-- 9. FOOTER RESMI SEKOLAH (SEAMLESS MIDNIGHT GLASS) -->
    <footer id="kontak" class="bg-[#020610] text-white border-t border-white/10 pt-16 pb-8 text-xs relative z-10 backdrop-blur-3xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-12 border-b border-white/10">
                <div class="md:col-span-5 space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-white/10 p-1 border border-white/15 flex items-center justify-center shrink-0 backdrop-blur-md">
                            <img src="assets/img/logo_smkn1takalar.png" alt="Logo SMKN 1 Takalar" class="w-8 h-8 object-contain">
                        </div>
                        <div>
                            <h4 class="font-black text-sm uppercase tracking-tight text-white">SMK NEGERI 1 TAKALAR</h4>
                            <p class="text-[10px] text-takalarGold-400 font-mono">NPSN: 40301565 &bull; Terakreditasi "A"</p>
                        </div>
                    </div>
                    <p class="text-slate-300 text-[11px] leading-relaxed max-w-sm">
                        <?= htmlspecialchars($school['address']) ?>, Desa Boddia, Kec. Galesong, Kab. Takalar, Sulawesi Selatan 92254.
                    </p>
                </div>

                <div class="md:col-span-4 space-y-2">
                    <h5 class="font-bold text-slate-200 text-xs uppercase tracking-wider">Kontak & Informasi</h5>
                    <p class="text-slate-300 text-[11px] flex items-center gap-2"><i data-lucide="phone" class="w-3.5 h-3.5 text-takalarGold-400"></i> (0418) 2327105</p>
                    <p class="text-slate-300 text-[11px] flex items-center gap-2"><i data-lucide="mail" class="w-3.5 h-3.5 text-takalarGold-400"></i> smknegeri1takalar@gmail.com</p>
                    <p class="text-slate-300 text-[11px] flex items-center gap-2"><i data-lucide="globe" class="w-3.5 h-3.5 text-takalarGold-400"></i> www.smkn1takalar.sch.id</p>
                </div>

                <div class="md:col-span-3 space-y-2">
                    <h5 class="font-bold text-slate-200 text-xs uppercase tracking-wider">Akses Portal</h5>
                    <ul class="space-y-1.5 text-slate-400 text-[11px]">
                        <li><a href="index.php?page=login" class="hover:text-takalarGold-400 transition-colors">Login Dewan Guru</a></li>
                        <li><a href="index.php?page=login" class="hover:text-takalarGold-400 transition-colors">Login Siswa Mandiri</a></li>
                        <li><a href="index.php?page=login" class="hover:text-takalarGold-400 transition-colors">Portal Orang Tua</a></li>
                        <li><a href="index.php?page=login" class="hover:text-takalarGold-400 transition-colors">Tata Usaha & CMS</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 flex flex-wrap items-center justify-between gap-4 text-slate-400 text-[10px]">
                <p>&copy; 2026 UPT SMK Negeri 1 Takalar &bull; Seluruh Hak Cipta Dilindungi.</p>
                <p class="font-mono">Kurikulum Merdeka SMK &bull; Dapodik 627 Siswa</p>
            </div>
        </div>
    </footer>

    <!-- ==================== MODAL READING BERITA & LAMPIRAN ==================== -->
    <div id="modal-landing-news" class="fixed inset-0 bg-slate-950/85 backdrop-blur-md z-50 hidden items-center justify-center p-4">
        <div class="bg-[#0b1329] backdrop-blur-3xl rounded-3xl max-w-2xl w-full p-6 sm:p-8 space-y-5 text-white border border-white/20 shadow-[0_30px_90px_-20px_rgba(0,0,0,0.9)] max-h-[90vh] overflow-y-auto custom-scrollbar relative" style="background-color: #0b1329 !important; color: #ffffff !important; border: 1px solid rgba(255, 255, 255, 0.2) !important;">
            
            <div class="flex items-center justify-between pb-3 border-b border-white/10">
                <span id="news-modal-cat" class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-500/20 text-takalarGold-300 border border-amber-400/30 uppercase font-mono shadow-[0_0_12px_rgba(251,191,36,0.2)]">
                    Pengumuman
                </span>
                <button onclick="closeLandingNewsModal()" class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-slate-300 hover:text-white transition-all border border-white/15">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <!-- Cover Image Preview -->
            <div id="news-modal-cover-container" class="hidden w-full h-64 rounded-2xl overflow-hidden border border-white/15 shadow-inner bg-slate-900/60">
                <img id="news-modal-cover-img" src="" alt="Cover" class="w-full h-full object-cover">
            </div>

            <!-- Meta & Title -->
            <div class="space-y-2">
                <div class="flex flex-wrap items-center gap-4 text-slate-300 text-xs font-mono">
                    <span id="news-modal-date" class="flex items-center gap-1.5"><i data-lucide="calendar" class="w-3.5 h-3.5 text-sky-400"></i> -</span>
                    <span id="news-modal-author" class="flex items-center gap-1.5"><i data-lucide="user" class="w-3.5 h-3.5 text-takalarGold-400"></i> -</span>
                    <span id="news-modal-views" class="flex items-center gap-1.5"><i data-lucide="eye" class="w-3.5 h-3.5 text-emerald-400"></i> 0 views</span>
                </div>
                <h3 id="news-modal-title" class="text-xl sm:text-2xl font-black text-white leading-tight drop-shadow-sm"></h3>
            </div>

            <!-- Full Content -->
            <div id="news-modal-content" class="text-xs sm:text-sm text-slate-200 leading-relaxed space-y-3 whitespace-pre-line py-4 border-y border-white/10 font-normal">
            </div>

            <!-- Lampiran Download Box (Jika ada) -->
            <div id="news-modal-att-container" class="hidden p-4 rounded-2xl bg-sky-950/60 border border-sky-400/30 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-lg">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-sky-500/20 text-sky-300 border border-sky-400/30 flex items-center justify-center shrink-0">
                        <i data-lucide="file-text" class="w-5 h-5 text-takalarGold-400"></i>
                    </div>
                    <div>
                        <h5 class="text-xs font-bold text-white">Lampiran Dokumen Resmi</h5>
                        <p id="news-modal-att-name" class="text-[11px] text-sky-200 truncate max-w-xs font-mono"></p>
                    </div>
                </div>
                <a id="news-modal-att-btn" href="#" target="_blank" download class="btn-press px-4 py-2 rounded-xl bg-gradient-to-r from-sky-600 to-indigo-600 hover:from-sky-500 hover:to-indigo-500 text-white text-xs font-bold shadow-md shadow-sky-600/30 flex items-center justify-center gap-2 border border-sky-400/30 shrink-0">
                    <i data-lucide="download" class="w-3.5 h-3.5 text-takalarGold-400"></i>
                    <span>Unduh Berkas</span>
                </a>
            </div>

            <div class="flex justify-end pt-2">
                <button type="button" onclick="closeLandingNewsModal()" class="px-5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold border border-white/15 transition-all">
                    Tutup Bacaan
                </button>
            </div>

        </div>
    </div>

    <script>
        lucide.createIcons();

        // ================= 12 PROGRAM KEAHLIAN CAROUSEL SLIDER =================
        let currentJurusanSlide = 0;
        const totalJurusanSlides = 4;
        let jurusanAutoPlayInterval = null;

        function goToJurusanSlide(idx) {
            if (idx < 0) idx = totalJurusanSlides - 1;
            if (idx >= totalJurusanSlides) idx = 0;
            currentJurusanSlide = idx;

            for (let i = 0; i < totalJurusanSlides; i++) {
                const slide = document.getElementById('jurusan-slide-' + i);
                const tabBtn = document.getElementById('btn-jurusan-tab-' + i);
                const dot = document.getElementById('jurusan-dot-' + i);

                if (slide) {
                    if (i === idx) {
                        slide.classList.remove('slide-hidden');
                        slide.classList.add('slide-active');
                    } else {
                        slide.classList.remove('slide-active');
                        slide.classList.add('slide-hidden');
                    }
                }

                if (tabBtn) {
                    if (i === idx) {
                        tabBtn.className = 'jurusan-tab-btn px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 shrink-0 bg-sky-500/25 text-sky-300 border border-sky-400/40 shadow-[0_0_15px_rgba(56,189,248,0.2)]';
                    } else {
                        tabBtn.className = 'jurusan-tab-btn px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 shrink-0 bg-white/[0.06] text-slate-300 hover:text-white border border-white/10';
                    }
                }

                if (dot) {
                    if (i === idx) {
                        dot.className = 'jurusan-dot w-5 h-2 rounded-full transition-all bg-sky-400 shadow-[0_0_8px_rgba(56,189,248,0.6)]';
                    } else {
                        dot.className = 'jurusan-dot w-2 h-2 rounded-full transition-all bg-white/20 hover:bg-white/40';
                    }
                }
            }

            const counter = document.getElementById('jurusan-counter-label');
            if (counter) {
                counter.innerText = (idx + 1) + ' / ' + totalJurusanSlides;
            }

            if (window.lucide) lucide.createIcons();
        }

        function nextJurusanSlide() {
            goToJurusanSlide(currentJurusanSlide + 1);
        }

        function prevJurusanSlide() {
            goToJurusanSlide(currentJurusanSlide - 1);
        }

        function startJurusanAutoPlay() {
            stopJurusanAutoPlay();
            jurusanAutoPlayInterval = setInterval(() => {
                nextJurusanSlide();
            }, 5500);
        }

        function stopJurusanAutoPlay() {
            if (jurusanAutoPlayInterval) {
                clearInterval(jurusanAutoPlayInterval);
                jurusanAutoPlayInterval = null;
            }
        }

        function pauseJurusanAutoPlay() {
            stopJurusanAutoPlay();
        }

        function resumeJurusanAutoPlay() {
            startJurusanAutoPlay();
        }

        // News Modal Reader
        function openLandingNewsModal(post) {
            const modal = document.getElementById('modal-landing-news');
            document.getElementById('news-modal-cat').innerText = post.category || 'PENGUMUMAN';
            document.getElementById('news-modal-title').innerText = post.title || '';
            document.getElementById('news-modal-content').innerText = post.content || post.excerpt || '';
            document.getElementById('news-modal-author').innerHTML = '<i data-lucide="user" class="w-3.5 h-3.5 text-takalarGold-400"></i> ' + (post.author_name || 'Admin TU');
            
            const pubDate = post.published_at || post.created_at || '';
            document.getElementById('news-modal-date').innerHTML = '<i data-lucide="calendar" class="w-3.5 h-3.5 text-sky-400"></i> ' + (pubDate ? pubDate.split(' ')[0] : '');
            document.getElementById('news-modal-views').innerHTML = '<i data-lucide="eye" class="w-3.5 h-3.5 text-emerald-400"></i> ' + (post.views_count || 0) + ' views';

            // Cover Image
            const coverContainer = document.getElementById('news-modal-cover-container');
            const coverImg = document.getElementById('news-modal-cover-img');
            if (post.cover_image_url) {
                coverImg.onerror = () => coverContainer.classList.add('hidden');
                coverImg.src = post.cover_image_url;
                coverContainer.classList.remove('hidden');
            } else {
                coverContainer.classList.add('hidden');
            }

            // Attachment Document
            const attContainer = document.getElementById('news-modal-att-container');
            const attName = document.getElementById('news-modal-att-name');
            const attBtn = document.getElementById('news-modal-att-btn');
            if (post.attachment_url) {
                attName.innerText = post.attachment_name || 'Dokumen_Lampiran.pdf';
                attBtn.href = post.attachment_url;
                attContainer.classList.remove('hidden');
            } else {
                attContainer.classList.add('hidden');
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
            if (window.lucide) lucide.createIcons();
        }

        function closeLandingNewsModal() {
            const modal = document.getElementById('modal-landing-news');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }

        // Calendar Month Filter
        function filterLandingCalendar(month) {
            const cards = document.querySelectorAll('.landing-cal-card');
            const tabs = document.querySelectorAll('.landing-cal-tab');
            let visibleCount = 0;

            tabs.forEach(tab => {
                const tMonth = tab.getAttribute('data-month');
                if (tMonth === month) {
                    tab.className = 'landing-cal-tab px-4 py-2 rounded-xl text-xs font-bold transition-all bg-emerald-500/25 text-emerald-300 border border-emerald-400/40 shadow-sm shrink-0';
                } else {
                    tab.className = 'landing-cal-tab px-3.5 py-2 rounded-xl text-xs font-bold transition-all bg-white/[0.06] text-slate-300 hover:text-white border border-white/10 shrink-0';
                }
            });

            cards.forEach(card => {
                const cardMonth = card.getAttribute('data-month');
                if (month === 'ALL' || cardMonth === month) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            const emptyMsg = document.getElementById('landing-cal-empty');
            if (emptyMsg) {
                emptyMsg.classList.toggle('hidden', visibleCount > 0);
            }
        }

        // Role Showcase Tab Switcher (Dark Liquid Glass Interactive Switch)
        function switchRoleShowcase(role) {
            const roles = ['student', 'teacher', 'parent', 'admin'];
            roles.forEach(r => {
                const panel = document.getElementById('role-panel-' + r);
                const btn = document.getElementById('btn-role-' + r);
                if (panel) {
                    if (r === role) {
                        panel.classList.remove('hidden');
                        panel.classList.add('animate-spring-pop');
                    } else {
                        panel.classList.add('hidden');
                        panel.classList.remove('animate-spring-pop');
                    }
                }
                if (btn) {
                    if (r === role) {
                        btn.className = 'role-switch-btn px-4 py-2 rounded-xl text-xs font-bold transition-all bg-brand-600 text-white shadow-[0_0_20px_rgba(37,99,235,0.45)] border border-white/20';
                    } else {
                        btn.className = 'role-switch-btn px-4 py-2 rounded-xl text-xs font-bold transition-all bg-white/10 text-slate-300 hover:bg-white/15 border border-white/15 backdrop-blur-md';
                    }
                }
            });
            if (window.lucide) lucide.createIcons();
        }

        // Animated Number Counters on Scroll & Auto-Play Initialization
        document.addEventListener("DOMContentLoaded", () => {
            startJurusanAutoPlay();
            const counters = document.querySelectorAll('.count-up');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const target = parseInt(entry.target.getAttribute('data-target') || '0', 10);
                        let count = 0;
                        const duration = 1200;
                        const stepTime = Math.abs(Math.floor(duration / (target || 1)));
                        const timer = setInterval(() => {
                            count += Math.ceil(target / 40);
                            if (count >= target) {
                                count = target;
                                clearInterval(timer);
                            }
                            entry.target.innerText = count.toString();
                        }, 25);
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.2 });

            counters.forEach(c => observer.observe(c));
        });
    </script>
</body>
</html>
