<?php
// app/views/teacher/attendance_self.php
// Presensi Mandiri Guru Harian SMKN 1 Takalar
if (!defined('APP_INIT')) die('Direct access not permitted');
require_once __DIR__ . '/../layouts/header.php';
$hasCheckedIn = !empty($todayAttendance['check_in_time']);
?>

<div class="flex-1 flex overflow-hidden">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto custom-scrollbar">
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

        <main class="p-8 space-y-8">
            
            <!-- Page Title (High Contrast) -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="text-xs font-bold text-sky-400 uppercase tracking-widest font-mono flex items-center gap-1.5">
                        <i data-lucide="user-check" class="w-3.5 h-3.5 text-takalarGold-400"></i>
                        <span>Kehadiran Mandiri Guru</span>
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-black text-white tracking-tight mt-0.5">Presensi Masuk Harian (Check-In Guru)</h2>
                    <p class="text-xs text-slate-300">Catat kehadiran mengajar harian secara mandiri terpantau langsung oleh Kepala Sekolah & Staf Tata Usaha</p>
                </div>
                <div class="text-left sm:text-right">
                    <span class="text-xs font-bold text-slate-400 block font-mono">Kalender Akademik:</span>
                    <span class="text-sm font-extrabold text-white font-mono drop-shadow-sm"><?= date('l, d F Y') ?></span>
                </div>
            </div>

            <!-- Main Check-In Card (Live Clock & Action) -->
            <div class="max-w-3xl card-bento rounded-3xl p-6 sm:p-8 space-y-6 text-white border border-white/20 shadow-2xl">
                
                <!-- Digital Clock Banner -->
                <div class="bg-gradient-to-r from-sky-600 via-indigo-600 to-sky-700 rounded-2xl p-6 text-white flex flex-col sm:flex-row items-center justify-between gap-4 relative overflow-hidden border border-white/20 shadow-xl">
                    <div class="space-y-1 text-center sm:text-left relative z-10">
                        <span class="text-xs uppercase font-bold text-sky-200 tracking-wider font-mono">Waktu Real-Time Sekarang (WIB):</span>
                        <div id="live-clock" class="text-3xl sm:text-4xl font-black font-mono tracking-tight text-white drop-shadow-md">
                            <?= date('H:i:s') ?> WIB
                        </div>
                        <p class="text-[11px] text-sky-100 font-mono">Zona Waktu: Asia/Jakarta &bull; Kehadiran Tercatat Otomatis</p>
                    </div>

                    <div class="text-center sm:text-right relative z-10 shrink-0">
                        <?php if ($hasCheckedIn): ?>
                            <div class="px-4 py-2 bg-emerald-500/30 backdrop-blur-md rounded-2xl border border-emerald-300/40 text-emerald-100 text-xs font-bold shadow-md">
                                <span class="flex items-center gap-1.5 justify-center sm:justify-end text-emerald-300">
                                    <i data-lucide="check-circle" class="w-4 h-4 text-emerald-400"></i>
                                    <span>Sudah Check-In</span>
                                </span>
                                <span class="text-sm font-mono font-black text-white block mt-0.5"><?= $todayAttendance['check_in_time'] ?> WIB</span>
                            </div>
                        <?php else: ?>
                            <div class="px-4 py-2 bg-amber-500/30 backdrop-blur-md rounded-2xl border border-amber-300/40 text-amber-100 text-xs font-bold shadow-md">
                                <span class="flex items-center gap-1.5 justify-center sm:justify-end text-takalarGold-300">
                                    <i data-lucide="clock" class="w-4 h-4 text-takalarGold-400"></i>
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
                            <label class="block text-xs font-bold text-slate-200 mb-1.5">
                                Catatan Mengajar / Ruangan Kelas Hari Ini (Tercatat)
                            </label>
                            <input type="text" readonly value="<?= htmlspecialchars($todayAttendance['notes'] ?? 'Hadir mengajar tepat waktu.') ?>" class="w-full px-4 py-3 bg-white/[0.06] border border-white/15 rounded-xl text-xs font-medium text-slate-200 cursor-not-allowed">
                        </div>

                        <!-- Status Alert Terkunci Resmi -->
                        <div class="p-5 rounded-2xl bg-emerald-950/40 border border-emerald-500/30 text-xs text-emerald-200 space-y-3 backdrop-blur-md shadow-xl">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-2xl bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 flex items-center justify-center shrink-0 shadow-md">
                                    <i data-lucide="shield-check" class="w-6 h-6 text-emerald-400"></i>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <p class="font-black text-white text-sm">Presensi Masuk Terkunci Resmi (1x Sehari)</p>
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 font-black text-[10px] uppercase font-mono">Terkunci</span>
                                    </div>
                                    <p class="text-emerald-300 text-xs mt-0.5">Tercatat masuk pada: <strong><?= $todayAttendance['check_in_time'] ?> WIB</strong> &bull; Status: <strong>HADIR</strong></p>
                                </div>
                            </div>
                            <div class="p-3.5 bg-white/[0.06] rounded-xl border border-white/10 text-[11px] text-slate-300 leading-relaxed flex items-start gap-2.5">
                                <i data-lucide="lock" class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5"></i>
                                <span>Sistem mengunci presensi setelah 1x check-in agar waktu kedatangan pagi Anda tidak sengaja tertimpa saat membuka portal di sore hari. Rekapitulasi pimpinan sekolah mencatat waktu kedatangan pagi ini.</span>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Check-In Form (Hanya Tampil Jika Belum Check-In) -->
                    <form action="index.php?action=teacher_attendance_self" method="POST" class="space-y-4">
                        <input type="hidden" name="redirect_url" value="index.php?page=teacher_attendance_self">

                        <div>
                            <label class="block text-xs font-bold text-slate-200 mb-1.5">
                                Catatan Mengajar / Ruangan Kelas Hari Ini <span class="text-rose-400">*</span>
                            </label>
                            <input type="text" name="notes" required value="Hadir mengajar teori dan praktikum Lab Komputer 3." placeholder="Contoh: Mengajar Praktikum Laravel di Lab Komputer 3" class="w-full px-4 py-3 bg-white/[0.08] border border-white/18 rounded-xl text-xs font-medium text-white placeholder-slate-400 focus:border-sky-400 focus:outline-none transition-all">
                        </div>

                        <!-- Big Action Button if not checked in -->
                        <button type="submit" class="w-full py-4 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-black rounded-2xl text-sm shadow-[0_0_25px_rgba(16,185,129,0.35)] border border-emerald-400/30 transition-all flex items-center justify-center gap-2 transform active:scale-98">
                            <i data-lucide="fingerprint" class="w-5 h-5 text-takalarGold-400"></i>
                            <span>📌 KONFIRMASI CHECK-IN MASUK HARI INI</span>
                        </button>
                    </form>
                <?php endif; ?>

                <!-- Demo Reset Helper -->
                <div class="pt-3 border-t border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-[11px] text-slate-400">
                    <span>* Presensi hanya menggunakan Check-In (tanpa check-out sesuai aturan sekolah).</span>
                    <a href="index.php?action=reset_teacher_attendance&redirect_url=<?= urlencode('index.php?page=teacher_attendance_self') ?>" onclick="return confirm('Reset presensi hari ini agar tombol Check-In muncul kembali dari awal?')" class="text-sky-400 hover:text-rose-400 hover:underline font-semibold transition-colors">
                        Reset Status Presensi Hari Ini (Uji Coba Demo)
                    </a>
                </div>

            </div>

            <!-- Riwayat Presensi Guru Table (Dark Liquid Glass) -->
            <div class="card-bento rounded-3xl p-6 space-y-4 text-white border border-white/20 shadow-2xl">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-white/10">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-base font-bold text-white">Riwayat Check-In Presensi Guru (10 Hari Terakhir)</h3>
                            <span id="teacher-history-count-badge" class="text-xs font-mono font-bold bg-white/[0.08] text-slate-300 px-2.5 py-0.5 rounded-full border border-white/15">
                                Menampilkan <?= count($history) ?> log
                            </span>
                        </div>
                        <p class="text-xs text-slate-400">Log kehadiran yang dilaporkan ke sistem rekapitulasi sekolah</p>
                    </div>
                    <span class="text-xs font-bold text-emerald-300 bg-emerald-500/20 px-3 py-1.5 rounded-xl border border-emerald-400/30 self-start sm:self-auto font-mono">
                        Kehadiran Mandiri
                    </span>
                </div>

                <!-- Search Bar & Status Filter -->
                <div class="bg-white/[0.04] rounded-2xl p-3 border border-white/10 flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                    <div class="relative flex-1">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input type="text" id="teacher-history-search" oninput="filterTeacherHistory()" placeholder="Cari tanggal atau catatan..." class="w-full pl-10 pr-9 py-2.5 bg-white/[0.08] border border-white/18 rounded-xl text-xs font-medium text-white placeholder-slate-400 focus:outline-none focus:border-sky-400 transition-all">
                        <button id="teacher-history-search-clear" onclick="clearTeacherHistorySearch()" class="hidden absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white p-0.5">
                            <i data-lucide="x" class="w-3.5 h-3.5"></i>
                        </button>
                    </div>

                    <select id="teacher-history-filter-status" onchange="filterTeacherHistory()" class="px-3.5 py-2.5 bg-slate-900/90 border border-white/15 rounded-xl text-xs font-bold text-slate-200 focus:outline-none focus:border-sky-400">
                        <option value="ALL">Semua Status</option>
                        <option value="HADIR">HADIR</option>
                        <option value="TERLAMBAT">TERLAMBAT</option>
                        <option value="IZIN">IZIN / SAKIT</option>
                    </select>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-white/10 text-slate-400 font-bold uppercase tracking-wider font-mono">
                                <th class="pb-3 w-10">No</th>
                                <th class="pb-3">Hari & Tanggal</th>
                                <th class="pb-3 text-center">Jam Check-In</th>
                                <th class="pb-3 text-center">Status Kehadiran</th>
                                <th class="pb-3">Catatan Mengajar / Ruangan</th>
                            </tr>
                        </thead>
                        <tbody id="teacher-history-table-body" class="divide-y divide-white/5">
                            <?php if (empty($history)): ?>
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-slate-400">
                                        Belum ada riwayat check-in tercatat.
                                    </td>
                                </tr>
                            <?php endif; ?>

                            <?php $no = 1; foreach ($history as $h): ?>
                                <tr class="hover:bg-white/[0.04] transition-colors teacher-history-row"
                                    data-date="<?= htmlspecialchars(strtolower(date('l, d F Y', strtotime($h['date'])))) ?>"
                                    data-status="<?= htmlspecialchars($h['status']) ?>"
                                    data-notes="<?= htmlspecialchars(strtolower($h['notes'] ?? '')) ?>">
                                    <td class="py-3.5 font-semibold text-slate-400 font-mono teacher-history-num"><?= $no++ ?></td>
                                    <td class="py-3.5 font-bold text-white"><?= date('l, d F Y', strtotime($h['date'])) ?></td>
                                    <td class="py-3.5 text-center font-mono font-black text-emerald-400 text-sm">
                                        <?= !empty($h['check_in_time']) ? $h['check_in_time'] . ' WIB' : '-' ?>
                                    </td>
                                    <td class="py-3.5 text-center">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 font-mono">
                                            <?= htmlspecialchars($h['status']) ?>
                                        </span>
                                    </td>
                                    <td class="py-3.5 text-slate-300 font-medium"><?= htmlspecialchars($h['notes'] ?? 'Hadir tepat waktu.') ?></td>
                                </tr>
                            <?php endforeach; ?>

                            <!-- Empty Search Row -->
                            <tr id="teacher-history-no-results-row" class="hidden">
                                <td colspan="5" class="py-8 text-center">
                                    <div class="flex flex-col items-center justify-center space-y-2">
                                        <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-slate-400">
                                            <i data-lucide="search-x" class="w-5 h-5"></i>
                                        </div>
                                        <p class="text-xs font-bold text-white">Tidak ada riwayat check-in yang sesuai</p>
                                        <p class="text-[11px] text-slate-400">Coba ubah kata kunci pencarian atau ganti filter status.</p>
                                        <button onclick="resetTeacherHistoryFilters()" class="mt-1 px-3 py-1 bg-sky-500/20 text-sky-300 hover:bg-sky-500/30 rounded-lg text-xs font-bold border border-sky-400/30 transition-all">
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
        const min = String(now.getMinutes()).padStart(2, '0');
        const sec = String(now.getSeconds()).padStart(2, '0');
        clockEl.innerText = `${hrs}:${min}:${sec} WIB`;
    }, 1000);
}

document.addEventListener('DOMContentLoaded', () => {
    startClock();
});

function filterTeacherHistory() {
    const searchVal = (document.getElementById('teacher-history-search').value || '').trim().toLowerCase();
    const statusVal = document.getElementById('teacher-history-filter-status').value;
    const clearBtn = document.getElementById('teacher-history-search-clear');
    
    if (clearBtn) clearBtn.classList.toggle('hidden', searchVal.length === 0);

    const rows = document.querySelectorAll('.teacher-history-row');
    let visibleCount = 0;

    rows.forEach(row => {
        const date = row.getAttribute('data-date') || '';
        const status = row.getAttribute('data-status') || '';
        const notes = row.getAttribute('data-notes') || '';

        const matchesSearch = searchVal === '' || date.includes(searchVal) || notes.includes(searchVal);
        const matchesStatus = statusVal === 'ALL' || status === statusVal;

        if (matchesSearch && matchesStatus) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });

    const badge = document.getElementById('teacher-history-count-badge');
    if (badge) badge.innerText = `Menampilkan ${visibleCount} log`;

    const noResultsRow = document.getElementById('teacher-history-no-results-row');
    if (noResultsRow) {
        noResultsRow.classList.toggle('hidden', visibleCount > 0);
    }
}

function clearTeacherHistorySearch() {
    const input = document.getElementById('teacher-history-search');
    if (input) {
        input.value = '';
        filterTeacherHistory();
        input.focus();
    }
}

function resetTeacherHistoryFilters() {
    const searchInput = document.getElementById('teacher-history-search');
    const statusSelect = document.getElementById('teacher-history-filter-status');
    if (searchInput) searchInput.value = '';
    if (statusSelect) statusSelect.value = 'ALL';
    filterTeacherHistory();
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
