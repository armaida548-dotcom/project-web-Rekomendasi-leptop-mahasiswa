<?php
/**
 * Class: Laptopku_Shortcode
 * Fungsi: Mendaftarkan shortcode yang dipakai di halaman WordPress:
 *         [laptopku_katalog]  -> halaman "Temukan Laptop" (READ + filter)
 *         [laptopku_kontak]   -> halaman "Hubungi Kami" (form input pesan)
 *         Template HTML aktual ada di folder /templates agar terpisah dari logic PHP.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Laptopku_Shortcode {

    public static function init() {
        add_shortcode( 'laptopku_katalog', [ __CLASS__, 'render_katalog' ] );
        add_shortcode( 'laptopku_kontak', [ __CLASS__, 'render_kontak' ] );

        // Handler submit form kontak (Create pesan sebagai Custom Post Type "pesan_kontak")
        add_action( 'admin_post_nopriv_laptopku_kirim_pesan', [ __CLASS__, 'handle_kirim_pesan' ] );
        add_action( 'admin_post_laptopku_kirim_pesan', [ __CLASS__, 'handle_kirim_pesan' ] );
    }

    /**
     * Render halaman katalog laptop (dipasang di page "Temukan Laptop" via shortcode)
     */
    public static function render_katalog() {
        ob_start();
        include LAPTOPKU_PATH . 'templates/katalog-laptop.php';
        return ob_get_clean();
    }

    /**
     * Render form kontak (dipasang di page "Hubungi Kami" via shortcode)
     */
    public static function render_kontak() {
        ob_start();
        include LAPTOPKU_PATH . 'templates/form-kontak.php';
        return ob_get_clean();
    }

    /**
     * Proses submit form kontak -> CREATE data pesan baru
     */
    public static function handle_kirim_pesan() {
        if ( ! isset( $_POST['laptopku_kontak_nonce'] ) ||
             ! wp_verify_nonce( $_POST['laptopku_kontak_nonce'], 'laptopku_kirim_pesan' ) ) {
            wp_die( 'Permintaan tidak valid.' );
        }

        $data = [
            'nama'  => sanitize_text_field( $_POST['nama'] ?? '' ),
            'email' => sanitize_email( $_POST['email'] ?? '' ),
            'pesan' => sanitize_textarea_field( $_POST['pesan'] ?? '' ),
        ];

        $errors = Laptopku_Validasi::validasi_kontak( $data );

        if ( ! empty( $errors ) ) {
            $redirect = add_query_arg( [
                'laptopku_status' => 'error',
                'laptopku_msg'    => urlencode( implode( ' ', $errors ) ),
            ], wp_get_referer() );
            wp_safe_redirect( $redirect );
            exit;
        }

        // Simpan sebagai Custom Post Type "pesan_kontak" (Create)
        $post_id = wp_insert_post( [
            'post_type'   => 'pesan_kontak',
            'post_title'  => $data['nama'] . ' - ' . current_time( 'mysql' ),
            'post_content'=> $data['pesan'],
            'post_status' => 'publish',
        ] );

        if ( $post_id ) {
            update_post_meta( $post_id, '_kontak_email', $data['email'] );
        }

        $redirect = add_query_arg( [ 'laptopku_status' => 'success' ], wp_get_referer() );
        wp_safe_redirect( $redirect );
        exit;
    }
}
