<?php
/**
 * WooCommerce Shop, Category, Server & Product Archive Template
 *
 * @package SONIX
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

$shop_url       = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
$current_server = isset( $_GET['server'] ) ? sanitize_title( wp_unslash( $_GET['server'] ) ) : '';
$current_cat    = isset( $_GET['category'] ) ? sanitize_title( wp_unslash( $_GET['category'] ) ) : '';

if ( is_tax( 'product_server' ) ) {
	$queried        = get_queried_object();
	$current_server = $queried ? $queried->slug : $current_server;
}
if ( is_tax( 'product_cat' ) ) {
	$queried     = get_queried_object();
	$current_cat = $queried ? $queried->slug : $current_cat;
}

$servers = function_exists( 'sonix_get_servers' ) ? sonix_get_servers() : array();
$cats    = taxonomy_exists( 'product_cat' ) ? get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => false,
		'exclude'    => array( get_option( 'default_product_cat' ) ),
	)
) : array();
?>

<div class="sonix-page">
	<section class="sonix-page-hero">
		<?php if ( apply_filters( 'woocommerce_show_page_title', true ) ) : ?>
			<h1><?php woocommerce_page_title(); ?></h1>
		<?php endif; ?>

		<?php
		$term_obj = is_tax() ? get_queried_object() : null;
		if ( $term_obj && ! empty( $term_obj->description ) ) :
			?>
			<p><?php echo wp_kses_post( $term_obj->description ); ?></p>
		<?php else : ?>
			<p><?php esc_html_e( 'تصفح جميع باقات واشتراكات IPTV في متجر SONIX بتفعيل فوري وضمان شامل طوال مدة الاشتراك', 'sonix' ); ?></p>
		<?php endif; ?>
	</section>

	<?php if ( ! empty( $servers ) || ( ! is_wp_error( $cats ) && ! empty( $cats ) ) ) : ?>
		<nav class="sonix-filter-pills" aria-label="<?php esc_attr_e( 'تصفية الاشتراكات', 'sonix' ); ?>">
			<a href="<?php echo esc_url( $shop_url ); ?>"
				class="sonix-filter-pill <?php echo ( '' === $current_server && '' === $current_cat ) ? 'active' : ''; ?>">
				<i class="fas fa-th-large"></i>
				<span><?php esc_html_e( 'الكل', 'sonix' ); ?></span>
			</a>

			<?php
			foreach ( $servers as $srv ) :
				$srv_url = ! empty( $srv['url'] ) && ! is_wp_error( $srv['url'] ) ? $srv['url'] : add_query_arg( 'server', $srv['key'], $shop_url );
				?>
				<a href="<?php echo esc_url( $srv_url ); ?>"
					class="sonix-filter-pill <?php echo ( $current_server === $srv['key'] ) ? 'active' : ''; ?>">
					<i class="fas fa-server"></i>
					<span><?php echo esc_html( $srv['name'] ); ?></span>
				</a>
			<?php endforeach; ?>

			<?php
			if ( ! is_wp_error( $cats ) && ! empty( $cats ) ) :
				foreach ( $cats as $cat ) :
					$cat_url = get_term_link( $cat );
					if ( is_wp_error( $cat_url ) ) {
						$cat_url = add_query_arg( 'category', $cat->slug, $shop_url );
					}
					?>
					<a href="<?php echo esc_url( $cat_url ); ?>"
						class="sonix-filter-pill <?php echo ( $current_cat === $cat->slug ) ? 'active' : ''; ?>">
						<i class="fas fa-tv"></i>
						<span><?php echo esc_html( $cat->name ); ?></span>
					</a>
					<?php
				endforeach;
			endif;
			?>
		</nav>
	<?php endif; ?>

	<?php if ( woocommerce_product_loop() ) : ?>
		<div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:12px; margin-bottom:20px;">
			<?php do_action( 'woocommerce_before_shop_loop' ); ?>
		</div>

		<div class="server-products-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				wc_get_template_part( 'content', 'product' );
			endwhile;
			?>
		</div>

		<div class="sonix-wp-pagination" style="margin-top:32px; text-align:center;">
			<?php do_action( 'woocommerce_after_shop_loop' ); ?>
		</div>
	<?php else : ?>
		<div class="sonix-page-content" style="text-align:center; padding:44px 20px;">
			<?php do_action( 'woocommerce_no_products_found' ); ?>
			<a href="<?php echo esc_url( $shop_url ); ?>" class="btn-store btn-store-primary" style="margin-top:16px;">
				<i class="fas fa-tv"></i>
				<span><?php esc_html_e( 'عرض جميع الاشتراكات', 'sonix' ); ?></span>
			</a>
		</div>
	<?php endif; ?>
</div>

<?php
get_footer( 'shop' );
