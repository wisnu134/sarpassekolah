<?php
/**
 * Plugin Name: Sarpras Manager
 * Description: Sistem Informasi Manajemen Sarana dan Prasarana Sekolah (Pendataan, Peminjaman, Pelaporan Kerusakan, Laporan, & Informasi) dengan Metode Waterfall.
 * Version: 1.0.0
 * Author: Tim Pengembang Sarpras
 * Text Domain: sarpras-manager
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'SARPRAS_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'SARPRAS_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once SARPRAS_PLUGIN_DIR . 'includes/class-sarpras-db.php';
require_once SARPRAS_PLUGIN_DIR . 'includes/class-sarpras-shortcodes.php';
require_once SARPRAS_PLUGIN_DIR . 'includes/class-sarpras-ajax.php';
require_once SARPRAS_PLUGIN_DIR . 'includes/class-sarpras-admin.php';

class Sarpras_Manager {

    public static function init() {
        Sarpras_Shortcodes::init();
        Sarpras_Ajax::init();
        Sarpras_Admin::init();

        add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_assets' ) );
    }

    public static function enqueue_assets() {
        global $post;
        $has_sarpras = is_front_page() || ( is_a( $post, 'WP_Post' ) && strpos( $post->post_content, '[sarpras_' ) !== false );
        if ( ! $has_sarpras ) {
            return;
        }

        wp_enqueue_script(
            'sarpras-app',
            SARPRAS_PLUGIN_URL . 'assets/js/sarpras-app.js',
            array(),
            '1.1.0',
            array(
                'in_footer' => true,
                'strategy'  => 'defer',
            )
        );

        wp_localize_script( 'sarpras-app', 'sarprasAjax', array(
            'url'   => admin_url( 'admin-ajax.php' ),
            'nonce' => wp_create_nonce( 'sarpras_nonce' ),
        ) );
    }

    public static function activate() {
        Sarpras_DB::create_tables();
        Sarpras_DB::seed_data();
        self::create_default_pages();
    }

    public static function create_default_pages() {
        $pages = array(
            array( 'title' => 'Beranda',            'slug' => 'beranda',            'content' => '[sarpras_beranda]' ),
            array( 'title' => 'Profil Sekolah',     'slug' => 'profil-sekolah',     'content' => '[sarpras_profil]' ),
            array( 'title' => 'Data Prasarana',     'slug' => 'data-prasarana',     'content' => '[sarpras_prasarana]' ),
            array( 'title' => 'Data Sarana',        'slug' => 'data-sarana',        'content' => '[sarpras_sarana]' ),
            array( 'title' => 'Peminjaman',         'slug' => 'peminjaman',         'content' => '[sarpras_peminjaman]' ),
            array( 'title' => 'Lapor Kerusakan',    'slug' => 'lapor-kerusakan',    'content' => '[sarpras_kerusakan]' ),
            array( 'title' => 'Laporan',            'slug' => 'laporan',            'content' => '[sarpras_laporan]' ),
            array( 'title' => 'Panduan dan Kontak', 'slug' => 'panduan-dan-kontak', 'content' => '[sarpras_panduan]' ),
        );

        $page_ids = array();
        foreach ( $pages as $p ) {
            $existing = get_page_by_path( $p['slug'] );
            if ( $existing ) {
                $page_ids[ $p['slug'] ] = $existing->ID;
            } else {
                $id = wp_insert_post( array(
                    'post_title'   => $p['title'],
                    'post_name'    => $p['slug'],
                    'post_content' => $p['content'],
                    'post_status'  => 'publish',
                    'post_type'    => 'page',
                ) );
                if ( ! is_wp_error( $id ) ) {
                    $page_ids[ $p['slug'] ] = $id;
                }
            }
        }

        // Set Beranda as static front page
        if ( ! empty( $page_ids['beranda'] ) ) {
            update_option( 'show_on_front', 'page' );
            update_option( 'page_on_front', $page_ids['beranda'] );
        }

        // Create primary menu if not exists
        $menu_name = 'Menu Utama Sarpras';
        $menu_obj  = wp_get_nav_menu_object( $menu_name );
        if ( ! $menu_obj ) {
            $menu_id = wp_create_nav_menu( $menu_name );
            if ( ! is_wp_error( $menu_id ) ) {
                foreach ( $pages as $p ) {
                    if ( ! empty( $page_ids[ $p['slug'] ] ) ) {
                        wp_update_nav_menu_item( $menu_id, 0, array(
                            'menu-item-object-id' => $page_ids[ $p['slug'] ],
                            'menu-item-object'    => 'page',
                            'menu-item-type'      => 'post_type',
                            'menu-item-status'    => 'publish',
                        ) );
                    }
                }
                $locations = get_theme_mod( 'nav_menu_locations', array() );
                $locations['primary'] = $menu_id;
                set_theme_mod( 'nav_menu_locations', $locations );
            }
        }
    }
}

register_activation_hook( __FILE__, array( 'Sarpras_Manager', 'activate' ) );
add_action( 'plugins_loaded', array( 'Sarpras_Manager', 'init' ) );
