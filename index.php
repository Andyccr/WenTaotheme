<?php
/**
 * Main posts listing.
 *
 * @package WenTao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( have_posts() ) :
	while ( have_posts() ) :
		the_post();
		get_template_part( 'template-parts/content' );
	endwhile;

	wentao_pagination_bar();
else :
	get_template_part( 'template-parts/content', 'none' );
endif;

get_footer();
