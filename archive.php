<?php
/**
 * Archive & Category Template for Warta Investama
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

		<header class="archive-header">
			<h1 class="archive-header__title">
				<?php
				if ( is_category() ) {
					echo esc_html__( 'Kategori: ', 'warta-investama' ) . '<span>' . esc_html( single_cat_title( '', false ) ) . '</span>';
				} elseif ( is_tag() ) {
					echo esc_html__( 'Tag: ', 'warta-investama' ) . '<span>#' . esc_html( single_tag_title( '', false ) ) . '</span>';
				} elseif ( is_author() ) {
					echo esc_html__( 'Penulis: ', 'warta-investama' ) . '<span>' . esc_html( get_the_author() ) . '</span>';
				} else {
					the_archive_title();
				}
				?>
			</h1>
			<?php
			$archive_desc = get_the_archive_description();
			if ( ! empty( $archive_desc ) ) :
				?>
				<div class="archive-header__desc"><?php echo wp_kses_post( $archive_desc ); ?></div>
			<?php endif; ?>
		</header>

		<div class="content-area">
			<div class="main-content">
				<?php if ( have_posts() ) : ?>
					<?php
					$count = 0;
					while ( have_posts() ) :
						the_post();
						$count++;
						if ( 1 === $count && ! is_paged() ) :
							get_template_part( 'template-parts/content', 'headline' );
							echo '<div class="news-grid news-grid--2col">';
						else :
							if ( 1 === $count && is_paged() ) {
								echo '<div class="news-grid news-grid--2col">';
							}
							get_template_part( 'template-parts/content', 'card' );
						endif;
					endwhile;
					echo '</div><!-- .news-grid -->';
					?>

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
