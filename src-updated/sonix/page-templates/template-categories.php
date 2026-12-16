<?php
/**
 * Template Name: الأقسام والتصنيفات (SONIX)
 *
 * @package SONIX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );

$categories_spec = array(
	array(
		'slug'       => 'android',
		'badge_cls'  => 'android-theme',
		'badge_icon' => 'fab fa-android',
		'badge_text' => 'أندرويد & TV',
		'glow_cls'   => 'android-glow',
		'fallback'   => SONIX_THEME_URI . '/assets/images/categories/category-android.png',
		'title'      => 'اجهزة الاندرويد',
		'desc'       => 'متعتك على الاندرويد علينا! أقوى سيرفرات الترفيه واشتراكات القنوات العالمية متوافقة 100% مع كافة جوالات، تابلت، وشاشات الاندرويد. اختر باقتك واستمتع بأعلى جودة.',
		'chips'      => array(
			array( 'fas fa-mobile-alt', 'هواتف وتابلت' ),
			array( 'fas fa-tv', 'شاشات أندرويد' ),
			array( 'fas fa-box', 'Xiaomi & TV Box' ),
		),
	),
	array(
		'slug'       => 'apple',
		'badge_cls'  => 'apple-theme',
		'badge_icon' => 'fab fa-apple',
		'badge_text' => 'Apple & iOS',
		'glow_cls'   => 'apple-glow',
		'fallback'   => SONIX_THEME_URI . '/assets/images/categories/category-apple.png',
		'title'      => 'أجهزة آبل(الايفون)',
		'desc'       => 'قسم مخصص لاشتراكات الترفيه والسيرفرات المتوافقة بالكامل مع جميع أجهزة آبل (iPhone, iPad, Apple TV). اختر باقتك واستمتع بأفضل جودة.',
		'chips'      => array(
			array( 'fas fa-mobile-alt', 'iPhone & iPad' ),
			array( 'fas fa-tv', 'Apple TV 4K' ),
			array( 'fas fa-laptop', 'Mac OS' ),
		),
	),
	array(
		'slug'       => 'smart-tv',
		'badge_cls'  => 'tv-theme',
		'badge_icon' => 'fas fa-tv',
		'badge_text' => 'شاشات & PC',
		'glow_cls'   => 'tv-glow',
		'fallback'   => SONIX_THEME_URI . '/assets/images/categories/category-smart-tv-pc.png',
		'title'      => 'اجهزة ال( Pc +الشاشات)',
		'desc'       => 'عالم الترفيه الآن على شاشتك الكبيرة وحاسوبك! أقوى سيرفرات الترفيه واشتراكات القنوات العالمية المتوافقة بالكامل مع كافة الشاشات الذكية وأجهزة الكمبيوتر. اختر باقتك واستمتع بمشاهدة آلاف القنوات.',
		'chips'      => array(
			array( 'fas fa-tv', 'Samsung Tizen' ),
			array( 'fas fa-tv', 'LG webOS' ),
			array( 'fas fa-desktop', 'ويندوز & PC' ),
		),
	),
);
?>

<div class="container">
	<div class="categories-hero-banner" data-aos="fade-down">
		<div class="categories-hero-content">
			<div class="categories-hero-badge">
				<i class="fas fa-crown"></i> <span>دليل الأجهزة والاشتراكات المعتمدة — متجر SONIX</span>
			</div>
			<h1 class="categories-hero-title">
				الأقسام والتصنيفات <span>المدعومة</span>
			</h1>
			<p class="categories-hero-desc">
				اختر نوع جهازك لاستعراض أفضل السيرفرات المتوافقة وباقات الاشتراك المعتمدة بدقة 4K مع التفعيل الفوري والضمان الذهبي الشامل.
			</p>
		</div>
	</div>

	<div class="categories-pro-grid" data-aos="fade-up">
		<?php
		foreach ( $categories_spec as $cat ) :
			$term     = taxonomy_exists( 'product_cat' ) ? get_term_by( 'slug', $cat['slug'], 'product_cat' ) : false;
			$cat_url  = ( $term && ! is_wp_error( $term ) ) ? get_term_link( $term ) : add_query_arg( 'category', $cat['slug'], $shop_url );
			$cat_name = ( $term && ! is_wp_error( $term ) ) ? $term->name : $cat['title'];
			$cat_desc = ( $term && ! is_wp_error( $term ) && ! empty( $term->description ) ) ? $term->description : $cat['desc'];

			$thumb_url = $cat['fallback'];
			if ( $term && ! is_wp_error( $term ) ) {
				$thumb_id = absint( get_term_meta( $term->term_id, 'thumbnail_id', true ) );
				if ( $thumb_id ) {
					$wp_img = wp_get_attachment_image_url( $thumb_id, 'large' );
					if ( $wp_img ) {
						$thumb_url = $wp_img;
					}
				}
			}
			?>
			<a href="<?php echo esc_url( $cat_url ); ?>" class="cat-pro-card">
				<span class="cat-top-badge <?php echo esc_attr( $cat['badge_cls'] ); ?>">
					<i class="<?php echo esc_attr( $cat['badge_icon'] ); ?>"></i> <?php echo esc_html( $cat['badge_text'] ); ?>
				</span>

				<div class="cat-stage-podium">
					<div class="cat-stage-glow <?php echo esc_attr( $cat['glow_cls'] ); ?>"></div>
					<div class="cat-icon-inner">
						<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( 'قسم ' . $cat_name . ' - متجر SONIX' ); ?>">
					</div>
				</div>

				<h3 class="cat-lux-title"><?php echo esc_html( $cat_name ); ?></h3>
				<p class="cat-lux-desc"><?php echo esc_html( $cat_desc ); ?></p>

				<div class="cat-chips-row">
					<?php foreach ( $cat['chips'] as $chip ) : ?>
						<span class="cat-chip"><i class="<?php echo esc_attr( $chip[0] ); ?>"></i> <?php echo esc_html( $chip[1] ); ?></span>
					<?php endforeach; ?>
				</div>

				<div class="cat-durations-capsule">
					<i class="far fa-clock"></i>
					<span>مدة الاشتراكات: 3 أشهر • 6 أشهر • سنة كاملة</span>
				</div>

				<div class="cat-btn-royal">
					<span>عرض الاشتراكات</span>
					<i class="fas fa-arrow-left"></i>
				</div>
			</a>
		<?php endforeach; ?>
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
