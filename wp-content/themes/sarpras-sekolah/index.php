<?php
/**
 * Main Index / Front Page Template
 *
 * @package Sarpras_Sekolah
 */

get_header();

if ( is_front_page() && shortcode_exists( 'sarpras_beranda' ) ) {
    echo do_shortcode( '[sarpras_beranda]' );
} else {
    ?>
    <section class="sp-page-banner">
        <div class="sp-container">
            <h1><?php echo is_home() ? 'Berita &amp; Pengumuman Sarpras' : get_the_archive_title(); ?></h1>
            <p>Informasi terbaru terkait pengelolaan sarana dan prasarana sekolah.</p>
        </div>
    </section>
    <main class="sp-container sp-section">
        <?php if ( have_posts() ) : ?>
            <div class="sp-grid-3">
                <?php while ( have_posts() ) : the_post(); ?>
                    <article class="sp-card">
                        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <p style="font-size:0.85rem;color:var(--sp-muted);"><?php echo get_the_date(); ?></p>
                        <?php the_excerpt(); ?>
                        <a href="<?php the_permalink(); ?>" class="sp-btn sp-btn-outline" style="padding:8px 16px;font-size:0.85rem;">Baca Selengkapnya</a>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php else : ?>
            <div class="sp-card">
                <h3>Belum ada konten</h3>
                <p>Aktifkan plugin <strong>Sarpras Manager</strong> di menu Plugins WordPress untuk menampilkan dashboard lengkap Beranda Sarpras.</p>
            </div>
        <?php endif; ?>
    </main>
    <?php
}

get_footer();
