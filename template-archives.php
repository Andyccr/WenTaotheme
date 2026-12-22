<?php
/**
 * Template Name: 归档 Archives
 * Full chronological archive grouped by year.
 *
 * @package WenTao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$wentao_posts = get_posts(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => -1,
		'ignore_sticky_posts' => true,
		'orderby'             => 'date',
		'order'               => 'DESC',
		'no_found_rows'       => true,
	)
);

$wentao_grouped = array();
foreach ( $wentao_posts as $wentao_post ) {
	$wentao_year = get_the_date( 'Y', $wentao_post );
	if ( ! isset( $wentao_grouped[ $wentao_year ] ) ) {
		$wentao_grouped[ $wentao_year ] = array();
	}
	$wentao_grouped[ $wentao_year ][] = $wentao_post;
}
?>
<article class="post-page archive-view">
	<header class="post-header">
		<h1 class="post-title"><?php esc_html_e( '归档', 'wentao' ); ?></h1>
		<p class="post-meta">
			<?php
			printf(
				/* translators: %s: number of posts. */
				esc_html__( '共 %s 篇文章', 'wentao' ),
				esc_html( number_format_i18n( count( $wentao_posts ) ) )
			);
			?>
		</p>
	</header>

	<?php if ( $wentao_grouped ) : ?>
		<?php foreach ( $wentao_grouped as $wentao_year => $wentao_year_posts ) : ?>
			<section class="archive-year">
				<h2 class="archive-year-title">
					<span class="archive-year-label year"><?php echo esc_html( $wentao_year ); ?></span>
					<span class="archive-year-count"><?php echo esc_html( number_format_i18n( count( $wentao_year_posts ) ) ); ?></span>
				</h2>
				<ul class="archive-list">
					<?php foreach ( $wentao_year_posts as $wentao_post ) : ?>
						<li class="archive-item">
							<a class="archive-link" href="<?php echo esc_url( get_permalink( $wentao_post ) ); ?>">
								<time class="archive-item-date" datetime="<?php echo esc_attr( get_the_date( 'c', $wentao_post ) ); ?>"><?php echo esc_html( get_the_date( 'Y-m-d', $wentao_post ) ); ?></time>
								<span class="archive-item-title"><?php echo esc_html( get_the_title( $wentao_post ) ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endforeach; ?>
	<?php else : ?>
		<p><?php esc_html_e( '还没有发布文章。', 'wentao' ); ?></p>
	<?php endif; ?>
</article>
<?php
get_footer();
