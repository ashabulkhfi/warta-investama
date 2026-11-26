<?php
/**
 * Search Results Template for Warta Investama
 *
 * @package Warta_Investama
 */

get_header();
global $wp_query;
?>

<main id="primary" class="site-main" role="main">
	<div class="container">
		<?php
		if ( function_exists( 'warta_breadcrumb' ) ) {
			warta_breadcrumb();
		}
		?>

		<header class="search-header">
			<h1 class="search-header__title">
				<?php
				printf(
					/* translators: %s: search query */
					esc_html__( 'Hasil Pencarian untuk: %s', 'warta-investama' ),
					'<span>"' . esc_html( get_search_query() ) . '"</span>'
				);
				?>
			</h1>
			<p class="search-header__count">
				<?php
				printf(
					/* translators: %d: number of results */
					esc_html( _n( 'Ditemukan %d artikel', 'Ditemukan %d artikel', $wp_query->found_posts, 'warta-investama' ) ),
					absint( $wp_query->found_posts )
				);
				?>
			</p>
			<?php get_search_form(); ?>
		</header>

		<div class="content-area">
			<div class="main-content">
				<?php if ( have_posts() ) : ?>
					<div class="news-grid news-grid--2col">
						<?php
						while ( have_posts() ) :
							the_post();
							get_template_part( 'template-parts/content', 'card' );
						endwhile;
						?>
					</div>

					<div class="pagination">
						<?php
						the_posts_pagination(
							array(
								'mid_size'  => 2,
								'prev_text' => '&laquo; ' . esc_html__( 'Sebelumnya', 'warta-investama' ),
								'next_text' => esc_html__( 'Berikutnya', 'warta-investama' ) . ' &raquo;',
							)
						);
						?>
					</div>
				<?php else : ?>
					<?php get_template_part( 'template-parts/content', 'none' ); ?>
				<?php endif; ?>
			</div><!-- .main-content -->

			<?php get_sidebar(); ?>
		</div><!-- .content-area -->
	</div><!-- .container -->
</main><!-- #primary -->

<?php
get_footer();
