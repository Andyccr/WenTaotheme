<?php
/**
 * 404 page.
 *
 * @package WenTao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="post-page error-404 not-found">
	<header class="post-header">
		<h1 class="post-title"><?php esc_html_e( '页面不存在', 'wentao' ); ?></h1>
	</header>
	<div class="post-body">
		<p><?php esc_html_e( '没有找到这个页面。你可以尝试搜索，或返回文章列表。', 'wentao' ); ?></p>
		<div class="error-search"><?php get_search_form(); ?></div>
		<p class="error-actions">
			<a class="button-link" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( '返回文章列表', 'wentao' ); ?></a>
		</p>
	</div>
</section>
<?php
get_footer();
