<?php
// app/config/school.php
// Konfigurasi Resmi Entitas Satuan Pendidikan SMK Negeri 1 Takalar

function schoolInfo(): array {
    $pm = principalMessage();
    return [
        'name'            => 'SMK Negeri 1 Takalar',
        'short_name'      => 'SMKN 1 Takalar',
        'level'           => 'Sekolah Menengah Kejuruan (SMK)',
        'status'          => 'Negeri',
        'npsn'            => '40301565',
        'accreditation'   => 'A',
        'province'        => 'Sulawesi Selatan',
        'regency'         => 'Kabupaten Takalar',
        'district'        => 'Kecamatan Galesong',
        'village'         => 'Desa Boddia',
        'postal_code'     => '92254',
        'curriculum'      => 'Kurikulum Merdeka',
        'address'         => 'Jl. Karaeng Salamaka No. 1, Boddia, Kecamatan Galesong, Kabupaten Takalar, Sulawesi Selatan',
        'phone'           => '(0418) 2327105',
        'email'           => 'smknegeri1takalar@gmail.com',
        'website'         => 'http://www.smkn1takalar.sch.id',
        'logo_url'        => 'assets/img/logo_smkn1takalar.png',
        'principal_name'  => $pm['principal_name'] ?? 'Drs. H. Sahabuddin, M.Pd.',
        'principal_nip'   => $pm['principal_nip'] ?? '196908121995121002',
        'kop_dept'        => 'PEMERINTAH PROVINSI SULAWESI SELATAN',
        'kop_office'      => 'DINAS PENDIDIKAN &bull; CABANG DINAS WILAYAH VII',
        'kop_school'      => 'UPT SMK NEGERI 1 TAKALAR',
    ];
}

/**
 * Mengambil data profil dan amanat sambutan Kepala Sekolah
 * Tersinkronisasi dengan database dan Cloudflare Storage
 */
function principalMessage(): array {
    static $principal = null;
    if ($principal !== null) return $principal;

    try {
        if (function_exists('getDB')) {
            $db = getDB();
            $row = $db->query("SELECT * FROM principal_message WHERE id = 1 LIMIT 1")->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                if (!empty($row['photo_url']) && class_exists('StorageService')) {
                    $row['photo_display_url'] = StorageService::getFileUrl($row['photo_url']);
                } else {
                    $row['photo_display_url'] = $row['photo_url'] ?: null;
                }
                $principal = $row;
                return $principal;
            }
        }
    } catch (Exception $e) {}

    $principal = [
        'id'                => 1,
        'principal_name'    => 'Drs. H. Sahabuddin, M.Pd.',
        'principal_nip'     => '196908121995121002',
        'principal_title'   => 'Kepala UPT SMK Negeri 1 Takalar',
        'photo_url'         => null,
        'photo_display_url' => null,
        'speech_title'      => 'Membangun Generasi Vokasi Berdaya Saing Tinggi & Berkarakter Mulia',
        'speech_content'    => "Selamat datang di portal resmi pembelajaran dan informasi UPT SMK Negeri 1 Takalar. Terletak strategis di kawasan pesisir Galesong, kami bertekad menghadirkan pendidikan vokasi berkualitas unggul yang langsung menjawab kebutuhan DUDI (Dunia Usaha dan Dunia Industri).\n\nDengan implementasi Course & Learning Management System (LMS) terpadu ini, seluruh alur akademik—mulai dari perencanaan 16 sesi pembelajaran, presensi guru & siswa, pengumpulan tugas digital, hingga e-rapor resmi—berjalan secara transparan, tepat waktu, dan akuntabel.",
    ];
    return $principal;
}

/**
 * Menghasilkan URL tautan langsung ke WhatsApp dengan nomor guru real-time dari database
 * dan format pesan terstruktur yang memuat identitas siswa serta perihal konsultasi.
 */
function formatWhatsAppUrl(?string $phone, string $teacherName, string $studentName, string $nisn, string $className, ?string $topic = null, ?string $courseName = null): string {
    $cleanPhone = preg_replace('/[^0-9]/', '', (string)$phone);
    if (empty($cleanPhone)) {
        $cleanPhone = '6281241256601'; // Default nomor layanan jika nomor belum diisi
    } elseif (str_starts_with($cleanPhone, '0')) {
        $cleanPhone = '62' . substr($cleanPhone, 1);
    }

    $timeGreeting = 'Halo';
    $hour = (int)date('H');
    if ($hour >= 5 && $hour < 11) $timeGreeting = 'Selamat pagi';
    elseif ($hour >= 11 && $hour < 15) $timeGreeting = 'Selamat siang';
    elseif ($hour >= 15 && $hour < 18) $timeGreeting = 'Selamat sore';
    else $timeGreeting = 'Selamat malam';

    $subjectLine = $courseName ? "Mata Pelajaran: {$courseName}" : "Bimbingan Belajar & Konsultasi Akademik";
    $topicText = $topic ?: "Izin bertanya dan berkonsultasi mengenai pembelajaran di sekolah.";

    $message = "Assalamualaikum Warahmatullahi Wabarakatuh,\n"
             . "{$timeGreeting} Bapak/Ibu {$teacherName},\n\n"
             . "Perkenalkan saya peserta didik:\n"
             . "• Nama: {$studentName}\n"
             . "• NISN: {$nisn}\n"
             . "• Kelas: {$className}\n\n"
             . "Perihal: {$subjectLine}\n"
             . "Pertanyaan/Catatan: {$topicText}\n\n"
             . "Mohon bimbingan dan arahan dari Bapak/Ibu guru. Terima kasih banyak.";

    return "https://api.whatsapp.com/send?phone=" . urlencode($cleanPhone) . "&text=" . urlencode($message);
}

/**
 * Memformat URL berkas upload (menghasilkan Signed URL otomatis jika tersimpan di Cloudflare R2 private)
 */
function formatFileUrl(?string $fileUrl): string {
    if (empty($fileUrl)) return '#';
    if (class_exists('StorageService')) {
        return StorageService::getFileUrl($fileUrl);
    }
    return $fileUrl;
}
