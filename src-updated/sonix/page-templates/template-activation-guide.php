<?php
/**
 * Template Name: دليل التفعيل (SONIX)
 *
 * @package SONIX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$wa_android_dl = sonix_get_whatsapp_url( 'السلام عليكم اريد رابط تحميل تطبيق الاندرويد' );
$wa_win_dl     = sonix_get_whatsapp_url( 'السلام عليكم اريد برنامج الويندوز لتشغيل الاشتراك' );
?>

<div class="container act-guide-wrap">

	<div class="act-hero" data-aos="fade-down">
		<div class="act-hero-badge">
			<i class="fas fa-play-circle"></i> دليل تفعيل الاشتراك
		</div>
		<h1 class="act-hero-title">اتبع الخطوات البسيطة لتفعيل اشتراكك على جهازك</h1>
		<p class="act-hero-subtitle">اختر نوع جهازك من الأسفل واتبع التعليمات والخطوات خطوة بخطوة بكل سهولة وبثوانٍ معدودة</p>
	</div>

	<div class="act-device-selector-sec" data-aos="fade-up">
		<div class="act-sec-title">اختر جهازك</div>

		<div class="act-groups-container">
			<div class="act-group-block">
				<div class="act-group-label"><i class="fas fa-tv"></i> شاشات التلفزيون</div>
				<div class="act-device-grid cols-4">
					<button type="button" class="act-device-card active" data-target="receiver" onclick="switchGuideTab('receiver')">
						<span class="act-card-icon">📡</span>
						<span class="act-card-name">رسيفرات الاندرويد مثل شاومي وغيرها</span>
					</button>
					<button type="button" class="act-device-card" data-target="apple-tv" onclick="switchGuideTab('apple-tv')">
						<span class="act-card-icon">🍏</span>
						<span class="act-card-name">Apple TV</span>
					</button>
					<button type="button" class="act-device-card" data-target="lg-samsung" onclick="switchGuideTab('lg-samsung')">
						<span class="act-card-icon">🖥️</span>
						<span class="act-card-name">LG & Samsung</span>
					</button>
					<button type="button" class="act-device-card" data-target="android-tv" onclick="switchGuideTab('android-tv')">
						<span class="act-card-icon">📺</span>
						<span class="act-card-name">شاشة TV أندرويد</span>
					</button>
				</div>
			</div>

			<div class="act-group-block">
				<div class="act-group-label"><i class="fas fa-mobile-alt"></i> الجوالات</div>
				<div class="act-device-grid cols-2">
					<button type="button" class="act-device-card" data-target="android-phone" onclick="switchGuideTab('android-phone')">
						<span class="act-card-icon">📲</span>
						<span class="act-card-name">جوال أندرويد</span>
					</button>
					<button type="button" class="act-device-card" data-target="iphone-ipad" onclick="switchGuideTab('iphone-ipad')">
						<span class="act-card-icon">📱</span>
						<span class="act-card-name">iPhone & iPad</span>
					</button>
				</div>
			</div>

			<div class="act-group-block">
				<div class="act-group-label"><i class="fas fa-laptop"></i> أجهزة أخرى</div>
				<div class="act-device-grid cols-4">
					<button type="button" class="act-device-card" data-target="browser" onclick="switchGuideTab('browser')">
						<span class="act-card-icon">🌐</span>
						<span class="act-card-name">المتصفح</span>
					</button>
					<button type="button" class="act-device-card" data-target="playstation" onclick="switchGuideTab('playstation')">
						<span class="act-card-icon">🎮</span>
						<span class="act-card-name">PlayStation</span>
					</button>
					<button type="button" class="act-device-card" data-target="mac" onclick="switchGuideTab('mac')">
						<span class="act-card-icon">🍎</span>
						<span class="act-card-name">Mac</span>
					</button>
					<button type="button" class="act-device-card" data-target="windows" onclick="switchGuideTab('windows')">
						<span class="act-card-icon">💻</span>
						<span class="act-card-name">Windows</span>
					</button>
				</div>
			</div>
		</div>
	</div>

	<div class="act-panels-container">

		<div class="act-panel active" id="panel-receiver">
			<div class="act-panel-grid">
				<div class="act-steps-card">
					<div class="act-card-title"><i class="fas fa-satellite-dish"></i> خطوات التفعيل على رسيفرات الاندرويد مثل شاومي وغيرها</div>
					<ul class="act-steps-list">
						<li class="act-step-item"><span class="act-step-num">1</span><span class="act-step-text">افتح Google Play وقم بتحميل تطبيق Downloader على جهازك.</span></li>
						<li class="act-step-item"><span class="act-step-num">2</span><span class="act-step-text">افتح تطبيق Downloader ستجد مربع بالاعلى ضع فيه الكود المباشر ثم اضغط بحث (Go).</span></li>
						<li class="act-step-item"><span class="act-step-num">3</span><span class="act-step-text">سيبدأ بتنزيل التطبيق لديك، وإذا طلب منك السماح بالأذونات قم بالموافقة وإعطاء الصلاحية.</span></li>
						<li class="act-step-item"><span class="act-step-num">4</span><span class="act-step-text">بعد اكتمال التنزيل اضغط "تثبيت" (Install).</span></li>
						<li class="act-step-item"><span class="act-step-num">5</span><span class="act-step-text">افتح التطبيق وسجل دخولك باسم المستخدم وكلمة المرور الخاصة باشتراكك واستمتع بالمشاهدة!</span></li>
					</ul>
					<div class="act-note-box">
						<i class="fas fa-info-circle"></i> في حال واجهت أي صعوبة، تواصل مع فريق دعم SONIX فوراً عبر الواتساب.
					</div>
				</div>
				<div class="act-video-card">
					<div class="act-card-title"><i class="fas fa-video"></i> الفيديو التوضيحي</div>
					<div class="act-no-video">
						<span class="act-no-video-icon">🎬</span>
						<span>سيتم إضافة الفيديو التوضيحي قريباً</span>
					</div>
				</div>
			</div>
		</div>

		<div class="act-panel" id="panel-apple-tv">
			<div class="act-panel-grid">
				<div class="act-steps-card">
					<div class="act-card-title"><i class="fab fa-apple"></i> خطوات التفعيل على أجهزة Apple TV</div>
					<ul class="act-steps-list">
						<li class="act-step-item"><span class="act-step-num">1</span><span class="act-step-text">افتح متجر App Store على جهاز Apple TV الخاص بك.</span></li>
						<li class="act-step-item"><span class="act-step-num">2</span><span class="act-step-text">ابحث عن تطبيق IPTV المعتمد (مثل Smarters Player أو IBO Player).</span></li>
						<li class="act-step-item"><span class="act-step-num">3</span><span class="act-step-text">اضغط تحميل (Get) وانتظر اكتمال التثبيت على الجهاز.</span></li>
						<li class="act-step-item"><span class="act-step-num">4</span><span class="act-step-text">افتح التطبيق من الشاشة الرئيسية.</span></li>
						<li class="act-step-item"><span class="act-step-num">5</span><span class="act-step-text">أدخل بيانات التفعيل (اسم المستخدم، كلمة المرور، ورابط السيرفر) واستمتع بأعلى جودة 4K.</span></li>
					</ul>
					<a href="https://apps.apple.com/sa/app/smarters-player-lite/id1628995509?l=ar" target="_blank" rel="noopener" class="act-dl-btn">
						<i class="fas fa-download"></i> فتح في متجر App Store
					</a>
				</div>
				<div class="act-video-card">
					<div class="act-card-title"><i class="fas fa-video"></i> الفيديو التوضيحي</div>
					<div class="act-no-video">
						<span class="act-no-video-icon">🎬</span>
						<span>اتبع الخطوات الموضحة على اليمين لتفعيل التطبيق بكل سلاسة</span>
					</div>
				</div>
			</div>
		</div>

		<div class="act-panel" id="panel-lg-samsung">
			<div class="act-panel-grid">
				<div class="act-steps-card">
					<div class="act-card-title"><i class="fas fa-tv"></i> خطوات التفعيل على شاشات LG وسامسونج الذكية</div>
					<ul class="act-steps-list">
						<li class="act-step-item"><span class="act-step-num">1</span><span class="act-step-text">اضغط على زر الرئيسية (Home) في ريموت الشاشة.</span></li>
						<li class="act-step-item"><span class="act-step-num">2</span><span class="act-step-text">افتح متجر التطبيقات (LG Content Store أو Samsung Apps).</span></li>
						<li class="act-step-item"><span class="act-step-num">3</span><span class="act-step-text">ابحث عن تطبيق التشغيل (مثل IBO Player أو Smarters Pro أو 0Player) وقم بتثبيته.</span></li>
						<li class="act-step-item"><span class="act-step-num">4</span><span class="act-step-text">افتح التطبيق وانسخ كود الشاشة (MAC Address &amp; Device Key) أو اختر Portal Code.</span></li>
						<li class="act-step-item"><span class="act-step-num">5</span><span class="act-step-text">أدخل بيانات الاشتراك (اليوزر والباسورد ورابط السيرفر) واضغط حفظ (Save) لبدء البث فوراً.</span></li>
					</ul>
					<div class="act-note-box">
						<i class="fas fa-headset"></i> في حال عدم وجود التطبيق في متجر شاشتك، تواصل معنا عبر واتساب للمساعدة الفورية.
					</div>
				</div>
				<div class="act-video-card">
					<div class="act-card-title"><i class="fas fa-video"></i> فيديو شرح شاشات LG وسامسونج</div>
					<div class="act-no-video">
						<span class="act-no-video-icon">📺</span>
						<span>تأكد من اتصال الشاشة بالإنترنت قبل البدء بتحميل التطبيق</span>
					</div>
				</div>
			</div>
		</div>

		<div class="act-panel" id="panel-android-tv">
			<div class="act-panel-grid">
				<div class="act-steps-card">
					<div class="act-card-title"><i class="fab fa-android"></i> خطوات التفعيل على شاشة أندرويد TV</div>
					<ul class="act-steps-list">
						<li class="act-step-item"><span class="act-step-num">1</span><span class="act-step-text">افتح متجر Google Play على شاشتك وابحث عن تطبيق Downloader.</span></li>
						<li class="act-step-item"><span class="act-step-num">2</span><span class="act-step-text">اضغط على تثبيت وانتظر اكتمال التحميل.</span></li>
						<li class="act-step-item"><span class="act-step-num">3</span><span class="act-step-text">افتح التطبيق وضع كود التحميل السريع في خانة URL واضغط Go.</span></li>
						<li class="act-step-item"><span class="act-step-num">4</span><span class="act-step-text">بعد التحميل اضغط تثبيت ثم افتح التطبيق.</span></li>
						<li class="act-step-item"><span class="act-step-num">5</span><span class="act-step-text">سجل دخولك ببيانات الاشتراك واستمتع بمكتبة القنوات والأفلام.</span></li>
					</ul>
					<div class="act-note-box">
						<i class="fas fa-play"></i> يوجد شرح فيديو تفصيلي في المربع المقابل.
					</div>
				</div>
				<div class="act-video-card">
					<div class="act-card-title"><i class="fas fa-video"></i> الفيديو التوضيحي</div>
					<div class="act-no-video">
						<span class="act-no-video-icon">🎬</span>
						<span>سيتم إضافة الفيديو التوضيحي قريباً</span>
					</div>
				</div>
			</div>
		</div>

		<div class="act-panel" id="panel-android-phone">
			<div class="act-panel-grid">
				<div class="act-steps-card">
					<div class="act-card-title"><i class="fas fa-mobile-alt"></i> خطوات التفعيل على جوالات الأندرويد</div>
					<ul class="act-steps-list">
						<li class="act-step-item"><span class="act-step-num">1</span><span class="act-step-text">اضغط على زر التحميل المباشر للتطبيق في الأسفل.</span></li>
						<li class="act-step-item"><span class="act-step-num">2</span><span class="act-step-text">قم بتثبيت ملف التطبيق على هاتفك (وقم بالموافقة على تثبيت التطبيقات من مصادر غير معروفة إذا طُلب منك).</span></li>
						<li class="act-step-item"><span class="act-step-num">3</span><span class="act-step-text">افتح التطبيق بعد اكتمال التثبيت.</span></li>
						<li class="act-step-item"><span class="act-step-num">4</span><span class="act-step-text">أدخل اسم المستخدم وكلمة المرور الخاصة باشتراكك، واضغط دخول للمشاهدة فوراً.</span></li>
					</ul>
					<a href="<?php echo esc_url( $wa_android_dl ); ?>" target="_blank" rel="noopener" class="act-dl-btn">
						<i class="fab fa-whatsapp"></i> طلب رابط التحميل السريع عبر واتساب
					</a>
				</div>
				<div class="act-video-card">
					<div class="act-card-title"><i class="fas fa-video"></i> الفيديو التوضيحي</div>
					<div class="act-no-video">
						<span class="act-no-video-icon">📱</span>
						<span>يعمل بكفاءة عالية على جميع أجهزة Samsung وXiaomi وHuawei وغيرها</span>
					</div>
				</div>
			</div>
		</div>

		<div class="act-panel" id="panel-iphone-ipad">
			<div class="act-panel-grid">
				<div class="act-steps-card">
					<div class="act-card-title"><i class="fab fa-apple"></i> خطوات التفعيل على iPhone &amp; iPad</div>
					<ul class="act-steps-list">
						<li class="act-step-item"><span class="act-step-num">1</span><span class="act-step-text">افتح متجر App Store على جهاز الآيفون أو الآيباد.</span></li>
						<li class="act-step-item"><span class="act-step-num">2</span><span class="act-step-text">ابحث عن مشغل IPTV مثل Smarters Player Lite أو S-Player.</span></li>
						<li class="act-step-item"><span class="act-step-num">3</span><span class="act-step-text">اضغط تحميل (Get) وافتح التطبيق بعد التثبيت.</span></li>
						<li class="act-step-item"><span class="act-step-num">4</span><span class="act-step-text">اختر تسجيل الدخول بواسطة Xtream Codes API.</span></li>
						<li class="act-step-item"><span class="act-step-num">5</span><span class="act-step-text">أدخل أي اسم في الخانة الأولى، ثم اليوزر والباسورد ورابط السيرفر المرسل لك واضغط Add User.</span></li>
					</ul>
					<a href="https://apps.apple.com/sa/app/smarters-player-lite/id1628995509?l=ar" target="_blank" rel="noopener" class="act-dl-btn">
						<i class="fas fa-download"></i> فتح في متجر App Store
					</a>
				</div>
				<div class="act-video-card">
					<div class="act-card-title"><i class="fas fa-video"></i> الفيديو التوضيحي</div>
					<div class="act-no-video">
						<span class="act-no-video-icon">🍏</span>
						<span>تجربة سلسة تدعم البث فائق الجودة والترجمة الفورية للأفلام والمسلسلات</span>
					</div>
				</div>
			</div>
		</div>

		<div class="act-panel" id="panel-browser">
			<div class="act-panel-grid">
				<div class="act-steps-card">
					<div class="act-card-title"><i class="fas fa-globe"></i> خطوات التشغيل عبر متصفح الويب</div>
					<ul class="act-steps-list">
						<li class="act-step-item"><span class="act-step-num">1</span><span class="act-step-text">افتح أي متصفح إنترنت على جهازك (Chrome, Safari, Edge, Firefox).</span></li>
						<li class="act-step-item"><span class="act-step-num">2</span><span class="act-step-text">ادخل إلى رابط المشغل الإلكتروني المباشر عبر الويب.</span></li>
						<li class="act-step-item"><span class="act-step-num">3</span><span class="act-step-text">إذا طُلب منك كود البوابة، أدخل كود السيرفر الخاص باشتراكك.</span></li>
						<li class="act-step-item"><span class="act-step-num">4</span><span class="act-step-text">أدخل اسم المستخدم (Username) وكلمة المرور (Password).</span></li>
						<li class="act-step-item"><span class="act-step-num">5</span><span class="act-step-text">اضغط تسجيل الدخول واستمتع بالبث المباشر بدون تحميل أي برامج!</span></li>
					</ul>
					<div class="act-note-box">
						<i class="fas fa-check-circle"></i> ميزة المشاهدة عبر المتصفح تتيح لك المتابعة من أي كمبيوتر أو جهاز دون تثبيت ملفات.
					</div>
				</div>
				<div class="act-video-card">
					<div class="act-card-title"><i class="fas fa-video"></i> الفيديو التوضيحي</div>
					<div class="act-no-video">
						<span class="act-no-video-icon">🌐</span>
						<span>متوافق مع كافة أنظمة التشغيل والمتصفحات الحديثة</span>
					</div>
				</div>
			</div>
		</div>

		<div class="act-panel" id="panel-playstation">
			<div class="act-panel-grid">
				<div class="act-steps-card">
					<div class="act-card-title"><i class="fas fa-gamepad"></i> خطوات التفعيل على أجهزة PlayStation &amp; Xbox</div>
					<ul class="act-steps-list">
						<li class="act-step-item"><span class="act-step-num">1</span><span class="act-step-text">افتح متصفح الويب المدمج داخل جهاز PlayStation (PS4 / PS5) أو Xbox.</span></li>
						<li class="act-step-item"><span class="act-step-num">2</span><span class="act-step-text">اكتب رابط مشغل الويب في شريط العنوان بالأعلى.</span></li>
						<li class="act-step-item"><span class="act-step-num">3</span><span class="act-step-text">أدخل الكود التعريفي للخدمة ثم اضغط متابعة.</span></li>
						<li class="act-step-item"><span class="act-step-num">4</span><span class="act-step-text">أدخل اليوزر نيم والباسورد وسجل الدخول مباشرة.</span></li>
						<li class="act-step-item"><span class="act-step-num">5</span><span class="act-step-text">استمتع بمشاهدة المباريات والقنوات بأعلى سرعة وثبات على شاشة ألعابك.</span></li>
					</ul>
					<div class="act-note-box">
						<i class="fas fa-gamepad"></i> يدعم أجهزة PS4 و PS5 وأجهزة Xbox بكل سهولة.
					</div>
				</div>
				<div class="act-video-card">
					<div class="act-card-title"><i class="fas fa-video"></i> الفيديو التوضيحي</div>
					<div class="act-no-video">
						<span class="act-no-video-icon">🎮</span>
						<span>تابع شروحات أجهزة الألعاب مباشرة عبر الخطوات الموضحة</span>
					</div>
				</div>
			</div>
		</div>

		<div class="act-panel" id="panel-mac">
			<div class="act-panel-grid">
				<div class="act-steps-card">
					<div class="act-card-title"><i class="fab fa-apple"></i> خطوات التفعيل على أجهزة Mac</div>
					<ul class="act-steps-list">
						<li class="act-step-item"><span class="act-step-num">1</span><span class="act-step-text">افتح متجر Mac App Store على جهازك.</span></li>
						<li class="act-step-item"><span class="act-step-num">2</span><span class="act-step-text">ابحث عن تطبيق IPTV المفضل (مثل IPTV Smarters Pro أو IBO Player).</span></li>
						<li class="act-step-item"><span class="act-step-num">3</span><span class="act-step-text">اضغط تحميل وثبت التطبيق في Launchpad.</span></li>
						<li class="act-step-item"><span class="act-step-num">4</span><span class="act-step-text">افتح البرنامج وأدخل بيانات الاشتراك (اليوزر والباسورد ورابط السيرفر).</span></li>
						<li class="act-step-item"><span class="act-step-num">5</span><span class="act-step-text">اضغط تسجيل الدخول واستمتع بالبث.</span></li>
					</ul>
					<div class="act-note-box">
						<i class="fab fa-apple"></i> متوافق مع كافة أنظمة macOS الحديثة (Big Sur, Monterey, Ventura, Sonoma).
					</div>
				</div>
				<div class="act-video-card">
					<div class="act-card-title"><i class="fas fa-video"></i> الفيديو التوضيحي</div>
					<div class="act-no-video">
						<span class="act-no-video-icon">💻</span>
						<span>استمتع بالبث بدقة فائقة وواجهة متطورة لجهاز الماك</span>
					</div>
				</div>
			</div>
		</div>

		<div class="act-panel" id="panel-windows">
			<div class="act-panel-grid">
				<div class="act-steps-card">
					<div class="act-card-title"><i class="fab fa-windows"></i> خطوات التفعيل على أجهزة الكمبيوتر Windows</div>
					<ul class="act-steps-list">
						<li class="act-step-item"><span class="act-step-num">1</span><span class="act-step-text">حمل برنامج IPTV Smarters Pro الخاص بالويندوز (ملف .exe).</span></li>
						<li class="act-step-item"><span class="act-step-num">2</span><span class="act-step-text">افتح ملف التثبيت واتبع تعليمات التنصيب السريعة.</span></li>
						<li class="act-step-item"><span class="act-step-num">3</span><span class="act-step-text">شغل البرنامج من أيقونة سطح المكتب.</span></li>
						<li class="act-step-item"><span class="act-step-num">4</span><span class="act-step-text">اختر تسجيل الدخول بواسطة Xtream Codes API.</span></li>
						<li class="act-step-item"><span class="act-step-num">5</span><span class="act-step-text">أدخل بيانات الاشتراك (اليوزر والباسورد ورابط السيرفر) واضغط دخول.</span></li>
					</ul>
					<a href="<?php echo esc_url( $wa_win_dl ); ?>" target="_blank" rel="noopener" class="act-dl-btn">
						<i class="fab fa-windows"></i> طلب رابط البرنامج عبر واتساب
					</a>
				</div>
				<div class="act-video-card">
					<div class="act-card-title"><i class="fas fa-video"></i> الفيديو التوضيحي</div>
					<div class="act-no-video">
						<span class="act-no-video-icon">🖥️</span>
						<span>يعمل بكفاءة عالية على Windows 10 و Windows 11</span>
					</div>
				</div>
			</div>
		</div>

	</div>

	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			$is_el_preview = function_exists( 'sonix_is_elementor_preview_or_edit' ) && sonix_is_elementor_preview_or_edit( get_the_ID() );
			if ( $is_el_preview || '' !== trim( get_the_content() ) ) :
				?>
				<div class="sonix-gutenberg-content card-store" style="margin-top:28px;">
					<?php the_content(); ?>
				</div>
				<?php
			endif;
		endwhile;
	endif;
	?>
</div>

<?php
get_footer();
