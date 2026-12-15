<?php
/**
 * Homepage Announcement Marquee Strip
 *
 * @package SONIX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$promo_code  = function_exists( 'sonix_get_option' ) ? sonix_get_option( 'promo_code', get_theme_mod( 'sonix_promo_code', 'IPTV10' ) ) : get_theme_mod( 'sonix_promo_code', 'IPTV10' );
$promo_label = function_exists( 'sonix_get_option' ) ? sonix_get_option( 'promo_label', get_theme_mod( 'sonix_promo_label', 'خصم 10% فوري' ) ) : get_theme_mod( 'sonix_promo_label', 'خصم 10% فوري' );
?>
<div class="home-marquee-card" data-aos="fade-up" style="margin-top: 14px; margin-bottom: 8px;">
	<div class="top-bar-marquee">
		<div class="top-bar-track">
			<?php for ( $loop = 0; $loop < 2; $loop++ ) : ?>
				<div class="top-bar-group"<?php echo 1 === $loop ? ' aria-hidden="true"' : ''; ?>>
					<?php if ( ! empty( $promo_code ) ) : ?>
						<div class="top-bar-item highlight-item">
							<i class="fas fa-tag"></i>
							<span>كود الخصم: <span class="promo-code" onclick="copyCouponCode('<?php echo esc_js( $promo_code ); ?>')" title="<?php esc_attr_e( 'انقر لنسخ الكود', 'sonix' ); ?>"><?php echo esc_html( $promo_code ); ?> <i class="fas fa-copy"></i></span> <?php echo esc_html( $promo_label ); ?></span>
						</div>
					<?php endif; ?>
					<div class="top-bar-item">
						<i class="fas fa-bolt"></i>
						<span>تفعيل فوري وآلي خلال ثوانٍ</span>
					</div>
					<div class="top-bar-item">
						<i class="fas fa-shield-alt"></i>
						<span>ضمان ذهبي شامل طوال فترة الاشتراك</span>
					</div>
					<div class="top-bar-item">
						<i class="fas fa-headset"></i>
						<span>دعم فني متواصل على مدار الساعة 24/7</span>
					</div>
					<div class="top-bar-item">
						<i class="fas fa-users"></i>
						<span>أكثر من +3,500 عميل يثقون بSONIX</span>
					</div>
				</div>
			<?php endfor; ?>
		</div>
	</div>
</div>
