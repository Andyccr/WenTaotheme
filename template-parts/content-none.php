<?php
/**
 * Empty state partial.
 *
 * @package WenTao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="post-page content-none">
	<header class="post-header">
		<h1 class="post-title"><?php esc_html_e( '没有找到内容', 'wentao' ); ?></h1>
	</header>
	<div class="post-body">
		<?php if ( is_search() ) : ?>
			<p><?php esc_html_e( '没有匹配这次搜索的文章，换个关键词试试。', 'wentao' ); ?></p>
		<?php else : ?>
			<p><?php esc_html_e( '这里还没有发布内容。', 'wentao' ); ?></p>
		<?php endif; ?>
		<div class="content-none-search"><?php get_search_form(); ?></div>
	</div>
</section>
