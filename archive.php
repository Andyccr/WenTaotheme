<?php
/**
 * Category, tag, series, date and author archives.
 *
 * @package WenTao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$wentao_breadcrumb = array();

if ( is_category() ) {
	$wentao_breadcrumb = array(
		'label' => __( '分类', 'wentao' ),
		'url'   => wentao_view_url( 'categories' ),
	);
} elseif ( is_tag() ) {
	$wentao_breadcrumb = array(
		'label' => __( '标签', 'wentao' ),
		'url'   => wentao_view_url( 'tags' ),
	);
} elseif ( is_tax( 'series' ) ) {
	$wentao_breadcrumb = array(
		'label' => __( '系列', 'wentao' ),
		'url'   => wentao_view_url( 'series' ),
	);
}
?>
<header class="list-header">
	<?php if ( $wentao_breadcrumb ) : ?>
		<div class="archive-breadcrumb">
			<a href="<?php echo esc_url( $wentao_breadcrumb['url'] ); ?>"><?php echo esc_html( $wentao_breadcrumb['label'] ); ?></a>
			<span class="archive-breadcrumb-sep" aria-hidden="true">/</span>
			<span class="archive-breadcrumb-current"><?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></span>
		</div>
	<?php else : ?>
		<h1 class="list-header-title"><?php echo wp_kses_post( get_the_archive_title() ); ?></h1>
	<?php endif; ?>

	<?php if ( get_the_archive_description() ) : ?>
		<div class="list-header-description"><?php echo wp_kses_post( get_the_archive_description() ); ?></div>
	<?php endif; ?>
	<p class="list-header-meta">
		<?php
		printf(
			/* translators: %s: number of posts. */
			esc_html( _n( '共 %s 篇文章', '共 %s 篇文章', (int) $GLOBALS['wp_query']->found_posts, 'wentao' ) ),
			esc_html( number_format_i18n( (int) $GLOBALS['wp_query']->found_posts ) )
		);
		?>
	</p>
</header>

<?php if ( have_posts() ) : ?>
	<?php
	while ( have_posts() ) :
		the_post();
		get_template_part( 'template-parts/content' );
	endwhile;

	wentao_pagination_bar();
	?>
<?php else : ?>
	<?php get_template_part( 'template-parts/content', 'none' ); ?>
<?php endif; ?>

<?php get_footer(); ?>
