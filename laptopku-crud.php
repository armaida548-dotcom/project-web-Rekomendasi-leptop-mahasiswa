<?php
/**
 * Plugin Name: LaptopKu CRUD
 * Plugin URI:  https://drf.chi.mybluehost.me/
 * Description: Modul CRUD untuk data Laptop & Jurusan pada website LaptopKu. Dibuat untuk pemenuhan tugas UAS.
 * Version:     1.0.0
 * Author:      [Nama Anda]
 * Text Domain: laptopku-crud
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'LAPTOPKU_PATH', plugin_dir_path( __FILE__ ) );
define( 'LAPTOPKU_URL', plugin_dir_url( __FILE__ ) );
define( 'LAPTOPKU_VERSION', '1.0.0' );

require_once LAPTOPKU_PATH . 'includes/class-laptop-cpt.php';
require_once LAPTOPKU_PATH . 'includes/class-jurusan-cpt.php';
require_once LAPTOPKU_PATH . 'includes/class-kontak-cpt.php';
require_once LAPTOPKU_PATH . 'includes/class-admin-meta-box.php';
require_once LAPTOPKU_PATH . 'includes/class-rest-api.php';
require_once LAPTOPKU_PATH . 'includes/class-shortcode.php';
require_once LAPTOPKU_PATH . 'includes/class-validasi.php';

function laptopku_crud_init() {
    Laptopku_Laptop_CPT::init();
    Laptopku_Jurusan_CPT::init();
    Laptopku_Kontak_CPT::init();
    Laptopku_Admin_Meta_Box::init();
    Laptopku_Rest_Api::init();
    Laptopku_Shortcode::init();
}
add_action( 'plugins_loaded', 'laptopku_crud_init' );

function laptopku_crud_enqueue_assets() {
    wp_enqueue_style(
        'bootstrap-css',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
        [],
        '5.3.3'
    );
    wp_enqueue_style(
        'laptopku-style',
        LAPTOPKU_URL . 'assets/css/style.css',
        [ 'bootstrap-css' ],
        LAPTOPKU_VERSION
    );
    wp_enqueue_script(
        'bootstrap-js',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
        [],
        '5.3.3',
        true
    );
    wp_enqueue_script(
        'laptopku-filter',
        LAPTOPKU_URL . 'assets/js/filter.js',
        [ 'jquery' ],
        LAPTOPKU_VERSION,
        true
    );
    wp_localize_script( 'laptopku-filter', 'laptopkuAjax', [
        'restUrl' => esc_url_raw( rest_url( 'laptopku/v1/' ) ),
        'nonce'   => wp_create_nonce( 'wp_rest' ),
    ] );
}
add_action( 'wp_enqueue_scripts', 'laptopku_crud_enqueue_assets' );

function laptopku_crud_activate() {
    Laptopku_Laptop_CPT::init();
    Laptopku_Jurusan_CPT::init();
    flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'laptopku_crud_activate' );

function laptopku_crud_deactivate() {
    flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'laptopku_crud_deactivate' );
