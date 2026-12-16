<?php
/**
 * Template Name: العروض والخصومات (SONIX)
 *
 * @package SONIX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$promo_code  = get_theme_mod( 'sonix_promo_code', 'IPTV10' );
$promo_label = get_theme_mod( 'sonix_promo_label', 'خصم 10% فوري' );
$sale_ids    = function_exists( 'wc_get_product_ids_on_sale' ) ? wc_get_product_ids_on_sale() : array();

$device_tabs = array(
	'android'  => array(
		'cat_slug'   => 'android',
		'label'      => 'أجهزة أندرويد',
		'icon'       => 'fab fa-android',
		'empty_head' => 'لا توجد عروض أو كوبونات متوفرة لقسم أجهزة أندرويد حالياً',
	),
	'ios'      => array(
		'cat_slug'   => 'apple',
		'label'      => 'آيفون وآيباد',
		'icon'       => 'fab fa-apple',
		'empty_head' => 'لا توجد عروض أو كوبونات متوفرة لقسم آيفون وآيباد حالياً',
	),
	'smart-tv' => array(
		'cat_slug'   => 'smart-tv',
		'label'      => 'Smart TV وPC',
		'icon'       => 'fas fa-tv',
		'empty_head' => 'لا توجد عروض أو كوبونات متوفرة لقسم Smart TV وPC حالياً',
	),
);
?>

<div class="offers-page">
	<section class="offers-hero">
		<nav class="offers-breadcrumb" aria-label="<?php esc_attr_e( 'مسار التنقل', 'sonix' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'الرئيسية', 'sonix' ); ?></a>
			<i class="fas fa-chevron-left"></i>
			<span><?php esc_html_e( 'عروض IPTV', 'sonix' ); ?></span>
		</nav>

		<h1><?php esc_html_e( 'عروض IPTV بأسعار خاصة', 'sonix' ); ?></h1>
		<p><?php esc_html_e( 'اختر اشتراكك من أفضل سيرفرات IPTV، واستفد من الأسعار المخفّضة والتفعيل الفوري والدعم المتواصل.', 'sonix' ); ?></p>

		<?php if ( ! empty( $promo_code ) ) : ?>
			<div class="offers-coupon-banner">
				<i class="fas fa-ticket-alt"></i>
				<span><?php echo esc_html( $promo_label ); ?> — كود الخصم: <strong><?php echo esc_html( $promo_code ); ?></strong></span>
				<button type="button" class="coupon-copy-btn" onclick="copyCouponCode('<?php echo esc_js( $promo_code ); ?>', this)">
					<i class="far fa-copy"></i> <span>نسخ الكود</span>
				</button>
			</div>
		<?php endif; ?>
	</section>

	<div class="device-tabs" id="deviceTabs" data-aos="fade-up">
		<?php
		$tab_idx = 0;
		foreach ( $device_tabs as $tab_key => $tab_info ) :
			$is_first = ( 0 === $tab_idx );
			$tab_idx++;
			?>
			<button type="button" class="device-tab <?php echo $is_first ? 'is-active' : ''; ?>" data-device-target="<?php echo esc_attr( $tab_key ); ?>">
				<i class="<?php echo esc_attr( $tab_info['icon'] ); ?>"></i> <?php echo esc_html( $tab_info['label'] ); ?>
			</button>
		<?php endforeach; ?>
	</div>

	<?php
	$sec_idx = 0;
	foreach ( $device_tabs as $tab_key => $tab_info ) :
		$is_first = ( 0 === $sec_idx );
		$sec_idx++;
		$tab_products = array();

		if ( ! empty( $sale_ids ) && function_exists( 'wc_get_products' ) ) {
			$tab_products = wc_get_products(
				array(
					'status'    => 'publish',
					'include'   => $sale_ids,
					'limit'     => 16,
					'orderby'   => array(
						'menu_order' => 'ASC',
						'price'      => 'ASC',
					),
					'tax_query' => array(
						array(
							'taxonomy' => 'product_cat',
							'field'    => 'slug',
							'terms'    => $tab_info['cat_slug'],
						),
					),
				)
			);
		}
		?>
		<div class="device-section-container" id="device-section-<?php echo esc_attr( $tab_key ); ?>" style="display:<?php echo $is_first ? 'block' : 'none'; ?>;">
			<?php if ( ! empty( $tab_products ) ) : ?>
				<div class="featured-offers-wrap">
					<div class="section-header-badge">
						<h2><?php echo esc_html( 'العروض المتاحة لقسم ' . $tab_info['label'] ); ?></h2>
						<span><?php echo esc_html( sprintf( '%d باقة مخفّضة', count( $tab_products ) ) ); ?></span>
					</div>
					<div class="server-products-grid">
						<?php
						foreach ( $tab_products as $wc_prod ) {
							get_template_part( 'template-parts/product-card', null, array( 'product' => $wc_prod ) );
						}
						?>
					</div>
				</div>
			<?php else : ?>
				<div class="offers-empty-state" style="display:block;">
					<i class="fas fa-ticket-alt"></i>
					<h3><?php echo esc_html( $tab_info['empty_head'] ); ?></h3>
					<p><?php esc_html_e( 'لم يتم تفعيل خصومات لهذا القسم حالياً، تفضل بمتابعة العروض المتاحة أو تصفح المتجر.', 'sonix' ); ?></p>
				</div>
			<?php endif; ?>
		</div>
	<?php endforeach; ?>

	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			$is_el_preview = function_exists( 'sonix_is_elementor_preview_or_edit' ) && sonix_is_elementor_preview_or_edit( get_the_ID() );
			if ( $is_el_preview || '' !== trim( get_the_content() ) ) :
				?>
				<div class="container sonix-gutenberg-content" style="margin-top:28px;">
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
