<?php
/**
 * Template part for displaying the headline / hero article
 *
 * @package Warta_Investama
 */

$cats = get_the_category();
?>

<div class="hero-headline">
	<div class="hero-headline__image">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'headline' ); ?>
		<?php else : ?>
			<div style="width:100%;height:100%;background:linear-gradient(135deg,#0D3D27,#145236);"></div>
		<?php endif; ?>
	</div>
	<div class="hero-headline__overlay">
		<?php if ( ! empty( $cats ) ) : ?>
			<a href="<?php echo esc_url( get_category_link( $cats[0]->term_id ) ); ?>"
			   class="category-badge hero-headline__category <?php echo esc_attr( function_exists( 'warta_get_category_class' ) ? warta_get_category_class( $cats[0] ) : '' ); ?>">
				<?php echo esc_html( $cats[0]->name ); ?>
			</a>
		<?php endif; ?>
		<h2 class="hero-headline__title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>
		<p class="hero-headline__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<div class="hero-headline__meta">
			<span><?php echo esc_html( get_the_author() ); ?></span>
			<span class="sep"></span>
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
				<?php echo esc_html( get_the_date() ); ?>
			</time>
		</div>
	</div>
</div>
