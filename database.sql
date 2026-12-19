-- Database Schema for SD Laboratorium UPI Kampus Tasikmalaya
-- Import this file via phpMyAdmin or MySQL CLI if needed

CREATE DATABASE IF NOT EXISTS `db_sdlabupi`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_sdlabupi`;

-- 0. Tabel Admin / Panitia PPDB
CREATE TABLE IF NOT EXISTS `admin` (
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` VARCHAR(50) NOT NULL DEFAULT 'Administrator / Panitia PPDB',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 1. Tabel Warta & Pengumuman Sekolah
CREATE TABLE IF NOT EXISTS `news_articles` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(255) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `category` VARCHAR(100) NOT NULL DEFAULT 'Berita',
  `date` DATE NOT NULL,
  `author` VARCHAR(150) NOT NULL DEFAULT 'Humas SD Lab UPI',
  `thumbnail` VARCHAR(255) NOT NULL DEFAULT 'assets/images/hero-gedung.jpg',
  `summary` TEXT NOT NULL,
  `content` LONGTEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabel Pendaftar PPDB Online
CREATE TABLE IF NOT EXISTS `ppdb_submissions` (
  `id` VARCHAR(30) NOT NULL,
  `nama_lengkap` VARCHAR(150) NOT NULL,
  `nik` VARCHAR(20) NOT NULL,
  `jk` VARCHAR(20) NOT NULL,
  `tempat_lahir` VARCHAR(100) NOT NULL,
  `tanggal_lahir` DATE DEFAULT NULL,
  `agama` VARCHAR(50) NOT NULL DEFAULT 'Islam',
  `asal_tk` VARCHAR(150) DEFAULT NULL,
  `alamat` TEXT DEFAULT NULL,
  `nama_ayah` VARCHAR(150) DEFAULT NULL,
  `nama_ibu` VARCHAR(150) DEFAULT NULL,
  `pekerjaan_ortu` VARCHAR(150) DEFAULT NULL,
  `no_wa` VARCHAR(30) NOT NULL,
  `email` VARCHAR(150) DEFAULT NULL,
  `jalur` VARCHAR(50) NOT NULL DEFAULT 'Reguler',
  `status` VARCHAR(50) NOT NULL DEFAULT 'Menunggu Verifikasi',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_nik` (`nik`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabel Pesan Kontak & Reservasi School Tour
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` VARCHAR(40) NOT NULL,
  `nama` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) DEFAULT NULL,
  `telepon` VARCHAR(30) DEFAULT NULL,
  `subjek` VARCHAR(255) DEFAULT NULL,
  `pesan` TEXT NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed Data Awal Warta Sekolah
INSERT IGNORE INTO `news_articles` (`id`, `slug`, `title`, `category`, `date`, `author`, `thumbnail`, `summary`, `content`) VALUES
(1, 'penerimaan-peserta-didik-baru-ppdb-2026-2027', 'Pembukaan Penerimaan Peserta Didik Baru (PPDB) Tahun Ajaran 2026/2027', 'Pengumuman', '2026-11-01', 'Panitia PPDB', 'assets/images/hero-gedung.jpg', 'SD Laboratorium UPI Kampus Tasikmalaya resmi membuka pendaftaran peserta didik baru (PPDB) gelombang 1 dengan berbagai program beasiswa dan kuota terbatas.', '<p>SD Laboratorium UPI Kampus Tasikmalaya dengan bangga mengumumkan dibukanya Penerimaan Peserta Didik Baru (PPDB) untuk Tahun Ajaran 2026/2027. Sebagai sekolah percontohan di bawah naungan Universitas Pendidikan Indonesia, kami terus berkomitmen menyelenggarakan pendidikan dasar modern, unggul, berkarakter, dan ramah anak.</p><p>Pendaftaran dibuka melalui jalur daring (online) melalui portal resmi sekolah ini maupun layanan langsung di sekretariat panitia PPDB Kampus UPI Tasikmalaya Jl. Dadaha No. 18. Kuota kelas terbatas guna menjaga rasio ideal antara guru dan peserta didik demi ketercapaian kualitas pembelajaran interaktif maksimal.</p><h4>Jadwal Pendaftaran:</h4><ul><li><strong>Gelombang 1:</strong> 1 November 2026 - 31 Desember 2026 (Diskon Khusus DPP)</li><li><strong>Gelombang 2:</strong> 5 Januari 2027 - 28 Februari 2027</li><li><strong>Observasi & Tes Kematangan:</strong> Dilaksanakan secara berkala setiap Sabtu</li></ul><p>Segera daftarkan putra-putri tercinta Anda melalui tombol menu <strong>PPDB Online</strong> di atas atau hubungi tim humas kami melalui WhatsApp di 0852-2028-4474.</p>'),
(2, 'kegiatan-pengenalan-lingkungan-pengling-edukasi-sains-alam', 'Eksplorasi Sains Alam Melalui Program Pengenalan Lingkungan (Pengling)', 'Kegiatan', '2026-10-24', 'Tim Pembelajaran Luar Kelas', 'assets/images/kegiatan-pengling.jpg', 'Siswa-siswi kelas 4 dan 5 antusias mengikuti kegiatan outdoor study Pengling dalam rangka mengamati keanekaragaman flora dan ekosistem perairan.', '<p>Sebagai implementasi kurikulum merdeka berbasis lingkungan hidup, SD Laboratorium UPI Tasikmalaya menyelenggarakan kegiatan rutin Pengenalan Lingkungan (Pengling). Pada periode kali ini, siswa diajak mengeksplorasi ekosistem alami dan mempraktikkan langsung metode ilmiah (scientific approach) dengan mengamati, mencatat, dan mendiskusikan temuan mereka.</p><p>Didampingi oleh para guru pamong dan mahasiswa peneliti PGSD UPI Tasikmalaya, peserta didik belajar cara mengidentifikasi jenis tanaman obat, mengukur kualitas air sederhana, serta menanam bibit pohon dalam rangka kampanye cinta bumi sejak dini.</p>'),
(3, 'prestasi-gemilang-olimpiade-sains-matematika-tingkat-jawa-barat', 'Siswa SD Lab UPI Raih Medali Emas Olimpiade Sains & Matematika Tingkat Jawa Barat', 'Prestasi', '2026-10-15', 'Kesiswaan', 'assets/images/prestasi-olimpiade.jpg', 'Selamat kepada ananda Muhammad Fauzan dan Raisa Az-Zahra atas raihan medali emas dan perak pada ajang Kompetisi Sains Siswa Berprestasi se-Jawa Barat.', '<p>Kabar membanggakan kembali dipersembahkan oleh duta-duta prestasi SD Laboratorium UPI Kampus Tasikmalaya. Dalam ajang bergengsi Kompetisi Sains dan Penalaran Matematika Dasar Tingkat Provinsi Jawa Barat yang berlangsung di Bandung, perwakilan sekolah berhasil menyabet gelar Juara 1 Medali Emas dan Juara 2 Medali Perak.</p><p>Kepala Sekolah SD Lab UPI Tasikmalaya, Ibu Chusna Arifah, M.Pd., Gr., menyampaikan apresiasi setinggi-tingginya kepada para siswa, guru pembimbing klub olimpiade, serta orang tua yang senantiasa memberikan doa dan dukungan penuh.</p>'),
(4, 'kolaborasi-riset-pembelajaran-inovatif-dosen-pgsd-upi', 'Riset Kolaboratif Dosen PGSD UPI & Guru SD Lab Kembangkan Media Interaktif Digital', 'Akademik', '2026-09-28', 'Humas UPI', 'assets/images/riset-pgsd-upi.jpg', 'Sebagai laboratorium percontohan, sekolah menjadi pusat uji coba media edukasi augmented reality (AR) karya tim peneliti dosen Universitas Pendidikan Indonesia.', '<p>Fungsi utama sekolah laboratorium adalah menjadi wadah pengembangan, pengujian, dan diseminasi inovasi pendidikan. Pekan ini, tim dosen peneliti dari Program Studi PGSD UPI Kampus Tasikmalaya bersama para guru kelas meluncurkan modul ajar berbantuan teknologi Augmented Reality (AR) untuk mata pelajaran IPAS.</p><p>Peserta didik tampak sangat antusias melihat visualisasi tata surya 3D dan anatomi tubuh secara interaktif melalui tablet sekolah. Model pembelajaran ini diharapkan menjadi rujukan nasional bagi sekolah dasar lainnya.</p>');
