<?php
/**
 * Template for Redirect Logs screen.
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
				<h1><?php esc_html_e( 'Redirect Logs', 'shrikant-short-links' ); ?></h1>
				<p class="description"><?php esc_html_e( 'Track visitor click streams, referrers, and system performance metrics.', 'shrikant-short-links' ); ?></p>
			</div>
			<?php if ( ! empty( $logs ) ) : ?>
				<div class="ssl-header-actions">
					<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=shrikant-short-links-logs&action=clear_logs' ), 'shrikant_short_links_clear_logs' ) ); ?>" class="ssl-btn ssl-btn-danger" onclick="return confirm('<?php esc_attr_e( 'Are you sure you want to delete all redirect logs? This cannot be undone.', 'shrikant-short-links' ); ?>');">
						<span class="dashicons dashicons-trash ssl-trash-icon"></span>
						<?php esc_html_e( 'Clear All Logs', 'shrikant-short-links' ); ?>
					</a>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<?php if ( 'cleared' === $shrikant_short_links_message ) : ?>
		<div class="ssl-alert ssl-alert-success">
			<p><?php esc_html_e( 'Redirect logs cleared successfully!', 'shrikant-short-links' ); ?></p>
		</div>
	<?php endif; ?>

	<div class="ssl-card">
		<div class="ssl-search-header" style="border: none;">
			<h2 style="margin: 0; font-size: 18px; font-weight: 700;"><?php esc_html_e( 'Click Stream Log', 'shrikant-short-links' ); ?></h2>
			
			<form method="get" action="" class="ssl-flex-gap-10">
				<input type="hidden" name="page" value="shrikant-short-links-logs" />
				<input type="search" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="<?php esc_attr_e( 'Search logs...', 'shrikant-short-links' ); ?>" class="ssl-input ssl-max-200" style="padding: 6px 10px;" />
				<button type="submit" class="ssl-btn ssl-btn-secondary" style="padding: 6px 12px;"><?php esc_html_e( 'Search', 'shrikant-short-links' ); ?></button>
			</form>
		</div>

		<div class="ssl-table-container">
			<table class="ssl-table">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Date & Time', 'shrikant-short-links' ); ?></th>
						<th><?php esc_html_e( 'Short URL', 'shrikant-short-links' ); ?></th>
						<th><?php esc_html_e( 'Target URL', 'shrikant-short-links' ); ?></th>
						<th><?php esc_html_e( 'Referrer', 'shrikant-short-links' ); ?></th>
						<th><?php esc_html_e( 'IP Address', 'shrikant-short-links' ); ?></th>
						<th><?php esc_html_e( 'User Agent', 'shrikant-short-links' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php if ( ! empty( $logs ) ) : ?>
						<?php foreach ( $logs as $shrikant_short_links_log ) : ?>
							<tr>
								<td class="ssl-font-size-13-bold ssl-color-gray-700">
									<?php echo esc_html( date_i18n( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), strtotime( $shrikant_short_links_log->created_at ) ) ); ?>
								</td>
								<td>
									<?php if ( ! empty( $shrikant_short_links_log->slug ) ) : ?>
										<a href="<?php echo esc_url( shrikant_short_links_get_short_url( $shrikant_short_links_log->slug ) ); ?>" target="_blank" style="font-weight: 600; text-decoration: none; color: var(--ssl-primary);">
											/<?php echo esc_html( $shrikant_short_links_log->slug ); ?>
										</a>
									<?php else : ?>
										<span class="ssl-font-size-13 ssl-color-gray-500" style="font-style: italic;"><?php esc_html_e( 'Deleted link', 'shrikant-short-links' ); ?></span>
									<?php endif; ?>
								</td>
								<td class="ssl-max-250 ssl-word-break-all ssl-font-size-13">
									<?php if ( ! empty( $shrikant_short_links_log->target_url ) ) : ?>
										<a href="<?php echo esc_url( $shrikant_short_links_log->target_url ); ?>" target="_blank" style="color: var(--ssl-gray-700); text-decoration: none;">
											<?php echo esc_html( wp_trim_words( $shrikant_short_links_log->target_url, 8, '...' ) ); ?>
										</a>
									<?php else : ?>
										<span class="ssl-color-gray-500">-</span>
									<?php endif; ?>
								</td>
								<td class="ssl-max-200 ssl-word-break-all ssl-font-size-13">
									<?php if ( ! empty( $shrikant_short_links_log->referrer ) ) : ?>
										<a href="<?php echo esc_url( $shrikant_short_links_log->referrer ); ?>" target="_blank" style="color: var(--ssl-gray-700); text-decoration: none;">
											<?php echo esc_html( wp_trim_words( $shrikant_short_links_log->referrer, 8, '...' ) ); ?>
										</a>
									<?php else : ?>
										<span class="ssl-color-gray-500" style="font-style: italic;"><?php esc_html_e( 'Direct', 'shrikant-short-links' ); ?></span>
									<?php endif; ?>
								</td>
								<td class="ssl-font-monospace ssl-font-size-13 ssl-color-gray-700">
									<?php echo esc_html( $shrikant_short_links_log->ip_address ); ?>
								</td>
								<td class="ssl-max-250 ssl-word-break-all ssl-font-size-12 ssl-color-gray-500" title="<?php echo esc_attr( $shrikant_short_links_log->user_agent ); ?>">
									<?php echo esc_html( wp_trim_words( $shrikant_short_links_log->user_agent, 10, '...' ) ); ?>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else : ?>
						<tr>
							<td colspan="6" class="ssl-color-gray-500" style="text-align: center; padding: 30px;">
								<?php esc_html_e( 'No redirect logs recorded yet.', 'shrikant-short-links' ); ?>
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
</div>
