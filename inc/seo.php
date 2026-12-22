<?php
/**
 * Lightweight SEO: meta description, Open Graph, Twitter cards, canonical,
 * hreflang alternates, robots and JSON-LD structured data.
 *
 * @package WenTao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether a dedicated SEO plugin is handling meta output.
 *
 * @return bool
 */
function wentao_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' )
		|| defined( 'RANK_MATH_VERSION' )
		|| defined( 'AIOSEO_VERSION' )
		|| defined( 'SEOPRESS_VERSION' );
}

/**
 * Build a concise description for the current request.
 *
 * @return string
 */
function wentao_meta_description() {
	if ( is_singular() ) {
		$post = get_queried_object();

		if ( $post instanceof WP_Post ) {
			$description = wentao_excerpt_text( $post->ID, 140 );
			if ( '' !== $description ) {
				return $description;
			}
		}
	}

	if ( is_category() || is_tag() || is_tax() ) {
		$description = term_description();
		if ( $description ) {
			return wp_trim_words( wp_strip_all_tags( $description ), 40, '…' );
		}
	}

	if ( is_search() ) {
		return sprintf(
			/* translators: %s: search query. */
			__( '搜索“%s”的结果', 'wentao' ),
			get_search_query()
		);
	}

	$view = function_exists( 'wentao_get_view' ) ? wentao_get_view() : '';
	if ( $view ) {
		$labels = function_exists( 'wentao_view_labels' ) ? wentao_view_labels() : array();
		if ( isset( $labels[ $view ] ) ) {
			return sprintf(
				/* translators: 1: view label, 2: site description. */
				__( '%1$s — %2$s', 'wentao' ),
				$labels[ $view ],
				get_bloginfo( 'description' )
			);
		}
	}

	return get_bloginfo( 'description' );
}

/**
 * Current request URL (without the built-in lang parameter).
 *
 * @return string
 */
function wentao_current_url() {
	if ( is_singular() ) {
		return get_permalink();
	}

	if ( is_search() ) {
		return get_search_link();
	}

	$paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
	if ( $paged > 1 && ! is_singular() ) {
		return get_pagenum_link( $paged );
	}

	if ( is_front_page() ) {
		return home_url( '/' );
	}

	if ( is_home() ) {
		$page_for_posts = (int) get_option( 'page_for_posts' );
		return $page_for_posts ? get_permalink( $page_for_posts ) : home_url( '/' );
	}

	if ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$link = get_term_link( $term );
			if ( ! is_wp_error( $link ) ) {
				return $link;
			}
		}
	}

	if ( is_author() ) {
		$author = get_queried_object();
		if ( $author instanceof WP_User ) {
			return get_author_posts_url( $author->ID );
		}
	}

	if ( is_post_type_archive() ) {
		$post_type = get_query_var( 'post_type' );
		$link      = get_post_type_archive_link( is_array( $post_type ) ? reset( $post_type ) : $post_type );
		if ( $link ) {
			return $link;
		}
	}

	$view = function_exists( 'wentao_get_view' ) ? wentao_get_view() : '';
	if ( $view ) {
		return wentao_view_url( $view );
	}

	global $wp;
	$path = isset( $wp->request ) ? $wp->request : '';

	if ( '' === $path ) {
		return home_url( '/' );
	}

	return home_url( user_trailingslashit( $path ) );
}

/**
 * Output Open Graph and Twitter meta tags.
 */
function wentao_output_meta_tags() {
	if ( wentao_seo_plugin_active() ) {
		return;
	}

	$description = wentao_meta_description();
	$title       = wp_get_document_title();
	$image       = '';
	$locale      = 'zh_CN';
	$post_id     = is_singular() ? (int) get_queried_object_id() : 0;

	if ( function_exists( 'wentao_builtin_locale_active' ) && wentao_builtin_locale_active() ) {
		$locales = wentao_supported_locales();
		$code    = wentao_get_locale();
		if ( isset( $locales[ $code ]['og'] ) ) {
			$locale = $locales[ $code ]['og'];
		}
	}

	if ( $post_id && has_post_thumbnail( $post_id ) ) {
		$image = get_the_post_thumbnail_url( $post_id, 'large' );
	}

	if ( ! $image ) {
		$image = get_site_icon_url( 512 );
	}

	echo "\n";
	if ( $description ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
	}
	printf( '<meta property="og:type" content="%s">' . "\n", esc_attr( is_singular( 'post' ) ? 'article' : 'website' ) );
	printf( '<meta property="og:locale" content="%s">' . "\n", esc_attr( $locale ) );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	printf( '<meta property="og:url" content="%s">' . "\n", esc_url( wentao_locale_url( wentao_get_locale(), wentao_current_url() ) ) );
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	if ( $description ) {
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $description ) );
	}
	if ( $image ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
	}

	if ( is_singular( 'post' ) && $post_id ) {
		printf( '<meta property="article:published_time" content="%s">' . "\n", esc_attr( get_the_date( 'c', $post_id ) ) );
		printf( '<meta property="article:modified_time" content="%s">' . "\n", esc_attr( get_the_modified_date( 'c', $post_id ) ) );

		$categories = get_the_category( $post_id );
		if ( ! empty( $categories ) ) {
			printf( '<meta property="article:section" content="%s">' . "\n", esc_attr( $categories[0]->name ) );
		}

		$tags = get_the_tags( $post_id );
		if ( is_array( $tags ) ) {
			foreach ( $tags as $tag ) {
				printf( '<meta property="article:tag" content="%s">' . "\n", esc_attr( $tag->name ) );
			}
		}
	}

	printf( '<meta name="twitter:card" content="%s">' . "\n", esc_attr( $image ? 'summary_large_image' : 'summary' ) );
	printf( '<meta name="twitter:title" content="%s">' . "\n", esc_attr( $title ) );
	if ( $description ) {
		printf( '<meta name="twitter:description" content="%s">' . "\n", esc_attr( $description ) );
	}
	if ( $image ) {
		printf( '<meta name="twitter:image" content="%s">' . "\n", esc_url( $image ) );
	}
}
add_action( 'wp_head', 'wentao_output_meta_tags', 5 );

/**
 * Output hreflang alternates for the built-in locales.
 */
function wentao_output_hreflang() {
	if ( wentao_seo_plugin_active() || ! function_exists( 'wentao_builtin_locale_active' ) || ! wentao_builtin_locale_active() ) {
		return;
	}

	if ( is_404() || is_search() ) {
		return;
	}

	$base = wentao_current_url();

	foreach ( wentao_supported_locales() as $code => $info ) {
		printf(
			'<link rel="alternate" hreflang="%s" href="%s">' . "\n",
			esc_attr( $info['hreflang'] ),
			esc_url( wentao_locale_url( $code, $base ) )
		);
	}

	printf(
		'<link rel="alternate" hreflang="x-default" href="%s">' . "\n",
		esc_url( wentao_locale_url( 'zhs', $base ) )
	);
}
add_action( 'wp_head', 'wentao_output_hreflang', 6 );

/**
 * Add the locale query arg to singular canonical URLs.
 *
 * @param string $url Canonical URL.
 * @return string
 */
function wentao_filter_canonical_url( $url ) {
	if ( wentao_seo_plugin_active() || ! function_exists( 'wentao_builtin_locale_active' ) || ! wentao_builtin_locale_active() ) {
		return $url;
	}

	return wentao_locale_url( wentao_get_locale(), $url );
}
add_filter( 'get_canonical_url', 'wentao_filter_canonical_url', 20 );

/**
 * Output canonical URL for non-singular views (core handles singular).
 */
function wentao_output_canonical() {
	if ( wentao_seo_plugin_active() || is_singular() || is_404() || is_search() ) {
		return;
	}

	$url = wentao_current_url();
	if ( function_exists( 'wentao_builtin_locale_active' ) && wentao_builtin_locale_active() ) {
		$url = wentao_locale_url( wentao_get_locale(), $url );
	}

	printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $url ) );
}
add_action( 'wp_head', 'wentao_output_canonical', 4 );

/**
 * Tune robots directives for search and 404 pages.
 *
 * @param array<string,bool|string> $robots Robots directives.
 * @return array<string,bool|string>
 */
function wentao_robots( $robots ) {
	if ( is_search() || is_404() ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	} else {
		$robots['max-image-preview'] = 'large';
	}

	return $robots;
}
add_filter( 'wp_robots', 'wentao_robots' );

/**
 * Output JSON-LD structured data.
 */
function wentao_output_json_ld() {
	if ( wentao_seo_plugin_active() ) {
		return;
	}

	$data = array();

	if ( is_singular( 'post' ) ) {
		$post = get_queried_object();

		if ( $post instanceof WP_Post ) {
			$data = array(
				'@context'         => 'https://schema.org',
				'@type'            => 'BlogPosting',
				'mainEntityOfPage' => array(
					'@type' => 'WebPage',
					'@id'   => get_permalink( $post ),
				),
				'headline'         => wp_strip_all_tags( get_the_title( $post ) ),
				'datePublished'    => get_the_date( 'c', $post ),
				'dateModified'     => get_the_modified_date( 'c', $post ),
				'author'           => array(
					'@type' => 'Person',
					'name'  => get_the_author_meta( 'display_name', (int) $post->post_author ),
				),
				'publisher'        => array(
					'@type' => 'Organization',
					'name'  => get_bloginfo( 'name' ),
				),
				'description'      => wentao_meta_description(),
			);

			if ( has_post_thumbnail( $post ) ) {
				$data['image'] = get_the_post_thumbnail_url( $post, 'large' );
			}

			$logo = get_site_icon_url( 512 );
			if ( $logo ) {
				$data['publisher']['logo'] = array(
					'@type' => 'ImageObject',
					'url'   => $logo,
				);
			}
		}
	} elseif ( is_front_page() || is_home() ) {
		$data = array(
			'@context'        => 'https://schema.org',
			'@type'           => 'WebSite',
			'name'            => get_bloginfo( 'name' ),
			'description'     => get_bloginfo( 'description' ),
			'url'             => home_url( '/' ),
			'potentialAction' => array(
				'@type'       => 'SearchAction',
				'target'      => array(
					'@type'       => 'EntryPoint',
					'urlTemplate' => home_url( '/?s={search_term_string}' ),
				),
				'query-input' => 'required name=search_term_string',
			),
		);
	}

	if ( empty( $data ) ) {
		return;
	}

	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'wp_head', 'wentao_output_json_ld', 7 );
