<?php
/**
 * Services Section Template Part - Andy Hardy Style with Original Content
 *
 * @package RawazPortfolio
 * @since 1.0.0
 */
?>

<section id="tjanster" class="services-section">
	<div class="container">
		<div class="section-header text-center">
			<h2 class="section-title" data-animate="fade-up"><?php esc_html_e( 'Tjänster', 'rawaz-portfolio' ); ?></h2>
			<p class="section-intro" data-animate="fade-up" data-animate-delay="100">
				<?php esc_html_e( 'Jag hjälper småföretagare och organisationer med moderna, användarvänliga webbplatser', 'rawaz-portfolio' ); ?>
			</p>
		</div>

		<div class="services__grid">
			<!-- Card 1: Nya webbplatser -->
			<div class="service-card service-card--icon" data-animate="fade-up" data-animate-delay="200">
				<div class="service-card__icon-wrapper">
					<div class="service-card__icon-bg"></div>
					<div class="service-card__icon">
						<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							<rect x="2" y="3" width="20" height="14" rx="2"></rect>
							<line x1="8" y1="21" x2="16" y2="21"></line>
							<line x1="12" y1="17" x2="12" y2="21"></line>
						</svg>
					</div>
				</div>
				<div class="service-card__content">
					<h3 class="service-card__title"><?php esc_html_e( 'Nya webbplatser', 'rawaz-portfolio' ); ?></h3>
					<p class="service-card__description">
						<?php esc_html_e( 'Skräddarsydda WordPress-lösningar från grunden. Jag skapar moderna, snabba och SEO-optimerade webbplatser som passar ditt företag.', 'rawaz-portfolio' ); ?>
					</p>
				</div>
			</div>

			<!-- Card 2: Ombyggnad & uppgradering -->
			<div class="service-card service-card--icon" data-animate="fade-up" data-animate-delay="300">
				<div class="service-card__icon-wrapper">
					<div class="service-card__icon-bg"></div>
					<div class="service-card__icon">
						<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							<polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
							<polyline points="17 6 23 6 23 12"></polyline>
						</svg>
					</div>
				</div>
				<div class="service-card__content">
					<h3 class="service-card__title"><?php esc_html_e( 'Ombyggnad & uppgradering', 'rawaz-portfolio' ); ?></h3>
					<p class="service-card__description">
						<?php esc_html_e( 'Modernisera din befintliga webbplats. Jag förbättrar design, prestanda och användarvänlighet för att hålla din sajt relevant.', 'rawaz-portfolio' ); ?>
					</p>
				</div>
			</div>

			<!-- Card 3: Kommunikation & innehåll -->
			<div class="service-card service-card--icon" data-animate="fade-up" data-animate-delay="400">
				<div class="service-card__icon-wrapper">
					<div class="service-card__icon-bg"></div>
					<div class="service-card__icon">
						<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
							<line x1="9" y1="10" x2="15" y2="10"></line>
							<line x1="9" y1="14" x2="13" y2="14"></line>
						</svg>
					</div>
				</div>
				<div class="service-card__content">
					<h3 class="service-card__title"><?php esc_html_e( 'Kommunikation & innehåll', 'rawaz-portfolio' ); ?></h3>
					<p class="service-card__description">
						<?php esc_html_e( 'Strategisk kommunikation och content creation. Jag hjälper dig skapa tydliga budskap som når fram till din målgrupp.', 'rawaz-portfolio' ); ?>
					</p>
				</div>
			</div>
		</div>
	</div>
</section>