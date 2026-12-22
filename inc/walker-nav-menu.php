<?php
/**
 * Custom nav menu walker that mirrors the sidebar link markup.
 *
 * @package WenTao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Wentao_Nav_Walker' ) ) {

	/**
	 * Walker for primary menus used in the sidebar and mobile drawer.
	 */
	class Wentao_Nav_Walker extends Walker_Nav_Menu {

		/**
		 * Item CSS class.
		 *
		 * @var string
		 */
		protected $item_class = 'nav-link-item';

		/**
		 * Constructor.
		 *
		 * @param string $item_class CSS class applied to each item.
		 */
		public function __construct( $item_class = 'nav-link-item' ) {
			$this->item_class = $item_class;
		}

		/**
		 * Start a submenu level.
		 *
		 * @param string   $output Menu HTML.
		 * @param int      $depth  Depth.
		 * @param stdClass $args   Menu args.
		 */
		public function start_lvl( &$output, $depth = 0, $args = null ) {
			$indent  = str_repeat( "\t", $depth );
			$output .= "\n{$indent}<div class=\"nav-submenu\"><ul class=\"nav-submenu-list\">\n";
		}

		/**
		 * End a submenu level.
		 *
		 * @param string   $output Menu HTML.
		 * @param int      $depth  Depth.
		 * @param stdClass $args   Menu args.
		 */
		public function end_lvl( &$output, $depth = 0, $args = null ) {
			$output .= "</ul></div>\n";
		}

		/**
		 * Start element.
		 *
		 * @param string   $output Menu HTML.
		 * @param WP_Post  $item   Menu item.
		 * @param int      $depth  Depth.
		 * @param stdClass $args   Menu args.
		 * @param int      $id     Current item id.
		 */
		public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
			$classes   = is_array( $item->classes ) ? $item->classes : array();
			$is_active = in_array( 'current-menu-item', $classes, true )
				|| in_array( 'current-menu-ancestor', $classes, true )
				|| in_array( 'current-menu-parent', $classes, true )
				|| in_array( 'current_page_parent', $classes, true )
				|| in_array( 'current_page_item', $classes, true );

			$attrs = '';
			if ( ! empty( $item->target ) ) {
				$attrs .= ' target="' . esc_attr( $item->target ) . '"';
			}
			if ( 'menu-item-object-custom' === $item->type && ! empty( $item->xfn ) ) {
				$attrs .= ' rel="' . esc_attr( $item->xfn ) . '"';
			}
			if ( ! empty( $item->url ) ) {
				$attrs .= ' href="' . esc_url( $item->url ) . '"';
			}

			$title = apply_filters( 'the_title', $item->title, $item->ID );
			$aria  = $is_active ? ' aria-current="page"' : '';

			if ( 0 === $depth ) {
				$class = $this->item_class . ( $is_active ? ' is-active' : '' );
				$output .= '<a class="' . esc_attr( $class ) . '"' . $attrs . $aria . '>';
				$output .= esc_html( $title );
				$output .= '</a>';
			} else {
				$output .= '<li class="nav-submenu-item"><a class="nav-submenu-link' . ( $is_active ? ' is-active' : '' ) . '"' . $attrs . $aria . '>' . esc_html( $title ) . '</a>';
			}
		}

		/**
		 * End element (markup is emitted in start_el).
		 *
		 * @param string   $output Menu HTML.
		 * @param WP_Post  $item   Menu item.
		 * @param int      $depth  Depth.
		 * @param stdClass $args   Menu args.
		 */
		public function end_el( &$output, $item, $depth = 0, $args = null ) {
			if ( 0 !== $depth ) {
				$output .= "</li>\n";
			}
		}
	}
}
