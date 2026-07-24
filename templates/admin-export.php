<?php
/**
 * Template for the Export page.
 *
 * @package    Shrikant_Short_Links
 * @subpackage Shrikant_Short_Links/templates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="wrap ssl-admin-wrap">
	<div class="ssl-header">
		<div class="ssl-flex-between">
			<div>
				<h1><?php esc_html_e( 'Export Short Links', 'shrikant-short-links' ); ?></h1>
				<p class="description"><?php esc_html_e( 'Filter and download your short URLs configurations and redirect stats as CSV.', 'shrikant-short-links' ); ?></p>
			</div>
			<div class="ssl-header-actions">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=shrikant-short-links' ) ); ?>" class="ssl-btn ssl-btn-secondary ssl-btn-header-back">
					<span class="dashicons dashicons-arrow-left-alt ssl-mr-5" style="font-size: 16px; line-height: 1.3;"></span>
					<?php esc_html_e( 'Back to Dashboard', 'shrikant-short-links' ); ?>
				</a>
			</div>
		</div>
	</div>

	<div class="ssl-grid-2col ssl-mt-20">
		<div class="ssl-card" style="padding: 25px;">
			<h3 class="ssl-card-title ssl-flex-align-center ssl-gap-10" style="margin-bottom: 20px;">
				<span class="dashicons dashicons-download ssl-search-title-icon"></span>
				<?php esc_html_e( 'Export Settings', 'shrikant-short-links' ); ?>
			</h3>

			<form method="post" action="">
				<?php wp_nonce_field( 'shrikant_short_links_export_date_action', 'shrikant_short_links_export_date_nonce' ); ?>
				<input type="hidden" name="action" value="export_csv_by_date" />

				<div class="ssl-form-group">
					<label for="start_date" class="ssl-form-label">
						<?php esc_html_e( 'Start Date', 'shrikant-short-links' ); ?>
						<span class="ssl-tooltip">
							<span class="dashicons dashicons-editor-help ssl-tooltip-icon"></span>
							<span class="ssl-tooltip-text"><?php esc_html_e( 'Export links created on or after this date.', 'shrikant-short-links' ); ?></span>
						</span>
					</label>
					<input type="date" name="start_date" id="start_date" class="ssl-input ssl-w-100" style="height: 40px;" />
				</div>

				<div class="ssl-form-group ssl-mt-20">
					<label for="end_date" class="ssl-form-label">
						<?php esc_html_e( 'End Date', 'shrikant-short-links' ); ?>
						<span class="ssl-tooltip">
							<span class="dashicons dashicons-editor-help ssl-tooltip-icon"></span>
							<span class="ssl-tooltip-text"><?php esc_html_e( 'Export links created on or before this date.', 'shrikant-short-links' ); ?></span>
						</span>
					</label>
					<input type="date" name="end_date" id="end_date" class="ssl-input ssl-w-100" style="height: 40px;" />
				</div>

				<div class="ssl-mt-30">
					<button type="submit" class="ssl-btn ssl-btn-primary ssl-w-100 ssl-flex-align-center" style="justify-content: center; height: 44px; font-weight: 600; gap: 8px;">
						<span class="dashicons dashicons-download" style="font-size: 18px; margin-top: 1px;"></span>
						<?php esc_html_e( 'Export to CSV', 'shrikant-short-links' ); ?>
					</button>
				</div>
			</form>
		</div>

		<!-- Guidelines Card on Right -->
		<div class="ssl-card" style="padding: 25px;">
			<h3 class="ssl-card-title ssl-flex-align-center ssl-gap-10" style="margin-bottom: 20px;">
				<span class="dashicons dashicons-info ssl-search-title-icon"></span>
				<?php esc_html_e( 'Export Instructions & FAQ', 'shrikant-short-links' ); ?>
			</h3>
			<div class="ssl-help-accordion-content" style="display: block; opacity: 1; padding: 0;">
				<p style="margin-top: 0;"><strong><?php esc_html_e( 'What data is included in the export?', 'shrikant-short-links' ); ?></strong></p>
				<p class="description" style="margin-bottom: 20px;"><?php esc_html_e( 'The CSV export includes the link ID, custom Short Slug, full Short URL, Target URL, redirect type (301/302), total accumulated clicks count, and creation date timestamp.', 'shrikant-short-links' ); ?></p>

				<p><strong><?php esc_html_e( 'How do date range filters work?', 'shrikant-short-links' ); ?></strong></p>
				<p class="description" style="margin-bottom: 20px;"><?php esc_html_e( 'The filter checks the creation date of each short link. If you select a Start Date of 2026-07-01 and an End Date of 2026-07-22, only short links registered in the database during those 22 days will be exported.', 'shrikant-short-links' ); ?></p>

				<p><strong><?php esc_html_e( 'Leaving Date Fields Blank', 'shrikant-short-links' ); ?></strong></p>
				<p class="description" style="margin-bottom: 0;"><?php esc_html_e( 'If you leave both dates blank, the system defaults to exporting all short links registered since the plugin was first activated.', 'shrikant-short-links' ); ?></p>
			</div>
		</div>
	</div>
</div>
