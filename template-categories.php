<?php
/**
 * Template Name: 分类索引 Categories
 * Lists all categories with recent posts.
 *
 * @package WenTao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<article class="post-page terms-view">
	<header class="post-header">
		<h1 class="post-title"><?php esc_html_e( '分类', 'wentao' ); ?></h1>
	</header>

	<?php
	get_template_part(
		'template-parts/terms-index',
		null,
		array(
			'taxonomy' => 'category',
		)
	);
	?>
</article>
<?php
get_footer();
