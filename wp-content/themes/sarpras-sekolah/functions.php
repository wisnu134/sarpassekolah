<?php
/**
 * Sarpras Sekolah Theme Functions
 *
 * @package Sarpras_Sekolah
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function sarpras_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );

    register_nav_menus( array(
        'primary' => __( 'Menu Utama Sarpras', 'sarpras-sekolah' ),
    ) );
}
add_action( 'after_setup_theme', 'sarpras_theme_setup' );

function sarpras_theme_scripts() {
    wp_enqueue_style( 'sarpras-style', get_stylesheet_uri(), array(), '1.1.0' );

    if ( ! is_admin() ) {
        // Dequeue heavy Gutenberg/block CSS on frontend for faster rendering
        wp_dequeue_style( 'wp-block-library' );
        wp_dequeue_style( 'wp-block-library-theme' );
        wp_dequeue_style( 'global-styles' );
        wp_dequeue_style( 'classic-theme-styles' );
        wp_deregister_script( 'wp-embed' );
    }
}
add_action( 'wp_enqueue_scripts', 'sarpras_theme_scripts', 100 );

/**
 * Hapus bloat bawaan WordPress di frontend agar loading lebih ringan.
 */
function sarpras_optimize_wp_head() {
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    remove_action( 'wp_head', 'rsd_link' );
    remove_action( 'wp_head', 'wlwmanifest_link' );
    remove_action( 'wp_head', 'wp_generator' );
    remove_action( 'wp_head', 'wp_shortlink_wp_head' );
    remove_action( 'wp_head', 'rest_output_link_wp_head' );
}
add_action( 'init', 'sarpras_optimize_wp_head' );

/**
 * Fallback menu jika menu WordPress belum diatur.
 */
function sarpras_fallback_menu() {
    $items = array(
        array( 'title' => 'Beranda', 'slug' => '' ),
        array( 'title' => 'Profil Sekolah', 'slug' => 'profil-sekolah' ),
        array( 'title' => 'Data Prasarana', 'slug' => 'data-prasarana' ),
        array( 'title' => 'Data Sarana', 'slug' => 'data-sarana' ),
        array( 'title' => 'Peminjaman', 'slug' => 'peminjaman' ),
        array( 'title' => 'Laporan', 'slug' => 'laporan' ),
        array( 'title' => 'Panduan & Kontak', 'slug' => 'panduan-dan-kontak' ),
    );

    echo '<ul>';
    foreach ( $items as $item ) {
        $url = empty( $item['slug'] ) ? home_url( '/' ) : home_url( '/' . $item['slug'] . '/' );
        echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $item['title'] ) . '</a></li>';
    }
    echo '</ul>';
}
