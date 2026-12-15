<?php
/**
 * Search Results Template (supports WooCommerce product search & general WordPress search)
 *
 * @package SONIX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$search_query = get_search_query();
?>

<div class="sonix-page">
	<section class="sonix-page-hero">
		<h1>
			<?php
			echo esc_html(
				$search_query
					? sprintf( __( 'نتائج البحث عن: %s', 'sonix' ), $search_query )
					: __( 'نتائج البحث في متجر SONIX', 'sonix' )
			);
			?>
		</h1>
		<p><?php esc_html_e( 'استعرض الاشتراكات والصفحات المطابقة لبحثك', 'sonix' ); ?></p>
	</section>

	<?php if ( have_posts() ) : ?>
		<div class="server-products-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				if ( 'product' === get_post_type() && function_exists( 'wc_get_product' ) ) :
					$wc_prod = wc_get_product( get_the_ID() );
					if ( $wc_prod ) {
						get_template_part( 'template-parts/product-card', null, array( 'product' => $wc_prod ) );
					}
				else :
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'sonix-info-card' ); ?>>
						<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<div class="sonix-copy"><?php the_excerpt(); ?></div>
						<a href="<?php the_permalink(); ?>" class="btn-store btn-store-outline btn-store-sm" style="margin-top:10px;">
							<span><?php esc_html_e( 'فتح الصفحة', 'sonix' ); ?></span>
							<i class="fas fa-arrow-left"></i>
						</a>
					</article>
					<?php
				endif;
			endwhile;
			?>
		</div>

		<div class="sonix-wp-pagination" style="margin-top:28px; text-align:center;">
			<?php
			echo wp_kses_post(
				paginate_links(
					array(
						'prev_text' => '<i class="fas fa-chevron-right"></i>',
						'next_text' => '<i class="fas fa-chevron-left"></i>',
					)
				)
			);
			?>
		</div>
	<?php else : ?>
		<div class="sonix-page-content" style="text-align:center; padding:42px 24px;">
			<i class="fas fa-search" style="font-size:40px; color:var(--text-faint); margin-bottom:14px;"></i>
			<h2><?php esc_html_e( 'لم يتم العثور على نتائج مطابقة', 'sonix' ); ?></h2>
			<p style="margin-top:8px;"><?php esc_html_e( 'جرب البحث بكلمة أخرى أو تصفح جميع اشتراكات المتجر.', 'sonix' ); ?></p>
			<a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>" class="btn-store btn-store-primary" style="margin-top:18px;">
				<i class="fas fa-tv"></i>
				<span><?php esc_html_e( 'عرض جميع الاشتراكات', 'sonix' ); ?></span>
			</a>
		</div>
	<?php endif; ?>
</div>

<?php
get_footer();
