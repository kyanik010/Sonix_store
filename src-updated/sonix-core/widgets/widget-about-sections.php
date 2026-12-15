<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SONIX_Widget_About_Sections extends \Elementor\Widget_Base {
	public function get_name() {
		return 'sonix-about-sections';
	}
	public function get_title() {
		return __( 'صفحة من نحن SONIX', 'sonix-core' );
	}
	public function get_icon() {
		return 'eicon-info-circle';
	}
	public function get_categories() {
		return array( 'sonix-elements' );
	}
	public function get_style_depends() {
		return array( 'sonix-page-about' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_header',
			array( 'label' => __( 'العنوان والبانر', 'sonix-core' ) )
		);
		$this->add_control(
			'badge',
			array(
				'label'   => __( 'الشارة', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'الريادة والتميز في البث الرقمي',
			)
		);
		$this->add_control(
			'page_title',
			array(
				'label'   => __( 'العنوان الرئيسي', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'تعرّف على متجر SONIX عن قرب',
			)
		);
		$this->add_control(
			'page_subtitle',
			array(
				'label'   => __( 'الوصف المختصر', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => 'منصة رقمية تجمع كل اشتراكات البث والخدمات الترفيهية بمكان واحد، بأمان وسرعة وسهولة.',
			)
		);
		$this->add_control(
			'banner_heading',
			array(
				'label'   => __( 'عنوان البانر', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'متجر SONIX — عالم الترفيه الرقمي الذكي',
			)
		);
		$this->add_control(
			'banner_text',
			array(
				'label'   => __( 'نص البانر', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => 'نوفر لك أحدث سيرفرات البث العالمي 4K مع تفعيل فوري آلي، واستقرار فائق للمباريات الكبرى وأحدث مكتبات الأفلام والمسلسلات.',
			)
		);
		$this->add_control(
			'logo',
			array(
				'label'   => __( 'الشعار', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array( 'url' => sonix_core_asset_url( 'images/brands/sonix-logo.png' ) ),
			)
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'section_story',
			array( 'label' => __( 'القصة والرؤية والرسالة', 'sonix-core' ) )
		);
		$this->add_control(
			'story_title',
			array(
				'label'   => __( 'عنوان القصة', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'ما هو متجر SONIX الرقمي؟',
			)
		);
		$this->add_control(
			'story_paragraph',
			array(
				'label'   => __( 'نص القصة', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 5,
				'default' => 'في عالم اليوم، أصبح الترفيه الرقمي والمشاهدة عالية الدقة جزءاً أساسياً من حياتنا اليومية، خاصة عندما يتعلق الأمر بمتابعة المباريات الكبرى والسينما العالمية. متجر SONIX هو منصة سهلة وسريعة توفر لك حلولاً ترفيهية متكاملة مع تفعيل فوري وضمان ذهبي شامل بأعلى معايير الجودة والاستقرار 4K.',
			)
		);
		$this->add_control(
			'mission_title',
			array(
				'label'   => __( 'عنوان الرسالة', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'رسالتنا',
			)
		);
		$this->add_control(
			'mission_desc',
			array(
				'label'   => __( 'نص الرسالة', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => 'في متجر SONIX، نلتزم بتقديم اشتراكات بث رقمي متكاملة ومستقرة، تُمكّن المشاهد من الاستمتاع بمحتواه المفضل بكل مرونة وأمان.',
			)
		);
		$this->add_control(
			'vision_title',
			array(
				'label'   => __( 'عنوان الرؤية', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'رؤيتنا',
			)
		);
		$this->add_control(
			'vision_desc',
			array(
				'label'   => __( 'نص الرؤية', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => 'أن نكون الوجهة الأولى والأكثر موثوقية في تزويد خدمات البث والترفيه الرقمي في العالم العربي، عبر سرعة التفعيل الذاتي واستقرار 4K و FHD على مدار الساعة.',
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$wa       = function_exists( 'sonix_get_wa_number' ) ? sonix_get_wa_number() : '966548295936';
		$logo_url = ! empty( $settings['logo']['url'] ) ? $settings['logo']['url'] : sonix_core_asset_url( 'images/brands/sonix-logo.png' );
		?>
		<div class="container jaib-about-wrapper">
			<div class="jaib-page-header" data-aos="fade-down">
				<div class="jaib-badge-pill"><i class="fas fa-crown"></i> <span><?php echo esc_html( $settings['badge'] ); ?></span></div>
				<h1 class="jaib-page-title"><?php echo esc_html( $settings['page_title'] ); ?></h1>
				<p class="jaib-page-subtitle"><?php echo esc_html( $settings['page_subtitle'] ); ?></p>
			</div>

			<div class="jaib-hero-banner" data-aos="fade-up" data-aos-delay="100">
				<div class="jaib-hero-content">
					<div class="jaib-hero-logo-box"><img src="<?php echo esc_url( $logo_url ); ?>" alt="SONIX"></div>
					<h2 class="jaib-hero-heading"><?php echo esc_html( $settings['banner_heading'] ); ?></h2>
					<p class="jaib-hero-text"><?php echo esc_html( $settings['banner_text'] ); ?></p>
					<div class="jaib-hero-actions">
						<a href="<?php echo esc_url( 'https://wa.me/' . $wa ); ?>" target="_blank" rel="noopener" class="btn-jaib-outline">
							<i class="fab fa-whatsapp" style="color:#22C55E;"></i>
							<span>تحدث مع الدعم الفني</span>
						</a>
					</div>
				</div>
			</div>

			<div class="jaib-story-card" data-aos="fade-up">
				<h2 class="jaib-story-title"><?php echo esc_html( $settings['story_title'] ); ?></h2>
				<p class="jaib-story-paragraph"><?php echo esc_html( $settings['story_paragraph'] ); ?></p>
				<div class="jaib-stats-grid">
					<div class="jaib-stat-item"><div class="jaib-stat-icon"><i class="fas fa-users"></i></div><div class="jaib-stat-value">+3,500</div><div class="jaib-stat-label">عميل سعيد ومستمر</div></div>
					<div class="jaib-stat-item"><div class="jaib-stat-icon"><i class="fas fa-tv"></i></div><div class="jaib-stat-value">+150</div><div class="jaib-stat-label">باقة وسيرفر رقمي</div></div>
					<div class="jaib-stat-item"><div class="jaib-stat-icon"><i class="fas fa-shield-alt"></i></div><div class="jaib-stat-value">100%</div><div class="jaib-stat-label">ضمان واستقرار البث</div></div>
					<div class="jaib-stat-item"><div class="jaib-stat-icon"><i class="fas fa-headset"></i></div><div class="jaib-stat-value">24/7</div><div class="jaib-stat-label">دعم فني مباشر</div></div>
				</div>
			</div>

			<div class="jaib-two-cards-grid" data-aos="fade-up">
				<div class="jaib-mission-card">
					<div class="jaib-card-icon-pill"><i class="fas fa-paper-plane"></i></div>
					<h3 class="jaib-card-title"><?php echo esc_html( $settings['mission_title'] ); ?></h3>
					<p class="jaib-card-desc"><?php echo esc_html( $settings['mission_desc'] ); ?></p>
				</div>
				<div class="jaib-mission-card">
					<div class="jaib-card-icon-pill"><i class="fas fa-eye"></i></div>
					<h3 class="jaib-card-title"><?php echo esc_html( $settings['vision_title'] ); ?></h3>
					<p class="jaib-card-desc"><?php echo esc_html( $settings['vision_desc'] ); ?></p>
				</div>
			</div>

			<div class="jaib-section-header" data-aos="fade-up">
				<div class="jaib-badge-pill"><i class="fas fa-star"></i> الجودة والسرعة</div>
				<h2 class="jaib-page-title" style="font-size:clamp(24px, 3.5vw, 36px); margin-bottom:8px;">مميزات متجر SONIX</h2>
				<p class="jaib-page-subtitle" style="font-size:15px;">خدمات متطورة صُممت خصيصاً لتمنحك الراحة والثقة</p>
			</div>

			<div class="jaib-features-grid" data-aos="fade-up">
				<div class="jaib-feature-card"><div class="jaib-feature-icon"><i class="fas fa-shield-alt"></i></div><h3 class="jaib-feature-title">آمنة وموثوقة</h3><p class="jaib-feature-desc">معاملات دفع بنكية مشفرة مع ضمان كامل طوال فترة الاشتراك المحددة.</p></div>
				<div class="jaib-feature-card"><div class="jaib-feature-icon"><i class="fas fa-bolt"></i></div><h3 class="jaib-feature-title">فورية وسريعة</h3><p class="jaib-feature-desc">تسليم آلي فوري لبيانات التفعيل والتعليمات بمجرد إتمام عملية الطلب.</p></div>
				<div class="jaib-feature-card"><div class="jaib-feature-icon"><i class="fas fa-tv"></i></div><h3 class="jaib-feature-title">شاملة وواسعة</h3><p class="jaib-feature-desc">توافق كامل مع الشاشات الذكية، أجهزة التي في بوكس، الهواتف، والكمبيوتر.</p></div>
				<div class="jaib-feature-card"><div class="jaib-feature-icon"><i class="fas fa-headset"></i></div><h3 class="jaib-feature-title">ذكية وسهلة</h3><p class="jaib-feature-desc">دعم فني استثنائي يرشدك خطوة بخطوة لضبط التطبيقات وتشغيل الخدمة.</p></div>
			</div>
		</div>
		<?php
	}
}
