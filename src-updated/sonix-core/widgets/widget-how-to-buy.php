<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SONIX_Widget_How_To_Buy extends \Elementor\Widget_Base {
	public function get_name() {
		return 'sonix-how-to-buy';
	}
	public function get_title() {
		return __( 'خطوات الشراء SONIX (3 خطوات)', 'sonix-core' );
	}
	public function get_icon() {
		return 'eicon-number-field';
	}
	public function get_categories() {
		return array( 'sonix-elements' );
	}
	public function get_style_depends() {
		return array( 'sonix-page-home' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_header',
			array( 'label' => __( 'عنوان القسم', 'sonix-core' ) )
		);
		$this->add_control(
			'eyebrow',
			array(
				'label'   => __( 'الشارة العلوية', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'رحلة الشراء',
			)
		);
		$this->add_control(
			'title',
			array(
				'label'   => __( 'العنوان الرئيسي', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'كيف تشتري من SONIX؟',
			)
		);
		$this->add_control(
			'subtitle',
			array(
				'label'   => __( 'الوصف الفرعي', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '3 خطوات بسيطة وسريعة للحصول على اشتراكك',
			)
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'section_steps',
			array( 'label' => __( 'الخطوات', 'sonix-core' ) )
		);

		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'num',
			array(
				'label'   => __( 'الرقم', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '1',
			)
		);
		$repeater->add_control(
			'icon',
			array(
				'label'   => __( 'أيقونة Font Awesome', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'fas fa-tv',
			)
		);
		$repeater->add_control(
			'step_title',
			array(
				'label'   => __( 'عنوان الخطوة', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'اختر اشتراكك',
			)
		);
		$repeater->add_control(
			'step_desc',
			array(
				'label'   => __( 'وصف الخطوة', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => 'تصفح باقاتنا الواسعة واختر ما يناسبك من IPTV والخدمات الرقمية',
			)
		);
		$repeater->add_control(
			'is_active',
			array(
				'label'   => __( 'تمييز الخطوة (Active)', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::SWITCHER,
				'default' => '',
			)
		);

		$this->add_control(
			'steps',
			array(
				'label'       => __( 'قائمة الخطوات', 'sonix-core' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ num }}} - {{{ step_title }}}',
				'default'     => array(
					array(
						'num'        => '1',
						'icon'       => 'fas fa-tv',
						'step_title' => 'اختر اشتراكك',
						'step_desc'  => 'تصفح باقاتنا الواسعة واختر ما يناسبك من IPTV والخدمات الرقمية',
						'is_active'  => '',
					),
					array(
						'num'        => '2',
						'icon'       => 'fas fa-credit-card',
						'step_title' => 'ادفع بأمان',
						'step_desc'  => 'ادفع بطريقتك المفضلة: مدى، فيزا، STC Pay، أو Apple Pay',
						'is_active'  => '',
					),
					array(
						'num'        => '3',
						'icon'       => 'fas fa-bolt',
						'step_title' => 'استمتع فوراً',
						'step_desc'  => 'يُفعَّل اشتراكك فوراً بعد إتمام الطلب وتصلك بيانات التشغيل مباشرة',
						'is_active'  => 'yes',
					),
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$steps    = ! empty( $settings['steps'] ) ? $settings['steps'] : array();
		?>
		<section class="home-section">
			<div class="container">
				<div class="home-section-title" data-aos="fade-up">
					<div class="eyebrow"><i class="fas fa-route"></i> <?php echo esc_html( $settings['eyebrow'] ); ?></div>
					<h2><?php echo esc_html( $settings['title'] ); ?></h2>
					<p><?php echo esc_html( $settings['subtitle'] ); ?></p>
				</div>
				<div class="how-section-wrap">
					<div class="how-grid" data-aos="fade-up" data-aos-delay="100">
						<?php foreach ( $steps as $step ) : ?>
							<div class="how-step <?php echo 'yes' === $step['is_active'] ? 'how-step-active' : ''; ?>">
								<div class="how-step-num"><?php echo esc_html( $step['num'] ); ?></div>
								<div class="how-step-icon"><i class="<?php echo esc_attr( $step['icon'] ); ?>"></i></div>
								<div class="how-step-title"><?php echo esc_html( $step['step_title'] ); ?></div>
								<div class="how-step-desc"><?php echo esc_html( $step['step_desc'] ); ?></div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</section>
		<?php
	}
}
