<?php
/**
 * SONIX Direct WhatsApp Ordering Notice (Cart UI Disabled)
 *
 * @package SONIX
 */

defined( 'ABSPATH' ) || exit;

$shop_url = function_exists( 'sonix_get_products_page_url' ) ? sonix_get_products_page_url() : home_url( '/shop/' );
?>
<div class="sonix-direct-order-notice" style="padding:18px; text-align:center;">
	<p style="margin:0 0 12px; font-weight:700;"><?php esc_html_e( 'يتم إتمام جميع الطلبات مباشرة عبر واتساب من صفحة كل اشتراك.', 'sonix' ); ?></p>
	<a href="<?php echo esc_url( $shop_url ); ?>" class="btn-store btn-store-primary" style="display:inline-flex;">
		<?php esc_html_e( 'تصفح الاشتراكات', 'sonix' ); ?>
	</a>
</div>
