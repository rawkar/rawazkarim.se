<?php
/**
 * Search Results Template
 *
 * @package RawazPortfolio
 * @since 1.0.0
 */

get_header();
?>

<main id="main" class="site-main main-content">
	
	<section class="page-header">
		<div class="container container--narrow">
			<?php rawaz_breadcrumbs(); ?>
			
			<h1 class="page-header__title">
				<?php esc_html_e( 'Sökresultat för:', 'rawaz-portfolio' ); ?> "<?php echo esc_html( get_search_query() ); ?>"
			</h1>
			<p class="page-header__description">
				<?php
				global $wp_query;
				printf(
					esc_html(
						/* translators: %d: number of results */
						_n( '%d resultat hittades', '%d resultat hittades', $wp_query->found_posts, 'rawaz-portfolio' )
					),
					number_format_i18n( $wp_query->found_posts )
				);
				?>
			</p>
		</div>
	</section>
	
	<section class="search-results section-padding">
		<div class="container">
			
			<!-- Search Form -->
			<div class="search-form-wrapper">
				<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<input 
						type="search" 
						class="search-form__input" 
						placeholder="<?php esc_attr_e( 'Sök på webbplatsen...', 'rawaz-portfolio' ); ?>" 
						value="<?php echo esc_attr( get_search_query() ); ?>" 
						name="s" 
						required
						aria-label="<?php esc_attr_e( 'Sök', 'rawaz-portfolio' ); ?>">
					<button type="submit" class="search-form__button btn btn--primary">
						<?php esc_html_e( 'Sök', 'rawaz-portfolio' ); ?>
					</button>
				</form>
			</div>
			
			<?php if ( have_posts() ) : ?>
				
				<div class="blog__grid">
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						
						<article class="blog-card">
							<?php if ( has_post_thumbnail() ) : ?>
								<a href="<?php the_permalink(); ?>" class="blog-card__image">
									<?php the_post_thumbnail( 'blog-featured', array( 'loading' => 'lazy' ) ); ?>
								</a>
							<?php endif; ?>
							
							<div class="blog-card__content">
								<span class="blog-card__type">
									<?php echo get_post_type() === 'post' ? esc_html__( 'Blogg', 'rawaz-portfolio' ) : esc_html__( 'Sida', 'rawaz-portfolio' ); ?>
								</span>
								<h2 class="blog-card__title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h2>
								<p class="blog-card__excerpt">
									<?php
									if ( has_excerpt() ) {
										echo esc_html( wp_trim_words( get_the_excerpt(), 25 ) );
									} else {
										echo esc_html( wp_trim_words( get_the_content(), 25 ) );
									}
									?>
								</p>
								<a href="<?php the_permalink(); ?>" class="blog-card__read-more">
									<?php esc_html_e( 'Läs mer', 'rawaz-portfolio' ); ?> →
								</a>
							</div>
						</article>
						
						<?php
					endwhile;
					?>
				</div>
				
				<!-- Pagination -->
				<nav class="pagination" aria-label="<?php esc_attr_e( 'Sidnavigering', 'rawaz-portfolio' ); ?>">
					<?php
					echo paginate_links(
						array(
							'prev_text' => '← ' . esc_html__( 'Föregående', 'rawaz-portfolio' ),
							'next_text' => esc_html__( 'Nästa', 'rawaz-portfolio' ) . ' →',
							'type'      => 'list',
						)
					);
					?>
				</nav>
				
			<?php else : ?>
				
				<div class="no-results text-center">
					<h2><?php esc_html_e( 'Inga resultat hittades', 'rawaz-portfolio' ); ?></h2>
					<p><?php esc_html_e( 'Försök söka med andra nyckelord eller kontakta mig direkt.', 'rawaz-portfolio' ); ?></p>
					<a href="<?php echo esc_url( home_url( '/kontakt' ) ); ?>" class="btn btn--primary">
						<?php esc_html_e( 'Kontakta mig', 'rawaz-portfolio' ); ?>
					</a>
				</div>
				
			<?php endif; ?>
			
		</div>
	</section>
	
</main>

<?php
get_footer();

