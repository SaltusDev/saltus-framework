<?php
/**
 * Minimal WordPress function stubs.
 *
 * Only the functions the classes under test actually call are declared. Keep this
 * list tight: a stub that is never reached hides a missing dependency, and a stub
 * with behaviour makes the test assert the stub rather than the code.
 *
 * @package Saltus/WP/Framework
 */

declare( strict_types=1 );

if ( ! function_exists( 'add_action' ) ) {
	/** @return void */
	function add_action( ...$args ) {}
}

if ( ! function_exists( 'add_filter' ) ) {
	/** @return void */
	function add_filter( ...$args ) {}
}

if ( ! function_exists( 'is_admin' ) ) {
	/** @return bool */
	function is_admin() {
		return true;
	}
}

if ( ! function_exists( 'get_current_screen' ) ) {
	/** @return object|null */
	function get_current_screen() {
		return null;
	}
}

if ( ! function_exists( 'wp_verify_nonce' ) ) {
	/** @return int|false */
	function wp_verify_nonce( $nonce, $action = -1 ) {
		return 1;
	}
}

if ( ! function_exists( 'current_user_can' ) ) {
	/** @return bool */
	function current_user_can( ...$args ) {
		return true;
	}
}

if ( ! function_exists( 'get_post_meta' ) ) {
	/** @return mixed */
	function get_post_meta( $post_id, $key = '', $single = false ) {
		return '';
	}
}

if ( ! function_exists( 'update_post_meta' ) ) {
	/** @return int|bool */
	function update_post_meta( $post_id, $key, $value ) {
		return true;
	}
}

if ( ! function_exists( 'sanitize_text_field' ) ) {
	/** @return string */
	function sanitize_text_field( $str ) {
		return is_string( $str ) ? trim( $str ) : '';
	}
}

if ( ! function_exists( 'wp_nonce_field' ) ) {
	/** @return void */
	function wp_nonce_field( ...$args ) {}
}

if ( ! function_exists( 'esc_attr' ) ) {
	/** @return string */
	function esc_attr( $text ) {
		return (string) $text;
	}
}

if ( ! function_exists( 'esc_html' ) ) {
	/** @return string */
	function esc_html( $text ) {
		return (string) $text;
	}
}

if ( ! function_exists( 'esc_js' ) ) {
	/** @return string */
	function esc_js( $text ) {
		return (string) $text;
	}
}
