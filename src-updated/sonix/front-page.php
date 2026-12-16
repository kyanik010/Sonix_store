<?php
/**
 * Homepage Template (front-page.php)
 * Preserves exact 8-section SONIX homepage layout powered dynamically by WooCommerce & Customizer.
 *
 * @package SONIX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$front_page_id               = (int) get_queried_object_id();
$is_elementor_preview_active = function_exists( 'sonix_is_elementor_preview_or_edit' )
	? sonix_is_elementor_preview_or_edit( $front_page_id )
	: isset( $_GET['elementor-preview'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

if ( $is_elementor_preview_active && have_posts() ) :
	?>
	<div class="sonix-elementor-fullwidth">
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	</div>
	<?php
	get_footer();
	return;
endif;

$el_edit_mode      = $front_page_id > 0 ? (string) get_post_meta( $front_page_id, '_elementor_edit_mode', true ) : '';
$el_raw_data       = $front_page_id > 0 ? get_post_meta( $front_page_id, '_elementor_data', true ) : '';
$elementor_active  = ( $front_page_id > 0 && 'builder' === $el_edit_mode && '' !== trim( (string) $el_raw_data ) );
$el_has_empty_trap = false;

if ( $elementor_active && have_posts() ) :
	$el_decoded = is_string( $el_raw_data ) ? json_decode( $el_raw_data, true ) : ( is_array( $el_raw_data ) ? $el_raw_data : array() );
	$el_stats   = array(
		'empty_columns'   => 0,
		'total_widgets'   => 0,
		'sonix_widgets'   => 0,
		'product_widgets' => 0,
	);
	if ( is_array( $el_decoded ) && ! empty( $el_decoded ) ) {
		$walk_el = function ( $nodes ) use ( &$walk_el, &$el_stats ) {
			foreach ( $nodes as $node ) {
				if ( ! is_array( $node ) ) {
					continue;
				}
				$type = isset( $node['elType'] ) ? (string) $node['elType'] : '';
				if ( 'column' === $type && empty( $node['elements'] ) ) {
					++$el_stats['empty_columns'];
				} elseif ( 'widget' === $type ) {
					++$el_stats['total_widgets'];
					$wtype = isset( $node['widgetType'] ) ? (string) $node['widgetType'] : '';
					if ( 0 === strpos( $wtype, 'sonix-' ) ) {
						++$el_stats['sonix_widgets'];
					}
					if ( in_array( $wtype, array( 'sonix-server-products-grid', 'woocommerce-products', 'products', 'wc-archive-products' ), true ) ) {
						++$el_stats['product_widgets'];
					}
				}
				if ( ! empty( $node['elements'] ) && is_array( $node['elements'] ) ) {
					$walk_el( $node['elements'] );
				}
			}
		};
		$walk_el( $el_decoded );
	}

	$el_has_empty_trap = (
		0 === $el_stats['total_widgets']
		|| ( $el_stats['empty_columns'] >= 3 && 0 === $el_stats['sonix_widgets'] && 0 === $el_stats['product_widgets'] )
	);

	if ( ! $el_has_empty_trap ) {
		ob_start();
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		$el_rendered = (string) ob_get_clean();

		$has_storefront_markup = (
			false !== strpos( $el_rendered, 'creative-prod-card' )
			|| false !== strpos( $el_rendered, 'server-showcase-section' )
			|| false !== strpos( $el_rendered, 'osma-server-section' )
			|| false !== strpos( $el_rendered, 'sonix-notice' )
		);
		$has_rendered_widget   = ( false !== strpos( $el_rendered, 'elementor-widget-' ) );
		$has_visual_output     = (
			'' !== trim( wp_strip_all_tags( $el_rendered ) )
			|| false !== strpos( $el_rendered, '<img' )
			|| false !== strpos( $el_rendered, '<svg' )
			|| false !== strpos( $el_rendered, '<video' )
		);

		if ( $has_storefront_markup || ( $el_stats['total_widgets'] > 0 && $has_rendered_widget && $has_visual_output ) ) {
			echo '<div class="sonix-elementor-fullwidth">' . $el_rendered . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			get_footer();
			return;
		}
		$el_has_empty_trap = true;
	}
endif;

$hero_image = get_theme_mod( 'sonix_hero_image', SONIX_THEME_URI . '/assets/images/brands/sonix-hero.png' );
$shop_url   = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
$servers    = function_exists( 'sonix_get_servers' ) ? sonix_get_servers() : array();
$fallback_servers = function_exists( 'sonix_get_default_servers' ) ? sonix_get_default_servers() : array();
$carousel_servers = ! empty( $servers ) ? $servers : array();
if ( empty( $carousel_servers ) && ! empty( $fallback_servers ) ) {
	foreach ( $fallback_servers as $key => $info ) {
		$info['key'] = $key;
		$info['url'] = add_query_arg( 'server', $key, $shop_url );
		$carousel_servers[] = $info;
	}
}
?>

<!-- 1. Hero Banner & Marquee -->
<div class="hero-wide-container">
	<a href="<?php echo esc_url( $shop_url ); ?>" class="hero-graphic-banner" data-aos="fade-down" title="<?php esc_attr_e( 'SONIX — تصفح الاشتراكات', 'sonix' ); ?>">
		<img src="<?php echo esc_url( $hero_image ); ?>" alt="<?php esc_attr_e( 'SONIX — عالم الترفيه بين يديك', 'sonix' ); ?>" class="hero-graphic-img">
	</a>

	<?php get_template_part( 'template-parts/marquee' ); ?>
</div>
<?php
if ( ! $elementor_active && ! $el_has_empty_trap && have_posts() ) :
	while ( have_posts() ) :
		the_post();
		$raw_content = trim( get_the_content() );
		if ( '' !== $raw_content ) :
			the_content();
		endif;
	endwhile;
endif;
?>


<!-- 2. Interactive 3D Server Carousel -->
<?php if ( ! empty( $carousel_servers ) ) : ?>
<section class="osma-server-section" data-aos="fade-up">
	<div class="container">
		<div class="osma-server-header">
			<h2 class="osma-server-title"><?php esc_html_e( 'اختر اشتراكك المفضل', 'sonix' ); ?></h2>
			<p class="osma-server-sub">
				<?php esc_html_e( 'تصفح أقوى باقات البث الرقمي واستمتع بتفعيل فوري وثبات فائق 4K', 'sonix' ); ?>
			</p>
			<div class="osma-pointer-indicator" title="<?php esc_attr_e( 'اختر اشتراكك من هنا', 'sonix' ); ?>">
				<i class="fas fa-hand-point-down"></i>
			</div>
		</div>

		<div class="osma-stage-container" id="osmaStageContainer">
			<div class="osma-floor-shadow"></div>

			<button type="button" class="osma-nav-btn prev" id="osmaPrevBtn" aria-label="<?php esc_attr_e( 'السابق', 'sonix' ); ?>">
				<i class="fas fa-chevron-right"></i>
			</button>
			<button type="button" class="osma-nav-btn next" id="osmaNextBtn" aria-label="<?php esc_attr_e( 'التالي', 'sonix' ); ?>">
				<i class="fas fa-chevron-left"></i>
			</button>

			<div class="osma-cards-cluster" id="osmaCardsCluster">
				<?php foreach ( $carousel_servers as $idx => $srv ) : ?>
					<div class="osma-card-item"
						data-index="<?php echo esc_attr( $idx ); ?>"
						data-pos="<?php echo 0 === $idx ? '0' : 'back'; ?>"
						data-name="<?php echo esc_attr( $srv['name'] ); ?>"
						data-tagline="<?php echo esc_attr( $srv['tagline'] ); ?>"
						data-desc="<?php echo esc_attr( $srv['description'] ); ?>"
						data-url="<?php echo esc_url( $srv['url'] ); ?>"
						title="<?php echo esc_attr( $srv['name'] ); ?>">
						<div class="osma-logo-display">
							<img src="<?php echo esc_url( $srv['logo'] ); ?>" alt="<?php echo esc_attr( $srv['name'] ); ?>" class="osma-logo-img" onerror="this.src='<?php echo esc_url( SONIX_THEME_URI . '/assets/images/brands/sonix-logo.png' ); ?>'">
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="osma-info-box">
			<h3 class="osma-active-name" id="osmaActiveName"><?php echo esc_html( $carousel_servers[0]['name'] ); ?></h3>
			<div class="osma-active-tagline" id="osmaActiveTagline">
				<i class="fas fa-bolt"></i>
				<span id="osmaActiveTaglineText"><?php echo esc_html( $carousel_servers[0]['tagline'] ); ?></span>
			</div>

			<div class="osma-dots-wrap" id="osmaDotsWrap">
				<?php foreach ( $carousel_servers as $idx => $srv ) : ?>
					<span class="osma-dot <?php echo 0 === $idx ? 'active' : ''; ?>" data-target="<?php echo esc_attr( $idx ); ?>"></span>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- 3. Per-Server WooCommerce Product Showcase Grids -->
<?php
if ( class_exists( 'WooCommerce' ) && taxonomy_exists( 'product_server' ) ) :
	foreach ( $carousel_servers as $srv ) :
		$wc_products = wc_get_products(
			array(
				'status'    => 'publish',
				'limit'     => 12,
				'orderby'   => array(
					'menu_order' => 'ASC',
					'price'      => 'ASC',
				),
				'tax_query' => array(
					array(
						'taxonomy' => 'product_server',
						'field'    => 'slug',
						'terms'    => $srv['key'],
					),
				),
			)
		);

		if ( empty( $wc_products ) ) {
			continue;
		}
		$more_count = max( 0, count( $wc_products ) - 2 );
		?>
		<section class="server-showcase-section" data-aos="fade-up">
			<div class="container">
				<div class="server-showcase-header">
					<div class="server-showcase-logo-wrap">
						<img src="<?php echo esc_url( $srv['logo'] ); ?>" alt="<?php echo esc_attr( $srv['home_title'] ?? $srv['name'] ); ?>" class="server-showcase-logo-img" onerror="this.src='<?php echo esc_url( SONIX_THEME_URI . '/assets/images/brands/sonix-logo.png' ); ?>'">
					</div>
					<h2 class="server-showcase-title"><?php echo esc_html( $srv['home_title'] ?? $srv['name'] ); ?></h2>
					<?php if ( ! empty( $srv['home_sub'] ) ) : ?>
						<p class="server-showcase-sub"><?php echo esc_html( $srv['home_sub'] ); ?></p>
					<?php endif; ?>
				</div>

				<div class="server-products-grid">
					<?php
					foreach ( $wc_products as $wc_prod ) {
						get_template_part( 'template-parts/product-card', null, array( 'product' => $wc_prod ) );
					}
					?>
				</div>

				<?php if ( $more_count > 0 ) : ?>
					<div class="mobile-show-more-wrap">
						<button type="button" class="btn-mobile-show-more"
							data-more-count="<?php echo esc_attr( $more_count ); ?>"
							onclick="toggleServerProductsMobile(this)">
							<span class="btn-more-text"><?php echo esc_html( sprintf( 'عرض المزيد (%d)', $more_count ) ); ?></span>
							<i class="fas fa-chevron-down btn-more-icon"></i>
						</button>
					</div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	endforeach;
endif;
?>

<!-- 3.5 Add-ons Section: 3 إضافات مستحيل تتخلى عنها -->
<?php get_template_part( 'template-parts/addons-section' ); ?>

<!-- 4. How to Buy (3 Steps) -->
<section class="home-section">
	<div class="container">
		<div class="home-section-title" data-aos="fade-up">
			<div class="eyebrow"><i class="fas fa-route"></i> <?php esc_html_e( 'رحلة الشراء', 'sonix' ); ?></div>
			<h2><?php esc_html_e( 'كيف تشتري من SONIX؟', 'sonix' ); ?></h2>
			<p><?php esc_html_e( '3 خطوات بسيطة وسريعة للحصول على اشتراكك', 'sonix' ); ?></p>
		</div>

		<div class="how-section-wrap">
			<div class="how-grid" data-aos="fade-up" data-aos-delay="100">
				<div class="how-step" data-aos="fade-up" data-aos-delay="150">
					<div class="how-step-num">1</div>
					<div class="how-step-icon"><i class="fas fa-tv"></i></div>
					<div class="how-step-title"><?php esc_html_e( 'اختر اشتراكك', 'sonix' ); ?></div>
					<div class="how-step-desc"><?php esc_html_e( 'تصفح باقاتنا الواسعة واختر ما يناسبك من IPTV والخدمات الرقمية', 'sonix' ); ?></div>
				</div>

				<div class="how-step" data-aos="fade-up" data-aos-delay="250">
					<div class="how-step-num">2</div>
					<div class="how-step-icon"><i class="fas fa-credit-card"></i></div>
					<div class="how-step-title"><?php esc_html_e( 'ادفع بأمان', 'sonix' ); ?></div>
					<div class="how-step-desc"><?php esc_html_e( 'ادفع بطريقتك المفضلة: مدى، فيزا، STC Pay، أو Apple Pay', 'sonix' ); ?></div>
				</div>

				<div class="how-step how-step-active" data-aos="fade-up" data-aos-delay="350">
					<div class="how-step-num">3</div>
					<div class="how-step-icon"><i class="fas fa-bolt"></i></div>
					<div class="how-step-title"><?php esc_html_e( 'استمتع فوراً', 'sonix' ); ?></div>
					<div class="how-step-desc"><?php esc_html_e( 'يُفعَّل اشتراكك فوراً بعد إتمام الطلب وتصلك بيانات التشغيل مباشرة', 'sonix' ); ?></div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- 5. Store Stats -->
<section class="home-section" style="padding-top:0;">
	<div class="container">
		<div class="stats-section" data-aos="fade-up">
			<div class="stats-grid">
				<div class="stat-item" data-aos="zoom-in" data-aos-delay="0">
					<div class="stat-icon-wrap"><i class="fas fa-users"></i></div>
					<div class="stat-number">
						<span data-target="<?php echo esc_attr( get_theme_mod( 'sonix_stat_1_num', '3500' ) ); ?>"><?php echo esc_html( get_theme_mod( 'sonix_stat_1_num', '3500' ) ); ?></span><span class="stat-symbol"><?php echo esc_html( get_theme_mod( 'sonix_stat_1_sym', '+' ) ); ?></span>
					</div>
					<div class="stat-label"><?php echo esc_html( get_theme_mod( 'sonix_stat_1_label', 'عميل راضٍ ومستمر' ) ); ?></div>
				</div>

				<div class="stat-item" data-aos="zoom-in" data-aos-delay="100">
					<div class="stat-icon-wrap"><i class="fas fa-tv"></i></div>
					<div class="stat-number">
						<span data-target="<?php echo esc_attr( get_theme_mod( 'sonix_stat_2_num', '150' ) ); ?>"><?php echo esc_html( get_theme_mod( 'sonix_stat_2_num', '150' ) ); ?></span><span class="stat-symbol"><?php echo esc_html( get_theme_mod( 'sonix_stat_2_sym', '+' ) ); ?></span>
					</div>
					<div class="stat-label"><?php echo esc_html( get_theme_mod( 'sonix_stat_2_label', 'باقة واشتراك رقمي' ) ); ?></div>
				</div>

				<div class="stat-item" data-aos="zoom-in" data-aos-delay="200">
					<div class="stat-icon-wrap"><i class="fas fa-star"></i></div>
					<div class="stat-number">
						<span><?php echo esc_html( get_theme_mod( 'sonix_stat_3_num', '4.9' ) ); ?></span><span class="stat-symbol"><?php echo esc_html( get_theme_mod( 'sonix_stat_3_sym', '★' ) ); ?></span>
					</div>
					<div class="stat-label"><?php echo esc_html( get_theme_mod( 'sonix_stat_3_label', 'متوسط تقييم الخدمة' ) ); ?></div>
				</div>

				<div class="stat-item" data-aos="zoom-in" data-aos-delay="300">
					<div class="stat-icon-wrap"><i class="fas fa-headset"></i></div>
					<div class="stat-number">
						<span><?php echo esc_html( get_theme_mod( 'sonix_stat_4_num', '24' ) ); ?></span><span class="stat-symbol"><?php echo esc_html( get_theme_mod( 'sonix_stat_4_sym', '/7' ) ); ?></span>
					</div>
					<div class="stat-label"><?php echo esc_html( get_theme_mod( 'sonix_stat_4_label', 'ساعة دعم فني مباشر' ) ); ?></div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- 6. Latest Products Coverflow Showcase -->
<?php
if ( class_exists( 'WooCommerce' ) ) :
	$latest_products = wc_get_products(
		array(
			'status'  => 'publish',
			'limit'   => 10,
			'orderby' => 'date',
			'order'   => 'DESC',
		)
	);
	if ( ! empty( $latest_products ) ) :
		?>
		<section class="home-section" style="padding-top:0;">
			<div class="container">
				<div class="home-section-title" data-aos="fade-up" style="text-align:center; margin-bottom:32px;">
					<h2 style="font-size:clamp(24px, 3.8vw, 34px); font-weight:900; color:var(--text-main); margin-bottom:8px;"><?php esc_html_e( 'أحدث الاشتراكات المضافة', 'sonix' ); ?></h2>
					<p style="font-size:15px; color:var(--text-muted); max-width:600px; margin:0 auto;"><?php esc_html_e( 'جديد السيرفرات والباقات الرقمية بأسعار تنافسية', 'sonix' ); ?></p>
				</div>

				<div class="prod-showcase-wrapper" id="latestProductsShowcase" data-aos="fade-up" data-aos-delay="100">
					<button type="button" class="prod-nav-arrow prod-nav-prev" id="latestPrevBtn" aria-label="<?php esc_attr_e( 'السابق', 'sonix' ); ?>">
						<i class="fas fa-chevron-right"></i>
					</button>
					<button type="button" class="prod-nav-arrow prod-nav-next" id="latestNextBtn" aria-label="<?php esc_attr_e( 'التالي', 'sonix' ); ?>">
						<i class="fas fa-chevron-left"></i>
					</button>

					<div class="prod-coverflow-stage" id="latestCoverflowStage">
						<div class="prod-coverflow-track" id="latestCoverflowTrack">
							<?php foreach ( $latest_products as $idx => $wc_prod ) : ?>
								<div class="prod-coverflow-slide" data-index="<?php echo esc_attr( $idx ); ?>">
									<?php get_template_part( 'template-parts/product-card', null, array( 'product' => $wc_prod ) ); ?>
								</div>
							<?php endforeach; ?>
						</div>
					</div>

					<div class="prod-coverflow-dots" id="latestCoverflowDots">
						<?php foreach ( $latest_products as $idx => $wc_prod ) : ?>
							<span class="prod-dot <?php echo 0 === $idx ? 'active' : ''; ?>" data-index="<?php echo esc_attr( $idx ); ?>"></span>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</section>
		<?php
	endif;
endif;
?>

<!-- 7. Customer Testimonials -->
<section class="home-section" style="background: var(--bg-secondary); margin: 0 calc(-50vw + 50%); padding-right: calc(50vw - 50%); padding-left: calc(50vw - 50%);">
	<div class="container">
		<div class="home-section-title" data-aos="fade-up">
			<div class="eyebrow"><i class="fas fa-star"></i> <?php esc_html_e( 'آراء العملاء', 'sonix' ); ?></div>
			<h2><?php esc_html_e( 'ماذا يقول عملاؤنا؟', 'sonix' ); ?></h2>
			<p><?php esc_html_e( 'تقييمات حقيقية من عملائنا الكرام حول ثبات السيرفرات وسرعة التفعيل', 'sonix' ); ?></p>
		</div>

		<div class="testi-grid" data-aos="fade-up" data-aos-delay="100">
			<div class="testi-card" data-aos="fade-up" data-aos-delay="60">
				<div class="testi-header-row">
					<div class="testi-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
					<div class="testi-quote-icon"><i class="fas fa-quote-left"></i></div>
				</div>
				<p class="testi-text">"صراحة من أفضل المتاجر التي تعاملت معها! الاشتراك وصلني بثوانٍ والبث ثابت جداً بدون أي تقطيع في المباريات."</p>
				<div class="testi-divider"></div>
				<div class="testi-user">
					<div class="testi-avatar">أ</div>
					<div class="testi-meta">
						<div class="testi-name">أحمد العتيبي</div>
						<div class="testi-role">مشترك سنة كاملة</div>
						<div class="testi-verified"><i class="fas fa-check-circle"></i> عميل موثق</div>
					</div>
				</div>
			</div>

			<div class="testi-card" data-aos="fade-up" data-aos-delay="160">
				<div class="testi-header-row">
					<div class="testi-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
					<div class="testi-quote-icon"><i class="fas fa-quote-left"></i></div>
				</div>
				<p class="testi-text">"دعم فني ممتاز وسريع جداً في الرد. جربت سيرفر Hulk IPTV وكان خيالي في دقة 4K. شكراً SONIX!"</p>
				<div class="testi-divider"></div>
				<div class="testi-user">
					<div class="testi-avatar">س</div>
					<div class="testi-meta">
						<div class="testi-name">سعد الشهري</div>
						<div class="testi-role">مشترك جديد</div>
						<div class="testi-verified"><i class="fas fa-check-circle"></i> عميل موثق</div>
					</div>
				</div>
			</div>

			<div class="testi-card" data-aos="fade-up" data-aos-delay="260">
				<div class="testi-header-row">
					<div class="testi-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
					<div class="testi-quote-icon"><i class="fas fa-quote-left"></i></div>
				</div>
				<p class="testi-text">"أفضل سعر مقابل أفضل جودة. التفعيل آلي وسهل، أنصح الجميع بالتعامل معهم. تجديد تلقائي وسريع."</p>
				<div class="testi-divider"></div>
				<div class="testi-user">
					<div class="testi-avatar">ف</div>
					<div class="testi-meta">
						<div class="testi-name">فيصل الدوسري</div>
						<div class="testi-role">عميل دائم منذ سنتين</div>
						<div class="testi-verified"><i class="fas fa-check-circle"></i> عميل موثق</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- 8. Home FAQs + Contact Callout -->
<section class="home-section">
	<div class="container">
		<div class="home-section-title" data-aos="fade-up">
			<div class="eyebrow"><i class="fas fa-question-circle"></i> <?php esc_html_e( 'أسئلة شائعة', 'sonix' ); ?></div>
			<h2><?php esc_html_e( 'أكثر الأسئلة شيوعاً', 'sonix' ); ?></h2>
			<p><?php esc_html_e( 'إجابات واضحة على أكثر الأسئلة التي يسألها عملاؤنا', 'sonix' ); ?></p>
		</div>

		<div class="faq-list" data-aos="fade-up" data-aos-delay="100">
			<div class="faq-item">
				<button class="faq-q" onclick="toggleFaq(this)" type="button">
					<div class="faq-q-title">
						<div class="faq-q-icon"><i class="fas fa-bolt"></i></div>
						<span>كيف أحصل على اشتراكي بعد الدفع؟</span>
					</div>
					<div class="faq-toggle-icon"><i class="fas fa-plus"></i></div>
				</button>
				<div class="faq-a">
					يتم تفعيل اشتراكك بشكل آلي وفوري بمجرد إتمام الدفع. ستجد تفاصيل وكود الاشتراك وبيانات الدخول بشكل مباشر وفوري، كما يصلك إشعار وتفاصيل التفعيل عبر الواتساب.
				</div>
			</div>

			<div class="faq-item">
				<button class="faq-q" onclick="toggleFaq(this)" type="button">
					<div class="faq-q-title">
						<div class="faq-q-icon"><i class="fas fa-credit-card"></i></div>
						<span>ما هي طرق الدفع المتاحة في المتجر؟</span>
					</div>
					<div class="faq-toggle-icon"><i class="fas fa-plus"></i></div>
				</button>
				<div class="faq-a">
					نوفر أكثر وسائل الدفع أماناً وسرعة: مدى، فيزا، ماستركارد، Apple Pay، STC Pay، بالإضافة إلى التحويل البنكي المباشر مع تأكيد فوري ومعاملات مشفرة 100%.
				</div>
			</div>

			<div class="faq-item">
				<button class="faq-q" onclick="toggleFaq(this)" type="button">
					<div class="faq-q-title">
						<div class="faq-q-icon"><i class="fas fa-headset"></i></div>
						<span>ماذا أفعل إذا واجهت مشكلة في تشغيل الاشتراك؟</span>
					</div>
					<div class="faq-toggle-icon"><i class="fas fa-plus"></i></div>
				</button>
				<div class="faq-a">
					فريق الدعم الفني متواجد على مدار 24 ساعة طوال أيام الأسبوع. يمكنك التواصل معنا مباشرة عبر زر الواتساب أو صفحة اتصل بنا وسيتولى فريقنا مساعدتك خطوة بخطوة.
				</div>
			</div>

			<div class="faq-item">
				<button class="faq-q" onclick="toggleFaq(this)" type="button">
					<div class="faq-q-title">
						<div class="faq-q-icon"><i class="fas fa-shield-alt"></i></div>
						<span>هل يوجد ضمان على ثبات وجودة السيرفرات؟</span>
					</div>
					<div class="faq-toggle-icon"><i class="fas fa-plus"></i></div>
				</button>
				<div class="faq-a">
					نعم بكل تأكيد! جميع اشتراكاتنا مشمولة بضمان كامل طوال فترة الاشتراك مع التزامنا بثبات عالي 99.9% وجودة 4K UHD، ونقوم بحل أي عطل أو استبدال الحساب فوراً في حال الحاجة.
				</div>
			</div>
		</div>

		<a class="faq-contact-callout" href="<?php echo esc_url( sonix_get_page_url( 'contact', 'page-templates/template-contact.php' ) ); ?>" data-aos="fade-up" aria-label="<?php esc_attr_e( 'مهم جداً للمشتركين - الانتقال إلى صفحة التواصل', 'sonix' ); ?>">
			<span class="faq-contact-callout-icon"><i class="fas fa-bell"></i></span>
			<span class="faq-contact-callout-copy">
				<strong><?php esc_html_e( 'مهم جداً للمشتركين', 'sonix' ); ?></strong>
			</span>
			<span class="faq-contact-callout-arrow"><i class="fas fa-arrow-left"></i></span>
		</a>
	</div>
</section>
<?php get_footer();
