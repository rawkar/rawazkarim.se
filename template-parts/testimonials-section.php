<?php
/**
 * Testimonials Section Template Part
 *
 * @package RawazPortfolio
 * @since 1.0.0
 */

// Get testimonials from WordPress Customizer
$testimonials = array();
for ( $i = 1; $i <= 3; $i++ ) {
	$name    = get_theme_mod( "rawaz_testimonial_{$i}_name", '' );
	$company = get_theme_mod( "rawaz_testimonial_{$i}_company", '' );
	$text    = get_theme_mod( "rawaz_testimonial_{$i}_text", '' );
	$rating  = get_theme_mod( "rawaz_testimonial_{$i}_rating", 5 );
	
	// Only add if name and text are provided
	if ( ! empty( $name ) && ! empty( $text ) ) {
		$testimonials[] = array(
			'name'    => $name,
			'company' => $company,
			'text'    => $text,
			'rating'  => $rating,
		);
	}
}

?>

<section id="omdomen" class="testimonials-section section-padding">
	<div class="container">
		<div class="section-header text-center">
			<h2 class="section-title" data-animate="fade-up"><?php esc_html_e( 'Omdömen', 'rawaz-portfolio' ); ?></h2>
			<p class="section-intro" data-animate="fade-up" data-animate-delay="100">
				<?php esc_html_e( 'Vad kunder säger om att arbeta med mig', 'rawaz-portfolio' ); ?>
			</p>
		</div>
		
		<?php if ( ! empty( $testimonials ) ) : ?>
			<div class="testimonials__grid">
				<?php
				$delay = 200;
				foreach ( $testimonials as $index => $testimonial ) :
					?>
					
					<article class="testimonial-card" data-animate="fade-up" data-animate-delay="<?php echo esc_attr( $delay ); ?>">
						<!-- Rating Stars -->
						<?php if ( ! empty( $testimonial['rating'] ) ) : ?>
							<div class="testimonial-card__rating">
								<?php
								$rating = intval( $testimonial['rating'] );
								for ( $i = 1; $i <= 5; $i++ ) :
									?>
									<svg width="20" height="20" viewBox="0 0 24 24" fill="<?php echo $i <= $rating ? 'currentColor' : 'none'; ?>" stroke="currentColor" stroke-width="1" class="testimonial-card__star">
										<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
									</svg>
									<?php
								endfor;
								?>
							</div>
						<?php endif; ?>
						
						<!-- Testimonial Text -->
						<blockquote class="testimonial-card__text">
							<?php echo esc_html( $testimonial['text'] ); ?>
						</blockquote>
						
						<!-- Author Info -->
						<footer class="testimonial-card__author">
							<cite class="testimonial-card__name"><?php echo esc_html( $testimonial['name'] ); ?></cite>
							<?php if ( ! empty( $testimonial['company'] ) ) : ?>
								<span class="testimonial-card__company"><?php echo esc_html( $testimonial['company'] ); ?></span>
							<?php endif; ?>
						</footer>
					</article>
					
					<?php
					$delay += 150;
				endforeach;
				?>
			</div>
		<?php else : ?>
			<p class="text-center"><?php esc_html_e( 'Inga omdömen tillgängliga för tillfället.', 'rawaz-portfolio' ); ?></p>
		<?php endif; ?>
	</div>
</section>

