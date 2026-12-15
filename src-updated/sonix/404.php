<?php
/**
 * 404 Not Found Template
 *
 * @package SONIX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
?>

<div class="sonix-page">
	<section class="sonix-page-hero">
		<h1>404</h1>
		<p><?php esc_html_e( 'عذراً، الصفحة التي تبحث عنها غير موجودة أو تم نقلها.', 'sonix' ); ?></p>
	</section>

	<div class="sonix-page-content" style="text-align:center; padding:44px 24px;">
		<i class="fas fa-compass" style="font-size:46px; color:var(--primary); margin-bottom:16px;"></i>
		<h2><?php esc_html_e( 'تصفح اشتراكات متجر SONIX', 'sonix' ); ?></h2>
		<p style="max-width:520px; margin:10px auto 22px;"><?php esc_html_e( 'يمكنك العودة للصفحة الرئيسية أو استعراض جميع السيرفرات والباقات المتاحة.', 'sonix' ); ?></p>
		<div style="display:flex; flex-wrap:wrap; gap:12px; justify-content:center;">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-store btn-store-primary">
				<i class="fas fa-home"></i>
				<span><?php esc_html_e( 'الصفحة الرئيسية', 'sonix' ); ?></span>
			</a>
			<a href="<?php echo esc_url( $shop_url ); ?>" class="btn-store btn-store-outline">
				<i class="fas fa-tv"></i>
				<span><?php esc_html_e( 'جميع الاشتراكات', 'sonix' ); ?></span>
			</a>
		</div>
	</div>
</div>

<?php
get_footer();
