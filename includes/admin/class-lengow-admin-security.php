<?php
/**
 * Admin ajax security helpers.
 *
 * @category    Lengow
 * @package     lengow-woocommerce
 * @subpackage  includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Lengow_Admin_Security {

	/**
	 * Validate current user and nonce for admin ajax actions.
	 *
	 * @return bool
	 */
	public static function authorize_post_process(): bool {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_send_json_error( array( 'message' => 'Forbidden' ), 403 );
		}

		$is_valid_nonce = check_ajax_referer( 'lengow_admin_post_process', 'security', false );
		if ( false === $is_valid_nonce ) {
			wp_send_json_error( array( 'message' => 'Invalid nonce' ), 403 );
		}

		return true;
	}
}
