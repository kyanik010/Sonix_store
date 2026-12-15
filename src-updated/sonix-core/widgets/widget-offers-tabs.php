<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SONIX_Widget_Offers_Tabs extends \Elementor\Widget_Base {
	public function get_name() {
		return 'sonix-offers-tabs';
	}
	public function get_title() {
		return __( 'العروض والخصومات والكوبونات SONIX', 'sonix-core' );
	}
	public function get_icon() {
		return 'eicon-price-list';
	}
	public function get_categories() {
		return array( 'sonix-elements' );
	}
	public function get_style_depends() {
		return array( 'sonix-page-offers', 'sonix-page-home' );
	}
	public function get_script_depends() {
		return array( 'sonix-offers-js', 'sonix-store-ui' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_hero',
			array( 'label' => __( 'مقدمة صفحة العروض', 'sonix-core' ) )
		);
		$this->add_control(
			'title',
			array(
				'label'   => __( 'العنوان الرئيسي', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'عروض IPTV بأسعار خاصة',
			)
		);
		$this->add_control(
			'subtitle',
			array(
				'label'   => __( 'النص الوصفي', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => 'اختر اشتراكك من أفضل سيرفرات IPTV، واستفد من الأسعار المخفّضة والتفعيل الفوري والدعم المتواصل.',
			)
		);
		$this->add_control(
			'show_wc_coupons',
			array(
				'label'   => __( 'عرض كوبونات WooCommerce النشطة تلقائياً', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::SWITCHER,
				'default' => 'yes',
			)
		);
		$this->add_control(
			'include_global_coupons',
			array(
				'label'       => __( 'تضمين الكوبونات العامة في كل التبويبات', 'sonix-core' ),
				'description' => __( 'عند الإيقاف، تظهر فقط الكوبونات المربوطة بتصنيف الجهاز أو منتجاته داخل WooCommerce.', 'sonix-core' ),
				'type'        => \Elementor\Controls_Manager::SWITCHER,
				'default'     => '',
			)
		);
		$this->add_control(
			'show_wc_sales',
			array(
				'label'   => __( 'عرض منتجات WooCommerce المخفضة تلقائياً', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::SWITCHER,
				'default' => 'yes',
			)
		);
		$this->end_controls_section();
	}

	private function is_coupon_valid_now( $coupon_obj ) {
		if ( ! $coupon_obj || ! is_a( $coupon_obj, 'WC_Coupon' ) ) {
			return false;
		}
		if ( '' === trim( (string) $coupon_obj->get_code() ) ) {
			return false;
		}
		$expires = $coupon_obj->get_date_expires();
		if ( $expires && $expires->getTimestamp() < time() ) {
			return false;
		}
		$usage_limit = (int) $coupon_obj->get_usage_limit();
		if ( $usage_limit > 0 && (int) $coupon_obj->get_usage_count() >= $usage_limit ) {
			return false;
		}
		return true;
	}

	private function coupon_matches_device_tab( $coupon_obj, $target_term_ids, $include_global = false ) {
		if ( empty( $target_term_ids ) ) {
			return false;
		}

		$excluded_cats = array_map( 'intval', (array) $coupon_obj->get_excluded_product_categories() );
		if ( ! empty( $excluded_cats ) && ! empty( array_intersect( $target_term_ids, $excluded_cats ) ) ) {
			return false;
		}

		$included_cats = array_map( 'intval', (array) $coupon_obj->get_product_categories() );
		if ( ! empty( $included_cats ) ) {
			return ! empty( array_intersect( $target_term_ids, $included_cats ) );
		}

		$included_products = array_map( 'intval', (array) $coupon_obj->get_product_ids() );
		if ( ! empty( $included_products ) ) {
			foreach ( $included_products as $pid ) {
				if ( has_term( $target_term_ids, 'product_cat', $pid ) ) {
					return true;
				}
			}
			return false;
		}

		return (bool) $include_global;
	}

	private function render_tab_content( $dev_slug, $dev_label, $show_coupons, $show_sales, $include_global = false ) {
		$dev_term        = ( class_exists( 'WooCommerce' ) && taxonomy_exists( 'product_cat' ) ) ? get_term_by( 'slug', $dev_slug, 'product_cat' ) : null;
		$target_term_ids = array();
		if ( $dev_term && ! is_wp_error( $dev_term ) ) {
			$child_ids       = get_term_children( (int) $dev_term->term_id, 'product_cat' );
			$target_term_ids = array_merge(
				array( (int) $dev_term->term_id ),
				is_array( $child_ids ) ? array_map( 'intval', $child_ids ) : array()
			);
		}

		$coupons = array();
		if ( 'yes' === $show_coupons && class_exists( 'WooCommerce' ) && ! empty( $target_term_ids ) ) {
			$raw_coupons = get_posts(
				array(
					'post_type'      => 'shop_coupon',
					'post_status'    => 'publish',
					'posts_per_page' => 50,
					'orderby'        => 'date',
					'order'          => 'DESC',
					'no_found_rows'  => true,
				)
			);
			foreach ( $raw_coupons as $cpost ) {
				$coupon_obj = new WC_Coupon( $cpost->ID );
				if ( ! $this->is_coupon_valid_now( $coupon_obj ) ) {
					continue;
				}
				if ( ! $this->coupon_matches_device_tab( $coupon_obj, $target_term_ids, $include_global ) ) {
					continue;
				}
				$coupons[] = $coupon_obj;
				if ( count( $coupons ) >= 6 ) {
					break;
				}
			}
		}

		$sale_products = null;
		if ( 'yes' === $show_sales && class_exists( 'WooCommerce' ) && function_exists( 'wc_get_product_ids_on_sale' ) && ! empty( $target_term_ids ) ) {
			$sale_ids = wc_get_product_ids_on_sale();
			if ( ! empty( $sale_ids ) ) {
				$args = array(
					'post_type'      => 'product',
					'post_status'    => 'publish',
					'post__in'       => array_map( 'intval', $sale_ids ),
					'posts_per_page' => 12,
					'no_found_rows'  => true,
					'tax_query'      => array(
						array(
							'taxonomy' => 'product_cat',
							'field'    => 'term_id',
							'terms'    => $target_term_ids,
						),
					),
				);
				$sale_products = new WP_Query( $args );
			}
		}

		$has_anything = ! empty( $coupons ) || ( $sale_products && $sale_products->have_posts() );

		if ( ! $has_anything ) :
			?>
			<div class="offers-empty-state" style="display:block;">
				<i class="fas fa-ticket-alt"></i>
				<h3>لا توجد عروض أو كوبونات متوفرة لقسم <?php echo esc_html( $dev_label ); ?> حالياً</h3>
				<p>لم يتم تفعيل كود خصم لهذا القسم في لوحة التحكم بعد، تفضل بمتابعة العروض المتاحة في الأقسام الأخرى.</p>
			</div>
			<?php
			return;
		endif;

		if ( ! empty( $coupons ) ) :
			?>
			<div class="sonix-offer-coupon-grid">
				<?php
				foreach ( $coupons as $coupon_obj ) :
					$code      = strtoupper( $coupon_obj->get_code() );
					$amount    = $coupon_obj->get_amount();
					$ctype     = $coupon_obj->get_discount_type();
					$disc_text = ( 'percent' === $ctype ) ? 'خصم ' . $amount . '%' : 'خصم ' . $amount . ' ر.س';
					?>
					<div class="sonix-offer-coupon-card">
						<div class="sonix-offer-coupon-head">
							<span class="sonix-chip"><?php echo esc_html( $disc_text ); ?></span>
							<button type="button" class="sonix-offer-code-badge" data-coupon-code="<?php echo esc_attr( $code ); ?>" onclick="if(typeof window.copyCouponCode==='function'){window.copyCouponCode(this.getAttribute('data-coupon-code'));}" title="نسخ الكود">
								<span><?php echo esc_html( $code ); ?></span>
								<i class="fas fa-copy"></i>
							</button>
						</div>
						<p style="margin:0; font-size:13.5px; color:var(--text-muted);">
							<?php echo esc_html( $coupon_obj->get_description() ?: 'استخدم الكود داخل صفحة المنتج عند الطلب عبر واتساب للحصول على الخصم الفوري.' ); ?>
						</p>
					</div>
				<?php endforeach; ?>
			</div>
			<?php
		endif;

		if ( $sale_products && $sale_products->have_posts() ) :
			?>
			<div class="server-products-grid" style="grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));">
				<?php
				while ( $sale_products->have_posts() ) :
					$sale_products->the_post();
					$wc_product = wc_get_product( get_the_ID() );
					if ( $wc_product && is_a( $wc_product, 'WC_Product' ) ) {
						sonix_core_render_product_card( $wc_product );
					}
				endwhile;
				wp_reset_postdata();
				?>
			</div>
			<?php
		endif;
	}

	protected function render() {
		$settings       = $this->get_settings_for_display();
		$include_global = ( isset( $settings['include_global_coupons'] ) && 'yes' === $settings['include_global_coupons'] );
		?>
		<div class="offers-page">
			<section class="offers-hero">
				<nav class="offers-breadcrumb" aria-label="مسار التنقل">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">الرئيسية</a>
					<i class="fas fa-chevron-left"></i>
					<span>عروض IPTV</span>
				</nav>
				<h1><?php echo esc_html( $settings['title'] ); ?></h1>
				<p><?php echo esc_html( $settings['subtitle'] ); ?></p>
			</section>

			<div class="device-tabs" id="deviceTabs" data-aos="fade-up">
				<button type="button" class="device-tab is-active" data-device-target="android"><i class="fab fa-android"></i> أجهزة أندرويد</button>
				<button type="button" class="device-tab" data-device-target="ios"><i class="fab fa-apple"></i> آيفون وآيباد</button>
				<button type="button" class="device-tab" data-device-target="smart-tv"><i class="fas fa-tv"></i> Smart TV وPC</button>
			</div>

			<div class="device-section-container" id="device-section-android" style="display:block;">
				<?php $this->render_tab_content( 'android', 'أجهزة أندرويد', $settings['show_wc_coupons'], $settings['show_wc_sales'], $include_global ); ?>
			</div>
			<div class="device-section-container" id="device-section-ios" style="display:none;">
				<?php $this->render_tab_content( 'apple', 'آيفون وآيباد', $settings['show_wc_coupons'], $settings['show_wc_sales'], $include_global ); ?>
			</div>
			<div class="device-section-container" id="device-section-smart-tv" style="display:none;">
				<?php $this->render_tab_content( 'smart-tv', 'Smart TV وPC', $settings['show_wc_coupons'], $settings['show_wc_sales'], $include_global ); ?>
			</div>
		</div>
		<?php
	}
}
