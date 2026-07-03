<?php
/**
 * Template: detail-laptop.php
 * Fungsi: Tampilan detail satu laptop, dipanggil dari single-laptop.php pada tema,
 *         atau bisa langsung di-include jika tema belum menyediakan single-laptop.php.
 *         READ satu record berdasarkan ID/slug (native WordPress single post).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( have_posts() ) :
    while ( have_posts() ) : the_post();
        $post_id  = get_the_ID();
        $brand    = get_post_meta( $post_id, '_laptop_brand', true );
        $harga    = (int) get_post_meta( $post_id, '_laptop_harga', true );
        $ram      = get_post_meta( $post_id, '_laptop_ram', true );
        $cpu      = get_post_meta( $post_id, '_laptop_cpu', true );
        $gpu      = get_post_meta( $post_id, '_laptop_gpu', true );
        $kategori = get_post_meta( $post_id, '_laptop_kategori', true );
        ?>
        <div class="container py-5">
            <div class="row">
                <div class="col-md-5">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <?php the_post_thumbnail( 'large', [ 'class' => 'img-fluid rounded shadow-sm' ] ); ?>
                    <?php else : ?>
                        <div class="bg-light rounded p-5 text-center text-muted">Gambar belum tersedia</div>
                    <?php endif; ?>
                </div>
                <div class="col-md-7">
                    <h1 class="fw-bold"><?php the_title(); ?></h1>
                    <span class="badge bg-secondary mb-3"><?php echo esc_html( ucfirst( $kategori ) ); ?></span>

                    <table class="table table-bordered w-auto">
                        <tr><th>Brand</th><td><?php echo esc_html( $brand ); ?></td></tr>
                        <tr><th>Harga</th><td>Rp<?php echo number_format( $harga, 0, ',', '.' ); ?></td></tr>
                        <tr><th>RAM</th><td><?php echo esc_html( $ram ); ?> GB</td></tr>
                        <tr><th>CPU</th><td><?php echo esc_html( $cpu ); ?></td></tr>
                        <tr><th>GPU</th><td><?php echo esc_html( $gpu ?: '-' ); ?></td></tr>
                    </table>

                    <div class="mt-3">
                        <?php the_content(); ?>
                    </div>

                    <a href="<?php echo esc_url( home_url( '/temukan-laptop/' ) ); ?>" class="btn btn-outline-primary mt-3">
                        &larr; Kembali ke Katalog
                    </a>
                </div>
            </div>
        </div>
        <?php
    endwhile;
else :
    echo '<div class="container py-5"><p>Data laptop tidak ditemukan.</p></div>';
endif;
