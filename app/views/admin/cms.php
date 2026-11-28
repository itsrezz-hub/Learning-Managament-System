<?php
// app/views/admin/cms.php
// CMS, Warta Berita & Pengelolaan Kalender Akademik Terpadu SMKN 1 Takalar
if (!defined('APP_INIT')) die('Direct access not permitted');
require_once __DIR__ . '/../layouts/header.php';

$currentCat = $_GET['cat'] ?? 'ALL';
$activeTab = $_GET['tab'] ?? 'posts'; // 'posts' or 'calendar'
?>

<div class="flex-1 flex overflow-hidden">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto custom-scrollbar">
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

        <main class="p-8 space-y-8">
            
            <!-- Header Section -->
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <span class="text-xs font-bold text-takalarGold-400 uppercase tracking-widest font-mono flex items-center gap-2">
                        <i data-lucide="globe" class="w-3.5 h-3.5"></i>
                        <span>Content & Portal Management System</span>
                    </span>
                    <h2 class="text-2xl font-black text-white tracking-tight mt-0.5">CMS Berita, Pengumuman & Kalender Akademik</h2>
                    <p class="text-xs text-slate-300">Publikasikan warta sekolah, lampiran dokumen resmi, serta sinkronisasi agenda kalender pendidikan di landing page.</p>
                </div>

                <!-- Navigation Tabs (Berita vs Kalender) -->
                <div class="inline-flex p-1.5 bg-white/[0.06] rounded-2xl border border-white/10 gap-1.5 text-xs font-bold backdrop-blur-md self-start lg:self-auto shadow-xl">
                    <button onclick="switchTab('posts')" id="btn-tab-posts" class="px-4 py-2.5 rounded-xl transition-all flex items-center gap-2 <?= $activeTab === 'posts' ? 'bg-sky-500/25 text-sky-300 border border-sky-400/30 shadow-[0_0_15px_rgba(56,189,248,0.25)]' : 'text-slate-300 hover:text-white' ?>">
                        <i data-lucide="newspaper" class="w-4 h-4 text-takalarGold-400"></i>
                        <span>Warta & Pengumuman (<?= count($posts) ?>)</span>
                    </button>
                    <button onclick="switchTab('calendar')" id="btn-tab-calendar" class="px-4 py-2.5 rounded-xl transition-all flex items-center gap-2 <?= $activeTab === 'calendar' ? 'bg-sky-500/25 text-sky-300 border border-sky-400/30 shadow-[0_0_15px_rgba(56,189,248,0.25)]' : 'text-slate-300 hover:text-white' ?>">
                        <i data-lucide="calendar" class="w-4 h-4 text-emerald-400"></i>
                        <span>Kalender Akademik (<?= count($calendarEvents) ?>)</span>
                    </button>
                    <button onclick="switchTab('principal')" id="btn-tab-principal" class="px-4 py-2.5 rounded-xl transition-all flex items-center gap-2 <?= $activeTab === 'principal' ? 'bg-sky-500/25 text-sky-300 border border-sky-400/30 shadow-[0_0_15px_rgba(56,189,248,0.25)]' : 'text-slate-300 hover:text-white' ?>">
                        <i data-lucide="user-check" class="w-4 h-4 text-takalarGold-400"></i>
                        <span>Amanat Kepala Sekolah</span>
                    </button>
                </div>
            </div>

            <!-- ==================== TAB 1: WARTA & PENGUMUMAN ==================== -->
            <div id="tab-content-posts" class="<?= $activeTab === 'posts' ? '' : 'hidden' ?> space-y-6">
                
                <!-- Action & Filter Bar -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <!-- Category Filter Tabs -->
                    <div class="flex items-center gap-2 overflow-x-auto pb-1 custom-scrollbar">
                        <a href="index.php?page=admin_cms&tab=posts&cat=ALL" class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all <?= $currentCat === 'ALL' ? 'bg-amber-500/25 text-amber-300 border border-amber-400/40 shadow-sm' : 'bg-white/[0.06] text-slate-300 hover:text-white border border-white/10' ?>">
                            Semua Kategori
                        </a>
                        <a href="index.php?page=admin_cms&tab=posts&cat=ANNOUNCEMENT" class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all <?= $currentCat === 'ANNOUNCEMENT' ? 'bg-amber-500/25 text-amber-300 border border-amber-400/40 shadow-sm' : 'bg-white/[0.06] text-slate-300 hover:text-white border border-white/10' ?>">
                            📢 Pengumuman
                        </a>
                        <a href="index.php?page=admin_cms&tab=posts&cat=NEWS" class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all <?= $currentCat === 'NEWS' ? 'bg-amber-500/25 text-amber-300 border border-amber-400/40 shadow-sm' : 'bg-white/[0.06] text-slate-300 hover:text-white border border-white/10' ?>">
                            📰 Berita Sekolah
                        </a>
                        <a href="index.php?page=admin_cms&tab=posts&cat=AGENDA" class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all <?= $currentCat === 'AGENDA' ? 'bg-amber-500/25 text-amber-300 border border-amber-400/40 shadow-sm' : 'bg-white/[0.06] text-slate-300 hover:text-white border border-white/10' ?>">
                            🗓️ Agenda & Ujian
                        </a>
                        <a href="index.php?page=admin_cms&tab=posts&cat=CURRICULUM" class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all <?= $currentCat === 'CURRICULUM' ? 'bg-amber-500/25 text-amber-300 border border-amber-400/40 shadow-sm' : 'bg-white/[0.06] text-slate-300 hover:text-white border border-white/10' ?>">
                            📚 Kurikulum / SOP
                        </a>
                    </div>

                    <button onclick="openCreatePostModal()" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-amber-600 to-amber-700 hover:from-amber-500 hover:to-amber-600 text-white text-xs font-black shadow-[0_0_20px_rgba(217,119,6,0.3)] flex items-center gap-2 border border-amber-400/30 shrink-0">
                        <i data-lucide="plus-circle" class="w-4 h-4"></i>
                        <span>Tulis Konten / Warta Baru</span>
                    </button>
                </div>

                <!-- Posts Table (Dark Liquid Glass) -->
                <div class="card-bento rounded-3xl p-6 space-y-4 text-white">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b border-white/10">
                        <div>
                            <h3 class="text-base font-bold text-white flex items-center gap-2">
                                <span>Daftar Publikasi Warta & Pengumuman</span>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] bg-amber-500/20 text-takalarGold-300 border border-amber-400/30 font-mono"><?= count($posts) ?> Terdaftar</span>
                            </h3>
                            <p class="text-xs text-slate-400">Ditampilkan langsung di landing page publik dan portal informasi siswa/guru.</p>
                        </div>
                        <span id="cms-count-badge" class="px-3 py-1 bg-white/[0.08] text-slate-300 font-bold text-xs rounded-full border border-white/15 self-start sm:self-auto font-mono">
                            Menampilkan <?= count($posts) ?> Postingan
                        </span>
                    </div>

                    <!-- Search Toolbar -->
                    <div class="bg-white/[0.04] rounded-2xl p-3 border border-white/10 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
                        <div class="relative flex-1">
                            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                            <input type="text" id="cms-search-input" oninput="filterCMS()" placeholder="Cari judul artikel, pengumuman, atau penulis..." class="w-full pl-10 pr-9 py-2.5 bg-white/[0.08] border border-white/18 rounded-xl text-xs text-white placeholder-slate-400 focus:border-sky-400 focus:outline-none transition-all">
                            <button type="button" id="cms-search-clear" onclick="clearCMSSearch()" class="hidden absolute right-3 top-2.5 text-slate-400 hover:text-white">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <select id="filter-cms-status" onchange="filterCMS()" class="px-3 py-2 bg-slate-900/90 border border-white/15 rounded-xl text-xs font-bold text-slate-200 focus:outline-none focus:border-sky-400">
                                <option value="ALL">Semua Status</option>
                                <option value="PUBLISHED">✓ Terbit (PUBLISHED)</option>
                                <option value="DRAFT">📝 Draf (DRAFT)</option>
                            </select>

                            <select id="filter-cms-cat" onchange="filterCMS()" class="px-3 py-2 bg-slate-900/90 border border-white/15 rounded-xl text-xs font-bold text-slate-200 focus:outline-none focus:border-sky-400">
                                <option value="ALL">Semua Kategori</option>
                                <option value="ANNOUNCEMENT">📢 Pengumuman</option>
                                <option value="NEWS">📰 Berita Sekolah</option>
                                <option value="AGENDA">🗓️ Agenda & PAS</option>
                                <option value="CURRICULUM">📚 Kurikulum / SOP</option>
                            </select>

                            <button type="button" onclick="resetCMSFilters()" title="Reset Filter" class="p-2 bg-white/10 hover:bg-white/15 text-slate-300 hover:text-white rounded-xl border border-white/10 transition-colors">
                                <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="border-b border-white/10 text-slate-400 font-bold uppercase tracking-wider">
                                    <th class="pb-3 w-10">No</th>
                                    <th class="pb-3 w-20">Sampul</th>
                                    <th class="pb-3">Judul Artikel & Ringkasan</th>
                                    <th class="pb-3">Kategori</th>
                                    <th class="pb-3">Lampiran</th>
                                    <th class="pb-3">Penulis</th>
                                    <th class="pb-3 text-center">Status</th>
                                    <th class="pb-3 text-center">Dibaca</th>
                                    <th class="pb-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="cms-tbody" class="divide-y divide-white/5">
                                <?php if (empty($posts)): ?>
                                    <tr>
                                        <td colspan="9" class="py-12 text-center text-slate-400">
                                            <i data-lucide="inbox" class="w-8 h-8 mx-auto text-slate-500 mb-2"></i>
                                            Belum ada konten publikasi terdaftar. Klik "Tulis Konten Baru" untuk memulai.
                                        </td>
                                    </tr>
                                <?php endif; ?>

                                <!-- Empty Search Result Row -->
                                <tr id="cms-no-results-row" class="hidden">
                                    <td colspan="9" class="py-10 text-center text-slate-400">
                                        <div class="flex flex-col items-center justify-center space-y-2">
                                            <i data-lucide="search-x" class="w-8 h-8 text-slate-500"></i>
                                            <span class="font-bold text-slate-200">Tidak ada artikel atau pengumuman yang cocok dengan filter</span>
                                            <button type="button" onclick="resetCMSFilters()" class="px-3 py-1 bg-amber-500/20 text-amber-300 hover:bg-amber-500/30 font-bold text-xs rounded-lg border border-amber-400/30">
                                                Reset Filter
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <?php $no = 1; foreach ($posts as $p): ?>
                                    <tr class="post-row hover:bg-white/[0.04] transition-colors"
                                        data-title="<?= htmlspecialchars(strtolower($p['title'])) ?>"
                                        data-excerpt="<?= htmlspecialchars(strtolower($p['excerpt'] ?? '')) ?>"
                                        data-author="<?= htmlspecialchars(strtolower($p['author_name'] ?? 'admin tu')) ?>"
                                        data-category="<?= $p['category'] ?>"
                                        data-status="<?= $p['status'] ?>">
                                        <td class="py-3.5 font-semibold text-slate-400 font-mono"><?= $no++ ?></td>
                                        
                                        <!-- Thumbnail Sampul -->
                                        <td class="py-3.5">
                                            <?php if (!empty($p['cover_image_url'])): ?>
                                                <img src="<?= htmlspecialchars($p['cover_image_url']) ?>" alt="Cover" class="w-14 h-10 object-cover rounded-xl border border-white/15 shadow-sm">
                                            <?php else: ?>
                                                <div class="w-14 h-10 rounded-xl bg-white/[0.06] border border-white/10 flex items-center justify-center text-slate-500">
                                                    <i data-lucide="image" class="w-4 h-4"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>

                                        <!-- Judul & Excerpt -->
                                        <td class="py-3.5 max-w-sm">
                                            <h4 class="font-bold text-white text-xs leading-snug"><?= htmlspecialchars($p['title']) ?></h4>
                                            <p class="text-[11px] text-slate-400 mt-0.5 line-clamp-1"><?= htmlspecialchars($p['excerpt'] ?? '') ?></p>
                                        </td>

                                        <!-- Kategori -->
                                        <td class="py-3.5">
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-500/20 text-takalarGold-300 border border-amber-400/30">
                                                <?= htmlspecialchars($p['category']) ?>
                                            </span>
                                        </td>

                                        <!-- Lampiran Dokumen -->
                                        <td class="py-3.5">
                                            <?php if (!empty($p['attachment_url'])): ?>
                                                <a href="<?= htmlspecialchars($p['attachment_url']) ?>" target="_blank" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-sky-500/20 text-sky-300 hover:bg-sky-500/30 border border-sky-400/30 text-[10px] font-bold transition-colors" title="<?= htmlspecialchars($p['attachment_name'] ?? 'Unduh Lampiran') ?>">
                                                    <i data-lucide="paperclip" class="w-3 h-3 text-sky-400"></i>
                                                    <span class="max-w-[100px] truncate"><?= htmlspecialchars($p['attachment_name'] ?: 'Lampiran.pdf') ?></span>
                                                </a>
                                            <?php else: ?>
                                                <span class="text-slate-500 text-[11px]">-</span>
                                            <?php endif; ?>
                                        </td>

                                        <!-- Penulis -->
                                        <td class="py-3.5 font-medium text-slate-300"><?= htmlspecialchars($p['author_name'] ?? 'Admin TU') ?></td>

                                        <!-- Status -->
                                        <td class="py-3.5 text-center">
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold <?= $p['status'] === 'PUBLISHED' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-400/30' : 'bg-slate-500/20 text-slate-400 border border-slate-500/30' ?>">
                                                <?= $p['status'] ?>
                                            </span>
                                        </td>

                                        <!-- Views -->
                                        <td class="py-3.5 text-center font-bold text-slate-300 font-mono"><?= number_format($p['views_count']) ?> &times;</td>

                                        <!-- Aksi -->
                                        <td class="py-3.5 text-right">
                                            <div class="inline-flex items-center gap-1.5">
                                                <button onclick="editPost(<?= htmlspecialchars(json_encode($p)) ?>)" class="p-1.5 rounded-xl bg-white/10 hover:bg-sky-500/20 hover:text-sky-300 text-slate-300 border border-white/10 transition-colors" title="Edit Konten">
                                                    <i data-lucide="edit-3" class="w-3.5 h-3.5 text-sky-400"></i>
                                                </button>
                                                <a href="index.php?action=delete_post&id=<?= $p['id'] ?>" onclick="return confirm('Hapus artikel ini? File lampiran & foto juga akan dilepas.')" class="p-1.5 rounded-xl bg-white/10 hover:bg-rose-500/20 hover:text-rose-300 text-slate-300 border border-white/10 transition-colors" title="Hapus Konten">
                                                    <i data-lucide="trash-2" class="w-3.5 h-3.5 text-rose-400"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <!-- ==================== TAB 2: KALENDER AKADEMIK ==================== -->
            <div id="tab-content-calendar" class="<?= $activeTab === 'calendar' ? '' : 'hidden' ?> space-y-6">
                
                <!-- Fast-Track Action Toolbar -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    
                    <!-- 1. Auto Generate Standar -->
                    <div class="card-bento rounded-3xl p-5 border border-white/15 space-y-3 relative overflow-hidden">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-amber-500/20 text-takalarGold-300 border border-amber-400/30 flex items-center justify-center font-bold shadow-[0_0_15px_rgba(245,158,11,0.2)]">
                                <i data-lucide="zap" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="font-extrabold text-sm text-white">Generate Otomatis</h4>
                                <p class="text-[11px] text-slate-400">1-Klik kalender standar SMK</p>
                            </div>
                        </div>
                        <p class="text-xs text-slate-300 leading-relaxed">
                            Generate instan 16 agenda penting resmi (MPLS, PTS, PAS, PKL Industri, UKK, Rapor & Libur) tanpa mengetik.
                        </p>
                        <form action="index.php?action=quick_generate_calendar" method="POST" onsubmit="return confirm('Generate otomatis agenda kalender pendidikan standar SMKN 1 Takalar?')">
                            <input type="hidden" name="mode" value="replace">
                            <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-gradient-to-r from-amber-600 to-amber-700 hover:from-amber-500 hover:to-amber-600 text-white text-xs font-bold shadow-md shadow-amber-600/30 flex items-center justify-center gap-2 border border-amber-400/30">
                                <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                                <span>Generate Kalender Standar</span>
                            </button>
                        </form>
                    </div>

                    <!-- 2. Upload Dokumen / Spreadsheet -->
                    <div class="card-bento rounded-3xl p-5 border border-white/15 space-y-3 relative overflow-hidden">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-sky-500/20 text-sky-300 border border-sky-400/30 flex items-center justify-center font-bold shadow-[0_0_15px_rgba(56,189,248,0.2)]">
                                <i data-lucide="file-up" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="font-extrabold text-sm text-white">Upload Dokumen</h4>
                                <p class="text-[11px] text-slate-400">CSV, TXT, Excel Agenda</p>
                            </div>
                        </div>
                        <p class="text-xs text-slate-300 leading-relaxed">
                            Unggah dokumen jadwal agenda, sistem otomatis membaca baris tanggal dan memetakannya ke kalender.
                        </p>
                        <button onclick="openModal('modal-upload-calendar')" class="w-full py-2.5 px-4 rounded-xl bg-gradient-to-r from-sky-600 to-indigo-600 hover:from-sky-500 hover:to-indigo-500 text-white text-xs font-bold shadow-md shadow-sky-600/30 flex items-center justify-center gap-2 border border-sky-400/30">
                            <i data-lucide="upload" class="w-3.5 h-3.5"></i>
                            <span>Upload Dokumen Agenda</span>
                        </button>
                    </div>

                    <!-- 3. Upload Dokumen PDF Resmi -->
                    <div class="card-bento rounded-3xl p-5 border border-white/15 space-y-3 relative overflow-hidden">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 flex items-center justify-center font-bold shadow-[0_0_15px_rgba(16,185,129,0.2)]">
                                <i data-lucide="file-text" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="font-extrabold text-sm text-white">SK / PDF Resmi</h4>
                                <p class="text-[11px] text-slate-400">Unduhan publik landing page</p>
                            </div>
                        </div>
                        <p class="text-xs text-slate-300 leading-relaxed">
                            Upload berkas PDF resmi kalender pendidikan untuk tombol unduh publik siswa & wali di landing page.
                        </p>
                        <button onclick="openModal('modal-upload-pdf-calendar')" class="w-full py-2.5 px-4 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white text-xs font-bold shadow-md shadow-emerald-600/30 flex items-center justify-center gap-2 border border-emerald-400/30">
                            <i data-lucide="upload-cloud" class="w-3.5 h-3.5"></i>
                            <span>Upload SK Kalender (PDF)</span>
                        </button>
                    </div>

                    <!-- 4. Tambah Manual & Template -->
                    <div class="card-bento rounded-3xl p-5 border border-white/15 space-y-3 relative overflow-hidden flex flex-col justify-between">
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-2xl bg-indigo-500/20 text-indigo-300 border border-indigo-400/30 flex items-center justify-center font-bold shadow-[0_0_15px_rgba(99,102,241,0.2)]">
                                    <i data-lucide="plus-circle" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <h4 class="font-extrabold text-sm text-white">Tambah & Template</h4>
                                    <p class="text-[11px] text-slate-400">Entri kustom / unduh format</p>
                                </div>
                            </div>
                            <p class="text-xs text-slate-300 leading-relaxed">
                                Tambahkan kegiatan insidental atau unduh template CSV untuk diedit di Microsoft Excel.
                            </p>
                        </div>
                        <div class="grid grid-cols-2 gap-2 pt-1">
                            <button onclick="openCreateCalendarModal()" class="py-2.5 px-3 rounded-xl bg-white/10 hover:bg-white/15 text-white text-xs font-bold border border-white/15 flex items-center justify-center gap-1.5 transition-colors">
                                <i data-lucide="plus" class="w-3.5 h-3.5 text-sky-400"></i>
                                <span>Agenda Baru</span>
                            </button>
                            <a href="index.php?action=download_calendar_template" class="py-2.5 px-3 rounded-xl bg-white/10 hover:bg-white/15 text-slate-200 text-xs font-bold border border-white/15 flex items-center justify-center gap-1.5 transition-colors">
                                <i data-lucide="download" class="w-3.5 h-3.5 text-takalarGold-400"></i>
                                <span>Format CSV</span>
                            </a>
                        </div>
                    </div>

                </div>

                <!-- Status Berkas PDF Kalender Resmi -->
                <div class="card-bento rounded-3xl p-5 border border-white/15 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-white/10 text-emerald-400 border border-white/15 flex items-center justify-center shrink-0">
                            <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-sm text-white flex items-center gap-2">
                                <span>Status Kalender Resmi Sekolah</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-mono bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">TA <?= htmlspecialchars($calendarSettings['academic_year'] ?? '2026/2027') ?> - Semester <?= htmlspecialchars($calendarSettings['semester'] ?? 'GANJIL') ?></span>
                            </h4>
                            <p class="text-xs text-slate-400">
                                <?php if (!empty($calendarSettings['pdf_download_url'])): ?>
                                    Dokumen PDF kalender pendidikan aktif dan siap diunduh oleh pengunjung di landing page.
                                <?php else: ?>
                                    Belum ada berkas PDF yang diunggah. Pengunjung landing page dapat melihat timeline kalender interaktif.
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <?php if (!empty($calendarSettings['pdf_download_url'])): ?>
                            <a href="<?= htmlspecialchars($calendarSettings['pdf_download_url']) ?>" target="_blank" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/15 text-sky-300 text-xs font-bold border border-white/15 flex items-center gap-2 transition-colors">
                                <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                                <span>Lihat Dokumen PDF</span>
                            </a>
                        <?php endif; ?>
                        <a href="index.php?action=clear_calendar" onclick="return confirm('Peringatan: Yakin ingin mengosongkan seluruh agenda kalender akademik?')" class="px-4 py-2 rounded-xl bg-rose-500/20 hover:bg-rose-500/30 text-rose-300 text-xs font-bold border border-rose-400/30 flex items-center gap-1.5 transition-colors">
                            <i data-lucide="trash" class="w-3.5 h-3.5"></i>
                            <span>Kosongkan Semua</span>
                        </a>
                    </div>
                </div>

                <!-- Calendar Events Table (Dark Liquid Glass) -->
                <div class="card-bento rounded-3xl p-6 space-y-4 text-white">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b border-white/10">
                        <div>
                            <h3 class="text-base font-bold text-white flex items-center gap-2">
                                <span>Daftar Agenda & Milestones Kalender Akademik</span>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 font-mono"><?= count($calendarEvents) ?> Agenda</span>
                            </h3>
                            <p class="text-xs text-slate-400">Terbuka secara otomatis di landing page pada section "Kalender Akademik".</p>
                        </div>
                        <span id="calendar-count-badge" class="px-3 py-1 bg-white/[0.08] text-slate-300 font-bold text-xs rounded-full border border-white/15 self-start sm:self-auto font-mono">
                            Menampilkan <?= count($calendarEvents) ?> Kegiatan
                        </span>
                    </div>

                    <!-- Search & Filter Toolbar -->
                    <div class="bg-white/[0.04] rounded-2xl p-3 border border-white/10 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
                        <div class="relative flex-1">
                            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                            <input type="text" id="cal-search-input" oninput="filterCalendar()" placeholder="Cari nama kegiatan, agenda ujian, atau deskripsi..." class="w-full pl-10 pr-9 py-2.5 bg-white/[0.08] border border-white/18 rounded-xl text-xs text-white placeholder-slate-400 focus:border-sky-400 focus:outline-none transition-all">
                            <button type="button" id="cal-search-clear" onclick="clearCalSearch()" class="hidden absolute right-3 top-2.5 text-slate-400 hover:text-white">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <select id="filter-cal-cat" onchange="filterCalendar()" class="px-3 py-2 bg-slate-900/90 border border-white/15 rounded-xl text-xs font-bold text-slate-200 focus:outline-none focus:border-sky-400">
                                <option value="ALL">Semua Kategori</option>
                                <option value="ACADEMIC">📖 Akademik / Rapor</option>
                                <option value="EXAM">📝 Ujian (PTS/PAS/PAT)</option>
                                <option value="VOCATIONAL">⚓ Kejuruan & PKL / UKK</option>
                                <option value="ACTIVITY">🎉 Aktivitas & Upacara</option>
                                <option value="HOLIDAY">🏖️ Libur Semester</option>
                            </select>

                            <select id="filter-cal-audience" onchange="filterCalendar()" class="px-3 py-2 bg-slate-900/90 border border-white/15 rounded-xl text-xs font-bold text-slate-200 focus:outline-none focus:border-sky-400">
                                <option value="ALL">Semua Sasaran</option>
                                <option value="STUDENT">Khusus Siswa</option>
                                <option value="TEACHER">Dewan Guru</option>
                                <option value="GRADE_12">Siswa Kelas XII</option>
                            </select>

                            <button type="button" onclick="resetCalFilters()" title="Reset Filter" class="p-2 bg-white/10 hover:bg-white/15 text-slate-300 hover:text-white rounded-xl border border-white/10 transition-colors">
                                <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="border-b border-white/10 text-slate-400 font-bold uppercase tracking-wider">
                                    <th class="pb-3 w-10">No</th>
                                    <th class="pb-3 w-36">Jadwal Tanggal</th>
                                    <th class="pb-3">Nama Agenda / Kegiatan</th>
                                    <th class="pb-3">Kategori</th>
                                    <th class="pb-3">Sasaran</th>
                                    <th class="pb-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="cal-tbody" class="divide-y divide-white/5">
                                <?php if (empty($calendarEvents)): ?>
                                    <tr>
                                        <td colspan="6" class="py-12 text-center text-slate-400">
                                            <i data-lucide="calendar-off" class="w-8 h-8 mx-auto text-slate-500 mb-2"></i>
                                            Kalender akademik masih kosong. Klik tombol <strong>"Generate Kalender Standar"</strong> di atas untuk membuat jadwal otomatis!
                                        </td>
                                    </tr>
                                <?php endif; ?>

                                <!-- Empty Search Result Row -->
                                <tr id="cal-no-results-row" class="hidden">
                                    <td colspan="6" class="py-10 text-center text-slate-400">
                                        <div class="flex flex-col items-center justify-center space-y-2">
                                            <i data-lucide="search-x" class="w-8 h-8 text-slate-500"></i>
                                            <span class="font-bold text-slate-200">Tidak ada agenda yang cocok dengan filter</span>
                                            <button type="button" onclick="resetCalFilters()" class="px-3 py-1 bg-sky-500/20 text-sky-300 hover:bg-sky-500/30 font-bold text-xs rounded-lg border border-sky-400/30">
                                                Reset Filter
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <?php 
                                $cNo = 1; 
                                foreach ($calendarEvents as $ev): 
                                    $catColor = match($ev['category']) {
                                        'EXAM' => 'bg-sky-500/20 text-sky-300 border-sky-400/30',
                                        'HOLIDAY' => 'bg-rose-500/20 text-rose-300 border-rose-400/30',
                                        'VOCATIONAL' => 'bg-emerald-500/20 text-emerald-300 border-emerald-400/30',
                                        'ACTIVITY' => 'bg-amber-500/20 text-takalarGold-300 border-amber-400/30',
                                        default => 'bg-indigo-500/20 text-indigo-300 border-indigo-400/30',
                                    };

                                    $dateStr = date('d M Y', strtotime($ev['start_date']));
                                    if (!empty($ev['end_date']) && $ev['end_date'] !== $ev['start_date']) {
                                        $dateStr .= ' s.d ' . date('d M Y', strtotime($ev['end_date']));
                                    }
                                ?>
                                    <tr class="cal-row hover:bg-white/[0.04] transition-colors"
                                        data-title="<?= htmlspecialchars(strtolower($ev['title'])) ?>"
                                        data-desc="<?= htmlspecialchars(strtolower($ev['description'] ?? '')) ?>"
                                        data-category="<?= $ev['category'] ?>"
                                        data-audience="<?= $ev['target_audience'] ?>">
                                        <td class="py-3.5 font-semibold text-slate-400 font-mono"><?= $cNo++ ?></td>
                                        
                                        <!-- Tanggal -->
                                        <td class="py-3.5">
                                            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-white/[0.06] border border-white/10 text-[11px] font-mono text-slate-200">
                                                <i data-lucide="clock" class="w-3 h-3 text-sky-400"></i>
                                                <span><?= $dateStr ?></span>
                                            </div>
                                        </td>

                                        <!-- Judul & Deskripsi -->
                                        <td class="py-3.5 max-w-md">
                                            <h4 class="font-bold text-white text-xs leading-snug"><?= htmlspecialchars($ev['title']) ?></h4>
                                            <p class="text-[11px] text-slate-400 mt-0.5 line-clamp-1"><?= htmlspecialchars($ev['description'] ?? '') ?></p>
                                        </td>

                                        <!-- Kategori -->
                                        <td class="py-3.5">
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border <?= $catColor ?>">
                                                <?= htmlspecialchars($ev['category']) ?>
                                            </span>
                                        </td>

                                        <!-- Sasaran -->
                                        <td class="py-3.5">
                                            <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold bg-white/10 text-slate-300 border border-white/10">
                                                <?= $ev['target_audience'] === 'ALL' ? 'Semua' : htmlspecialchars($ev['target_audience']) ?>
                                            </span>
                                        </td>

                                        <!-- Aksi -->
                                        <td class="py-3.5 text-right">
                                            <div class="inline-flex items-center gap-1.5">
                                                <button onclick="editCalendarEvent(<?= htmlspecialchars(json_encode($ev)) ?>)" class="p-1.5 rounded-xl bg-white/10 hover:bg-sky-500/20 hover:text-sky-300 text-slate-300 border border-white/10 transition-colors" title="Edit Agenda">
                                                    <i data-lucide="edit-3" class="w-3.5 h-3.5 text-sky-400"></i>
                                                </button>
                                                <a href="index.php?action=delete_calendar_event&id=<?= $ev['id'] ?>" onclick="return confirm('Hapus agenda ini dari kalender akademik?')" class="p-1.5 rounded-xl bg-white/10 hover:bg-rose-500/20 hover:text-rose-300 text-slate-300 border border-white/10 transition-colors" title="Hapus Agenda">
                                                    <i data-lucide="trash-2" class="w-3.5 h-3.5 text-rose-400"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <!-- ==================== TAB 3: AMANAT KEPALA SEKOLAH ==================== -->
            <div id="tab-content-principal" class="<?= $activeTab === 'principal' ? '' : 'hidden' ?> space-y-6">
                
                <!-- Header Card -->
                <div class="card-bento rounded-3xl p-6 text-white space-y-2">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-white/10">
                        <div>
                            <span class="text-xs font-bold text-takalarGold-400 uppercase tracking-widest font-mono flex items-center gap-1.5">
                                <i data-lucide="shield-check" class="w-3.5 h-3.5 text-takalarGold-400"></i>
                                <span>Profil & Sambutan Pimpinan Satuan Pendidikan</span>
                            </span>
                            <h3 class="text-lg sm:text-xl font-black text-white tracking-tight mt-0.5">Kelola Amanat Kepala Sekolah (Landing Page)</h3>
                            <p class="text-xs text-slate-300">Perbarui foto pimpinan, identitas Kepala UPT, judul sambutan, dan narasi amanat yang tampil resmi di halaman depan portal sekolah.</p>
                        </div>
                        <a href="index.php#profil" target="_blank" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/15 text-white text-xs font-bold border border-white/15 transition-all flex items-center gap-2 self-start sm:self-auto shrink-0 shadow-sm group">
                            <span>Pratinjau Landing Page</span>
                            <i data-lucide="external-link" class="w-3.5 h-3.5 text-sky-400 group-hover:translate-x-0.5 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <!-- Grid Layout: Live Preview (4 cols) & Editor Form (8 cols) -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    
                    <!-- Kolom Kiri: Live Preview Real-Time di Landing Page -->
                    <div class="lg:col-span-4 space-y-4">
                        <div class="p-4 rounded-2xl bg-white/[0.04] border border-white/10">
                            <span class="text-xs font-bold text-slate-300 uppercase tracking-wider block font-mono mb-2 flex items-center gap-1.5">
                                <i data-lucide="eye" class="w-3.5 h-3.5 text-emerald-400"></i>
                                <span>Pratinjau Tampilan Saat Ini</span>
                            </span>
                            
                            <!-- Card Preview Mirip Landing Page -->
                            <div class="p-6 rounded-3xl liquid-glass-dark border border-white/15 shadow-xl flex flex-col items-center text-center space-y-3">
                                <div id="preview-principal-avatar-container">
                                    <?php if (!empty($principalMessage['photo_display_url'])): ?>
                                        <img id="preview-principal-img" src="<?= htmlspecialchars($principalMessage['photo_display_url']) ?>" alt="Foto Kepala Sekolah" class="w-28 h-28 rounded-2xl object-cover shadow-[0_0_25px_rgba(37,99,235,0.35)] border border-white/20">
                                    <?php else: ?>
                                        <div id="preview-principal-initials" class="w-28 h-28 rounded-2xl bg-gradient-to-tr from-brand-900 via-brand-800 to-sky-700 text-takalarGold-400 flex items-center justify-center font-black text-2xl shadow-[0_0_25px_rgba(37,99,235,0.35)] border border-white/20">
                                            KS
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div>
                                    <h4 id="preview-principal-name" class="font-extrabold text-sm text-white leading-tight"><?= htmlspecialchars($principalMessage['principal_name']) ?></h4>
                                    <p id="preview-principal-title" class="text-xs text-takalarGold-400 font-bold mt-1"><?= htmlspecialchars($principalMessage['principal_title'] ?? 'Kepala UPT SMK Negeri 1 Takalar') ?></p>
                                    <p id="preview-principal-nip" class="text-[10px] text-slate-400 font-mono mt-0.5">NIP: <?= htmlspecialchars($principalMessage['principal_nip']) ?></p>
                                </div>

                                <div class="w-full pt-3 border-t border-white/10 text-left space-y-1.5">
                                    <span class="text-[10px] font-mono text-sky-400 uppercase tracking-wider font-bold block">Judul Sambutan:</span>
                                    <h5 id="preview-principal-speech-title" class="text-xs font-black text-white leading-snug"><?= htmlspecialchars($principalMessage['speech_title']) ?></h5>
                                    <p id="preview-principal-speech-excerpt" class="text-[11px] text-slate-300 leading-relaxed line-clamp-4 mt-1 italic">
                                        "<?= htmlspecialchars(mb_substr($principalMessage['speech_content'] ?? '', 0, 150)) ?>..."
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Form Editor Lengkap -->
                    <div class="lg:col-span-8">
                        <div class="card-bento rounded-3xl p-6 sm:p-8 space-y-6 text-white border border-white/20 shadow-2xl">
                            
                            <form action="index.php?action=save_principal_message" method="POST" enctype="multipart/form-data" class="space-y-5">
                                
                                <!-- 1. Upload Foto Kepala Sekolah -->
                                <div class="p-5 rounded-2xl bg-white/[0.04] border border-white/10 space-y-3">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                        <label class="block text-xs font-bold text-slate-200 flex items-center gap-2">
                                            <i data-lucide="camera" class="w-4 h-4 text-takalarGold-400"></i>
                                            <span>Unggah Foto Resmi Kepala Sekolah</span>
                                        </label>
                                        <span class="text-[10px] text-slate-400 font-mono">Format: JPG, PNG, WebP (Maks. 5 MB)</span>
                                    </div>

                                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                                        <input type="file" name="principal_photo" id="input-principal-photo" accept="image/png,image/jpeg,image/webp" onchange="previewPrincipalUpload(this)" class="w-full text-xs text-slate-300 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-sky-500/20 file:text-sky-300 hover:file:bg-sky-500/30 cursor-pointer">
                                    </div>
                                    <p class="text-[11px] text-slate-400">Foto otomatis dikompresi WebP & disimpan ke Cloudflare Object Storage R2 secara instan.</p>

                                    <?php if (!empty($principalMessage['photo_url'])): ?>
                                        <div class="pt-2 border-t border-white/10 flex items-center gap-2">
                                            <label class="flex items-center gap-2 text-xs text-rose-300 hover:text-rose-200 cursor-pointer">
                                                <input type="checkbox" name="remove_photo" value="1" class="rounded bg-white/10 border-white/20 text-rose-500 focus:ring-0">
                                                <span>Hapus foto saat ini dan gunakan inisial avatar bawaan ("KS")</span>
                                            </label>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- 2. Identitas Pimpinan (Nama, NIP, Jabatan) -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-300 mb-1.5">
                                            Nama Lengkap & Gelar Pimpinan <span class="text-rose-400">*</span>
                                        </label>
                                        <input type="text" name="principal_name" id="input-principal-name" oninput="syncPrincipalPreview()" required value="<?= htmlspecialchars($principalMessage['principal_name']) ?>" placeholder="Contoh: Drs. H. Sahabuddin, M.Pd." class="w-full px-3.5 py-2.5 bg-white/[0.08] border border-white/18 rounded-xl text-xs font-medium text-white focus:border-sky-400 focus:outline-none transition-all">
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold text-slate-300 mb-1.5">
                                            Nomor Induk Pegawai (NIP)
                                        </label>
                                        <input type="text" name="principal_nip" id="input-principal-nip" oninput="syncPrincipalPreview()" value="<?= htmlspecialchars($principalMessage['principal_nip']) ?>" placeholder="Contoh: 196908121995121002" class="w-full px-3.5 py-2.5 bg-white/[0.08] border border-white/18 rounded-xl text-xs font-medium text-white font-mono focus:border-sky-400 focus:outline-none transition-all">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-300 mb-1.5">
                                        Jabatan / Satuan Pendidikan
                                    </label>
                                    <input type="text" name="principal_title" id="input-principal-title" oninput="syncPrincipalPreview()" value="<?= htmlspecialchars($principalMessage['principal_title'] ?? 'Kepala UPT SMK Negeri 1 Takalar') ?>" placeholder="Contoh: Kepala UPT SMK Negeri 1 Takalar" class="w-full px-3.5 py-2.5 bg-white/[0.08] border border-white/18 rounded-xl text-xs font-medium text-white focus:border-sky-400 focus:outline-none transition-all">
                                </div>

                                <!-- 3. Judul Amanat / Sambutan -->
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 mb-1.5">
                                        Judul Sambutan / Amanat Pimpinan <span class="text-rose-400">*</span>
                                    </label>
                                    <input type="text" name="speech_title" id="input-principal-speech-title" oninput="syncPrincipalPreview()" required value="<?= htmlspecialchars($principalMessage['speech_title']) ?>" placeholder="Contoh: Membangun Generasi Vokasi Berdaya Saing Tinggi & Berkarakter Mulia" class="w-full px-3.5 py-2.5 bg-white/[0.08] border border-white/18 rounded-xl text-xs font-bold text-white focus:border-sky-400 focus:outline-none transition-all">
                                </div>

                                <!-- 4. Isi Lengkap Sambutan -->
                                <div>
                                    <div class="flex items-center justify-between mb-1.5">
                                        <label class="block text-xs font-bold text-slate-300">
                                            Isi Narasi Sambutan Kepala Sekolah <span class="text-rose-400">*</span>
                                        </label>
                                        <span class="text-[10px] text-slate-400 font-mono">Gunakan spasi baris ganda (Enter 2x) untuk paragraf baru</span>
                                    </div>
                                    <textarea name="speech_content" id="input-principal-speech-content" oninput="syncPrincipalPreview()" rows="8" required placeholder="Tuliskan kata sambutan resmi kepala sekolah untuk warga sekolah, taruna, calon peserta didik, dan mitra industri..." class="w-full px-3.5 py-3 bg-white/[0.08] border border-white/18 rounded-xl text-xs font-normal text-white placeholder-slate-400 focus:border-sky-400 focus:outline-none transition-all leading-relaxed custom-scrollbar"><?= htmlspecialchars($principalMessage['speech_content']) ?></textarea>
                                </div>

                                <!-- Submit Button -->
                                <div class="flex items-center justify-between pt-4 border-t border-white/10">
                                    <span class="text-xs text-slate-400 flex items-center gap-1.5">
                                        <i data-lucide="info" class="w-3.5 h-3.5 text-takalarGold-400"></i>
                                        <span>Perubahan langsung tersimpan dan aktif di portal publik</span>
                                    </span>

                                    <button type="submit" class="px-6 py-3 rounded-xl bg-gradient-to-r from-amber-600 via-amber-500 to-takalarGold-500 hover:from-amber-500 hover:to-takalarGold-400 text-white text-xs font-black shadow-[0_0_20px_rgba(217,119,6,0.35)] flex items-center gap-2 border border-amber-400/40 transition-all active:scale-98">
                                        <i data-lucide="save" class="w-4 h-4"></i>
                                        <span>Simpan Sambutan & Profil Pimpinan</span>
                                    </button>
                                </div>

                            </form>

                        </div>
                    </div>

                </div>

            </div>

        </main>
    </div>
</div>

<!-- ==================== MODAL 1: POST EDITOR (BERITA & COVER & LAMPIRAN) ==================== -->
<div id="modal-post-editor" class="fixed inset-0 bg-slate-950/80 backdrop-blur-md z-50 hidden items-center justify-center p-4">
    <div class="card-bento rounded-3xl max-w-2xl w-full p-6 space-y-4 text-white border border-white/20 shadow-2xl max-h-[90vh] overflow-y-auto custom-scrollbar">
        <div class="flex items-center justify-between pb-3 border-b border-white/10">
            <div>
                <h3 id="post-editor-title" class="text-base font-bold text-white flex items-center gap-2">
                    <i data-lucide="edit" class="w-4 h-4 text-amber-400"></i>
                    <span>Publikasikan Konten Portal Baru</span>
                </h3>
                <p class="text-xs text-slate-400">Warta, berita prestasi, atau pengumuman resmi SMK Negeri 1 Takalar</p>
            </div>
            <button onclick="closeModal('modal-post-editor')" class="p-1.5 rounded-xl bg-white/10 hover:bg-white/15 text-slate-400 hover:text-white transition-colors">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form action="index.php?action=save_post" method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="post_id" id="edit-post-id" value="0">

            <div>
                <label class="block text-xs font-bold text-slate-300 mb-1.5">Judul Artikel / Pengumuman <span class="text-rose-400">*</span></label>
                <input type="text" name="title" id="edit-post-title" required placeholder="Contoh: Penerimaan Peserta Didik Baru (PPDB) 2026/2027 Resmi Dibuka" class="w-full px-3.5 py-2.5 bg-white/[0.08] border border-white/18 rounded-xl text-xs text-white focus:border-sky-400 focus:outline-none transition-all">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">Kategori Konten</label>
                    <select name="category" id="edit-post-cat" class="w-full px-3.5 py-2.5 bg-slate-900/90 border border-white/18 rounded-xl text-xs text-slate-200 focus:border-sky-400">
                        <option value="ANNOUNCEMENT">📢 Pengumuman Resmi</option>
                        <option value="NEWS">📰 Berita Sekolah</option>
                        <option value="AGENDA">🗓️ Agenda & Ujian</option>
                        <option value="CURRICULUM">📚 Kurikulum & SOP</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">Status Publikasi</label>
                    <select name="status" id="edit-post-status" class="w-full px-3.5 py-2.5 bg-slate-900/90 border border-white/18 rounded-xl text-xs text-slate-200 focus:border-sky-400">
                        <option value="PUBLISHED">✓ Terbitkan Langsung (PUBLISHED)</option>
                        <option value="DRAFT">📝 Simpan Sebagai Draf (DRAFT)</option>
                    </select>
                </div>
            </div>

            <!-- Upload Cover & Lampiran Files -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                <!-- Cover Image -->
                <div class="p-3.5 rounded-2xl bg-white/[0.04] border border-white/10 space-y-2">
                    <label class="block text-xs font-bold text-slate-200 flex items-center justify-between">
                        <span class="flex items-center gap-1.5">
                            <i data-lucide="image" class="w-3.5 h-3.5 text-takalarGold-400"></i>
                            <span>Foto Sampul (Cover Berita)</span>
                        </span>
                        <span class="text-[10px] text-slate-400 font-mono">JPG, PNG, WebP</span>
                    </label>
                    <input type="file" name="cover_image" id="edit-post-cover" accept="image/png,image/jpeg,image/webp" onchange="previewCoverImage(this)" class="w-full text-xs text-slate-300 file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-white/10 file:text-white hover:file:bg-white/20 cursor-pointer">
                    <p class="text-[10px] text-slate-400 leading-tight">Otomatis dikompresi WebP & disimpan ke Cloudflare Storage.</p>
                    <div id="cover-preview-container" class="hidden pt-1">
                        <img id="cover-preview-img" src="" alt="Preview" class="w-full h-24 object-cover rounded-xl border border-white/15">
                    </div>
                </div>

                <!-- Attachment Document -->
                <div class="p-3.5 rounded-2xl bg-white/[0.04] border border-white/10 space-y-2">
                    <label class="block text-xs font-bold text-slate-200 flex items-center justify-between">
                        <span class="flex items-center gap-1.5">
                            <i data-lucide="paperclip" class="w-3.5 h-3.5 text-sky-400"></i>
                            <span>Lampiran Dokumen Resmi</span>
                        </span>
                        <span class="text-[10px] text-slate-400 font-mono">PDF, DOCX, ZIP</span>
                    </label>
                    <input type="file" name="attachment_file" id="edit-post-att" accept=".pdf,.doc,.docx,.xls,.xlsx,.zip" class="w-full text-xs text-slate-300 file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-white/10 file:text-white hover:file:bg-white/20 cursor-pointer">
                    <p class="text-[10px] text-slate-400 leading-tight">Surat Edaran, format formulir, atau silabus resmi (Maks 30 MB).</p>
                    <div id="existing-att-container" class="hidden pt-1 text-[11px] text-sky-300 flex items-center gap-1.5 truncate">
                        <i data-lucide="file-check" class="w-3.5 h-3.5 text-emerald-400 shrink-0"></i>
                        <span id="existing-att-name" class="truncate font-mono"></span>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-300 mb-1.5">Ringkasan Singkat (Excerpt Preview)</label>
                <input type="text" name="excerpt" id="edit-post-excerpt" placeholder="Ringkasan 1-2 kalimat untuk preview pembaca..." class="w-full px-3.5 py-2.5 bg-white/[0.08] border border-white/18 rounded-xl text-xs text-white focus:border-sky-400 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-300 mb-1.5">Isi Konten Lengkap</label>
                <textarea name="content" id="edit-post-content" rows="6" placeholder="Tuliskan berita, warta kegiatan, atau petunjuk pengumuman lengkap..." class="w-full px-3.5 py-2.5 bg-white/[0.08] border border-white/18 rounded-xl text-xs text-white focus:border-sky-400 focus:outline-none"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-white/10">
                <button type="button" onclick="closeModal('modal-post-editor')" class="px-4 py-2.5 rounded-xl border border-white/15 text-xs font-semibold text-slate-300 hover:bg-white/10 transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-amber-600 to-amber-700 hover:from-amber-500 hover:to-amber-600 text-white text-xs font-bold shadow-md shadow-amber-600/30 border border-amber-400/30">
                    Simpan Publikasi
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ==================== MODAL 2: UPLOAD DOKUMEN KALENDER (CSV / EXCEL) ==================== -->
<div id="modal-upload-calendar" class="fixed inset-0 bg-slate-950/80 backdrop-blur-md z-50 hidden items-center justify-center p-4">
    <div class="card-bento rounded-3xl max-w-lg w-full p-6 space-y-4 text-white border border-white/20 shadow-2xl">
        <div class="flex items-center justify-between pb-3 border-b border-white/10">
            <div>
                <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <i data-lucide="file-spreadsheet" class="w-4 h-4 text-sky-400"></i>
                    <span>Upload Dokumen Kalender Akademik</span>
                </h3>
                <p class="text-xs text-slate-400">Generate kalender otomatis dari file spreadsheet atau teks CSV</p>
            </div>
            <button onclick="closeModal('modal-upload-calendar')" class="p-1.5 rounded-xl bg-white/10 hover:bg-white/15 text-slate-400 hover:text-white transition-colors">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form action="index.php?action=import_calendar_document" method="POST" enctype="multipart/form-data" class="space-y-4">
            <div class="p-4 rounded-2xl bg-sky-950/30 border border-sky-500/20 text-xs text-sky-200 space-y-2">
                <p class="font-bold flex items-center gap-1.5">
                    <i data-lucide="info" class="w-4 h-4 text-sky-400"></i>
                    <span>Format Dokumen yang Didukung:</span>
                </p>
                <p class="text-[11px] text-slate-300 leading-relaxed">
                    Unggah file CSV dengan kolom: <code class="bg-black/30 px-1 py-0.5 rounded text-sky-300">Tanggal Mulai, Tanggal Selesai, Judul Kegiatan, Kategori, Deskripsi, Sasaran</code>.
                </p>
                <a href="index.php?action=download_calendar_template" class="inline-flex items-center gap-1 text-[11px] font-bold text-takalarGold-400 hover:underline">
                    <i data-lucide="download" class="w-3.5 h-3.5"></i>
                    <span>Download Contoh Format CSV (Excel)</span>
                </a>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-300 mb-1.5">Pilih Berkas Dokumen <span class="text-rose-400">*</span></label>
                <input type="file" name="calendar_file" required accept=".csv,.txt" class="w-full text-xs text-slate-300 file:mr-2 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-sky-600 file:text-white hover:file:bg-sky-500 cursor-pointer">
            </div>

            <div class="space-y-2 pt-1">
                <label class="block text-xs font-bold text-slate-300">Mode Impor Data:</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex items-center gap-2 p-3 rounded-xl bg-white/[0.05] border border-white/10 cursor-pointer hover:bg-white/[0.08]">
                        <input type="radio" name="import_mode" value="append" checked class="text-sky-500">
                        <span class="text-xs text-slate-200 font-medium">Tambahkan (Append)</span>
                    </label>
                    <label class="flex items-center gap-2 p-3 rounded-xl bg-white/[0.05] border border-white/10 cursor-pointer hover:bg-white/[0.08]">
                        <input type="radio" name="import_mode" value="replace" class="text-sky-500">
                        <span class="text-xs text-slate-200 font-medium">Ganti Semua (Replace)</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-white/10">
                <button type="button" onclick="closeModal('modal-upload-calendar')" class="px-4 py-2.5 rounded-xl border border-white/15 text-xs font-semibold text-slate-300 hover:bg-white/10">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-sky-600 to-indigo-600 hover:from-sky-500 hover:to-indigo-500 text-white text-xs font-bold shadow-md shadow-sky-600/30">
                    Proses & Generate Kalender
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ==================== MODAL 3: UPLOAD SK / PDF KALENDER RESMI ==================== -->
<div id="modal-upload-pdf-calendar" class="fixed inset-0 bg-slate-950/80 backdrop-blur-md z-50 hidden items-center justify-center p-4">
    <div class="card-bento rounded-3xl max-w-lg w-full p-6 space-y-4 text-white border border-white/20 shadow-2xl">
        <div class="flex items-center justify-between pb-3 border-b border-white/10">
            <div>
                <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <i data-lucide="file-text" class="w-4 h-4 text-emerald-400"></i>
                    <span>Upload SK / Dokumen PDF Kalender Resmi</span>
                </h3>
                <p class="text-xs text-slate-400">Berkas ini akan muncul pada tombol "Unduh Kalender Resmi (PDF)" di landing page</p>
            </div>
            <button onclick="closeModal('modal-upload-pdf-calendar')" class="p-1.5 rounded-xl bg-white/10 hover:bg-white/15 text-slate-400 hover:text-white transition-colors">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form action="index.php?action=upload_calendar_pdf" method="POST" enctype="multipart/form-data" class="space-y-4">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">Tahun Ajaran</label>
                    <input type="text" name="academic_year" value="<?= htmlspecialchars($calendarSettings['academic_year'] ?? '2026/2027') ?>" required class="w-full px-3 py-2 bg-white/[0.08] border border-white/18 rounded-xl text-xs text-white">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">Semester</label>
                    <select name="semester" class="w-full px-3 py-2 bg-slate-900/90 border border-white/18 rounded-xl text-xs text-white">
                        <option value="GANJIL" <?= ($calendarSettings['semester'] ?? '') === 'GANJIL' ? 'selected' : '' ?>>Ganjil</option>
                        <option value="GENAP" <?= ($calendarSettings['semester'] ?? '') === 'GENAP' ? 'selected' : '' ?>>Genap</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-300 mb-1.5">Pilih Berkas Dokumen PDF Resmi <span class="text-rose-400">*</span></label>
                <input type="file" name="calendar_pdf" required accept=".pdf" class="w-full text-xs text-slate-300 file:mr-2 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-600 file:text-white hover:file:bg-emerald-500 cursor-pointer">
                <p class="text-[10px] text-slate-400 mt-1 leading-tight">Otomatis disimpan secara aman di Cloudflare Storage R2 dengan link unduh publik.</p>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-white/10">
                <button type="button" onclick="closeModal('modal-upload-pdf-calendar')" class="px-4 py-2.5 rounded-xl border border-white/15 text-xs font-semibold text-slate-300 hover:bg-white/10">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white text-xs font-bold shadow-md shadow-emerald-600/30">
                    Simpan & Tampilkan di Landing Page
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ==================== MODAL 4: CALENDAR EVENT EDITOR (MANUAL) ==================== -->
<div id="modal-cal-event-editor" class="fixed inset-0 bg-slate-950/80 backdrop-blur-md z-50 hidden items-center justify-center p-4">
    <div class="card-bento rounded-3xl max-w-lg w-full p-6 space-y-4 text-white border border-white/20 shadow-2xl">
        <div class="flex items-center justify-between pb-3 border-b border-white/10">
            <div>
                <h3 id="cal-event-modal-title" class="text-base font-bold text-white flex items-center gap-2">
                    <i data-lucide="calendar-plus" class="w-4 h-4 text-sky-400"></i>
                    <span>Tambah Agenda Kalender</span>
                </h3>
                <p class="text-xs text-slate-400">Jadwal kegiatan atau milestone akademik sekolah</p>
            </div>
            <button onclick="closeModal('modal-cal-event-editor')" class="p-1.5 rounded-xl bg-white/10 hover:bg-white/15 text-slate-400 hover:text-white transition-colors">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form action="index.php?action=save_calendar_event" method="POST" class="space-y-4">
            <input type="hidden" name="event_id" id="edit-cal-id" value="0">

            <div>
                <label class="block text-xs font-bold text-slate-300 mb-1.5">Nama Kegiatan / Agenda <span class="text-rose-400">*</span></label>
                <input type="text" name="title" id="edit-cal-title" required placeholder="Contoh: Penilaian Akhir Semester (PAS) Ganjil" class="w-full px-3.5 py-2.5 bg-white/[0.08] border border-white/18 rounded-xl text-xs text-white focus:border-sky-400 focus:outline-none">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">Tanggal Mulai <span class="text-rose-400">*</span></label>
                    <input type="date" name="start_date" id="edit-cal-start" required class="w-full px-3 py-2 bg-white/[0.08] border border-white/18 rounded-xl text-xs text-white focus:border-sky-400">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">Tanggal Selesai (Opsi)</label>
                    <input type="date" name="end_date" id="edit-cal-end" class="w-full px-3 py-2 bg-white/[0.08] border border-white/18 rounded-xl text-xs text-white focus:border-sky-400">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">Kategori Kegiatan</label>
                    <select name="category" id="edit-cal-cat" class="w-full px-3 py-2 bg-slate-900/90 border border-white/18 rounded-xl text-xs text-white focus:border-sky-400">
                        <option value="ACADEMIC">📖 Akademik & Rapor</option>
                        <option value="EXAM">📝 Ujian (PTS/PAS/PAT)</option>
                        <option value="VOCATIONAL">⚓ Kejuruan & PKL / UKK</option>
                        <option value="ACTIVITY">🎉 Aktivitas & Upacara</option>
                        <option value="HOLIDAY">🏖️ Libur Semester</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">Sasaran Peserta</label>
                    <select name="target_audience" id="edit-cal-audience" class="w-full px-3 py-2 bg-slate-900/90 border border-white/18 rounded-xl text-xs text-white focus:border-sky-400">
                        <option value="ALL">Semua Sivitas</option>
                        <option value="STUDENT">Seluruh Siswa</option>
                        <option value="TEACHER">Dewan Guru</option>
                        <option value="GRADE_12">Khusus Kelas XII</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-300 mb-1.5">Deskripsi / Keterangan Singkat</label>
                <textarea name="description" id="edit-cal-desc" rows="3" placeholder="Jelaskan detail petunjuk kegiatan atau jadwal pelaksanaan..." class="w-full px-3.5 py-2.5 bg-white/[0.08] border border-white/18 rounded-xl text-xs text-white focus:border-sky-400 focus:outline-none"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-white/10">
                <button type="button" onclick="closeModal('modal-cal-event-editor')" class="px-4 py-2.5 rounded-xl border border-white/15 text-xs font-semibold text-slate-300 hover:bg-white/10">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-sky-600 to-indigo-600 hover:from-sky-500 hover:to-indigo-500 text-white text-xs font-bold shadow-md shadow-sky-600/30">
                    Simpan Agenda
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// ================= TAB SWITCHER =================
function switchTab(tab) {
    const postTab = document.getElementById('tab-content-posts');
    const calTab = document.getElementById('tab-content-calendar');
    const princTab = document.getElementById('tab-content-principal');
    const btnPosts = document.getElementById('btn-tab-posts');
    const btnCal = document.getElementById('btn-tab-calendar');
    const btnPrinc = document.getElementById('btn-tab-principal');

    const activeClass = 'bg-sky-500/25 text-sky-300 border border-sky-400/30 shadow-[0_0_15px_rgba(56,189,248,0.25)]';
    const inactiveClass = 'text-slate-300 hover:text-white';

    if (postTab) postTab.classList.toggle('hidden', tab !== 'posts');
    if (calTab) calTab.classList.toggle('hidden', tab !== 'calendar');
    if (princTab) princTab.classList.toggle('hidden', tab !== 'principal');

    if (btnPosts) btnPosts.className = 'px-4 py-2.5 rounded-xl transition-all flex items-center gap-2 ' + (tab === 'posts' ? activeClass : inactiveClass);
    if (btnCal) btnCal.className = 'px-4 py-2.5 rounded-xl transition-all flex items-center gap-2 ' + (tab === 'calendar' ? activeClass : inactiveClass);
    if (btnPrinc) btnPrinc.className = 'px-4 py-2.5 rounded-xl transition-all flex items-center gap-2 ' + (tab === 'principal' ? activeClass : inactiveClass);

    try {
        const url = new URL(window.location);
        url.searchParams.set('tab', tab);
        window.history.replaceState({}, '', url);
    } catch(e) {}
}

function syncPrincipalPreview() {
    const name = document.getElementById('input-principal-name')?.value || 'Drs. H. Sahabuddin, M.Pd.';
    const nip = document.getElementById('input-principal-nip')?.value || '';
    const title = document.getElementById('input-principal-title')?.value || 'Kepala UPT SMK Negeri 1 Takalar';
    const sTitle = document.getElementById('input-principal-speech-title')?.value || 'Amanat Pimpinan Sekolah';
    const sContent = document.getElementById('input-principal-speech-content')?.value || '';

    const pName = document.getElementById('preview-principal-name');
    const pNip = document.getElementById('preview-principal-nip');
    const pTitle = document.getElementById('preview-principal-title');
    const pSpeechTitle = document.getElementById('preview-principal-speech-title');
    const pSpeechExcerpt = document.getElementById('preview-principal-speech-excerpt');

    if (pName) pName.innerText = name;
    if (pNip) pNip.innerText = nip ? 'NIP: ' + nip : '';
    if (pTitle) pTitle.innerText = title;
    if (pSpeechTitle) pSpeechTitle.innerText = sTitle;
    if (pSpeechExcerpt) {
        pSpeechExcerpt.innerText = sContent ? '"' + sContent.substring(0, 150) + (sContent.length > 150 ? '...' : '') + '"' : '';
    }
}

function previewPrincipalUpload(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const container = document.getElementById('preview-principal-avatar-container');
            if (container) {
                container.innerHTML = `<img id="preview-principal-img" src="${e.target.result}" alt="Foto Kepala Sekolah" class="w-28 h-28 rounded-2xl object-cover shadow-[0_0_25px_rgba(37,99,235,0.35)] border border-white/20">`;
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// ================= MODAL POST FUNCTIONS =================
function openCreatePostModal() {
    document.getElementById('edit-post-id').value = '0';
    document.getElementById('post-editor-title').querySelector('span').innerText = 'Publikasikan Konten Portal Baru';
    document.getElementById('edit-post-title').value = '';
    document.getElementById('edit-post-excerpt').value = '';
    document.getElementById('edit-post-content').value = '';
    document.getElementById('edit-post-status').value = 'PUBLISHED';
    document.getElementById('edit-post-cover').value = '';
    document.getElementById('edit-post-att').value = '';
    document.getElementById('cover-preview-container').classList.add('hidden');
    document.getElementById('existing-att-container').classList.add('hidden');
    openModal('modal-post-editor');
}

function editPost(post) {
    document.getElementById('edit-post-id').value = post.id;
    document.getElementById('post-editor-title').querySelector('span').innerText = 'Edit Konten Publikasi';
    document.getElementById('edit-post-title').value = post.title;
    document.getElementById('edit-post-cat').value = post.category;
    document.getElementById('edit-post-status').value = post.status;
    document.getElementById('edit-post-excerpt').value = post.excerpt || '';
    document.getElementById('edit-post-content').value = post.content || '';

    // Preview Cover jika ada
    const prevCont = document.getElementById('cover-preview-container');
    const prevImg = document.getElementById('cover-preview-img');
    if (post.cover_image_url) {
        prevImg.src = post.cover_image_url;
        prevCont.classList.remove('hidden');
    } else {
        prevCont.classList.add('hidden');
    }

    // Status attachment jika ada
    const attCont = document.getElementById('existing-att-container');
    const attName = document.getElementById('existing-att-name');
    if (post.attachment_file) {
        attName.innerText = post.attachment_name || post.attachment_file;
        attCont.classList.remove('hidden');
    } else {
        attCont.classList.add('hidden');
    }

    openModal('modal-post-editor');
}

function previewCoverImage(input) {
    const prevCont = document.getElementById('cover-preview-container');
    const prevImg = document.getElementById('cover-preview-img');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            prevImg.src = e.target.result;
            prevCont.classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// ================= MODAL CALENDAR FUNCTIONS =================
function openCreateCalendarModal() {
    document.getElementById('edit-cal-id').value = '0';
    document.getElementById('cal-event-modal-title').querySelector('span').innerText = 'Tambah Agenda Kalender';
    document.getElementById('edit-cal-title').value = '';
    document.getElementById('edit-cal-start').value = '';
    document.getElementById('edit-cal-end').value = '';
    document.getElementById('edit-cal-cat').value = 'ACADEMIC';
    document.getElementById('edit-cal-audience').value = 'ALL';
    document.getElementById('edit-cal-desc').value = '';
    openModal('modal-cal-event-editor');
}

function editCalendarEvent(ev) {
    document.getElementById('edit-cal-id').value = ev.id;
    document.getElementById('cal-event-modal-title').querySelector('span').innerText = 'Edit Agenda Kalender';
    document.getElementById('edit-cal-title').value = ev.title;
    document.getElementById('edit-cal-start').value = ev.start_date;
    document.getElementById('edit-cal-end').value = ev.end_date || '';
    document.getElementById('edit-cal-cat').value = ev.category;
    document.getElementById('edit-cal-audience').value = ev.target_audience;
    document.getElementById('edit-cal-desc').value = ev.description || '';
    openModal('modal-cal-event-editor');
}

// ================= FILTER & SEARCH CMS POSTS =================
function filterCMS() {
    const query = (document.getElementById('cms-search-input').value || '').trim().toLowerCase();
    const status = document.getElementById('filter-cms-status').value;
    const cat = document.getElementById('filter-cms-cat').value;

    const clearBtn = document.getElementById('cms-search-clear');
    if (clearBtn) clearBtn.classList.toggle('hidden', query.length === 0);

    const rows = document.querySelectorAll('.post-row');
    let visibleCount = 0;

    rows.forEach(row => {
        const title = row.getAttribute('data-title') || '';
        const excerpt = row.getAttribute('data-excerpt') || '';
        const author = row.getAttribute('data-author') || '';
        const rowCategory = row.getAttribute('data-category') || '';
        const rowStatus = row.getAttribute('data-status') || '';

        const matchesQuery = query === '' || title.includes(query) || excerpt.includes(query) || author.includes(query);
        const matchesStatus = status === 'ALL' || rowStatus === status;
        const matchesCat = cat === 'ALL' || rowCategory === cat;

        if (matchesQuery && matchesStatus && matchesCat) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });

    const badge = document.getElementById('cms-count-badge');
    if (badge) badge.innerText = 'Menampilkan ' + visibleCount + ' Postingan';

    const noResults = document.getElementById('cms-no-results-row');
    if (noResults) noResults.classList.toggle('hidden', visibleCount > 0);
}

function clearCMSSearch() {
    document.getElementById('cms-search-input').value = '';
    filterCMS();
    document.getElementById('cms-search-input').focus();
}

function resetCMSFilters() {
    document.getElementById('cms-search-input').value = '';
    document.getElementById('filter-cms-status').value = 'ALL';
    document.getElementById('filter-cms-cat').value = 'ALL';
    filterCMS();
}

// ================= FILTER & SEARCH CALENDAR =================
function filterCalendar() {
    const query = (document.getElementById('cal-search-input').value || '').trim().toLowerCase();
    const cat = document.getElementById('filter-cal-cat').value;
    const aud = document.getElementById('filter-cal-audience').value;

    const clearBtn = document.getElementById('cal-search-clear');
    if (clearBtn) clearBtn.classList.toggle('hidden', query.length === 0);

    const rows = document.querySelectorAll('.cal-row');
    let visibleCount = 0;

    rows.forEach(row => {
        const title = row.getAttribute('data-title') || '';
        const desc = row.getAttribute('data-desc') || '';
        const rowCat = row.getAttribute('data-category') || '';
        const rowAud = row.getAttribute('data-audience') || '';

        const matchesQuery = query === '' || title.includes(query) || desc.includes(query);
        const matchesCat = cat === 'ALL' || rowCat === cat;
        const matchesAud = aud === 'ALL' || rowAud === aud;

        if (matchesQuery && matchesCat && matchesAud) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });

    const badge = document.getElementById('calendar-count-badge');
    if (badge) badge.innerText = 'Menampilkan ' + visibleCount + ' Kegiatan';

    const noResults = document.getElementById('cal-no-results-row');
    if (noResults) noResults.classList.toggle('hidden', visibleCount > 0);
}

function clearCalSearch() {
    document.getElementById('cal-search-input').value = '';
    filterCalendar();
    document.getElementById('cal-search-input').focus();
}

function resetCalFilters() {
    document.getElementById('cal-search-input').value = '';
    document.getElementById('filter-cal-cat').value = 'ALL';
    document.getElementById('filter-cal-audience').value = 'ALL';
    filterCalendar();
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
