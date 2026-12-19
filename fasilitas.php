<?php
// fasilitas.php
$pageTitle = 'Fasilitas Laboratorium & Sarana';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Banner Header -->
<section class="upi-hero-bg text-white py-16 relative overflow-hidden border-b border-slate-800">
    <div class="absolute inset-0 lab-grid-pattern opacity-40"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center" data-aos="fade-down" data-aos-duration="700">
        <span class="px-3.5 py-1 rounded-full bg-amber-400 text-slate-950 text-xs font-black uppercase tracking-wider">
            Sarana & Prasarana Kampus
        </span>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-heading font-black mt-3">
            Fasilitas SD Laboratorium UPI Tasikmalaya
        </h1>
        <p class="text-slate-300 text-sm sm:text-base max-w-2xl mx-auto mt-2 leading-relaxed">
            Terintegrasi dengan kampus Universitas Pendidikan Indonesia di kawasan pendidikan Dadaha, dilengkapi sarana multimedia berstandar modern.
        </p>
    </div>
</section>

<!-- Fasilitas Grid Showcase -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12" data-aos="fade-up">
            <span class="text-upi-800 text-xs font-black uppercase tracking-widest bg-upi-50 px-3 py-1 rounded-full border border-upi-200">
                Lingkungan Belajar Representatif
            </span>
            <h2 class="text-3xl font-heading font-black text-slate-900 mt-2">
                Sarana Pembelajaran Modern & Ramah Anak
            </h2>
            <p class="text-slate-600 text-sm mt-1">
                Fasilitas dirancang menunjang keselamatan fisik, kenyamanan belajar, dan eksplorasi sains peserta didik.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($facilitiesData as $index => $f): ?>
            <div data-aos="fade-up" data-aos-delay="<?= ($index + 1) * 75 ?>" class="bg-slate-50 rounded-3xl overflow-hidden border border-slate-200 shadow-sm academic-card flex flex-col">
                <div class="relative h-48 overflow-hidden bg-slate-900">
                    <img src="<?= htmlspecialchars($f['image']) ?>" 
                         alt="<?= htmlspecialchars($f['title']) ?>" 
                         class="w-full h-full object-cover">
                    <div class="absolute top-3 right-3 w-10 h-10 rounded-2xl bg-white/90 backdrop-blur-xs text-upi-800 flex items-center justify-center text-base shadow-md">
                        <i class="fa-solid <?= htmlspecialchars($f['icon']) ?>"></i>
                    </div>
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="text-base font-heading font-bold text-slate-900 mb-1.5"><?= htmlspecialchars($f['title']) ?></h3>
                        <p class="text-slate-600 text-xs leading-relaxed">
                            <?= htmlspecialchars($f['desc']) ?>
                        </p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Standar Keselamatan & Kawasan Dadaha -->
<section class="py-14 bg-slate-50 border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-12 border border-slate-200 shadow-sm">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                <div data-aos="fade-right">
                    <span class="text-upi-800 text-xs font-black uppercase tracking-wider">Keamanan & Keselamatan Terpadu</span>
                    <h2 class="text-2xl sm:text-3xl font-heading font-black text-slate-900 mt-1 mb-4">
                        Standar Sekolah Ramah Anak & Aman
                    </h2>
                    <p class="text-slate-600 text-xs sm:text-sm leading-relaxed mb-6">
                        SD Laboratorium UPI Kampus Tasikmalaya menerapkan protokol keselamatan yang ketat untuk menjamin rasa aman peserta didik dan ketenangan orang tua.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-video text-upi-700 mt-1"></i>
                            <div>
                                <h4 class="font-bold text-xs sm:text-sm text-slate-800">CCTV Pengawas</h4>
                                <p class="text-[11px] text-slate-500">Kamera pengawas di gerbang, lorong, dan area bermain.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-shield-halved text-emerald-700 mt-1"></i>
                            <div>
                                <h4 class="font-bold text-xs sm:text-sm text-slate-800">Petugas Keamanan</h4>
                                <p class="text-[11px] text-slate-500">Satpam siaga saat jam masuk, istirahat, dan kepulangan.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-wifi text-amber-600 mt-1"></i>
                            <div>
                                <h4 class="font-bold text-xs sm:text-sm text-slate-800">Internet Edukasi</h4>
                                <p class="text-[11px] text-slate-500">Koneksi serat optik berfilter konten ramah anak.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-tree text-cyan-600 mt-1"></i>
                            <div>
                                <h4 class="font-bold text-xs sm:text-sm text-slate-800">Kawasan Hijau</h4>
                                <p class="text-[11px] text-slate-500">Kompleks sekolah asri di pusat pendidikan Dadaha.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-upi-950 via-upi-900 to-navy-950 text-white p-8 rounded-3xl flex flex-col justify-center" data-aos="fade-left">
                    <h3 class="text-xl font-heading font-bold mb-3 flex items-center gap-2">
                        <i class="fa-solid fa-map-location-dot text-amber-400"></i> Kompleks Kampus UPI Dadaha
                    </h3>
                    <p class="text-slate-300 text-xs sm:text-sm leading-relaxed mb-4">
                        Terletak di kawasan pendidikan Dadaha Kota Tasikmalaya yang tenang, rindang, bebas kemacetan jalan protokol, dan dekat dengan sarana olahraga pusat kota.
                    </p>
                    <a href="kontak.php" class="inline-flex items-center gap-2 text-amber-400 font-bold text-xs sm:text-sm hover:underline">
                        Lihat Lokasi & Peta Petunjuk Arah <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
