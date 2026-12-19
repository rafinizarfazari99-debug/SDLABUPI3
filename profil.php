<?php
// profil.php
$pageTitle = 'Profil Sekolah';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Banner Header -->
<section class="upi-hero-bg text-white py-16 relative overflow-hidden border-b border-slate-800">
    <div class="absolute inset-0 lab-grid-pattern opacity-40"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center" data-aos="fade-down" data-aos-duration="700">
        <span class="px-3.5 py-1 rounded-full bg-amber-400 text-slate-950 text-xs font-black uppercase tracking-wider">
            Identitas & Landasan Lembaga
        </span>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-heading font-black mt-3">
            Profil SD Laboratorium UPI Tasikmalaya
        </h1>
        <p class="text-slate-300 text-sm sm:text-base max-w-2xl mx-auto mt-2 leading-relaxed">
            Mengenal lebih dekat Sekolah Laboratorium Percontohan di bawah naungan Universitas Pendidikan Indonesia (UPI) Kampus Tasikmalaya.
        </p>
    </div>
</section>

<!-- Sub Navigation Quick Jump -->
<div class="sticky top-16 sm:top-20 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200 py-2.5 shadow-xs">
    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 flex items-center justify-start md:justify-center gap-2 sm:gap-4 text-xs font-semibold overflow-x-auto no-scrollbar scroll-smooth">
        <a href="#sambutan" class="px-3.5 py-1.5 rounded-full bg-slate-100 hover:bg-upi-50 text-slate-700 hover:text-upi-800 flex items-center gap-1.5 whitespace-nowrap transition font-bold text-xs">
            <i class="fa-solid fa-user-tie text-upi-700"></i> Sambutan
        </a>
        <a href="#visi-misi" class="px-3.5 py-1.5 rounded-full bg-slate-100 hover:bg-upi-50 text-slate-700 hover:text-upi-800 flex items-center gap-1.5 whitespace-nowrap transition font-bold text-xs">
            <i class="fa-solid fa-bullseye text-upi-700"></i> Visi & Misi
        </a>
        <a href="#sejarah" class="px-3.5 py-1.5 rounded-full bg-slate-100 hover:bg-upi-50 text-slate-700 hover:text-upi-800 flex items-center gap-1.5 whitespace-nowrap transition font-bold text-xs">
            <i class="fa-solid fa-landmark text-upi-700"></i> Sejarah
        </a>
        <a href="#guru" class="px-3.5 py-1.5 rounded-full bg-slate-100 hover:bg-upi-50 text-slate-700 hover:text-upi-800 flex items-center gap-1.5 whitespace-nowrap transition font-bold text-xs">
            <i class="fa-solid fa-chalkboard-user text-upi-700"></i> Dewan Guru
        </a>
        <a href="#struktur" class="px-3.5 py-1.5 rounded-full bg-slate-100 hover:bg-upi-50 text-slate-700 hover:text-upi-800 flex items-center gap-1.5 whitespace-nowrap transition font-bold text-xs">
            <i class="fa-solid fa-sitemap text-upi-700"></i> Struktur
        </a>
    </div>
</div>

<!-- Sambutan Kepala Sekolah -->
<section id="sambutan" class="py-16 bg-white scroll-mt-32 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-5 text-center" data-aos="fade-right" data-aos-duration="850">
                <div class="relative inline-block">
                    <div class="w-64 h-64 sm:w-72 sm:h-72 rounded-3xl overflow-hidden shadow-2xl border-4 border-amber-400 mx-auto bg-slate-900">
                        <img src="assets/images/kepala-sekolah.jpg" 
                             alt="Kepala Sekolah SD Lab UPI Tasikmalaya" 
                             class="w-full h-full object-cover">
                    </div>
                    <div class="mt-4">
                        <h3 class="text-xl font-heading font-black text-slate-900"><?= HEADMASTER_NAME ?></h3>
                        <p class="text-upi-800 text-sm font-bold"><?= HEADMASTER_TITLE ?></p>
                        <p class="text-xs text-slate-400 mt-0.5">NPSN: <?= SCHOOL_NPSN ?> • Akreditasi A</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 space-y-4 text-slate-600 text-sm sm:text-base leading-relaxed" data-aos="fade-left" data-aos-duration="850">
                <span class="text-upi-800 text-xs font-black uppercase tracking-wider bg-upi-50 px-3 py-1 rounded-full border border-upi-200">
                    Sambutan Pimpinan
                </span>
                <h2 class="text-2xl sm:text-3xl font-heading font-black text-slate-900">
                    Menyiapkan Generasi Berkarakter Luhur dan Berdaya Saing Global
                </h2>
                <p>
                    <em>Bismillaahirrahmaanirrahiim,</em>
                </p>
                <p>
                    Segala puji dan syukur senantiasa kita panjatkan ke hadirat Allah SWT. SD Laboratorium UPI Kampus Tasikmalaya hadir sebagai percontohan nasional dalam mengimplementasikan kurikulum inovatif, riset pembelajaran mutakhir, serta pembiasaan karakter peserta didik berbasis kearifan lokal Sunda dan nilai-nilai religius.
                </p>
                <p>
                    Didukung sinergi keilmuan dosen Program Studi PGSD UPI, kami berkomitmen menghadirkan pengalaman belajar yang <strong>ramah anak, eksploratif, dan menantang daya kreasi anak</strong>. Setiap siswa dirangkul untuk menemukan potensi terbaiknya melalui kurikulum yang adaptif dan guru yang penuh kasih sayang.
                </p>
                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <div>
                        <p class="font-bold text-slate-900"><?= HEADMASTER_NAME ?></p>
                        <p class="text-xs text-slate-500">Kepala SD Laboratorium UPI Kampus Tasikmalaya</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Visi, Misi & Budaya Sekolah -->
<section id="visi-misi" class="py-16 bg-slate-50 border-y border-slate-200 scroll-mt-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12" data-aos="fade-up">
            <span class="text-upi-800 text-xs font-black uppercase tracking-widest bg-upi-100/60 px-3 py-1 rounded-full border border-upi-200">
                Landasan Filosofis
            </span>
            <h2 class="text-2xl sm:text-3xl font-heading font-extrabold text-slate-900 mt-2">
                Visi, Misi & Budaya 5S
            </h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Visi Card -->
            <div data-aos="fade-up" data-aos-delay="100" class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center text-xl mb-4 font-bold shadow-xs">
                        <i class="fa-solid fa-eye"></i>
                    </div>
                    <h3 class="text-xl font-heading font-black text-slate-900 mb-3">Visi Sekolah</h3>
                    <blockquote class="text-slate-700 text-base sm:text-lg italic font-medium p-5 rounded-2xl bg-amber-50/70 border-l-4 border-amber-500 leading-relaxed">
                        "Terdepan dalam inovasi, layanan pendidikan, dan pembelajaran tingkat nasional dan regional. Menjadi Sekolah Dasar modern yang unggul berbasis kearifan lokal dan lingkungan hidup."
                    </blockquote>
                </div>
                <div class="mt-6 pt-6 border-t border-slate-100 text-xs text-slate-500 flex items-center gap-2">
                    <i class="fa-solid fa-check-circle text-emerald-600"></i>
                    <span>Terintegrasi dengan Visi Utama Sekolah Laboratorium UPI</span>
                </div>
            </div>

            <!-- Misi Card -->
            <div data-aos="fade-up" data-aos-delay="200" class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm">
                <div class="w-12 h-12 rounded-2xl bg-upi-100 text-upi-800 flex items-center justify-center text-xl mb-4 font-bold shadow-xs">
                    <i class="fa-solid fa-bullseye"></i>
                </div>
                <h3 class="text-xl font-heading font-black text-slate-900 mb-4">Misi Sekolah</h3>
                <ul class="space-y-3.5 text-xs sm:text-sm text-slate-600">
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-upi-800 text-white text-xs font-bold flex items-center justify-center flex-shrink-0 mt-0.5">1</span>
                        <span>Menciptakan lingkungan pendidikan yang inovatif berbasis kompetensi, IMTAQ, IPTEK, kearifan lokal, serta peduli lingkungan hidup.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-upi-800 text-white text-xs font-bold flex items-center justify-center flex-shrink-0 mt-0.5">2</span>
                        <span>Mengembangkan program pembelajaran holistik yang membina kecerdasan spiritual, intelektual, dan emosional secara seimbang.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-upi-800 text-white text-xs font-bold flex items-center justify-center flex-shrink-0 mt-0.5">3</span>
                        <span>Mengembangkan konsep, riset, serta praktik pembelajaran kolaboratif bersama dosen dan mahasiswa calon guru PGSD UPI.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-upi-800 text-white text-xs font-bold flex items-center justify-center flex-shrink-0 mt-0.5">4</span>
                        <span>Melatih keterampilan dasar peserta didik dengan model layanan pendidikan yang kreatif, efektif, menyenangkan, dan ramah anak.</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- 5S Character Building -->
        <div data-aos="fade-up" data-aos-delay="300" class="mt-8 bg-gradient-to-r from-upi-950 via-upi-900 to-navy-950 text-white rounded-3xl p-6 sm:p-8 border border-white/10">
            <h4 class="text-center text-xs font-black uppercase tracking-widest text-amber-400 mb-4">
                Budaya Pembiasaan Karakter Sehari-Hari (5S)
            </h4>
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 text-center">
                <div class="p-3.5 rounded-2xl bg-white/5 border border-white/10">
                    <div class="text-2xl mb-1">😊</div>
                    <div class="font-bold text-sm">Senyum</div>
                </div>
                <div class="p-3.5 rounded-2xl bg-white/5 border border-white/10">
                    <div class="text-2xl mb-1">🤝</div>
                    <div class="font-bold text-sm">Salam</div>
                </div>
                <div class="p-3.5 rounded-2xl bg-white/5 border border-white/10">
                    <div class="text-2xl mb-1">👋</div>
                    <div class="font-bold text-sm">Sapa</div>
                </div>
                <div class="p-3.5 rounded-2xl bg-white/5 border border-white/10">
                    <div class="text-2xl mb-1">🙏</div>
                    <div class="font-bold text-sm">Sopan</div>
                </div>
                <div class="col-span-2 sm:col-span-1 p-3.5 rounded-2xl bg-white/5 border border-white/10">
                    <div class="text-2xl mb-1">✨</div>
                    <div class="font-bold text-sm">Santun</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sejarah & Identitas Sekolah -->
<section id="sejarah" class="py-16 bg-white scroll-mt-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            <!-- Left: Sejarah Singkat -->
            <div class="lg:col-span-7 space-y-4 text-slate-600 text-sm sm:text-base leading-relaxed" data-aos="fade-right">
                <span class="text-upi-800 text-xs font-black uppercase tracking-wider bg-upi-50 px-3 py-1 rounded-full border border-upi-200">
                    Histori & Peran
                </span>
                <h2 class="text-2xl sm:text-3xl font-heading font-black text-slate-900">
                    Sekolah Laboratorium Kependidikan di Priangan Timur
                </h2>
                <p>
                    SD Laboratorium UPI Kampus Tasikmalaya didirikan sebagai wujud nyata peran Universitas Pendidikan Indonesia (UPI) dalam mempelopori inovasi pendidikan dasar berkualitas di Priangan Timur. Berlokasi strategis di kawasan pendidikan Dadaha, sekolah ini berdampingan langsung dengan gedung UPI Kampus Tasikmalaya.
                </p>
                <p>
                    Fungsi utamanya adalah sebagai wahana pembelajaran unggul bagi masyarakat sekaligus laboratorium penelitian terapan bagi dosen dan mahasiswa calon guru PGSD UPI. Dengan kurikulum saintifik berbasis lingkungan hidup, sekolah ini telah meraih <strong>Akreditasi A (Unggul)</strong> serta menorehkan prestasi gemilang di bidang sains, olimpiade, seni tari daerah, dan keagamaan.
                </p>
            </div>

            <!-- Right: Data Pokok Sekolah -->
            <div class="lg:col-span-5" data-aos="fade-left">
                <div class="bg-slate-50 rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-sm">
                    <h3 class="text-base font-heading font-bold text-slate-900 mb-4 pb-2 border-b border-slate-200 flex items-center gap-2">
                        <i class="fa-solid fa-id-card text-upi-700"></i> Data Legalitas Sekolah
                    </h3>
                    <dl class="space-y-2.5 text-xs sm:text-sm">
                        <div class="flex justify-between py-1 border-b border-slate-100">
                            <dt class="text-slate-500">Nama Lembaga</dt>
                            <dd class="font-bold text-slate-800 text-right"><?= SCHOOL_NAME ?></dd>
                        </div>
                        <div class="flex justify-between py-1 border-b border-slate-100">
                            <dt class="text-slate-500">Nomor Pokok (NPSN)</dt>
                            <dd class="font-mono font-bold text-upi-800"><?= SCHOOL_NPSN ?></dd>
                        </div>
                        <div class="flex justify-between py-1 border-b border-slate-100">
                            <dt class="text-slate-500">Akreditasi BAN-S/M</dt>
                            <dd class="font-extrabold text-amber-600"><?= SCHOOL_AKREDITASI ?></dd>
                        </div>
                        <div class="flex justify-between py-1 border-b border-slate-100">
                            <dt class="text-slate-500">Induk Naungan</dt>
                            <dd class="font-semibold text-slate-800">Universitas Pendidikan Indonesia</dd>
                        </div>
                        <div class="flex justify-between py-1 border-b border-slate-100">
                            <dt class="text-slate-500">Kepala Sekolah</dt>
                            <dd class="font-bold text-slate-800"><?= HEADMASTER_NAME ?></dd>
                        </div>
                        <div class="pt-2">
                            <dt class="text-slate-500 mb-1">Alamat Resmi</dt>
                            <dd class="text-slate-800 font-medium leading-relaxed"><?= SCHOOL_ADDRESS ?></dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pendidik & Tenaga Kependidikan -->
<section id="guru" class="py-16 bg-slate-50 border-t border-slate-200 scroll-mt-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12" data-aos="fade-up">
            <span class="text-upi-800 text-xs font-black uppercase tracking-widest bg-upi-100/60 px-3 py-1 rounded-full border border-upi-200">
                Pendidik Berkompetensi
            </span>
            <h2 class="text-2xl sm:text-3xl font-heading font-extrabold text-slate-900 mt-2">
                Dewan Guru & Tenaga Kependidikan
            </h2>
            <p class="text-slate-600 text-sm mt-1">
                Seluruh guru berlatar belakang sarjana/magister kependidikan, memegang sertifikat pendidik profesional (Gr.), dan terlatih dalam pedagogik ramah anak.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($teachersData as $index => $t): ?>
            <div data-aos="fade-up" data-aos-delay="<?= ($index + 1) * 100 ?>" class="bg-white rounded-3xl overflow-hidden border border-slate-200 shadow-sm academic-card flex flex-col">
                <div class="relative h-64 overflow-hidden bg-slate-900">
                    <img src="<?= htmlspecialchars($t['photo']) ?>" 
                         alt="<?= htmlspecialchars($t['name']) ?>" 
                         class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/20 to-transparent"></div>
                    <div class="absolute bottom-3 left-4 right-4 text-white">
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-upi-700 text-amber-300 text-[11px] font-bold uppercase tracking-wider mb-1">
                            <?= htmlspecialchars($t['role']) ?>
                        </span>
                        <h4 class="text-base font-heading font-bold leading-snug"><?= htmlspecialchars($t['name']) ?></h4>
                    </div>
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <p class="text-xs text-slate-400 mb-2">
                        <i class="fa-solid fa-id-badge mr-1 text-upi-700"></i> NIP: <?= htmlspecialchars($t['nip']) ?>
                    </p>
                    <p class="text-slate-600 text-xs sm:text-sm leading-relaxed flex-1">
                        <?= htmlspecialchars($t['desc']) ?>
                    </p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Tata Kelola Struktur -->
<section id="struktur" class="py-16 bg-white border-t border-slate-200 scroll-mt-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-10" data-aos="fade-up">
            <span class="text-upi-800 text-xs font-black uppercase tracking-widest bg-upi-50 px-3 py-1 rounded-full border border-upi-200">
                Tata Kelola Universitas
            </span>
            <h2 class="text-2xl sm:text-3xl font-heading font-extrabold text-slate-900 mt-2">
                Struktur Organisasi & Pembina Lembaga
            </h2>
        </div>

        <div class="max-w-3xl mx-auto space-y-4" data-aos="zoom-in" data-aos-duration="700">
            <div class="p-4 rounded-2xl bg-navy-950 text-white text-center font-bold text-sm sm:text-base border border-slate-800 shadow-md">
                Rektor Universitas Pendidikan Indonesia & Direktur UPI Kampus Tasikmalaya
                <div class="text-xs text-amber-400 font-normal mt-0.5">Pembina Utama & Penjamin Mutu Laboratorium</div>
            </div>

            <div class="flex justify-center"><i class="fa-solid fa-arrow-down text-slate-400"></i></div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="p-4 rounded-2xl bg-amber-500 text-slate-950 text-center font-bold text-sm border border-amber-600 shadow-sm">
                    Komite Sekolah
                    <div class="text-xs text-slate-900 font-normal mt-0.5">Perwakilan Orang Tua & Mitra Komunitas</div>
                </div>
                <div class="p-4 rounded-2xl bg-upi-800 text-white text-center font-bold text-sm border border-upi-900 shadow-sm">
                    Kepala Sekolah
                    <div class="text-xs text-amber-300 font-normal mt-0.5"><?= HEADMASTER_NAME ?></div>
                </div>
            </div>

            <div class="flex justify-center"><i class="fa-solid fa-arrow-down text-slate-400"></i></div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-center text-xs">
                    <div class="font-bold text-slate-900">Bidang Kurikulum & Riset</div>
                    <div class="text-slate-500 mt-0.5">Kurikulum Merdeka & Riset PGSD</div>
                </div>
                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-center text-xs">
                    <div class="font-bold text-slate-900">Bidang Kesiswaan & Ekskul</div>
                    <div class="text-slate-500 mt-0.5">Karakter, Disiplin & Prestasi</div>
                </div>
                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-center text-xs">
                    <div class="font-bold text-slate-900">Sarpras & Humas PPDB</div>
                    <div class="text-slate-500 mt-0.5">Fasilitas Kampus Dadaha</div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
