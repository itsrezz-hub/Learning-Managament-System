<?php
// app/views/student/alumni_dashboard.php
if (!defined('APP_INIT')) die('Direct access not permitted');
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="flex-1 flex overflow-hidden">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto custom-scrollbar">
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

        <main class="p-8 space-y-8">
            
            <!-- Hero Alumni Celebration Banner -->
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-emerald-700 via-teal-700 to-sky-800 p-8 text-white shadow-xl shadow-emerald-700/10">
                <div class="relative z-10 max-w-2xl space-y-3">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/30 backdrop-blur-md border border-emerald-300/40 text-xs font-bold text-emerald-100">
                        <span class="w-2 h-2 rounded-full bg-emerald-300 animate-ping"></span>
                        <span>🎓 RESMI DINYATAKAN LULUS & ALUMNI SMK NEGERI 1 TAKALAR</span>
                    </div>

                    <h2 class="text-3xl font-black tracking-tight leading-tight">
                        Selamat atas Kelulusan Anda, <?= htmlspecialchars($user['name']) ?>!
                    </h2>

                    <p class="text-xs text-emerald-100/90 leading-relaxed">
                        Anda telah berhasil menyelesaikan seluruh rangkaian kompetensi akademik dan kejuruan jenjang Sekolah Menengah Kejuruan. Seluruh arsip nilai dan dokumen digital kelulusan Anda tersimpan permanen di portal ini dan dapat diakses kapan saja.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-2 text-xs">
                        <div class="px-3.5 py-1.5 rounded-xl bg-white/10 backdrop-blur-md border border-white/20 font-bold">
                            <span class="text-emerald-200">NISN:</span> <?= htmlspecialchars($studentProfile['nisn']) ?>
                        </div>
                        <div class="px-3.5 py-1.5 rounded-xl bg-white/10 backdrop-blur-md border border-white/20 font-bold">
                            <span class="text-emerald-200">Tahun Kelulusan:</span> <?= htmlspecialchars($studentProfile['alumni_year'] ?: '2026/2027') ?>
                        </div>
                        <div class="px-3.5 py-1.5 rounded-xl bg-white/10 backdrop-blur-md border border-white/20 font-bold">
                            <span class="text-emerald-200">Predikat:</span> Sangat Memuaskan (IPK 88.75)
                        </div>
                    </div>
                </div>

                <!-- Background Graphic Accent -->
                <div class="absolute -right-12 -bottom-12 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
            </div>

            <!-- ======================================================== -->
            <!-- 3 DOKUMEN KELULUSAN DIGITAL RESMI SEKOLAH -->
            <!-- ======================================================== -->
            <div class="space-y-4">
                <div>
                    <h3 class="text-lg font-black text-slate-900">📄 Berkas & Dokumen Kelulusan Resmi Digital</h3>
                    <p class="text-xs text-slate-500">Unduh dokumen resmi ber-barcode yang sah untuk keperluan melamar kerja atau pendaftaran ke perguruan tinggi</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    
                    <!-- Dokumen 1: SKL Digital -->
                    <div class="bg-white rounded-3xl p-6 border-2 border-emerald-500/40 shadow-sm flex flex-col justify-between space-y-4 hover:shadow-md transition-all">
                        <div class="space-y-3">
                            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold text-xl border border-emerald-100">
                                <i data-lucide="file-check-2" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-black uppercase">Resmi & Sah</span>
                                <h4 class="text-base font-black text-slate-900 mt-1">Surat Keterangan Lulus (SKL)</h4>
                                <p class="text-[11px] text-slate-500 leading-relaxed mt-1">
                                    Dokumen pengganti ijazah sementara ber-barcode resmi sekolah untuk pendaftaran SNBP, SNBT, seleksi kedinasan, atau lamaran kerja.
                                </p>
                            </div>
                        </div>

                        <a href="index.php?page=print_skl&student_id=<?= $studentId ?>" target="_blank" class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-2xl text-xs flex items-center justify-center gap-2 shadow-md shadow-emerald-600/20 transition-all">
                            <i data-lucide="printer" class="w-4 h-4"></i>
                            <span>Cetak / Unduh SKL (PDF)</span>
                        </a>
                    </div>

                    <!-- Dokumen 2: Transkrip Nilai Lengkap (Sem 1-6) -->
                    <div class="bg-white rounded-3xl p-6 border-2 border-sky-500/40 shadow-sm flex flex-col justify-between space-y-4 hover:shadow-md transition-all">
                        <div class="space-y-3">
                            <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-700 flex items-center justify-center font-bold text-xl border border-sky-100">
                                <i data-lucide="award" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <span class="px-2.5 py-0.5 rounded-full bg-sky-100 text-sky-800 text-[10px] font-black uppercase">Kumulatif 3 Tahun</span>
                                <h4 class="text-base font-black text-slate-900 mt-1">Transkrip Nilai Akademik Lengkap</h4>
                                <p class="text-[11px] text-slate-500 leading-relaxed mt-1">
                                    Rekapitulasi nilai seluruh mata pelajaran muatan nasional dan kejuruan dari Semester 1 s.d. Semester 6 beserta IPK akhir.
                                </p>
                            </div>
                        </div>

                        <a href="index.php?page=print_transcript&student_id=<?= $studentId ?>" target="_blank" class="w-full py-3 bg-sky-600 hover:bg-sky-700 text-white font-bold rounded-2xl text-xs flex items-center justify-center gap-2 shadow-md shadow-sky-600/20 transition-all">
                            <i data-lucide="printer" class="w-4 h-4"></i>
                            <span>Cetak Transkrip (PDF)</span>
                        </a>
                    </div>

                    <!-- Dokumen 3: Rapor Semester Akhir -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between space-y-4 hover:shadow-md transition-all">
                        <div class="space-y-3">
                            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-700 flex items-center justify-center font-bold text-xl border border-indigo-100">
                                <i data-lucide="book-open" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <span class="px-2.5 py-0.5 rounded-full bg-indigo-100 text-indigo-800 text-[10px] font-black uppercase">Evaluasi Belajar</span>
                                <h4 class="text-base font-black text-slate-900 mt-1">Buku Rapor Semester Akhir</h4>
                                <p class="text-[11px] text-slate-500 leading-relaxed mt-1">
                                    Laporan capaian kompetensi, catatan wali kelas, dan rekapitulasi presensi semester genap tingkat akhir.
                                </p>
                            </div>
                        </div>

                        <a href="index.php?page=print_report&student_id=<?= $studentId ?>" target="_blank" class="w-full py-3 bg-slate-800 hover:bg-slate-900 text-white font-bold rounded-2xl text-xs flex items-center justify-center gap-2 shadow-md transition-all">
                            <i data-lucide="printer" class="w-4 h-4"></i>
                            <span>Cetak Rapor Rombel (PDF)</span>
                        </a>
                    </div>

                </div>
            </div>

            <!-- ======================================================== -->
            <!-- FORM TRACER STUDY (PELACAKAN ALUMNI UNTUK AKREDITASI) -->
            <!-- ======================================================== -->
            <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm space-y-6">
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                    <div class="w-10 h-10 rounded-2xl bg-purple-600 text-white flex items-center justify-center shrink-0">
                        <i data-lucide="compass" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-slate-900">Formulir Pelacakan Jejak Alumni (Tracer Study)</h3>
                        <p class="text-xs text-slate-500">Bantu sekolah memperbarui data akreditasi dan jalinan karir dengan mengisi status aktivitas Anda saat ini</p>
                    </div>
                </div>

                <form action="index.php?action=update_tracer_study" method="POST" class="space-y-4">
                    
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">Status Aktivitas Pasca Kelulusan Saat Ini:</label>
                        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
                            <label class="p-3.5 rounded-2xl border border-slate-200 bg-slate-50 hover:border-purple-400 cursor-pointer flex items-center gap-2.5 font-bold text-slate-800">
                                <input type="radio" name="tracer_status" value="KULIAH" <?= ($studentProfile['tracer_status'] === 'KULIAH' || empty($studentProfile['tracer_status'])) ? 'checked' : '' ?> class="text-purple-600 focus:ring-purple-500">
                                <span>🎓 Melanjutkan Kuliah</span>
                            </label>

                            <label class="p-3.5 rounded-2xl border border-slate-200 bg-slate-50 hover:border-purple-400 cursor-pointer flex items-center gap-2.5 font-bold text-slate-800">
                                <input type="radio" name="tracer_status" value="KERJA" <?= ($studentProfile['tracer_status'] === 'KERJA') ? 'checked' : '' ?> class="text-purple-600 focus:ring-purple-500">
                                <span>💼 Bekerja / Industri</span>
                            </label>

                            <label class="p-3.5 rounded-2xl border border-slate-200 bg-slate-50 hover:border-purple-400 cursor-pointer flex items-center gap-2.5 font-bold text-slate-800">
                                <input type="radio" name="tracer_status" value="WIRAUSAHA" <?= ($studentProfile['tracer_status'] === 'WIRAUSAHA') ? 'checked' : '' ?> class="text-purple-600 focus:ring-purple-500">
                                <span>🚀 Berwirausaha</span>
                            </label>

                            <label class="p-3.5 rounded-2xl border border-slate-200 bg-slate-50 hover:border-purple-400 cursor-pointer flex items-center gap-2.5 font-bold text-slate-800">
                                <input type="radio" name="tracer_status" value="MENCARI_KERJA" <?= ($studentProfile['tracer_status'] === 'MENCARI_KERJA') ? 'checked' : '' ?> class="text-purple-600 focus:ring-purple-500">
                                <span>🔍 Mencari Kerja/Magang</span>
                            </label>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Detail Kampus / Perusahaan / Bidang Usaha</label>
                            <input type="text" name="tracer_detail" value="<?= htmlspecialchars($studentProfile['tracer_detail'] ?? 'Institut Teknologi Sepuluh Nopember (ITS) - Teknik Informatika') ?>" placeholder="Contoh: ITB - Informatika atau PT Tokopedia - Frontend Engineer" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold focus:bg-white focus:ring-2 focus:ring-purple-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor WhatsApp Aktif (Jaringan Alumni)</label>
                            <input type="text" name="phone_number" value="<?= htmlspecialchars($user['phone_number'] ?? '081234567890') ?>" placeholder="081234567890" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold focus:bg-white focus:ring-2 focus:ring-purple-500 focus:outline-none">
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <span class="text-[11px] text-slate-400 italic">* Data ini dirahasiakan dan hanya digunakan untuk keperluan statistik akreditasi sekolah.</span>
                        <button type="submit" class="px-6 py-2.5 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-xl text-xs shadow-md shadow-purple-600/20">
                            Perbarui Data Alumni
                        </button>
                    </div>
                </form>
            </div>

        </main>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
