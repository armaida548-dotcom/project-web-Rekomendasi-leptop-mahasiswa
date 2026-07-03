<?php
/**
 * Class: Laptopku_Laptop_CPT
 * Fungsi: Mendaftarkan Custom Post Type "Laptop" beserta Taxonomy "Jurusan Terkait"
 *         Fondasi CREATE & READ data laptop di database (wp_posts & wp_postmeta)
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Laptopku_Laptop_CPT {

    public static function init() {
        add_action( 'init', [ __CLASS__, 'register_post_type' ] );
        add_action( 'init', [ __CLASS__, 'register_taxonomy' ] );
    }

    /**
     * Daftarkan Custom Post Type "laptop".
     * Otomatis memberi WordPress kemampuan CRUD dasar:
     * Create & Update via wp-admin, Read via query, Delete via trash/hapus permanen.
     */
    public static function register_post_type() {
        $labels = [
            'name'               => 'Laptop',
            'singular_name'      => 'Laptop',
            'menu_name'          => 'Data Laptop',
            'add_new'            => 'Tambah Laptop',
            'add_new_item'       => 'Tambah Data Laptop Baru',
            'edit_item'          => 'Edit Data Laptop',
            'new_item'           => 'Laptop Baru',
            'view_item'          => 'Lihat Laptop',
            'search_items'       => 'Cari Laptop',
            'not_found'          => 'Data laptop tidak ditemukan',
            'not_found_in_trash' => 'Tidak ada data laptop di sampah',
        ];

        $args = [
            'labels'          => $labels,
            'public'          => true,
            'show_in_menu'    => true,
            'menu_icon'       => 'dashicons-laptop',
            'has_archive'     => true,
            'rewrite'         => [ 'slug' => 'laptop' ], // URL: /laptop/nama-laptop/
            'supports'        => [ 'title', 'editor', 'thumbnail' ],
            'show_in_rest'    => true, // wajib true agar terbaca REST API custom
            'capability_type' => 'post',
            'menu_position'   => 5,
        ];

        register_post_type( 'laptop', $args );
    }

    /**
     * Daftarkan Taxonomy "jurusan_terkait".
     * Relasi Many-to-Many: satu laptop bisa direkomendasikan untuk banyak jurusan.
     */
    public static function register_taxonomy() {
        $labels = [
            'name'          => 'Jurusan Terkait',
            'singular_name' => 'Jurusan',
            'search_items'  => 'Cari Jurusan',
            'all_items'     => 'Semua Jurusan',
            'edit_item'     => 'Edit Jurusan',
            'add_new_item'  => 'Tambah Jurusan Baru',
        ];

        $args = [
            'labels'       => $labels,
            'hierarchical' => true,
            'public'       => true,
            'show_in_rest' => true,
            'rewrite'      => [ 'slug' => 'jurusan-terkait' ],
        ];

        register_taxonomy( 'jurusan_terkait', [ 'laptop' ], $args );
    }
}
