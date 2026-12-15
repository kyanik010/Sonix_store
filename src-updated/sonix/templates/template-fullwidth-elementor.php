<?php
/**
 * Template Name: عرض كامل لـ Elementor (SONIX)
 * Template Post Type: page
 *
 * Full-width edge-to-edge canvas preserving SONIX header and footer.
 *
 * @package SONIX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="sonix-elementor-fullwidth">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>
</div>
<?php
get_footer();
