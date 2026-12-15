<?php
/**
 * Standard Archive Template
 *
 * @package SONIX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="sonix-page">
	<section class="sonix-page-hero">
		<h1><?php echo wp_kses_post( get_the_archive_title() ); ?></h1>
		<?php if ( get_the_archive_description() ) : ?>
			<p><?php echo wp_kses_post( get_the_archive_description() ); ?></p>
		<?php endif; ?>
	</section>

	<?php if ( have_posts() ) : ?>
		<div class="sonix-page-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'sonix-info-card' ); ?>>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<div class="sonix-copy"><?php the_excerpt(); ?></div>
					<a href="<?php the_permalink(); ?>" class="btn-store btn-store-outline btn-store-sm" style="margin-top:12px;">
						<span><?php esc_html_e( 'عرض التفاصيل', 'sonix' ); ?></span>
						<i class="fas fa-arrow-left"></i>
					</a>
				</article>
				<?php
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
		<div class="sonix-page-content" style="text-align:center;">
			<p><?php esc_html_e( 'لا توجد عناصر في هذا الأرشيف حالياً.', 'sonix' ); ?></p>
		</div>
	<?php endif; ?>
</div>

<?php
get_footer();
