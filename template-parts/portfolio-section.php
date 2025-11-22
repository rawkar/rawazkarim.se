<?php
/**
 * Portfolio Section Template Part - Andy Hardy Style (Scattered Layout)
 *
 * @package RawazPortfolio
 * @since 1.0.0
 */

// Get portfolio items from custom post type
$portfolio_query = new WP_Query(
	array(
		'post_type'      => 'portfolio',
		'posts_per_page' => 6,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
	)
);

// Fallback portfolio items using static images if no posts exist
$fallback_items = array(
	array(
		'title' => 'Wolf Creative',
		'image' => RAWAZ_THEME_URI . '/assets/Portfolio-bilder/wolf creative.png',
		'url' => '#',
	),
	array(
		'title' => 'Adam Tensta',
		'image' => RAWAZ_THEME_URI . '/assets/Portfolio-bilder/adam.png',
		'url' => '#',
	),
	array(
		'title' => 'Linda Jägerström',
		'image' => RAWAZ_THEME_URI . '/assets/Portfolio-bilder/linda.png',
		'url' => '#',
	),
);
?>

<section id="portfolio" class="portfolio-section">
	<div class="container">
		<div class="section-header text-center">
			<h2 class="section-title" data-animate="fade-up"><?php esc_html_e( 'Projekt', 'rawaz-portfolio' ); ?></h2>
		</div>

		<?php if ( $portfolio_query->have_posts() ) : ?>
			<!-- Scattered Layout for Portfolio -->
			<div class="portfolio__scattered">
				<?php
				$index = 1;
				while ( $portfolio_query->have_posts() ) :
					$portfolio_query->the_post();
					$case_url = get_post_meta( get_the_ID(), '_rawaz_case_url', true );
					$client_name = get_post_meta( get_the_ID(), '_rawaz_client_name', true );
					?>
					<div class="portfolio-item portfolio-item--<?php echo esc_attr( $index ); ?>"
					     data-case-url="<?php echo esc_attr( $case_url ); ?>"
					     data-parallax-item="<?php echo esc_attr( 0.1 * $index ); ?>"
					     data-animate="fade-up"
					     data-animate-delay="<?php echo esc_attr( $index * 100 ); ?>">
						<?php if ( has_post_thumbnail() ) : ?>
							<img src="<?php echo esc_url( get_the_post_thumbnail_url( get_the_ID(), 'large' ) ); ?>"
							     alt="<?php the_title_attribute(); ?>"
							     class="portfolio-item__image"
							     loading="lazy">
						<?php endif; ?>
						<div class="portfolio-item__overlay">
							<span class="portfolio-item__title"><?php the_title(); ?></span>
						</div>
					</div>
					<?php
					$index++;
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<!-- Fallback: Grid Layout with Static Images -->
			<div class="portfolio__grid">
				<?php foreach ( $fallback_items as $index => $item ) : ?>
					<div class="portfolio-card"
					     data-case-url="<?php echo esc_attr( $item['url'] ); ?>"
					     data-animate="fade-up"
					     data-animate-delay="<?php echo esc_attr( ( $index + 1 ) * 150 ); ?>">
						<div class="portfolio-card__image-wrapper">
							<img src="<?php echo esc_url( $item['image'] ); ?>"
							     alt="<?php echo esc_attr( $item['title'] ); ?>"
							     class="portfolio-card__image"
							     loading="lazy">
							<div class="portfolio-card__overlay">
								<div class="portfolio-card__content">
									<h3 class="portfolio-card__title"><?php echo esc_html( $item['title'] ); ?></h3>
								</div>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<!-- Portfolio Modal/Iframe Viewer -->
<div class="portfolio-modal" id="portfolioModal" aria-modal="true" role="dialog" aria-labelledby="portfolio-modal-title">
	<div class="portfolio-modal__overlay"></div>
	<div class="portfolio-modal__container">
		<button class="portfolio-modal__close" aria-label="<?php esc_attr_e( 'Stäng modal', 'rawaz-portfolio' ); ?>">
			<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
				<line x1="18" y1="6" x2="6" y2="18"></line>
				<line x1="6" y1="6" x2="18" y2="18"></line>
			</svg>
		</button>
		<div class="portfolio-modal__header">
			<h3 class="portfolio-modal__title" id="portfolio-modal-title"></h3>
			<a href="#" class="portfolio-modal__external" target="_blank" rel="noopener">
				<?php esc_html_e( 'Öppna i ny flik', 'rawaz-portfolio' ); ?> →
			</a>
		</div>
		<div class="portfolio-modal__iframe-wrapper">
			<iframe class="portfolio-modal__iframe" src="" frameborder="0" allowfullscreen></iframe>
		</div>
	</div>
</div>