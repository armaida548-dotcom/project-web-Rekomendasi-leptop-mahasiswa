<?php
/**
 * Template: form-kontak.php
 * Fungsi: Form "Hubungi Kami". Submit ke admin-post.php (aksi: laptopku_kirim_pesan)
 *         yang diproses oleh Laptopku_Shortcode::handle_kirim_pesan() -> CREATE data pesan.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$status = isset( $_GET['laptopku_status'] ) ? sanitize_text_field( $_GET['laptopku_status'] ) : '';
$msg    = isset( $_GET['laptopku_msg'] ) ? sanitize_text_field( urldecode( $_GET['laptopku_msg'] ) ) : '';
?>
<div class="container py-5" style="max-width:600px;">
    <h2 class="mb-4 fw-bold">Hubungi Kami</h2>

    <?php if ( $status === 'success' ) : ?>
        <div class="alert alert-success">Pesan Anda berhasil dikirim. Terima kasih!</div>
    <?php elseif ( $status === 'error' ) : ?>
        <div class="alert alert-danger"><?php echo esc_html( $msg ); ?></div>
    <?php endif; ?>

    <form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" novalidate>
        <input type="hidden" name="action" value="laptopku_kirim_pesan">
        <?php wp_nonce_field( 'laptopku_kirim_pesan', 'laptopku_kontak_nonce' ); ?>

        <div class="mb-3">
            <label for="nama" class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" id="nama" name="nama" required minlength="3">
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>

        <div class="mb-3">
            <label for="pesan" class="form-label">Pesan</label>
            <textarea class="form-control" id="pesan" name="pesan" rows="4" required minlength="10"></textarea>
            <div class="form-text">Minimal 10 karakter.</div>
        </div>

        <button type="submit" class="btn btn-primary">Kirim Pesan</button>
    </form>
</div>
