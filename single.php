<?php
/**
 * Single post.
 *
 * @package WenTao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$wentao_single   = wentao_get_single_content();
	$wentao_content  = isset( $wentao_single['content'] ) ? $wentao_single['content'] : '';
	$wentao_hero     = wentao_single_hero_style();
	$wentao_thumb    = has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'full' ) : '';
	$wentao_subtitle = wentao_post_subtitle();
	$wentao_original = wentao_post_original_url();
	$wentao_terms    = get_the_terms( get_the_ID(), 'series' );
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'post' ); ?>>
		<header class="post-head-wrapper<?php echo 'cover' === $wentao_hero ? '' : ' post-head-wrapper-text-only'; ?>"<?php echo ( 'cover' === $wentao_hero && $wentao_thumb ) ? ' style="' . esc_attr( "background-image:url('" . esc_url_raw( $wentao_thumb ) . "')" ) . '"' : ''; ?>>
			<div class="post-head-inner">
				<?php if ( $wentao_subtitle ) : ?>
					<div class="post-subtitle"><?php echo esc_html( $wentao_subtitle ); ?></div>
				<?php endif; ?>

				<h1 class="post-title"><?php the_title(); ?></h1>

				<div class="post-meta">
					<time class="post-meta-date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y-m-d' ) ); ?></time>
					<?php if ( wentao_show_reading_time() ) : ?>
						<span class="post-meta-sep" aria-hidden="true">·</span>
						<span class="post-meta-reading"><?php echo esc_html( wentao_reading_time() ); ?></span>
					<?php endif; ?>
					<?php if ( has_category() ) : ?>
						<span class="post-meta-sep" aria-hidden="true">·</span>
						<span class="post-meta-cats"><?php the_category( ' / ' ); ?></span>
					<?php endif; ?>
					<?php if ( ! is_wp_error( $wentao_terms ) && ! empty( $wentao_terms ) ) : ?>
						<?php foreach ( $wentao_terms as $wentao_term ) : ?>
							<?php $wentao_term_link = get_term_link( $wentao_term ); ?>
							<?php if ( ! is_wp_error( $wentao_term_link ) ) : ?>
								<span class="post-meta-sep" aria-hidden="true">·</span>
								<a class="post-meta-series" href="<?php echo esc_url( $wentao_term_link ); ?>"><?php echo esc_html( sprintf( /* translators: %s: series name. */ __( '系列：%s', 'wentao' ), $wentao_term->name ) ); ?></a>
							<?php endif; ?>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>
			</div>
		</header>

		<div class="post-body-wrapper">
			<div class="post-body entry-content">
				<?php
				// Content is already processed through the_content filters in wentao_get_single_content().
				echo $wentao_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				?>

				<?php
				wp_link_pages(
					array(
						'before' => '<nav class="page-links" aria-label="' . esc_attr__( '分页', 'wentao' ) . '">',
						'after'  => '</nav>',
					)
				);
				?>
			</div>

			<?php if ( $wentao_original ) : ?>
				<p class="original-url">
					<a href="<?php echo esc_url( $wentao_original ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( '原文', 'wentao' ); ?></a>
				</p>
			<?php endif; ?>

			<?php if ( wentao_show_modified() ) : ?>
				<hr id="EOF" class="post-eof">
				<p class="post-modified">
					<?php
					echo esc_html(
						sprintf(
							/* translators: %s: last modified date. */
							__( '上次修改时间 %s', 'wentao' ),
							get_the_modified_date( 'Y-m-d' )
						)
					);
					?>
				</p>
			<?php endif; ?>

			<?php wentao_render_series_box(); ?>
			<?php wentao_render_related_posts(); ?>
		</div>

		<?php
		$wentao_prev = wentao_adjacent_post_link( 'previous' );
		$wentao_next = wentao_adjacent_post_link( 'next' );
		?>
		<nav class="post-pagination" aria-label="<?php esc_attr_e( '文章导航', 'wentao' ); ?>">
			<div class="post-pagination-col post-pagination-newer">
				<?php if ( $wentao_next ) : ?>
					<a class="newer-posts" href="<?php echo esc_url( $wentao_next['url'] ); ?>">
						<span class="post-pagination-label"><?php esc_html_e( '下一篇', 'wentao' ); ?></span>
						<span class="post-pagination-title"><?php echo esc_html( $wentao_next['title'] ); ?></span>
					</a>
				<?php else : ?>
					<span class="newer-posts is-empty">
						<span class="post-pagination-label"><?php esc_html_e( '下一篇', 'wentao' ); ?></span>
						<span class="post-pagination-title"><?php esc_html_e( '没有更新的文章', 'wentao' ); ?></span>
					</span>
				<?php endif; ?>
			</div>
			<div class="post-pagination-col post-pagination-older">
				<?php if ( $wentao_prev ) : ?>
					<a class="older-posts" href="<?php echo esc_url( $wentao_prev['url'] ); ?>">
						<span class="post-pagination-label"><?php esc_html_e( '上一篇', 'wentao' ); ?></span>
						<span class="post-pagination-title"><?php echo esc_html( $wentao_prev['title'] ); ?></span>
					</a>
				<?php else : ?>
					<span class="older-posts is-empty">
						<span class="post-pagination-label"><?php esc_html_e( '上一篇', 'wentao' ); ?></span>
						<span class="post-pagination-title"><?php esc_html_e( '没有更早的文章', 'wentao' ); ?></span>
					</span>
				<?php endif; ?>
			</div>
		</nav>

		<div class="post-comments">
			<?php comments_template(); ?>
		</div>

		<?php
		$wentao_tags = get_the_tag_list( '', ' ', '' );
		if ( $wentao_tags || get_edit_post_link() ) :
			?>
			<footer class="post-footer-tags">
				<?php if ( $wentao_tags ) : ?>
					<span class="post-tags-label"><?php esc_html_e( '标签：', 'wentao' ); ?></span>
					<span class="post-tags-list"><?php echo wp_kses_post( $wentao_tags ); ?></span>
				<?php endif; ?>
				<?php
				edit_post_link(
					__( '编辑文章', 'wentao' ),
					'<div class="post-edit-link">',
					'</div>'
				);
				?>
			</footer>
		<?php endif; ?>
	</article>

	<?php
endwhile;

get_footer();
