<?php
// index.php
$pageTitle = 'Beranda';
require_once __DIR__ . '/includes/header.php';

$newsList = array_slice(getNewsList(), 0, 3);
?>

<!-- Hero Section: Modern University Laboratory Aesthetic -->
<section class="relative upi-hero-bg text-white overflow-hidden py-10 sm:py-16 lg:py-24 border-b border-slate-800">
    <!-- Grid & Ambient Glow Pattern -->
    <div class="absolute inset-0 lab-grid-pattern opacity-60 pointer-events-none"></div>
    <div class="absolute -top-40 -right-40 w-96 h-96 bg-upi-600/20 rounded-full blur-3xl pointer-events-none animate-float"></div>
    <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-blue-600/15 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 sm:gap-12 items-center">
            
            <!-- Left Column: Prestigious University Tag & Headline -->
            <div class="lg:col-span-7 space-y-4 sm:space-y-6 text-center lg:text-left">
                <!-- Institution Badge -->
                <div data-aos="fade-down" data-aos-duration="700" class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/20 backdrop-blur-md text-[11px] sm:text-xs font-bold text-amber-300 shadow-sm mx-auto lg:mx-0">
                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                    <span>SEKOLAH LABORATORIUM PERCONTOHAN UPI</span>
                </div>

                <h1 data-aos="fade-up" data-aos-delay="100" class="text-2xl sm:text-4xl lg:text-5xl font-heading font-black tracking-tight leading-tight">
                    Mencetak Generasi Cerdas Melalui <br class="hidden sm:inline">
                    <span class="text-gradient-gold">Inovasi Pembelajaran & Riset</span>
                </h1>

                <p data-aos="fade-up" data-aos-delay="200" class="text-sm sm:text-base lg:text-lg text-slate-300 max-w-2xl leading-relaxed mx-auto lg:mx-0">
                    Selamat datang di <strong>SD Laboratorium UPI Kampus Tasikmalaya</strong>. Wadah pendidikan dasar unggulan terintegrasi dengan Program Studi PGSD Universitas Pendidikan Indonesia — menggabungkan kurikulum modern, sains eksperimental, dan budi pekerti luhur.
                </p>

                <!-- Action CTA -->
                <div data-aos="fade-up" data-aos-delay="300" class="flex flex-col sm:flex-row items-stretch sm:items-center justify-center lg:justify-start gap-3 sm:gap-4 pt-1 sm:pt-2">
                    <a href="ppdb.php" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-6 sm:px-8 py-3.5 sm:py-4 rounded-full bg-gradient-to-r from-amber-400 via-amber-500 to-amber-600 hover:from-amber-500 hover:to-amber-700 text-slate-950 font-black text-xs sm:text-sm shadow-xl shadow-amber-500/20 transition transform hover:-translate-y-0.5">
                        <i class="fa-solid fa-file-signature text-sm sm:text-base"></i>
                        <span>Daftar PPDB 2026/2027</span>
                    </a>
                    <a href="profil.php" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 sm:px-7 py-3.5 sm:py-4 rounded-full bg-white/10 hover:bg-white/20 text-white font-bold text-xs sm:text-sm border border-white/20 backdrop-blur-md transition">
                        <i class="fa-solid fa-circle-info text-amber-400"></i>
                        <span>Profil & Keunggulan</span>
                    </a>
                </div>

                <!-- Verified Stats Badges -->
                <div data-aos="fade-up" data-aos-delay="400" class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-3 pt-5 sm:pt-6 border-t border-slate-800">
                    <div class="p-3 sm:p-3.5 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-xs text-center transition hover:bg-white/10">
                        <div class="text-xl sm:text-3xl font-heading font-black text-amber-400 stat-counter" data-target="520">520+</div>
                        <div class="text-[10px] sm:text-[11px] text-slate-400 font-semibold mt-0.5">Peserta Didik Aktif</div>
                    </div>
                    <div class="p-3 sm:p-3.5 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-xs text-center transition hover:bg-white/10">
                        <div class="text-xl sm:text-3xl font-heading font-black text-cyan-400 stat-counter" data-target="32">32</div>
                        <div class="text-[10px] sm:text-[11px] text-slate-400 font-semibold mt-0.5">Pendidik Berlisensi (Gr.)</div>
                    </div>
                    <div class="p-3 sm:p-3.5 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-xs text-center transition hover:bg-white/10">
                        <div class="text-xl sm:text-3xl font-heading font-black text-emerald-400">A</div>
                        <div class="text-[10px] sm:text-[11px] text-slate-400 font-semibold mt-0.5">Akreditasi Unggul</div>
                    </div>
                    <div class="p-3 sm:p-3.5 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-xs text-center transition hover:bg-white/10">
                        <div class="text-xl sm:text-3xl font-heading font-black text-rose-400">100%</div>
                        <div class="text-[10px] sm:text-[11px] text-slate-400 font-semibold mt-0.5">Sekolah Ramah Anak</div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Interactive Showcase Card -->
            <div class="lg:col-span-5" data-aos="fade-left" data-aos-duration="900" data-aos-delay="200">
                <div class="relative mx-auto max-w-md lg:max-w-none">
                    <!-- Main Card -->
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-white/15 bg-slate-900 group">
                        <img src="assets/images/hero-gedung.jpg" 
                             alt="Gedung & Laboratorium Pembelajaran SD Lab UPI Tasikmalaya" 
                             class="w-full h-80 sm:h-96 object-cover object-center transform group-hover:scale-105 transition duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-navy-950 via-navy-950/40 to-transparent"></div>
                        
                        <div class="absolute bottom-0 inset-x-0 p-6 text-white">
                            <span class="inline-block px-3 py-1 rounded-full bg-upi-700 text-white text-[11px] font-black uppercase tracking-wider mb-2">
                                Kampus UPI Dadaha
                            </span>
                            <h3 class="text-lg sm:text-xl font-heading font-bold text-white">Laboratorium Pedagogik Percontohan</h3>
                            <p class="text-xs text-slate-300 mt-1 leading-relaxed">
                                Ruang belajar modern berfasilitas AC & multimedia interaktif, mengintegrasikan riset pembelajaran dosen PGSD UPI.
                            </p>
                        </div>
                    </div>

                    <!-- Floating Badge 1: UPI Affiliation -->
                    <div class="absolute -top-4 -left-4 bg-white text-slate-900 p-3.5 rounded-2xl shadow-2xl border border-slate-100 flex items-center gap-3 hidden sm:flex animate-float">
                        <div class="w-10 h-10 rounded-xl bg-upi-100 text-upi-800 flex items-center justify-center text-lg font-bold">
                            <i class="fa-solid fa-building-columns"></i>
                        </div>
                        <div>
                            <div class="text-[10px] font-bold uppercase text-upi-800 tracking-wider">Laboratorium Resmi</div>
                            <div class="text-xs font-black text-slate-900">Universitas Pendidikan Indonesia</div>
                        </div>
                    </div>

                    <!-- Floating Badge 2: Outdoor Study -->
                    <div class="absolute -bottom-5 -right-4 bg-navy-900 text-white p-3.5 rounded-2xl shadow-2xl border border-white/15 flex items-center gap-3 hidden sm:flex">
                        <div class="w-10 h-10 rounded-xl bg-amber-400 text-slate-950 flex items-center justify-center text-lg font-bold">
                            <i class="fa-solid fa-leaf"></i>
                        </div>
                        <div>
                            <div class="text-[10px] font-bold uppercase text-amber-400">Program Khusus</div>
                            <div class="text-xs font-black text-white">Pengenalan Lingkungan (Pengling)</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Running Announcement Ticker -->
<section class="bg-gradient-to-r from-upi-900 via-upi-800 to-upi-900 text-white py-2.5 px-4 border-b border-upi-950">
    <div class="max-w-7xl mx-auto flex items-center gap-3 text-xs sm:text-sm font-semibold">
        <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-amber-400 text-slate-950 text-xs uppercase font-black flex-shrink-0">
            <i class="fa-solid fa-bullhorn text-slate-950"></i> Warta Utama
        </span>
        <div class="truncate flex-1">
            <marquee behavior="scroll" direction="left" scrollamount="6">
                📢 Penerimaan Peserta Didik Baru (PPDB) Gelombang 1 Tahun Ajaran 2026/2027 SD Laboratorium UPI Kampus Tasikmalaya Resmi Dibuka! Kuota kelas terbatas untuk menjamin rasio ideal interaksi guru dan siswa. Konsultasi langsung ke WhatsApp Panitia di 0852-2028-4474.
            </marquee>
        </div>
        <a href="ppdb.php" class="hidden sm:inline-flex items-center gap-1 text-xs font-black text-amber-300 hover:text-white flex-shrink-0">
            Daftar Sekarang <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>
</section>

<!-- Keunggulan Spesifik Sekolah Laboratorium UPI -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-14" data-aos="fade-up">
            <span class="text-upi-800 text-xs font-black uppercase tracking-widest bg-upi-50 px-3 py-1 rounded-full border border-upi-200">
                Kekhasan Laboratorium Percontohan
            </span>
            <h2 class="text-3xl sm:text-4xl font-heading font-black text-slate-900 mt-3">
                Mengapa SD Laboratorium UPI Berbeda?
            </h2>
            <p class="text-slate-600 text-sm sm:text-base mt-2">
                Bukan sekadar sekolah dasar biasa, kami merupakan pusat diseminasi inovasi pedagogik yang didukung langsung oleh para pakar pendidikan Universitas Pendidikan Indonesia.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Feature 1: Riset & Lab PGSD UPI -->
            <div data-aos="fade-up" data-aos-delay="100" class="bg-slate-50 rounded-3xl p-7 border border-slate-200/80 academic-card flex flex-col justify-between">
                <div>
                    <div class="w-14 h-14 rounded-2xl bg-upi-100 text-upi-800 flex items-center justify-center text-2xl mb-5 shadow-xs">
                        <i class="fa-solid fa-microscope"></i>
                    </div>
                    <h3 class="text-lg font-heading font-bold text-slate-900 mb-2">Pusat Riset Pedagogik UPI</h3>
                    <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                        Metode dan media belajar diuji coba bersama dosen peneliti Prodi PGSD UPI, memastikan materi ajar selalu relevan, mutakhir, dan berstandar ilmiah.
                    </p>
                </div>
                <div class="mt-5 pt-4 border-t border-slate-200/60 text-[11px] font-bold text-upi-800 flex items-center gap-1">
                    <span>Supervisi Dosen UPI</span> <i class="fa-solid fa-check text-emerald-600"></i>
                </div>
            </div>

            <!-- Feature 2: Outdoor Study Pengling -->
            <div data-aos="fade-up" data-aos-delay="200" class="bg-slate-50 rounded-3xl p-7 border border-slate-200/80 academic-card flex flex-col justify-between">
                <div>
                    <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-800 flex items-center justify-center text-2xl mb-5 shadow-xs">
                        <i class="fa-solid fa-compass"></i>
                    </div>
                    <h3 class="text-lg font-heading font-bold text-slate-900 mb-2">Program Pengling Khas</h3>
                    <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                        Pengenalan Lingkungan berkala ke alam terbuka, situs budaya Sunda (Kampung Naga), dan laboratorium industri melatih nalar saintifik anak secara langsung.
                    </p>
                </div>
                <div class="mt-5 pt-4 border-t border-slate-200/60 text-[11px] font-bold text-emerald-700 flex items-center gap-1">
                    <span>Eksplorasi Lapangan</span> <i class="fa-solid fa-check text-emerald-600"></i>
                </div>
            </div>

            <!-- Feature 3: Coding & Komputasi Cilik -->
            <div data-aos="fade-up" data-aos-delay="300" class="bg-slate-50 rounded-3xl p-7 border border-slate-200/80 academic-card flex flex-col justify-between">
                <div>
                    <div class="w-14 h-14 rounded-2xl bg-cyan-100 text-cyan-800 flex items-center justify-center text-2xl mb-5 shadow-xs">
                        <i class="fa-solid fa-code"></i>
                    </div>
                    <h3 class="text-lg font-heading font-bold text-slate-900 mb-2">Coding Cilik & Sains TIK</h3>
                    <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                        Siswa dikenalkan pada logika algoritma visual (Scratch) dan dasar robotika di laboratorium komputer modern untuk membekali kecakapan digital abad 21.
                    </p>
                </div>
                <div class="mt-5 pt-4 border-t border-slate-200/60 text-[11px] font-bold text-cyan-700 flex items-center gap-1">
                    <span>Literasi Komputasi</span> <i class="fa-solid fa-check text-emerald-600"></i>
                </div>
            </div>

            <!-- Feature 4: Karakter & Budi Pekerti Berimbang -->
            <div data-aos="fade-up" data-aos-delay="400" class="bg-slate-50 rounded-3xl p-7 border border-slate-200/80 academic-card flex flex-col justify-between">
                <div>
                    <div class="w-14 h-14 rounded-2xl bg-amber-100 text-amber-800 flex items-center justify-center text-2xl mb-5 shadow-xs">
                        <i class="fa-solid fa-hands-holding-child"></i>
                    </div>
                    <h3 class="text-lg font-heading font-bold text-slate-900 mb-2">Karakter & Nilai Luhur</h3>
                    <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                        Pembiasaan adab harian, budaya 5S, bimbingan tartil Qur'an Juz 30, serta sholat dhuha berjamaah untuk keseimbangan spiritual dan intelektual anak.
                    </p>
                </div>
                <div class="mt-5 pt-4 border-t border-slate-200/60 text-[11px] font-bold text-amber-700 flex items-center gap-1">
                    <span>Spiritualitas Inklusif</span> <i class="fa-solid fa-check text-emerald-600"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sambutan Kepala Sekolah -->
<section class="py-16 bg-slate-100/70 border-y border-slate-200 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-3xl shadow-xl border border-slate-200/80 overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-12">
                <!-- Foto Pimpinan -->
                <div data-aos="fade-right" data-aos-duration="850" class="lg:col-span-5 bg-gradient-to-br from-upi-900 via-navy-900 to-slate-950 p-6 sm:p-12 flex flex-col items-center justify-center text-center text-white relative">
                    <div class="relative w-36 h-36 sm:w-56 sm:h-56 rounded-full overflow-hidden border-4 border-amber-400 shadow-2xl mb-4">
                        <img src="assets/images/kepala-sekolah.jpg" 
                             alt="Kepala Sekolah SD Lab UPI Tasikmalaya" 
                             class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-lg sm:text-2xl font-heading font-bold"><?= HEADMASTER_NAME ?></h3>
                    <p class="text-amber-400 text-xs sm:text-sm font-semibold mt-1"><?= HEADMASTER_TITLE ?></p>
                    <div class="mt-4 inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-xs text-slate-200 border border-white/20">
                        <i class="fa-solid fa-award text-amber-400"></i>
                        <span>Pendidik Bersertifikasi Profesi (Gr.)</span>
                    </div>
                </div>

                <!-- Teks Sambutan Pimpinan -->
                <div data-aos="fade-left" data-aos-duration="850" class="lg:col-span-7 p-6 sm:p-12 flex flex-col justify-center">
                    <span class="text-upi-800 text-xs font-black uppercase tracking-wider">Amanah Pimpinan</span>
                    <h2 class="text-2xl sm:text-3xl font-heading font-black text-slate-900 mt-2 mb-4">
                        Membangun Lingkungan Tumbuh yang Menginspirasi dan Menyenangkan
                    </h2>
                    
                    <div class="space-y-3.5 text-slate-600 text-sm sm:text-base leading-relaxed">
                        <p>
                            <em>Assalamu’alaikum Warahmatullahi Wabarakatuh,</em>
                        </p>
                        <p>
                            Selamat datang di portal resmi <strong>SD Laboratorium UPI Kampus Tasikmalaya</strong>. Sebagai perpanjangan komitmen Universitas Pendidikan Indonesia dalam mencerdaskan kehidupan bangsa, sekolah ini dirancang bukan sekadar ruang kelas, melainkan ekosistem eksplorasi yang kaya pengalaman bagi setiap anak.
                        </p>
                        <p>
                            Kami percaya setiap peserta didik memiliki keunikan bakat dan kecepatan berkembang yang berbeda. Melalui sinergi erat bersama dosen dan peneliti PGSD UPI, kami menghadirkan metodologi belajar aktif, berbasis proyek (*Project-Based Learning*), serta menanamkan nilai-nilai keagamaan dan budi pekerti luhur sejak dini.
                        </p>
                    </div>

                    <div class="pt-6 mt-6 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <p class="text-xs text-slate-400 uppercase font-semibold">Kepala Sekolah</p>
                            <p class="text-sm font-bold text-slate-900"><?= HEADMASTER_NAME ?></p>
                        </div>
                        <a href="profil.php" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-100 hover:bg-upi-50 text-upi-800 font-bold text-xs transition">
                            <span>Baca Profil Selengkapnya</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Program Unggulan Showcase (PjBL, Pengling, Tahfidz) -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-14" data-aos="fade-up">
            <span class="text-upi-800 text-xs font-black uppercase tracking-widest bg-upi-50 px-3 py-1 rounded-full border border-upi-200">
                Kurikulum Eksploratif
            </span>
            <h2 class="text-3xl sm:text-4xl font-heading font-black text-slate-900 mt-3">
                Program Kurikuler Unggulan
            </h2>
            <p class="text-slate-600 text-sm sm:text-base mt-2">
                Merangsang rasa ingin tahu ilmiah, kemampuan berpikir kritis, dan kreativitas kolaboratif siswa.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Program 1 -->
            <div data-aos="fade-up" data-aos-delay="100" class="rounded-3xl overflow-hidden border border-slate-200 bg-white shadow-sm hover:shadow-xl transition duration-300 flex flex-col group">
                <div class="relative h-52 overflow-hidden bg-slate-900">
                    <img src="assets/images/kegiatan-pengling.jpg" 
                         alt="Program Pengling SD Lab UPI" 
                         class="w-full h-full object-cover transform group-hover:scale-105 transition duration-500">
                    <span class="absolute top-4 left-4 bg-emerald-700 text-white text-[11px] font-bold px-3 py-1 rounded-full uppercase tracking-wider shadow-sm">
                        Outdoor Science
                    </span>
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl font-heading font-bold text-slate-900 mb-2 group-hover:text-upi-800 transition">
                            Pengenalan Lingkungan (Pengling)
                        </h3>
                        <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                            Aktivitas belajar di cagar alam, sentra kerajinan kearifan lokal Tasikmalaya, dan kebun percobaan untuk melatih observasi ilmiah langsung di alam nyata.
                        </p>
                    </div>
                    <a href="akademik.php#pengling" class="inline-flex items-center gap-1.5 text-upi-800 font-bold text-xs sm:text-sm mt-5 hover:underline">
                        Pelajari Program <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </div>

            <!-- Program 2 -->
            <div data-aos="fade-up" data-aos-delay="200" class="rounded-3xl overflow-hidden border border-slate-200 bg-white shadow-sm hover:shadow-xl transition duration-300 flex flex-col group">
                <div class="relative h-52 overflow-hidden bg-slate-900">
                    <img src="assets/images/kegiatan-pjbl.jpg" 
                         alt="PjBL & Fun Day SD Lab UPI" 
                         class="w-full h-full object-cover transform group-hover:scale-105 transition duration-500">
                    <span class="absolute top-4 left-4 bg-amber-500 text-slate-950 text-[11px] font-black px-3 py-1 rounded-full uppercase tracking-wider shadow-sm">
                        Kreativitas & Talent Day
                    </span>
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl font-heading font-bold text-slate-900 mb-2 group-hover:text-upi-800 transition">
                            Project-Based Learning (PjBL)
                        </h3>
                        <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                            Proyek kolaboratif anak menghasilkan produk sains mini, pameran seni, buku cerita cilik, dan latihan wirausaha pada acara tahunan Market Day.
                        </p>
                    </div>
                    <a href="akademik.php#pjbl" class="inline-flex items-center gap-1.5 text-upi-800 font-bold text-xs sm:text-sm mt-5 hover:underline">
                        Pelajari Program <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </div>

            <!-- Program 3 -->
            <div data-aos="fade-up" data-aos-delay="300" class="rounded-3xl overflow-hidden border border-slate-200 bg-white shadow-sm hover:shadow-xl transition duration-300 flex flex-col group">
                <div class="relative h-52 overflow-hidden bg-slate-900">
                    <img src="assets/images/lab-komputer.jpg" 
                         alt="Coding & Literasi Digital SD Lab UPI" 
                         class="w-full h-full object-cover transform group-hover:scale-105 transition duration-500">
                    <span class="absolute top-4 left-4 bg-cyan-700 text-white text-[11px] font-bold px-3 py-1 rounded-full uppercase tracking-wider shadow-sm">
                        Digital Literacy
                    </span>
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl font-heading font-bold text-slate-900 mb-2 group-hover:text-upi-800 transition">
                            Komputasi Cilik & Coding Dasar
                        </h3>
                        <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                            Pembelajaran komputer modern menggunakan perangkat lunak visual edukatif ramah anak guna melatih cara berpikir komputasional sejak usia dini.
                        </p>
                    </div>
                    <a href="fasilitas.php" class="inline-flex items-center gap-1.5 text-upi-800 font-bold text-xs sm:text-sm mt-5 hover:underline">
                        Pelajari Program <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Callout Pendaftaran PPDB 2026/2027 -->
<section class="py-14 bg-gradient-to-r from-upi-950 via-upi-900 to-navy-950 text-white relative overflow-hidden" data-aos="zoom-in" data-aos-duration="850">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="flex flex-col lg:flex-row items-center justify-between gap-8">
            <div class="space-y-3 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-amber-400 text-slate-950 text-xs font-black uppercase">
                    <i class="fa-solid fa-calendar-check"></i> Gelombang 1 Sedang Dibuka
                </div>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-heading font-black">
                    Daftarkan Putra-Putri Anda di SD Laboratorium UPI
                </h2>
                <p class="text-slate-300 text-xs sm:text-sm max-w-2xl leading-relaxed">
                    Kesempatan emas bergabung bersama sekolah percontohan terakreditasi A di lingkungan asri kawasan Dadaha Tasikmalaya. Pendaftaran dapat dilakukan secara mandiri dari smartphone Anda.
                </p>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-4 flex-shrink-0">
                <a href="ppdb.php" class="px-6 sm:px-7 py-3.5 rounded-full bg-amber-400 hover:bg-amber-500 text-slate-950 font-black text-xs sm:text-sm shadow-xl transition transform hover:scale-105">
                    <i class="fa-solid fa-file-pen mr-1.5"></i> Formulir PPDB
                </a>
                <a href="ppdb.php#simulasi-biaya" class="px-5 py-3.5 rounded-full bg-white/10 hover:bg-white/20 text-white font-bold text-xs sm:text-sm border border-white/20 backdrop-blur-sm transition">
                    <i class="fa-solid fa-calculator mr-1.5 text-amber-400"></i> Simulasi Biaya
                </a>
                <a href="kontak.php#school-tour" class="px-5 py-3.5 rounded-full bg-white/10 hover:bg-white/20 text-white font-bold text-xs sm:text-sm border border-white/20 backdrop-blur-sm transition">
                    <i class="fa-solid fa-compass mr-1.5 text-emerald-400"></i> School Tour
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Berita & Informasi Terkini -->
<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12 gap-4" data-aos="fade-up">
            <div>
                <span class="text-upi-800 text-xs font-black uppercase tracking-widest bg-upi-50 px-3 py-1 rounded-full border border-upi-200">
                    Informasi & Riset
                </span>
                <h2 class="text-3xl sm:text-4xl font-heading font-black text-slate-900 mt-3">
                    Warta Sekolah Terkini
                </h2>
            </div>
            <a href="berita.php" class="inline-flex items-center gap-2 text-upi-800 hover:text-upi-900 font-bold text-sm">
                Lihat Seluruh Berita <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php foreach ($newsList as $index => $item): ?>
            <article data-aos="fade-up" data-aos-delay="<?= ($index + 1) * 100 ?>" class="bg-white rounded-3xl overflow-hidden border border-slate-200 shadow-sm academic-card flex flex-col">
                <div class="relative h-52 overflow-hidden bg-slate-900">
                    <img src="<?= htmlspecialchars($item['thumbnail']) ?>" 
                         alt="<?= htmlspecialchars($item['title']) ?>" 
                         class="w-full h-full object-cover">
                    <span class="absolute top-4 left-4 bg-upi-800 text-white text-[11px] font-bold px-3 py-1 rounded-full shadow-md">
                        <?= htmlspecialchars($item['category']) ?>
                    </span>
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3 text-xs text-slate-400 mb-2">
                            <span><i class="fa-regular fa-calendar mr-1"></i> <?= date('d M Y', strtotime($item['date'])) ?></span>
                            <span>•</span>
                            <span><i class="fa-regular fa-user mr-1"></i> <?= htmlspecialchars($item['author']) ?></span>
                        </div>
                        <h3 class="text-base sm:text-lg font-heading font-bold text-slate-900 mb-2 line-clamp-2 hover:text-upi-800 transition">
                            <a href="berita-detail.php?slug=<?= urlencode($item['slug']) ?>">
                                <?= htmlspecialchars($item['title']) ?>
                            </a>
                        </h3>
                        <p class="text-slate-600 text-xs sm:text-sm line-clamp-3 mb-4 leading-relaxed">
                            <?= htmlspecialchars($item['summary']) ?>
                        </p>
                    </div>
                    <a href="berita-detail.php?slug=<?= urlencode($item['slug']) ?>" class="inline-flex items-center gap-1.5 text-upi-800 font-bold text-xs sm:text-sm hover:underline pt-3 border-t border-slate-100">
                        Baca Selengkapnya <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Testimoni Orang Tua & Mitra UPI -->
<section class="py-20 bg-white border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-14" data-aos="fade-up">
            <span class="text-upi-800 text-xs font-black uppercase tracking-widest bg-upi-50 px-3 py-1 rounded-full border border-upi-200">
                Suara Civitas & Orang Tua
            </span>
            <h2 class="text-3xl sm:text-4xl font-heading font-black text-slate-900 mt-3">
                Kepercayaan Keluarga Besar SD Lab UPI
            </h2>
            <p class="text-slate-600 text-sm sm:text-base mt-2">
                Amanah mendidik putra-putri bangsa kami jalankan dengan ketulusan hati, integritas akademik, dan kasih sayang.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php foreach ($testimonialsData as $index => $testi): ?>
            <div data-aos="fade-up" data-aos-delay="<?= ($index + 1) * 100 ?>" class="bg-slate-50 p-7 sm:p-8 rounded-3xl border border-slate-200/90 relative flex flex-col justify-between academic-card">
                <i class="fa-solid fa-quote-right text-3xl text-upi-100 absolute top-6 right-6"></i>
                <div class="mb-5">
                    <div class="flex items-center gap-1 text-amber-400 text-sm mb-3">
                        <?php for ($i = 0; $i < $testi['rating']; $i++): ?>
                            <i class="fa-solid fa-star"></i>
                        <?php endfor; ?>
                    </div>
                    <p class="text-slate-700 text-xs sm:text-sm italic leading-relaxed">
                        "<?= htmlspecialchars($testi['text']) ?>"
                    </p>
                </div>
                <div class="pt-4 border-t border-slate-200 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-upi-800 text-white font-bold flex items-center justify-center text-sm">
                        <?= strtoupper(substr($testi['name'], 0, 1)) ?>
                    </div>
                    <div>
                        <h4 class="text-xs sm:text-sm font-bold text-slate-900"><?= htmlspecialchars($testi['name']) ?></h4>
                        <p class="text-[11px] text-slate-500"><?= htmlspecialchars($testi['role']) ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
