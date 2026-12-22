<?php
/**
 * Front-end and editor assets.
 *
 * @package WenTao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue front-end styles and scripts.
 */
function wentao_enqueue_assets() {
	wp_enqueue_style(
		'wentao-fonts',
		'https://fonts.googleapis.com/css2?family=Fira+Mono:wght@400;500&family=Lora:ital,wght@0,400;0,500;1,400&family=Montserrat:ital,wght@0,400;0,500;1,400&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'wentao-main',
		WENTAO_URI . '/assets/css/main.css',
		array( 'wentao-fonts' ),
		WENTAO_VERSION
	);

	$inline_css = wentao_dynamic_css();
	if ( $inline_css ) {
		wp_add_inline_style( 'wentao-main', $inline_css );
	}

	wp_enqueue_script(
		'wentao-main',
		WENTAO_URI . '/assets/js/main.js',
		array(),
		WENTAO_VERSION,
		true
	);

	wp_localize_script(
		'wentao-main',
		'wentaoSettings',
		array(
			'i18n' => array(
				'openMenu'  => __( '打开菜单', 'wentao' ),
				'closeMenu' => __( '关闭菜单', 'wentao' ),
				'copy'      => __( '复制代码', 'wentao' ),
				'copied'    => __( '已复制', 'wentao' ),
			),
			'isMobileBreakpoint' => 1020,
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'wentao_enqueue_assets' );

/**
 * Load the same web fonts inside the block editor.
 */
function wentao_enqueue_editor_assets() {
	wp_enqueue_style(
		'wentao-editor-fonts',
		'https://fonts.googleapis.com/css2?family=Fira+Mono:wght@400;500&family=Lora:ital,wght@0,400;0,500;1,400&family=Montserrat:ital,wght@0,400;0,500;1,400&display=swap',
		array(),
		null
	);
}
add_action( 'enqueue_block_editor_assets', 'wentao_enqueue_editor_assets' );

/**
 * Preconnect to Google Fonts origins.
 *
 * @param array  $urls          Resource hint URLs.
 * @param string $relation_type Relation type.
 * @return array
 */
function wentao_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}

	return $urls;
}
add_filter( 'wp_resource_hints', 'wentao_resource_hints', 10, 2 );

/**
 * Set the colour scheme class before first paint to avoid a flash.
 */
function wentao_night_mode_script() {
	$default = function_exists( 'wentao_night_mode_default' ) ? wentao_night_mode_default() : 'auto';
	?>
<script>(function(){try{var d=<?php echo wp_json_encode( $default ); ?>,s=localStorage.getItem("wentao-night"),c=document.cookie.match(/(?:^|;\s*)night=(\d)/),n=s==="1"||s==="0"?s==="1":(c?c[1]==="1":(d==="dark"||(d==="auto"&&window.matchMedia&&window.matchMedia("(prefers-color-scheme: dark)").matches)));if(n){document.documentElement.classList.add("night");}}catch(e){}})();</script>
	<?php
}
add_action( 'wp_head', 'wentao_night_mode_script', 1 );

/**
 * Output a fallback SVG favicon when no Site Icon is configured.
 */
function wentao_fallback_favicon() {
	if ( has_site_icon() ) {
		return;
	}

	printf(
		'<link rel="icon" href="%s" type="image/svg+xml">' . "\n",
		esc_url( WENTAO_URI . '/assets/images/favicon.svg' )
	);
}
add_action( 'wp_head', 'wentao_fallback_favicon', 2 );

/**
 * Build inline CSS variables from Customizer settings.
 *
 * @return string
 */
function wentao_dynamic_css() {
	$accent = wentao_get_accent_color();

	if ( '#1976d2' === strtolower( $accent ) ) {
		return '';
	}

	$vars = array(
		'--color-accent'             => $accent,
		'--color-accent-solid'       => $accent,
		'--color-accent-solid-hover' => wentao_shade_color( $accent, -14 ),
		'--color-accent-dark'        => wentao_shade_color( $accent, -14 ),
		'--color-hover'              => wentao_shade_color( $accent, -45 ),
		'--color-active'             => wentao_shade_color( $accent, -30 ),
	);

	$rules = array();
	foreach ( $vars as $name => $value ) {
		$rules[] = $name . ':' . $value . ';';
	}

	return ':root{' . implode( '', $rules ) . '}';
}
