<?php
/**
 * WooCommerce Integration, Product Server Taxonomy & AJAX Cart Fragments
 *
 * @package SONIX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register custom taxonomy 'product_server' for IPTV servers (neo, vulture, 4klike, falcon, xline).
 */
function sonix_register_server_taxonomy() {
	if ( ! post_type_exists( 'product' ) ) {
		return;
	}

	$labels = array(
		'name'              => __( 'السيرفرات', 'sonix' ),
		'singular_name'     => __( 'سيرفر', 'sonix' ),
		'search_items'      => __( 'بحث في السيرفرات', 'sonix' ),
		'all_items'         => __( 'جميع السيرفرات', 'sonix' ),
		'edit_item'         => __( 'تعديل السيرفر', 'sonix' ),
		'update_item'       => __( 'تحديث السيرفر', 'sonix' ),
		'add_new_item'      => __( 'إضافة سيرفر جديد', 'sonix' ),
		'new_item_name'     => __( 'اسم السيرفر الجديد', 'sonix' ),
		'menu_name'         => __( 'السيرفرات', 'sonix' ),
	);

	register_taxonomy(
		'product_server',
		array( 'product' ),
		array(
			'hierarchical'      => true,
			'labels'            => $labels,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'query_var'         => true,
			'rewrite'           => array( 'slug' => 'server' ),
		)
	);
}
add_action( 'init', 'sonix_register_server_taxonomy', 15 );

/**
 * Default server definitions mirroring original project data.
 *
 * @return array
 */
function sonix_get_default_servers() {
	return array(
		'neo'     => array(
			'name'         => 'اشتراك sonix',
			'home_title'   => 'اشتراك SONIX',
			'tagline'      => 'بث مستقر وجودة 4K ⚡',
			'home_sub'     => 'الجودة عالية 4K حقيقي وثبات فائق',
			'description'  => 'اشتراك sonix بجودة عالية وثبات فائق على الأجهزة المختلفة',
			'logo'         => SONIX_THEME_URI . '/assets/images/brands/neo-logo.png',
			'order'        => 1,
		),
		'vulture' => array(
			'name'         => 'اشتراك فولتشر',
			'home_title'   => 'اشتراك فولتشر',
			'tagline'      => 'بث مستقر وجودة 4K ⚡',
			'home_sub'     => 'بث مستقر وجودة 4K ⚡',
			'description'  => 'اشتراك فولتشر عالي الثبات والجودة، يضم آلاف القنوات المباشرة ومكتبة ضخمة من الأفلام والمسلسلات مع تفعيل فوري وضمان شامل.',
			'logo'         => SONIX_THEME_URI . '/assets/images/brands/vulture-logo.png',
			'order'        => 2,
		),
		'4klike'  => array(
			'name'         => 'اشتراك 4KLike',
			'home_title'   => 'اشتراك 4KLike',
			'tagline'      => 'الباقة الاقتصادية ثبات فائق وجودة عالية',
			'home_sub'     => 'الباقة الاقتصادية ثبات فائق وجودة عالية',
			'description'  => 'الباقة الاقتصادية بثبات فائق وجودة عالية على جميع الأجهزة.',
			'logo'         => SONIX_THEME_URI . '/assets/images/brands/4klike-logo.png',
			'order'        => 3,
		),
		'falcon'  => array(
			'name'         => 'اشتراك فالكون',
			'home_title'   => 'اشتراك فالكون',
			'tagline'      => 'بث مستقر وجودة 4K ⚡',
			'home_sub'     => 'بث مستقر وجودة 4K ⚡',
			'description'  => 'سيرفر عالي الثبات والجودة، يضم آلاف القنوات المباشرة ومكتبة ضخمة من الأفلام والمسلسلات 4K / FHD.',
			'logo'         => SONIX_THEME_URI . '/assets/images/brands/falcon-logo.png',
			'order'        => 4,
		),
		'xline'   => array(
			'name'         => 'اشتراك Xline',
			'home_title'   => 'اشتراك Xline',
			'tagline'      => 'الجودة عالية 4K حقيقي وثبات فائق',
			'home_sub'     => 'الجودة عالية 4K حقيقي وثبات فائق',
			'description'  => 'سيرفر Xline للبث المباشر بجودة عالية وثبات فائق',
			'logo'         => SONIX_THEME_URI . '/assets/images/brands/xline-logo.png',
			'order'        => 5,
		),
	);
}

/**
 * Retrieve ordered servers from taxonomy or default fallback metadata.
 *
 * @return array
 */
function sonix_get_servers() {
	$defaults = sonix_get_default_servers();
	$terms    = taxonomy_exists( 'product_server' ) ? get_terms(
		array(
			'taxonomy'   => 'product_server',
			'hide_empty' => false,
		)
	) : array();

	$items = array();
	if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
		foreach ( $terms as $term ) {
			$slug    = $term->slug;
			$def     = isset( $defaults[ $slug ] ) ? $defaults[ $slug ] : array();
			$logo_id = absint( get_term_meta( $term->term_id, '_sonix_server_logo_id', true ) );
			$logo    = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : '';
			if ( ! $logo ) {
				$logo = get_term_meta( $term->term_id, '_sonix_server_logo_url', true );
			}
			if ( ! $logo ) {
				$logo = ! empty( $def['logo'] ) ? $def['logo'] : SONIX_THEME_URI . '/assets/images/brands/sonix-logo.png';
			}

			$tagline  = get_term_meta( $term->term_id, '_sonix_server_tagline', true );
			$home_sub = get_term_meta( $term->term_id, '_sonix_server_home_sub', true );
			$order    = get_term_meta( $term->term_id, '_sonix_server_order', true );

			$items[] = array(
				'term_id'     => $term->term_id,
				'key'         => $slug,
				'name'        => $term->name,
				'home_title'  => ! empty( $def['home_title'] ) ? $def['home_title'] : $term->name,
				'tagline'     => $tagline ? $tagline : ( ! empty( $def['tagline'] ) ? $def['tagline'] : '' ),
				'home_sub'    => $home_sub ? $home_sub : ( ! empty( $def['home_sub'] ) ? $def['home_sub'] : $tagline ),
				'description' => $term->description ? $term->description : ( ! empty( $def['description'] ) ? $def['description'] : '' ),
				'logo'        => $logo,
				'url'         => get_term_link( $term ),
				'order'       => '' !== $order ? (int) $order : ( ! empty( $def['order'] ) ? (int) $def['order'] : 99 ),
			);
		}
		usort(
			$items,
			function ( $a, $b ) {
				return $a['order'] <=> $b['order'];
			}
		);
	}

	return $items;
}

/**
 * Filter WooCommerce shop query by ?server= and ?category= parameters for full link parity.
 *
 * @param WP_Query $q Main WP_Query instance.
 */
function sonix_filter_shop_query( $q ) {
	if ( is_admin() || ! $q->is_main_query() || ! function_exists( 'is_woocommerce' ) ) {
		return;
	}

	if ( is_shop() || is_product_taxonomy() ) {
		$tax_query = (array) $q->get( 'tax_query' );

		if ( ! empty( $_GET['server'] ) ) {
			$server_slug = sanitize_title( wp_unslash( $_GET['server'] ) );
			if ( taxonomy_exists( 'product_server' ) && $server_slug ) {
				$tax_query[] = array(
					'taxonomy' => 'product_server',
					'field'    => 'slug',
					'terms'    => $server_slug,
				);
			}
		}

		if ( ! empty( $_GET['category'] ) ) {
			$cat_slug = sanitize_title( wp_unslash( $_GET['category'] ) );
			if ( $cat_slug ) {
				$tax_query[] = array(
					'taxonomy' => 'product_cat',
					'field'    => 'slug',
					'terms'    => $cat_slug,
				);
			}
		}

		if ( ! empty( $tax_query ) ) {
			$tax_query['relation'] = 'AND';
			$q->set( 'tax_query', $tax_query );
		}

		$q->set( 'posts_per_page', 16 );
	}
}
add_action( 'pre_get_posts', 'sonix_filter_shop_query' );

if ( ! function_exists( 'sonix_render_creative_product_card' ) ) {
	/**
	 * Render reusable SONIX creative product card for a WooCommerce product.
	 *
	 * @param WC_Product $product Product object.
	 */
	function sonix_render_creative_product_card( $product ) {
		if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
			return;
		}
		get_template_part( 'template-parts/product-card', null, array( 'product' => $product ) );
	}
}

/**
 * Calculate discount percentage for a WooCommerce product.
 *
 * @param WC_Product $product Product object.
 * @return int
 */
function sonix_get_discount_percent( $product ) {
	if ( ! $product || ! is_a( $product, 'WC_Product' ) || ! $product->is_on_sale() ) {
		return 0;
	}
	$reg  = (float) $product->get_regular_price();
	$sale = (float) $product->get_sale_price();
	if ( $reg <= 0 || $sale <= 0 || $sale >= $reg ) {
		return 0;
	}
	return (int) round( ( ( $reg - $sale ) / $reg ) * 100 );
}

/**
 * Format price string cleanly for SONIX cards and detail views.
 *
 * @param float|string $amount Price value.
 * @return string
 */
function sonix_format_price_number( $amount ) {
	if ( '' === $amount || null === $amount ) {
		return '';
	}
	return number_format( (float) $amount, 2, '.', '' );
}

/**
 * Currency label helper (respects WooCommerce currency setting, defaults to ر.س for SAR).
 *
 * @return string
 */
function sonix_get_currency_label() {
	if ( function_exists( 'get_woocommerce_currency' ) && 'SAR' === get_woocommerce_currency() ) {
		return 'ر.س';
	}
	if ( function_exists( 'get_woocommerce_currency_symbol' ) ) {
		return wp_strip_all_tags( get_woocommerce_currency_symbol() );
	}
	return 'ر.س';
}

/**
 * Resolve product thumbnail URL cleanly with SONIX brand fallback.
 *
 * @param WC_Product $product Product object.
 * @return string
 */
function sonix_get_product_image_url( $product ) {
	$img_id = $product->get_image_id();
	if ( $img_id ) {
		$src = wp_get_attachment_image_url( $img_id, 'large' );
		if ( $src ) {
			return $src;
		}
	}
	return SONIX_THEME_URI . '/assets/images/brands/sonix-logo.png';
}

/**
 * Add Term Meta fields for product_server (Logo URL, Tagline, Sort Order).
 */
function sonix_server_add_form_fields() {
	?>
	<div class="form-field">
		<label for="sonix_server_tagline"><?php esc_html_e( 'الوصف المختصر (Tagline)', 'sonix' ); ?></label>
		<input type="text" name="sonix_server_tagline" id="sonix_server_tagline" value="">
	</div>
	<div class="form-field">
		<label for="sonix_server_logo_url"><?php esc_html_e( 'رابط شعار السيرفر', 'sonix' ); ?></label>
		<input type="url" name="sonix_server_logo_url" id="sonix_server_logo_url" value="">
	</div>
	<div class="form-field">
		<label for="sonix_server_order"><?php esc_html_e( 'ترتيب العرض', 'sonix' ); ?></label>
		<input type="number" name="sonix_server_order" id="sonix_server_order" value="10">
	</div>
	<?php
	wp_nonce_field( 'sonix_server_meta_save', 'sonix_server_meta_nonce' );
}
add_action( 'product_server_add_form_fields', 'sonix_server_add_form_fields' );

function sonix_server_edit_form_fields( $term ) {
	$tagline  = get_term_meta( $term->term_id, '_sonix_server_tagline', true );
	$logo_url = get_term_meta( $term->term_id, '_sonix_server_logo_url', true );
	$order    = get_term_meta( $term->term_id, '_sonix_server_order', true );
	?>
	<tr class="form-field">
		<th scope="row"><label for="sonix_server_tagline"><?php esc_html_e( 'الوصف المختصر (Tagline)', 'sonix' ); ?></label></th>
		<td><input type="text" name="sonix_server_tagline" id="sonix_server_tagline" value="<?php echo esc_attr( $tagline ); ?>"></td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="sonix_server_logo_url"><?php esc_html_e( 'رابط شعار السيرفر', 'sonix' ); ?></label></th>
		<td><input type="url" name="sonix_server_logo_url" id="sonix_server_logo_url" value="<?php echo esc_url( $logo_url ); ?>"></td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="sonix_server_order"><?php esc_html_e( 'ترتيب العرض', 'sonix' ); ?></label></th>
		<td>
			<input type="number" name="sonix_server_order" id="sonix_server_order" value="<?php echo esc_attr( '' !== $order ? $order : 10 ); ?>">
			<?php wp_nonce_field( 'sonix_server_meta_save', 'sonix_server_meta_nonce' ); ?>
		</td>
	</tr>
	<?php
}
add_action( 'product_server_edit_form_fields', 'sonix_server_edit_form_fields' );

function sonix_save_server_term_meta( $term_id ) {
	if ( ! isset( $_POST['sonix_server_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sonix_server_meta_nonce'] ) ), 'sonix_server_meta_save' ) ) {
		return;
	}
	if ( isset( $_POST['sonix_server_tagline'] ) ) {
		update_term_meta( $term_id, '_sonix_server_tagline', sanitize_text_field( wp_unslash( $_POST['sonix_server_tagline'] ) ) );
	}
	if ( isset( $_POST['sonix_server_logo_url'] ) ) {
		update_term_meta( $term_id, '_sonix_server_logo_url', esc_url_raw( wp_unslash( $_POST['sonix_server_logo_url'] ) ) );
	}
	if ( isset( $_POST['sonix_server_order'] ) ) {
		update_term_meta( $term_id, '_sonix_server_order', absint( $_POST['sonix_server_order'] ) );
	}
}
add_action( 'created_product_server', 'sonix_save_server_term_meta' );
add_action( 'edited_product_server', 'sonix_save_server_term_meta' );

/**
 * Product Meta Box in WordPress Admin for SONIX subscription fields.
 */
function sonix_add_product_metabox() {
	add_meta_box(
		'sonix_product_meta',
		__( 'بيانات باقة SONIX الإضافية', 'sonix' ),
		'sonix_render_product_metabox',
		'product',
		'normal',
		'default'
	);
}
add_action( 'add_meta_boxes', 'sonix_add_product_metabox' );

function sonix_render_product_metabox( $post ) {
	wp_nonce_field( 'sonix_product_meta_save', 'sonix_product_meta_nonce' );
	$subtitle     = get_post_meta( $post->ID, '_sonix_subtitle', true );
	$duration     = get_post_meta( $post->ID, '_sonix_duration', true );
	$sales_count  = get_post_meta( $post->ID, '_sonix_sales_count', true );
	$rating_avg   = get_post_meta( $post->ID, '_sonix_rating_avg', true );
	$rating_count = get_post_meta( $post->ID, '_sonix_rating_count', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="sonix_subtitle"><?php esc_html_e( 'العنوان الفرعي (Tagline)', 'sonix' ); ?></label></th>
			<td><input type="text" class="regular-text" id="sonix_subtitle" name="sonix_subtitle" value="<?php echo esc_attr( $subtitle ); ?>"></td>
		</tr>
		<tr>
			<th><label for="sonix_duration"><?php esc_html_e( 'مدة الاشتراك', 'sonix' ); ?></label></th>
			<td><input type="text" class="regular-text" id="sonix_duration" name="sonix_duration" value="<?php echo esc_attr( $duration ); ?>" placeholder="مثال: سنة كاملة"></td>
		</tr>
		<tr>
			<th><label for="sonix_sales_count"><?php esc_html_e( 'عدد مرات البيع المعروض', 'sonix' ); ?></label></th>
			<td><input type="number" id="sonix_sales_count" name="sonix_sales_count" value="<?php echo esc_attr( $sales_count ); ?>"></td>
		</tr>
		<tr>
			<th><label for="sonix_rating_avg"><?php esc_html_e( 'متوسط التقييم المعروض', 'sonix' ); ?></label></th>
			<td><input type="text" id="sonix_rating_avg" name="sonix_rating_avg" value="<?php echo esc_attr( $rating_avg ? $rating_avg : '4.97' ); ?>"></td>
		</tr>
		<tr>
			<th><label for="sonix_rating_count"><?php esc_html_e( 'عدد التقييمات المعروض', 'sonix' ); ?></label></th>
			<td><input type="number" id="sonix_rating_count" name="sonix_rating_count" value="<?php echo esc_attr( $rating_count ? $rating_count : '98' ); ?>"></td>
		</tr>
	</table>
	<?php
}

function sonix_save_product_metabox( $post_id ) {
	if ( ! isset( $_POST['sonix_product_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sonix_product_meta_nonce'] ) ), 'sonix_product_meta_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['sonix_subtitle'] ) ) {
		update_post_meta( $post_id, '_sonix_subtitle', sanitize_text_field( wp_unslash( $_POST['sonix_subtitle'] ) ) );
	}
	if ( isset( $_POST['sonix_duration'] ) ) {
		update_post_meta( $post_id, '_sonix_duration', sanitize_text_field( wp_unslash( $_POST['sonix_duration'] ) ) );
	}
	if ( isset( $_POST['sonix_sales_count'] ) ) {
		update_post_meta( $post_id, '_sonix_sales_count', absint( $_POST['sonix_sales_count'] ) );
	}
	if ( isset( $_POST['sonix_rating_avg'] ) ) {
		update_post_meta( $post_id, '_sonix_rating_avg', sanitize_text_field( wp_unslash( $_POST['sonix_rating_avg'] ) ) );
	}
	if ( isset( $_POST['sonix_rating_count'] ) ) {
		update_post_meta( $post_id, '_sonix_rating_count', absint( $_POST['sonix_rating_count'] ) );
	}
}
add_action( 'save_post_product', 'sonix_save_product_metabox' );

/**
 * Remove default WooCommerce wrappers & sidebar so SONIX templates control exact container layout.
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
