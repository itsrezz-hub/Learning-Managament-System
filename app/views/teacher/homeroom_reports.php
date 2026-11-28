<?php
// app/views/teacher/homeroom_reports.php
if (!defined('APP_INIT')) die('Direct access not permitted');
require_once __DIR__ . '/../layouts/header.php';

$completedCount = 0;
foreach ($students as $st) {
    if (!empty($st['spiritual_social_notes'])) $completedCount++;
}
?>

<div class="flex-1 flex overflow-hidden">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto custom-scrollbar">
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

        <main class="p-8 space-y-8">
            
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold">Wali Kelas Eksklusif</span>
                        <span class="text-xs text-slate-400">&bull;</span>
                        <span class="text-xs text-slate-500 font-medium">Evaluasi Karakter Kurikulum Merdeka & K13</span>
                    </div>
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">Buku Rapor & Catatan Karakter Siswa</h2>
                    <p class="text-xs text-slate-500">Input catatan sikap spiritual/sosial, capaian akademik, dan status kenaikan kelas yang langsung tercetak di lembar rapor</p>
                </div>

                <?php if (!empty($homeroomClasses) && count($homeroomClasses) > 1): ?>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold text-slate-400">Rombel Binaan:</span>
                        <select onchange="location.href='index.php?page=teacher_homeroom_reports&class_id=' + this.value" class="px-3.5 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-800 shadow-sm">
                            <?php foreach ($homeroomClasses as $hc): ?>
                                <option value="<?= $hc['id'] ?>" <?= ($selectedClassId == $hc['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($hc['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>
            </div>

            <?php if (empty($homeroomClasses)): ?>
                <!-- Not a Homeroom Teacher Notice -->
                <div class="bg-white rounded-3xl p-12 border border-slate-200 shadow-sm text-center max-w-xl mx-auto space-y-4">
                    <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                        <i data-lucide="shield-alert" class="w-8 h-8"></i>
                    </div>
                    <div class="space-y-1">
                        <h3 class="text-base font-bold text-slate-800">Anda Belum Ditugaskan Sebagai Wali Kelas</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Menu pengisian catatan sikap dan buku rapor peserta didik dikhususkan untuk dewan guru yang memiliki SK penugasan sebagai Wali Kelas pada semester ini.
                        </p>
                    </div>
                    <a href="index.php?page=teacher_dashboard" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition-all">
                        <span>Kembali ke Dashboard Guru</span>
                    </a>
                </div>
            <?php else: ?>

                <!-- Active Homeroom Hero Banner -->
                <div class="bg-gradient-to-r from-emerald-700 via-teal-700 to-sky-800 rounded-3xl p-6 sm:p-8 text-white shadow-xl shadow-emerald-700/10 flex flex-col md:flex-row md:items-center justify-between gap-6 relative overflow-hidden">
                    <div class="space-y-2 relative z-10">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/20 backdrop-blur-md border border-white/20 text-xs font-bold text-emerald-100">
                            <i data-lucide="award" class="w-3.5 h-3.5 text-emerald-300"></i>
                            <span>WALI KELAS RESMI: <?= htmlspecialchars($user['name']) ?></span>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-black tracking-tight">
                            <?= htmlspecialchars($selectedClass['name'] ?? 'XII RPL 1') ?>
                        </h3>
                        <p class="text-xs text-emerald-100/90 max-w-xl leading-relaxed">
                            Tahun Ajaran <?= htmlspecialchars($activeYear['name'] ?? '2026/2027') ?> &bull; Semester <?= htmlspecialchars($activeYear['semester'] ?? 'GANJIL') ?>. Catatan yang Anda simpan akan otomatis tampil pada <strong>Lembar Rapor PDF</strong> dan <strong>Portal Wali Murid</strong>.
                        </p>
                    </div>

                    <div class="flex items-center gap-4 relative z-10 shrink-0">
                        <div class="text-center px-4 py-3 bg-white/10 rounded-2xl backdrop-blur-md border border-white/20">
                            <span class="text-2xl font-black block"><?= count($students) ?></span>
                            <span class="text-[10px] text-emerald-200 uppercase font-bold">Total Siswa</span>
                        </div>
                        <div class="text-center px-4 py-3 bg-white/10 rounded-2xl backdrop-blur-md border border-white/20">
                            <span class="text-2xl font-black block"><?= $completedCount ?> / <?= count($students) ?></span>
                            <span class="text-[10px] text-emerald-200 uppercase font-bold">Catatan Terisi</span>
                        </div>
                    </div>
                </div>

                <!-- Students Table Card -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b border-slate-100">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Daftar Siswa Binaan Rombel <?= htmlspecialchars($selectedClass['name']) ?></h3>
                            <p class="text-xs text-slate-500">Klik tombol "Input / Edit Catatan" untuk merumuskan deskripsi capaian karakter siswa</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span id="homeroom-count-badge" class="text-xs font-bold px-3 py-1 bg-slate-100 text-slate-700 rounded-full border border-slate-200">
                                Menampilkan <?= count($students) ?> Siswa
                            </span>
                            <span class="text-xs font-bold px-3 py-1 rounded-full <?= ($completedCount === count($students) && count($students) > 0) ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' ?>">
                                <?= ($completedCount === count($students) && count($students) > 0) ? '✓ Seluruh Catatan Rapor Tuntas' : '⚠️ ' . (count($students) - $completedCount) . ' Belum Diisi' ?>
                            </span>
                        </div>
                    </div>

                    <!-- Search & Multi-Type Filter Toolbar -->
                    <div class="bg-slate-50/80 rounded-2xl p-3 border border-slate-200/80 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
                        <div class="relative flex-1">
                            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                            <input type="text" id="homeroom-search-input" oninput="filterHomeroomStudents()" placeholder="Cari nama siswa binaan, NISN, atau nama wali murid..." class="w-full pl-10 pr-9 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all">
                            <button type="button" id="homeroom-search-clear" onclick="clearHomeroomSearch()" class="hidden absolute right-3 top-2.5 text-slate-400 hover:text-slate-600">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                        </div>

                        <div class="flex items-center gap-2">
                            <select id="filter-homeroom-status" onchange="filterHomeroomStudents()" class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                <option value="ALL">Semua Status Catatan</option>
                                <option value="DONE">✓ Catatan Sudah Diisi</option>
                                <option value="PENDING">⏳ Belum Diisi</option>
                            </select>

                            <button type="button" onclick="resetHomeroomFilters()" title="Reset Filter" class="p-2 bg-white hover:bg-slate-100 text-slate-600 rounded-xl border border-slate-200 transition-colors">
                                <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider">
                                    <th class="pb-3 w-10">No</th>
                                    <th class="pb-3">Siswa & NISN</th>
                                    <th class="pb-3">Wali Murid</th>
                                    <th class="pb-3 text-center">Status Catatan</th>
                                    <th class="pb-3">Deskripsi Sikap & Karakter (Preview)</th>
                                    <th class="pb-3 text-right">Aksi Wali Kelas</th>
                                </tr>
                            </thead>
                            <tbody id="homeroom-tbody" class="divide-y divide-slate-100">
                                <?php if (empty($students)): ?>
                                    <tr>
                                        <td colspan="6" class="py-8 text-center text-slate-400">
                                            Belum ada siswa yang dialokasikan ke rombel kelas ini.
                                        </td>
                                    </tr>
                                <?php endif; ?>

                                <!-- Empty Search Result Row -->
                                <tr id="homeroom-no-results-row" class="hidden">
                                    <td colspan="6" class="py-10 text-center text-slate-400">
                                        <div class="flex flex-col items-center justify-center space-y-2">
                                            <i data-lucide="search-x" class="w-8 h-8 text-slate-300"></i>
                                            <span class="font-bold text-slate-700">Tidak ada siswa yang cocok dengan filter</span>
                                            <button type="button" onclick="resetHomeroomFilters()" class="px-3 py-1 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 font-bold text-xs rounded-lg border border-emerald-200">
                                                Reset Filter
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <?php $no = 1; foreach ($students as $st): 
                                    $hasNote = !empty($st['spiritual_social_notes']);
                                    $statusVal = $hasNote ? 'DONE' : 'PENDING';
                                ?>
                                    <tr class="homeroom-row hover:bg-slate-50/50 transition-colors"
                                        data-name="<?= htmlspecialchars(strtolower($st['student_name'])) ?>"
                                        data-nisn="<?= htmlspecialchars(strtolower($st['nisn'])) ?>"
                                        data-parent="<?= htmlspecialchars(strtolower($st['parent_name'] ?? '')) ?>"
                                        data-status="<?= $statusVal ?>">
                                        <td class="py-4 font-semibold text-slate-400"><?= $no++ ?></td>
                                        
                                        <!-- Siswa -->
                                        <td class="py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-9 h-9 rounded-xl bg-sky-100 text-sky-800 font-bold flex items-center justify-center text-xs shrink-0 border border-sky-200">
                                                    <?= strtoupper(substr($st['student_name'], 0, 2)) ?>
                                                </div>
                                                <div>
                                                    <span class="font-bold text-slate-900 block"><?= htmlspecialchars($st['student_name']) ?></span>
                                                    <span class="text-[11px] font-mono text-slate-500">NISN: <?= htmlspecialchars($st['nisn']) ?></span>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Orang Tua / Wali -->
                                        <td class="py-4 text-slate-600">
                                            <span class="font-semibold block"><?= htmlspecialchars($st['parent_name'] ?: 'Belum Terhubung') ?></span>
                                            <span class="text-[11px] text-slate-400"><?= htmlspecialchars($st['parent_phone'] ?: '-') ?></span>
                                        </td>

                                        <!-- Status Pengisian -->
                                        <td class="py-4 text-center">
                                            <?php if ($hasNote): ?>
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                                    <i data-lucide="check" class="w-3 h-3"></i>
                                                    <span>Sudah Diisi</span>
                                                </span>
                                            <?php else: ?>
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 animate-pulse">
                                                    <i data-lucide="clock" class="w-3 h-3"></i>
                                                    <span>Belum Diisi</span>
                                                </span>
                                            <?php endif; ?>
                                        </td>

                                        <!-- Preview Catatan -->
                                        <td class="py-4 max-w-xs">
                                            <?php if ($hasNote): ?>
                                                <p class="text-[11px] text-slate-700 italic truncate" title="<?= htmlspecialchars($st['spiritual_social_notes']) ?>">
                                                    "<?= htmlspecialchars($st['spiritual_social_notes']) ?>"
                                                </p>
                                                <?php if (!empty($st['academic_notes'])): ?>
                                                    <span class="text-[10px] text-emerald-700 font-medium block mt-0.5 truncate">
                                                        Akademik: <?= htmlspecialchars($st['academic_notes']) ?>
                                                    </span>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="text-[11px] text-slate-400 italic">Belum ada catatan wali kelas</span>
                                            <?php endif; ?>
                                        </td>

                                        <!-- Aksi -->
                                        <td class="py-4 text-right">
                                            <div class="inline-flex items-center gap-2">
                                                <button onclick="openReportNoteModal(<?= htmlspecialchars(json_encode($st)) ?>)" class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs flex items-center gap-1.5 shadow-sm shadow-emerald-600/20 transition-all">
                                                    <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                                    <span><?= $hasNote ? 'Ubah Catatan' : 'Input Catatan' ?></span>
                                                </button>

                                                <a href="index.php?page=print_report&student_id=<?= $st['id'] ?>" target="_blank" class="p-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition-colors" title="Lihat / Cetak Lembar Rapor">
                                                    <i data-lucide="printer" class="w-4 h-4"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <?php endif; ?>

        </main>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL: INPUT / EDIT CATATAN KARAKTER & RAPOR WALI KELAS -->
<!-- ======================================================== -->
<div id="modal-edit-report-note" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-xl w-full p-6 sm:p-8 space-y-5 max-h-[90vh] overflow-y-auto custom-scrollbar">
        
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider">Form Evaluasi Wali Kelas</span>
                <h3 class="text-base font-black text-slate-900">Catatan Karakter & Capaian Rapor Siswa</h3>
                <p id="modal-student-info" class="text-xs text-slate-500 font-medium mt-0.5"></p>
            </div>
            <button onclick="closeModal('modal-edit-report-note')" class="p-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="index.php?action=save_report_note" method="POST" class="space-y-4">
            <input type="hidden" name="student_id" id="modal-student-id" value="">
            <input type="hidden" name="class_id" value="<?= $selectedClassId ?>">

            <!-- 1. Catatan Sikap & Karakter (Spiritual & Sosial) -->
            <div class="space-y-1.5">
                <div class="flex items-center justify-between">
                    <label class="block text-xs font-bold text-slate-700">
                        1. Catatan Perkembangan Sikap & Karakter (Spiritual & Sosial) <span class="text-rose-500">*</span>
                    </label>
                </div>
                
                <!-- Quick Template Buttons -->
                <div class="flex flex-wrap gap-1.5 pb-1">
                    <span class="text-[10px] font-bold text-slate-400 self-center">Pilihan Cepat:</span>
                    <button type="button" onclick="insertTemplate('char', 'Peserta didik sangat santun, berintegritas tinggi, berakhlak mulia, serta konsisten menjalankan ibadah dan kedisiplinan belajar.')" class="px-2 py-0.5 rounded-md bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-[10px] font-semibold border border-emerald-200 transition-colors">
                        ⚡ Berakhlak & Disiplin
                    </button>
                    <button type="button" onclick="insertTemplate('char', 'Sangat aktif berkolaborasi dalam tim, solutif saat memecahkan masalah kejuruan, dan memiliki kepedulian sosial yang tinggi terhadap rekan sekelas.')" class="px-2 py-0.5 rounded-md bg-sky-50 hover:bg-sky-100 text-sky-800 text-[10px] font-semibold border border-sky-200 transition-colors">
                        ⚡ Kolaboratif & Solutif
                    </button>
                    <button type="button" onclick="insertTemplate('char', 'Menunjukkan ketekunan yang baik dalam belajar, perlu terus ditingkatkan inisiatif bertanya dan percaya diri saat presentasi di depan umum.')" class="px-2 py-0.5 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-800 text-[10px] font-semibold border border-amber-200 transition-colors">
                        ⚡ Tekun (Perlu Inisiatif)
                    </button>
                </div>

                <textarea name="spiritual_social_notes" id="modal-char-notes" rows="3" required placeholder="Tuliskan evaluasi perkembangan sikap, sopan santun, ketertiban, dan akhlak siswa..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none"></textarea>
            </div>

            <!-- 2. Catatan Capaian Akademik & Kejuruan -->
            <div class="space-y-1.5">
                <div class="flex items-center justify-between">
                    <label class="block text-xs font-bold text-slate-700">
                        2. Catatan Capaian Akademik & Potensi Kejuruan
                    </label>
                </div>

                <div class="flex flex-wrap gap-1.5 pb-1">
                    <span class="text-[10px] font-bold text-slate-400 self-center">Pilihan Cepat:</span>
                    <button type="button" onclick="insertTemplate('acad', 'Sangat unggul dalam logika pemrograman web, pemodelan basis data, dan penyelesaian proyek aplikasi berskala industri.')" class="px-2 py-0.5 rounded-md bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-[10px] font-semibold border border-emerald-200 transition-colors">
                        ⚡ Unggul Praktikum RPL
                    </button>
                    <button type="button" onclick="insertTemplate('acad', 'Penguasaan teori dan praktikum kejuruan tuntas melampaui batas KKM, pertahankan konsistensi belajar pada semester berikutnya.')" class="px-2 py-0.5 rounded-md bg-indigo-50 hover:bg-indigo-100 text-indigo-800 text-[10px] font-semibold border border-indigo-200 transition-colors">
                        ⚡ Tuntas Melampaui KKM
                    </button>
                </div>

                <textarea name="academic_notes" id="modal-acad-notes" rows="2" placeholder="Tuliskan rekomendasi capaian akademik, kompetensi praktikum yang menonjol..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none"></textarea>
            </div>

            <!-- 3. Ekstrakurikuler & Status Kenaikan Kelas -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kegiatan Ekstrakurikuler / Prestasi</label>
                    <input type="text" name="extracurricular_notes" id="modal-extra-notes" placeholder="Contoh: Pramuka Inti, Juara 2 LKS Web" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Keputusan Akhir Semester</label>
                    <select name="promotion_status" id="modal-promo-status" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                        <option value="NAIK_KELAS">Naik ke Jenjang Tingkat Berikutnya</option>
                        <option value="LULUS">Dinyatakan LULUS (Tingkat Akhir)</option>
                        <option value="PROSES">Sedang Dalam Proses Evaluasi</option>
                        <option value="TINGGAL_KELAS">Tinggal di Kelas Saat Ini</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeModal('modal-edit-report-note')" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition-colors">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/20 flex items-center gap-1.5 transition-all">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Simpan Catatan Rapor Resmi</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openReportNoteModal(student) {
    document.getElementById('modal-student-id').value = student.id;
    document.getElementById('modal-student-info').innerText = student.student_name + ' (NISN: ' + student.nisn + ')';
    document.getElementById('modal-char-notes').value = student.spiritual_social_notes || '';
    document.getElementById('modal-acad-notes').value = student.academic_notes || '';
    document.getElementById('modal-extra-notes').value = student.extracurricular_notes || '';
    
    if (student.promotion_status) {
        document.getElementById('modal-promo-status').value = student.promotion_status;
    } else {
        document.getElementById('modal-promo-status').value = 'NAIK_KELAS';
    }

    openModal('modal-edit-report-note');
}

function insertTemplate(target, text) {
    if (target === 'char') {
        const el = document.getElementById('modal-char-notes');
        el.value = el.value ? el.value + ' ' + text : text;
    } else if (target === 'acad') {
        const el = document.getElementById('modal-acad-notes');
        el.value = el.value ? el.value + ' ' + text : text;
    }
}

// ==================== FILTER & SEARCH SISWA WALI KELAS ====================
function filterHomeroomStudents() {
    const query = (document.getElementById('homeroom-search-input').value || '').trim().toLowerCase();
    const status = document.getElementById('filter-homeroom-status').value;

    const clearBtn = document.getElementById('homeroom-search-clear');
    if (clearBtn) clearBtn.classList.toggle('hidden', query.length === 0);

    const rows = document.querySelectorAll('.homeroom-row');
    let visibleCount = 0;

    rows.forEach(row => {
        const name = row.getAttribute('data-name') || '';
        const nisn = row.getAttribute('data-nisn') || '';
        const parent = row.getAttribute('data-parent') || '';
        const rowStatus = row.getAttribute('data-status') || '';

        const matchesQuery = query === '' || name.includes(query) || nisn.includes(query) || parent.includes(query);
        const matchesStatus = status === 'ALL' || rowStatus === status;

        if (matchesQuery && matchesStatus) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });

    const badge = document.getElementById('homeroom-count-badge');
    if (badge) badge.innerText = 'Menampilkan ' + visibleCount + ' Siswa';

    const noResults = document.getElementById('homeroom-no-results-row');
    if (noResults) {
        noResults.classList.toggle('hidden', visibleCount > 0);
    }
}

function clearHomeroomSearch() {
    document.getElementById('homeroom-search-input').value = '';
    filterHomeroomStudents();
    document.getElementById('homeroom-search-input').focus();
}

function resetHomeroomFilters() {
    document.getElementById('homeroom-search-input').value = '';
    document.getElementById('filter-homeroom-status').value = 'ALL';
    filterHomeroomStudents();
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
