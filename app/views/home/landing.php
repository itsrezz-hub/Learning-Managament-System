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
                        sans: ['Plus Jakarta Sans', 'Inter', 'system-ui', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace']
                    },
                    boxShadow: {
                        'crisp': '0 1px 3px 0 rgba(0, 0, 0, 0.05), 0 1px 2px -1px rgba(0, 0, 0, 0.05)',
                        'ambient': '0 16px 36px -8px rgba(7, 40, 71, 0.09), 0 4px 12px -2px rgba(7, 40, 71, 0.04)',
                        'lift': '0 24px 48px -12px rgba(7, 40, 71, 0.16)',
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
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        .card-bento {
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.85);
            box-shadow: 0 1px 3px 0 rgba(15, 23, 42, 0.03);
            transition: transform 0.22s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.22s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.2s ease;
        }
        .card-bento:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 36px -8px rgba(7, 40, 71, 0.1), 0 4px 12px -2px rgba(7, 40, 71, 0.04);
            border-color: rgba(0, 91, 181, 0.3);
        }

        .btn-press {
            transition: transform 0.12s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.15s ease, background-color 0.15s ease;
        }
        .btn-press:active {
            transform: scale(0.97) translateY(1px);
        }

        @keyframes pulseGlow {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.3); }
        }
        .pulse-dot {
            animation: pulseGlow 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
    </style>
</head>
<body class="bg-slate-50/70 text-slate-800 antialiased selection:bg-brand-600 selection:text-white">

    <!-- 1. TOP MARITIME TICKER BAR -->
    <div class="bg-brand-950 text-white text-[11px] py-2 px-4 border-b border-white/10">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded bg-takalarGold-500/20 text-takalarGold-400 font-bold uppercase tracking-wider border border-takalarGold-400/30 text-[10px] font-mono">
                    <span class="w-1.5 h-1.5 rounded-full bg-takalarGold-400 pulse-dot"></span>
                    PPDB 2026/2027
                </span>
                <span class="text-slate-300 font-medium truncate">Penerimaan Peserta Didik Baru Telah Dibuka &bull; 12 Program Keahlian Vokasi</span>
            </div>
            <div class="hidden sm:flex items-center gap-5 text-slate-400 font-mono text-[11px]">
                <span class="flex items-center gap-1.5"><i data-lucide="phone" class="w-3.5 h-3.5 text-takalarGold-400"></i> <?= htmlspecialchars($school['phone']) ?></span>
                <span class="flex items-center gap-1.5"><i data-lucide="mail" class="w-3.5 h-3.5 text-takalarGold-400"></i> <?= htmlspecialchars($school['email']) ?></span>
                <span class="flex items-center gap-1.5 text-emerald-400"><i data-lucide="shield-check" class="w-3.5 h-3.5"></i> NPSN: <?= htmlspecialchars($school['npsn']) ?></span>
            </div>
        </div>
    </div>

    <!-- 2. NAVBAR UTAMA (STICKY GLASSPANE) -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-crisp">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
            <!-- Brand Identity -->
            <a href="index.php" class="flex items-center gap-3 group">
                <div class="w-11 h-11 rounded-xl bg-white p-1 border border-slate-200 shadow-crisp flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                    <img src="assets/img/logo_smkn1takalar.png" alt="Logo SMK Negeri 1 Takalar" class="w-9 h-9 object-contain">
                </div>
                <div>
                    <h1 class="font-black text-slate-900 text-sm leading-tight tracking-tight uppercase group-hover:text-brand-600 transition-colors">
                        SMK NEGERI 1 TAKALAR
                    </h1>
                    <p class="text-[11px] text-brand-700 font-bold tracking-wide flex items-center gap-1">
                        <span>Galesong, Sulawesi Selatan</span>
                        <span class="text-slate-300">&bull;</span>
                        <span class="text-emerald-700">Akreditasi A</span>
                    </p>
                </div>
            </a>

            <!-- Nav Links -->
            <nav class="hidden lg:flex items-center gap-7 text-xs font-bold text-slate-600">
                <a href="#beranda" class="text-brand-700 hover:text-brand-800 transition-colors">Beranda</a>
                <a href="#profil" class="hover:text-brand-700 transition-colors">Profil Sekolah</a>
                <a href="#jurusan" class="hover:text-brand-700 transition-colors">12 Program Keahlian</a>
                <a href="#berita" class="hover:text-brand-700 transition-colors">Berita & CMS</a>
                <a href="#unduhan" class="hover:text-brand-700 transition-colors">Unduhan</a>
                <a href="#kontak" class="hover:text-brand-700 transition-colors">Kontak</a>
            </nav>

            <!-- Action Button -->
            <div class="flex items-center gap-3">
                <?php if (!empty($currentUser)): ?>
                    <a href="index.php?page=<?= strtolower($currentUser['role']) ?>_dashboard" class="btn-press px-4 py-2 rounded-lg bg-brand-800 hover:bg-brand-900 text-white text-xs font-bold shadow-ambient flex items-center gap-2">
                        <i data-lucide="layout-dashboard" class="w-3.5 h-3.5 text-takalarGold-400"></i>
                        <span>Dashboard (<?= htmlspecialchars($currentUser['name']) ?>)</span>
                    </a>
                    <a href="index.php?action=logout" class="btn-press p-2 rounded-lg border border-slate-200 hover:bg-rose-50 hover:text-rose-600 text-slate-500 transition-colors" title="Keluar">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                    </a>
                <?php else: ?>
                    <a href="index.php?page=login" class="btn-press px-5 py-2.5 rounded-lg bg-brand-800 hover:bg-brand-900 text-white text-xs font-black shadow-ambient flex items-center gap-2 border border-brand-700">
                        <i data-lucide="lock" class="w-3.5 h-3.5 text-takalarGold-400"></i>
                        <span>Masuk ke Portal LMS</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- 3. HERO SECTION (EDITORIAL BENTO SHOWCASE) -->
    <section id="beranda" class="relative overflow-hidden bg-brand-900 text-white py-16 lg:py-24 border-b border-brand-800">
        <!-- Subtle Grid & Lighting Texture -->
        <div class="absolute inset-0 bg-[radial-gradient(#ffffff0a_1px,transparent_1px)] [background-size:24px_24px] pointer-events-none"></div>
        <div class="absolute -right-24 -top-24 w-96 h-96 bg-brand-600/20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Left Editorial Headline (7 cols) -->
                <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-md bg-white/10 border border-white/15 text-xs font-mono font-bold text-takalarGold-400">
                        <i data-lucide="award" class="w-3.5 h-3.5"></i>
                        <span>UPT SMK NEGERI 1 TAKALAR &bull; AKREDITASI A (UNGGUL)</span>
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight leading-[1.15]">
                        Pusat Keunggulan Vokasi Kemaritiman, Rekayasa Teknologi & Industri.
                    </h1>

                    <p class="text-xs sm:text-sm text-sky-100/90 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                        Membina generasi siap kerja berdaya saing global melalui Kurikulum Merdeka Terpadu, 12 Program Keahlian unggulan, sertifikasi profesi LSP-P1 BNSP, dan kemitraan industri nasional.
                    </p>

                    <div class="flex flex-wrap items-center justify-center lg:justify-start gap-3.5 pt-2">
                        <?php if (empty($currentUser)): ?>
                            <a href="index.php?page=login" class="btn-press px-6 py-3 rounded-lg bg-takalarGold-500 hover:bg-takalarGold-600 text-slate-950 font-black text-xs shadow-ambient flex items-center gap-2">
                                <i data-lucide="log-in" class="w-4 h-4"></i>
                                <span>Masuk ke Portal LMS Terpadu</span>
                            </a>
                        <?php else: ?>
                            <a href="index.php?page=<?= strtolower($currentUser['role']) ?>_dashboard" class="btn-press px-6 py-3 rounded-lg bg-takalarGold-500 hover:bg-takalarGold-600 text-slate-950 font-black text-xs shadow-ambient flex items-center gap-2">
                                <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                                <span>Buka Dashboard Pembelajaran</span>
                            </a>
                        <?php endif; ?>

                        <a href="#jurusan" class="btn-press px-6 py-3 rounded-lg bg-white/10 hover:bg-white/15 text-white font-bold text-xs border border-white/20 flex items-center gap-2">
                            <i data-lucide="compass" class="w-4 h-4 text-takalarGold-400"></i>
                            <span>Jelajahi 12 Program Keahlian</span>
                        </a>
                    </div>

                    <!-- Trust Indicators -->
                    <div class="pt-6 flex flex-wrap items-center justify-center lg:justify-start gap-6 text-[11px] font-mono text-slate-300 border-t border-white/10">
                        <span class="flex items-center gap-1.5"><i data-lucide="check" class="w-3.5 h-3.5 text-emerald-400"></i> Kurikulum Merdeka</span>
                        <span class="flex items-center gap-1.5"><i data-lucide="check" class="w-3.5 h-3.5 text-emerald-400"></i> Sertifikasi LSP-P1</span>
                        <span class="flex items-center gap-1.5"><i data-lucide="check" class="w-3.5 h-3.5 text-emerald-400"></i> Kemitraan DUDI Nasional</span>
                    </div>
                </div>

                <!-- Right Bento Floating Telemetry (5 cols) -->
                <div class="lg:col-span-5">
                    <div class="grid grid-cols-2 gap-3.5">
                        
                        <!-- Emblem Card -->
                        <div class="col-span-2 p-5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center gap-4">
                            <div class="w-16 h-16 rounded-xl bg-white p-2 shadow-crisp shrink-0 flex items-center justify-center">
                                <img src="assets/img/logo_smkn1takalar.png" alt="Logo SMKN 1 Takalar" class="w-12 h-12 object-contain">
                            </div>
                            <div>
                                <span class="text-[10px] font-mono text-takalarGold-400 font-bold uppercase tracking-wider block">Identitas Resmi Institusi</span>
                                <h3 class="font-extrabold text-sm text-white leading-tight">SMK NEGERI 1 TAKALAR</h3>
                                <p class="text-[11px] text-slate-300 mt-0.5">Jl. Karaeng Salamaka No. 1, Boddia, Galesong</p>
                            </div>
                        </div>

                        <!-- Telemetry Pill 1: Total Siswa -->
                        <div class="p-4 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 text-left">
                            <span class="text-[10px] font-mono text-slate-300 uppercase tracking-widest block">Total Siswa Aktif</span>
                            <span class="text-3xl font-black text-white font-mono mt-1 block count-up" data-target="<?= $stats['students'] ?>"><?= $stats['students'] ?></span>
                            <span class="text-[10px] text-emerald-400 font-semibold mt-1 flex items-center gap-1">
                                <i data-lucide="database" class="w-3 h-3"></i> Terverifikasi Dapodik
                            </span>
                        </div>

                        <!-- Telemetry Pill 2: Rombel -->
                        <div class="p-4 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 text-left">
                            <span class="text-[10px] font-mono text-slate-300 uppercase tracking-widest block">Rombongan Belajar</span>
                            <span class="text-3xl font-black text-takalarGold-400 font-mono mt-1 block count-up" data-target="<?= $stats['classes'] ?>"><?= $stats['classes'] ?></span>
                            <span class="text-[10px] text-slate-300 mt-1 block">Tingkat X, XI, & XII</span>
                        </div>

                        <!-- Telemetry Pill 3: Jurusan -->
                        <div class="p-4 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 text-left">
                            <span class="text-[10px] font-mono text-slate-300 uppercase tracking-widest block">Program Keahlian</span>
                            <span class="text-3xl font-black text-sky-400 font-mono mt-1 block count-up" data-target="<?= $stats['majors'] ?>"><?= $stats['majors'] ?></span>
                            <span class="text-[10px] text-slate-300 mt-1 block">Maritim & Rekayasa</span>
                        </div>

                        <!-- Telemetry Pill 4: Dewan Guru -->
                        <div class="p-4 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 text-left">
                            <span class="text-[10px] font-mono text-slate-300 uppercase tracking-widest block">Dewan Pendidik</span>
                            <span class="text-3xl font-black text-purple-400 font-mono mt-1 block count-up" data-target="<?= $stats['teachers'] ?>"><?= $stats['teachers'] ?></span>
                            <span class="text-[10px] text-slate-300 mt-1 block">Guru & Tenaga Ahli</span>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 4. STATISTIK TELEMETRY DOKUMENTER (HORIZONTAL TICKER) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6 relative z-20">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 bg-white rounded-2xl p-5 shadow-ambient border border-slate-200/90">
            <div class="p-3 text-center border-r border-slate-100 last:border-0">
                <span class="text-2xl sm:text-3xl font-black text-brand-800 font-mono block"><?= htmlspecialchars($stats['students']) ?></span>
                <span class="text-xs font-extrabold text-slate-800 mt-0.5 block">Siswa Binaan Aktif</span>
                <span class="text-[10px] text-slate-400 font-medium">376 Laki-laki &bull; 251 Perempuan</span>
            </div>
            <div class="p-3 text-center border-r border-slate-100 last:border-0">
                <span class="text-2xl sm:text-3xl font-black text-takalarGold-600 font-mono block"><?= htmlspecialchars($stats['classes']) ?></span>
                <span class="text-xs font-extrabold text-slate-800 mt-0.5 block">Rombel Terdaftar</span>
                <span class="text-[10px] text-slate-400 font-medium">Rata-rata 30-32 Siswa / Kelas</span>
            </div>
            <div class="p-3 text-center border-r border-slate-100 last:border-0">
                <span class="text-2xl sm:text-3xl font-black text-emerald-600 font-mono block">100%</span>
                <span class="text-xs font-extrabold text-slate-800 mt-0.5 block">Akreditasi "A"</span>
                <span class="text-[10px] text-slate-400 font-medium">BAN-SM Provinsi Sulsel</span>
            </div>
            <div class="p-3 text-center">
                <span class="text-2xl sm:text-3xl font-black text-indigo-600 font-mono block">16 Sesi</span>
                <span class="text-xs font-extrabold text-slate-800 mt-0.5 block">Struktur Modul LMS</span>
                <span class="text-[10px] text-slate-400 font-medium">Terintegrasi E-Rapor Resmi</span>
            </div>
        </div>
    </section>

    <!-- 5. 12 PROGRAM KEAHLIAN BENTO GRID SECTION -->
    <section id="jurusan" class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto space-y-2 mb-12">
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-brand-50 border border-brand-200 text-brand-800 text-[11px] font-mono font-bold uppercase tracking-wider">
                <i data-lucide="layers" class="w-3.5 h-3.5 text-brand-600"></i>
                <span>Kurikulum Vokasi Industri</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                12 Program Keahlian Unggulan
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                Dirancang untuk memenuhi kebutuhan ketenagakerjaan sektor industri maritim, teknologi telekomunikasi, rekayasa mesin, hingga kesehatan masyarakat.
            </p>
        </div>

        <?php
        $clusters = [
            'Kemaritiman & Kelautan' => [
                'icon' => 'anchor',
                'badge' => 'bg-sky-50 text-sky-800 border-sky-200',
                'items' => [
                    ['title' => 'Nautika Kapal Penangkap Ikan', 'code' => 'NKPI', 'desc' => 'Navigasi kompas, radar maritim, teknik olah gerak kapal penangkap ikan, dan regulasi keselamatan laut internasional (SOLAS).'],
                    ['title' => 'Agribisnis Perikanan Air Tawar', 'code' => 'APAT', 'desc' => 'Teknologi bioflok modern, pembenihan dan pembesaran ikan ekonomis tinggi, serta formulasi pakan ramah lingkungan.'],
                    ['title' => 'Agribisnis Perikanan', 'code' => 'AGRI-IKAN', 'desc' => 'Manajemen budidaya komoditas pesisir, teknik pasca-panen olahan laut Galesong, dan pemasaran produk maritim.'],
                ]
            ],
            'Teknologi Informasi & Komunikasi' => [
                'icon' => 'network',
                'badge' => 'bg-brand-50 text-brand-800 border-brand-200',
                'items' => [
                    ['title' => 'Teknik Komputer dan Jaringan (TKJ)', 'code' => 'TKJ', 'desc' => 'Keamanan siber, konfigurasi firewall Mikrotik/Cisco, VPN tunneling, perakitan perangkat keras, dan topologi WAN.'],
                    ['title' => 'Teknik Jaringan Komputer & Telekomunikasi', 'code' => 'TJKT', 'desc' => 'Administrasi server Linux, penyambungan fiber optic FTTH, arsitektur cloud AWS/GCP, dan infrastruktur transmisi data.'],
                ]
            ],
            'Teknik Rekayasa, Bangunan & Otomotif' => [
                'icon' => 'wrench',
                'badge' => 'bg-amber-50 text-amber-800 border-amber-200',
                'items' => [
                    ['title' => 'Desain Pemodelan & Informasi Bangunan (DPIB)', 'code' => 'DPIB', 'desc' => 'Perancangan arsitektur CAD 2D/3D, pemodelan BIM Revit, perhitungan estimasi volume RAB, dan survei pemetaan kontur tanah.'],
                    ['title' => 'Teknik Otomotif', 'code' => 'OTO', 'desc' => 'Diagnostik engine scan komputerisasi, analisis emisi gas buang, perbaikan sistem transmisi hidraulis dan mekanikal alat berat.'],
                    ['title' => 'Teknik Kendaraan Ringan', 'code' => 'TKR', 'desc' => 'Perawatan berkala mesin mobil bensin/diesel EFI, sistem kelistrikan bodi, pengereman ABS, dan overhaul motor bakar.'],
                    ['title' => 'Teknik Sepeda Motor', 'code' => 'TSM', 'desc' => 'Tune-up injeksi PGM-FI, diagnosis kelistrikan modul ECU, servis transmisi CVT matic, dan manajemen bengkel resmi APM.'],
                ]
            ],
            'Layanan Kesehatan & Hospitality' => [
                'icon' => 'heart-pulse',
                'badge' => 'bg-rose-50 text-rose-800 border-rose-200',
                'items' => [
                    ['title' => 'Layanan Kesehatan', 'code' => 'KES', 'desc' => 'Pemeriksaan tanda vital dasar, edukasi higienitas sanitasi lingkungan, administrasi farmasi, dan pertolongan pertama (P3K).'],
                    ['title' => 'Layanan Penunjang Keperawatan & Caregiving', 'code' => 'KEP-CARE', 'desc' => 'Pendampingan kebutuhan dasar lansia dan pasien rawat inap, etika keperawatan profesional, serta pemenuhan nutrisi terapi.'],
                    ['title' => 'Perhotelan & Pariwisata', 'code' => 'HOTEL', 'desc' => 'Standar operasional front office, tata graha (housekeeping), food & beverage service berstandar hotel bintang, dan public speaking.'],
                ]
            ],
        ];
        ?>

        <div class="space-y-10">
            <?php foreach ($clusters as $clusterName => $c): ?>
                <div class="space-y-4">
                    <div class="flex items-center gap-2.5 pb-2 border-b border-slate-200">
                        <i data-lucide="<?= $c['icon'] ?>" class="w-4 h-4 text-brand-700"></i>
                        <h3 class="text-sm font-black text-slate-900 uppercase tracking-wider"><?= $clusterName ?></h3>
                        <span class="text-[10px] font-mono font-bold px-2 py-0.5 rounded border <?= $c['badge'] ?>">
                            <?= count($c['items']) ?> Program
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <?php foreach ($c['items'] as $m): ?>
                            <div class="card-bento p-5 rounded-xl flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between mb-2.5">
                                        <span class="font-mono text-[10px] font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-700 border border-slate-200">
                                            <?= $m['code'] ?>
                                        </span>
                                        <span class="text-[10px] text-emerald-600 font-bold flex items-center gap-1">
                                            <i data-lucide="check-circle" class="w-3 h-3"></i> Siap Kerja
                                        </span>
                                    </div>
                                    <h4 class="font-extrabold text-sm text-slate-900 leading-snug mb-2">
                                        <?= htmlspecialchars($m['title']) ?>
                                    </h4>
                                    <p class="text-xs text-slate-500 leading-relaxed">
                                        <?= htmlspecialchars($m['desc']) ?>
                                    </p>
                                </div>
                                <div class="pt-3 mt-3 border-t border-slate-100 flex items-center justify-between text-[11px] font-bold text-brand-700">
                                    <span>Kurikulum Merdeka SMK</span>
                                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 6. SAMBUTAN PIMPINAN SEKOLAH -->
    <section id="profil" class="py-16 bg-white border-y border-slate-200/90">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-4 flex flex-col items-center text-center p-6 rounded-2xl bg-slate-50 border border-slate-200">
                    <div class="w-32 h-32 rounded-2xl bg-brand-800 text-takalarGold-400 flex items-center justify-center font-black text-3xl shadow-ambient border-2 border-brand-700 mb-4">
                        KS
                    </div>
                    <h4 class="font-extrabold text-sm text-slate-900 leading-tight"><?= htmlspecialchars($school['principal_name']) ?></h4>
                    <p class="text-xs text-brand-700 font-bold mt-0.5">Kepala UPT SMK Negeri 1 Takalar</p>
                    <p class="text-[10px] text-slate-400 font-mono mt-0.5">NIP: <?= htmlspecialchars($school['principal_nip']) ?></p>
                </div>
                <div class="lg:col-span-8 space-y-4">
                    <div class="inline-flex items-center gap-2 px-2.5 py-0.5 rounded bg-brand-50 text-brand-800 text-[11px] font-mono font-bold uppercase tracking-wider border border-brand-200">
                        <i data-lucide="message-square" class="w-3 h-3 text-brand-600"></i>
                        <span>Amanat Pimpinan Sekolah</span>
                    </div>
                    <h2 class="text-2xl font-black tracking-tight text-slate-900 leading-tight">
                        Membangun Generasi Vokasi Berdaya Saing Tinggi & Berkarakter Mulia
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed text-justify">
                        Selamat datang di portal resmi pembelajaran dan informasi UPT SMK Negeri 1 Takalar. Terletak strategis di kawasan pesisir Galesong, kami bertekad menghadirkan pendidikan vokasi berkualitas unggul yang langsung menjawab kebutuhan DUDI (Dunia Usaha dan Dunia Industri).
                    </p>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed text-justify">
                        Dengan implementasi Course & Learning Management System (LMS) terpadu ini, seluruh alur akademik—mulai dari perencanaan 16 sesi pembelajaran, presensi guru & siswa, pengumpulan tugas digital, hingga e-rapor resmi—berjalan secara transparan, tepat waktu, dan akuntabel.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. BERITA & PENGUMUMAN CMS -->
    <section id="berita" class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <span class="text-[10px] font-mono text-brand-700 uppercase tracking-widest font-bold block mb-1">Mading Sekolah Digital</span>
                <h2 class="text-2xl font-black text-slate-900 tracking-tight">Warta & Pengumuman Terbaru</h2>
            </div>
        </div>

        <?php if (!empty($posts)): ?>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <?php foreach ($posts as $p): ?>
                    <article class="card-bento p-5 rounded-xl flex flex-col justify-between">
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between text-[10px] font-mono">
                                <span class="px-2 py-0.5 rounded font-bold uppercase <?= $p['category'] === 'ANNOUNCEMENT' ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-brand-50 text-brand-800 border border-brand-200' ?>">
                                    <?= htmlspecialchars($p['category']) ?>
                                </span>
                                <span class="text-slate-400"><?= date('d M Y', strtotime($p['published_at'] ?? $p['created_at'])) ?></span>
                            </div>
                            <h3 class="font-extrabold text-sm text-slate-900 leading-snug line-clamp-2 hover:text-brand-700 transition-colors">
                                <?= htmlspecialchars($p['title']) ?>
                            </h3>
                            <p class="text-xs text-slate-500 leading-relaxed line-clamp-3">
                                <?= htmlspecialchars($p['excerpt'] ?: strip_tags($p['content'])) ?>
                            </p>
                        </div>
                        <div class="pt-3 mt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                            <span class="flex items-center gap-1"><i data-lucide="user" class="w-3 h-3"></i> <?= htmlspecialchars($p['author_name'] ?? 'Admin TU') ?></span>
                            <span class="flex items-center gap-1 font-mono"><i data-lucide="eye" class="w-3 h-3"></i> <?= number_format($p['views_count'] ?? 0) ?> views</span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="p-8 text-center text-xs text-slate-400 bg-white rounded-xl border border-slate-200">
                Belum ada pengumuman yang dipublikasikan saat ini.
            </div>
        <?php endif; ?>
    </section>

    <!-- 8. FOOTER RESMI SEKOLAH -->
    <footer id="kontak" class="bg-brand-950 text-white border-t border-white/10 pt-16 pb-8 text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-12 border-b border-white/10">
                <div class="md:col-span-5 space-y-3">
                    <div class="flex items-center gap-3">
                        <img src="assets/img/logo_smkn1takalar.png" alt="Logo SMKN 1 Takalar" class="w-9 h-9 object-contain bg-white p-1 rounded-lg">
                        <div>
                            <h4 class="font-black text-sm uppercase tracking-tight">SMK NEGERI 1 TAKALAR</h4>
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
                    <ul class="space-y-1 text-slate-400 text-[11px]">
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

    <script>
        lucide.createIcons();

        // Animated Number Counters on Scroll
        document.addEventListener("DOMContentLoaded", () => {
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
