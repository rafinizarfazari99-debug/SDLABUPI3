<?php
// kesiswaan.php
$pageTitle = 'Kesiswaan & Ekstrakurikuler';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Banner Header -->
<section class="upi-hero-bg text-white py-16 relative overflow-hidden border-b border-slate-800">
    <div class="absolute inset-0 lab-grid-pattern opacity-40"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center" data-aos="fade-down" data-aos-duration="700">
        <span class="px-3.5 py-1 rounded-full bg-amber-400 text-slate-950 text-xs font-black uppercase tracking-wider">
            Pengembangan Bakat & Minat
        </span>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-heading font-black mt-3">
            Kesiswaan, Ekskul & Prestasi
        </h1>
        <p class="text-slate-300 text-sm sm:text-base max-w-2xl mx-auto mt-2 leading-relaxed">
            Mewadahi minat, bakat, kepemimpinan, dan kreativitas peserta didik melalui ragam ekstrakurikuler serta pembinaan prestasi olimpiade sains dan seni.
        </p>
    </div>
</section>

<!-- Ekstrakurikuler Grid -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12" data-aos="fade-up">
            <span class="text-upi-800 text-xs font-black uppercase tracking-widest bg-upi-50 px-3 py-1 rounded-full border border-upi-200">
                Pilihan Pengembangan Diri
            </span>
            <h2 class="text-3xl font-heading font-black text-slate-900 mt-2">
                Ragam Ekstrakurikuler Siswa
            </h2>
            <p class="text-slate-600 text-sm mt-1">
                Dilatih oleh para pembina dan instruktur berkompeten di bidang olahraga, sains, seni, dan bahasa.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($ekskulData as $index => $e): ?>
            <div data-aos="fade-up" data-aos-delay="<?= ($index + 1) * 75 ?>" class="bg-slate-50 rounded-3xl p-6 border border-slate-200 academic-card flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-upi-100 text-upi-800 flex items-center justify-center text-xl shadow-xs">
                            <i class="fa-solid <?= htmlspecialchars($e['icon']) ?>"></i>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold 
                            <?= $e['tag'] === 'Wajib' ? 'bg-amber-100 text-amber-800' : 'bg-slate-200 text-slate-700' ?>">
                            <?= htmlspecialchars($e['tag']) ?>
                        </span>
                    </div>
                    <h3 class="text-base font-heading font-bold text-slate-900 mb-1.5"><?= htmlspecialchars($e['name']) ?></h3>
                    <p class="text-slate-600 text-xs leading-relaxed">
                        <?= htmlspecialchars($e['desc']) ?>
                    </p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Prestasi Siswa -->
<section class="py-16 bg-slate-50 border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12" data-aos="fade-up">
            <span class="text-upi-800 text-xs font-black uppercase tracking-widest bg-upi-100/60 px-3 py-1 rounded-full border border-upi-200">
                Jejak Keberhasilan
            </span>
            <h2 class="text-3xl font-heading font-black text-slate-900 mt-2">
                Prestasi Membanggakan Siswa
            </h2>
            <p class="text-slate-600 text-sm mt-1">
                Dedikasi anak-anak SD Laboratorium UPI dalam berbagai ajang kompetisi tingkat kota hingga Jawa Barat.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div data-aos="fade-up" data-aos-delay="100" class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-amber-400 text-slate-950 flex items-center justify-center text-2xl font-bold flex-shrink-0">
                    🥇
                </div>
                <div>
                    <span class="text-[11px] font-bold text-upi-800 uppercase">Tingkat Jawa Barat</span>
                    <h3 class="text-sm font-heading font-bold text-slate-900 mt-0.5">Juara 1 Medali Emas OSN Sains & Matematika</h3>
                    <p class="text-xs text-slate-500 mt-1">Muhammad Fauzan (Kelas 5)</p>
                </div>
            </div>

            <div data-aos="fade-up" data-aos-delay="200" class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-slate-200 text-slate-900 flex items-center justify-center text-2xl font-bold flex-shrink-0">
                    🥈
                </div>
                <div>
                    <span class="text-[11px] font-bold text-upi-800 uppercase">Tingkat Kota Tasikmalaya</span>
                    <h3 class="text-sm font-heading font-bold text-slate-900 mt-0.5">Juara 2 Festival Seni Tari Kreasi Sunda</h3>
                    <p class="text-xs text-slate-500 mt-1">Tim Rampak Tari SD Lab UPI</p>
                </div>
            </div>

            <div data-aos="fade-up" data-aos-delay="300" class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-amber-700 text-white flex items-center justify-center text-2xl font-bold flex-shrink-0">
                    🥉
                </div>
                <div>
                    <span class="text-[11px] font-bold text-upi-800 uppercase">Tingkat Priangan Timur</span>
                    <h3 class="text-sm font-heading font-bold text-slate-900 mt-0.5">Juara 3 Musabaqah Hifdzil Qur'an (MHQ) Juz 30</h3>
                    <p class="text-xs text-slate-500 mt-1">Raisa Az-Zahra (Kelas 4)</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Disiplin Positif & Sekolah Ramah Anak -->
<section class="py-16 bg-white border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
            <div class="space-y-4" data-aos="fade-right">
                <span class="text-upi-800 text-xs font-black uppercase tracking-wider">Pendidikan Nilai</span>
                <h2 class="text-2xl sm:text-3xl font-heading font-black text-slate-900">
                    Disiplin Positif & Sekolah Ramah Anak
                </h2>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                    Kami menerapkan pendekatan <strong>Disiplin Positif</strong> tanpa hukuman fisik dan intimidasi (*anti-bullying*). Setiap siswa dibimbing memahami konsekuensi logis perilakunya, membangun tanggung jawab, serta menghargai sesama teman.
                </p>
                <div class="space-y-2 text-xs sm:text-sm text-slate-700">
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 flex items-center gap-3">
                        <i class="fa-solid fa-clock-check text-upi-700"></i>
                        <span>Ketepatan waktu hadir sebelum pukul 06.50 WIB disambut senyuman guru.</span>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 flex items-center gap-3">
                        <i class="fa-solid fa-shirt text-upi-700"></i>
                        <span>Mengenakan seragam rapi, bersih, dan pantas sesuai ketentuan harian.</span>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 flex items-center gap-3">
                        <i class="fa-solid fa-shield-cat text-emerald-700"></i>
                        <span>Komitmen bebas kekerasan, perundungan verbal, dan diskriminasi.</span>
                    </div>
                </div>
            </div>

            <div data-aos="fade-left">
                <div class="bg-gradient-to-br from-upi-950 via-upi-900 to-navy-950 text-white p-8 rounded-3xl shadow-xl">
                    <h3 class="text-xl font-heading font-bold mb-3 flex items-center gap-2">
                        <i class="fa-solid fa-heart text-amber-400"></i> Suasana Sekolah yang Menyenangkan
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-300 leading-relaxed mb-4">
                        Kami menciptakan lingkungan di mana setiap anak merasa dihargai, aman bereksplorasi, dan bergembira menuntut ilmu setiap hari bersama guru-guru yang berdedikasi tinggi.
                    </p>
                    <div class="pt-4 border-t border-slate-800 text-xs text-amber-300 font-semibold">
                        <i class="fa-solid fa-award mr-1"></i> Mendukung Tumbuh Kembang Sehat, Cerdas, dan Bahagia
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
