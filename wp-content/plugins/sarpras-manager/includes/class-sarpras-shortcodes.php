<?php
/**
 * Shortcodes for all 8 Sarpras Sekolah pages.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Sarpras_Shortcodes {

    public static function init() {
        add_shortcode( 'sarpras_beranda', array( __CLASS__, 'beranda' ) );
        add_shortcode( 'sarpras_profil', array( __CLASS__, 'profil' ) );
        add_shortcode( 'sarpras_prasarana', array( __CLASS__, 'prasarana' ) );
        add_shortcode( 'sarpras_sarana', array( __CLASS__, 'sarana' ) );
        add_shortcode( 'sarpras_peminjaman', array( __CLASS__, 'peminjaman' ) );
        add_shortcode( 'sarpras_kerusakan', array( __CLASS__, 'kerusakan' ) );
        add_shortcode( 'sarpras_laporan', array( __CLASS__, 'laporan' ) );
        add_shortcode( 'sarpras_panduan', array( __CLASS__, 'panduan' ) );
    }

    private static function status_badge( $status ) {
        $map = array(
            'Baik'         => 'sp-status-baik',
            'Disetujui'    => 'sp-status-baik',
            'Selesai'      => 'sp-status-baik',
            'Dikembalikan' => 'sp-status-baik',
            'Rusak Ringan' => 'sp-status-ringan',
            'Ringan'       => 'sp-status-ringan',
            'Menunggu'     => 'sp-status-ringan',
            'Sedang'       => 'sp-status-ringan',
            'Diproses'     => 'sp-status-proses',
            'Rusak Berat'  => 'sp-status-berat',
            'Berat'        => 'sp-status-berat',
            'Ditolak'      => 'sp-status-berat',
        );
        $cls = $map[ $status ] ?? 'sp-status-proses';
        return '<span class="sp-status ' . esc_attr( $cls ) . '">' . esc_html( $status ) . '</span>';
    }

    /**
     * 1. Beranda: Banner, sambutan singkat, statistik, pengumuman, layanan utama, & metode Waterfall
     */
    public static function beranda() {
        $stats = Sarpras_DB::get_stats();
        $pengumuman = Sarpras_DB::get_all( 'pengumuman', 'tanggal DESC LIMIT 3' );

        ob_start(); ?>
        <section class="sp-hero">
            <div class="sp-container sp-hero-grid">
                <div>
                    <span class="sp-badge">🏫 Manajemen Pendidikan • Sarana &amp; Prasarana</span>
                    <h1>Kelola Sarpras Sekolah <span>Lebih Rapi, Cepat &amp; Terpantau</span></h1>
                    <p>
                        Menggantikan buku inventaris manual dengan sistem digital terpadu untuk pendataan aset, peminjaman barang/ruang, pelaporan kerusakan, dan rekap informasi sekolah secara real-time.
                    </p>
                    <div class="sp-hero-actions">
                        <a href="<?php echo esc_url( home_url( '/data-sarana/' ) ); ?>" class="sp-btn sp-btn-primary">Lihat Data Sarana</a>
                        <a href="<?php echo esc_url( home_url( '/peminjaman/' ) ); ?>" class="sp-btn sp-btn-secondary">Ajukan Peminjaman</a>
                    </div>
                </div>
                <div class="sp-hero-visual">
                    <?php
                    $media = get_option( 'sarpras_media_settings', array() );
                    if ( ! empty( $media['hero_photo'] ) ) : ?>
                        <img src="<?php echo esc_url( $media['hero_photo'] ); ?>" alt="Sarana &amp; Prasarana Sekolah" class="sp-hero-photo" decoding="async">
                    <?php else : ?>
                        <div class="sp-blob-card">
                            <h3>Ringkasan Aset Sekolah</h3>
                            <p style="font-size:0.9rem;color:var(--sp-cream);margin:0;">Data terintegrasi langsung dari database inventaris sekolah.</p>
                            <div class="sp-blob-mini-grid">
                                <div class="sp-blob-mini">
                                    <strong><?php echo esc_html( $stats['total_ruang'] ); ?></strong>
                                    <span>Gedung &amp; Ruang</span>
                                </div>
                                <div class="sp-blob-mini">
                                    <strong><?php echo esc_html( $stats['total_barang'] ); ?></strong>
                                    <span>Unit Barang</span>
                                </div>
                                <div class="sp-blob-mini">
                                    <strong><?php echo esc_html( $stats['peminjaman_aktif'] ); ?></strong>
                                    <span>Peminjaman Aktif</span>
                                </div>
                                <div class="sp-blob-mini">
                                    <strong><?php echo esc_html( $stats['laporan_selesai'] ); ?></strong>
                                    <span>Perbaikan Selesai</span>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- 4 Highlight Fungsi Utama -->
        <section class="sp-section">
            <div class="sp-container">
                <div class="sp-section-header">
                    <span class="sp-eyebrow">Fungsi Utama Sistem</span>
                    <h2>Empat Pilar Manajemen Sarpras Digital</h2>
                    <p>Dirancang agar mudah digunakan oleh kepala sekolah, waka sarpras, guru, maupun staf administrasi.</p>
                </div>
                <div class="sp-grid-4">
                    <div class="sp-card">
                        <div class="sp-icon-badge sp-bg-indigo">📋</div>
                        <h3>Pendataan</h3>
                        <p>Mencatat seluruh gedung, ruang kelas, lab, dan barang inventaris lengkap dengan kondisi serta lokasinya.</p>
                    </div>
                    <div class="sp-card">
                        <div class="sp-icon-badge sp-bg-violet">🤝</div>
                        <h3>Peminjaman</h3>
                        <p>Pengajuan pinjam proyektor, alat lab, atau aula secara online dengan jadwal ketersediaan yang jelas.</p>
                    </div>
                    <div class="sp-card">
                        <div class="sp-icon-badge sp-bg-lavender">🛠️</div>
                        <h3>Pelaporan Rusak</h3>
                        <p>Laporkan kerusakan fasilitas dengan cepat dan pantau status tindak lanjut hingga selesai diperbaiki.</p>
                    </div>
                    <div class="sp-card">
                        <div class="sp-icon-badge sp-bg-amber">📊</div>
                        <h3>Informasi &amp; Rekap</h3>
                        <p>Menyajikan rekap kondisi aset, pengumuman pemeliharaan, serta ekspor laporan PDF/Excel siap cetak.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats Banner -->
        <section class="sp-stats-banner">
            <div class="sp-container">
                <div class="sp-stats-grid">
                    <div class="sp-stat-item">
                        <div class="sp-stat-num"><?php echo esc_html( $stats['total_ruang'] ); ?>+</div>
                        <div class="sp-stat-label">Prasarana &amp; Ruang</div>
                    </div>
                    <div class="sp-stat-item">
                        <div class="sp-stat-num"><?php echo esc_html( $stats['total_barang'] ); ?>+</div>
                        <div class="sp-stat-label">Total Unit Sarana</div>
                    </div>
                    <div class="sp-stat-item">
                        <div class="sp-stat-num"><?php echo esc_html( $stats['peminjaman_aktif'] ); ?></div>
                        <div class="sp-stat-label">Peminjaman Berjalan</div>
                    </div>
                    <div class="sp-stat-item">
                        <div class="sp-stat-num">5</div>
                        <div class="sp-stat-label">Tahap Metode Waterfall</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Pengumuman Terbaru -->
        <section class="sp-section sp-section-cream">
            <div class="sp-container">
                <div class="sp-section-header">
                    <span class="sp-eyebrow">Papan Informasi</span>
                    <h2>Pengumuman Sarpras Terbaru</h2>
                    <p>Informasi jadwal pemeliharaan, pendataan inventaris, dan pembaruan layanan sekolah.</p>
                </div>
                <div class="sp-grid-3">
                    <?php foreach ( $pengumuman as $pg ) : ?>
                        <div class="sp-card">
                            <span class="sp-badge" style="margin-bottom:10px;"><?php echo esc_html( $pg->kategori ); ?> • <?php echo esc_html( date_i18n( 'd M Y', strtotime( $pg->tanggal ) ) ); ?></span>
                            <h3 style="margin:0 0 10px;color:var(--sp-indigo);"><?php echo esc_html( $pg->judul ); ?></h3>
                            <p style="margin:0;color:var(--sp-muted);"><?php echo esc_html( $pg->isi ); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- 4 Pill Cards: Metode Waterfall -->
        <section class="sp-section">
            <div class="sp-container">
                <div class="sp-section-header">
                    <span class="sp-eyebrow">Metode Pengembangan</span>
                    <h2>Alur Pengembangan Waterfall yang Terstruktur</h2>
                    <p>Tahapan berurutan yang mudah dijelaskan dan didokumentasikan untuk kebutuhan manajemen sekolah.</p>
                </div>
                <div class="sp-grid-4">
                    <div class="sp-pill-card sp-pill-indigo">
                        <div style="font-size:2rem;">1️⃣</div>
                        <h3>Analisis</h3>
                        <p>Identifikasi masalah pencatatan buku manual &amp; kebutuhan pengguna sarpras sekolah.</p>
                    </div>
                    <div class="sp-pill-card sp-pill-violet">
                        <div style="font-size:2rem;">2️⃣</div>
                        <h3>Desain</h3>
                        <p>Perancangan arsitektur 8 menu, struktur database aset, dan palet warna modern.</p>
                    </div>
                    <div class="sp-pill-card sp-pill-lavender">
                        <div style="font-size:2rem;">3️⃣</div>
                        <h3>Implementasi</h3>
                        <p>Pembuatan tema &amp; plugin WordPress lengkap dengan fitur CRUD, filter, dan ekspor.</p>
                    </div>
                    <div class="sp-pill-card sp-pill-amber">
                        <div style="font-size:2rem;">4️⃣ &amp; 5️⃣</div>
                        <h3>Pengujian &amp; Pemeliharaan</h3>
                        <p>Uji fungsionalitas form &amp; tabel, dilanjutkan pemeliharaan rutin dan backup data.</p>
                    </div>
                </div>
            </div>
        </section>
        <?php
        return ob_get_clean();
    }

    /**
     * 2. Profil Sekolah: Identitas, visi misi, struktur sarpras, foto fasilitas
     */
    public static function profil() {
        ob_start(); ?>
        <div class="sp-grid-2" style="margin-bottom:36px;">
            <div class="sp-card">
                <span class="sp-badge">Identitas Sekolah</span>
                <h2 style="color:var(--sp-indigo);margin-top:0;">SMA Negeri Harapan Bangsa</h2>
                <table class="sp-table" style="min-width:100%;">
                    <tr><th>NPSN</th><td>20109999</td></tr>
                    <tr><th>Alamat</th><td>Jl. Pendidikan No. 10, Kec. Cendekia</td></tr>
                    <tr><th>Akreditasi</th><td>A (Unggul)</td></tr>
                    <tr><th>Bidang Pengelola</th><td>Wakil Kepala Sekolah Bidang Sarana &amp; Prasarana</td></tr>
                    <tr><th>Email Sarpras</th><td>sarpras@sekolah.sch.id</td></tr>
                </table>
            </div>
            <div class="sp-card">
                <span class="sp-badge">Visi &amp; Misi Sarpras</span>
                <h3 style="color:var(--sp-indigo);margin-top:0;">Visi Bidang Sarpras</h3>
                <p>Mewujudkan pengelolaan sarana dan prasarana sekolah yang tertib, transparan, modern, dan mendukung pembelajaran berkualitas.</p>
                <h3 style="color:var(--sp-indigo);">Misi Bidang Sarpras</h3>
                <ul style="padding-left:20px;color:var(--sp-muted);">
                    <li>Mengganti pencatatan inventaris manual menjadi sistem digital yang akurat.</li>
                    <li>Memastikan layanan peminjaman ruang dan alat berjalan tertib tanpa bentrok jadwal.</li>
                    <li>Menangani laporan kerusakan fasilitas secara cepat dan terjadwal.</li>
                </ul>
            </div>
        </div>

        <div class="sp-section-header">
            <span class="sp-eyebrow">Struktur Organisasi</span>
            <h2>Tim Pengelola Sarana &amp; Prasarana</h2>
        </div>
        <div class="sp-grid-3" style="margin-bottom:40px;">
            <div class="sp-card" style="text-align:center;">
                <div class="sp-icon-badge sp-bg-indigo" style="margin:0 auto 14px;border-radius:50%;width:72px;height:72px;">👨‍💼</div>
                <h3 style="margin:0 0 4px;">Drs. Hendra Wijaya</h3>
                <p style="color:var(--sp-violet);font-weight:700;margin:0 0 8px;">Penanggung Jawab (Kepala Sekolah)</p>
                <p style="font-size:0.9rem;color:var(--sp-muted);margin:0;">Mengawasi kebijakan pengadaan dan pemeliharaan aset sekolah.</p>
            </div>
            <div class="sp-card" style="text-align:center;">
                <div class="sp-icon-badge sp-bg-violet" style="margin:0 auto 14px;border-radius:50%;width:72px;height:72px;">👩‍🏫</div>
                <h3 style="margin:0 0 4px;">Ratna Sari, M.Pd</h3>
                <p style="color:var(--sp-violet);font-weight:700;margin:0 0 8px;">Waka Bidang Sarpras</p>
                <p style="font-size:0.9rem;color:var(--sp-muted);margin:0;">Mengelola perencanaan, inventarisasi, dan persetujuan peminjaman.</p>
            </div>
            <div class="sp-card" style="text-align:center;">
                <div class="sp-icon-badge sp-bg-amber" style="margin:0 auto 14px;border-radius:50%;width:72px;height:72px;">🛠️</div>
                <h3 style="margin:0 0 4px;">Dedi Kurniawan</h3>
                <p style="color:var(--sp-violet);font-weight:700;margin:0 0 8px;">Staff Inventaris &amp; Teknisi</p>
                <p style="font-size:0.9rem;color:var(--sp-muted);margin:0;">Melakukan pendataan harian, servis berkala, dan perbaikan fasilitas.</p>
            </div>
        </div>

        <div class="sp-section-header">
            <span class="sp-eyebrow">Fasilitas Sekolah</span>
            <h2>Foto &amp; Galeri Fasilitas Utama</h2>
        </div>
        <?php $media = get_option( 'sarpras_media_settings', array() ); ?>
        <div class="sp-grid-4">
            <div class="sp-pill-card sp-pill-indigo">
                <?php if ( ! empty( $media['fasilitas_1'] ) ) : ?><img src="<?php echo esc_url( $media['fasilitas_1'] ); ?>" alt="Lab Komputer" class="sp-facility-img" loading="lazy" decoding="async"><?php endif; ?>
                <h3>Lab Komputer</h3><p>40 unit PC modern &amp; jaringan LAN berkecepatan tinggi.</p>
            </div>
            <div class="sp-pill-card sp-pill-violet">
                <?php if ( ! empty( $media['fasilitas_2'] ) ) : ?><img src="<?php echo esc_url( $media['fasilitas_2'] ); ?>" alt="Perpustakaan" class="sp-facility-img" loading="lazy" decoding="async"><?php endif; ?>
                <h3>Perpustakaan</h3><p>Koleksi buku digital &amp; cetak dengan ruang baca nyaman.</p>
            </div>
            <div class="sp-pill-card sp-pill-lavender">
                <?php if ( ! empty( $media['fasilitas_3'] ) ) : ?><img src="<?php echo esc_url( $media['fasilitas_3'] ); ?>" alt="Lab IPA" class="sp-facility-img" loading="lazy" decoding="async"><?php endif; ?>
                <h3>Lab IPA Terpadu</h3><p>Peralatan praktikum Fisika, Kimia, dan Biologi lengkap.</p>
            </div>
            <div class="sp-pill-card sp-pill-amber">
                <?php if ( ! empty( $media['fasilitas_4'] ) ) : ?><img src="<?php echo esc_url( $media['fasilitas_4'] ); ?>" alt="Aula Serbaguna" class="sp-facility-img" loading="lazy" decoding="async"><?php endif; ?>
                <h3>Aula Serbaguna</h3><p>Kapasitas 200 orang dengan sistem audio &amp; proyektor.</p>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * 3. Data Prasarana: Tabel foto, kode, nama ruang, luas, kapasitas, kondisi
     */
    public static function prasarana() {
        $rows = Sarpras_DB::get_all( 'prasarana', 'kode ASC' );
        ob_start(); ?>
        <div class="sp-toolbar">
            <div class="sp-filter-group">
                <input type="text" class="sp-search-input" data-target-table="tbl-prasarana" placeholder="Cari kode, nama ruang, atau gedung...">
                <select class="sp-select" data-filter-table="tbl-prasarana" data-filter-col="6">
                    <option value="">Semua Kondisi</option>
                    <option value="Baik">Baik</option>
                    <option value="Rusak Ringan">Rusak Ringan</option>
                    <option value="Rusak Berat">Rusak Berat</option>
                </select>
            </div>
            <a href="<?php echo esc_url( admin_url( 'admin-post.php?action=sarpras_export_csv&type=prasarana' ) ); ?>" class="sp-btn sp-btn-primary">⬇ Unduh CSV</a>
        </div>

        <div class="sp-table-wrap">
            <table class="sp-table" id="tbl-prasarana">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Kode</th>
                        <th>Nama Ruang</th>
                        <th>Gedung</th>
                        <th>Luas</th>
                        <th>Kapasitas</th>
                        <th>Kondisi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $rows as $r ) : ?>
                        <tr>
                            <td><?php echo ! empty( $r->foto_url ) ? '<img src="' . esc_url( $r->foto_url ) . '" alt="' . esc_attr( $r->nama_ruang ) . '" class="sp-thumb" loading="lazy" decoding="async">' : '<span style="color:var(--sp-muted);font-size:0.8rem;">—</span>'; ?></td>
                            <td><strong><?php echo esc_html( $r->kode ); ?></strong></td>
                            <td><?php echo esc_html( $r->nama_ruang ); ?></td>
                            <td><?php echo esc_html( $r->gedung ); ?></td>
                            <td><?php echo esc_html( $r->luas ); ?></td>
                            <td><?php echo esc_html( $r->kapasitas ); ?> orang</td>
                            <td><?php echo self::status_badge( $r->kondisi ); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * 4. Data Sarana: Tabel foto, kode, nama barang, jumlah, tahun, kondisi, lokasi
     */
    public static function sarana() {
        $rows = Sarpras_DB::get_all( 'sarana', 'kode ASC' );
        ob_start(); ?>
        <div class="sp-toolbar">
            <div class="sp-filter-group">
                <input type="text" class="sp-search-input" data-target-table="tbl-sarana" placeholder="Cari kode, nama barang, atau lokasi...">
                <select class="sp-select" data-filter-table="tbl-sarana" data-filter-col="5">
                    <option value="">Semua Kondisi</option>
                    <option value="Baik">Baik</option>
                    <option value="Rusak Ringan">Rusak Ringan</option>
                    <option value="Rusak Berat">Rusak Berat</option>
                </select>
            </div>
            <a href="<?php echo esc_url( admin_url( 'admin-post.php?action=sarpras_export_csv&type=sarana' ) ); ?>" class="sp-btn sp-btn-primary">⬇ Unduh CSV</a>
        </div>

        <div class="sp-table-wrap">
            <table class="sp-table" id="tbl-sarana">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Tahun</th>
                        <th>Kondisi</th>
                        <th>Lokasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $rows as $r ) : ?>
                        <tr>
                            <td><?php echo ! empty( $r->foto_url ) ? '<img src="' . esc_url( $r->foto_url ) . '" alt="' . esc_attr( $r->nama_barang ) . '" class="sp-thumb" loading="lazy" decoding="async">' : '<span style="color:var(--sp-muted);font-size:0.8rem;">—</span>'; ?></td>
                            <td><strong><?php echo esc_html( $r->kode ); ?></strong></td>
                            <td><?php echo esc_html( $r->nama_barang ); ?> <small style="color:var(--sp-muted);">(<?php echo esc_html( $r->kategori ); ?>)</small></td>
                            <td><?php echo esc_html( $r->jumlah ); ?> unit</td>
                            <td><?php echo esc_html( $r->tahun ); ?></td>
                            <td><?php echo self::status_badge( $r->kondisi ); ?></td>
                            <td><?php echo esc_html( $r->lokasi ); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * 5. Peminjaman: Formulir pinjam, jadwal ketersediaan, aturan peminjaman
     */
    public static function peminjaman() {
        $list = Sarpras_DB::get_all( 'peminjaman', 'id DESC LIMIT 10' );
        ob_start(); ?>
        <div class="sp-grid-2" style="margin-bottom:36px;">
            <div class="sp-card">
                <h2 style="margin-top:0;color:var(--sp-indigo);">Formulir Peminjaman Sarpras</h2>
                <div id="sp-pinjam-alert" class="sp-alert"></div>
                <form id="sp-form-peminjaman">
                    <div class="sp-form-group">
                        <label>Nama Peminjam *</label>
                        <input type="text" name="nama_peminjam" class="sp-input" required placeholder="Contoh: Budi Santoso, S.Pd / OSIS">
                    </div>
                    <div class="sp-form-group">
                        <label>Unit / Kelas / Jabatan *</label>
                        <input type="text" name="unit_kelas" class="sp-input" required placeholder="Contoh: Guru IPA / Kelas XI-A">
                    </div>
                    <div class="sp-grid-2" style="gap:12px;">
                        <div class="sp-form-group">
                            <label>Jenis Aset *</label>
                            <select name="jenis" class="sp-select">
                                <option value="Sarana">Sarana (Barang/Alat)</option>
                                <option value="Prasarana">Prasarana (Ruang/Aula)</option>
                            </select>
                        </div>
                        <div class="sp-form-group">
                            <label>Jumlah *</label>
                            <input type="number" name="jumlah" class="sp-input" value="1" min="1" required>
                        </div>
                    </div>
                    <div class="sp-form-group">
                        <label>Nama Barang / Ruang yang Dipinjam *</label>
                        <input type="text" name="item_dipinjam" class="sp-input" required placeholder="Contoh: Proyektor LCD Epson / Aula Serbaguna">
                    </div>
                    <div class="sp-grid-2" style="gap:12px;">
                        <div class="sp-form-group">
                            <label>Tanggal Pinjam *</label>
                            <input type="date" name="tgl_pinjam" class="sp-input" required>
                        </div>
                        <div class="sp-form-group">
                            <label>Tanggal Kembali *</label>
                            <input type="date" name="tgl_kembali" class="sp-input" required>
                        </div>
                    </div>
                    <div class="sp-form-group">
                        <label>Keperluan</label>
                        <textarea name="keperluan" rows="3" class="sp-textarea" placeholder="Jelaskan kegiatan atau tujuan peminjaman"></textarea>
                    </div>
                    <button type="submit" class="sp-btn sp-btn-primary">Kirim Pengajuan Peminjaman</button>
                </form>
            </div>

            <div>
                <div class="sp-card" style="margin-bottom:24px;background:rgba(240,217,181,0.35);">
                    <h3 style="margin-top:0;color:var(--sp-indigo);">📌 Aturan Peminjaman</h3>
                    <ol style="padding-left:20px;margin:0;color:var(--sp-text);">
                        <li>Pengajuan peminjaman ruang (Aula/Lab) dilakukan minimal <strong>H-2</strong> sebelum kegiatan.</li>
                        <li>Peminjam wajib memeriksa kondisi barang/ruang sebelum dan sesudah pemakaian.</li>
                        <li>Pengembalian barang maksimal pukul <strong>15.00 WIB</strong> pada tanggal kembali.</li>
                        <li>Segera laporkan melalui menu <em>Lapor Kerusakan</em> jika terjadi kendala teknis.</li>
                    </ol>
                </div>

                <div class="sp-card">
                    <h3 style="margin-top:0;color:var(--sp-indigo);">📅 Jadwal &amp; Status Peminjaman</h3>
                    <div class="sp-table-wrap" style="box-shadow:none;">
                        <table class="sp-table" style="min-width:100%;">
                            <thead>
                                <tr>
                                    <th>Peminjam</th>
                                    <th>Barang/Ruang</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ( $list as $pm ) : ?>
                                    <tr>
                                        <td><?php echo esc_html( $pm->nama_peminjam ); ?></td>
                                        <td><?php echo esc_html( $pm->item_dipinjam ); ?> (<?php echo esc_html( $pm->jumlah ); ?>)</td>
                                        <td><?php echo esc_html( $pm->tgl_pinjam ); ?> s/d <?php echo esc_html( $pm->tgl_kembali ); ?></td>
                                        <td><?php echo self::status_badge( $pm->status ); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * 6. Lapor Kerusakan: Formulir pelaporan, status tindak lanjut, jadwal pemeliharaan
     */
    public static function kerusakan() {
        $list = Sarpras_DB::get_all( 'kerusakan', 'id DESC LIMIT 12' );
        ob_start(); ?>
        <div class="sp-grid-2" style="margin-bottom:36px;">
            <div class="sp-card">
                <h2 style="margin-top:0;color:var(--sp-indigo);">Formulir Lapor Kerusakan</h2>
                <p style="color:var(--sp-muted);font-size:0.92rem;">Laporkan barang atau ruangan yang mengalami kerusakan agar segera dijadwalkan perbaikannya.</p>
                <div id="sp-rusak-alert" class="sp-alert"></div>
                <form id="sp-form-kerusakan">
                    <div class="sp-form-group">
                        <label>Nama Pelapor *</label>
                        <input type="text" name="pelapor" class="sp-input" required placeholder="Nama guru / siswa / staf">
                    </div>
                    <div class="sp-form-group">
                        <label>Barang / Ruang yang Rusak *</label>
                        <input type="text" name="objek_rusak" class="sp-input" required placeholder="Contoh: Proyektor Kelas X-A / AC Lab Komputer">
                    </div>
                    <div class="sp-grid-2" style="gap:12px;">
                        <div class="sp-form-group">
                            <label>Lokasi *</label>
                            <input type="text" name="lokasi" class="sp-input" required placeholder="Contoh: Gedung A Lt. 1">
                        </div>
                        <div class="sp-form-group">
                            <label>Tingkat Kerusakan *</label>
                            <select name="tingkat" class="sp-select">
                                <option value="Ringan">Ringan</option>
                                <option value="Sedang">Sedang</option>
                                <option value="Berat">Berat</option>
                            </select>
                        </div>
                    </div>
                    <div class="sp-form-group">
                        <label>Deskripsi Kerusakan *</label>
                        <textarea name="deskripsi" rows="4" class="sp-textarea" required placeholder="Jelaskan kondisi kerusakan secara singkat dan jelas"></textarea>
                    </div>
                    <button type="submit" class="sp-btn sp-btn-primary">Kirim Laporan Kerusakan</button>
                </form>
            </div>

            <div class="sp-card">
                <h3 style="margin-top:0;color:var(--sp-indigo);">🛠️ Status Tindak Lanjut &amp; Jadwal Pemeliharaan</h3>
                <div class="sp-table-wrap" style="box-shadow:none;">
                    <table class="sp-table" style="min-width:100%;">
                        <thead>
                            <tr>
                                <th>Objek &amp; Lokasi</th>
                                <th>Tingkat</th>
                                <th>Jadwal Perbaikan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ( $list as $k ) : ?>
                                <tr>
                                    <td>
                                        <strong><?php echo esc_html( $k->objek_rusak ); ?></strong><br>
                                        <small style="color:var(--sp-muted);"><?php echo esc_html( $k->lokasi ); ?> • Pelapor: <?php echo esc_html( $k->pelapor ); ?></small>
                                    </td>
                                    <td><?php echo self::status_badge( $k->tingkat ); ?></td>
                                    <td><?php echo $k->jadwal_pemeliharaan ? esc_html( $k->jadwal_pemeliharaan ) : '<em>Menunggu jadwal</em>'; ?></td>
                                    <td><?php echo self::status_badge( $k->status ); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * 7. Laporan: Rekap inventaris & kondisi aset, unduhan PDF/Excel
     */
    public static function laporan() {
        $prasarana = Sarpras_DB::get_all( 'prasarana', 'kode ASC' );
        $sarana    = Sarpras_DB::get_all( 'sarana', 'kode ASC' );

        $count_cond = function( $items ) {
            $res = array( 'Baik' => 0, 'Rusak Ringan' => 0, 'Rusak Berat' => 0 );
            foreach ( $items as $it ) {
                if ( isset( $res[ $it->kondisi ] ) ) {
                    $res[ $it->kondisi ]++;
                }
            }
            return $res;
        };

        $c_pras = $count_cond( $prasarana );
        $c_sar  = $count_cond( $sarana );

        ob_start(); ?>
        <div class="sp-toolbar sp-no-print">
            <div>
                <h2 style="margin:0;color:var(--sp-indigo);">Rekap Inventaris &amp; Kondisi Aset</h2>
                <p style="margin:4px 0 0;color:var(--sp-muted);">Unduh laporan dalam format Excel (CSV) atau cetak menjadi PDF.</p>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <a href="<?php echo esc_url( admin_url( 'admin-post.php?action=sarpras_export_csv&type=sarana' ) ); ?>" class="sp-btn sp-btn-primary">⬇ Excel/CSV Sarana</a>
                <a href="<?php echo esc_url( admin_url( 'admin-post.php?action=sarpras_export_csv&type=prasarana' ) ); ?>" class="sp-btn sp-btn-secondary">⬇ Excel/CSV Prasarana</a>
                <button type="button" onclick="window.print()" class="sp-btn sp-btn-outline">🖨️ Cetak / Simpan PDF</button>
            </div>
        </div>

        <div class="sp-grid-2" style="margin-bottom:30px;">
            <div class="sp-card">
                <h3 style="margin-top:0;color:var(--sp-indigo);">Rekap Kondisi Prasarana (Ruang)</h3>
                <table class="sp-table" style="min-width:100%;">
                    <tr><td>Baik</td><td><?php echo self::status_badge( 'Baik' ); ?></td><td><strong><?php echo esc_html( $c_pras['Baik'] ); ?></strong> ruang</td></tr>
                    <tr><td>Rusak Ringan</td><td><?php echo self::status_badge( 'Rusak Ringan' ); ?></td><td><strong><?php echo esc_html( $c_pras['Rusak Ringan'] ); ?></strong> ruang</td></tr>
                    <tr><td>Rusak Berat</td><td><?php echo self::status_badge( 'Rusak Berat' ); ?></td><td><strong><?php echo esc_html( $c_pras['Rusak Berat'] ); ?></strong> ruang</td></tr>
                </table>
            </div>
            <div class="sp-card">
                <h3 style="margin-top:0;color:var(--sp-indigo);">Rekap Kondisi Sarana (Jenis Barang)</h3>
                <table class="sp-table" style="min-width:100%;">
                    <tr><td>Baik</td><td><?php echo self::status_badge( 'Baik' ); ?></td><td><strong><?php echo esc_html( $c_sar['Baik'] ); ?></strong> jenis</td></tr>
                    <tr><td>Rusak Ringan</td><td><?php echo self::status_badge( 'Rusak Ringan' ); ?></td><td><strong><?php echo esc_html( $c_sar['Rusak Ringan'] ); ?></strong> jenis</td></tr>
                    <tr><td>Rusak Berat</td><td><?php echo self::status_badge( 'Rusak Berat' ); ?></td><td><strong><?php echo esc_html( $c_sar['Rusak Berat'] ); ?></strong> jenis</td></tr>
                </table>
            </div>
        </div>

        <div class="sp-card">
            <h3 style="margin-top:0;color:var(--sp-indigo);">Lampiran Ringkas Data Sarana Sekolah</h3>
            <?php echo self::sarana(); ?>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * 8. Panduan dan Kontak: Cara pakai, FAQ, kontak admin
     */
    public static function panduan() {
        $faqs = array(
            array(
                'q' => 'Bagaimana cara mengajukan peminjaman barang atau ruangan?',
                'a' => 'Buka menu Peminjaman, isi formulir lengkap dengan tanggal pinjam & kembali, lalu klik Kirim Pengajuan. Status persetujuan dapat dipantau langsung di tabel Jadwal Peminjaman.',
            ),
            array(
                'q' => 'Bagaimana jika ada proyektor atau fasilitas kelas yang rusak?',
                'a' => 'Gunakan menu Lapor Kerusakan, tuliskan lokasi dan deskripsi kerusakan. Tim teknisi sarpras akan menjadwalkan perbaikan dan memperbarui status tindak lanjut.',
            ),
            array(
                'q' => 'Apakah data inventaris bisa diunduh untuk laporan kepala sekolah?',
                'a' => 'Ya, buka menu Laporan. Tersedia tombol unduh Excel (CSV) untuk Sarana & Prasarana serta tombol Cetak / Simpan PDF.',
            ),
            array(
                'q' => 'Mengapa website ini menggunakan metode Waterfall?',
                'a' => 'Metode Waterfall memiliki alur berurutan (Analisis → Desain → Implementasi → Pengujian → Pemeliharaan) sehingga mudah didokumentasikan dan dipahami oleh pihak sekolah.',
            ),
        );

        ob_start(); ?>
        <div class="sp-grid-2" style="margin-bottom:36px;">
            <div class="sp-card">
                <h2 style="margin-top:0;color:var(--sp-indigo);">📘 Cara Pakai Website Sarpras</h2>
                <ol style="padding-left:20px;color:var(--sp-text);">
                    <li><strong>Cek Data Aset:</strong> Gunakan menu <em>Data Prasarana</em> &amp; <em>Data Sarana</em> untuk melihat daftar ruang dan barang beserta kondisinya.</li>
                    <li><strong>Ajukan Peminjaman:</strong> Isi formulir di menu <em>Peminjaman</em> sebelum menggunakan alat atau ruang bersama.</li>
                    <li><strong>Laporkan Kerusakan:</strong> Segera laporkan fasilitas bermasalah melalui menu <em>Lapor Kerusakan</em>.</li>
                    <li><strong>Unduh Rekap:</strong> Kepala sekolah atau admin dapat mengunduh laporan PDF/CSV di menu <em>Laporan</em>.</li>
                </ol>
            </div>

            <div class="sp-card" style="background:linear-gradient(135deg, var(--sp-indigo), var(--sp-violet));color:#fff;">
                <h2 style="margin-top:0;color:#fff;">📞 Kontak Admin Sarpras</h2>
                <p style="color:var(--sp-cream);">Butuh bantuan mendesak terkait fasilitas atau persetujuan peminjaman? Hubungi tim kami:</p>
                <ul style="list-style:none;padding:0;margin:0;line-height:2;">
                    <li>📍 <strong>Lokasi:</strong> Ruang Waka Sarpras, Gedung Utama Lt. 1</li>
                    <li>👤 <strong>Koordinator:</strong> Ratna Sari, M.Pd</li>
                    <li>📱 <strong>WhatsApp / Telp:</strong> (021) 555-0192</li>
                    <li>✉️ <strong>Email:</strong> sarpras@sekolah.sch.id</li>
                    <li>🕒 <strong>Jam Layanan:</strong> Senin – Jumat, 07.00 – 15.30 WIB</li>
                </ul>
            </div>
        </div>

        <div class="sp-section-header">
            <span class="sp-eyebrow">Bantuan Pengguna</span>
            <h2>Pertanyaan yang Sering Diajukan (FAQ)</h2>
        </div>
        <div style="max-width:820px;margin:0 auto;">
            <?php foreach ( $faqs as $idx => $faq ) : ?>
                <div class="sp-faq-item <?php echo $idx === 0 ? 'open' : ''; ?>">
                    <button type="button" class="sp-faq-q">
                        <span><?php echo esc_html( $faq['q'] ); ?></span>
                        <span>▾</span>
                    </button>
                    <div class="sp-faq-a">
                        <p style="margin:0;"><?php echo esc_html( $faq['a'] ); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php
        return ob_get_clean();
    }
}
