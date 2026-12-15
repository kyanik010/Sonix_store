<?php
/**
 * SONIX Centralized Business Settings & Admin Panel
 * Stores settings cleanly in 'sonix_settings' option (persists across theme changes)
 * while maintaining full fallback compatibility with existing theme_mod values.
 *
 * @package SONIX_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SONIX_Settings {
	private static $instance = null;
	const OPTION_KEY         = 'sonix_settings';

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'admin_menu', array( $this, 'register_admin_menu' ), 20 );
		add_action( 'admin_post_sonix_save_settings', array( $this, 'handle_save_settings' ) );
		add_action( 'wp_head', array( $this, 'output_dynamic_css_variables' ), 99 );
	}

	public static function defaults() {
		return array(
			// WhatsApp & Direct Ordering
			'whatsapp_number'            => get_theme_mod( 'sonix_whatsapp_number', '966548295936' ),
			'wa_button_text'             => 'الطلب عبر واتساب',
			'wa_button_color'            => '#25D366',
			'wa_button_color_end'        => '#128C7E',
			'guide_button_text'          => 'دليل التفعيل',
			'guide_button_color'         => '#DC2626',
			'guide_button_color_end'     => '#991B1B',
			'card_cta_text'              => 'إتمام الطلب',
			'enable_coupons'             => '1',
			'coupon_placeholder'         => 'أدخل كود الخصم (مثال: IPTV10)',
			'coupon_apply_text'          => 'تطبيق الكوبون',
			'wa_message_intro'           => 'السلام عليكم، أرغب في إتمام الطلب التالي من متجر SONIX:',
			'wa_message_footer'          => 'يرجى تأكيد الطلب وتزويدي ببيانات الدفع والتفعيل.',
			'show_inquiry_box'           => '1',

			// Brand & Design Tokens
			'color_primary'              => '#7B1E1E',
			'color_navy'                 => '#0F1B2D',
			'addons_btn_bg'              => '#323A51',
			'default_theme'              => get_theme_mod( 'sonix_default_theme', 'official-white' ),

			// Contact & Certificates
			'whatsapp_channel_url'       => get_theme_mod( 'sonix_whatsapp_channel_url', 'https://whatsapp.com/channel/0029Vb8hLijBlHpaYVovPv3J' ),
			'telegram_channel_url'       => get_theme_mod( 'sonix_telegram_channel_url', '' ),
			'support_email'              => get_option( 'admin_email' ),
			'freelance_cert'             => get_theme_mod( 'sonix_freelance_cert', 'FL-306169469' ),
			'trusted_cert_id'            => get_theme_mod( 'sonix_trusted_cert_id', 'TQ-1P0CBN' ),
			'trusted_reviews_count'      => get_theme_mod( 'sonix_trusted_reviews_count', '6,094' ),
			'promo_code'                 => get_theme_mod( 'sonix_promo_code', 'IPTV10' ),
			'promo_label'                => get_theme_mod( 'sonix_promo_label', 'خصم 10% فوري' ),

			// Store Visibility & Cart Replacement
			'disable_cart_ux'            => '1',
			'show_addons_section'        => '1',
			'show_live_popup'            => get_theme_mod( 'sonix_show_live_popup', true ) ? '1' : '0',
			'show_product_sales_badge'   => '1',
			'show_product_rating_meta'   => '1',
			'show_product_stock_badge'   => '1',
			'addons_app_page_id'         => (int) get_option( 'sonix_app_page_id', 0 ),
			'addon_product_host_id'      => (int) get_option( 'sonix_addon_host_id', 172 ),
			'addon_product_audio_id'     => (int) get_option( 'sonix_addon_audio_id', 173 ),
		);
	}

	public static function get_all() {
		$saved    = get_option( self::OPTION_KEY, array() );
		$defaults = self::defaults();
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}
		return array_merge( $defaults, $saved );
	}

	public static function get( $key, $fallback = null ) {
		$all = self::get_all();
		if ( array_key_exists( $key, $all ) && null !== $all[ $key ] && '' !== $all[ $key ] ) {
			return $all[ $key ];
		}
		if ( null !== $fallback ) {
			return $fallback;
		}
		$defaults = self::defaults();
		return isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	}

	public static function get_bool( $key, $default = true ) {
		$all = self::get_all();
		if ( ! array_key_exists( $key, $all ) ) {
			return (bool) $default;
		}
		return in_array( (string) $all[ $key ], array( '1', 'yes', 'true', 'on' ), true ) || true === $all[ $key ];
	}

	public function register_admin_menu() {
		add_submenu_page(
			'sonix-setup',
			__( 'إعدادات المتجر والواتساب', 'sonix-core' ),
			__( 'إعدادات المتجر', 'sonix-core' ),
			'manage_options',
			'sonix-settings',
			array( $this, 'render_settings_page' )
		);
	}

	public function handle_save_settings() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'غير مصرح لك بهذا الإجراء.', 'sonix-core' ) );
		}
		check_admin_referer( 'sonix_settings_save', 'sonix_settings_nonce' );

		$raw      = isset( $_POST['sonix'] ) && is_array( $_POST['sonix'] ) ? wp_unslash( $_POST['sonix'] ) : array();
		$defaults = self::defaults();

		$clean = array(
			'whatsapp_number'          => preg_replace( '/\D+/', '', (string) ( $raw['whatsapp_number'] ?? $defaults['whatsapp_number'] ) ),
			'wa_button_text'           => sanitize_text_field( $raw['wa_button_text'] ?? $defaults['wa_button_text'] ),
			'wa_button_color'          => sanitize_hex_color( $raw['wa_button_color'] ?? $defaults['wa_button_color'] ) ?: '#25D366',
			'wa_button_color_end'      => sanitize_hex_color( $raw['wa_button_color_end'] ?? $defaults['wa_button_color_end'] ) ?: '#128C7E',
			'guide_button_text'        => sanitize_text_field( $raw['guide_button_text'] ?? $defaults['guide_button_text'] ),
			'guide_button_color'       => sanitize_hex_color( $raw['guide_button_color'] ?? $defaults['guide_button_color'] ) ?: '#DC2626',
			'guide_button_color_end'   => sanitize_hex_color( $raw['guide_button_color_end'] ?? $defaults['guide_button_color_end'] ) ?: '#991B1B',
			'card_cta_text'            => sanitize_text_field( $raw['card_cta_text'] ?? $defaults['card_cta_text'] ),
			'enable_coupons'           => ! empty( $raw['enable_coupons'] ) ? '1' : '0',
			'coupon_placeholder'       => sanitize_text_field( $raw['coupon_placeholder'] ?? $defaults['coupon_placeholder'] ),
			'coupon_apply_text'        => sanitize_text_field( $raw['coupon_apply_text'] ?? $defaults['coupon_apply_text'] ),
			'wa_message_intro'         => sanitize_textarea_field( $raw['wa_message_intro'] ?? $defaults['wa_message_intro'] ),
			'wa_message_footer'        => sanitize_textarea_field( $raw['wa_message_footer'] ?? $defaults['wa_message_footer'] ),
			'show_inquiry_box'         => ! empty( $raw['show_inquiry_box'] ) ? '1' : '0',

			'color_primary'            => sanitize_hex_color( $raw['color_primary'] ?? $defaults['color_primary'] ) ?: '#7B1E1E',
			'color_navy'               => sanitize_hex_color( $raw['color_navy'] ?? $defaults['color_navy'] ) ?: '#0F1B2D',
			'addons_btn_bg'            => sanitize_hex_color( $raw['addons_btn_bg'] ?? $defaults['addons_btn_bg'] ) ?: '#323A51',
			'default_theme'            => in_array( (string) ( $raw['default_theme'] ?? '' ), array( 'official-white', 'dark-luxury' ), true ) ? $raw['default_theme'] : 'official-white',

			'whatsapp_channel_url'     => esc_url_raw( $raw['whatsapp_channel_url'] ?? '' ),
			'telegram_channel_url'     => esc_url_raw( $raw['telegram_channel_url'] ?? '' ),
			'support_email'            => sanitize_email( $raw['support_email'] ?? $defaults['support_email'] ),
			'freelance_cert'           => sanitize_text_field( $raw['freelance_cert'] ?? $defaults['freelance_cert'] ),
			'trusted_cert_id'          => sanitize_text_field( $raw['trusted_cert_id'] ?? $defaults['trusted_cert_id'] ),
			'trusted_reviews_count'    => sanitize_text_field( $raw['trusted_reviews_count'] ?? $defaults['trusted_reviews_count'] ),
			'promo_code'               => sanitize_text_field( $raw['promo_code'] ?? $defaults['promo_code'] ),
			'promo_label'              => sanitize_text_field( $raw['promo_label'] ?? $defaults['promo_label'] ),

			'disable_cart_ux'          => ! empty( $raw['disable_cart_ux'] ) ? '1' : '0',
			'show_addons_section'      => ! empty( $raw['show_addons_section'] ) ? '1' : '0',
			'show_live_popup'          => ! empty( $raw['show_live_popup'] ) ? '1' : '0',
			'show_product_sales_badge' => ! empty( $raw['show_product_sales_badge'] ) ? '1' : '0',
			'show_product_rating_meta' => ! empty( $raw['show_product_rating_meta'] ) ? '1' : '0',
			'show_product_stock_badge' => ! empty( $raw['show_product_stock_badge'] ) ? '1' : '0',

			'addons_app_page_id'       => absint( $raw['addons_app_page_id'] ?? $defaults['addons_app_page_id'] ),
			'addon_product_host_id'    => max( 1, absint( $raw['addon_product_host_id'] ?? 172 ) ),
			'addon_product_audio_id'   => max( 1, absint( $raw['addon_product_audio_id'] ?? 173 ) ),
		);

		update_option( self::OPTION_KEY, $clean );

		if ( $clean['addons_app_page_id'] > 0 ) {
			update_option( 'sonix_app_page_id', $clean['addons_app_page_id'] );
		}
		update_option( 'sonix_addon_host_id', $clean['addon_product_host_id'] );
		update_option( 'sonix_addon_audio_id', $clean['addon_product_audio_id'] );

		// Sync backward-compatible theme_mod mirrors cleanly
		set_theme_mod( 'sonix_whatsapp_number', $clean['whatsapp_number'] );
		set_theme_mod( 'sonix_default_theme', $clean['default_theme'] );
		set_theme_mod( 'sonix_whatsapp_channel_url', $clean['whatsapp_channel_url'] );
		set_theme_mod( 'sonix_telegram_channel_url', $clean['telegram_channel_url'] );
		set_theme_mod( 'sonix_freelance_cert', $clean['freelance_cert'] );
		set_theme_mod( 'sonix_trusted_cert_id', $clean['trusted_cert_id'] );
		set_theme_mod( 'sonix_trusted_reviews_count', $clean['trusted_reviews_count'] );
		set_theme_mod( 'sonix_promo_code', $clean['promo_code'] );
		set_theme_mod( 'sonix_promo_label', $clean['promo_label'] );
		set_theme_mod( 'sonix_show_live_popup', '1' === $clean['show_live_popup'] );

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'           => 'sonix-settings',
					'sonix_saved'    => '1',
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}

	public function output_dynamic_css_variables() {
		$primary    = sanitize_hex_color( self::get( 'color_primary', '#7B1E1E' ) ) ?: '#7B1E1E';
		$navy       = sanitize_hex_color( self::get( 'color_navy', '#0F1B2D' ) ) ?: '#0F1B2D';
		$wa_start   = sanitize_hex_color( self::get( 'wa_button_color', '#25D366' ) ) ?: '#25D366';
		$wa_end     = sanitize_hex_color( self::get( 'wa_button_color_end', '#128C7E' ) ) ?: '#128C7E';
		$gd_start   = sanitize_hex_color( self::get( 'guide_button_color', '#DC2626' ) ) ?: '#DC2626';
		$gd_end     = sanitize_hex_color( self::get( 'guide_button_color_end', '#991B1B' ) ) ?: '#991B1B';
		$addon_btn  = sanitize_hex_color( self::get( 'addons_btn_bg', '#323A51' ) ) ?: '#323A51';
		?>
		<style id="sonix-dynamic-tokens">
			:root {
				--sonix-brand-primary: <?php echo esc_html( $primary ); ?>;
				--sonix-brand-navy: <?php echo esc_html( $navy ); ?>;
				--sonix-wa-start: <?php echo esc_html( $wa_start ); ?>;
				--sonix-wa-end: <?php echo esc_html( $wa_end ); ?>;
				--sonix-guide-start: <?php echo esc_html( $gd_start ); ?>;
				--sonix-guide-end: <?php echo esc_html( $gd_end ); ?>;
				--sonix-addons-btn-bg: <?php echo esc_html( $addon_btn ); ?>;
			}
		</style>
		<?php
	}

	public function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$cfg   = self::get_all();
		$saved = isset( $_GET['sonix_saved'] ) && '1' === $_GET['sonix_saved'];
		$pages = get_pages( array( 'post_status' => array( 'publish', 'draft' ) ) );
		?>
		<div class="wrap" dir="rtl" style="max-width:980px; margin-top:24px;">
			<h1><span class="dashicons dashicons-admin-generic" style="margin-top:4px;"></span> إعدادات متجر SONIX المركزية</h1>
			<p style="font-size:14px;">تحكم كامل برقم الواتساب، قوالب رسائل الطلب، نظام الكوبونات، الألوان، أزرار الشراء، وإظهار الأقسام بشكل محفوظ مستقل عن القالب.</p>

			<?php if ( $saved ) : ?>
				<div class="notice notice-success is-dismissible"><p><strong>تم حفظ إعدادات SONIX بنجاح.</strong></p></div>
			<?php endif; ?>

			<form method="POST" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="sonix_save_settings">
				<?php wp_nonce_field( 'sonix_settings_save', 'sonix_settings_nonce' ); ?>

				<div class="card" style="max-width:100%; padding:20px; margin-top:16px;">
					<h2 style="margin-top:0;">1. نظام الطلب المباشر عبر واتساب والأزرار</h2>
					<table class="form-table">
						<tr>
							<th><label for="sonix_wa_num">رقم الواتساب للطلبات والدعم (بصيغة دولية دون +)</label></th>
							<td>
								<input type="text" id="sonix_wa_num" name="sonix[whatsapp_number]" value="<?php echo esc_attr( $cfg['whatsapp_number'] ); ?>" class="regular-text" dir="ltr" required>
								<p class="description">مثال: <code>966548295936</code></p>
							</td>
						</tr>
						<tr>
							<th><label for="sonix_card_cta">نص زر بطاقات المنتجات في المتجر</label></th>
							<td><input type="text" id="sonix_card_cta" name="sonix[card_cta_text]" value="<?php echo esc_attr( $cfg['card_cta_text'] ); ?>" class="regular-text"></td>
						</tr>
						<tr>
							<th><label for="sonix_wa_btn_txt">نص ولون زر الطلب عبر واتساب (الأخضر)</label></th>
							<td>
								<input type="text" id="sonix_wa_btn_txt" name="sonix[wa_button_text]" value="<?php echo esc_attr( $cfg['wa_button_text'] ); ?>" class="regular-text">
								<input type="color" name="sonix[wa_button_color]" value="<?php echo esc_attr( $cfg['wa_button_color'] ); ?>" title="بداية التدرج">
								<input type="color" name="sonix[wa_button_color_end]" value="<?php echo esc_attr( $cfg['wa_button_color_end'] ); ?>" title="نهاية التدرج">
							</td>
						</tr>
						<tr>
							<th><label for="sonix_gd_btn_txt">نص ولون زر دليل التفعيل (الأحمر)</label></th>
							<td>
								<input type="text" id="sonix_gd_btn_txt" name="sonix[guide_button_text]" value="<?php echo esc_attr( $cfg['guide_button_text'] ); ?>" class="regular-text">
								<input type="color" name="sonix[guide_button_color]" value="<?php echo esc_attr( $cfg['guide_button_color'] ); ?>" title="بداية التدرج">
								<input type="color" name="sonix[guide_button_color_end]" value="<?php echo esc_attr( $cfg['guide_button_color_end'] ); ?>" title="نهاية التدرج">
							</td>
						</tr>
						<tr>
							<th><label for="sonix_wa_intro">مقدمة رسالة الطلب في واتساب</label></th>
							<td><textarea id="sonix_wa_intro" name="sonix[wa_message_intro]" rows="2" class="large-text"><?php echo esc_textarea( $cfg['wa_message_intro'] ); ?></textarea></td>
						</tr>
						<tr>
							<th><label for="sonix_wa_footer">خاتمة رسالة الطلب في واتساب</label></th>
							<td><textarea id="sonix_wa_footer" name="sonix[wa_message_footer]" rows="2" class="large-text"><?php echo esc_textarea( $cfg['wa_message_footer'] ); ?></textarea></td>
						</tr>
					</table>
				</div>

				<div class="card" style="max-width:100%; padding:20px; margin-top:16px;">
					<h2 style="margin-top:0;">2. نظام كوبونات الخصم في صفحة المنتج (التحقق عبر الخادم)</h2>
					<table class="form-table">
						<tr>
							<th>تفعيل حقل الكوبون في صفحة المنتج</th>
							<td>
								<label>
									<input type="checkbox" name="sonix[enable_coupons]" value="1" <?php checked( '1', $cfg['enable_coupons'] ); ?>>
									السماح للعميل بإدخال كوبون خصم WooCommerce والتحقق منه برمجياً عبر الخادم قبل فتح واتساب
								</label>
							</td>
						</tr>
						<tr>
							<th><label for="sonix_cpn_ph">النص التوضيحي داخل حقل الكوبون</label></th>
							<td><input type="text" id="sonix_cpn_ph" name="sonix[coupon_placeholder]" value="<?php echo esc_attr( $cfg['coupon_placeholder'] ); ?>" class="regular-text"></td>
						</tr>
						<tr>
							<th><label for="sonix_cpn_btn">نص زر تطبيق الكوبون</label></th>
							<td><input type="text" id="sonix_cpn_btn" name="sonix[coupon_apply_text]" value="<?php echo esc_attr( $cfg['coupon_apply_text'] ); ?>" class="regular-text"></td>
						</tr>
					</table>
				</div>

				<div class="card" style="max-width:100%; padding:20px; margin-top:16px;">
					<h2 style="margin-top:0;">3. الهوية البصرية، الألوان، وإدارة الظهور</h2>
					<table class="form-table">
						<tr>
							<th>المظهر الافتراضي للمتجر</th>
							<td>
								<select name="sonix[default_theme]">
									<option value="official-white" <?php selected( 'official-white', $cfg['default_theme'] ); ?>>الثيم الأبيض الرسمي (Official White)</option>
									<option value="dark-luxury" <?php selected( 'dark-luxury', $cfg['default_theme'] ); ?>>الثيم الليلي الفاخر (Dark Luxury)</option>
								</select>
							</td>
						</tr>
						<tr>
							<th>ألوان الهوية الرئيسية</th>
							<td>
								<label style="margin-left:16px;">العنابي الأساسي: <input type="color" name="sonix[color_primary]" value="<?php echo esc_attr( $cfg['color_primary'] ); ?>"></label>
								<label style="margin-left:16px;">الكحلي الداكن: <input type="color" name="sonix[color_navy]" value="<?php echo esc_attr( $cfg['color_navy'] ); ?>"></label>
								<label>زر بطاقات الإضافات: <input type="color" name="sonix[addons_btn_bg]" value="<?php echo esc_attr( $cfg['addons_btn_bg'] ); ?>"></label>
							</td>
						</tr>
						<tr>
							<th>تعطيل السلة ووضع الطلب المباشر</th>
							<td>
								<label><input type="checkbox" name="sonix[disable_cart_ux]" value="1" <?php checked( '1', $cfg['disable_cart_ux'] ); ?>> إزالة السلة والدرج الجانبي وإيقاف مسار /cart و /checkout وتوجيه الطلب عبر واتساب فقط</label>
							</td>
						</tr>
						<tr>
							<th>إظهار العناصر والأقسام</th>
							<td>
								<p><label><input type="checkbox" name="sonix[show_addons_section]" value="1" <?php checked( '1', $cfg['show_addons_section'] ); ?>> إظهار قسم «3 إضافات مستحيل تتخلى عنها» في الرئيسية</label></p>
								<p><label><input type="checkbox" name="sonix[show_live_popup]" value="1" <?php checked( '1', $cfg['show_live_popup'] ); ?>> إظهار نافذة التقييم المباشر في الرئيسية</label></p>
								<p><label><input type="checkbox" name="sonix[show_inquiry_box]" value="1" <?php checked( '1', $cfg['show_inquiry_box'] ); ?>> إظهار مربع الاستفسار السريع أسفل أزرار الطلب في صفحة المنتج</label></p>
								<p><label><input type="checkbox" name="sonix[show_product_sales_badge]" value="1" <?php checked( '1', $cfg['show_product_sales_badge'] ); ?>> إظهار شارة عدد مرات البيع في صفحة المنتج</label></p>
								<p><label><input type="checkbox" name="sonix[show_product_rating_meta]" value="1" <?php checked( '1', $cfg['show_product_rating_meta'] ); ?>> إظهار تقييم المنتج والتوصية في صفحة المنتج</label></p>
								<p><label><input type="checkbox" name="sonix[show_product_stock_badge]" value="1" <?php checked( '1', $cfg['show_product_stock_badge'] ); ?>> إظهار حالة التوفر في صفحة المنتج</label></p>
							</td>
						</tr>
					</table>
				</div>

				<div class="card" style="max-width:100%; padding:20px; margin-top:16px;">
					<h2 style="margin-top:0;">4. روابط الإضافات، قنوات التواصل والشهادات</h2>
					<table class="form-table">
						<tr>
							<th>صفحة «تطبيق SONIX» المستوردة (رابط اكتشف التطبيق)</th>
							<td>
								<select name="sonix[addons_app_page_id]">
									<option value="0">— تلقائي (يُحدَّد عند استيراد الصفحة أو بالمسار sonix-app) —</option>
									<?php foreach ( $pages as $p ) : ?>
										<option value="<?php echo esc_attr( $p->ID ); ?>" <?php selected( (int) $cfg['addons_app_page_id'], (int) $p->ID ); ?>>
											<?php echo esc_html( $p->post_title . ' (#' . $p->ID . ')' ); ?>
										</option>
									<?php endforeach; ?>
								</select>
							</td>
						</tr>
						<tr>
							<th>معرّفات منتجات الإضافات في WooCommerce</th>
							<td>
								<label style="margin-left:16px;">معرّف «هوست خاص فيك»: <input type="number" name="sonix[addon_product_host_id]" value="<?php echo esc_attr( $cfg['addon_product_host_id'] ); ?>" min="1" style="width:90px;"></label>
								<label>معرّف «اشتراك الصوتيات»: <input type="number" name="sonix[addon_product_audio_id]" value="<?php echo esc_attr( $cfg['addon_product_audio_id'] ); ?>" min="1" style="width:90px;"></label>
							</td>
						</tr>
						<tr>
							<th><label for="sonix_wa_ch">رابط قناة الواتساب</label></th>
							<td><input type="url" id="sonix_wa_ch" name="sonix[whatsapp_channel_url]" value="<?php echo esc_attr( $cfg['whatsapp_channel_url'] ); ?>" class="regular-text" dir="ltr"></td>
						</tr>
						<tr>
							<th><label for="sonix_tg_ch">رابط قناة التليجرام</label></th>
							<td><input type="url" id="sonix_tg_ch" name="sonix[telegram_channel_url]" value="<?php echo esc_attr( $cfg['telegram_channel_url'] ); ?>" class="regular-text" dir="ltr"></td>
						</tr>
						<tr>
							<th><label for="sonix_sup_mail">بريد الدعم الفني</label></th>
							<td><input type="email" id="sonix_sup_mail" name="sonix[support_email]" value="<?php echo esc_attr( $cfg['support_email'] ); ?>" class="regular-text" dir="ltr"></td>
						</tr>
						<tr>
							<th>الشهادات وشارة الثقة</th>
							<td>
								<input type="text" name="sonix[freelance_cert]" value="<?php echo esc_attr( $cfg['freelance_cert'] ); ?>" placeholder="FL-306169469" dir="ltr">
								<input type="text" name="sonix[trusted_cert_id]" value="<?php echo esc_attr( $cfg['trusted_cert_id'] ); ?>" placeholder="TQ-1P0CBN" dir="ltr">
								<input type="text" name="sonix[trusted_reviews_count]" value="<?php echo esc_attr( $cfg['trusted_reviews_count'] ); ?>" placeholder="6,094" dir="ltr">
							</td>
						</tr>
					</table>
				</div>

				<p class="submit">
					<button type="submit" class="button button-primary button-hero">حفظ جميع إعدادات SONIX</button>
				</p>
			</form>
		</div>
		<?php
	}
}
