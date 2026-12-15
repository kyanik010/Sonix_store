<?php
/**
 * WordPress Customizer Settings for SONIX
 * Allows managing homepage sections, stats, testimonials, FAQs, and store badges from Appearance -> Customize.
 *
 * @package SONIX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sonix_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'sonix_panel',
		array(
			'title'       => __( 'إعدادات متجر SONIX', 'sonix' ),
			'description' => __( 'تخصيص المظهر الافتراضي، البانر الرئيسي، كود الخصم، الإحصائيات، التذييل، وشهادات الموثوقية.', 'sonix' ),
			'priority'    => 25,
		)
	);

	// 1. General & Visual Theme
	$wp_customize->add_section(
		'sonix_general_section',
		array(
			'title' => __( 'المظهر والبيانات العامة', 'sonix' ),
			'panel' => 'sonix_panel',
		)
	);

	$wp_customize->add_setting(
		'sonix_default_theme',
		array(
			'default'           => 'official-white',
			'sanitize_callback' => 'sonix_sanitize_theme_choice',
		)
	);
	$wp_customize->add_control(
		'sonix_default_theme',
		array(
			'label'   => __( 'المظهر الافتراضي للموقع', 'sonix' ),
			'section' => 'sonix_general_section',
			'type'    => 'select',
			'choices' => array(
				'official-white' => __( 'الثيم الأبيض الرسمي (Official White)', 'sonix' ),
				'dark-luxury'    => __( 'الثيم الليلي الفاخر (Dark Luxury)', 'sonix' ),
			),
		)
	);

	$wp_customize->add_setting(
		'sonix_whatsapp_number',
		array(
			'default'           => '966548295936',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'sonix_whatsapp_number',
		array(
			'label'   => __( 'رقم واتساب الدعم الفني', 'sonix' ),
			'section' => 'sonix_general_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'sonix_whatsapp_channel_url',
		array(
			'default'           => 'https://whatsapp.com/channel/0029Vb8hLijBlHpaYVovPv3J',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'sonix_whatsapp_channel_url',
		array(
			'label'   => __( 'رابط قناة الواتساب الرسمية', 'sonix' ),
			'section' => 'sonix_general_section',
			'type'    => 'url',
		)
	);

	$wp_customize->add_setting(
		'sonix_telegram_channel_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'sonix_telegram_channel_url',
		array(
			'label'   => __( 'رابط قناة التليجرام الرسمية', 'sonix' ),
			'section' => 'sonix_general_section',
			'type'    => 'url',
		)
	);

	// 2. Hero & Marquee Section
	$wp_customize->add_section(
		'sonix_hero_section',
		array(
			'title' => __( 'البانر الرئيسي وشريط التنبيهات', 'sonix' ),
			'panel' => 'sonix_panel',
		)
	);

	$wp_customize->add_setting(
		'sonix_hero_image',
		array(
			'default'           => SONIX_THEME_URI . '/assets/images/brands/sonix-hero.png',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'sonix_hero_image',
			array(
				'label'   => __( 'صورة البانر الرئيسي', 'sonix' ),
				'section' => 'sonix_hero_section',
			)
		)
	);

	$wp_customize->add_setting(
		'sonix_promo_code',
		array(
			'default'           => 'IPTV10',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'sonix_promo_code',
		array(
			'label'   => __( 'كود الخصم في الشريط المتحرك', 'sonix' ),
			'section' => 'sonix_hero_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'sonix_promo_label',
		array(
			'default'           => 'خصم 10% فوري',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'sonix_promo_label',
		array(
			'label'   => __( 'نص العرض بجانب الكود', 'sonix' ),
			'section' => 'sonix_hero_section',
			'type'    => 'text',
		)
	);

	// 3. Stats Section
	$wp_customize->add_section(
		'sonix_stats_section',
		array(
			'title' => __( 'قسم الإحصائيات', 'sonix' ),
			'panel' => 'sonix_panel',
		)
	);

	$stat_defaults = array(
		1 => array( '3500', '+', 'عميل راضٍ ومستمر' ),
		2 => array( '150', '+', 'باقة واشتراك رقمي' ),
		3 => array( '4.9', '★', 'متوسط تقييم الخدمة' ),
		4 => array( '24', '/7', 'ساعة دعم فني مباشر' ),
	);
	foreach ( $stat_defaults as $idx => $vals ) {
		$wp_customize->add_setting( "sonix_stat_{$idx}_num", array( 'default' => $vals[0], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( "sonix_stat_{$idx}_num", array( 'label' => sprintf( __( 'إحصائية %d — الرقم', 'sonix' ), $idx ), 'section' => 'sonix_stats_section', 'type' => 'text' ) );

		$wp_customize->add_setting( "sonix_stat_{$idx}_sym", array( 'default' => $vals[1], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( "sonix_stat_{$idx}_sym", array( 'label' => sprintf( __( 'إحصائية %d — الرمز', 'sonix' ), $idx ), 'section' => 'sonix_stats_section', 'type' => 'text' ) );

		$wp_customize->add_setting( "sonix_stat_{$idx}_label", array( 'default' => $vals[2], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( "sonix_stat_{$idx}_label", array( 'label' => sprintf( __( 'إحصائية %d — العنوان', 'sonix' ), $idx ), 'section' => 'sonix_stats_section', 'type' => 'text' ) );
	}

	// 4. Footer & Certificates
	$wp_customize->add_section(
		'sonix_footer_section',
		array(
			'title' => __( 'التذييل والشهادات والتقييمات', 'sonix' ),
			'panel' => 'sonix_panel',
		)
	);

	$wp_customize->add_setting(
		'sonix_footer_about',
		array(
			'default'           => 'الوجهة الأولى للحصول على أفضل اشتراكات IPTV والخدمات الرقمية. تفعيل فوري وضمان شامل طوال مدة الاشتراك ⚡',
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'sonix_footer_about',
		array(
			'label'   => __( 'نص نبذة الفوتر', 'sonix' ),
			'section' => 'sonix_footer_section',
			'type'    => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'sonix_freelance_cert',
		array(
			'default'           => 'FL-306169469',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'sonix_freelance_cert',
		array(
			'label'   => __( 'رقم وثيقة العمل الحر', 'sonix' ),
			'section' => 'sonix_footer_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'sonix_trusted_cert_id',
		array(
			'default'           => 'TQ-1P0CBN',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'sonix_trusted_cert_id',
		array(
			'label'   => __( 'رقم شهادة الموثوقية (صفحة المنتج)', 'sonix' ),
			'section' => 'sonix_footer_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'sonix_trusted_reviews_count',
		array(
			'default'           => '6,094',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'sonix_trusted_reviews_count',
		array(
			'label'   => __( 'عدد التقييمات الموثقة (صفحة المنتج)', 'sonix' ),
			'section' => 'sonix_footer_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'sonix_footer_copyright',
		array(
			'default'           => 'SONIX — SONIX',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'sonix_footer_copyright',
		array(
			'label'   => __( 'اسم حقوق النشر في الفوتر', 'sonix' ),
			'section' => 'sonix_footer_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'sonix_show_live_popup',
		array(
			'default'           => true,
			'sanitize_callback' => 'sonix_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'sonix_show_live_popup',
		array(
			'label'   => __( 'إظهار نافذة التقييم المباشر في الصفحة الرئيسية', 'sonix' ),
			'section' => 'sonix_footer_section',
			'type'    => 'checkbox',
		)
	);
}
add_action( 'customize_register', 'sonix_customize_register' );

function sonix_sanitize_theme_choice( $value ) {
	return in_array( $value, array( 'official-white', 'dark-luxury' ), true ) ? $value : 'official-white';
}

function sonix_sanitize_checkbox( $checked ) {
	return ( isset( $checked ) && true == $checked );
}
