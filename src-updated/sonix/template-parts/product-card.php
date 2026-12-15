<?php
/**
 * Reusable 3D Product Card matching original .creative-prod-card structure
 *
 * @package SONIX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$product = isset( $args['product'] ) ? $args['product'] : ( isset( $GLOBALS['product'] ) ? $GLOBALS['product'] : null );
if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
	return;
}

$product_id   = $product->get_id();
$permalink    = get_permalink( $product_id );
$title        = $product->get_name();
$image_url    = sonix_get_product_image_url( $product );
$discount_pct = sonix_get_discount_percent( $product );
$currency     = sonix_get_currency_label();
$reg_price    = $product->get_regular_price();
$sale_price   = $product->get_sale_price();
$active_price = $product->get_price();
?>
<div class="creative-prod-card" onclick="if(!event.target.closest('button, form, a, .downloader-code-pill')) { window.location.href='<?php echo esc_url( $permalink ); ?>'; }" style="cursor: pointer;">
	<div class="card-3d-glare" aria-hidden="true"></div>

	<a href="<?php echo esc_url( $permalink ); ?>" class="creative-prod-thumb" title="<?php echo esc_attr( $title ); ?>">
		<?php if ( $discount_pct > 0 ) : ?>
			<div class="creative-badge-tag"><?php echo esc_html( sprintf( 'وفر %d%%', $discount_pct ) ); ?></div>
		<?php endif; ?>
		<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $title . ' - SONIX' ); ?>" loading="lazy">
	</a>

	<div class="creative-prod-body">
		<a href="<?php echo esc_url( $permalink ); ?>" class="creative-prod-title" title="<?php echo esc_attr( $title ); ?>">
			<?php echo esc_html( $title ); ?>
		</a>

		<div class="creative-prod-price-row">
			<?php if ( $product->is_on_sale() && '' !== $reg_price && '' !== $sale_price ) : ?>
				<span class="prod-old-price"><?php echo esc_html( sonix_format_price_number( $reg_price ) ); ?> <span class="prod-currency"><?php echo esc_html( $currency ); ?></span></span>
				<span class="prod-current-price"><?php echo esc_html( sonix_format_price_number( $sale_price ) ); ?> <span class="prod-currency"><?php echo esc_html( $currency ); ?></span></span>
			<?php elseif ( '' !== $active_price ) : ?>
				<span class="prod-current-price"><?php echo esc_html( sonix_format_price_number( $active_price ) ); ?> <span class="prod-currency"><?php echo esc_html( $currency ); ?></span></span>
			<?php else : ?>
				<span class="prod-current-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
			<?php endif; ?>
		</div>
	</div>

	<div class="leon-prod-bottom-bar" onclick="event.stopPropagation();">
		<?php $cta_label = function_exists( 'sonix_get_option' ) ? sonix_get_option( 'card_cta_text', 'إتمام الطلب' ) : __( 'إتمام الطلب', 'sonix' ); ?>
		<a href="<?php echo esc_url( $permalink ); ?>" class="leon-buy-btn" title="<?php echo esc_attr( $cta_label ); ?>">
			<i class="fas fa-arrow-circle-left"></i> <span><?php echo esc_html( $cta_label ); ?></span>
		</a>

		<a href="<?php echo esc_url( $permalink ); ?>" class="leon-view-btn" title="<?php esc_attr_e( 'عرض التفاصيل', 'sonix' ); ?>">
			<i class="far fa-eye"></i>
		</a>
	</div>
</div>
