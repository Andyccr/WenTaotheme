<?php
/**
 * Fixed left sidebar navigation.
 *
 * @package WenTao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wentao_langs      = wentao_language_links();
$wentao_show_langs = get_theme_mod( 'wentao_show_languages', true ) && count( $wentao_langs ) >= 2;
?>
<aside class="side-container" id="sidebar" aria-label="<?php esc_attr_e( '侧栏', 'wentao' ); ?>">
	<a class="nav-head<?php echo ( is_home() || is_front_page() ) ? ' is-active' : ''; ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
		<div class="nav-title"><?php echo esc_html( wentao_site_title() ); ?></div>
		<?php if ( wentao_site_subtitle() ) : ?>
			<div class="nav-subtitle"><?php echo esc_html( wentao_site_subtitle() ); ?></div>
		<?php endif; ?>
	</a>

	<nav class="nav-link-list" aria-label="<?php esc_attr_e( '站点导航', 'wentao' ); ?>">
		<?php wentao_render_nav( 'sidebar' ); ?>

		<?php if ( $wentao_show_langs ) : ?>
			<div class="nav-link-item nav-langs-wrap">
				<?php wentao_render_languages(); ?>
			</div>
		<?php endif; ?>

		<?php wentao_render_social_links(); ?>
	</nav>

	<div class="nav-footer">
		<div class="nav-footer-meta">
			<div class="nav-footer-text"><?php echo esc_html( wentao_copyright_text() ); ?></div>
			<?php wentao_render_theme_credit(); ?>
		</div>
		<button type="button" class="night-toggle" aria-label="<?php esc_attr_e( '切换夜间模式', 'wentao' ); ?>" title="<?php esc_attr_e( '切换夜间模式', 'wentao' ); ?>" aria-pressed="false" data-night-toggle>
			<span class="night-toggle-icon night-toggle-moon" aria-hidden="true"><?php echo wentao_icon( 'moon', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span class="night-toggle-icon night-toggle-sun" aria-hidden="true"><?php echo wentao_icon( 'sun', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		</button>
	</div>
</aside>
