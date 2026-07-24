<?php
/**
 * Template for Post/Page edit screen side metabox.
 *
 * @package    Shrikant_Short_Links
 * @subpackage Shrikant_Short_Links/templates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$shrikant_short_links_short_url_base = home_url( '/' );
$shrikant_short_links_short_url = ! empty( $slug ) ? shrikant_short_links_get_short_url( $slug ) : '';
?>

<div class="ssl-metabox-wrapper" data-base-url="<?php echo esc_url( $shrikant_short_links_short_url_base ); ?>">
	<div class="ssl-metabox-field ssl-metabox-active-card" id="ssl_metabox_active_card" style="<?php echo empty( $slug ) ? 'display: none;' : ''; ?>">
		<label class="ssl-metabox-active-label">
			<span class="dashicons dashicons-yes-alt ssl-metabox-active-icon"></span>
			<?php esc_html_e( 'Active Short Link', 'shrikant-short-links' ); ?>
		</label>
		<div class="ssl-flex-col" style="gap: 8px;">
			<a href="<?php echo esc_url( $shrikant_short_links_short_url ); ?>" target="_blank" class="ssl-metabox-active-link" id="ssl_metabox_active_url">
				<?php echo esc_html( $shrikant_short_links_short_url ); ?>
			</a>
			<button type="button" class="ssl-copy-btn ssl-btn ssl-btn-secondary ssl-w-100 ssl-box-sizing" id="ssl_metabox_copy_btn" data-url="<?php echo esc_url( $shrikant_short_links_short_url ); ?>" style="justify-content: center; padding: 8px; font-size: 12px; height: 34px;">
				<span class="dashicons dashicons-admin-page" style="font-size: 14px; margin-top: 1px;"></span> <?php esc_html_e( 'Copy Link', 'shrikant-short-links' ); ?>
			</button>
		</div>
	</div>

	<div class="ssl-metabox-field" style="margin-bottom: 15px;">
		<label for="ssl_post_slug" class="ssl-metabox-field-label">
			<?php esc_html_e( 'Short Slug', 'shrikant-short-links' ); ?>
			<span class="ssl-tooltip">
				<span class="dashicons dashicons-editor-help" style="font-size: 14px; width: 14px; height: 14px;"></span>
				<span class="ssl-tooltip-text" style="width: 200px;"><?php esc_html_e( 'Custom URL ending for this post. Leave blank to disable redirects.', 'shrikant-short-links' ); ?></span>
			</span>
		</label>
		<div class="ssl-metabox-input-group">
			<input type="text" name="shrikant_short_links_post_slug" id="ssl_post_slug" class="ssl-input ssl-metabox-input ssl-box-sizing ssl-flex-grow" placeholder="slug" value="<?php echo esc_attr( $slug ); ?>" style="height: 38px; font-size: 13px;" />
			<button type="button" id="ssl_btn_generate_post_slug" class="ssl-btn ssl-btn-secondary ssl-metabox-generate-btn ssl-box-sizing" title="<?php esc_attr_e( 'Generate Random', 'shrikant-short-links' ); ?>">
				<span class="dashicons dashicons-update" style="font-size: 16px; margin: 0; display: inline-block;"></span>
			</button>
		</div>
		<div id="ssl_post_slug_feedback" class="ssl-validation-feedback" style="margin-top: 4px; font-size: 11px;"></div>
		<p class="ssl-help-text" style="margin-top: 6px; font-size: 11px; line-height: 1.4;"><?php esc_html_e( 'Leave blank to disable short link for this post.', 'shrikant-short-links' ); ?></p>
	</div>

	<div class="ssl-metabox-field">
		<label for="ssl_post_redirect_type" class="ssl-metabox-field-label">
			<?php esc_html_e( 'Redirect Type', 'shrikant-short-links' ); ?>
			<span class="ssl-tooltip">
				<span class="dashicons dashicons-editor-help" style="font-size: 14px; width: 14px; height: 14px;"></span>
				<span class="ssl-tooltip-text" style="width: 200px;"><?php esc_html_e( '301 redirects cache destinations, 302 temporary redirects count clicks every time.', 'shrikant-short-links' ); ?></span>
			</span>
		</label>
		<select name="shrikant_short_links_post_redirect_type" id="ssl_post_redirect_type" class="ssl-input ssl-metabox-input" style="height: 38px; font-size: 13px;">
			<?php foreach ( shrikant_short_links_get_redirect_types() as $shrikant_short_links_code => $shrikant_short_links_label ) : ?>
				<option value="<?php echo esc_attr( $shrikant_short_links_code ); ?>" <?php selected( $redirect_type, $shrikant_short_links_code ); ?>>
					<?php echo esc_html( $shrikant_short_links_label ); ?>
				</option>
			<?php endforeach; ?>
		</select>
	</div>
</div>
