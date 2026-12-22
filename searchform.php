<?php
/**
 * Search form.
 *
 * @package WenTao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wentao_search_id   = isset( $args['id'] ) ? sanitize_html_class( $args['id'] ) : '';
if ( '' === $wentao_search_id ) {
	$wentao_search_id = wp_unique_id( 'search-' );
}
$wentao_field_id    = $wentao_search_id . '-field';
$wentao_aria_label  = isset( $args['aria_label'] ) ? $args['aria_label'] : __( '搜索', 'wentao' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( $wentao_aria_label ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $wentao_field_id ); ?>"><?php esc_html_e( '搜索：', 'wentao' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $wentao_field_id ); ?>" class="search-field" placeholder="<?php esc_attr_e( '搜索…', 'wentao' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s">
	<button type="submit" class="search-submit" aria-label="<?php esc_attr_e( '搜索', 'wentao' ); ?>">
		<?php echo wentao_icon( 'search', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</button>
</form>
