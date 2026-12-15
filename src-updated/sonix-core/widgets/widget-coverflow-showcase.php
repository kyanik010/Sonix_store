<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SONIX_Widget_Coverflow_Showcase extends \Elementor\Widget_Base {
	public function get_name() {
		return 'sonix-coverflow-showcase';
	}
	public function get_title() {
		return __( 'سلايدر أحدث الاشتراكات 3D Coverflow', 'sonix-core' );
	}
	public function get_icon() {
		return 'eicon-slider-push';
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

	protected function register_controls() {
		$this->start_controls_section(
			'section_content',
			array( 'label' => __( 'الإعدادات والاستعلام', 'sonix-core' ) )
		);

		$this->add_control(
			'title',
			array(
				'label'   => __( 'عنوان القسم', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'أحدث الاشتراكات المضافة',
			)
		);

		$this->add_control(
			'subtitle',
			array(
				'label'   => __( 'الوصف الفرعي', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'جديد السيرفرات والباقات الرقمية بأسعار تنافسية',
			)
		);

		$this->add_control(
			'source',
			array(
				'label'   => __( 'مصدر المنتجات', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'latest',
				'options' => array(
					'latest'   => __( 'أحدث الاشتراكات في WooCommerce', 'sonix-core' ),
					'on_sale'  => __( 'الباقات المخفضة (العروض)', 'sonix-core' ),
					'featured' => __( 'الباقات المميزة (Featured)', 'sonix-core' ),
				),
			)
		);

		$this->add_control(
			'count',
			array(
				'label'   => __( 'عدد الشرائح', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 10,
				'min'     => 3,
				'max'     => 16,
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args     = array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => max( 3, (int) $settings['count'] ),
			'orderby'        => 'date',
			'order'          => 'DESC',
			'no_found_rows'  => true,
		);

		if ( 'on_sale' === $settings['source'] && function_exists( 'wc_get_product_ids_on_sale' ) ) {
			$sale_ids         = wc_get_product_ids_on_sale();
			$args['post__in'] = ! empty( $sale_ids ) ? $sale_ids : array( 0 );
		} elseif ( 'featured' === $settings['source'] ) {
			$args['tax_query'] = array(
				array(
					'taxonomy' => 'product_visibility',
					'field'    => 'name',
					'terms'    => 'featured',
				),
			);
		}

		$query = new WP_Query( $args );
		?>
		<section class="home-section" style="padding-top:0;">
			<div class="container">
				<div class="home-section-title" data-aos="fade-up" style="text-align:center; margin-bottom:32px;">
					<h2 style="font-size:clamp(24px, 3.8vw, 34px); font-weight:900; color:var(--text-main); margin-bottom:8px;"><?php echo esc_html( $settings['title'] ); ?></h2>
					<p style="font-size:15px; color:var(--text-muted); max-width:600px; margin:0 auto;"><?php echo esc_html( $settings['subtitle'] ); ?></p>
				</div>

				<?php if ( class_exists( 'WooCommerce' ) && $query->have_posts() ) : ?>
					<div class="prod-showcase-wrapper" id="latestProductsShowcase" data-aos="fade-up" data-aos-delay="100">
						<button type="button" class="prod-nav-arrow prod-nav-prev" id="latestPrevBtn" aria-label="السابق"><i class="fas fa-chevron-right"></i></button>
						<button type="button" class="prod-nav-arrow prod-nav-next" id="latestNextBtn" aria-label="التالي"><i class="fas fa-chevron-left"></i></button>

						<div class="prod-coverflow-stage" id="latestCoverflowStage">
							<div class="prod-coverflow-track" id="latestCoverflowTrack">
								<?php
								$idx = 0;
								while ( $query->have_posts() ) :
									$query->the_post();
									$wc_product = wc_get_product( get_the_ID() );
									if ( ! $wc_product || ! is_a( $wc_product, 'WC_Product' ) ) {
										continue;
									}
									?>
									<div class="prod-coverflow-slide" data-index="<?php echo esc_attr( $idx ); ?>">
										<?php sonix_core_render_product_card( $wc_product ); ?>
									</div>
									<?php
									++$idx;
								endwhile;
								wp_reset_postdata();
								?>
							</div>
						</div>

						<div class="prod-coverflow-dots" id="latestCoverflowDots">
							<?php for ( $d = 0; $d < $idx; $d++ ) : ?>
								<span class="prod-dot <?php echo 0 === $d ? 'active' : ''; ?>" data-index="<?php echo esc_attr( $d ); ?>"></span>
							<?php endfor; ?>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
