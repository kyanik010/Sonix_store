<?php
/**
 * The footer for SONIX WordPress Theme
 *
 * @package SONIX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$logo_url       = sonix_get_logo_url();
$site_name      = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'SONIX';
$about_text     = get_theme_mod( 'sonix_footer_about', 'الوجهة الأولى للحصول على أفضل اشتراكات IPTV والخدمات الرقمية. تفعيل فوري وضمان شامل طوال مدة الاشتراك ⚡' );
$freelance_cert = function_exists( 'sonix_get_option' ) ? sonix_get_option( 'freelance_cert', get_theme_mod( 'sonix_freelance_cert', 'FL-306169469' ) ) : get_theme_mod( 'sonix_freelance_cert', 'FL-306169469' );
$copyright_name = get_theme_mod( 'sonix_footer_copyright', 'SONIX — SONIX' );
$guide_url      = sonix_get_page_url( 'activation-guide', 'page-templates/template-activation-guide.php' );
$wa_url         = sonix_get_whatsapp_url();
$payments_uri   = SONIX_THEME_URI . '/assets/images/payments/';
?>
	</main>

	<footer class="store-footer">
		<div class="footer-inner">
			<div class="container">
				<div class="footer-grid">

					<div class="footer-col">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-brand-badge" title="<?php echo esc_attr( $site_name ); ?>">
							<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $site_name ); ?>" class="brand-main-logo" style="height:54px; width:auto; max-width:200px;">
						</a>

						<p class="footer-about-text"><?php echo esc_html( $about_text ); ?></p>

						<div class="payment-section">
							<div class="payment-label"><?php esc_html_e( 'وسائل الدفع المعتمدة', 'sonix' ); ?></div>
							<div class="payment-icons">
								<div class="payment-badge-pill" title="Apple Pay">
									<img src="<?php echo esc_url( $payments_uri . 'apple-pay.svg' ); ?>" alt="Apple Pay">
								</div>
								<div class="payment-badge-pill" title="stc pay">
									<img src="<?php echo esc_url( $payments_uri . 'stc-pay.svg' ); ?>" alt="stc pay">
								</div>
								<div class="payment-badge-pill" title="Bank Transfer - تحويل بنكي">
									<img src="<?php echo esc_url( $payments_uri . 'bank-transfer.svg' ); ?>" alt="Bank Transfer">
								</div>
								<div class="payment-badge-pill" title="Visa">
									<img src="<?php echo esc_url( $payments_uri . 'visa.svg' ); ?>" alt="Visa">
								</div>
								<div class="payment-badge-pill" title="Mastercard">
									<img src="<?php echo esc_url( $payments_uri . 'mastercard.svg' ); ?>" alt="Mastercard">
								</div>
								<div class="payment-badge-pill" title="mada - مدى">
									<img src="<?php echo esc_url( $payments_uri . 'mada.svg' ); ?>" alt="mada">
								</div>
							</div>
						</div>
					</div>

					<div class="footer-col">
						<h3><i class="fas fa-compass"></i> <?php esc_html_e( 'روابط سريعة', 'sonix' ); ?></h3>
						<div class="footer-links">
							<?php
							if ( has_nav_menu( 'footer_quick' ) ) {
								$menu_items = wp_get_nav_menu_items( get_nav_menu_locations()['footer_quick'] );
								if ( ! empty( $menu_items ) ) {
									foreach ( $menu_items as $item ) {
										echo '<a href="' . esc_url( $item->url ) . '"><i class="fas fa-chevron-right"></i> ' . esc_html( $item->title ) . '</a>';
									}
								}
							} else {
								?>
								<a href="<?php echo esc_url( sonix_get_page_url( 'categories', 'page-templates/template-categories.php' ) ); ?>"><i class="fas fa-chevron-right"></i> <?php esc_html_e( 'الأقسام والتصنيفات', 'sonix' ); ?></a>
								<a href="<?php echo esc_url( sonix_get_page_url( 'offers', 'page-templates/template-offers.php' ) ); ?>"><i class="fas fa-chevron-right"></i> <?php esc_html_e( 'العروض والخصومات', 'sonix' ); ?></a>
								<a href="<?php echo esc_url( sonix_get_page_url( 'about', 'page-templates/template-about.php' ) ); ?>"><i class="fas fa-chevron-right"></i> <?php esc_html_e( 'من نحن', 'sonix' ); ?></a>
								<?php
							}
							?>
						</div>
					</div>

					<div class="footer-col">
						<h3><i class="fas fa-layer-group"></i> <?php esc_html_e( 'روابط تهمك', 'sonix' ); ?></h3>
						<div class="footer-links">
							<?php
							if ( has_nav_menu( 'footer_guides' ) ) {
								$menu_items = wp_get_nav_menu_items( get_nav_menu_locations()['footer_guides'] );
								if ( ! empty( $menu_items ) ) {
									foreach ( $menu_items as $item ) {
										echo '<a href="' . esc_url( $item->url ) . '"><i class="fas fa-chevron-right"></i> ' . esc_html( $item->title ) . '</a>';
									}
								}
							} else {
								?>
								<a href="<?php echo esc_url( $guide_url . '#receiver' ); ?>"><i class="fas fa-chevron-right"></i> طريقة التفعيل للشاشات الاندرويد واجهزة الشاومي</a>
								<a href="<?php echo esc_url( $guide_url . '#lg-samsung' ); ?>"><i class="fas fa-chevron-right"></i> طريقة التفعيل لشاشات LG وسامسونج</a>
								<a href="<?php echo esc_url( $guide_url . '#iphone-ipad' ); ?>"><i class="fas fa-chevron-right"></i> طريقة التفعيل للايفون والايباد</a>
								<a href="<?php echo esc_url( $guide_url . '#apple-tv' ); ?>"><i class="fas fa-chevron-right"></i> برامج التشغيل لاجهزة APPLE TV وماك بوك</a>
								<a href="<?php echo esc_url( $guide_url . '#android-phone' ); ?>"><i class="fas fa-chevron-right"></i> طريقة التفعيل لجوالات الاندرويد</a>
								<a href="<?php echo esc_url( $guide_url . '#playstation' ); ?>"><i class="fas fa-chevron-right"></i> طريقة تشغيل الاشتراك على اجهزة البلايستيشن والاكس بوكس</a>
								<?php
							}
							?>
						</div>
					</div>

				</div>
			</div>

			<div class="footer-divider"></div>

			<div class="container">
				<?php if ( ! empty( $freelance_cert ) ) : ?>
					<div class="footer-freelance-row">
						<div class="freelance-badge" title="<?php echo esc_attr( 'وثيقة العمل الحر المعتمدة - ' . $freelance_cert ); ?>">
							<div class="freelance-text">
								<span class="freelance-title"><?php esc_html_e( 'وثيقة العمل الحر', 'sonix' ); ?></span>
								<span class="freelance-number"><?php echo esc_html( $freelance_cert ); ?></span>
							</div>
							<div class="freelance-logo">
								<img src="<?php echo esc_url( SONIX_THEME_URI . '/assets/images/brands/freelance-badge.png' ); ?>" alt="<?php esc_attr_e( 'وثيقة العمل الحر', 'sonix' ); ?>" loading="lazy">
							</div>
						</div>
					</div>
					<div class="footer-divider" style="margin: 0 0 0;"></div>
				<?php endif; ?>

				<div class="footer-bottom" style="justify-content: center; text-align: center;">
					<div class="footer-bottom-copy" style="justify-content: center;">
						<span>© <?php echo esc_html( date_i18n( 'Y' ) ); ?></span>
						<strong><?php echo esc_html( $copyright_name ); ?></strong>
						<span style="color:#334155;">•</span>
						<span><?php esc_html_e( 'جميع الحقوق محفوظة', 'sonix' ); ?></span>
					</div>
				</div>
			</div>
		</div>
	</footer>

	<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener" class="whatsapp-float" title="<?php esc_attr_e( 'واتساب', 'sonix' ); ?>">
		<i class="fab fa-whatsapp"></i>
	</a>

	<button type="button" class="back-to-top" id="backToTop" onclick="window.scrollTo({top:0,behavior:'smooth'})" title="<?php esc_attr_e( 'للأعلى', 'sonix' ); ?>">
		<i class="fas fa-chevron-up"></i>
	</button>

	<?php
	$is_el_preview   = function_exists( 'sonix_is_elementor_preview_or_edit' ) && sonix_is_elementor_preview_or_edit();
	$show_live_popup = class_exists( 'SONIX_Settings' ) ? SONIX_Settings::get_bool( 'show_live_popup', (bool) get_theme_mod( 'sonix_show_live_popup', true ) ) : (bool) get_theme_mod( 'sonix_show_live_popup', true );
	if ( ! $is_el_preview && is_front_page() && $show_live_popup ) :
		?>
		<div class="live-review-popup" id="liveReviewPopup" aria-live="polite">
			<button type="button" class="live-review-close" onclick="closeLiveReviewPopup()" title="<?php esc_attr_e( 'إغلاق', 'sonix' ); ?>">&times;</button>
			<div class="live-review-header">
				<div class="live-review-avatar" id="lrAvatar">ع</div>
				<div class="live-review-name" id="lrName">عبدالله آل الحارث</div>
			</div>
			<div class="live-review-body">
				<div class="live-review-content">
					<div class="live-review-rating">
						<span class="live-review-stars">
							<i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
						</span>
						<span class="live-review-heart">❤️</span>
					</div>
					<p class="live-review-text" id="lrText">انصح فيه بقوه خدمة مميزه على مدار الساعه وتعامل راقي وسريع</p>
				</div>
				<div class="live-review-badge-icon">
					<i class="fas fa-shield-alt"></i>
				</div>
			</div>
			<div class="live-review-footer">
				<span class="live-review-time" id="lrTime">منذ دقيقتين</span>
				<span class="live-review-verified">
					<i class="fas fa-check-circle"></i> <?php esc_html_e( 'عملية شراء موثقة', 'sonix' ); ?>
				</span>
			</div>
		</div>
	<?php endif; ?>

	<?php wp_footer(); ?>
</body>
</html>
