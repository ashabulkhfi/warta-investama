<?php
/**
 * Template part for displaying a message when no posts are found
 *
 * @package Warta_Investama
 */
?>

<section class="no-results not-found">
	<h2 class="no-results__title"><?php esc_html_e( 'Tidak ada artikel ditemukan', 'warta-investama' ); ?></h2>
	<p class="no-results__desc">
		<?php esc_html_e( 'Maaf, tidak ada artikel yang sesuai dengan kriteria Anda. Silakan coba kata kunci pencarian lain.', 'warta-investama' ); ?>
	</p>
	<?php get_search_form(); ?>
</section>
