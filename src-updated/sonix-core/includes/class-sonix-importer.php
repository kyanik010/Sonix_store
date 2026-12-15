<?php
/**
 * SONIX One-Click WooCommerce & Elementor Setup Importer
 *
 * @package SONIX_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SONIX_Setup_Importer {
	private static $instance = null;
	private $import_warnings = array();

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_post_sonix_run_import', array( $this, 'handle_import_request' ) );
		add_action( 'admin_post_sonix_repair_homepage', array( $this, 'handle_repair_homepage' ) );
		add_action( 'admin_notices', array( $this, 'maybe_show_setup_notice' ) );
	}

	public function maybe_show_setup_notice() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		if ( isset( $_GET['page'] ) && 'sonix-setup' === $_GET['page'] ) {
			return;
		}
		$setup_url   = admin_url( 'admin.php?page=sonix-setup' );
		$front_state = self::inspect_front_page_elementor_state();
		if ( get_option( 'sonix_import_completed' ) ) {
			if ( in_array( $front_state['status'], array( 'empty_shells', 'missing_products' ), true ) ) {
				?>
				<div class="notice notice-warning is-dismissible" dir="rtl" style="padding:14px 18px; border-right:4px solid #d97706;">
					<p style="font-size:14px; margin:0 0 8px;">
						<strong>تنبيه SONIX STORE:</strong>
						الصفحة الرئيسية الحالية تحتوي على <?php echo esc_html( $front_state['empty_columns_count'] ); ?> قسماً/عموداً فارغاً أو لا تحتوي على عنصر شبكة منتجات WooCommerce (<code>sonix-server-products-grid</code>).
					</p>
					<a href="<?php echo esc_url( $setup_url ); ?>" class="button button-primary">إصلاح أقسام الصفحة الرئيسية الآن (دون المساس بالمنتجات أو الأسعار)</a>
				</div>
				<?php
			}
			return;
		}
		?>
		<div class="notice notice-info is-dismissible" dir="rtl" style="padding:14px 18px; border-right:4px solid #c0392b;">
			<p style="font-size:14px; margin:0 0 8px;">
				<strong>متجر SONIX جاهز للتشغيل!</strong>
				لتعبئة الصفحة الرئيسية بالأقسام والمنتجات الـ 16 تلقائياً:
			</p>
			<a href="<?php echo esc_url( $setup_url ); ?>" class="button button-primary">فتح صفحة استيراد متجر SONIX</a>
		</div>
		<?php
	}

	public function add_admin_menu() {
		add_menu_page(
			__( 'تجهيز متجر SONIX', 'sonix-core' ),
			__( 'متجر SONIX', 'sonix-core' ),
			'manage_options',
			'sonix-setup',
			array( $this, 'render_admin_page' ),
			'dashicons-store',
			58
		);
	}

	private function resolve_asset_file_path( $relative_asset_path ) {
		$rel = ltrim( str_replace( 'assets/', '', (string) $relative_asset_path ), '/' );
		$candidates = array(
			trailingslashit( get_stylesheet_directory() ) . 'assets/' . $rel,
			trailingslashit( get_template_directory() ) . 'assets/' . $rel,
			trailingslashit( SONIX_CORE_PATH ) . 'assets/' . $rel,
		);
		foreach ( $candidates as $path ) {
			if ( file_exists( $path ) && is_readable( $path ) ) {
				return array(
					'rel'  => $rel,
					'path' => $path,
				);
			}
		}
		return array(
			'rel'  => $rel,
			'path' => '',
		);
	}

	private function sideload_theme_asset_image( $relative_asset_path, $title = '' ) {
		$resolved = $this->resolve_asset_file_path( $relative_asset_path );
		$rel      = $resolved['rel'];
		$src_file = $resolved['path'];

		if ( '' === $src_file ) {
			$this->import_warnings[] = sprintf(
				/* translators: %s: relative asset path */
				__( 'تعذر العثور على ملف الصورة: %s', 'sonix-core' ),
				$rel
			);
			return 0;
		}

		// Reuse existing attachment if imported before and file still exists
		$existing = get_posts(
			array(
				'post_type'      => 'attachment',
				'post_status'    => 'inherit',
				'meta_key'       => '_sonix_source_asset',
				'meta_value'     => $rel,
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);
		if ( ! empty( $existing ) ) {
			return (int) $existing[0];
		}

		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$upload_dir = wp_upload_dir();
		if ( ! empty( $upload_dir['error'] ) ) {
			$this->import_warnings[] = sprintf(
				/* translators: %s: upload error message */
				__( 'خطأ في مجلد الرفع عند استيراد %1$s: %2$s', 'sonix-core' ),
				$rel,
				$upload_dir['error']
			);
			return 0;
		}

		$filename  = wp_unique_filename( $upload_dir['path'], basename( $src_file ) );
		$dest_file = trailingslashit( $upload_dir['path'] ) . $filename;

		if ( ! copy( $src_file, $dest_file ) ) {
			$this->import_warnings[] = sprintf(
				/* translators: %s: relative asset path */
				__( 'فشل نسخ ملف الصورة إلى مجلد الوسائط: %s', 'sonix-core' ),
				$rel
			);
			return 0;
		}

		$filetype  = wp_check_filetype( $filename, null );
		$attach_id = wp_insert_attachment(
			array(
				'guid'           => trailingslashit( $upload_dir['url'] ) . $filename,
				'post_mime_type' => $filetype['type'] ? $filetype['type'] : 'image/png',
				'post_title'     => $title ? $title : sanitize_file_name( $filename ),
				'post_content'   => '',
				'post_status'    => 'inherit',
			),
			$dest_file
		);

		if ( is_wp_error( $attach_id ) || $attach_id <= 0 ) {
			$this->import_warnings[] = sprintf(
				/* translators: %s: relative asset path */
				__( 'تعذر تسجيل الصورة في مكتبة الوسائط: %s', 'sonix-core' ),
				$rel
			);
			return 0;
		}

		add_filter( 'intermediate_image_sizes_advanced', '__return_empty_array', 999 );
		$attach_data = wp_generate_attachment_metadata( $attach_id, $dest_file );
		remove_filter( 'intermediate_image_sizes_advanced', '__return_empty_array', 999 );
		if ( is_array( $attach_data ) ) {
			wp_update_attachment_metadata( $attach_id, $attach_data );
		}
		update_post_meta( $attach_id, '_sonix_source_asset', $rel );

		return (int) $attach_id;
	}

	private function find_existing_store_page( $slug, $title ) {
		$page = get_page_by_path( $slug );
		if ( $page && 'trash' !== $page->post_status ) {
			return $page;
		}
		if ( 'home' === $slug && 'page' === get_option( 'show_on_front' ) ) {
			$front_id = (int) get_option( 'page_on_front' );
			if ( $front_id > 0 ) {
				$front_post = get_post( $front_id );
				if ( $front_post && 'page' === $front_post->post_type && 'trash' !== $front_post->post_status ) {
					return $front_post;
				}
			}
		}
		$by_title = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => array( 'publish', 'draft', 'private', 'pending' ),
				'title'          => $title,
				'posts_per_page' => 1,
				'no_found_rows'  => true,
			)
		);
		if ( ! empty( $by_title ) ) {
			return $by_title[0];
		}
		return null;
	}

	/**
	 * Inspect the actual Elementor JSON structure of the active front page (or home page)
	 * so admin diagnostics never falsely report empty section shells as ready.
	 *
	 * @param int $page_id Optional explicit page ID.
	 * @return array
	 */
	public static function inspect_front_page_elementor_state( $page_id = 0 ) {
		$front_id = (int) $page_id;
		if ( $front_id <= 0 && 'page' === get_option( 'show_on_front' ) ) {
			$front_id = (int) get_option( 'page_on_front' );
		}
		if ( $front_id <= 0 ) {
			$home_page = get_page_by_path( 'home' );
			if ( $home_page && 'trash' !== $home_page->post_status ) {
				$front_id = (int) $home_page->ID;
			}
		}

		$result = array(
			'page_id'                => $front_id,
			'edit_mode'              => '',
			'page_template'          => '',
			'sections_count'         => 0,
			'columns_count'          => 0,
			'empty_columns_count'    => 0,
			'widgets_count'          => 0,
			'sonix_widgets_count'    => 0,
			'product_grid_count'     => 0,
			'addons_widget_count'    => 0,
			'has_legacy_html_addons' => false,
			'status'                 => 'missing',
		);

		if ( $front_id <= 0 ) {
			return $result;
		}

		$result['edit_mode']     = (string) get_post_meta( $front_id, '_elementor_edit_mode', true );
		$result['page_template'] = (string) get_post_meta( $front_id, '_wp_page_template', true );

		$raw_data = get_post_meta( $front_id, '_elementor_data', true );
		if ( is_string( $raw_data ) ) {
			$decoded = json_decode( $raw_data, true );
		} elseif ( is_array( $raw_data ) ) {
			$decoded = $raw_data;
		} else {
			$decoded = array();
		}

		if ( ! is_array( $decoded ) || empty( $decoded ) ) {
			return $result;
		}

		$result['sections_count'] = count( $decoded );

		$walk = function ( $nodes ) use ( &$walk, &$result ) {
			if ( ! is_array( $nodes ) ) {
				return;
			}
			foreach ( $nodes as $node ) {
				if ( ! is_array( $node ) ) {
					continue;
				}
				$el_type = isset( $node['elType'] ) ? (string) $node['elType'] : '';
				if ( 'column' === $el_type ) {
					++$result['columns_count'];
					if ( empty( $node['elements'] ) || ! is_array( $node['elements'] ) ) {
						++$result['empty_columns_count'];
					}
				} elseif ( 'widget' === $el_type ) {
					++$result['widgets_count'];
					$wtype = isset( $node['widgetType'] ) ? (string) $node['widgetType'] : '';
					if ( 0 === strpos( $wtype, 'sonix-' ) ) {
						++$result['sonix_widgets_count'];
					}
					if ( 'sonix-server-products-grid' === $wtype ) {
						++$result['product_grid_count'];
					} elseif ( 'sonix-addons-section' === $wtype ) {
						++$result['addons_widget_count'];
					} elseif ( 'html' === $wtype && ! empty( $node['settings']['html'] ) ) {
						$html_snippet = (string) $node['settings']['html'];
						if ( false !== strpos( $html_snippet, '3 إضافات' ) || false !== strpos( $html_snippet, 'sonix-addons' ) ) {
							$result['has_legacy_html_addons'] = true;
						}
					}
				}
				if ( ! empty( $node['elements'] ) && is_array( $node['elements'] ) ) {
					$walk( $node['elements'] );
				}
			}
		};

		$walk( $decoded );

		if ( $result['product_grid_count'] > 0 && $result['sonix_widgets_count'] > 0 ) {
			$result['status'] = 'ready';
		} elseif ( $result['sections_count'] > 0 && 0 === $result['sonix_widgets_count'] && ( 0 === $result['widgets_count'] || $result['empty_columns_count'] >= 3 ) ) {
			$result['status'] = 'empty_shells';
		} elseif ( $result['sections_count'] > 0 && 0 === $result['product_grid_count'] ) {
			$result['status'] = 'missing_products';
		}

		return $result;
	}

	/**
	 * Apply home.json Elementor layout onto a specific page safely (backs up previous _elementor_data first
	 * and NEVER modifies WooCommerce products, prices, names, or categories).
	 *
	 * @param int  $page_id         Target page ID.
	 * @param bool $backup_existing Whether to save a meta snapshot before updating.
	 * @return bool
	 */
	private function apply_home_template_to_page( $page_id, $backup_existing = true ) {
		$page_id = (int) $page_id;
		if ( $page_id <= 0 ) {
			return false;
		}
		$tpl_path = SONIX_CORE_PATH . 'data/elementor-templates/home.json';
		if ( ! file_exists( $tpl_path ) ) {
			$this->import_warnings[] = __( 'ملف قالب Elementor مفقود: home.json', 'sonix-core' );
			return false;
		}
		$tpl_json = json_decode( file_get_contents( $tpl_path ), true );
		if ( empty( $tpl_json['content'] ) || ! is_array( $tpl_json['content'] ) ) {
			$this->import_warnings[] = __( 'قالب Elementor فارغ أو غير صالح: home.json', 'sonix-core' );
			return false;
		}

		if ( $backup_existing ) {
			$prev_data = get_post_meta( $page_id, '_elementor_data', true );
			if ( ! empty( $prev_data ) ) {
				update_post_meta(
					$page_id,
					'_sonix_pre_repair_elementor_backup',
					array(
						'saved_at'      => gmdate( 'c' ),
						'page_template' => (string) get_post_meta( $page_id, '_wp_page_template', true ),
						'edit_mode'     => (string) get_post_meta( $page_id, '_elementor_edit_mode', true ),
						'data'          => $prev_data,
					)
				);
			}
		}

		$el_version = defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '';
		$el_json    = wp_json_encode( $tpl_json['content'], JSON_UNESCAPED_UNICODE );

		update_post_meta( $page_id, '_wp_page_template', 'templates/template-fullwidth-elementor.php' );
		update_post_meta( $page_id, '_elementor_edit_mode', 'builder' );
		update_post_meta( $page_id, '_elementor_template_type', 'wp-page' );
		if ( '' !== $el_version ) {
			update_post_meta( $page_id, '_elementor_version', $el_version );
		}
		update_post_meta( $page_id, '_elementor_data', wp_slash( $el_json ) );
		delete_post_meta( $page_id, '_elementor_css' );

		if ( class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance && \Elementor\Plugin::$instance->files_manager ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}

		return true;
	}

	/**
	 * Dedicated non-destructive homepage Elementor layout repair action.
	 * Restores the 14-section home.json structure (products grids + add-ons + hero + carousel)
	 * while leaving all WooCommerce products, prices, descriptions, images, and coupons untouched.
	 */
	public function handle_repair_homepage() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'غير مصرح لك بهذا الإجراء.', 'sonix-core' ) );
		}
		check_admin_referer( 'sonix_repair_homepage_action', 'sonix_repair_homepage_nonce' );

		$this->import_warnings = array();
		$existing_home         = $this->find_existing_store_page( 'home', 'الرئيسية' );
		$home_id               = $existing_home ? (int) $existing_home->ID : 0;

		if ( $home_id <= 0 ) {
			$created = wp_insert_post(
				array(
					'post_title'   => 'الرئيسية',
					'post_name'    => 'home',
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_content' => '',
				)
			);
			if ( ! is_wp_error( $created ) && $created > 0 ) {
				$home_id = (int) $created;
			}
		}

		$repaired = false;
		if ( $home_id > 0 ) {
			if ( 'publish' !== get_post_status( $home_id ) ) {
				wp_update_post(
					array(
						'ID'          => $home_id,
						'post_status' => 'publish',
					)
				);
			}
			$repaired = $this->apply_home_template_to_page( $home_id, true );
			if ( $repaired ) {
				update_option( 'show_on_front', 'page' );
				update_option( 'page_on_front', $home_id );
			}
		}

		if ( ! empty( $this->import_warnings ) ) {
			set_transient( 'sonix_import_warnings_' . get_current_user_id(), array_values( array_unique( $this->import_warnings ) ), 120 );
		}

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'           => 'sonix-setup',
					'sonix_repaired' => $repaired ? '1' : '0',
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}

	public function handle_import_request() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'غير مصرح لك بهذا الإجراء.', 'sonix-core' ) );
		}
		check_admin_referer( 'sonix_import_action', 'sonix_import_nonce' );

		$import_mode       = isset( $_POST['sonix_import_mode'] ) ? sanitize_key( wp_unslash( $_POST['sonix_import_mode'] ) ) : 'safe';
		$confirm_overwrite = isset( $_POST['sonix_confirm_overwrite'] ) ? sanitize_text_field( wp_unslash( $_POST['sonix_confirm_overwrite'] ) ) : '';
		$overwrite_mode    = ( 'overwrite' === $import_mode );

		if ( $overwrite_mode && '1' !== $confirm_overwrite ) {
			$redirect = add_query_arg(
				array(
					'page'        => 'sonix-setup',
					'sonix_error' => 'confirm_required',
				),
				admin_url( 'admin.php' )
			);
			wp_safe_redirect( $redirect );
			exit;
		}

		if ( function_exists( 'set_time_limit' ) ) {
			@set_time_limit( 300 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		}
		if ( function_exists( 'wp_raise_memory_limit' ) ) {
			wp_raise_memory_limit( 'admin' );
		}

		$this->import_warnings = array();
		$already_imported      = (bool) get_option( 'sonix_import_completed' );

		$summary = array(
			'categories'       => 0,
			'products'         => 0,
			'products_updated' => 0,
			'products_skipped' => 0,
			'coupons'          => 0,
			'pages'            => 0,
			'pages_skipped'    => 0,
		);

		// 1. Store currency: only set on initial import or explicit overwrite mode (never clobber manual store currency on re-import)
		if ( class_exists( 'WooCommerce' ) ) {
			if ( $overwrite_mode || ! $already_imported ) {
				if ( $overwrite_mode || 'SAR' === get_option( 'woocommerce_currency' ) || 'USD' === get_option( 'woocommerce_currency' ) || '' === (string) get_option( 'woocommerce_currency' ) ) {
					update_option( 'woocommerce_currency', 'SAR' );
					update_option( 'woocommerce_currency_pos', 'right_space' );
				}
				if ( $overwrite_mode || '' === (string) get_option( 'woocommerce_coming_soon' ) || 'yes' === get_option( 'woocommerce_coming_soon' ) ) {
					update_option( 'woocommerce_coming_soon', 'no' );
				}
			}
		}

		// 2. Store Pages & Elementor Templates (non-destructive by default)
		$pages_map = array(
			'home'             => array(
				'title' => 'الرئيسية',
				'tpl'   => 'home.json',
			),
			'categories'       => array(
				'title' => 'الأقسام والتصنيفات',
				'tpl'   => 'categories.json',
			),
			'offers'           => array(
				'title' => 'العروض والخصومات',
				'tpl'   => 'offers.json',
			),
			'activation-guide' => array(
				'title' => 'دليل التفعيل',
				'tpl'   => 'activation-guide.json',
			),
			'about'            => array(
				'title' => 'من نحن',
				'tpl'   => 'about.json',
			),
			'contact'          => array(
				'title' => 'تواصل معنا',
				'tpl'   => 'contact.json',
			),
			'faq'              => array(
				'title' => 'الأسئلة الشائعة',
				'tpl'   => 'faq.json',
			),
		);

		$created_page_ids = array();
		$el_version       = defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '';

		foreach ( $pages_map as $slug => $pcfg ) {
			$existing_page = $this->find_existing_store_page( $slug, $pcfg['title'] );

			if ( $existing_page && ! $overwrite_mode ) {
				// Non-destructive: preserve existing Elementor pages that actually contain widgets.
				// Only auto-repair 'home' in Safe Mode if it is an empty/broken shell with 0 SONIX/product widgets.
				$created_page_ids[ $slug ] = (int) $existing_page->ID;
				if ( 'home' === $slug ) {
					$home_state = self::inspect_front_page_elementor_state( $existing_page->ID );
					if ( in_array( $home_state['status'], array( 'missing', 'empty_shells' ), true ) ) {
						if ( $this->apply_home_template_to_page( $existing_page->ID, true ) ) {
							++$summary['pages'];
							continue;
						}
					}
				}
				++$summary['pages_skipped'];
				continue;
			}

			$page_args = array(
				'post_title'   => $pcfg['title'],
				'post_name'    => $slug,
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_content' => '',
			);

			if ( $existing_page && $overwrite_mode ) {
				$page_args['ID'] = $existing_page->ID;
				$page_id         = wp_update_post( $page_args );
			} else {
				$page_id = wp_insert_post( $page_args );
			}

			if ( $page_id && ! is_wp_error( $page_id ) ) {
				$created_page_ids[ $slug ] = (int) $page_id;
				$tpl_path                  = SONIX_CORE_PATH . 'data/elementor-templates/' . $pcfg['tpl'];
				if ( file_exists( $tpl_path ) ) {
					$tpl_json = json_decode( file_get_contents( $tpl_path ), true );
					if ( ! empty( $tpl_json['content'] ) ) {
						$el_json = wp_json_encode( $tpl_json['content'], JSON_UNESCAPED_UNICODE );
						update_post_meta( $page_id, '_wp_page_template', 'templates/template-fullwidth-elementor.php' );
						update_post_meta( $page_id, '_elementor_edit_mode', 'builder' );
						update_post_meta( $page_id, '_elementor_template_type', 'wp-page' );
						if ( '' !== $el_version ) {
							update_post_meta( $page_id, '_elementor_version', $el_version );
						}
						update_post_meta( $page_id, '_elementor_data', wp_slash( $el_json ) );
						delete_post_meta( $page_id, '_elementor_css' );
					} else {
						$this->import_warnings[] = sprintf(
							/* translators: %s: template file name */
							__( 'قالب Elementor فارغ أو غير صالح: %s', 'sonix-core' ),
							$pcfg['tpl']
						);
					}
				} else {
					$this->import_warnings[] = sprintf(
						/* translators: %s: template file name */
						__( 'ملف قالب Elementor مفقود: %s', 'sonix-core' ),
						$pcfg['tpl']
					);
				}
				++$summary['pages'];
			}
		}

		// Preserve user-selected front page unless none is set or explicit overwrite mode is active
		$current_front_mode = get_option( 'show_on_front' );
		$current_front_id   = (int) get_option( 'page_on_front' );
		$has_custom_front   = ( 'page' === $current_front_mode && $current_front_id > 0 && 'trash' !== get_post_status( $current_front_id ) );

		if ( ! empty( $created_page_ids['home'] ) && ( $overwrite_mode || ! $has_custom_front ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $created_page_ids['home'] );
		}

		// 3. Import WooCommerce Categories & Products (non-destructive by default)
		$seed_file = SONIX_CORE_PATH . 'data/products-seed.json';
		if ( class_exists( 'WooCommerce' ) && file_exists( $seed_file ) ) {
			$seed_raw = file_get_contents( $seed_file );
			$seed     = json_decode( $seed_raw, true );

			$cat_definitions = array(
				'neo'      => array( 'name' => 'اشتراك نيو', 'img' => 'assets/images/brands/neo-logo.png' ),
				'vulture'  => array( 'name' => 'اشتراك فولتشر', 'img' => 'assets/images/brands/vulture-logo.png' ),
				'4klike'   => array( 'name' => 'اشتراك 4KLike', 'img' => 'assets/images/brands/4klike-logo.png' ),
				'falcon'   => array( 'name' => 'اشتراك فالكون', 'img' => 'assets/images/brands/falcon-logo.png' ),
				'xline'    => array( 'name' => 'اشتراك Xline', 'img' => 'assets/images/brands/xline-logo.png' ),
				'android'  => array( 'name' => 'أجهزة الأندرويد', 'img' => 'assets/images/categories/category-android.png' ),
				'apple'    => array( 'name' => 'أجهزة آبل (الآيفون)', 'img' => 'assets/images/categories/category-apple.png' ),
				'smart-tv' => array( 'name' => 'أجهزة الـ PC والشاشات', 'img' => 'assets/images/categories/category-smart-tv-pc.png' ),
			);

			$term_ids = array();
			foreach ( $cat_definitions as $slug => $info ) {
				$term = get_term_by( 'slug', $slug, 'product_cat' );
				if ( ! $term ) {
					$created = wp_insert_term( $info['name'], 'product_cat', array( 'slug' => $slug ) );
					if ( ! is_wp_error( $created ) ) {
						$tid    = (int) $created['term_id'];
						$img_id = $this->sideload_theme_asset_image( $info['img'], $info['name'] );
						if ( $img_id ) {
							update_term_meta( $tid, 'thumbnail_id', $img_id );
						}
						$term_ids[ $slug ] = $tid;
						++$summary['categories'];
					}
				} else {
					$tid               = (int) $term->term_id;
					$term_ids[ $slug ] = $tid;
					// Only fill missing thumbnail if category has none; never overwrite user-edited category name or image in safe mode
					$existing_thumb = (int) get_term_meta( $tid, 'thumbnail_id', true );
					if ( $overwrite_mode || $existing_thumb <= 0 ) {
						$img_id = $this->sideload_theme_asset_image( $info['img'], $term->name );
						if ( $img_id && ( $overwrite_mode || $existing_thumb <= 0 ) ) {
							update_term_meta( $tid, 'thumbnail_id', $img_id );
						}
					}
				}
			}

			if ( ! empty( $seed['products'] ) && is_array( $seed['products'] ) ) {
				foreach ( $seed['products'] as $idx => $pdata ) {
					$sku         = isset( $pdata['sku'] ) ? (string) $pdata['sku'] : '';
					$existing_id = $sku ? wc_get_product_id_by_sku( $sku ) : 0;

					if ( $existing_id && ! $overwrite_mode ) {
						// Non-destructive: preserve existing title, slug, prices, descriptions, categories, and image.
						// Only fill strictly missing _sonix_* metadata keys and product_server term if currently empty.
						if ( taxonomy_exists( 'product_server' ) && ! empty( $pdata['server_key'] ) ) {
							$cur_srv = wp_get_object_terms( $existing_id, 'product_server', array( 'fields' => 'ids' ) );
							if ( empty( $cur_srv ) || is_wp_error( $cur_srv ) ) {
								$srv_slug = sanitize_title( $pdata['server_key'] );
								if ( ! term_exists( $srv_slug, 'product_server' ) ) {
									wp_insert_term( $pdata['server_name'], 'product_server', array( 'slug' => $srv_slug ) );
								}
								wp_set_object_terms( $existing_id, array( $srv_slug ), 'product_server', false );
							}
						}
						$optional_meta = array(
							'_sonix_server_key'        => isset( $pdata['server_key'] ) ? $pdata['server_key'] : '',
							'_sonix_server_name'       => isset( $pdata['server_name'] ) ? $pdata['server_name'] : '',
							'_sonix_duration'          => isset( $pdata['duration'] ) ? $pdata['duration'] : '',
							'_sonix_tagline'           => isset( $pdata['tagline'] ) ? $pdata['tagline'] : '',
							'_sonix_sales_count'       => isset( $pdata['sales_count'] ) ? (int) $pdata['sales_count'] : 0,
							'_sonix_rating_score'      => isset( $pdata['rating_score'] ) ? $pdata['rating_score'] : '',
							'_sonix_rating_count'      => isset( $pdata['rating_count'] ) ? (int) $pdata['rating_count'] : 0,
							'_sonix_stream_quality'    => 'تدعم 4K / FHD / HD / SD',
							'_sonix_supported_devices' => 'الشاشات الذكية، أندرويد، آيفون، أبل تي في، الكمبيوتر، والشاشات العادية عبر القطع',
						);
						foreach ( $optional_meta as $mkey => $mval ) {
							if ( '' === (string) get_post_meta( $existing_id, $mkey, true ) && '' !== (string) $mval ) {
								update_post_meta( $existing_id, $mkey, $mval );
							}
						}
						++$summary['products_skipped'];
						continue;
					}

					$is_updating = ( $existing_id && $overwrite_mode );
					$product     = $is_updating ? wc_get_product( $existing_id ) : new WC_Product_Simple();
					if ( ! $product ) {
						$product     = new WC_Product_Simple();
						$is_updating = false;
					}

					$product->set_name( $pdata['title'] );
					$product->set_slug( $pdata['slug'] );
					$product->set_status( 'publish' );
					$product->set_catalog_visibility( 'visible' );
					$product->set_sku( $sku );
					$product->set_regular_price( (string) $pdata['regular_price'] );
					if ( ! empty( $pdata['sale_price'] ) ) {
						$product->set_sale_price( (string) $pdata['sale_price'] );
					} elseif ( $is_updating ) {
						$product->set_sale_price( '' );
					}
					$product->set_short_description( $pdata['tagline'] );
					$product->set_description( $pdata['description_html'] );
					$product->set_virtual( true );
					$product->set_manage_stock( false );
					$product->set_stock_status( 'instock' );
					$product->set_menu_order( $idx );

					$cat_ids = array();
					if ( isset( $term_ids[ $pdata['server_key'] ] ) ) {
						$cat_ids[] = $term_ids[ $pdata['server_key'] ];
					}
					if ( ! empty( $pdata['categories'] ) ) {
						foreach ( $pdata['categories'] as $dslug ) {
							if ( isset( $term_ids[ $dslug ] ) ) {
								$cat_ids[] = $term_ids[ $dslug ];
							}
						}
					}
					$product->set_category_ids( $cat_ids );

					$thumb_id = $this->sideload_theme_asset_image( $pdata['image'], $pdata['title'] );
					if ( $thumb_id ) {
						$product->set_image_id( $thumb_id );
					}

					$saved_id = $product->save();
					if ( $saved_id ) {
						if ( taxonomy_exists( 'product_server' ) && ! empty( $pdata['server_key'] ) ) {
							$srv_slug = sanitize_title( $pdata['server_key'] );
							if ( ! term_exists( $srv_slug, 'product_server' ) ) {
								wp_insert_term( $pdata['server_name'], 'product_server', array( 'slug' => $srv_slug ) );
							}
							wp_set_object_terms( $saved_id, array( $srv_slug ), 'product_server', false );
						}
						update_post_meta( $saved_id, '_sonix_server_key', $pdata['server_key'] );
						update_post_meta( $saved_id, '_sonix_server_name', $pdata['server_name'] );
						update_post_meta( $saved_id, '_sonix_duration', $pdata['duration'] );
						update_post_meta( $saved_id, '_sonix_tagline', $pdata['tagline'] );
						update_post_meta( $saved_id, '_sonix_sales_count', (int) $pdata['sales_count'] );
						update_post_meta( $saved_id, '_sonix_rating_score', $pdata['rating_score'] );
						update_post_meta( $saved_id, '_sonix_rating_count', (int) $pdata['rating_count'] );
						update_post_meta( $saved_id, '_sonix_stream_quality', 'تدعم 4K / FHD / HD / SD' );
						update_post_meta( $saved_id, '_sonix_supported_devices', 'الشاشات الذكية، أندرويد، آيفون، أبل تي في، الكمبيوتر، والشاشات العادية عبر القطع' );
						if ( $is_updating ) {
							++$summary['products_updated'];
						} else {
							++$summary['products'];
						}
					}
				}
			}

			// 4. Create IPTV10 Coupon only if missing
			$coupon_id = wc_get_coupon_id_by_code( 'IPTV10' );
			if ( ! $coupon_id ) {
				$coupon = new WC_Coupon();
				$coupon->set_code( 'IPTV10' );
				$coupon->set_discount_type( 'percent' );
				$coupon->set_amount( 10 );
				$coupon->set_description( 'خصم 10% فوري على جميع اشتراكات SONIX' );
				$coupon->set_individual_use( false );
				$coupon->save();
				++$summary['coupons'];
			}
		}

		update_option( 'sonix_import_completed', 1 );

		if ( ! empty( $this->import_warnings ) ) {
			set_transient( 'sonix_import_warnings_' . get_current_user_id(), array_values( array_unique( $this->import_warnings ) ), 120 );
		} else {
			delete_transient( 'sonix_import_warnings_' . get_current_user_id() );
		}

		if ( class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance && \Elementor\Plugin::$instance->files_manager ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}

		$redirect = add_query_arg(
			array(
				'page'           => 'sonix-setup',
				'sonix_imported' => '1',
				'mode'           => $overwrite_mode ? 'overwrite' : 'safe',
				'cats'           => $summary['categories'],
				'prods'          => $summary['products'],
				'prods_upd'      => $summary['products_updated'],
				'prods_skip'     => $summary['products_skipped'],
				'coupons'        => $summary['coupons'],
				'pages'          => $summary['pages'],
				'pages_skip'     => $summary['pages_skipped'],
			),
			admin_url( 'admin.php' )
		);
		wp_safe_redirect( $redirect );
		exit;
	}

	public function render_admin_page() {
		$has_wc        = class_exists( 'WooCommerce' );
		$has_elementor = did_action( 'elementor/loaded' ) || class_exists( '\Elementor\Plugin' );
		$imported      = isset( $_GET['sonix_imported'] );
		$error_code    = isset( $_GET['sonix_error'] ) ? sanitize_key( wp_unslash( $_GET['sonix_error'] ) ) : '';
		$warnings      = get_transient( 'sonix_import_warnings_' . get_current_user_id() );
		if ( ! is_array( $warnings ) ) {
			$warnings = array();
		}
		if ( $imported ) {
			delete_transient( 'sonix_import_warnings_' . get_current_user_id() );
		}

		$front_state   = self::inspect_front_page_elementor_state();
		$front_id      = (int) $front_state['page_id'];
		$front_ready   = ( 'ready' === $front_state['status'] );
		$repaired      = isset( $_GET['sonix_repaired'] ) ? sanitize_text_field( wp_unslash( $_GET['sonix_repaired'] ) ) : '';
		$prod_counts   = wp_count_posts( 'product' );
		$prod_pub      = isset( $prod_counts->publish ) ? (int) $prod_counts->publish : 0;
		?>
		<div class="wrap" dir="rtl" style="max-width:860px; margin-top:24px;">
			<h1><span class="dashicons dashicons-store" style="margin-top:4px;"></span> تجهيز واستيراد متجر SONIX</h1>
			<p style="font-size:14px;">أداة الاستيراد التلقائي تنشئ التصنيفات والمنتجات وكوبون <code>IPTV10</code> وصفحات Elementor الناقصة فقط بشكل آمن وغير تدميري، مع الحفاظ التام على تعديلاتك اليدوية الحالية.</p>

			<?php if ( '1' === $repaired ) : ?>
				<div class="notice notice-success is-dismissible" style="padding:14px;">
					<strong>تمت استعادة أقسام الصفحة الرئيسية (<code>home.json</code>) بنجاح!</strong>
					تم تثبيت القالب <code>templates/template-fullwidth-elementor.php</code> وربط شبكات المنتجات الـ 5 وقسم الإضافات، مع الحفاظ الكامل على جميع المنتجات الـ <?php echo esc_html( $prod_pub ); ?> وأسعارها وبياناتها دون أي تغيير.
				</div>
			<?php elseif ( '0' === $repaired ) : ?>
				<div class="notice notice-error is-dismissible" style="padding:14px;">
					<strong>تعذر إصلاح الصفحة الرئيسية:</strong> تحقق من وجود ملف <code>home.json</code> وصلاحيات الكتابة.
				</div>
			<?php endif; ?>

			<?php if ( 'confirm_required' === $error_code ) : ?>
				<div class="notice notice-error is-dismissible" style="padding:14px;">
					<strong>لم يتم تنفيذ الاستبدال الشامل:</strong>
					يجب تحديد مربع التأكيد الصريح قبل تشغيل وضع الاستبدال الشامل لحماية تعديلاتك الحالية.
				</div>
			<?php endif; ?>

			<?php if ( $imported ) : ?>
				<div class="notice notice-success is-dismissible" style="padding:14px;">
					<strong>تم تنفيذ الاستيراد بنجاح!</strong>
					تمت إضافة:
					<?php echo esc_html( isset( $_GET['cats'] ) ? (int) $_GET['cats'] : 0 ); ?> تصنيف جديد،
					<?php echo esc_html( isset( $_GET['prods'] ) ? (int) $_GET['prods'] : 0 ); ?> منتج جديد،
					<?php echo esc_html( isset( $_GET['coupons'] ) ? (int) $_GET['coupons'] : 0 ); ?> كوبون،
					<?php echo esc_html( isset( $_GET['pages'] ) ? (int) $_GET['pages'] : 0 ); ?> صفحة جديدة أو مُصلحة.
					<br>
					<strong>تم الحفاظ دون تعديل على:</strong>
					<?php echo esc_html( isset( $_GET['prods_skip'] ) ? (int) $_GET['prods_skip'] : 0 ); ?> منتج موجود مسبقاً،
					<?php echo esc_html( isset( $_GET['pages_skip'] ) ? (int) $_GET['pages_skip'] : 0 ); ?> صفحة موجودة مسبقاً.
					<?php if ( isset( $_GET['prods_upd'] ) && (int) $_GET['prods_upd'] > 0 ) : ?>
						(وتم استبدال <?php echo esc_html( (int) $_GET['prods_upd'] ); ?> منتج في وضع الاستبدال الشامل).
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $warnings ) ) : ?>
				<div class="notice notice-warning is-dismissible" style="padding:14px;">
					<strong>تنبيهات أثناء الاستيراد:</strong>
					<ul style="margin:8px 18px 0; list-style:disc;">
						<?php foreach ( $warnings as $warn ) : ?>
							<li><?php echo esc_html( $warn ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>

			<div class="card" style="max-width:100%; padding:20px; margin-top:16px;">
				<h2 style="margin-top:0;">حالة المتطلبات الأساسية</h2>
				<ul style="font-size:14px; line-height:2;">
					<li>
						<strong>Elementor:</strong>
						<?php echo $has_elementor ? '<span style="color:#059669;font-weight:bold;">✓ مفعّل</span>' : '<span style="color:#dc2626;font-weight:bold;">✕ غير مفعّل (يرجى تثبيته وتفعيله أولاً)</span>'; ?>
					</li>
					<li>
						<strong>WooCommerce:</strong>
						<?php echo $has_wc ? '<span style="color:#059669;font-weight:bold;">✓ مفعّل</span>' : '<span style="color:#dc2626;font-weight:bold;">✕ غير مفعّل (يرجى تثبيته وتفعيله أولاً)</span>'; ?>
					</li>
					<li>
						<strong>المنتجات المنشورة:</strong>
						<span><?php echo esc_html( $prod_pub ); ?> منتج</span>
					</li>
					<li>
						<strong>الصفحة الرئيسية (Elementor):</strong>
						<?php if ( 'ready' === $front_state['status'] ) : ?>
							<span style="color:#059669;font-weight:bold;">
								✓ جاهزة وممتلئة بالأقسام
								(<?php echo esc_html( $front_state['sections_count'] ); ?> قسم —
								<?php echo esc_html( $front_state['product_grid_count'] ); ?> شبكات منتجات —
								<?php echo esc_html( $front_state['sonix_widgets_count'] ); ?> عنصر SONIX)
							</span>
						<?php elseif ( 'empty_shells' === $front_state['status'] ) : ?>
							<span style="color:#dc2626;font-weight:bold;">
								⚠️ الصفحة الرئيسية (#<?php echo esc_html( $front_id ); ?>) تحتوي على <?php echo esc_html( $front_state['empty_columns_count'] ); ?> عموداً فارغاً و 0 شبكة منتجات — القالب الحالي: <code><?php echo esc_html( $front_state['page_template'] ?: 'افتراضي' ); ?></code>
							</span>
						<?php elseif ( 'missing_products' === $front_state['status'] ) : ?>
							<span style="color:#d97706;font-weight:bold;">
								⚠️ الصفحة الرئيسية (#<?php echo esc_html( $front_id ); ?>) لا تحتوي على عنصر شبكة منتجات WooCommerce (<code>sonix-server-products-grid</code>)
							</span>
						<?php else : ?>
							<span style="color:#d97706;font-weight:bold;">لم يتم استيرادها بعد — اضغط زر الاستيراد بالأسفل</span>
						<?php endif; ?>
					</li>
				</ul>

				<?php if ( 'ready' !== $front_state['status'] ) : ?>
					<div style="background:#fffbeb; border:1px solid #f59e0b; border-radius:6px; padding:14px 16px; margin:16px 0;">
						<p style="margin:0 0 10px; font-size:13.5px; color:#92400e;">
							<strong>إصلاح سريع وآمن لظهور المنتجات في الرئيسية:</strong>
							يقوم هذا الزر بتحميل تصميم <code>home.json</code> (جميع الأقسام الـ 14 + شبكات المنتجات الـ 5 + قسم 3 إضافات) على الصفحة الرئيسية فقط، مع حفظ نسخة احتياطية من <code>_elementor_data</code> السابق و<strong>دون لمس أي منتج أو سعر أو تصنيف في WooCommerce</strong>.
						</p>
						<form method="POST" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
							<input type="hidden" name="action" value="sonix_repair_homepage">
							<?php wp_nonce_field( 'sonix_repair_homepage_action', 'sonix_repair_homepage_nonce' ); ?>
							<button type="submit" class="button button-primary button-hero" <?php echo ! $has_elementor ? 'disabled' : ''; ?>>
								إصلاح واستعادة أقسام الصفحة الرئيسية فقط (دون المساس بالمنتجات)
							</button>
						</form>
					</div>
				<?php endif; ?>

				<form method="POST" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:16px;">
					<input type="hidden" name="action" value="sonix_run_import">
					<input type="hidden" name="sonix_import_mode" value="safe">
					<?php wp_nonce_field( 'sonix_import_action', 'sonix_import_nonce' ); ?>
					<div style="display:flex; gap:12px; flex-wrap:wrap; align-items:center;">
						<button type="submit" class="button button-primary button-hero" <?php echo ( ! $has_wc || ! $has_elementor ) ? 'disabled' : ''; ?>>
							استيراد البيانات الناقصة فقط (وضع آمن — يحفظ تعديلاتك)
						</button>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=sonix-settings' ) ); ?>" class="button button-secondary button-hero">إعدادات المتجر والواتساب</a>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=sonix-addons' ) ); ?>" class="button button-secondary button-hero">إدارة الإضافات وتطبيق SONIX</a>
						<?php if ( $front_id > 0 ) : ?>
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" class="button button-secondary button-hero">معاينة المتجر الآن</a>
							<a href="<?php echo esc_url( admin_url( 'post.php?post=' . $front_id . '&action=elementor' ) ); ?>" class="button button-secondary button-hero">تحرير الرئيسية بـ Elementor</a>
						<?php endif; ?>
					</div>
				</form>

				<?php if ( 'ready' === $front_state['status'] ) : ?>
					<form method="POST" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:12px;">
						<input type="hidden" name="action" value="sonix_repair_homepage">
						<?php wp_nonce_field( 'sonix_repair_homepage_action', 'sonix_repair_homepage_nonce' ); ?>
						<button type="submit" class="button button-secondary" <?php echo ! $has_elementor ? 'disabled' : ''; ?>>
							إعادة مزامنة تخطيط الصفحة الرئيسية من home.json فقط (بدون مساس بالمنتجات)
						</button>
					</form>
				<?php endif; ?>

				<hr style="margin:24px 0;">

				<details style="background:#fef2f2; border:1px solid #fecaca; border-radius:6px; padding:14px 16px;">
					<summary style="cursor:pointer; font-weight:bold; color:#b91c1c;">
						وضع الاستبدال الشامل (متقدم — قد يؤدي لفقدان تعديلاتك اليدوية)
					</summary>
					<p style="margin:10px 0 12px; color:#7f1d1d; font-size:13.5px;">
						<strong>تحذير هام:</strong> تشغيل هذا الوضع سيعيد كتابة أسماء المنتجات وأسعارها وأوصافها وتصنيفاتها (بناءً على SKU)، واستبدال محتوى صفحات Elementor الحالية، وإعادة تعيين الصفحة الرئيسية وعملة المتجر (SAR) إلى بيانات التأسيس الأصلية.
					</p>
					<form method="POST" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="sonix_run_import">
						<input type="hidden" name="sonix_import_mode" value="overwrite">
						<?php wp_nonce_field( 'sonix_import_action', 'sonix_import_nonce' ); ?>
						<label style="display:block; margin-bottom:12px; color:#7f1d1d; font-weight:600;">
							<input type="checkbox" name="sonix_confirm_overwrite" value="1" required>
							أؤكد أنني أريد استبدال المنتجات والصفحات الحالية وأدرك أن التعديلات اليدوية السابقة سيتم استبدالها.
						</label>
						<button type="submit" class="button button-secondary" style="border-color:#dc2626; color:#b91c1c;" <?php echo ( ! $has_wc || ! $has_elementor ) ? 'disabled' : ''; ?>>
							تشغيل الاستبدال الشامل وإعادة التعيين
						</button>
					</form>
				</details>
			</div>
		</div>
		<?php
	}
}
