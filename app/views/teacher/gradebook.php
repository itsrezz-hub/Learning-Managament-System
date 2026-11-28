<?php
// app/views/teacher/gradebook.php
if (!defined('APP_INIT')) die('Direct access not permitted');
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="flex-1 flex overflow-hidden">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto custom-scrollbar">
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

        <main class="p-8 space-y-8">
            
            <?php if (empty($course)): ?>
                <!-- Empty State jika guru belum memiliki mapel / kelas -->
                <div class="flex items-center gap-4">
                    <a href="index.php?page=teacher_dashboard" class="p-2.5 rounded-xl bg-white border border-slate-200 text-slate-600 hover:text-slate-900 transition-colors shadow-sm">
                        <i data-lucide="arrow-left" class="w-5 h-5"></i>
                    </a>
                    <div>
                        <h2 class="text-2xl font-black text-slate-900 tracking-tight">Gradebook & Penilaian Guru</h2>
                        <p class="text-xs text-slate-500">Buku rekapitulasi penilaian dan kalkulasi Nilai Akhir (NA)</p>
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-12 text-center border border-slate-200 shadow-sm max-w-xl mx-auto space-y-4">
                    <div class="w-16 h-16 rounded-3xl bg-amber-50 text-amber-600 flex items-center justify-center mx-auto border border-amber-100">
                        <i data-lucide="award" class="w-8 h-8"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Belum Ada Mata Pelajaran Ditugaskan</h3>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                            Akun Anda saat ini belum dihubungkan dengan mata pelajaran atau kelas mana pun pada semester aktif. Silakan hubungi Staf Tata Usaha untuk penempatan pengampu kelas.
                        </p>
                    </div>
                    <div class="pt-2">
                        <a href="index.php?page=teacher_dashboard" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs inline-flex items-center gap-2 shadow-md shadow-emerald-600/20">
                            <i data-lucide="arrow-left" class="w-4 h-4"></i>
                            <span>Kembali ke Dashboard</span>
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <!-- Header -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <a href="index.php?page=teacher_dashboard" class="p-2.5 rounded-xl bg-white border border-slate-200 text-slate-600 hover:text-slate-900 transition-colors shadow-sm">
                            <i data-lucide="arrow-left" class="w-5 h-5"></i>
                        </a>
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold">Gradebook Resmi</span>
                                <span class="text-xs text-slate-400">&bull;</span>
                                <span class="text-xs text-slate-500 font-medium"><?= htmlspecialchars($course['class_name'] ?? '') ?></span>
                            </div>
                            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Buku Nilai: <?= htmlspecialchars($course['course_name'] ?? '') ?></h2>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <!-- Course Switcher -->
                        <?php if (!empty($teacherCourses) && count($teacherCourses) > 1): ?>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold text-slate-400">Mapel:</span>
                                <select onchange="location.href='index.php?page=teacher_gradebook&course_id=' + this.value" class="px-3.5 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-800 shadow-sm">
                                    <?php foreach ($teacherCourses as $tc): ?>
                                        <option value="<?= $tc['id'] ?>" <?= $course['id'] == $tc['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($tc['course_name']) ?> (<?= htmlspecialchars($tc['class_name']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endif; ?>

                        <a href="index.php?page=teacher_contract&course_id=<?= $course['id'] ?>" class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold shadow-sm flex items-center gap-2">
                            <i data-lucide="sliders" class="w-4 h-4 text-sky-600"></i>
                            <span>Ubah Bobot Kontrak</span>
                        </a>
                        <?php 
                        $firstStudentId = !empty($gradebookData) ? ($gradebookData[0]['student_id'] ?? 1) : 1;
                        ?>
                        <a href="index.php?page=print_report&student_id=<?= $firstStudentId ?>" target="_blank" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/20 flex items-center gap-2">
                            <i data-lucide="printer" class="w-4 h-4"></i>
                            <span>Cetak Rapor Siswa</span>
                        </a>
                    </div>
                </div>

                <!-- Bobot Card Summary -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Formulasi Perhitungan Nilai Akhir (NA)</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Dihitung otomatis: NA = (Tugas &times; <?= $course['weight_tasks'] ?? 30 ?>%) + (Kuis &times; <?= $course['weight_quiz'] ?? 20 ?>%) + (UTS &times; <?= $course['weight_mid_exam'] ?? 25 ?>%) + (UAS &times; <?= $course['weight_final_exam'] ?? 25 ?>%)</p>
                    </div>
                    <div class="flex items-center gap-2 text-xs font-bold">
                        <span class="px-3 py-1.5 rounded-xl bg-sky-50 text-sky-700 border border-sky-100">Tugas: <?= $course['weight_tasks'] ?? 30 ?>%</span>
                        <span class="px-3 py-1.5 rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-100">Kuis: <?= $course['weight_quiz'] ?? 20 ?>%</span>
                        <span class="px-3 py-1.5 rounded-xl bg-amber-50 text-amber-700 border border-amber-100">UTS: <?= $course['weight_mid_exam'] ?? 25 ?>%</span>
                        <span class="px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-100">UAS: <?= $course['weight_final_exam'] ?? 25 ?>%</span>
                    </div>
                </div>

                <!-- Gradebook Table -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b border-slate-100">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Rekapitulasi Nilai Siswa (<?= count($gradebookData) ?> Siswa)</h3>
                            <p class="text-xs text-slate-500">Kelas: <?= htmlspecialchars($course['class_name'] ?? '') ?> &bull; Bobot Nilai Resmi</p>
                        </div>
                        <span id="gradebook-count-badge" class="px-3 py-1 bg-slate-100 text-slate-700 font-bold text-xs rounded-full border border-slate-200 self-start sm:self-auto">
                            Menampilkan <?= count($gradebookData) ?> Siswa
                        </span>
                    </div>

                    <!-- Search & Multi-Type Filter Toolbar -->
                    <div class="bg-slate-50/80 rounded-2xl p-3 border border-slate-200/80 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
                        <!-- Search Input -->
                        <div class="relative flex-1">
                            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                            <input type="text" id="gradebook-search-input" oninput="filterGradebook()" placeholder="Cari nama siswa atau NISN..." class="w-full pl-10 pr-9 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all">
                            <button type="button" id="gradebook-search-clear" onclick="clearGradebookSearch()" class="hidden absolute right-3 top-2.5 text-slate-400 hover:text-slate-600">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <!-- Filter 1: Predikat Nilai -->
                            <select id="filter-grade-predicate" onchange="filterGradebook()" class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                <option value="ALL">Semua Predikat (A s.d. D)</option>
                                <option value="A">Grade A (NA >= 85)</option>
                                <option value="B+">Grade B+ (75 s.d. 84)</option>
                                <option value="B">Grade B (65 s.d. 74)</option>
                                <option value="C">Grade C (< 65)</option>
                            </select>

                            <!-- Filter 2: Kelulusan KKM -->
                            <select id="filter-grade-kkm" onchange="filterGradebook()" class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                <option value="ALL">Semua Status KKM</option>
                                <option value="PASS">✓ Tuntas KKM (NA >= 75)</option>
                                <option value="FAIL">⚠️ Di Bawah KKM (NA < 75)</option>
                            </select>

                            <button type="button" onclick="resetGradebookFilters()" title="Reset Filter" class="p-2 bg-white hover:bg-slate-100 text-slate-600 rounded-xl border border-slate-200 transition-colors">
                                <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider">
                                    <th class="pb-3 w-12">No</th>
                                    <th class="pb-3">NISN</th>
                                    <th class="pb-3">Nama Lengkap Siswa</th>
                                    <th class="pb-3 text-center">Tugas (<?= $course['weight_tasks'] ?? 30 ?>%)</th>
                                    <th class="pb-3 text-center">Kuis (<?= $course['weight_quiz'] ?? 20 ?>%)</th>
                                    <th class="pb-3 text-center">UTS (<?= $course['weight_mid_exam'] ?? 25 ?>%)</th>
                                    <th class="pb-3 text-center">UAS (<?= $course['weight_final_exam'] ?? 25 ?>%)</th>
                                    <th class="pb-3 text-center">Nilai Akhir (NA)</th>
                                    <th class="pb-3 text-center">Predikat</th>
                                    <th class="pb-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="gradebook-tbody" class="divide-y divide-slate-100">
                                <?php if (empty($gradebookData)): ?>
                                    <tr>
                                        <td colspan="10" class="py-8 text-center text-slate-400">
                                            Belum ada data siswa terdaftar di kelas ini.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <!-- Empty Search Result Row -->
                                    <tr id="gradebook-no-results-row" class="hidden">
                                        <td colspan="10" class="py-10 text-center text-slate-400">
                                            <div class="flex flex-col items-center justify-center space-y-2">
                                                <i data-lucide="search-x" class="w-8 h-8 text-slate-300"></i>
                                                <span class="font-bold text-slate-700">Tidak ada siswa yang cocok dengan filter nilai</span>
                                                <button type="button" onclick="resetGradebookFilters()" class="px-3 py-1 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 font-bold text-xs rounded-lg border border-emerald-200">
                                                    Reset Filter
                                                </button>
                                            </div>
                                        </td>
                                    </tr>

                                    <?php $no = 1; foreach ($gradebookData as $row): 
                                        $naVal = (float)$row['na'];
                                        $kkmStatus = $naVal >= 75 ? 'PASS' : 'FAIL';
                                    ?>
                                        <tr class="gradebook-row hover:bg-slate-50/50"
                                            data-name="<?= htmlspecialchars(strtolower($row['name'])) ?>"
                                            data-nisn="<?= htmlspecialchars(strtolower($row['nisn'])) ?>"
                                            data-predicate="<?= htmlspecialchars($row['predicate']) ?>"
                                            data-kkm="<?= $kkmStatus ?>"
                                            data-na="<?= $naVal ?>">
                                            <td class="py-3 font-semibold text-slate-400"><?= $no++ ?></td>
                                            <td class="py-3 font-mono font-medium text-slate-600"><?= htmlspecialchars($row['nisn']) ?></td>
                                            <td class="py-3 font-bold text-slate-900"><?= htmlspecialchars($row['name']) ?></td>
                                            <td class="py-3 text-center font-semibold text-slate-700"><?= $row['tasks'] ?></td>
                                            <td class="py-3 text-center font-semibold text-slate-700"><?= $row['quiz'] ?></td>
                                            <td class="py-3 text-center font-semibold text-slate-700"><?= $row['mid'] ?></td>
                                            <td class="py-3 text-center font-semibold text-slate-700"><?= $row['final'] ?></td>
                                            <td class="py-3 text-center font-black text-sky-700 text-sm"><?= $row['na'] ?></td>
                                            <td class="py-3 text-center">
                                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black <?= $row['predicate'] === 'A' ? 'bg-emerald-100 text-emerald-800' : 'bg-sky-100 text-sky-800' ?>">
                                                    <?= $row['predicate'] ?>
                                                </span>
                                            </td>
                                            <td class="py-3 text-right">
                                                <div class="inline-flex items-center gap-1.5">
                                                    <button onclick="openEditGradeModal(<?= htmlspecialchars(json_encode($row)) ?>)" class="px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-bold text-[11px] inline-flex items-center gap-1 border border-emerald-200">
                                                        <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                                        <span>Edit Nilai</span>
                                                    </button>
                                                    <a href="index.php?page=print_report&student_id=<?= $row['student_id'] ?>" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-[11px] inline-flex items-center gap-1">
                                                        <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                                                        <span>Rapor</span>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>

        </main>
    </div>
</div>

<?php if (!empty($course)): ?>
<!-- Modal: Edit Nilai Komprehensif Siswa -->
<div id="modal-edit-student-grade" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-900">Ubah Nilai Komprehensif Siswa</h3>
                <p id="modal-student-name" class="text-xs text-emerald-600 font-bold mt-0.5"></p>
            </div>
            <button onclick="closeModal('modal-edit-student-grade')" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="index.php?action=update_student_grades" method="POST" class="space-y-4" oninput="calcGradebookNA()">
            <input type="hidden" name="student_id" id="modal-grade-student-id" value="">
            <input type="hidden" name="course_id" value="<?= $course['id'] ?>">

            <div class="grid grid-cols-2 gap-3">
                <div class="bg-slate-50 p-3 rounded-2xl border border-slate-200">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nilai Tugas (<?= $course['weight_tasks'] ?? 30 ?>%)</label>
                    <input type="number" step="0.1" min="0" max="100" name="tasks_score" id="input-task-score" required class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-900">
                </div>
                <div class="bg-slate-50 p-3 rounded-2xl border border-slate-200">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nilai Kuis (<?= $course['weight_quiz'] ?? 20 ?>%)</label>
                    <input type="number" step="0.1" min="0" max="100" name="quiz_score" id="input-quiz-score" required class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-900">
                </div>
                <div class="bg-slate-50 p-3 rounded-2xl border border-slate-200">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nilai UTS (<?= $course['weight_mid_exam'] ?? 25 ?>%)</label>
                    <input type="number" step="0.1" min="0" max="100" name="mid_score" id="input-mid-score" required class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-900">
                </div>
                <div class="bg-slate-50 p-3 rounded-2xl border border-slate-200">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nilai UAS (<?= $course['weight_final_exam'] ?? 25 ?>%)</label>
                    <input type="number" step="0.1" min="0" max="100" name="final_score" id="input-final-score" required class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-900">
                </div>
            </div>

            <!-- Live NA Calculation Preview -->
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-emerald-950 block">Estimasi Nilai Akhir (NA):</span>
                    <span class="text-[11px] text-emerald-700">Dihitung otomatis sesuai bobot kontrak guru</span>
                </div>
                <div class="text-right">
                    <span id="modal-live-na" class="text-xl font-black text-emerald-800">85.0</span>
                    <span id="modal-live-pred" class="px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-200 text-emerald-900 block mt-0.5">Predikat A</span>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeModal('modal-edit-student-grade')" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/20">Simpan Perubahan Nilai</button>
            </div>
        </form>
    </div>
</div>

<script>
const wTask = <?= (float)($course['weight_tasks'] ?? 30) ?>;
const wQuiz = <?= (float)($course['weight_quiz'] ?? 20) ?>;
const wMid = <?= (float)($course['weight_mid_exam'] ?? 25) ?>;
const wFinal = <?= (float)($course['weight_final_exam'] ?? 25) ?>;

function openEditGradeModal(row) {
    document.getElementById('modal-grade-student-id').value = row.student_id;
    document.getElementById('modal-student-name').innerText = row.name + ' (NISN: ' + row.nisn + ')';
    document.getElementById('input-task-score').value = row.tasks;
    document.getElementById('input-quiz-score').value = row.quiz;
    document.getElementById('input-mid-score').value = row.mid;
    document.getElementById('input-final-score').value = row.final;
    calcGradebookNA();
    openModal('modal-edit-student-grade');
}

function calcGradebookNA() {
    const t = parseFloat(document.getElementById('input-task-score').value) || 0;
    const q = parseFloat(document.getElementById('input-quiz-score').value) || 0;
    const m = parseFloat(document.getElementById('input-mid-score').value) || 0;
    const f = parseFloat(document.getElementById('input-final-score').value) || 0;

    const na = (t * wTask / 100) + (q * wQuiz / 100) + (m * wMid / 100) + (f * wFinal / 100);
    const roundNA = Math.round(na * 10) / 10;
    document.getElementById('modal-live-na').innerText = roundNA;

    const predBadge = document.getElementById('modal-live-pred');
    if (roundNA >= 85) {
        predBadge.innerText = 'Predikat A';
        predBadge.className = 'px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-200 text-emerald-900 block mt-0.5';
    } else if (roundNA >= 75) {
        predBadge.innerText = 'Predikat B+';
        predBadge.className = 'px-2 py-0.5 rounded-full text-[10px] font-black bg-sky-200 text-sky-900 block mt-0.5';
    } else if (roundNA >= 65) {
        predBadge.innerText = 'Predikat B';
        predBadge.className = 'px-2 py-0.5 rounded-full text-[10px] font-black bg-amber-200 text-amber-900 block mt-0.5';
    } else {
        predBadge.innerText = 'Predikat C';
        predBadge.className = 'px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-200 text-rose-900 block mt-0.5';
    }
}

// ==================== FILTER & SEARCH GRADEBOOK ====================
function filterGradebook() {
    const query = (document.getElementById('gradebook-search-input').value || '').trim().toLowerCase();
    const predicateFilter = document.getElementById('filter-grade-predicate').value;
    const kkmFilter = document.getElementById('filter-grade-kkm').value;

    const clearBtn = document.getElementById('gradebook-search-clear');
    if (clearBtn) clearBtn.classList.toggle('hidden', query.length === 0);

    const rows = document.querySelectorAll('.gradebook-row');
    let visibleCount = 0;

    rows.forEach(row => {
        const name = row.getAttribute('data-name') || '';
        const nisn = row.getAttribute('data-nisn') || '';
        const predicate = row.getAttribute('data-predicate') || '';
        const kkm = row.getAttribute('data-kkm') || '';

        const matchesQuery = query === '' || name.includes(query) || nisn.includes(query);
        const matchesPredicate = predicateFilter === 'ALL' || predicate === predicateFilter;
        const matchesKKM = kkmFilter === 'ALL' || kkm === kkmFilter;

        if (matchesQuery && matchesPredicate && matchesKKM) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });

    const badge = document.getElementById('gradebook-count-badge');
    if (badge) badge.innerText = 'Menampilkan ' + visibleCount + ' Siswa';

    const noResults = document.getElementById('gradebook-no-results-row');
    if (noResults) {
        noResults.classList.toggle('hidden', visibleCount > 0);
    }
}

function clearGradebookSearch() {
    document.getElementById('gradebook-search-input').value = '';
    filterGradebook();
    document.getElementById('gradebook-search-input').focus();
}

function resetGradebookFilters() {
    document.getElementById('gradebook-search-input').value = '';
    document.getElementById('filter-grade-predicate').value = 'ALL';
    document.getElementById('filter-grade-kkm').value = 'ALL';
    filterGradebook();
}
</script>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
