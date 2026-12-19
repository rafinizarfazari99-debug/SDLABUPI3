<?php
// akademik.php
$pageTitle = 'Akademik & Inovasi Riset';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Banner Header -->
<section class="upi-hero-bg text-white py-16 relative overflow-hidden border-b border-slate-800">
    <div class="absolute inset-0 lab-grid-pattern opacity-40"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center" data-aos="fade-down" data-aos-duration="700">
        <span class="px-3.5 py-1 rounded-full bg-amber-400 text-slate-950 text-xs font-black uppercase tracking-wider">
            Kurikulum & Inovasi Pedagogik
        </span>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-heading font-black mt-3">
            Akademik & Riset Pembelajaran
        </h1>
        <p class="text-slate-300 text-sm sm:text-base max-w-2xl mx-auto mt-2 leading-relaxed">
            Menerapkan Kurikulum Merdeka yang diperkaya dengan penelitian kependidikan Program Studi PGSD UPI, pembelajaran luar kelas, dan literasi digital.
        </p>
    </div>
</section>

<!-- Subnav jump -->
<div class="sticky top-16 sm:top-20 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200 py-2.5 shadow-xs">
    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 flex items-center justify-start md:justify-center gap-2 sm:gap-3 text-xs font-semibold overflow-x-auto no-scrollbar scroll-smooth">
        <a href="#kurikulum" class="px-3.5 py-1.5 rounded-full bg-slate-100 hover:bg-upi-50 text-slate-700 hover:text-upi-800 flex items-center gap-1.5 whitespace-nowrap transition font-bold text-xs">
            <i class="fa-solid fa-book-open text-upi-700"></i> Kurikulum Merdeka
        </a>
        <a href="#riset-lab" class="px-3.5 py-1.5 rounded-full bg-slate-100 hover:bg-upi-50 text-slate-700 hover:text-upi-800 flex items-center gap-1.5 whitespace-nowrap transition font-bold text-xs">
            <i class="fa-solid fa-flask-vial text-purple-700"></i> Riset UPI
        </a>
        <a href="#pengling" class="px-3.5 py-1.5 rounded-full bg-slate-100 hover:bg-upi-50 text-slate-700 hover:text-upi-800 flex items-center gap-1.5 whitespace-nowrap transition font-bold text-xs">
            <i class="fa-solid fa-compass text-emerald-600"></i> Pengling
        </a>
        <a href="#pjbl" class="px-3.5 py-1.5 rounded-full bg-slate-100 hover:bg-upi-50 text-slate-700 hover:text-upi-800 flex items-center gap-1.5 whitespace-nowrap transition font-bold text-xs">
            <i class="fa-solid fa-lightbulb text-amber-500"></i> PjBL
        </a>
        <a href="#kalender" class="px-3.5 py-1.5 rounded-full bg-slate-100 hover:bg-upi-50 text-slate-700 hover:text-upi-800 flex items-center gap-1.5 whitespace-nowrap transition font-bold text-xs">
            <i class="fa-solid fa-calendar-days text-blue-600"></i> Kalender
        </a>
        <a href="#karakter" class="px-3.5 py-1.5 rounded-full bg-slate-100 hover:bg-upi-50 text-slate-700 hover:text-upi-800 flex items-center gap-1.5 whitespace-nowrap transition font-bold text-xs">
            <i class="fa-solid fa-hands-holding-child text-upi-800"></i> Karakter
        </a>
        <a href="#jadwal" class="px-3.5 py-1.5 rounded-full bg-slate-100 hover:bg-upi-50 text-slate-700 hover:text-upi-800 flex items-center gap-1.5 whitespace-nowrap transition font-bold text-xs">
            <i class="fa-regular fa-clock text-slate-600"></i> Jam Belajar
        </a>
    </div>
</div>

<!-- Kurikulum Merdeka -->
<section id="kurikulum" class="py-16 bg-white scroll-mt-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 space-y-4 text-slate-600 text-sm sm:text-base leading-relaxed" data-aos="fade-right">
                <span class="text-upi-800 text-xs font-black uppercase tracking-wider bg-upi-50 px-3 py-1 rounded-full border border-upi-200">
                    Sistem Pembelajaran
                </span>
                <h2 class="text-2xl sm:text-3xl font-heading font-black text-slate-900">
                    Kurikulum Merdeka Berbasis Riset Pembelajaran
                </h2>
                <p>
                    Sebagai <strong>Sekolah Laboratorium Percontohan Universitas Pendidikan Indonesia</strong>, SD Lab UPI menerapkan Kurikulum Merdeka secara kontekstual. Siswa dibimbing tidak hanya menghafal, tetapi mengeksplorasi konsep melalui pendekatan saintifik 5M (Mengamati, Menanya, Mencoba, Menalar, dan Mengomunikasikan).
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                        <div class="font-bold text-slate-900 flex items-center gap-2 mb-1">
                            <i class="fa-solid fa-circle-check text-upi-700"></i> Pembelajaran Berdiferensiasi
                        </div>
                        <p class="text-xs text-slate-500">Materi disesuaikan dengan minat, keunikan kecerdasan, dan kesiapan kognitif anak.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                        <div class="font-bold text-slate-900 flex items-center gap-2 mb-1">
                            <i class="fa-solid fa-circle-check text-upi-700"></i> Kolaborasi Riset PGSD UPI
                        </div>
                        <p class="text-xs text-slate-500">Didukung supervisi pakar kurikulum, dosen riset, serta asisten pengajar PGSD UPI.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                        <div class="font-bold text-slate-900 flex items-center gap-2 mb-1">
                            <i class="fa-solid fa-circle-check text-upi-700"></i> Asesmen Autentik Terpadu
                        </div>
                        <p class="text-xs text-slate-500">Evaluasi berbasis portofolio karya nyata dan unjuk kerja mandiri siswa.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                        <div class="font-bold text-slate-900 flex items-center gap-2 mb-1">
                            <i class="fa-solid fa-circle-check text-upi-700"></i> Literasi & Numerasi Kuat
                        </div>
                        <p class="text-xs text-slate-500">Pembiasaan 15 menit membaca buku pilihan setiap pagi di perpustakaan sekolah.</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5" data-aos="fade-left">
                <div class="rounded-3xl overflow-hidden shadow-xl border border-slate-200 bg-slate-900">
                    <img src="assets/images/riset-pgsd-upi.jpg" 
                         alt="Pembelajaran Interaktif di SD Lab UPI" 
                         class="w-full h-80 object-cover">
                    <div class="p-4 bg-slate-950 text-white text-xs">
                        <p class="font-bold text-amber-400">Pembelajaran Interaktif di Kelas Multimedia</p>
                        <p class="text-slate-300 mt-0.5">Siswa diajak aktif berdiskusi dan mengeksplorasi media peraga nyata.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Riset & Inovasi Pedagogik UPI -->
<section id="riset-lab" class="py-16 bg-slate-900 text-white relative overflow-hidden scroll-mt-32">
    <div class="absolute inset-0 lab-grid-pattern opacity-25"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center max-w-3xl mx-auto mb-12" data-aos="fade-up">
            <span class="px-3.5 py-1 rounded-full bg-purple-500/20 text-purple-300 font-bold text-xs uppercase tracking-wider border border-purple-400/30">
                Pusat Unggulan Pedagogik
            </span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-heading font-black text-white mt-2">
                Laboratorium Inovasi Pembelajaran PGSD UPI
            </h2>
            <p class="text-slate-300 text-sm mt-2 leading-relaxed">
                Menjadi episentrum uji coba metode pembelajaran modern di Priangan Timur bersama para pakar kependidikan Universitas Pendidikan Indonesia.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <!-- Pillar 1 -->
            <div class="p-6 rounded-3xl bg-slate-800/80 border border-slate-700/80 shadow-lg hover:border-purple-400/50 transition duration-300" data-aos="fade-up" data-aos-delay="100">
                <div class="w-12 h-12 rounded-2xl bg-purple-500/20 text-purple-400 flex items-center justify-center text-xl mb-4 border border-purple-500/30">
                    <i class="fa-solid fa-microscope"></i>
                </div>
                <h3 class="text-base font-heading font-bold text-white mb-2">Lesson Study Kolaboratif</h3>
                <p class="text-xs text-slate-300 leading-relaxed">
                    Dosen PGSD UPI dan guru sekolah merancang skenario ajar (Plan), mengamati proses belajar siswa di kelas (Do), dan melakukan refleksi mendalam (See) demi menyempurnakan kualitas pengajaran harian.
                </p>
            </div>

            <!-- Pillar 2 -->
            <div class="p-6 rounded-3xl bg-slate-800/80 border border-slate-700/80 shadow-lg hover:border-amber-400/50 transition duration-300" data-aos="fade-up" data-aos-delay="200">
                <div class="w-12 h-12 rounded-2xl bg-amber-500/20 text-amber-400 flex items-center justify-center text-xl mb-4 border border-amber-500/30">
                    <i class="fa-solid fa-robot"></i>
                </div>
                <h3 class="text-base font-heading font-bold text-white mb-2">Pendekatan STEAM & Coding Cilik</h3>
                <p class="text-xs text-slate-300 leading-relaxed">
                    Mengintegrasikan Science, Technology, Engineering, Arts, dan Mathematics sejak dini. Siswa diajak berpikir logis-komputasional melalui visual coding Scratch dan eksperimen sains sederhana.
                </p>
            </div>

            <!-- Pillar 3 -->
            <div class="p-6 rounded-3xl bg-slate-800/80 border border-slate-700/80 shadow-lg hover:border-emerald-400/50 transition duration-300" data-aos="fade-up" data-aos-delay="300">
                <div class="w-12 h-12 rounded-2xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xl mb-4 border border-emerald-500/30">
                    <i class="fa-solid fa-leaf"></i>
                </div>
                <h3 class="text-base font-heading font-bold text-white mb-2">Modul Ajar Kearifan Lokal Priangan</h3>
                <p class="text-xs text-slate-300 leading-relaxed">
                    Mengontekstualisasikan sains alam dan budaya Tasikmalaya (seperti ekosistem Dadaha, kerajinan payung geulis, & anyaman Rajapolah) ke dalam materi ajar berstandar nasional.
                </p>
            </div>
        </div>

        <!-- Showcase Karya Riset Cilik -->
        <div class="bg-gradient-to-r from-slate-950 to-navy-950 rounded-3xl p-6 sm:p-8 border border-slate-800" data-aos="zoom-in">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-800 pb-4 mb-6">
                <div>
                    <span class="text-amber-400 font-bold text-xs uppercase tracking-wider">Etalase Inovasi Siswa</span>
                    <h3 class="text-lg font-heading font-black text-white">Proyek Portofolio & Riset Cilik Siswa 2026</h3>
                </div>
                <span class="px-3.5 py-1 rounded-full bg-upi-900/80 text-amber-300 text-xs font-bold border border-upi-700">
                    Exhibition Level SD
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="p-4 rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 transition">
                    <span class="text-xs text-emerald-400 font-bold block mb-1">Kelas 5 - Fase C</span>
                    <h4 class="text-sm font-bold text-white mb-1">Herbarium Tanaman Obat Kompleks UPI Dadaha</h4>
                    <p class="text-xs text-slate-400">Identifikasi 25 jenis daun herbal lokal, proses pengeringan ilmiah, dan pembuatan katalog barcode digital.</p>
                </div>
                <div class="p-4 rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 transition">
                    <span class="text-xs text-amber-400 font-bold block mb-1">Kelas 4 - Fase B</span>
                    <h4 class="text-sm font-bold text-white mb-1">Miniatur Pengolahan Air Bersih & Komposter Sayur</h4>
                    <p class="text-xs text-slate-400">Pemanfaatan filter pasir zeolit dan fermentasi sisa makanan kantin menjadi pupuk tanaman hidroponik.</p>
                </div>
                <div class="p-4 rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 transition">
                    <span class="text-xs text-purple-400 font-bold block mb-1">Kelas 3 - Fase B</span>
                    <h4 class="text-sm font-bold text-white mb-1">Komik Digital Animasi: 5S Budaya Sekolah Ramah Anak</h4>
                    <p class="text-xs text-slate-400">Karya animasi pendek karya siswa menggambarkan Senyum, Salam, Sapa, Sopan, Santun di lingkungan kelas.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Program Pengling (Outdoor Science) -->
<section id="pengling" class="py-16 bg-slate-50 border-t border-slate-200 scroll-mt-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-5 order-2 lg:order-1" data-aos="fade-right">
                <div class="rounded-3xl overflow-hidden shadow-xl border border-white">
                    <img src="assets/images/kegiatan-pengling.jpg" 
                         alt="Pengling SD Lab UPI" 
                         class="w-full h-80 object-cover">
                </div>
            </div>

            <div class="lg:col-span-7 space-y-4 text-slate-600 text-sm sm:text-base leading-relaxed order-1 lg:order-2" data-aos="fade-left">
                <span class="text-emerald-700 text-xs font-black uppercase tracking-wider bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200">
                    Eksplorasi Luar Kelas
                </span>
                <h2 class="text-2xl sm:text-3xl font-heading font-black text-slate-900">
                    Program Pengenalan Lingkungan (Pengling)
                </h2>
                <p>
                    Program <strong>Pengenalan Lingkungan (Pengling)</strong> adalah tradisi unggulan SD Laboratorium UPI Tasikmalaya sejak awal didirikan. Kami meyakini alam semesta dan masyarakat sekitar adalah laboratorium belajar terbaik untuk anak-anak.
                </p>
                <ul class="space-y-2 text-xs sm:text-sm text-slate-700">
                    <li class="flex items-center gap-2">
                        <i class="fa-solid fa-check text-emerald-600"></i>
                        <span>Kunjungan berkala ke situs kearifan lokal seperti Kampung Naga Tasikmalaya.</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fa-solid fa-check text-emerald-600"></i>
                        <span>Observasi ekosistem alami, kebun hidroponik, dan konservasi lingkungan hidup.</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fa-solid fa-check text-emerald-600"></i>
                        <span>Edukasi instansi publik (Pemadam Kebakaran, Museum, Badan Riset, dan Industri Kerajinan).</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fa-solid fa-check text-emerald-600"></i>
                        <span>Menumbuhkan kecintaan pada pelestarian alam (*eco-literacy*) sejak dini.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- PjBL & Fun Day -->
<section id="pjbl" class="py-16 bg-white border-t border-slate-200 scroll-mt-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 space-y-4 text-slate-600 text-sm sm:text-base leading-relaxed" data-aos="fade-right">
                <span class="text-amber-700 text-xs font-black uppercase tracking-wider bg-amber-50 px-3 py-1 rounded-full border border-amber-200">
                    Karya & Kewirausahaan Cilik
                </span>
                <h2 class="text-2xl sm:text-3xl font-heading font-black text-slate-900">
                    Project-Based Learning (PjBL) & Creative Market Day
                </h2>
                <p>
                    Melalui pembelajaran berbasis proyek (PjBL), peserta didik diajak memecahkan masalah kontekstual di sekitarnya dan memamerkan hasilnya dalam ajang tahunan <strong>Market Day & Talent Day</strong>.
                </p>
                <p>
                    Kegiatan ini melatih keberanian berkomunikasi, kepemimpinan tim, serta jiwa kemandirian berwirausaha secara menyenangkan tanpa beban ujian yang menekan.
                </p>
            </div>

            <div class="lg:col-span-5" data-aos="fade-left">
                <div class="bg-amber-50/70 p-6 rounded-3xl border border-amber-200">
                    <h3 class="text-base font-heading font-bold text-slate-900 mb-3 flex items-center gap-2">
                        <i class="fa-solid fa-trophy text-amber-500"></i> Ragam Luaran Proyek Siswa
                    </h3>
                    <div class="space-y-2.5 text-xs sm:text-sm text-slate-700">
                        <div class="p-3 bg-white rounded-xl shadow-xs border border-amber-100">
                            <strong>1. Sains Terapan:</strong> Miniatur tata surya, filter air alami, dan komposter mini sekolah.
                        </div>
                        <div class="p-3 bg-white rounded-xl shadow-xs border border-amber-100">
                            <strong>2. Budaya & Sastra:</strong> Antologi puisi cilik, buku cerita bergambar, dan drama kabaret Sunda.
                        </div>
                        <div class="p-3 bg-white rounded-xl shadow-xs border border-amber-100">
                            <strong>3. Market Day:</strong> Pengenalan transaksi jual beli jajanan tradisional sehat dan kerajinan daur ulang.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Kalender Akademik & Agenda Kegiatan -->
<section id="kalender" class="py-16 bg-white border-t border-slate-200 scroll-mt-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4" data-aos="fade-up">
            <div>
                <span class="text-upi-800 text-xs font-black uppercase tracking-widest bg-upi-50 px-3 py-1 rounded-full border border-upi-200">
                    Roadmap Belajar
                </span>
                <h2 class="text-2xl sm:text-3xl font-heading font-black text-slate-900 mt-2">
                    Agenda & Kalender Akademik 2026/2027
                </h2>
                <p class="text-slate-600 text-sm mt-1">
                    Jadwal kegiatan penting, evaluasi autentik, dan agenda kreatif peserta didik.
                </p>
            </div>
            <a href="unduhan.php" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shadow-md transition self-start md:self-auto">
                <i class="fa-solid fa-file-pdf text-amber-400"></i> Unduh Kalender PDF Resmi
            </a>
        </div>

        <!-- Agenda Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" data-aos="fade-up" data-aos-delay="100">
            <!-- Event 1 -->
            <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200 hover:border-upi-300 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-3">
                    <span class="px-3 py-1 rounded-full bg-upi-100 text-upi-800 font-black text-xs">Juli 2026</span>
                    <span class="text-xs text-slate-400 font-bold">Semester Ganjil</span>
                </div>
                <h3 class="text-base font-heading font-black text-slate-900 mb-1">Masa Pengenalan Lingkungan Sekolah (MPLS) Ramah Anak</h3>
                <p class="text-xs text-slate-600 leading-relaxed mb-3">
                    Sosialisasi budaya belajar bernalar kritis, tur pengenalan laboratorium sains, dan adaptasi lingkungan kampus UPI Dadaha tanpa perpeloncoan.
                </p>
                <div class="text-[11px] text-slate-500 font-semibold flex items-center gap-1.5">
                    <i class="fa-regular fa-calendar text-upi-700"></i> 13 - 17 Juli 2026
                </div>
            </div>

            <!-- Event 2 -->
            <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200 hover:border-upi-300 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-3">
                    <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 font-black text-xs">Agustus 2026</span>
                    <span class="text-xs text-slate-400 font-bold">Peringatan & Sains</span>
                </div>
                <h3 class="text-base font-heading font-black text-slate-900 mb-1">Pekan Kemerdekaan & Science Fair Laboratorium</h3>
                <p class="text-xs text-slate-600 leading-relaxed mb-3">
                    Lomba kreativitas nasionalis, pameran eksperimen sains cilik di aula UPI, dan eksplorasi ekologi kawasan Dadaha.
                </p>
                <div class="text-[11px] text-slate-500 font-semibold flex items-center gap-1.5">
                    <i class="fa-regular fa-calendar text-amber-700"></i> 14 - 19 Agustus 2026
                </div>
            </div>

            <!-- Event 3 -->
            <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200 hover:border-upi-300 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-3">
                    <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-800 font-black text-xs">Oktober 2026</span>
                    <span class="text-xs text-slate-400 font-bold">Asesmen Belajar</span>
                </div>
                <h3 class="text-base font-heading font-black text-slate-900 mb-1">Penilaian Tengah Semester (PTS) Autentik</h3>
                <p class="text-xs text-slate-600 leading-relaxed mb-3">
                    Evaluasi formatif diagnostik untuk mengukur perkembangan literasi, numerasi, dan portofolio tugas proyek ananda.
                </p>
                <div class="text-[11px] text-slate-500 font-semibold flex items-center gap-1.5">
                    <i class="fa-regular fa-calendar text-blue-700"></i> 5 - 10 Oktober 2026
                </div>
            </div>

            <!-- Event 4 -->
            <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200 hover:border-upi-300 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-3">
                    <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 font-black text-xs">November 2026</span>
                    <span class="text-xs text-slate-400 font-bold">Gelar Karya P5</span>
                </div>
                <h3 class="text-base font-heading font-black text-slate-900 mb-1">Market Day & Pameran Kewirausahaan Cilik</h3>
                <p class="text-xs text-slate-600 leading-relaxed mb-3">
                    Siswa mempraktikkan langsung transaksi ekonomi kreatif, membuat produk ramah lingkungan, dan memasarkannya kepada orang tua & civitas UPI.
                </p>
                <div class="text-[11px] text-slate-500 font-semibold flex items-center gap-1.5">
                    <i class="fa-regular fa-calendar text-emerald-700"></i> 12 - 13 November 2026
                </div>
            </div>

            <!-- Event 5 -->
            <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200 hover:border-upi-300 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-3">
                    <span class="px-3 py-1 rounded-full bg-purple-100 text-purple-800 font-black text-xs">Desember 2026</span>
                    <span class="text-xs text-slate-400 font-bold">Evaluasi Semester</span>
                </div>
                <h3 class="text-base font-heading font-black text-slate-900 mb-1">Penilaian Akhir Semester (PAS) & Pembagian Rapor</h3>
                <p class="text-xs text-slate-600 leading-relaxed mb-3">
                    Asesmen sumatif semester ganjil ditutup dengan Pameran Portofolio Hasil Belajar dan penyerahan buku laporan hasil belajar kepada orang tua.
                </p>
                <div class="text-[11px] text-slate-500 font-semibold flex items-center gap-1.5">
                    <i class="fa-regular fa-calendar text-purple-700"></i> 7 - 18 Desember 2026
                </div>
            </div>

            <!-- Event 6 -->
            <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200 hover:border-upi-300 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-3">
                    <span class="px-3 py-1 rounded-full bg-rose-100 text-rose-800 font-black text-xs">Januari 2027</span>
                    <span class="text-xs text-slate-400 font-bold">Semester Genap</span>
                </div>
                <h3 class="text-base font-heading font-black text-slate-900 mb-1">Awal Masuk Belajar Semester Genap & Outing Class Pengling</h3>
                <p class="text-xs text-slate-600 leading-relaxed mb-3">
                    Dimulainya kegiatan belajar semester genap disambut dengan pembelajaran luar kelas Pengling di situs alam Tasikmalaya.
                </p>
                <div class="text-[11px] text-slate-500 font-semibold flex items-center gap-1.5">
                    <i class="fa-regular fa-calendar text-rose-700"></i> 4 Januari 2027
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Karakter & Tahfidz -->
<section id="karakter" class="py-16 bg-slate-50 border-t border-slate-200 scroll-mt-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12" data-aos="fade-up">
            <span class="text-upi-800 text-xs font-black uppercase tracking-widest bg-upi-100/60 px-3 py-1 rounded-full border border-upi-200">
                Spiritualitas Berimbang
            </span>
            <h2 class="text-2xl sm:text-3xl font-heading font-extrabold text-slate-900 mt-2">
                Program Pembiasaan Karakter & IMTAQ
            </h2>
            <p class="text-slate-600 text-sm mt-1">
                Menanamkan akhlak mulia dan kecintaan membaca Al-Qur'an melalui pembiasaan harian.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div data-aos="fade-up" data-aos-delay="100" class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm text-center">
                <div class="w-14 h-14 rounded-2xl bg-upi-100 text-upi-800 flex items-center justify-center text-2xl mx-auto mb-4">
                    <i class="fa-solid fa-book-quran"></i>
                </div>
                <h3 class="text-base font-heading font-bold text-slate-900 mb-1">Tahfidzul Qur'an Juz 30</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Bimbingan tartil Al-Qur'an terstruktur untuk menghafal surat-surat pilihan Juz 30 dengan makhraj yang fasih.
                </p>
            </div>

            <div data-aos="fade-up" data-aos-delay="200" class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm text-center">
                <div class="w-14 h-14 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center text-2xl mx-auto mb-4">
                    <i class="fa-solid fa-hands-praying"></i>
                </div>
                <h3 class="text-base font-heading font-bold text-slate-900 mb-1">Sholat Dhuha & Dzuhur Berjamaah</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Rutinitas sholat Dhuha bersama setiap pagi dan sholat Dzuhur berjamaah di Musholla As-Salam kampus sekolah.
                </p>
            </div>

            <div data-aos="fade-up" data-aos-delay="300" class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm text-center">
                <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-2xl mx-auto mb-4">
                    <i class="fa-solid fa-hand-holding-heart"></i>
                </div>
                <h3 class="text-base font-heading font-bold text-slate-900 mb-1">Infaq Jum'at & Peduli Lingkungan</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Menumbuhkan jiwa empati sosial lewat sedekah berkala serta gerakan bersih lingkungan kampus Dadaha.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Jam Belajar Harian -->
<section id="jadwal" class="py-16 bg-white border-t border-slate-200 scroll-mt-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
            <div data-aos="fade-right">
                <span class="text-upi-800 text-xs font-black uppercase tracking-wider">Jam Pembelajaran</span>
                <h2 class="text-2xl sm:text-3xl font-heading font-black text-slate-900 mt-1 mb-4">
                    Waktu Belajar Efektif Siswa
                </h2>
                <div class="space-y-3.5">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex justify-between items-center">
                        <div>
                            <div class="font-bold text-slate-900 text-sm">Kelas 1 & 2 (Fase A)</div>
                            <div class="text-xs text-slate-500">Senin - Kamis (07.00 - 12.00 WIB) | Jum'at (07.00 - 10.30 WIB)</div>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-upi-100 text-upi-800 font-bold text-xs">Fase A</span>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex justify-between items-center">
                        <div>
                            <div class="font-bold text-slate-900 text-sm">Kelas 3 & 4 (Fase B)</div>
                            <div class="text-xs text-slate-500">Senin - Kamis (07.00 - 13.30 WIB) | Jum'at (07.00 - 11.00 WIB)</div>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 font-bold text-xs">Fase B</span>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex justify-between items-center">
                        <div>
                            <div class="font-bold text-slate-900 text-sm">Kelas 5 & 6 (Fase C)</div>
                            <div class="text-xs text-slate-500">Senin - Kamis (07.00 - 14.30 WIB) | Jum'at (07.00 - 11.30 WIB)</div>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-slate-200 text-slate-800 font-bold text-xs">Fase C</span>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-upi-950 via-upi-900 to-navy-950 text-white p-8 rounded-3xl" data-aos="fade-left">
                <h3 class="text-lg font-heading font-bold mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-calendar-check text-amber-400"></i> Pembiasaan Rutin Mingguan
                </h3>
                <ul class="space-y-2.5 text-xs sm:text-sm text-slate-200">
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-amber-400 mt-1"></i>
                        <span><strong>Senin:</strong> Upacara Bendera & Pendidikan Karakter Nasionalis</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-amber-400 mt-1"></i>
                        <span><strong>Selasa & Rabu:</strong> Pojok Literasi Digital & Pengayaan Numerasi</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-amber-400 mt-1"></i>
                        <span><strong>Kamis:</strong> Rebo Nyunda / Kamis Budaya Berbahasa Sunda</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-amber-400 mt-1"></i>
                        <span><strong>Jumat:</strong> Senam Kebugaran, Sholat Dhuha & Infaq Amal</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-amber-400 mt-1"></i>
                        <span><strong>Sabtu:</strong> Ekstrakurikuler Pilihan & Pembinaan Prestasi</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
