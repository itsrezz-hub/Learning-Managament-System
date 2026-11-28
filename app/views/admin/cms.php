<?php
// app/views/admin/cms.php
if (!defined('APP_INIT')) die('Direct access not permitted');
require_once __DIR__ . '/../layouts/header.php';

$currentCat = $_GET['cat'] ?? 'ALL';
?>

<div class="flex-1 flex overflow-hidden">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto custom-scrollbar">
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

        <main class="p-8 space-y-8">
            
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="text-xs font-bold text-amber-600 uppercase tracking-wider">Content Management System</span>
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">CMS & Portal Berita Sekolah</h2>
                    <p class="text-xs text-slate-500">Kelola pengumuman, berita prestasi, agenda sekolah, dan silabus kurikulum publik</p>
                </div>

                <button onclick="openCreatePostModal()" class="px-5 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold shadow-md shadow-amber-600/20 flex items-center gap-2">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i>
                    <span>Tulis Konten Baru</span>
                </button>
            </div>

            <!-- Category Filter Tabs -->
            <div class="flex items-center gap-2 overflow-x-auto pb-2 custom-scrollbar">
                <a href="index.php?page=admin_cms&cat=ALL" class="px-4 py-2 rounded-xl text-xs font-bold transition-all <?= $currentCat === 'ALL' ? 'bg-amber-600 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-50 border border-slate-200' ?>">
                    Semua Kategori
                </a>
                <a href="index.php?page=admin_cms&cat=ANNOUNCEMENT" class="px-4 py-2 rounded-xl text-xs font-bold transition-all <?= $currentCat === 'ANNOUNCEMENT' ? 'bg-amber-600 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-50 border border-slate-200' ?>">
                    📢 Pengumuman
                </a>
                <a href="index.php?page=admin_cms&cat=NEWS" class="px-4 py-2 rounded-xl text-xs font-bold transition-all <?= $currentCat === 'NEWS' ? 'bg-amber-600 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-50 border border-slate-200' ?>">
                    📰 Berita Sekolah
                </a>
                <a href="index.php?page=admin_cms&cat=AGENDA" class="px-4 py-2 rounded-xl text-xs font-bold transition-all <?= $currentCat === 'AGENDA' ? 'bg-amber-600 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-50 border border-slate-200' ?>">
                    🗓️ Agenda & PAS
                </a>
                <a href="index.php?page=admin_cms&cat=CURRICULUM" class="px-4 py-2 rounded-xl text-xs font-bold transition-all <?= $currentCat === 'CURRICULUM' ? 'bg-amber-600 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-50 border border-slate-200' ?>">
                    📚 Kurikulum / SOP
                </a>
            </div>

            <!-- Posts Table -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Daftar Publikasi Konten (<?= count($posts) ?> Postingan)</h3>
                        <p class="text-xs text-slate-500">Terbuka untuk umum di portal sekolah</p>
                    </div>
                    <span id="cms-count-badge" class="px-3 py-1 bg-slate-100 text-slate-700 font-bold text-xs rounded-full border border-slate-200 self-start sm:self-auto">
                        Menampilkan <?= count($posts) ?> Postingan
                    </span>
                </div>

                <!-- Search & Multi-Type Filter Toolbar -->
                <div class="bg-slate-50/80 rounded-2xl p-3 border border-slate-200/80 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
                    <!-- Search Input -->
                    <div class="relative flex-1">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                        <input type="text" id="cms-search-input" oninput="filterCMS()" placeholder="Cari judul artikel, pengumuman, atau penulis..." class="w-full pl-10 pr-9 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-amber-500 focus:outline-none transition-all">
                        <button type="button" id="cms-search-clear" onclick="clearCMSSearch()" class="hidden absolute right-3 top-2.5 text-slate-400 hover:text-slate-600">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <!-- Filter: Status Publikasi -->
                        <select id="filter-cms-status" onchange="filterCMS()" class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-amber-500">
                            <option value="ALL">Semua Status Publikasi</option>
                            <option value="PUBLISHED">✓ Terbit (PUBLISHED)</option>
                            <option value="DRAFT">📝 Draf (DRAFT)</option>
                        </select>

                        <!-- Filter: Kategori Artikel -->
                        <select id="filter-cms-cat" onchange="filterCMS()" class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-amber-500">
                            <option value="ALL">Semua Kategori</option>
                            <option value="ANNOUNCEMENT">📢 Pengumuman</option>
                            <option value="NEWS">📰 Berita Sekolah</option>
                            <option value="AGENDA">🗓️ Agenda & PAS</option>
                            <option value="CURRICULUM">📚 Kurikulum / SOP</option>
                        </select>

                        <button type="button" onclick="resetCMSFilters()" title="Reset Filter" class="p-2 bg-white hover:bg-slate-100 text-slate-600 rounded-xl border border-slate-200 transition-colors">
                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider">
                                <th class="pb-3 w-10">No</th>
                                <th class="pb-3">Judul Artikel / Informasi</th>
                                <th class="pb-3">Kategori</th>
                                <th class="pb-3">Penulis (Author)</th>
                                <th class="pb-3 text-center">Status</th>
                                <th class="pb-3 text-center">Dibaca</th>
                                <th class="pb-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="cms-tbody" class="divide-y divide-slate-100">
                            <?php if (empty($posts)): ?>
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-slate-400">
                                        Belum ada konten publikasi terdaftar.
                                    </td>
                                </tr>
                            <?php endif; ?>

                            <!-- Empty Search Result Row -->
                            <tr id="cms-no-results-row" class="hidden">
                                <td colspan="7" class="py-10 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center space-y-2">
                                        <i data-lucide="search-x" class="w-8 h-8 text-slate-300"></i>
                                        <span class="font-bold text-slate-700">Tidak ada artikel atau pengumuman yang cocok dengan filter</span>
                                        <button type="button" onclick="resetCMSFilters()" class="px-3 py-1 bg-amber-50 text-amber-700 hover:bg-amber-100 font-bold text-xs rounded-lg border border-amber-200">
                                            Reset Filter
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <?php $no = 1; foreach ($posts as $p): ?>
                                <tr class="post-row hover:bg-slate-50/50"
                                    data-title="<?= htmlspecialchars(strtolower($p['title'])) ?>"
                                    data-excerpt="<?= htmlspecialchars(strtolower($p['excerpt'] ?? '')) ?>"
                                    data-author="<?= htmlspecialchars(strtolower($p['author_name'] ?? 'admin tu')) ?>"
                                    data-category="<?= $p['category'] ?>"
                                    data-status="<?= $p['status'] ?>">
                                    <td class="py-3.5 font-semibold text-slate-400"><?= $no++ ?></td>
                                    <td class="py-3.5 max-w-md">
                                        <h4 class="font-bold text-slate-900 text-xs leading-snug"><?= htmlspecialchars($p['title']) ?></h4>
                                        <p class="text-[11px] text-slate-400 mt-0.5 line-clamp-1"><?= htmlspecialchars($p['excerpt'] ?? '') ?></p>
                                    </td>
                                    <td class="py-3.5">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                            <?= htmlspecialchars($p['category']) ?>
                                        </span>
                                    </td>
                                    <td class="py-3.5 font-medium text-slate-700"><?= htmlspecialchars($p['author_name'] ?? 'Admin TU') ?></td>
                                    <td class="py-3.5 text-center">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold <?= $p['status'] === 'PUBLISHED' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' ?>">
                                            <?= $p['status'] ?>
                                        </span>
                                    </td>
                                    <td class="py-3.5 text-center font-bold text-slate-600"><?= number_format($p['views_count']) ?> &times;</td>
                                    <td class="py-3.5 text-right">
                                        <div class="inline-flex items-center gap-1.5">
                                            <button onclick="editPost(<?= htmlspecialchars(json_encode($p)) ?>)" class="p-1.5 rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-900" title="Edit Konten">
                                                <i data-lucide="edit" class="w-4 h-4"></i>
                                            </button>
                                            <a href="index.php?action=delete_post&id=<?= $p['id'] ?>" onclick="return confirm('Hapus artikel ini?')" class="p-1.5 rounded-lg text-slate-400 hover:bg-rose-50 hover:text-rose-600" title="Hapus Konten">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>
</div>

<!-- Modal: Post Editor -->
<div id="modal-post-editor" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-2xl w-full p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 id="post-editor-title" class="text-base font-bold text-slate-900">Publikasikan Konten Portal Baru</h3>
                <p class="text-xs text-slate-500">Artikel, berita atau pengumuman resmi SMK Negeri 1 Takalar</p>
            </div>
            <button onclick="closeModal('modal-post-editor')" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="index.php?action=save_post" method="POST" class="space-y-4">
            <input type="hidden" name="post_id" id="edit-post-id" value="0">

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Artikel / Pengumuman</label>
                <input type="text" name="title" id="edit-post-title" required placeholder="Contoh: Penerimaan Peserta Didik Baru (PPDB) 2026 Dibuka" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-amber-500 focus:outline-none">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori</label>
                    <select name="category" id="edit-post-cat" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                        <option value="ANNOUNCEMENT">Pengumuman Resmi</option>
                        <option value="NEWS">Berita Sekolah</option>
                        <option value="AGENDA">Agenda & Ujian</option>
                        <option value="CURRICULUM">Kurikulum & SOP</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Status Publikasi</label>
                    <select name="status" id="edit-post-status" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                        <option value="PUBLISHED">Terbitkan Langsung (PUBLISHED)</option>
                        <option value="DRAFT">Simpan Sebagai Draf (DRAFT)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Ringkasan Singkat (Excerpt)</label>
                <input type="text" name="excerpt" id="edit-post-excerpt" placeholder="Ringkasan 1-2 kalimat untuk preview pembaca..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-amber-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Isi Konten Lengkap</label>
                <textarea name="content" id="edit-post-content" rows="6" placeholder="Tuliskan berita atau instruksi pengumuman lengkap..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-amber-500"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeModal('modal-post-editor')" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold shadow-md shadow-amber-600/20">Simpan Publikasi</button>
            </div>
        </form>
    </div>
</div>

<script>
function openCreatePostModal() {
    document.getElementById('edit-post-id').value = '0';
    document.getElementById('post-editor-title').innerText = 'Publikasikan Konten Portal Baru';
    document.getElementById('edit-post-title').value = '';
    document.getElementById('edit-post-excerpt').value = '';
    document.getElementById('edit-post-content').value = '';
    document.getElementById('edit-post-status').value = 'PUBLISHED';
    openModal('modal-post-editor');
}

function editPost(post) {
    document.getElementById('edit-post-id').value = post.id;
    document.getElementById('post-editor-title').innerText = 'Edit Konten Publikasi';
    document.getElementById('edit-post-title').value = post.title;
    document.getElementById('edit-post-cat').value = post.category;
    document.getElementById('edit-post-status').value = post.status;
    document.getElementById('edit-post-excerpt').value = post.excerpt || '';
    document.getElementById('edit-post-content').value = post.content || '';
    openModal('modal-post-editor');
}

// ==================== FILTER & SEARCH CMS ====================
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
    if (noResults) {
        noResults.classList.toggle('hidden', visibleCount > 0);
    }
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
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
