<?php
/**
 * REST API routes controller.
 *
 * @package    Shrikant_Short_Links
 * @subpackage Shrikant_Short_Links/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Shrikant_Short_Links_REST_API extends WP_REST_Controller {

	/**
	 * Route namespace.
	 */
	protected $namespace = 'shrikant-short-links/v1';

	/**
	 * Route resource path.
	 */
	protected $rest_base = 'short-links';

	/**
	 * Register the routes.
	 */
	public function register_routes() {
		register_rest_route(
			$this->namespace,
			'/' . $this->rest_base,
			array(
				array(
					'methods'             => WP_REST_Server::READABLE,
					'callback'            => array( $this, 'get_items' ),
					'permission_callback' => array( $this, 'check_permissions' ),
					'args'                => array(
						's'        => array(
							'sanitize_callback' => 'sanitize_text_field',
							'required'          => false,
						),
						'page'     => array(
							'sanitize_callback' => 'absint',
							'default'           => 1,
							'required'          => false,
						),
						'per_page' => array(
							'sanitize_callback' => 'absint',
							'default'           => 10,
							'required'          => false,
						),
					),
				),
				array(
					'methods'             => WP_REST_Server::CREATABLE,
					'callback'            => array( $this, 'create_item' ),
					'permission_callback' => array( $this, 'check_permissions' ),
					'args'                => array(
						'slug'          => array(
							'required'          => true,
							'sanitize_callback' => 'shrikant_short_links_sanitize_slug',
						),
						'target_url'    => array(
							'required'          => true,
							'sanitize_callback' => 'shrikant_short_links_validate_url',
						),
						'redirect_type' => array(
							'required'          => false,
							'default'           => '301',
							'enum'              => array( '301', '302' ),
						),
					),
				),
			)
		);

		register_rest_route(
			$this->namespace,
			'/' . $this->rest_base . '/(?P<id>\d+)',
			array(
				array(
					'methods'             => WP_REST_Server::EDITABLE,
					'callback'            => array( $this, 'update_item' ),
					'permission_callback' => array( $this, 'check_permissions' ),
					'args'                => array(
						'slug'          => array(
							'required'          => false,
							'sanitize_callback' => 'shrikant_short_links_sanitize_slug',
						),
						'target_url'    => array(
							'required'          => false,
							'sanitize_callback' => 'shrikant_short_links_validate_url',
						),
						'redirect_type' => array(
							'required'          => false,
							'enum'              => array( '301', '302' ),
						),
					),
				),
				array(
					'methods'             => WP_REST_Server::DELETABLE,
					'callback'            => array( $this, 'delete_item' ),
					'permission_callback' => array( $this, 'check_permissions' ),
				),
			)
		);
	}

	/**
	 * Access permission check callback.
	 */
	public function check_permissions( $request ) {
		return current_user_can( 'manage_options' );
	}

	/**
	 * Get list of short links.
	 */
	public function get_items( $request ) {
		$search   = $request->get_param( 's' );
		$page     = $request->get_param( 'page' );
		$per_page = $request->get_param( 'per_page' );

		$offset = ( $page - 1 ) * $per_page;

		$links = Shrikant_Short_Links_Shortlink::get_all( $per_page, $offset, $search );
		$total = Shrikant_Short_Links_Shortlink::get_count( $search );

		$response_data = array();
		foreach ( $links as $link ) {
			$response_data[] = $this->prepare_item_for_response( $link, $request );
		}

		$response = rest_ensure_response( $response_data );
		$response->header( 'X-WP-Total', $total );
		$response->header( 'X-WP-TotalPages', ceil( $total / $per_page ) );

		return $response;
	}

	/**
	 * Create short link.
	 */
	public function create_item( $request ) {
		$slug          = $request->get_param( 'slug' );
		$target_url    = $request->get_param( 'target_url' );
		$redirect_type = $request->get_param( 'redirect_type' );

		if ( ! Shrikant_Short_Links_Shortlink::is_slug_available( $slug ) ) {
			return new WP_Error( 'ssl_slug_exists', __( 'Slug already in use or reserved by system.', 'shrikant-short-links' ), array( 'status' => 400 ) );
		}

		$data = array(
			'slug'          => $slug,
			'target_url'    => $target_url,
			'redirect_type' => $redirect_type,
		);

		$new_id = Shrikant_Short_Links_Shortlink::create( $data );

		if ( ! $new_id ) {
			return new WP_Error( 'ssl_create_failed', __( 'Could not create short link.', 'shrikant-short-links' ), array( 'status' => 500 ) );
		}

		$link = Shrikant_Short_Links_Shortlink::get_by_id( $new_id );
		$response = $this->prepare_item_for_response( $link, $request );

		return rest_ensure_response( $response );
	}

	/**
	 * Update short link.
	 */
	public function update_item( $request ) {
		$id = $request->get_param( 'id' );
		$link = Shrikant_Short_Links_Shortlink::get_by_id( $id );

		if ( ! $link ) {
			return new WP_Error( 'ssl_not_found', __( 'Short link not found.', 'shrikant-short-links' ), array( 'status' => 404 ) );
		}

		$data = array();
		if ( $request->get_param( 'slug' ) !== null ) {
			$data['slug'] = $request->get_param( 'slug' );
		}
		if ( $request->get_param( 'target_url' ) !== null ) {
			$data['target_url'] = $request->get_param( 'target_url' );
		}
		if ( $request->get_param( 'redirect_type' ) !== null ) {
			$data['redirect_type'] = $request->get_param( 'redirect_type' );
		}

		$updated = Shrikant_Short_Links_Shortlink::update( $id, $data );

		if ( ! $updated ) {
			return new WP_Error( 'ssl_update_failed', __( 'Could not update short link. Check if slug is already in use.', 'shrikant-short-links' ), array( 'status' => 400 ) );
		}

		$updated_link = Shrikant_Short_Links_Shortlink::get_by_id( $id );
		$response = $this->prepare_item_for_response( $updated_link, $request );

		return rest_ensure_response( $response );
	}

	/**
	 * Delete short link.
	 */
	public function delete_item( $request ) {
		$id = $request->get_param( 'id' );
		$link = Shrikant_Short_Links_Shortlink::get_by_id( $id );

		if ( ! $link ) {
			return new WP_Error( 'ssl_not_found', __( 'Short link not found.', 'shrikant-short-links' ), array( 'status' => 404 ) );
		}

		$deleted = Shrikant_Short_Links_Shortlink::delete( $id );

		if ( ! $deleted ) {
			return new WP_Error( 'ssl_delete_failed', __( 'Could not delete short link.', 'shrikant-short-links' ), array( 'status' => 500 ) );
		}

		return rest_ensure_response( array( 'deleted' => true, 'id' => $id ) );
	}

	/**
	 * Format short link object for API response.
	 */
	public function prepare_item_for_response( $link, $request ) {
		return array(
			'id'            => (int) $link->id,
			'post_id'       => $link->post_id ? (int) $link->post_id : null,
			'slug'          => $link->slug,
			'short_url'     => shrikant_short_links_get_short_url( $link->slug ),
			'target_url'    => $link->target_url,
			'redirect_type' => $link->redirect_type,
			'clicks'        => (int) $link->clicks,
			'created_at'    => $link->created_at,
			'updated_at'    => $link->updated_at,
		);
	}
}
