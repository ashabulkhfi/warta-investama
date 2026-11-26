<?php
/**
 * Homepage Template for Warta Investama (Kumparan-style Editorial Feed)
 *
 * @package Warta_Investama
 */

get_header();
?>

<main id="primary" class="site-main" role="main">
	<div class="container">

		<!-- ============================================================
		     1. KUMPARAN-STYLE TOP HERO GRID (1 Main + 3 Side Stories)
		     ============================================================ -->
		<?php
		$hero_query = new WP_Query(
			array(
				'posts_per_page'      => 4,
				'post_status'         => 'publish',
				'ignore_sticky_posts' => 1,
			)
		);

		$hero_ids = array();

		if ( $hero_query->have_posts() ) :
			?>
			<section class="kumparan-hero-section">
				<div class="kumparan-hero-grid">
					<?php
					$idx = 0;
					while ( $hero_query->have_posts() ) :
						$hero_query->the_post();
						$hero_ids[] = get_the_ID();
						$cats       = get_the_category();
						$idx++;

						if ( 1 === $idx ) :
							?>
							<!-- Left: Main Headline -->
							<article class="kumparan-hero-main">
								<a href="<?php the_permalink(); ?>" class="kumparan-hero-main__media">
									<?php if ( has_post_thumbnail() ) : ?>
										<?php the_post_thumbnail( 'headline' ); ?>
									<?php else : ?>
										<div class="warta-placeholder-img"></div>
									<?php endif; ?>
									<div class="kumparan-hero-main__overlay">
										<?php if ( ! empty( $cats ) ) : ?>
											<span class="category-badge <?php echo esc_attr( warta_get_category_class( $cats[0] ) ); ?>">
												<?php echo esc_html( $cats[0]->name ); ?>
											</span>
										<?php endif; ?>
										<h2 class="kumparan-hero-main__title"><?php the_title(); ?></h2>
										<div class="kumparan-hero-main__meta">
											<span><?php echo esc_html( get_the_author() ); ?></span>
											<span class="sep">&middot;</span>
											<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
												<?php echo esc_html( human_time_diff( get_the_time( 'U' ), current_time( 'timestamp' ) ) . ' lalu' ); ?>
											</time>
										</div>
									</div>
								</a>
							</article>
							<div class="kumparan-hero-side">
							<?php
						else :
							?>
							<!-- Right: 3 Compact Headline Stories -->
							<article class="kumparan-hero-side__item">
								<div class="kumparan-hero-side__content">
									<?php if ( ! empty( $cats ) ) : ?>
										<a href="<?php echo esc_url( get_category_link( $cats[0]->term_id ) ); ?>"
										   class="kumparan-cat-text">
											<?php echo esc_html( $cats[0]->name ); ?>
										</a>
									<?php endif; ?>
									<h3 class="kumparan-hero-side__title">
										<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</h3>
									<div class="kumparan-meta-line">
										<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
											<?php echo esc_html( get_the_date() ); ?>
										</time>
									</div>
								</div>
								<a href="<?php the_permalink(); ?>" class="kumparan-hero-side__thumb">
									<?php if ( has_post_thumbnail() ) : ?>
										<?php the_post_thumbnail( 'card-thumb' ); ?>
									<?php else : ?>
										<div class="warta-placeholder-img"></div>
									<?php endif; ?>
								</a>
							</article>
							<?php
						endif;
					endwhile;
					echo '</div><!-- .kumparan-hero-side -->';
					?>
				</div>
			</section>
			<?php
			wp_reset_postdata();
		endif;
		?>

		<!-- ============================================================
		     2. MAIN 2-COLUMN KUMPARAN CHANNEL LAYOUT (Feed + Sidebar)
		     ============================================================ -->
		<div class="content-area kumparan-content-area">

			<!-- Left/Center: Main News Stream -->
			<div class="main-content">

				<!-- Quick Channel Filter Bar -->
				<div class="kumparan-channel-bar">
					<h2 class="kumparan-channel-bar__title">
						<?php esc_html_e( 'Berita Terkini', 'warta-investama' ); ?>
					</h2>
					<div class="kumparan-channel-pills">
						<?php
						$pill_cats = array(
							'nasional'      => 'Nasional',
							'internasional' => 'Internasional',
							'ekonomi'       => 'Ekonomi',
							'investasi'     => 'Investasi',
							'bisnis'        => 'Bisnis',
							'keuangan'      => 'Keuangan',
							'teknologi'     => 'Teknologi',
						);
						foreach ( $pill_cats as $slug => $label ) :
							$cat_obj = get_category_by_slug( $slug );
							$url     = $cat_obj ? get_category_link( $cat_obj->term_id ) : home_url( '/category/' . $slug . '/' );
							?>
							<a href="<?php echo esc_url( $url ); ?>" class="kumparan-pill">
								<?php echo esc_html( $label ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				</div>

				<!-- Kumparan-Style Horizontal Feed Cards -->
				<?php
				$paged      = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1;
				$feed_query = new WP_Query(
					array(
						'posts_per_page'      => 4,
						'post_status'         => 'publish',
						'post__not_in'        => $hero_ids,
						'paged'               => $paged,
						'ignore_sticky_posts' => 1,
					)
				);

				if ( $feed_query->have_posts() ) :
					?>
					<div class="kumparan-feed-list">
						<?php
						$feed_idx = 0;
						while ( $feed_query->have_posts() ) :
							$feed_query->the_post();
							$feed_idx++;
							$cats  = get_the_category();
							$views = function_exists( 'warta_get_post_views' ) ? warta_get_post_views() : 0;
							?>
							<article class="kumparan-feed-card">
								<div class="kumparan-feed-card__body">
									<div class="kumparan-feed-card__top-meta">
										<?php if ( ! empty( $cats ) ) : ?>
											<a href="<?php echo esc_url( get_category_link( $cats[0]->term_id ) ); ?>"
											   class="category-badge <?php echo esc_attr( warta_get_category_class( $cats[0] ) ); ?>">
												<?php echo esc_html( $cats[0]->name ); ?>
											</a>
										<?php endif; ?>
										<span class="kumparan-meta-dot">&bull;</span>
										<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
											<?php echo esc_html( get_the_date( 'j M Y, H:i' ) ); ?>
										</time>
									</div>

									<h3 class="kumparan-feed-card__title">
										<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</h3>

									<p class="kumparan-feed-card__excerpt">
										<?php echo esc_html( wp_trim_words( get_the_excerpt(), 20, '...' ) ); ?>
									</p>

									<div class="kumparan-feed-card__footer">
										<span><?php echo esc_html( get_the_author() ); ?></span>
										<span class="kumparan-meta-dot">&bull;</span>
										<span><?php echo esc_html( warta_get_reading_time() ); ?></span>
										<?php if ( $views > 0 ) : ?>
											<span class="kumparan-meta-dot">&bull;</span>
											<span><i class="far fa-eye" aria-hidden="true"></i> <?php echo esc_html( number_format_i18n( $views ) ); ?></span>
										<?php endif; ?>
									</div>
								</div>

								<a href="<?php the_permalink(); ?>" class="kumparan-feed-card__thumb">
									<?php if ( has_post_thumbnail() ) : ?>
										<?php the_post_thumbnail( 'card-thumb' ); ?>
									<?php else : ?>
										<div class="warta-placeholder-img"></div>
									<?php endif; ?>
								</a>
							</article>

							<?php
							// Insert Editor's Pick Strip after 4th feed item
							if ( 4 === $feed_idx ) :
								$sticky_posts  = get_option( 'sticky_posts' );
								$editors_query = new WP_Query(
									array(
										'posts_per_page'      => 3,
										'post_status'         => 'publish',
										'post__in'            => ! empty( $sticky_posts ) ? $sticky_posts : array(),
										'ignore_sticky_posts' => 1,
									)
								);
								if ( $editors_query->have_posts() ) :
									?>
									<div class="kumparan-inline-block">
										<div class="section-header">
											<h2><?php esc_html_e( 'Pilihan Editor', 'warta-investama' ); ?></h2>
										</div>
										<div class="editors-pick-grid editors-pick-grid--compact">
											<?php
											while ( $editors_query->have_posts() ) :
												$editors_query->the_post();
												?>
												<article class="editors-pick-card editors-pick-card--compact">
													<div class="editors-pick-card__image">
														<?php if ( has_post_thumbnail() ) : ?>
															<?php the_post_thumbnail( 'card-thumb' ); ?>
														<?php else : ?>
															<div class="warta-placeholder-img"></div>
														<?php endif; ?>
													</div>
													<div class="editors-pick-card__overlay">
														<span class="editors-pick-card__badge">
															<?php esc_html_e( 'PILIHAN EDITOR', 'warta-investama' ); ?>
														</span>
														<h4 class="editors-pick-card__title">
															<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
														</h4>
													</div>
												</article>
											<?php endwhile; ?>
										</div>
									</div>
									<?php
									wp_reset_postdata();
								endif;
							endif;
						endwhile;
						?>
					</div>

					<div class="pagination">
						<?php
						echo paginate_links(
							array(
								'total'     => $feed_query->max_num_pages,
								'current'   => $paged,
								'mid_size'  => 2,
								'prev_text' => '&laquo; ' . esc_html__( 'Sebelumnya', 'warta-investama' ),
								'next_text' => esc_html__( 'Berikutnya', 'warta-investama' ) . ' &raquo;',
							)
						);
						?>
					</div>
					<?php
					wp_reset_postdata();
				endif;
				?>

				<!-- Analisis & Opini Section -->
				<?php
				$opini_query = new WP_Query(
					array(
						'category_name'  => 'opini',
						'posts_per_page' => 3,
						'post_status'    => 'publish',
					)
				);
				if ( $opini_query->have_posts() ) :
					?>
					<section class="kumparan-inline-block">
						<div class="section-header">
							<h2><?php esc_html_e( 'Analisis & Opini', 'warta-investama' ); ?></h2>
							<?php
							$opini_cat = get_category_by_slug( 'opini' );
							if ( $opini_cat ) :
								?>
								<a href="<?php echo esc_url( get_category_link( $opini_cat->term_id ) ); ?>" class="view-all">
									<?php esc_html_e( 'Lihat Semua', 'warta-investama' ); ?> &rarr;
								</a>
							<?php endif; ?>
						</div>
						<div class="opinion-grid">
							<?php
							while ( $opini_query->have_posts() ) :
								$opini_query->the_post();
								?>
								<article class="opinion-card">
									<div class="opinion-card__author">
										<div class="opinion-card__avatar">
											<?php echo get_avatar( get_the_author_meta( 'ID' ), 48 ); ?>
										</div>
										<div>
											<div class="opinion-card__author-name"><?php echo esc_html( get_the_author() ); ?></div>
											<div class="opinion-card__author-role"><?php esc_html_e( 'Kolumnis', 'warta-investama' ); ?></div>
										</div>
									</div>
									<h3 class="opinion-card__title">
										<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</h3>
									<p class="opinion-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 16, '...' ) ); ?></p>
								</article>
							<?php endwhile; ?>
						</div>
					</section>
					<?php
					wp_reset_postdata();
				endif;
				?>

			</div><!-- .main-content -->

			<!-- Right: Sticky Editorial Sidebar -->
			<?php get_sidebar(); ?>

		</div><!-- .content-area -->
	</div><!-- .container -->

	<!-- ============================================================
	     3. NEWSLETTER SECTION
	     ============================================================ -->
	<section class="newsletter-section">
		<div class="container">
			<div class="newsletter-section__inner">
				<h2 class="newsletter-section__title">
					<?php echo esc_html( get_theme_mod( 'warta_newsletter_title', __( 'Dapatkan Berita Terbaru', 'warta-investama' ) ) ); ?>
				</h2>
				<p class="newsletter-section__desc">
					<?php echo esc_html( get_theme_mod( 'warta_newsletter_desc', __( 'Berlangganan newsletter kami dan dapatkan berita serta analisis terbaru langsung di email Anda.', 'warta-investama' ) ) ); ?>
				</p>
				<form class="newsletter-form" id="newsletter-form" method="post">
					<input type="email"
					       class="newsletter-form__input"
					       name="email"
					       placeholder="<?php esc_attr_e( 'Masukkan email Anda...', 'warta-investama' ); ?>"
					       required
					       aria-label="<?php esc_attr_e( 'Alamat email', 'warta-investama' ); ?>">
					<button type="submit" class="newsletter-form__btn">
						<?php esc_html_e( 'Berlangganan', 'warta-investama' ); ?>
					</button>
				</form>
				<div class="newsletter-form__message" id="newsletter-message" aria-live="polite"></div>
			</div>
		</div>
	</section>

</main><!-- #primary -->

<?php
get_footer();
