<?php
/**
 * Theme setup, taxonomies and widget areas.
 *
 * @package WenTao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports.
 */
function wentao_setup() {
	load_theme_textdomain( 'wentao', WENTAO_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );

	register_nav_menus(
		array(
			'primary' => __( '主导航', 'wentao' ),
		)
	);

	set_post_thumbnail_size( 690, 360, true );
	add_image_size( 'wentao-card', 460, 240, true );

	if ( ! isset( $GLOBALS['content_width'] ) ) {
		$GLOBALS['content_width'] = 720;
	}
}
add_action( 'after_setup_theme', 'wentao_setup' );

/**
 * Register the "series" taxonomy, mirroring BYVoid's 系列 section.
 */
function wentao_register_taxonomies() {
	register_taxonomy(
		'series',
		array( 'post' ),
		array(
			'labels'            => array(
				'name'                       => __( '系列', 'wentao' ),
				'singular_name'              => __( '系列', 'wentao' ),
				'search_items'               => __( '搜索系列', 'wentao' ),
				'all_items'                  => __( '全部系列', 'wentao' ),
				'parent_item'                => __( '父系列', 'wentao' ),
				'parent_item_colon'          => __( '父系列：', 'wentao' ),
				'edit_item'                  => __( '编辑系列', 'wentao' ),
				'update_item'                => __( '更新系列', 'wentao' ),
				'add_new_item'               => __( '添加新系列', 'wentao' ),
				'new_item_name'              => __( '新系列名称', 'wentao' ),
				'menu_name'                  => __( '系列', 'wentao' ),
				'not_found'                  => __( '未找到系列。', 'wentao' ),
				'no_terms'                   => __( '没有系列', 'wentao' ),
				'items_list_navigation'      => __( '系列列表导航', 'wentao' ),
				'items_list'                 => __( '系列列表', 'wentao' ),
			),
			'public'            => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'show_in_nav_menus' => true,
			'query_var'         => true,
			'hierarchical'      => false,
			'rewrite'           => array(
				'slug'       => 'series',
				'with_front' => false,
			),
		)
	);
}
add_action( 'init', 'wentao_register_taxonomies' );

/**
 * Register post meta used by the single post layout.
 */
function wentao_register_post_meta() {
	register_post_meta(
		'post',
		'_wentao_subtitle',
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => function () {
				return current_user_can( 'edit_posts' );
			},
		)
	);

	register_post_meta(
		'post',
		'_wentao_original_url',
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'esc_url_raw',
			'auth_callback'     => function () {
				return current_user_can( 'edit_posts' );
			},
		)
	);

	register_post_meta(
		'post',
		'_wentao_hero',
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'wentao_sanitize_hero_meta',
			'auth_callback'     => function () {
				return current_user_can( 'edit_posts' );
			},
		)
	);
}
add_action( 'init', 'wentao_register_post_meta' );

/**
 * Sanitize the per-post hero override.
 *
 * @param string $value Raw value.
 * @return string
 */
function wentao_sanitize_hero_meta( $value ) {
	$value = sanitize_key( $value );
	return in_array( $value, array( 'cover', 'text' ), true ) ? $value : '';
}

/**
 * Register widget areas.
 */
function wentao_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( '右侧附加栏', 'wentao' ),
			'id'            => 'wentao-extra',
			'description'   => __( '显示在桌面端右侧目录与搜索框下方。', 'wentao' ),
			'before_widget' => '<section id="%1$s" class="extra-widget widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="extra-widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'wentao_widgets_init' );

/**
 * Excerpt length used for list summaries.
 *
 * @param int $length Word count.
 * @return int
 */
function wentao_excerpt_length( $length ) {
	if ( is_admin() ) {
		return $length;
	}

	return 42;
}
add_filter( 'excerpt_length', 'wentao_excerpt_length', 999 );

/**
 * Excerpt more string.
 *
 * @return string
 */
function wentao_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'wentao_excerpt_more' );

/**
 * Remove the "Category:" style archive title prefix.
 *
 * @return string
 */
function wentao_archive_title_prefix() {
	return '';
}
add_filter( 'get_the_archive_title_prefix', 'wentao_archive_title_prefix' );

/**
 * Add useful body classes.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function wentao_body_classes( $classes ) {
	$view = function_exists( 'wentao_get_view' ) ? wentao_get_view() : '';

	if ( $view ) {
		$classes[] = 'wentao-view';
		$classes[] = 'wentao-view-' . sanitize_html_class( $view );
	}

	if ( ! is_active_sidebar( 'wentao-extra' ) ) {
		$classes[] = 'no-extra-widgets';
	}

	if ( is_singular() && ! comments_open() && ! have_comments() ) {
		$classes[] = 'no-comments';
	}

	return $classes;
}
add_filter( 'body_class', 'wentao_body_classes' );
