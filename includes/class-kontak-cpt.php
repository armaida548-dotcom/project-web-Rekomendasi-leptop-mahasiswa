<?php
/**
 * Class: Laptopku_Kontak_CPT
 * Fungsi: Mendaftarkan Custom Post Type "pesan_kontak" untuk menyimpan
 *         pesan yang dikirim user lewat halaman "Hubungi Kami".
 *         Admin bisa membaca (Read) dan menghapus (Delete) pesan lewat wp-admin.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Laptopku_Kontak_CPT {

    public static function init() {
        add_action( 'init', [ __CLASS__, 'register_post_type' ] );
    }

    public static function register_post_type() {
        $labels = [
            'name'          => 'Pesan Masuk',
            'singular_name' => 'Pesan',
            'menu_name'     => 'Pesan Kontak',
            'all_items'     => 'Semua Pesan',
            'view_item'     => 'Lihat Pesan',
            'search_items'  => 'Cari Pesan',
            'not_found'     => 'Belum ada pesan masuk',
        ];

        $args = [
            'labels'          => $labels,
            'public'          => false,   // tidak ada halaman publik untuk single pesan
            'show_ui'         => true,    // tetap tampil di wp-admin agar admin bisa Read/Delete
            'show_in_menu'    => true,
            'menu_icon'       => 'dashicons-email-alt',
            'supports'        => [ 'title', 'editor' ],
            'capability_type' => 'post',
            'menu_position'   => 7,
        ];

        register_post_type( 'pesan_kontak', $args );
    }
}
