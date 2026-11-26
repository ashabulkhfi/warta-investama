<?php
/**
 * Single Post Template for Warta Investama
 *
 * @package Warta_Investama
 */

get_header();
?>

<div class="reading-progress" id="reading-progress" aria-hidden="true"></div>

<main id="primary" class="site-main" role="main">
	<div class="container">
		<?php
		if ( function_exists( 'warta_breadcrumb' ) ) {
			warta_breadcrumb();
		}
		?>

		<div class="content-area">
			<div class="main-content">
				<?php
				while ( have_posts() ) :
					the_post();
					if ( function_exists( 'warta_set_post_views' ) ) {
						warta_set_post_views( get_the_ID() );
					}
					$categories = get_the_category();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-article' ); ?>>
						<header class="article-header">
							<?php if ( ! empty( $categories ) ) : ?>
								<a href="<?php echo esc_url( get_category_link( $categories[0]->term_id ) ); ?>"
								   class="category-badge <?php echo esc_attr( function_exists( 'warta_get_category_class' ) ? warta_get_category_class( $categories[0] ) : '' ); ?>">
									<?php echo esc_html( $categories[0]->name ); ?>
								</a>
							<?php endif; ?>

							<h1 class="article-header__title"><?php the_title(); ?></h1>

							<div class="article-header__meta">
								<div class="article-header__author">
									<div class="article-header__author-avatar">
										<?php echo get_avatar( get_the_author_meta( 'ID' ), 36 ); ?>
									</div>
									<span class="article-header__author-name">
										<a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>">
											<?php echo esc_html( get_the_author() ); ?>
										</a>
									</span>
								</div>
								<span class="sep"></span>
								<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
									<?php echo esc_html( get_the_date( 'j F Y, H:i' ) ); ?> WIB
								</time>
								<?php if ( function_exists( 'warta_get_reading_time' ) ) : ?>
									<span class="sep"></span>
									<span><?php echo esc_html( warta_get_reading_time() ); ?></span>
								<?php endif; ?>
								<?php if ( function_exists( 'warta_get_post_views' ) ) : ?>
									<span class="sep"></span>
									<span>
										<i class="far fa-eye" aria-hidden="true"></i>
										<?php echo esc_html( number_format_i18n( warta_get_post_views() ) ); ?>
									</span>
								<?php endif; ?>
							</div>
						</header>

						<?php if ( has_post_thumbnail() ) : ?>
							<figure class="article-featured-image">
								<?php the_post_thumbnail( 'headline' ); ?>
								<?php
								$caption = get_the_post_thumbnail_caption();
								if ( ! empty( $caption ) ) :
									?>
									<figcaption><?php echo esc_html( $caption ); ?></figcaption>
								<?php endif; ?>
							</figure>
						<?php endif; ?>

						<div class="article-content">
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

						<?php
						$tags = get_the_tags();
						if ( $tags ) :
							?>
							<div class="article-tags">
								<span class="article-tags__label"><?php esc_html_e( 'Topik:', 'warta-investama' ); ?></span>
								<?php foreach ( $tags as $tag ) : ?>
									<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>">
										#<?php echo esc_html( $tag->name ); ?>
									</a>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>

						<?php
						if ( function_exists( 'warta_social_share_buttons' ) ) {
							warta_social_share_buttons();
						}
						?>

						<!-- Author Box -->
						<div class="author-box">
							<div class="author-box__avatar">
								<?php echo get_avatar( get_the_author_meta( 'ID' ), 80 ); ?>
							</div>
							<div class="author-box__info">
								<h4 class="author-box__name">
									<a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>">
										<?php echo esc_html( get_the_author() ); ?>
									</a>
								</h4>
								<p class="author-box__bio">
									<?php
									$bio = get_the_author_meta( 'description' );
									echo esc_html( $bio ? $bio : __( 'Jurnalis dan kontributor di Warta Investama Media Online.', 'warta-investama' ) );
									?>
								</p>
							</div>
						</div>

						<!-- Related Posts -->
						<?php
						if ( function_exists( 'warta_get_related_posts' ) ) :
							$related = warta_get_related_posts( get_the_ID(), 4 );
							if ( $related->have_posts() ) :
								?>
								<section class="related-posts">
									<h3><?php esc_html_e( 'Artikel Terkait', 'warta-investama' ); ?></h3>
									<div class="news-grid news-grid--2col">
										<?php
										while ( $related->have_posts() ) :
											$related->the_post();
											get_template_part( 'template-parts/content', 'card' );
										endwhile;
										wp_reset_postdata();
										?>
									</div>
								</section>
								<?php
							endif;
						endif;
						?>

						<?php
						if ( comments_open() || get_comments_number() ) {
							comments_template();
						}
						?>
					</article>
				<?php endwhile; ?>
			</div><!-- .main-content -->

			<?php get_sidebar(); ?>
		</div><!-- .content-area -->
	</div><!-- .container -->
</main><!-- #primary -->

<?php
get_footer();
