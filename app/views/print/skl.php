<?php
// app/views/print/skl.php
if (!defined('APP_INIT')) die('Direct access not permitted');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Lulus (SKL) - <?= htmlspecialchars($student['student_name']) ?></title>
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
    <div class="max-w-4xl mx-auto mb-6 flex items-center justify-between no-print px-4">
        <a href="index.php?page=student_dashboard" class="px-4 py-2 bg-white text-slate-700 font-bold rounded-xl border border-slate-200 text-xs shadow-sm hover:bg-slate-50 flex items-center gap-1.5">
            &larr; Kembali ke Dashboard
        </a>
        <button onclick="window.print()" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs shadow-md shadow-emerald-600/20 flex items-center gap-2">
            🖨️ Cetak / Simpan PDF SKL Resmi
        </button>
    </div>

    <!-- Official SKL Document Sheet (A4) -->
    <div class="max-w-4xl mx-auto bg-white p-12 shadow-xl border border-slate-200 rounded-none sm:rounded-2xl space-y-6 text-slate-900 leading-relaxed text-xs">
        
        <!-- Kop Surat Resmi -->
        <div class="border-b-4 border-double border-slate-900 pb-4 flex items-center gap-6">
            <div class="w-20 h-20 shrink-0 flex items-center justify-center">
                <img src="assets/img/logo_smkn1takalar.png" alt="Logo SMKN 1 Takalar" class="w-16 h-16 object-contain">
            </div>
            <div class="text-center flex-1 space-y-0.5">
                <p class="text-xs uppercase font-bold tracking-widest text-slate-600">Pemerintah Provinsi Sulawesi Selatan &bull; Dinas Pendidikan</p>
                <h1 class="text-xl font-black uppercase tracking-tight text-slate-900">UPT SMK NEGERI 1 TAKALAR</h1>
                <p class="text-[11px] text-slate-700 font-medium">NPSN: 40301565 &bull; Terakreditasi "A" &bull; Kurikulum Merdeka</p>
                <p class="text-[10px] text-slate-500">Jl. Karaeng Salamaka No. 1, Boddia, Kec. Galesong, Kab. Takalar 92254 &bull; Telp. (0418) 2327105</p>
            </div>
        </div>

        <!-- Judul Surat -->
        <div class="text-center space-y-1 pt-2">
            <h2 class="text-base font-black uppercase underline tracking-wider">SURAT KETERANGAN LULUS (SKL) SEMENTARA</h2>
            <p class="font-mono text-xs font-bold text-slate-600">Nomor: <?= htmlspecialchars($sklNumber) ?></p>
        </div>

        <!-- Pembuka -->
        <p class="text-justify text-xs leading-relaxed text-slate-800">
            Kepala SMK Negeri 1 Takalar selaku Ketua Penyelenggara Ujian Sekolah Tahun Pelajaran <?= htmlspecialchars($student['alumni_year'] ?: '2026/2027') ?>, berdasarkan kriteria kelulusan dari satuan pendidikan serta hasil rapat pleno dewan guru pada tanggal <?= htmlspecialchars($graduationDate) ?>, dengan ini menerangkan bahwa:
        </p>

        <!-- Biodata Siswa -->
        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-2 text-xs">
            <div class="grid grid-cols-12 gap-2">
                <span class="col-span-3 text-slate-500 font-bold">Nama Lengkap Siswa</span>
                <span class="col-span-9 font-black text-slate-900 uppercase">: <?= htmlspecialchars($student['student_name']) ?></span>
            </div>
            <div class="grid grid-cols-12 gap-2">
                <span class="col-span-3 text-slate-500 font-bold">Nomor Induk Siswa Nasional (NISN)</span>
                <span class="col-span-9 font-mono font-bold text-slate-900">: <?= htmlspecialchars($student['nisn']) ?></span>
            </div>
            <div class="grid grid-cols-12 gap-2">
                <span class="col-span-3 text-slate-500 font-bold">Program Keahlian</span>
                <span class="col-span-9 font-bold text-slate-900">: Rekayasa Perangkat Lunak (RPL)</span>
            </div>
            <div class="grid grid-cols-12 gap-2">
                <span class="col-span-3 text-slate-500 font-bold">Kelas Terakhir</span>
                <span class="col-span-9 font-medium text-slate-800">: <?= htmlspecialchars($student['class_name'] ?: 'XII Rekayasa Perangkat Lunak 1') ?></span>
            </div>
            <div class="grid grid-cols-12 gap-2">
                <span class="col-span-3 text-slate-500 font-bold">Nama Orang Tua / Wali</span>
                <span class="col-span-9 font-medium text-slate-800">: <?= htmlspecialchars($student['parent_name'] ?: 'Bapak / Ibu Wali Murid') ?></span>
            </div>
        </div>

        <!-- Pernyataan Kelulusan -->
        <div class="my-4 p-5 rounded-2xl bg-emerald-50 border-2 border-emerald-500 text-center space-y-1">
            <span class="text-xs uppercase font-bold text-emerald-800 tracking-wider">Menyatakan bahwa yang bersangkutan:</span>
            <div class="text-2xl font-black text-emerald-900 tracking-widest uppercase">
                L U L U S
            </div>
            <p class="text-[11px] font-bold text-emerald-700">
                Dari Satuan Pendidikan Menengah Kejuruan dengan Nilai Rata-Rata Kumulatif: <span class="text-sm font-black"><?= $avgScore ?></span> (Predikat Sangat Memuaskan).
            </p>
        </div>

        <p class="text-justify text-xs leading-relaxed text-slate-800">
            Surat Keterangan ini bersifat resmi dan berlaku sebagai dokumen pengganti Ijazah sementara untuk keperluan pendaftaran Seleksi Nasional Masuk Perguruan Tinggi Negeri/Swasta (SNBP/SNBT) maupun persyaratan administrasi melamar pekerjaan di instansi/dunia industri, sampai dengan Ijazah Asli diterbitkan.
        </p>

        <!-- Tanda Tangan & Pengesahan -->
        <div class="pt-8 flex items-end justify-between">
            <!-- Digital Verification Barcode / Stamp -->
            <div class="space-y-2 text-center p-3 rounded-xl border border-slate-200 bg-slate-50 w-48">
                <div class="font-mono text-[9px] text-slate-400">DIGITAL VERIFIED (BSRE)</div>
                <div class="w-20 h-20 bg-slate-900 text-white text-[8px] mx-auto flex items-center justify-center font-mono rounded-lg p-1 text-center">
                    [ QR-CODE RESMI KEMENDIKBUD ]
                </div>
                <div class="font-mono text-[8px] text-slate-500">ID: <?= md5($student['nisn'] . 'GRADUATION_2026') ?></div>
            </div>

            <!-- Principal Signature -->
            <div class="text-right space-y-1 w-64">
                <p class="text-xs text-slate-600">Takalar, <?= htmlspecialchars($graduationDate) ?></p>
                <p class="text-xs font-bold text-slate-900">Kepala UPT SMK Negeri 1 Takalar,</p>
                
                <div class="py-6 flex items-center justify-end pr-8">
                    <span class="text-xs font-black text-sky-800 italic border-b border-dashed border-sky-800 pb-1">
                        [ Tanda Tangan & Stempel Resmi ]
                    </span>
                </div>

                <p class="text-xs font-black uppercase text-slate-900 underline">Drs. H. Sahabuddin, M.Pd.</p>
                <p class="text-[11px] font-mono text-slate-500">NIP. 19690812 199512 1 002</p>
            </div>
        </div>

    </div>

</body>
</html>
