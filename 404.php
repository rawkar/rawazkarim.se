<?php
/**
 * 404 Error Template - Enhanced
 *
 * @package RawazPortfolio
 * @since 1.0.0
 */

get_header();
?>

<main id="main" class="site-main main-content">
	
	<section class="error-404 section-padding">
		<div class="container container--narrow text-center">
			
			<div class="error-404__content">
				<h1 class="error-404__title">404</h1>
				<h2 class="error-404__subtitle"><?php esc_html_e( 'Sidan hittades inte', 'rawaz-portfolio' ); ?></h2>
				<p class="error-404__text">
					<?php esc_html_e( 'Tyvärr kunde vi inte hitta sidan du letar efter. Den kan ha flyttats eller raderas.', 'rawaz-portfolio' ); ?>
				</p>
				
				<!-- Search Form -->
				<div class="error-404__search">
					<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
						<input 
							type="search" 
							class="search-form__input" 
							placeholder="<?php esc_attr_e( 'Sök på webbplatsen...', 'rawaz-portfolio' ); ?>" 
							name="s"
							aria-label="<?php esc_attr_e( 'Sök', 'rawaz-portfolio' ); ?>">
						<button type="submit" class="search-form__button btn btn--primary">
							<?php esc_html_e( 'Sök', 'rawaz-portfolio' ); ?>
						</button>
					</form>
				</div>
				
				<!-- Quick Links -->
				<div class="error-404__links">
					<a href="<?php echo esc_url( home_url() ); ?>" class="btn btn--primary">
						<?php esc_html_e( 'Gå till startsidan', 'rawaz-portfolio' ); ?>
					</a>
					<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/blogg' ) ); ?>" class="btn btn--secondary">
						<?php esc_html_e( 'Läs bloggen', 'rawaz-portfolio' ); ?>
					</a>
					<a href="<?php echo esc_url( home_url( '/kontakt' ) ); ?>" class="btn btn--ghost">
						<?php esc_html_e( 'Kontakta mig', 'rawaz-portfolio' ); ?>
					</a>
				</div>
				
				<!-- Popular Posts -->
				<?php
				$popular = new WP_Query(
					array(
						'post_type'      => 'post',
						'posts_per_page' => 3,
						'orderby'        => 'comment_count',
						'order'          => 'DESC',
					)
				);
				
				if ( $popular->have_posts() ) :
					?>
					<div class="error-404__popular">
						<h3><?php esc_html_e( 'Populära artiklar', 'rawaz-portfolio' ); ?></h3>
						<ul class="error-404__popular-list">
							<?php
							while ( $popular->have_posts() ) :
								$popular->the_post();
								?>
								<li>
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</li>
								<?php
							endwhile;
							wp_reset_postdata();
							?>
						</ul>
					</div>
				<?php endif; ?>
				
			</div>
			
		</div>
	</section>
	
</main>

<?php
get_footer();
