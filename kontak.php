<?php
// kontak.php
$pageTitle = 'Kontak & Pusat Informasi';
require_once __DIR__ . '/includes/header.php';

$sentSuccess = false;
$contactError = null;
$tourSuccess = false;
$tourError = null;
$tourBookingData = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'contact') {
        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telepon = trim($_POST['telepon'] ?? '');
        $subjek = trim($_POST['subjek'] ?? '');
        $pesan = trim($_POST['pesan'] ?? '');

        if (empty($nama) || empty($pesan) || (empty($email) && empty($telepon))) {
            $contactError = 'Harap isi nama, kontak (email/telepon), dan pesan Anda.';
        } else {
            $msgData = [
                'nama' => $nama,
                'email' => $email,
                'telepon' => $telepon,
                'subjek' => $subjek,
                'pesan' => $pesan
            ];
            saveContactMessage($msgData);
            $sentSuccess = true;
        }
    } elseif ($_POST['action'] === 'book_tour') {
        $nama_ortu = trim($_POST['nama_ortu'] ?? '');
        $nama_anak = trim($_POST['nama_anak'] ?? '');
        $usia_anak = trim($_POST['usia_anak'] ?? '');
        $no_wa = trim($_POST['no_wa'] ?? '');
        $tanggal_kunjungan = trim($_POST['tanggal_kunjungan'] ?? '');
        $sesi = trim($_POST['sesi'] ?? 'Pagi (08.30 - 10.00 WIB)');
        $fokus_minat = trim($_POST['fokus_minat'] ?? 'Umum & Fasilitas');
        $catatan = trim($_POST['catatan'] ?? '');

        if (empty($nama_ortu) || empty($no_wa) || empty($tanggal_kunjungan)) {
            $tourError = 'Harap lengkapi nama orang tua, nomor WhatsApp, dan tanggal rencana kunjungan.';
        } else {
            $tourBookingData = [
                'nama' => $nama_ortu,
                'email' => '',
                'telepon' => $no_wa,
                'subjek' => 'Reservasi School Tour: ' . $nama_anak . ' (' . $tanggal_kunjungan . ')',
                'pesan' => "Reservasi Kunjungan Sekolah / School Tour UPI Dadaha\n" .
                           "- Nama Calon Siswa: " . $nama_anak . " (" . $usia_anak . " tahun)\n" .
                           "- Tanggal Kunjungan: " . $tanggal_kunjungan . "\n" .
                           "- Sesi Waktu: " . $sesi . "\n" .
                           "- Fokus Konsultasi: " . $fokus_minat . "\n" .
                           "- Catatan: " . ($catatan ?: '-')
            ];
            saveContactMessage($tourBookingData);
            $tourSuccess = true;
        }
    }
}
?>

<!-- Banner Header -->
<section class="upi-hero-bg text-white py-16 relative overflow-hidden border-b border-slate-800">
    <div class="absolute inset-0 lab-grid-pattern opacity-40"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center" data-aos="fade-down" data-aos-duration="700">
        <span class="px-3.5 py-1 rounded-full bg-amber-400 text-slate-950 text-xs font-black uppercase tracking-wider">
            Layanan Humas & Informasi
        </span>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-heading font-black mt-3">
            Hubungi SD Laboratorium UPI
        </h1>
        <p class="text-slate-300 text-sm sm:text-base max-w-2xl mx-auto mt-2 leading-relaxed">
            Kami dengan senang hati menyambut pertanyaan, kunjungan observasi, maupun kemitraan kolaboratif di kampus kami.
        </p>
    </div>
</section>

<!-- Content Grid -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            <!-- Left Info Column -->
            <div class="lg:col-span-5 space-y-6" data-aos="fade-right">
                <div>
                    <span class="text-upi-800 text-xs font-black uppercase tracking-wider bg-upi-50 px-3 py-1 rounded-full border border-upi-200">
                        Sekretariat Resmi
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-heading font-black text-slate-900 mt-2 mb-3">
                        Informasi Kontak Sekolah
                    </h2>
                    <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                        Silakan berkunjung langsung ke kompleks kampus UPI Dadaha atau menghubungi saluran telepon dan WhatsApp resmi kami.
                    </p>
                </div>

                <div class="space-y-4">
                    <!-- Alamat -->
                    <div class="p-5 rounded-3xl bg-slate-50 border border-slate-200 flex items-start gap-4">
                        <div class="w-11 h-11 rounded-2xl bg-upi-100 text-upi-800 flex items-center justify-center text-lg flex-shrink-0">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-heading font-bold text-slate-900">Alamat Kampus</h4>
                            <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                                <?= SCHOOL_ADDRESS ?>
                            </p>
                        </div>
                    </div>

                    <!-- Telepon -->
                    <div class="p-5 rounded-3xl bg-slate-50 border border-slate-200 flex items-start gap-4">
                        <div class="w-11 h-11 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center text-lg flex-shrink-0">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-heading font-bold text-slate-900">Telepon & Fax</h4>
                            <p class="text-xs text-slate-600 mt-1">
                                <?= SCHOOL_PHONE ?> / <?= SCHOOL_PHONE_ALT ?>
                            </p>
                        </div>
                    </div>

                    <!-- WhatsApp -->
                    <div class="p-5 rounded-3xl bg-emerald-50 border border-emerald-200 flex items-start gap-4">
                        <div class="w-11 h-11 rounded-2xl bg-emerald-600 text-white flex items-center justify-center text-xl flex-shrink-0">
                            <i class="fa-brands fa-whatsapp"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-heading font-bold text-emerald-950">Layanan WhatsApp Humas</h4>
                            <p class="text-xs text-emerald-800 mt-0.5">
                                Konsultasi cepat seputar pendaftaran PPDB dan jadwal kunjungan.
                            </p>
                            <a href="https://wa.me/<?= SCHOOL_WA ?>" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 hover:underline mt-2">
                                Buka Chat WA: <?= SCHOOL_WA_DISPLAY ?> <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="p-5 rounded-3xl bg-slate-50 border border-slate-200 flex items-start gap-4">
                        <div class="w-11 h-11 rounded-2xl bg-slate-200 text-slate-800 flex items-center justify-center text-lg flex-shrink-0">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-heading font-bold text-slate-900">Email Resmi</h4>
                            <p class="text-xs text-slate-600 mt-1">
                                <?= SCHOOL_EMAIL ?><br>
                                <?= SCHOOL_EMAIL_UPI ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Form Column -->
            <div class="lg:col-span-7" data-aos="fade-left">
                <div class="bg-slate-50 p-5 sm:p-10 rounded-2xl sm:rounded-3xl border border-slate-200 shadow-sm">
                    <span class="text-upi-800 text-xs font-black uppercase tracking-wider">Aspirasi & Pertanyaan</span>
                    <h3 class="text-2xl font-heading font-black text-slate-900 mt-1 mb-2">Formulir Pesan Online</h3>
                    <p class="text-slate-600 text-xs sm:text-sm mb-6">
                        Tinggalkan pertanyaan atau konsultasi Anda, tim humas kami akan segera menghubungi balik.
                    </p>

                    <?php if ($sentSuccess): ?>
                        <div class="p-4 mb-6 rounded-2xl bg-emerald-100 border border-emerald-300 text-emerald-800 text-xs sm:text-sm font-semibold flex items-center gap-3">
                            <i class="fa-solid fa-circle-check text-xl text-emerald-600"></i>
                            <span>Terima kasih! Pesan Anda telah tersimpan dan akan segera ditindaklanjuti oleh sekretariat kami.</span>
                        </div>
                    <?php endif; ?>

                    <?php if ($contactError): ?>
                        <div class="p-4 mb-6 rounded-2xl bg-red-100 border border-red-300 text-red-800 text-xs sm:text-sm font-semibold flex items-center gap-3">
                            <i class="fa-solid fa-circle-exclamation text-xl text-red-600"></i>
                            <span><?= htmlspecialchars($contactError) ?></span>
                        </div>
                    <?php endif; ?>

                    <form action="kontak.php" method="POST" class="space-y-4">
                        <input type="hidden" name="action" value="contact">

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap Anda *</label>
                            <input type="text" name="nama" required placeholder="Nama lengkap" 
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-upi-700 text-sm bg-white">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Email</label>
                                <input type="email" name="email" placeholder="nama@email.com" 
                                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-upi-700 text-sm bg-white">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp / Telp</label>
                                <input type="tel" name="telepon" placeholder="08xxxxxxxxxx" 
                                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-upi-700 text-sm bg-white">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Subjek Keperluan</label>
                            <input type="text" name="subjek" placeholder="Contoh: Informasi PPDB / Jadwal Observasi" 
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-upi-700 text-sm bg-white">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Isi Pesan *</label>
                            <textarea name="pesan" rows="4" required placeholder="Tuliskan pertanyaan atau aspirasi Anda di sini..." 
                                      class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-upi-700 text-sm bg-white"></textarea>
                        </div>

                        <button type="submit" class="w-full py-3.5 rounded-xl bg-upi-800 hover:bg-upi-900 text-white font-bold text-xs sm:text-sm shadow-md transition">
                            <i class="fa-solid fa-paper-plane mr-2 text-amber-400"></i> Kirim Pesan Sekarang
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Reservasi School Tour & Konsultasi Tatap Muka -->
<section id="school-tour" class="py-16 bg-gradient-to-b from-slate-900 to-navy-950 text-white relative overflow-hidden">
    <div class="absolute inset-0 lab-grid-pattern opacity-20"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Left Info -->
            <div class="lg:col-span-5 space-y-5" data-aos="fade-right">
                <span class="px-3.5 py-1 rounded-full bg-amber-400 text-slate-950 text-xs font-black uppercase tracking-wider">
                    Kunjungan Langsung
                </span>
                <h2 class="text-3xl sm:text-4xl font-heading font-black text-white leading-tight">
                    Reservasi Campus Tour & Konsultasi Belajar
                </h2>
                <p class="text-slate-300 text-sm leading-relaxed">
                    Kami mengundang Ayah & Bunda bersama ananda untuk berkeliling kampus SD Laboratorium UPI Tasikmalaya, melihat langsung ruang kelas ramah anak, laboratorium komputer & sains, serta berkonsultasi seputar kesiapan belajar dengan dewan pendidik kami.
                </p>

                <div class="space-y-3 pt-2">
                    <div class="flex items-start gap-3 p-3.5 rounded-2xl bg-white/5 border border-white/10">
                        <i class="fa-solid fa-compass text-amber-400 text-lg mt-0.5"></i>
                        <div>
                            <div class="text-xs font-bold text-white">Tur Eksklusif Fasilitas</div>
                            <div class="text-[11px] text-slate-400">Didampingi konselor pendidik menjelajahi lab, perpustakaan, & area olahraga Dadaha.</div>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 p-3.5 rounded-2xl bg-white/5 border border-white/10">
                        <i class="fa-solid fa-comments text-amber-400 text-lg mt-0.5"></i>
                        <div>
                            <div class="text-xs font-bold text-white">Konsultasi Personal Kesiapan Anak</div>
                            <div class="text-[11px] text-slate-400">Sesi bincang santai mengenai gaya belajar dan adaptasi transisi dari TK ke SD.</div>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 p-3.5 rounded-2xl bg-white/5 border border-white/10">
                        <i class="fa-solid fa-gifts text-amber-400 text-lg mt-0.5"></i>
                        <div>
                            <div class="text-xs font-bold text-white">Gratis Merchandise & Brosur Fisik</div>
                            <div class="text-[11px] text-slate-400">Paket informasi lengkap dan suvenir edukatif untuk ananda.</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Booking Form -->
            <div class="lg:col-span-7" data-aos="fade-left">
                <div class="bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-8 text-slate-900 shadow-2xl border border-slate-100">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
                        <div>
                            <h3 class="text-lg font-heading font-black text-slate-900">Formulir Reservasi Kunjungan</h3>
                            <p class="text-xs text-slate-500">Pilih jadwal waktu yang paling nyaman bagi keluarga Anda.</p>
                        </div>
                        <span class="w-10 h-10 rounded-2xl bg-upi-50 text-upi-800 flex items-center justify-center text-lg">
                            <i class="fa-solid fa-calendar-check"></i>
                        </span>
                    </div>

                    <?php if ($tourSuccess): ?>
                        <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-300 text-emerald-900 mb-6" data-aos="zoom-in">
                            <div class="flex items-center gap-3 mb-2">
                                <i class="fa-solid fa-circle-check text-2xl text-emerald-600"></i>
                                <h4 class="font-bold text-sm">Reservasi Campus Tour Berhasil Terkirim!</h4>
                            </div>
                            <p class="text-xs text-emerald-800 leading-relaxed mb-4">
                                Tim Humas SD Laboratorium UPI akan menghubungi WhatsApp Anda untuk konfirmasi jadwal dan menyiapkan sambutan khusus bagi ananda.
                            </p>
                            <a href="https://wa.me/<?= SCHOOL_WA ?>?text=Halo%20Humas%20SD%20Lab%20UPI,%20saya%20telah%20mengirim%20reservasi%20School%20Tour%20untuk%20ananda." 
                               target="_blank" 
                               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-sm">
                                <i class="fa-brands fa-whatsapp"></i> Konfirmasi Instan via WhatsApp
                            </a>
                        </div>
                    <?php endif; ?>

                    <?php if ($tourError): ?>
                        <div class="p-4 rounded-2xl bg-red-50 border border-red-300 text-red-800 text-xs font-semibold mb-6">
                            <?= htmlspecialchars($tourError) ?>
                        </div>
                    <?php endif; ?>

                    <form action="kontak.php#school-tour" method="POST" class="space-y-4">
                        <input type="hidden" name="action" value="book_tour">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Orang Tua / Wali *</label>
                                <input type="text" name="nama_ortu" required placeholder="Contoh: Bpk. Hendra Gunawan"
                                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-upi-700 text-sm bg-slate-50">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp Aktif *</label>
                                <input type="tel" name="no_wa" required placeholder="08xxxxxxxxxx"
                                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-upi-700 text-sm bg-slate-50">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Calon Siswa</label>
                                <input type="text" name="nama_anak" placeholder="Nama panggilan / lengkap ananda"
                                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-upi-700 text-sm bg-slate-50">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Usia Saat Ini</label>
                                <input type="text" name="usia_anak" placeholder="Contoh: 6 Tahun"
                                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-upi-700 text-sm bg-slate-50">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Rencana Kunjungan *</label>
                                <input type="date" name="tanggal_kunjungan" required min="<?= date('Y-m-d') ?>"
                                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-upi-700 text-sm bg-slate-50">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Pilihan Sesi Jam</label>
                                <select name="sesi" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-upi-700 text-sm bg-slate-50">
                                    <option value="Sesi Pagi (08.30 - 10.00 WIB)">Sesi Pagi (08.30 - 10.00 WIB)</option>
                                    <option value="Sesi Siang (10.30 - 12.00 WIB)">Sesi Siang (10.30 - 12.00 WIB)</option>
                                    <option value="Sesi Sore (13.30 - 15.00 WIB)">Sesi Sore (13.30 - 15.00 WIB)</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Fokus Informasi yang Ingin Dikonsultasikan</label>
                            <select name="fokus_minat" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-upi-700 text-sm bg-slate-50">
                                <option value="Kurikulum Merdeka UPI & Kesiapan Belajar Kelas 1">Kurikulum Merdeka UPI & Kesiapan Belajar Kelas 1</option>
                                <option value="Fasilitas Lab Komputer, Sains & Perpustakaan">Fasilitas Lab Komputer, Sains & Perpustakaan</option>
                                <option value="Program Pengling Outdoor & Ekstrakurikuler">Program Pengling Outdoor & Ekstrakurikuler</option>
                                <option value="Informasi PPDB, Biaya & Keringanan Jalur Prestasi">Informasi PPDB, Biaya & Keringanan Jalur Prestasi</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Tambahan (Opsional)</label>
                            <input type="text" name="catatan" placeholder="Contoh: Ingin melihat ruang lab komputer bersama ananda"
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-upi-700 text-sm bg-slate-50">
                        </div>

                        <button type="submit" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-upi-800 to-upi-900 hover:from-upi-900 hover:to-upi-950 text-white font-black text-xs sm:text-sm shadow-lg transition flex items-center justify-center gap-2 mt-2">
                            <i class="fa-solid fa-calendar-check text-amber-400"></i> Kirim Permintaan Reservasi Tour
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Peta Google Maps Interaktif -->
<section class="py-12 bg-slate-50 border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-8" data-aos="fade-up">
            <span class="text-upi-800 text-xs font-black uppercase tracking-widest bg-upi-100/60 px-3 py-1 rounded-full border border-upi-200">
                Peta Kampus
            </span>
            <h2 class="text-2xl sm:text-3xl font-heading font-black text-slate-900 mt-2">
                Lokasi Kampus UPI Dadaha
            </h2>
            <p class="text-slate-600 text-xs sm:text-sm mt-1">
                Kawasan Dadaha No. 18, Kel. Kahuripan, Kec. Tawang, Kota Tasikmalaya.
            </p>
        </div>

        <div data-aos="zoom-in" class="rounded-3xl overflow-hidden shadow-xl border-4 border-white h-96 relative bg-slate-200">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.251411802123!2d108.2195046!3d-7.3256037!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f575c3eb895d3%3A0x6b8022d25f750b3e!2sUniversitas%20Pendidikan%20Indonesia%20(UPI)%20Kampus%20Tasikmalaya!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" 
                width="100%" 
                height="100%" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</section>

<!-- FAQ Accordion -->
<section class="py-16 bg-white border-t border-slate-200">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10" data-aos="fade-up">
            <span class="text-upi-800 text-xs font-black uppercase tracking-widest bg-upi-50 px-3 py-1 rounded-full border border-upi-200">
                Informasi Penting
            </span>
            <h2 class="text-2xl sm:text-3xl font-heading font-black text-slate-900 mt-2">
                Pertanyaan yang Sering Diajukan (FAQ)
            </h2>
        </div>

        <div class="space-y-3" data-aos="fade-up" data-aos-delay="100">
            <div class="rounded-2xl border border-slate-200 overflow-hidden">
                <button class="accordion-header w-full p-4 text-left font-bold text-xs sm:text-sm text-slate-800 bg-slate-50 hover:bg-slate-100 flex items-center justify-between transition">
                    <span>Apakah anak yang belum genap 7 tahun bisa mendaftar di SD Lab UPI?</span>
                    <i class="fa-solid fa-chevron-down accordion-icon text-xs text-slate-400 transition-transform"></i>
                </button>
                <div class="accordion-body hidden p-4 text-xs sm:text-sm text-slate-600 bg-white leading-relaxed border-t border-slate-100">
                    Sesuai petunjuk teknis Kemendikbudristek, prioritas usia masuk kelas 1 SD adalah 7 tahun. Namun calon siswa berusia minimal 6 tahun pada 1 Juli tetap dapat mendaftar melalui observasi kesiapan belajar oleh tim guru pamong ramah anak kami.
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 overflow-hidden">
                <button class="accordion-header w-full p-4 text-left font-bold text-xs sm:text-sm text-slate-800 bg-slate-50 hover:bg-slate-100 flex items-center justify-between transition">
                    <span>Apa yang membedakan sekolah laboratorium UPI dengan sekolah lainnya?</span>
                    <i class="fa-solid fa-chevron-down accordion-icon text-xs text-slate-400 transition-transform"></i>
                </button>
                <div class="accordion-body hidden p-4 text-xs sm:text-sm text-slate-600 bg-white leading-relaxed border-t border-slate-100">
                    SD Lab UPI adalah laboratorium percontohan pendidikan Universitas Pendidikan Indonesia. Metode belajar dikembangkan secara saintifik bersama para pakar kependidikan PGSD UPI, dilengkapi fasilitas ber-AC multimedia, sarana TIK, program Pengenalan Lingkungan (Pengling) outdoor, dan pembiasaan budi pekerti luhur.
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 overflow-hidden">
                <button class="accordion-header w-full p-4 text-left font-bold text-xs sm:text-sm text-slate-800 bg-slate-50 hover:bg-slate-100 flex items-center justify-between transition">
                    <span>Bagaimana metode observasi calon siswa baru?</span>
                    <i class="fa-solid fa-chevron-down accordion-icon text-xs text-slate-400 transition-transform"></i>
                </button>
                <div class="accordion-body hidden p-4 text-xs sm:text-sm text-slate-600 bg-white leading-relaxed border-t border-slate-100">
                    Observasi dilakukan dalam suasana santai, bermain edukatif, menggambar, motorik halus/kasar, serta interaksi sosial ramah anak bersama para guru, tanpa tes calistung yang membebani siswa.
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
