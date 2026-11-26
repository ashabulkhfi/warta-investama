<?php
/**
 * Sidebar Template for Warta Investama
 *
 * @package Warta_Investama
 */
?>

<aside id="secondary" class="sidebar widget-area" role="complementary">

	<!-- 1. Berita Terpopuler -->
	<div class="widget">
		<h3 class="widget-title"><?php esc_html_e( 'Berita Terpopuler', 'warta-investama' ); ?></h3>
		<?php
		if ( function_exists( 'warta_get_popular_posts' ) ) :
			$popular = warta_get_popular_posts( 4 );
			if ( $popular->have_posts() ) :
				$num = 0;
				while ( $popular->have_posts() ) :
					$popular->the_post();
					$num++;
					set_query_var( 'warta_popular_number', $num );
					get_template_part( 'template-parts/content', 'popular' );
				endwhile;
				wp_reset_postdata();
			endif;
		endif;
		?>
	</div>

	<!-- 2. Banner Iklan -->
	<div class="sidebar-ad">
		<span class="sidebar-ad__label"><?php esc_html_e( 'Ruang Iklan 300x250', 'warta-investama' ); ?></span>
	</div>

	<!-- 3. Berita Terbaru -->
	<div class="widget">
		<h3 class="widget-title"><?php esc_html_e( 'Berita Terbaru', 'warta-investama' ); ?></h3>
		<?php
		$latest = new WP_Query(
			array(
				'posts_per_page'      => 3,
				'post_status'         => 'publish',
				'ignore_sticky_posts' => 1,
			)
		);
		if ( $latest->have_posts() ) :
			while ( $latest->have_posts() ) :
				$latest->the_post();
				?>
				<div class="sidebar-popular-item">
					<div class="sidebar-popular-item__thumb">
						<a href="<?php the_permalink(); ?>">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'sidebar-thumb' ); ?>
							<?php else : ?>
								<div style="width:100%;height:100%;background:#E5E7EB;"></div>
							<?php endif; ?>
						</a>
					</div>
					<div class="sidebar-popular-item__content">
						<h4 class="sidebar-popular-item__title">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h4>
						<div class="sidebar-popular-item__date">
							<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
								<?php echo esc_html( get_the_date() ); ?>
							</time>
						</div>
					</div>
				</div>
				<?php
			endwhile;
			wp_reset_postdata();
		endif;
		?>
	</div>

	<!-- 4. Kategori Pilihan -->
	<div class="widget">
		<h3 class="widget-title"><?php esc_html_e( 'Kategori Pilihan', 'warta-investama' ); ?></h3>
		<ul class="sidebar-categories">
			<?php
			$cats = get_categories(
				array(
					'orderby'    => 'count',
					'order'      => 'DESC',
					'number'     => 8,
					'hide_empty' => false,
				)
			);
			foreach ( $cats as $cat ) :
				?>
				<li>
					<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>">
						<span><?php echo esc_html( $cat->name ); ?></span>
						<span class="count"><?php echo esc_html( $cat->count ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>

	<!-- 5. Artikel Rekomendasi -->
	<div class="widget">
		<h3 class="widget-title"><?php esc_html_e( 'Rekomendasi Redaksi', 'warta-investama' ); ?></h3>
		<?php
		$recommended = new WP_Query(
			array(
				'posts_per_page' => 2,
				'orderby'        => 'rand',
				'post_status'    => 'publish',
			)
		);
		if ( $recommended->have_posts() ) :
			while ( $recommended->have_posts() ) :
				$recommended->the_post();
				?>
				<div class="sidebar-popular-item">
					<div class="sidebar-popular-item__thumb">
						<a href="<?php the_permalink(); ?>">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'sidebar-thumb' ); ?>
							<?php else : ?>
								<div style="width:100%;height:100%;background:#E5E7EB;"></div>
							<?php endif; ?>
						</a>
					</div>
					<div class="sidebar-popular-item__content">
						<h4 class="sidebar-popular-item__title">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h4>
						<div class="sidebar-popular-item__date">
							<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
								<?php echo esc_html( get_the_date() ); ?>
							</time>
						</div>
					</div>
				</div>
				<?php
			endwhile;
			wp_reset_postdata();
		endif;
		?>
	</div>

	<?php
	if ( is_active_sidebar( 'sidebar-berita' ) ) {
		dynamic_sidebar( 'sidebar-berita' );
	}
	?>

</aside><!-- #secondary -->
