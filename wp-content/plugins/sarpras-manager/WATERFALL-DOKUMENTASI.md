# Dokumentasi Metode Waterfall — Website Manajemen Sarana & Prasarana Sekolah

## 1. Analisis (Analysis)
- **Masalah:** Pencatatan inventaris sarana & prasarana masih menggunakan buku manual sehingga rawan hilang, sulit dicari, jadwal peminjaman bentrok, dan pelaporan kerusakan lambat ditindaklanjuti.
- **Tujuan:** Membangun website sekolah berbasis WordPress untuk mencatat, memantau, meminjam, melaporkan kerusakan, dan merekap aset sarpras secara terpusat.
- **Kebutuhan Fungsional (4 Pilar):**
  1. **Pendataan:** Manajemen Data Prasarana (gedung & ruang) dan Data Sarana (barang inventaris).
  2. **Peminjaman:** Formulir pengajuan, aturan peminjaman, serta jadwal & status peminjaman.
  3. **Pelaporan Kerusakan:** Formulir pelaporan kerusakan, status tindak lanjut, dan jadwal pemeliharaan.
  4. **Informasi & Laporan:** Statistik aset, pengumuman, profil sarpras, panduan/FAQ, serta ekspor rekap CSV/Excel & PDF.

## 2. Desain (Design)
- **Arsitektur 8 Menu / Halaman:**
  1. Beranda (`[sarpras_beranda]`)
  2. Profil Sekolah (`[sarpras_profil]`)
  3. Data Prasarana (`[sarpras_prasarana]`)
  4. Data Sarana (`[sarpras_sarana]`)
  5. Peminjaman (`[sarpras_peminjaman]`)
  6. Lapor Kerusakan (`[sarpras_kerusakan]`)
  7. Laporan (`[sarpras_laporan]`)
  8. Panduan dan Kontak (`[sarpras_panduan]`)
- **Palet Warna:**
  - `#1A1A1F` (Deep Obsidian — Topbar & Footer)
  - `#2D2B55` (Deep Indigo — Header, Judul, Tabel Header)
  - `#6A5ACD` (Royal Violet — Aksen Utama & Tombol Sekunder)
  - `#A678B9` (Soft Lavender — Aksen Kartu & Badge)
  - `#F0D9B5` (Warm Cream — Latar Section Lembut)
  - `#F4A62A` (Vibrant Amber — Tombol CTA Utama & Statistik)
- **Desain Basis Data:** 5 tabel kustom (`wp_sarpras_prasarana`, `wp_sarpras_sarana`, `wp_sarpras_peminjaman`, `wp_sarpras_kerusakan`, `wp_sarpras_pengumuman`).

## 3. Implementasi (Implementation)
- **Tema Kustom (`wp-content/themes/sarpras-sekolah/`):** `style.css`, `functions.php`, `header.php`, `footer.php`, `index.php`, `page.php`.
- **Plugin Kustom (`wp-content/plugins/sarpras-manager/`):** `sarpras-manager.php`, `includes/class-sarpras-db.php`, `includes/class-sarpras-shortcodes.php`, `includes/class-sarpras-ajax.php`, `includes/class-sarpras-admin.php`, `assets/js/sarpras-app.js`.

## 4. Pengujian (Testing)
- Uji aktivasi plugin (pembuatan 5 tabel, data awal otomatis, dan pembuatan 8 halaman + menu).
- Uji pencarian & filter kondisi pada tabel Data Prasarana & Data Sarana.
- Uji pengiriman formulir Peminjaman dan Lapor Kerusakan melalui AJAX hingga tersimpan di database.
- Uji pembaruan status pada dashboard WP Admin (`Sarpras Sekolah`) dan ekspor laporan CSV/PDF.

## 5. Pemeliharaan (Maintenance)
- Pembaruan berkala data inventaris dan pengumuman melalui menu **Sarpras Sekolah** di WP Admin.
- Backup rutin database WordPress dan pengecekan kondisi aset setiap semester.
