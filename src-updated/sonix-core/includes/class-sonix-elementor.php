<?php
/**
 * SONIX Elementor Category & Widgets Loader
 *
 * @package SONIX_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SONIX_Elementor_Loader {
	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'elementor/elements/categories_registered', array( $this, 'register_category' ) );
		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
	}

	public function register_category( $elements_manager ) {
		$elements_manager->add_category(
			'sonix-elements',
			array(
				'title' => __( 'عناصر متجر SONIX', 'sonix-core' ),
				'icon'  => 'fa fa-tv',
			)
		);
	}

	public function register_widgets( $widgets_manager ) {
		$widget_files = array(
			'widget-hero-banner.php'          => 'SONIX_Widget_Hero_Banner',
			'widget-marquee-bar.php'          => 'SONIX_Widget_Marquee_Bar',
			'widget-server-carousel-3d.php'   => 'SONIX_Widget_Server_Carousel_3D',
			'widget-server-products-grid.php' => 'SONIX_Widget_Server_Products_Grid',
			'widget-addons-section.php'       => 'SONIX_Widget_Addons_Section',
			'widget-product-order-box.php'    => 'SONIX_Widget_Product_Order_Box',
			'widget-how-to-buy.php'           => 'SONIX_Widget_How_To_Buy',
			'widget-stats-strip.php'          => 'SONIX_Widget_Stats_Strip',
			'widget-coverflow-showcase.php'   => 'SONIX_Widget_Coverflow_Showcase',
			'widget-testimonials.php'         => 'SONIX_Widget_Testimonials',
			'widget-faq-accordion.php'        => 'SONIX_Widget_Faq_Accordion',
			'widget-categories-grid.php'      => 'SONIX_Widget_Categories_Grid',
			'widget-offers-tabs.php'          => 'SONIX_Widget_Offers_Tabs',
			'widget-activation-guide.php'     => 'SONIX_Widget_Activation_Guide',
			'widget-about-sections.php'       => 'SONIX_Widget_About_Sections',
			'widget-contact-center.php'       => 'SONIX_Widget_Contact_Center',
		);

		foreach ( $widget_files as $file => $class_name ) {
			$path = SONIX_CORE_PATH . 'widgets/' . $file;
			if ( file_exists( $path ) ) {
				require_once $path;
				if ( class_exists( $class_name ) ) {
					$widgets_manager->register( new $class_name() );
				}
			}
		}
	}
}
