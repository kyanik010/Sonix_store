<?php
/**
 * Single Post Template
 *
 * @package SONIX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<div class="sonix-page">
		<section class="sonix-page-hero">
			<h1><?php the_title(); ?></h1>
			<p><?php echo esc_html( get_the_date() ); ?></p>
		</section>

		<article id="post-<?php the_ID(); ?>" <?php post_class( 'sonix-page-content sonix-gutenberg-content' ); ?>>
			<?php if ( has_post_thumbnail() ) : ?>
				<div style="margin-bottom:22px; text-align:center;">
					<?php the_post_thumbnail( 'large', array( 'style' => 'border-radius:14px; max-height:420px; width:auto;' ) ); ?>
				</div>
			<?php endif; ?>

			<?php
			the_content();

			wp_link_pages(
				array(
					'before' => '<div class="sonix-wp-pagination" style="margin-top:20px;">',
					'after'  => '</div>',
				)
			);
			?>
		</article>
	</div>
	<?php
endwhile;

get_footer();
