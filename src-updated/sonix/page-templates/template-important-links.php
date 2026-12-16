<?php
/**
 * Template Name: روابط تهمك (SONIX)
 *
 * @package SONIX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$guide_url = sonix_get_page_url( 'activation-guide', 'page-templates/template-activation-guide.php' );
$shop_url  = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );

$important_links = array(
	array( 'fas fa-satellite-dish', 'طريقة التفعيل للشاشات الأندرويد وأجهزة شاومي', $guide_url . '#receiver', 'خطوات تثبيت Downloader وتشغيل الاشتراك على Android Box وشاومي' ),
	array( 'fas fa-tv', 'طريقة التفعيل لشاشات LG وسامسونج', $guide_url . '#lg-samsung', 'شرح تشغيل IBO Player و Smarters Pro على الشاشات الذكية' ),
	array( 'fab fa-apple', 'طريقة التفعيل للايفون والايباد', $guide_url . '#iphone-ipad', 'دليل التحميل من App Store وإدخال بيانات Xtream Codes API' ),
	array( 'fas fa-desktop', 'برامج التشغيل لأجهزة Apple TV وماك بوك', $guide_url . '#apple-tv', 'التطبيقات المعتمدة لأجهزة Apple TV و macOS' ),
	array( 'fab fa-android', 'طريقة التفعيل لجوالات الاندرويد', $guide_url . '#android-phone', 'خطوات تنصيب التطبيق على هواتف Samsung و Xiaomi و Huawei' ),
	array( 'fas fa-gamepad', 'طريقة تشغيل الاشتراك على أجهزة PlayStation و Xbox', $guide_url . '#playstation', 'خطوات التشغيل المباشر عبر متصفح جهاز الألعاب' ),
	array( 'fas fa-globe', 'التشغيل عبر المتصفح وأجهزة Windows', $guide_url . '#windows', 'روابط وخطوات المشاهدة على الحاسوب الشخصي' ),
	array( 'fas fa-question-circle', 'الأسئلة الشائعة', sonix_get_page_url( 'faq', 'page-templates/template-faq.php' ), 'إجابات سريعة حول الضمان وطرق الدفع والتفعيل الفوري' ),
	array( 'fas fa-headset', 'خدمة العملاء والدعم الفني', sonix_get_page_url( 'contact', 'page-templates/template-contact.php' ), 'تواصل مباشر مع فريق SONIX على مدار الساعة 24/7' ),
);
?>

<div class="sonix-page">
	<section class="sonix-page-hero">
		<h1><?php esc_html_e( 'روابط تهمك — شروحات وأدلة التفعيل', 'sonix' ); ?></h1>
		<p><?php esc_html_e( 'جميع أدلة التشغيل السريعة والروابط المهمة لمشتركي متجر SONIX في مكان واحد', 'sonix' ); ?></p>
	</section>

	<div class="sonix-page-grid">
		<?php foreach ( $important_links as $lnk ) : ?>
			<a href="<?php echo esc_url( $lnk[2] ); ?>" class="sonix-info-card">
				<div class="sonix-icon"><i class="<?php echo esc_attr( $lnk[0] ); ?>"></i></div>
				<h3><?php echo esc_html( $lnk[1] ); ?></h3>
				<p style="margin-top:8px;"><?php echo esc_html( $lnk[3] ); ?></p>
			</a>
		<?php endforeach; ?>
	</div>

	<div style="text-align:center; margin-top:28px;">
		<a href="<?php echo esc_url( $shop_url ); ?>" class="btn-store btn-store-primary btn-store-lg">
			<i class="fas fa-shopping-bag"></i>
			<span><?php esc_html_e( 'تصفح جميع اشتراكات SONIX', 'sonix' ); ?></span>
		</a>
	</div>

	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			$is_el_preview = function_exists( 'sonix_is_elementor_preview_or_edit' ) && sonix_is_elementor_preview_or_edit( get_the_ID() );
			if ( $is_el_preview || '' !== trim( get_the_content() ) ) :
				?>
				<div class="sonix-page-content sonix-gutenberg-content" style="margin-top:28px;">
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
