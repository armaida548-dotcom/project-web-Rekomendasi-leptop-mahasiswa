<?php
/**
 * Class: Laptopku_Jurusan_CPT
 * Fungsi: Mendaftarkan Custom Post Type "Jurusan"
 *         Entitas ini menyimpan data jurusan kuliah beserta spesifikasi minimum
 *         laptop yang dibutuhkan (diisi lewat meta box di class-admin-meta-box.php)
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Laptopku_Jurusan_CPT {

    public static function init() {
        add_action( 'init', [ __CLASS__, 'register_post_type' ] );
    }

    public static function register_post_type() {
        $labels = [
            'name'               => 'Jurusan',
            'singular_name'      => 'Jurusan',
            'menu_name'          => 'Data Jurusan',
            'add_new'            => 'Tambah Jurusan',
            'add_new_item'       => 'Tambah Data Jurusan Baru',
            'edit_item'          => 'Edit Data Jurusan',
            'new_item'           => 'Jurusan Baru',
            'view_item'          => 'Lihat Jurusan',
            'search_items'       => 'Cari Jurusan',
            'not_found'          => 'Data jurusan tidak ditemukan',
            'not_found_in_trash' => 'Tidak ada data jurusan di sampah',
        ];

        $args = [
            'labels'          => $labels,
            'public'          => true,
            'show_in_menu'    => true,
            'menu_icon'       => 'dashicons-welcome-learn-more',
            'has_archive'     => true,
            'rewrite'         => [ 'slug' => 'jurusan' ], // URL: /jurusan/nama-jurusan/
            'supports'        => [ 'title', 'editor', 'thumbnail' ],
            'show_in_rest'    => true,
            'capability_type' => 'post',
            'menu_position'   => 6,
        ];

        register_post_type( 'jurusan', $args );
    }
}
