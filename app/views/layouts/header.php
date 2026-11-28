<?php
// app/views/layouts/header.php
if (!defined('APP_INIT')) die('Direct access not permitted');
$currentUser = currentUser();
$role = $currentUser['role'] ?? 'GUEST';
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Portal LMS & CMS') ?> - SMK Negeri 1 Takalar</title>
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
                            300: '#7cc2fb',
                            400: '#38a0f7',
                            500: '#0c82ea',
                            600: '#005bb5', // Takalar Ocean Cobalt
                            700: '#004791',
                            800: '#072847', // Deep Nautical Navy
                            900: '#04172c',
                            950: '#020d1a',
                        },
                        takalarRed: {
                            50: '#fef2f2',
                            100: '#fee2e2',
                            500: '#ef4444',
                            600: '#dc2626', // Gear Crimson
                            700: '#b91c1c',
                        },
                        takalarGold: {
                            50: '#fffbeb',
                            100: '#fef3c7',
                            400: '#fbbf24',
                            500: '#f59e0b', // Maritime Brass Gold
                            600: '#d97706',
                            700: '#b45309',
                        }
                    },
                    fontFamily: {
                        sans: ['-apple-system', 'BlinkMacSystemFont', '"SF Pro Display"', '"SF Pro Text"', '"Plus Jakarta Sans"', 'Inter', 'system-ui', 'sans-serif'],
                        mono: ['"SF Mono"', '"JetBrains Mono"', 'Fira Code', 'monospace']
                    },
                    boxShadow: {
                        'crisp': '0 1px 3px 0 rgba(0, 0, 0, 0.04), 0 1px 2px -1px rgba(0, 0, 0, 0.04)',
                        'ambient': '0 16px 36px -8px rgba(7, 40, 71, 0.08), 0 4px 12px -2px rgba(7, 40, 71, 0.04)',
                        'lift': '0 24px 48px -12px rgba(7, 40, 71, 0.14), 0 8px 16px -4px rgba(7, 40, 71, 0.06)',
                        'glass': '0 20px 40px -15px rgba(2, 13, 26, 0.07), inset 0 1px 1px 0 rgba(255, 255, 255, 0.7)',
                    }
                }
            }
        }
    </script>
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        body { 
            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "SF Pro Text", "Plus Jakarta Sans", "Inter", sans-serif; 
            letter-spacing: -0.011em;
        }
        .custom-scrollbar::-webkit-scrollbar { width: 5px; height: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: rgba(241, 245, 249, 0.6); }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        /* Liquid Glass iOS / visionOS Aesthetic Utilities */
        .liquid-glass {
            backdrop-filter: blur(28px) saturate(190%);
            -webkit-backdrop-filter: blur(28px) saturate(190%);
            background: rgba(15, 23, 42, 0.65);
            border: 1px solid rgba(255, 255, 255, 0.14);
            box-shadow: 0 20px 50px -15px rgba(0, 0, 0, 0.5), inset 0 1px 1px 0 rgba(255, 255, 255, 0.22);
            color: #f1f5f9;
        }

        .liquid-glass-dark {
            backdrop-filter: blur(28px) saturate(190%);
            -webkit-backdrop-filter: blur(28px) saturate(190%);
            background: rgba(15, 23, 42, 0.72);
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 28px 56px -12px rgba(0, 0, 0, 0.5), inset 0 1px 1px 0 rgba(255, 255, 255, 0.3);
            color: #f1f5f9;
        }

        .card-bento {
            backdrop-filter: blur(28px) saturate(190%);
            -webkit-backdrop-filter: blur(28px) saturate(190%);
            background: rgba(15, 23, 42, 0.65);
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 20px 50px -15px rgba(0, 0, 0, 0.5), inset 0 1px 1px 0 rgba(255, 255, 255, 0.22);
            color: #f1f5f9;
            transition: transform 0.26s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.26s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.22s ease, background-color 0.22s ease;
        }
        .card-bento:hover {
            transform: translateY(-3px);
            background: rgba(15, 23, 42, 0.78);
            box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.65), 0 0 30px -5px rgba(56, 189, 248, 0.25), inset 0 1px 1px 0 rgba(255, 255, 255, 0.35);
            border-color: rgba(56, 189, 248, 0.4);
        }
        .card-bento .text-slate-900,
        .card-bento .text-slate-800 {
            color: #f8fafc !important;
        }
        .card-bento .text-slate-700,
        .card-bento .text-slate-600 {
            color: #e2e8f0 !important;
        }
        .card-bento .text-slate-500,
        .card-bento .text-slate-400 {
            color: #94a3b8 !important;
        }
        .card-bento .border-slate-200,
        .card-bento .border-slate-100 {
            border-color: rgba(255, 255, 255, 0.1) !important;
        }
        .card-bento .bg-slate-50,
        .card-bento .bg-slate-100,
        .card-bento [class*="bg-slate-50"],
        .card-bento [class*="bg-slate-100"],
        .card-bento [class*="bg-gray-50"],
        .card-bento [class*="bg-gray-100"] {
            background-color: rgba(255, 255, 255, 0.05) !important;
            border-color: rgba(255, 255, 255, 0.1) !important;
            color: #f8fafc !important;
        }
        .card-bento svg.text-slate-400,
        .card-bento [data-lucide].text-slate-400 {
            color: #38bdf8 !important;
        }

        /* Global Color Scheme Dark for Native Browser Controls & Popups */
        :root, html, body {
            color-scheme: dark !important;
        }

        /* Universal Select & Option Dropdown Popup Styling (Fixes White-on-White Dropdowns) */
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
        select option:hover,
        select option:focus {
            background-color: #0284c7 !important;
            color: #ffffff !important;
        }

        /* Universal Native File Selector Button */
        input[type="file"]::file-selector-button {
            background-color: rgba(255, 255, 255, 0.12) !important;
            color: #ffffff !important;
            border: 1px solid rgba(255, 255, 255, 0.22) !important;
            border-radius: 10px !important;
            padding: 6px 14px !important;
            margin-right: 12px !important;
            cursor: pointer !important;
            font-size: 11px !important;
            font-weight: 700 !important;
            transition: all 0.2s ease !important;
        }
        input[type="file"]::file-selector-button:hover {
            background-color: rgba(56, 189, 248, 0.25) !important;
            border-color: #38bdf8 !important;
            color: #38bdf8 !important;
        }

        /* Universal Date & Time Indicators */
        input[type="date"]::-webkit-calendar-picker-indicator,
        input[type="time"]::-webkit-calendar-picker-indicator {
            filter: invert(1) brightness(1.2);
            cursor: pointer;
        }

        /* Universal High-Contrast Dark Styling for ALL Inputs & Searchbars */
        input,
        select,
        textarea,
        main input,
        main select,
        main textarea,
        .card-bento input,
        .card-bento select,
        .card-bento textarea,
        .liquid-glass-dark input,
        .liquid-glass-dark select,
        .liquid-glass-dark textarea {
            background-color: rgba(255, 255, 255, 0.08) !important;
            border: 1px solid rgba(255, 255, 255, 0.18) !important;
            color: #ffffff !important;
            caret-color: #38bdf8 !important;
        }
        input::placeholder,
        textarea::placeholder,
        main input::placeholder,
        main textarea::placeholder,
        .card-bento input::placeholder,
        .card-bento textarea::placeholder,
        .liquid-glass-dark input::placeholder,
        .liquid-glass-dark textarea::placeholder {
            color: #94a3b8 !important;
            opacity: 1 !important;
        }
        input:focus,
        select:focus,
        textarea:focus,
        main input:focus,
        main select:focus,
        main textarea:focus,
        .card-bento input:focus,
        .card-bento select:focus,
        .card-bento textarea:focus {
            background-color: rgba(255, 255, 255, 0.12) !important;
            border-color: #38bdf8 !important;
            box-shadow: 0 0 0 2px rgba(56, 189, 248, 0.25) !important;
            outline: none !important;
            color: #ffffff !important;
        }

        /* Universal Dark Liquid Glass for ALL Cards & Modals (Inside or Outside Main) */
        .bg-white,
        main .bg-white,
        .fixed.inset-0 .bg-white,
        [id*="modal"] .bg-white,
        .card-bento {
            background-color: #0b1329 !important;
            border-color: rgba(255, 255, 255, 0.16) !important;
            backdrop-filter: blur(28px) saturate(190%) !important;
            -webkit-backdrop-filter: blur(28px) saturate(190%) !important;
            color: #f1f5f9 !important;
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.75), inset 0 1px 1px 0 rgba(255, 255, 255, 0.22) !important;
        }
        .text-slate-900,
        .text-slate-800,
        main .bg-white .text-slate-900,
        main .bg-white .text-slate-800,
        .fixed.inset-0 .text-slate-900,
        .fixed.inset-0 .text-slate-800 {
            color: #f8fafc !important;
        }
        .text-slate-700,
        .text-slate-600,
        main .bg-white .text-slate-700,
        main .bg-white .text-slate-600,
        .fixed.inset-0 .text-slate-700,
        .fixed.inset-0 .text-slate-600 {
            color: #cbd5e1 !important;
        }
        .text-slate-500,
        main .bg-white .text-slate-500,
        .fixed.inset-0 .text-slate-500 {
            color: #94a3b8 !important;
        }
        .border-slate-200,
        .border-slate-100,
        .divide-slate-200,
        .divide-slate-100,
        main .bg-white .border-slate-200,
        main .bg-white .border-slate-100 {
            border-color: rgba(255, 255, 255, 0.1) !important;
        }
        .bg-slate-50,
        .bg-slate-100,
        main .bg-white .bg-slate-50,
        main .bg-white .bg-slate-100,
        .fixed.inset-0 .bg-slate-50,
        .fixed.inset-0 .bg-slate-100 {
            background-color: rgba(255, 255, 255, 0.06) !important;
            border-color: rgba(255, 255, 255, 0.12) !important;
            color: #f8fafc !important;
        }
        main .bg-white .hover\:bg-slate-50\/60:hover,
        .hover\:bg-slate-50:hover,
        .hover\:bg-slate-100:hover,
        .hover\:bg-gray-50:hover {
            background-color: rgba(255, 255, 255, 0.08) !important;
        }

        .btn-press {
            transition: transform 0.14s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.15s ease, background-color 0.15s ease;
        }
        .btn-press:active {
            transform: scale(0.97) translateY(1px);
        }

        /* Ambient Fluid Aurora Animations (Living Canvas) */
        @keyframes orbDrift1 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(140px, 90px) scale(1.15); }
            66% { transform: translate(-100px, 160px) scale(0.9); }
        }
        @keyframes orbDrift2 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(-160px, -110px) scale(1.18); }
            66% { transform: translate(110px, -140px) scale(0.88); }
        }
        @keyframes orbDrift3 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(120px, -110px) scale(1.12); }
        }
        @keyframes orbDrift4 {
            0%, 100% { transform: translate(0, 0) scale(0.92); }
            50% { transform: translate(-110px, 130px) scale(1.16); }
        }

        .aurora-orb {
            position: absolute;
            border-radius: 9999px;
            filter: blur(120px);
            opacity: 0.65;
            will-change: transform;
            pointer-events: none;
        }
        .orb-sky {
            width: 700px;
            height: 700px;
            top: -150px;
            left: -100px;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.6) 0%, rgba(14, 165, 233, 0.15) 70%, transparent 100%);
            animation: orbDrift1 24s ease-in-out infinite;
        }
        .orb-indigo {
            width: 750px;
            height: 750px;
            top: 25%;
            right: -150px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.5) 0%, rgba(79, 70, 229, 0.12) 70%, transparent 100%);
            animation: orbDrift2 28s ease-in-out infinite;
        }
        .orb-amber {
            width: 650px;
            height: 650px;
            bottom: -150px;
            left: 25%;
            background: radial-gradient(circle, rgba(251, 191, 36, 0.4) 0%, rgba(245, 158, 11, 0.08) 70%, transparent 100%);
            animation: orbDrift3 26s ease-in-out infinite;
        }
        .orb-emerald {
            width: 600px;
            height: 600px;
            bottom: 25%;
            left: -120px;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.4) 0%, rgba(5, 150, 105, 0.08) 70%, transparent 100%);
            animation: orbDrift4 30s ease-in-out infinite;
        }

        @keyframes springPop {
            0% { opacity: 0; transform: scale(0.94) translateY(6px); }
            70% { opacity: 1; transform: scale(1.01) translateY(-1px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }
        .animate-spring-pop {
            animation: springPop 0.28s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes staggerFadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-up {
            animation: staggerFadeUp 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes pulseDot {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.35); opacity: 0.6; }
        }
        .animate-pulse-dot {
            animation: pulseDot 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @media print {
            .no-print { display: none !important; }
            .print-only { display: block !important; }
            body { background: white !important; }
        }
    </style>
</head>
<body class="bg-[#030914] text-slate-100 antialiased min-h-screen flex flex-col selection:bg-brand-500 selection:text-white relative overflow-x-hidden font-sans">

    <!-- Living Fluid Aurora Mesh Canvas (Fixed Underlay across ALL Pages) -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden no-print">
        <div class="aurora-orb orb-sky"></div>
        <div class="aurora-orb orb-indigo"></div>
        <div class="aurora-orb orb-amber"></div>
        <div class="aurora-orb orb-emerald"></div>
        <div class="absolute inset-0 bg-[radial-gradient(#ffffff0a_1px,transparent_1px)] [background-size:24px_24px]"></div>
    </div>
    <!-- Flash Toast Notification with Spring Physics & Liquid Glass -->
    <?php if ($flash): ?>
    <div id="flash-toast" class="fixed top-5 right-5 z-50 flex items-center gap-3 px-4 py-3 rounded-2xl shadow-lift backdrop-blur-xl border border-white/30 transition-all duration-300 animate-spring-pop <?= $flash['type'] === 'success' ? 'bg-emerald-600/95 text-white' : ($flash['type'] === 'error' ? 'bg-rose-600/95 text-white' : 'bg-brand-800/95 text-white') ?>">
        <i data-lucide="<?= $flash['type'] === 'success' ? 'check-circle-2' : ($flash['type'] === 'error' ? 'alert-triangle' : 'info') ?>" class="w-5 h-5 shrink-0"></i>
        <span class="text-xs font-semibold tracking-wide"><?= htmlspecialchars($flash['message']) ?></span>
        <button onclick="dismissToast()" class="text-white/80 hover:text-white ml-2 p-1 rounded-lg hover:bg-white/10 transition-colors">
            <i data-lucide="x" class="w-3.5 h-3.5"></i>
        </button>
    </div>
    <script>
        function dismissToast() {
            const el = document.getElementById('flash-toast');
            if (el) {
                el.style.opacity = '0';
                el.style.transform = 'translateY(-10px) scale(0.95)';
                setTimeout(() => el?.remove(), 250);
            }
        }
        setTimeout(dismissToast, 4500);
    </script>
    <?php endif; ?>

    <!-- Modal Popup Interceptor Keamanan Sesi (Auto-Logout & Login Ganda / Concurrent Login) -->
    <?php if (!empty($currentUser)): ?>
    <div id="session-security-modal" class="fixed inset-0 bg-slate-950/85 backdrop-blur-2xl z-[9999] hidden items-center justify-center p-4 select-none">
        <div class="liquid-glass-dark rounded-3xl max-w-md w-full p-6 sm:p-7 text-center space-y-5 shadow-2xl animate-spring-pop border border-white/20 text-white backdrop-blur-3xl">
            <div id="session-modal-icon-bg" class="w-16 h-16 rounded-2xl bg-amber-500/20 text-takalarGold-400 border border-amber-400/30 flex items-center justify-center mx-auto shadow-[0_0_20px_rgba(251,191,36,0.25)]">
                <i id="session-modal-icon" data-lucide="shield-alert" class="w-8 h-8"></i>
            </div>
            
            <div class="space-y-2">
                <span id="session-modal-badge" class="px-2.5 py-0.5 rounded-full font-mono text-[10px] font-bold bg-amber-500/20 text-takalarGold-300 border border-amber-400/30 uppercase tracking-wider">
                    Keamanan Sesi Terpadu
                </span>
                <h3 id="session-modal-title" class="text-xl font-black text-white tracking-tight">
                    Sesi Berakhir di Perangkat Ini
                </h3>
                <p id="session-modal-desc" class="text-xs text-slate-300 leading-relaxed">
                    Akun Anda baru saja terdeteksi masuk dari perangkat atau jendela peramban lain. Sesuai standar keamanan SMKN 1 Takalar, sesi pada perangkat ini telah dihentikan secara otomatis.
                </p>
            </div>

            <div class="p-3 bg-white/[0.05] rounded-2xl border border-white/10 text-[11px] font-mono text-slate-300">
                <span id="session-countdown-text">Dialihkan ke halaman login dalam 5 detik...</span>
            </div>

            <a id="session-modal-btn" href="index.php?page=login" class="btn-press block w-full py-3 bg-gradient-to-r from-brand-600 to-indigo-600 hover:from-brand-500 hover:to-indigo-500 text-white rounded-2xl text-xs font-bold transition-all shadow-lg border border-white/20">
                Keluar & Masuk Ulang
            </a>
        </div>
    </div>

    <script>
    (function() {
        let heartbeatInterval = null;
        let isRedirecting = false;

        async function verifySessionHealth() {
            if (isRedirecting) return;
            try {
                const res = await fetch('index.php?action=check_session_health', {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await res.json();

                if (data.status === 'kicked' || data.status === 'timeout' || data.status === 'disabled') {
                    triggerSecurityKick(data.status, data.title, data.message);
                }
            } catch (err) {
                // Abaikan kesalahan sementara jaringan
            }
        }

        function triggerSecurityKick(reason, title, message) {
            if (isRedirecting) return;
            isRedirecting = true;
            if (heartbeatInterval) clearInterval(heartbeatInterval);

            const modal = document.getElementById('session-security-modal');
            const titleEl = document.getElementById('session-modal-title');
            const descEl = document.getElementById('session-modal-desc');
            const badgeEl = document.getElementById('session-modal-badge');
            const iconBg = document.getElementById('session-modal-icon-bg');
            const btnEl = document.getElementById('session-modal-btn');
            const countdownEl = document.getElementById('session-countdown-text');

            if (titleEl && title) titleEl.textContent = title;
            if (descEl && message) descEl.textContent = message;

            let redirectUrl = 'index.php?page=login&reason=' + encodeURIComponent(reason);

            if (reason === 'kicked') {
                if (badgeEl) {
                    badgeEl.textContent = 'Login Ganda Terdeteksi';
                    badgeEl.className = 'px-2.5 py-0.5 rounded font-mono text-[10px] font-bold bg-rose-50 text-rose-800 border border-rose-200 uppercase tracking-wider';
                }
                if (iconBg) {
                    iconBg.className = 'w-16 h-16 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center mx-auto shadow-crisp';
                }
                if (btnEl) btnEl.textContent = 'Masuk Ulang di Perangkat Ini';
            } else if (reason === 'timeout') {
                if (badgeEl) {
                    badgeEl.textContent = 'Batas Waktu Inaktivitas (15 Menit)';
                    badgeEl.className = 'px-2.5 py-0.5 rounded font-mono text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200 uppercase tracking-wider';
                }
                if (iconBg) {
                    iconBg.className = 'w-16 h-16 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center mx-auto shadow-crisp';
                }
                if (btnEl) btnEl.textContent = 'Masuk Kembali';
            }

            if (btnEl) btnEl.href = redirectUrl;

            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            if (window.lucide) {
                lucide.createIcons();
            }

            let countdown = 60;
            const timer = setInterval(() => {
                countdown--;
                if (countdownEl) {
                    countdownEl.textContent = `Dialihkan ke halaman login dalam ${countdown} detik...`;
                }
                if (countdown <= 0) {
                    clearInterval(timer);
                    window.location.href = redirectUrl;
                }
            }, 1000);
        }

        // Jalankan heartbeat polling setiap 8 detik
        heartbeatInterval = setInterval(verifySessionHealth, 8000);

        // Periksa segera ketika jendela browser mendapatkan fokus kembali
        window.addEventListener('focus', verifySessionHealth);
    })();
    </script>
    <?php endif; ?>
