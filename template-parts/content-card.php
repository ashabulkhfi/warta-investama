<?php
/**
 * Template part for displaying news article cards
 *
 * @package Warta_Investama
 */

$cats = get_the_category();
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'news-card' ); ?>>
	<div class="news-card__image">
		<a href="<?php the_permalink(); ?>">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'card-thumb' ); ?>
			<?php else : ?>
				<div style="width:100%;height:100%;background:linear-gradient(135deg,#0D3D27,#145236);min-height:180px;"></div>
			<?php endif; ?>
		</a>
		<?php if ( ! empty( $cats ) ) : ?>
			<a href="<?php echo esc_url( get_category_link( $cats[0]->term_id ) ); ?>"
			   class="category-badge <?php echo esc_attr( function_exists( 'warta_get_category_class' ) ? warta_get_category_class( $cats[0] ) : '' ); ?>">
				<?php echo esc_html( $cats[0]->name ); ?>
			</a>
		<?php endif; ?>
	</div>

	<div class="news-card__body">
		<h3 class="news-card__title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>
		<p class="news-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<div class="news-card__meta">
			<span><?php echo esc_html( get_the_author() ); ?></span>
			<span class="sep"></span>
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
				<?php echo esc_html( get_the_date() ); ?>
			</time>
		</div>
	</div>
</article>
