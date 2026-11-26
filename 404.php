<?php
/**
 * 404 Not Found Template for Warta Investama
 *
 * @package Warta_Investama
 */

get_header();
?>

<main id="primary" class="site-main" role="main">
	<div class="container">
		<section class="error-404 not-found">
			<div class="error-404__number">404</div>
			<h1 class="error-404__title"><?php esc_html_e( 'Halaman Tidak Ditemukan', 'warta-investama' ); ?></h1>
			<p class="error-404__desc">
				<?php esc_html_e( 'Maaf, halaman yang Anda cari tidak tersedia, telah dipindahkan, atau dihapus.', 'warta-investama' ); ?>
			</p>

			<div class="mb-xl">
				<?php get_search_form(); ?>
			</div>

			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-home">
				<?php esc_html_e( 'Kembali ke Beranda', 'warta-investama' ); ?>
			</a>
		</section>

		<?php
		$recent_posts = new WP_Query(
			array(
				'posts_per_page' => 3,
				'post_status'    => 'publish',
			)
		);
		if ( $recent_posts->have_posts() ) :
			?>
			<section class="section-block">
				<div class="section-header">
					<h2><?php esc_html_e( 'Berita Terbaru', 'warta-investama' ); ?></h2>
				</div>
				<div class="news-grid">
					<?php
					while ( $recent_posts->have_posts() ) :
						$recent_posts->the_post();
						get_template_part( 'template-parts/content', 'card' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</section>
		<?php endif; ?>
	</div><!-- .container -->
</main><!-- #primary -->

<?php
get_footer();
