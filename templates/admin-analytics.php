<?php
/**
 * Template for Analytics page.
 *
 * @package    Shrikant_Short_Links
 * @subpackage Shrikant_Short_Links/templates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* translators: %s: short link slug */
$shrikant_short_links_title_suffix = $selected_link ? sprintf( __( 'for /%s', 'shrikant-short-links' ), esc_html( $selected_link->slug ) ) : __( 'Global Overview', 'shrikant-short-links' );
?>

<div class="wrap ssl-admin-wrap">
	<div class="ssl-header">
		<div class="ssl-flex-between">
			<div>
				<h1><?php esc_html_e( 'Redirect Analytics', 'shrikant-short-links' ); ?> <span class="ssl-analytics-title-suffix"><?php echo esc_html( $shrikant_short_links_title_suffix ); ?></span></h1>
				<p class="description"><?php esc_html_e( 'Monitor real-time visitors geographical distribution, platforms, and click streams.', 'shrikant-short-links' ); ?></p>
			</div>
			<?php if ( $selected_link ) : ?>
				<div class="ssl-header-actions">
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=shrikant-short-links-analytics' ) ); ?>" class="ssl-btn ssl-btn-secondary ssl-btn-header-back">
						<span class="dashicons dashicons-chart-bar ssl-mr-5" style="font-size: 16px; line-height: 1.3;"></span>
						<?php esc_html_e( 'Global Analytics', 'shrikant-short-links' ); ?>
					</a>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<!-- Timeline Line Chart -->
	<div class="ssl-card ssl-mt-20" style="padding: 25px;">
		<h3 class="ssl-card-title ssl-flex-align-center" style="margin-bottom: 20px;">
			<span class="dashicons dashicons-chart-area ssl-card-title-icon" style="font-size: 20px; vertical-align: text-bottom;"></span>
			<?php esc_html_e( 'Clicks Over Time (Last 30 Days)', 'shrikant-short-links' ); ?>
			<span class="ssl-tooltip ssl-color-gray-500" style="color: var(--ssl-gray-400);">
				<span class="dashicons dashicons-editor-help ssl-tooltip-icon"></span>
				<span class="ssl-tooltip-text"><?php esc_html_e( 'Daily click count trend. Useful for identifying traffic spikes or pattern changes.', 'shrikant-short-links' ); ?></span>
			</span>
		</h3>
		<div class="ssl-chart-container">
			<canvas id="sslTimelineChart" data-labels="<?php echo esc_attr( wp_json_encode( $timeline_labels ) ); ?>" data-values="<?php echo esc_attr( wp_json_encode( $timeline_data ) ); ?>"></canvas>
		</div>
	</div>

	<div class="ssl-analytics-grid">
		
		<!-- Left: Referrers & Countries -->
		<div class="ssl-flex-col">
			
			<!-- Referrers Table -->
			<div class="ssl-card" style="padding: 25px;">
				<h3 class="ssl-card-title ssl-flex-align-center" style="margin-bottom: 20px;">
					<span class="dashicons dashicons-admin-links ssl-card-title-icon"></span>
					<?php esc_html_e( 'Top Referrers', 'shrikant-short-links' ); ?>
					<span class="ssl-tooltip ssl-color-gray-500" style="color: var(--ssl-gray-400);">
						<span class="dashicons dashicons-editor-help ssl-tooltip-icon"></span>
						<span class="ssl-tooltip-text"><?php esc_html_e( 'The source websites or directories where visitors clicked your short link. Direct/Bookmark means the user pasted the URL or clicked a bookmark.', 'shrikant-short-links' ); ?></span>
					</span>
				</h3>
				<div class="ssl-table-container ssl-no-box-border-padding">
					<table class="ssl-table">
						<thead>
							<tr>
								<th><?php esc_html_e( 'Referrer Source', 'shrikant-short-links' ); ?></th>
								<th style="text-align: right; width: 100px;"><?php esc_html_e( 'Clicks', 'shrikant-short-links' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php if ( ! empty( $referrers ) ) : ?>
								<?php foreach ( $referrers as $shrikant_short_links_row ) : ?>
									<tr>
										<td style="font-size: 13px; color: var(--ssl-gray-700); word-break: break-all;">
											<?php if ( ! empty( $shrikant_short_links_row->name ) ) : ?>
												<a href="<?php echo esc_url( $shrikant_short_links_row->name ); ?>" target="_blank" style="color: var(--ssl-gray-700); text-decoration: none;">
													<?php echo esc_html( wp_trim_words( $shrikant_short_links_row->name, 10, '...' ) ); ?>
												</a>
											<?php else : ?>
												<span class="ssl-badge ssl-badge-neutral"><?php esc_html_e( 'Direct / None', 'shrikant-short-links' ); ?></span>
											<?php endif; ?>
										</td>
										<td style="text-align: right; font-weight: 700; color: var(--ssl-gray-800);"><?php echo esc_html( number_format_i18n( $shrikant_short_links_row->count ) ); ?></td>
									</tr>
								<?php endforeach; ?>
							<?php else : ?>
								<tr>
									<td colspan="2" style="text-align: center; padding: 20px; color: var(--ssl-gray-400);">
										<?php esc_html_e( 'No referrer stats recorded yet.', 'shrikant-short-links' ); ?>
									</td>
								</tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>

			<!-- Countries Grid -->
			<div class="ssl-card" style="padding: 25px;">
				<h3 class="ssl-card-title ssl-flex-align-center" style="margin-bottom: 20px;">
					<span class="dashicons dashicons-location ssl-card-title-icon"></span>
					<?php esc_html_e( 'Geographical Location', 'shrikant-short-links' ); ?>
					<span class="ssl-tooltip ssl-color-gray-500" style="color: var(--ssl-gray-400);">
						<span class="dashicons dashicons-editor-help ssl-tooltip-icon"></span>
						<span class="ssl-tooltip-text"><?php esc_html_e( 'The top countries where visitor IP addresses originated from (looks up dynamically via ip-api.com).', 'shrikant-short-links' ); ?></span>
					</span>
				</h3>
				<div class="ssl-table-container ssl-no-box-border-padding">
					<table class="ssl-table">
						<thead>
							<tr>
								<th><?php esc_html_e( 'Country', 'shrikant-short-links' ); ?></th>
								<th style="text-align: right; width: 100px;"><?php esc_html_e( 'Clicks', 'shrikant-short-links' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php if ( ! empty( $countries ) ) : ?>
								<?php foreach ( $countries as $shrikant_short_links_row ) : ?>
									<tr>
										<td class="ssl-font-size-13-bold ssl-color-gray-700 ssl-flex-align-center" style="gap: 8px;">
											<span style="font-size: 18px; line-height: 1;"><?php echo esc_html( $shrikant_short_links_row->country_code === 'US' ? '🇺🇸' : ($shrikant_short_links_row->country_code === 'IN' ? '🇮🇳' : ($shrikant_short_links_row->country_code === 'GB' ? '🇬🇧' : ($shrikant_short_links_row->country_code === 'CA' ? '🇨🇦' : ($shrikant_short_links_row->country_code === 'DE' ? '🇩🇪' : '🏳️')))) ); ?></span>
											<?php echo esc_html( $shrikant_short_links_row->country_name ); ?>
										</td>
										<td style="text-align: right; font-weight: 700; color: var(--ssl-gray-800);"><?php echo esc_html( number_format_i18n( $shrikant_short_links_row->count ) ); ?></td>
									</tr>
								<?php endforeach; ?>
							<?php else : ?>
								<tr>
									<td colspan="2" style="text-align: center; padding: 20px; color: var(--ssl-gray-400);">
										<?php esc_html_e( 'No country stats recorded yet.', 'shrikant-short-links' ); ?>
									</td>
								</tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>

		<!-- Right: Devices, Browsers & OS (Donut / Pie charts) -->
		<div class="ssl-flex-col">
			
			<!-- Devices Breakdown -->
			<div class="ssl-card" style="padding: 25px;">
				<h3 class="ssl-card-title ssl-flex-align-center" style="margin-bottom: 20px;">
					<span class="dashicons dashicons-smartphone ssl-card-title-icon"></span>
					<?php esc_html_e( 'Devices & Platforms', 'shrikant-short-links' ); ?>
					<span class="ssl-tooltip ssl-color-gray-500" style="color: var(--ssl-gray-400);">
						<span class="dashicons dashicons-editor-help ssl-tooltip-icon"></span>
						<span class="ssl-tooltip-text"><?php esc_html_e( 'The classification of visitor device sizes: Desktop, Mobile, or Tablet.', 'shrikant-short-links' ); ?></span>
					</span>
				</h3>
				<div class="ssl-donut-chart-container">
					<canvas id="sslDevicesChart" data-values="<?php echo esc_attr( wp_json_encode( $devices ) ); ?>"></canvas>
				</div>
			</div>

			<!-- Browsers Breakdown -->
			<div class="ssl-card" style="padding: 25px;">
				<h3 class="ssl-card-title ssl-flex-align-center" style="margin-bottom: 20px;">
					<span class="dashicons dashicons-desktop ssl-card-title-icon"></span>
					<?php esc_html_e( 'Top Browsers', 'shrikant-short-links' ); ?>
					<span class="ssl-tooltip ssl-color-gray-500" style="color: var(--ssl-gray-400);">
						<span class="dashicons dashicons-editor-help ssl-tooltip-icon"></span>
						<span class="ssl-tooltip-text"><?php esc_html_e( 'The client browser engine used by visitors to access links.', 'shrikant-short-links' ); ?></span>
					</span>
				</h3>
				<div class="ssl-donut-chart-container">
					<canvas id="sslBrowsersChart" data-values="<?php echo esc_attr( wp_json_encode( $browsers ) ); ?>"></canvas>
				</div>
			</div>

			<!-- OS Breakdown -->
			<div class="ssl-card" style="padding: 25px;">
				<h3 class="ssl-card-title ssl-flex-align-center" style="margin-bottom: 20px;">
					<span class="dashicons dashicons-welcome-widgets-menus ssl-card-title-icon"></span>
					<?php esc_html_e( 'Operating Systems', 'shrikant-short-links' ); ?>
					<span class="ssl-tooltip ssl-color-gray-500" style="color: var(--ssl-gray-400);">
						<span class="dashicons dashicons-editor-help ssl-tooltip-icon"></span>
						<span class="ssl-tooltip-text"><?php esc_html_e( 'The platform operating systems used by visitors.', 'shrikant-short-links' ); ?></span>
					</span>
				</h3>
				<div class="ssl-donut-chart-container">
					<canvas id="sslOsChart" data-values="<?php echo esc_attr( wp_json_encode( $os_names ) ); ?>"></canvas>
				</div>
			</div>
		</div>
	</div>
</div>
