<?php
/**
 * Page Template
 *
 * @package Sarpras_Sekolah
 */

get_header();

while ( have_posts() ) :
    the_post();
    if ( is_front_page() ) {
        the_content();
    } else {
        ?>
        <section class="sp-page-banner sp-no-print">
            <div class="sp-container">
                <h1><?php the_title(); ?></h1>
                <p>Sistem Informasi Manajemen Sarana &amp; Prasarana Sekolah</p>
            </div>
        </section>
        <main class="sp-container" style="padding-bottom: 48px;">
            <?php the_content(); ?>
        </main>
        <?php
    }
endwhile;

get_footer();
