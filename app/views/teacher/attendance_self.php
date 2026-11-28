<?php
// app/views/teacher/attendance_self.php
if (!defined('APP_INIT')) die('Direct access not permitted');
require_once __DIR__ . '/../layouts/header.php';
$hasCheckedIn = !empty($todayAttendance['check_in_time']);
?>

<div class="flex-1 flex overflow-hidden">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto custom-scrollbar">
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

        <main class="p-8 space-y-8">
            
            <!-- Page Title -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="text-xs font-bold text-sky-600 uppercase tracking-wider">Kehadiran Mandiri Guru</span>
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">Presensi Masuk Harian (Check-In Guru)</h2>
                    <p class="text-xs text-slate-500">Catat kehadiran mengajar harian secara mandiri terpantau langsung oleh Kepala Sekolah & Staf Tata Usaha</p>
                </div>
                <div class="text-left sm:text-right">
                    <span class="text-xs font-bold text-slate-400 block">Kalender Akademik:</span>
                    <span class="text-sm font-extrabold text-slate-800"><?= date('l, d F Y') ?></span>
                </div>
            </div>

            <!-- Main Check-In Card (Live Clock & Action) -->
            <div class="max-w-3xl bg-white rounded-3xl p-8 border border-slate-200 shadow-sm space-y-6">
                
                <!-- Digital Clock Banner -->
                <div class="bg-gradient-to-r from-sky-700 via-sky-600 to-indigo-700 rounded-2xl p-6 text-white flex flex-col sm:flex-row items-center justify-between gap-4 relative overflow-hidden">
                    <div class="space-y-1 text-center sm:text-left relative z-10">
                        <span class="text-xs uppercase font-bold text-sky-200 tracking-wider">Waktu Real-Time Sekarang (WIB):</span>
                        <div id="live-clock" class="text-3xl sm:text-4xl font-black font-mono tracking-tight">
                            <?= date('H:i:s') ?> WIB
                        </div>
                        <p class="text-[11px] text-sky-100/80">Zona Waktu: Asia/Jakarta &bull; Kehadiran Tercatat Otomatis</p>
                    </div>

                    <div class="text-center sm:text-right relative z-10 shrink-0">
                        <?php if ($hasCheckedIn): ?>
                            <div class="px-4 py-2 bg-emerald-500/30 backdrop-blur-md rounded-2xl border border-emerald-300/40 text-emerald-100 text-xs font-bold">
                                <span class="flex items-center gap-1.5 justify-center sm:justify-end text-emerald-200">
                                    <i data-lucide="check-circle" class="w-4 h-4 text-emerald-300"></i>
                                    <span>Sudah Check-In</span>
                                </span>
                                <span class="text-sm font-mono font-black text-white block mt-0.5"><?= $todayAttendance['check_in_time'] ?> WIB</span>
                            </div>
                        <?php else: ?>
                            <div class="px-4 py-2 bg-amber-500/30 backdrop-blur-md rounded-2xl border border-amber-300/40 text-amber-100 text-xs font-bold">
                                <span class="flex items-center gap-1.5 justify-center sm:justify-end text-amber-200">
                                    <i data-lucide="clock" class="w-4 h-4 text-amber-300"></i>
                                    <span>Belum Check-In</span>
                                </span>
                                <span class="text-xs text-white block mt-0.5">Silakan klik tombol di bawah</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($hasCheckedIn): ?>
                    <!-- Form Locked State (1x Sehari - Terkunci Permanen) -->
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                Catatan Mengajar / Ruangan Kelas Hari Ini (Tercatat)
                            </label>
                            <input type="text" readonly value="<?= htmlspecialchars($todayAttendance['notes'] ?? 'Hadir mengajar tepat waktu.') ?>" class="w-full px-4 py-3 bg-slate-100 border border-slate-200 rounded-xl text-xs font-medium text-slate-700 cursor-not-allowed">
                        </div>

                        <!-- Status Alert Terkunci Resmi -->
                        <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-950 space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-2xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-md shadow-emerald-600/20">
                                    <i data-lucide="shield-check" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <p class="font-black text-emerald-950 text-sm">Presensi Masuk Terkunci Resmi (1x Sehari)</p>
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-200 text-emerald-900 font-black text-[10px] uppercase">Terkunci</span>
                                    </div>
                                    <p class="text-emerald-700 text-xs mt-0.5">Tercatat masuk pada: <strong><?= $todayAttendance['check_in_time'] ?> WIB</strong> &bull; Status: <strong>HADIR</strong></p>
                                </div>
                            </div>
                            <div class="p-3 bg-white/80 rounded-xl border border-emerald-100 text-[11px] text-slate-600 flex items-start gap-2">
                                <i data-lucide="lock" class="w-4 h-4 text-emerald-700 shrink-0 mt-0.5"></i>
                                <span>Sistem mengunci presensi setelah 1x check-in agar waktu kedatangan pagi Anda tidak sengaja tertimpa saat membuka portal di sore hari. Rekapitulasi pimpinan sekolah mencatat waktu kedatangan pagi ini.</span>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Check-In Form (Hanya Tampil Jika Belum Check-In) -->
                    <form action="index.php?action=teacher_attendance_self" method="POST" class="space-y-4">
                        <input type="hidden" name="redirect_url" value="index.php?page=teacher_attendance_self">

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                Catatan Mengajar / Ruangan Kelas Hari Ini
                            </label>
                            <input type="text" name="notes" required value="Hadir mengajar teori dan praktikum Lab Komputer 3." placeholder="Contoh: Mengajar Praktikum Laravel di Lab Komputer 3" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-emerald-500 focus:bg-white focus:outline-none">
                        </div>

                        <!-- Big Action Button if not checked in -->
                        <button type="submit" class="w-full py-4 bg-emerald-600 hover:bg-emerald-700 text-white font-black rounded-2xl text-sm shadow-lg shadow-emerald-600/25 transition-all flex items-center justify-center gap-2 transform active:scale-98">
                            <i data-lucide="fingerprint" class="w-5 h-5"></i>
                            <span>📌 KONFIRMASI CHECK-IN MASUK HARI INI</span>
                        </button>
                    </form>
                <?php endif; ?>

                <!-- Demo Reset Helper -->
                <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                    <span>* Presensi hanya menggunakan Check-In (tanpa check-out sesuai aturan sekolah).</span>
                    <a href="index.php?action=reset_teacher_attendance&redirect_url=<?= urlencode('index.php?page=teacher_attendance_self') ?>" onclick="return confirm('Reset presensi hari ini agar tombol Check-In muncul kembali dari awal?')" class="text-sky-600 hover:text-rose-600 hover:underline font-semibold">
                        Reset Status Presensi Hari Ini (Uji Coba Demo)
                    </a>
                </div>

            </div>

            <!-- Riwayat Presensi Guru Table (No Check-out) -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-base font-bold text-slate-900">Riwayat Check-In Presensi Guru (10 Hari Terakhir)</h3>
                            <span id="teacher-history-count-badge" class="text-xs font-semibold bg-slate-100 text-slate-600 px-2.5 py-0.5 rounded-full border border-slate-200">
                                Menampilkan <?= count($history) ?> log
                            </span>
                        </div>
                        <p class="text-xs text-slate-500">Log kehadiran yang dilaporkan ke sistem rekapitulasi sekolah</p>
                    </div>
                    <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-3 py-1.5 rounded-xl border border-emerald-200 self-start sm:self-auto">
                        Kehadiran Mandiri
                    </span>
                </div>

                <!-- Search Bar & Status Filter -->
                <div class="flex flex-wrap items-center gap-2.5 pt-1">
                    <div class="relative flex-1 min-w-[200px]">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                        <input type="text" id="teacher-history-search" oninput="filterTeacherHistory()" placeholder="Cari tanggal atau catatan..." class="w-full pl-9 pr-8 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 transition-all">
                        <button id="teacher-history-search-clear" onclick="clearTeacherHistorySearch()" class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 p-0.5 rounded-md hover:bg-slate-200/50">
                            <i data-lucide="x" class="w-3.5 h-3.5"></i>
                        </button>
                    </div>

                    <select id="teacher-history-filter-status" onchange="filterTeacherHistory()" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500">
                        <option value="ALL">Semua Status</option>
                        <option value="HADIR">HADIR</option>
                        <option value="TERLAMBAT">TERLAMBAT</option>
                        <option value="IZIN">IZIN / SAKIT</option>
                    </select>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider">
                                <th class="pb-3 w-10">No</th>
                                <th class="pb-3">Hari & Tanggal</th>
                                <th class="pb-3 text-center">Jam Check-In</th>
                                <th class="pb-3 text-center">Status Kehadiran</th>
                                <th class="pb-3">Catatan Mengajar / Ruangan</th>
                            </tr>
                        </thead>
                        <tbody id="teacher-history-table-body" class="divide-y divide-slate-100">
                            <?php $no = 1; foreach ($history as $h): ?>
                                <tr class="hover:bg-slate-50/50 teacher-history-row"
                                    data-date="<?= htmlspecialchars(strtolower(date('l, d F Y', strtotime($h['date'])))) ?>"
                                    data-status="<?= htmlspecialchars($h['status']) ?>"
                                    data-notes="<?= htmlspecialchars(strtolower($h['notes'] ?? '')) ?>">
                                    <td class="py-3.5 font-semibold text-slate-400 teacher-history-num"><?= $no++ ?></td>
                                    <td class="py-3.5 font-bold text-slate-800"><?= date('l, d F Y', strtotime($h['date'])) ?></td>
                                    <td class="py-3.5 text-center font-mono font-black text-emerald-700 text-sm">
                                        <?= !empty($h['check_in_time']) ? $h['check_in_time'] . ' WIB' : '-' ?>
                                    </td>
                                    <td class="py-3.5 text-center">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                            <?= htmlspecialchars($h['status']) ?>
                                        </span>
                                    </td>
                                    <td class="py-3.5 text-slate-600 font-medium"><?= htmlspecialchars($h['notes'] ?? 'Hadir tepat waktu.') ?></td>
                                </tr>
                            <?php endforeach; ?>

                            <!-- Empty Search Row -->
                            <tr id="teacher-history-no-results-row" class="hidden">
                                <td colspan="5" class="py-8 text-center">
                                    <div class="flex flex-col items-center justify-center space-y-2">
                                        <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                                            <i data-lucide="search-x" class="w-5 h-5"></i>
                                        </div>
                                        <p class="text-xs font-bold text-slate-700">Tidak ada riwayat check-in yang sesuai</p>
                                        <p class="text-[11px] text-slate-400">Coba ubah kata kunci pencarian atau ganti filter status.</p>
                                        <button onclick="resetTeacherHistoryFilters()" class="mt-1 px-3 py-1 bg-sky-50 text-sky-700 hover:bg-sky-100 rounded-lg text-xs font-bold transition-all">
                                            Reset Filter
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>
</div>

<!-- Live Real-Time Clock & Filter Script -->
<script>
function startClock() {
    const clockEl = document.getElementById('live-clock');
    if (!clockEl) return;
    setInterval(() => {
        const now = new Date();
        const hrs = String(now.getHours()).padStart(2, '0');
        const mins = String(now.getMinutes()).padStart(2, '0');
        const secs = String(now.getSeconds()).padStart(2, '0');
        clockEl.innerText = hrs + ':' + mins + ':' + secs + ' WIB';
    }, 1000);
}
document.addEventListener('DOMContentLoaded', startClock);

function filterTeacherHistory() {
    const query = (document.getElementById('teacher-history-search')?.value || '').toLowerCase().trim();
    const filterStatus = document.getElementById('teacher-history-filter-status')?.value || 'ALL';
    const clearBtn = document.getElementById('teacher-history-search-clear');
    if (clearBtn) {
        clearBtn.classList.toggle('hidden', query.length === 0);
    }

    const rows = document.querySelectorAll('.teacher-history-row');
    const noResultsRow = document.getElementById('teacher-history-no-results-row');
    const badge = document.getElementById('teacher-history-count-badge');

    let visibleCount = 0;

    rows.forEach(row => {
        const date = row.getAttribute('data-date') || '';
        const status = row.getAttribute('data-status') || '';
        const notes = row.getAttribute('data-notes') || '';

        const matchQuery = !query || date.includes(query) || notes.includes(query);
        const matchStatus = (filterStatus === 'ALL') || (status === filterStatus);

        if (matchQuery && matchStatus) {
            row.style.display = '';
            visibleCount++;
            const numCell = row.querySelector('.teacher-history-num');
            if (numCell) numCell.textContent = visibleCount;
        } else {
            row.style.display = 'none';
        }
    });

    if (badge) {
        badge.textContent = `Menampilkan ${visibleCount} dari ${rows.length} log`;
    }

    if (noResultsRow) {
        if (visibleCount === 0 && rows.length > 0) {
            noResultsRow.classList.remove('hidden');
        } else {
            noResultsRow.classList.add('hidden');
        }
    }
}

function clearTeacherHistorySearch() {
    const searchInput = document.getElementById('teacher-history-search');
    if (searchInput) {
        searchInput.value = '';
        filterTeacherHistory();
        searchInput.focus();
    }
}

function resetTeacherHistoryFilters() {
    const searchInput = document.getElementById('teacher-history-search');
    const filterStatus = document.getElementById('teacher-history-filter-status');
    if (searchInput) searchInput.value = '';
    if (filterStatus) filterStatus.value = 'ALL';
    filterTeacherHistory();
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
