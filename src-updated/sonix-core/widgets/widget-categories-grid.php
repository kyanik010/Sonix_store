<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SONIX_Widget_Categories_Grid extends \Elementor\Widget_Base {
	public function get_name() {
		return 'sonix-categories-grid';
	}
	public function get_title() {
		return __( 'الأقسام والتصنيفات SONIX', 'sonix-core' );
	}
	public function get_icon() {
		return 'eicon-gallery-grid';
	}
	public function get_categories() {
		return array( 'sonix-elements' );
	}
	public function get_style_depends() {
		return array( 'sonix-page-categories' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_hero',
			array( 'label' => __( 'بانر الصفحة', 'sonix-core' ) )
		);
		$this->add_control(
			'badge_text',
			array(
				'label'   => __( 'نص الشارة', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'دليل الأجهزة والاشتراكات المعتمدة — متجر SONIX',
			)
		);
		$this->add_control(
			'title',
			array(
				'label'   => __( 'العنوان', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'الأقسام والتصنيفات',
			)
		);
		$this->add_control(
			'title_highlight',
			array(
				'label'   => __( 'الكلمة المميزة', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'المدعومة',
			)
		);
		$this->add_control(
			'description',
			array(
				'label'   => __( 'الوصف', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => 'اختر نوع جهازك لاستعراض أفضل السيرفرات المتوافقة وباقات الاشتراك المعتمدة بدقة 4K مع التفعيل الفوري والضمان الذهبي الشامل.',
			)
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'section_cards',
			array( 'label' => __( 'بطاقات الأجهزة', 'sonix-core' ) )
		);

		$shop_url = function_exists( 'sonix_get_products_page_url' ) ? sonix_get_products_page_url() : '/shop/';

		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'theme_style',
			array(
				'label'   => __( 'نمط الألوان', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'android',
				'options' => array(
					'android' => __( 'أندرويد (أخضر)', 'sonix-core' ),
					'apple'   => __( 'آبل (أزرق/رمادي)', 'sonix-core' ),
					'tv'      => __( 'شاشات وPC (أرجواني)', 'sonix-core' ),
				),
			)
		);
		$repeater->add_control(
			'badge_text',
			array(
				'label'   => __( 'نص الشارة العلوية', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'أندرويد & TV',
			)
		);
		$repeater->add_control(
			'badge_icon',
			array(
				'label'   => __( 'أيقونة الشارة', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'fab fa-android',
			)
		);
		$repeater->add_control(
			'image',
			array(
				'label'   => __( 'صورة القسم', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array( 'url' => sonix_core_asset_url( 'images/categories/category-android.png' ) ),
			)
		);
		$repeater->add_control(
			'title',
			array(
				'label'   => __( 'اسم القسم', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'اجهزة الاندرويد',
			)
		);
		$repeater->add_control(
			'desc',
			array(
				'label'   => __( 'وصف القسم', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => 'متعتك على الاندرويد علينا! أقوى سيرفرات الترفيه متوافقة 100% مع كافة الجوالات والشاشات.',
			)
		);
		$repeater->add_control(
			'chips_csv',
			array(
				'label'   => __( 'الأجهزة الفرعية (مفصولة بفاصلة)', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'هواتف وتابلت, شاشات أندرويد, Xiaomi & TV Box',
			)
		);
		$repeater->add_control(
			'durations_text',
			array(
				'label'   => __( 'نص المدد المتاحة', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'مدة الاشتراكات: 3 أشهر • 6 أشهر • سنة كاملة',
			)
		);
		$repeater->add_control(
			'btn_text',
			array(
				'label'   => __( 'نص الزر', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'عرض الاشتراكات',
			)
		);
		$repeater->add_control(
			'link',
			array(
				'label'   => __( 'الرابط', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::URL,
				'default' => array( 'url' => add_query_arg( 'category', 'android', $shop_url ) ),
			)
		);

		$this->add_control(
			'cards',
			array(
				'label'       => __( 'البطاقات', 'sonix-core' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => array(
					array(
						'theme_style'    => 'android',
						'badge_text'     => 'أندرويد & TV',
						'badge_icon'     => 'fab fa-android',
						'image'          => array( 'url' => sonix_core_asset_url( 'images/categories/category-android.png' ) ),
						'title'          => 'اجهزة الاندرويد',
						'desc'           => 'متعتك على الاندرويد علينا! أقوى سيرفرات الترفيه واشتراكات القنوات العالمية متوافقة 100% مع كافة جوالات، تابلت، وشاشات الاندرويد.',
						'chips_csv'      => 'هواتف وتابلت, شاشات أندرويد, Xiaomi & TV Box',
						'durations_text' => 'مدة الاشتراكات: 3 أشهر • 6 أشهر • سنة كاملة',
						'btn_text'       => 'عرض الاشتراكات',
						'link'           => array( 'url' => add_query_arg( 'category', 'android', $shop_url ) ),
					),
					array(
						'theme_style'    => 'apple',
						'badge_text'     => 'Apple & iOS',
						'badge_icon'     => 'fab fa-apple',
						'image'          => array( 'url' => sonix_core_asset_url( 'images/categories/category-apple.png' ) ),
						'title'          => 'أجهزة آبل (الآيفون)',
						'desc'           => 'قسم مخصص لاشتراكات الترفيه والسيرفرات المتوافقة بالكامل مع جميع أجهزة آبل (iPhone, iPad, Apple TV).',
						'chips_csv'      => 'iPhone & iPad, Apple TV 4K, Mac OS',
						'durations_text' => 'مدة الاشتراكات: 3 أشهر • 6 أشهر • سنة كاملة',
						'btn_text'       => 'عرض الاشتراكات',
						'link'           => array( 'url' => add_query_arg( 'category', 'apple', $shop_url ) ),
					),
					array(
						'theme_style'    => 'tv',
						'badge_text'     => 'شاشات & PC',
						'badge_icon'     => 'fas fa-tv',
						'image'          => array( 'url' => sonix_core_asset_url( 'images/categories/category-smart-tv-pc.png' ) ),
						'title'          => 'اجهزة الـ (PC + الشاشات)',
						'desc'           => 'عالم الترفيه الآن على شاشتك الكبيرة وحاسوبك! أقوى سيرفرات الترفيه المتوافقة بالكامل مع كافة الشاشات الذكية وأجهزة الكمبيوتر.',
						'chips_csv'      => 'Samsung Tizen, LG webOS, ويندوز & PC',
						'durations_text' => 'مدة الاشتراكات: 3 أشهر • 6 أشهر • سنة كاملة',
						'btn_text'       => 'عرض الاشتراكات',
						'link'           => array( 'url' => add_query_arg( 'category', 'smart-tv', $shop_url ) ),
					),
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$cards    = ! empty( $settings['cards'] ) ? $settings['cards'] : array();
		?>
		<div class="container">
			<div class="categories-hero-banner" data-aos="fade-down">
				<div class="categories-hero-content">
					<div class="categories-hero-badge">
						<i class="fas fa-crown"></i> <span><?php echo esc_html( $settings['badge_text'] ); ?></span>
					</div>
					<h1 class="categories-hero-title">
						<?php echo esc_html( $settings['title'] ); ?> <span><?php echo esc_html( $settings['title_highlight'] ); ?></span>
					</h1>
					<p class="categories-hero-desc"><?php echo esc_html( $settings['description'] ); ?></p>
				</div>
			</div>

			<div class="categories-pro-grid" data-aos="fade-up">
				<?php foreach ( $cards as $card ) : ?>
					<?php
					$style_key = $card['theme_style'];
					$url       = ! empty( $card['link']['url'] ) ? $card['link']['url'] : '#';
					$img_url   = ! empty( $card['image']['url'] ) ? $card['image']['url'] : sonix_core_asset_url( 'images/brands/sonix-logo.png' );
					$chips     = array_filter( array_map( 'trim', explode( ',', (string) $card['chips_csv'] ) ) );
					?>
					<a href="<?php echo esc_url( $url ); ?>" class="cat-pro-card">
						<span class="cat-top-badge <?php echo esc_attr( $style_key ); ?>-theme">
							<i class="<?php echo esc_attr( $card['badge_icon'] ); ?>"></i> <?php echo esc_html( $card['badge_text'] ); ?>
						</span>
						<div class="cat-stage-podium">
							<div class="cat-stage-glow <?php echo esc_attr( $style_key ); ?>-glow"></div>
							<div class="cat-icon-inner">
								<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $card['title'] ); ?>">
							</div>
						</div>
						<h3 class="cat-lux-title"><?php echo esc_html( $card['title'] ); ?></h3>
						<p class="cat-lux-desc"><?php echo esc_html( $card['desc'] ); ?></p>
						<?php if ( ! empty( $chips ) ) : ?>
							<div class="cat-chips-row">
								<?php foreach ( $chips as $chip ) : ?>
									<span class="cat-chip"><i class="fas fa-check"></i> <?php echo esc_html( $chip ); ?></span>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
						<div class="cat-durations-capsule">
							<i class="far fa-clock"></i>
							<span><?php echo esc_html( $card['durations_text'] ); ?></span>
						</div>
						<div class="cat-btn-royal">
							<span><?php echo esc_html( $card['btn_text'] ); ?></span>
							<i class="fas fa-arrow-left"></i>
						</div>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}
