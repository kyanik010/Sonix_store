<?php
/**
 * The header for SONIX WordPress Theme
 *
 * @package SONIX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$logo_url    = sonix_get_logo_url();
$site_name   = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'SONIX';
$shop_url    = function_exists( 'sonix_get_products_page_url' ) ? sonix_get_products_page_url() : ( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) );
$search_term = get_search_query();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="theme-color" content="#0f1b2d">
	<link rel="icon" type="image/png" href="<?php echo esc_url( SONIX_THEME_URI . '/assets/images/brands/sonix-icon.png' ); ?>">
	<link rel="shortcut icon" type="image/x-icon" href="<?php echo esc_url( SONIX_THEME_URI . '/assets/icons/favicon.ico' ); ?>">
	<link rel="apple-touch-icon" href="<?php echo esc_url( SONIX_THEME_URI . '/assets/images/brands/sonix-icon.png' ); ?>">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

	<header class="store-navbar" id="mainNavbar">
		<div class="container">
			<div class="nav-wrapper">

				<div class="nav-side-right">
					<button type="button" class="nav-hamburger-toggle-btn" id="navHamburgerBtn" onclick="openMobileDrawer()" aria-label="<?php esc_attr_e( 'فتح القائمة', 'sonix' ); ?>" title="<?php esc_attr_e( 'القائمة', 'sonix' ); ?>">
						<span class="hamburger-line"></span>
						<span class="hamburger-line"></span>
						<span class="hamburger-line"></span>
					</button>

					<button type="button" class="nav-search-toggle-btn" id="navSearchToggleBtn" onclick="toggleNavSearch()" title="<?php esc_attr_e( 'البحث', 'sonix' ); ?>" aria-label="<?php esc_attr_e( 'البحث', 'sonix' ); ?>">
						<i class="fas fa-search"></i>
					</button>
				</div>

				<div class="nav-center-side">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="store-brand" title="<?php echo esc_attr( $site_name . ' - الرئيسية' ); ?>">
						<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $site_name ); ?>" class="brand-main-logo">
					</a>
				</div>

				<div class="nav-side-left">
					<button type="button" class="theme-btn" onclick="toggleQuickTheme()" title="<?php esc_attr_e( 'تبديل المظهر', 'sonix' ); ?>" aria-label="<?php esc_attr_e( 'تبديل المظهر', 'sonix' ); ?>">
						<i class="fas fa-adjust"></i>
					</button>
				</div>

			</div>

			<div class="nav-search-dropdown-bar" id="navSearchDropdown">
				<div class="container">
					<form action="<?php echo esc_url( home_url( '/' ) ); ?>" method="GET" class="dropdown-search-form">
						<input type="hidden" name="post_type" value="product">
						<div class="dropdown-search-input-wrap">
							<button type="submit" class="dropdown-search-submit" title="<?php esc_attr_e( 'بحث', 'sonix' ); ?>">
								<i class="fas fa-search"></i>
							</button>
							<input type="text" name="s" value="<?php echo esc_attr( $search_term ); ?>" class="dropdown-search-input"
								placeholder="<?php esc_attr_e( 'ابحث عن اشتراك أو سيرفر...', 'sonix' ); ?>" autocomplete="off" id="dropdownNavSearchInput">
						</div>
						<button type="button" class="dropdown-search-close" onclick="toggleNavSearch(false)" title="<?php esc_attr_e( 'إغلاق', 'sonix' ); ?>">
							<i class="fas fa-times"></i>
						</button>
					</form>
				</div>
			</div>
		</div>
	</header>

	<nav class="sub-nav" aria-label="<?php esc_attr_e( 'التنقل الرئيسي', 'sonix' ); ?>">
		<div class="container">
			<div class="sub-nav-menu">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'sonix-sub-nav-list',
							'depth'          => 1,
							'fallback_cb'    => false,
						)
					);
				} else {
					?>
					<ul class="sonix-sub-nav-list">
						<li class="<?php echo is_front_page() ? 'current-menu-item' : ''; ?>"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'الرئيسية', 'sonix' ); ?></a></li>
						<li class="<?php echo ( function_exists( 'is_shop' ) && is_shop() ) ? 'current-menu-item' : ''; ?>"><a href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'جميع الاشتراكات', 'sonix' ); ?></a></li>
						<li><a href="<?php echo esc_url( sonix_get_page_url( 'categories', 'page-templates/template-categories.php' ) ); ?>"><?php esc_html_e( 'الأقسام والتصنيفات', 'sonix' ); ?></a></li>
						<li><a href="<?php echo esc_url( sonix_get_page_url( 'offers', 'page-templates/template-offers.php' ) ); ?>"><?php esc_html_e( 'العروض والخصومات', 'sonix' ); ?></a></li>
						<li><a href="<?php echo esc_url( sonix_get_page_url( 'activation-guide', 'page-templates/template-activation-guide.php' ) ); ?>"><?php esc_html_e( 'دليل التفعيل', 'sonix' ); ?></a></li>
						<li><a href="<?php echo esc_url( sonix_get_page_url( 'about', 'page-templates/template-about.php' ) ); ?>"><?php esc_html_e( 'من نحن', 'sonix' ); ?></a></li>
						<li><a href="<?php echo esc_url( sonix_get_page_url( 'faq', 'page-templates/template-faq.php' ) ); ?>"><?php esc_html_e( 'الأسئلة الشائعة', 'sonix' ); ?></a></li>
						<li><a href="<?php echo esc_url( sonix_get_page_url( 'contact', 'page-templates/template-contact.php' ) ); ?>"><?php esc_html_e( 'تواصل معنا', 'sonix' ); ?></a></li>
					</ul>
					<?php
				}
				?>
			</div>
		</div>
	</nav>

	<!-- Mobile Slide Menu Drawer -->
	<div class="sonix-mobile-drawer-overlay" id="mobileMenuOverlay" onclick="closeMobileDrawer()"></div>
	<aside class="sonix-mobile-drawer" id="mobileMenuDrawer" aria-label="<?php esc_attr_e( 'قائمة الجوال', 'sonix' ); ?>">
		<div class="mobile-drawer-header">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="store-brand">
				<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $site_name ); ?>" style="height:46px; width:auto;">
			</a>
			<button type="button" class="cart-drawer-close" onclick="closeMobileDrawer()" title="<?php esc_attr_e( 'إغلاق', 'sonix' ); ?>">
				<i class="fas fa-times"></i>
			</button>
		</div>
		<div class="mobile-drawer-body">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'sonix-mobile-menu-list',
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
			} else {
				?>
				<ul class="sonix-mobile-menu-list">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'الرئيسية', 'sonix' ); ?></a></li>
					<li><a href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'جميع الاشتراكات', 'sonix' ); ?></a></li>
					<li><a href="<?php echo esc_url( sonix_get_page_url( 'categories', 'page-templates/template-categories.php' ) ); ?>"><?php esc_html_e( 'الأقسام والتصنيفات', 'sonix' ); ?></a></li>
					<li><a href="<?php echo esc_url( sonix_get_page_url( 'offers', 'page-templates/template-offers.php' ) ); ?>"><?php esc_html_e( 'العروض والخصومات', 'sonix' ); ?></a></li>
					<li><a href="<?php echo esc_url( sonix_get_page_url( 'activation-guide', 'page-templates/template-activation-guide.php' ) ); ?>"><?php esc_html_e( 'دليل التفعيل', 'sonix' ); ?></a></li>
					<li><a href="<?php echo esc_url( sonix_get_page_url( 'about', 'page-templates/template-about.php' ) ); ?>"><?php esc_html_e( 'من نحن', 'sonix' ); ?></a></li>
					<li><a href="<?php echo esc_url( sonix_get_page_url( 'faq', 'page-templates/template-faq.php' ) ); ?>"><?php esc_html_e( 'الأسئلة الشائعة', 'sonix' ); ?></a></li>
					<li><a href="<?php echo esc_url( sonix_get_page_url( 'contact', 'page-templates/template-contact.php' ) ); ?>"><?php esc_html_e( 'تواصل معنا', 'sonix' ); ?></a></li>
				</ul>
				<?php
			}
			?>
			<div class="mobile-drawer-tools">
				<button type="button" class="btn-store btn-store-secondary" onclick="toggleQuickTheme()">
					<i class="fas fa-adjust"></i>
					<span id="drawerThemeLabel"><?php esc_html_e( 'تبديل المظهر', 'sonix' ); ?></span>
				</button>
			</div>
		</div>
	</aside>

	<main>
		<?php
		$is_el_preview = function_exists( 'sonix_is_elementor_preview_or_edit' ) && sonix_is_elementor_preview_or_edit();
		if ( ! $is_el_preview && function_exists( 'wc_print_notices' ) ) :
			?>
			<div class="container">
				<div class="flash-alerts" id="flashAlerts">
					<?php wc_print_notices(); ?>
				</div>
			</div>
		<?php endif; ?>
