<?php
/**
 * Template for the Admin Dashboard.
 *
 * @package    Shrikant_Short_Links
 * @subpackage Shrikant_Short_Links/templates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$shrikant_short_links_message = isset( $_GET['message'] ) ? sanitize_text_field( wp_unslash( $_GET['message'] ) ) : '';
?>

<div class="wrap ssl-admin-wrap">
	<div class="ssl-header">
		<div class="ssl-flex-between">
			<div>
				<h1><?php esc_html_e( 'Shrikant Short Links', 'shrikant-short-links' ); ?></h1>
				<p class="description"><?php esc_html_e( 'Create, manage, and monitor your short URLs and redirects.', 'shrikant-short-links' ); ?></p>
			</div>
			<div class="ssl-header-actions ssl-flex-gap-10">
				<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?action=export_csv' ), 'shrikant_short_links_export_csv_nonce' ) ); ?>" class="ssl-btn ssl-btn-secondary ssl-btn-header-back">
					<span class="dashicons dashicons-download ssl-mr-5" style="font-size: 16px; line-height: 1.3;"></span>
					<?php esc_html_e( 'Export CSV', 'shrikant-short-links' ); ?>
				</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=shrikant-short-links-add' ) ); ?>" class="ssl-btn ssl-btn-primary">
					<span class="dashicons dashicons-plus ssl-mr-5" style="font-size: 16px; line-height: 1.3;"></span>
					<?php esc_html_e( 'Add New Short Link', 'shrikant-short-links' ); ?>
				</a>
			</div>
		</div>
	</div>

	<?php if ( 'created' === $shrikant_short_links_message ) : ?>
		<div class="ssl-alert ssl-alert-success">
			<p><?php esc_html_e( 'Short link created successfully!', 'shrikant-short-links' ); ?></p>
		</div>
	<?php elseif ( 'deleted' === $shrikant_short_links_message ) : ?>
		<div class="ssl-alert ssl-alert-success">
			<p><?php esc_html_e( 'Short link deleted successfully!', 'shrikant-short-links' ); ?></p>
		</div>
	<?php endif; ?>

	<!-- Stats Grid -->
	<div class="ssl-stats-grid">
		<div class="ssl-stat-card">
			<span class="ssl-stat-label"><?php esc_html_e( 'Total Short Links', 'shrikant-short-links' ); ?></span>
			<span class="ssl-stat-value"><?php echo esc_html( number_format_i18n( $stats['total'] ) ); ?></span>
		</div>
		<div class="ssl-stat-card">
			<span class="ssl-stat-label"><?php esc_html_e( 'Total Clicks', 'shrikant-short-links' ); ?></span>
			<span class="ssl-stat-value"><?php echo esc_html( number_format_i18n( $stats['clicks'] ? $stats['clicks'] : 0 ) ); ?></span>
		</div>
		<div class="ssl-stat-card">
			<span class="ssl-stat-label"><?php esc_html_e( '301 Permanent', 'shrikant-short-links' ); ?></span>
			<span class="ssl-stat-value"><?php echo esc_html( number_format_i18n( $stats['301'] ) ); ?></span>
		</div>
		<div class="ssl-stat-card">
			<span class="ssl-stat-label"><?php esc_html_e( '302 Temporary', 'shrikant-short-links' ); ?></span>
			<span class="ssl-stat-value"><?php echo esc_html( number_format_i18n( $stats['302'] ) ); ?></span>
		</div>
	</div>

	<div class="ssl-card">
		<div class="ssl-search-header">
			<h2 class="ssl-search-title">
				<span class="dashicons dashicons-list-view ssl-search-title-icon"></span>
				<?php esc_html_e( 'All Short Links', 'shrikant-short-links' ); ?>
			</h2>
			
			<form method="get" action="" class="ssl-search-form ssl-search-form-inline">
				<input type="hidden" name="page" value="shrikant-short-links" />
				<div class="ssl-search-input-wrapper ssl-input-wrapper-relative">
					<span class="dashicons dashicons-search ssl-search-glass-icon"></span>
					<input type="search" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="<?php esc_attr_e( 'Search by slug or target URL...', 'shrikant-short-links' ); ?>" class="ssl-input ssl-search-input-field" />
					<?php if ( ! empty( $search ) ) : ?>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=shrikant-short-links' ) ); ?>" class="ssl-search-clear ssl-search-clear-cross">&times;</a>
					<?php endif; ?>
				</div>
				<button type="submit" class="ssl-btn ssl-btn-primary ssl-search-submit-btn">
					<?php esc_html_e( 'Search', 'shrikant-short-links' ); ?>
				</button>
			</form>
		</div>

		<div class="ssl-table-container">
			<table class="ssl-table">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Short URL', 'shrikant-short-links' ); ?></th>
						<th><?php esc_html_e( 'Target URL', 'shrikant-short-links' ); ?></th>
						<th><?php esc_html_e( 'Type', 'shrikant-short-links' ); ?></th>
						<th style="text-align: center;"><?php esc_html_e( 'Clicks', 'shrikant-short-links' ); ?></th>
						<th><?php esc_html_e( 'Created', 'shrikant-short-links' ); ?></th>
						<th style="text-align: right;"><?php esc_html_e( 'Actions', 'shrikant-short-links' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php if ( ! empty( $shortlinks ) ) : ?>
						<?php foreach ( $shortlinks as $link ) : 
							$shrikant_short_links_short_url = shrikant_short_links_get_short_url( $link->slug );
							?>
							<tr>
								<td>
									<div style="display: flex; align-items: center; gap: 8px;">
										<a href="<?php echo esc_url( $shrikant_short_links_short_url ); ?>" target="_blank" style="font-weight: 600; text-decoration: none; color: var(--ssl-primary);">
											/<?php echo esc_html( $link->slug ); ?>
										</a>
										<button class="ssl-copy-btn" data-url="<?php echo esc_url( $shrikant_short_links_short_url ); ?>">
											<span class="dashicons dashicons-admin-page" style="font-size: 15px;"></span> Copy
										</button>
									</div>
								</td>
								<td style="max-width: 300px; word-break: break-all;">
									<a href="<?php echo esc_url( $link->target_url ); ?>" target="_blank" style="color: var(--ssl-gray-700); text-decoration: none;">
										<?php echo esc_html( wp_trim_words( $link->target_url, 10, '...' ) ); ?>
									</a>
								</td>
								<td>
									<span class="ssl-badge ssl-badge-<?php echo esc_attr( $link->redirect_type ); ?>">
										<?php echo esc_html( $link->redirect_type ); ?>
									</span>
								</td>
								<td class="clicks-col" style="text-align: center; font-weight: 700;">
									<?php echo esc_html( number_format_i18n( $link->clicks ) ); ?>
								</td>
								<td style="font-size: 13px; color: var(--ssl-gray-500);">
									<?php echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $link->created_at ) ) ); ?>
								</td>
								<td style="text-align: right;">
									<div class="ssl-row-actions" style="justify-content: flex-end;">
										<a href="<?php echo esc_url( admin_url( 'admin.php?page=shrikant-short-links-analytics&id=' . $link->id ) ); ?>" class="ssl-action-link" style="color: var(--ssl-primary); font-weight: 600;">
											<?php esc_html_e( 'Analytics', 'shrikant-short-links' ); ?>
										</a>
										<span style="color: var(--ssl-gray-200);">|</span>
										<a href="#" class="ssl-action-link ssl-qr-trigger" data-url="<?php echo esc_url( $shrikant_short_links_short_url ); ?>" data-slug="<?php echo esc_html( $link->slug ); ?>" style="color: #0d9488; font-weight: 600;">
											<?php esc_html_e( 'QR Code', 'shrikant-short-links' ); ?>
										</a>
										<span style="color: var(--ssl-gray-200);">|</span>
										<a href="<?php echo esc_url( admin_url( 'admin.php?page=shrikant-short-links-add&id=' . $link->id ) ); ?>" class="ssl-action-link ssl-action-edit">
											<?php esc_html_e( 'Edit', 'shrikant-short-links' ); ?>
										</a>
										<span style="color: var(--ssl-gray-200);">|</span>
										<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=shrikant-short-links&action=delete&id=' . $link->id ), 'shrikant_short_links_delete_link_' . $link->id ) ); ?>" class="ssl-action-link ssl-action-delete" onclick="return confirm('<?php esc_attr_e( 'Are you sure you want to delete this short link?', 'shrikant-short-links' ); ?>');">
											<?php esc_html_e( 'Delete', 'shrikant-short-links' ); ?>
										</a>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else : ?>
						<tr>
							<td colspan="6" style="text-align: center; padding: 30px; color: var(--ssl-gray-500);">
								<?php esc_html_e( 'No short links found. Create one to get started!', 'shrikant-short-links' ); ?>
							</td>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>

		<!-- Pagination -->
		<?php if ( $total_pages > 1 ) : ?>
			<div class="ssl-pagination">
				<?php if ( $paged > 1 ) : ?>
					<a href="<?php echo esc_url( add_query_arg( 'paged', $paged - 1 ) ); ?>" class="ssl-pagination-link">&laquo; <?php esc_html_e( 'Prev', 'shrikant-short-links' ); ?></a>
				<?php endif; ?>
				
				<span class="ssl-pagination-current">
					<?php
					/* translators: 1: Current page number, 2: Total number of pages */
					printf( esc_html__( 'Page %1$d of %2$d', 'shrikant-short-links' ), esc_html( $paged ), esc_html( $total_pages ) );
					?>
				</span>

				<?php if ( $paged < $total_pages ) : ?>
					<a href="<?php echo esc_url( add_query_arg( 'paged', $paged + 1 ) ); ?>" class="ssl-pagination-link"><?php esc_html_e( 'Next', 'shrikant-short-links' ); ?> &raquo;</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>

	<!-- User Guide Help Center (Pro) -->
	<div class="ssl-card ssl-help-section ssl-mt-30" style="padding: 25px;">
		<h3 class="ssl-card-title ssl-flex-align-center ssl-gap-10" style="gap: 8px;">
			<span class="dashicons dashicons-editor-help ssl-search-title-icon"></span>
			<?php esc_html_e( 'Quick Help Guide & FAQ', 'shrikant-short-links' ); ?>
		</h3>
		
		<div class="ssl-help-accordion">
			<div class="ssl-help-accordion-item">
				<div class="ssl-help-accordion-title">
					<span><?php esc_html_e( 'How do short links work?', 'shrikant-short-links' ); ?></span>
					<span class="dashicons dashicons-arrow-down-alt2"></span>
				</div>
				<div class="ssl-help-accordion-content">
					<p><?php esc_html_e( 'The plugin intercepts incoming request paths that match any saved "Short Slug" (e.g. yoursite.com/my-link) early in the WordPress routing lifecycle, bypassing heavy page renders. It increments click metrics and redirects the visitor immediately to the defined "Target URL".', 'shrikant-short-links' ); ?></p>
				</div>
			</div>
			
			<div class="ssl-help-accordion-item">
				<div class="ssl-help-accordion-title">
					<span><?php esc_html_e( 'What is the difference between 301 and 302 redirects?', 'shrikant-short-links' ); ?></span>
					<span class="dashicons dashicons-arrow-down-alt2"></span>
				</div>
				<div class="ssl-help-accordion-content">
					<p><strong><?php esc_html_e( '301 Permanent Redirect', 'shrikant-short-links' ); ?></strong>: <?php esc_html_e( 'Tells browsers and search engines that the link has permanently moved. The browser caches the result, making subsequent accesses extremely fast but bypassing the click counter since the request does not hit your server again.', 'shrikant-short-links' ); ?></p>
					<p><strong><?php esc_html_e( '302 Temporary Redirect', 'shrikant-short-links' ); ?></strong>: <?php esc_html_e( 'Tells search engines not to index the destination. The browser does not cache it, so every click is sent to your server, ensuring 100% accurate, live click counting and tracking.', 'shrikant-short-links' ); ?></p>
				</div>
			</div>

			<div class="ssl-help-accordion-item">
				<div class="ssl-help-accordion-title">
					<span><?php esc_html_e( 'How does A/B Traffic Splitting work?', 'shrikant-short-links' ); ?></span>
					<span class="dashicons dashicons-arrow-down-alt2"></span>
				</div>
				<div class="ssl-help-accordion-content">
					<p><?php esc_html_e( 'When you define an "A/B Split Target URL" and set the slider weight (e.g. 40%), the redirection handler rolls a random number (1 to 100) for each visitor. If the roll matches the percentage (40% or less), the traffic lands on Target B. The remaining 60% lands on original Target A. This is highly useful for comparing landing page conversions.', 'shrikant-short-links' ); ?></p>
				</div>
			</div>

			<div class="ssl-help-accordion-item">
				<div class="ssl-help-accordion-title">
					<span><?php esc_html_e( 'How do Expiry Date and Click Limits work?', 'shrikant-short-links' ); ?></span>
					<span class="dashicons dashicons-arrow-down-alt2"></span>
				</div>
				<div class="ssl-help-accordion-content">
					<p><?php esc_html_e( 'If an expiration date is reached, or the link has logged clicks equal to or greater than the defined limit, the plugin stops the redirect and displays a premium styled warning page stating that the link has expired.', 'shrikant-short-links' ); ?></p>
				</div>
			</div>

			<div class="ssl-help-accordion-item">
				<div class="ssl-help-accordion-title">
					<span><?php esc_html_e( 'How do UTM Campaign parameters work?', 'shrikant-short-links' ); ?></span>
					<span class="dashicons dashicons-arrow-down-alt2"></span>
				</div>
				<div class="ssl-help-accordion-content">
					<p><?php esc_html_e( 'UTM tags (Source, Medium, Campaign, Term, and Content) are tracking codes appended to target URLs. When visitors are redirected, these tags are passed to the destination website, allowing Google Analytics or other tracker dashboards to record the exact source of your visitors.', 'shrikant-short-links' ); ?></p>
				</div>
			</div>

			<div class="ssl-help-accordion-item">
				<div class="ssl-help-accordion-title">
					<span><?php esc_html_e( 'What happens if I Deactivate the plugin?', 'shrikant-short-links' ); ?></span>
					<span class="dashicons dashicons-arrow-down-alt2"></span>
				</div>
				<div class="ssl-help-accordion-content">
					<p><?php esc_html_e( 'Deactivation pauses all redirects. Short link slugs will temporarily return a 404 page. Your links config and logs remain safely preserved in the database. Simply Reactivate the plugin to restore immediate redirection functions.', 'shrikant-short-links' ); ?></p>
				</div>
			</div>

			<div class="ssl-help-accordion-item">
				<div class="ssl-help-accordion-title">
					<span><?php esc_html_e( 'What happens if I Uninstall/Delete the plugin?', 'shrikant-short-links' ); ?></span>
					<span class="dashicons dashicons-arrow-down-alt2"></span>
				</div>
				<div class="ssl-help-accordion-content">
					<p><?php esc_html_e( 'Uninstalling (deleting) the plugin from your WordPress site triggers an automatic cleanup task. This permanently drops all custom short link tables and redirect statistics logs from your database. Deleting the plugin is irreversible, and your short link redirections will permanently result in 404 errors.', 'shrikant-short-links' ); ?></p>
				</div>
			</div>

			<div class="ssl-help-accordion-item">
				<div class="ssl-help-accordion-title">
					<span><?php esc_html_e( 'Best Practices for redirection success', 'shrikant-short-links' ); ?></span>
					<span class="dashicons dashicons-arrow-down-alt2"></span>
				</div>
				<div class="ssl-help-accordion-content">
					<ul class="ssl-accordion-list">
						<li><strong><?php esc_html_e( 'Use 302 for campaign testing', 'shrikant-short-links' ); ?></strong>: <?php esc_html_e( 'Choose 302 redirects for split tests or active links tracking, so the browser evaluates each redirection fresh on the server every time.', 'shrikant-short-links' ); ?></li>
						<li><strong><?php esc_html_e( 'Keep Slugs Clean', 'shrikant-short-links' ); ?></strong>: <?php esc_html_e( 'Keep slugs brief, lowercase, and avoid using special symbols to ensure compatibility across client browsers.', 'shrikant-short-links' ); ?></li>
						<li><strong><?php esc_html_e( 'Avoid slug collisions', 'shrikant-short-links' ); ?></strong>: <?php esc_html_e( 'Ensure your short link slug does not conflict with existing WordPress categories, post names, or pages.', 'shrikant-short-links' ); ?></li>
					</ul>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- QR Code Modal (Pro) -->
<div id="ssl_qr_modal" class="ssl-modal-overlay">
	<div class="ssl-modal-inner ssl-card">
		<span id="ssl_qr_close" class="ssl-modal-close-x">&times;</span>
		
		<h3 style="margin-top: 0; margin-bottom: 5px; font-size: 18px; font-weight: 700; color: var(--ssl-gray-800);"><?php esc_html_e( 'QR Code Generator', 'shrikant-short-links' ); ?></h3>
		<p class="description" style="margin-bottom: 20px;" id="ssl_qr_subtitle"></p>
		
		<div id="ssl_qr_canvas_container" class="ssl-qr-canvas-box">
			<div id="ssl_qr_code_target"></div>
		</div>

		<!-- Social Share Block -->
		<div style="margin-bottom: 20px; border-top: 1px solid var(--ssl-gray-100); padding-top: 15px;">
			<p style="margin-top: 0; margin-bottom: 10px; font-size: 12px; font-weight: 600; color: var(--ssl-gray-600);"><?php esc_html_e( 'Share Short Link:', 'shrikant-short-links' ); ?></p>
			<div class="ssl-flex-align-center" style="justify-content: center; gap: 8px; flex-wrap: wrap;">
				<a href="#" id="ssl_share_whatsapp" target="_blank" class="ssl-share-btn ssl-share-whatsapp" title="<?php esc_attr_e( 'Share via WhatsApp', 'shrikant-short-links' ); ?>">
					<span class="dashicons dashicons-share" style="color: #ffffff; font-size: 14px; width: 14px; height: 14px; line-height: 1;"></span>
					WhatsApp
				</a>
				<a href="#" id="ssl_share_twitter" target="_blank" class="ssl-share-btn ssl-share-twitter" title="<?php esc_attr_e( 'Share via Twitter / X', 'shrikant-short-links' ); ?>">
					<span class="dashicons dashicons-twitter" style="color: #ffffff; font-size: 14px; width: 14px; height: 14px; line-height: 1;"></span>
					Twitter / X
				</a>
				<a href="#" id="ssl_share_facebook" target="_blank" class="ssl-share-btn ssl-share-facebook" title="<?php esc_attr_e( 'Share via Facebook', 'shrikant-short-links' ); ?>">
					<span class="dashicons dashicons-facebook" style="color: #ffffff; font-size: 14px; width: 14px; height: 14px; line-height: 1;"></span>
					Facebook
				</a>
			</div>
		</div>
		
		<div class="ssl-flex-col" style="gap: 8px;">
			<button id="ssl_qr_download" class="ssl-btn ssl-btn-primary ssl-w-100 ssl-flex-align-center" style="justify-content: center; gap: 8px;">
				<span class="dashicons dashicons-download" style="font-size: 16px; margin-top: 2px;"></span>
				<?php esc_html_e( 'Download PNG', 'shrikant-short-links' ); ?>
			</button>
			<button id="ssl_qr_close_btn" class="ssl-btn ssl-btn-secondary ssl-w-100"><?php esc_html_e( 'Close', 'shrikant-short-links' ); ?></button>
		</div>
	</div>
</div>
