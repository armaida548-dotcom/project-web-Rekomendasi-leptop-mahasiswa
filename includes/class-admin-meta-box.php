<?php
/**
 * Class: Laptopku_Admin_Meta_Box
 * Fungsi: Menampilkan form field tambahan di wp-admin (harga, RAM, CPU, GPU, dst)
 *         dan menyimpannya ke tabel wp_postmeta.
 *         File ini adalah inti dari fitur CREATE & UPDATE data laptop/jurusan.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Laptopku_Admin_Meta_Box {

    public static function init() {
        add_action( 'add_meta_boxes', [ __CLASS__, 'register_meta_boxes' ] );
        add_action( 'save_post_laptop', [ __CLASS__, 'save_laptop_meta' ] );
        add_action( 'save_post_jurusan', [ __CLASS__, 'save_jurusan_meta' ] );
    }

    /**
     * Daftarkan meta box di layar edit "laptop" dan "jurusan"
     */
    public static function register_meta_boxes() {
        add_meta_box(
            'laptopku_spesifikasi_laptop',
            'Spesifikasi & Harga Laptop',
            [ __CLASS__, 'render_laptop_meta_box' ],
            'laptop',
            'normal',
            'high'
        );

        add_meta_box(
            'laptopku_spesifikasi_jurusan',
            'Spesifikasi Minimum untuk Jurusan Ini',
            [ __CLASS__, 'render_jurusan_meta_box' ],
            'jurusan',
            'normal',
            'high'
        );
    }

    /**
     * Render form input field laptop (harga, brand, RAM, CPU, GPU, kategori performa)
     */
    public static function render_laptop_meta_box( $post ) {
        wp_nonce_field( 'laptopku_save_laptop', 'laptopku_laptop_nonce' );

        $brand   = get_post_meta( $post->ID, '_laptop_brand', true );
        $harga   = get_post_meta( $post->ID, '_laptop_harga', true );
        $ram     = get_post_meta( $post->ID, '_laptop_ram', true );
        $cpu     = get_post_meta( $post->ID, '_laptop_cpu', true );
        $gpu     = get_post_meta( $post->ID, '_laptop_gpu', true );
        $kategori = get_post_meta( $post->ID, '_laptop_kategori', true );
        ?>
        <table class="form-table">
            <tr>
                <th><label for="laptop_brand">Brand</label></th>
                <td><input type="text" id="laptop_brand" name="laptop_brand" class="regular-text" value="<?php echo esc_attr( $brand ); ?>" required></td>
            </tr>
            <tr>
                <th><label for="laptop_harga">Harga (Rp)</label></th>
                <td><input type="number" id="laptop_harga" name="laptop_harga" class="regular-text" min="0" value="<?php echo esc_attr( $harga ); ?>" required></td>
            </tr>
            <tr>
                <th><label for="laptop_ram">RAM (GB)</label></th>
                <td><input type="number" id="laptop_ram" name="laptop_ram" min="0" value="<?php echo esc_attr( $ram ); ?>" required></td>
            </tr>
            <tr>
                <th><label for="laptop_cpu">Prosesor (CPU)</label></th>
                <td><input type="text" id="laptop_cpu" name="laptop_cpu" class="regular-text" value="<?php echo esc_attr( $cpu ); ?>" required></td>
            </tr>
            <tr>
                <th><label for="laptop_gpu">Kartu Grafis (GPU)</label></th>
                <td><input type="text" id="laptop_gpu" name="laptop_gpu" class="regular-text" value="<?php echo esc_attr( $gpu ); ?>"></td>
            </tr>
            <tr>
                <th><label for="laptop_kategori">Kategori Performa</label></th>
                <td>
                    <select id="laptop_kategori" name="laptop_kategori">
                        <option value="ringan" <?php selected( $kategori, 'ringan' ); ?>>Ringan (Office/Browsing)</option>
                        <option value="menengah" <?php selected( $kategori, 'menengah' ); ?>>Menengah (Desain/Programming)</option>
                        <option value="berat" <?php selected( $kategori, 'berat' ); ?>>Berat (Rendering/Gaming)</option>
                    </select>
                </td>
            </tr>
        </table>
        <?php
    }

    /**
     * Render form input field jurusan (kode jurusan, spesifikasi minimum)
     */
    public static function render_jurusan_meta_box( $post ) {
        wp_nonce_field( 'laptopku_save_jurusan', 'laptopku_jurusan_nonce' );

        $kode   = get_post_meta( $post->ID, '_jurusan_kode', true );
        $cpu_min = get_post_meta( $post->ID, '_jurusan_cpu_min', true );
        $ram_min = get_post_meta( $post->ID, '_jurusan_ram_min', true );
        ?>
        <table class="form-table">
            <tr>
                <th><label for="jurusan_kode">Kode Jurusan</label></th>
                <td><input type="text" id="jurusan_kode" name="jurusan_kode" placeholder="Contoh: JUR-01" value="<?php echo esc_attr( $kode ); ?>" required></td>
            </tr>
            <tr>
                <th><label for="jurusan_cpu_min">CPU Minimum</label></th>
                <td><input type="text" id="jurusan_cpu_min" name="jurusan_cpu_min" class="regular-text" value="<?php echo esc_attr( $cpu_min ); ?>" required></td>
            </tr>
            <tr>
                <th><label for="jurusan_ram_min">RAM Minimum (GB)</label></th>
                <td><input type="number" id="jurusan_ram_min" name="jurusan_ram_min" min="0" value="<?php echo esc_attr( $ram_min ); ?>" required></td>
            </tr>
        </table>
        <?php
    }

    /**
     * Simpan data meta box laptop ke wp_postmeta saat CREATE / UPDATE
     * Validasi server-side dilakukan lewat Laptopku_Validasi
     */
    public static function save_laptop_meta( $post_id ) {
        if ( ! isset( $_POST['laptopku_laptop_nonce'] ) ||
             ! wp_verify_nonce( $_POST['laptopku_laptop_nonce'], 'laptopku_save_laptop' ) ) {
            return;
        }
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        $data = [
            'brand'    => sanitize_text_field( $_POST['laptop_brand'] ?? '' ),
            'harga'    => $_POST['laptop_harga'] ?? '',
            'ram'      => $_POST['laptop_ram'] ?? '',
            'cpu'      => sanitize_text_field( $_POST['laptop_cpu'] ?? '' ),
            'gpu'      => sanitize_text_field( $_POST['laptop_gpu'] ?? '' ),
            'kategori' => sanitize_text_field( $_POST['laptop_kategori'] ?? '' ),
        ];

        $errors = Laptopku_Validasi::validasi_laptop( $data );
        if ( ! empty( $errors ) ) {
            // Simpan error sementara agar bisa ditampilkan sebagai admin notice
            set_transient( 'laptopku_errors_' . $post_id, $errors, 45 );
            return;
        }

        update_post_meta( $post_id, '_laptop_brand', $data['brand'] );
        update_post_meta( $post_id, '_laptop_harga', absint( $data['harga'] ) );
        update_post_meta( $post_id, '_laptop_ram', absint( $data['ram'] ) );
        update_post_meta( $post_id, '_laptop_cpu', $data['cpu'] );
        update_post_meta( $post_id, '_laptop_gpu', $data['gpu'] );
        update_post_meta( $post_id, '_laptop_kategori', $data['kategori'] );
    }

    /**
     * Simpan data meta box jurusan ke wp_postmeta saat CREATE / UPDATE
     */
    public static function save_jurusan_meta( $post_id ) {
        if ( ! isset( $_POST['laptopku_jurusan_nonce'] ) ||
             ! wp_verify_nonce( $_POST['laptopku_jurusan_nonce'], 'laptopku_save_jurusan' ) ) {
            return;
        }
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        $kode    = sanitize_text_field( $_POST['jurusan_kode'] ?? '' );
        $cpu_min = sanitize_text_field( $_POST['jurusan_cpu_min'] ?? '' );
        $ram_min = absint( $_POST['jurusan_ram_min'] ?? 0 );

        update_post_meta( $post_id, '_jurusan_kode', $kode );
        update_post_meta( $post_id, '_jurusan_cpu_min', $cpu_min );
        update_post_meta( $post_id, '_jurusan_ram_min', $ram_min );
    }
}
