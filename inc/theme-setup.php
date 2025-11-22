<?php
/**
 * Theme Setup Functions
 *
 * @package RawazPortfolio
 * @since 1.0.0
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme Setup
 */
function rawaz_theme_setup() {
	// Add theme support for title tag (WordPress 4.1+)
	add_theme_support( 'title-tag' );

	// Add theme support for post thumbnails
	add_theme_support( 'post-thumbnails' );

	// Add theme support for HTML5 markup
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Add theme support for custom logo
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 100,
			'width'       => 100,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// Add theme support for automatic feed links
	add_theme_support( 'automatic-feed-links' );

	// Add theme support for wide and full alignment
	add_theme_support( 'align-wide' );

	// Add theme support for responsive embeds
	add_theme_support( 'responsive-embeds' );

	// Set content width
	$GLOBALS['content_width'] = 1200;

	// Load theme textdomain for translations
	load_theme_textdomain( 'rawaz-portfolio', RAWAZ_THEME_DIR . '/languages' );
}
add_action( 'after_setup_theme', 'rawaz_theme_setup' );

/**
 * Add editor styles
 */
function rawaz_editor_styles() {
	add_editor_style( 'assets/css/main.css' );
}
add_action( 'after_setup_theme', 'rawaz_editor_styles' );

/**
 * WordPress Customizer Settings
 */
function rawaz_customize_register( $wp_customize ) {
	// Hero Section
	$wp_customize->add_section(
		'rawaz_hero_section',
		array(
			'title'    => __( 'Hero Section', 'rawaz-portfolio' ),
			'priority' => 30,
		)
	);

	// Hero Background Image
	$wp_customize->add_setting(
		'rawaz_hero_bg',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'rawaz_hero_bg',
			array(
				'label'       => __( 'Hero Background Image', 'rawaz-portfolio' ),
				'description' => __( 'För bästa parallax-effekt, använd en bild som är 1920x2000px (högre än bred). Komprimera till under 300KB.', 'rawaz-portfolio' ),
				'section'     => 'rawaz_hero_section',
				'settings'    => 'rawaz_hero_bg',
			)
		)
	);

	// Hero Title
	$wp_customize->add_setting(
		'rawaz_hero_title',
		array(
			'default'           => 'Bakom varje företag finns en berättelse som förtjänar att höras.',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'rawaz_hero_title',
		array(
			'label'   => __( 'Hero Title', 'rawaz-portfolio' ),
			'section' => 'rawaz_hero_section',
			'type'    => 'text',
		)
	);

	// Hero Subtitle
	$wp_customize->add_setting(
		'rawaz_hero_subtitle',
		array(
			'default'           => 'Jag kan hjälpa dig att skapa en webb och digital närvaro som visar vilka ni är och får kunder att välja just er.',
			'sanitize_callback' => 'sanitize_textarea_field',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'rawaz_hero_subtitle',
		array(
			'label'   => __( 'Hero Subtitle', 'rawaz-portfolio' ),
			'section' => 'rawaz_hero_section',
			'type'    => 'textarea',
		)
	);

	// Hero CTA Text
	$wp_customize->add_setting(
		'rawaz_hero_cta_text',
		array(
			'default'           => 'Kontakta mig',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'rawaz_hero_cta_text',
		array(
			'label'   => __( 'Hero CTA Button Text', 'rawaz-portfolio' ),
			'section' => 'rawaz_hero_section',
			'type'    => 'text',
		)
	);

	// Hero CTA Link
	$wp_customize->add_setting(
		'rawaz_hero_cta_link',
		array(
			'default'           => '#contact',
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'rawaz_hero_cta_link',
		array(
			'label'   => __( 'Hero CTA Button Link', 'rawaz-portfolio' ),
			'section' => 'rawaz_hero_section',
			'type'    => 'url',
		)
	);

	// About Section
	$wp_customize->add_section(
		'rawaz_about_section',
		array(
			'title'    => __( 'About Section', 'rawaz-portfolio' ),
			'priority' => 35,
		)
	);

	// About Image
	$wp_customize->add_setting(
		'rawaz_about_image',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'rawaz_about_image',
			array(
				'label'       => __( 'About Section Image', 'rawaz-portfolio' ),
				'description' => __( 'Rekommenderad storlek: 800x800px (kvadratisk). Komprimera till under 150KB.', 'rawaz-portfolio' ),
				'section'     => 'rawaz_about_section',
				'settings'    => 'rawaz_about_image',
			)
		)
	);

	// CTA Section
	$wp_customize->add_section(
		'rawaz_cta_section',
		array(
			'title'    => __( 'CTA Section', 'rawaz-portfolio' ),
			'priority' => 40,
		)
	);

	// CTA Background Image
	$wp_customize->add_setting(
		'rawaz_cta_bg',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'rawaz_cta_bg',
			array(
				'label'       => __( 'CTA Background Image', 'rawaz-portfolio' ),
				'description' => __( 'För bästa parallax-effekt, använd en bild som är 1920x1600-1800px (högre än bred). Komprimera till under 300KB.', 'rawaz-portfolio' ),
				'section'     => 'rawaz_cta_section',
				'settings'    => 'rawaz_cta_bg',
			)
		)
	);

	// Contact Information
	$wp_customize->add_section(
		'rawaz_contact_section',
		array(
			'title'    => __( 'Contact Information', 'rawaz-portfolio' ),
			'priority' => 50,
		)
	);

	// Contact Email
	$wp_customize->add_setting(
		'rawaz_contact_email',
		array(
			'default'           => 'kontakt@rawazkarim.se',
			'sanitize_callback' => 'sanitize_email',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'rawaz_contact_email',
		array(
			'label'   => __( 'Email Address', 'rawaz-portfolio' ),
			'section' => 'rawaz_contact_section',
			'type'    => 'email',
		)
	);

	// Contact Phone
	$wp_customize->add_setting(
		'rawaz_contact_phone',
		array(
			'default'           => '0702486280',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'rawaz_contact_phone',
		array(
			'label'   => __( 'Phone Number', 'rawaz-portfolio' ),
			'section' => 'rawaz_contact_section',
			'type'    => 'text',
		)
	);

	// Testimonials Section
	$wp_customize->add_section(
		'rawaz_testimonials_section',
		array(
			'title'    => __( 'Omdömen', 'rawaz-portfolio' ),
			'priority' => 45,
		)
	);

	// Loop through 3 testimonials
	for ( $i = 1; $i <= 3; $i++ ) {
		// Testimonial Name
		$wp_customize->add_setting(
			"rawaz_testimonial_{$i}_name",
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			"rawaz_testimonial_{$i}_name",
			array(
				'label'   => sprintf( __( 'Omdöme %d - Namn', 'rawaz-portfolio' ), $i ),
				'section' => 'rawaz_testimonials_section',
				'type'    => 'text',
			)
		);

		// Testimonial Company
		$wp_customize->add_setting(
			"rawaz_testimonial_{$i}_company",
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			"rawaz_testimonial_{$i}_company",
			array(
				'label'   => sprintf( __( 'Omdöme %d - Företag', 'rawaz-portfolio' ), $i ),
				'section' => 'rawaz_testimonials_section',
				'type'    => 'text',
			)
		);

		// Testimonial Text
		$wp_customize->add_setting(
			"rawaz_testimonial_{$i}_text",
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_textarea_field',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			"rawaz_testimonial_{$i}_text",
			array(
				'label'   => sprintf( __( 'Omdöme %d - Text', 'rawaz-portfolio' ), $i ),
				'section' => 'rawaz_testimonials_section',
				'type'    => 'textarea',
			)
		);

		// Testimonial Rating
		$wp_customize->add_setting(
			"rawaz_testimonial_{$i}_rating",
			array(
				'default'           => 5,
				'sanitize_callback' => 'absint',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			"rawaz_testimonial_{$i}_rating",
			array(
				'label'       => sprintf( __( 'Omdöme %d - Betyg (1-5 stjärnor)', 'rawaz-portfolio' ), $i ),
				'section'     => 'rawaz_testimonials_section',
				'type'        => 'number',
				'input_attrs' => array(
					'min'  => 1,
					'max'  => 5,
					'step' => 1,
				),
			)
		);
	}

	// Google Analytics Section
	$wp_customize->add_section(
		'rawaz_analytics',
		array(
			'title'    => __( 'Google Analytics', 'rawaz-portfolio' ),
			'priority' => 200,
		)
	);

	// GA4 ID Setting
	$wp_customize->add_setting(
		'rawaz_ga4_id',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		)
	);

	// GA4 ID Control
	$wp_customize->add_control(
		'rawaz_ga4_id',
		array(
			'label'       => __( 'Google Analytics 4 ID', 'rawaz-portfolio' ),
			'description' => __( 'Enter your GA4 Measurement ID (e.g., G-XXXXXXXXXX). Leave empty to disable tracking.', 'rawaz-portfolio' ),
			'section'     => 'rawaz_analytics',
			'type'        => 'text',
		)
	);
}
add_action( 'customize_register', 'rawaz_customize_register' );

