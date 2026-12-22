<?php
/**
 * Search results.
 *
 * @package WenTao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<header class="list-header">
	<h1 class="list-header-title">
		<?php
		printf(
			/* translators: %s: search query. */
			esc_html__( '搜索：%s', 'wentao' ),
			'<span class="search-query">' . esc_html( get_search_query() ) . '</span>'
		);
		?>
	</h1>
	<?php if ( have_posts() ) : ?>
		<p class="list-header-meta">
			<?php
			printf(
				/* translators: %s: number of results. */
				esc_html( _n( '找到 %s 篇文章', '找到 %s 篇文章', (int) $GLOBALS['wp_query']->found_posts, 'wentao' ) ),
				esc_html( number_format_i18n( (int) $GLOBALS['wp_query']->found_posts ) )
			);
			?>
		</p>
	<?php endif; ?>
</header>

<?php if ( have_posts() ) : ?>
	<?php
	while ( have_posts() ) :
		the_post();
		get_template_part(
			'template-parts/content',
			null,
			array(
				'compact' => true,
			)
		);
	endwhile;

	wentao_pagination_bar();
	?>
<?php else : ?>
	<?php get_template_part( 'template-parts/content', 'none' ); ?>
<?php endif; ?>

<?php get_footer(); ?>
