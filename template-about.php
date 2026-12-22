<?php
/**
 * Template Name: 关于 About
 * Simple page layout for the author's about page.
 *
 * @package WenTao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$wentao_single  = wentao_get_single_content();
	$wentao_content = isset( $wentao_single['content'] ) ? $wentao_single['content'] : '';
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-page about-view' ); ?>>
		<header class="post-header">
			<h1 class="post-title"><?php the_title(); ?></h1>
		</header>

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

		<?php if ( get_edit_post_link() ) : ?>
			<footer class="post-footer">
				<?php
				edit_post_link(
					__( '编辑页面', 'wentao' ),
					'<div class="post-edit-link">',
					'</div>'
				);
				?>
			</footer>
		<?php endif; ?>
	</article>
	<?php

	comments_template();
endwhile;

get_footer();
