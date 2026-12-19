<?php
// galeri.php
$pageTitle = 'Galeri Kegiatan Siswa';
require_once __DIR__ . '/includes/header.php';

$galleryItems = [
    [
        'title' => 'Praktikum Sains Interaktif & Riset PGSD UPI di Kelas Multimedia',
        'category' => 'pembelajaran',
        'category_label' => 'Pembelajaran Lab',
        'image' => 'assets/images/riset-pgsd-upi.jpg',
        'date' => 'Oktober 2026'
    ],
    [
        'title' => 'Eksplorasi Alam & Pengenalan Lingkungan Hidup (Pengling)',
        'category' => 'pengling',
        'category_label' => 'Pengling Outdoor',
        'image' => 'assets/images/kegiatan-pengling.jpg',
        'date' => 'Oktober 2026'
    ],
    [
        'title' => 'Keseruan Talent Day & Pameran Karya Siswa (PjBL)',
        'category' => 'pembelajaran',
        'category_label' => 'Kreativitas PjBL',
        'image' => 'assets/images/kegiatan-pjbl.jpg',
        'date' => 'September 2026'
    ],
    [
        'title' => 'Latihan Rutin Ekstrakurikuler Pramuka & Olahraga di Lapangan',
        'category' => 'ekskul',
        'category_label' => 'Ekstrakurikuler',
        'image' => 'assets/images/fasilitas-lapangan.jpg',
        'date' => 'September 2026'
    ],
    [
        'title' => 'Penganugerahan Medali Juara Olimpiade Siswa Berprestasi',
        'category' => 'prestasi',
        'category_label' => 'Prestasi Juara',
        'image' => 'assets/images/prestasi-olimpiade.jpg',
        'date' => 'Agustus 2026'
    ],
    [
        'title' => 'Pembinaan Karakter Islami & Tahfidzul Qur\'an Juz 30',
        'category' => 'pembelajaran',
        'category_label' => 'Spiritual IMTAQ',
        'image' => 'assets/images/guru-pai.jpg',
        'date' => 'Agustus 2026'
    ],
    [
        'title' => 'Praktikum Komputer & Pengenalan Logika Coding Cilik',
        'category' => 'ekskul',
        'category_label' => 'TIK & Coding',
        'image' => 'assets/images/lab-komputer.jpg',
        'date' => 'Juli 2026'
    ],
    [
        'title' => 'Edukasi Hidroponik & Cinta Lingkungan Green School Corner',
        'category' => 'pengling',
        'category_label' => 'Kearifan Lokal',
        'image' => 'assets/images/fasilitas-taman.jpg',
        'date' => 'Juli 2026'
    ]
];
?>

<!-- Banner Header -->
<section class="upi-hero-bg text-white py-16 relative overflow-hidden border-b border-slate-800">
    <div class="absolute inset-0 lab-grid-pattern opacity-40"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center" data-aos="fade-down" data-aos-duration="700">
        <span class="px-3.5 py-1 rounded-full bg-amber-400 text-slate-950 text-xs font-black uppercase tracking-wider">
            Dokumentasi & Portofolio
        </span>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-heading font-black mt-3">
            Galeri Kegiatan & Eksplorasi Siswa
        </h1>
        <p class="text-slate-300 text-sm sm:text-base max-w-2xl mx-auto mt-2 leading-relaxed">
            Potret keceriaan, semangat belajar sains, eksplorasi alam, dan karya inovatif anak-anak SD Laboratorium UPI Tasikmalaya.
        </p>
    </div>
</section>

<!-- Filter Buttons -->
<section class="py-5 sm:py-8 bg-slate-50 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" data-aos="fade-up">
        <div class="flex items-center justify-start sm:justify-center gap-2 overflow-x-auto no-scrollbar py-1">
            <button class="gallery-filter-btn px-4 sm:px-5 py-2 rounded-full text-xs font-bold bg-upi-800 text-white transition shadow-sm whitespace-nowrap" data-filter="all">
                Semua Foto
            </button>
            <button class="gallery-filter-btn px-4 sm:px-5 py-2 rounded-full text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 transition whitespace-nowrap" data-filter="pembelajaran">
                Pembelajaran Kelas
            </button>
            <button class="gallery-filter-btn px-4 sm:px-5 py-2 rounded-full text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 transition whitespace-nowrap" data-filter="pengling">
                Pengling Outdoor
            </button>
            <button class="gallery-filter-btn px-4 sm:px-5 py-2 rounded-full text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 transition whitespace-nowrap" data-filter="ekskul">
                Ekstrakurikuler
            </button>
            <button class="gallery-filter-btn px-4 sm:px-5 py-2 rounded-full text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 transition whitespace-nowrap" data-filter="prestasi">
                Prestasi Juara
            </button>
        </div>
    </div>
</section>

<!-- Gallery Grid -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($galleryItems as $index => $item): ?>
            <div data-aos="fade-up" data-aos-delay="<?= ($index + 1) * 75 ?>" 
                 class="gallery-card rounded-3xl overflow-hidden border border-slate-200 bg-white shadow-sm academic-card flex flex-col group cursor-pointer gallery-trigger" 
                 data-category="<?= htmlspecialchars($item['category']) ?>" 
                 data-src="<?= htmlspecialchars($item['image']) ?>" 
                 data-title="<?= htmlspecialchars($item['title']) ?>">
                
                <div class="relative h-56 overflow-hidden bg-slate-900">
                    <img src="<?= htmlspecialchars($item['image']) ?>" 
                         alt="<?= htmlspecialchars($item['title']) ?>" 
                         class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                    <div class="absolute inset-0 bg-slate-950/40 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center text-white">
                        <span class="w-12 h-12 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center text-lg">
                            <i class="fa-solid fa-magnifying-glass-plus"></i>
                        </span>
                    </div>
                    <span class="absolute top-3 left-3 bg-slate-950/80 text-white text-[11px] font-semibold px-2.5 py-0.5 rounded-full backdrop-blur-xs">
                        <?= htmlspecialchars($item['category_label']) ?>
                    </span>
                </div>
                <div class="p-4 flex-1 flex flex-col justify-between">
                    <h3 class="text-xs sm:text-sm font-heading font-bold text-slate-900 group-hover:text-upi-800 transition line-clamp-2">
                        <?= htmlspecialchars($item['title']) ?>
                    </h3>
                    <p class="text-[11px] text-slate-400 mt-2">
                        <i class="fa-regular fa-calendar mr-1"></i> <?= htmlspecialchars($item['date']) ?>
                    </p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
