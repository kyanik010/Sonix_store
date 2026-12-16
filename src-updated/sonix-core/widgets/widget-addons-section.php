<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Elementor Widget: «3 إضافات مستحيل تتخلى عنها»
 * Top standalone «تطبيق SONIX» showcase block + Two side-by-side WooCommerce product cards (IDs 172 & 173).
 */
class SONIX_Widget_Addons_Section extends \Elementor\Widget_Base {
	public function get_name() {
		return 'sonix-addons-section';
	}
	public function get_title() {
		return __( 'قسم 3 إضافات مستحيل تتخلى عنها SONIX', 'sonix-core' );
	}
	public function get_icon() {
		return 'eicon-apps';
	}
	public function get_categories() {
		return array( 'sonix-elements' );
	}
	public function get_style_depends() {
		return array( 'sonix-addons-section' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_header',
			array( 'label' => __( 'عنوان القسم والوصف', 'sonix-core' ) )
		);

		$this->add_control(
			'section_title',
			array(
				'label'   => __( 'عنوان القسم', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '3 إضافات مستحيل تتخلى عنها',
			)
		);

		$this->add_control(
			'section_desc',
			array(
				'label'   => __( 'وصف القسم', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => 'اختر الإضافة المناسبة لك واستمتع بتجربة SONIX المتكاملة',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_app_block',
			array( 'label' => __( 'كتلة تطبيق SONIX (مستقلة)', 'sonix-core' ) )
		);

		$this->add_control(
			'app_image',
			array(
				'label'   => __( 'أيقونة / صورة التطبيق', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array(
					'url' => sonix_core_asset_url( 'images/addons/' . rawurlencode( '٢٠٢٦١٢٠٨_٠٥٢٥٣٤.png' ) ),
				),
			)
		);

		$this->add_control(
			'app_title',
			array(
				'label'   => __( 'عنوان الكتلة', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'تطبيق SONIX',
			)
		);

		$this->add_control(
			'app_subtitle',
			array(
				'label'   => __( 'نص تعريفي مختصر (اختياري)', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'التطبيق الرسمي لمتابعة البث المباشر والمكتبة بجودة عالية وسهولة تامة',
			)
		);

		$this->add_control(
			'app_btn_text',
			array(
				'label'   => __( 'نص الزر', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'اكتشف التطبيق',
			)
		);

		$this->add_control(
			'app_custom_url',
			array(
				'label'       => __( 'رابط مخصص (اتركه فارغاً لاستخدام صفحة تطبيق SONIX المستوردة تلقائياً)', 'sonix-core' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'placeholder' => home_url( '/sonix-app/' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_wc_products',
			array( 'label' => __( 'بطاقتا منتجات WooCommerce', 'sonix-core' ) )
		);

		$this->add_control(
			'host_product_id',
			array(
				'label'   => __( 'معرّف المنتج الأول (هوست خاص فيك)', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 172,
				'min'     => 1,
			)
		);

		$this->add_control(
			'audio_product_id',
			array(
				'label'   => __( 'معرّف المنتج الثاني (اشتراك الصوتيات)', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 173,
				'min'     => 1,
			)
		);

		$this->add_control(
			'card_cta_text',
			array(
				'label'   => __( 'نص زر الشراء في البطاقتين', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'إتمام الطلب',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style',
			array(
				'label' => __( 'الألوان والتنسيق', 'sonix-core' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'section_bg',
			array(
				'label'     => __( 'خلفية القسم', 'sonix-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .sonix-addons-section' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => __( 'لون العنوان الرئيسي', 'sonix-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .sonix-addons-title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'price_color',
			array(
				'label'     => __( 'لون السعر في البطاقتين', 'sonix-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .sonix-addon-prod-price' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'cta_bg_color',
			array(
				'label'     => __( 'لون زر إتمام الطلب', 'sonix-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .sonix-addon-prod-cta' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .sonix-addons-title',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		if ( class_exists( 'SONIX_Settings' ) && ! SONIX_Settings::get_bool( 'show_addons_section', true ) ) {
			if ( class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance && \Elementor\Plugin::$instance->editor && \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<div class="sonix-notice" style="text-align:center;">قسم الإضافات مخفي حالياً من إعدادات متجر SONIX.</div>';
			}
			return;
		}

		wp_enqueue_style( 'sonix-addons-section' );

		$settings = $this->get_settings_for_display();
		$data     = class_exists( 'SONIX_Addons_Manager' ) ? SONIX_Addons_Manager::get_addons_section_data() : array();

		$sec_title = ! empty( $settings['section_title'] ) ? $settings['section_title'] : '3 إضافات مستحيل تتخلى عنها';
		$sec_desc  = ! empty( $settings['section_desc'] ) ? $settings['section_desc'] : 'اختر الإضافة المناسبة لك واستمتع بتجربة SONIX المتكاملة';
		$app_title = ! empty( $settings['app_title'] ) ? $settings['app_title'] : 'تطبيق SONIX';
		$app_sub   = isset( $settings['app_subtitle'] ) ? (string) $settings['app_subtitle'] : '';
		$app_btn   = ! empty( $settings['app_btn_text'] ) ? $settings['app_btn_text'] : 'اكتشف التطبيق';
		$app_img   = ! empty( $settings['app_image']['url'] ) ? $settings['app_image']['url'] : ( $data['app_image'] ?? '' );
		$app_url   = ! empty( $settings['app_custom_url']['url'] ) ? $settings['app_custom_url']['url'] : ( $data['app_url'] ?? '#sonix-app-pending' );

		$host_id   = ! empty( $settings['host_product_id'] ) ? absint( $settings['host_product_id'] ) : 172;
		$audio_id  = ! empty( $settings['audio_product_id'] ) ? absint( $settings['audio_product_id'] ) : 173;
		$cta_label = ! empty( $settings['card_cta_text'] ) ? $settings['card_cta_text'] : 'إتمام الطلب';

		$cards = array(
			$this->resolve_card( $host_id, 'SONIX-HOST-172', 'هوست خاص فيك', 'images/addons/' . rawurlencode( '٢٠٢٦١٢٠٨_٠٥٢٤٤٥.png' ), $cta_label ),
			$this->resolve_card( $audio_id, 'SONIX-AUDIO-173', 'اشتراك الصوتيات', 'images/addons/' . rawurlencode( '٢٠٢٦١٢٠٨_٠٥٢٣٥٦.png' ), $cta_label ),
		);
		?>
		<section class="sonix-addons-section" id="sonix-addons" data-aos="fade-up">
			<div class="container">
				<div class="sonix-addons-header">
					<h2 class="sonix-addons-title"><?php echo esc_html( $sec_title ); ?></h2>
					<?php if ( '' !== trim( $sec_desc ) ) : ?>
						<p class="sonix-addons-desc"><?php echo esc_html( $sec_desc ); ?></p>
					<?php endif; ?>
				</div>

				<div class="sonix-addons-stack">
					<div class="sonix-addon-app-card">
						<div class="sonix-addon-app-media">
							<img src="<?php echo esc_url( $app_img ); ?>" alt="<?php echo esc_attr( $app_title ); ?>" loading="lazy">
						</div>
						<div class="sonix-addon-app-info">
							<h3 class="sonix-addon-app-title"><?php echo esc_html( $app_title ); ?></h3>
							<?php if ( '' !== trim( $app_sub ) ) : ?>
								<p class="sonix-addon-app-sub"><?php echo esc_html( $app_sub ); ?></p>
							<?php endif; ?>
						</div>
						<div class="sonix-addon-app-action">
							<a href="<?php echo esc_url( $app_url ); ?>" class="sonix-addon-app-btn">
								<span><?php echo esc_html( $app_btn ); ?></span>
								<i class="fas fa-arrow-left"></i>
							</a>
						</div>
					</div>

					<div class="sonix-addons-products-grid">
						<?php foreach ( $cards as $card ) : ?>
							<article class="sonix-addon-product-card">
								<a href="<?php echo esc_url( $card['permalink'] ); ?>" class="sonix-addon-prod-thumb">
									<img src="<?php echo esc_url( $card['image'] ); ?>" alt="<?php echo esc_attr( $card['title'] ); ?>" loading="lazy">
								</a>
								<div class="sonix-addon-prod-body">
									<a href="<?php echo esc_url( $card['permalink'] ); ?>" class="sonix-addon-prod-title"><?php echo esc_html( $card['title'] ); ?></a>
									<?php if ( $card['has_price'] ) : ?>
										<div class="sonix-addon-prod-price">
											<span><?php echo esc_html( $card['price_num'] ); ?></span>
											<span class="sonix-addon-prod-currency"><?php echo esc_html( $card['currency'] ); ?></span>
										</div>
									<?php else : ?>
										<div class="sonix-addon-prod-pending"><?php esc_html_e( 'السعر قيد التحديد في WooCommerce', 'sonix-core' ); ?></div>
									<?php endif; ?>
								</div>
								<div class="sonix-addon-prod-footer">
									<?php if ( $card['published'] ) : ?>
										<a href="<?php echo esc_url( $card['permalink'] ); ?>" class="sonix-addon-prod-cta">
											<span><?php echo esc_html( $card['cta_text'] ); ?></span>
											<i class="fas fa-arrow-circle-left"></i>
										</a>
									<?php else : ?>
										<span class="sonix-addon-prod-cta is-disabled" aria-disabled="true">
											<span><?php echo esc_html( $card['cta_text'] ); ?></span>
										</span>
									<?php endif; ?>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</section>
		<?php
	}

	private function resolve_card( $pid, $sku, $fallback_title, $asset_rel, $cta_label ) {
		$product = null;
		if ( function_exists( 'wc_get_product' ) ) {
			$cand = wc_get_product( $pid );
			if ( $cand && is_a( $cand, 'WC_Product' ) && 'publish' === get_post_status( $pid ) ) {
				$product = $cand;
			}
			if ( ! $product ) {
				$by_sku = wc_get_product_id_by_sku( $sku );
				if ( $by_sku > 0 && 'publish' === get_post_status( $by_sku ) ) {
					$product = wc_get_product( $by_sku );
				}
			}
		}

		$fallback_img = sonix_core_asset_url( $asset_rel );
		if ( ! $product ) {
			return array(
				'published' => false,
				'title'     => $fallback_title,
				'image'     => $fallback_img,
				'permalink' => '#',
				'has_price' => false,
				'price_num' => '',
				'currency'  => class_exists( 'SONIX_WhatsApp_Orders' ) ? SONIX_WhatsApp_Orders::get_currency_label() : 'ر.س',
				'cta_text'  => $cta_label,
			);
		}

		$real_id   = $product->get_id();
		$img_id    = $product->get_image_id();
		$img_url   = $img_id ? wp_get_attachment_image_url( $img_id, 'large' ) : '';
		$raw_price = $product->get_price();
		$has_price = ( '' !== (string) $raw_price && is_numeric( $raw_price ) );

		return array(
			'published' => true,
			'title'     => $product->get_name(),
			'image'     => $img_url ? $img_url : $fallback_img,
			'permalink' => get_permalink( $real_id ),
			'has_price' => $has_price,
			'price_num' => $has_price ? SONIX_WhatsApp_Orders::format_amount( wc_get_price_to_display( $product ) ) : '',
			'currency'  => SONIX_WhatsApp_Orders::get_currency_label(),
			'cta_text'  => $cta_label,
		);
	}
}
