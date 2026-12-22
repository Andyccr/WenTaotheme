<?php
/**
 * Template Name: 系列索引 Series
 * Lists post series with recent posts.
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
		<h1 class="post-title"><?php esc_html_e( '系列', 'wentao' ); ?></h1>
	</header>

	<?php
	get_template_part(
		'template-parts/terms-index',
		null,
		array(
			'taxonomy' => 'series',
		)
	);
	?>
</article>
<?php
get_footer();
