<?php
// berita-detail.php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';
$article = getNewsBySlug($slug);

if (!$article) {
    header('Location: berita.php');
    exit;
}

$pageTitle = $article['title'];
$pageDesc = $article['summary'];
require_once __DIR__ . '/includes/header.php';

$recentNews = array_slice(getNewsList(), 0, 4);
$currentUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
?>

<!-- Breadcrumb -->
<div class="bg-slate-100 border-b border-slate-200 py-3">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex text-xs text-slate-500 gap-2 items-center">
            <a href="index.php" class="hover:text-upi-800">Beranda</a>
            <i class="fa-solid fa-chevron-right text-[10px]"></i>
            <a href="berita.php" class="hover:text-upi-800">Warta Sekolah</a>
            <i class="fa-solid fa-chevron-right text-[10px]"></i>
            <span class="text-slate-800 font-semibold truncate max-w-xs sm:max-w-md"><?= htmlspecialchars($article['title']) ?></span>
        </nav>
    </div>
</div>

<!-- Main Article Section -->
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            <!-- Left: Article Content -->
            <div class="lg:col-span-8">
                <!-- Meta Info -->
                <div class="flex flex-wrap items-center gap-3 mb-4">
                    <span class="px-3.5 py-1 rounded-full bg-upi-100 text-upi-800 text-xs font-bold uppercase tracking-wider">
                        <?= htmlspecialchars($article['category']) ?>
                    </span>
                    <span class="text-xs text-slate-400">
                        <i class="fa-regular fa-calendar mr-1"></i> <?= date('d F Y', strtotime($article['date'])) ?>
                    </span>
                    <span class="text-xs text-slate-400">
                        <i class="fa-regular fa-user mr-1"></i> Penulis: <strong><?= htmlspecialchars($article['author']) ?></strong>
                    </span>
                </div>

                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-heading font-black text-slate-900 leading-tight mb-6">
                    <?= htmlspecialchars($article['title']) ?>
                </h1>

                <!-- Article Thumbnail -->
                <div class="rounded-2xl sm:rounded-3xl overflow-hidden shadow-lg mb-8 border border-slate-200 bg-slate-900">
                    <img src="<?= htmlspecialchars($article['thumbnail']) ?>" 
                         alt="<?= htmlspecialchars($article['title']) ?>" 
                         class="w-full h-52 sm:h-80 lg:h-96 object-cover">
                </div>

                <!-- Article Body -->
                <div class="prose max-w-none text-slate-700 text-sm sm:text-base leading-relaxed space-y-4">
                    <?= $article['content'] ?>
                </div>

                <!-- Share Buttons -->
                <div class="mt-10 pt-6 border-t border-slate-200 flex flex-wrap items-center justify-between gap-4">
                    <span class="text-xs sm:text-sm font-bold text-slate-700">Bagikan Warta Ini:</span>
                    <div class="flex items-center gap-2">
                        <a href="https://wa.me/?text=<?= urlencode($article['title'] . ' ' . $currentUrl) ?>" target="_blank" 
                           class="px-4 py-2 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold flex items-center gap-1.5 transition">
                            <i class="fa-brands fa-whatsapp"></i> WhatsApp
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($currentUrl) ?>" target="_blank" 
                           class="px-4 py-2 rounded-full bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold flex items-center gap-1.5 transition">
                            <i class="fa-brands fa-facebook-f"></i> Facebook
                        </a>
                        <button onclick="navigator.clipboard.writeText(window.location.href); alert('Tautan berhasil disalin!');" 
                                class="px-4 py-2 rounded-full bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs font-bold flex items-center gap-1.5 transition">
                            <i class="fa-solid fa-link"></i> Salin Tautan
                        </button>
                    </div>
                </div>
            </div>

            <!-- Right Sidebar -->
            <div class="lg:col-span-4 space-y-8">
                <!-- PPDB Box -->
                <div class="p-6 rounded-3xl bg-gradient-to-br from-upi-950 via-upi-900 to-navy-950 text-white shadow-xl">
                    <span class="px-2.5 py-0.5 rounded-full bg-amber-400 text-slate-950 text-[11px] font-black uppercase">
                        PPDB 2026/2027
                    </span>
                    <h3 class="text-base sm:text-lg font-heading font-bold mt-2 mb-2">Pendaftaran Siswa Baru Dibuka!</h3>
                    <p class="text-xs text-slate-300 leading-relaxed mb-4">
                        Penerimaan Peserta Didik Baru SD Laboratorium UPI Kampus Tasikmalaya. Kuota kelas terbatas!
                    </p>
                    <a href="ppdb.php" class="block w-full py-3 px-4 rounded-2xl bg-amber-400 hover:bg-amber-500 text-slate-950 font-bold text-center text-xs transition shadow-md">
                        Daftar PPDB Online Sekarang
                    </a>
                </div>

                <!-- Recent News Widget -->
                <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200">
                    <h3 class="text-base font-heading font-bold text-slate-900 mb-4 pb-2 border-b border-slate-200 flex items-center gap-2">
                        <i class="fa-solid fa-newspaper text-upi-700"></i> Warta Terbaru Lainnya
                    </h3>
                    <div class="space-y-4">
                        <?php foreach ($recentNews as $recent): ?>
                            <?php if ($recent['slug'] !== $article['slug']): ?>
                            <a href="berita-detail.php?slug=<?= urlencode($recent['slug']) ?>" class="group flex gap-3 items-center">
                                <img src="<?= htmlspecialchars($recent['thumbnail']) ?>" class="w-16 h-16 rounded-xl object-cover flex-shrink-0">
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-xs font-heading font-bold text-slate-800 group-hover:text-upi-800 transition line-clamp-2">
                                        <?= htmlspecialchars($recent['title']) ?>
                                    </h4>
                                    <p class="text-[11px] text-slate-400 mt-1">
                                        <?= date('d M Y', strtotime($recent['date'])) ?>
                                    </p>
                                </div>
                            </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Kontak Bantuan -->
                <div class="bg-upi-50/70 p-6 rounded-3xl border border-upi-200">
                    <h4 class="font-heading font-bold text-sm text-upi-900 mb-1">Pertanyaan Seputar Sekolah?</h4>
                    <p class="text-xs text-upi-800 leading-relaxed mb-3">
                        Tim humas kami siap menjawab pertanyaan Ayah/Bunda seputar layanan pendidikan sekolah.
                    </p>
                    <a href="https://wa.me/<?= SCHOOL_WA ?>" target="_blank" class="inline-flex items-center gap-2 text-xs font-bold text-emerald-700 hover:underline">
                        <i class="fa-brands fa-whatsapp text-base"></i> Hubungi WhatsApp (<?= SCHOOL_WA_DISPLAY ?>)
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
