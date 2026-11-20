<?php
if (!defined('ABSPATH')) {
	exit;
}

$upgrade_link = 'https://www.conversios.io/pricing/?utm_source=woo_aiofree_plugin&utm_medium=gads_card&utm_campaign=pixel_setting';
$cust_g_email = (isset($tvc_data['g_mail']) && !empty($subscriptionId)) ? esc_attr($tvc_data['g_mail']) : '';
$google_ads_id = '';
if (isset($googleDetail->google_ads_id) && $googleDetail->google_ads_id !== '') {
	$google_ads_id = $googleDetail->google_ads_id;
} elseif (!empty($ee_options['google_ads_id'])) {
	$google_ads_id = $ee_options['google_ads_id'];
}
$gads_conversions = array();
if (!empty($ee_options['gads_conversions']) && is_array($ee_options['gads_conversions'])) {
	$gads_conversions = $ee_options['gads_conversions'];
}
$ee_conversio_send_to = !empty(get_option('ee_conversio_send_to')) ? get_option('ee_conversio_send_to') : '';
$remarketing_tags = (!empty($ee_options['remarketing_tags']) && (string) $ee_options['remarketing_tags'] === '1') ? '1' : '0';
$dynamic_remarketing_tags = (!empty($ee_options['dynamic_remarketing_tags']) && (string) $ee_options['dynamic_remarketing_tags'] === '1') ? '1' : '0';
$gads_remarketing_id = !empty($ee_options['gads_remarketing_id']) ? $ee_options['gads_remarketing_id'] : '';
$is_sel_disable = empty($google_ads_id) ? 'disabled' : 'disabled';
$conv_gads_tvc_data_json = wp_json_encode(wp_json_encode($tvc_data));
$conv_gads_error_icon = enhancad_get_plugin_image('/admin/images/logos/conv_error_logo.png', '', '', '');
?>

<!-- Google Merchant Center Card (only if WooCommerce is active) -->
<?php if (class_exists('WooCommerce')) :
	$ee_options_gmc = maybe_unserialize(get_option('ee_options'));
	$has_gmc = (!empty($ee_options_gmc['google_merchant_center_id']));
	$gmc_link = admin_url('admin.php?page=conversios-google-shopping-feed&subpage=gmc');
	?>
<div class="conv-card p-0 mt-4 conv-rounded conv-shadow-sm" style="overflow: hidden;">
	<div class="d-flex align-items-center p-4 pb-0">
		<?php echo wp_kses(
			enhancad_get_plugin_image('/admin/images/logos/conv_gmc_logo.png', '', 'align-self-center conv-channel-logo'),
			array(
				'img' => array(
					'src' => true,
					'alt' => true,
					'class' => true,
					'style' => true,
				),
			)
		); ?>
		<h4 class="conv-card-title ms-2 mb-0"><?php esc_html_e('Google Merchant Center', 'enhanced-e-commerce-for-woocommerce-store'); ?></h4>
	</div>
	<hr class="conv-header-hr">
	<div class="p-4 pt-0">
		<div class="p-3" style="background: linear-gradient(135deg, #e8f0fe 0%, #d4e4fc 100%); border-radius: 8px;">
			<p style="font-size: 13px; color: #5f6368; line-height: 1.6; margin-bottom: 16px;">
				<?php esc_html_e('Directly send your WooCommerce products to Google Merchant Center and leverage Google Free Listings and Shopping Feeds to showcase your products across Google Search, Shopping, and Images.', 'enhanced-e-commerce-for-woocommerce-store'); ?>
			</p>
			<a href="<?php echo esc_url($gmc_link); ?>" class="btn conv-btn-primary">
				<?php echo $has_gmc ? esc_html__('Manage your Product Feed', 'enhanced-e-commerce-for-woocommerce-store') : esc_html__('Connect your site to Google Merchant Center', 'enhanced-e-commerce-for-woocommerce-store'); ?>
			</a>
		</div>
	</div>
</div>
<?php endif; ?>

<form id="gadssetings_form" class="convpixsetting-inner-box">
<div class="conv-card p-0 mt-4 conv-rounded conv-shadow-sm" style="overflow: hidden;">
	<div class="d-flex align-items-center p-4 pb-0">
		<?php echo wp_kses(
			enhancad_get_plugin_image('/admin/images/logos/conv_gads_logo.png', '', 'align-self-center conv-channel-logo'),
			array(
				'img' => array(
					'src' => true,
					'alt' => true,
					'class' => true,
					'style' => true,
				),
			)
		); ?>
		<h4 class="conv-card-title ms-2 mb-0"><?php esc_html_e('Google Ads Conversion Tracking', 'enhanced-e-commerce-for-woocommerce-store'); ?></h4>
	</div>
	<hr class="conv-header-hr">

	<div class="p-4 pt-0">
		<div class="mb-3">
			<?php if ($cust_g_email !== '') : ?>
				<p class="mb-1" style="font-size:13px;color:#5f6368;">
					<?php esc_html_e('Signed in with Google as', 'enhanced-e-commerce-for-woocommerce-store'); ?>
					<strong><?php echo esc_html($cust_g_email); ?></strong>
				</p>
				<p class="mb-3" style="font-size:12px;color:#80868b;">
					<?php esc_html_e('Use Change on the Google Analytics section above if you need to switch Google account.', 'enhanced-e-commerce-for-woocommerce-store'); ?>
				</p>
			<?php else : ?>
				<p class="mb-3" style="font-size:13px;color:#5f6368;">
					<?php esc_html_e('Sign in with Google in the Google Analytics 4 section above, then return here to select your Google Ads account.', 'enhanced-e-commerce-for-woocommerce-store'); ?>
				</p>
			<?php endif; ?>
		</div>

		<div class="row align-items-end">
			<div class="col-10">
				<label class="conv-field-label d-flex align-items-center" for="google_ads_id">
					<?php esc_html_e('Google Ads Account:', 'enhanced-e-commerce-for-woocommerce-store'); ?>
					<?php if (!empty($google_ads_id)) : ?>
						<span class="material-symbols-outlined text-success ms-1 fs-6">check_circle</span>
					<?php endif; ?>
				</label>
				<select id="google_ads_id" name="google_ads_id" class="form-select form-select-lg mb-3 selecttwo google_ads_id"
					data-placeholder="<?php esc_attr_e('Select Google Ads Account', 'enhanced-e-commerce-for-woocommerce-store'); ?>"
					style="width: 100%" <?php echo esc_attr($is_sel_disable); ?>>
					<?php if (!empty($google_ads_id)) : ?>
						<option value="<?php echo esc_attr($google_ads_id); ?>" selected><?php echo esc_html($google_ads_id); ?></option>
					<?php endif; ?>
					<option value=""><?php esc_html_e('Select Account', 'enhanced-e-commerce-for-woocommerce-store'); ?></option>
				</select>
			</div>
			<div class="col-2 d-flex align-items-end">
				<button type="button" id="conv_gads_fetch_accounts" class="btn btn-primary btn-sm d-flex align-items-center mb-3" <?php echo $cust_g_email === '' ? 'disabled' : ''; ?>>
					<span class="px-1"><?php esc_html_e('Edit', 'enhanced-e-commerce-for-woocommerce-store'); ?></span>
				</button>
			</div>
		</div>

		<div id="conv_gads_conversions_box" class="<?php echo empty($google_ads_id) ? 'opacity-50' : ''; ?>">
			<h5 class="mb-2" style="font-size: 14px; font-weight: 700; color: #202124;">
				<?php esc_html_e('Conversion Tracking', 'enhanced-e-commerce-for-woocommerce-store'); ?>
			</h5>
			<ul class="ps-0 mb-0">
				<?php
				$conv_gads_events = array(
					'PURCHASE' => array(
						'label' => __('Purchase (WooCommerce)', 'enhanced-e-commerce-for-woocommerce-store'),
						'help'  => __('Track purchase conversions from your Google Ads campaigns.', 'enhanced-e-commerce-for-woocommerce-store'),
						'wc'    => true,
					),
					'ADD_TO_CART' => array(
						'label' => __('Add to cart (WooCommerce)', 'enhanced-e-commerce-for-woocommerce-store'),
						'help'  => __('Track add to cart as a Google Ads conversion.', 'enhanced-e-commerce-for-woocommerce-store'),
						'wc'    => true,
					),
					'BEGIN_CHECKOUT' => array(
						'label' => __('Begin checkout (WooCommerce)', 'enhanced-e-commerce-for-woocommerce-store'),
						'help'  => __('Track begin checkout as a Google Ads conversion.', 'enhanced-e-commerce-for-woocommerce-store'),
						'wc'    => true,
					),
					'SUBMIT_LEAD_FORM' => array(
						'label' => __('Form lead submit', 'enhanced-e-commerce-for-woocommerce-store'),
						'help'  => __('Track form submissions as Google Ads conversions.', 'enhanced-e-commerce-for-woocommerce-store'),
						'wc'    => false,
					),
				);
				foreach ($conv_gads_events as $event_key => $event_meta) :
					$row_class = ($event_meta['wc'] && ! CONV_IS_WC) ? 'hidden' : 'd-flex align-items-center my-2';
					?>
				<li class="<?php echo esc_attr($row_class); ?>">
					<div class="inlist_text_pre ms-2" conversion_name="<?php echo esc_attr($event_key); ?>">
						<h5 class="mb-0"><?php echo esc_html($event_meta['label']); ?></h5>
						<div class="inlist_text_notconnected"><?php echo esc_html($event_meta['help']); ?></div>
						<div class="inlist_text_connected d-flex d-none">
							<div class="text-success"><?php esc_html_e('Connected with Conversion ID:', 'enhanced-e-commerce-for-woocommerce-store'); ?></div>
							<div class="inlist_text_connected_convid ps-2"></div>
						</div>
					</div>
					<button type="button" class="btn btn-outline-primary btn-sm ms-auto conv_con_modal_opener px-4 py-2" conversion_name="<?php echo esc_attr($event_key); ?>">
						<?php esc_html_e('Add', 'enhanced-e-commerce-for-woocommerce-store'); ?>
					</button>
				</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div id="conv_gads_audience_box" class="mt-4 <?php echo empty($google_ads_id) ? 'opacity-50' : ''; ?>">
			<h5 class="mb-2" style="font-size: 14px; font-weight: 700; color: #202124;">
				<?php esc_html_e('Audience building', 'enhanced-e-commerce-for-woocommerce-store'); ?>
			</h5>
			<div class="d-flex pt-2 align-items-center">
				<input class="form-check-input" type="checkbox" value="1" id="remarketing_tags" name="remarketing_tags" <?php checked($remarketing_tags, '1'); ?> <?php echo empty($google_ads_id) ? 'disabled' : ''; ?>>
				<label class="form-check-label ps-2" for="remarketing_tags">
					<?php esc_html_e('Enable remarketing tags', 'enhanced-e-commerce-for-woocommerce-store'); ?>
				</label>
			</div>
			<div class="d-flex pt-2 align-items-center">
				<input class="form-check-input" type="checkbox" value="1" id="dynamic_remarketing_tags" name="dynamic_remarketing_tags" <?php checked($dynamic_remarketing_tags, '1'); ?> <?php echo empty($google_ads_id) ? 'disabled' : ''; ?>>
				<label class="form-check-label ps-2" for="dynamic_remarketing_tags">
					<?php esc_html_e('Enable dynamic remarketing tags', 'enhanced-e-commerce-for-woocommerce-store'); ?>
				</label>
			</div>
			<p id="conv_gads_remarketing_id_help" class="mt-2 mb-0" style="font-size:12px;color:#5f6368;">
				<?php if ($gads_remarketing_id !== '') : ?>
					<?php esc_html_e('Remarketing ID:', 'enhanced-e-commerce-for-woocommerce-store'); ?>
					<strong><?php echo esc_html($gads_remarketing_id); ?></strong>
				<?php else : ?>
					<?php esc_html_e('Save with a Google Ads account selected to fetch the remarketing ID (AW-…).', 'enhanced-e-commerce-for-woocommerce-store'); ?>
				<?php endif; ?>
			</p>
		</div>

		<div class="p-3 mt-3" style="background: linear-gradient(135deg, #e8f0fe 0%, #d4e4fc 100%); border-radius: 8px;">
			<p class="mb-2" style="color: #5f6368; font-size: 12px; margin: 0;">
				<?php esc_html_e('GA4 linking and Merchant Center campaign linking are available in Conversios Pro.', 'enhanced-e-commerce-for-woocommerce-store'); ?>
			</p>
			<a href="<?php echo esc_url($upgrade_link); ?>" target="_blank" class="conv-pro-upgrade-btn">
				<?php esc_html_e('Upgrade to Pro', 'enhanced-e-commerce-for-woocommerce-store'); ?>
			</a>
		</div>
	</div>
</div>
</form>

<div class="modal fade" id="conv_con_modal" tabindex="-1" aria-labelledby="conv_con_modalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><?php esc_html_e('Settings for Conversion', 'enhanced-e-commerce-for-woocommerce-store'); ?></h4>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?php esc_attr_e('Close', 'enhanced-e-commerce-for-woocommerce-store'); ?>"></button>
			</div>
			<div class="modal-body">
				<form id="conversion_setting_form">
					<h5 class="form-label" id="conv_con_modalLabel"></h5>
					<div id="conv_conversion_selectHelp" class="form-text mb-2"></div>
					<div id="conv_conversion_loader" class="align-items-center mb-3 d-none">
						<div class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></div>
						<span id="conv_conversion_loader_text"><?php esc_html_e('Loading conversions…', 'enhanced-e-commerce-for-woocommerce-store'); ?></span>
					</div>
					<input type="text" id="conv_conversion_textbox" class="form-control d-none mb-2" name="conv_conversion_textbox" placeholder="AW-123456789/AbCdEfGhIjk">
					<div id="conv_conversion_selectbox">
						<select id="conv_conversion_select" class="form-control mw-100" name="conv_conversion_select">
							<option value=""><?php esc_html_e('Select Conversion Label and ID', 'enhanced-e-commerce-for-woocommerce-store'); ?></option>
						</select>
					</div>
					<h5 class="my-4"><?php esc_html_e('OR', 'enhanced-e-commerce-for-woocommerce-store'); ?></h5>
					<button id="convcon_create_but" type="button" class="btn btn-outline-primary">
						<?php esc_html_e('Create New Conversion Action', 'enhanced-e-commerce-for-woocommerce-store'); ?>
						<div class="spinner-border spinner-border-sm d-none" role="status"><span class="visually-hidden">Loading...</span></div>
					</button>
					<div class="mt-2">
						<small><?php esc_html_e('If no conversion is listed, create one or paste AW-id/label manually.', 'enhanced-e-commerce-for-woocommerce-store'); ?></small>
					</div>
					<input type="hidden" id="concre_name">
					<input type="hidden" id="concre_value">
					<input type="hidden" id="concre_category">
				</form>
			</div>
			<div class="modal-footer">
				<button id="convsave_conversion_but" type="button" class="btn btn-success disabled">
					<?php esc_html_e('Save changes', 'enhanced-e-commerce-for-woocommerce-store'); ?>
					<div class="spinner-border spinner-border-sm d-none" role="status"><span class="visually-hidden">Loading...</span></div>
				</button>
			</div>
		</div>
	</div>
</div>

<script>
jQuery(function() {
	var tvc_data = <?php echo $conv_gads_tvc_data_json; ?>;
	var tvc_ajax_url = '<?php echo esc_url_raw(admin_url('admin-ajax.php')); ?>';
	var convGadsErrorIcon = <?php echo wp_json_encode($conv_gads_error_icon); ?>;
	var conversios_onboarding_nonce = "<?php echo esc_js(wp_create_nonce('conversios_onboarding_nonce')); ?>";
	var convListNonce = "<?php echo esc_js(wp_create_nonce('con_get_conversion_list-nonce')); ?>";
	var convSaveNonce = "<?php echo esc_js(wp_create_nonce('conv_save_gads_conversion-nonce')); ?>";
	var pixSavNonce = "<?php echo esc_js(wp_create_nonce('pix_sav_nonce_val')); ?>";

	function convGadsEnableSave() {
		if (typeof convMarkDirty === 'function') {
			convMarkDirty('gasettings');
		}
	}

	function convIsSendTo(val) {
		return typeof val === 'string' && /^AW-\d+\/[A-Za-z0-9_-]+$/.test(val);
	}

	function convGadsSetModalLoading(show, text) {
		if (show) {
			jQuery("#conv_conversion_loader_text").text(text || "<?php echo esc_js(__('Loading conversions…', 'enhanced-e-commerce-for-woocommerce-store')); ?>");
			jQuery("#conv_conversion_loader").removeClass("d-none").addClass("d-flex");
			jQuery("#conv_conversion_selectbox").addClass("d-none");
			jQuery("#conv_conversion_textbox").addClass("d-none");
			jQuery("#convcon_create_but").prop("disabled", true);
			jQuery("#convsave_conversion_but").addClass("disabled");
		} else {
			jQuery("#conv_conversion_loader").addClass("d-none").removeClass("d-flex");
			jQuery("#convcon_create_but").prop("disabled", false).find(".spinner-border").addClass("d-none");
		}
	}

	function convGadsFillConversionDropdown(response, selectedVal, extraSendTo) {
		var AccOptions = '<option value=""><?php echo esc_js(__('Select Conversion ID and Label', 'enhanced-e-commerce-for-woocommerce-store')); ?></option>';
		var selected = '';
		var seen = {};
		if (response && response !== 0 && typeof response === 'object') {
			Object.keys(response).forEach(function(item) {
				if (!convIsSendTo(response[item])) {
					return;
				}
				seen[response[item]] = true;
				if (selectedVal == item || selectedVal == response[item] || extraSendTo == response[item]) {
					selected = response[item];
				}
				AccOptions += '<option value="' + response[item] + '">' + response[item] + ' - ' + item + '</option>';
			});
		}
		if (convIsSendTo(extraSendTo) && !seen[extraSendTo]) {
			AccOptions += '<option value="' + extraSendTo + '">' + extraSendTo + '</option>';
			selected = extraSendTo;
		}
		if (AccOptions.indexOf('value="AW-') === -1 && !convIsSendTo(extraSendTo)) {
			jQuery('#conv_conversion_select').html("<option value=''><?php echo esc_js(__('No conversion found', 'enhanced-e-commerce-for-woocommerce-store')); ?></option>");
			jQuery("#conv_conversion_selectHelp").html("<?php echo esc_js(__('No AW-id/label was returned. Paste send_to from Google Ads (example: AW-123456789/AbCdEfGhIjk).', 'enhanced-e-commerce-for-woocommerce-store')); ?>");
			jQuery("#conv_conversion_selectbox").addClass("d-none");
			jQuery("#conv_conversion_textbox").removeClass("d-none");
			jQuery("#convsave_conversion_but").removeClass("disabled");
			return;
		}
		jQuery('#conv_conversion_select').html(AccOptions).prop("disabled", false);
		jQuery("#conv_conversion_selectHelp").html("");
		jQuery("#conv_conversion_selectbox").removeClass("d-none");
		jQuery("#conv_conversion_textbox").addClass("d-none");
		if (jQuery.fn.select2) {
			jQuery("#conv_conversion_select").select2({
				dropdownParent: jQuery("#conv_con_modal"),
				minimumResultsForSearch: -1
			});
		}
		if (selected) {
			jQuery("#conv_conversion_select").val(selected).trigger("change");
		}
	}

	function get_conversion_list(conversionCategory, selectedVal, extraSendTo) {
		jQuery("#convsave_conversion_but").addClass("disabled");
		convGadsSetModalLoading(true, "<?php echo esc_js(__('Loading conversions…', 'enhanced-e-commerce-for-woocommerce-store')); ?>");
		jQuery.ajax({
			type: "POST",
			dataType: "json",
			url: tvc_ajax_url,
			data: {
				action: "conv_get_conversion_list_gads_bycat",
				gads_id: jQuery("#google_ads_id").val(),
				type: "WEBPAGE",
				TVCNonce: convListNonce,
				conversionCategory: conversionCategory
			},
			success: function(response) {
				convGadsSetModalLoading(false);
				convGadsFillConversionDropdown(response, selectedVal, extraSendTo);
			},
			error: function() {
				convGadsSetModalLoading(false);
				convGadsFillConversionDropdown({}, selectedVal, extraSendTo);
			}
		});
	}

	function convGadsSaveAdsId(adsId) {
		jQuery.ajax({
			type: "POST",
			url: tvc_ajax_url,
			data: {
				action: "conv_save_pixel_data",
				pix_sav_nonce: pixSavNonce,
				conv_options_data: {
					google_ads_id: adsId,
					subscription_id: "<?php echo esc_js($subscriptionId); ?>"
				},
				conv_options_type: ["eeoptions"]
			}
		});
	}

	function convGadsShowRemarketingId(id) {
		var $help = jQuery("#conv_gads_remarketing_id_help");
		if (!$help.length) {
			return;
		}
		$help.empty();
		if (id) {
			$help.append(document.createTextNode("<?php echo esc_js(__('Remarketing ID:', 'enhanced-e-commerce-for-woocommerce-store')); ?> "));
			$help.append(jQuery("<strong></strong>").text(id));
		}
	}

	function convGadsSaveRemarketingFlags() {
		var adsId = jQuery("#google_ads_id").val();
		if (!adsId) {
			return;
		}
		jQuery.ajax({
			type: "POST",
			dataType: "json",
			url: tvc_ajax_url,
			data: {
				action: "conv_save_pixel_data",
				pix_sav_nonce: pixSavNonce,
				conv_return_remarketing_id: "1",
				conv_options_data: {
					google_ads_id: adsId,
					subscription_id: "<?php echo esc_js($subscriptionId); ?>",
					remarketing_tags: jQuery("#remarketing_tags").is(":checked") ? "1" : "0",
					dynamic_remarketing_tags: jQuery("#dynamic_remarketing_tags").is(":checked") ? "1" : "0"
				},
				conv_options_type: ["eeoptions", "eeapidata", "middleware"]
			},
			success: function(response) {
				var savedId = (response && response.success && response.data && response.data.gads_remarketing_id) ? response.data.gads_remarketing_id : "";
				if (savedId) {
					convGadsShowRemarketingId(savedId);
				}
				convGadsEnableSave();
			}
		});
	}

	function list_google_ads_account(tvcData) {
		if (typeof conv_change_loadingbar === 'function') {
			conv_change_loadingbar("show");
		}
		jQuery.ajax({
			type: "POST",
			dataType: "json",
			url: tvc_ajax_url,
			data: {
				action: "list_googl_ads_account",
				tvc_data: tvcData,
				conversios_onboarding_nonce: conversios_onboarding_nonce
			},
			success: function(response) {
				if (typeof conv_change_loadingbar === 'function') {
					conv_change_loadingbar("hide");
				}
				if (response && response.error === false && response.data && response.data.length > 0) {
					var currentId = jQuery('#google_ads_id').val();
					var AccOptions = "<option value=''><?php echo esc_js(__('Select Account', 'enhanced-e-commerce-for-woocommerce-store')); ?></option>";
					response.data.forEach(function(item) {
						var accId = (typeof item === 'object' && item !== null) ? item.id : item;
						var accLabel = (typeof item === 'object' && item !== null) ? (item.name + ' (' + item.id + ')') : item;
						AccOptions += '<option value="' + accId + '">' + accLabel + '</option>';
					});
					jQuery('#google_ads_id').html(AccOptions).prop("disabled", false);
					if (currentId) {
						jQuery('#google_ads_id').val(currentId);
					}
					if (jQuery.fn.select2) {
						jQuery('#google_ads_id').select2({
							minimumResultsForSearch: 1,
							placeholder: jQuery('#google_ads_id').data('placeholder')
						});
					}
					jQuery('#conv_gads_fetch_accounts').addClass('d-none');
				} else {
					jQuery('#conv_gads_fetch_accounts').removeClass('disabled d-none');
					if (typeof getAlertMessageAll === 'function') {
						getAlertMessageAll('info', 'Error', '<?php echo esc_js(__('There are no Google Ads accounts associated with this email.', 'enhanced-e-commerce-for-woocommerce-store')); ?>', 'info', 'Ok', '#FCCB1E', convGadsErrorIcon);
					}
				}
			},
			error: function() {
				jQuery('#conv_gads_fetch_accounts').removeClass('disabled d-none');
				if (typeof conv_change_loadingbar === 'function') {
					conv_change_loadingbar("hide");
				}
			}
		});
	}

	jQuery("#conv_gads_fetch_accounts").on("click", function() {
		jQuery(this).addClass("disabled");
		list_google_ads_account(tvc_data);
	});

	<?php
	$conv_gads_sub     = isset($_GET['subpage']) ? sanitize_text_field(wp_unslash($_GET['subpage'])) : '';
	$conv_gads_sub_id  = isset($_GET['subscription_id']) ? sanitize_text_field(wp_unslash($_GET['subscription_id'])) : '';
	$conv_gads_g_mail  = isset($_GET['g_mail']) ? sanitize_email(wp_unslash($_GET['g_mail'])) : '';
	if (($conv_gads_sub === 'gasettings' && $conv_gads_sub_id !== '' && $conv_gads_g_mail !== '') || ($cust_g_email !== '' && empty($google_ads_id))) :
		?>
	list_google_ads_account(tvc_data);
	<?php endif; ?>

	jQuery(document).on("change select2:select", "#google_ads_id", function() {
		var adsId = jQuery(this).val();
		if (adsId) {
			jQuery("#conv_gads_conversions_box").removeClass("opacity-50");
			jQuery("#conv_gads_audience_box").removeClass("opacity-50");
			jQuery("#remarketing_tags, #dynamic_remarketing_tags").prop("disabled", false);
			convGadsSaveAdsId(adsId);
			convGadsEnableSave();
		}
	});

	jQuery("#remarketing_tags, #dynamic_remarketing_tags").on("change", function() {
		if (!jQuery("#google_ads_id").val()) {
			jQuery(this).prop("checked", false);
			if (typeof getAlertMessageAll === 'function') {
				getAlertMessageAll('info', 'Error', '<?php echo esc_js(__('Select a Google Ads account first.', 'enhanced-e-commerce-for-woocommerce-store')); ?>', 'info', 'Ok', '#FCCB1E', convGadsErrorIcon);
			}
			return;
		}
		convGadsSaveRemarketingFlags();
	});

	jQuery("#conv_conversion_select").on("change", function() {
		var val = jQuery(this).val();
		jQuery("#conv_conversion_textbox").val(val);
		if (val) {
			jQuery("#convsave_conversion_but").removeClass("disabled");
		}
	});

	jQuery("#conv_conversion_textbox").on("input", function() {
		if (jQuery(this).val()) {
			jQuery("#convsave_conversion_but").removeClass("disabled");
		}
	});

	jQuery(".conv_con_modal_opener").on("click", function() {
		if (!jQuery("#google_ads_id").val()) {
			if (typeof getAlertMessageAll === 'function') {
				getAlertMessageAll('info', 'Error', '<?php echo esc_js(__('Select a Google Ads account first.', 'enhanced-e-commerce-for-woocommerce-store')); ?>', 'info', 'Ok', '#FCCB1E', convGadsErrorIcon);
			}
			return;
		}
		var conversion_name = jQuery(this).attr("conversion_name");
		var conversion_label_arr = {
			ADD_TO_CART: "<?php echo esc_js(__('Select conversion ID and label for Add to Cart', 'enhanced-e-commerce-for-woocommerce-store')); ?>",
			BEGIN_CHECKOUT: "<?php echo esc_js(__('Select conversion ID and label for Begin Checkout', 'enhanced-e-commerce-for-woocommerce-store')); ?>",
			PURCHASE: "<?php echo esc_js(__('Select conversion ID and label for Purchase', 'enhanced-e-commerce-for-woocommerce-store')); ?>",
			SUBMIT_LEAD_FORM: "<?php echo esc_js(__('Select conversion ID and label for Form Submit', 'enhanced-e-commerce-for-woocommerce-store')); ?>"
		};
		var conversion_name_arr = {
			ADD_TO_CART: "Conversios-AddToCart",
			BEGIN_CHECKOUT: "Conversios-BeginCheckout",
			PURCHASE: "Conversios-Purchase",
			SUBMIT_LEAD_FORM: "Conversios-FormSubmit"
		};
		jQuery("#conv_con_modalLabel").html(conversion_label_arr[conversion_name] || "");
		jQuery("#concre_name").val(conversion_name_arr[conversion_name] || "");
		jQuery("#concre_category").val(conversion_name);
		jQuery("#conv_con_modal").modal("show");
		get_conversion_list(conversion_name);
	});

	jQuery("#convcon_create_but").on("click", function() {
		jQuery("#convcon_create_but").find(".spinner-border").removeClass("d-none");
		convGadsSetModalLoading(true, "<?php echo esc_js(__('Creating conversion…', 'enhanced-e-commerce-for-woocommerce-store')); ?>");
		jQuery.ajax({
			type: "POST",
			dataType: "json",
			url: tvc_ajax_url,
			data: {
				action: "conv_create_gads_conversion",
				gads_id: jQuery("#google_ads_id").val(),
				TVCNonce: convListNonce,
				conversionCategory: jQuery("#concre_category").val(),
				conversionName: jQuery("#concre_name").val()
			},
			success: function(response) {
				var createdId = '';
				var createdSendTo = '';
				var data = response && response.data ? response.data : '';
				if (typeof data === 'object' && data !== null) {
					if (data.send_to) {
						createdSendTo = data.send_to;
					}
					data = data.id || data.resourceName || data.resource_name || data.name || '';
				}
				data = String(data);
				if (convIsSendTo(data)) {
					createdSendTo = data;
				} else if (data) {
					var responsearr = data.split("/");
					createdId = responsearr[responsearr.length - 1];
				}
				var createdOk = response && (
					response.status == "200" ||
					response.status == 200 ||
					response.error === false
				);
				if (createdOk) {
					convGadsSetModalLoading(true, "<?php echo esc_js(__('Refreshing conversion list…', 'enhanced-e-commerce-for-woocommerce-store')); ?>");
					get_conversion_list(jQuery("#concre_category").val(), createdId || createdSendTo, createdSendTo);
				} else {
					convGadsSetModalLoading(false);
					if (typeof getAlertMessageAll === 'function') {
						getAlertMessageAll('info', 'Error', '<?php echo esc_js(__('Could not create conversion. You can enter AW-id/label manually.', 'enhanced-e-commerce-for-woocommerce-store')); ?>', 'info', 'Ok', '#FCCB1E', convGadsErrorIcon);
					}
					jQuery("#conv_conversion_selectbox").addClass("d-none");
					jQuery("#conv_conversion_textbox").removeClass("d-none");
					jQuery("#convsave_conversion_but").removeClass("disabled");
				}
			},
			error: function() {
				convGadsSetModalLoading(false);
				if (typeof getAlertMessageAll === 'function') {
					getAlertMessageAll('info', 'Error', '<?php echo esc_js(__('Could not create conversion. You can enter AW-id/label manually.', 'enhanced-e-commerce-for-woocommerce-store')); ?>', 'info', 'Ok', '#FCCB1E', convGadsErrorIcon);
				}
			}
		});
	});

	jQuery("#convsave_conversion_but").on("click", function() {
		var conversion_action = jQuery("#conv_conversion_textbox").val() || jQuery("#conv_conversion_select").val();
		var conversion_category = jQuery("#concre_category").val();
		if (!conversion_action) {
			return;
		}
		if (!/^AW-\d+\/[A-Za-z0-9_-]+$/.test(conversion_action)) {
			if (typeof getAlertMessageAll === 'function') {
				getAlertMessageAll('info', 'Error', '<?php echo esc_js(__('Save value must look like AW-123456789/AbCdEfGhIjk. Open the conversion in Google Ads and copy send_to from the tag.', 'enhanced-e-commerce-for-woocommerce-store')); ?>', 'info', 'Ok', '#FCCB1E', convGadsErrorIcon);
			}
			jQuery("#conv_conversion_selectbox").addClass("d-none");
			jQuery("#conv_conversion_textbox").removeClass("d-none");
			return;
		}
		jQuery("#convsave_conversion_but").addClass("disabled").find(".spinner-border").removeClass("d-none");
		jQuery.ajax({
			type: "POST",
			url: tvc_ajax_url,
			data: {
				action: "conv_save_gads_conversion",
				conversion_action: conversion_action,
				conversion_category: conversion_category,
				CONVNonce: convSaveNonce
			},
			success: function(response) {
				jQuery("#convsave_conversion_but").find(".spinner-border").addClass("d-none");
				if (response == "1") {
					jQuery('.inlist_text_pre[conversion_name="' + conversion_category + '"]').find(".inlist_text_notconnected").addClass("d-none");
					jQuery('.inlist_text_pre[conversion_name="' + conversion_category + '"]').find(".inlist_text_connected").removeClass("d-none");
					jQuery('.inlist_text_pre[conversion_name="' + conversion_category + '"]').find(".inlist_text_connected_convid").html(conversion_action);
					jQuery('.inlist_text_pre[conversion_name="' + conversion_category + '"]').next().html("<?php echo esc_js(__('Edit', 'enhanced-e-commerce-for-woocommerce-store')); ?>");
					jQuery("#conv_con_modal").modal("hide");
					convGadsEnableSave();
				} else {
					jQuery("#convsave_conversion_but").removeClass("disabled");
				}
			},
			error: function() {
				jQuery("#convsave_conversion_but").removeClass("disabled").find(".spinner-border").addClass("d-none");
			}
		});
	});

	jQuery('#conv_con_modal').on('hide.bs.modal', function() {
		jQuery("#conv_con_modalLabel").html("");
		jQuery("#concre_name").val("");
		jQuery("#concre_category").val("");
		jQuery("#conv_conversion_textbox").val("").addClass("d-none");
		jQuery("#conv_conversion_selectbox").removeClass("d-none");
		jQuery("#conv_conversion_selectHelp").html("");
		jQuery("#convsave_conversion_but").addClass("disabled");
		convGadsSetModalLoading(false);
	});

	var gads_conversions = <?php echo wp_json_encode($gads_conversions); ?>;
	jQuery.each(gads_conversions, function(key, value) {
		jQuery('.inlist_text_pre[conversion_name="' + key + '"]').find(".inlist_text_notconnected").addClass("d-none");
		jQuery('.inlist_text_pre[conversion_name="' + key + '"]').find(".inlist_text_connected").removeClass("d-none");
		jQuery('.inlist_text_pre[conversion_name="' + key + '"]').find(".inlist_text_connected_convid").html(value);
		jQuery('.inlist_text_pre[conversion_name="' + key + '"]').next().html("<?php echo esc_js(__('Edit', 'enhanced-e-commerce-for-woocommerce-store')); ?>");
	});
	<?php if ($ee_conversio_send_to !== '') : ?>
	jQuery('.inlist_text_pre[conversion_name="PURCHASE"]').find(".inlist_text_notconnected").addClass("d-none");
	jQuery('.inlist_text_pre[conversion_name="PURCHASE"]').find(".inlist_text_connected").removeClass("d-none");
	jQuery('.inlist_text_pre[conversion_name="PURCHASE"]').find(".inlist_text_connected_convid").html(<?php echo wp_json_encode($ee_conversio_send_to); ?>);
	jQuery('.inlist_text_pre[conversion_name="PURCHASE"]').next().html("<?php echo esc_js(__('Edit', 'enhanced-e-commerce-for-woocommerce-store')); ?>");
	<?php endif; ?>
});
</script>
