<?php
/**
 * Dynamic SEO Meta & Structured Data (skipped automatically if Yoast/RankMath active)
 *
 * @package SONIX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sonix_output_meta_tags() {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}

	$site_name = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'SONIX';
	$logo_url  = sonix_get_logo_url();
	$shop_url  = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );

	if ( is_front_page() ) {
		$description = get_bloginfo( 'description' )
			? get_bloginfo( 'description' )
			: 'اشتراك IPTV بدون تقطيع من SONIX بأعلى جودة 4K و FHD. تفعيل فوري لجميع القنوات الرياضية والترفيهية ومكتبة مسلسلات وأفلام ضخمة مع ضمان ذهبي شامل.';
	} elseif ( function_exists( 'is_product' ) && is_product() && function_exists( 'wc_get_product' ) ) {
		$wc_prod     = wc_get_product( get_the_ID() );
		$raw_desc    = $wc_prod ? ( $wc_prod->get_short_description() ? $wc_prod->get_short_description() : $wc_prod->get_description() ) : get_the_excerpt();
		$description = wp_strip_all_tags( $raw_desc );
	} else {
		$description = wp_strip_all_tags( get_the_excerpt() ? get_the_excerpt() : get_bloginfo( 'description' ) );
	}

	$og_title = wp_get_document_title();
	$og_url   = is_singular() ? get_permalink() : home_url( add_query_arg( array() ) );
	if ( function_exists( 'is_product' ) && is_product() && function_exists( 'wc_get_product' ) && function_exists( 'sonix_get_product_image_url' ) ) {
		$wc_prod  = wc_get_product( get_the_ID() );
		$og_image = $wc_prod ? sonix_get_product_image_url( $wc_prod ) : $logo_url;
	} else {
		$og_image = ( is_singular() && has_post_thumbnail() ) ? get_the_post_thumbnail_url( get_the_ID(), 'large' ) : $logo_url;
	}
	?>
	<meta name="description" content="<?php echo esc_attr( wp_trim_words( $description, 32, '' ) ); ?>">
	<meta property="og:site_name" content="<?php echo esc_attr( $site_name ); ?>">
	<meta property="og:type" content="<?php echo ( function_exists( 'is_product' ) && is_product() ) ? 'product' : 'website'; ?>">
	<meta property="og:locale" content="ar_SA">
	<meta property="og:title" content="<?php echo esc_attr( $og_title ); ?>">
	<meta property="og:description" content="<?php echo esc_attr( wp_trim_words( $description, 32, '' ) ); ?>">
	<meta property="og:url" content="<?php echo esc_url( $og_url ); ?>">
	<meta property="og:image" content="<?php echo esc_url( $og_image ); ?>">
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="<?php echo esc_attr( $og_title ); ?>">
	<meta name="twitter:description" content="<?php echo esc_attr( wp_trim_words( $description, 32, '' ) ); ?>">
	<meta name="twitter:image" content="<?php echo esc_url( $og_image ); ?>">
	<?php
	if ( is_front_page() ) :
		$schema = array(
			'@context' => 'https://schema.org',
			'@graph'   => array(
				array(
					'@type'        => 'Organization',
					'@id'          => home_url( '/#organization' ),
					'name'         => $site_name,
					'url'          => home_url( '/' ),
					'logo'         => array(
						'@type' => 'ImageObject',
						'url'   => $logo_url,
					),
					'contactPoint' => array(
						'@type'             => 'ContactPoint',
						'telephone'         => '+' . preg_replace( '/\D+/', '', get_theme_mod( 'sonix_whatsapp_number', '966548295936' ) ),
						'contactType'       => 'customer service',
						'areaServed'        => 'SA',
						'availableLanguage' => 'Arabic',
					),
				),
				array(
					'@type'           => 'WebSite',
					'@id'             => home_url( '/#website' ),
					'url'             => home_url( '/' ),
					'name'            => $site_name,
					'description'     => $description,
					'publisher'       => array(
						'@id' => home_url( '/#organization' ),
					),
					'potentialAction' => array(
						'@type'       => 'SearchAction',
						'target'      => add_query_arg(
							array(
								's'         => '{search_term_string}',
								'post_type' => 'product',
							),
							$shop_url
						),
						'query-input' => 'required name=search_term_string',
					),
					'inLanguage'      => 'ar',
				),
			),
		);
		?>
		<script type="application/ld+json"><?php echo wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?></script>
		<?php
	endif;
}
add_action( 'wp_head', 'sonix_output_meta_tags', 5 );
