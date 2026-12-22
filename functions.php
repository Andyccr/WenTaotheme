<?php
/**
 * WenTao theme bootstrap.
 *
 * @package WenTao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WENTAO_VERSION', '1.1.1' );
define( 'WENTAO_DIR', get_template_directory() );
define( 'WENTAO_URI', get_template_directory_uri() );

require_once WENTAO_DIR . '/inc/setup.php';
require_once WENTAO_DIR . '/inc/enqueue.php';
require_once WENTAO_DIR . '/inc/template-tags.php';
require_once WENTAO_DIR . '/inc/i18n.php';
require_once WENTAO_DIR . '/inc/toc.php';
require_once WENTAO_DIR . '/inc/walker-nav-menu.php';
require_once WENTAO_DIR . '/inc/customizer.php';
require_once WENTAO_DIR . '/inc/rewrites.php';
require_once WENTAO_DIR . '/inc/seo.php';
