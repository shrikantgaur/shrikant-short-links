<?php
/**
 * Admin interface and settings pages controller.
 *
 * @package    Shrikant_Short_Links
 * @subpackage Shrikant_Short_Links/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Shrikant_Short_Links_Admin {

	/**
	 * Add plugin menu pages in WordPress Admin.
	 */
	public function add_plugin_admin_menu() {
		add_menu_page(
			__( 'Short Links', 'shrikant-short-links' ),
			__( 'Short Links', 'shrikant-short-links' ),
			'manage_options',
			'shrikant-short-links',
			array( $this, 'render_dashboard_page' ),
			'dashicons-admin-links',
			30
		);

		add_submenu_page(
			'shrikant-short-links',
			__( 'Dashboard', 'shrikant-short-links' ),
			__( 'Dashboard', 'shrikant-short-links' ),
			'manage_options',
			'shrikant-short-links',
			array( $this, 'render_dashboard_page' )
		);

		add_submenu_page(
			'shrikant-short-links',
			__( 'Add New', 'shrikant-short-links' ),
			__( 'Add New', 'shrikant-short-links' ),
			'manage_options',
			'shrikant-short-links-add',
			array( $this, 'render_add_page' )
		);

		add_submenu_page(
			'shrikant-short-links',
			__( 'Bulk Generator', 'shrikant-short-links' ),
			__( 'Bulk Generator', 'shrikant-short-links' ),
			'manage_options',
			'shrikant-short-links-bulk',
			array( $this, 'render_bulk_generator_page' )
		);

		add_submenu_page(
			'shrikant-short-links',
			__( 'Analytics', 'shrikant-short-links' ),
			__( 'Analytics', 'shrikant-short-links' ),
			'manage_options',
			'shrikant-short-links-analytics',
			array( $this, 'render_analytics_page' )
		);

		add_submenu_page(
			'shrikant-short-links',
			__( 'Redirect Logs', 'shrikant-short-links' ),
			__( 'Redirect Logs', 'shrikant-short-links' ),
			'manage_options',
			'shrikant-short-links-logs',
			array( $this, 'render_redirect_logs_page' )
		);

		add_submenu_page(
			'shrikant-short-links',
			__( 'Settings', 'shrikant-short-links' ),
			__( 'Settings', 'shrikant-short-links' ),
			'manage_options',
			'shrikant-short-links-settings',
			array( $this, 'render_settings_page' )
		);

		add_submenu_page(
			'shrikant-short-links',
			__( 'Export Links', 'shrikant-short-links' ),
			__( 'Export Links', 'shrikant-short-links' ),
			'manage_options',
			'shrikant-short-links-export',
			array( $this, 'render_export_page' )
		);
	}

	/**
	 * Enqueue stylesheet in admin.
	 */
	public function enqueue_styles( $hook ) {
		// Only load style on our plugin pages and post edit screens
		if ( false === strpos( $hook, 'shrikant-short-links' ) && 'post.php' !== $hook && 'post-new.php' !== $hook ) {
			return;
		}

		wp_enqueue_style(
			'shrikant-short-links-admin-style',
			SHRIKANT_SHORT_LINKS_URL . 'admin/css/admin-style.css',
			array(),
			time(),
			'all'
		);
	}

	/**
	 * Enqueue scripts in admin.
	 */
	public function enqueue_scripts( $hook ) {
		// Only load scripts on our plugin pages and post edit screens
		if ( false === strpos( $hook, 'shrikant-short-links' ) && 'post.php' !== $hook && 'post-new.php' !== $hook ) {
			return;
		}

		// Enqueue libraries
		wp_enqueue_script(
			'shrikant-short-links-qrcode-lib',
			SHRIKANT_SHORT_LINKS_URL . 'admin/js/qrcode.min.js',
			array(),
			SHRIKANT_SHORT_LINKS_VERSION,
			true
		);

		if ( false !== strpos( $hook, 'shrikant-short-links' ) ) {
			wp_enqueue_script(
				'shrikant-short-links-chartjs-lib',
				SHRIKANT_SHORT_LINKS_URL . 'admin/js/chart.min.js',
				array(),
				SHRIKANT_SHORT_LINKS_VERSION,
				true
			);
		}

		wp_enqueue_script(
			'shrikant-short-links-admin-script',
			SHRIKANT_SHORT_LINKS_URL . 'admin/js/admin-script.js',
			array( 'jquery', 'shrikant-short-links-qrcode-lib' ),
			time(),
			true
		);

		// Localize script variables
		wp_localize_script(
			'shrikant-short-links-admin-script',
			'shrikant_short_links_admin',
			array(
				'ajax_url' => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'shrikant_short_links_admin_nonce' ),
				'copied'   => __( 'Copied!', 'shrikant-short-links' ),
				'error'    => __( 'Error generating slug.', 'shrikant-short-links' ),
			)
		);
	}

	/**
	 * Render Dashboard screen.
	 */
	public function render_dashboard_page() {
		// Process delete action if requested
		if ( isset( $_GET['action'] ) && 'delete' === $_GET['action'] && isset( $_GET['id'] ) ) {
			$ssl_link_id = intval( wp_unslash( $_GET['id'] ) );
			check_admin_referer( 'shrikant_short_links_delete_link_' . $ssl_link_id );

			Shrikant_Short_Links_Shortlink::delete( $ssl_link_id );

			wp_safe_redirect( admin_url( 'admin.php?page=shrikant-short-links&message=deleted' ) );
			exit;
		}

		// Retrieve search keyword and pagination
		$search = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
		$paged  = isset( $_GET['paged'] ) ? max( 1, intval( $_GET['paged'] ) ) : 1;
		$limit  = 15;
		$offset = ( $paged - 1 ) * $limit;

		$shortlinks = Shrikant_Short_Links_Shortlink::get_all( $limit, $offset, $search );
		$total_items = Shrikant_Short_Links_Shortlink::get_count( $search );
		$total_pages = ceil( $total_items / $limit );

		// Stats
		global $wpdb;
		$table = Shrikant_Short_Links_Shortlink::get_table_name();
		// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, PluginCheck.Security.DirectDB.UnescapedDBParameter
		$stats = array(
			'total'  => $wpdb->get_var( "SELECT COUNT(*) FROM $table" ),
			'clicks' => $wpdb->get_var( "SELECT SUM(clicks) FROM $table" ),
			'301'    => $wpdb->get_var( "SELECT COUNT(*) FROM $table WHERE redirect_type = '301'" ),
			'302'    => $wpdb->get_var( "SELECT COUNT(*) FROM $table WHERE redirect_type = '302'" ),
		);
		// phpcs:enable

		include SHRIKANT_SHORT_LINKS_PATH . 'templates/admin-dashboard.php';
	}

	/**
	 * Render Add/Edit link page.
	 */
	public function render_add_page() {
		$error = '';
		$success = '';
		
		$id = isset( $_GET['id'] ) ? intval( $_GET['id'] ) : 0;
		$is_edit = ( $id > 0 );
		
		$link_data = array(
			'slug'             => '',
			'target_url'       => '',
			'redirect_type'    => get_option( 'shrikant_short_links_default_redirect_type', '301' ),
			'password'         => '',
			'expiry_date'      => '',
			'max_clicks'       => '',
			'ab_target_url'    => '',
			'ab_split_percent' => 50,
			'utm_source'       => '',
			'utm_medium'       => '',
			'utm_campaign'     => '',
			'utm_term'         => '',
			'utm_content'      => '',
		);

		if ( $is_edit ) {
			$existing = Shrikant_Short_Links_Shortlink::get_by_id( $id );
			if ( $existing ) {
				$link_data['slug']             = $existing->slug;
				$link_data['target_url']       = $existing->target_url;
				$link_data['redirect_type']    = $existing->redirect_type;
				$link_data['password']         = ! empty( $existing->password ) ? 'HAS_PASSWORD_SET' : '';
				$link_data['expiry_date']      = $existing->expiry_date;
				$link_data['max_clicks']       = $existing->max_clicks;
				$link_data['ab_target_url']    = $existing->ab_target_url;
				$link_data['ab_split_percent'] = $existing->ab_split_percent;
				$link_data['utm_source']       = $existing->utm_source;
				$link_data['utm_medium']       = $existing->utm_medium;
				$link_data['utm_campaign']     = $existing->utm_campaign;
				$link_data['utm_term']         = $existing->utm_term;
				$link_data['utm_content']      = $existing->utm_content;
			} else {
				wp_die( esc_html__( 'Link not found.', 'shrikant-short-links' ) );
			}
		}

		// Handle Form Submission
		if ( isset( $_POST['submit_shortlink'] ) ) {
			check_admin_referer( 'shrikant_short_links_save_link' );

			$slug          = isset( $_POST['slug'] ) ? shrikant_short_links_sanitize_slug( sanitize_text_field( wp_unslash( $_POST['slug'] ) ) ) : '';
			$target_url    = isset( $_POST['target_url'] ) ? shrikant_short_links_validate_url( esc_url_raw( wp_unslash( $_POST['target_url'] ) ) ) : '';
			$redirect_type = isset( $_POST['redirect_type'] ) && in_array( $_POST['redirect_type'], array( '301', '302' ) ) ? sanitize_text_field( wp_unslash( $_POST['redirect_type'] ) ) : '301';

			if ( empty( $slug ) ) {
				$error = __( 'Please enter a valid slug.', 'shrikant-short-links' );
			} elseif ( empty( $target_url ) ) {
				$error = __( 'Please enter a valid target URL.', 'shrikant-short-links' );
			} else {
				$password = isset( $_POST['password'] ) ? sanitize_text_field( wp_unslash( $_POST['password'] ) ) : '';
				$remove_password = isset( $_POST['remove_password'] ) ? true : false;
				$expiry_date = isset( $_POST['expiry_date'] ) ? sanitize_text_field( wp_unslash( $_POST['expiry_date'] ) ) : '';
				$max_clicks = isset( $_POST['max_clicks'] ) && $_POST['max_clicks'] !== '' ? intval( wp_unslash( $_POST['max_clicks'] ) ) : '';
				$ab_target_url = isset( $_POST['ab_target_url'] ) ? shrikant_short_links_validate_url( esc_url_raw( wp_unslash( $_POST['ab_target_url'] ) ) ) : '';
				$ab_split_percent = isset( $_POST['ab_split_percent'] ) ? intval( wp_unslash( $_POST['ab_split_percent'] ) ) : 50;

				$utm_source = isset( $_POST['utm_source'] ) ? sanitize_text_field( wp_unslash( $_POST['utm_source'] ) ) : '';
				$utm_medium = isset( $_POST['utm_medium'] ) ? sanitize_text_field( wp_unslash( $_POST['utm_medium'] ) ) : '';
				$utm_campaign = isset( $_POST['utm_campaign'] ) ? sanitize_text_field( wp_unslash( $_POST['utm_campaign'] ) ) : '';
				$utm_term = isset( $_POST['utm_term'] ) ? sanitize_text_field( wp_unslash( $_POST['utm_term'] ) ) : '';
				$utm_content = isset( $_POST['utm_content'] ) ? sanitize_text_field( wp_unslash( $_POST['utm_content'] ) ) : '';

				$data = array(
					'slug'             => $slug,
					'target_url'       => $target_url,
					'redirect_type'    => $redirect_type,
					'expiry_date'      => $expiry_date ? $expiry_date : null,
					'max_clicks'       => $max_clicks !== '' ? $max_clicks : null,
					'ab_target_url'    => $ab_target_url ? $ab_target_url : null,
					'ab_split_percent' => $ab_split_percent,
					'utm_source'       => $utm_source ? $utm_source : null,
					'utm_medium'       => $utm_medium ? $utm_medium : null,
					'utm_campaign'     => $utm_campaign ? $utm_campaign : null,
					'utm_term'         => $utm_term ? $utm_term : null,
					'utm_content'      => $utm_content ? $utm_content : null,
				);

				if ( $remove_password ) {
					$data['password'] = 'CLEAR_PASSWORD';
				} elseif ( ! empty( $password ) && $password !== 'HAS_PASSWORD_SET' ) {
					$data['password'] = $password;
				}

				if ( $is_edit ) {
					$updated = Shrikant_Short_Links_Shortlink::update( $id, $data );
					if ( $updated ) {
						$success = __( 'Short link updated successfully!', 'shrikant-short-links' );
						// Refresh local data
						$link_data['slug']             = $slug;
						$link_data['target_url']       = $target_url;
						$link_data['redirect_type']    = $redirect_type;
						$link_data['password']         = $remove_password ? '' : ( ! empty( $password ) ? 'HAS_PASSWORD_SET' : $link_data['password'] );
						$link_data['expiry_date']      = $expiry_date;
						$link_data['max_clicks']       = $max_clicks;
						$link_data['ab_target_url']    = $ab_target_url;
						$link_data['ab_split_percent'] = $ab_split_percent;
						$link_data['utm_source']       = $utm_source;
						$link_data['utm_medium']       = $utm_medium;
						$link_data['utm_campaign']     = $utm_campaign;
						$link_data['utm_term']         = $utm_term;
						$link_data['utm_content']      = $utm_content;
					} else {
						$error = __( 'Slug already in use or configuration is invalid.', 'shrikant-short-links' );
					}
				} else {
					$new_id = Shrikant_Short_Links_Shortlink::create( $data );
					if ( $new_id ) {
						wp_safe_redirect( admin_url( 'admin.php?page=shrikant-short-links&message=created' ) );
						exit;
					} else {
						$error = __( 'Error creating short link. The slug may already be in use.', 'shrikant-short-links' );
					}
				}
			}
		}

		include SHRIKANT_SHORT_LINKS_PATH . 'templates/admin-add-link.php';
	}

	/**
	 * Render Export Links page.
	 */
	public function render_export_page() {
		include SHRIKANT_SHORT_LINKS_PATH . 'templates/admin-export.php';
	}

	/**
	 * Render Settings page.
	 */
	public function render_settings_page() {
		$success = false;

		if ( isset( $_POST['submit_shrikant_short_links_settings'] ) ) {
			check_admin_referer( 'shrikant_short_links_save_settings' );

			$default_redirect = isset( $_POST['default_redirect'] ) && in_array( $_POST['default_redirect'], array( '301', '302' ) ) ? sanitize_text_field( wp_unslash( $_POST['default_redirect'] ) ) : '301';
			update_option( 'shrikant_short_links_default_redirect_type', $default_redirect );

			$anonymize_ips = isset( $_POST['anonymize_ips'] ) ? '1' : '0';
			update_option( 'shrikant_short_links_anonymize_ips', $anonymize_ips );

			$log_pruning_days = isset( $_POST['log_pruning_days'] ) ? intval( $_POST['log_pruning_days'] ) : 30;
			update_option( 'shrikant_short_links_log_pruning_days', $log_pruning_days );

			$success = true;
		}

		$default_redirect = get_option( 'shrikant_short_links_default_redirect_type', '301' );
		$anonymize_ips    = get_option( 'shrikant_short_links_anonymize_ips', '1' );
		$log_pruning_days = get_option( 'shrikant_short_links_log_pruning_days', '30' );

		?>
		<div class="wrap ssl-admin-wrap">
			<div class="ssl-header">
				<h1><?php esc_html_e( 'Shrikant Short Links - Settings', 'shrikant-short-links' ); ?></h1>
				<p class="description"><?php esc_html_e( 'Configure default settings for your redirects.', 'shrikant-short-links' ); ?></p>
			</div>

			<?php if ( $success ) : ?>
				<div class="ssl-alert ssl-alert-success">
					<p><?php esc_html_e( 'Settings saved successfully!', 'shrikant-short-links' ); ?></p>
				</div>
			<?php endif; ?>

			<form method="post" action="" class="ssl-card" style="margin-top: 20px; max-width: 680px; padding: 30px;">
				<?php wp_nonce_field( 'shrikant_short_links_save_settings' ); ?>
				
				<div class="ssl-form-group">
					<label for="default_redirect">
						<?php esc_html_e( 'Default Redirect Type', 'shrikant-short-links' ); ?>
						<span class="ssl-tooltip">
							<span class="dashicons dashicons-editor-help" style="font-size: 15px; width: 15px; height: 15px;"></span>
							<span class="ssl-tooltip-text"><?php esc_html_e( 'The default redirection status code (301 or 302) pre-selected when creating any new short link.', 'shrikant-short-links' ); ?></span>
						</span>
					</label>
					<select name="default_redirect" id="default_redirect" class="ssl-input" style="max-width: 320px; height: 42px;">
						<option value="301" <?php selected( $default_redirect, '301' ); ?>><?php esc_html_e( '301 Permanent Redirect', 'shrikant-short-links' ); ?></option>
						<option value="302" <?php selected( $default_redirect, '302' ); ?>><?php esc_html_e( '302 Temporary Redirect', 'shrikant-short-links' ); ?></option>
					</select>
					<p class="ssl-help-text"><?php esc_html_e( 'This redirect type will be selected by default when creating new short links.', 'shrikant-short-links' ); ?></p>
				</div>

				<div class="ssl-form-group">
					<label>
						<?php esc_html_e( 'GDPR Privacy Setting', 'shrikant-short-links' ); ?>
						<span class="ssl-tooltip">
							<span class="dashicons dashicons-editor-help" style="font-size: 15px; width: 15px; height: 15px;"></span>
							<span class="ssl-tooltip-text"><?php esc_html_e( 'When enabled, visitor IP addresses are masked (e.g. 192.168.1.123 becomes 192.168.1.0) before being logged into the database.', 'shrikant-short-links' ); ?></span>
						</span>
					</label>
					<label style="font-weight: normal; display: flex; align-items: flex-start; gap: 10px; background: var(--ssl-gray-50); border: 1px solid var(--ssl-gray-200); padding: 14px 18px; border-radius: var(--ssl-radius-sm); cursor: pointer; transition: background 0.2s; margin-top: 8px;">
						<input type="checkbox" name="anonymize_ips" value="1" <?php checked( $anonymize_ips, '1' ); ?> style="margin-top: 4px;" />
						<div>
							<strong><?php esc_html_e( 'Anonymize IP Addresses', 'shrikant-short-links' ); ?></strong>
							<span style="display: block; font-size: 12px; color: var(--ssl-gray-500); margin-top: 3px;"><?php esc_html_e( 'Mask client IP addresses (e.g. 192.168.1.123 -> 192.168.1.0) before saving them to the database to comply with GDPR privacy guidelines.', 'shrikant-short-links' ); ?></span>
						</div>
					</label>
				</div>

				<div class="ssl-form-group">
					<label for="log_pruning_days">
						<?php esc_html_e( 'Logs Retention Period', 'shrikant-short-links' ); ?>
						<span class="ssl-tooltip">
							<span class="dashicons dashicons-editor-help" style="font-size: 15px; width: 15px; height: 15px;"></span>
							<span class="ssl-tooltip-text"><?php esc_html_e( 'Determines how long access logs are stored in the database. Older log rows will be pruned automatically.', 'shrikant-short-links' ); ?></span>
						</span>
					</label>
					<select name="log_pruning_days" id="log_pruning_days" class="ssl-input" style="max-width: 320px; height: 42px;">
						<option value="0" <?php selected( $log_pruning_days, 0 ); ?>><?php esc_html_e( 'Keep Forever', 'shrikant-short-links' ); ?></option>
						<option value="7" <?php selected( $log_pruning_days, 7 ); ?>><?php esc_html_e( '7 Days', 'shrikant-short-links' ); ?></option>
						<option value="30" <?php selected( $log_pruning_days, 30 ); ?>><?php esc_html_e( '30 Days', 'shrikant-short-links' ); ?></option>
						<option value="90" <?php selected( $log_pruning_days, 90 ); ?>><?php esc_html_e( '90 Days', 'shrikant-short-links' ); ?></option>
						<option value="180" <?php selected( $log_pruning_days, 180 ); ?>><?php esc_html_e( '180 Days', 'shrikant-short-links' ); ?></option>
						<option value="365" <?php selected( $log_pruning_days, 365 ); ?>><?php esc_html_e( '365 Days', 'shrikant-short-links' ); ?></option>
					</select>
					<p class="ssl-help-text"><?php esc_html_e( 'Logs older than this value will be automatically pruned to keep your database clean.', 'shrikant-short-links' ); ?></p>
				</div>

				<div class="ssl-form-actions" style="margin-top: 35px; border-top: 1px solid var(--ssl-gray-100); padding-top: 25px;">
					<button type="submit" name="submit_shrikant_short_links_settings" class="ssl-btn ssl-btn-primary" style="padding: 12px 30px; font-weight: 600;">
						<?php esc_html_e( 'Save Settings', 'shrikant-short-links' ); ?>
					</button>
				</div>
			</form>
		</div>
		<?php
	}

	/**
	 * Register Metabox for Posts/Pages/CPTs.
	 */
	public function add_shortlink_metabox() {
		// Add metabox to posts, pages, and any public custom post types
		$post_types = get_post_types( array( 'public' => true ), 'names' );
		
		foreach ( $post_types as $post_type ) {
			add_meta_box(
				'shrikant_short_links_shortlink_metabox',
				__( 'Short Link Manager', 'shrikant-short-links' ),
				array( $this, 'render_shortlink_metabox' ),
				$post_type,
				'side',
				'high'
			);
		}
	}

	/**
	 * Render the Metabox content.
	 */
	public function render_shortlink_metabox( $post ) {
		// Nonce for verification
		wp_nonce_field( 'shrikant_short_links_save_metabox', 'shrikant_short_links_metabox_nonce' );

		// Check if a short link already exists for this post
		$shortlink = Shrikant_Short_Links_Shortlink::get_by_post_id( $post->ID );
		
		$slug          = $shortlink ? $shortlink->slug : '';

		// Auto-generate slug if brand new post
		if ( empty( $slug ) && 'auto-draft' === $post->post_status ) {
			$available = false;
			$attempts = 0;
			while ( ! $available && $attempts < 10 ) {
				$generated_slug = $this->generate_random_slug( 5 );
				if ( Shrikant_Short_Links_Shortlink::is_slug_available( $generated_slug ) ) {
					$slug = $generated_slug;
					$available = true;
				}
				$attempts++;
			}
		}
		
		$redirect_type = $shortlink ? $shortlink->redirect_type : get_option( 'shrikant_short_links_default_redirect_type', '301' );

		include SHRIKANT_SHORT_LINKS_PATH . 'templates/metabox-shortlink.php';
	}

	/**
	 * Save shortlink data via post editor save_post hook.
	 */
	public function save_shortlink_metabox( $post_id ) {
		// Check nonce
		if ( ! isset( $_POST['shrikant_short_links_metabox_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['shrikant_short_links_metabox_nonce'] ) ), 'shrikant_short_links_save_metabox' ) ) {
			return;
		}

		// Avoid autosave
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		// Check capability
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$slug          = isset( $_POST['shrikant_short_links_post_slug'] ) ? shrikant_short_links_sanitize_slug( sanitize_text_field( wp_unslash( $_POST['shrikant_short_links_post_slug'] ) ) ) : '';
		$redirect_type = isset( $_POST['shrikant_short_links_post_redirect_type'] ) && in_array( $_POST['shrikant_short_links_post_redirect_type'], array( '301', '302' ) ) ? sanitize_text_field( wp_unslash( $_POST['shrikant_short_links_post_redirect_type'] ) ) : '301';
		$target_url    = get_permalink( $post_id );

		$existing = Shrikant_Short_Links_Shortlink::get_by_post_id( $post_id );

		// If input slug is empty, delete existing mapping if it existed
		if ( empty( $slug ) ) {
			if ( $existing ) {
				Shrikant_Short_Links_Shortlink::delete( $existing->id );
			}
			return;
		}

		$data = array(
			'post_id'       => $post_id,
			'slug'          => $slug,
			'target_url'    => $target_url,
			'redirect_type' => $redirect_type,
		);

		if ( $existing ) {
			// Update
			Shrikant_Short_Links_Shortlink::update( $existing->id, $data );
		} else {
			// Create
			Shrikant_Short_Links_Shortlink::create( $data );
		}
	}

	/**
	 * AJAX handler: check if a slug is available.
	 */
	public function ajax_check_slug_availability() {
		check_ajax_referer( 'shrikant_short_links_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'shrikant-short-links' ) ) );
		}

		$slug = isset( $_POST['slug'] ) ? shrikant_short_links_sanitize_slug( sanitize_text_field( wp_unslash( $_POST['slug'] ) ) ) : '';
		$exclude_id = isset( $_POST['exclude_id'] ) ? intval( wp_unslash( $_POST['exclude_id'] ) ) : 0;

		if ( empty( $slug ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid slug format.', 'shrikant-short-links' ) ) );
		}

		$is_available = Shrikant_Short_Links_Shortlink::is_slug_available( $slug, $exclude_id );

		if ( $is_available ) {
			wp_send_json_success( array( 'available' => true ) );
		} else {
			wp_send_json_error( array( 'available' => false, 'message' => __( 'Slug already in use or matches system reservation.', 'shrikant-short-links' ) ) );
		}
	}

	/**
	 * AJAX handler: generate a unique slug.
	 */
	public function ajax_generate_slug() {
		check_ajax_referer( 'shrikant_short_links_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'shrikant-short-links' ) ) );
		}

		$attempts = 0;
		$slug = '';
		$available = false;

		while ( ! $available && $attempts < 10 ) {
			$slug = $this->generate_random_slug( 5 );
			if ( Shrikant_Short_Links_Shortlink::is_slug_available( $slug ) ) {
				$available = true;
			}
			$attempts++;
		}

		if ( $available ) {
			wp_send_json_success( array( 'slug' => $slug ) );
		} else {
			wp_send_json_error( array( 'message' => __( 'Could not generate unique slug.', 'shrikant-short-links' ) ) );
		}
	}

	/**
	 * Helper: generate random slug.
	 */
	private function generate_random_slug( $length = 5 ) {
		$chars = 'abcdefghijklmnopqrstuvwxyz0123456789';
		$slug = '';
		$max = strlen( $chars ) - 1;
		for ( $i = 0; $i < $length; $i++ ) {
			$slug .= $chars[ wp_rand( 0, $max ) ];
		}
		return $slug;
	}

	/**
	 * Render Bulk Generator page.
	 */
	public function render_bulk_generator_page() {
		include SHRIKANT_SHORT_LINKS_PATH . 'templates/admin-bulk-generator.php';
	}

	/**
	 * Render Analytics page.
	 */
	public function render_analytics_page() {
		global $wpdb;
		$table_logs = $wpdb->prefix . 'shrikant_redirect_logs';
		$table_links = $wpdb->prefix . 'shrikant_short_links';

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$link_id = isset( $_GET['id'] ) ? intval( wp_unslash( $_GET['id'] ) ) : 0;
		$selected_link = null;

		if ( $link_id > 0 ) {
			$selected_link = Shrikant_Short_Links_Shortlink::get_by_id( $link_id );
			if ( ! $selected_link ) {
				wp_die( esc_html__( 'Link not found.', 'shrikant-short-links' ) );
			}
		}

		$where_clause = '';
		$prepare_params = array();
		if ( $link_id > 0 ) {
			$where_clause = ' WHERE link_id = %d';
			$prepare_params[] = $link_id;
		}

		// 1. Timeline stats (last 30 days)
		// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, PluginCheck.Security.DirectDB.UnescapedDBParameter
		$timeline_query = "SELECT DATE(created_at) as click_date, COUNT(*) as click_count FROM {$table_logs}";
		if ( $link_id > 0 ) {
			$timeline_query .= " WHERE link_id = %d AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
			$timeline_results = $wpdb->get_results( $wpdb->prepare( $timeline_query, $link_id ) );
		} else {
			$timeline_query .= " WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
			$timeline_results = $wpdb->get_results( $timeline_query );
		}
		// phpcs:enable

		// Format timeline results for Chart.js
		$timeline_labels = array();
		$timeline_data = array();
		$dates_map = array();
		foreach ( $timeline_results as $row ) {
			$dates_map[ $row->click_date ] = (int) $row->click_count;
		}

		// Fill in empty dates for last 30 days
		for ( $i = 29; $i >= 0; $i-- ) {
			$date = gmdate( 'Y-m-d', strtotime( "-$i days" ) );
			$timeline_labels[] = gmdate( 'M d', strtotime( $date ) );
			$timeline_data[] = isset( $dates_map[ $date ] ) ? $dates_map[ $date ] : 0;
		}

		// Helper to query grouped logs
		$get_grouped_stats = function( $column, $limit = 5 ) use ( $wpdb, $table_logs, $link_id ) {
			$where = '';
			$params = array();
			if ( $link_id > 0 ) {
				$where = ' WHERE link_id = %d';
				$params[] = $link_id;
			}
			// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, PluginCheck.Security.DirectDB.UnescapedDBParameter
			$query = "SELECT $column as name, COUNT(*) as count FROM $table_logs$where GROUP BY $column ORDER BY count DESC LIMIT %d";
			$params[] = $limit;
			$results = $wpdb->get_results( $wpdb->prepare( $query, $params ) );
			// phpcs:enable
			return $results;
		};

		// 2. Referrers
		$referrers = $get_grouped_stats( 'referrer', 10 );
		// 3. Device types
		$devices = $get_grouped_stats( 'device_type', 5 );
		// 4. Browser names
		$browsers = $get_grouped_stats( 'browser_name', 5 );
		// 5. OS names
		$os_names = $get_grouped_stats( 'os_name', 5 );

		// 6. Countries
		// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, PluginCheck.Security.DirectDB.UnescapedDBParameter
		$country_query = "SELECT country_code, country_name, COUNT(*) as count FROM $table_logs";
		if ( $link_id > 0 ) {
			$country_query .= " WHERE link_id = %d AND country_name IS NOT NULL GROUP BY country_code ORDER BY count DESC LIMIT 10";
			$countries = $wpdb->get_results( $wpdb->prepare( $country_query, $link_id ) );
		} else {
			$country_query .= " WHERE country_name IS NOT NULL GROUP BY country_code ORDER BY count DESC LIMIT 10";
			$countries = $wpdb->get_results( $country_query );
		}
		// phpcs:enable

		include SHRIKANT_SHORT_LINKS_PATH . 'templates/admin-analytics.php';
	}

	/**
	 * Render Redirect Logs page.
	 */
	public function render_redirect_logs_page() {
		// Clear logs action
		$ssl_action = isset( $_GET['action'] ) ? sanitize_text_field( wp_unslash( $_GET['action'] ) ) : '';
		if ( 'clear_logs' === $ssl_action ) {
			check_admin_referer( 'ssl_clear_logs' );
			global $wpdb;
			$table_logs = $wpdb->prefix . 'shrikant_redirect_logs';
			// phpcs:disable WordPress.DB.DirectDatabaseQuery.SchemaChange, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter
			$wpdb->query( "TRUNCATE TABLE {$table_logs}" );
			// phpcs:enable
			wp_safe_redirect( admin_url( 'admin.php?page=shrikant-short-links-logs&message=cleared' ) );
			exit;
		}

		global $wpdb;
		$table_logs = $wpdb->prefix . 'shrikant_redirect_logs';
		$table_links = $wpdb->prefix . 'shrikant_short_links';

		$paged  = isset( $_GET['paged'] ) ? max( 1, intval( $_GET['paged'] ) ) : 1;
		$limit  = 20;
		$offset = ( $paged - 1 ) * $limit;
		$search = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';

		$query = "SELECT l.*, s.slug, s.target_url FROM $table_logs l LEFT JOIN $table_links s ON l.link_id = s.id";
		$count_query = "SELECT COUNT(*) FROM $table_logs l LEFT JOIN $table_links s ON l.link_id = s.id";
		$params = array();

		if ( ! empty( $search ) ) {
			$query .= " WHERE s.slug LIKE %s OR l.ip_address LIKE %s OR l.user_agent LIKE %s";
			$count_query .= " WHERE s.slug LIKE %s OR l.ip_address LIKE %s OR l.user_agent LIKE %s";
			$like = '%' . $wpdb->esc_like( $search ) . '%';
			$params[] = $like;
			$params[] = $like;
			$params[] = $like;
		}

		$query .= " ORDER BY l.created_at DESC LIMIT %d OFFSET %d";
		$count_params = $params;
		$params[] = $limit;
		$params[] = $offset;

		// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, PluginCheck.Security.DirectDB.UnescapedDBParameter
		if ( ! empty( $params ) ) {
			$logs = $wpdb->get_results( $wpdb->prepare( $query, $params ) );
		} else {
			$logs = $wpdb->get_results( $query );
		}

		if ( ! empty( $count_params ) ) {
			$total_items = (int) $wpdb->get_var( $wpdb->prepare( $count_query, $count_params ) );
		} else {
			$total_items = (int) $wpdb->get_var( $count_query );
		}
		// phpcs:enable

		$total_pages = ceil( $total_items / $limit );

		include SHRIKANT_SHORT_LINKS_PATH . 'templates/admin-redirect-logs.php';
	}

	/**
	 * Handle CSV export action check.
	 */
	public function handle_csv_export_action() {
		if ( isset( $_GET['action'] ) && 'export_csv' === $_GET['action'] ) {
			if ( ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'shrikant_short_links_export_csv_nonce' ) ) {
				wp_die( esc_html__( 'Invalid security token.', 'shrikant-short-links' ) );
			}
			Shrikant_Short_Links_Export::export_csv();
		}

		if ( isset( $_POST['action'] ) && 'export_csv_by_date' === sanitize_text_field( wp_unslash( $_POST['action'] ) ) ) {
			if ( ! isset( $_POST['shrikant_short_links_export_date_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['shrikant_short_links_export_date_nonce'] ) ), 'shrikant_short_links_export_date_action' ) ) {
				wp_die( esc_html__( 'Invalid security token.', 'shrikant-short-links' ) );
			}

			$start_date = isset( $_POST['start_date'] ) ? sanitize_text_field( wp_unslash( $_POST['start_date'] ) ) : '';
			$end_date   = isset( $_POST['end_date'] ) ? sanitize_text_field( wp_unslash( $_POST['end_date'] ) ) : '';

			Shrikant_Short_Links_Export::export_csv_by_date( $start_date, $end_date );
		}
	}

	/**
	 * AJAX handler: bulk generate links.
	 */
	public function ajax_bulk_generate_links() {
		check_ajax_referer( 'shrikant_short_links_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'shrikant-short-links' ) ) );
		}

		$post_type         = isset( $_POST['post_type'] ) ? sanitize_key( wp_unslash( $_POST['post_type'] ) ) : 'post';
		$slug_rule         = isset( $_POST['slug_rule'] ) ? sanitize_key( wp_unslash( $_POST['slug_rule'] ) ) : 'random';
		$conflict_handling = isset( $_POST['conflict_handling'] ) ? sanitize_key( wp_unslash( $_POST['conflict_handling'] ) ) : 'skip';
		$redirect_type     = isset( $_POST['redirect_type'] ) && in_array( $_POST['redirect_type'], array( '301', '302' ) ) ? sanitize_text_field( wp_unslash( $_POST['redirect_type'] ) ) : '301';
		$offset            = isset( $_POST['offset'] ) ? intval( wp_unslash( $_POST['offset'] ) ) : 0;
		$limit             = 20;

		// Count total posts
		$total_query = new WP_Query( array(
			'post_type'      => $post_type,
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		) );
		$total_posts = $total_query->found_posts;

		// Fetch posts for this batch
		$posts = get_posts( array(
			'post_type'      => $post_type,
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'offset'         => $offset,
			'orderby'        => 'ID',
			'order'          => 'ASC',
		) );

		if ( empty( $posts ) ) {
			wp_send_json_success( array(
				'processed'   => 0,
				'total_posts' => $total_posts,
				'next_offset' => $offset,
				'done'        => true,
				'details'     => array( __( 'Finished. No more posts found.', 'shrikant-short-links' ) ),
			) );
		}

		$details = array();

		foreach ( $posts as $post ) {
			$target_url = get_permalink( $post->ID );
			$existing   = Shrikant_Short_Links_Shortlink::get_by_post_id( $post->ID );

			if ( $existing ) {
				if ( 'skip' === $conflict_handling ) {
					/* translators: 1: post title, 2: short link slug */
					$details[] = sprintf( __( 'Skipped "%1$s" (already has slug "/%2$s")', 'shrikant-short-links' ), $post->post_title, $existing->slug );
					continue;
				} else {
					Shrikant_Short_Links_Shortlink::delete( $existing->id );
				}
			}

			$slug = '';
			if ( 'post_slug' === $slug_rule ) {
				$slug = shrikant_short_links_sanitize_slug( $post->post_name );
				if ( empty( $slug ) ) {
					$slug = shrikant_short_links_sanitize_slug( $post->post_title );
				}
			}

			$available = Shrikant_Short_Links_Shortlink::is_slug_available( $slug );
			if ( empty( $slug ) || ! $available ) {
				$available = false;
				$attempts = 0;
				while ( ! $available && $attempts < 10 ) {
					$slug = $this->generate_random_slug( 5 );
					if ( Shrikant_Short_Links_Shortlink::is_slug_available( $slug ) ) {
						$available = true;
					}
					$attempts++;
				}
			}

			if ( $available ) {
				$data = array(
					'post_id'       => $post->ID,
					'slug'          => $slug,
					'target_url'    => $target_url,
					'redirect_type' => $redirect_type,
				);
				$new_id = Shrikant_Short_Links_Shortlink::create( $data );
				if ( $new_id ) {
					/* translators: 1: post title, 2: short link slug */
					$details[] = sprintf( __( 'Generated link for "%1$s" &rarr; /%2$s', 'shrikant-short-links' ), $post->post_title, $slug );
				} else {
					/* translators: %s: post title */
					$details[] = sprintf( __( 'Failed link generation for "%s"', 'shrikant-short-links' ), $post->post_title );
				}
			} else {
				/* translators: %s: post title */
				$details[] = sprintf( __( 'Failed link generation for "%s" (no available slugs)', 'shrikant-short-links' ), $post->post_title );
			}
		}

		$next_offset = $offset + count( $posts );
		$done = ( $next_offset >= $total_posts );

		wp_send_json_success( array(
			'processed'   => count( $posts ),
			'total_posts' => $total_posts,
			'next_offset' => $next_offset,
			'done'        => $done,
			'details'     => $details,
		) );
	}
}
