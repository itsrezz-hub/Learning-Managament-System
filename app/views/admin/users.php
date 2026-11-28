<?php
// app/views/admin/users.php
if (!defined('APP_INIT')) die('Direct access not permitted');
require_once __DIR__ . '/../layouts/header.php';

$currStatus = $_GET['status'] ?? 'ALL';
$currRole   = $_GET['role'] ?? 'ALL';
$searchQuery = $_GET['q'] ?? '';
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
                        <span class="px-2.5 py-0.5 rounded-full bg-sky-100 text-sky-800 text-xs font-bold">Tata Usaha Terpadu</span>
                        <span class="text-xs text-slate-400">&bull;</span>
                        <span class="text-xs text-slate-500 font-medium">Pengelolaan Akun & Status</span>
                    </div>
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">Master Akun Pengguna Sekolah</h2>
                    <p class="text-xs text-slate-500">Pendaftaran akun baru (Siswa & Ortu terhubung), koreksi data, serta penonaktifan akun guru/siswa mutasi/pensiun</p>
                </div>

                <div class="flex items-center gap-3">
                    <button onclick="openModal('modal-import-users')" class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-bold shadow-xs flex items-center gap-2 transition-all">
                        <i data-lucide="file-spreadsheet" class="w-4 h-4 text-emerald-600"></i>
                        <span>Import Massal (Excel/CSV)</span>
                    </button>
                    <button onclick="openModal('modal-add-user')" class="px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold shadow-md shadow-sky-600/20 flex items-center gap-2 transition-all">
                        <i data-lucide="user-plus" class="w-4 h-4"></i>
                        <span>Tambah Akun Baru</span>
                    </button>
                </div>
            </div>

            <!-- Policy & Guide Card (Dark Liquid Glass) -->
            <div class="bg-sky-950/40 rounded-3xl p-5 border border-sky-500/30 text-xs text-sky-200 backdrop-blur-md flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-xl">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-sky-500/20 text-sky-300 border border-sky-400/30 flex items-center justify-center shrink-0 shadow-[0_0_15px_rgba(56,189,248,0.2)]">
                        <i data-lucide="shield-alert" class="w-5 h-5"></i>
                    </div>
                    <div class="space-y-1">
                        <p class="font-bold text-white text-sm">Kebijakan Penonaktifan Akun (Tanpa Hapus Data):</p>
                        <p class="text-[11px] text-slate-300 leading-relaxed">
                            Bila ada guru yang pensiun/pindah atau siswa yang mutasi keluar, <strong>jangan hapus akun</strong>. Cukup <strong>nonaktifkan akun</strong> beserta keterangannya agar guru/siswa tersebut tidak bisa lagi login, namun seluruh riwayat nilai, presensi, dan data arsip sekolah tetap tersimpan utuh selamanya.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Filter Tabs & Search Bar (Dark Liquid Glass) -->
            <div class="card-bento rounded-3xl p-6 space-y-4 text-white">
                
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <!-- Status Filter Tabs -->
                    <div class="inline-flex p-1.5 bg-white/[0.06] rounded-2xl border border-white/10 gap-1 text-xs font-bold backdrop-blur-md">
                        <a href="index.php?page=admin_users&status=ALL&role=<?= $currRole ?>&q=<?= urlencode($searchQuery) ?>" 
                           class="px-4 py-2 rounded-xl transition-all <?= $currStatus === 'ALL' ? 'bg-sky-500/20 text-sky-300 border border-sky-400/30 shadow-sm' : 'text-slate-300 hover:text-white' ?>">
                            Semua (<?= $totalUsers ?>)
                        </a>
                        <a href="index.php?page=admin_users&status=ACTIVE&role=<?= $currRole ?>&q=<?= urlencode($searchQuery) ?>" 
                           class="px-4 py-2 rounded-xl transition-all flex items-center gap-1.5 <?= $currStatus === 'ACTIVE' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 shadow-sm' : 'text-slate-300 hover:text-emerald-300' ?>">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span>Aktif (<?= $totalActive ?>)</span>
                        </a>
                        <a href="index.php?page=admin_users&status=INACTIVE&role=<?= $currRole ?>&q=<?= urlencode($searchQuery) ?>" 
                           class="px-4 py-2 rounded-xl transition-all flex items-center gap-1.5 <?= $currStatus === 'INACTIVE' ? 'bg-rose-500/20 text-rose-300 border border-rose-400/30 shadow-sm' : 'text-slate-300 hover:text-rose-300' ?>">
                            <span class="w-2 h-2 rounded-full bg-rose-400"></span>
                            <span>Nonaktif (<?= $totalInactive ?>)</span>
                        </a>
                    </div>

                    <!-- Search & Role Dropdown -->
                    <form method="GET" action="index.php" class="flex items-center gap-2">
                        <input type="hidden" name="page" value="admin_users">
                        <input type="hidden" name="status" value="<?= htmlspecialchars($currStatus) ?>">

                        <select name="role" onchange="this.form.submit()" class="px-3.5 py-2 bg-slate-900/90 border border-white/15 rounded-xl text-xs font-bold text-slate-200 focus:outline-none focus:border-sky-400 backdrop-blur-md">
                            <option value="ALL" <?= $currRole === 'ALL' ? 'selected' : '' ?>>Semua Peran</option>
                            <option value="STUDENT" <?= $currRole === 'STUDENT' ? 'selected' : '' ?>>Siswa</option>
                            <option value="TEACHER" <?= $currRole === 'TEACHER' ? 'selected' : '' ?>>Guru</option>
                            <option value="PARENT" <?= $currRole === 'PARENT' ? 'selected' : '' ?>>Orang Tua</option>
                            <option value="ADMIN" <?= $currRole === 'ADMIN' ? 'selected' : '' ?>>Admin TU</option>
                        </select>

                        <div class="relative">
                            <input type="text" name="q" value="<?= htmlspecialchars($searchQuery) ?>" placeholder="Cari nama, email, NIP, NISN..." class="pl-9 pr-3.5 py-2 bg-white/[0.08] border border-white/18 rounded-xl text-xs font-medium text-white placeholder-slate-400 focus:ring-2 focus:ring-sky-500/30 focus:border-sky-400 focus:bg-white/[0.12] focus:outline-none w-48 sm:w-64 backdrop-blur-md">
                            <i data-lucide="search" class="w-4 h-4 text-sky-400 absolute left-3 top-2.5"></i>
                        </div>

                        <?php if (!empty($searchQuery) || $currRole !== 'ALL' || $currStatus !== 'ALL'): ?>
                            <a href="index.php?page=admin_users" title="Reset Filter" class="p-2 bg-white/10 hover:bg-white/20 text-slate-300 hover:text-white rounded-xl border border-white/15 transition-all">
                                <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                            </a>
                        <?php endif; ?>
                    </form>
                </div>

                <!-- Table Container -->
                <div class="overflow-x-auto pt-2">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-white/10 text-slate-400 font-bold uppercase tracking-wider">
                                <th class="pb-3 w-10">No</th>
                                <th class="pb-3">Nama Pengguna & Email</th>
                                <th class="pb-3">Peran (Role)</th>
                                <th class="pb-3">Identitas / Informasi Terkait</th>
                                <th class="pb-3">No. Telepon / WA</th>
                                <th class="pb-3 text-center">Status Akun</th>
                                <th class="pb-3 text-right">Aksi Manajemen</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                            <?php if (empty($users)): ?>
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-slate-400">
                                        Tidak ditemukan data pengguna yang cocok dengan kriteria filter.
                                    </td>
                                </tr>
                            <?php endif; ?>

                            <?php $no = 1; foreach ($users as $u): 
                                $badgeClass = [
                                    'STUDENT' => 'bg-sky-500/20 text-sky-300 border-sky-400/30',
                                    'TEACHER' => 'bg-emerald-500/20 text-emerald-300 border-emerald-400/30',
                                    'ADMIN'   => 'bg-amber-500/20 text-takalarGold-300 border-amber-400/30',
                                    'PARENT'  => 'bg-purple-500/20 text-purple-300 border-purple-400/30',
                                ][$u['role']] ?? 'bg-white/10 text-slate-300 border-white/15';
                            ?>
                                <tr class="hover:bg-white/[0.04] transition-colors <?= $u['is_active'] ? '' : 'bg-white/[0.02] opacity-60' ?>">
                                    <td class="py-3.5 font-semibold text-slate-400"><?= $no++ ?></td>
                                    <td class="py-3.5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-brand-900 via-indigo-900 to-sky-700 text-takalarGold-400 border border-white/20 font-black flex items-center justify-center text-xs shrink-0 shadow-crisp">
                                                <?= strtoupper(substr($u['name'], 0, 1)) ?>
                                            </div>
                                            <div>
                                                <p class="font-bold text-white"><?= htmlspecialchars($u['name']) ?></p>
                                                <p class="font-mono text-[11px] text-slate-400"><?= htmlspecialchars($u['email']) ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-black border <?= $badgeClass ?>">
                                            <?= $u['role'] ?>
                                        </span>
                                    </td>
                                    <td class="py-3.5">
                                        <?php if ($u['role'] === 'STUDENT'): ?>
                                            <div>
                                                <span class="font-bold text-white">NISN: <?= htmlspecialchars($u['nisn'] ?: '-') ?></span>
                                                <span class="text-slate-400 block text-[11px] font-mono"><?= htmlspecialchars($u['student_class'] ?: 'Belum Masuk Kelas') ?></span>
                                                <?php if (!empty($u['parent_user_name'])): ?>
                                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-purple-300 bg-purple-500/20 px-2 py-0.5 rounded-md mt-1 border border-purple-400/30" title="Akun Orang Tua Terhubung">
                                                        <i data-lucide="users" class="w-3 h-3 text-purple-300"></i>
                                                        <span>Wali: <?= htmlspecialchars($u['parent_user_name']) ?></span>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        <?php elseif ($u['role'] === 'TEACHER'): ?>
                                            <div>
                                                <span class="font-bold text-white">NIP: <?= htmlspecialchars($u['nip'] ?: '-') ?></span>
                                                <span class="text-takalarGold-400 block text-[11px] font-mono"><?= htmlspecialchars($u['specialty'] ?: 'Mata Pelajaran Umum') ?></span>
                                            </div>
                                        <?php elseif ($u['role'] === 'PARENT'): ?>
                                            <div>
                                                <span class="font-bold text-white"><?= htmlspecialchars($u['occupation'] ?: 'Wiraswasta / Pekerjaan') ?></span>
                                                <span class="text-slate-400 block text-[11px]">Akun Orang Tua / Wali Murid</span>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-slate-400 font-medium">Staf Tata Usaha Sekolah</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3.5 text-emerald-400 font-mono text-[11px]">
                                        <?= htmlspecialchars($u['phone_number'] ?: '-') ?>
                                    </td>
                                    <td class="py-3.5 text-center">
                                        <?php if ($u['is_active']): ?>
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                                <span>AKTIF</span>
                                            </span>
                                        <?php else: ?>
                                            <div class="inline-flex flex-col items-center">
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-rose-500/20 text-rose-300 border border-rose-400/30">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span>
                                                    <span>NONAKTIF</span>
                                                </span>
                                                <?php if (!empty($u['status_notes'])): ?>
                                                    <span class="text-[10px] text-slate-400 italic max-w-[140px] truncate block mt-0.5" title="<?= htmlspecialchars($u['status_notes']) ?>">
                                                        <?= htmlspecialchars($u['status_notes']) ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3.5 text-right">
                                        <div class="inline-flex items-center gap-1.5">
                                            <!-- Tombol Edit Data Akun -->
                                            <button onclick="openEditUserModal(<?= htmlspecialchars(json_encode($u)) ?>)" class="p-2 rounded-xl bg-white/10 hover:bg-sky-500/20 hover:text-sky-300 text-slate-300 border border-white/10 transition-colors" title="Edit Data Pengguna">
                                                <i data-lucide="edit-3" class="w-3.5 h-3.5 text-sky-400"></i>
                                            </button>

                                            <!-- Tombol Toggle Nonaktif / Aktifkan -->
                                            <?php if ($u['is_active']): ?>
                                                <button onclick="openToggleStatusModal(<?= htmlspecialchars(json_encode($u)) ?>, 0)" class="p-2 rounded-xl bg-white/10 hover:bg-rose-500/20 hover:text-rose-300 text-slate-300 border border-white/10 transition-colors" title="Nonaktifkan Akun (Guru/Siswa Keluar)">
                                                    <i data-lucide="user-x" class="w-3.5 h-3.5 text-rose-400"></i>
                                                </button>
                                            <?php else: ?>
                                                <button onclick="openToggleStatusModal(<?= htmlspecialchars(json_encode($u)) ?>, 1)" class="p-2 rounded-xl bg-emerald-500/20 hover:bg-emerald-500/30 text-emerald-300 border border-emerald-400/30 transition-colors" title="Aktifkan Kembali Akun">
                                                    <i data-lucide="user-check" class="w-3.5 h-3.5 text-emerald-400"></i>
                                                </button>
                                            <?php endif; ?>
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

<!-- ======================================================== -->
<!-- MODAL 1: TAMBAH AKUN BARU (TERMASUK AKUN ORANG TUA SERENTAK) -->
<!-- ======================================================== -->
<div id="modal-add-user" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-xl w-full p-6 space-y-4 max-h-[90vh] overflow-y-auto custom-scrollbar">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-900">Pendaftaran Akun Terpusat</h3>
                <p class="text-xs text-slate-500">Pendaftaran akun resmi dikelola oleh staf Tata Usaha (TU)</p>
            </div>
            <button onclick="closeModal('modal-add-user')" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="index.php?action=create_user" method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Peran Akun Utama (Role):</label>
                <select name="role" id="user-role-select" onchange="toggleRoleFields()" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800">
                    <option value="STUDENT">Siswa (Peserta Didik) + Akun Orang Tua Otomatis</option>
                    <option value="TEACHER">Dewan Guru (Tenaga Pendidik)</option>
                    <option value="PARENT">Wali Murid (Akun Orang Tua Mandiri)</option>
                    <option value="ADMIN">Staf Administrasi / Tata Usaha</option>
                </select>
            </div>

            <!-- Bagian Data Pengguna Utama -->
            <div class="space-y-3 p-4 bg-slate-50 rounded-2xl border border-slate-200/70">
                <h4 id="label-user-section" class="text-xs font-black uppercase text-slate-500 tracking-wider">Data Pribadi Pengguna:</h4>
                
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" required placeholder="Contoh: Muhammad Bintang Pratama" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-sky-500 focus:outline-none">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Email Resmi (Login)</label>
                        <input type="email" name="email" required placeholder="bintang@sekolah.sch.id" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">No. WhatsApp</label>
                        <input type="text" name="phone_number" placeholder="081234567890" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs">
                    </div>
                </div>

                <!-- Bidang Khusus Siswa -->
                <div id="fields-student" class="grid grid-cols-2 gap-3 pt-1">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Induk (NISN)</label>
                        <input type="text" name="nisn" placeholder="20210099" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Rombel Kelas</label>
                        <select name="class_id" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs">
                            <?php foreach ($classes as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Bidang Khusus Guru -->
                <div id="fields-teacher" class="hidden grid-cols-2 gap-3 pt-1">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Induk Pegawai (NIP)</label>
                        <input type="text" name="nip" placeholder="198705142012011003" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Bidang Keahlian / Mapel</label>
                        <input type="text" name="specialty" placeholder="Pemrograman Web & Basis Data" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs">
                    </div>
                </div>

                <!-- Bidang Khusus Wali Murid Mandiri -->
                <div id="fields-parent" class="hidden space-y-2 pt-1">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Pekerjaan / Instansi Orang Tua</label>
                        <input type="text" name="occupation" placeholder="Wiraswasta / Pegawai Negeri Sipil" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi Akun Siswa/Pengguna</label>
                    <input type="text" name="password" value="password123" class="w-full px-3.5 py-2 bg-slate-100 border border-slate-200 rounded-xl text-xs font-mono text-slate-700">
                </div>
            </div>

            <!-- ======================================================== -->
            <!-- SECTION KHUSUS: PENDAFTARAN AKUN ORANG TUA/WALI SERENTAK -->
            <!-- ======================================================== -->
            <div id="section-parent-bundle" class="space-y-3 p-4 bg-purple-50/80 rounded-2xl border border-purple-200">
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-purple-600 text-white flex items-center justify-center text-xs font-bold">
                        <i data-lucide="users" class="w-3.5 h-3.5"></i>
                    </span>
                    <div>
                        <h4 class="text-xs font-black text-purple-950">👨‍👩‍👧 Pendaftaran Akun Orang Tua / Wali (Terhubung Otomatis)</h4>
                        <p class="text-[11px] text-purple-700">Satu kali pendaftaran otomatis membuat 2 akun (Siswa & Orang Tua) yang langsung tertaut.</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-1">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Orang Tua / Wali</label>
                        <input type="text" name="parent_name" id="input-parent-name" placeholder="Contoh: Ir. Bambang Wijaya" class="w-full px-3.5 py-2.5 bg-white border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Hubungan Keluarga</label>
                        <select name="parent_relationship" class="w-full px-3.5 py-2.5 bg-white border border-purple-200 rounded-xl text-xs font-medium">
                            <option value="Ayah Kandung">Ayah Kandung</option>
                            <option value="Ibu Kandung">Ibu Kandung</option>
                            <option value="Wali Murid">Wali Murid</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Email Login Orang Tua</label>
                        <input type="email" name="parent_email" id="input-parent-email" placeholder="bambang.parent@gmail.com" class="w-full px-3.5 py-2.5 bg-white border border-purple-200 rounded-xl text-xs focus:ring-2 focus:ring-purple-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">No. WhatsApp Orang Tua</label>
                        <input type="text" name="parent_phone" placeholder="081987654321" class="w-full px-3.5 py-2.5 bg-white border border-purple-200 rounded-xl text-xs">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Pekerjaan Orang Tua</label>
                        <input type="text" name="parent_occupation" placeholder="Wiraswasta / Konsultan" class="w-full px-3.5 py-2.5 bg-white border border-purple-200 rounded-xl text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi Akun Ortu</label>
                        <input type="text" name="parent_password" value="password123" class="w-full px-3.5 py-2 bg-purple-100/50 border border-purple-200 rounded-xl text-xs font-mono text-purple-950">
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeModal('modal-add-user')" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold shadow-md shadow-sky-600/20 flex items-center gap-1.5">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Daftarkan Akun Sekarang</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL 2: EDIT INFORMASI AKUN (KOREKSI NAMA/EMAIL/IDENTITAS) -->
<!-- ======================================================== -->
<div id="modal-edit-user" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-900">Koreksi & Edit Data Pengguna</h3>
                <p id="edit-modal-role-label" class="text-xs text-sky-600 font-bold mt-0.5"></p>
            </div>
            <button onclick="closeModal('modal-edit-user')" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="index.php?action=edit_user" method="POST" class="space-y-4">
            <input type="hidden" name="user_id" id="edit-user-id" value="">

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" id="edit-user-name" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-900 focus:bg-white focus:ring-2 focus:ring-sky-500">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Email Resmi</label>
                    <input type="email" name="email" id="edit-user-email" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono focus:bg-white focus:ring-2 focus:ring-sky-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">No. WhatsApp</label>
                    <input type="text" name="phone_number" id="edit-user-phone" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-sky-500">
                </div>
            </div>

            <!-- Khusus Siswa -->
            <div id="edit-section-student" class="hidden grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nomor NISN</label>
                    <input type="text" name="nisn" id="edit-student-nisn" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Rombel Kelas</label>
                    <select name="class_id" id="edit-student-class-id" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium">
                        <?php foreach ($classes as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Khusus Guru -->
            <div id="edit-section-teacher" class="hidden grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nomor NIP</label>
                    <input type="text" name="nip" id="edit-teacher-nip" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Bidang Keahlian</label>
                    <input type="text" name="specialty" id="edit-teacher-specialty" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium">
                </div>
            </div>

            <!-- Khusus Orang Tua -->
            <div id="edit-section-parent" class="hidden space-y-2">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Pekerjaan Orang Tua</label>
                    <input type="text" name="occupation" id="edit-parent-occupation" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                </div>
            </div>

            <!-- Reset Kata Sandi (Opsional) -->
            <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200/70">
                <label class="block text-xs font-bold text-slate-700 mb-1">Reset Kata Sandi (Opsional)</label>
                <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah password" class="w-full px-3.5 py-2 bg-white border border-slate-200 rounded-xl text-xs">
                <p class="text-[10px] text-slate-400 mt-1">Hanya isi bidang ini jika pengguna meminta reset password lupa kata sandi.</p>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeModal('modal-edit-user')" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold shadow-md shadow-sky-600/20">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL 3: TOGGLE STATUS (NONAKTIFKAN / AKTIFKAN KEMBALI) -->
<!-- ======================================================== -->
<div id="modal-toggle-status-user" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 id="toggle-modal-title" class="text-base font-bold text-slate-900">Ubah Status Akun</h3>
                <p id="toggle-modal-username" class="text-xs text-slate-500 font-bold mt-0.5"></p>
            </div>
            <button onclick="closeModal('modal-toggle-status-user')" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="index.php?action=toggle_user_status" method="POST" class="space-y-4">
            <input type="hidden" name="user_id" id="toggle-user-id" value="">
            <input type="hidden" name="is_active" id="toggle-is-active" value="0">

            <!-- Banner Penjelasan Nonaktif vs Hapus -->
            <div id="toggle-banner-deactivate" class="p-4 bg-amber-50 border border-amber-200 rounded-2xl text-xs text-amber-900 space-y-1.5">
                <div class="flex items-center gap-2 font-black text-amber-950">
                    <i data-lucide="alert-triangle" class="w-4 h-4 text-amber-600"></i>
                    <span>Akun Tidak Dihapus (Arsip Aman)</span>
                </div>
                <p class="text-[11px] text-amber-800 leading-relaxed">
                    Pengguna ini <strong>tidak akan dapat login lagi</strong> ke LMS. Namun seluruh data nilai ujian, buku rapor, dan presensi masa lalunya <strong>tetap aman tersimpan</strong> di database sekolah.
                </p>
            </div>

            <div id="toggle-banner-activate" class="hidden p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-xs text-emerald-900 space-y-1.5">
                <div class="flex items-center gap-2 font-black text-emerald-950">
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600"></i>
                    <span>Aktifkan Kembali Hak Akses</span>
                </div>
                <p class="text-[11px] text-emerald-800 leading-relaxed">
                    Pengguna akan diizinkan kembali untuk masuk ke sistem menggunakan kredensial email dan kata sandinya.
                </p>
            </div>

            <!-- Alasan Penonaktifan (Hanya muncul jika menonaktifkan) -->
            <div id="section-reason-deactivate" class="space-y-2">
                <label class="block text-xs font-bold text-slate-700">Pilih Alasan / Keterangan Penonaktifan:</label>
                <select id="quick-reason-select" onchange="applyQuickReason(this.value)" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800">
                    <option value="">-- Pilih Alasan Umum --</option>
                    <option value="Guru Mutasi / Pindah Tugas ke Sekolah Lain">Guru Mutasi / Pindah Tugas ke Sekolah Lain</option>
                    <option value="Pensiun Masa Bakti Guru">Pensiun Masa Bakti Guru</option>
                    <option value="Resign / Mengundurkan Diri">Resign / Mengundurkan Diri</option>
                    <option value="Siswa Mutasi Keluar ke Sekolah Lain">Siswa Mutasi Keluar ke Sekolah Lain</option>
                    <option value="Siswa Dikeluarkan (DO) / Pelanggaran Disiplin">Siswa Dikeluarkan (DO) / Pelanggaran Disiplin</option>
                    <option value="Cuti Akademik Panjang / Sakit">Cuti Akademik Panjang / Sakit</option>
                    <option value="Lainnya">Lainnya (Ketik Manual)...</option>
                </select>

                <textarea name="status_notes" id="input-status-notes" rows="2" placeholder="Tuliskan keterangan detail alasan akun dinonaktifkan..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-rose-500 focus:bg-white focus:outline-none"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeModal('modal-toggle-status-user')" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                <button type="submit" id="toggle-submit-btn" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-md shadow-rose-600/20">
                    Konfirmasi Nonaktifkan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function toggleRoleFields() {
    const role = document.getElementById('user-role-select').value;
    const fs = document.getElementById('fields-student');
    const ft = document.getElementById('fields-teacher');
    const fp = document.getElementById('fields-parent');
    const fBundle = document.getElementById('section-parent-bundle');

    // Reset all
    fs.classList.add('hidden'); fs.classList.remove('grid');
    ft.classList.add('hidden'); ft.classList.remove('grid');
    fp.classList.add('hidden');
    fBundle.classList.add('hidden');

    if (role === 'STUDENT') {
        fs.classList.remove('hidden');
        fs.classList.add('grid');
        fBundle.classList.remove('hidden'); // Tampilkan formulir akun ortu sekaligus!
    } else if (role === 'TEACHER') {
        ft.classList.remove('hidden');
        ft.classList.add('grid');
    } else if (role === 'PARENT') {
        fp.classList.remove('hidden');
    }
}

function openEditUserModal(user) {
    document.getElementById('edit-user-id').value = user.id;
    document.getElementById('edit-user-name').value = user.name;
    document.getElementById('edit-user-email').value = user.email;
    document.getElementById('edit-user-phone').value = user.phone_number || '';
    document.getElementById('edit-modal-role-label').innerText = 'Peran: ' + user.role + ' (ID: #' + user.id + ')';

    const secSt = document.getElementById('edit-section-student');
    const secTe = document.getElementById('edit-section-teacher');
    const secPa = document.getElementById('edit-section-parent');

    secSt.classList.add('hidden'); secSt.classList.remove('grid');
    secTe.classList.add('hidden'); secTe.classList.remove('grid');
    secPa.classList.add('hidden');

    if (user.role === 'STUDENT') {
        secSt.classList.remove('hidden');
        secSt.classList.add('grid');
        document.getElementById('edit-student-nisn').value = user.nisn || '';
        if (user.class_id) document.getElementById('edit-student-class-id').value = user.class_id;
    } else if (user.role === 'TEACHER') {
        secTe.classList.remove('hidden');
        secTe.classList.add('grid');
        document.getElementById('edit-teacher-nip').value = user.nip || '';
        document.getElementById('edit-teacher-specialty').value = user.specialty || '';
    } else if (user.role === 'PARENT') {
        secPa.classList.remove('hidden');
        document.getElementById('edit-parent-occupation').value = user.occupation || '';
    }

    openModal('modal-edit-user');
}

function openToggleStatusModal(user, targetStatus) {
    document.getElementById('toggle-user-id').value = user.id;
    document.getElementById('toggle-is-active').value = targetStatus;
    document.getElementById('toggle-modal-username').innerText = user.name + ' (' + user.role + ' - ' + user.email + ')';

    const banDeact = document.getElementById('toggle-banner-deactivate');
    const banAct = document.getElementById('toggle-banner-activate');
    const secReason = document.getElementById('section-reason-deactivate');
    const btn = document.getElementById('toggle-submit-btn');
    const title = document.getElementById('toggle-modal-title');

    if (targetStatus === 0) {
        // Mau menonaktifkan
        title.innerText = 'Konfirmasi Penonaktifan Akun';
        banDeact.classList.remove('hidden');
        banAct.classList.add('hidden');
        secReason.classList.remove('hidden');
        btn.innerText = 'Ya, Nonaktifkan Akun Ini';
        btn.className = 'px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-md shadow-rose-600/20';
        document.getElementById('input-status-notes').value = '';
    } else {
        // Mau mengaktifkan kembali
        title.innerText = 'Konfirmasi Pengaktifan Kembali Akun';
        banDeact.classList.add('hidden');
        banAct.classList.remove('hidden');
        secReason.classList.add('hidden');
        btn.innerText = 'Ya, Aktifkan Kembali Akun Ini';
        btn.className = 'px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/20';
    }

    openModal('modal-toggle-status-user');
}

function applyQuickReason(val) {
    if (val && val !== 'Lainnya') {
        document.getElementById('input-status-notes').value = val;
    }
}

function switchImportTab(type) {
    const tabSt = document.getElementById('tab-import-students');
    const tabTe = document.getElementById('tab-import-teachers');
    const btnSt = document.getElementById('btn-import-tab-students');
    const btnTe = document.getElementById('btn-import-tab-teachers');

    if (type === 'students') {
        tabSt.classList.remove('hidden');
        tabTe.classList.add('hidden');
        btnSt.className = 'flex-1 py-2 rounded-xl text-xs font-bold transition-all bg-white text-sky-800 shadow-sm border border-slate-200/80 flex items-center justify-center gap-2';
        btnTe.className = 'flex-1 py-2 rounded-xl text-xs font-semibold transition-all text-slate-600 hover:text-slate-900 flex items-center justify-center gap-2';
    } else {
        tabSt.classList.add('hidden');
        tabTe.classList.remove('hidden');
        btnTe.className = 'flex-1 py-2 rounded-xl text-xs font-bold transition-all bg-white text-sky-800 shadow-sm border border-slate-200/80 flex items-center justify-center gap-2';
        btnSt.className = 'flex-1 py-2 rounded-xl text-xs font-semibold transition-all text-slate-600 hover:text-slate-900 flex items-center justify-center gap-2';
    }
}
</script>

<!-- ======================================================== -->
<!-- MODAL: IMPORT MASSAL DARI EXCEL / CSV (SISWA & GURU) -->
<!-- ======================================================== -->
<div id="modal-import-users" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-xl w-full p-6 space-y-5">
        
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <i data-lucide="file-spreadsheet" class="w-5 h-5 text-emerald-600"></i>
                    <span>Import Massal Akun dari Excel / CSV</span>
                </h3>
                <p class="text-xs text-slate-500">Unggah berkas data untuk mendaftarkan ratusan siswa baru atau dewan guru seketika</p>
            </div>
            <button onclick="closeModal('modal-import-users')" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- Tab Selector: Siswa vs Guru -->
        <div class="flex p-1.5 bg-slate-100 rounded-2xl border border-slate-200 gap-1">
            <button type="button" id="btn-import-tab-students" onclick="switchImportTab('students')" class="flex-1 py-2 rounded-xl text-xs font-bold transition-all bg-white text-sky-800 shadow-sm border border-slate-200/80 flex items-center justify-center gap-2">
                <i data-lucide="graduation-cap" class="w-4 h-4"></i>
                <span>Import Siswa & Wali Murid (PPDB)</span>
            </button>
            <button type="button" id="btn-import-tab-teachers" onclick="switchImportTab('teachers')" class="flex-1 py-2 rounded-xl text-xs font-semibold transition-all text-slate-600 hover:text-slate-900 flex items-center justify-center gap-2">
                <i data-lucide="briefcase" class="w-4 h-4"></i>
                <span>Import Dewan Guru</span>
            </button>
        </div>

        <!-- TAB 1: FORM IMPORT SISWA & WALI MURID -->
        <div id="tab-import-students" class="space-y-4">
            <div class="p-4 rounded-2xl bg-sky-50/70 border border-sky-200/80 space-y-2 text-xs">
                <div class="flex items-center justify-between">
                    <span class="font-bold text-sky-950 flex items-center gap-1.5">
                        <i data-lucide="info" class="w-4 h-4 text-sky-600"></i>
                        <span>Format & Template Kolom Siswa:</span>
                    </span>
                    <a href="index.php?action=download_student_template" class="px-3 py-1 bg-white hover:bg-sky-100 text-sky-700 font-bold rounded-lg border border-sky-300 flex items-center gap-1.5 text-[11px] shadow-2xs transition-all">
                        <i data-lucide="download" class="w-3.5 h-3.5"></i>
                        <span>Unduh Template CSV Siswa</span>
                    </a>
                </div>
                <p class="text-[11px] text-sky-800 leading-relaxed">
                    Sistem otomatis mendaftarkan <strong>Akun Siswa</strong> sekaligus <strong>Akun Wali Murid</strong> yang saling terhubung. Kolom wajib: <em>Nama Siswa, Email Siswa, NISN, Nama Kelas, Nama Orang Tua, Email Orang Tua</em>. Password default: <code>password123</code>.
                </p>
            </div>

            <form action="index.php?action=import_students" method="POST" enctype="multipart/form-data" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Berkas CSV / Excel Template Siswa:</label>
                    <input type="file" name="csv_file" accept=".csv, .txt" required class="w-full text-xs text-slate-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100 cursor-pointer border border-slate-200 rounded-xl p-1 bg-slate-50">
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" onclick="closeModal('modal-import-users')" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold shadow-md shadow-sky-600/20 flex items-center gap-2">
                        <i data-lucide="upload" class="w-4 h-4"></i>
                        <span>Mulai Import Siswa Massal</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- TAB 2: FORM IMPORT DEWAN GURU -->
        <div id="tab-import-teachers" class="hidden space-y-4">
            <div class="p-4 rounded-2xl bg-indigo-50/70 border border-indigo-200/80 space-y-2 text-xs">
                <div class="flex items-center justify-between">
                    <span class="font-bold text-indigo-950 flex items-center gap-1.5">
                        <i data-lucide="info" class="w-4 h-4 text-indigo-600"></i>
                        <span>Format & Template Kolom Guru:</span>
                    </span>
                    <a href="index.php?action=download_teacher_template" class="px-3 py-1 bg-white hover:bg-indigo-100 text-indigo-700 font-bold rounded-lg border border-indigo-300 flex items-center gap-1.5 text-[11px] shadow-2xs transition-all">
                        <i data-lucide="download" class="w-3.5 h-3.5"></i>
                        <span>Unduh Template CSV Guru</span>
                    </a>
                </div>
                <p class="text-[11px] text-indigo-800 leading-relaxed">
                    Kolom wajib: <em>Nama Guru, Email, NIP, Spesialisasi Mapel, No HP</em>. Password default: <code>password123</code>.
                </p>
            </div>

            <form action="index.php?action=import_teachers" method="POST" enctype="multipart/form-data" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Berkas CSV / Excel Template Guru:</label>
                    <input type="file" name="csv_file" accept=".csv, .txt" required class="w-full text-xs text-slate-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer border border-slate-200 rounded-xl p-1 bg-slate-50">
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" onclick="closeModal('modal-import-users')" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-md shadow-indigo-600/20 flex items-center gap-2">
                        <i data-lucide="upload" class="w-4 h-4"></i>
                        <span>Mulai Import Guru Massal</span>
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
