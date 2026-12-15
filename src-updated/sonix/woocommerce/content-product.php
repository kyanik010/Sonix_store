<?php
/**
 * WooCommerce Product Loop Card Wrapper
 *
 * @package SONIX
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}

get_template_part( 'template-parts/product-card', null, array( 'product' => $product ) );
