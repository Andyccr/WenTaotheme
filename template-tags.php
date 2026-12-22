<?php
/**
 * Template Name: 标签索引 Tags
 * Lists all tags with post counts (BYVoid-style inline cloud).
 *
 * @package WenTao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$wentao_tags = get_tags(
	array(
		'hide_empty' => true,
		'orderby'    => 'count',
		'order'      => 'DESC',
	)
);
if ( is_wp_error( $wentao_tags ) ) {
	$wentao_tags = array();
}
?>
<article class="post-page terms-view">
	<header class="post-header">
		<h1 class="post-title"><?php esc_html_e( '标签', 'wentao' ); ?></h1>
		<p class="post-meta">
			<?php
			printf(
				/* translators: %s: number of tags. */
				esc_html__( '共 %s 个标签', 'wentao' ),
				esc_html( number_format_i18n( count( $wentao_tags ) ) )
			);
			?>
		</p>
	</header>

	<?php if ( $wentao_tags ) : ?>
		<div class="tag-cloud-list">
			<?php foreach ( $wentao_tags as $wentao_tag ) : ?>
				<?php
				$wentao_link = get_tag_link( $wentao_tag );
				if ( is_wp_error( $wentao_link ) ) {
					continue;
				}
				?>
				<a class="tag-pill" href="<?php echo esc_url( $wentao_link ); ?>">
					<span class="tag-pill-name"><?php echo esc_html( $wentao_tag->name ); ?></span>
					<sup class="tag-pill-count"><?php echo esc_html( number_format_i18n( $wentao_tag->count ) ); ?></sup>
				</a>
			<?php endforeach; ?>
		</div>
	<?php else : ?>
		<p class="terms-empty"><?php esc_html_e( '还没有标签。', 'wentao' ); ?></p>
	<?php endif; ?>
</article>
<?php
get_footer();
