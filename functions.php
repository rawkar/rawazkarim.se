<?php
/**
 * Rawaz Portfolio Theme Functions
 *
 * @package RawazPortfolio
 * @since 1.0.0
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define theme constants
define( 'RAWAZ_THEME_VERSION', '1.0.0' );
define( 'RAWAZ_THEME_DIR', get_template_directory() );
define( 'RAWAZ_THEME_URI', get_template_directory_uri() );

/**
 * Theme Setup
 */
require_once RAWAZ_THEME_DIR . '/inc/theme-setup.php';

/**
 * Custom Post Types
 */
require_once RAWAZ_THEME_DIR . '/inc/custom-post-types.php';

/**
 * SEO Functions
 */
require_once RAWAZ_THEME_DIR . '/inc/seo-functions.php';

/**
 * Enqueue Styles and Scripts
 */
function rawaz_enqueue_assets() {
	// Main stylesheet
	wp_enqueue_style(
		'rawaz-main-style',
		RAWAZ_THEME_URI . '/assets/css/main.css',
		array(),
		RAWAZ_THEME_VERSION
	);

	// Main JavaScript
	wp_enqueue_script(
		'rawaz-main-js',
		RAWAZ_THEME_URI . '/assets/js/main.js',
		array( 'jquery' ),
		RAWAZ_THEME_VERSION,
		true
	);

	// Parallax JavaScript
	wp_enqueue_script(
		'rawaz-parallax-js',
		RAWAZ_THEME_URI . '/assets/js/parallax.js',
		array( 'jquery' ),
		RAWAZ_THEME_VERSION,
		true
	);

	// Localize script for AJAX
	wp_localize_script(
		'rawaz-main-js',
		'rawazAjax',
		array(
			'ajaxurl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'rawaz-nonce' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'rawaz_enqueue_assets' );

/**
 * Register Navigation Menus
 */
function rawaz_register_menus() {
	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'rawaz-portfolio' ),
			'footer'  => __( 'Footer Menu', 'rawaz-portfolio' ),
		)
	);
}
add_action( 'init', 'rawaz_register_menus' );

/**
 * Register Image Sizes
 */
function rawaz_image_sizes() {
	// Portfolio thumbnail
	add_image_size( 'portfolio-thumbnail', 600, 400, true );
	
	// Portfolio featured
	add_image_size( 'portfolio-featured', 1200, 800, true );
	
	// Blog featured
	add_image_size( 'blog-featured', 1200, 630, true );
}
add_action( 'after_setup_theme', 'rawaz_image_sizes' );

/**
 * Remove WordPress Bloat for Performance
 */
function rawaz_remove_bloat() {
	// Remove emoji scripts
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );

	// Remove embed scripts
	wp_deregister_script( 'wp-embed' );

	// Remove unnecessary header links
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'rest_output_link_wp_head' );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
}
add_action( 'init', 'rawaz_remove_bloat' );

/**
 * Google Analytics 4 Integration (GDPR-aware)
 */
function rawaz_ga4_tracking() {
	$ga4_id = get_theme_mod( 'rawaz_ga4_id', '' );
	
	// Don't track admins and if no GA4 ID is set
	if ( empty( $ga4_id ) || current_user_can( 'manage_options' ) ) {
		return;
	}
	
	?>
	<!-- Google Analytics 4 -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( $ga4_id ); ?>"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());
		gtag('config', '<?php echo esc_js( $ga4_id ); ?>', {
			'anonymize_ip': true,
			'cookie_flags': 'SameSite=None;Secure'
		});
	</script>
	<!-- End Google Analytics 4 -->
	<?php
	// Note: For full GDPR compliance, consider adding cookie consent before tracking
}
add_action( 'wp_head', 'rawaz_ga4_tracking', 10 );

/**
 * Note: Customizer settings are now in /inc/theme-setup.php
 * This keeps all theme setup functions organized in one place.
 */

/**
 * Flush Rewrite Rules on Theme Activation
 */
function rawaz_flush_rewrite_rules() {
	// Register portfolio CPT if function exists
	if ( function_exists( 'rawaz_register_portfolio_cpt' ) ) {
		rawaz_register_portfolio_cpt();
	}
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'rawaz_flush_rewrite_rules' );

/**
 * Security Hardening
 */

// Disable XML-RPC (prevents brute force attacks)
add_filter( 'xmlrpc_enabled', '__return_false' );

// Remove WordPress version from RSS feeds
function rawaz_remove_version() {
	return '';
}
add_filter( 'the_generator', 'rawaz_remove_version' );

// Disable file editing in admin (add to wp-config.php for production)
// define('DISALLOW_FILE_EDIT', true);

/**
 * Performance Optimizations
 */

// Ensure lazy loading is enabled
add_filter( 'wp_lazy_loading_enabled', '__return_true' );

// Clean up WordPress head (additional items)
function rawaz_cleanup_head() {
	remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10 );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
}
add_action( 'init', 'rawaz_cleanup_head' );

