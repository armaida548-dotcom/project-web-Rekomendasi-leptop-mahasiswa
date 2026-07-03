<?php
/**
 * Class: Laptopku_Rest_Api
 * Fungsi: Menyediakan REST API custom (namespace: laptopku/v1) untuk:
 *         - GET  /laptopku/v1/laptop      -> READ + filter (jurusan, budget, brand)
 *         - GET  /laptopku/v1/jurusan     -> READ daftar jurusan
 *         - DELETE /laptopku/v1/laptop/{id} -> DELETE data laptop (khusus admin)
 *         Dipakai oleh assets/js/filter.js untuk AJAX di halaman publik.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Laptopku_Rest_Api {

    public static function init() {
        add_action( 'rest_api_init', [ __CLASS__, 'register_routes' ] );
    }

    public static function register_routes() {
        register_rest_route( 'laptopku/v1', '/laptop', [
            'methods'             => 'GET',
            'callback'            => [ __CLASS__, 'get_laptop_list' ],
            'permission_callback' => '__return_true', // publik, hanya READ
        ] );

        register_rest_route( 'laptopku/v1', '/jurusan', [
            'methods'             => 'GET',
            'callback'            => [ __CLASS__, 'get_jurusan_list' ],
            'permission_callback' => '__return_true',
        ] );

        register_rest_route( 'laptopku/v1', '/laptop/(?P<id>\d+)', [
            'methods'             => 'DELETE',
            'callback'            => [ __CLASS__, 'delete_laptop' ],
            'permission_callback' => function () {
                // Hanya user dengan izin edit yang boleh hapus data (mis. admin)
                return current_user_can( 'delete_posts' );
            },
        ] );
    }

    /**
     * READ + FILTER: daftar laptop, bisa difilter jurusan, budget_max, brand
     * Contoh: /wp-json/laptopku/v1/laptop?jurusan=informatika&budget_max=10000000
     */
    public static function get_laptop_list( WP_REST_Request $request ) {
        $jurusan    = sanitize_text_field( $request->get_param( 'jurusan' ) );
        $budget_max = $request->get_param( 'budget_max' );
        $brand      = sanitize_text_field( $request->get_param( 'brand' ) );

        $args = [
            'post_type'      => 'laptop',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
        ];

        if ( ! empty( $jurusan ) ) {
            $args['tax_query'] = [
                [
                    'taxonomy' => 'jurusan_terkait',
                    'field'    => 'slug',
                    'terms'    => $jurusan,
                ],
            ];
        }

        $meta_query = [];

        if ( ! empty( $budget_max ) && is_numeric( $budget_max ) ) {
            $meta_query[] = [
                'key'     => '_laptop_harga',
                'value'   => (int) $budget_max,
                'compare' => '<=',
                'type'    => 'NUMERIC',
            ];
        }

        if ( ! empty( $brand ) ) {
            $meta_query[] = [
                'key'     => '_laptop_brand',
                'value'   => $brand,
                'compare' => 'LIKE',
            ];
        }

        if ( ! empty( $meta_query ) ) {
            $args['meta_query'] = $meta_query;
        }

        $query   = new WP_Query( $args );
        $results = [];

        foreach ( $query->posts as $post ) {
            $results[] = [
                'id'        => $post->ID,
                'nama'      => $post->post_title,
                'brand'     => get_post_meta( $post->ID, '_laptop_brand', true ),
                'harga'     => (int) get_post_meta( $post->ID, '_laptop_harga', true ),
                'ram'       => get_post_meta( $post->ID, '_laptop_ram', true ),
                'cpu'       => get_post_meta( $post->ID, '_laptop_cpu', true ),
                'gpu'       => get_post_meta( $post->ID, '_laptop_gpu', true ),
                'kategori'  => get_post_meta( $post->ID, '_laptop_kategori', true ),
                'gambar'    => get_the_post_thumbnail_url( $post->ID, 'medium' ),
                'link'      => get_permalink( $post->ID ),
            ];
        }

        return rest_ensure_response( $results );
    }

    /**
     * READ: daftar semua jurusan (untuk dropdown filter)
     */
    public static function get_jurusan_list( WP_REST_Request $request ) {
        $args = [
            'post_type'      => 'jurusan',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
        ];

        $query   = new WP_Query( $args );
        $results = [];

        foreach ( $query->posts as $post ) {
            $results[] = [
                'id'      => $post->ID,
                'nama'    => $post->post_title,
                'kode'    => get_post_meta( $post->ID, '_jurusan_kode', true ),
                'cpu_min' => get_post_meta( $post->ID, '_jurusan_cpu_min', true ),
                'ram_min' => get_post_meta( $post->ID, '_jurusan_ram_min', true ),
            ];
        }

        return rest_ensure_response( $results );
    }

    /**
     * DELETE: hapus data laptop berdasarkan ID (hanya admin/user berizin)
     */
    public static function delete_laptop( WP_REST_Request $request ) {
        $id = (int) $request->get_param( 'id' );

        if ( get_post_type( $id ) !== 'laptop' ) {
            return new WP_Error( 'not_found', 'Data laptop tidak ditemukan.', [ 'status' => 404 ] );
        }

        $deleted = wp_delete_post( $id, true ); // true = hapus permanen, bukan trash

        if ( ! $deleted ) {
            return new WP_Error( 'delete_failed', 'Gagal menghapus data laptop.', [ 'status' => 500 ] );
        }

        return rest_ensure_response( [ 'success' => true, 'message' => 'Data laptop berhasil dihapus.' ] );
    }
}
