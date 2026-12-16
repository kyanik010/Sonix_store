<?php
/**
 * SONIX Cart UX Disabler
 * Safely eliminates WooCommerce cart buttons, mini-cart drawers, cart fragments,
 * and /cart + /checkout routes while preserving WooCommerce catalog, prices,
 * variations, categories, reviews, and WC_Coupon engine intact.
 *
 * @package SONIX_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SONIX_Cart_Disabler {
	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'init', array( $this, 'disable_wc_cart_hooks' ), 20 );
		add_action( 'wp_loaded', array( $this, 'intercept_direct_add_to_cart' ), 5 );
		add_action( 'template_redirect', array( $this, 'redirect_cart_and_checkout' ), 5 );
		add_action( 'wp_enqueue_scripts', array( $this, 'dequeue_cart_scripts' ), 100 );
		add_filter( 'woocommerce_add_to_cart_fragments', array( $this, 'empty_cart_fragments' ), 999 );
	}

	private function is_enabled() {
		if ( class_exists( 'SONIX_Settings' ) ) {
			return SONIX_Settings::get_bool( 'disable_cart_ux', true );
		}
		return true;
	}

	public function disable_wc_cart_hooks() {
		if ( ! $this->is_enabled() ) {
			return;
		}
		remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
	}

	public function intercept_direct_add_to_cart() {
		if ( is_admin() || wp_doing_ajax() || isset( $_GET['elementor-preview'] ) || ! $this->is_enabled() ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}
		if ( isset( $_REQUEST['add-to-cart'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$pid        = absint( wp_unslash( $_REQUEST['add-to-cart'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$target_url = ( $pid > 0 ) ? get_permalink( $pid ) : '';
			if ( ! $target_url ) {
				$target_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
			}
			wp_safe_redirect( $target_url, 302 );
			exit;
		}
	}

	public function redirect_cart_and_checkout() {
		if ( is_admin() || wp_doing_ajax() || isset( $_GET['elementor-preview'] ) || ! $this->is_enabled() || ! function_exists( 'is_cart' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}
		if ( is_cart() || is_checkout() ) {
			$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
			wp_safe_redirect( $shop_url ? $shop_url : home_url( '/' ), 302 );
			exit;
		}
	}

	public function dequeue_cart_scripts() {
		if ( ! $this->is_enabled() ) {
			return;
		}
		wp_dequeue_script( 'wc-cart-fragments' );
		wp_dequeue_script( 'wc-add-to-cart' );
	}

	public function empty_cart_fragments( $fragments ) {
		if ( ! $this->is_enabled() ) {
			return $fragments;
		}
		return array();
	}
}
