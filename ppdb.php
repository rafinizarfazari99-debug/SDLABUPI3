<?php
// ppdb.php
$pageTitle = 'PPDB Online 2026/2027';
require_once __DIR__ . '/includes/header.php';

$successData = null;
$errorMsg = null;
$searchResult = null;
$searchedQuery = '';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'register') {
        $nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
        $nik = trim($_POST['nik'] ?? '');
        $jk = trim($_POST['jk'] ?? '');
        $tempat_lahir = trim($_POST['tempat_lahir'] ?? '');
        $tanggal_lahir = trim($_POST['tanggal_lahir'] ?? '');
        $agama = trim($_POST['agama'] ?? 'Islam');
        $asal_tk = trim($_POST['asal_tk'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        $nama_ayah = trim($_POST['nama_ayah'] ?? '');
        $nama_ibu = trim($_POST['nama_ibu'] ?? '');
        $pekerjaan_ortu = trim($_POST['pekerjaan_ortu'] ?? '');
        $no_wa = trim($_POST['no_wa'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $jalur = trim($_POST['jalur'] ?? 'Reguler');

        if (empty($nama_lengkap) || empty($nik) || empty($no_wa)) {
            $errorMsg = 'Harap isi seluruh kolom wajib: Nama Lengkap, NIK, dan Nomor WhatsApp Orang Tua.';
        } else {
            $regData = [
                'nama_lengkap' => $nama_lengkap,
                'nik' => $nik,
                'jk' => $jk,
                'tempat_lahir' => $tempat_lahir,
                'tanggal_lahir' => $tanggal_lahir,
                'agama' => $agama,
                'asal_tk' => $asal_tk,
                'alamat' => $alamat,
                'nama_ayah' => $nama_ayah,
                'nama_ibu' => $nama_ibu,
                'pekerjaan_ortu' => $pekerjaan_ortu,
                'no_wa' => $no_wa,
                'email' => $email,
                'jalur' => $jalur
            ];
            $successData = savePpdbRegistration($regData);
        }
    } elseif ($_POST['action'] === 'check_status') {
        $searchedQuery = trim($_POST['query'] ?? '');
        if (!empty($searchedQuery)) {
            $searchResult = findPpdbByIdOrNik($searchedQuery);
            if (!$searchResult) {
                $errorMsg = 'Nomor Pendaftaran atau NIK "' . htmlspecialchars($searchedQuery) . '" tidak ditemukan dalam database panitia.';
            }
        }
    }
}
?>

<!-- Banner Header -->
<section class="upi-hero-bg text-white py-16 relative overflow-hidden border-b border-slate-800">
    <div class="absolute inset-0 lab-grid-pattern opacity-40"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center" data-aos="fade-down" data-aos-duration="700">
        <span class="px-3.5 py-1 rounded-full bg-amber-400 text-slate-950 text-xs font-black uppercase tracking-wider">
            Tahun Ajaran 2026/2027
        </span>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-heading font-black mt-3">
            Penerimaan Peserta Didik Baru (PPDB)
        </h1>
        <p class="text-slate-300 text-sm sm:text-base max-w-2xl mx-auto mt-2 leading-relaxed">
            Portal resmi pendaftaran calon siswa baru SD Laboratorium UPI Kampus Tasikmalaya. Pendaftaran daring cepat, transparan, dan dapat diakses dari mana saja.
        </p>
    </div>
</section>

<!-- Sub Navigation Jump -->
<div class="sticky top-16 sm:top-20 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200 py-2.5 shadow-xs no-print">
    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 flex items-center justify-start md:justify-center gap-2 sm:gap-4 text-xs font-semibold overflow-x-auto no-scrollbar scroll-smooth">
        <a href="#jadwal" class="px-3.5 py-1.5 rounded-full bg-slate-100 hover:bg-upi-50 text-slate-700 hover:text-upi-800 flex items-center gap-1.5 whitespace-nowrap transition font-bold text-xs">
            <i class="fa-solid fa-calendar-days text-upi-700"></i> Jadwal
        </a>
        <a href="#syarat" class="px-3.5 py-1.5 rounded-full bg-slate-100 hover:bg-upi-50 text-slate-700 hover:text-upi-800 flex items-center gap-1.5 whitespace-nowrap transition font-bold text-xs">
            <i class="fa-solid fa-list-check text-upi-700"></i> Syarat & Alur
        </a>
        <a href="#simulasi-biaya" class="px-3.5 py-1.5 rounded-full bg-slate-100 hover:bg-upi-50 text-slate-700 hover:text-upi-800 flex items-center gap-1.5 whitespace-nowrap transition font-bold text-xs">
            <i class="fa-solid fa-calculator text-upi-700"></i> Biaya
        </a>
        <a href="#formulir" class="px-3.5 py-1.5 rounded-full bg-amber-100 text-amber-900 hover:bg-amber-200 flex items-center gap-1.5 whitespace-nowrap transition font-bold text-xs">
            <i class="fa-solid fa-file-pen text-amber-700"></i> Formulir
        </a>
        <a href="#cek-status" class="px-3.5 py-1.5 rounded-full bg-slate-100 hover:bg-upi-50 text-slate-700 hover:text-upi-800 flex items-center gap-1.5 whitespace-nowrap transition font-bold text-xs">
            <i class="fa-solid fa-magnifying-glass text-emerald-600"></i> Cek Status
        </a>
    </div>
</div>

<!-- SUCCESS REGISTRATION MODAL / PRINTABLE CARD -->
<?php if ($successData): ?>
<section class="py-8 sm:py-12 bg-emerald-50 border-b border-emerald-200" data-aos="zoom-in">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div id="printable-card" class="bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-8 border-2 border-emerald-500 shadow-xl relative overflow-hidden">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between border-b pb-4 mb-6 gap-3">
                <div class="flex items-center gap-3">
                    <img src="assets/images/logo.svg" alt="Logo" class="h-11 sm:h-14 w-auto flex-shrink-0">
                    <div>
                        <h2 class="text-sm sm:text-base font-heading font-black text-slate-900 leading-tight"><?= SCHOOL_NAME ?></h2>
                        <p class="text-[11px] sm:text-xs text-slate-500">Tanda Bukti Registrasi Online Siswa Baru 2026/2027</p>
                    </div>
                </div>
                <div>
                    <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 font-black text-xs inline-block">
                        BERHASIL TERDAFTAR
                    </span>
                </div>
            </div>

            <!-- Registration Number Highlight -->
            <div class="p-4 sm:p-5 rounded-2xl bg-slate-950 text-white flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
                <div>
                    <span class="text-xs text-amber-400 font-bold uppercase tracking-wider">Nomor Registrasi Resmi</span>
                    <div class="text-2xl sm:text-3xl font-heading font-black text-white tracking-wider sm:tracking-widest"><?= htmlspecialchars($successData['id']) ?></div>
                    <p class="text-[11px] text-slate-400 mt-1">Harap catat atau simpan nomor ini untuk cek status dan verifikasi di sekolah.</p>
                </div>
                <div class="sm:text-right text-xs text-slate-300">
                    <div>Waktu Pendaftaran:</div>
                    <div class="font-bold text-white"><?= htmlspecialchars($successData['created_at']) ?></div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs sm:text-sm mb-6">
                <div>
                    <span class="text-slate-400 block text-xs">Nama Calon Siswa:</span>
                    <strong class="text-slate-900 text-sm sm:text-base font-heading"><?= htmlspecialchars($successData['nama_lengkap']) ?></strong>
                </div>
                <div>
                    <span class="text-slate-400 block text-xs">NIK:</span>
                    <strong class="text-slate-800 font-mono"><?= htmlspecialchars($successData['nik']) ?></strong>
                </div>
                <div>
                    <span class="text-slate-400 block text-xs">Jenis Kelamin:</span>
                    <strong class="text-slate-800"><?= htmlspecialchars($successData['jk']) ?></strong>
                </div>
                <div>
                    <span class="text-slate-400 block text-xs">Tempat, Tanggal Lahir:</span>
                    <strong class="text-slate-800"><?= htmlspecialchars($successData['tempat_lahir']) ?>, <?= htmlspecialchars($successData['tanggal_lahir']) ?></strong>
                </div>
                <div>
                    <span class="text-slate-400 block text-xs">Nama Orang Tua:</span>
                    <strong class="text-slate-800"><?= htmlspecialchars($successData['nama_ayah'] ?: $successData['nama_ibu']) ?></strong>
                </div>
                <div>
                    <span class="text-slate-400 block text-xs">No. WhatsApp Orang Tua:</span>
                    <strong class="text-slate-800"><?= htmlspecialchars($successData['no_wa']) ?></strong>
                </div>
                <div class="sm:col-span-2">
                    <span class="text-slate-400 block text-xs">Pilihan Jalur:</span>
                    <strong class="text-upi-800 font-bold"><?= htmlspecialchars($successData['jalur']) ?></strong>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-200 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 no-print">
                <button onclick="window.print()" class="w-full sm:w-auto px-5 py-2.5 rounded-full bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs flex items-center justify-center gap-2 shadow-md">
                    <i class="fa-solid fa-print"></i> Cetak Bukti Pendaftaran
                </button>
                <a href="https://wa.me/<?= SCHOOL_WA ?>?text=Halo%20Panitia%20PPDB%20SD%20Lab%20UPI,%20saya%20sudah%20mendaftar%20dengan%20Nomor%20Registrasi%20<?= urlencode($successData['id']) ?>%20atas%20nama%20<?= urlencode($successData['nama_lengkap']) ?>" 
                   target="_blank" 
                   class="w-full sm:w-auto px-5 py-2.5 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs flex items-center justify-center gap-2 shadow-md">
                    <i class="fa-brands fa-whatsapp"></i> Konfirmasi ke Panitia WA
                </a>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- SEARCH STATUS RESULT -->
<?php if ($searchResult): ?>
<section class="py-12 bg-slate-100 border-b border-slate-200" data-aos="zoom-in">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-3xl p-8 border border-slate-300 shadow-xl">
            <div class="flex items-center justify-between mb-4">
                <span class="px-3.5 py-1 rounded-full bg-upi-100 text-upi-800 text-xs font-bold">
                    Hasil Pengecekan Status Pendaftaran
                </span>
                <span class="text-xs text-slate-400 font-mono">ID: <?= htmlspecialchars($searchResult['id']) ?></span>
            </div>
            <h3 class="text-xl font-heading font-black text-slate-900 mb-1">
                <?= htmlspecialchars($searchResult['nama_lengkap']) ?>
            </h3>
            <p class="text-xs text-slate-500 mb-4 font-mono">NIK: <?= htmlspecialchars($searchResult['nik']) ?> | Jalur: <?= htmlspecialchars($searchResult['jalur']) ?></p>

            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div>
                    <div class="text-xs text-slate-500">Status Seleksi Saat Ini:</div>
                    <div class="text-lg font-black text-upi-800 mt-0.5">
                        <i class="fa-solid fa-circle-check text-emerald-600 mr-1.5"></i>
                        <?= htmlspecialchars($searchResult['status'] ?? 'Menunggu Verifikasi') ?>
                    </div>
                </div>
                <a href="https://wa.me/<?= SCHOOL_WA ?>?text=Halo%20Panitia%20PPDB,%20saya%20ingin%20konsultasi%20mengenai%20status%20<?= urlencode($searchResult['id']) ?>" 
                   target="_blank" 
                   class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs">
                    <i class="fa-brands fa-whatsapp"></i> Hubungi Panitia WA
                </a>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($errorMsg): ?>
<div class="max-w-3xl mx-auto px-4 mt-6">
    <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs sm:text-sm font-semibold flex items-center gap-3">
        <i class="fa-solid fa-circle-exclamation text-lg text-red-500"></i>
        <span><?= htmlspecialchars($errorMsg) ?></span>
    </div>
</div>
<?php endif; ?>

<!-- Jadwal & Gelombang -->
<section id="jadwal" class="py-16 bg-white scroll-mt-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12" data-aos="fade-up">
            <span class="text-upi-800 text-xs font-black uppercase tracking-widest bg-upi-50 px-3 py-1 rounded-full border border-upi-200">
                Jadwal Seleksi
            </span>
            <h2 class="text-3xl font-heading font-black text-slate-900 mt-2">
                Gelombang Penerimaan Siswa Baru
            </h2>
            <p class="text-slate-600 text-sm mt-1">
                Pendaftaran ditutup jika kuota kelas telah terpenuhi demi menjaga rasio interaksi guru dan siswa ideal.
            </p>
        </div>

        <!-- PPDB Countdown Card -->
        <div id="ppdb-countdown" class="max-w-2xl mx-auto mb-10 p-6 rounded-3xl bg-gradient-to-r from-slate-950 via-navy-950 to-upi-950 text-white shadow-xl border border-amber-500/30 text-center" data-aos="zoom-in">
            <div class="flex items-center justify-center gap-2 mb-3">
                <span class="w-2.5 h-2.5 rounded-full bg-red-500 animate-ping"></span>
                <span class="text-xs font-bold uppercase tracking-wider text-amber-300">Batas Waktu Pendaftaran Gelombang 1</span>
            </div>
            <div class="grid grid-cols-4 gap-2 sm:gap-4 max-w-md mx-auto">
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-2.5 sm:p-3 border border-white/10">
                    <span id="cd-days" class="text-2xl sm:text-3xl font-heading font-black text-amber-400">00</span>
                    <span class="block text-[10px] sm:text-xs text-slate-300 uppercase font-semibold">Hari</span>
                </div>
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-2.5 sm:p-3 border border-white/10">
                    <span id="cd-hours" class="text-2xl sm:text-3xl font-heading font-black text-white">00</span>
                    <span class="block text-[10px] sm:text-xs text-slate-300 uppercase font-semibold">Jam</span>
                </div>
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-2.5 sm:p-3 border border-white/10">
                    <span id="cd-mins" class="text-2xl sm:text-3xl font-heading font-black text-white">00</span>
                    <span class="block text-[10px] sm:text-xs text-slate-300 uppercase font-semibold">Menit</span>
                </div>
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-2.5 sm:p-3 border border-white/10">
                    <span id="cd-secs" class="text-2xl sm:text-3xl font-heading font-black text-amber-400">00</span>
                    <span class="block text-[10px] sm:text-xs text-slate-300 uppercase font-semibold">Detik</span>
                </div>
            </div>
            <p class="text-[11px] text-slate-300 mt-3">Segera daftarkan putra/putri Anda untuk mengamankan kuota kelas dan keringanan DPP!</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
            <!-- Gelombang 1 -->
            <div data-aos="fade-right" data-aos-delay="100" class="rounded-3xl border-2 border-amber-400 bg-gradient-to-b from-amber-50/50 to-white p-8 relative shadow-lg">
                <span class="absolute -top-3.5 left-8 px-4 py-1 rounded-full bg-amber-400 text-slate-950 text-xs font-black uppercase tracking-wider">
                    Sedang Berlangsung
                </span>
                <h3 class="text-2xl font-heading font-black text-slate-900 mb-1">Gelombang 1</h3>
                <p class="text-xs text-amber-800 font-bold mb-4">1 November 2026 – 31 Desember 2026</p>
                <ul class="space-y-3 text-xs sm:text-sm text-slate-600 mb-6">
                    <li class="flex items-center gap-2">
                        <i class="fa-solid fa-check text-emerald-600"></i>
                        <span>Keringanan Biaya Pengembangan Sarana (DPP) Khusus</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fa-solid fa-check text-emerald-600"></i>
                        <span>Prioritas Penempatan Kelas & Ekstrakurikuler</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fa-solid fa-check text-emerald-600"></i>
                        <span>Jadwal Observasi Kesiapan Belajar Terjadwal Cepat</span>
                    </li>
                </ul>
                <a href="#formulir" class="block w-full py-3.5 rounded-2xl bg-amber-400 hover:bg-amber-500 text-slate-950 font-black text-center text-sm transition">
                    Daftar di Gelombang 1
                </a>
            </div>

            <!-- Gelombang 2 -->
            <div data-aos="fade-left" data-aos-delay="200" class="rounded-3xl border border-slate-200 bg-slate-50 p-8 relative">
                <span class="absolute -top-3.5 left-8 px-4 py-1 rounded-full bg-slate-200 text-slate-700 text-xs font-bold uppercase tracking-wider">
                    Gelombang Reguler
                </span>
                <h3 class="text-2xl font-heading font-black text-slate-900 mb-1">Gelombang 2</h3>
                <p class="text-xs text-slate-500 font-semibold mb-4">5 Januari 2027 – 28 Februari 2027</p>
                <ul class="space-y-3 text-xs sm:text-sm text-slate-600 mb-6">
                    <li class="flex items-center gap-2">
                        <i class="fa-solid fa-check text-upi-700"></i>
                        <span>Terbuka jika kuota kelas reguler masih tersedia</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fa-solid fa-check text-upi-700"></i>
                        <span>Jalur Reguler, Prestasi & Siswa Pindahan</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fa-solid fa-check text-upi-700"></i>
                        <span>Observasi berkala setiap akhir pekan</span>
                    </li>
                </ul>
                <a href="#formulir" class="block w-full py-3.5 rounded-2xl bg-upi-800 hover:bg-upi-900 text-white font-bold text-center text-sm transition">
                    Daftar Sekarang
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Syarat & Alur Pendaftaran -->
<section id="syarat" class="py-16 bg-slate-50 border-t border-slate-200 scroll-mt-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
            <!-- Persyaratan -->
            <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm" data-aos="fade-right">
                <span class="text-upi-800 text-xs font-black uppercase tracking-wider">Persyaratan Dokumen</span>
                <h3 class="text-2xl font-heading font-black text-slate-900 mt-1 mb-4">
                    Kriteria & Berkas Calon Siswa
                </h3>
                <ul class="space-y-3.5 text-xs sm:text-sm text-slate-700">
                    <li class="flex items-start gap-3">
                        <i class="fa-solid fa-circle-check text-emerald-600 mt-1"></i>
                        <span>Berusia minimal 6 tahun pada bulan Juli tahun ajaran berjalan (prioritas usia 7 tahun).</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="fa-solid fa-circle-check text-emerald-600 mt-1"></i>
                        <span>Fotokopi Akta Kelahiran Calon Siswa (1 Lembar).</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="fa-solid fa-circle-check text-emerald-600 mt-1"></i>
                        <span>Fotokopi Kartu Keluarga (KK) & KTP Kedua Orang Tua.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="fa-solid fa-circle-check text-emerald-600 mt-1"></i>
                        <span>Ijazah atau Surat Keterangan Lulus dari TK/RA (bila ada).</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="fa-solid fa-circle-check text-emerald-600 mt-1"></i>
                        <span>Pas foto calon siswa 3x4 berwarna (2 Lembar).</span>
                    </li>
                </ul>
            </div>

            <!-- Alur Pendaftaran -->
            <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm" data-aos="fade-left">
                <span class="text-upi-800 text-xs font-black uppercase tracking-wider">Alur Pelaksanaan</span>
                <h3 class="text-2xl font-heading font-black text-slate-900 mt-1 mb-4">
                    4 Tahap Pendaftaran Mudah
                </h3>
                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-xl bg-upi-800 text-white font-bold text-sm flex items-center justify-center flex-shrink-0">1</div>
                        <div>
                            <h4 class="font-bold text-sm text-slate-900">Registrasi Online Mandiri</h4>
                            <p class="text-xs text-slate-500">Isi formulir data diri calon siswa dan orang tua di bawah ini.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-xl bg-upi-800 text-white font-bold text-sm flex items-center justify-center flex-shrink-0">2</div>
                        <div>
                            <h4 class="font-bold text-sm text-slate-900">Penerbitan Nomor Registrasi</h4>
                            <p class="text-xs text-slate-500">Sistem otomatis mencetak nomor registrasi bukti pendaftaran.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-xl bg-upi-800 text-white font-bold text-sm flex items-center justify-center flex-shrink-0">3</div>
                        <div>
                            <h4 class="font-bold text-sm text-slate-900">Observasi Ramah Anak</h4>
                            <p class="text-xs text-slate-500">Aktivitas bermain edukatif bersama guru pamong di kampus sekolah.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-xl bg-emerald-600 text-white font-bold text-sm flex items-center justify-center flex-shrink-0">4</div>
                        <div>
                            <h4 class="font-bold text-sm text-slate-900">Pengumuman & Daftar Ulang</h4>
                            <p class="text-xs text-slate-500">Hasil observasi diumumkan dan dilanjutkan penyelesaian administrasi.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Simulasi & Kalkulator Biaya Pendidikan -->
<section id="simulasi-biaya" class="py-16 bg-gradient-to-b from-slate-50 to-white border-t border-slate-200 scroll-mt-32">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10" data-aos="fade-up">
            <span class="text-upi-800 text-xs font-black uppercase tracking-widest bg-upi-50 px-3 py-1 rounded-full border border-upi-200">
                Transparansi Finansial
            </span>
            <h2 class="text-3xl font-heading font-black text-slate-900 mt-2">
                Simulasi Biaya Pendidikan Interaktif
            </h2>
            <p class="text-slate-600 text-sm mt-1">
                Hitung estimasi investasi pendidikan ananda di SD Laboratorium UPI Kampus Tasikmalaya secara transparan tanpa pungutan tersembunyi.
            </p>
        </div>

        <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 shadow-xl overflow-hidden" data-aos="zoom-in">
            <div class="grid grid-cols-1 lg:grid-cols-12">
                <!-- Opsi Simulasi -->
                <div class="lg:col-span-7 p-5 sm:p-8 space-y-5 sm:space-y-6">
                    <h3 class="text-base font-heading font-black text-slate-900 border-b pb-3 flex items-center gap-2">
                        <i class="fa-solid fa-calculator text-upi-700"></i> Pilihan Jalur & Layanan Tambahan
                    </h3>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">1. Pilih Jalur Pendaftaran</label>
                        <select id="calc-jalur" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-upi-700 text-sm bg-slate-50 font-semibold text-slate-800">
                            <option value="reguler">Jalur Reguler Umum (DPP Standar)</option>
                            <option value="prestasi">Jalur Prestasi Akademik/Olahraga (Potongan DPP Rp 1.500.000)</option>
                            <option value="civitas">Jalur Civitas Akademika UPI (Potongan Khusus Rp 2.000.000)</option>
                        </select>
                        <p class="text-[11px] text-slate-500 mt-1.5">Potongan berlaku untuk pendaftar berprestasi minimal tingkat Kota/Kabupaten atau putra/putri staf UPI.</p>
                    </div>

                    <div class="space-y-3 pt-2">
                        <label class="block text-xs font-bold text-slate-700">2. Fasilitas Layanan Opsional (Dapat Dipilih)</label>
                        
                        <label class="flex items-start gap-3 p-3.5 rounded-2xl border border-slate-200 bg-slate-50/60 hover:bg-slate-100/80 cursor-pointer transition">
                            <input type="checkbox" id="calc-katering" class="w-4 h-4 text-upi-700 rounded mt-0.5 focus:ring-upi-700">
                            <div>
                                <div class="text-xs font-bold text-slate-900">Katering Sehat Harian Bersertifikat Halal (+ Rp 300.000 / bln)</div>
                                <div class="text-[11px] text-slate-500">Menu 4 sehat 5 sempurna gizi seimbang disiapkan oleh ahli gizi kampus UPI.</div>
                            </div>
                        </label>

                        <label class="flex items-start gap-3 p-3.5 rounded-2xl border border-slate-200 bg-slate-50/60 hover:bg-slate-100/80 cursor-pointer transition">
                            <input type="checkbox" id="calc-antar" class="w-4 h-4 text-upi-700 rounded mt-0.5 focus:ring-upi-700">
                            <div>
                                <div class="text-xs font-bold text-slate-900">Layanan Antar-Jemput Siswa (+ Rp 250.000 / bln)</div>
                                <div class="text-[11px] text-slate-500">Armada ber-AC dengan rute Dadaha, Cihideung, Tawang, Kawalu, Indihiang.</div>
                            </div>
                        </label>
                    </div>

                    <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900 flex items-start gap-2.5">
                        <i class="fa-solid fa-circle-info text-amber-600 mt-0.5"></i>
                        <span>Biaya formulir & observasi online Gelombang 1 hanya <strong>Rp 250.000</strong> (sudah termasuk modul panduan observasi kesiapan belajar).</span>
                    </div>
                </div>

                <!-- Hasil Perhitungan -->
                <div class="lg:col-span-5 bg-gradient-to-br from-slate-900 via-navy-950 to-upi-950 text-white p-5 sm:p-8 flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-bold text-amber-400 uppercase tracking-wider block mb-1">Rincian Estimasi Biaya</span>
                        <h4 class="text-lg font-heading font-black text-white mb-6">Investasi Masuk Awal</h4>

                        <div class="space-y-3 text-xs sm:text-sm border-b border-slate-800 pb-4">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-300">Biaya Pengembangan (DPP):</span>
                                <span id="sim-dpp" class="font-bold text-white font-mono">Rp 4.500.000</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-300">Seragam Lengkap (5 Stel):</span>
                                <span class="font-bold text-white font-mono">Rp 750.000</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-300">Bahan Ajar & Modul Lab (1 Thn):</span>
                                <span class="font-bold text-white font-mono">Rp 650.000</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-300">SPP Bulan Pertama:</span>
                                <span id="sim-spp" class="font-bold text-amber-300 font-mono">Rp 350.000 / bulan</span>
                            </div>
                        </div>

                        <div class="pt-4">
                            <div class="text-xs text-slate-400">Total Estimasi Awal Masuk:</div>
                            <div id="sim-total" class="text-2xl sm:text-3xl font-heading font-black text-amber-400 font-mono mt-1">Rp 6.250.000</div>
                            <p class="text-[11px] text-slate-400 mt-1 leading-relaxed">*DPP dapat diangsur selama 3 tahap pada semester pertama.</p>
                        </div>
                    </div>

                    <div class="pt-6">
                        <a href="#formulir" class="w-full py-3.5 rounded-2xl bg-amber-400 hover:bg-amber-500 text-slate-950 font-black text-center text-xs sm:text-sm flex items-center justify-center gap-2 shadow-lg transition">
                            <i class="fa-solid fa-file-pen"></i> Isi Formulir Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Formulir Pendaftaran Mandiri -->
<section id="formulir" class="py-12 sm:py-16 bg-white border-t border-slate-200 scroll-mt-32">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-10" data-aos="fade-up">
            <span class="text-upi-800 text-xs font-black uppercase tracking-widest bg-upi-50 px-3 py-1 rounded-full border border-upi-200">
                Formulir Daring
            </span>
            <h2 class="text-2xl sm:text-3xl font-heading font-black text-slate-900 mt-2">
                Pendaftaran Calon Siswa Baru
            </h2>
            <p class="text-slate-600 text-xs sm:text-sm mt-1">
                Lengkapi formulir di bawah ini dengan cermat sesuai data pada Kartu Keluarga (KK).
            </p>
        </div>

        <div class="bg-slate-50 p-5 sm:p-10 rounded-2xl sm:rounded-3xl border border-slate-200 shadow-md" data-aos="zoom-in" data-aos-duration="850">
            <form action="ppdb.php#formulir" method="POST" class="space-y-5 sm:space-y-6">
                <input type="hidden" name="action" value="register">

                <!-- BAGIAN 1: IDENTITAS CALON SISWA -->
                <div>
                    <h3 class="text-sm sm:text-base font-heading font-black text-slate-900 pb-2 border-b border-slate-200 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-child text-upi-700"></i> A. Identitas Calon Siswa
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap Siswa *</label>
                            <input type="text" name="nama_lengkap" required placeholder="Contoh: Muhammad Fauzan Adzim" 
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-upi-700 text-sm bg-white">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">NIK Siswa (16 Digit) *</label>
                            <input type="text" name="nik" required maxlength="16" placeholder="327801..." 
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-upi-700 text-sm bg-white">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Kelamin *</label>
                            <select name="jk" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-upi-700 text-sm bg-white">
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Tempat Lahir *</label>
                            <input type="text" name="tempat_lahir" required placeholder="Kota kelahiran" 
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-upi-700 text-sm bg-white">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Lahir *</label>
                            <input type="date" name="tanggal_lahir" required 
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-upi-700 text-sm bg-white">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Agama</label>
                            <input type="text" name="agama" value="Islam" 
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-upi-700 text-sm bg-white">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Asal Sekolah / TK</label>
                            <input type="text" name="asal_tk" placeholder="Nama TK asal" 
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-upi-700 text-sm bg-white">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Domisili Lengkap *</label>
                            <textarea name="alamat" rows="2" required placeholder="Jl. ... RT/RW ... Kelurahan ... Kecamatan ..." 
                                      class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-upi-700 text-sm bg-white"></textarea>
                        </div>
                    </div>
                </div>

                <!-- BAGIAN 2: DATA ORANG TUA / WALI -->
                <div class="pt-4">
                    <h3 class="text-sm sm:text-base font-heading font-black text-slate-900 pb-2 border-b border-slate-200 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-users text-upi-700"></i> B. Identitas Orang Tua / Wali
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Ayah Kandung</label>
                            <input type="text" name="nama_ayah" placeholder="Nama lengkap Ayah" 
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-upi-700 text-sm bg-white">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Ibu Kandung</label>
                            <input type="text" name="nama_ibu" placeholder="Nama lengkap Ibu" 
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-upi-700 text-sm bg-white">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Profesi Orang Tua</label>
                            <input type="text" name="pekerjaan_ortu" placeholder="Pekerjaan / Instansi" 
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-upi-700 text-sm bg-white">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp Aktif *</label>
                            <input type="tel" name="no_wa" required placeholder="08xxxxxxxxxx" 
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-upi-700 text-sm bg-white">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Email Orang Tua</label>
                            <input type="email" name="email" placeholder="email@contoh.com" 
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-upi-700 text-sm bg-white">
                        </div>
                    </div>
                </div>

                <!-- BAGIAN 3: PILIHAN JALUR PENDAFTARAN -->
                <div class="pt-4">
                    <h3 class="text-sm sm:text-base font-heading font-black text-slate-900 pb-2 border-b border-slate-200 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-route text-upi-700"></i> C. Pilihan Jalur Seleksi
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <label class="p-4 rounded-2xl border border-slate-300 bg-white flex items-center gap-3 cursor-pointer hover:border-upi-700 transition">
                            <input type="radio" name="jalur" value="Reguler" checked class="text-upi-800 focus:ring-upi-700">
                            <div>
                                <div class="text-xs font-bold text-slate-900">Jalur Reguler</div>
                                <div class="text-[11px] text-slate-500">Masyarakat Umum</div>
                            </div>
                        </label>
                        <label class="p-4 rounded-2xl border border-slate-300 bg-white flex items-center gap-3 cursor-pointer hover:border-upi-700 transition">
                            <input type="radio" name="jalur" value="Prestasi & Tahfidz" class="text-upi-800 focus:ring-upi-700">
                            <div>
                                <div class="text-xs font-bold text-slate-900">Jalur Prestasi / Tahfidz</div>
                                <div class="text-[11px] text-slate-500">Sertifikat / Hafalan</div>
                            </div>
                        </label>
                        <label class="p-4 rounded-2xl border border-slate-300 bg-white flex items-center gap-3 cursor-pointer hover:border-upi-700 transition">
                            <input type="radio" name="jalur" value="Civitas UPI" class="text-upi-800 focus:ring-upi-700">
                            <div>
                                <div class="text-xs font-bold text-slate-900">Civitas Akademika UPI</div>
                                <div class="text-[11px] text-slate-500">Keluarga Dosen / Tendik UPI</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-6 border-t border-slate-200">
                    <button type="submit" class="w-full py-4 rounded-full bg-upi-800 hover:bg-upi-900 text-white font-black text-sm sm:text-base shadow-lg transition transform hover:-translate-y-0.5">
                        <i class="fa-solid fa-paper-plane mr-2 text-amber-400"></i> Kirim Formulir Pendaftaran PPDB
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Cek Status Pendaftaran -->
<section id="cek-status" class="py-16 bg-slate-50 border-t border-slate-200 scroll-mt-32">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
        <span class="text-upi-800 text-xs font-black uppercase tracking-widest bg-upi-100/60 px-3 py-1 rounded-full border border-upi-200">
            Pelacakan Status
        </span>
        <h2 class="text-2xl sm:text-3xl font-heading font-black text-slate-900 mt-2 mb-2">
            Cek Status Pendaftaran Calon Siswa
        </h2>
        <p class="text-slate-600 text-xs sm:text-sm mb-6">
            Masukkan Nomor Registrasi (contoh: <code>REG-2026-0001</code>) atau NIK siswa.
        </p>

        <form action="ppdb.php#cek-status" method="POST" class="flex flex-col sm:flex-row gap-2 max-w-lg mx-auto">
            <input type="hidden" name="action" value="check_status">
            <input type="text" name="query" required value="<?= htmlspecialchars($searchedQuery) ?>" 
                   placeholder="Ketik Nomor Registrasi / NIK..." 
                   class="flex-1 px-4 py-3 rounded-full border border-slate-300 focus:ring-2 focus:ring-upi-700 text-sm bg-white">
            <button type="submit" class="px-7 py-3 rounded-full bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm transition">
                <i class="fa-solid fa-magnifying-glass mr-1"></i> Cek Status
            </button>
        </form>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
