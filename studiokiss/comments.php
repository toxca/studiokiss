<?php
/**
 * Comments template.
 *
 * @package StudioKiss
 */

if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			$sk_comment_count = get_comments_number();
			printf(
				/* translators: %s: comment count */
				esc_html( _n( 'Комментарий (%s)', 'Комментарии (%s)', $sk_comment_count, 'studiokiss' ) ),
				esc_html( number_format_i18n( $sk_comment_count ) )
			);
			?>
		</h2>
		<ol class="comment-list">
			<?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 48 ) ); ?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="no-comments"><?php esc_html_e( 'Обсуждение закрыто.', 'studiokiss' ); ?></p>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'title_reply'        => __( 'Оставить комментарий', 'studiokiss' ),
			'class_submit'       => 'btn btn--primary',
			'comment_notes_before' => '',
		)
	);
	?>
</div>
