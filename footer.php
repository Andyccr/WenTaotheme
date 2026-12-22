<?php
/**
 * Site footer.
 *
 * @package WenTao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
	</main>

	<footer class="stream-footer">
		<div class="stream-footer-copyright"><?php echo esc_html( wentao_copyright_text() ); ?></div>
		<?php wentao_render_theme_credit(); ?>
	</footer>
</div><!-- .stream-container -->

<?php wp_footer(); ?>
</body>
</html>
