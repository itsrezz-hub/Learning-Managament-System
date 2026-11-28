<?php
// app/views/teacher/course_contract.php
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
                        <h2 class="text-2xl font-black text-slate-900 tracking-tight">Kontrak Bobot Nilai</h2>
                        <p class="text-xs text-slate-500">Otonomi penentuan persentase nilai akhir</p>
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-12 text-center border border-slate-200 shadow-sm max-w-xl mx-auto space-y-4">
                    <div class="w-16 h-16 rounded-3xl bg-amber-50 text-amber-600 flex items-center justify-center mx-auto border border-amber-100">
                        <i data-lucide="sliders" class="w-8 h-8"></i>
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
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <a href="index.php?page=teacher_dashboard" class="p-2.5 rounded-xl bg-white border border-slate-200 text-slate-600 hover:text-slate-900 transition-colors shadow-sm">
                            <i data-lucide="arrow-left" class="w-5 h-5"></i>
                        </a>
                        <div>
                            <span class="text-xs font-bold text-sky-600 uppercase tracking-wider">Otonomi Akademik Guru</span>
                            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Konfigurasi Kontrak Bobot Nilai</h2>
                            <p class="text-xs text-slate-500">Mata Pelajaran: <?= htmlspecialchars($course['course_name'] ?? '') ?> &bull; <?= htmlspecialchars($course['class_name'] ?? '') ?></p>
                        </div>
                    </div>

                    <?php if (!empty($teacherCourses) && count($teacherCourses) > 1): ?>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold text-slate-400">Mapel:</span>
                            <select onchange="location.href='index.php?page=teacher_contract&course_id=' + this.value" class="px-3.5 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-800 shadow-sm">
                                <?php foreach ($teacherCourses as $tc): ?>
                                    <option value="<?= $tc['id'] ?>" <?= ($course['id'] ?? 0) == $tc['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($tc['course_name']) ?> (<?= htmlspecialchars($tc['class_name']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Form Card -->
                <div class="max-w-3xl bg-white rounded-3xl p-8 border border-slate-200 shadow-sm space-y-6">
                    
                    <div class="bg-amber-50 rounded-2xl p-4 border border-amber-200/80 text-xs text-amber-900 space-y-1">
                        <p class="font-bold flex items-center gap-1.5 text-amber-950">
                            <i data-lucide="alert-triangle" class="w-4 h-4 text-amber-600"></i>
                            <span>Ketentuan Kontrak Pembelajaran:</span>
                        </p>
                        <p class="text-[11px] text-amber-800 leading-relaxed">
                            Guru berhak menentukan bobot persentase nilai sesuai rancangan silabus mata pelajaran. 
                            <strong>Total penjumlahan keempat komponen (Tugas + Kuis + UTS + UAS) harus tepat 100%.</strong>
                            Nilai Akhir (NA) siswa pada rapor dan gradebook akan dihitung secara otomatis menggunakan bobot ini.
                        </p>
                    </div>

                    <form action="index.php?action=teacher_contract" method="POST" class="space-y-6" oninput="calculateTotal()">
                        <input type="hidden" name="course_id" value="<?= $course['id'] ?>">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            
                            <!-- 1. Bobot Tugas -->
                            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200/70 space-y-2">
                                <label class="block text-xs font-bold text-slate-800">
                                    📝 Bobot Tugas & Praktikum (%)
                                </label>
                                <p class="text-[11px] text-slate-500">Tugas mingguan, laporan coding, dan studi kasus</p>
                                <div class="relative">
                                    <input type="number" id="w_tasks" name="weight_tasks" min="0" max="100" value="<?= $course['weight_tasks'] ?? 30 ?>" required class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-base font-black text-sky-600 focus:ring-2 focus:ring-sky-500">
                                    <span class="absolute right-4 top-2.5 text-xs font-bold text-slate-400">%</span>
                                </div>
                            </div>

                            <!-- 2. Bobot Kuis -->
                            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200/70 space-y-2">
                                <label class="block text-xs font-bold text-slate-800">
                                    💡 Bobot Kuis Online (%)
                                </label>
                                <p class="text-[11px] text-slate-500">Kuis berkala pemahaman materi sesi</p>
                                <div class="relative">
                                    <input type="number" id="w_quiz" name="weight_quiz" min="0" max="100" value="<?= $course['weight_quiz'] ?? 20 ?>" required class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-base font-black text-indigo-600 focus:ring-2 focus:ring-indigo-500">
                                    <span class="absolute right-4 top-2.5 text-xs font-bold text-slate-400">%</span>
                                </div>
                            </div>

                            <!-- 3. Bobot UTS -->
                            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200/70 space-y-2">
                                <label class="block text-xs font-bold text-slate-800">
                                    🎯 Bobot Ujian Tengah Semester (UTS) (%)
                                </label>
                                <p class="text-[11px] text-slate-500">Evaluasi capaian sesi pertemuan 1 s.d. 8</p>
                                <div class="relative">
                                    <input type="number" id="w_mid" name="weight_mid_exam" min="0" max="100" value="<?= $course['weight_mid_exam'] ?? 25 ?>" required class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-base font-black text-amber-600 focus:ring-2 focus:ring-amber-500">
                                    <span class="absolute right-4 top-2.5 text-xs font-bold text-slate-400">%</span>
                                </div>
                            </div>

                            <!-- 4. Bobot UAS -->
                            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200/70 space-y-2">
                                <label class="block text-xs font-bold text-slate-800">
                                    🏆 Bobot Ujian Akhir Semester (UAS) (%)
                                </label>
                                <p class="text-[11px] text-slate-500">Proyek akhir & ujian komprehensif semester</p>
                                <div class="relative">
                                    <input type="number" id="w_final" name="weight_final_exam" min="0" max="100" value="<?= $course['weight_final_exam'] ?? 25 ?>" required class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-base font-black text-emerald-600 focus:ring-2 focus:ring-emerald-500">
                                    <span class="absolute right-4 top-2.5 text-xs font-bold text-slate-400">%</span>
                                </div>
                            </div>

                        </div>

                        <!-- Total Counter Bar -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                            <div>
                                <span class="text-xs font-bold text-slate-700">Total Akumulasi Bobot:</span>
                                <span id="total-weight-display" class="text-lg font-black text-emerald-600 ml-2">100%</span>
                            </div>
                            <span id="total-weight-badge" class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Sesuai (100%)</span>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                            <a href="index.php?page=teacher_dashboard" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</a>
                            <button type="submit" id="btn-save-contract" class="px-6 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold shadow-md shadow-sky-600/20 transition-all">Simpan Kontrak Pembelajaran</button>
                        </div>
                    </form>

                </div>
            <?php endif; ?>

        </main>
    </div>
</div>

<?php if (!empty($course)): ?>
<script>
function calculateTotal() {
    const t = parseInt(document.getElementById('w_tasks').value) || 0;
    const q = parseInt(document.getElementById('w_quiz').value) || 0;
    const m = parseInt(document.getElementById('w_mid').value) || 0;
    const f = parseInt(document.getElementById('w_final').value) || 0;
    const total = t + q + m + f;

    const display = document.getElementById('total-weight-display');
    const badge = document.getElementById('total-weight-badge');
    const btn = document.getElementById('btn-save-contract');

    display.innerText = total + '%';

    if (total === 100) {
        display.className = 'text-lg font-black text-emerald-600';
        badge.className = 'px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800';
        badge.innerText = 'Sesuai (100%)';
        btn.disabled = false;
        btn.classList.remove('opacity-50', 'cursor-not-allowed');
    } else {
        display.className = 'text-lg font-black text-rose-600';
        badge.className = 'px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800';
        badge.innerText = 'Harus 100% (Selisih ' + (100 - total) + '%)';
        btn.disabled = true;
        btn.classList.add('opacity-50', 'cursor-not-allowed');
    }
}
</script>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
