<?php
/**
 * Theme Setup, Menus, Sidebars & Core Supports
 *
 * @package SONIX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'sonix_is_elementor_preview_or_edit' ) ) {
	/**
	 * Detect whether the current request is rendering inside Elementor Editor or Preview iframe.
	 *
	 * Inside Elementor Editor's preview iframe (`?elementor-preview=ID`), `$editor->is_edit_mode()`
	 * can return false while `$preview->is_preview_mode()` and `$_GET['elementor-preview']` are true.
	 * Checking all signals ensures `front-page.php` and page templates always output `the_content()`.
	 *
	 * @param int $post_id Optional post ID to check.
	 * @return bool
	 */
	function sonix_is_elementor_preview_or_edit( $post_id = 0 ) {
		$post_id = absint( $post_id );

		if ( isset( $_GET['elementor-preview'] ) && is_user_logged_in() ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$preview_id = absint( wp_unslash( $_GET['elementor-preview'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$can_edit   = $post_id > 0 ? current_user_can( 'edit_post', $post_id ) : ( current_user_can( 'edit_pages' ) || current_user_can( 'edit_posts' ) );
			if ( $can_edit && ( 0 === $post_id || 0 === $preview_id || $preview_id === $post_id ) ) {
				return true;
			}
		}

		if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance ) && \Elementor\Plugin::$instance ) {
			$el = \Elementor\Plugin::$instance;
			if ( isset( $el->editor ) && $el->editor && method_exists( $el->editor, 'is_edit_mode' ) ) {
				$is_edit = $post_id > 0 ? $el->editor->is_edit_mode( $post_id ) : $el->editor->is_edit_mode();
				if ( $is_edit ) {
					return true;
				}
			}
			if ( isset( $el->preview ) && $el->preview && method_exists( $el->preview, 'is_preview_mode' ) ) {
				$is_preview = $post_id > 0
					? ( $el->preview->is_preview_mode( $post_id ) || $el->preview->is_preview_mode() )
					: $el->preview->is_preview_mode();
				if ( $is_preview ) {
					return true;
				}
			}
		}

		return false;
	}
}

if ( ! function_exists( 'sonix_theme_setup' ) ) {
	function sonix_theme_setup() {
		load_theme_textdomain( 'sonix', SONIX_THEME_DIR . '/languages' );

		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'responsive-embeds' );

		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);

		add_theme_support(
			'custom-logo',
			array(
				'height'      => 100,
				'width'       => 340,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);

		add_theme_support(
			'woocommerce',
			array(
				'thumbnail_image_width' => 450,
				'single_image_width'    => 600,
				'product_grid'          => array(
					'default_rows'    => 4,
					'min_rows'        => 1,
					'default_columns' => 4,
					'min_columns'     => 2,
					'max_columns'     => 5,
				),
			)
		);
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );

		register_nav_menus(
			array(
				'primary'       => __( 'القائمة الرئيسية للمتجر', 'sonix' ),
				'footer_quick'  => __( 'فوتر — روابط سريعة', 'sonix' ),
				'footer_guides' => __( 'فوتر — روابط تهمك', 'sonix' ),
			)
		);
	}
}
add_action( 'after_setup_theme', 'sonix_theme_setup' );

/**
 * Register widget areas cleanly.
 */
function sonix_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'شريط جانبي للمتجر', 'sonix' ),
			'id'            => 'sonix-shop-sidebar',
			'description'   => __( 'ودجات اختيارية لصفحات المتجر والمدونة', 'sonix' ),
			'before_widget' => '<div id="%1$s" class="card-store widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'sonix_widgets_init' );

/**
 * Ensure RTL and theme attributes are properly applied to <html>.
 *
 * @param string $output Language attributes HTML.
 * @return string
 */
function sonix_language_attributes( $output ) {
	$default_theme = function_exists( 'sonix_get_option' )
		? sonix_get_option( 'default_theme', get_theme_mod( 'sonix_default_theme', 'official-white' ) )
		: get_theme_mod( 'sonix_default_theme', 'official-white' );
	if ( ! in_array( $default_theme, array( 'official-white', 'dark-luxury' ), true ) ) {
		$default_theme = 'official-white';
	}
	if ( false === strpos( $output, 'dir=' ) ) {
		$output .= ' dir="rtl"';
	}
	$output .= ' data-theme="' . esc_attr( $default_theme ) . '"';
	return $output;
}
add_filter( 'language_attributes', 'sonix_language_attributes' );

/**
 * Filter body classes for page contexts.
 *
 * @param array $classes Existing body classes.
 * @return array
 */
function sonix_body_classes( $classes ) {
	$classes[] = 'sonix-wp-theme';
	if ( is_rtl() ) {
		$classes[] = 'sonix-rtl';
	}
	return $classes;
}
add_filter( 'body_class', 'sonix_body_classes' );

/**
 * Helper to fetch a SONIX page URL by template or slug with safe fallback.
 *
 * @param string $slug          Page slug.
 * @param string $template_file Optional template relative path.
 * @return string
 */
function sonix_get_page_url( $slug, $template_file = '' ) {
	if ( $template_file ) {
		$pages = get_pages(
			array(
				'meta_key'    => '_wp_page_template',
				'meta_value'  => $template_file,
				'number'      => 1,
				'post_status' => 'publish',
			)
		);
		if ( ! empty( $pages ) ) {
			return get_permalink( $pages[0]->ID );
		}
	}

	$page = get_page_by_path( $slug );
	if ( $page && 'publish' === $page->post_status ) {
		return get_permalink( $page->ID );
	}

	if ( 'products' === $slug && function_exists( 'wc_get_page_permalink' ) ) {
		$shop_url = wc_get_page_permalink( 'shop' );
		if ( $shop_url ) {
			return $shop_url;
		}
	}

	return home_url( '/' . trim( $slug, '/' ) . '/' );
}

if ( ! function_exists( 'sonix_get_products_page_url' ) ) {
	/**
	 * Resolve WooCommerce Shop / Products archive permalink with safe fallback.
	 *
	 * @return string
	 */
	function sonix_get_products_page_url() {
		if ( function_exists( 'wc_get_page_permalink' ) ) {
			$shop_url = wc_get_page_permalink( 'shop' );
			if ( $shop_url ) {
				return $shop_url;
			}
		}
		return home_url( '/shop/' );
	}
}

/**
 * Resolve brand logo URL (WordPress custom logo or default theme asset).
 *
 * @return string
 */
function sonix_get_logo_url() {
	$custom_logo_id = get_theme_mod( 'custom_logo' );
	if ( $custom_logo_id ) {
		$image = wp_get_attachment_image_src( $custom_logo_id, 'full' );
		if ( ! empty( $image[0] ) ) {
			return $image[0];
		}
	}
	return SONIX_THEME_URI . '/assets/images/brands/sonix-logo.png';
}

/**
 * Clean WhatsApp link helper (used strictly for customer support / inquiry links).
 *
 * @param string $message Optional prefilled message.
 * @return string
 */
function sonix_get_whatsapp_url( $message = '' ) {
	$raw_num = function_exists( 'sonix_get_wa_number' ) ? sonix_get_wa_number() : get_theme_mod( 'sonix_whatsapp_number', '966548295936' );
	$number  = preg_replace( '/\D+/', '', (string) $raw_num );
	if ( empty( $number ) ) {
		$number = '966548295936';
	}
	$url = 'https://wa.me/' . $number;
	if ( '' !== $message ) {
		$url .= '?text=' . rawurlencode( $message );
	}
	return $url;
}
