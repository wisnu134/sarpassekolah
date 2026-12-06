<?php
/**
 * Theme Footer
 *
 * @package Sarpras_Sekolah
 */
?>
<footer class="sp-footer sp-no-print">
    <div class="sp-container">
        <div class="sp-footer-grid">
            <div>
                <div class="sp-brand" style="color:#fff;margin-bottom:14px;">
                    <span class="sp-brand-badge">SP</span>
                    <span><?php bloginfo( 'name' ); ?></span>
                </div>
                <p style="font-size:0.92rem;opacity:0.85;">
                    Platform digital Manajemen Sarana dan Prasarana sekolah untuk pencatatan inventaris, peminjaman ruang/barang, dan pelaporan kerusakan secara terstruktur.
                </p>
            </div>
            <div>
                <h4>Menu Utama</h4>
                <ul>
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/profil-sekolah/' ) ); ?>">Profil Sekolah</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/data-prasarana/' ) ); ?>">Data Prasarana</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/data-sarana/' ) ); ?>">Data Sarana</a></li>
                </ul>
            </div>
            <div>
                <h4>Layanan Sarpras</h4>
                <ul>
                    <li><a href="<?php echo esc_url( home_url( '/peminjaman/' ) ); ?>">Peminjaman</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/lapor-kerusakan/' ) ); ?>">Lapor Kerusakan</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/laporan/' ) ); ?>">Laporan &amp; Rekap</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/panduan-dan-kontak/' ) ); ?>">Panduan &amp; Kontak</a></li>
                </ul>
            </div>
            <div>
                <h4>Kontak Admin Sarpras</h4>
                <ul>
                    <li>📍 Ruang Waka Sarpras, Lt. 1</li>
                    <li>📞 (021) 555-0192</li>
                    <li>✉️ sarpras@sekolah.sch.id</li>
                    <li>🛠️ Metode Pengembangan: Waterfall</li>
                </ul>
            </div>
        </div>
        <div class="sp-footer-bottom">
            <span>&copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?> — Sistem Informasi Manajemen Sarpras Sekolah.</span>
            <span>Dibangun dengan metode Waterfall (Analisis → Desain → Implementasi → Pengujian → Pemeliharaan)</span>
        </div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
