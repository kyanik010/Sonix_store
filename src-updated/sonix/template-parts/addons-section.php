<?php
/**
 * Add-ons Section Template Part: «3 إضافات مستحيل تتخلى عنها»
 * Renders standalone «تطبيق SONIX» showcase block + two side-by-side WooCommerce product cards (IDs 172 & 173).
 *
 * @package SONIX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( function_exists( 'sonix_get_option' ) && '0' === (string) sonix_get_option( 'show_addons_section', '1' ) ) {
	return;
}

if ( class_exists( 'SONIX_Addons_Manager' ) ) {
	$addons_data = SONIX_Addons_Manager::get_addons_section_data();
	if ( empty( $addons_data['enabled'] ) ) {
		return;
	}
	$section_title = $addons_data['section_title'];
	$section_desc  = $addons_data['section_desc'];
	$app_title     = $addons_data['app_title'];
	$app_btn_text  = $addons_data['app_btn_text'];
	$app_image     = $addons_data['app_image'];
	$app_url       = $addons_data['app_url'];
	$cards         = array_values( $addons_data['products'] );
} else {
	$section_title = '3 إضافات مستحيل تتخلى عنها';
	$section_desc  = 'اختر الإضافة المناسبة لك واستمتع بتجربة SONIX المتكاملة';
	$app_title     = 'تطبيق SONIX';
	$app_btn_text  = 'اكتشف التطبيق';
	$app_image     = SONIX_THEME_URI . '/assets/images/addons/' . rawurlencode( '٢٠٢٦١٢٠٨_٠٥٢٥٣٤.png' );
	$app_page_id   = (int) get_option( 'sonix_app_page_id', 0 );
	$app_url       = ( $app_page_id > 0 && 'publish' === get_post_status( $app_page_id ) ) ? get_permalink( $app_page_id ) : '#sonix-app-pending';

	$currency      = function_exists( 'sonix_get_currency_label' ) ? sonix_get_currency_label() : 'ر.س';
	$host_img_def  = SONIX_THEME_URI . '/assets/images/addons/' . rawurlencode( '٢٠٢٦١٢٠٨_٠٥٢٤٤٥.png' );
	$audio_img_def = SONIX_THEME_URI . '/assets/images/addons/' . rawurlencode( '٢٠٢٦١٢٠٨_٠٥٢٣٥٦.png' );

	$slots = array(
		array( 'id' => 172, 'title' => 'هوست خاص فيك', 'img' => $host_img_def ),
		array( 'id' => 173, 'title' => 'اشتراك الصوتيات', 'img' => $audio_img_def ),
	);
	$cards = array();
	foreach ( $slots as $sl ) {
		$wc_p = ( function_exists( 'wc_get_product' ) && 'publish' === get_post_status( $sl['id'] ) ) ? wc_get_product( $sl['id'] ) : null;
		if ( $wc_p ) {
			$img_id    = $wc_p->get_image_id();
			$img_url   = $img_id ? wp_get_attachment_image_url( $img_id, 'large' ) : '';
			$raw_price = $wc_p->get_price();
			$has_price = ( '' !== (string) $raw_price && is_numeric( $raw_price ) );
			$cards[]   = array(
				'published' => true,
				'title'     => $wc_p->get_name(),
				'image'     => $img_url ? $img_url : $sl['img'],
				'permalink' => get_permalink( $wc_p->get_id() ),
				'has_price' => $has_price,
				'price_num' => $has_price ? sonix_format_price_number( $raw_price ) : '',
				'currency'  => $currency,
				'cta_text'  => 'إتمام الطلب',
			);
		} else {
			$cards[] = array(
				'published' => false,
				'title'     => $sl['title'],
				'image'     => $sl['img'],
				'permalink' => '#',
				'has_price' => false,
				'price_num' => '',
				'currency'  => $currency,
				'cta_text'  => 'إتمام الطلب',
			);
		}
	}
}
?>
<section class="sonix-addons-section" id="sonix-addons" data-aos="fade-up">
	<div class="container">
		<div class="sonix-addons-header">
			<h2 class="sonix-addons-title"><?php echo esc_html( $section_title ); ?></h2>
			<p class="sonix-addons-desc"><?php echo esc_html( $section_desc ); ?></p>
		</div>

		<div class="sonix-addons-stack">
			<div class="sonix-addon-app-card">
				<div class="sonix-addon-app-media">
					<img src="<?php echo esc_url( $app_image ); ?>" alt="<?php echo esc_attr( $app_title ); ?>" loading="lazy">
				</div>
				<div class="sonix-addon-app-info">
					<h3 class="sonix-addon-app-title"><?php echo esc_html( $app_title ); ?></h3>
					<p class="sonix-addon-app-sub"><?php esc_html_e( 'التطبيق الرسمي لمتابعة البث المباشر والمكتبة بجودة عالية وسهولة تامة', 'sonix' ); ?></p>
				</div>
				<div class="sonix-addon-app-action">
					<a href="<?php echo esc_url( $app_url ); ?>" class="sonix-addon-app-btn">
						<span><?php echo esc_html( $app_btn_text ); ?></span>
						<i class="fas fa-arrow-left"></i>
					</a>
				</div>
			</div>

			<div class="sonix-addons-products-grid">
				<?php foreach ( $cards as $card ) : ?>
					<article class="sonix-addon-product-card">
						<a href="<?php echo esc_url( $card['permalink'] ); ?>" class="sonix-addon-prod-thumb">
							<img src="<?php echo esc_url( $card['image'] ); ?>" alt="<?php echo esc_attr( $card['title'] ); ?>" loading="lazy">
						</a>
						<div class="sonix-addon-prod-body">
							<a href="<?php echo esc_url( $card['permalink'] ); ?>" class="sonix-addon-prod-title"><?php echo esc_html( $card['title'] ); ?></a>
							<?php if ( ! empty( $card['has_price'] ) ) : ?>
								<div class="sonix-addon-prod-price">
									<span><?php echo esc_html( $card['price_num'] ); ?></span>
									<span class="sonix-addon-prod-currency"><?php echo esc_html( $card['currency'] ); ?></span>
								</div>
							<?php else : ?>
								<div class="sonix-addon-prod-pending"><?php esc_html_e( 'السعر قيد التحديد في WooCommerce', 'sonix' ); ?></div>
							<?php endif; ?>
						</div>
						<div class="sonix-addon-prod-footer">
							<?php if ( ! empty( $card['published'] ) ) : ?>
								<a href="<?php echo esc_url( $card['permalink'] ); ?>" class="sonix-addon-prod-cta">
									<span><?php echo esc_html( $card['cta_text'] ); ?></span>
									<i class="fas fa-arrow-circle-left"></i>
								</a>
							<?php else : ?>
								<span class="sonix-addon-prod-cta is-disabled" aria-disabled="true">
									<span><?php echo esc_html( $card['cta_text'] ); ?></span>
								</span>
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
