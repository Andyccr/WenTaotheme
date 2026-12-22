<?php
/**
 * Comments template.
 *
 * @package WenTao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			$wentao_comment_count = (int) get_comments_number();
			printf(
				/* translators: %s: comment count. */
				esc_html( _n( '%s 条评论', '%s 条评论', $wentao_comment_count, 'wentao' ) ),
				esc_html( number_format_i18n( $wentao_comment_count ) )
			);
			?>
		</h2>

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 40,
					'callback'    => 'wentao_comment',
				)
			);
			?>
		</ol>

		<?php
		the_comments_navigation(
			array(
				'prev_text' => esc_html__( '较早的评论', 'wentao' ),
				'next_text' => esc_html__( '较新的评论', 'wentao' ),
			)
		);
		?>

		<?php if ( ! comments_open() ) : ?>
			<p class="no-comments"><?php esc_html_e( '评论已关闭。', 'wentao' ); ?></p>
		<?php endif; ?>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'title_reply'         => __( '发表评论', 'wentao' ),
			'title_reply_before'  => '<h2 id="reply-title" class="comment-reply-title">',
			'title_reply_after'   => '</h2>',
			'class_submit'        => 'comment-submit',
			'label_submit'        => __( '提交评论', 'wentao' ),
			'comment_notes_before' => '<p class="comment-notes">' . esc_html__( '邮箱地址不会被公开。必填项已用 * 标注。', 'wentao' ) . '</p>',
			'comment_field'       => '<p class="comment-form-comment"><label for="comment">' . esc_html__( '评论', 'wentao' ) . ' <span class="required" aria-hidden="true">*</span></label><textarea id="comment" name="comment" cols="45" rows="6" required></textarea></p>',
		)
	);
	?>
</div><!-- #comments -->
