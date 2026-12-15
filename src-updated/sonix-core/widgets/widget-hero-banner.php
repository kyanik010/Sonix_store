<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SONIX_Widget_Hero_Banner extends \Elementor\Widget_Base {
	public function get_name() {
		return 'sonix-hero-banner';
	}
	public function get_title() {
		return __( 'بانر SONIX الرئيسي', 'sonix-core' );
	}
	public function get_icon() {
		return 'eicon-image-bold';
	}
	public function get_categories() {
		return array( 'sonix-elements' );
	}
	public function get_style_depends() {
		return array( 'sonix-page-home' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_content',
			array(
				'label' => __( 'محتوى البانر', 'sonix-core' ),
			)
		);

		$this->add_control(
			'hero_image',
			array(
				'label'   => __( 'صورة البانر', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array(
					'url' => sonix_core_asset_url( 'images/brands/sonix-hero.png' ),
				),
			)
		);

		$this->add_control(
			'hero_alt',
			array(
				'label'   => __( 'النص البديل (Alt)', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'SONIX — عالم الترفيه بين يديك',
			)
		);

		$this->add_control(
			'hero_link',
			array(
				'label'   => __( 'رابط البانر', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::URL,
				'default' => array(
					'url' => function_exists( 'sonix_get_products_page_url' ) ? sonix_get_products_page_url() : '/shop/',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style',
			array(
				'label' => __( 'التنسيق', 'sonix-core' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'border_radius',
			array(
				'label'      => __( 'انحناء الزوايا', 'sonix-core' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 48 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .hero-graphic-banner' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$img_url  = ! empty( $settings['hero_image']['url'] ) ? $settings['hero_image']['url'] : sonix_core_asset_url( 'images/brands/sonix-hero.png' );
		$link_url = ! empty( $settings['hero_link']['url'] ) ? $settings['hero_link']['url'] : '#';
		$target   = ! empty( $settings['hero_link']['is_external'] ) ? ' target="_blank" rel="noopener"' : '';
		?>
		<div class="hero-wide-container">
			<a href="<?php echo esc_url( $link_url ); ?>"<?php echo $target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="hero-graphic-banner" data-aos="fade-down" title="<?php echo esc_attr( $settings['hero_alt'] ); ?>">
				<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $settings['hero_alt'] ); ?>" class="hero-graphic-img">
			</a>
		</div>
		<?php
	}
}
