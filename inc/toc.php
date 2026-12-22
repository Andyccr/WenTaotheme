<?php
/**
 * Table of contents builder for single posts and pages.
 *
 * Uses a lightweight regex pass that only touches h2/h3 tags so the rest of
 * the rendered block markup stays byte-for-byte intact (unlike DOMDocument,
 * which can rewrite HTML5 tags, scripts and inline SVG).
 *
 * @package WenTao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Extracts h2/h3 headings, injects anchor ids and returns TOC items.
 */
class Wentao_TOC {

	/**
	 * Parse HTML content.
	 *
	 * @param string $html Rendered post content.
	 * @return array{content:string,items:array<int,array{id:string,title:string,level:int}>}
	 */
	public static function parse( $html ) {
		$html = (string) $html;

		if ( '' === trim( $html ) ) {
			return array(
				'content' => $html,
				'items'   => array(),
			);
		}

		$items    = array();
		$used_ids = array();
		$index    = 0;

		$content = preg_replace_callback(
			'/<h([23])([^>]*)>(.*?)<\/h\1>/is',
			function ( $matches ) use ( &$items, &$used_ids, &$index ) {
				$level = (int) $matches[1];
				$attrs = $matches[2];
				$inner = $matches[3];

				$title = trim(
					preg_replace(
						'/\s+/u',
						' ',
						html_entity_decode( wp_strip_all_tags( $inner ), ENT_QUOTES, 'UTF-8' )
					)
				);

				if ( '' === $title ) {
					return $matches[0];
				}

				$index++;
				$existing = '';

				if ( preg_match( '/\sid\s*=\s*(["\'])(.*?)\1/i', $attrs, $attr_match ) ) {
					$existing = trim( $attr_match[2] );
				}

				$slug = sanitize_title( $title );

				if ( '' === $slug || false !== strpos( $slug, '%' ) ) {
					$slug = 'section-' . $index;
				}

				$base = '' !== $existing ? $existing : $slug;
				$id   = $base;
				$n    = 2;

				while ( isset( $used_ids[ $id ] ) ) {
					$id = $base . '-' . $n;
					$n++;
				}

				$used_ids[ $id ] = true;

				if ( $id !== $existing ) {
					if ( '' !== $existing ) {
						$attrs = preg_replace( '/\sid\s*=\s*(["\'])(.*?)\1/i', '', $attrs );
					}
					$attrs .= ' id="' . esc_attr( $id ) . '"';
				}

				$items[] = array(
					'id'    => $id,
					'title' => $title,
					'level' => $level,
				);

				return '<h' . $level . $attrs . '>' . $inner . '</h' . $level . '>';
			},
			$html
		);

		return array(
			'content' => null === $content ? $html : $content,
			'items'   => $items,
		);
	}
}

/**
 * Return parsed content and TOC for the current singular object, cached per request.
 *
 * @return array{content:string,items:array}
 */
function wentao_get_single_content() {
	static $cache = array();

	if ( ! is_singular() ) {
		return array(
			'content' => '',
			'items'   => array(),
		);
	}

	$post_id = get_queried_object_id();
	if ( isset( $cache[ $post_id ] ) ) {
		return $cache[ $post_id ];
	}

	$post = get_post( $post_id );
	if ( ! $post ) {
		return array(
			'content' => '',
			'items'   => array(),
		);
	}

	if ( post_password_required( $post ) ) {
		$cache[ $post_id ] = array(
			'content' => get_the_password_form( $post ),
			'items'   => array(),
		);
		return $cache[ $post_id ];
	}

	$previous_post = isset( $GLOBALS['post'] ) ? $GLOBALS['post'] : null;
	$GLOBALS['post'] = $post;

	$rendered = apply_filters( 'the_content', get_the_content( null, false, $post ) );

	$GLOBALS['post'] = $previous_post;
	$rendered        = str_replace( ']]>', ']]&gt;', $rendered );

	if ( ! wentao_toc_enabled() ) {
		$cache[ $post_id ] = array(
			'content' => $rendered,
			'items'   => array(),
		);
		return $cache[ $post_id ];
	}

	$cache[ $post_id ] = Wentao_TOC::parse( $rendered );

	return $cache[ $post_id ];
}

/**
 * Return TOC items when the TOC should be displayed for the current view.
 *
 * @return array<int,array{id:string,title:string,level:int}>
 */
function wentao_toc_items() {
	if ( ! is_singular() || ! wentao_toc_enabled() ) {
		return array();
	}

	$single = wentao_get_single_content();
	$items  = isset( $single['items'] ) ? $single['items'] : array();

	if ( count( $items ) < wentao_toc_min_items() ) {
		return array();
	}

	return $items;
}

/**
 * Whether the current singular view has a visible TOC.
 *
 * @return bool
 */
function wentao_has_toc() {
	return ! empty( wentao_toc_items() );
}

/**
 * Render the TOC navigation markup.
 *
 * @param array  $items   TOC items.
 * @param string $context Either "rail" or "drawer".
 */
function wentao_render_toc( $items, $context = 'rail' ) {
	if ( empty( $items ) ) {
		return;
	}
	?>
	<nav class="toc toc-<?php echo esc_attr( $context ); ?>" aria-label="<?php esc_attr_e( '文章目录', 'wentao' ); ?>">
		<div class="toc-content">
			<div class="toc-title"><?php esc_html_e( '目录', 'wentao' ); ?></div>
			<ol class="toc-list">
				<?php foreach ( $items as $item ) : ?>
					<li class="toc-item toc-level-<?php echo (int) $item['level']; ?>">
						<a class="toc-link" href="#<?php echo esc_attr( $item['id'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</nav>
	<?php
}
