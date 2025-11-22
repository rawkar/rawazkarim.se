<?php
/**
 * Footer Template - Andy Hardy Style
 *
 * @package RawazPortfolio
 * @since 1.0.0
 */

$contact_email = get_theme_mod( 'rawaz_contact_email', 'kontakt@rawazkarim.se' );
$contact_phone = '0702486280';
$contact_address = 'Tulegatan 53, 153 55 Stockholm';
?>

	</div><!-- #content -->

	<footer id="colophon" class="site-footer">
		<div class="container">
			<!-- Footer Title -->
			<h2 class="footer__title" id="kontakt" data-animate="fade-up">Kontakta mig</h2>

			<!-- Contact Links - Compact -->
			<div class="footer__contact-links" data-animate="fade-up" data-animate-delay="100">
				<a href="tel:+46<?php echo esc_attr( substr( $contact_phone, 1 ) ); ?>" class="footer__link">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
						<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
					</svg>
					<span><?php echo esc_html( $contact_phone ); ?></span>
				</a>
				<a href="mailto:<?php echo esc_attr( $contact_email ); ?>" class="footer__link">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
						<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
						<polyline points="22,6 12,13 2,6"></polyline>
					</svg>
					<span><?php echo esc_html( $contact_email ); ?></span>
				</a>
				<a href="https://maps.google.com/?q=<?php echo esc_attr( urlencode( $contact_address ) ); ?>" target="_blank" rel="noopener noreferrer" class="footer__link">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
						<circle cx="12" cy="10" r="3"></circle>
						<path d="M12 21.7C17.3 17 20 13 20 10a8 8 0 1 0-16 0c0 3 2.7 7 8 11.7z"></path>
					</svg>
					<span><?php echo esc_html( $contact_address ); ?></span>
				</a>
			</div>

			<!-- Divider -->
			<div class="footer__divider"></div>

			<!-- Bottom Row -->
			<div class="footer__bottom">
				<!-- Logo -->
				<div class="footer__logo">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
						<img src="<?php echo esc_url( RAWAZ_THEME_URI . '/assets/logo/logo.png' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
					</a>
				</div>

				<!-- Tagline -->
				<p class="footer__tagline">Rawaz Karim, digital kommunikatör och webbutvecklare</p>

				<!-- Copyright -->
				<p class="footer__copyright">
					&copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. Alla rättigheter förbehållna.
				</p>
			</div>
		</div>
	</footer>
</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
