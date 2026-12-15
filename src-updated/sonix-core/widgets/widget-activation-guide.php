<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SONIX_Widget_Activation_Guide extends \Elementor\Widget_Base {
	public function get_name() {
		return 'sonix-activation-guide';
	}
	public function get_title() {
		return __( 'دليل تفعيل الأجهزة (10 أجهزة) SONIX', 'sonix-core' );
	}
	public function get_icon() {
		return 'eicon-tabs';
	}
	public function get_categories() {
		return array( 'sonix-elements' );
	}
	public function get_style_depends() {
		return array( 'sonix-page-activation-guide' );
	}
	public function get_script_depends() {
		return array( 'sonix-activation-guide-js' );
	}

	private function get_default_devices() {
		$wa = function_exists( 'sonix_get_wa_number' ) ? sonix_get_wa_number() : '966548295936';
		return array(
			array(
				'key'        => 'receiver',
				'group'      => 'tv',
				'icon_emoji' => '📡',
				'name'       => 'رسيفرات الاندرويد مثل شاومي وغيرها',
				'panel_icon' => 'fas fa-satellite-dish',
				'panel_title'=> 'خطوات التفعيل على رسيفرات الاندرويد مثل شاومي وغيرها',
				'steps'      => "افتح Google Play وقم بتحميل تطبيق Downloader على جهازك.\nافتح تطبيق Downloader ستجد مربع بالاعلى ضع فيه الكود المباشر ثم اضغط بحث (Go).\nسيبدأ بتنزيل التطبيق لديك، وإذا طلب منك السماح بالأذونات قم بالموافقة وإعطاء الصلاحية.\nبعد اكتمال التنزيل اضغط \"تثبيت\" (Install).\nافتح التطبيق وسجل دخولك باسم المستخدم وكلمة المرور الخاصة باشتراكك واستمتع بالمشاهدة!",
				'note_text'  => 'في حال واجهت أي صعوبة، تواصل مع فريق دعم SONIX فوراً عبر الواتساب.',
				'btn_text'   => '',
				'btn_url'    => '',
				'video_emoji'=> '🎬',
				'video_text' => 'سيتم إضافة الفيديو التوضيحي قريباً',
			),
			array(
				'key'        => 'apple-tv',
				'group'      => 'tv',
				'icon_emoji' => '🍏',
				'name'       => 'Apple TV',
				'panel_icon' => 'fab fa-apple',
				'panel_title'=> 'خطوات التفعيل على أجهزة Apple TV',
				'steps'      => "افتح متجر App Store على جهاز Apple TV الخاص بك.\nابحث عن تطبيق IPTV المعتمد (مثل Smarters Player أو IBO Player).\nاضغط تحميل (Get) وانتظر اكتمال التثبيت على الجهاز.\nافتح التطبيق من الشاشة الرئيسية.\nأدخل بيانات التفعيل (اسم المستخدم، كلمة المرور، ورابط السيرفر) واستمتع بأعلى جودة 4K.",
				'note_text'  => '',
				'btn_text'   => 'فتح في متجر App Store',
				'btn_url'    => 'https://apps.apple.com/sa/app/smarters-player-lite/id1628995509?l=ar',
				'video_emoji'=> '🎬',
				'video_text' => 'اتبع الخطوات الموضحة على اليمين لتفعيل التطبيق بكل سلاسة',
			),
			array(
				'key'        => 'lg-samsung',
				'group'      => 'tv',
				'icon_emoji' => '🖥️',
				'name'       => 'LG & Samsung',
				'panel_icon' => 'fas fa-tv',
				'panel_title'=> 'خطوات التفعيل على شاشات LG وسامسونج الذكية',
				'steps'      => "اضغط على زر الرئيسية (Home) في ريموت الشاشة.\nافتح متجر التطبيقات (LG Content Store أو Samsung Apps).\nابحث عن تطبيق التشغيل (مثل IBO Player أو Smarters Pro أو 0Player) وقم بتثبيته.\nافتح التطبيق وانسخ كود الشاشة (MAC Address & Device Key) أو اختر Portal Code.\nأدخل بيانات الاشتراك (اليوزر والباسورد ورابط السيرفر) واضغط حفظ (Save) لبدء البث فوراً.",
				'note_text'  => 'في حال عدم وجود التطبيق في متجر شاشتك، تواصل معنا عبر واتساب للمساعدة الفورية.',
				'btn_text'   => '',
				'btn_url'    => '',
				'video_emoji'=> '📺',
				'video_text' => 'تأكد من اتصال الشاشة بالإنترنت قبل البدء بتحميل التطبيق',
			),
			array(
				'key'        => 'android-tv',
				'group'      => 'tv',
				'icon_emoji' => '📺',
				'name'       => 'شاشة TV أندرويد',
				'panel_icon' => 'fab fa-android',
				'panel_title'=> 'خطوات التفعيل على شاشة أندرويد TV',
				'steps'      => "افتح متجر Google Play على شاشتك وابحث عن تطبيق Downloader.\nاضغط على تثبيت وانتظر اكتمال التحميل.\nافتح التطبيق وضع كود التحميل السريع في خانة URL واضغط Go.\nبعد التحميل اضغط تثبيت ثم افتح التطبيق.\nسجل دخولك ببيانات الاشتراك واستمتع بمكتبة القنوات والأفلام.",
				'note_text'  => 'تأكد من تفعيل السماح بتثبيت التطبيقات من مصادر غير معروفة في إعدادات الشاشة.',
				'btn_text'   => '',
				'btn_url'    => '',
				'video_emoji'=> '🎬',
				'video_text' => 'سيتم إضافة الفيديو التوضيحي قريباً',
			),
			array(
				'key'        => 'android-phone',
				'group'      => 'mobile',
				'icon_emoji' => '📲',
				'name'       => 'جوال أندرويد',
				'panel_icon' => 'fas fa-mobile-alt',
				'panel_title'=> 'خطوات التفعيل على جوالات الأندرويد',
				'steps'      => "اضغط على زر التحميل المباشر للتطبيق في الأسفل.\nقم بتثبيت ملف التطبيق على هاتفك (وقم بالموافقة على تثبيت التطبيقات من مصادر غير معروفة إذا طُلب منك).\nافتح التطبيق بعد اكتمال التثبيت.\nأدخل اسم المستخدم وكلمة المرور الخاصة باشتراكك، واضغط دخول للمشاهدة فوراً.",
				'note_text'  => '',
				'btn_text'   => 'طلب رابط التحميل السريع عبر واتساب',
				'btn_url'    => 'https://wa.me/' . $wa . '?text=' . rawurlencode( 'السلام عليكم اريد رابط تحميل تطبيق الاندرويد' ),
				'video_emoji'=> '📱',
				'video_text' => 'يعمل بكفاءة عالية على جميع أجهزة Samsung وXiaomi وHuawei وغيرها',
			),
			array(
				'key'        => 'iphone-ipad',
				'group'      => 'mobile',
				'icon_emoji' => '📱',
				'name'       => 'iPhone & iPad',
				'panel_icon' => 'fab fa-apple',
				'panel_title'=> 'خطوات التفعيل على iPhone & iPad',
				'steps'      => "افتح متجر App Store على جهاز الآيفون أو الآيباد.\nابحث عن مشغل IPTV مثل Smarters Player Lite أو S-Player.\nاضغط تحميل (Get) وافتح التطبيق بعد التثبيت.\nاختر تسجيل الدخول بواسطة Xtream Codes API.\nأدخل أي اسم في الخانة الأولى، ثم اليوزر والباسورد ورابط السيرفر المرسل لك واضغط Add User.",
				'note_text'  => '',
				'btn_text'   => 'فتح في متجر App Store',
				'btn_url'    => 'https://apps.apple.com/sa/app/smarters-player-lite/id1628995509?l=ar',
				'video_emoji'=> '🍏',
				'video_text' => 'تجربة سلسة تدعم البث فائق الجودة والترجمة الفورية للأفلام والمسلسلات',
			),
			array(
				'key'        => 'browser',
				'group'      => 'other',
				'icon_emoji' => '🌐',
				'name'       => 'المتصفح',
				'panel_icon' => 'fas fa-globe',
				'panel_title'=> 'خطوات التشغيل عبر متصفح الويب',
				'steps'      => "افتح أي متصفح إنترنت على جهازك (Chrome, Safari, Edge, Firefox).\nادخل إلى رابط المشغل الإلكتروني المباشر عبر الويب.\nإذا طُلب منك كود البوابة، أدخل كود السيرفر الخاص باشتراكك.\nأدخل اسم المستخدم (Username) وكلمة المرور (Password).\nاضغط تسجيل الدخول واستمتع بالبث المباشر بدون تحميل أي برامج!",
				'note_text'  => 'ميزة المشاهدة عبر المتصفح تتيح لك المتابعة من أي كمبيوتر أو جهاز دون تثبيت ملفات.',
				'btn_text'   => '',
				'btn_url'    => '',
				'video_emoji'=> '🌐',
				'video_text' => 'متوافق مع كافة أنظمة التشغيل والمتصفحات الحديثة',
			),
			array(
				'key'        => 'playstation',
				'group'      => 'other',
				'icon_emoji' => '🎮',
				'name'       => 'PlayStation',
				'panel_icon' => 'fas fa-gamepad',
				'panel_title'=> 'خطوات التفعيل على أجهزة PlayStation & Xbox',
				'steps'      => "افتح متصفح الويب المدمج داخل جهاز PlayStation (PS4 / PS5) أو Xbox.\nاكتب رابط مشغل الويب في شريط العنوان بالأعلى.\nأدخل الكود التعريفي للخدمة ثم اضغط متابعة.\nأدخل اليوزر نيم والباسورد وسجل الدخول مباشرة.\nاستمتع بمشاهدة المباريات والقنوات بأعلى سرعة وثبات على شاشة ألعابك.",
				'note_text'  => 'يدعم أجهزة PS4 و PS5 وأجهزة Xbox بكل سهولة.',
				'btn_text'   => '',
				'btn_url'    => '',
				'video_emoji'=> '🎮',
				'video_text' => 'تابع شروحات أجهزة الألعاب مباشرة عبر الخطوات الموضحة',
			),
			array(
				'key'        => 'mac',
				'group'      => 'other',
				'icon_emoji' => '🍎',
				'name'       => 'Mac',
				'panel_icon' => 'fab fa-apple',
				'panel_title'=> 'خطوات التفعيل على أجهزة Mac',
				'steps'      => "افتح متجر Mac App Store على جهازك.\nابحث عن تطبيق IPTV المفضل (مثل IPTV Smarters Pro أو IBO Player).\nاضغط تحميل وثبت التطبيق في Launchpad.\nافتح البرنامج وأدخل بيانات الاشتراك (اليوزر والباسورد ورابط السيرفر).\nاضغط تسجيل الدخول واستمتع بالبث.",
				'note_text'  => 'متوافق مع كافة أنظمة macOS الحديثة.',
				'btn_text'   => '',
				'btn_url'    => '',
				'video_emoji'=> '💻',
				'video_text' => 'استمتع بالبث بدقة فائقة وواجهة متطورة لجهاز الماك',
			),
			array(
				'key'        => 'windows',
				'group'      => 'other',
				'icon_emoji' => '💻',
				'name'       => 'Windows',
				'panel_icon' => 'fab fa-windows',
				'panel_title'=> 'خطوات التفعيل على أجهزة الكمبيوتر Windows',
				'steps'      => "حمل برنامج IPTV Smarters Pro الخاص بالويندوز (ملف .exe).\nافتح ملف التثبيت واتبع تعليمات التنصيب السريعة.\nشغل البرنامج من أيقونة سطح المكتب.\nاختر تسجيل الدخول بواسطة Xtream Codes API.\nأدخل بيانات الاشتراك (اليوزر والباسورد ورابط السيرفر) واضغط دخول.",
				'note_text'  => '',
				'btn_text'   => 'طلب رابط البرنامج عبر واتساب',
				'btn_url'    => 'https://wa.me/' . $wa . '?text=' . rawurlencode( 'السلام عليكم اريد برنامج الويندوز لتشغيل الاشتراك' ),
				'video_emoji'=> '🖥️',
				'video_text' => 'يعمل بكفاءة عالية على Windows 10 و Windows 11',
			),
		);
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_hero',
			array( 'label' => __( 'مقدمة دليل التفعيل', 'sonix-core' ) )
		);
		$this->add_control(
			'badge',
			array(
				'label'   => __( 'الشارة', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'دليل تفعيل الاشتراك',
			)
		);
		$this->add_control(
			'title',
			array(
				'label'   => __( 'العنوان', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'اتبع الخطوات البسيطة لتفعيل اشتراكك على جهازك',
			)
		);
		$this->add_control(
			'subtitle',
			array(
				'label'   => __( 'الوصف الفرعي', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => 'اختر نوع جهازك من الأسفل واتبع التعليمات والخطوات خطوة بخطوة بكل سهولة وبثوانٍ معدودة',
			)
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'section_devices',
			array( 'label' => __( 'الأجهزة والخطوات', 'sonix-core' ) )
		);

		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'key',
			array(
				'label'   => __( 'المعرّف (Hash Target)', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'receiver',
			)
		);
		$repeater->add_control(
			'group',
			array(
				'label'   => __( 'المجموعة', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'tv',
				'options' => array(
					'tv'     => __( 'شاشات التلفزيون', 'sonix-core' ),
					'mobile' => __( 'الجوالات', 'sonix-core' ),
					'other'  => __( 'أجهزة أخرى', 'sonix-core' ),
				),
			)
		);
		$repeater->add_control(
			'icon_emoji',
			array(
				'label'   => __( 'إيموجي البطاقة', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '📺',
			)
		);
		$repeater->add_control(
			'name',
			array(
				'label'   => __( 'اسم الجهاز', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'جهاز جديد',
			)
		);
		$repeater->add_control(
			'panel_icon',
			array(
				'label'   => __( 'أيقونة اللوحة (Font Awesome)', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'fas fa-tv',
			)
		);
		$repeater->add_control(
			'panel_title',
			array(
				'label'   => __( 'عنوان الخطوات', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'خطوات التفعيل',
			)
		);
		$repeater->add_control(
			'steps',
			array(
				'label'       => __( 'الخطوات (كل خطوة في سطر جديد)', 'sonix-core' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 6,
				'default'     => "الخطوة الأولى\nالخطوة الثانية",
			)
		);
		$repeater->add_control(
			'note_text',
			array(
				'label' => __( 'ملاحظة (اختياري)', 'sonix-core' ),
				'type'  => \Elementor\Controls_Manager::TEXTAREA,
			)
		);
		$repeater->add_control(
			'btn_text',
			array(
				'label' => __( 'نص زر التحميل (اختياري)', 'sonix-core' ),
				'type'  => \Elementor\Controls_Manager::TEXT,
			)
		);
		$repeater->add_control(
			'btn_url',
			array(
				'label' => __( 'رابط زر التحميل', 'sonix-core' ),
				'type'  => \Elementor\Controls_Manager::TEXT,
			)
		);
		$repeater->add_control(
			'video_emoji',
			array(
				'label'   => __( 'أيقونة قسم الفيديو', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '🎬',
			)
		);
		$repeater->add_control(
			'video_text',
			array(
				'label'   => __( 'نص قسم الفيديو', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'سيتم إضافة الفيديو التوضيحي قريباً',
			)
		);

		$this->add_control(
			'devices',
			array(
				'label'       => __( 'الأجهزة المدعومة', 'sonix-core' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ name }}}',
				'default'     => $this->get_default_devices(),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$devices  = ! empty( $settings['devices'] ) ? $settings['devices'] : $this->get_default_devices();

		$groups = array(
			'tv'     => array( 'label' => 'شاشات التلفزيون', 'icon' => 'fas fa-tv', 'cols' => 'cols-4', 'items' => array() ),
			'mobile' => array( 'label' => 'الجوالات', 'icon' => 'fas fa-mobile-alt', 'cols' => 'cols-2', 'items' => array() ),
			'other'  => array( 'label' => 'أجهزة أخرى', 'icon' => 'fas fa-laptop', 'cols' => 'cols-4', 'items' => array() ),
		);
		foreach ( $devices as $d ) {
			$g = isset( $groups[ $d['group'] ] ) ? $d['group'] : 'other';
			$groups[ $g ]['items'][] = $d;
		}
		?>
		<div class="container act-guide-wrap">
			<div class="act-hero" data-aos="fade-down">
				<div class="act-hero-badge"><i class="fas fa-play-circle"></i> <?php echo esc_html( $settings['badge'] ); ?></div>
				<h1 class="act-hero-title"><?php echo esc_html( $settings['title'] ); ?></h1>
				<p class="act-hero-subtitle"><?php echo esc_html( $settings['subtitle'] ); ?></p>
			</div>

			<div class="act-device-selector-sec" data-aos="fade-up">
				<div class="act-sec-title">اختر جهازك</div>
				<div class="act-groups-container">
					<?php $first_key = ! empty( $devices[0]['key'] ) ? $devices[0]['key'] : 'receiver'; ?>
					<?php foreach ( $groups as $grp ) : ?>
						<?php if ( empty( $grp['items'] ) ) continue; ?>
						<div class="act-group-block">
							<div class="act-group-label"><i class="<?php echo esc_attr( $grp['icon'] ); ?>"></i> <?php echo esc_html( $grp['label'] ); ?></div>
							<div class="act-device-grid <?php echo esc_attr( $grp['cols'] ); ?>">
								<?php foreach ( $grp['items'] as $dev ) : ?>
									<button type="button"
											class="act-device-card <?php echo $dev['key'] === $first_key ? 'active' : ''; ?>"
											data-target="<?php echo esc_attr( $dev['key'] ); ?>"
											onclick="if(typeof window.switchGuideTab==='function'){window.switchGuideTab(this.getAttribute('data-target'));}">
										<span class="act-card-icon"><?php echo esc_html( $dev['icon_emoji'] ); ?></span>
										<span class="act-card-name"><?php echo esc_html( $dev['name'] ); ?></span>
									</button>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="act-panels-container">
				<?php foreach ( $devices as $idx => $dev ) : ?>
					<?php $steps_arr = array_filter( array_map( 'trim', explode( "\n", (string) $dev['steps'] ) ) ); ?>
					<div class="act-panel <?php echo 0 === $idx ? 'active' : ''; ?>" id="panel-<?php echo esc_attr( $dev['key'] ); ?>">
						<div class="act-panel-grid">
							<div class="act-steps-card">
								<div class="act-card-title"><i class="<?php echo esc_attr( $dev['panel_icon'] ); ?>"></i> <?php echo esc_html( $dev['panel_title'] ); ?></div>
								<ul class="act-steps-list">
									<?php foreach ( $steps_arr as $s_idx => $step_text ) : ?>
										<li class="act-step-item">
											<span class="act-step-num"><?php echo esc_html( $s_idx + 1 ); ?></span>
											<span class="act-step-text"><?php echo esc_html( $step_text ); ?></span>
										</li>
									<?php endforeach; ?>
								</ul>
								<?php if ( ! empty( $dev['btn_text'] ) && ! empty( $dev['btn_url'] ) ) : ?>
									<a href="<?php echo esc_url( $dev['btn_url'] ); ?>" target="_blank" rel="noopener" class="act-dl-btn">
										<i class="fas fa-download"></i> <?php echo esc_html( $dev['btn_text'] ); ?>
									</a>
								<?php endif; ?>
								<?php if ( ! empty( $dev['note_text'] ) ) : ?>
									<div class="act-note-box">
										<i class="fas fa-info-circle"></i> <?php echo esc_html( $dev['note_text'] ); ?>
									</div>
								<?php endif; ?>
							</div>
							<div class="act-video-card">
								<div class="act-card-title"><i class="fas fa-video"></i> الفيديو التوضيحي</div>
								<div class="act-no-video">
									<span class="act-no-video-icon"><?php echo esc_html( $dev['video_emoji'] ); ?></span>
									<span><?php echo esc_html( $dev['video_text'] ); ?></span>
								</div>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}
