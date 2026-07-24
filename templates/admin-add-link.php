<?php
/**
 * Template for Add/Edit Short Link.
 *
 * @package    Shrikant_Short_Links
 * @subpackage Shrikant_Short_Links/templates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Convert date time to input-friendly format
$shrikant_short_links_expiry_val = '';
if ( ! empty( $link_data['expiry_date'] ) ) {
	$shrikant_short_links_expiry_val = gmdate( 'Y-m-d\TH:i', strtotime( $link_data['expiry_date'] ) );
}
?>

<div class="wrap ssl-admin-wrap">
	<div class="ssl-header">
		<div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
			<div>
				<h1><?php echo esc_html( $is_edit ? __( 'Edit Short Link', 'shrikant-short-links' ) : __( 'Add New Short Link', 'shrikant-short-links' ) ); ?></h1>
				<p class="description"><?php esc_html_e( 'Configure core routing parameters, password protection, and tracking tags.', 'shrikant-short-links' ); ?></p>
			</div>
			<div class="ssl-header-actions">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=shrikant-short-links' ) ); ?>" class="ssl-btn ssl-btn-secondary" style="background-color: transparent; border-color: rgba(255,255,255,0.4); color: #ffffff;">
					<span class="dashicons dashicons-arrow-left-alt" style="margin-right: 5px; font-size: 16px; line-height: 1.3;"></span>
					<?php esc_html_e( 'Back to Dashboard', 'shrikant-short-links' ); ?>
				</a>
			</div>
		</div>
	</div>

	<?php if ( ! empty( $error ) ) : ?>
		<div class="ssl-alert ssl-alert-danger">
			<p><?php echo esc_html( $error ); ?></p>
		</div>
	<?php elseif ( ! empty( $success ) ) : ?>
		<div class="ssl-alert ssl-alert-success">
			<p><?php echo esc_html( $success ); ?></p>
		</div>
	<?php endif; ?>

	<form method="post" action="" class="ssl-mt-20">
		<?php wp_nonce_field( 'shrikant_short_links_save_link' ); ?>
		<input type="hidden" id="ssl_exclude_id" value="<?php echo esc_attr( $id ); ?>" />

		<div class="ssl-grid-2col">
			
			<!-- Left Column: Core & Advanced Settings -->
			<div class="ssl-flex-col">
				
				<!-- Core Redirect Settings -->
				<div class="ssl-card">
					<h3 class="ssl-card-title">
						<span class="dashicons dashicons-admin-links ssl-card-title-icon"></span>
						<?php esc_html_e( 'Core Redirection', 'shrikant-short-links' ); ?>
					</h3>
					
					<div class="ssl-form-group">
						<label for="target_url">
							<?php esc_html_e( 'Target URL', 'shrikant-short-links' ); ?> <span class="ssl-required-star">*</span>
							<span class="ssl-tooltip">
								<span class="dashicons dashicons-editor-help ssl-tooltip-icon"></span>
								<span class="ssl-tooltip-text"><?php esc_html_e( 'Target URL specifies where visitors are routed. Can be any external site or local page.', 'shrikant-short-links' ); ?></span>
							</span>
						</label>
						<input type="url" name="target_url" id="target_url" class="ssl-input" placeholder="https://example.com/some/long/url" value="<?php echo esc_attr( $link_data['target_url'] ); ?>" required />
						<p class="ssl-help-text"><?php esc_html_e( 'The destination URL where visitors will be redirected.', 'shrikant-short-links' ); ?></p>
					</div>

					<div class="ssl-form-group">
						<label for="ssl_slug">
							<?php esc_html_e( 'Short Slug', 'shrikant-short-links' ); ?> <span class="ssl-required-star">*</span>
							<span class="ssl-tooltip">
								<span class="dashicons dashicons-editor-help ssl-tooltip-icon"></span>
								<span class="ssl-tooltip-text"><?php esc_html_e( 'This is the unique ending of your short link URL. For example, if you enter "apple", the short link becomes domain.com/apple.', 'shrikant-short-links' ); ?></span>
							</span>
						</label>
						<div class="ssl-slug-input-wrapper">
							<span class="ssl-slug-prefix"><?php echo esc_html( home_url( '/' ) ); ?></span>
							<input type="text" name="slug" id="ssl_slug" class="ssl-input ssl-flex-grow" placeholder="custom-slug" value="<?php echo esc_attr( $link_data['slug'] ); ?>" required />
							<button type="button" id="ssl_btn_generate" class="ssl-btn ssl-btn-secondary ssl-text-nowrap ssl-padding-10-14">
								<?php esc_html_e( 'Generate Random', 'shrikant-short-links' ); ?>
							</button>
						</div>
						<div id="ssl_slug_feedback" class="ssl-validation-feedback"></div>
						<p class="ssl-help-text"><?php esc_html_e( 'Enter a custom slug or generate a random one. Only alphanumeric characters and dashes/underscores are allowed.', 'shrikant-short-links' ); ?></p>
					</div>

					<div class="ssl-form-group">
						<label for="redirect_type">
							<?php esc_html_e( 'Redirect Type', 'shrikant-short-links' ); ?>
							<span class="ssl-tooltip">
								<span class="dashicons dashicons-editor-help ssl-tooltip-icon"></span>
								<span class="ssl-tooltip-text"><?php esc_html_e( '301 Permanent tells search engines to index the destination. 302 Temporary does not cache, ensuring click streams are tracked dynamically every time.', 'shrikant-short-links' ); ?></span>
							</span>
						</label>
						<select name="redirect_type" id="redirect_type" class="ssl-input ssl-max-300">
							<?php foreach ( shrikant_short_links_get_redirect_types() as $shrikant_short_links_code => $shrikant_short_links_label ) : ?>
								<option value="<?php echo esc_attr( $shrikant_short_links_code ); ?>" <?php selected( $link_data['redirect_type'], $shrikant_short_links_code ); ?>>
									<?php echo esc_html( $shrikant_short_links_label ); ?>
								</option>
							<?php endforeach; ?>
						</select>
						<p class="ssl-help-text"><?php esc_html_e( 'Choose 301 for permanent redirects (good for SEO) or 302 for temporary redirects.', 'shrikant-short-links' ); ?></p>
					</div>
				</div>

				<!-- Expiry and Boundaries -->
				<div class="ssl-card">
					<h3 class="ssl-card-title">
						<span class="dashicons dashicons-clock ssl-card-title-icon"></span>
						<?php esc_html_e( 'Link Expiry Boundaries (Pro)', 'shrikant-short-links' ); ?>
					</h3>

					<div class="ssl-form-group">
						<label for="expiry_date">
							<?php esc_html_e( 'Expiration Date & Time', 'shrikant-short-links' ); ?>
							<span class="ssl-tooltip">
								<span class="dashicons dashicons-editor-help ssl-tooltip-icon"></span>
								<span class="ssl-tooltip-text"><?php esc_html_e( 'Set a date and time after which the link will automatically deactivate, showing an "Expired" notification to visitors.', 'shrikant-short-links' ); ?></span>
							</span>
						</label>
						<input type="datetime-local" name="expiry_date" id="expiry_date" class="ssl-input ssl-max-350" value="<?php echo esc_attr( $shrikant_short_links_expiry_val ); ?>" />
						<p class="ssl-help-text"><?php esc_html_e( 'Leave empty to keep the link active indefinitely. The link will expire after this date.', 'shrikant-short-links' ); ?></p>
					</div>

					<div class="ssl-form-group">
						<label for="max_clicks">
							<?php esc_html_e( 'Click Limit', 'shrikant-short-links' ); ?>
							<span class="ssl-tooltip">
								<span class="dashicons dashicons-editor-help ssl-tooltip-icon"></span>
								<span class="ssl-tooltip-text"><?php esc_html_e( 'Limit the maximum total redirections allowed. Once this click threshold is reached, the link automatically deactivates.', 'shrikant-short-links' ); ?></span>
							</span>
						</label>
						<input type="number" name="max_clicks" id="max_clicks" class="ssl-input ssl-max-200" placeholder="e.g. 500" value="<?php echo esc_attr( $link_data['max_clicks'] ); ?>" min="1" />
						<p class="ssl-help-text"><?php esc_html_e( 'The link will deactivate automatically after reaching this click limit.', 'shrikant-short-links' ); ?></p>
					</div>
				</div>
			</div>

			<!-- Right Column: Protection, Split and UTM -->
			<div class="ssl-flex-col">
				
				<!-- Password Protection & A/B testing -->
				<div class="ssl-card">
					<h3 class="ssl-card-title">
						<span class="dashicons dashicons-lock ssl-card-title-icon"></span>
						<?php esc_html_e( 'Protection & A/B Splits (Pro)', 'shrikant-short-links' ); ?>
					</h3>

					<div class="ssl-form-group">
						<label for="password">
							<?php esc_html_e( 'Password Protection', 'shrikant-short-links' ); ?>
							<span class="ssl-tooltip">
								<span class="dashicons dashicons-editor-help ssl-tooltip-icon"></span>
								<span class="ssl-tooltip-text"><?php esc_html_e( 'Enforces password verification before routing visitors to the destination. Useful for private files, pre-releases, or exclusive content.', 'shrikant-short-links' ); ?></span>
							</span>
						</label>
						<input type="password" name="password" id="password" class="ssl-input ssl-max-350" placeholder="<?php echo $link_data['password'] ? '••••••••' : esc_attr__( 'Set access password', 'shrikant-short-links' ); ?>" value="" />
						
						<?php if ( $link_data['password'] ) : ?>
							<label class="ssl-font-normal ssl-mt-10 ssl-inline-flex-align-center-gap-6">
								<input type="checkbox" name="remove_password" value="1" />
								<strong><?php esc_html_e( 'Remove password protection', 'shrikant-short-links' ); ?></strong>
							</label>
						<?php endif; ?>
						<p class="ssl-help-text"><?php esc_html_e( 'Require visitors to enter a password before they are redirected to the destination URL.', 'shrikant-short-links' ); ?></p>
					</div>

					<div class="ssl-form-group ssl-border-top ssl-pt-15">
						<label for="ab_target_url">
							<?php esc_html_e( 'A/B Split Target URL', 'shrikant-short-links' ); ?>
							<span class="ssl-tooltip">
								<span class="dashicons dashicons-editor-help ssl-tooltip-icon"></span>
								<span class="ssl-tooltip-text"><?php esc_html_e( 'Enter a second target URL. Traffic will be split randomly between the original target and this alternative target according to the ratio below.', 'shrikant-short-links' ); ?></span>
							</span>
						</label>
						<input type="url" name="ab_target_url" id="ab_target_url" class="ssl-input" placeholder="https://example2.com/alternative/target" value="<?php echo esc_attr( $link_data['ab_target_url'] ); ?>" />
						<p class="ssl-help-text"><?php esc_html_e( 'Optionally split incoming redirection traffic to an alternative landing page URL.', 'shrikant-short-links' ); ?></p>
					</div>

					<div class="ssl-form-group">
						<label for="ab_split_percent" class="ssl-flex-between">
							<span>
								<?php esc_html_e( 'Split Traffic Ratio', 'shrikant-short-links' ); ?>
								<span class="ssl-tooltip">
									<span class="dashicons dashicons-editor-help ssl-tooltip-icon"></span>
									<span class="ssl-tooltip-text"><?php esc_html_e( 'Adjust the split ratio. If set to 30%, approximately 30% of visitors will land on Target B, and 70% will land on Target A.', 'shrikant-short-links' ); ?></span>
								</span>
							</span>
							<span id="ab_ratio_val" style="font-weight: 700; color: var(--ssl-primary);"><?php echo intval( $link_data['ab_split_percent'] ); ?>%</span>
						</label>
						<div class="ssl-flex-align-center-gap-15">
							<span class="ssl-font-size-12 ssl-font-bold ssl-color-gray-500"><?php esc_html_e( 'Target A', 'shrikant-short-links' ); ?></span>
							<input type="range" name="ab_split_percent" id="ab_split_percent" min="0" max="100" step="5" value="<?php echo intval( $link_data['ab_split_percent'] ); ?>" class="ssl-flex-grow ssl-cursor-pointer" oninput="document.getElementById('ab_ratio_val').innerText = this.value + '%';" />
							<span class="ssl-font-size-12 ssl-font-bold ssl-color-gray-500"><?php esc_html_e( 'Target B', 'shrikant-short-links' ); ?></span>
						</div>
						<p class="ssl-help-text"><?php esc_html_e( 'Adjust the percentage slider to allocate traffic weight between the original target and alternative split URL.', 'shrikant-short-links' ); ?></p>
					</div>
				</div>

				<!-- UTM Tag Builder -->
				<div class="ssl-card">
					<h3 class="ssl-card-title">
						<span class="dashicons dashicons-share ssl-card-title-icon"></span>
						<?php esc_html_e( 'UTM Campaign Builder (Pro)', 'shrikant-short-links' ); ?>
					</h3>

					<div class="ssl-grid-2col-gap-15">
						<div class="ssl-form-group">
							<label for="utm_source">
								<?php esc_html_e( 'UTM Source', 'shrikant-short-links' ); ?>
								<span class="ssl-tooltip">
									<span class="dashicons dashicons-editor-help ssl-tooltip-icon"></span>
									<span class="ssl-tooltip-text"><?php esc_html_e( 'Identifies the advertiser, site, or publication sending traffic (e.g. google, newsletter).', 'shrikant-short-links' ); ?></span>
								</span>
							</label>
							<input type="text" name="utm_source" id="utm_source" class="ssl-input" placeholder="e.g. newsletter, twitter" value="<?php echo esc_attr( $link_data['utm_source'] ); ?>" />
						</div>

						<div class="ssl-form-group">
							<label for="utm_medium">
								<?php esc_html_e( 'UTM Medium', 'shrikant-short-links' ); ?>
								<span class="ssl-tooltip">
									<span class="dashicons dashicons-editor-help ssl-tooltip-icon"></span>
									<span class="ssl-tooltip-text"><?php esc_html_e( 'Identifies the advertising or marketing medium (e.g. cpc, banner, email).', 'shrikant-short-links' ); ?></span>
								</span>
							</label>
							<input type="text" name="utm_medium" id="utm_medium" class="ssl-input" placeholder="e.g. email, cpc" value="<?php echo esc_attr( $link_data['utm_medium'] ); ?>" />
						</div>
					</div>

					<div class="ssl-form-group ssl-mt-10">
						<label for="utm_campaign">
							<?php esc_html_e( 'UTM Campaign Name', 'shrikant-short-links' ); ?>
							<span class="ssl-tooltip">
								<span class="dashicons dashicons-editor-help ssl-tooltip-icon"></span>
								<span class="ssl-tooltip-text"><?php esc_html_e( 'The individual campaign name, slogan, or promo code (e.g. promo_summer_2026).', 'shrikant-short-links' ); ?></span>
							</span>
						</label>
						<input type="text" name="utm_campaign" id="utm_campaign" class="ssl-input" placeholder="e.g. promo_summer_2026" value="<?php echo esc_attr( $link_data['utm_campaign'] ); ?>" />
					</div>

					<div class="ssl-grid-2col-gap-15 ssl-mt-10">
						<div class="ssl-form-group">
							<label for="utm_term">
								<?php esc_html_e( 'UTM Term', 'shrikant-short-links' ); ?>
								<span class="ssl-tooltip">
									<span class="dashicons dashicons-editor-help ssl-tooltip-icon"></span>
									<span class="ssl-tooltip-text"><?php esc_html_e( 'Used for paid search campaigns to track keywords (e.g. running+shoes).', 'shrikant-short-links' ); ?></span>
								</span>
							</label>
							<input type="text" name="utm_term" id="utm_term" class="ssl-input" placeholder="e.g. running+shoes" value="<?php echo esc_attr( $link_data['utm_term'] ); ?>" />
						</div>

						<div class="ssl-form-group">
							<label for="utm_content">
								<?php esc_html_e( 'UTM Content', 'shrikant-short-links' ); ?>
								<span class="ssl-tooltip">
									<span class="dashicons dashicons-editor-help ssl-tooltip-icon"></span>
									<span class="ssl-tooltip-text"><?php esc_html_e( 'Used to differentiate similar content or links within the same ad (e.g. logolink, textlink).', 'shrikant-short-links' ); ?></span>
								</span>
							</label>
							<input type="text" name="utm_content" id="utm_content" class="ssl-input" placeholder="e.g. logolink" value="<?php echo esc_attr( $link_data['utm_content'] ); ?>" />
						</div>
					</div>
					<p class="ssl-help-text ssl-mt-12"><?php esc_html_e( 'Campaign tags are appended to your target URLs automatically for precise Google Analytics referral reports.', 'shrikant-short-links' ); ?></p>
				</div>
			</div>
		</div>

		<!-- Submit Action Card -->
		<div class="ssl-card ssl-max-1200 ssl-mt-20 ssl-flex-gap-10">
			<button type="submit" name="submit_shortlink" class="ssl-btn ssl-btn-primary ssl-padding-12-30">
				<?php echo esc_html( $is_edit ? __( 'Save Changes', 'shrikant-short-links' ) : __( 'Create Short Link', 'shrikant-short-links' ) ); ?>
			</button>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=shrikant-short-links' ) ); ?>" class="ssl-btn ssl-btn-secondary ssl-padding-12-30">
				<?php esc_html_e( 'Cancel', 'shrikant-short-links' ); ?>
			</a>
		</div>
	</form>
</div>
