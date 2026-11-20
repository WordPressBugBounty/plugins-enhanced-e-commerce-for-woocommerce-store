<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$upgrade_link = 'https://www.conversios.io/pricing/?utm_source=woo_aiofree_plugin&utm_medium=openai_card&utm_campaign=pixel_setting';
$openai_pixel_id = isset( $ee_options['openai_pixel_id'] ) ? $ee_options['openai_pixel_id'] : '';
?>
<div class="conv-card p-4 rounded conv-shadow-sm">
	<div class="d-flex align-items-center mb-3">
		<?php
		echo wp_kses(
			enhancad_get_plugin_image( '/admin/images/logos/conv_openai_logo.png', '', 'align-self-center conv-channel-logo' ),
			array(
				'img' => array(
					'src'   => true,
					'alt'   => true,
					'class' => true,
					'style' => true,
				),
			)
		);
		?>
		<h4 class="conv-card-title ms-2"><?php esc_html_e( 'OpenAI / ChatGPT Pixel', 'enhanced-e-commerce-for-woocommerce-store' ); ?></h4>
	</div>
	<hr class="conv-header-hr">

	<form id="pixelsetings_form" class="convpixsetting-inner-box">
		<div class="py-1">
			<div class="row pt-2">
				<div class="col-6">
					<label class="conv-field-label d-flex align-items-center" for="openai_pixel_id">
						<?php esc_html_e( 'OpenAI Pixel ID', 'enhanced-e-commerce-for-woocommerce-store' ); ?>
					</label>
					<input type="text" name="openai_pixel_id" id="openai_pixel_id" class="form-control valtoshow_inpopup_this" placeholder="<?php esc_attr_e( 'Paste your OpenAI Pixel ID', 'enhanced-e-commerce-for-woocommerce-store' ); ?>" value="<?php echo esc_attr( $openai_pixel_id ); ?>" maxlength="128" autocomplete="off">
					<p class="mt-2 mb-0" style="font-size: 12px; color: #5f6368;">
						<?php esc_html_e( 'Create the pixel in OpenAI Ads Manager (Conversions) and paste the Pixel ID here.', 'enhanced-e-commerce-for-woocommerce-store' ); ?>
					</p>
				</div>
			</div>
		</div>

		<div class="p-4 mt-3" style="background: linear-gradient(135deg, #e8f0fe 0%, #d4e4fc 100%); border-radius: 8px;">
			<h5 class="mb-3" style="font-size: 15px; font-weight: 700; color: #202124;">
				<?php esc_html_e( 'OpenAI Conversions API & Advanced Matching', 'enhanced-e-commerce-for-woocommerce-store' ); ?>
			</h5>
			<div class="mb-3">
				<label class="conv-field-label d-flex align-items-center">
					<?php esc_html_e( 'Conversions API Token', 'enhanced-e-commerce-for-woocommerce-store' ); ?>
					<span class="ms-2" style="font-size: 11px; font-weight: 700; color: #1967D2;"><?php esc_html_e( 'Pro', 'enhanced-e-commerce-for-woocommerce-store' ); ?></span>
				</label>
				<textarea class="form-control" rows="3" disabled readonly placeholder="<?php esc_attr_e( 'Available in Conversios Pro — server-side OpenAI Conversions API', 'enhanced-e-commerce-for-woocommerce-store' ); ?>"></textarea>
			</div>
			<div class="d-flex align-items-center mb-3">
				<input class="form-check-input" type="checkbox" disabled>
				<label class="form-check-label ps-2" style="color: #5f6368;">
					<?php esc_html_e( 'Enable Advanced Matching', 'enhanced-e-commerce-for-woocommerce-store' ); ?>
					<span class="ms-2" style="font-size: 11px; font-weight: 700; color: #1967D2;"><?php esc_html_e( 'Pro', 'enhanced-e-commerce-for-woocommerce-store' ); ?></span>
				</label>
			</div>
			<p class="mb-3" style="font-size: 13px; color: #5f6368;">
				<?php esc_html_e( 'Server-side Conversions API and hashed customer matching are available in Conversios Pro. Browser pixel tracking on Free is fully usable with the Pixel ID above.', 'enhanced-e-commerce-for-woocommerce-store' ); ?>
			</p>
			<div class="mt-3 text-start">
				<a href="<?php echo esc_url( $upgrade_link ); ?>" target="_blank" rel="noopener noreferrer" class="conv-pro-upgrade-btn">
					<?php esc_html_e( 'Upgrade to Pro', 'enhanced-e-commerce-for-woocommerce-store' ); ?>
				</a>
			</div>
		</div>
	</form>
	<input type="hidden" id="valtoshow_inpopup" value="<?php echo esc_attr__( 'OpenAI Pixel ID:', 'enhanced-e-commerce-for-woocommerce-store' ); ?>" />
</div>
