<?php
/**
 * Call to Action Section Template Part
 *
 * @package RawazPortfolio
 * @since 1.0.0
 */

$cta_bg = get_theme_mod( 'rawaz_cta_bg', '' );
// Fallback till bild från assets/images om ingen Customizer-bild är satt
if ( empty( $cta_bg ) ) {
	$cta_bg = RAWAZ_THEME_URI . '/assets/images/CTA-bild.jpg';
}
$contact_email = get_theme_mod( 'rawaz_contact_email', 'kontakt@rawazkarim.se' );
$contact_phone = get_theme_mod( 'rawaz_contact_phone', '0702486280' );
?>

<section id="kontakt" class="cta-section section-padding parallax-bg" data-parallax-speed="0.4">
	<!-- Parallax background -->
	<div class="parallax-bg__inner" style="background-image: url('<?php echo esc_url( $cta_bg ); ?>');"></div>
	
	<!-- Dark overlay -->
	<div class="cta__overlay"></div>
	
	<div class="cta__content">
		<div class="container container--narrow text-center">
			<h2 class="cta__title" data-animate="fade-up">
				<?php esc_html_e( 'Redo att ta nästa steg?', 'rawaz-portfolio' ); ?>
			</h2>
			
			<p class="cta__text" data-animate="fade-up" data-animate-delay="100">
				<?php esc_html_e( 'Låt oss prata om hur jag kan hjälpa dig skapa en webbplats som lyfter ditt företag.', 'rawaz-portfolio' ); ?>
			</p>
			
			<div class="cta__buttons" data-animate="fade-up" data-animate-delay="200">
				<?php if ( $contact_email ) : ?>
					<a href="mailto:<?php echo esc_attr( $contact_email ); ?>" class="btn btn--primary btn--large">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 8px; vertical-align: middle;">
							<path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
						</svg>
						<?php esc_html_e( 'Skicka e-post', 'rawaz-portfolio' ); ?>
					</a>
				<?php endif; ?>
				
				<?php if ( $contact_phone ) : ?>
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $contact_phone ) ); ?>" class="btn btn--ghost btn--large">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 8px; vertical-align: middle;">
							<path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
						</svg>
						<?php esc_html_e( 'Ring mig', 'rawaz-portfolio' ); ?>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
