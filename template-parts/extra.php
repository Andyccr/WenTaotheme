<?php
/**
 * Right rail: search, TOC, widgets and vertical pagination.
 *
 * @package WenTao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wentao_toc_items = function_exists( 'wentao_toc_items' ) ? wentao_toc_items() : array();
$wentao_view      = wentao_get_view();
$wentao_is_list   = ( is_home() || is_archive() || is_search() ) && ! $wentao_view && ! is_page();
$wentao_is_post   = is_singular() && ! is_page() && ! $wentao_view;

$wentao_prev_page = null;
$wentao_next_page = null;
$wentao_current   = 1;
$wentao_total     = 1;

if ( $wentao_is_list ) {
	global $wp_query;
	$wentao_current = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
	$wentao_total   = max( 1, (int) $wp_query->max_num_pages );

	if ( $wentao_current > 1 ) {
		$wentao_prev_page = get_pagenum_link( $wentao_current - 1 );
	}
	if ( $wentao_current < $wentao_total ) {
		$wentao_next_page = get_pagenum_link( $wentao_current + 1 );
	}
}

$wentao_prev_post = $wentao_is_post ? wentao_adjacent_post_link( 'previous' ) : null;
$wentao_next_post = $wentao_is_post ? wentao_adjacent_post_link( 'next' ) : null;
$wentao_post_id   = $wentao_is_post ? (int) get_queried_object_id() : 0;
?>
<aside class="extra-container" id="extra" aria-label="<?php esc_attr_e( '侧边工具', 'wentao' ); ?>">
	<div class="extra-top">
		<div class="extra-search">
			<?php get_search_form( array( 'id' => 'extra-search' ) ); ?>
		</div>

		<?php
		if ( ! empty( $wentao_toc_items ) ) {
			wentao_render_toc( $wentao_toc_items, 'rail' );
		}
		?>

		<?php if ( is_active_sidebar( 'wentao-extra' ) ) : ?>
			<div class="extra-widgets">
				<?php dynamic_sidebar( 'wentao-extra' ); ?>
			</div>
		<?php endif; ?>
	</div>

	<div class="pagination extra-pagination" role="navigation" aria-label="<?php esc_attr_e( '翻页', 'wentao' ); ?>">
		<a id="globalBackToTop" class="pagination-action back-top" href="#top" title="<?php esc_attr_e( '回到顶部', 'wentao' ); ?>" aria-label="<?php esc_attr_e( '回到顶部', 'wentao' ); ?>">
			<?php echo wentao_icon( 'arrow_up', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</a>

		<?php if ( $wentao_is_post ) : ?>
			<?php if ( $wentao_prev_post ) : ?>
				<a class="pagination-action" href="<?php echo esc_url( $wentao_prev_post['url'] ); ?>" title="<?php echo esc_attr( sprintf( /* translators: %s: post title. */ __( '上一篇：%s', 'wentao' ), $wentao_prev_post['title'] ) ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: post title. */ __( '上一篇：%s', 'wentao' ), $wentao_prev_post['title'] ) ); ?>">
					<?php echo wentao_icon( 'chevron_left', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			<?php else : ?>
				<span class="pagination-action is-disabled" aria-hidden="true"><?php echo wentao_icon( 'chevron_left', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<?php endif; ?>

			<div class="pagination-indicator" aria-hidden="true">
				<span><?php echo esc_html( $wentao_post_id ? get_the_date( 'Y', $wentao_post_id ) : '' ); ?></span>
				<span class="indicator-sep">·</span>
				<span><?php echo esc_html( $wentao_post_id ? get_the_date( 'm.d', $wentao_post_id ) : '' ); ?></span>
			</div>

			<?php if ( $wentao_next_post ) : ?>
				<a class="pagination-action" href="<?php echo esc_url( $wentao_next_post['url'] ); ?>" title="<?php echo esc_attr( sprintf( /* translators: %s: post title. */ __( '下一篇：%s', 'wentao' ), $wentao_next_post['title'] ) ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: post title. */ __( '下一篇：%s', 'wentao' ), $wentao_next_post['title'] ) ); ?>">
					<?php echo wentao_icon( 'chevron_right', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			<?php else : ?>
				<span class="pagination-action is-disabled" aria-hidden="true"><?php echo wentao_icon( 'chevron_right', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<?php endif; ?>
		<?php elseif ( $wentao_is_list ) : ?>
			<?php if ( $wentao_prev_page ) : ?>
				<a class="pagination-action" href="<?php echo esc_url( $wentao_prev_page ); ?>" title="<?php esc_attr_e( '上一页', 'wentao' ); ?>" aria-label="<?php esc_attr_e( '上一页', 'wentao' ); ?>">
					<?php echo wentao_icon( 'chevron_left', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			<?php else : ?>
				<span class="pagination-action is-disabled" aria-hidden="true"><?php echo wentao_icon( 'chevron_left', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<?php endif; ?>

			<div class="pagination-indicator" aria-hidden="true">
				<span><?php echo esc_html( number_format_i18n( $wentao_current ) ); ?></span>
				<span class="indicator-sep">/</span>
				<span><?php echo esc_html( number_format_i18n( $wentao_total ) ); ?></span>
			</div>

			<?php if ( $wentao_next_page ) : ?>
				<a class="pagination-action" href="<?php echo esc_url( $wentao_next_page ); ?>" title="<?php esc_attr_e( '下一页', 'wentao' ); ?>" aria-label="<?php esc_attr_e( '下一页', 'wentao' ); ?>">
					<?php echo wentao_icon( 'chevron_right', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			<?php else : ?>
				<span class="pagination-action is-disabled" aria-hidden="true"><?php echo wentao_icon( 'chevron_right', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<?php endif; ?>
		<?php endif; ?>
	</div>
</aside>
