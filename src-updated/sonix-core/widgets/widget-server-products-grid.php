<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SONIX_Widget_Server_Products_Grid extends \Elementor\Widget_Base {
	private static $categories_cache = null;

	public function get_name() {
		return 'sonix-server-products-grid';
	}
	public function get_title() {
		return __( 'شبكة منتجات السيرفر (WooCommerce)', 'sonix-core' );
	}
	public function get_icon() {
		return 'eicon-products';
	}
	public function get_categories() {
		return array( 'sonix-elements' );
	}
	public function get_style_depends() {
		return array( 'sonix-page-home' );
	}
	public function get_script_depends() {
		return array( 'sonix-home-js' );
	}

	private function get_wc_categories_options() {
		if ( null !== self::$categories_cache ) {
			return self::$categories_cache;
		}
		$opts = array( '' => __( 'جميع التصنيفات والسيرفرات', 'sonix-core' ) );
		foreach ( array( 'product_server', 'product_cat' ) as $tax ) {
			if ( taxonomy_exists( $tax ) ) {
				$terms = get_terms(
					array(
						'taxonomy'   => $tax,
						'hide_empty' => false,
					)
				);
				if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
					$prefix = ( 'product_server' === $tax ) ? '[سيرفر] ' : '[قسم] ';
					foreach ( $terms as $term ) {
						if ( ! isset( $opts[ $term->slug ] ) ) {
							$opts[ $term->slug ] = $prefix . $term->name . ' (' . $term->slug . ')';
						}
					}
				}
			}
		}
		self::$categories_cache = $opts;
		return $opts;
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_header',
			array(
				'label' => __( 'رأس قسم السيرفر', 'sonix-core' ),
			)
		);

		$this->add_control(
			'show_header',
			array(
				'label'   => __( 'إظهار شعار وعنوان السيرفر', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::SWITCHER,
				'default' => 'yes',
			)
		);

		$this->add_control(
			'server_logo',
			array(
				'label'     => __( 'شعار السيرفر', 'sonix-core' ),
				'type'      => \Elementor\Controls_Manager::MEDIA,
				'default'   => array(
					'url' => sonix_core_asset_url( 'images/brands/neo-logo.png' ),
				),
				'condition' => array( 'show_header' => 'yes' ),
			)
		);

		$this->add_control(
			'title',
			array(
				'label'     => __( 'عنوان القسم', 'sonix-core' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => 'اشتراكات نيو',
				'condition' => array( 'show_header' => 'yes' ),
			)
		);

		$this->add_control(
			'subtitle',
			array(
				'label'     => __( 'الوصف الفرعي', 'sonix-core' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => 'الجودة عالية 4K حقيقي وثبات فائق',
				'condition' => array( 'show_header' => 'yes' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_query',
			array(
				'label' => __( 'استعلام منتجات WooCommerce', 'sonix-core' ),
			)
		);

		$this->add_control(
			'taxonomy_source',
			array(
				'label'   => __( 'مصدر التصنيف', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'auto',
				'options' => array(
					'auto'           => __( 'تلقائي (السيرفرات product_server أو الأقسام product_cat)', 'sonix-core' ),
					'product_server' => __( 'السيرفرات فقط (product_server)', 'sonix-core' ),
					'product_cat'    => __( 'تصنيفات المنتجات فقط (product_cat)', 'sonix-core' ),
				),
			)
		);

		$this->add_control(
			'category_slug',
			array(
				'label'   => __( 'التصنيف / السيرفر', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'options' => $this->get_wc_categories_options(),
				'default' => '',
			)
		);

		$this->add_control(
			'custom_category_slug',
			array(
				'label'       => __( 'أو اكتب Slug السيرفر/التصنيف يدويًا', 'sonix-core' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'placeholder' => 'neo / vulture / 4klike / falcon / xline',
			)
		);

		$this->add_control(
			'limit',
			array(
				'label'   => __( 'عدد الباقات المعروضة', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 4,
				'min'     => 1,
				'max'     => 24,
			)
		);

		$this->add_control(
			'orderby',
			array(
				'label'   => __( 'ترتيب المنتجات حسب', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'menu_order',
				'options' => array(
					'menu_order' => __( 'الترتيب الافتراضي', 'sonix-core' ),
					'date'       => __( 'الأحدث', 'sonix-core' ),
					'price'      => __( 'السعر', 'sonix-core' ),
					'title'      => __( 'الاسم', 'sonix-core' ),
				),
			)
		);

		$this->add_control(
			'order',
			array(
				'label'   => __( 'اتجاه الترتيب', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'ASC',
				'options' => array(
					'ASC'  => __( 'تصاعدي', 'sonix-core' ),
					'DESC' => __( 'تنازلي', 'sonix-core' ),
				),
			)
		);

		$this->add_control(
			'show_mobile_more',
			array(
				'label'   => __( 'إظهار زر عرض المزيد في الجوال', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::SWITCHER,
				'default' => 'yes',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style',
			array(
				'label' => __( 'التنسيق والألوان', 'sonix-core' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => __( 'لون عنوان القسم', 'sonix-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .server-showcase-title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'accent_color',
			array(
				'label'     => __( 'لون السعر', 'sonix-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .prod-current-price' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		wp_enqueue_style( 'sonix-page-home' );
		wp_enqueue_script( 'sonix-home-js' );

		$settings    = $this->get_settings_for_display();
		$custom_slug = isset( $settings['custom_category_slug'] ) ? trim( (string) $settings['custom_category_slug'] ) : '';
		$select_slug = isset( $settings['category_slug'] ) ? trim( (string) $settings['category_slug'] ) : '';
		$cat_slug    = '' !== $custom_slug ? sanitize_title( $custom_slug ) : sanitize_title( $select_slug );

		$limit       = isset( $settings['limit'] ) ? max( 1, (int) $settings['limit'] ) : 4;
		$orderby_key = isset( $settings['orderby'] ) ? sanitize_key( $settings['orderby'] ) : 'menu_order';
		$order_dir   = ( isset( $settings['order'] ) && 'DESC' === strtoupper( (string) $settings['order'] ) ) ? 'DESC' : 'ASC';

		$args = array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'order'          => $order_dir,
			'no_found_rows'  => true,
		);

		if ( 'price' === $orderby_key ) {
			$args['orderby']  = 'meta_value_num';
			$args['meta_key'] = '_price';
		} elseif ( 'menu_order' === $orderby_key ) {
			$args['orderby'] = array(
				'menu_order' => $order_dir,
				'date'       => $order_dir,
				'ID'         => $order_dir,
			);
		} else {
			$args['orderby'] = $orderby_key;
		}

		$tax_source = isset( $settings['taxonomy_source'] ) ? sanitize_key( $settings['taxonomy_source'] ) : 'auto';
		$term_obj   = null;
		if ( '' !== $cat_slug ) {
			if ( in_array( $tax_source, array( 'auto', 'product_server' ), true ) && taxonomy_exists( 'product_server' ) ) {
				$srv_term = get_term_by( 'slug', $cat_slug, 'product_server' );
				if ( $srv_term && ! is_wp_error( $srv_term ) ) {
					$term_obj = $srv_term;
				}
			}
			if ( ! $term_obj && in_array( $tax_source, array( 'auto', 'product_cat' ), true ) && taxonomy_exists( 'product_cat' ) ) {
				$cat_term = get_term_by( 'slug', $cat_slug, 'product_cat' );
				if ( $cat_term && ! is_wp_error( $cat_term ) ) {
					$term_obj = $cat_term;
				}
			}

			if ( 'product_server' === $tax_source && taxonomy_exists( 'product_server' ) ) {
				$args['tax_query'] = array(
					array(
						'taxonomy' => 'product_server',
						'field'    => 'slug',
						'terms'    => $cat_slug,
					),
				);
			} elseif ( 'product_cat' === $tax_source && taxonomy_exists( 'product_cat' ) ) {
				$args['tax_query'] = array(
					array(
						'taxonomy' => 'product_cat',
						'field'    => 'slug',
						'terms'    => $cat_slug,
					),
				);
			} else {
				$tax_clauses = array( 'relation' => 'OR' );
				if ( taxonomy_exists( 'product_server' ) ) {
					$tax_clauses[] = array(
						'taxonomy' => 'product_server',
						'field'    => 'slug',
						'terms'    => $cat_slug,
					);
				}
				if ( taxonomy_exists( 'product_cat' ) ) {
					$tax_clauses[] = array(
						'taxonomy' => 'product_cat',
						'field'    => 'slug',
						'terms'    => $cat_slug,
					);
				}
				if ( count( $tax_clauses ) > 1 ) {
					$args['tax_query'] = $tax_clauses;
				}
			}
		}

		$query = class_exists( 'WooCommerce' ) ? new WP_Query( $args ) : null;
		?>
		<section class="server-showcase-section" data-aos="fade-up">
			<div class="container">
				<?php if ( 'yes' === $settings['show_header'] ) : ?>
					<?php
					$header_title = isset( $settings['title'] ) ? trim( (string) $settings['title'] ) : '';
					if ( '' === $header_title && $term_obj && ! is_wp_error( $term_obj ) ) {
						$header_title = $term_obj->name;
					}
					$header_logo = ! empty( $settings['server_logo']['url'] ) ? $settings['server_logo']['url'] : '';
					$default_neo = sonix_core_asset_url( 'images/brands/neo-logo.png' );
					if ( '' !== $cat_slug && ( '' === $header_logo || $header_logo === $default_neo ) ) {
						if ( $term_obj && ! is_wp_error( $term_obj ) ) {
							$term_thumb_id = get_term_meta( $term_obj->term_id, 'thumbnail_id', true );
							if ( $term_thumb_id ) {
								$term_img = wp_get_attachment_image_url( $term_thumb_id, 'medium' );
								if ( $term_img ) {
									$header_logo = $term_img;
								}
							}
						}
						if ( empty( $header_logo ) || $header_logo === $default_neo ) {
							$known_logos = array(
								'neo'     => 'images/brands/neo-logo.png',
								'vulture' => 'images/brands/vulture-logo.png',
								'4klike'  => 'images/brands/4klike-logo.png',
								'falcon'  => 'images/brands/falcon-logo.png',
								'xline'   => 'images/brands/xline-logo.png',
							);
							if ( isset( $known_logos[ $cat_slug ] ) ) {
								$header_logo = sonix_core_asset_url( $known_logos[ $cat_slug ] );
							}
						}
					}
					?>
					<div class="server-showcase-header">
						<?php if ( ! empty( $header_logo ) ) : ?>
							<div class="server-showcase-logo-wrap">
								<img src="<?php echo esc_url( $header_logo ); ?>" alt="<?php echo esc_attr( $header_title ); ?>" class="server-showcase-logo-img">
							</div>
						<?php endif; ?>
						<h2 class="server-showcase-title"><?php echo esc_html( $header_title ); ?></h2>
						<?php if ( ! empty( $settings['subtitle'] ) ) : ?>
							<p class="server-showcase-sub"><?php echo esc_html( $settings['subtitle'] ); ?></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( class_exists( 'WooCommerce' ) && $query && $query->have_posts() ) : ?>
					<div class="server-products-grid">
						<?php
						$rendered_count = 0;
						while ( $query->have_posts() ) :
							$query->the_post();
							$wc_product = wc_get_product( get_the_ID() );
							if ( ! $wc_product || ! is_a( $wc_product, 'WC_Product' ) ) {
								continue;
							}
							sonix_core_render_product_card( $wc_product );
							++$rendered_count;
						endwhile;
						wp_reset_postdata();
						$hidden_mobile = max( 0, $rendered_count - 2 );
						?>
					</div>
					<?php if ( 'yes' === $settings['show_mobile_more'] && $hidden_mobile > 0 ) : ?>
						<div class="mobile-show-more-wrap">
							<button type="button" class="btn-mobile-show-more" aria-expanded="false" data-more-count="<?php echo esc_attr( $hidden_mobile ); ?>" onclick="if(typeof window.toggleServerProductsMobile==='function'){window.toggleServerProductsMobile(this);}">
								<span class="btn-more-text">عرض المزيد (<?php echo esc_html( $hidden_mobile ); ?>)</span>
								<i class="fas fa-chevron-down btn-more-icon"></i>
							</button>
						</div>
					<?php endif; ?>
				<?php else : ?>
					<div class="sonix-notice" style="text-align:center;">
						<?php esc_html_e( 'لا توجد منتجات في هذا التصنيف بعد. قم باستيراد المنتجات من لوحة تحكم SONIX أو أضف منتجات في WooCommerce.', 'sonix-core' ); ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
