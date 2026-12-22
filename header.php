<?php
/**
 * Site header: top nav, drawer, sidebar, right rail and stream wrapper.
 *
 * @package WenTao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#ffffff" id="theme-color-meta">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( '跳到正文', 'wentao' ); ?></a>
<div id="top"></div>

<?php get_template_part( 'template-parts/mobile-nav' ); ?>
<?php get_sidebar(); ?>
<?php get_template_part( 'template-parts/extra' ); ?>

<div class="mobile-header">
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
		<div class="mobile-header-title"><?php echo esc_html( wentao_site_title() ); ?></div>
		<?php if ( wentao_site_subtitle() ) : ?>
			<div class="mobile-header-subtitle"><?php echo esc_html( wentao_site_subtitle() ); ?></div>
		<?php endif; ?>
	</a>
</div>

<div class="stream-container">
	<main id="content" class="post-list-container" tabindex="-1">
