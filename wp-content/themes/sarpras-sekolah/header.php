<?php
/**
 * Theme Header
 *
 * @package Sarpras_Sekolah
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="sp-topbar sp-no-print">
    <div class="sp-container sp-topbar-inner">
        <div class="sp-topbar-info">
            <span>📍 Jl. Pendidikan No. 10, Indonesia</span>
            <span>✉️ sarpras@sekolah.sch.id</span>
            <span>🕒 Senin - Jumat: 07.00 - 15.30 WIB</span>
        </div>
        <div>
            <span>Sistem Manajemen Sarana &amp; Prasarana Sekolah</span>
        </div>
    </div>
</div>

<header class="sp-header-float sp-no-print">
    <div class="sp-container">
        <div class="sp-pill-nav">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="sp-brand">
                <span class="sp-brand-badge">SP</span>
                <span><?php bloginfo( 'name' ); ?></span>
            </a>

            <button class="sp-nav-toggle" type="button" aria-label="Toggle Navigasi" onclick="document.getElementById('sp-main-nav').classList.toggle('is-open')">
                ☰ Menu
            </button>

            <nav id="sp-main-nav" class="sp-nav" aria-label="Navigasi Utama">
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'fallback_cb'    => 'sarpras_fallback_menu',
                ) );
                ?>
            </nav>

            <a href="<?php echo esc_url( home_url( '/lapor-kerusakan/' ) ); ?>" class="sp-pill-cta">
                Lapor Rusak
            </a>
        </div>
    </div>
</header>
