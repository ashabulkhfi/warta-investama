<?php
/**
 * Main fallback template for Warta Investama
 *
 * @package Warta_Investama
 */

get_header();
?>

<main id="primary" class="site-main" role="main">
	<div class="container">
		<div class="content-area">
			<div class="main-content">
				<?php if ( is_home() && ! is_front_page() ) : ?>
					<header class="archive-header">
						<h1 class="archive-header__title"><?php single_post_title(); ?></h1>
					</header>
				<?php endif; ?>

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
