<?php
/**
 * Static Page Template for Warta Investama
 *
 * @package Warta_Investama
 */

get_header();
?>

<main id="primary" class="site-main" role="main">
	<div class="container">
		<?php
		if ( function_exists( 'warta_breadcrumb' ) ) {
			warta_breadcrumb();
		}
		?>

		<div class="section-block" style="max-width: 900px; margin: 0 auto;">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
					<header class="article-header">
						<h1 class="article-header__title"><?php the_title(); ?></h1>
					</header>

					<?php if ( has_post_thumbnail() ) : ?>
						<figure class="article-featured-image">
							<?php the_post_thumbnail( 'headline' ); ?>
						</figure>
					<?php endif; ?>

					<div class="article-content" style="max-width: 100%;">
						<?php
						the_content();

						wp_link_pages(
							array(
								'before' => '<div class="page-links">' . esc_html__( 'Halaman:', 'warta-investama' ),
								'after'  => '</div>',
							)
						);
						?>
					</div>
				</article>
			<?php endwhile; ?>
		</div>
	</div><!-- .container -->
</main><!-- #primary -->

<?php
get_footer();
