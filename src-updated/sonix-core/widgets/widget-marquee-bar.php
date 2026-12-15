<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SONIX_Widget_Marquee_Bar extends \Elementor\Widget_Base {
	public function get_name() {
		return 'sonix-marquee-bar';
	}
	public function get_title() {
		return __( 'شريط العروض المتحرك SONIX', 'sonix-core' );
	}
	public function get_icon() {
		return 'eicon-announcement';
	}
	public function get_categories() {
		return array( 'sonix-elements' );
	}
	public function get_style_depends() {
		return array( 'sonix-page-home' );
	}
	public function get_script_depends() {
		return array( 'sonix-store-ui' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_items',
			array(
				'label' => __( 'عناصر الشريط المتحرك', 'sonix-core' ),
			)
		);

		$this->add_control(
			'coupon_code',
			array(
				'label'   => __( 'كود الخصم البارز (اختياري)', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'IPTV10',
			)
		);

		$this->add_control(
			'coupon_prefix',
			array(
				'label'   => __( 'نص قبل الكود', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'كود الخصم:',
			)
		);

		$this->add_control(
			'coupon_suffix',
			array(
				'label'   => __( 'نص بعد الكود', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'خصم 10% فوري',
			)
		);

		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'icon_class',
			array(
				'label'   => __( 'أيقونة Font Awesome', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'fas fa-bolt',
			)
		);
		$repeater->add_control(
			'text',
			array(
				'label'   => __( 'النص', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'تفعيل فوري وآلي خلال ثوانٍ',
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => __( 'رسائل الشريط', 'sonix-core' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ text }}}',
				'default'     => array(
					array( 'icon_class' => 'fas fa-bolt', 'text' => 'تفعيل فوري وآلي خلال ثوانٍ' ),
					array( 'icon_class' => 'fas fa-shield-alt', 'text' => 'ضمان ذهبي شامل طوال فترة الاشتراك' ),
					array( 'icon_class' => 'fas fa-headset', 'text' => 'دعم فني متواصل على مدار الساعة 24/7' ),
					array( 'icon_class' => 'fas fa-users', 'text' => 'أكثر من +3,500 عميل يثقون بSONIX' ),
				),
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
			'bar_bg',
			array(
				'label'     => __( 'لون خلفية الشريط', 'sonix-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .top-bar-marquee' => 'background: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$code     = trim( (string) $settings['coupon_code'] );
		$items    = ! empty( $settings['items'] ) ? $settings['items'] : array();
		?>
		<div class="hero-wide-container">
			<div class="home-marquee-card" data-aos="fade-up" style="margin-top: 14px; margin-bottom: 8px;">
				<div class="top-bar-marquee">
					<div class="top-bar-track">
						<?php for ( $g = 0; $g < 2; $g++ ) : ?>
							<div class="top-bar-group"<?php echo 1 === $g ? ' aria-hidden="true"' : ''; ?>>
								<?php if ( '' !== $code ) : ?>
									<div class="top-bar-item highlight-item">
										<i class="fas fa-tag"></i>
										<span>
											<?php echo esc_html( $settings['coupon_prefix'] ); ?>
											<span class="promo-code" data-coupon-code="<?php echo esc_attr( $code ); ?>" onclick="if(typeof window.copyCouponCode==='function'){window.copyCouponCode(this.getAttribute('data-coupon-code'));}" title="انقر لنسخ الكود">
												<?php echo esc_html( $code ); ?> <i class="fas fa-copy"></i>
											</span>
											<?php echo esc_html( $settings['coupon_suffix'] ); ?>
										</span>
									</div>
								<?php endif; ?>
								<?php foreach ( $items as $item ) : ?>
									<div class="top-bar-item">
										<i class="<?php echo esc_attr( $item['icon_class'] ); ?>"></i>
										<span><?php echo esc_html( $item['text'] ); ?></span>
									</div>
								<?php endforeach; ?>
							</div>
						<?php endfor; ?>
					</div>
				</div>
			</div>
		</div>
		<?php
	}
}
