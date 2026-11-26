<?php
/**
 * Comments Template for Warta Investama
 *
 * @package Warta_Investama
 */

if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area">

	<?php if ( have_comments() ) : ?>
		<h3 class="comments-title">
			<?php
			$comment_count = get_comments_number();
			printf(
				/* translators: %s: number of comments */
				esc_html( _n( '%s Komentar', '%s Komentar', $comment_count, 'warta-investama' ) ),
				esc_html( number_format_i18n( $comment_count ) )
			);
			?>
		</h3>

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 48,
				)
			);
			?>
		</ol>

		<?php
		the_comments_navigation(
			array(
				'prev_text' => '&laquo; ' . esc_html__( 'Komentar Sebelumnya', 'warta-investama' ),
				'next_text' => esc_html__( 'Komentar Berikutnya', 'warta-investama' ) . ' &raquo;',
			)
		);
		?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="no-comments"><?php esc_html_e( 'Komentar telah ditutup.', 'warta-investama' ); ?></p>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'title_reply'          => esc_html__( 'Tinggalkan Komentar', 'warta-investama' ),
			'label_submit'         => esc_html__( 'Kirim Komentar', 'warta-investama' ),
			'comment_notes_before' => '<p class="comment-notes">' . esc_html__( 'Alamat email Anda tidak akan dipublikasikan.', 'warta-investama' ) . '</p>',
		)
	);
	?>

</div><!-- #comments -->
