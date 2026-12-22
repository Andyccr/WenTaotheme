<?php
/**
 * Post card for lists.
 *
 * @package WenTao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wentao_args    = wp_parse_args(
	isset( $args ) && is_array( $args ) ? $args : array(),
	array(
		'compact' => false,
	)
);
$wentao_compact = ! empty( $wentao_args['compact'] );
$wentao_image   = ! $wentao_compact && wentao_show_featured() && has_post_thumbnail();
$wentao_excerpt = ! $wentao_compact && wentao_show_excerpt();
$wentao_thumb   = '';

if ( $wentao_image ) {
	$wentao_thumb = get_the_post_thumbnail_url( null, 'wentao-card' );
	if ( ! $wentao_thumb ) {
		$wentao_thumb = get_the_post_thumbnail_url( null, 'large' );
	}
}

$wentao_summary = $wentao_excerpt ? wentao_excerpt_text( get_the_ID(), 110 ) : '';
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-item-wrapper' ); ?>>
	<a class="post-item-link" href="<?php the_permalink(); ?>" rel="bookmark">
		<div class="post-item<?php echo $wentao_compact ? ' post-item-compact' : ''; ?><?php echo is_sticky() ? ' is-sticky' : ''; ?>">
			<div class="post-item-info-wrapper">
				<h2 class="post-item-title"><?php the_title(); ?></h2>

				<?php if ( $wentao_summary ) : ?>
					<div class="post-item-summary"><?php echo esc_html( $wentao_summary ); ?></div>
				<?php endif; ?>

				<div class="post-item-meta">
					<time class="post-item-date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y-m-d' ) ); ?></time>
					<?php if ( is_sticky() && ! is_paged() ) : ?>
						<span class="post-item-sep" aria-hidden="true">·</span>
						<span class="post-item-sticky"><?php esc_html_e( '置顶', 'wentao' ); ?></span>
					<?php endif; ?>
					<?php if ( ! $wentao_compact && wentao_show_reading_time() ) : ?>
						<span class="post-item-sep" aria-hidden="true">·</span>
						<span class="post-item-reading"><?php echo esc_html( wentao_reading_time() ); ?></span>
					<?php endif; ?>
				</div>
			</div>

			<?php if ( $wentao_image && $wentao_thumb ) : ?>
				<div class="post-item-image-wrapper" aria-hidden="true">
					<div class="post-item-image" style="<?php echo esc_attr( "background-image:url('" . esc_url_raw( $wentao_thumb ) . "')" ); ?>"></div>
				</div>
			<?php endif; ?>
		</div>
	</a>
</article>
