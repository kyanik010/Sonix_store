<?php
/**
 * Plugin Name: SONIX Core (Elementor, WhatsApp Ordering & WooCommerce)
 * Plugin URI: https://sonixstore.shop/
 * Description: الإضافة التكميلية المركزية لمتجر SONIX — تدير إعدادات المتجر، الطلب المباشر عبر واتساب، التحقق الخادمي من كوبونات WooCommerce، قسم «3 إضافات مستحيل تتخلى عنها»، استيراد صفحة تطبيق SONIX، وعناصر Elementor المخصصة.
 * Version: 2.0.0
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * WC requires at least: 8.0
 * Author: SONIX
 * Text Domain: sonix-core
 * Requires Plugins: elementor, woocommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SONIX_CORE_VERSION', '2.0.0' );
define( 'SONIX_CORE_PATH', plugin_dir_path( __FILE__ ) );
define( 'SONIX_CORE_URL', plugin_dir_url( __FILE__ ) );

/**
 * Resolve asset URL cleanly with segment encoding (supports UTF-8 filenames like Add-ons PNGs).
 *
 * @param string $relative_path Path relative to assets/.
 * @return string
 */
function sonix_core_asset_url( $relative_path ) {
	$clean_raw = ltrim( (string) $relative_path, '/' );
	$decoded   = implode( '/', array_map( 'rawurldecode', explode( '/', $clean_raw ) ) );
	$encoded   = implode( '/', array_map( 'rawurlencode', explode( '/', $decoded ) ) );

	$child_file = trailingslashit( get_stylesheet_directory() ) . 'assets/' . $decoded;
	if ( file_exists( $child_file ) ) {
		return trailingslashit( get_stylesheet_directory_uri() ) . 'assets/' . $encoded;
	}

	$parent_file = trailingslashit( get_template_directory() ) . 'assets/' . $decoded;
	if ( file_exists( $parent_file ) ) {
		return trailingslashit( get_template_directory_uri() ) . 'assets/' . $encoded;
	}

	$plugin_file = SONIX_CORE_PATH . 'assets/' . $decoded;
	if ( file_exists( $plugin_file ) ) {
		return SONIX_CORE_URL . 'assets/' . $encoded;
	}

	return trailingslashit( get_template_directory_uri() ) . 'assets/' . $encoded;
}

if ( ! function_exists( 'sonix_get_option' ) ) {
	function sonix_get_option( $key, $default = '' ) {
		if ( class_exists( 'SONIX_Settings' ) ) {
			return SONIX_Settings::get( $key, $default );
		}
		return $default;
	}
}

if ( ! function_exists( 'sonix_get_wa_number' ) ) {
	function sonix_get_wa_number() {
		$num = class_exists( 'SONIX_Settings' ) ? SONIX_Settings::get( 'whatsapp_number', '966548295936' ) : get_theme_mod( 'sonix_whatsapp_number', '966548295936' );
		$num = preg_replace( '/\D+/', '', (string) $num );
		return $num ? $num : '966548295936';
	}
}

if ( ! function_exists( 'sonix_get_products_page_url' ) ) {
	function sonix_get_products_page_url() {
		if ( function_exists( 'wc_get_page_permalink' ) ) {
			$shop = wc_get_page_permalink( 'shop' );
			if ( $shop ) {
				return $shop;
			}
		}
		return home_url( '/shop/' );
	}
}

if ( ! function_exists( 'sonix_get_app_page_url' ) ) {
	function sonix_get_app_page_url() {
		if ( class_exists( 'SONIX_Addons_Manager' ) ) {
			return SONIX_Addons_Manager::get_app_page_url();
		}
		return home_url( '/sonix-app/' );
	}
}

/**
 * Fallback creative product card renderer (strictly uses «إتمام الطلب» linking to product page, no cart button).
 *
 * @param WC_Product $product Product object.
 */
function sonix_core_render_product_card( $product ) {
	if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
		return;
	}

	if ( function_exists( 'sonix_render_creative_product_card' ) ) {
		sonix_render_creative_product_card( $product );
		return;
	}

	$theme_card = locate_template( 'template-parts/product-card.php' );
	if ( $theme_card ) {
		get_template_part( 'template-parts/product-card', null, array( 'product' => $product ) );
		return;
	}

	$id         = $product->get_id();
	$title      = $product->get_name();
	$link       = get_permalink( $id );
	$img        = get_the_post_thumbnail_url( $id, 'woocommerce_thumbnail' ) ?: sonix_core_asset_url( 'images/brands/sonix-logo.png' );
	$reg_price  = $product->get_regular_price();
	$sale_price = $product->get_sale_price();
	$price      = $product->get_price();
	$currency   = class_exists( 'SONIX_WhatsApp_Orders' ) ? SONIX_WhatsApp_Orders::get_currency_label() : 'ر.س';
	$cta_text   = sonix_get_option( 'card_cta_text', 'إتمام الطلب' );

	$disc_pct = 0;
	if ( $product->is_on_sale() && (float) $reg_price > 0 && (float) $sale_price > 0 && (float) $sale_price < (float) $reg_price ) {
		$disc_pct = (int) round( ( ( (float) $reg_price - (float) $sale_price ) / (float) $reg_price ) * 100 );
	}
	?>
	<div class="creative-prod-card" onclick="if(!event.target.closest('button, form, a, .downloader-code-pill')) { window.location.href='<?php echo esc_url( $link ); ?>'; }" style="cursor: pointer;">
		<div class="card-3d-glare" aria-hidden="true"></div>
		<a href="<?php echo esc_url( $link ); ?>" class="creative-prod-thumb" title="<?php echo esc_attr( $title ); ?>">
			<?php if ( $disc_pct > 0 ) : ?>
				<div class="creative-badge-tag"><?php echo esc_html( sprintf( 'وفر %d%%', $disc_pct ) ); ?></div>
			<?php endif; ?>
			<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy">
		</a>
		<div class="creative-prod-body">
			<a href="<?php echo esc_url( $link ); ?>" class="creative-prod-title"><?php echo esc_html( $title ); ?></a>
			<div class="creative-prod-price-row">
				<?php if ( $product->is_on_sale() && '' !== $reg_price && '' !== $sale_price ) : ?>
					<span class="prod-old-price"><?php echo esc_html( number_format( (float) $reg_price, 2, '.', '' ) ); ?> <span class="prod-currency"><?php echo esc_html( $currency ); ?></span></span>
					<span class="prod-current-price"><?php echo esc_html( number_format( (float) $sale_price, 2, '.', '' ) ); ?> <span class="prod-currency"><?php echo esc_html( $currency ); ?></span></span>
				<?php elseif ( '' !== (string) $price ) : ?>
					<span class="prod-current-price"><?php echo esc_html( number_format( (float) $price, 2, '.', '' ) ); ?> <span class="prod-currency"><?php echo esc_html( $currency ); ?></span></span>
				<?php endif; ?>
			</div>
		</div>
		<div class="leon-prod-bottom-bar" onclick="event.stopPropagation();">
			<a href="<?php echo esc_url( $link ); ?>" class="leon-buy-btn" title="<?php echo esc_attr( $cta_text ); ?>">
				<i class="fas fa-arrow-circle-left"></i> <span><?php echo esc_html( $cta_text ); ?></span>
			</a>
			<a href="<?php echo esc_url( $link ); ?>" class="leon-view-btn" title="<?php esc_attr_e( 'عرض التفاصيل', 'sonix-core' ); ?>">
				<i class="far fa-eye"></i>
			</a>
		</div>
	</div>
	<?php
}

/**
 * Register SONIX Core assets & Elementor widget dependency aliases reliably.
 */
function sonix_core_register_assets() {
	$base_dep = wp_style_is( 'sonix-base', 'registered' ) ? array( 'sonix-base' ) : array();

	wp_register_style( 'sonix-whatsapp-order', SONIX_CORE_URL . 'assets/css/whatsapp-order.css', $base_dep, SONIX_CORE_VERSION );
	wp_register_script( 'sonix-whatsapp-order', SONIX_CORE_URL . 'assets/js/whatsapp-order.js', array( 'jquery' ), SONIX_CORE_VERSION, true );
	wp_register_style( 'sonix-addons-section', SONIX_CORE_URL . 'assets/css/addons-section.css', $base_dep, SONIX_CORE_VERSION );

	// Register alias handles used by custom Elementor widgets so dependencies always resolve.
	$theme_uri = get_template_directory_uri();
	if ( ! wp_style_is( 'sonix-page-home', 'registered' ) ) {
		wp_register_style( 'sonix-page-home', $theme_uri . '/assets/css/pages/home.css', $base_dep, SONIX_CORE_VERSION );
	}
	if ( ! wp_style_is( 'sonix-page-categories', 'registered' ) ) {
		wp_register_style( 'sonix-page-categories', $theme_uri . '/assets/css/pages/categories.css', $base_dep, SONIX_CORE_VERSION );
	}
	if ( ! wp_style_is( 'sonix-page-offers', 'registered' ) ) {
		wp_register_style( 'sonix-page-offers', $theme_uri . '/assets/css/pages/offers.css', $base_dep, SONIX_CORE_VERSION );
	}
	if ( ! wp_style_is( 'sonix-page-about', 'registered' ) ) {
		wp_register_style( 'sonix-page-about', $theme_uri . '/assets/css/pages/about.css', $base_dep, SONIX_CORE_VERSION );
	}
	if ( ! wp_style_is( 'sonix-page-contact', 'registered' ) ) {
		wp_register_style( 'sonix-page-contact', $theme_uri . '/assets/css/pages/contact.css', $base_dep, SONIX_CORE_VERSION );
	}
	if ( ! wp_style_is( 'sonix-page-activation-guide', 'registered' ) ) {
		wp_register_style( 'sonix-page-activation-guide', $theme_uri . '/assets/css/pages/activation-guide.css', $base_dep, SONIX_CORE_VERSION );
	}

	if ( ! wp_script_is( 'sonix-home-js', 'registered' ) ) {
		if ( wp_script_is( 'sonix-home', 'registered' ) ) {
			wp_register_script( 'sonix-home-js', false, array( 'sonix-home' ), SONIX_CORE_VERSION, true );
		} else {
			$home_deps = wp_script_is( 'sonix-ui', 'registered' ) ? array( 'jquery', 'sonix-ui' ) : array( 'jquery' );
			wp_register_script( 'sonix-home-js', $theme_uri . '/assets/js/home.js', $home_deps, SONIX_CORE_VERSION, true );
		}
	}
	if ( ! wp_script_is( 'sonix-offers-js', 'registered' ) ) {
		if ( wp_script_is( 'sonix-offers', 'registered' ) ) {
			wp_register_script( 'sonix-offers-js', false, array( 'sonix-offers' ), SONIX_CORE_VERSION, true );
		} else {
			wp_register_script( 'sonix-offers-js', $theme_uri . '/assets/js/offers.js', array(), SONIX_CORE_VERSION, true );
		}
	}
	if ( ! wp_script_is( 'sonix-store-ui', 'registered' ) ) {
		if ( wp_script_is( 'sonix-ui', 'registered' ) ) {
			wp_register_script( 'sonix-store-ui', false, array( 'sonix-ui' ), SONIX_CORE_VERSION, true );
		} else {
			wp_register_script( 'sonix-store-ui', $theme_uri . '/assets/js/store-ui.js', array(), SONIX_CORE_VERSION, true );
		}
	}
	if ( ! wp_script_is( 'sonix-activation-guide-js', 'registered' ) ) {
		if ( wp_script_is( 'sonix-wp', 'registered' ) ) {
			wp_register_script( 'sonix-activation-guide-js', false, array( 'sonix-wp' ), SONIX_CORE_VERSION, true );
		} else {
			wp_register_script( 'sonix-activation-guide-js', $theme_uri . '/assets/js/sonix-wp.js', array( 'jquery' ), SONIX_CORE_VERSION, true );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'sonix_core_register_assets', 15 );
add_action( 'elementor/frontend/after_register_scripts', 'sonix_core_register_assets', 15 );
add_action( 'elementor/frontend/after_register_styles', 'sonix_core_register_assets', 15 );

/**
 * Ensure custom SONIX widget styles and scripts are available in Elementor Preview
 * so drag-and-drop widget additions render immediately inside the Editor iframe.
 */
function sonix_core_enqueue_preview_styles() {
	sonix_core_register_assets();
	wp_enqueue_style( 'sonix-page-home' );
	wp_enqueue_style( 'sonix-addons-section' );
	wp_enqueue_style( 'sonix-whatsapp-order' );
}
add_action( 'elementor/preview/enqueue_styles', 'sonix_core_enqueue_preview_styles' );

function sonix_core_enqueue_preview_scripts() {
	sonix_core_register_assets();
	wp_enqueue_script( 'sonix-store-ui' );
	wp_enqueue_script( 'sonix-home-js' );
	wp_enqueue_script( 'sonix-offers-js' );
	wp_enqueue_script( 'sonix-whatsapp-order' );
}
add_action( 'elementor/preview/enqueue_scripts', 'sonix_core_enqueue_preview_scripts' );

/**
 * Guarantee product_server taxonomy availability for Elementor widgets and importer
 * even when loaded independently of theme hooks or product importer plugin.
 */
function sonix_core_ensure_server_taxonomy() {
	if ( ! post_type_exists( 'product' ) || taxonomy_exists( 'product_server' ) ) {
		return;
	}
	register_taxonomy(
		'product_server',
		array( 'product' ),
		array(
			'hierarchical'      => true,
			'labels'            => array(
				'name'          => __( 'السيرفرات', 'sonix-core' ),
				'singular_name' => __( 'سيرفر', 'sonix-core' ),
				'menu_name'     => __( 'السيرفرات', 'sonix-core' ),
			),
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'query_var'         => true,
			'rewrite'           => array( 'slug' => 'server' ),
		)
	);
}
add_action( 'init', 'sonix_core_ensure_server_taxonomy', 12 );

require_once SONIX_CORE_PATH . 'includes/class-sonix-settings.php';
require_once SONIX_CORE_PATH . 'includes/class-sonix-cart-disabler.php';
require_once SONIX_CORE_PATH . 'includes/class-sonix-whatsapp-orders.php';
require_once SONIX_CORE_PATH . 'includes/class-sonix-addons-manager.php';
require_once SONIX_CORE_PATH . 'includes/class-sonix-elementor.php';
require_once SONIX_CORE_PATH . 'includes/class-sonix-importer.php';

function sonix_core_init() {
	SONIX_Settings::instance();
	SONIX_Cart_Disabler::instance();
	SONIX_WhatsApp_Orders::instance();
	SONIX_Addons_Manager::instance();
	SONIX_Elementor_Loader::instance();
	SONIX_Setup_Importer::instance();
}
add_action( 'plugins_loaded', 'sonix_core_init' );

function sonix_core_maybe_flush_elementor_cache() {
	$saved_ver = get_option( 'sonix_core_db_version', '' );
	if ( SONIX_CORE_VERSION !== $saved_ver ) {
		update_option( 'sonix_core_db_version', SONIX_CORE_VERSION );
		if ( class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance && \Elementor\Plugin::$instance->files_manager ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}
	}
}
add_action( 'elementor/init', 'sonix_core_maybe_flush_elementor_cache', 20 );

function sonix_core_activate() {
	delete_option( 'sonix_core_db_version' );
}
register_activation_hook( __FILE__, 'sonix_core_activate' );

