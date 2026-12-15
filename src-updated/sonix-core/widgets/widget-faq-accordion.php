<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SONIX_Widget_Faq_Accordion extends \Elementor\Widget_Base {
	public function get_name() {
		return 'sonix-faq-accordion';
	}
	public function get_title() {
		return __( 'الأسئلة الشائعة SONIX', 'sonix-core' );
	}
	public function get_icon() {
		return 'eicon-accordion';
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
			'section_layout',
			array( 'label' => __( 'تخطيط القسم', 'sonix-core' ) )
		);

		$this->add_control(
			'display_style',
			array(
				'label'   => __( 'نمط العرض', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'home',
				'options' => array(
					'home' => __( 'نمط الرئيسية التفاعلي (.faq-list)', 'sonix-core' ),
					'page' => __( 'نمط صفحة الأسئلة الشائعة الكاملة (.sonix-faq)', 'sonix-core' ),
				),
			)
		);

		$this->add_control(
			'eyebrow',
			array(
				'label'     => __( 'الشارة العلوية', 'sonix-core' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => 'أسئلة شائعة',
				'condition' => array( 'display_style' => 'home' ),
			)
		);

		$this->add_control(
			'title',
			array(
				'label'   => __( 'العنوان الرئيسي', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'أكثر الأسئلة شيوعاً',
			)
		);

		$this->add_control(
			'subtitle',
			array(
				'label'   => __( 'الوصف الفرعي', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'إجابات واضحة على أكثر الأسئلة التي يسألها عملاؤنا',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_questions',
			array( 'label' => __( 'الأسئلة والأجوبة', 'sonix-core' ) )
		);

		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'icon',
			array(
				'label'   => __( 'أيقونة Font Awesome', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'fas fa-bolt',
			)
		);
		$repeater->add_control(
			'question',
			array(
				'label'   => __( 'السؤال', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'كيف أحصل على اشتراكي بعد الدفع؟',
			)
		);
		$repeater->add_control(
			'answer',
			array(
				'label'   => __( 'الإجابة', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => 'يتم تفعيل اشتراكك بشكل آلي وفوري بمجرد إتمام الدفع.',
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => __( 'الأسئلة', 'sonix-core' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ question }}}',
				'default'     => array(
					array(
						'icon'     => 'fas fa-bolt',
						'question' => 'كيف أحصل على اشتراكي بعد الدفع؟',
						'answer'   => 'يتم تفعيل اشتراكك بشكل آلي وفوري بمجرد إتمام الدفع. ستجد تفاصيل وكود الاشتراك وبيانات الدخول بشكل مباشر وفوري، كما يصلك إشعار وتفاصيل التفعيل عبر الواتساب.',
					),
					array(
						'icon'     => 'fas fa-credit-card',
						'question' => 'ما هي طرق الدفع المتاحة في المتجر؟',
						'answer'   => 'نوفر أكثر وسائل الدفع أماناً وسرعة: مدى، فيزا، ماستركارد، Apple Pay، STC Pay، بالإضافة إلى التحويل البنكي المباشر مع تأكيد فوري ومعاملات مشفرة 100%.',
					),
					array(
						'icon'     => 'fas fa-headset',
						'question' => 'ماذا أفعل إذا واجهت مشكلة في تشغيل الاشتراك؟',
						'answer'   => 'فريق الدعم الفني متواجد على مدار 24 ساعة طوال أيام الأسبوع. يمكنك التواصل معنا مباشرة عبر زر الواتساب أو صفحة اتصل بنا وسيتولى فريقنا مساعدتك خطوة بخطوة.',
					),
					array(
						'icon'     => 'fas fa-shield-alt',
						'question' => 'هل يوجد ضمان على ثبات وجودة السيرفرات؟',
						'answer'   => 'نعم بكل تأكيد! جميع اشتراكاتنا مشمولة بضمان كامل طوال فترة الاشتراك مع التزامنا بثبات عالي 99.9% وجودة 4K UHD، ونقوم بحل أي عطل أو استبدال الحساب فوراً في حال الحاجة.',
					),
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$items    = ! empty( $settings['items'] ) ? $settings['items'] : array();
		if ( 'page' === $settings['display_style'] ) :
			?>
			<div class="sonix-page">
				<section class="sonix-page-hero">
					<h1><?php echo esc_html( $settings['title'] ); ?></h1>
					<p><?php echo esc_html( $settings['subtitle'] ); ?></p>
				</section>
				<section class="sonix-page-content sonix-faq">
					<?php foreach ( $items as $idx => $item ) : ?>
						<details<?php echo 0 === $idx ? ' open' : ''; ?>>
							<summary><?php echo esc_html( $item['question'] ); ?></summary>
							<p><?php echo esc_html( $item['answer'] ); ?></p>
						</details>
					<?php endforeach; ?>
				</section>
			</div>
			<?php
		else :
			?>
			<section class="home-section">
				<div class="container">
					<div class="home-section-title" data-aos="fade-up">
						<div class="eyebrow"><i class="fas fa-question-circle"></i> <?php echo esc_html( $settings['eyebrow'] ); ?></div>
						<h2><?php echo esc_html( $settings['title'] ); ?></h2>
						<p><?php echo esc_html( $settings['subtitle'] ); ?></p>
					</div>
					<div class="faq-list" data-aos="fade-up" data-aos-delay="100">
						<?php foreach ( $items as $item ) : ?>
							<div class="faq-item">
								<button class="faq-q" onclick="toggleFaq(this)" type="button">
									<div class="faq-q-title">
										<div class="faq-q-icon"><i class="<?php echo esc_attr( $item['icon'] ); ?>"></i></div>
										<span><?php echo esc_html( $item['question'] ); ?></span>
									</div>
									<div class="faq-toggle-icon"><i class="fas fa-plus"></i></div>
								</button>
								<div class="faq-a"><?php echo esc_html( $item['answer'] ); ?></div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
			<?php
		endif;
	}
}
