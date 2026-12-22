<?php
/**
 * Pretty index routes for archives, categories, tags and series.
 *
 * @package WenTao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register rewrite rules for the index views.
 */
function wentao_register_rewrites() {
	$views = array( 'archives', 'categories', 'tags', 'series' );

	foreach ( $views as $view ) {
		add_rewrite_rule( '^' . $view . '/?$', 'index.php?wentao_view=' . $view, 'top' );
	}
}
add_action( 'init', 'wentao_register_rewrites' );

/**
 * Register the wentao_view query var.
 *
 * @param string[] $vars Public query vars.
 * @return string[]
 */
function wentao_query_vars( $vars ) {
	$vars[] = 'wentao_view';
	return $vars;
}
add_filter( 'query_vars', 'wentao_query_vars' );

/**
 * Flush rewrite rules when the theme is activated.
 */
function wentao_flush_rewrites_on_switch() {
	wentao_register_rewrites();
	flush_rewrite_rules();
	update_option( 'wentao_rewrite_version', WENTAO_VERSION );
}
add_action( 'after_switch_theme', 'wentao_flush_rewrites_on_switch' );

/**
 * Flush rewrite rules once after a theme update that changes routes.
 */
function wentao_maybe_flush_rewrites() {
	if ( get_option( 'wentao_rewrite_version' ) === WENTAO_VERSION ) {
		return;
	}

	flush_rewrite_rules( false );
	update_option( 'wentao_rewrite_version', WENTAO_VERSION );
}
add_action( 'init', 'wentao_maybe_flush_rewrites', 99 );

/**
 * Pair each view with its template file.
 *
 * @return array<string,string>
 */
function wentao_view_templates() {
	return array(
		'archives'   => 'template-archives.php',
		'categories' => 'template-categories.php',
		'tags'       => 'template-tags.php',
		'series'     => 'template-series.php',
	);
}

/**
 * Human labels for index views.
 *
 * @return array<string,string>
 */
function wentao_view_labels() {
	return array(
		'archives'   => __( '归档', 'wentao' ),
		'categories' => __( '分类', 'wentao' ),
		'tags'       => __( '标签', 'wentao' ),
		'series'     => __( '系列', 'wentao' ),
	);
}

/**
 * Prevent 404 status on custom index views.
 */
function wentao_prepare_view_query() {
	$view = wentao_get_view();

	if ( ! $view || ! array_key_exists( $view, wentao_view_templates() ) ) {
		return;
	}

	global $wp_query;
	$wp_query->is_404      = false;
	$wp_query->is_home     = false;
	$wp_query->is_archive  = false;
	$wp_query->is_singular = false;
	status_header( 200 );
}
add_action( 'template_redirect', 'wentao_prepare_view_query', 5 );

/**
 * Route index views to their templates.
 *
 * @param string $template Resolved template path.
 * @return string
 */
function wentao_view_template_include( $template ) {
	$view = wentao_get_view();
	$map  = wentao_view_templates();

	if ( ! $view || ! isset( $map[ $view ] ) ) {
		return $template;
	}

	$located = locate_template( $map[ $view ] );

	return $located ? $located : $template;
}
add_filter( 'template_include', 'wentao_view_template_include', 20 );

/**
 * Document titles for index views.
 *
 * @param array<string,string> $parts Title parts.
 * @return array<string,string>
 */
function wentao_view_document_title( $parts ) {
	$view = wentao_get_view();

	if ( $view ) {
		$labels = wentao_view_labels();

		if ( isset( $labels[ $view ] ) ) {
			$parts['title'] = $labels[ $view ];
		}
	}

	return $parts;
}
add_filter( 'document_title_parts', 'wentao_view_document_title' );

/**
 * Add a body class for index views.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function wentao_view_body_class( $classes ) {
	$view = wentao_get_view();

	if ( $view && array_key_exists( $view, wentao_view_templates() ) ) {
		$classes[] = 'wentao-index-view';
	}

	return $classes;
}
add_filter( 'body_class', 'wentao_view_body_class' );
