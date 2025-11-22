<?php
/**
 * Front Page Template - Andy Hardy Style
 *
 * @package RawazPortfolio
 * @since 1.0.0
 */

get_header();
?>

<main id="main" class="site-main">
	<?php
	// Hero Section - Fullscreen with parallax
	get_template_part( 'template-parts/hero-section' );

	// Services Section - Card grid with images
	get_template_part( 'template-parts/services-section' );

	// Portfolio/Projects Section - Scattered layout
	get_template_part( 'template-parts/portfolio-section' );

	// About Section - Om mig
	get_template_part( 'template-parts/about-section' );
	?>
</main>

<?php
get_footer();