<?php
/**
 * About Section Template Part
 *
 * @package RawazPortfolio
 * @since 1.0.0
 */

$about_page = get_page_by_path( 'om-mig' );
$about_image = get_theme_mod( 'rawaz_about_image', '' );
// Fallback till bild från assets/images om ingen Customizer-bild är satt
if ( empty( $about_image ) ) {
	$about_image = RAWAZ_THEME_URI . '/assets/images/om mig.png';
}
?>

<section id="om-mig" class="about-section section-padding">
	<div class="container">
		<div class="about__grid">
			
			<!-- Image: Slides in from LEFT -->
			<?php if ( $about_image ) : ?>
				<div class="about__image" data-animate="slide-from-left" data-animate-delay="0">
					<img src="<?php echo esc_url( $about_image ); ?>" alt="<?php esc_attr_e( 'Rawaz Karim', 'rawaz-portfolio' ); ?>" loading="lazy">
				</div>
			<?php endif; ?>
			
			<!-- Content: Slides in from RIGHT -->
			<div class="about__content" data-animate="slide-from-right" data-animate-delay="200">
				<h2 class="section-title"><?php esc_html_e( 'Om mig', 'rawaz-portfolio' ); ?></h2>
				
				<div class="about__text">
					<?php
					if ( $about_page ) {
						$excerpt = get_the_excerpt( $about_page->ID );
						if ( $excerpt ) {
							echo wp_kses_post( wpautop( $excerpt ) );
						} else {
							echo '<p>' . esc_html__( 'Jag har arbetat med digital kommunikation i 20 år - från startups till stora organisationer. Den erfarenheten använder jag nu för att hjälpa mindre företag och organisationer skapa en digital närvaro som gör skillnad.', 'rawaz-portfolio' ) . '</p>';
							echo '<p>' . esc_html__( 'Min approach är enkel: förstå vad som gör er unika, översätt det till webb och innehåll som träffar rätt och får kunden att välja just er. Inget komplicerat, bara genomtänkt kommunikation som fungerar.', 'rawaz-portfolio' ) . '</p>';
						}
					} else {
						echo '<p>' . esc_html__( 'Jag har arbetat med digital kommunikation i 20 år - från startups till stora organisationer. Den erfarenheten använder jag nu för att hjälpa mindre företag och organisationer skapa en digital närvaro som gör skillnad.', 'rawaz-portfolio' ) . '</p>';
						echo '<p>' . esc_html__( 'Min approach är enkel: förstå vad som gör er unika, översätt det till webb och innehåll som träffar rätt och får kunden att välja just er. Inget komplicerat, bara genomtänkt kommunikation som fungerar.', 'rawaz-portfolio' ) . '</p>';
					}
					?>
				</div>
				
				<div class="about__skills">
					<span class="skill-tag" data-animate="fade-up" data-animate-delay="100">Kommunikation</span>
					<span class="skill-tag" data-animate="fade-up" data-animate-delay="150">Leda webbprojekt</span>
					<span class="skill-tag" data-animate="fade-up" data-animate-delay="200">Copywriting</span>
					<span class="skill-tag" data-animate="fade-up" data-animate-delay="250">Strategisk kommunikation</span>
					<span class="skill-tag" data-animate="fade-up" data-animate-delay="300">Content</span>
					<span class="skill-tag" data-animate="fade-up" data-animate-delay="350">Webbutveckling</span>
					<span class="skill-tag" data-animate="fade-up" data-animate-delay="400">Adobe Suite</span>
					<span class="skill-tag" data-animate="fade-up" data-animate-delay="450">SEO</span>
					<span class="skill-tag" data-animate="fade-up" data-animate-delay="500">Digital kommunikation</span>
					<span class="skill-tag skill-tag--more" data-animate="fade-up" data-animate-delay="550">+ mycket mer</span>
				</div>
			</div>
			
		</div>
	</div>
</section>
