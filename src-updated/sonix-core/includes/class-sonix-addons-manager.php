<?php
/**
 * SONIX Add-ons Manager:
 * 1) Full importer for SONIX-WordPress-Elementor-Lite (27 WebP media + JSON URL rewriting + Elementor page creation).
 * 2) Safe DB verification & provisioning for WooCommerce Add-on products:
 *    - ID 172: هوست خاص فيك (image: ٢٠٢٦١٢٠٨_٠٥٢٤٤٥.png)
 *    - ID 173: اشتراك الصوتيات (image: ٢٠٢٦١٢٠٨_٠٥٢٣٥٦.png)
 *    Never forces, overwrites, or deletes conflicting post IDs; never fabricates prices.
 * 3) Shared data provider for «3 إضافات مستحيل تتخلى عنها» homepage section & Elementor widget.
 *
 * @package SONIX_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SONIX_Addons_Manager {
	private static $instance = null;

	const SKU_HOST  = 'SONIX-HOST-172';
	const SKU_AUDIO = 'SONIX-AUDIO-173';

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'admin_menu', array( $this, 'register_admin_menu' ), 25 );
		add_action( 'admin_post_sonix_import_app_page', array( $this, 'handle_import_app_page' ) );
		add_action( 'admin_post_sonix_provision_addons_products', array( $this, 'handle_provision_addons_products' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'maybe_enqueue_lite_page_styles' ), 40 );
	}

	public function register_admin_menu() {
		add_submenu_page(
			'sonix-setup',
			__( 'إدارة الإضافات وتطبيق SONIX', 'sonix-core' ),
			__( 'الإضافات وتطبيق SONIX', 'sonix-core' ),
			'manage_options',
			'sonix-addons',
			array( $this, 'render_admin_page' )
		);
	}

	public function maybe_enqueue_lite_page_styles() {
		$app_page_id = (int) get_option( 'sonix_app_page_id', 0 );
		if ( $app_page_id > 0 && is_page( $app_page_id ) ) {
			$css_file = SONIX_CORE_PATH . 'data/sonix-app-lite/assets/css/sonix-elementor.css';
			if ( file_exists( $css_file ) ) {
				wp_enqueue_style(
					'sonix-app-lite-css',
					SONIX_CORE_URL . 'data/sonix-app-lite/assets/css/sonix-elementor.css',
					array(),
					SONIX_CORE_VERSION
				);
			}
		}
	}

	/**
	 * Resolve permalink of imported «تطبيق SONIX» Elementor page dynamically.
	 */
	public static function get_app_page_url() {
		$page_id = class_exists( 'SONIX_Settings' ) ? (int) SONIX_Settings::get( 'addons_app_page_id', 0 ) : (int) get_option( 'sonix_app_page_id', 0 );
		if ( $page_id > 0 && 'publish' === get_post_status( $page_id ) ) {
			$url = get_permalink( $page_id );
			if ( $url ) {
				return $url;
			}
		}

		$by_slug = get_page_by_path( 'sonix-app' );
		if ( $by_slug && 'publish' === $by_slug->post_status ) {
			return get_permalink( $by_slug->ID );
		}

		return '#sonix-app-pending';
	}

	/**
	 * Sideload any file by absolute filesystem path idempotently into WP Media Library.
	 */
	private function sideload_file_to_media( $src_file, $asset_key, $title = '' ) {
		if ( ! file_exists( $src_file ) || ! is_readable( $src_file ) ) {
			return array( 'id' => 0, 'url' => '', 'error' => 'الملف غير موجود: ' . $asset_key );
		}

		$existing = get_posts(
			array(
				'post_type'      => 'attachment',
				'post_status'    => 'inherit',
				'meta_key'       => '_sonix_source_asset',
				'meta_value'     => $asset_key,
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);
		if ( ! empty( $existing ) ) {
			$eid = (int) $existing[0];
			return array(
				'id'    => $eid,
				'url'   => wp_get_attachment_url( $eid ),
				'error' => '',
			);
		}

		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$upload_dir = wp_upload_dir();
		if ( ! empty( $upload_dir['error'] ) ) {
			return array( 'id' => 0, 'url' => '', 'error' => $upload_dir['error'] );
		}

		$orig_name = basename( $src_file );
		$safe_name = sanitize_file_name( $orig_name );
		if ( '' === $safe_name || '.' === $safe_name[0] ) {
			$ext       = pathinfo( $orig_name, PATHINFO_EXTENSION ) ?: 'png';
			$safe_name = sanitize_file_name( md5( $asset_key ) . '.' . $ext );
		}
		$filename  = wp_unique_filename( $upload_dir['path'], $safe_name );
		$dest_file = trailingslashit( $upload_dir['path'] ) . $filename;

		if ( ! copy( $src_file, $dest_file ) ) {
			return array( 'id' => 0, 'url' => '', 'error' => 'فشل نسخ الملف: ' . $orig_name );
		}

		$filetype  = wp_check_filetype( $filename, null );
		$attach_id = wp_insert_attachment(
			array(
				'guid'           => trailingslashit( $upload_dir['url'] ) . $filename,
				'post_mime_type' => $filetype['type'] ? $filetype['type'] : 'image/webp',
				'post_title'     => $title ? sanitize_text_field( $title ) : $safe_name,
				'post_content'   => '',
				'post_status'    => 'inherit',
			),
			$dest_file
		);

		if ( is_wp_error( $attach_id ) || $attach_id <= 0 ) {
			return array( 'id' => 0, 'url' => '', 'error' => 'فشل تسجيل الصورة في مكتبة الوسائط' );
		}

		add_filter( 'intermediate_image_sizes_advanced', '__return_empty_array', 999 );
		$attach_data = wp_generate_attachment_metadata( $attach_id, $dest_file );
		remove_filter( 'intermediate_image_sizes_advanced', '__return_empty_array', 999 );
		if ( is_array( $attach_data ) ) {
			wp_update_attachment_metadata( $attach_id, $attach_data );
		}
		update_post_meta( $attach_id, '_sonix_source_asset', $asset_key );

		return array(
			'id'    => (int) $attach_id,
			'url'   => wp_get_attachment_url( $attach_id ),
			'error' => '',
		);
	}

	/**
	 * Recursively rewrite placeholder media URLs and attachment IDs inside Elementor JSON tree.
	 */
	private function rewrite_elementor_media_recursive( &$node, $media_map ) {
		if ( ! is_array( $node ) ) {
			return;
		}
		if ( isset( $node['url'] ) && is_string( $node['url'] ) ) {
			$basename = basename( wp_parse_url( $node['url'], PHP_URL_PATH ) ?: '' );
			if ( $basename && isset( $media_map[ $basename ] ) ) {
				$node['url'] = $media_map[ $basename ]['url'];
				if ( array_key_exists( 'id', $node ) ) {
					$node['id'] = $media_map[ $basename ]['id'];
				}
			}
		}
		foreach ( $node as $k => &$val ) {
			if ( is_array( $val ) ) {
				$this->rewrite_elementor_media_recursive( $val, $media_map );
			}
		}
	}

	/**
	 * Import bundled SONIX-WordPress-Elementor-Lite page & its 27 images cleanly.
	 */
	public function handle_import_app_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'غير مصرح لك بهذا الإجراء.', 'sonix-core' ) );
		}
		check_admin_referer( 'sonix_import_app_page_action', 'sonix_import_app_page_nonce' );

		$lite_dir  = SONIX_CORE_PATH . 'data/sonix-app-lite/';
		$json_file = $lite_dir . 'elementor-sonix-app-page.json';

		if ( ! file_exists( $json_file ) ) {
			wp_safe_redirect( add_query_arg( array( 'page' => 'sonix-addons', 'lite_error' => 'missing_json' ), admin_url( 'admin.php' ) ) );
			exit;
		}

		$tpl_data = json_decode( file_get_contents( $json_file ), true );
		if ( empty( $tpl_data['content'] ) ) {
			wp_safe_redirect( add_query_arg( array( 'page' => 'sonix-addons', 'lite_error' => 'invalid_json' ), admin_url( 'admin.php' ) ) );
			exit;
		}

		// 1. Sideload Logo + All 26 Posters
		$media_map = array();
		$uploaded  = 0;

		$logo_src = $lite_dir . 'logos/sonix-logo.webp';
		if ( file_exists( $logo_src ) ) {
			$res = $this->sideload_file_to_media( $logo_src, 'sonix-app-lite/logos/sonix-logo.webp', 'شعار تطبيق SONIX' );
			if ( $res['id'] > 0 && $res['url'] ) {
				$media_map['sonix-logo.webp'] = $res;
				++$uploaded;
			}
		}

		$poster_files = glob( $lite_dir . 'posters/*.webp' );
		if ( is_array( $poster_files ) ) {
			foreach ( $poster_files as $pf ) {
				$bname = basename( $pf );
				$res   = $this->sideload_file_to_media( $pf, 'sonix-app-lite/posters/' . $bname, 'تطبيق SONIX — ' . pathinfo( $bname, PATHINFO_FILENAME ) );
				if ( $res['id'] > 0 && $res['url'] ) {
					$media_map[ $bname ] = $res;
					++$uploaded;
				}
			}
		}

		// 2. Rewrite placeholder URLs + IDs recursively
		$content = $tpl_data['content'];
		$this->rewrite_elementor_media_recursive( $content, $media_map );

		// 3. Create or update «تطبيق SONIX» page
		$existing_id = (int) get_option( 'sonix_app_page_id', 0 );
		$existing    = $existing_id > 0 ? get_post( $existing_id ) : get_page_by_path( 'sonix-app' );
		if ( $existing && 'page' !== $existing->post_type ) {
			$existing = null;
		}

		$page_args = array(
			'post_title'   => 'تطبيق SONIX',
			'post_name'    => 'sonix-app',
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_content' => '',
		);

		if ( $existing && 'trash' !== $existing->post_status ) {
			$page_args['ID'] = $existing->ID;
			$page_id         = wp_update_post( $page_args );
		} else {
			$page_id = wp_insert_post( $page_args );
		}

		if ( $page_id && ! is_wp_error( $page_id ) ) {
			$tpl_name = ! empty( $tpl_data['page_settings']['template'] ) ? sanitize_text_field( $tpl_data['page_settings']['template'] ) : 'elementor_header_footer';
			update_post_meta( $page_id, '_wp_page_template', $tpl_name );
			update_post_meta( $page_id, '_elementor_edit_mode', 'builder' );
			update_post_meta( $page_id, '_elementor_template_type', 'wp-page' );
			if ( defined( 'ELEMENTOR_VERSION' ) ) {
				update_post_meta( $page_id, '_elementor_version', ELEMENTOR_VERSION );
			}
			update_post_meta( $page_id, '_elementor_page_settings', ! empty( $tpl_data['page_settings'] ) ? $tpl_data['page_settings'] : array( 'hide_title' => 'yes', 'template' => $tpl_name ) );
			update_post_meta( $page_id, '_elementor_data', wp_slash( wp_json_encode( $content, JSON_UNESCAPED_UNICODE ) ) );
			delete_post_meta( $page_id, '_elementor_css' );

			update_option( 'sonix_app_page_id', (int) $page_id );
			if ( class_exists( 'SONIX_Settings' ) ) {
				$cfg = SONIX_Settings::get_all();
				$cfg['addons_app_page_id'] = (int) $page_id;
				update_option( SONIX_Settings::OPTION_KEY, $cfg );
			}

			if ( class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance && \Elementor\Plugin::$instance->files_manager ) {
				\Elementor\Plugin::$instance->files_manager->clear_cache();
			}
		}

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'         => 'sonix-addons',
					'lite_done'    => '1',
					'media_count'  => $uploaded,
					'app_page_id'  => (int) $page_id,
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}

	/**
	 * Safely inspect a target WordPress Post ID for ID conflict or match.
	 */
	public static function inspect_product_slot( $target_id, $expected_sku, $expected_slug ) {
		$post = get_post( $target_id );
		if ( ! $post ) {
			// Check if SKU already exists under a different ID
			$sku_id = function_exists( 'wc_get_product_id_by_sku' ) ? wc_get_product_id_by_sku( $expected_sku ) : 0;
			return array(
				'status'     => $sku_id > 0 ? 'linked_other_id' : 'free',
				'post'       => null,
				'linked_id'  => $sku_id,
				'message'    => $sku_id > 0
					? sprintf( 'المعرف #%d متاح، لكن المنتج موجود حالياً برقم #%d.', $target_id, $sku_id )
					: sprintf( 'المعرف #%d متاح للإنشاء الآمن.', $target_id ),
			);
		}

		if ( 'product' !== $post->post_type ) {
			return array(
				'status'    => 'conflict_non_product',
				'post'      => $post,
				'linked_id' => 0,
				'message'   => sprintf( 'تضارب: المعرف #%d محجوز لسجل من نوع (%s): "%s". لن يتم المساس به.', $target_id, $post->post_type, $post->post_title ),
			);
		}

		$sku = (string) get_post_meta( $post->ID, '_sku', true );
		$is_match = ( $sku === $expected_sku || $post->post_name === $expected_slug );

		if ( $is_match ) {
			return array(
				'status'    => 'matched',
				'post'      => $post,
				'linked_id' => (int) $post->ID,
				'message'   => sprintf( 'موجود ومطابق (#%d — الحالة: %s).', $post->ID, $post->post_status ),
			);
		}

		return array(
			'status'    => 'conflict_other_product',
			'post'      => $post,
			'linked_id' => (int) $post->ID,
			'message'   => sprintf( 'تضارب: المعرف #%d مستخدم لمنتج آخر "%s" (SKU: %s). لن يتم استبداله.', $target_id, $post->post_title, $sku ?: 'فارغ' ),
		);
	}

	/**
	 * Safely provision add-on products IDs 172 and 173 without guessing prices or overwriting conflicts.
	 */
	public function handle_provision_addons_products() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'غير مصرح لك بهذا الإجراء.', 'sonix-core' ) );
		}
		check_admin_referer( 'sonix_provision_addons_action', 'sonix_provision_addons_nonce' );

		if ( ! class_exists( 'WooCommerce' ) || ! class_exists( 'WC_Product_Simple' ) ) {
			wp_safe_redirect( add_query_arg( array( 'page' => 'sonix-addons', 'addons_err' => 'no_wc' ), admin_url( 'admin.php' ) ) );
			exit;
		}

		$specs = array(
			array(
				'target_id'  => 172,
				'sku'        => self::SKU_HOST,
				'title'      => 'هوست خاص فيك',
				'slug'       => 'private-host',
				'image_file' => '٢٠٢٦١٢٠٨_٠٥٢٤٤٥.png',
				'option_key' => 'sonix_addon_host_id',
				'price_post' => 'price_172',
				'role'       => 'host',
			),
			array(
				'target_id'  => 173,
				'sku'        => self::SKU_AUDIO,
				'title'      => 'اشتراك الصوتيات',
				'slug'       => 'audio-subscription',
				'image_file' => '٢٠٢٦١٢٠٨_٠٥٢٣٥٦.png',
				'option_key' => 'sonix_addon_audio_id',
				'price_post' => 'price_173',
				'role'       => 'audio',
			),
		);

		$logs = array();

		foreach ( $specs as $spec ) {
			$tid   = $spec['target_id'];
			$check = self::inspect_product_slot( $tid, $spec['sku'], $spec['slug'] );

			if ( in_array( $check['status'], array( 'conflict_non_product', 'conflict_other_product' ), true ) ) {
				$logs[] = $check['message'];
				continue;
			}

			$price_raw   = isset( $_POST[ $spec['price_post'] ] ) ? trim( sanitize_text_field( wp_unslash( $_POST[ $spec['price_post'] ] ) ) ) : '';
			$valid_price = ( '' !== $price_raw && is_numeric( $price_raw ) && (float) $price_raw > 0 ) ? number_format( (float) $price_raw, 2, '.', '' ) : '';

			$img_path = SONIX_CORE_PATH . 'assets/images/addons/' . $spec['image_file'];
			$img_res  = $this->sideload_file_to_media( $img_path, 'addons/' . $spec['image_file'], $spec['title'] );

			if ( 'matched' === $check['status'] || 'linked_other_id' === $check['status'] ) {
				$existing_pid = (int) $check['linked_id'];
				$product      = wc_get_product( $existing_pid );
				if ( $product ) {
					if ( ! $product->get_image_id() && $img_res['id'] > 0 ) {
						$product->set_image_id( $img_res['id'] );
					}
					if ( '' !== $valid_price && '' === (string) $product->get_regular_price() ) {
						$product->set_regular_price( $valid_price );
						$product->set_status( 'publish' );
					}
					$product->save();
					update_option( $spec['option_key'], $existing_pid );
					$logs[] = sprintf( 'تم التحقق من المنتج "%s" (#%d) وتحديث الصورة/السعر الناقص فقط.', $spec['title'], $existing_pid );
				}
				continue;
			}

			// ID is genuinely free -> insert safely requesting exact target_id via import_id
			$new_post_id = wp_insert_post(
				array(
					'import_id'   => $tid,
					'post_title'  => $spec['title'],
					'post_name'   => $spec['slug'],
					'post_type'   => 'product',
					'post_status' => '' !== $valid_price ? 'publish' : 'draft',
				),
				true
			);

			if ( is_wp_error( $new_post_id ) || ! $new_post_id ) {
				$logs[] = sprintf( 'تعذر إنشاء المنتج "%s" بالمعرف #%d.', $spec['title'], $tid );
				continue;
			}

			$product = wc_get_product( $new_post_id );
			if ( ! $product ) {
				$product = new WC_Product_Simple( $new_post_id );
			}
			$product->set_name( $spec['title'] );
			$product->set_slug( $spec['slug'] );
			$product->set_sku( $spec['sku'] );
			$product->set_virtual( true );
			$product->set_manage_stock( false );
			$product->set_stock_status( 'instock' );
			$product->set_catalog_visibility( 'visible' );
			if ( '' !== $valid_price ) {
				$product->set_regular_price( $valid_price );
				$product->set_status( 'publish' );
			} else {
				// NEVER fabricate a commercial price: keep as draft until real price is set
				$product->set_status( 'draft' );
			}
			if ( $img_res['id'] > 0 ) {
				$product->set_image_id( $img_res['id'] );
			}
			$product->save();

			update_post_meta( $new_post_id, '_sonix_addon_role', $spec['role'] );
			update_option( $spec['option_key'], (int) $new_post_id );

			$logs[] = ( '' !== $valid_price )
				? sprintf( 'تم إنشاء ونشر "%s" بالمعرف #%d بسعر %s ر.س.', $spec['title'], $new_post_id, $valid_price )
				: sprintf( 'تم إنشاء "%s" بالمعرف #%d كمسودة (Draft) بدون سعر افتراضي لحين إدخال السعر المعتمد.', $spec['title'], $new_post_id );
		}

		set_transient( 'sonix_addons_provision_logs_' . get_current_user_id(), $logs, 120 );
		wp_safe_redirect( add_query_arg( array( 'page' => 'sonix-addons', 'addons_done' => '1' ), admin_url( 'admin.php' ) ) );
		exit;
	}

	/**
	 * Unified data resolver for «3 إضافات مستحيل تتخلى عنها» (Classic theme + Elementor widget).
	 */
	public static function get_addons_section_data() {
		$host_id  = class_exists( 'SONIX_Settings' ) ? (int) SONIX_Settings::get( 'addon_product_host_id', 172 ) : (int) get_option( 'sonix_addon_host_id', 172 );
		$audio_id = class_exists( 'SONIX_Settings' ) ? (int) SONIX_Settings::get( 'addon_product_audio_id', 173 ) : (int) get_option( 'sonix_addon_audio_id', 173 );

		$items = array(
			'host'  => self::resolve_addon_product_card_data( $host_id, self::SKU_HOST, 'هوست خاص فيك', 'images/addons/' . rawurlencode( '٢٠٢٦١٢٠٨_٠٥٢٤٤٥.png' ) ),
			'audio' => self::resolve_addon_product_card_data( $audio_id, self::SKU_AUDIO, 'اشتراك الصوتيات', 'images/addons/' . rawurlencode( '٢٠٢٦١٢٠٨_٠٥٢٣٥٦.png' ) ),
		);

		return array(
			'enabled'      => class_exists( 'SONIX_Settings' ) ? SONIX_Settings::get_bool( 'show_addons_section', true ) : true,
			'section_title'=> '3 إضافات مستحيل تتخلى عنها',
			'section_desc' => 'اختر الإضافة المناسبة لك واستمتع بتجربة SONIX المتكاملة',
			'app_title'    => 'تطبيق SONIX',
			'app_btn_text' => 'اكتشف التطبيق',
			'app_image'    => sonix_core_asset_url( 'images/addons/' . rawurlencode( '٢٠٢٦١٢٠٨_٠٥٢٥٣٤.png' ) ),
			'app_url'      => self::get_app_page_url(),
			'products'     => $items,
		);
	}

	private static function resolve_addon_product_card_data( $preferred_id, $sku, $default_title, $asset_rel ) {
		$product = null;
		if ( function_exists( 'wc_get_product' ) ) {
			if ( $preferred_id > 0 ) {
				$cand = wc_get_product( $preferred_id );
				if ( $cand && is_a( $cand, 'WC_Product' ) && 'publish' === get_post_status( $preferred_id ) ) {
					$product = $cand;
				}
			}
			if ( ! $product ) {
				$by_sku = wc_get_product_id_by_sku( $sku );
				if ( $by_sku > 0 && 'publish' === get_post_status( $by_sku ) ) {
					$product = wc_get_product( $by_sku );
				}
			}
		}

		$fallback_img = sonix_core_asset_url( $asset_rel );
		if ( ! $product ) {
			return array(
				'id'           => $preferred_id,
				'published'    => false,
				'title'        => $default_title,
				'image'        => $fallback_img,
				'permalink'    => '#',
				'has_price'    => false,
				'price_num'    => '',
				'currency'     => SONIX_WhatsApp_Orders::get_currency_label(),
				'cta_text'     => class_exists( 'SONIX_Settings' ) ? SONIX_Settings::get( 'card_cta_text', 'إتمام الطلب' ) : 'إتمام الطلب',
			);
		}

		$pid       = $product->get_id();
		$img_id    = $product->get_image_id();
		$img_url   = $img_id ? wp_get_attachment_image_url( $img_id, 'large' ) : '';
		$raw_price = $product->get_price();
		$has_price = ( '' !== (string) $raw_price && is_numeric( $raw_price ) );

		return array(
			'id'           => $pid,
			'published'    => true,
			'title'        => $product->get_name(),
			'image'        => $img_url ? $img_url : $fallback_img,
			'permalink'    => get_permalink( $pid ),
			'has_price'    => $has_price,
			'price_num'    => $has_price ? SONIX_WhatsApp_Orders::format_amount( wc_get_price_to_display( $product ) ) : '',
			'currency'     => SONIX_WhatsApp_Orders::get_currency_label(),
			'cta_text'     => class_exists( 'SONIX_Settings' ) ? SONIX_Settings::get( 'card_cta_text', 'إتمام الطلب' ) : 'إتمام الطلب',
		);
	}

	public function render_admin_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$lite_done    = isset( $_GET['lite_done'] ) && '1' === $_GET['lite_done'];
		$lite_error   = isset( $_GET['lite_error'] ) ? sanitize_key( wp_unslash( $_GET['lite_error'] ) ) : '';
		$addons_done  = isset( $_GET['addons_done'] ) && '1' === $_GET['addons_done'];
		$addons_logs  = get_transient( 'sonix_addons_provision_logs_' . get_current_user_id() );
		if ( $addons_done && is_array( $addons_logs ) ) {
			delete_transient( 'sonix_addons_provision_logs_' . get_current_user_id() );
		} else {
			$addons_logs = array();
		}

		$app_page_id  = (int) get_option( 'sonix_app_page_id', 0 );
		$app_page_url = ( $app_page_id > 0 && 'publish' === get_post_status( $app_page_id ) ) ? get_permalink( $app_page_id ) : '';
		$check_172    = self::inspect_product_slot( 172, self::SKU_HOST, 'private-host' );
		$check_173    = self::inspect_product_slot( 173, self::SKU_AUDIO, 'audio-subscription' );
		?>
		<div class="wrap" dir="rtl" style="max-width:960px; margin-top:24px;">
			<h1><span class="dashicons dashicons-smartphone" style="margin-top:4px;"></span> إدارة «3 إضافات مستحيل تتخلى عنها» وصفحة تطبيق SONIX</h1>

			<?php if ( $lite_done ) : ?>
				<div class="notice notice-success is-dismissible"><p>
					<strong>تم استيراد صفحة تطبيق SONIX وربط الصور بنجاح!</strong>
					تم تجهيز <?php echo esc_html( isset( $_GET['media_count'] ) ? (int) $_GET['media_count'] : 0 ); ?> ملف وسائط.
					<?php if ( $app_page_url ) : ?>
						<a href="<?php echo esc_url( $app_page_url ); ?>" target="_blank" style="margin-right:10px;">معاينة صفحة تطبيق SONIX</a>
					<?php endif; ?>
				</p></div>
			<?php endif; ?>

			<?php if ( '' !== $lite_error ) : ?>
				<div class="notice notice-error is-dismissible"><p>تعذر استيراد صفحة تطبيق SONIX: <?php echo esc_html( $lite_error ); ?></p></div>
			<?php endif; ?>

			<?php if ( ! empty( $addons_logs ) ) : ?>
				<div class="notice notice-info is-dismissible" style="padding:12px 16px;">
					<strong>نتيجة فحص وتجهيز منتجات الإضافات:</strong>
					<ul style="list-style:disc; margin:8px 18px 0;">
						<?php foreach ( $addons_logs as $line ) : ?>
							<li><?php echo esc_html( $line ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>

			<!-- Card 1: SONIX-WordPress-Elementor-Lite -->
			<div class="card" style="max-width:100%; padding:20px; margin-top:16px;">
				<h2 style="margin-top:0;">أولاً: استيراد صفحة «تطبيق SONIX» (SONIX-WordPress-Elementor-Lite)</h2>
				<p>يقوم هذا الإجراء برفع الشعار والـ 26 بوستر WebP تلقائياً إلى مكتبة الوسائط، واستبدال جميع الروابط التجريبية داخل قالب Elementor بالروابط الحية، ونشر الصفحة وربطها بزر «اكتشف التطبيق».</p>
				<p>
					<strong>الحالة الحالية:</strong>
					<?php if ( $app_page_url ) : ?>
						<span style="color:#059669; font-weight:700;">✓ منشورة ومربوطة (#<?php echo esc_html( $app_page_id ); ?>)</span> —
						<a href="<?php echo esc_url( $app_page_url ); ?>" target="_blank">عرض الصفحة</a> |
						<a href="<?php echo esc_url( admin_url( 'post.php?post=' . $app_page_id . '&action=elementor' ) ); ?>">تحرير بـ Elementor</a>
					<?php else : ?>
						<span style="color:#d97706; font-weight:700;">لم يتم الاستيراد بعد</span>
					<?php endif; ?>
				</p>
				<form method="POST" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="sonix_import_app_page">
					<?php wp_nonce_field( 'sonix_import_app_page_action', 'sonix_import_app_page_nonce' ); ?>
					<button type="submit" class="button button-primary button-hero">
						<?php echo $app_page_url ? 'إعادة التحقق وتحديث صور صفحة تطبيق SONIX' : 'استيراد صفحة تطبيق SONIX والوسائط الآن'; ?>
					</button>
				</form>
			</div>

			<!-- Card 2: WooCommerce Add-on Products 172 & 173 -->
			<div class="card" style="max-width:100%; padding:20px; margin-top:16px;">
				<h2 style="margin-top:0;">ثانياً: منتجات الإضافات في WooCommerce (IDs: 172 و 173)</h2>
				<p><strong>تنبيه أمان البيانات:</strong> يفحص النظام قاعدة البيانات قبل أي إنشاء. إذا كان المعرف <code>172</code> أو <code>173</code> محجوزاً لسجل آخر فلن يُفرض أو يُحذف، وإذا لم تُدخل سعراً تجارياً حقيقياً فسيُحفظ المنتج كمسودة (Draft) بدون تخمين أسعار.</p>

				<table class="widefat striped" style="margin:14px 0;">
					<thead>
						<tr>
							<th>المعرف المطلوب</th>
							<th>اسم المنتج</th>
							<th>حالة قاعدة البيانات</th>
							<th>السعر التجاري عند الإنشاء (ر.س — اختياري)</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><code>#172</code></td>
							<td><strong>هوست خاص فيك</strong></td>
							<td><?php echo esc_html( $check_172['message'] ); ?></td>
							<td>
								<input form="sonixProvisionAddonsForm" type="number" step="0.01" min="0" name="price_172" placeholder="يُحفظ كمسودة إن تُرك فارغاً" style="width:200px;">
							</td>
						</tr>
						<tr>
							<td><code>#173</code></td>
							<td><strong>اشتراك الصوتيات</strong></td>
							<td><?php echo esc_html( $check_173['message'] ); ?></td>
							<td>
								<input form="sonixProvisionAddonsForm" type="number" step="0.01" min="0" name="price_173" placeholder="يُحفظ كمسودة إن تُرك فارغاً" style="width:200px;">
							</td>
						</tr>
					</tbody>
				</table>

				<form id="sonixProvisionAddonsForm" method="POST" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="sonix_provision_addons_products">
					<?php wp_nonce_field( 'sonix_provision_addons_action', 'sonix_provision_addons_nonce' ); ?>
					<button type="submit" class="button button-primary button-hero">فحص وإنشاء / تحديث منتجات الإضافات بأمان</button>
				</form>
			</div>
		</div>
		<?php
	}
}
