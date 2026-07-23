<?php
/**
 * Template for Bulk Generator Screen.
 *
 * @package    Shrikant_Short_Links
 * @subpackage Shrikant_Short_Links/templates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Retrieve public post types
$shrikant_short_links_post_types = get_post_types( array( 'public' => true ), 'objects' );
?>

<div class="wrap ssl-admin-wrap">
	<div class="ssl-header">
		<div class="ssl-flex-between">
			<div>
				<h1><?php esc_html_e( 'Bulk Short Link Generator', 'shrikant-short-links' ); ?></h1>
				<p class="description"><?php esc_html_e( 'Quickly generate short URLs for multiple posts or pages in batch sessions.', 'shrikant-short-links' ); ?></p>
			</div>
			<div class="ssl-header-actions">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=shrikant-short-links' ) ); ?>" class="ssl-btn ssl-btn-secondary ssl-btn-header-back">
					<span class="dashicons dashicons-arrow-left-alt ssl-mr-5" style="font-size: 16px; line-height: 1.3;"></span>
					<?php esc_html_e( 'Back to Dashboard', 'shrikant-short-links' ); ?>
				</a>
			</div>
		</div>
	</div>

	<div class="ssl-card ssl-max-320 ssl-mt-20 ssl-p-30" style="max-width: 680px;">
		<form id="ssl-bulk-form">
			<div class="ssl-form-group">
				<label for="ssl_bulk_post_type">
					<?php esc_html_e( 'Select Post Type', 'shrikant-short-links' ); ?>
					<span class="ssl-tooltip">
						<span class="dashicons dashicons-editor-help ssl-tooltip-icon"></span>
						<span class="ssl-tooltip-text"><?php esc_html_e( 'Select the WordPress post type (Posts, Pages, or custom elements) to generate links for.', 'shrikant-short-links' ); ?></span>
					</span>
				</label>
				<select id="ssl_bulk_post_type" class="ssl-input ssl-max-320 ssl-h-42">
					<?php foreach ( $shrikant_short_links_post_types as $type ) : ?>
						<option value="<?php echo esc_attr( $type->name ); ?>">
							<?php echo esc_html( $type->label ); ?>
						</option>
					<?php endforeach; ?>
				</select>
				<p class="ssl-help-text"><?php esc_html_e( 'Generate links for all published posts of this type.', 'shrikant-short-links' ); ?></p>
			</div>

			<div class="ssl-form-group">
				<label class="ssl-mb-12-block">
					<?php esc_html_e( 'Slug Generation Rule', 'shrikant-short-links' ); ?>
					<span class="ssl-tooltip">
						<span class="dashicons dashicons-editor-help ssl-tooltip-icon"></span>
						<span class="ssl-tooltip-text"><?php esc_html_e( 'Title-based slug creates descriptive URLs (e.g. /my-post-title). Random hash generates compact, unique URLs (e.g. /a1b2c).', 'shrikant-short-links' ); ?></span>
					</span>
				</label>
				<div class="ssl-flex-col ssl-gap-10">
					<label class="ssl-choice-card">
						<input type="radio" name="ssl_slug_rule" value="random" checked class="ssl-mt-3" /> 
						<div>
							<strong><?php esc_html_e( 'Random 5-character slug', 'shrikant-short-links' ); ?></strong>
							<span style="display: block; font-size: 12px; color: var(--ssl-gray-500); margin-top: 3px;"><?php esc_html_e( 'Generates unique shorter links automatically (e.g. /a1b2c). Safe against conflicts.', 'shrikant-short-links' ); ?></span>
						</div>
					</label>
					<label class="ssl-choice-card">
						<input type="radio" name="ssl_slug_rule" value="post_slug" class="ssl-mt-3" /> 
						<div>
							<strong><?php esc_html_e( 'Use Post Slug', 'shrikant-short-links' ); ?></strong>
							<span style="display: block; font-size: 12px; color: var(--ssl-gray-500); margin-top: 3px;"><?php esc_html_e( 'Copies post titles slug directly (e.g. /my-post-title). Good for SEO matches.', 'shrikant-short-links' ); ?></span>
						</div>
					</label>
				</div>
			</div>

			<div class="ssl-form-group">
				<label class="ssl-mb-12-block">
					<?php esc_html_e( 'Conflict Handling', 'shrikant-short-links' ); ?>
					<span class="ssl-tooltip">
						<span class="dashicons dashicons-editor-help ssl-tooltip-icon"></span>
						<span class="ssl-tooltip-text"><?php esc_html_e( '"Skip" will preserve existing links. "Overwrite" will force recreate slugs or update target paths.', 'shrikant-short-links' ); ?></span>
					</span>
				</label>
				<div class="ssl-flex-col ssl-gap-10">
					<label class="ssl-choice-card">
						<input type="radio" name="ssl_conflict_handling" value="skip" checked class="ssl-mt-3" /> 
						<div>
							<strong><?php esc_html_e( 'Skip existing links', 'shrikant-short-links' ); ?></strong>
							<span style="display: block; font-size: 12px; color: var(--ssl-gray-500); margin-top: 3px;"><?php esc_html_e( 'Recommended. Preserves old short URL configs if they were already created.', 'shrikant-short-links' ); ?></span>
						</div>
					</label>
					<label class="ssl-choice-card">
						<input type="radio" name="ssl_conflict_handling" value="overwrite" class="ssl-mt-3" /> 
						<div>
							<strong class="ssl-color-danger"><?php esc_html_e( 'Overwrite and Recreate Slugs', 'shrikant-short-links' ); ?></strong>
							<span style="display: block; font-size: 12px; color: var(--ssl-gray-500); margin-top: 3px;"><?php esc_html_e( 'Warning: Replaces and overwrites existing configurations. Ideal for resetting URLs.', 'shrikant-short-links' ); ?></span>
						</div>
					</label>
				</div>
			</div>

			<div class="ssl-form-group">
				<label for="ssl_bulk_redirect_type">
					<?php esc_html_e( 'Redirect Type', 'shrikant-short-links' ); ?>
					<span class="ssl-tooltip">
						<span class="dashicons dashicons-editor-help ssl-tooltip-icon"></span>
						<span class="ssl-tooltip-text"><?php esc_html_e( 'Select the default redirect type (301 Permanent or 302 Temporary) to set on all newly generated links.', 'shrikant-short-links' ); ?></span>
					</span>
				</label>
				<select id="ssl_bulk_redirect_type" class="ssl-input ssl-max-320 ssl-h-42">
					<?php foreach ( shrikant_short_links_get_redirect_types() as $shrikant_short_links_code => $shrikant_short_links_label ) : ?>
						<option value="<?php echo esc_attr( $shrikant_short_links_code ); ?>">
							<?php echo esc_html( $shrikant_short_links_label ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="ssl-form-actions ssl-border-top ssl-pt-15" style="margin-top: 35px;">
				<button type="submit" id="ssl_bulk_start" class="ssl-btn ssl-btn-primary ssl-padding-12-30 ssl-flex-align-center ssl-gap-10">
					<span class="dashicons dashicons-image-rotate" style="font-size: 18px; margin-top: 2px;"></span>
					<?php esc_html_e( 'Start Bulk Generation', 'shrikant-short-links' ); ?>
				</button>
			</div>
		</form>

		<!-- Progress Indicator -->
		<div id="ssl-bulk-progress-container" class="ssl-border-top ssl-pt-15" style="display: none; margin-top: 30px;">
			<h3 id="ssl-bulk-progress-title" class="ssl-font-size-13-bold ssl-color-gray-700" style="margin: 0 0 12px 0;">
				<?php esc_html_e( 'Processing batch...', 'shrikant-short-links' ); ?>
			</h3>
			
			<div class="ssl-progress-bar">
				<div id="ssl-bulk-progress-fill" class="ssl-progress-fill"></div>
			</div>

			<div class="ssl-flex-between ssl-mt-10 ssl-font-size-13-bold ssl-color-gray-700">
				<span id="ssl-bulk-progress-status">0 / 0 posts processed</span>
				<span id="ssl-bulk-progress-percent">0%</span>
			</div>

			<!-- Premium Console Log Terminal -->
			<div id="ssl-bulk-progress-details" class="ssl-terminal-console">
			</div>
		</div>
	</div>
</div>
