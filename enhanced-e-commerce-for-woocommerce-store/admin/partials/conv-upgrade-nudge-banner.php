<?php
/**
 * Reusable free → paid upgrade banner (pricing page CTA).
 *
 * Set before include: $conv_nudge_title, $conv_nudge_body, $conv_nudge_cta_url
 * Optional: $conv_nudge_cta_label, $conv_nudge_extra_class, $conv_nudge_wrap_class
 *
 * Use get_conv_pricing_url(): pixel_pro (reports), capi_pro (CAPI), sst (ORE).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( empty( $conv_nudge_cta_url ) || empty( $conv_nudge_title ) ) {
	return;
}

$conv_nudge_cta_label  = $conv_nudge_cta_label ?? __( 'Upgrade Now', 'enhanced-e-commerce-for-woocommerce-store' );
$conv_nudge_extra_class  = $conv_nudge_extra_class ?? '';
$conv_nudge_wrap_class   = $conv_nudge_wrap_class ?? '';

static $conv_nudge_css_printed = false;
if ( ! $conv_nudge_css_printed ) {
	$conv_nudge_css_printed = true;
	$conv_nudge_css_ver    = defined( 'PLUGIN_TVC_VERSION' ) ? PLUGIN_TVC_VERSION : '1.0';
	$conv_nudge_css_href   = esc_url( ENHANCAD_PLUGIN_URL . '/admin/css/conv-upgrade-nudge.css' );
	// Included mid-page on ORE etc. — enqueue may miss <head>; always emit stylesheet here.
	wp_enqueue_style( 'conv-upgrade-nudge', $conv_nudge_css_href, array(), $conv_nudge_css_ver );
	printf(
		'<link rel="stylesheet" id="conv-upgrade-nudge-css" href="%s?ver=%s" media="all" />',
		$conv_nudge_css_href,
		esc_attr( $conv_nudge_css_ver )
	);
}
?>
<?php if ( $conv_nudge_wrap_class ) : ?>
<div class="<?php echo esc_attr( $conv_nudge_wrap_class ); ?>">
<?php endif; ?>
<div class="conv-free-upgrade-nudge <?php echo esc_attr( $conv_nudge_extra_class ); ?>">
	<div class="conv-free-upgrade-nudge__main">
		<div class="conv-free-upgrade-nudge__icon" aria-hidden="true">
			<span class="dashicons dashicons-performance"></span>
		</div>
		<div class="conv-free-upgrade-nudge__text">
			<p class="conv-free-upgrade-nudge__title"><?php echo esc_html( $conv_nudge_title ); ?></p>
			<?php if ( ! empty( $conv_nudge_body ) ) : ?>
				<p class="conv-free-upgrade-nudge__body"><?php echo esc_html( $conv_nudge_body ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<a href="<?php echo esc_url( $conv_nudge_cta_url ); ?>"
		class="conv-free-upgrade-nudge__cta"
		target="_blank"
		rel="noopener noreferrer">
		<?php echo esc_html( $conv_nudge_cta_label ); ?>
		<span class="dashicons dashicons-arrow-right-alt"></span>
	</a>
</div>
<?php if ( $conv_nudge_wrap_class ) : ?>
</div>
<?php endif; ?>