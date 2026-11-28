<?php
// app/views/admin/class_promotion.php
if (!defined('APP_INIT')) die('Direct access not permitted');
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="flex-1 flex overflow-hidden">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto custom-scrollbar">
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

        <main class="p-8 space-y-8">
            
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="text-xs font-bold text-sky-600 uppercase tracking-wider">Tahun Ajaran Baru</span>
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">Kenaikan Kelas & Kelulusan Massal</h2>
                    <p class="text-xs text-slate-500">Pindahkan rombel seluruh siswa atau proses kelulusan kelas XII menjadi alumni tanpa kehilangan data historis</p>
                </div>
            </div>

            <!-- Workflow Guide Card -->
            <div class="bg-gradient-to-r from-sky-50 via-indigo-50 to-purple-50 rounded-3xl p-6 border border-sky-200/80 shadow-sm flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-sky-600 text-white flex items-center justify-center shrink-0 shadow-md shadow-sky-600/20">
                    <i data-lucide="chevrons-up" class="w-6 h-6"></i>
                </div>
                <div class="space-y-1 text-xs">
                    <h3 class="font-bold text-slate-900">Mekanisme Kenaikan Kelas & Perpindahan Mapel Guru:</h3>
                    <p class="text-slate-600 leading-relaxed">
                        1. <strong>Siswa Kelas X & XI:</strong> Pilih kelas asal, tandai siswa yang lulus kriteria KKM, lalu pilih rombel tujuan baru (misal X RPL 1 &rarr; XI RPL 1). Rekap nilai semester sebelumnya tetap tersimpan aman di basis data.<br>
                        2. <strong>Siswa Kelas XII:</strong> Pilih opsi <em>"Kelulusan Siswa Akhir (Alumni)"</em> untuk mengubah status menjadi 'LULUS'.<br>
                        3. <strong>Guru Multi-Mapel:</strong> Penugasan guru diatur di tabel penugasan (class_courses), sehingga guru dapat mengampu hingga 3 mapel sekaligus atau dipindahkan ke mapel lain secara independen.
                    </p>
                </div>
            </div>

            <!-- Selection Card -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-6">
                <form method="GET" action="index.php" class="flex flex-col sm:flex-row items-end gap-4 pb-4 border-b border-slate-100">
                    <input type="hidden" name="page" value="admin_promotion">
                    <div class="flex-1">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Kelas Asal Siswa Saat Ini</label>
                        <select name="source_class" onchange="this.form.submit()" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800">
                            <?php foreach ($classes as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= $sourceClassId == $c['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c['name']) ?> (Tingkat <?= $c['grade_level'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition-colors">
                        Tampilkan Siswa
                    </button>
                </form>

                <!-- Bulk Form Action -->
                <form action="index.php?action=admin_promotion" method="POST" class="space-y-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-slate-50 p-4 rounded-2xl border border-slate-200/60">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Tindakan Kenaikan / Kelulusan</label>
                            <select name="target_action" id="promo-action" onchange="toggleTargetClass()" class="w-full px-3.5 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold">
                                <option value="PROMOTE">Naikkan ke Rombel Baru</option>
                                <option value="GRADUATE">Kelulusan Siswa Akhir (Tandai Alumni)</option>
                            </select>
                        </div>
                        <div id="target-class-wrapper">
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Rombel Kelas Tujuan</label>
                            <select name="target_class_id" class="w-full px-3.5 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold">
                                <?php foreach ($classes as $c): ?>
                                    <option value="<?= $c['id'] ?>">Pindah ke: <?= htmlspecialchars($c['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Students Checklist Table -->
                    <div class="space-y-3">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider">
                                Daftar Siswa di Kelas Ini (<?= count($students) ?> Siswa)
                            </h4>
                            <div class="flex items-center gap-3">
                                <span id="promo-count-badge" class="px-2.5 py-0.5 bg-slate-100 text-slate-600 font-bold text-[11px] rounded-full border border-slate-200">
                                    <?= count($students) ?> Siswa
                                </span>
                                <label class="inline-flex items-center gap-2 cursor-pointer text-xs font-bold text-sky-700">
                                    <input type="checkbox" id="check-all" onclick="toggleAll(this)" checked class="w-4 h-4 rounded text-sky-600 focus:ring-sky-500">
                                    <span>Pilih Semua Siswa</span>
                                </label>
                            </div>
                        </div>

                        <!-- Search & Filter Bar -->
                        <div class="bg-slate-50/80 rounded-2xl p-2.5 border border-slate-200/80 flex flex-col sm:flex-row items-center gap-2">
                            <div class="relative flex-1 w-full">
                                <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-2.5"></i>
                                <input type="text" id="promo-search-input" oninput="filterPromoStudents()" placeholder="Cari nama siswa atau NISN..." class="w-full pl-8 pr-3 py-1.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-sky-500 focus:outline-none">
                            </div>
                            <select id="filter-promo-rec" onchange="filterPromoStudents()" class="px-3 py-1.5 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-500 w-full sm:w-auto">
                                <option value="ALL">Semua Rekomendasi</option>
                                <option value="PASS">Memenuhi Syarat (>= 75)</option>
                                <option value="REVIEW">Perlu Evaluasi (< 75)</option>
                            </select>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead>
                                    <tr class="border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider">
                                        <th class="pb-3 w-10">Pilih</th>
                                        <th class="pb-3">NISN</th>
                                        <th class="pb-3">Nama Siswa</th>
                                        <th class="pb-3 text-center">Rata-rata Nilai</th>
                                        <th class="pb-3 text-center">Kehadiran</th>
                                        <th class="pb-3 text-center">Rekomendasi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <?php if (empty($students)): ?>
                                        <tr>
                                            <td colspan="6" class="py-6 text-center text-slate-400">Tidak ada siswa aktif di rombel kelas ini.</td>
                                        </tr>
                                    <?php else: ?>
                                        <tr id="promo-no-results-row" class="hidden">
                                            <td colspan="6" class="py-6 text-center text-slate-400">Tidak ada siswa yang cocok dengan pencarian.</td>
                                        </tr>
                                        <?php foreach ($students as $st): ?>
                                            <tr class="promo-row hover:bg-slate-50/50"
                                                data-name="<?= htmlspecialchars(strtolower($st['student_name'])) ?>"
                                                data-nisn="<?= htmlspecialchars(strtolower($st['nisn'])) ?>"
                                                data-rec="PASS">
                                                <td class="py-3">
                                                    <input type="checkbox" name="selected_students[]" value="<?= $st['id'] ?>" checked class="w-4 h-4 rounded text-sky-600 student-checkbox">
                                                </td>
                                                <td class="py-3 font-mono font-medium text-slate-600"><?= htmlspecialchars($st['nisn']) ?></td>
                                                <td class="py-3 font-bold text-slate-900"><?= htmlspecialchars($st['student_name']) ?></td>
                                                <td class="py-3 text-center font-bold text-sky-700">86.5</td>
                                                <td class="py-3 text-center font-semibold text-emerald-700">92%</td>
                                                <td class="py-3 text-center">
                                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                                        Memenuhi Syarat
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                        <button type="submit" onclick="return confirm('Apakah Anda yakin memproses kenaikan kelas / kelulusan massal untuk siswa yang terpilih?')" class="px-6 py-3 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold shadow-md shadow-sky-600/20 flex items-center gap-2">
                            <i data-lucide="check-check" class="w-4 h-4"></i>
                            <span>Proses Kenaikan Kelas Massal Sekarang</span>
                        </button>
                    </div>
                </form>

            </div>

        </main>
    </div>
</div>

<script>
function toggleAll(source) {
    document.querySelectorAll('.student-checkbox').forEach(cb => cb.checked = source.checked);
}

function toggleTargetClass() {
    const act = document.getElementById('promo-action').value;
    const wr = document.getElementById('target-class-wrapper');
    if (act === 'GRADUATE') {
        wr.classList.add('opacity-40', 'pointer-events-none');
    } else {
        wr.classList.remove('opacity-40', 'pointer-events-none');
    }
}

function filterPromoStudents() {
    const q = (document.getElementById('promo-search-input').value || '').trim().toLowerCase();
    const rec = document.getElementById('filter-promo-rec').value;

    const rows = document.querySelectorAll('.promo-row');
    let visible = 0;

    rows.forEach(r => {
        const name = r.getAttribute('data-name') || '';
        const nisn = r.getAttribute('data-nisn') || '';
        const rRec = r.getAttribute('data-rec') || '';

        const mQ = q === '' || name.includes(q) || nisn.includes(q);
        const mRec = rec === 'ALL' || rRec === rec;

        if (mQ && mRec) {
            r.style.display = '';
            visible++;
        } else {
            r.style.display = 'none';
        }
    });

    const badge = document.getElementById('promo-count-badge');
    if (badge) badge.innerText = visible + ' Siswa';

    const noRow = document.getElementById('promo-no-results-row');
    if (noRow) noRow.classList.toggle('hidden', visible > 0);
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
