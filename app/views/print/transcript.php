<?php
// app/views/print/transcript.php
if (!defined('APP_INIT')) die('Direct access not permitted');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transkrip Nilai Akademik Lengkap - <?= htmlspecialchars($student['student_name']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-slate-100 py-8 font-sans antialiased">

    <!-- Action Bar -->
    <div class="max-w-5xl mx-auto mb-6 flex items-center justify-between no-print px-4">
        <a href="index.php?page=student_dashboard" class="px-4 py-2 bg-white text-slate-700 font-bold rounded-xl border border-slate-200 text-xs shadow-sm hover:bg-slate-50 flex items-center gap-1.5">
            &larr; Kembali ke Dashboard
        </a>
        <button onclick="window.print()" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs shadow-md shadow-emerald-600/20 flex items-center gap-2">
            🖨️ Cetak / Simpan PDF Transkrip Lengkap
        </button>
    </div>

    <!-- Official Transcript Sheet (A4) -->
    <div class="max-w-5xl mx-auto bg-white p-12 shadow-xl border border-slate-200 rounded-none sm:rounded-2xl space-y-5 text-slate-900 leading-relaxed text-xs">
        
        <!-- Kop Surat Resmi -->
        <div class="border-b-4 border-double border-slate-900 pb-3 flex items-center gap-6">
            <div class="w-16 h-16 shrink-0 flex items-center justify-center">
                <img src="assets/img/logo_smkn1takalar.png" alt="Logo SMKN 1 Takalar" class="w-16 h-16 object-contain">
            </div>
            <div class="text-center flex-1 space-y-0.5">
                <p class="text-[11px] uppercase font-bold tracking-widest text-slate-600">Pemerintah Provinsi Sulawesi Selatan &bull; Dinas Pendidikan</p>
                <h1 class="text-lg font-black uppercase tracking-tight text-slate-900">UPT SMK NEGERI 1 TAKALAR</h1>
                <p class="text-[10px] text-slate-700 font-medium">Jl. Karaeng Salamaka No. 1, Boddia, Galesong, Kab. Takalar &bull; NPSN: 40301565 &bull; Terakreditasi "A"</p>
            </div>
        </div>

        <!-- Judul Dokumen -->
        <div class="text-center space-y-0.5 pt-1">
            <h2 class="text-sm font-black uppercase underline tracking-wider">TRANSKRIP NILAI PRESTASI AKADEMIK (SEMESTER 1 - 6)</h2>
            <p class="font-mono text-[11px] font-bold text-slate-600">Lampiran Ijazah / SKL Nomor: <?= htmlspecialchars($student['certificate_no'] ?: '421.5/TR-' . $student['nisn'] . '/2026') ?></p>
        </div>

        <!-- Biodata Siswa Ringkas -->
        <div class="grid grid-cols-2 gap-4 p-3 bg-slate-50 rounded-xl border border-slate-200 text-xs">
            <div class="space-y-1">
                <div class="flex gap-2"><span class="w-32 text-slate-500 font-bold">Nama Lengkap:</span><span class="font-bold text-slate-900 uppercase"><?= htmlspecialchars($student['student_name']) ?></span></div>
                <div class="flex gap-2"><span class="w-32 text-slate-500 font-bold">Nomor NISN:</span><span class="font-mono font-bold text-slate-900"><?= htmlspecialchars($student['nisn']) ?></span></div>
            </div>
            <div class="space-y-1">
                <div class="flex gap-2"><span class="w-32 text-slate-500 font-bold">Program Keahlian:</span><span class="font-bold text-slate-900">Rekayasa Perangkat Lunak (RPL)</span></div>
                <div class="flex gap-2"><span class="w-32 text-slate-500 font-bold">Tahun Kelulusan:</span><span class="font-bold text-slate-900"><?= htmlspecialchars($student['alumni_year'] ?: '2026/2027') ?></span></div>
            </div>
        </div>

        <!-- Tabel Transkrip Nilai Lengkap -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-[11px] border-collapse border border-slate-300">
                <thead>
                    <tr class="bg-slate-100 text-slate-700 font-bold text-center border-b border-slate-300">
                        <th class="p-2 border-r border-slate-300 w-8" rowspan="2">No</th>
                        <th class="p-2 border-r border-slate-300 text-left" rowspan="2">Mata Pelajaran Kurikulum</th>
                        <th class="p-1 border-b border-r border-slate-300" colspan="6">Nilai Rapor per Semester</th>
                        <th class="p-2 border-r border-slate-300 w-16" rowspan="2">Nilai US</th>
                        <th class="p-2 border-r border-slate-300 w-16" rowspan="2">Nilai Akhir</th>
                        <th class="p-2 w-14" rowspan="2">Predikat</th>
                    </tr>
                    <tr class="bg-slate-50 text-slate-600 font-bold text-center border-b border-slate-300 text-[10px]">
                        <th class="p-1 border-r border-slate-300 w-8">S1</th>
                        <th class="p-1 border-r border-slate-300 w-8">S2</th>
                        <th class="p-1 border-r border-slate-300 w-8">S3</th>
                        <th class="p-1 border-r border-slate-300 w-8">S4</th>
                        <th class="p-1 border-r border-slate-300 w-8">S5</th>
                        <th class="p-1 border-r border-slate-300 w-8">S6</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    <?php 
                    $no = 1; 
                    $currentCat = '';
                    foreach ($subjects as $sub): 
                        if ($sub['cat'] !== $currentCat):
                            $currentCat = $sub['cat'];
                    ?>
                        <tr class="bg-slate-50 font-black text-slate-800 text-[11px]">
                            <td colspan="11" class="px-2 py-1.5 border-t border-b border-slate-300 uppercase tracking-wide">
                                <?= htmlspecialchars($currentCat) ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                        <tr class="hover:bg-slate-50">
                            <td class="p-1.5 text-center font-bold border-r border-slate-200"><?= $no++ ?></td>
                            <td class="p-1.5 font-medium border-r border-slate-200 text-slate-900"><?= htmlspecialchars($sub['name']) ?></td>
                            <?php foreach ($sub['sem'] as $sVal): ?>
                                <td class="p-1.5 text-center border-r border-slate-200 text-slate-700 font-mono"><?= $sVal ?></td>
                            <?php endforeach; ?>
                            <td class="p-1.5 text-center border-r border-slate-200 font-bold font-mono text-slate-800"><?= $sub['us'] ?></td>
                            <td class="p-1.5 text-center border-r border-slate-200 font-black font-mono text-sky-800"><?= number_format($sub['na'], 1) ?></td>
                            <td class="p-1.5 text-center font-black text-emerald-700"><?= $sub['pred'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="bg-slate-100 font-black text-slate-900 border-t-2 border-slate-400">
                        <td colspan="9" class="p-2 text-right uppercase border-r border-slate-300">
                            Rata-Rata Kumulatif Nilai Akhir (IPK Kelulusan):
                        </td>
                        <td class="p-2 text-center text-sm font-black text-sky-800 border-r border-slate-300">
                            <?= $cumulativeGPA ?>
                        </td>
                        <td class="p-2 text-center text-emerald-800 font-black">
                            A
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Tanda Tangan & Pengesahan -->
        <div class="pt-6 flex items-end justify-between">
            <div class="space-y-1 text-center p-2 rounded-xl border border-slate-200 bg-slate-50 w-44">
                <span class="font-mono text-[9px] text-slate-400">VERIFIKASI AKADEMIK</span>
                <div class="w-16 h-16 bg-slate-900 text-white text-[8px] mx-auto flex items-center justify-center font-mono rounded-lg">
                    [ QR VERIFIED ]
                </div>
                <span class="font-mono text-[8px] text-slate-500">RESMI TERSERTIFIKASI</span>
            </div>

            <div class="text-right space-y-0.5 w-64">
                <p class="text-xs text-slate-600">Takalar, 15 Mei <?= htmlspecialchars($student['alumni_year'] ? substr($student['alumni_year'], 0, 4) : '2026') ?></p>
                <p class="text-xs font-bold text-slate-900">Kepala UPT SMK Negeri 1 Takalar,</p>
                
                <div class="py-5 pr-6">
                    <span class="text-xs font-black text-sky-800 italic border-b border-dashed border-sky-800 pb-0.5">
                        [ Tanda Tangan & Stempel Sah ]
                    </span>
                </div>

                <p class="text-xs font-black uppercase text-slate-900 underline">Drs. H. Sahabuddin, M.Pd.</p>
                <p class="text-[10px] font-mono text-slate-500">NIP. 19690812 199512 1 002</p>
            </div>
        </div>

    </div>

</body>
</html>
