<?php
/**
 * Template part for displaying a popular post item
 *
 * @package Warta_Investama
 */

$num = get_query_var( 'warta_popular_number', 1 );
?>

<div class="sidebar-popular-item">
	<span class="sidebar-popular-item__number">
		<?php echo esc_html( str_pad( $num, 2, '0', STR_PAD_LEFT ) ); ?>
	</span>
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
