<?php
/**
 * Hero Section Template Part
 *
 * @package RawazPortfolio
 * @since 1.0.0
 */

$hero_bg = get_theme_mod( 'rawaz_hero_bg', '' );
if ( empty( $hero_bg ) ) {
	$hero_bg = RAWAZ_THEME_URI . '/assets/images/Hero-bild.jpg';
}
$hero_title = get_theme_mod( 'rawaz_hero_title', 'Bakom varje företag finns en berättelse som förtjänar att höras.' );
$hero_subtitle = get_theme_mod( 'rawaz_hero_subtitle', 'Jag kan hjälpa dig att skapa en webb och digital närvaro som visar vilka ni är och får kunder att välja just er.' );
$hero_cta_text = get_theme_mod( 'rawaz_hero_cta_text', 'Kontakta mig' );
$hero_cta_link = get_theme_mod( 'rawaz_hero_cta_link', '#kontakt' );
?>

<section id="hem" class="hero">
	<!-- Centered Name at Top (only visible in hero) -->
	<div class="hero__name-top">
		<span>RAWAZ KARIM</span>
	</div>

	<!-- Background Image with Parallax -->
	<div class="hero__background" data-parallax="0.3">
		<img src="<?php echo esc_url( $hero_bg ); ?>" alt="Hero background" loading="eager">
	</div>

	<!-- Gradient Overlay for smooth transition -->
	<div class="hero__overlay"></div>

	<!-- Hero Content -->
	<div class="hero__content">
		<?php if ( $hero_title ) : ?>
			<h1 class="hero__title" data-animate="fade-up">
				<?php echo esc_html( $hero_title ); ?>
			</h1>
		<?php endif; ?>

		<?php if ( $hero_subtitle ) : ?>
			<p class="hero__subtitle" data-animate="fade-up" data-animate-delay="200">
				<?php echo esc_html( $hero_subtitle ); ?>
			</p>
		<?php endif; ?>

		<?php if ( $hero_cta_text && $hero_cta_link ) : ?>
			<div class="hero__cta" data-animate="fade-up" data-animate-delay="400">
				<a href="<?php echo esc_url( $hero_cta_link ); ?>" class="btn btn--primary btn--large">
					<?php echo esc_html( $hero_cta_text ); ?>
				</a>
			</div>
		<?php endif; ?>
	</div>

	<!-- Bottom Info - Only location -->
	<div class="hero__bottom">
		<div class="hero__location">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
				<circle cx="12" cy="10" r="3"></circle>
				<path d="M12 21.7C17.3 17 20 13 20 10a8 8 0 1 0-16 0c0 3 2.7 7 8 11.7z"></path>
			</svg>
			<span>Stockholm, Sverige</span>
		</div>
	</div>
</section>