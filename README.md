# SD Laboratorium UPI Kampus Tasikmalaya - Website Resmi

Website resmi dan modern untuk **SD Laboratorium UPI Kampus Tasikmalaya** (NPSN: `69892515`, Terakreditasi `A`), sekolah dasar laboratorium percontohan di bawah naungan **Universitas Pendidikan Indonesia (UPI)**.

---

## 🌟 Fitur Utama Website

1. **Beranda Interaktif (`index.php`)**:
   - Hero banner responsif dengan badge akreditasi, statistik sekolah, dan tombol CTA.
   - Running announcement ticker (pengumuman berjalan).
   - 4 Pilar keunggulan sekolah laboratorium.
   - Sambutan resmi Kepala Sekolah (**Chusna Arifah, M.Pd., Gr.**).
   - Sorotan program unggulan (Pengling, PjBL, Karakter Islami).
   - Warta & berita terbaru.
   - Testimoni orang tua peserta didik.

2. **Profil Sekolah Lengkap (`profil.php`)**:
   - Sambutan lengkap pimpinan sekolah.
   - Visi, Misi, Tujuan & Budaya 5S (Senyum, Salam, Sapa, Sopan, Santun).
   - Sejarah singkat & Data Pokok Sekolah (NPSN, SK, Status Akreditasi).
   - Direktori Dewan Pendidik & Tenaga Kependidikan (Guru & Tendik).
   - Bagan struktur organisasi tata kelola.

3. **Akademik & Inovasi Pembelajaran (`akademik.php`)**:
   - Implementasi Kurikulum Merdeka & Pendekatan Saintifik.
   - Program khas **Pengenalan Lingkungan (Pengling)** & *outdoor study*.
   - **Project-Based Learning (PjBL)** & Creative Talent Day / Market Day.
   - Pembiasaan karakter IMTAQ, Sholat Dhuha, & Tahfidzul Qur'an Juz 30.
   - Jam kegiatan belajar harian (Fase A, B, dan C) serta agenda mingguan.

4. **Kesiswaan & Ekstrakurikuler (`kesiswaan.php`)**:
   - 8+ Ekstrakurikuler (Pramuka, Tahfidz, Seni Tari Tradisional, Futsal, Robotik & TIK Cilik, English Club, Dokter Kecil, Paduan Suara).
   - Rekam jejak prestasi siswa di tingkat Kota Tasikmalaya dan Provinsi Jawa Barat.
   - Pendekatan disiplin positif ramah anak (*zero bullying*).

5. **Fasilitas & Sarana Prasarana (`fasilitas.php`)**:
   - Ruang kelas multimedia ber-AC & proyektor interaktif.
   - Laboratorium Komputer & TIK terhubung serat optik.
   - Perpustakaan & Pojok Literasi.
   - Lapangan serbaguna & Halaman kreativitas siswa.
   - Musholla As-Salam, UKS & Posko Dokter Kecil, serta Kantin Sehat.
   - Standar keamanan: CCTV 24 Jam dan integrasi kawasan pendidikan Dadaha.

6. **Galeri Dokumentasi & Video (`galeri.php`)**:
   - Filter kategori interaktif (Pembelajaran, Pengling, Ekstrakurikuler, Prestasi).
   - Modal Lightbox viewer untuk melihat foto resolusi penuh.
   - Tautan video dokumentasi kegiatan siswa.

7. **Warta & Pengumuman (`berita.php` & `berita-detail.php`)**:
   - Pencarian artikel dan filter kategori berita.
   - Halaman detail berita lengkap dengan fitur bagikan (WhatsApp, Facebook, Salin Link).
   - Widget berita terkait.

8. **Portal PPDB Online Terpadu (`ppdb.php`)**:
   - Jadwal gelombang pendaftaran & persyaratan lengkap.
   - Formulir pendaftaran calon siswa baru (*multi-section*).
   - Menghasilkan **Nomor Registrasi Unik** otomatis (format: `REG-2026-XXXX`).
   - Fitur **Cetak Bukti Tanda Pendaftaran** (*Print Ready*).
   - Fitur **Cek Status Pendaftaran Real-Time** cukup dengan mengetik Nomor Registrasi atau NIK siswa!

9. **Kontak & Layanan Pengaduan (`kontak.php`)**:
   - Alamat lengkap, nomor telepon resmi `(0265) 7527155`, nomor alternatif, dan email.
   - Tombol langsung chat WhatsApp Humas `+62 852-2028-4474`.
   - Google Maps interaktif terintegrasi kawasan Dadaha Tasikmalaya.
   - Formulir kirim aspirasi/pesan online.
   - Frequently Asked Questions (FAQ) interaktif dengan accordion.

10. **Portal Admin & Panitia PPDB (`admin/index.php`)**:
    - Kelola data pendaftar PPDB Online.
    - Ubah status pendaftaran (Menunggu Verifikasi, Berkas Terverifikasi, Jadwal Observasi, Diterima).
    - Cetak rekapitulasi data calon siswa.
    - Publikasikan berita/pengumuman baru ke website.
    - Kredensial Login:
      - **Username:** `admin`
      - **Password:** `sdlab2026`

---

## 🚀 Cara Menjalankan Website

### Melalui XAMPP (Apache):
1. Buka aplikasi **XAMPP Control Panel**.
2. Klik tombol **Start** pada modul **Apache**.
3. Buka peramban (browser) dan akses URL:
   ```
   http://localhost/sdlabupi/
   ```
4. Untuk mengakses dashboard admin / panitia:
   ```
   http://localhost/sdlabupi/admin/
   ```

### Atau Melalui PHP Built-in Server (Terminal):
Jalankan perintah berikut di folder `c:\xampp\htdocs\sdlabupi`:
```powershell
php -S localhost:8000
```
Lalu buka di browser: `http://localhost:8000`

---

## 📁 Struktur Direktori
```
sdlabupi/
├── admin/
│   └── index.php           # Dashboard Admin & Panitia PPDB
├── assets/
│   ├── css/
│   │   └── style.css       # Custom styling & print layout
│   ├── images/
│   │   └── logo.svg        # Vektor logo resmi SD Lab UPI
│   └── js/
│       └── main.js         # Interaktivitas UI & Lightbox
├── data/
│   ├── news_articles.json  # Data artikel & berita
│   ├── ppdb_submissions.json # Data pendaftar PPDB
│   └── contact_messages.json # Data pesan kontak
├── includes/
│   ├── config.php          # Informasi sekolah & konstanta global
│   ├── data.php            # Model data dinamis & statis
│   ├── topbar.php          # Bar atas kontak & akreditasi
│   ├── navbar.php          # Menu navigasi responsif
│   ├── header.php          # HTML head, Tailwind CSS & FontAwesome
│   └── footer.php          # Footer, peta, hak cipta & floating WA
├── index.php               # Beranda utama
├── profil.php              # Profil sekolah & dewan guru
├── akademik.php            # Kurikulum Merdeka & program pengling
├── fasilitas.php           # Fasilitas sarana & prasarana
├── kesiswaan.php           # Ekstrakurikuler & prestasi siswa
├── galeri.php              # Galeri foto & video kegiatan
├── berita.php              # Daftar artikel & pengumuman
├── berita-detail.php       # Halaman baca warta lengkap
├── ppdb.php                # Portal pendaftaran online & tracking status
├── kontak.php              # Informasi kontak & peta Dadaha
└── README.md               # Dokumentasi proyek
```
