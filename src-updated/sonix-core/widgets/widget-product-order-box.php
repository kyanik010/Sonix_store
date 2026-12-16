<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Elementor Widget: صندوق الطلب عبر واتساب وتطبيق الكوبون SONIX
 * Allows placing/customizing the direct WhatsApp order box + server-side WC coupon box
 * inside single product Elementor templates or landing pages.
 */
class SONIX_Widget_Product_Order_Box extends \Elementor\Widget_Base {
	public function get_name() {
		return 'sonix-product-order-box';
	}
	public function get_title() {
		return __( 'صندوق الطلب عبر واتساب والكوبون SONIX', 'sonix-core' );
	}
	public function get_icon() {
		return 'eicon-whatsapp';
	}
	public function get_categories() {
		return array( 'sonix-elements' );
	}
	public function get_style_depends() {
		return array( 'sonix-whatsapp-order' );
	}
	public function get_script_depends() {
		return array( 'sonix-whatsapp-order' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_product',
			array( 'label' => __( 'إعدادات المنتج والأزرار', 'sonix-core' ) )
		);

		$this->add_control(
			'product_id',
			array(
				'label'       => __( 'معرّف المنتج في WooCommerce (اتركه 0 لاستخدام المنتج الحالي تلقائياً)', 'sonix-core' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 0,
				'min'         => 0,
			)
		);

		$this->add_control(
			'wa_button_text',
			array(
				'label'   => __( 'نص زر واتساب (الأخضر)', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'الطلب عبر واتساب',
			)
		);

		$this->add_control(
			'show_guide_button',
			array(
				'label'   => __( 'إظهار زر دليل التفعيل (الأحمر)', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::SWITCHER,
				'default' => 'yes',
			)
		);

		$this->add_control(
			'guide_button_text',
			array(
				'label'     => __( 'نص زر دليل التفعيل', 'sonix-core' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => 'دليل التفعيل',
				'condition' => array( 'show_guide_button' => 'yes' ),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		if ( ! function_exists( 'wc_get_product' ) || ! class_exists( 'SONIX_WhatsApp_Orders' ) ) {
			return;
		}
		$settings = $this->get_settings_for_display();
		$pid      = ! empty( $settings['product_id'] ) ? absint( $settings['product_id'] ) : get_the_ID();
		$product  = $pid ? wc_get_product( $pid ) : null;
		if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
			if ( class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance && \Elementor\Plugin::$instance->editor && \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<div class="sonix-notice" style="text-align:center;">اختر معرّف منتج WooCommerce من إعدادات العنصر أو استخدمه داخل صفحة منتج.</div>';
			}
			return;
		}

		SONIX_WhatsApp_Orders::render_order_box(
			$product,
			array(
				'wa_button_text'    => $settings['wa_button_text'],
				'guide_button_text' => $settings['guide_button_text'],
				'show_guide_button' => ( 'yes' === $settings['show_guide_button'] ),
			)
		);
	}
}
