<?php
/**
 * Template Name: من نحن (SONIX)
 *
 * @package SONIX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$logo_url = sonix_get_logo_url();
$wa_url   = sonix_get_whatsapp_url( 'مرحباً متجر SONIX، أود الاستفسار عن الاشتراكات المتاحة' );
?>

<div class="container jaib-about-wrapper">

	<div class="jaib-page-header" data-aos="fade-down">
		<div class="jaib-badge-pill">
			<i class="fas fa-crown"></i>
			<span>الريادة والتميز في البث الرقمي</span>
		</div>
		<h1 class="jaib-page-title">
			تعرّف على <span>متجر SONIX</span> عن قرب
		</h1>
		<p class="jaib-page-subtitle">
			منصة رقمية تجمع كل اشتراكات البث والخدمات الترفيهية بمكان واحد، بأمان وسرعة وسهولة.
		</p>
	</div>

	<div class="jaib-hero-banner" data-aos="fade-up" data-aos-delay="100">
		<div class="jaib-hero-content">
			<div class="jaib-hero-logo-box">
				<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php esc_attr_e( 'متجر SONIX', 'sonix' ); ?>">
			</div>
			<h2 class="jaib-hero-heading">متجر SONIX — عالم الترفيه الرقمي الذكي</h2>
			<p class="jaib-hero-text">
				نوفر لك أحدث سيرفرات البث العالمي 4K مع تفعيل فوري آلي، واستقرار فائق للمباريات الكبرى وأحدث مكتبات الأفلام والمسلسلات.
			</p>
			<div class="jaib-hero-actions">
				<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener" class="btn-jaib-outline">
					<i class="fab fa-whatsapp" style="color:#22C55E;"></i>
					<span>تحدث مع الدعم الفني</span>
				</a>
			</div>
		</div>
	</div>

	<div class="jaib-story-card" data-aos="fade-up">
		<h2 class="jaib-story-title">ما هو <span>متجر SONIX</span> الرقمي؟</h2>
		<p class="jaib-story-paragraph">
			في عالم اليوم، أصبح الترفيه الرقمي والمشاهدة عالية الدقة جزءاً أساسياً من حياتنا اليومية، خاصة عندما يتعلق الأمر بمتابعة المباريات الكبرى والسينما العالمية. وهنا يبرز دور <strong>متجر SONIX</strong> كخيار ذكي وآمن للاشتراكات الرقمية وسيرفرات البث المباشر (IPTV). متجر SONIX هو منصة سهلة وسريعة توفر لك حلولاً ترفيهية متكاملة، من اشتراكات السيرفرات العالمية المعتمدة (Hulk, Falcon, Spidrr, Neo) إلى التفعيل الفوري الآلي والدعم الفني المباشر، وكل ذلك بضمان ذهبي شامل وبأعلى معايير الجودة والاستقرار 4K. انطلق متجر SONIX ليكون خطوة رائدة في تقديم تجربة بث مرنة تلائم كافة الأجهزة والشاشات الذكية. اختر اشتراكك الآن، واستمتع بتجربة مشاهدة استثنائية في متناول يدك.
		</p>

		<div class="jaib-stats-grid">
			<div class="jaib-stat-item">
				<div class="jaib-stat-icon"><i class="fas fa-users"></i></div>
				<div class="jaib-stat-value"><?php echo esc_html( get_theme_mod( 'sonix_stat_1_sym', '+' ) . get_theme_mod( 'sonix_stat_1_num', '3,500' ) ); ?></div>
				<div class="jaib-stat-label">عميل سعيد ومستمر</div>
			</div>
			<div class="jaib-stat-item">
				<div class="jaib-stat-icon"><i class="fas fa-tv"></i></div>
				<div class="jaib-stat-value"><?php echo esc_html( get_theme_mod( 'sonix_stat_2_sym', '+' ) . get_theme_mod( 'sonix_stat_2_num', '150' ) ); ?></div>
				<div class="jaib-stat-label">باقة وسيرفر رقمي</div>
			</div>
			<div class="jaib-stat-item">
				<div class="jaib-stat-icon"><i class="fas fa-shield-alt"></i></div>
				<div class="jaib-stat-value">100%</div>
				<div class="jaib-stat-label">ضمان واستقرار البث</div>
			</div>
			<div class="jaib-stat-item">
				<div class="jaib-stat-icon"><i class="fas fa-headset"></i></div>
				<div class="jaib-stat-value">24/7</div>
				<div class="jaib-stat-label">دعم فني مباشر</div>
			</div>
		</div>
	</div>

	<div class="jaib-two-cards-grid" data-aos="fade-up">
		<div class="jaib-mission-card">
			<div class="jaib-card-icon-pill">
				<i class="fas fa-paper-plane"></i>
			</div>
			<h3 class="jaib-card-title">رسالتنا</h3>
			<p class="jaib-card-desc">
				في متجر SONIX، نلتزم بتقديم اشتراكات بث رقمي متكاملة ومستقرة، تُمكّن المشاهد من الاستمتاع بمحتواه المفضل بكل مرونة وأمان. نركز على الابتكار، والسرعة، وتقديم تجربة سلسة ترتكز على أعلى المعايير التقنية، بما يعزز الثقة والراحة في كل لحظة مشاهدة.
			</p>
		</div>

		<div class="jaib-mission-card">
			<div class="jaib-card-icon-pill">
				<i class="fas fa-eye"></i>
			</div>
			<h3 class="jaib-card-title">رؤيتنا</h3>
			<p class="jaib-card-desc">
				أن نكون الوجهة الأولى والأكثر موثوقية في تزويد خدمات البث والترفيه الرقمي في العالم العربي، عبر قيادة التطور في سرعة التفعيل الذاتي، وتقديم أعلى مستويات الاستقرار لجودات 4K و FHD على مدار الساعة.
			</p>
		</div>
	</div>

	<div class="jaib-section-header" data-aos="fade-up">
		<div class="jaib-badge-pill"><i class="fas fa-star"></i> الجودة والسرعة</div>
		<h2 class="jaib-page-title" style="font-size:clamp(24px, 3.5vw, 36px); margin-bottom:8px;">مميزات متجر SONIX</h2>
		<p class="jaib-page-subtitle" style="font-size:15px;">خدمات متطورة صُممت خصيصاً لتمنحك الراحة والثقة</p>
	</div>

	<div class="jaib-features-grid" data-aos="fade-up">
		<div class="jaib-feature-card">
			<div class="jaib-feature-icon"><i class="fas fa-shield-alt"></i></div>
			<h3 class="jaib-feature-title">آمنة وموثوقة</h3>
			<p class="jaib-feature-desc">معاملات دفع بنكية مشفرة مع ضمان كامل طوال فترة الاشتراك المحددة.</p>
		</div>

		<div class="jaib-feature-card">
			<div class="jaib-feature-icon"><i class="fas fa-bolt"></i></div>
			<h3 class="jaib-feature-title">فورية وسريعة</h3>
			<p class="jaib-feature-desc">تسليم آلي فوري لبيانات التفعيل والتعليمات بمجرد إتمام عملية الطلب.</p>
		</div>

		<div class="jaib-feature-card">
			<div class="jaib-feature-icon"><i class="fas fa-tv"></i></div>
			<h3 class="jaib-feature-title">شاملة وواسعة</h3>
			<p class="jaib-feature-desc">توافق كامل مع الشاشات الذكية، أجهزة التي في بوكس، الهواتف، والكمبيوتر.</p>
		</div>

		<div class="jaib-feature-card">
			<div class="jaib-feature-icon"><i class="fas fa-headset"></i></div>
			<h3 class="jaib-feature-title">ذكية وسهلة</h3>
			<p class="jaib-feature-desc">دعم فني استثنائي يرشدك خطوة بخطوة لضبط التطبيقات وتشغيل الخدمة.</p>
		</div>
	</div>

	<div class="jaib-commit-grid" data-aos="fade-up">
		<div class="jaib-commit-card">
			<div class="jaib-commit-icon"><i class="fas fa-user-shield"></i></div>
			<div>
				<h3 class="jaib-commit-title">حماية المشترك وضمان الخدمة</h3>
				<p class="jaib-commit-desc">
					في متجر SONIX، نحرص على حمايتك وضمان ثبات بثك أثناء أهم المباريات والفعاليات العالمية، ونقدم خدمات موثوقة تحافظ على بياناتك بأعلى معايير الأمان والشفافية.
				</p>
			</div>
		</div>

		<div class="jaib-commit-card">
			<div class="jaib-commit-icon"><i class="fas fa-sync-alt"></i></div>
			<div>
				<h3 class="jaib-commit-title">الدعم والتطوير المستمر</h3>
				<p class="jaib-commit-desc">
					نعمل على مدار الساعة لتحديث مكتبات القنوات والأفلام والمسلسلات وتقديم أحدث سيرفرات البث المقاومة للضغط لضمان رضاك الدائم وتجربة مشاهدة ممتعة.
				</p>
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
