<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SONIX_Widget_Testimonials extends \Elementor\Widget_Base {
	public function get_name() {
		return 'sonix-testimonials';
	}
	public function get_title() {
		return __( 'آراء العملاء SONIX', 'sonix-core' );
	}
	public function get_icon() {
		return 'eicon-testimonial-carousel';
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
				'default' => 'آراء العملاء',
			)
		);
		$this->add_control(
			'title',
			array(
				'label'   => __( 'العنوان الرئيسي', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'ماذا يقول عملاؤنا؟',
			)
		);
		$this->add_control(
			'subtitle',
			array(
				'label'   => __( 'الوصف الفرعي', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'تقييمات حقيقية من عملائنا الكرام حول ثبات السيرفرات وسرعة التفعيل',
			)
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'section_reviews',
			array( 'label' => __( 'التقييمات', 'sonix-core' ) )
		);

		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'name',
			array(
				'label'   => __( 'اسم العميل', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'أحمد العتيبي',
			)
		);
		$repeater->add_control(
			'avatar_char',
			array(
				'label'   => __( 'الحرف المختصر للأيقونة', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'أ',
			)
		);
		$repeater->add_control(
			'role',
			array(
				'label'   => __( 'الصفة / نوع الاشتراك', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'مشترك سنة كاملة',
			)
		);
		$repeater->add_control(
			'text',
			array(
				'label'   => __( 'نص التقييم', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => '"صراحة من أفضل المتاجر التي تعاملت معها! الاشتراك وصلني بثوانٍ والبث ثابت جداً بدون أي تقطيع في المباريات."',
			)
		);
		$repeater->add_control(
			'verified_label',
			array(
				'label'   => __( 'شارة التوثيق', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'عميل موثق',
			)
		);

		$this->add_control(
			'reviews',
			array(
				'label'       => __( 'قائمة الآراء', 'sonix-core' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ name }}}',
				'default'     => array(
					array(
						'name'           => 'أحمد العتيبي',
						'avatar_char'    => 'أ',
						'role'           => 'مشترك سنة كاملة',
						'text'           => '"صراحة من أفضل المتاجر التي تعاملت معها! الاشتراك وصلني بثوانٍ والبث ثابت جداً بدون أي تقطيع في المباريات."',
						'verified_label' => 'عميل موثق',
					),
					array(
						'name'           => 'سعد الشهري',
						'avatar_char'    => 'س',
						'role'           => 'مشترك جديد',
						'text'           => '"دعم فني ممتاز وسريع جداً في الرد. جربت السيرفر وكان خيالي في دقة 4K. شكراً SONIX!"',
						'verified_label' => 'عميل موثق',
					),
					array(
						'name'           => 'فيصل الدوسري',
						'avatar_char'    => 'ف',
						'role'           => 'عميل دائم منذ سنتين',
						'text'           => '"أفضل سعر مقابل أفضل جودة. التفعيل آلي وسهل، أنصح الجميع بالتعامل معهم. خدمة سريعة وممتازة."',
						'verified_label' => 'عميل موثق',
					),
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$reviews  = ! empty( $settings['reviews'] ) ? $settings['reviews'] : array();
		?>
		<section class="home-section" style="background: var(--bg-secondary);">
			<div class="container">
				<div class="home-section-title" data-aos="fade-up">
					<div class="eyebrow"><i class="fas fa-star"></i> <?php echo esc_html( $settings['eyebrow'] ); ?></div>
					<h2><?php echo esc_html( $settings['title'] ); ?></h2>
					<p><?php echo esc_html( $settings['subtitle'] ); ?></p>
				</div>
				<div class="testi-grid" data-aos="fade-up" data-aos-delay="100">
					<?php foreach ( $reviews as $rev ) : ?>
						<div class="testi-card">
							<div class="testi-header-row">
								<div class="testi-stars">
									<i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
								</div>
								<div class="testi-quote-icon"><i class="fas fa-quote-left"></i></div>
							</div>
							<p class="testi-text"><?php echo esc_html( $rev['text'] ); ?></p>
							<div class="testi-divider"></div>
							<div class="testi-user">
								<div class="testi-avatar"><?php echo esc_html( $rev['avatar_char'] ); ?></div>
								<div class="testi-meta">
									<div class="testi-name"><?php echo esc_html( $rev['name'] ); ?></div>
									<div class="testi-role"><?php echo esc_html( $rev['role'] ); ?></div>
									<div class="testi-verified"><i class="fas fa-check-circle"></i> <?php echo esc_html( $rev['verified_label'] ); ?></div>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
	}
}
