<?php
/**
 * SONIX Direct WhatsApp Ordering & Server-Side WooCommerce Coupon Verification Engine
 *
 * All product prices, variations, stock statuses, and coupon discounts are strictly
 * validated and calculated on the WordPress/WooCommerce server via AJAX before generating
 * the final WhatsApp order link.
 *
 * @package SONIX_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SONIX_WhatsApp_Orders {
	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'wp_ajax_sonix_calculate_order', array( $this, 'ajax_calculate_order' ) );
		add_action( 'wp_ajax_nopriv_sonix_calculate_order', array( $this, 'ajax_calculate_order' ) );
		add_shortcode( 'sonix_product_order_box', array( $this, 'shortcode_order_box' ) );
	}

	public static function get_currency_label() {
		if ( function_exists( 'get_woocommerce_currency' ) && 'SAR' === get_woocommerce_currency() ) {
			return 'ر.س';
		}
		if ( function_exists( 'get_woocommerce_currency_symbol' ) ) {
			return wp_strip_all_tags( get_woocommerce_currency_symbol() );
		}
		return 'ر.س';
	}

	public static function format_amount( $amount ) {
		$decimals = function_exists( 'wc_get_price_decimals' ) ? wc_get_price_decimals() : 2;
		return number_format( (float) $amount, $decimals, '.', '' );
	}

	/**
	 * Resolve verified WooCommerce order calculation for a product/variation/quantity/coupon.
	 *
	 * @param int    $product_id   Parent or simple product ID.
	 * @param int    $variation_id Optional variation ID.
	 * @param int    $quantity     Item quantity (>= 1).
	 * @param string $coupon_code  Optional WooCommerce coupon code.
	 * @return array
	 */
	public static function evaluate_order( $product_id, $variation_id = 0, $quantity = 1, $coupon_code = '' ) {
		if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_product' ) ) {
			return array(
				'ok'      => false,
				'message' => __( 'WooCommerce غير مفعّل.', 'sonix-core' ),
			);
		}

		$product_id   = absint( $product_id );
		$variation_id = absint( $variation_id );
		$quantity     = max( 1, min( 99, absint( $quantity ) ) );
		$coupon_raw   = trim( (string) $coupon_code );
		$decimals     = function_exists( 'wc_get_price_decimals' ) ? wc_get_price_decimals() : 2;
		$currency     = self::get_currency_label();

		$parent = wc_get_product( $product_id );
		if ( ! $parent || ! is_a( $parent, 'WC_Product' ) || 'publish' !== get_post_status( $product_id ) ) {
			return array(
				'ok'      => false,
				'message' => __( 'المنتج غير متاح حالياً.', 'sonix-core' ),
			);
		}

		$target             = $parent;
		$requires_variation = false;
		$variation_label    = '';

		if ( $parent->is_type( 'variable' ) ) {
			if ( $variation_id > 0 ) {
				$variation = wc_get_product( $variation_id );
				if ( $variation && is_a( $variation, 'WC_Product_Variation' ) && (int) $variation->get_parent_id() === $product_id ) {
					$target          = $variation;
					$variation_label = self::format_variation_summary( $variation );
				} else {
					$requires_variation = true;
				}
			} else {
				$requires_variation = true;
			}
		}

		if ( $requires_variation ) {
			$wa_url = self::build_whatsapp_url( $parent, null, $quantity, null, '', 0, 0, '' );
			return array(
				'ok'                 => true,
				'requires_variation' => true,
				'in_stock'           => $parent->is_in_stock(),
				'currency'           => $currency,
				'unit_price'         => 0,
				'original_subtotal'  => 0,
				'discount_amount'    => 0,
				'final_total'        => 0,
				'formatted'          => array(
					'original' => '—',
					'discount' => '0.00',
					'final'    => '—',
				),
				'coupon'             => array(
					'provided' => ( '' !== $coupon_raw ),
					'valid'    => false,
					'code'     => strtoupper( $coupon_raw ),
					'message'  => '' !== $coupon_raw ? __( 'يرجى اختيار الباقة أو الخيار المطلوب أولاً قبل تطبيق الكوبون.', 'sonix-core' ) : '',
				),
				'whatsapp_url'       => $wa_url,
			);
		}

		$raw_price = $target->get_price();
		$has_price = ( '' !== (string) $raw_price && is_numeric( $raw_price ) );
		$unit_price = $has_price ? (float) wc_get_price_to_display( $target, array( 'price' => (float) $raw_price ) ) : 0.0;
		$reg_raw    = $target->get_regular_price();
		$reg_unit   = ( '' !== (string) $reg_raw && is_numeric( $reg_raw ) ) ? (float) wc_get_price_to_display( $target, array( 'price' => (float) $reg_raw ) ) : $unit_price;
		$subtotal   = round( $unit_price * $quantity, $decimals );

		$coupon_result = array(
			'provided' => ( '' !== $coupon_raw ),
			'valid'    => false,
			'code'     => '',
			'type'     => '',
			'message'  => '',
		);
		$discount_amount = 0.0;

		if ( '' !== $coupon_raw ) {
			$coupons_enabled = class_exists( 'SONIX_Settings' ) ? SONIX_Settings::get_bool( 'enable_coupons', true ) : true;
			if ( ! $coupons_enabled ) {
				$coupon_result['message'] = __( 'نظام الكوبونات معطّل حالياً من إعدادات المتجر.', 'sonix-core' );
			} elseif ( ! $has_price || $subtotal <= 0 ) {
				$coupon_result['message'] = __( 'لا يمكن تطبيق كوبون خصم قبل تحديد سعر المنتج.', 'sonix-core' );
			} else {
				$coupon_eval = self::validate_and_calculate_coupon( $coupon_raw, $parent, $target, $quantity, $unit_price, $subtotal, $decimals );
				$coupon_result = $coupon_eval['meta'];
				$discount_amount = $coupon_eval['discount'];
			}
		}

		$final_total = max( 0.0, round( $subtotal - $discount_amount, $decimals ) );
		$wa_url      = self::build_whatsapp_url(
			$parent,
			( $target->get_id() !== $parent->get_id() ) ? $target : null,
			$quantity,
			$has_price ? $subtotal : null,
			$coupon_result['valid'] ? $coupon_result['code'] : '',
			$discount_amount,
			$has_price ? $final_total : null,
			$variation_label
		);

		return array(
			'ok'                 => true,
			'requires_variation' => false,
			'has_price'          => $has_price,
			'in_stock'           => $target->is_in_stock(),
			'currency'           => $currency,
			'quantity'           => $quantity,
			'variation_label'    => $variation_label,
			'unit_price'         => $unit_price,
			'regular_unit_price' => $reg_unit,
			'original_subtotal'  => $subtotal,
			'discount_amount'    => $discount_amount,
			'final_total'        => $final_total,
			'formatted'          => array(
				'unit'     => $has_price ? self::format_amount( $unit_price ) . ' ' . $currency : '—',
				'original' => $has_price ? self::format_amount( $subtotal ) . ' ' . $currency : '—',
				'discount' => self::format_amount( $discount_amount ) . ' ' . $currency,
				'final'    => $has_price ? self::format_amount( $final_total ) . ' ' . $currency : '—',
			),
			'coupon'             => $coupon_result,
			'whatsapp_url'       => $wa_url,
		);
	}

	/**
	 * Native WooCommerce WC_Coupon server-side validation and discount calculation.
	 */
	private static function validate_and_calculate_coupon( $coupon_raw, $parent, $target, $quantity, $unit_price, $subtotal, $decimals ) {
		$formatted_code = function_exists( 'wc_format_coupon_code' ) ? wc_format_coupon_code( $coupon_raw ) : strtolower( trim( $coupon_raw ) );
		$coupon         = new WC_Coupon( $formatted_code );
		$coupon_id      = $coupon->get_id();

		$meta = array(
			'provided' => true,
			'valid'    => false,
			'code'     => strtoupper( $coupon_raw ),
			'type'     => '',
			'message'  => '',
		);

		if ( ! $coupon_id || 'publish' !== get_post_status( $coupon_id ) ) {
			$meta['message'] = __( 'كود الخصم غير موجود أو غير صالح.', 'sonix-core' );
			return array( 'meta' => $meta, 'discount' => 0.0 );
		}

		$canonical_code = strtoupper( (string) $coupon->get_code() );
		$meta['code']   = $canonical_code;
		$meta['type']   = (string) $coupon->get_discount_type();

		// 1. Expiration date check (use WooCommerce UTC/site timestamp safely)
		$expires = $coupon->get_date_expires();
		if ( $expires && $expires->getTimestamp() < time() ) {
			$meta['message'] = __( 'عذراً، انتهت صلاحية هذا الكوبون.', 'sonix-core' );
			return array( 'meta' => $meta, 'discount' => 0.0 );
		}

		// 2. Global usage limit check
		$usage_limit = (int) $coupon->get_usage_limit();
		if ( $usage_limit > 0 && (int) $coupon->get_usage_count() >= $usage_limit ) {
			$meta['message'] = __( 'عذراً، وصل هذا الكوبون إلى الحد الأقصى للاستخدام.', 'sonix-core' );
			return array( 'meta' => $meta, 'discount' => 0.0 );
		}

		// 3. Per-user usage limit check (when user is authenticated)
		$per_user_limit = (int) $coupon->get_usage_limit_per_user();
		if ( $per_user_limit > 0 && is_user_logged_in() ) {
			$user_id   = get_current_user_id();
			$used_by   = array_map( 'strval', (array) $coupon->get_used_by() );
			$user_hits = count( array_keys( $used_by, (string) $user_id, true ) );
			if ( $user_hits >= $per_user_limit ) {
				$meta['message'] = __( 'عذراً، استنفدت الحد المسموح لاستخدام هذا الكوبون.', 'sonix-core' );
				return array( 'meta' => $meta, 'discount' => 0.0 );
			}
		}

		// 4. Minimum & Maximum spend checks against server subtotal
		$min_amount = (float) $coupon->get_minimum_amount();
		if ( $min_amount > 0 && $subtotal < $min_amount ) {
			$meta['message'] = sprintf(
				/* translators: %s: minimum spend */
				__( 'الحد الأدنى لاستخدام هذا الكوبون هو %s.', 'sonix-core' ),
				self::format_amount( $min_amount ) . ' ' . self::get_currency_label()
			);
			return array( 'meta' => $meta, 'discount' => 0.0 );
		}

		$max_amount = (float) $coupon->get_maximum_amount();
		if ( $max_amount > 0 && $subtotal > $max_amount ) {
			$meta['message'] = sprintf(
				/* translators: %s: maximum spend */
				__( 'الحد الأقصى لاستخدام هذا الكوبون هو %s.', 'sonix-core' ),
				self::format_amount( $max_amount ) . ' ' . self::get_currency_label()
			);
			return array( 'meta' => $meta, 'discount' => 0.0 );
		}

		// 5. Exclude sale items
		if ( $coupon->get_exclude_sale_items() && $target->is_on_sale() ) {
			$meta['message'] = __( 'عذراً، هذا الكوبون لا يسري على الباقات المخفضة حالياً.', 'sonix-core' );
			return array( 'meta' => $meta, 'discount' => 0.0 );
		}

		// 6. Product & Category inclusion/exclusion checks (checking both variation and parent)
		$product_ids    = array_map( 'intval', (array) $coupon->get_product_ids() );
		$excluded_ids   = array_map( 'intval', (array) $coupon->get_excluded_product_ids() );
		$included_cats  = array_map( 'intval', (array) $coupon->get_product_categories() );
		$excluded_cats  = array_map( 'intval', (array) $coupon->get_excluded_product_categories() );
		$parent_id      = (int) $parent->get_id();
		$target_id      = (int) $target->get_id();
		$cat_ids        = array_map( 'intval', (array) wc_get_product_cat_ids( $parent_id ) );

		if ( ! empty( $excluded_ids ) && ( in_array( $target_id, $excluded_ids, true ) || in_array( $parent_id, $excluded_ids, true ) ) ) {
			$meta['message'] = __( 'عذراً، هذا المنتج مستثنى من هذا الكوبون.', 'sonix-core' );
			return array( 'meta' => $meta, 'discount' => 0.0 );
		}

		if ( ! empty( $excluded_cats ) && ! empty( array_intersect( $cat_ids, $excluded_cats ) ) ) {
			$meta['message'] = __( 'عذراً، تصنيف هذا المنتج مستثنى من هذا الكوبون.', 'sonix-core' );
			return array( 'meta' => $meta, 'discount' => 0.0 );
		}

		if ( ! empty( $product_ids ) && ! in_array( $target_id, $product_ids, true ) && ! in_array( $parent_id, $product_ids, true ) ) {
			$meta['message'] = __( 'عذراً، هذا الكوبون لا يشمل هذا المنتج.', 'sonix-core' );
			return array( 'meta' => $meta, 'discount' => 0.0 );
		}

		if ( ! empty( $included_cats ) && empty( array_intersect( $cat_ids, $included_cats ) ) ) {
			$meta['message'] = __( 'عذراً، هذا الكوبون مخصص لتصنيفات أخرى.', 'sonix-core' );
			return array( 'meta' => $meta, 'discount' => 0.0 );
		}

		// Native WooCommerce safeguard
		if ( method_exists( $coupon, 'is_valid_for_product' ) && ! $coupon->is_valid_for_product( $target, array( 'quantity' => $quantity ) ) ) {
			// Also allow fixed_cart if is_valid_for_cart() holds true for this item
			if ( 'fixed_cart' !== $coupon->get_discount_type() ) {
				$meta['message'] = __( 'عذراً، هذا الكوبون غير منطبق على هذا المنتج.', 'sonix-core' );
				return array( 'meta' => $meta, 'discount' => 0.0 );
			}
		}

		// 7. Compute exact discount amount according to WooCommerce coupon type
		$amount    = (float) $coupon->get_amount();
		$limit_x   = (int) $coupon->get_limit_usage_to_x_items();
		$eff_qty   = ( $limit_x > 0 ) ? min( $quantity, $limit_x ) : $quantity;
		$discount  = 0.0;

		switch ( $coupon->get_discount_type() ) {
			case 'percent':
				$applicable_total = $unit_price * $eff_qty;
				$discount         = $applicable_total * ( $amount / 100.0 );
				break;
			case 'fixed_product':
				$discount = $amount * $eff_qty;
				break;
			case 'fixed_cart':
				$discount = $amount;
				break;
			default:
				$meta['message'] = __( 'نوع الكوبون غير مدعوم للطلب المباشر.', 'sonix-core' );
				return array( 'meta' => $meta, 'discount' => 0.0 );
		}

		$discount = min( $subtotal, max( 0.0, round( $discount, $decimals ) ) );
		if ( $discount <= 0 ) {
			$meta['message'] = __( 'قيمة الخصم المحسوبة تساوي صفراً لهذا المنتج.', 'sonix-core' );
			return array( 'meta' => $meta, 'discount' => 0.0 );
		}

		$meta['valid'] = true;
		$currency      = self::get_currency_label();
		$meta['message'] = ( 'percent' === $coupon->get_discount_type() )
			? sprintf( 'تم تطبيق الكوبون %s بنجاح (خصم %s%% — وفّرت %s %s)', $canonical_code, rtrim( rtrim( number_format( $amount, 2, '.', '' ), '0' ), '.' ), self::format_amount( $discount ), $currency )
			: sprintf( 'تم تطبيق الكوبون %s بنجاح (خصم %s %s)', $canonical_code, self::format_amount( $discount ), $currency );

		return array(
			'meta'     => $meta,
			'discount' => $discount,
		);
	}

	private static function format_variation_summary( $variation ) {
		if ( ! $variation || ! is_a( $variation, 'WC_Product_Variation' ) ) {
			return '';
		}
		$attrs = $variation->get_variation_attributes();
		if ( empty( $attrs ) ) {
			return '';
		}
		$parts     = array();
		$parent_id = $variation->get_parent_id();
		foreach ( $attrs as $tax_key => $val ) {
			if ( '' === (string) $val ) {
				continue;
			}
			$clean_name = str_replace( 'attribute_', '', $tax_key );
			$label      = wc_attribute_label( $clean_name, wc_get_product( $parent_id ) );
			if ( taxonomy_exists( $clean_name ) ) {
				$term = get_term_by( 'slug', $val, $clean_name );
				if ( $term && ! is_wp_error( $term ) ) {
					$val = $term->name;
				}
			}
			$parts[] = $label . ': ' . $val;
		}
		return implode( ' | ', $parts );
	}

	/**
	 * Construct structured WhatsApp order URL strictly from verified WooCommerce product fields.
	 */
	public static function build_whatsapp_url( $parent, $variation, $quantity, $subtotal, $coupon_code, $discount_amount, $final_total, $variation_label = '' ) {
		$wa_number = function_exists( 'sonix_get_wa_number' ) ? sonix_get_wa_number() : '966548295936';
		$intro     = class_exists( 'SONIX_Settings' ) ? SONIX_Settings::get( 'wa_message_intro' ) : 'السلام عليكم، أرغب في إتمام الطلب التالي من متجر SONIX:';
		$footer    = class_exists( 'SONIX_Settings' ) ? SONIX_Settings::get( 'wa_message_footer' ) : 'يرجى تأكيد الطلب وتزويدي ببيانات الدفع والتفعيل.';
		$currency  = self::get_currency_label();

		$lines   = array();
		$lines[] = $intro;
		$lines[] = '----------------';
		$lines[] = 'المنتج: ' . $parent->get_name();

		// Real WooCommerce category / server terms only if assigned
		$cats = wp_get_post_terms( $parent->get_id(), 'product_cat', array( 'fields' => 'names' ) );
		if ( ! is_wp_error( $cats ) && ! empty( $cats ) ) {
			$lines[] = 'التصنيف: ' . implode( '، ', $cats );
		}

		$servers = taxonomy_exists( 'product_server' ) ? wp_get_post_terms( $parent->get_id(), 'product_server', array( 'fields' => 'names' ) ) : array();
		if ( ! is_wp_error( $servers ) && ! empty( $servers ) ) {
			$lines[] = 'السيرفر: ' . implode( '، ', $servers );
		}

		if ( '' !== $variation_label ) {
			$lines[] = 'الباقة المختارة: ' . $variation_label;
		}

		$duration = trim( (string) get_post_meta( $parent->get_id(), '_sonix_duration', true ) );
		if ( '' !== $duration ) {
			$lines[] = 'المدة: ' . $duration;
		}

		$lines[] = 'الكمية: ' . max( 1, (int) $quantity );

		if ( null !== $subtotal ) {
			$lines[] = 'السعر الأصلي: ' . self::format_amount( $subtotal ) . ' ' . $currency;
			if ( '' !== $coupon_code && $discount_amount > 0 ) {
				$lines[] = 'كوبون الخصم: ' . strtoupper( $coupon_code );
				$lines[] = 'قيمة الخصم: -' . self::format_amount( $discount_amount ) . ' ' . $currency;
			}
			$lines[] = 'الإجمالي النهائي: ' . self::format_amount( $final_total ) . ' ' . $currency;
		}

		$lines[] = 'رابط المنتج: ' . get_permalink( $parent->get_id() );
		$lines[] = '----------------';
		$lines[] = $footer;

		return 'https://wa.me/' . $wa_number . '?text=' . rawurlencode( implode( "\n", $lines ) );
	}

	public function ajax_calculate_order() {
		$nonce_ok = check_ajax_referer( 'sonix_wa_order_nonce', 'nonce', false );
		if ( ! $nonce_ok ) {
			wp_send_json_error(
				array(
					'message' => __( 'انتهت صلاحية الجلسة، يرجى تحديث الصفحة والمحاولة مرة أخرى.', 'sonix-core' ),
				),
				403
			);
		}

		$product_id   = isset( $_POST['product_id'] ) ? absint( wp_unslash( $_POST['product_id'] ) ) : 0;
		$variation_id = isset( $_POST['variation_id'] ) ? absint( wp_unslash( $_POST['variation_id'] ) ) : 0;
		$quantity     = isset( $_POST['quantity'] ) ? absint( wp_unslash( $_POST['quantity'] ) ) : 1;
		$coupon_code  = isset( $_POST['coupon_code'] ) ? sanitize_text_field( wp_unslash( $_POST['coupon_code'] ) ) : '';

		$res = self::evaluate_order( $product_id, $variation_id, $quantity, $coupon_code );
		if ( empty( $res['ok'] ) ) {
			wp_send_json_error( $res, 400 );
		}
		wp_send_json_success( $res );
	}

	public function shortcode_order_box( $atts ) {
		if ( ! function_exists( 'wc_get_product' ) ) {
			return '';
		}
		$atts = shortcode_atts( array( 'product_id' => 0 ), $atts );
		$pid  = absint( $atts['product_id'] ) ?: get_the_ID();
		$prod = $pid ? wc_get_product( $pid ) : null;
		if ( ! $prod ) {
			return '';
		}
		ob_start();
		self::render_order_box( $prod );
		return ob_get_clean();
	}

	/**
	 * Render the interactive Single Product Order Box:
	 * - Variation selector (for Variable WC products)
	 * - Quantity selector
	 * - Server-validated WC Coupon box + Original / Discount / Final price summary
	 * - Button 1 (Green): الطلب عبر واتساب
	 * - Button 2 (Red): دليل التفعيل
	 */
	public static function render_order_box( $product, $args = array() ) {
		if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
			return;
		}

		wp_enqueue_style( 'sonix-whatsapp-order' );
		wp_enqueue_script( 'sonix-whatsapp-order' );

		$product_id       = $product->get_id();
		$is_variable      = $product->is_type( 'variable' );
		$coupons_enabled  = class_exists( 'SONIX_Settings' ) ? SONIX_Settings::get_bool( 'enable_coupons', true ) : true;
		$wa_btn_text      = ! empty( $args['wa_button_text'] ) ? $args['wa_button_text'] : ( class_exists( 'SONIX_Settings' ) ? SONIX_Settings::get( 'wa_button_text', 'الطلب عبر واتساب' ) : 'الطلب عبر واتساب' );
		$guide_btn_text   = ! empty( $args['guide_button_text'] ) ? $args['guide_button_text'] : ( class_exists( 'SONIX_Settings' ) ? SONIX_Settings::get( 'guide_button_text', 'دليل التفعيل' ) : 'دليل التفعيل' );
		$coupon_ph        = ! empty( $args['coupon_placeholder'] ) ? $args['coupon_placeholder'] : ( class_exists( 'SONIX_Settings' ) ? SONIX_Settings::get( 'coupon_placeholder', 'أدخل كود الخصم (مثال: IPTV10)' ) : 'أدخل كود الخصم (مثال: IPTV10)' );
		$coupon_btn_text  = ! empty( $args['coupon_apply_text'] ) ? $args['coupon_apply_text'] : ( class_exists( 'SONIX_Settings' ) ? SONIX_Settings::get( 'coupon_apply_text', 'تطبيق الكوبون' ) : 'تطبيق الكوبون' );
		$show_guide_btn   = isset( $args['show_guide_button'] ) ? (bool) $args['show_guide_button'] : true;
		$guide_url        = ! empty( $args['guide_url'] ) ? $args['guide_url'] : ( function_exists( 'sonix_get_page_url' ) ? sonix_get_page_url( 'activation-guide', 'page-templates/template-activation-guide.php' ) : home_url( '/activation-guide/' ) );
		$nonce            = wp_create_nonce( 'sonix_wa_order_nonce' );
		$ajax_url         = admin_url( 'admin-ajax.php' );

		$variations_data  = array();
		$attr_options     = array();
		$default_var_id   = 0;

		if ( $is_variable ) {
			$attr_options     = $product->get_variation_attributes();
			$available_vars   = $product->get_available_variations();
			$default_attrs    = $product->get_default_attributes();
			foreach ( $available_vars as $av ) {
				$var_obj = wc_get_product( $av['variation_id'] );
				if ( ! $var_obj ) {
					continue;
				}
				$variations_data[] = array(
					'variation_id' => (int) $av['variation_id'],
					'attributes'   => $av['attributes'],
					'is_in_stock'  => (bool) $av['is_in_stock'],
					'price'        => (float) wc_get_price_to_display( $var_obj ),
					'price_text'   => self::format_amount( wc_get_price_to_display( $var_obj ) ) . ' ' . self::get_currency_label(),
				);
				if ( 0 === $default_var_id && ! empty( $default_attrs ) ) {
					$match = true;
					foreach ( $av['attributes'] as $ak => $av_val ) {
						$clean = str_replace( 'attribute_', '', $ak );
						if ( '' !== $av_val && ( ! isset( $default_attrs[ $clean ] ) || $default_attrs[ $clean ] !== $av_val ) ) {
							$match = false;
							break;
						}
					}
					if ( $match ) {
						$default_var_id = (int) $av['variation_id'];
					}
				}
			}
			if ( 0 === $default_var_id && 1 === count( $variations_data ) ) {
				$default_var_id = (int) $variations_data[0]['variation_id'];
			}
		}

		$initial_eval = self::evaluate_order( $product_id, $default_var_id, 1, '' );
		?>
		<div class="sonix-order-box"
			id="sonixOrderBox-<?php echo esc_attr( $product_id ); ?>"
			data-product-id="<?php echo esc_attr( $product_id ); ?>"
			data-is-variable="<?php echo $is_variable ? '1' : '0'; ?>"
			data-variation-id="<?php echo esc_attr( $default_var_id ); ?>"
			data-ajax-url="<?php echo esc_url( $ajax_url ); ?>"
			data-nonce="<?php echo esc_attr( $nonce ); ?>"
			data-variations="<?php echo esc_attr( wp_json_encode( $variations_data ) ); ?>">

			<?php if ( $is_variable && ! empty( $attr_options ) ) : ?>
				<div class="sonix-variations-wrap">
					<?php foreach ( $attr_options as $attr_name => $options ) : ?>
						<?php
						$select_key = 'attribute_' . sanitize_title( $attr_name );
						$label      = wc_attribute_label( $attr_name, $product );
						$def_val    = $product->get_variation_default_attribute( $attr_name );
						?>
						<div class="sonix-variation-field">
							<label for="sonix-attr-<?php echo esc_attr( $product_id . '-' . sanitize_title( $attr_name ) ); ?>">
								<?php echo esc_html( $label ); ?>
							</label>
							<select id="sonix-attr-<?php echo esc_attr( $product_id . '-' . sanitize_title( $attr_name ) ); ?>"
								class="sonix-variation-select"
								data-attr-key="<?php echo esc_attr( $select_key ); ?>">
								<option value=""><?php echo esc_html( sprintf( 'اختر %s...', $label ) ); ?></option>
								<?php
								if ( taxonomy_exists( $attr_name ) ) {
									$terms = wc_get_product_terms( $product_id, $attr_name, array( 'fields' => 'all' ) );
									foreach ( $terms as $term ) {
										if ( in_array( $term->slug, $options, true ) ) {
											printf(
												'<option value="%s" %s>%s</option>',
												esc_attr( $term->slug ),
												selected( $def_val, $term->slug, false ),
												esc_html( $term->name )
											);
										}
									}
								} else {
									foreach ( $options as $opt ) {
										printf(
											'<option value="%s" %s>%s</option>',
											esc_attr( $opt ),
											selected( $def_val, $opt, false ),
											esc_html( $opt )
										);
									}
								}
								?>
							</select>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<div class="sonix-qty-and-coupon-row">
				<div class="sonix-qty-control" aria-label="<?php esc_attr_e( 'الكمية', 'sonix-core' ); ?>">
					<span class="sonix-qty-label"><?php esc_html_e( 'الكمية:', 'sonix-core' ); ?></span>
					<div class="sonix-qty-stepper">
						<button type="button" class="sonix-qty-btn sonix-qty-minus" aria-label="<?php esc_attr_e( 'إنقاص الكمية', 'sonix-core' ); ?>">-</button>
						<input type="number" class="sonix-qty-input" value="1" min="1" max="99" inputmode="numeric" aria-label="<?php esc_attr_e( 'عدد الباقات', 'sonix-core' ); ?>">
						<button type="button" class="sonix-qty-btn sonix-qty-plus" aria-label="<?php esc_attr_e( 'زيادة الكمية', 'sonix-core' ); ?>">+</button>
					</div>
				</div>
			</div>

			<?php if ( $coupons_enabled ) : ?>
				<div class="sonix-coupon-box">
					<div class="sonix-coupon-input-row">
						<input type="text" class="sonix-coupon-input" placeholder="<?php echo esc_attr( $coupon_ph ); ?>" autocomplete="off" dir="auto">
						<button type="button" class="sonix-coupon-apply-btn">
							<i class="fas fa-tag"></i>
							<span><?php echo esc_html( $coupon_btn_text ); ?></span>
						</button>
						<button type="button" class="sonix-coupon-clear-btn" style="display:none;" title="<?php esc_attr_e( 'إزالة الكوبون', 'sonix-core' ); ?>">&times;</button>
					</div>
					<div class="sonix-coupon-status" role="status" aria-live="polite"></div>
				</div>
			<?php endif; ?>

			<div class="sonix-price-summary" style="<?php echo ( ! empty( $initial_eval['has_price'] ) ) ? '' : 'display:none;'; ?>">
				<div class="sonix-summary-row">
					<span><?php esc_html_e( 'السعر الأصلي:', 'sonix-core' ); ?></span>
					<strong class="sonix-summary-original"><?php echo esc_html( $initial_eval['formatted']['original'] ); ?></strong>
				</div>
				<div class="sonix-summary-row sonix-summary-discount-row" style="display:none;">
					<span><?php esc_html_e( 'الخصم المطبّق:', 'sonix-core' ); ?></span>
					<strong class="sonix-summary-discount" style="color:#10B981;">-0.00 <?php echo esc_html( self::get_currency_label() ); ?></strong>
				</div>
				<div class="sonix-summary-row sonix-summary-total-row">
					<span><?php esc_html_e( 'الإجمالي النهائي:', 'sonix-core' ); ?></span>
					<strong class="sonix-summary-final"><?php echo esc_html( $initial_eval['formatted']['final'] ); ?></strong>
				</div>
			</div>

			<div class="buy-actions">
				<a href="<?php echo esc_url( $initial_eval['whatsapp_url'] ); ?>"
					target="_blank"
					rel="noopener"
					class="btn-store btn-wa-action sonix-wa-order-btn <?php echo ! empty( $initial_eval['requires_variation'] ) ? 'is-awaiting-variation' : ''; ?>"
					data-requires-variation="<?php echo ! empty( $initial_eval['requires_variation'] ) ? '1' : '0'; ?>">
					<i class="fab fa-whatsapp"></i>
					<span><?php echo esc_html( $wa_btn_text ); ?></span>
				</a>

				<?php if ( $show_guide_btn ) : ?>
					<a href="<?php echo esc_url( $guide_url ); ?>" class="btn-store btn-guide-action">
						<i class="fas fa-play-circle"></i>
						<span><?php echo esc_html( $guide_btn_text ); ?></span>
					</a>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
}
