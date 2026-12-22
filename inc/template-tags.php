<?php
/**
 * Reusable template helpers.
 *
 * @package WenTao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get the Customizer accent colour.
 *
 * @return string
 */
function wentao_get_accent_color() {
	$color = get_theme_mod( 'wentao_accent_color', '#1976d2' );
	$valid = sanitize_hex_color( $color );

	return $valid ? $valid : '#1976d2';
}

/**
 * Lighten (positive) or darken (negative) a hex colour.
 *
 * @param string $hex     Hex colour.
 * @param int    $percent Percentage between -100 and 100.
 * @return string
 */
function wentao_shade_color( $hex, $percent ) {
	$hex = ltrim( (string) $hex, '#' );

	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}

	if ( 6 !== strlen( $hex ) || ! ctype_xdigit( $hex ) ) {
		return '#1976d2';
	}

	$percent = max( -100, min( 100, (int) $percent ) );
	$steps   = array(
		'r' => hexdec( substr( $hex, 0, 2 ) ),
		'g' => hexdec( substr( $hex, 2, 2 ) ),
		'b' => hexdec( substr( $hex, 4, 2 ) ),
	);
	$out     = '#';

	foreach ( $steps as $channel ) {
		if ( $percent < 0 ) {
			$channel = $channel * ( 1 + $percent / 100 );
		} else {
			$channel = $channel + ( 255 - $channel ) * ( $percent / 100 );
		}

		$out .= str_pad( dechex( (int) round( max( 0, min( 255, $channel ) ) ) ), 2, '0', STR_PAD_LEFT );
	}

	return $out;
}

/**
 * Inline SVG icon set.
 *
 * @param string $name Icon key.
 * @param int    $size Pixel size.
 * @return string
 */
function wentao_icon( $name, $size = 24 ) {
	$icons = array(
		'menu'          => array( '0 0 24 24', 'M3 6h18v2H3zm0 5h18v2H3zm0 5h18v2H3z' ),
		'close'         => array( '0 0 24 24', 'M18.3 5.71 12 12l6.3 6.29-1.41 1.42L10.59 13.4 4.3 19.71 2.88 18.3 9.17 12 2.88 5.71 4.3 4.3l6.29 6.29 6.3-6.29z' ),
		'search'        => array( '0 0 24 24', 'M15.5 14h-.79l-.28-.27A6.47 6.47 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z' ),
		'arrow_up'      => array( '0 0 24 24', 'M7.41 15.41 12 10.83l4.59 4.58L18 14l-6-6-6 6z' ),
		'chevron_left'  => array( '0 0 24 24', 'M15.41 7.41 14 6l-6 6 6 6 1.41-1.41L10.83 12z' ),
		'chevron_right' => array( '0 0 24 24', 'M8.59 16.59 10 18l6-6-6-6-1.41 1.41L13.17 12z' ),
		'language'      => array( '0 0 24 24', 'M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zm6.93 6h-2.95a15.65 15.65 0 0 0-1.38-3.56A8.03 8.03 0 0 1 18.92 8zM12 4.04c.83 1.2 1.48 2.53 1.91 3.96h-3.82c.43-1.43 1.08-2.76 1.91-3.96zM4.26 14C4.1 13.36 4 12.69 4 12s.1-1.36.26-2h3.38c-.08.66-.14 1.32-.14 2s.06 1.34.14 2H4.26zm.82 2h2.95c.32 1.25.78 2.45 1.38 3.56A7.99 7.99 0 0 1 5.08 16zm2.95-8H5.08a7.99 7.99 0 0 1 4.33-3.56A15.65 15.65 0 0 0 8.03 8zM12 19.96c-.83-1.2-1.48-2.53-1.91-3.96h3.82c-.43 1.43-1.08 2.76-1.91 3.96zM14.34 14H9.66c-.09-.66-.16-1.32-.16-2s.07-1.35.16-2h4.68c.09.65.16 1.32.16 2s-.07 1.34-.16 2zm.25 5.56c.6-1.11 1.06-2.31 1.38-3.56h2.95a8.03 8.03 0 0 1-4.33 3.56zM16.36 14c.08-.66.14-1.32.14-2s-.06-1.34-.14-2h3.38c.16.64.26 1.31.26 2s-.1 1.36-.26 2h-3.38z' ),
		'moon'          => array( '0 0 24 24', 'M12.34 2.02C6.59 1.82 2 6.42 2 12c0 5.52 4.48 10 10 10 3.71 0 6.93-2.02 8.66-5.02-7.51-.25-12.09-8.43-8.32-14.96z' ),
		'sun'           => array( '0 0 24 24', 'M6.76 4.84l-1.8-1.79-1.41 1.41 1.79 1.79 1.42-1.41zM4 10.5H1v2h3v-2zm9-9.95h-2V3.5h2V.55zm7.45 3.91l-1.41-1.41-1.79 1.79 1.41 1.41 1.79-1.79zm-3.21 13.7l1.79 1.8 1.41-1.41-1.8-1.79-1.4 1.4zM20 10.5v2h3v-2h-3zm-8-5a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm-1 16.95h2V19.5h-2v2.95zm-7.45-3.91l1.41 1.41 1.79-1.8-1.41-1.41-1.79 1.8z' ),
		'copy'          => array( '0 0 24 24', 'M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z' ),
		'check'         => array( '0 0 24 24', 'M9 16.17 4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z' ),
		'rss'           => array( '0 0 16 16', 'M2.002 2.755a.75.75 0 0 1 .797-.699C8.92 2.495 13.5 7.08 13.942 13.2a.75.75 0 0 1-1.495.098 10.5 10.5 0 0 0-9.746-9.746.75.75 0 0 1-.7-.797M2 13a1 1 0 1 1 2 0 1 1 0 0 1-2 0m.75-6.528a.75.75 0 0 0 0 1.5 4.28 4.28 0 0 1 4.278 4.278.75.75 0 0 0 1.5 0A5.78 5.78 0 0 0 2.75 6.472' ),
		'github'        => array( '0 0 16 16', 'M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27s1.36.09 2 .27c1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.01 8.01 0 0 0 16 8c0-4.42-3.58-8-8-8' ),
		'twitter'       => array( '0 0 24 24', 'M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z' ),
		'telegram'      => array( '0 0 24 24', 'M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z' ),
		'facebook'      => array( '0 0 24 24', 'M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z' ),
		'instagram'     => array( '0 0 24 24', 'M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98C.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881z' ),
		'linkedin'      => array( '0 0 24 24', 'M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 1 1 0-4.124 2.062 2.062 0 0 1 0 4.124zM7.119 20.452H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.225 0z' ),
		'weibo'         => array( '0 0 512 512', 'M407.8 341.2c-9.1 1.4-15.6-3.1-15.6-3.1-22.5-14.5-50.9-13.4-50.9-13.4s-32.5 0-50.4 27.5c-6.1 8.6-10.6 15.5-15.3 22.4-13.8 20.6-30.9 31.9-47.5 28.4-34.1-7.1-51.4-43.6-39.9-81.8 11.4-38.3 55.1-67.1 95.7-61.9 38.4 5.1 62.5 36.2 55.2 73.9-1.8 8.8 2.5 14.2 8.4 15.8 7.2 1.9 14.5-2.2 17.8-10.3 12.6-31.1 5.2-66.8-14.4-93.6-25.4-34.7-69.9-51.5-116.8-45.6-67.3 8.5-126.9 59.2-137.9 126.5-9.5 58.1 13.9 112.3 66.7 137.1 55.5 26.1 122.7 16.7 168.1-18.3 23.5-18.1 39.8-42.2 47.1-64.9 3.4-10.7-1.4-18.3-8.3-18.3zM195.1 395.5c-34.1 4.2-65.4-10.7-70.6-33.5-5.2-22.8 16.7-44.8 50.7-49 34-4.2 65.4 10.7 70.6 33.5 5.3 22.8-16.7 44.8-50.7 49zm13.4-65.5c-12.8 2.7-26.1-3.1-29.8-13-3.6-9.9 3.8-20.3 16.6-23 12.8-2.7 26.1 3.1 29.8 13 3.7 9.9-3.7 20.3-16.6 23zM454.2 187.2c-3.7-2.5-5.2-5.6-5.2-9.4 0-5.1 3.4-8.8 9.5-8.8 3.3 0 6.6.9 9.7 2.7 17.9 10.4 29.4 30.2 29.4 52.9 0 22.9-11.5 42.7-29.4 53-3.1 1.8-6.4 2.7-9.7 2.7-6.1 0-9.5-3.7-9.5-8.8 0-3.8 1.5-6.9 5.2-9.4 10.6-6.4 17.4-18.1 17.4-31.5 0-13.4-6.8-25.1-17.4-31.4zm-47.6 21.7c-2.2-1.6-3.1-3.6-3.1-5.9 0-3.3 2.2-5.8 6-5.8 2.1 0 4.2.6 6.1 1.8 10.3 6 17 17.3 17 30.3 0 13-6.7 24.3-17 30.3-1.9 1.2-4 1.8-6.1 1.8-3.8 0-6-2.5-6-5.8 0-2.3.9-4.3 3.1-5.9 6.4-3.9 10.5-10.8 10.5-19 0-8.2-4.1-15.1-10.5-19z' ),
		'mail'          => array( '0 0 24 24', 'M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5z' ),
	);

	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}

	list( $view_box, $path ) = $icons[ $name ];

	return sprintf(
		'<svg class="icon icon-%1$s" width="%2$d" height="%2$d" viewBox="%3$s" aria-hidden="true" focusable="false"><path fill="currentColor" d="%4$s"/></svg>',
		esc_attr( $name ),
		(int) $size,
		esc_attr( $view_box ),
		esc_attr( $path )
	);
}

/**
 * Site title helper.
 *
 * @return string
 */
function wentao_site_title() {
	return get_bloginfo( 'name' );
}

/**
 * Site subtitle helper (Customizer override, else site tagline).
 *
 * @return string
 */
function wentao_site_subtitle() {
	$default = get_bloginfo( 'description' );
	return get_theme_mod( 'wentao_subtitle', $default );
}

/**
 * Whether list summaries are shown.
 *
 * @return bool
 */
function wentao_show_excerpt() {
	return (bool) get_theme_mod( 'wentao_show_excerpt', false );
}

/**
 * Whether featured images are shown in lists.
 *
 * @return bool
 */
function wentao_show_featured() {
	return (bool) get_theme_mod( 'wentao_show_featured', true );
}

/**
 * Whether reading time is shown.
 *
 * @return bool
 */
function wentao_show_reading_time() {
	return (bool) get_theme_mod( 'wentao_show_reading_time', true );
}

/**
 * Whether the last modified date is shown on singular posts.
 *
 * @return bool
 */
function wentao_show_modified() {
	return (bool) get_theme_mod( 'wentao_show_modified', true );
}

/**
 * Whether related posts are shown on singular posts.
 *
 * @return bool
 */
function wentao_show_related() {
	return (bool) get_theme_mod( 'wentao_show_related', true );
}

/**
 * Whether the series navigation box is shown on singular posts.
 *
 * @return bool
 */
function wentao_show_series_box() {
	return (bool) get_theme_mod( 'wentao_show_series_box', true );
}

/**
 * Default colour scheme: auto, light or dark.
 *
 * @return string
 */
function wentao_night_mode_default() {
	$mode = get_theme_mod( 'wentao_night_mode', 'auto' );
	return in_array( $mode, array( 'auto', 'light', 'dark' ), true ) ? $mode : 'auto';
}

/**
 * Whether the TOC is enabled on singular views.
 *
 * @return bool
 */
function wentao_toc_enabled() {
	return is_singular() && (bool) get_theme_mod( 'wentao_enable_toc', true );
}

/**
 * Minimum number of headings required before rendering the TOC.
 *
 * @return int
 */
function wentao_toc_min_items() {
	return max( 1, (int) get_theme_mod( 'wentao_toc_min', 2 ) );
}

/**
 * Estimated reading time label.
 *
 * @param int $post_id Optional post ID.
 * @return string
 */
function wentao_reading_time( $post_id = 0 ) {
	$post = get_post( $post_id );

	if ( ! $post ) {
		return '';
	}

	$text = wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
	$text = preg_replace( '/\s+/u', ' ', $text );
	$cjk  = (int) preg_match_all( '/[\x{3400}-\x{4dbf}\x{4e00}-\x{9fff}\x{3040}-\x{30ff}\x{ac00}-\x{d7af}]/u', $text, $matches );
	$rest = preg_replace( '/[\x{3400}-\x{4dbf}\x{4e00}-\x{9fff}\x{3040}-\x{30ff}\x{ac00}-\x{d7af}]/u', ' ', $text );
	$rest = trim( (string) $rest );
	$word = '' === $rest ? 0 : count( preg_split( '/\s+/u', $rest, -1, PREG_SPLIT_NO_EMPTY ) );
	$mins = (int) max( 1, ceil( $cjk / 300 + $word / 200 ) );

	return sprintf(
		/* translators: %s: number of minutes. */
		_n( '%s 分钟阅读', '%s 分钟阅读', $mins, 'wentao' ),
		number_format_i18n( $mins )
	);
}

/**
 * Return a site view URL (archives, categories, tags, series).
 *
 * @param string $view View key.
 * @return string
 */
function wentao_view_url( $view ) {
	$slugs = array(
		'archives'   => 'archives',
		'categories' => 'categories',
		'tags'       => 'tags',
		'series'     => 'series',
	);

	$slug = isset( $slugs[ $view ] ) ? $slugs[ $view ] : sanitize_key( $view );

	if ( '' === (string) get_option( 'permalink_structure' ) ) {
		return add_query_arg( 'wentao_view', $slug, home_url( '/' ) );
	}

	return user_trailingslashit( home_url( '/' . $slug . '/' ) );
}

/**
 * Get the current custom view query var.
 *
 * @return string
 */
function wentao_get_view() {
	$view = get_query_var( 'wentao_view' );
	return is_string( $view ) ? sanitize_key( $view ) : '';
}

/**
 * URL of the posts listing page.
 *
 * @return string
 */
function wentao_posts_url() {
	$page_for_posts = (int) get_option( 'page_for_posts' );

	if ( $page_for_posts ) {
		return get_permalink( $page_for_posts );
	}

	return home_url( '/' );
}

/**
 * Locate the About page URL.
 *
 * @return string
 */
function wentao_about_url() {
	$page = get_page_by_path( 'about' );

	if ( ! $page ) {
		$pages = get_pages(
			array(
				'meta_key'    => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_value'  => 'template-about.php', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
				'number'      => 1,
				'post_status' => 'publish',
			)
		);

		if ( ! empty( $pages ) ) {
			$page = $pages[0];
		}
	}

	return $page ? get_permalink( $page ) : '';
}

/**
 * Default navigation items when no menu is assigned.
 *
 * @return array<int,array{key:string,label:string,url:string,active:bool}>
 */
function wentao_default_nav_items() {
	$view  = wentao_get_view();
	$items = array();

	$items[] = array(
		'key'    => 'posts',
		'label'  => __( '文章', 'wentao' ),
		'url'    => wentao_posts_url(),
		'active' => is_home() || is_singular( 'post' ) || is_search(),
	);

	$items[] = array(
		'key'    => 'categories',
		'label'  => __( '分类', 'wentao' ),
		'url'    => wentao_view_url( 'categories' ),
		'active' => 'categories' === $view || is_category() || is_page_template( 'template-categories.php' ),
	);

	$items[] = array(
		'key'    => 'tags',
		'label'  => __( '标签', 'wentao' ),
		'url'    => wentao_view_url( 'tags' ),
		'active' => 'tags' === $view || is_tag() || is_page_template( 'template-tags.php' ),
	);

	$items[] = array(
		'key'    => 'series',
		'label'  => __( '系列', 'wentao' ),
		'url'    => wentao_view_url( 'series' ),
		'active' => 'series' === $view || is_tax( 'series' ) || is_page_template( 'template-series.php' ),
	);

	$items[] = array(
		'key'    => 'archives',
		'label'  => __( '归档', 'wentao' ),
		'url'    => wentao_view_url( 'archives' ),
		'active' => 'archives' === $view || is_date() || is_author() || is_page_template( 'template-archives.php' ),
	);

	$about_url = wentao_about_url();
	if ( $about_url ) {
		$items[] = array(
			'key'    => 'about',
			'label'  => __( '关于', 'wentao' ),
			'url'    => $about_url,
			'active' => is_page( 'about' ) || is_page_template( 'template-about.php' ),
		);
	}

	return $items;
}

/**
 * Render primary navigation for the sidebar or mobile drawer.
 *
 * @param string $context Either "sidebar" or "drawer".
 */
function wentao_render_nav( $context = 'sidebar' ) {
	$item_class = 'drawer' === $context ? 'drawer-link' : 'nav-link-item';

	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'items_wrap'     => '%3$s',
				'depth'          => 2,
				'fallback_cb'    => false,
				'walker'         => new Wentao_Nav_Walker( $item_class ),
			)
		);
		return;
	}

	foreach ( wentao_default_nav_items() as $item ) {
		printf(
			'<a class="%1$s%2$s" href="%3$s"%4$s>%5$s</a>',
			esc_attr( $item_class ),
			$item['active'] ? ' is-active' : '',
			esc_url( $item['url'] ),
			$item['active'] ? ' aria-current="page"' : '',
			esc_html( $item['label'] )
		);
	}
}

/**
 * Configured social links.
 *
 * @return array<string,array{label:string,url:string}>
 */
function wentao_get_social_links() {
	$networks = array(
		'github'    => 'GitHub',
		'telegram'  => 'Telegram',
		'facebook'  => 'Facebook',
		'twitter'   => 'X',
		'instagram' => 'Instagram',
		'linkedin'  => 'LinkedIn',
		'weibo'     => 'Weibo',
	);

	$links = array();

	foreach ( $networks as $key => $label ) {
		$url = trim( (string) get_theme_mod( 'wentao_social_' . $key, '' ) );
		if ( '' !== $url ) {
			$links[ $key ] = array(
				'label' => $label,
				'url'   => esc_url_raw( $url ),
			);
		}
	}

	$email = sanitize_email( (string) get_theme_mod( 'wentao_social_email', '' ) );
	if ( $email ) {
		$links['email'] = array(
			'label' => __( '邮箱', 'wentao' ),
			'url'   => 'mailto:' . $email,
		);
	}

	if ( get_theme_mod( 'wentao_show_rss', true ) ) {
		$links['rss'] = array(
			'label' => __( 'RSS', 'wentao' ),
			'url'   => get_feed_link(),
		);
	}

	return apply_filters( 'wentao_social_links', $links );
}

/**
 * Render social icon links.
 */
function wentao_render_social_links() {
	$links = wentao_get_social_links();

	if ( empty( $links ) ) {
		return;
	}

	echo '<div class="nav-social">';
	foreach ( $links as $key => $link ) {
		$attrs = ' target="_blank" rel="noopener noreferrer"';
		if ( 'email' === $key ) {
			$attrs = '';
		}

		printf(
			'<a href="%1$s" title="%2$s" aria-label="%2$s"%3$s>%4$s</a>',
			esc_url( $link['url'] ),
			esc_attr( $link['label'] ),
			$attrs, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			wentao_icon( $key, 18 ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);
	}
	echo '</div>';
}

/**
 * Language links from Polylang/WPML or the built-in tri-locale switcher.
 *
 * @return array<int,array{label:string,url:string,current:bool,hreflang:string,code?:string}>
 */
function wentao_language_links() {
	$links = array();

	if ( function_exists( 'pll_the_languages' ) ) {
		$langs = pll_the_languages( array( 'raw' => 1 ) );

		if ( is_array( $langs ) ) {
			foreach ( $langs as $lang ) {
				if ( ! empty( $lang['no_translation'] ) ) {
					continue;
				}
				$links[] = array(
					'label'    => isset( $lang['name'] ) ? $lang['name'] : '',
					'url'      => isset( $lang['url'] ) ? $lang['url'] : '',
					'current'  => ! empty( $lang['current_lang'] ),
					'hreflang' => isset( $lang['locale'] ) ? $lang['locale'] : '',
				);
			}
		}
	} elseif ( function_exists( 'icl_get_languages' ) ) {
		$langs = icl_get_languages( 'skip_missing=0' );

		if ( is_array( $langs ) ) {
			foreach ( $langs as $lang ) {
				$links[] = array(
					'label'    => isset( $lang['native_name'] ) ? $lang['native_name'] : '',
					'url'      => isset( $lang['url'] ) ? $lang['url'] : '',
					'current'  => ! empty( $lang['active'] ),
					'hreflang' => isset( $lang['language_code'] ) ? $lang['language_code'] : '',
				);
			}
		}
	}

	if ( empty( $links ) && function_exists( 'wentao_builtin_locale_active' ) && wentao_builtin_locale_active() ) {
		$current = wentao_get_locale();

		foreach ( wentao_supported_locales() as $code => $info ) {
			$links[] = array(
				'label'    => $info['label'],
				'url'      => wentao_locale_url( $code ),
				'current'  => ( $code === $current ),
				'hreflang' => $info['hreflang'],
				'code'     => $code,
			);
		}
	}

	return apply_filters( 'wentao_language_links', $links );
}

/**
 * Render the language switcher (other languages only, like BYVoid / wendao).
 */
function wentao_render_languages() {
	if ( ! get_theme_mod( 'wentao_show_languages', true ) ) {
		return;
	}

	$links  = wentao_language_links();
	$others = array();

	foreach ( $links as $link ) {
		if ( empty( $link['current'] ) ) {
			$others[] = $link;
		}
	}

	if ( empty( $others ) ) {
		return;
	}

	echo '<div class="nav-langs">';
	echo '<span class="nav-langs-icon" aria-hidden="true">' . wentao_icon( 'language', 16 ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	foreach ( $others as $link ) {
		printf(
			'<a href="%1$s" hreflang="%2$s" lang="%2$s">%3$s</a>',
			esc_url( $link['url'] ),
			esc_attr( $link['hreflang'] ),
			esc_html( $link['label'] )
		);
	}
	echo '</div>';
}

/**
 * Formatted footer copyright text.
 *
 * @return string
 */
function wentao_copyright_text() {
	$text = get_theme_mod( 'wentao_footer_text', '' );

	if ( '' === trim( (string) $text ) ) {
		$text = '© {year} {site}';
	}

	return str_replace(
		array( '{year}', '{site}' ),
		array( date_i18n( 'Y' ), get_bloginfo( 'name' ) ),
		$text
	);
}

/**
 * Render the editorial theme credit badge.
 */
function wentao_render_theme_credit() {
	?>
	<div class="wentao-credit">
		<a class="wentao-credit-badge" href="https://andyccr.com/" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'WenTao 主题由 Andy Chen 制作', 'wentao' ); ?>">
			<span class="wentao-credit-theme">WenTao</span>
			<span class="wentao-credit-sep" aria-hidden="true">·</span>
			<span class="wentao-credit-author">Made by Andy Chen</span>
		</a>
	</div>
	<?php
}


/**
 * Get adjacent post link data for extra/mobile navigation.
 *
 * @param string $direction "previous" or "next".
 * @return array{title:string,url:string}|null
 */
function wentao_adjacent_post_link( $direction ) {
	$post_id = (int) get_the_ID();

	if ( ! $post_id && is_singular() ) {
		$post_id = (int) get_queried_object_id();
	}

	$previous_global = isset( $GLOBALS['post'] ) ? $GLOBALS['post'] : null;

	if ( $post_id ) {
		$current = get_post( $post_id );
		if ( $current instanceof WP_Post ) {
			$GLOBALS['post'] = $current;
		}
	}

	$post = 'previous' === $direction ? get_previous_post() : get_next_post();

	$GLOBALS['post'] = $previous_global;

	if ( ! $post ) {
		return null;
	}

	return array(
		'title' => wp_strip_all_tags( get_the_title( $post ) ),
		'url'   => get_permalink( $post ),
	);
}

/**
 * Render the BYVoid-style bottom pagination bar (mobile list views).
 */
function wentao_pagination_bar() {
	global $wp_query;

	if ( ! $wp_query instanceof WP_Query ) {
		return;
	}

	$total = max( 1, (int) $wp_query->max_num_pages );
	if ( $total <= 1 ) {
		return;
	}

	$current = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
	$prev    = $current > 1 ? get_pagenum_link( $current - 1 ) : '';
	$next    = $current < $total ? get_pagenum_link( $current + 1 ) : '';
	?>
	<nav class="list-pagination" aria-label="<?php esc_attr_e( '文章分页', 'wentao' ); ?>">
		<?php if ( $prev ) : ?>
			<a class="pagination-action" href="<?php echo esc_url( $prev ); ?>" aria-label="<?php esc_attr_e( '上一页', 'wentao' ); ?>" title="<?php esc_attr_e( '上一页', 'wentao' ); ?>">
				<?php echo wentao_icon( 'chevron_left', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		<?php else : ?>
			<span class="pagination-action is-disabled" aria-hidden="true"><?php echo wentao_icon( 'chevron_left', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		<?php endif; ?>

		<div class="pagination-indicator" aria-hidden="true">
			<span><?php echo esc_html( number_format_i18n( $current ) ); ?></span>
			<span class="indicator-sep">/</span>
			<span><?php echo esc_html( number_format_i18n( $total ) ); ?></span>
		</div>

		<?php if ( $next ) : ?>
			<a class="pagination-action" href="<?php echo esc_url( $next ); ?>" aria-label="<?php esc_attr_e( '下一页', 'wentao' ); ?>" title="<?php esc_attr_e( '下一页', 'wentao' ); ?>">
				<?php echo wentao_icon( 'chevron_right', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		<?php else : ?>
			<span class="pagination-action is-disabled" aria-hidden="true"><?php echo wentao_icon( 'chevron_right', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		<?php endif; ?>
	</nav>
	<?php
}

/**
 * Single post subtitle (post meta `_wentao_subtitle`, fallback `subtitle`).
 *
 * @param int $post_id Optional post ID.
 * @return string
 */
function wentao_post_subtitle( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();

	if ( ! $post_id ) {
		return '';
	}

	$subtitle = get_post_meta( $post_id, '_wentao_subtitle', true );

	if ( '' === $subtitle || null === $subtitle ) {
		$subtitle = get_post_meta( $post_id, 'subtitle', true );
	}

	return trim( wp_strip_all_tags( (string) $subtitle ) );
}

/**
 * Original article URL (post meta `_wentao_original_url`, fallback `original_url`).
 *
 * @param int $post_id Optional post ID.
 * @return string
 */
function wentao_post_original_url( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();

	if ( ! $post_id ) {
		return '';
	}

	$url = get_post_meta( $post_id, '_wentao_original_url', true );

	if ( '' === $url || null === $url ) {
		$url = get_post_meta( $post_id, 'original_url', true );
	}

	$url = trim( (string) $url );

	return $url ? esc_url_raw( $url ) : '';
}

/**
 * Resolve the single post header style: cover or text-only.
 *
 * @param int $post_id Optional post ID.
 * @return string "cover" or "text".
 */
function wentao_single_hero_style( $post_id = 0 ) {
	$post_id  = $post_id ? (int) $post_id : (int) get_the_ID();
	$override = $post_id ? get_post_meta( $post_id, '_wentao_hero', true ) : '';
	$style    = in_array( $override, array( 'cover', 'text' ), true ) ? $override : get_theme_mod( 'wentao_single_hero', 'auto' );

	if ( 'auto' === $style ) {
		$style = ( $post_id && has_post_thumbnail( $post_id ) ) ? 'cover' : 'text';
	}

	if ( 'cover' === $style && ( ! $post_id || ! has_post_thumbnail( $post_id ) ) ) {
		$style = 'text';
	}

	return $style;
}

/**
 * Related posts for the current post: series first, then category, then tags.
 *
 * @param int $post_id Optional post ID.
 * @param int $limit   Max number of posts.
 * @return WP_Post[]
 */
function wentao_related_posts( $post_id = 0, $limit = 8 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();

	if ( ! $post_id || 'post' !== get_post_type( $post_id ) ) {
		return array();
	}

	$limit = max( 1, (int) $limit );
	$found = array();
	$seen  = array( $post_id );

	$base = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $limit,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'fields'              => 'ids',
		'orderby'             => 'date',
		'order'               => 'DESC',
	);

	$series = wp_get_post_terms( $post_id, 'series', array( 'fields' => 'ids' ) );

	if ( ! is_wp_error( $series ) && ! empty( $series ) ) {
		$query = new WP_Query(
			array_merge(
				$base,
				array(
					'post__not_in' => $seen,
					'tax_query'    => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
						array(
							'taxonomy' => 'series',
							'field'    => 'term_id',
							'terms'    => array_map( 'intval', $series ),
						),
					),
				)
			)
		);
		$found = array_merge( $found, array_map( 'intval', $query->posts ) );
		$seen  = array_merge( $seen, $found );
	}

	if ( count( $found ) < $limit ) {
		$cats = wp_get_post_categories( $post_id );

		if ( ! empty( $cats ) ) {
			$query = new WP_Query(
				array_merge(
					$base,
					array(
						'post__not_in'  => $seen,
						'category__in'  => array_map( 'intval', $cats ),
						'posts_per_page' => $limit - count( $found ),
					)
				)
			);
			$extra = array_map( 'intval', $query->posts );
			$found = array_merge( $found, $extra );
			$seen  = array_merge( $seen, $extra );
		}
	}

	if ( count( $found ) < $limit ) {
		$tags = wp_get_post_tags( $post_id, array( 'fields' => 'ids' ) );

		if ( ! is_wp_error( $tags ) && ! empty( $tags ) ) {
			$query = new WP_Query(
				array_merge(
					$base,
					array(
						'post__not_in'  => $seen,
						'tag__in'       => array_map( 'intval', $tags ),
						'posts_per_page' => $limit - count( $found ),
					)
				)
			);
			$extra = array_map( 'intval', $query->posts );
			$found = array_merge( $found, $extra );
		}
	}

	$posts = array();
	foreach ( array_slice( array_unique( $found ), 0, $limit ) as $id ) {
		$post = get_post( $id );
		if ( $post instanceof WP_Post ) {
			$posts[] = $post;
		}
	}

	return $posts;
}

/**
 * Series data (term + ordered post IDs) for the current post.
 *
 * @param int $post_id Optional post ID.
 * @return array{term:WP_Term,posts:int[]}|null
 */
function wentao_series_posts( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();

	if ( ! $post_id ) {
		return null;
	}

	$terms = get_the_terms( $post_id, 'series' );

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return null;
	}

	$term = $terms[0];
	$ids  = get_posts(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => -1,
			'orderby'             => 'date',
			'order'               => 'ASC',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'fields'              => 'ids',
			'tax_query'           => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => 'series',
					'field'    => 'term_id',
					'terms'    => array( (int) $term->term_id ),
				),
			),
		)
	);

	if ( count( $ids ) < 2 ) {
		return null;
	}

	return array(
		'term'  => $term,
		'posts' => array_map( 'intval', $ids ),
	);
}

/**
 * Render the series navigation box.
 *
 * @param int $post_id Optional post ID.
 */
function wentao_render_series_box( $post_id = 0 ) {
	if ( ! wentao_show_series_box() ) {
		return;
	}

	$data = wentao_series_posts( $post_id );

	if ( ! $data ) {
		return;
	}

	$current = $post_id ? (int) $post_id : (int) get_the_ID();
	$link    = get_term_link( $data['term'] );
	?>
	<aside class="series-box">
		<div class="series-box-header">
			<span class="series-box-title"><?php echo esc_html( sprintf( /* translators: %s: series name. */ __( '本文属于系列《%s》', 'wentao' ), $data['term']->name ) ); ?></span>
			<?php if ( ! is_wp_error( $link ) ) : ?>
				<a class="series-box-link" href="<?php echo esc_url( $link ); ?>"><?php esc_html_e( '系列文章', 'wentao' ); ?></a>
			<?php endif; ?>
		</div>
		<ol class="series-box-list">
			<?php foreach ( $data['posts'] as $series_post_id ) : ?>
				<?php $is_current = ( (int) $series_post_id === $current ); ?>
				<li class="series-box-item<?php echo $is_current ? ' is-current' : ''; ?>">
					<?php if ( $is_current ) : ?>
						<span aria-current="page"><?php echo esc_html( get_the_title( $series_post_id ) ); ?></span>
					<?php else : ?>
						<a href="<?php echo esc_url( get_permalink( $series_post_id ) ); ?>"><?php echo esc_html( get_the_title( $series_post_id ) ); ?></a>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ol>
	</aside>
	<?php
}

/**
 * Render the related posts list.
 *
 * @param int $post_id Optional post ID.
 */
function wentao_render_related_posts( $post_id = 0 ) {
	if ( ! wentao_show_related() ) {
		return;
	}

	$posts = wentao_related_posts( $post_id );

	if ( empty( $posts ) ) {
		return;
	}
	?>
	<div class="post-related">
		<h3 class="post-related-title"><?php esc_html_e( '相关日志', 'wentao' ); ?></h3>
		<ul class="post-related-list">
			<?php foreach ( $posts as $related_post ) : ?>
				<li class="post-related-item">
					<a href="<?php echo esc_url( get_permalink( $related_post ) ); ?>"><?php echo esc_html( get_the_title( $related_post ) ); ?></a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php
}

/**
 * Plain-text excerpt trimmed by characters (works for CJK without spaces).
 *
 * @param int $post_id Optional post ID.
 * @param int $limit   Max characters.
 * @return string
 */
function wentao_excerpt_text( $post_id = 0, $limit = 120 ) {
	$post = get_post( $post_id );

	if ( ! $post ) {
		return '';
	}

	if ( has_excerpt( $post ) ) {
		$text = get_the_excerpt( $post );
	} else {
		$text = wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
	}

	$text = wp_strip_all_tags( (string) $text );
	$text = trim( preg_replace( '/\s+/u', ' ', $text ) );

	if ( '' === $text ) {
		return '';
	}

	$limit = max( 10, (int) $limit );

	if ( function_exists( 'mb_strlen' ) && mb_strlen( $text, 'UTF-8' ) > $limit ) {
		$text = mb_substr( $text, 0, $limit, 'UTF-8' ) . '…';
	}

	return $text;
}

/**
 * Comment list callback.
 *
 * @param WP_Comment $comment Comment object.
 * @param array      $args    Comment args.
 * @param int        $depth   Depth.
 */
function wentao_comment( $comment, $args, $depth ) {
	?>
	<li <?php comment_class( empty( $args['has_children'] ) ? '' : 'parent', $comment ); ?> id="comment-<?php comment_ID(); ?>">
		<article id="div-comment-<?php comment_ID(); ?>" class="comment-body">
			<footer class="comment-meta">
				<div class="comment-author vcard">
					<?php
					if ( 0 !== (int) $args['avatar_size'] ) {
						echo get_avatar( $comment, (int) $args['avatar_size'], '', '', array( 'class' => 'comment-avatar' ) );
					}
					?>
					<div class="comment-author-info">
						<span class="fn"><?php comment_author_link( $comment ); ?></span>
						<a class="comment-date" href="<?php echo esc_url( get_comment_link( $comment, $args ) ); ?>">
							<time datetime="<?php comment_time( 'c' ); ?>">
								<?php
								/* translators: 1: comment date, 2: comment time. */
								echo esc_html( sprintf( __( '%1$s %2$s', 'wentao' ), get_comment_date( '', $comment ), get_comment_time( 'H:i' ) ) );
								?>
							</time>
						</a>
					</div>
				</div>
			</footer>

			<div class="comment-content">
				<?php comment_text( $comment ); ?>
			</div>

			<?php if ( '0' === (string) $comment->comment_approved ) : ?>
				<p class="comment-awaiting-moderation"><?php esc_html_e( '你的评论正在等待审核。', 'wentao' ); ?></p>
			<?php endif; ?>

			<div class="comment-actions">
				<?php
				comment_reply_link(
					array_merge(
						$args,
						array(
							'add_below' => 'div-comment',
							'depth'     => $depth,
							'max_depth' => $args['max_depth'],
							'before'    => '',
							'after'     => '',
						)
					)
				);
				edit_comment_link( __( '编辑', 'wentao' ), '<span class="comment-edit-link">', '</span>' );
				?>
			</div>
		</article>
	<?php
	// Closing </li> is emitted by Walker_Comment after the callback.
}
