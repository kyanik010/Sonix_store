<?php
/**
 * Idempotent WordPress Pages, Navigation Menus & Taxonomy Seeder
 * Creates core SONIX pages & menus safely on theme switch or manual run without duplicates.
 *
 * @package SONIX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Definition of all SONIX WordPress pages matching original static site routes.
 *
 * @return array
 */
function sonix_get_default_pages_spec() {
	return array(
		'home' => array(
			'title'    => 'الرئيسية',
			'slug'     => 'home',
			'template' => '',
			'content'  => '',
		),
		'categories' => array(
			'title'    => 'الأقسام والتصنيفات',
			'slug'     => 'categories',
			'template' => 'page-templates/template-categories.php',
			'content'  => '',
		),
		'offers' => array(
			'title'    => 'العروض والخصومات',
			'slug'     => 'offers',
			'template' => 'page-templates/template-offers.php',
			'content'  => '',
		),
		'about' => array(
			'title'    => 'من نحن',
			'slug'     => 'about',
			'template' => 'page-templates/template-about.php',
			'content'  => '',
		),
		'contact' => array(
			'title'    => 'تواصل معنا',
			'slug'     => 'contact',
			'template' => 'page-templates/template-contact.php',
			'content'  => '',
		),
		'faq' => array(
			'title'    => 'الأسئلة الشائعة',
			'slug'     => 'faq',
			'template' => 'page-templates/template-faq.php',
			'content'  => '',
		),
		'activation-guide' => array(
			'title'    => 'دليل التفعيل',
			'slug'     => 'activation-guide',
			'template' => 'page-templates/template-activation-guide.php',
			'content'  => '',
		),
		'important-links' => array(
			'title'    => 'روابط تهمك',
			'slug'     => 'important-links',
			'template' => 'page-templates/template-important-links.php',
			'content'  => '',
		),
	);
}

/**
 * Create/verify SONIX pages, menus, and static front page idempotently.
 *
 * @return array Summary counts.
 */
function sonix_run_initial_setup() {
	$summary = array(
		'pages_created' => 0,
		'pages_matched' => 0,
		'menus_created' => 0,
	);

	$spec     = sonix_get_default_pages_spec();
	$page_ids = array();

	foreach ( $spec as $key => $item ) {
		$existing = get_page_by_path( $item['slug'] );
		if ( $existing ) {
			$page_id = $existing->ID;
			$summary['pages_matched']++;
		} else {
			$page_id = wp_insert_post(
				array(
					'post_title'   => $item['title'],
					'post_name'    => $item['slug'],
					'post_content' => $item['content'],
					'post_status'  => 'publish',
					'post_type'    => 'page',
				)
			);
			if ( ! is_wp_error( $page_id ) && $page_id ) {
				$summary['pages_created']++;
			}
		}

		if ( ! is_wp_error( $page_id ) && $page_id ) {
			if ( ! empty( $item['template'] ) ) {
				update_post_meta( $page_id, '_wp_page_template', $item['template'] );
			}
			$page_ids[ $key ] = (int) $page_id;
		}
	}

	// Set Front Page if not configured
	if ( ! empty( $page_ids['home'] ) && 'page' !== get_option( 'show_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_ids['home'] );
	}

	// Ensure navigation menus exist cleanly (without overwriting customized menus)
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$shop_url  = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
	$guide_url = ! empty( $page_ids['activation-guide'] ) ? get_permalink( $page_ids['activation-guide'] ) : home_url( '/activation-guide/' );

	// 1. Primary Menu
	if ( empty( $locations['primary'] ) ) {
		$menu_name = 'القائمة الرئيسية - SONIX';
		$menu_obj  = wp_get_nav_menu_object( $menu_name );
		if ( ! $menu_obj ) {
			$menu_id = wp_create_nav_menu( $menu_name );
			if ( ! is_wp_error( $menu_id ) ) {
				$summary['menus_created']++;
				$primary_items = array(
					array( 'title' => 'الرئيسية', 'url' => home_url( '/' ) ),
					array( 'title' => 'جميع الاشتراكات', 'url' => $shop_url ),
					array( 'title' => 'الأقسام والتصنيفات', 'url' => get_permalink( $page_ids['categories'] ?? 0 ) ?: home_url( '/categories/' ) ),
					array( 'title' => 'العروض والخصومات', 'url' => get_permalink( $page_ids['offers'] ?? 0 ) ?: home_url( '/offers/' ) ),
					array( 'title' => 'دليل التفعيل', 'url' => $guide_url ),
					array( 'title' => 'من نحن', 'url' => get_permalink( $page_ids['about'] ?? 0 ) ?: home_url( '/about/' ) ),
					array( 'title' => 'الأسئلة الشائعة', 'url' => get_permalink( $page_ids['faq'] ?? 0 ) ?: home_url( '/faq/' ) ),
					array( 'title' => 'تواصل معنا', 'url' => get_permalink( $page_ids['contact'] ?? 0 ) ?: home_url( '/contact/' ) ),
				);
				foreach ( $primary_items as $m_item ) {
					wp_update_nav_menu_item(
						$menu_id,
						0,
						array(
							'menu-item-title'  => $m_item['title'],
							'menu-item-url'    => $m_item['url'],
							'menu-item-status' => 'publish',
							'menu-item-type'   => 'custom',
						)
					);
				}
				$locations['primary'] = $menu_id;
			}
		} else {
			$locations['primary'] = $menu_obj->term_id;
		}
	}

	// 2. Footer Quick Links
	if ( empty( $locations['footer_quick'] ) ) {
		$menu_name = 'فوتر — روابط سريعة';
		$menu_obj  = wp_get_nav_menu_object( $menu_name );
		if ( ! $menu_obj ) {
			$menu_id = wp_create_nav_menu( $menu_name );
			if ( ! is_wp_error( $menu_id ) ) {
				$summary['menus_created']++;
				$quick_items = array(
					array( 'title' => 'الأقسام والتصنيفات', 'url' => get_permalink( $page_ids['categories'] ?? 0 ) ?: home_url( '/categories/' ) ),
					array( 'title' => 'العروض والخصومات', 'url' => get_permalink( $page_ids['offers'] ?? 0 ) ?: home_url( '/offers/' ) ),
					array( 'title' => 'من نحن', 'url' => get_permalink( $page_ids['about'] ?? 0 ) ?: home_url( '/about/' ) ),
				);
				foreach ( $quick_items as $m_item ) {
					wp_update_nav_menu_item(
						$menu_id,
						0,
						array(
							'menu-item-title'  => $m_item['title'],
							'menu-item-url'    => $m_item['url'],
							'menu-item-status' => 'publish',
							'menu-item-type'   => 'custom',
						)
					);
				}
				$locations['footer_quick'] = $menu_id;
			}
		} else {
			$locations['footer_quick'] = $menu_obj->term_id;
		}
	}

	// 3. Footer Important Guides
	if ( empty( $locations['footer_guides'] ) ) {
		$menu_name = 'فوتر — روابط تهمك';
		$menu_obj  = wp_get_nav_menu_object( $menu_name );
		if ( ! $menu_obj ) {
			$menu_id = wp_create_nav_menu( $menu_name );
			if ( ! is_wp_error( $menu_id ) ) {
				$summary['menus_created']++;
				$guide_items = array(
					array( 'title' => 'طريقة التفعيل للشاشات الاندرويد واجهزة الشاومي', 'url' => $guide_url . '#receiver' ),
					array( 'title' => 'طريقة التفعيل لشاشات LG وسامسونج', 'url' => $guide_url . '#lg-samsung' ),
					array( 'title' => 'طريقة التفعيل للايفون والايباد', 'url' => $guide_url . '#iphone-ipad' ),
					array( 'title' => 'برامج التشغيل لاجهزة APPLE TV وماك بوك', 'url' => $guide_url . '#apple-tv' ),
					array( 'title' => 'طريقة التفعيل لجوالات الاندرويد', 'url' => $guide_url . '#android-phone' ),
					array( 'title' => 'طريقة تشغيل الاشتراك على اجهزة البلايستيشن والاكس بوكس', 'url' => $guide_url . '#playstation' ),
				);
				foreach ( $guide_items as $m_item ) {
					wp_update_nav_menu_item(
						$menu_id,
						0,
						array(
							'menu-item-title'  => $m_item['title'],
							'menu-item-url'    => $m_item['url'],
							'menu-item-status' => 'publish',
							'menu-item-type'   => 'custom',
						)
					);
				}
				$locations['footer_guides'] = $menu_id;
			}
		} else {
			$locations['footer_guides'] = $menu_obj->term_id;
		}
	}

	set_theme_mod( 'nav_menu_locations', $locations );
	flush_rewrite_rules();

	return $summary;
}
add_action( 'after_switch_theme', 'sonix_run_initial_setup' );

/**
 * Add Appearance -> إعداد صفحات SONIX page for one-click re-verification.
 */
function sonix_register_setup_admin_page() {
	add_theme_page(
		__( 'إعداد صفحات وقوائم SONIX', 'sonix' ),
		__( 'إعداد صفحات SONIX', 'sonix' ),
		'manage_options',
		'sonix-theme-setup',
		'sonix_render_setup_admin_page'
	);
}
add_action( 'admin_menu', 'sonix_register_setup_admin_page' );

function sonix_render_setup_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$result = null;
	if ( isset( $_POST['sonix_run_setup_submit'] ) ) {
		check_admin_referer( 'sonix_setup_pages_action', 'sonix_setup_nonce' );
		$result = sonix_run_initial_setup();
	}
	?>
	<div class="wrap" dir="rtl">
		<h1><?php esc_html_e( 'إعداد صفحات وقوائم قالب SONIX', 'sonix' ); ?></h1>
		<p><?php esc_html_e( 'تتيح لك هذه الأداة إنشاء صفحات المتجر الأساسية وتعيين قوالبها وربط القوائم بشكل آمن ودون تكرار.', 'sonix' ); ?></p>

		<?php if ( is_array( $result ) ) : ?>
			<div class="notice notice-success is-dismissible">
				<p>
					<?php
					echo esc_html(
						sprintf(
							__( 'تمت العملية بنجاح: تم إنشاء %d صفحة، ومطابقة %d صفحة موجودة، وإنشاء %d قائمة.', 'sonix' ),
							$result['pages_created'],
							$result['pages_matched'],
							$result['menus_created']
						)
					);
					?>
				</p>
			</div>
		<?php endif; ?>

		<form method="post">
			<?php wp_nonce_field( 'sonix_setup_pages_action', 'sonix_setup_nonce' ); ?>
			<?php submit_button( __( 'إنشاء / التحقق من صفحات وقوائم SONIX الآن', 'sonix' ), 'primary', 'sonix_run_setup_submit' ); ?>
		</form>
	</div>
	<?php
}
