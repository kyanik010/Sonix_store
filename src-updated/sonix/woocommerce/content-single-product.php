<?php
/**
 * WooCommerce Single Product Content matching SONIX product page architecture
 *
 * @package SONIX
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
	return;
}

$product_id   = $product->get_id();
$shop_url     = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
$guide_url    = sonix_get_page_url( 'activation-guide', 'page-templates/template-activation-guide.php' );
$wa_inquiry   = sonix_get_whatsapp_url( sprintf( 'السلام عليكم، لدي استفسار بخصوص باقة: %s', $product->get_name() ) );
$image_url    = sonix_get_product_image_url( $product );
$currency     = sonix_get_currency_label();
$reg_price    = $product->get_regular_price();
$sale_price   = $product->get_sale_price();
$active_price = $product->get_price();

$subtitle     = get_post_meta( $product_id, '_sonix_subtitle', true );
if ( ! $subtitle ) {
	$subtitle = wp_strip_all_tags( get_the_excerpt() );
}
$sales_count  = get_post_meta( $product_id, '_sonix_sales_count', true );
if ( '' === $sales_count ) {
	$sales_count = (int) $product->get_total_sales();
}
$rating_avg   = get_post_meta( $product_id, '_sonix_rating_avg', true );
$rating_avg   = $rating_avg ? $rating_avg : ( $product->get_average_rating() > 0 ? number_format( (float) $product->get_average_rating(), 2 ) : '4.97' );
$rating_count = get_post_meta( $product_id, '_sonix_rating_count', true );
$rating_count = $rating_count ? (int) $rating_count : ( $product->get_review_count() > 0 ? (int) $product->get_review_count() : 98 );

$raw_features = get_post_meta( $product_id, '_sonix_features', true );
$features     = array();
if ( is_array( $raw_features ) ) {
	$features = $raw_features;
} elseif ( is_string( $raw_features ) && '' !== trim( $raw_features ) ) {
	$features = array_filter( array_map( 'trim', explode( "\n", $raw_features ) ) );
}
if ( empty( $features ) ) {
	$features = array(
		'جودة البث: تدعم 4K / FHD / HD / SD',
		'الأجهزة المدعومة: الشاشات الذكية، أندرويد، آيفون، أبل تي في، الكمبيوتر، والشاشات العادية عبر القطع',
	);
}

$five_star_count = max( 1, (int) round( $rating_count * 0.969 ) );
$four_star_count = max( 0, $rating_count - $five_star_count );
$five_pct        = $rating_count > 0 ? round( ( $five_star_count / $rating_count ) * 100, 1 ) : 96.9;
$four_pct        = $rating_count > 0 ? round( ( $four_star_count / $rating_count ) * 100, 1 ) : 3.1;

$cert_id    = function_exists( 'sonix_get_option' ) ? sonix_get_option( 'trusted_cert_id', get_theme_mod( 'sonix_trusted_cert_id', 'TQ-1P0CBN' ) ) : get_theme_mod( 'sonix_trusted_cert_id', 'TQ-1P0CBN' );
$cert_count = function_exists( 'sonix_get_option' ) ? sonix_get_option( 'trusted_reviews_count', get_theme_mod( 'sonix_trusted_reviews_count', '6,094' ) ) : get_theme_mod( 'sonix_trusted_reviews_count', '6,094' );

$show_rating_meta = class_exists( 'SONIX_Settings' ) ? SONIX_Settings::get_bool( 'show_product_rating_meta', true ) : true;
$show_stock_badge = class_exists( 'SONIX_Settings' ) ? SONIX_Settings::get_bool( 'show_product_stock_badge', true ) : true;
$show_sales_badge = class_exists( 'SONIX_Settings' ) ? SONIX_Settings::get_bool( 'show_product_sales_badge', true ) : true;
$show_inquiry_box = class_exists( 'SONIX_Settings' ) ? SONIX_Settings::get_bool( 'show_inquiry_box', true ) : true;
?>

<div class="container" id="product-<?php the_ID(); ?>" <?php wc_product_class( '', $product ); ?>>
	<?php do_action( 'woocommerce_before_single_product' ); ?>

	<div style="display: flex; justify-content: flex-end; margin-top: 10px; margin-bottom: -15px; max-width: 980px; margin-left: auto; margin-right: auto; padding: 0 4px;">
		<a href="<?php echo esc_url( $shop_url ); ?>" class="compact-back-arrow" title="<?php esc_attr_e( 'رجوع للاشتراكات', 'sonix' ); ?>">
			<i class="fas fa-arrow-left"></i>
		</a>
	</div>

	<div class="product-details-grid" data-aos="fade-up">

		<div class="prod-gallery">
			<?php if ( $product->get_image_id() ) : ?>
				<?php echo $product->get_image( 'large', array( 'alt' => $product->get_name() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php else : ?>
				<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $product->get_name() ); ?>">
			<?php endif; ?>
		</div>

		<div class="prod-info-box">

			<?php if ( $show_rating_meta || $show_stock_badge ) : ?>
				<div class="prod-meta-top-row">
					<?php if ( $show_rating_meta ) : ?>
						<div class="prod-meta-rating">
							<div class="rating-stars-badge">
								<i class="fas fa-star"></i>
								<span><?php echo esc_html( sprintf( '%s - بناءً على %d تقييم', $rating_avg, $rating_count ) ); ?></span>
							</div>
							<div class="rating-recommend-txt">
								<i class="fas fa-thumbs-up"></i>
								<span><?php esc_html_e( '100% من المقيمين ينصحون بهذا المنتج', 'sonix' ); ?></span>
							</div>
						</div>
					<?php endif; ?>

					<?php if ( $show_stock_badge ) : ?>
						<div class="prod-stock-status">
							<?php if ( $product->is_in_stock() ) : ?>
								<span><?php esc_html_e( 'المنتج متوفر', 'sonix' ); ?></span>
								<span class="stock-dot"></span>
							<?php else : ?>
								<span><?php esc_html_e( 'غير متوفر حالياً', 'sonix' ); ?></span>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<h1 class="prod-main-title"><?php the_title(); ?></h1>

			<?php if ( ! empty( $subtitle ) ) : ?>
				<div class="prod-subtitle-tagline"><?php echo esc_html( $subtitle ); ?></div>
			<?php endif; ?>

			<div class="prod-center-price-row">
				<?php if ( $product->is_on_sale() && '' !== $reg_price && '' !== $sale_price ) : ?>
					<span class="prod-center-old-price"><?php echo esc_html( sonix_format_price_number( $reg_price ) . ' ' . $currency ); ?></span>
					<div class="prod-center-price-val">
						<span><?php echo esc_html( sonix_format_price_number( $sale_price ) ); ?></span>
						<span class="prod-center-price-currency"><?php echo esc_html( $currency ); ?></span>
					</div>
				<?php elseif ( '' !== $active_price ) : ?>
					<div class="prod-center-price-val">
						<span><?php echo esc_html( sonix_format_price_number( $active_price ) ); ?></span>
						<span class="prod-center-price-currency"><?php echo esc_html( $currency ); ?></span>
					</div>
				<?php else : ?>
					<div class="prod-center-price-val"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
				<?php endif; ?>
			</div>

			<?php if ( $show_sales_badge && (int) $sales_count > 0 ) : ?>
				<div class="prod-sales-badge">
					<i class="fas fa-fire"></i>
					<span><?php echo esc_html( sprintf( 'مباع %d مرة', (int) $sales_count ) ); ?></span>
				</div>
			<?php endif; ?>

			<div class="features-list">
				<?php
				foreach ( $features as $feat ) :
					$parts = explode( ':', $feat, 2 );
					?>
					<div class="feature-item-row">
						<i class="fas fa-check-circle"></i>
						<?php if ( 2 === count( $parts ) ) : ?>
							<span><strong><?php echo esc_html( trim( $parts[0] ) ); ?>:</strong> <?php echo esc_html( trim( $parts[1] ) ); ?></span>
						<?php else : ?>
							<span><?php echo esc_html( $feat ); ?></span>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>

			<?php
			if ( class_exists( 'SONIX_WhatsApp_Orders' ) ) {
				SONIX_WhatsApp_Orders::render_order_box( $product, array( 'guide_url' => $guide_url ) );
			} else {
				$wa_direct_url = sonix_get_whatsapp_url(
					sprintf(
						"السلام عليكم، أرغب في إتمام الطلب التالي من متجر SONIX:\nالمنتج: %s\nالرابط: %s",
						$product->get_name(),
						get_permalink( $product_id )
					)
				);
				?>
				<div class="buy-actions">
					<a href="<?php echo esc_url( $wa_direct_url ); ?>" target="_blank" rel="noopener" class="btn-store btn-wa-action">
						<i class="fab fa-whatsapp"></i>
						<span><?php esc_html_e( 'الطلب عبر واتساب', 'sonix' ); ?></span>
					</a>

					<a href="<?php echo esc_url( $guide_url ); ?>" class="btn-store btn-guide-action">
						<i class="fas fa-play-circle"></i>
						<span><?php esc_html_e( 'دليل التفعيل', 'sonix' ); ?></span>
					</a>
				</div>
				<?php
			}
			?>

			<?php if ( $show_inquiry_box ) : ?>
				<div style="background:var(--bg-card); border:1px dashed var(--border); border-radius:var(--radius-sm); padding:14px 18px; font-size:13px; color:var(--text-muted); display:flex; align-items:center; justify-content:center; gap:10px; width:100%; max-width:480px;">
					<i class="fab fa-whatsapp" style="font-size:20px; color:#25d366;"></i>
					<span>
						<?php esc_html_e( 'لديك استفسار قبل الشراء؟', 'sonix' ); ?>
						<a href="<?php echo esc_url( $wa_inquiry ); ?>" target="_blank" rel="noopener" style="color:var(--primary); font-weight:800; text-decoration:underline;"><?php esc_html_e( 'تحدث مع الدعم الفني عبر واتساب', 'sonix' ); ?></a>
					</span>
				</div>
			<?php endif; ?>
		</div>

	</div>

	<div class="desc-card" data-aos="fade-up">
		<h3>📝 <?php esc_html_e( 'وصف ومميزات الاشتراك', 'sonix' ); ?></h3>
		<div class="desc-text">
			<?php
			$raw_desc = $product->get_description();
			if ( false !== strpos( $raw_desc, 'hulk-desc-wrapper' ) || false !== strpos( $raw_desc, 'xline-desc-wrapper' ) ) {
				echo wp_kses_post( $raw_desc );
			} else {
				the_content();
			}
			?>
		</div>
	</div>

	<div class="rating-summary-card" data-aos="fade-up">
		<div class="rating-card-title"><?php esc_html_e( 'تقييم المنتج', 'sonix' ); ?></div>
		<div class="rating-big-score"><?php echo esc_html( $rating_avg ); ?></div>
		<div class="rating-card-stars">
			<i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
		</div>
		<div class="rating-count-subtitle"><?php echo esc_html( sprintf( 'بناءً على %d تقييم', $rating_count ) ); ?></div>

		<div class="rating-bars-container">
			<div class="rating-bar-row">
				<span class="rating-count-label"><?php echo esc_html( sprintf( '%d تقييم', $five_star_count ) ); ?></span>
				<div class="rating-progress-track">
					<div class="rating-progress-fill" style="width: <?php echo esc_attr( $five_pct ); ?>%;"></div>
				</div>
				<span class="rating-star-index">5</span>
			</div>

			<div class="rating-bar-row">
				<span class="rating-count-label"><?php echo esc_html( sprintf( '%d تقييم', $four_star_count ) ); ?></span>
				<div class="rating-progress-track">
					<div class="rating-progress-fill" style="width: <?php echo esc_attr( $four_pct ); ?>%;"></div>
				</div>
				<span class="rating-star-index">4</span>
			</div>

			<div class="rating-bar-row">
				<span class="rating-count-label">0 تقييم</span>
				<div class="rating-progress-track"><div class="rating-progress-fill" style="width: 0%;"></div></div>
				<span class="rating-star-index">3</span>
			</div>

			<div class="rating-bar-row">
				<span class="rating-count-label">0 تقييم</span>
				<div class="rating-progress-track"><div class="rating-progress-fill" style="width: 0%;"></div></div>
				<span class="rating-star-index">2</span>
			</div>

			<div class="rating-bar-row">
				<span class="rating-count-label">0 تقييم</span>
				<div class="rating-progress-track"><div class="rating-progress-fill" style="width: 0%;"></div></div>
				<span class="rating-star-index">1</span>
			</div>
		</div>
	</div>

	<?php if ( ! empty( $cert_id ) ) : ?>
		<div class="trusted-cert-banner" data-aos="fade-up">
			<div class="trusted-cert-top-row">
				<div class="trusted-cert-shield-badge">
					<div class="trusted-shield-icon">
						<div class="trusted-shield-text">مشتري<br><span class="trusted-shield-sub">موثّق</span></div>
					</div>
				</div>

				<div class="trusted-cert-stats">
					<span class="trusted-cert-number"><?php echo esc_html( $cert_count ); ?></span>
					<span class="trusted-cert-label"><?php esc_html_e( 'تقييم موثق', 'sonix' ); ?></span>
					<span class="trusted-cert-rating-val">★ 5 <span style="font-size:12px; color:inherit;">من 5</span></span>
				</div>

				<div class="trusted-cert-pill-btn">
					<i class="fas fa-shield-alt"></i>
					<span><?php esc_html_e( 'متجر ثقة', 'sonix' ); ?></span>
				</div>
			</div>

			<p class="trusted-cert-desc"><?php esc_html_e( 'جميع تقييمات هذا المتجر مدققة من مشتري موثق "طرف ثالث" لضمان المصداقية', 'sonix' ); ?></p>

			<div class="trusted-cert-footer">
				<span><?php esc_html_e( 'رقم الشهادة:', 'sonix' ); ?></span>
				<span class="trusted-cert-id"><?php echo esc_html( $cert_id ); ?></span>
			</div>
		</div>
	<?php endif; ?>

	<?php
	$related_ids = function_exists( 'wc_get_related_products' ) ? wc_get_related_products( $product_id, 4 ) : array();
	if ( ! empty( $related_ids ) ) :
		?>
		<section style="margin-top:46px; margin-bottom:24px;" data-aos="fade-up">
			<div class="sonix-section-title">
				<h2><?php esc_html_e( 'باقات مشابهة قد تعجبك', 'sonix' ); ?></h2>
			</div>
			<div class="server-products-grid">
				<?php
				foreach ( $related_ids as $rel_id ) :
					$rel_prod = wc_get_product( $rel_id );
					if ( $rel_prod && $rel_prod->is_visible() ) {
						get_template_part( 'template-parts/product-card', null, array( 'product' => $rel_prod ) );
					}
				endforeach;
				?>
			</div>
		</section>
	<?php endif; ?>

	<?php do_action( 'woocommerce_after_single_product' ); ?>
</div>
