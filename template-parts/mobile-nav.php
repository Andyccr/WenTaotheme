<?php
/**
 * Mobile top bar, drawer navigation and mobile TOC.
 *
 * @package WenTao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wentao_langs      = wentao_language_links();
$wentao_show_langs = get_theme_mod( 'wentao_show_languages', true ) && count( $wentao_langs ) >= 2;
$wentao_toc_items  = function_exists( 'wentao_toc_items' ) ? wentao_toc_items() : array();
?>
<nav class="top-nav" id="top-nav" aria-label="<?php esc_attr_e( '站点导航', 'wentao' ); ?>">
	<div class="top-nav-inner">
		<button type="button" class="nav-toggle" id="nav-toggle" aria-expanded="false" aria-controls="drawer" aria-label="<?php esc_attr_e( '打开菜单', 'wentao' ); ?>" data-open-label="<?php esc_attr_e( '打开菜单', 'wentao' ); ?>" data-close-label="<?php esc_attr_e( '关闭菜单', 'wentao' ); ?>">
			<?php echo wentao_icon( 'menu', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</button>
		<a class="top-nav-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php echo esc_html( wentao_site_title() ); ?></a>
		<div class="top-nav-actions">
			<button type="button" class="night-toggle" aria-label="<?php esc_attr_e( '切换夜间模式', 'wentao' ); ?>" title="<?php esc_attr_e( '切换夜间模式', 'wentao' ); ?>" aria-pressed="false" data-night-toggle>
				<span class="night-toggle-icon night-toggle-moon" aria-hidden="true"><?php echo wentao_icon( 'moon', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="night-toggle-icon night-toggle-sun" aria-hidden="true"><?php echo wentao_icon( 'sun', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</button>
		</div>
	</div>
</nav>

<div class="drawer-mask" id="drawer-mask" hidden></div>

<aside class="drawer" id="drawer" aria-hidden="true" aria-label="<?php esc_attr_e( '移动端菜单', 'wentao' ); ?>">
	<div class="drawer-inner">
		<a class="drawer-head" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<div class="drawer-title"><?php echo esc_html( wentao_site_title() ); ?></div>
			<?php if ( wentao_site_subtitle() ) : ?>
				<div class="drawer-subtitle"><?php echo esc_html( wentao_site_subtitle() ); ?></div>
			<?php endif; ?>
		</a>

		<div class="drawer-search">
			<?php get_search_form( array( 'id' => 'drawer-search' ) ); ?>
		</div>

		<nav class="drawer-menu" aria-label="<?php esc_attr_e( '站点导航', 'wentao' ); ?>">
			<?php wentao_render_nav( 'drawer' ); ?>
		</nav>

		<?php if ( ! empty( $wentao_toc_items ) ) : ?>
			<div class="drawer-toc">
				<?php wentao_render_toc( $wentao_toc_items, 'drawer' ); ?>
			</div>
		<?php endif; ?>

		<div class="drawer-extra">
			<?php
			if ( $wentao_show_langs ) {
				wentao_render_languages();
			}
			wentao_render_social_links();
			?>
		</div>

		<div class="drawer-footer">
			<div class="drawer-footer-copyright"><?php echo esc_html( wentao_copyright_text() ); ?></div>
			<?php wentao_render_theme_credit(); ?>
		</div>
	</div>
</aside>
