<?php
/**
 * Built-in tri-locale support: 简体 (zhs) / 正體 (zht) / English (en).
 *
 * Uses OpenCC STCharacters + STPhrases dictionaries (Apache-2.0) for
 * character/phrase level Simplified → Traditional conversion, mirroring the
 * behaviour of the wendao Hugo site. When Polylang or WPML is active the
 * plugin takes over and the built-in conversion is disabled.
 *
 * @package WenTao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Supported built-in locales.
 *
 * @return array<string,array{label:string,lang:string,hreflang:string,og:string}>
 */
function wentao_supported_locales() {
	return array(
		'zhs' => array(
			'label'    => '简体版',
			'lang'     => 'zh-Hans',
			'hreflang' => 'zh-Hans',
			'og'       => 'zh_CN',
		),
		'zht' => array(
			'label'    => '正體版',
			'lang'     => 'zh-Hant',
			'hreflang' => 'zh-Hant',
			'og'       => 'zh_TW',
		),
		'en'  => array(
			'label'    => 'English',
			'lang'     => 'en',
			'hreflang' => 'en',
			'og'       => 'en_US',
		),
	);
}

/**
 * Whether the built-in language switcher is in charge (no multilingual plugin).
 *
 * @return bool
 */
function wentao_builtin_locale_active() {
	if ( function_exists( 'pll_current_language' ) || function_exists( 'pll_the_languages' ) ) {
		return false;
	}

	if ( defined( 'ICL_SITEPRESS_VERSION' ) || function_exists( 'icl_get_languages' ) ) {
		return false;
	}

	return true;
}

/**
 * Persist the selected language in a cookie.
 */
function wentao_set_locale_cookie() {
	if ( ! wentao_builtin_locale_active() || ! isset( $_GET['lang'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}

	$locales = wentao_supported_locales();
	$lang    = sanitize_key( wp_unslash( $_GET['lang'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	if ( ! isset( $locales[ $lang ] ) ) {
		return;
	}

	$_COOKIE['wentao_lang'] = $lang;

	if ( ! headers_sent() ) {
		$path   = defined( 'COOKIEPATH' ) && COOKIEPATH ? COOKIEPATH : '/';
		$domain = defined( 'COOKIE_DOMAIN' ) && COOKIE_DOMAIN ? COOKIE_DOMAIN : '';

		setcookie(
			'wentao_lang',
			$lang,
			array(
				'expires'  => time() + YEAR_IN_SECONDS,
				'path'     => $path,
				'domain'   => $domain,
				'secure'   => is_ssl(),
				'httponly' => false,
				'samesite' => 'Lax',
			)
		);
	}
}
add_action( 'init', 'wentao_set_locale_cookie', 1 );

/**
 * Current built-in locale code.
 *
 * @return string One of zhs, zht, en.
 */
function wentao_get_locale() {
	static $locale = null;

	if ( null !== $locale ) {
		return $locale;
	}

	if ( ! wentao_builtin_locale_active() ) {
		$locale = 'zhs';
		return $locale;
	}

	$locales   = wentao_supported_locales();
	$candidate = '';

	if ( isset( $_GET['lang'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$candidate = sanitize_key( wp_unslash( $_GET['lang'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	} elseif ( isset( $_COOKIE['wentao_lang'] ) ) {
		$candidate = sanitize_key( wp_unslash( $_COOKIE['wentao_lang'] ) );
	}

	$locale = isset( $locales[ $candidate ] ) ? $candidate : 'zhs';

	return $locale;
}

/**
 * Current locale language tag (zh-Hans / zh-Hant / en).
 *
 * @return string
 */
function wentao_locale_lang() {
	$locales = wentao_supported_locales();
	$code    = wentao_get_locale();

	return isset( $locales[ $code ]['lang'] ) ? $locales[ $code ]['lang'] : 'zh-Hans';
}

/**
 * Localize a URL for a built-in locale.
 *
 * @param string $locale Locale code.
 * @param string $url    Optional base URL. Defaults to current request URL.
 * @return string
 */
function wentao_locale_url( $locale, $url = '' ) {
	if ( '' === $url ) {
		$url = function_exists( 'wentao_current_url' ) ? wentao_current_url() : home_url( '/' );
	}

	$url = remove_query_arg( 'lang', $url );

	if ( 'zhs' === $locale ) {
		return $url;
	}

	return add_query_arg( 'lang', $locale, $url );
}

/**
 * Load and merge Simplified → Traditional conversion maps.
 *
 * @return array<string,string>
 */
function wentao_s2t_maps() {
	static $maps = null;

	if ( null !== $maps ) {
		return $maps;
	}

	$chars = array();
	$pairs = include WENTAO_DIR . '/inc/s2t-map.php';

	if ( is_string( $pairs ) && '' !== $pairs ) {
		$list  = preg_split( '//u', $pairs, -1, PREG_SPLIT_NO_EMPTY );
		$count = is_array( $list ) ? count( $list ) : 0;

		for ( $i = 0; $i + 1 < $count; $i += 2 ) {
			$chars[ $list[ $i ] ] = $list[ $i + 1 ];
		}
	}

	$phrases = array();
	$raw     = include WENTAO_DIR . '/inc/s2t-phrases.php';

	if ( is_string( $raw ) && '' !== $raw ) {
		foreach ( explode( "\n", $raw ) as $line ) {
			if ( '' === $line || false === strpos( $line, "\t" ) ) {
				continue;
			}

			$pair = explode( "\t", $line, 2 );
			if ( 2 === count( $pair ) && '' !== $pair[0] && '' !== $pair[1] ) {
				$phrases[ $pair[0] ] = $pair[1];
			}
		}
	}

	// Phrases take precedence; strtr() tries the longest keys first.
	$maps = $phrases + $chars;

	return $maps;
}

/**
 * Simplified → Traditional conversion for plain text.
 *
 * @param string $text Text.
 * @return string
 */
function wentao_s2t( $text ) {
	if ( ! is_string( $text ) || '' === $text ) {
		return $text;
	}

	return strtr( $text, wentao_s2t_maps() );
}

/**
 * Simplified → Traditional conversion for HTML, leaving code/script blocks untouched.
 *
 * @param string $html HTML.
 * @return string
 */
function wentao_s2t_html( $html ) {
	if ( ! is_string( $html ) || '' === $html ) {
		return $html;
	}

	$parts = preg_split( '/(<[^>]*>)/u', $html, -1, PREG_SPLIT_DELIM_CAPTURE );

	if ( ! is_array( $parts ) ) {
		return wentao_s2t( $html );
	}

	$skip_tags = array( 'pre', 'code', 'script', 'style', 'textarea', 'kbd', 'samp' );
	$depth     = 0;

	foreach ( $parts as $index => $part ) {
		if ( '' === $part ) {
			continue;
		}

		if ( '<' === $part[0] ) {
			if ( preg_match( '/^<\s*(\/?)\s*([a-zA-Z0-9]+)/', $part, $match ) ) {
				$tag = strtolower( $match[2] );

				if ( in_array( $tag, $skip_tags, true ) ) {
					if ( '/' === $match[1] ) {
						if ( $depth > 0 ) {
							$depth--;
						}
					} elseif ( ! preg_match( '/\/\s*>$/', $part ) ) {
						$depth++;
					}
				}
			}
			continue;
		}

		if ( 0 === $depth ) {
			$parts[ $index ] = wentao_s2t( $part );
		}
	}

	return implode( '', $parts );
}

/**
 * Locale string overrides (UI translations for en / zht).
 *
 * @param string $locale Locale code.
 * @return array<string,string>
 */
function wentao_locale_strings( $locale ) {
	static $cache = array();

	if ( isset( $cache[ $locale ] ) ) {
		return $cache[ $locale ];
	}

	$cache[ $locale ] = array();

	if ( 'en' === $locale && file_exists( WENTAO_DIR . '/inc/locale-en.php' ) ) {
		$loaded = include WENTAO_DIR . '/inc/locale-en.php';
		$cache[ $locale ] = is_array( $loaded ) ? $loaded : array();
	} elseif ( 'zht' === $locale && file_exists( WENTAO_DIR . '/inc/locale-zht.php' ) ) {
		$loaded = include WENTAO_DIR . '/inc/locale-zht.php';
		$cache[ $locale ] = is_array( $loaded ) ? $loaded : array();
	}

	return $cache[ $locale ];
}

/**
 * Whether content should be converted to Traditional Chinese for this request.
 *
 * @return bool
 */
function wentao_should_convert_content() {
	if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return false;
	}

	if ( function_exists( 'wp_is_json_request' ) && wp_is_json_request() ) {
		return false;
	}

	return wentao_builtin_locale_active() && 'zht' === wentao_get_locale();
}

/**
 * Translate theme UI strings for the built-in locales.
 *
 * @param string $translation Translated text.
 * @param string $text        Original text.
 * @param string $domain      Text domain.
 * @return string
 */
function wentao_filter_gettext( $translation, $text, $domain ) {
	if ( 'wentao' !== $domain || is_admin() ) {
		return $translation;
	}

	$locale = wentao_get_locale();

	if ( 'zhs' === $locale ) {
		return $translation;
	}

	$map = wentao_locale_strings( $locale );

	if ( isset( $map[ $text ] ) ) {
		return $map[ $text ];
	}

	if ( 'zht' === $locale ) {
		return wentao_s2t( $translation );
	}

	return $translation;
}
add_filter( 'gettext', 'wentao_filter_gettext', 20, 3 );

/**
 * Translate plural theme strings for the built-in locales.
 *
 * @param string $translation Translated text.
 * @param string $single      Singular source.
 * @param string $plural      Plural source.
 * @param int    $number      Number.
 * @param string $domain      Text domain.
 * @return string
 */
function wentao_filter_ngettext( $translation, $single, $plural, $number, $domain ) {
	if ( 'wentao' !== $domain || is_admin() ) {
		return $translation;
	}

	$locale = wentao_get_locale();

	if ( 'zhs' === $locale ) {
		return $translation;
	}

	$map = wentao_locale_strings( $locale );

	if ( 'en' === $locale ) {
		$special = array(
			'%s 条评论'        => array( '%s comment', '%s comments' ),
			'共 %s 篇文章'      => array( '%s post', '%s posts' ),
			'找到 %s 篇文章'    => array( '%s post', '%s posts' ),
		);

		if ( isset( $special[ $single ] ) ) {
			return 1 === (int) $number ? $special[ $single ][0] : $special[ $single ][1];
		}

		$key = 1 === (int) $number ? $single : $plural;

		if ( isset( $map[ $key ] ) ) {
			return $map[ $key ];
		}

		if ( isset( $map[ $single ] ) ) {
			return $map[ $single ];
		}

		return $translation;
	}

	// zht.
	if ( isset( $map[ $single ] ) ) {
		return $map[ $single ];
	}

	return wentao_s2t( $translation );
}
add_filter( 'ngettext', 'wentao_filter_ngettext', 20, 5 );

/**
 * Convert plain text filters to Traditional Chinese.
 *
 * @param string $text Text.
 * @return string
 */
function wentao_filter_s2t_text( $text ) {
	return wentao_should_convert_content() ? wentao_s2t( $text ) : $text;
}

/**
 * Convert HTML filters to Traditional Chinese.
 *
 * @param string $html HTML.
 * @return string
 */
function wentao_filter_s2t_html( $html ) {
	return wentao_should_convert_content() ? wentao_s2t_html( $html ) : $html;
}

/**
 * Convert document title parts.
 *
 * @param array<string,string> $parts Title parts.
 * @return array<string,string>
 */
function wentao_filter_s2t_title_parts( $parts ) {
	if ( ! wentao_should_convert_content() ) {
		return $parts;
	}

	foreach ( $parts as $key => $value ) {
		if ( is_string( $value ) ) {
			$parts[ $key ] = wentao_s2t( $value );
		}
	}

	return $parts;
}

/**
 * Convert term names and descriptions.
 *
 * @param WP_Term|mixed $term     Term object.
 * @param string        $taxonomy Taxonomy.
 * @return mixed
 */
function wentao_filter_s2t_term( $term, $taxonomy ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed
	if ( ! wentao_should_convert_content() || ! $term instanceof WP_Term ) {
		return $term;
	}

	$term->name        = wentao_s2t( $term->name );
	$term->description = wentao_s2t_html( $term->description );

	return $term;
}

/**
 * Register content conversion filters.
 */
function wentao_register_locale_filters() {
	add_filter( 'the_title', 'wentao_filter_s2t_text', 20 );
	add_filter( 'the_content', 'wentao_filter_s2t_html', 25 );
	add_filter( 'get_the_excerpt', 'wentao_filter_s2t_html', 20 );
	add_filter( 'the_excerpt', 'wentao_filter_s2t_html', 20 );
	add_filter( 'get_term', 'wentao_filter_s2t_term', 20, 2 );
	add_filter( 'get_the_archive_title', 'wentao_filter_s2t_text', 20 );
	add_filter( 'document_title_parts', 'wentao_filter_s2t_title_parts', 20 );
	add_filter( 'comment_text', 'wentao_filter_s2t_html', 20 );
	add_filter( 'get_comment_author', 'wentao_filter_s2t_text', 20 );
}
add_action( 'init', 'wentao_register_locale_filters', 2 );

/**
 * Output the locale language attribute on <html>.
 *
 * @param string $output Default attributes.
 * @return string
 */
function wentao_language_attributes( $output ) {
	if ( ! wentao_builtin_locale_active() ) {
		return $output;
	}

	return 'lang="' . esc_attr( wentao_locale_lang() ) . '" dir="ltr"';
}
add_filter( 'language_attributes', 'wentao_language_attributes', 20 );

/**
 * Add locale body class.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function wentao_locale_body_class( $classes ) {
	if ( wentao_builtin_locale_active() ) {
		$classes[] = 'wentao-locale-' . sanitize_html_class( wentao_get_locale() );
	}

	return $classes;
}
add_filter( 'body_class', 'wentao_locale_body_class' );
