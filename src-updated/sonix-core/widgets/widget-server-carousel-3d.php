<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SONIX_Widget_Server_Carousel_3D extends \Elementor\Widget_Base {
	public function get_name() {
		return 'sonix-server-carousel-3d';
	}
	public function get_title() {
		return __( 'مروحة السيرفرات ثلاثية الأبعاد SONIX', 'sonix-core' );
	}
	public function get_icon() {
		return 'eicon-carousel';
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
			'section_header',
			array(
				'label' => __( 'عنوان القسم', 'sonix-core' ),
			)
		);

		$this->add_control(
			'title',
			array(
				'label'   => __( 'العنوان الرئيسي', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'اختر اشتراكك المفضل',
			)
		);

		$this->add_control(
			'subtitle',
			array(
				'label'   => __( 'الوصف الفرعي', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => 'تصفح أقوى باقات البث الرقمي واستمتع بتفعيل فوري وثبات فائق 4K',
			)
		);

		$this->add_control(
			'show_pointer',
			array(
				'label'   => __( 'إظهار أيقونة التوجيه', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::SWITCHER,
				'default' => 'yes',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_servers',
			array(
				'label' => __( 'بطاقات السيرفرات', 'sonix-core' ),
			)
		);

		$shop_url = function_exists( 'sonix_get_products_page_url' ) ? sonix_get_products_page_url() : '/shop/';

		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'name',
			array(
				'label'   => __( 'اسم السيرفر', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'اشتراك نيو',
			)
		);
		$repeater->add_control(
			'tagline',
			array(
				'label'   => __( 'الشعار اللفظي (Tagline)', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'بث مستقر وجودة 4K ⚡',
			)
		);
		$repeater->add_control(
			'desc',
			array(
				'label'   => __( 'الوصف المختصر', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => 'سيرفر عالي الثبات والجودة',
			)
		);
		$repeater->add_control(
			'logo',
			array(
				'label'   => __( 'شعار السيرفر', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array(
					'url' => sonix_core_asset_url( 'images/brands/neo-logo.png' ),
				),
			)
		);
		$repeater->add_control(
			'link',
			array(
				'label'   => __( 'رابط السيرفر', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::URL,
				'default' => array( 'url' => add_query_arg( 'server', 'neo', $shop_url ) ),
			)
		);

		$this->add_control(
			'servers',
			array(
				'label'       => __( 'السيرفرات', 'sonix-core' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ name }}}',
				'default'     => array(
					array(
						'name'    => 'اشتراك نيو',
						'tagline' => 'بث مستقر وجودة 4K ⚡',
						'desc'    => 'سيرفر نيو الشهير للأجهزة الضعيفة',
						'logo'    => array( 'url' => sonix_core_asset_url( 'images/brands/neo-logo.png' ) ),
						'link'    => array( 'url' => add_query_arg( 'server', 'neo', $shop_url ) ),
					),
					array(
						'name'    => 'اشتراك فولتشر',
						'tagline' => 'بث مستقر وجودة 4K ⚡',
						'desc'    => 'اشتراك فولتشر عالي الثبات والجودة',
						'logo'    => array( 'url' => sonix_core_asset_url( 'images/brands/vulture-logo.png' ) ),
						'link'    => array( 'url' => add_query_arg( 'server', 'vulture', $shop_url ) ),
					),
					array(
						'name'    => 'اشتراك 4KLike',
						'tagline' => 'الباقة الاقتصادية ثبات فائق وجودة عالية',
						'desc'    => 'الباقة الاقتصادية بثبات فائق وجودة عالية على جميع الأجهزة.',
						'logo'    => array( 'url' => sonix_core_asset_url( 'images/brands/4klike-logo.png' ) ),
						'link'    => array( 'url' => add_query_arg( 'server', '4klike', $shop_url ) ),
					),
					array(
						'name'    => 'اشتراك فالكون',
						'tagline' => 'بث مستقر وجودة 4K ⚡',
						'desc'    => 'سيرفر عالي الثبات والجودة 4K / FHD.',
						'logo'    => array( 'url' => sonix_core_asset_url( 'images/brands/falcon-logo.png' ) ),
						'link'    => array( 'url' => add_query_arg( 'server', 'falcon', $shop_url ) ),
					),
					array(
						'name'    => 'اشتراك Xline',
						'tagline' => 'الجودة عالية 4K حقيقي وثبات فائق',
						'desc'    => 'سيرفر Xline للبث المباشر بجودة عالية وثبات فائق',
						'logo'    => array( 'url' => sonix_core_asset_url( 'images/brands/xline-logo.png' ) ),
						'link'    => array( 'url' => add_query_arg( 'server', 'xline', $shop_url ) ),
					),
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style',
			array(
				'label' => __( 'التنسيق والألوان', 'sonix-core' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => __( 'لون العنوان', 'sonix-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .osma-server-title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .osma-server-title',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$servers  = ! empty( $settings['servers'] ) ? $settings['servers'] : array();
		if ( empty( $servers ) ) {
			return;
		}
		?>
		<section class="osma-server-section" data-aos="fade-up">
			<div class="container">
				<div class="osma-server-header">
					<h2 class="osma-server-title"><?php echo esc_html( $settings['title'] ); ?></h2>
					<p class="osma-server-sub"><?php echo esc_html( $settings['subtitle'] ); ?></p>
					<?php if ( 'yes' === $settings['show_pointer'] ) : ?>
						<div class="osma-pointer-indicator" title="اختر اشتراكك من هنا">
							<i class="fas fa-hand-point-down"></i>
						</div>
					<?php endif; ?>
				</div>

				<div class="osma-stage-container" id="osmaStageContainer">
					<div class="osma-floor-shadow"></div>
					<button type="button" class="osma-nav-btn prev" id="osmaPrevBtn" aria-label="السابق"><i class="fas fa-chevron-right"></i></button>
					<button type="button" class="osma-nav-btn next" id="osmaNextBtn" aria-label="التالي"><i class="fas fa-chevron-left"></i></button>
					<div class="osma-cards-cluster" id="osmaCardsCluster">
						<?php foreach ( $servers as $idx => $srv ) : ?>
							<?php
							$logo_url = ! empty( $srv['logo']['url'] ) ? $srv['logo']['url'] : sonix_core_asset_url( 'images/brands/sonix-logo.png' );
							$link_url = ! empty( $srv['link']['url'] ) ? $srv['link']['url'] : '#';
							?>
							<div class="osma-card-item"
								 data-index="<?php echo esc_attr( $idx ); ?>"
								 data-pos="<?php echo 0 === $idx ? '0' : 'back'; ?>"
								 data-name="<?php echo esc_attr( $srv['name'] ); ?>"
								 data-tagline="<?php echo esc_attr( $srv['tagline'] ); ?>"
								 data-desc="<?php echo esc_attr( $srv['desc'] ); ?>"
								 data-url="<?php echo esc_url( $link_url ); ?>"
								 title="<?php echo esc_attr( $srv['name'] ); ?>">
								<div class="osma-logo-display">
									<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $srv['name'] ); ?>" class="osma-logo-img">
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="osma-info-box">
					<h3 class="osma-active-name" id="osmaActiveName"><?php echo esc_html( $servers[0]['name'] ); ?></h3>
					<div class="osma-active-tagline" id="osmaActiveTagline">
						<i class="fas fa-bolt"></i>
						<span id="osmaActiveTaglineText"><?php echo esc_html( $servers[0]['tagline'] ); ?></span>
					</div>
					<div class="osma-dots-wrap" id="osmaDotsWrap">
						<?php foreach ( $servers as $idx => $srv ) : ?>
							<span class="osma-dot <?php echo 0 === $idx ? 'active' : ''; ?>" data-target="<?php echo esc_attr( $idx ); ?>"></span>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</section>
		<?php
	}
}
