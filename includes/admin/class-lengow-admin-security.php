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
	public static function authorize_post_process() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_send_json_error( array( 'message' => 'Forbidden' ), 403 );
		}

		$is_valid_nonce = check_ajax_referer( 'lengow_admin_post_process', 'security', false );
		if ( false === $is_valid_nonce ) {
			wp_send_json_error( array( 'message' => 'Invalid nonce' ), 403 );
		}

		return true;
	}

	/**
	 * Validate current user and nonce for admin forms (POST).
	 *
	 * @param string $nonce_action Nonce action.
	 * @param string $nonce_name Nonce key.
	 *
	 * @return bool
	 */
	public static function authorize_admin_post_process( $nonce_action, $nonce_name = '_wpnonce' ) {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( esc_html__( 'Forbidden', 'lengow' ), '', array( 'response' => 403 ) );
		}

		$nonce = isset( $_POST[ $nonce_name ] )
			? sanitize_text_field( wp_unslash( $_POST[ $nonce_name ] ) )
			: '';
		if ( ! wp_verify_nonce( $nonce, $nonce_action ) ) {
			wp_die( esc_html__( 'Invalid nonce', 'lengow' ), '', array( 'response' => 403 ) );
		}

		return true;
	}

	/**
	 * Validate current user and nonce for admin GET actions.
	 *
	 * @param string $nonce_action Nonce action.
	 * @param string $nonce_name Nonce key.
	 *
	 * @return bool
	 */
	public static function authorize_admin_get_process( $nonce_action, $nonce_name = '_wpnonce' ) {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( esc_html__( 'Forbidden', 'lengow' ), '', array( 'response' => 403 ) );
		}

		$nonce = isset( $_GET[ $nonce_name ] )
			? sanitize_text_field( wp_unslash( $_GET[ $nonce_name ] ) )
			: '';
		if ( ! wp_verify_nonce( $nonce, $nonce_action ) ) {
			wp_die( esc_html__( 'Invalid nonce', 'lengow' ), '', array( 'response' => 403 ) );
		}

		return true;
	}
}
