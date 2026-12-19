<?php
// berita.php
$pageTitle = 'Warta & Pengumuman Sekolah';
require_once __DIR__ . '/includes/header.php';

$allNews = getNewsList();
$searchQuery = isset($_GET['q']) ? trim($_GET['q']) : '';
$selectedCategory = isset($_GET['cat']) ? trim($_GET['cat']) : '';

$filteredNews = array_filter($allNews, function($item) use ($searchQuery, $selectedCategory) {
    $matchesSearch = empty($searchQuery) || 
        stripos($item['title'], $searchQuery) !== false || 
        stripos($item['summary'], $searchQuery) !== false;
    $matchesCategory = empty($selectedCategory) || 
        strcasecmp($item['category'], $selectedCategory) === 0;
    return $matchesSearch && $matchesCategory;
});
?>

<!-- Banner Header -->
<section class="upi-hero-bg text-white py-16 relative overflow-hidden border-b border-slate-800">
    <div class="absolute inset-0 lab-grid-pattern opacity-40"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <span class="px-3.5 py-1 rounded-full bg-amber-400 text-slate-950 text-xs font-black uppercase tracking-wider">
            Publikasi & Agenda Resmi
        </span>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-heading font-black mt-3">
            Warta & Riset Sekolah
        </h1>
        <p class="text-slate-300 text-sm sm:text-base max-w-2xl mx-auto mt-2 leading-relaxed">
            Informasi terkini mengenai kegiatan riset kolaboratif, pengumuman akademik, dan prestasi peserta didik SD Laboratorium UPI.
        </p>
    </div>
</section>

<!-- Search & Filter Bar -->
<section class="py-6 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form method="GET" action="berita.php" class="flex flex-col md:flex-row items-center justify-between gap-4">
            <!-- Search Box -->
            <div class="relative w-full md:w-96">
                <input type="text" name="q" value="<?= htmlspecialchars($searchQuery) ?>" 
                       placeholder="Cari warta atau pengumuman..." 
                       class="w-full pl-10 pr-4 py-2.5 rounded-full border border-slate-300 focus:outline-none focus:ring-2 focus:ring-upi-700 text-xs sm:text-sm">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3.5 text-slate-400 text-xs"></i>
            </div>

            <!-- Category Pills -->
            <div class="flex items-center gap-2 w-full md:w-auto overflow-x-auto no-scrollbar py-1">
                <a href="berita.php" class="px-3.5 py-1.5 rounded-full text-xs font-bold transition whitespace-nowrap flex-shrink-0 <?= empty($selectedCategory) ? 'bg-upi-800 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' ?>">
                    Semua
                </a>
                <a href="berita.php?cat=Pengumuman" class="px-3.5 py-1.5 rounded-full text-xs font-bold transition whitespace-nowrap flex-shrink-0 <?= ($selectedCategory === 'Pengumuman') ? 'bg-upi-800 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' ?>">
                    Pengumuman
                </a>
                <a href="berita.php?cat=Kegiatan" class="px-3.5 py-1.5 rounded-full text-xs font-bold transition whitespace-nowrap flex-shrink-0 <?= ($selectedCategory === 'Kegiatan') ? 'bg-upi-800 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' ?>">
                    Kegiatan
                </a>
                <a href="berita.php?cat=Prestasi" class="px-3.5 py-1.5 rounded-full text-xs font-bold transition whitespace-nowrap flex-shrink-0 <?= ($selectedCategory === 'Prestasi') ? 'bg-upi-800 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' ?>">
                    Prestasi
                </a>
                <a href="berita.php?cat=Akademik" class="px-3.5 py-1.5 rounded-full text-xs font-bold transition whitespace-nowrap flex-shrink-0 <?= ($selectedCategory === 'Akademik') ? 'bg-upi-800 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' ?>">
                    Akademik
                </a>
            </div>
        </form>
    </div>
</section>

<!-- News Content Grid -->
<section class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php if (empty($filteredNews)): ?>
            <div class="text-center py-16 bg-white rounded-3xl border border-slate-200 p-8">
                <i class="fa-regular fa-newspaper text-5xl text-slate-300 mb-4"></i>
                <h3 class="text-lg font-heading font-bold text-slate-800">Tidak ada artikel yang cocok</h3>
                <p class="text-xs text-slate-500 mt-1">Gunakan kata kunci pencarian yang lain atau pilih kategori lain.</p>
                <a href="berita.php" class="mt-4 inline-flex items-center gap-2 px-5 py-2 rounded-full bg-upi-800 text-white text-xs font-bold">
                    Tampilkan Semua Warta
                </a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($filteredNews as $item): ?>
                <article class="bg-white rounded-3xl overflow-hidden border border-slate-200 shadow-sm academic-card flex flex-col">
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
                            <h3 class="text-base font-heading font-bold text-slate-900 mb-2 line-clamp-2 hover:text-upi-800 transition">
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
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
