<?php
// unduhan.php
$pageTitle = 'Pusat Unduhan & Dokumen Resmi';
require_once __DIR__ . '/includes/header.php';

$documents = [
    [
        'title' => 'Brosur Resmi PPDB 2026/2027',
        'category' => 'PPDB',
        'size' => '2.4 MB',
        'type' => 'PDF',
        'icon' => 'fa-file-pdf',
        'desc' => 'Informasi lengkap jadwal gelombang, rincian biaya pendidikan, alur pendaftaran, dan fasilitas laboratorium.',
        'date' => '01 Nov 2026'
    ],
    [
        'title' => 'Formulir Registrasi Offline (Cetak Manual)',
        'category' => 'Formulir',
        'size' => '850 KB',
        'type' => 'PDF',
        'icon' => 'fa-file-lines',
        'desc' => 'Bagi calon orang tua yang ingin mengisi berkas secara tertulis sebelum diserahkan ke sekretariat panitia kampus Dadaha.',
        'date' => '01 Nov 2026'
    ],
    [
        'title' => 'Kalender Pendidikan SD Lab UPI TA 2026/2027',
        'category' => 'Akademik',
        'size' => '1.8 MB',
        'type' => 'PDF',
        'icon' => 'fa-calendar-days',
        'desc' => 'Jadwal hari efektif belajar, ujian formatif/sumatif, program Pengling semester, libur hari besar, dan pembagian rapor.',
        'date' => '15 Okt 2026'
    ],
    [
        'title' => 'Panduan Kurikulum Merdeka & Riset PGSD UPI',
        'category' => 'Kurikulum',
        'size' => '3.1 MB',
        'type' => 'PDF',
        'icon' => 'fa-book-bookmark',
        'desc' => 'Penjelasan struktur mata pelajaran, Proyek Penguatan Profil Pelajar Pancasila (P5), dan integrasi riset pedagogik dosen.',
        'date' => '20 Sep 2026'
    ],
    [
        'title' => 'Buku Pedoman Tata Tertib & Budaya 5S Siswa',
        'category' => 'Kesiswaan',
        'size' => '1.2 MB',
        'type' => 'PDF',
        'icon' => 'fa-shield-halved',
        'desc' => 'Panduan seragam harian, jam masuk sekolah, aturan disiplin positif, etika budi pekerti, dan anti-perundungan.',
        'date' => '05 Agu 2026'
    ],
    [
        'title' => 'Panduan Program Outdoor Pengenalan Lingkungan (Pengling)',
        'category' => 'Kegiatan',
        'size' => '2.0 MB',
        'type' => 'PDF',
        'icon' => 'fa-compass',
        'desc' => 'Petunjuk teknis pelaksanaan pembelajaran luar kelas, perlengkapan siswa, dan lembar kerja observasi sains.',
        'date' => '12 Jul 2026'
    ]
];
?>

<!-- Banner Header -->
<section class="upi-hero-bg text-white py-16 relative overflow-hidden border-b border-slate-800">
    <div class="absolute inset-0 lab-grid-pattern opacity-40"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center" data-aos="fade-down" data-aos-duration="700">
        <span class="px-3.5 py-1 rounded-full bg-amber-400 text-slate-950 text-xs font-black uppercase tracking-wider">
            Layanan Digital & Administrasi
        </span>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-heading font-black mt-3">
            Pusat Unduhan Dokumen Resmi
        </h1>
        <p class="text-slate-300 text-sm sm:text-base max-w-2xl mx-auto mt-2 leading-relaxed">
            Unduh brosur PPDB, kalender akademik, formulir pendaftaran, serta modul panduan pembelajaran sekolah dengan mudah dan gratis.
        </p>
    </div>
</section>

<!-- Content Grid -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($documents as $index => $doc): ?>
            <div data-aos="fade-up" data-aos-delay="<?= ($index + 1) * 75 ?>" 
                 class="bg-slate-50 rounded-2xl sm:rounded-3xl p-5 sm:p-7 border border-slate-200/90 shadow-xs academic-card flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-upi-100 text-upi-800 flex items-center justify-center text-xl shadow-xs">
                            <i class="fa-solid <?= $doc['icon'] ?>"></i>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-slate-200 text-slate-700 text-xs font-bold uppercase">
                            <?= $doc['category'] ?>
                        </span>
                    </div>

                    <h3 class="text-base font-heading font-bold text-slate-900 mb-2 leading-snug">
                        <?= htmlspecialchars($doc['title']) ?>
                    </h3>
                    <p class="text-slate-600 text-xs leading-relaxed mb-4">
                        <?= htmlspecialchars($doc['desc']) ?>
                    </p>
                </div>

                <div class="pt-4 border-t border-slate-200/70 flex items-center justify-between gap-2">
                    <div class="text-[11px] text-slate-400">
                        <span><i class="fa-solid fa-file text-slate-400 mr-1"></i> <?= $doc['type'] ?> (<?= $doc['size'] ?>)</span>
                    </div>
                    <button onclick="alert('Mengunduh dokumen: <?= addslashes($doc['title']) ?>. File tersimpan!')" 
                            class="inline-flex items-center gap-1.5 px-3.5 sm:px-4 py-2 rounded-xl bg-upi-800 hover:bg-upi-900 text-white text-xs font-bold transition shadow-xs flex-shrink-0">
                        <i class="fa-solid fa-cloud-arrow-down"></i>
                        <span>Unduh</span>
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Box Bantuan Download -->
<section class="py-10 sm:py-12 bg-slate-50 border-t border-slate-200" data-aos="fade-up">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="bg-white p-5 sm:p-10 rounded-2xl sm:rounded-3xl border border-slate-200 shadow-sm">
            <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center text-xl sm:text-2xl mx-auto mb-4">
                <i class="fa-solid fa-headset"></i>
            </div>
            <h3 class="text-lg sm:text-xl font-heading font-bold text-slate-900 mb-2">Mengalami Kesulitan Mengunduh Berkas?</h3>
            <p class="text-slate-600 text-xs sm:text-sm max-w-xl mx-auto mb-5 leading-relaxed">
                Jika dokumen tidak terbuka atau Anda membutuhkan berkas administrasi khusus lainnya, tim sekretariat kami siap membantu via chat WhatsApp.
            </p>
            <a href="https://wa.me/<?= SCHOOL_WA ?>?text=Halo%20Admin%20SD%20Lab%20UPI,%20saya%20membutuhkan%20bantuan%20unduh%20berkas%20sekolah." 
               target="_blank" 
               class="inline-flex items-center justify-center gap-2 px-5 sm:px-6 py-3 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-bold shadow-md transition w-full sm:w-auto">
                <i class="fa-brands fa-whatsapp text-base"></i> Hubungi Layanan Berkas WhatsApp
            </a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
