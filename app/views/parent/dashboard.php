<?php
// app/views/parent/dashboard.php
if (!defined('APP_INIT')) die('Direct access not permitted');
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="flex-1 flex overflow-hidden">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto custom-scrollbar">
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

        <main class="p-8 space-y-8">
            
            <!-- Child Profile Header -->
            <div class="bg-gradient-to-r from-purple-800 via-indigo-700 to-sky-800 rounded-3xl p-8 text-white shadow-xl shadow-purple-800/10 flex flex-col md:flex-row md:items-center justify-between gap-6 relative overflow-hidden">
                <div class="absolute -right-12 -bottom-12 w-64 h-64 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>

                <div class="flex items-center gap-5 relative z-10">
                    <div class="w-16 h-16 rounded-2xl bg-white/20 backdrop-blur-md p-1 border border-white/30 shrink-0 flex items-center justify-center text-2xl font-bold">
                        RP
                    </div>
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="px-2.5 py-0.5 rounded-full bg-purple-500/40 text-purple-100 text-[11px] font-semibold border border-white/20">
                                <?= htmlspecialchars($child['class_name'] ?? 'XII RPL 1') ?>
                            </span>
                            <span class="text-xs text-purple-200">NISN: <?= htmlspecialchars($child['nisn'] ?? '20210084') ?></span>
                        </div>
                        <h2 class="text-2xl font-extrabold tracking-tight leading-tight">Pemantauan: <?= htmlspecialchars($child['child_name'] ?? 'Rayhan Pratama') ?></h2>
                        <p class="text-xs text-purple-100/90 mt-1">Orang Tua / Wali: <?= htmlspecialchars($user['name']) ?> &bull; Wali Kelas: <?= htmlspecialchars($child['homeroom_teacher_name'] ?? 'Mr. Mark Jefferson, M.Kom.') ?></p>
                    </div>
                </div>

                <div class="flex items-center gap-3 relative z-10">
                    <a href="index.php?page=print_report&student_id=<?= $studentId ?>" target="_blank" class="px-4 py-2.5 rounded-xl bg-white text-purple-900 hover:bg-purple-50 text-xs font-bold shadow-md transition-all flex items-center gap-2">
                        <i data-lucide="printer" class="w-4 h-4 text-emerald-600"></i>
                        <span>Cetak Rapor Resmi Anak</span>
                    </a>
                </div>
            </div>

            <!-- 3 Metrics Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Rata-rata Nilai Anak</p>
                        <h3 class="text-2xl font-black text-slate-900 mt-1">88.5</h3>
                        <p class="text-[11px] text-emerald-600 font-medium mt-1">Predikat A (Sangat Memuaskan)</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 border border-emerald-100">
                        <i data-lucide="award" class="w-6 h-6"></i>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Tingkat Kehadiran Kelas</p>
                        <h3 class="text-2xl font-black text-slate-900 mt-1">96%</h3>
                        <p class="text-[11px] text-sky-600 font-medium mt-1">Hadir 15 dari 16 pertemuan</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0 border border-sky-100">
                        <i data-lucide="check-circle" class="w-6 h-6"></i>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Status Administrasi SPP</p>
                        <h3 class="text-2xl font-black text-emerald-600 mt-1">LUNAS</h3>
                        <p class="text-[11px] text-slate-500 font-medium mt-1">Semester Ganjil 2026/2027</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0 border border-purple-100">
                        <i data-lucide="credit-card" class="w-6 h-6"></i>
                    </div>
                </div>
            </div>

            <!-- Subject Grades Table Section -->
            <div id="grades" class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-base font-bold text-slate-900">Rincian Capaian Nilai Akademik Anak</h3>
                            <span id="parent-grades-count-badge" class="text-xs font-semibold bg-slate-100 text-slate-600 px-2.5 py-0.5 rounded-full border border-slate-200">
                                Menampilkan <?= count($grades) ?> mata pelajaran
                            </span>
                        </div>
                        <p class="text-xs text-slate-500">Transparansi nilai tugas, kuis, UTS, dan UAS yang dievaluasi langsung oleh guru</p>
                    </div>
                    <span class="text-xs font-bold text-sky-700 bg-sky-50 px-3 py-1.5 rounded-xl border border-sky-200 self-start sm:self-auto">
                        Kurikulum Merdeka 2026
                    </span>
                </div>

                <!-- Search Bar & Multi-Type Filter -->
                <div class="flex flex-wrap items-center gap-2.5 pt-1">
                    <div class="relative flex-1 min-w-[200px]">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                        <input type="text" id="parent-grade-search" oninput="filterParentGrades()" placeholder="Cari mata pelajaran atau guru..." class="w-full pl-9 pr-8 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 transition-all">
                        <button id="parent-grade-search-clear" onclick="clearParentGradeSearch()" class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 p-0.5 rounded-md hover:bg-slate-200/50">
                            <i data-lucide="x" class="w-3.5 h-3.5"></i>
                        </button>
                    </div>

                    <select id="parent-grade-filter-predikat" onchange="filterParentGrades()" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500">
                        <option value="ALL">Semua Predikat</option>
                        <option value="A">Predikat A</option>
                        <option value="B+">Predikat B+</option>
                        <option value="B">Predikat B</option>
                        <option value="C">Predikat C</option>
                    </select>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider">
                                <th class="pb-3 w-10">No</th>
                                <th class="pb-3">Mata Pelajaran</th>
                                <th class="pb-3">Guru Pengampu</th>
                                <th class="pb-3 text-center">Tugas</th>
                                <th class="pb-3 text-center">Kuis</th>
                                <th class="pb-3 text-center">UTS</th>
                                <th class="pb-3 text-center">UAS</th>
                                <th class="pb-3 text-center">Nilai Akhir (NA)</th>
                                <th class="pb-3 text-center">Predikat</th>
                            </tr>
                        </thead>
                        <tbody id="parent-grades-table-body" class="divide-y divide-slate-100">
                            <?php $no = 1; foreach ($grades as $g): ?>
                                <tr class="hover:bg-slate-50/50 parent-grade-row"
                                    data-name="<?= htmlspecialchars(strtolower($g['name'])) ?>"
                                    data-teacher="<?= htmlspecialchars(strtolower($g['teacher'])) ?>"
                                    data-letter="<?= htmlspecialchars($g['letter']) ?>">
                                    <td class="py-3.5 font-semibold text-slate-400 parent-grade-num"><?= $no++ ?></td>
                                    <td class="py-3.5 font-bold text-slate-900"><?= htmlspecialchars($g['name']) ?></td>
                                    <td class="py-3.5 text-slate-600"><?= htmlspecialchars($g['teacher']) ?></td>
                                    <td class="py-3.5 text-center text-slate-700 font-semibold"><?= $g['tasks'] ?></td>
                                    <td class="py-3.5 text-center text-slate-700 font-semibold"><?= $g['quiz'] ?></td>
                                    <td class="py-3.5 text-center text-slate-700 font-semibold"><?= $g['mid'] ?></td>
                                    <td class="py-3.5 text-center text-slate-700 font-semibold"><?= $g['final'] ?></td>
                                    <td class="py-3.5 text-center font-black text-sky-700 text-sm"><?= $g['na'] ?></td>
                                    <td class="py-3.5 text-center">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800">
                                            <?= $g['letter'] ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                            <!-- Empty Search Row -->
                            <tr id="parent-grades-no-results-row" class="hidden">
                                <td colspan="9" class="py-8 text-center">
                                    <div class="flex flex-col items-center justify-center space-y-2">
                                        <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                                            <i data-lucide="search-x" class="w-5 h-5"></i>
                                        </div>
                                        <p class="text-xs font-bold text-slate-700">Tidak ada nilai mata pelajaran yang sesuai</p>
                                        <p class="text-[11px] text-slate-400">Coba ubah kata kunci pencarian atau ganti filter predikat.</p>
                                        <button onclick="resetParentGradeFilters()" class="mt-1 px-3 py-1 bg-sky-50 text-sky-700 hover:bg-sky-100 rounded-lg text-xs font-bold transition-all">
                                            Reset Filter
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 2-Columns: Character Notes & SPP Payments -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                
                <!-- Left: Homeroom Character Notes (6 Cols) -->
                <div class="lg:col-span-6 bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
                    <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                        <div class="w-10 h-10 rounded-2xl bg-emerald-100 text-emerald-700 font-bold flex items-center justify-center shrink-0">
                            <i data-lucide="message-square" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Catatan Perkembangan Karakter Siswa</h3>
                            <p class="text-[11px] text-slate-500">Evaluasi sikap & ketekunan dari Wali Kelas</p>
                        </div>
                    </div>

                    <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200/60 space-y-3 text-xs">
                        <p class="text-slate-700 leading-relaxed italic">
                            "<?= !empty($reportNote['spiritual_social_notes']) ? htmlspecialchars($reportNote['spiritual_social_notes']) : 'Rayhan menunjukkan antusiasme yang sangat tinggi dalam praktikum rekayasa perangkat lunak. Disiplin dalam pengumpulan tugas, santun kepada bapak/ibu guru, dan selalu aktif berkolaborasi memecahkan error logic pada kode teman sekelompoknya. Pertahankan prestasi dan karakter terpuji ini!' ?>"
                        </p>
                        <?php if (!empty($reportNote['academic_notes'])): ?>
                            <div class="p-2.5 rounded-lg border border-slate-200/80 bg-white text-[11px] text-slate-700">
                                <strong class="text-emerald-800">Capaian Akademik:</strong> <?= htmlspecialchars($reportNote['academic_notes']) ?>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($reportNote['extracurricular_notes'])): ?>
                            <div class="text-[11px] text-slate-500">
                                <strong>Ekstrakurikuler:</strong> <?= htmlspecialchars($reportNote['extracurricular_notes']) ?>
                            </div>
                        <?php endif; ?>
                        <div class="pt-2 border-t border-slate-200/80 flex items-center justify-between text-[11px]">
                            <span class="font-bold text-slate-800"><?= htmlspecialchars($child['homeroom_teacher_name'] ?? 'Mr. Mark Jefferson, M.Kom.') ?></span>
                            <span class="text-slate-400">Wali Kelas <?= htmlspecialchars($child['class_name'] ?? 'XII RPL 1') ?></span>
                        </div>
                    </div>
                </div>

                <!-- Right: Invoices & SPP (6 Cols) -->
                <div id="invoices" class="lg:col-span-6 bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-sky-100 text-sky-700 font-bold flex items-center justify-center shrink-0">
                                <i data-lucide="receipt" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">Status Pembayaran & Administrasi SPP</h3>
                                <p class="text-[11px] text-slate-500">Kwitansi resmi tata usaha sekolah</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <?php foreach ($invoices as $inv): ?>
                            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70 flex items-center justify-between gap-3 text-xs">
                                <div>
                                    <h4 class="font-bold text-slate-900"><?= htmlspecialchars($inv['title']) ?></h4>
                                    <p class="text-[11px] text-slate-500">Rp <?= number_format($inv['amount'], 0, ',', '.') ?> &bull; No: <?= htmlspecialchars($inv['receipt_number']) ?></p>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        <?= $inv['status'] === 'PAID' ? 'LUNAS' : 'BELUM BAYAR' ?>
                                    </span>
                                    <button onclick="alert('Kwitansi Pembayaran Resmi: <?= htmlspecialchars($inv['receipt_number']) ?> telah diverifikasi sah oleh Kasir Tata Usaha SMK Negeri 1 Takalar.')" class="p-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-100 text-slate-600" title="Unduh Kwitansi">
                                        <i data-lucide="download" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>

        </main>
    </div>
</div>

<script>
function filterParentGrades() {
    const query = (document.getElementById('parent-grade-search')?.value || '').toLowerCase().trim();
    const filterPredikat = document.getElementById('parent-grade-filter-predikat')?.value || 'ALL';
    const clearBtn = document.getElementById('parent-grade-search-clear');
    if (clearBtn) {
        clearBtn.classList.toggle('hidden', query.length === 0);
    }

    const rows = document.querySelectorAll('.parent-grade-row');
    const noResultsRow = document.getElementById('parent-grades-no-results-row');
    const badge = document.getElementById('parent-grades-count-badge');

    let visibleCount = 0;

    rows.forEach(row => {
        const name = row.getAttribute('data-name') || '';
        const teacher = row.getAttribute('data-teacher') || '';
        const letter = row.getAttribute('data-letter') || '';

        const matchQuery = !query || name.includes(query) || teacher.includes(query);
        const matchPredikat = (filterPredikat === 'ALL') || (letter === filterPredikat);

        if (matchQuery && matchPredikat) {
            row.style.display = '';
            visibleCount++;
            const numCell = row.querySelector('.parent-grade-num');
            if (numCell) numCell.textContent = visibleCount;
        } else {
            row.style.display = 'none';
        }
    });

    if (badge) {
        badge.textContent = `Menampilkan ${visibleCount} dari ${rows.length} mata pelajaran`;
    }

    if (noResultsRow) {
        if (visibleCount === 0 && rows.length > 0) {
            noResultsRow.classList.remove('hidden');
        } else {
            noResultsRow.classList.add('hidden');
        }
    }
}

function clearParentGradeSearch() {
    const searchInput = document.getElementById('parent-grade-search');
    if (searchInput) {
        searchInput.value = '';
        filterParentGrades();
        searchInput.focus();
    }
}

function resetParentGradeFilters() {
    const searchInput = document.getElementById('parent-grade-search');
    const filterPredikat = document.getElementById('parent-grade-filter-predikat');
    if (searchInput) searchInput.value = '';
    if (filterPredikat) filterPredikat.value = 'ALL';
    filterParentGrades();
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
