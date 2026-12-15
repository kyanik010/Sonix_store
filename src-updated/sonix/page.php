<?php
/**
 * Standard WordPress Page Template (supports WooCommerce Cart, Checkout, Account & Gutenberg pages)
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
		</section>

		<article id="post-<?php the_ID(); ?>" <?php post_class( 'sonix-page-content sonix-gutenberg-content' ); ?>>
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
