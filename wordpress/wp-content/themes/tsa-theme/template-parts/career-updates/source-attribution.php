<?php
/**
 * Template Part: Career & Updates — Source Attribution
 *
 * Renders source attribution for single post views.
 * Accepts 'source_name' and 'source_url' via $args.
 *
 * @package TSA_Theme
 * @var string $source_name Source name (escaped with esc_html)
 * @var string $source_url  Source URL (escaped with esc_url)
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$source_data = isset( $args['source_data'] ) ? $args['source_data'] : array();
$label = isset( $args['label'] ) ? $args['label'] : '';

// Case: Both empty — output nothing
if ( empty( $source_data['source_name'] ) && empty( $source_data['source_url'] ) ) {
	return;
}

$source_name    = isset( $source_data['source_name'] ) ? $source_data['source_name'] : '';
$source_url     = isset( $source_data['source_url'] ) ? $source_data['source_url'] : '';
$source_type    = isset( $source_data['source_type'] ) ? $source_data['source_type'] : '';
$verified_at    = isset( $source_data['verified_at'] ) ? $source_data['verified_at'] : '';
$verified_by    = isset( $source_data['verified_by'] ) ? $source_data['verified_by'] : '';

?>
<p class="tsa-cu-source">
	<span class="tsa-cu-source__label"><?php esc_html_e( 'Source:', 'tsa-theme' ); ?></span>
	<?php if ( ! empty( $source_url ) ) : ?>
		<a class="tsa-cu-source__link"
		   href="<?php echo esc_url( $source_url ); ?>"
		   target="_blank"
		   rel="noopener noreferrer"
		   aria-label="<?php echo esc_attr( sprintf( __( '%s (opens in a new tab)', 'tsa-theme' ), $source_name ) ); ?>">
			<?php echo esc_html( $source_name ); ?>
		</a>
	<?php else : ?>
		<span class="tsa-cu-source__name"><?php echo esc_html( $source_name ); ?></span>
	<?php endif; ?>
</p>

<?php
// Additional fields for opportunities.
if ( ! empty( $source_type ) ) : ?>
	<p class="tsa-cu-source-type">
		<span class="tsa-cu-source-type__label"><?php esc_html_e( 'Source Type:', 'tsa-theme' ); ?></span>
		<span class="tsa-cu-source-type__value"><?php echo esc_html( $source_type ); ?></span>
	</p>
<?php endif;

if ( ! empty( $verified_at ) && ! empty( $verified_by ) ) : ?>
	<p class="tsa-cu-verification">
		<span class="tsa-cu-verification__label"><?php esc_html_e( 'Verified:', 'tsa-theme' ); ?></span>
		<span class="tsa-cu-verification__value"><?php echo esc_html( $verified_by ); ?> <?php echo esc_html( $verified_at ); ?></span>
	</p>
<?php endif;
?>