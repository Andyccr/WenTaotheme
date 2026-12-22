<?php
/**
 * Taxonomy term index rows (categories / series), BYVoid-style.
 *
 * @package WenTao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wentao_taxonomy = isset( $args['taxonomy'] ) ? $args['taxonomy'] : 'category';

if ( 'category' === $wentao_taxonomy ) {
	$wentao_terms = get_categories(
		array(
			'hide_empty' => true,
			'orderby'    => 'name',
			'order'      => 'ASC',
		)
	);
} else {
	$wentao_terms = get_terms(
		array(
			'taxonomy'   => $wentao_taxonomy,
			'hide_empty' => true,
			'orderby'    => 'name',
			'order'      => 'ASC',
		)
	);
	if ( is_wp_error( $wentao_terms ) ) {
		$wentao_terms = array();
	}
}
?>
<?php if ( empty( $wentao_terms ) ) : ?>
	<p class="terms-empty"><?php esc_html_e( '还没有内容。', 'wentao' ); ?></p>
<?php else : ?>
	<div class="term-list">
		<?php foreach ( $wentao_terms as $wentao_term ) : ?>
			<?php
			$wentao_link = get_term_link( $wentao_term );
			if ( is_wp_error( $wentao_link ) ) {
				continue;
			}
			?>
			<div class="term-item">
				<a class="term-row" href="<?php echo esc_url( $wentao_link ); ?>">
					<span class="term-card-title"><?php echo esc_html( $wentao_term->name ); ?></span>
					<span class="term-count"><?php echo esc_html( number_format_i18n( $wentao_term->count ) ); ?></span>
				</a>
				<?php if ( $wentao_term->description ) : ?>
					<p class="term-description"><?php echo esc_html( wp_strip_all_tags( $wentao_term->description ) ); ?></p>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>
<?php endif; ?>
