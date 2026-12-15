<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SONIX_Widget_Stats_Strip extends \Elementor\Widget_Base {
	public function get_name() {
		return 'sonix-stats-strip';
	}
	public function get_title() {
		return __( 'شريط الإحصائيات المتحركة SONIX', 'sonix-core' );
	}
	public function get_icon() {
		return 'eicon-counter';
	}
	public function get_categories() {
		return array( 'sonix-elements' );
	}
	public function get_style_depends() {
		return array( 'sonix-page-home' );
	}
	public function get_script_depends() {
		return array( 'sonix-home-js' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_stats',
			array( 'label' => __( 'بطاقات الإحصائيات', 'sonix-core' ) )
		);

		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'icon',
			array(
				'label'   => __( 'أيقونة Font Awesome', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'fas fa-users',
			)
		);
		$repeater->add_control(
			'number',
			array(
				'label'   => __( 'الرقم', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '3500',
			)
		);
		$repeater->add_control(
			'animate_counter',
			array(
				'label'   => __( 'تفعيل العدّاد المتحرك', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::SWITCHER,
				'default' => 'yes',
			)
		);
		$repeater->add_control(
			'symbol',
			array(
				'label'   => __( 'الرمز (+ / ★ / /7)', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '+',
			)
		);
		$repeater->add_control(
			'label',
			array(
				'label'   => __( 'التسمية', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'عميل راضٍ ومستمر',
			)
		);

		$this->add_control(
			'stats',
			array(
				'label'       => __( 'الإحصائيات', 'sonix-core' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ number }}}{{{ symbol }}} - {{{ label }}}',
				'default'     => array(
					array( 'icon' => 'fas fa-users', 'number' => '3500', 'animate_counter' => 'yes', 'symbol' => '+', 'label' => 'عميل راضٍ ومستمر' ),
					array( 'icon' => 'fas fa-tv', 'number' => '150', 'animate_counter' => 'yes', 'symbol' => '+', 'label' => 'باقة واشتراك رقمي' ),
					array( 'icon' => 'fas fa-star', 'number' => '4.9', 'animate_counter' => '', 'symbol' => '★', 'label' => 'متوسط تقييم الخدمة' ),
					array( 'icon' => 'fas fa-headset', 'number' => '24', 'animate_counter' => '', 'symbol' => '/7', 'label' => 'ساعة دعم فني مباشر' ),
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$stats    = ! empty( $settings['stats'] ) ? $settings['stats'] : array();
		?>
		<section class="home-section" style="padding-top:0;">
			<div class="container">
				<div class="stats-section" data-aos="fade-up">
					<div class="stats-grid">
						<?php foreach ( $stats as $item ) : ?>
							<div class="stat-item">
								<div class="stat-icon-wrap"><i class="<?php echo esc_attr( $item['icon'] ); ?>"></i></div>
								<div class="stat-number">
									<span<?php echo 'yes' === $item['animate_counter'] ? ' data-target="' . esc_attr( preg_replace( '/[^0-9]/', '', $item['number'] ) ) . '"' : ''; ?>>
										<?php echo esc_html( $item['number'] ); ?>
									</span><span class="stat-symbol"><?php echo esc_html( $item['symbol'] ); ?></span>
								</div>
								<div class="stat-label"><?php echo esc_html( $item['label'] ); ?></div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</section>
		<?php
	}
}
