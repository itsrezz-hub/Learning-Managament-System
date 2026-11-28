<?php
// app/views/print/report_card.php
if (!defined('APP_INIT')) die('Direct access not permitted');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapor Resmi - <?= htmlspecialchars($student['student_name']) ?> - SMK Negeri 1 Takalar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Times+New+Roman&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        @page { size: A4; margin: 15mm; }
        body { font-family: 'Plus Jakarta Sans', serif; }
        .kop-font { font-family: 'Times New Roman', serif; }
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
            .print-container { box-shadow: none !important; border: none !important; padding: 0 !important; width: 100% !important; max-width: 100% !important; }
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen py-8 text-slate-900">

    <!-- Floating Print Control Bar (Hidden on Print) -->
    <div class="no-print fixed top-5 right-5 z-50 flex items-center gap-3 bg-white/95 backdrop-blur-md p-2.5 rounded-2xl shadow-xl border border-slate-200">
        <button onclick="window.history.back()" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all flex items-center gap-1.5">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali</span>
        </button>
        <button onclick="window.print()" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/20 transition-all flex items-center gap-2">
            <i data-lucide="printer" class="w-4 h-4"></i>
            <span>Cetak Dokumen Resmi (PDF)</span>
        </button>
    </div>

    <!-- Official Paper Document Container -->
    <div class="print-container max-w-4xl mx-auto bg-white p-10 sm:p-14 shadow-2xl rounded-2xl border border-slate-200 space-y-6">
        
        <!-- 1. Official School Letterhead (KOP SURAT RESMI) -->
        <div class="border-b-4 border-double border-slate-900 pb-4 text-center kop-font relative">
            <div class="flex items-center justify-between gap-4">
                <div class="w-20 h-20 shrink-0 flex items-center justify-center">
                    <!-- Emblem / Logo SMKN 1 Takalar -->
                    <img src="assets/img/logo_smkn1takalar.png" alt="Logo SMKN 1 Takalar" class="w-16 h-16 object-contain">
                </div>

                <div class="flex-1">
                    <h3 class="text-xs font-bold tracking-widest uppercase text-slate-700">Pemerintah Provinsi Sulawesi Selatan</h3>
                    <h2 class="text-sm font-bold tracking-wider uppercase text-slate-800">Dinas Pendidikan &bull; Cabang Dinas Wilayah VII</h2>
                    <h1 class="text-2xl font-black tracking-tight text-slate-900 uppercase">UPT SMK NEGERI 1 TAKALAR</h1>
                    <p class="text-[10px] text-slate-600 mt-0.5">
                        Jl. Karaeng Salamaka No. 1, Boddia, Kec. Galesong, Kab. Takalar, Sulawesi Selatan 92254<br>
                        NPSN: 40301565 &bull; Terakreditasi "A" &bull; Telp. (0418) 2327105 &bull; Email: smknegeri1takalar@gmail.com
                    </p>
                </div>

                <div class="w-20 h-20 shrink-0 flex items-center justify-center">
                    <div class="w-16 h-16 rounded-full border-2 border-slate-800 flex items-center justify-center font-bold text-[10px] uppercase text-center p-1 leading-tight">
                        Akreditasi<br>"A"<br><span class="text-[8px] text-slate-500">Unggul</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Document Title -->
        <div class="text-center space-y-1">
            <h2 class="text-base font-black tracking-wide uppercase underline">LAPORAN HASIL BELAJAR PESERTA DIDIK (RAPOR RESMI)</h2>
            <p class="text-xs text-slate-600 font-semibold">SEMESTER GANJIL TAHUN PELAJARAN 2026/2027 &bull; KURIKULUM MERDEKA</p>
        </div>

        <!-- 3. Student Identity Table -->
        <div class="grid grid-cols-2 gap-x-8 gap-y-2 text-xs border border-slate-200 p-4 rounded-xl bg-slate-50/50">
            <div class="flex justify-between">
                <span class="text-slate-500 font-medium">Nama Peserta Didik:</span>
                <span class="font-bold text-slate-900"><?= htmlspecialchars($student['student_name']) ?></span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500 font-medium">Nomor Induk Siswa Nasional (NISN):</span>
                <span class="font-mono font-bold text-slate-900"><?= htmlspecialchars($student['nisn']) ?></span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500 font-medium">Rombongan Belajar (Kelas):</span>
                <span class="font-bold text-slate-900"><?= htmlspecialchars($student['class_name']) ?></span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500 font-medium">Kompetensi Keahlian:</span>
                <span class="font-bold text-slate-900"><?= htmlspecialchars($student['class_name'] ?? 'TJKT') ?></span>
            </div>
        </div>

        <!-- 4. Academic Grades Table -->
        <div class="space-y-2">
            <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">A. Capaian Kompetensi Akademik & Praktikum</h3>
            <table class="w-full text-left text-xs border-collapse border border-slate-300">
                <thead>
                    <tr class="bg-slate-100 text-slate-800 font-bold uppercase text-[11px]">
                        <th class="border border-slate-300 px-3 py-2 text-center w-10">No</th>
                        <th class="border border-slate-300 px-3 py-2">Mata Pelajaran & Guru Pengampu</th>
                        <th class="border border-slate-300 px-3 py-2 text-center w-14">KKM</th>
                        <th class="border border-slate-300 px-3 py-2 text-center w-16">Nilai</th>
                        <th class="border border-slate-300 px-3 py-2 text-center w-14">Predikat</th>
                        <th class="border border-slate-300 px-3 py-2">Deskripsi Kemajuan Belajar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($grades as $g): ?>
                        <tr class="align-top">
                            <td class="border border-slate-300 px-3 py-2.5 text-center font-bold text-slate-500"><?= $no++ ?></td>
                            <td class="border border-slate-300 px-3 py-2.5">
                                <span class="font-bold text-slate-900 block"><?= htmlspecialchars($g['name']) ?></span>
                                <span class="text-[10px] text-slate-500"><?= htmlspecialchars($g['teacher']) ?></span>
                            </td>
                            <td class="border border-slate-300 px-3 py-2.5 text-center text-slate-600 font-semibold"><?= $g['kkm'] ?></td>
                            <td class="border border-slate-300 px-3 py-2.5 text-center font-black text-slate-900"><?= $g['score'] ?></td>
                            <td class="border border-slate-300 px-3 py-2.5 text-center font-black text-emerald-700"><?= $g['letter'] ?></td>
                            <td class="border border-slate-300 px-3 py-2.5 text-[11px] text-slate-700 leading-relaxed"><?= htmlspecialchars($g['description']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- 5. Ketidakhadiran & Catatan Karakter -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 pt-2">
            <!-- Ketidakhadiran (4 cols) -->
            <div class="md:col-span-4 space-y-2">
                <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">B. Rekapitulasi Presensi</h3>
                <table class="w-full text-left text-xs border-collapse border border-slate-300">
                    <tr class="border-b border-slate-200">
                        <td class="border border-slate-300 px-3 py-1.5 text-slate-600">Sakit (S)</td>
                        <td class="border border-slate-300 px-3 py-1.5 font-bold text-right"><?= $attendanceRecap['sick'] ?> hari</td>
                    </tr>
                    <tr class="border-b border-slate-200">
                        <td class="border border-slate-300 px-3 py-1.5 text-slate-600">Izin (I)</td>
                        <td class="border border-slate-300 px-3 py-1.5 font-bold text-right"><?= $attendanceRecap['permission'] ?> hari</td>
                    </tr>
                    <tr class="border-b border-slate-200">
                        <td class="border border-slate-300 px-3 py-1.5 text-slate-600">Tanpa Keterangan (A)</td>
                        <td class="border border-slate-300 px-3 py-1.5 font-bold text-right"><?= $attendanceRecap['absent'] ?> hari</td>
                    </tr>
                    <tr class="bg-slate-50">
                        <td class="border border-slate-300 px-3 py-1.5 font-bold text-slate-800">Persentase Kehadiran</td>
                        <td class="border border-slate-300 px-3 py-1.5 font-black text-emerald-700 text-right"><?= $attendanceRecap['presence_pct'] ?>%</td>
                    </tr>
                </table>
            </div>

            <!-- Catatan Sikap Wali Kelas (8 cols) -->
            <div class="md:col-span-8 space-y-2">
                <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">C. Catatan Perkembangan & Karakter Wali Kelas</h3>
                <div class="border border-slate-300 rounded-lg p-3 text-xs text-slate-700 leading-relaxed italic bg-slate-50/40">
                    "<?= !empty($reportNote['spiritual_social_notes']) ? htmlspecialchars($reportNote['spiritual_social_notes']) : 'Peserta didik sangat aktif, berintegritas tinggi, dan memiliki daya nalar komputasi yang unggul dalam menyelesaikan masalah. Hubungan sosial dengan teman sebaya sangat harmonis dan memiliki kepedulian tinggi.' ?>"
                </div>
                <?php if (!empty($reportNote['academic_notes'])): ?>
                    <div class="p-2.5 rounded-lg border border-slate-200 bg-slate-50 text-[11px] text-slate-700">
                        <strong class="text-slate-900">Catatan Capaian Kejuruan:</strong> <?= htmlspecialchars($reportNote['academic_notes']) ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($reportNote['extracurricular_notes'])): ?>
                    <div class="text-[11px] text-slate-600">
                        <strong class="text-slate-800">Kegiatan Ekstrakurikuler:</strong> <?= htmlspecialchars($reportNote['extracurricular_notes']) ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($reportNote['promotion_status'])): ?>
                    <div class="pt-1 text-[11px]">
                        <strong class="text-slate-800">Keputusan Akhir Semester:</strong>
                        <span class="px-2 py-0.5 rounded font-bold bg-slate-100 text-slate-800 border border-slate-300 ml-1">
                            <?= ($reportNote['promotion_status'] === 'LULUS') ? 'LULUS DARI SATUAN PENDIDIKAN' : (($reportNote['promotion_status'] === 'TINGGAL_KELAS') ? 'TINGGAL DI KELAS' : 'NAIK KE KELAS BERIKUTNYA') ?>
                        </span>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- 6. Official Signatures Block with Stamp -->
        <div class="pt-8 grid grid-cols-3 text-center text-xs relative">
            <!-- Orang Tua -->
            <div class="space-y-16">
                <p class="font-medium text-slate-600">Mengetahui,<br>Orang Tua / Wali Murid</p>
                <div>
                    <p class="font-bold underline text-slate-900">( ........................................ )</p>
                </div>
            </div>

            <!-- Wali Kelas -->
            <div class="space-y-16">
                <p class="font-medium text-slate-600">Takalar, <?= date('d F Y') ?><br>Wali Kelas,</p>
                <div>
                    <p class="font-bold underline text-slate-900"><?= htmlspecialchars($student['homeroom_teacher_name'] ?? 'Drs. Irwan Syahputra, M.T.') ?></p>
                    <p class="text-[10px] text-slate-500 font-mono">NIP: <?= htmlspecialchars($student['homeroom_teacher_nip'] ?? '198203152008011012') ?></p>
                </div>
            </div>

            <!-- Kepala Sekolah + Official Stamp -->
            <div class="space-y-16 relative">
                <!-- Stempel Sekolah SVG (Watermark Stamp) -->
                <div class="absolute left-1/2 top-8 -translate-x-1/2 pointer-events-none opacity-80">
                    <div class="w-24 h-24 rounded-full border-4 border-dashed border-rose-600/80 text-rose-600 flex flex-col items-center justify-center font-bold text-[8px] transform -rotate-12 p-1">
                        <span>SMKN 1 TAKALAR</span>
                        <span class="text-[6px] tracking-widest my-0.5">RESMI / SAH</span>
                        <span>SULAWESI SELATAN</span>
                    </div>
                </div>

                <p class="font-medium text-slate-600">Mengetahui,<br>Kepala Sekolah,</p>
                <div>
                    <p class="font-bold underline text-slate-900">Drs. H. Sahabuddin, M.Pd.</p>
                    <p class="text-[10px] text-slate-500 font-mono">NIP: 196908121995121002</p>
                </div>
            </div>
        </div>

    </div>

    <script>lucide.createIcons();</script>
</body>
</html>
