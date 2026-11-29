<?php
// app/views/admin/teacher_attendance_monitor.php
// Monitoring Presensi Dewan Guru Terpadu SMKN 1 Takalar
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
                    <span class="text-xs font-bold text-emerald-400 uppercase tracking-widest font-mono flex items-center gap-1.5">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5 text-takalarGold-400"></i>
                        <span>Supervisi & Pengawasan</span>
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-black text-white tracking-tight mt-0.5">Pantauan Presensi Harian Dewan Guru</h2>
                    <p class="text-xs text-slate-300">Monitoring kehadiran mengajar mandiri guru oleh Kepala Sekolah & Tata Usaha</p>
                </div>

                <form method="GET" action="index.php" class="flex items-center gap-2 self-start sm:self-auto">
                    <input type="hidden" name="page" value="admin_teacher_attendance">
                    <label class="text-xs font-bold text-slate-300 font-mono">Pilih Tanggal:</label>
                    <input type="date" name="date" value="<?= htmlspecialchars($selectedDate) ?>" onchange="this.form.submit()" class="px-3.5 py-2 bg-white/[0.08] border border-white/18 rounded-xl text-xs font-bold text-white shadow-sm focus:border-sky-400">
                </form>
            </div>

            <!-- Table Card (Dark Liquid Glass) -->
            <div class="card-bento rounded-3xl p-6 space-y-4 text-white border border-white/20 shadow-2xl">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b border-white/10">
                    <div>
                        <h3 class="text-base font-bold text-white flex items-center gap-2">
                            <span>Rekapitulasi Kehadiran Guru: <?= date('d F Y', strtotime($selectedDate)) ?></span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 font-mono">Total <?= count($teacherAttendances) ?> Guru</span>
                        </h3>
                        <p class="text-xs text-slate-400">Status check-in masuk real-time seluruh dewan guru SMKN 1 Takalar</p>
                    </div>
                    <span id="tatt-count-badge" class="px-3 py-1 bg-white/[0.08] text-slate-300 font-bold text-xs rounded-full border border-white/15 self-start sm:self-auto font-mono">
                        Menampilkan <?= count($teacherAttendances) ?> Guru
                    </span>
                </div>

                <!-- Search & Filter Toolbar -->
                <div class="bg-white/[0.04] rounded-2xl p-3 border border-white/10 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
                    <div class="relative flex-1">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                        <input type="text" id="tatt-search-input" oninput="filterTeacherAtt()" placeholder="Cari nama dewan guru, NIP, atau bidang mapel..." class="w-full pl-10 pr-9 py-2.5 bg-white/[0.08] border border-white/18 rounded-xl text-xs font-medium text-white placeholder-slate-400 focus:outline-none focus:border-sky-400 transition-all">
                        <button type="button" id="tatt-search-clear" onclick="clearTattSearch()" class="hidden absolute right-3 top-2.5 text-slate-400 hover:text-white">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <div class="flex items-center gap-2">
                        <select id="filter-tatt-status" onchange="filterTeacherAtt()" class="px-3.5 py-2.5 bg-slate-900/90 border border-white/15 rounded-xl text-xs font-bold text-slate-200 focus:outline-none focus:border-sky-400">
                            <option value="ALL">Semua Status Presensi</option>
                            <option value="HADIR">✓ Sudah Check-In (Hadir)</option>
                            <option value="BELUM">⚠️ Belum Check-In</option>
                        </select>

                        <button type="button" onclick="resetTattFilters()" title="Reset Filter" class="p-2 bg-white/10 hover:bg-white/15 text-slate-300 hover:text-white rounded-xl border border-white/10 transition-colors">
                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-white/10 text-slate-400 font-bold uppercase tracking-wider font-mono">
                                <th class="pb-3 w-10">No</th>
                                <th class="pb-3">NIP</th>
                                <th class="pb-3">Nama Dewan Guru</th>
                                <th class="pb-3">Spesialisasi Mapel</th>
                                <th class="pb-3 text-center">Jam Check-In</th>
                                <th class="pb-3 text-center">Status Kehadiran</th>
                                <th class="pb-3 text-center">Lokasi Presensi (GPS)</th>
                                <th class="pb-3">Catatan Mengajar / Ruangan</th>
                            </tr>
                        </thead>
                        <tbody id="tatt-tbody" class="divide-y divide-white/5">
                            <?php if (empty($teacherAttendances)): ?>
                                <tr>
                                    <td colspan="8" class="py-8 text-center text-slate-400">
                                        Belum ada data guru terdaftar.
                                    </td>
                                </tr>
                            <?php endif; ?>

                            <!-- Empty Search Result Row -->
                            <tr id="tatt-no-results-row" class="hidden">
                                <td colspan="8" class="py-10 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center space-y-2">
                                        <i data-lucide="search-x" class="w-8 h-8 text-slate-500"></i>
                                        <span class="font-bold text-white">Tidak ada dewan guru yang cocok dengan filter</span>
                                        <button type="button" onclick="resetTattFilters()" class="px-3 py-1 bg-emerald-500/20 text-emerald-300 hover:bg-emerald-500/30 font-bold text-xs rounded-lg border border-emerald-400/30">
                                            Reset Filter
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <?php $no = 1; foreach ($teacherAttendances as $ta): 
                                $attStatus = !empty($ta['check_in_time']) ? 'HADIR' : 'BELUM';
                            ?>
                                <tr class="tatt-row hover:bg-white/[0.04] transition-colors"
                                    data-name="<?= htmlspecialchars(strtolower($ta['teacher_name'])) ?>"
                                    data-nip="<?= htmlspecialchars(strtolower($ta['nip'])) ?>"
                                    data-specialty="<?= htmlspecialchars(strtolower($ta['specialty'])) ?>"
                                    data-status="<?= $attStatus ?>">
                                    <td class="py-3.5 font-semibold text-slate-400 font-mono"><?= $no++ ?></td>
                                    <td class="py-3.5 font-mono text-slate-300"><?= htmlspecialchars($ta['nip']) ?></td>
                                    <td class="py-3.5 font-bold text-white flex items-center gap-2.5">
                                        <div class="w-7 h-7 rounded-xl bg-gradient-to-tr from-sky-600 to-indigo-600 text-takalarGold-300 font-bold flex items-center justify-center text-[10px] shadow-sm">
                                            <?= strtoupper(substr($ta['teacher_name'], 0, 1)) ?>
                                        </div>
                                        <span><?= htmlspecialchars($ta['teacher_name']) ?></span>
                                    </td>
                                    <td class="py-3.5 text-slate-300"><?= htmlspecialchars($ta['specialty']) ?></td>
                                    <td class="py-3.5 text-center font-mono font-bold text-emerald-400">
                                        <?= !empty($ta['check_in_time']) ? $ta['check_in_time'] : '-' ?>
                                    </td>
                                    <td class="py-3.5 text-center">
                                        <?php if (!empty($ta['check_in_time'])): ?>
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 font-mono">
                                                HADIR
                                            </span>
                                        <?php else: ?>
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-500/20 text-rose-300 border border-rose-400/30 font-mono">
                                                BELUM CHECK-IN
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3.5 text-center">
                                        <?php if (!empty($ta['latitude']) && !empty($ta['longitude'])): ?>
                                            <div class="flex items-center justify-center gap-1.5 flex-wrap">
                                                <button type="button" 
                                                        onclick="openAdminMapModal('<?= htmlspecialchars(addslashes($ta['teacher_name'])) ?>', <?= $ta['latitude'] ?>, <?= $ta['longitude'] ?>, '<?= htmlspecialchars(addslashes($ta['check_in_time'] ?? '')) ?>', '<?= htmlspecialchars(addslashes($ta['location_address'] ?? '')) ?>')" 
                                                        class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-sky-500/20 hover:bg-sky-500/30 text-sky-300 border border-sky-400/30 font-mono flex items-center gap-1 transition-colors"
                                                        title="Lihat Peta Google Maps">
                                                    <i data-lucide="map-pin" class="w-3 h-3 text-takalarGold-400"></i>
                                                    <span>Lihat Peta</span>
                                                </button>
                                                <a href="https://www.google.com/maps?q=<?= $ta['latitude'] ?>,<?= $ta['longitude'] ?>" target="_blank" rel="noopener noreferrer" class="p-1 rounded-lg bg-white/[0.08] hover:bg-white/[0.15] text-slate-300 hover:text-white border border-white/10" title="Buka di Tab Baru Google Maps">
                                                    <i data-lucide="external-link" class="w-3 h-3 text-sky-400"></i>
                                                </a>
                                            </div>
                                        <?php elseif (!empty($ta['check_in_time'])): ?>
                                            <span class="px-2 py-0.5 rounded-full text-[9px] font-mono text-slate-400 bg-white/[0.05] border border-white/10" title="Check-in tanpa sensor GPS">
                                                Tanpa GPS
                                            </span>
                                        <?php else: ?>
                                            <span class="text-slate-500 text-[11px] font-mono">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3.5 text-slate-300 italic">
                                        <?= htmlspecialchars($ta['notes'] ?? 'Hadir tepat waktu.') ?>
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

<!-- Modal: Admin Preview Google Maps -->
<div id="modal-admin-map-preview" class="fixed inset-0 bg-slate-950/80 backdrop-blur-md z-50 hidden items-center justify-center p-4">
    <div class="card-bento rounded-3xl max-w-2xl w-full p-6 space-y-4 border border-white/20 shadow-2xl text-white">
        <div class="flex items-center justify-between pb-3 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-sky-500/20 text-sky-300 border border-sky-400/30 flex items-center justify-center shrink-0">
                    <i data-lucide="map-pin" class="w-5 h-5 text-takalarGold-400"></i>
                </div>
                <div>
                    <h3 id="admin-map-teacher-name" class="text-base font-black text-white">Verifikasi Lokasi Presensi Guru</h3>
                    <p id="admin-map-teacher-sub" class="text-xs text-slate-300">Titik koordinat satelit saat melakukan check-in</p>
                </div>
            </div>
            <button type="button" onclick="closeAdminMapModal()" class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-slate-300 hover:text-white transition-colors">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs font-mono">
            <div class="p-3 bg-white/[0.04] rounded-xl border border-white/10">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Waktu Check-In:</span>
                <span id="admin-map-time" class="font-bold text-emerald-400 text-sm mt-0.5 block">-</span>
            </div>
            <div class="p-3 bg-white/[0.04] rounded-xl border border-white/10">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Koordinat GPS:</span>
                <span id="admin-map-coords" class="font-bold text-sky-300 text-sm mt-0.5 block">-</span>
            </div>
        </div>

        <!-- Google Maps Iframe Container -->
        <div class="relative w-full h-80 rounded-2xl overflow-hidden border border-white/15 shadow-inner bg-slate-900">
            <iframe 
                id="admin-map-iframe"
                width="100%" 
                height="100%" 
                style="border:0;" 
                loading="lazy" 
                allowfullscreen 
                src="about:blank">
            </iframe>
        </div>

        <div class="flex items-center justify-between pt-2">
            <span class="text-[11px] text-slate-400 flex items-center gap-1.5">
                <i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-400"></i>
                <span>Tervalidasi oleh Sensor Geolocation Perangkat</span>
            </span>
            <div class="flex items-center gap-2">
                <a id="admin-map-external-link" href="#" target="_blank" rel="noopener noreferrer" class="px-4 py-2 bg-gradient-to-r from-sky-600 to-indigo-600 hover:from-sky-500 hover:to-indigo-500 text-white rounded-xl text-xs font-bold shadow-md flex items-center gap-1.5 transition-all">
                    <i data-lucide="external-link" class="w-3.5 h-3.5 text-takalarGold-400"></i>
                    <span>Buka Layar Penuh Google Maps</span>
                </a>
                <button type="button" onclick="closeAdminMapModal()" class="px-4 py-2 bg-white/10 hover:bg-white/15 text-slate-200 rounded-xl text-xs font-semibold">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function openAdminMapModal(teacherName, lat, lng, checkInTime, address) {
    document.getElementById('admin-map-teacher-name').innerText = teacherName;
    document.getElementById('admin-map-teacher-sub').innerText = address ? `Alamat: ${address}` : 'Titik koordinat satelit saat check-in';
    document.getElementById('admin-map-time').innerText = checkInTime || '-';
    document.getElementById('admin-map-coords').innerText = `${parseFloat(lat).toFixed(6)}, ${parseFloat(lng).toFixed(6)}`;
    
    const url = `https://maps.google.com/maps?q=${lat},${lng}&hl=id&z=16&output=embed`;
    document.getElementById('admin-map-iframe').src = url;
    document.getElementById('admin-map-external-link').href = `https://www.google.com/maps?q=${lat},${lng}`;
    
    const modal = document.getElementById('modal-admin-map-preview');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    if (typeof lucide !== 'undefined') lucide.createIcons();
}

function closeAdminMapModal() {
    const modal = document.getElementById('modal-admin-map-preview');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.getElementById('admin-map-iframe').src = 'about:blank';
}
function filterTeacherAtt() {
    const query = (document.getElementById('tatt-search-input').value || '').trim().toLowerCase();
    const status = document.getElementById('filter-tatt-status').value;

    const clearBtn = document.getElementById('tatt-search-clear');
    if (clearBtn) clearBtn.classList.toggle('hidden', query.length === 0);

    const rows = document.querySelectorAll('.tatt-row');
    let visibleCount = 0;

    rows.forEach(row => {
        const name = row.getAttribute('data-name') || '';
        const nip = row.getAttribute('data-nip') || '';
        const specialty = row.getAttribute('data-specialty') || '';
        const rowStatus = row.getAttribute('data-status') || '';

        const matchesQuery = query === '' || name.includes(query) || nip.includes(query) || specialty.includes(query);
        const matchesStatus = status === 'ALL' || rowStatus === status;

        if (matchesQuery && matchesStatus) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });

    const badge = document.getElementById('tatt-count-badge');
    if (badge) badge.innerText = 'Menampilkan ' + visibleCount + ' Guru';

    const noResults = document.getElementById('tatt-no-results-row');
    if (noResults) noResults.classList.toggle('hidden', visibleCount > 0);
}

function clearTattSearch() {
    document.getElementById('tatt-search-input').value = '';
    filterTeacherAtt();
    document.getElementById('tatt-search-input').focus();
}

function resetTattFilters() {
    document.getElementById('tatt-search-input').value = '';
    document.getElementById('filter-tatt-status').value = 'ALL';
    filterTeacherAtt();
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
