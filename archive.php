<?php
/**
 * Archive Template - Enhanced Blog Archive
 *
 * @package RawazPortfolio
 * @since 1.0.0
 */

get_header();
?>

<main id="main" class="site-main main-content">
	
	<!-- Blog Header -->
	<section class="page-header page-header--blog">
		<div class="container container--narrow">
			<?php rawaz_breadcrumbs(); ?>
			
			<h1 class="page-header__title">
				<?php
				if ( is_category() ) {
					single_cat_title();
				} elseif ( is_tag() ) {
					single_tag_title();
				} elseif ( is_search() ) {
					echo esc_html__( 'Sökresultat för: ', 'rawaz-portfolio' ) . get_search_query();
				} else {
					echo esc_html__( 'Blogg', 'rawaz-portfolio' );
				}
				?>
			</h1>
			
			<?php if ( is_category() && category_description() ) : ?>
				<p class="page-header__description"><?php echo category_description(); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<!-- Blog Posts Grid -->
	<section class="blog-archive section-padding">
		<div class="container">
			
			<?php if ( have_posts() ) : ?>
				
				<div class="blog__grid blog__grid--archive">
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'blog-card' ); ?>>
							
							<?php if ( has_post_thumbnail() ) : ?>
								<a href="<?php the_permalink(); ?>" class="blog-card__image">
									<?php the_post_thumbnail( 'blog-featured', array( 'loading' => 'lazy' ) ); ?>
								</a>
							<?php endif; ?>
							
							<div class="blog-card__content">
								
								<!-- Meta -->
								<div class="blog-card__meta">
									<time class="blog-card__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
										<?php echo esc_html( get_the_date() ); ?>
									</time>
									<span class="blog-card__separator">•</span>
									<span class="blog-card__reading-time">
										<?php echo esc_html( rawaz_reading_time() ); ?> <?php esc_html_e( 'min läsning', 'rawaz-portfolio' ); ?>
									</span>
								</div>
								
								<!-- Title -->
								<h2 class="blog-card__title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h2>
								
								<!-- Excerpt -->
								<p class="blog-card__excerpt">
									<?php
									if ( has_excerpt() ) {
										echo esc_html( wp_trim_words( get_the_excerpt(), 25 ) );
									} else {
										echo esc_html( wp_trim_words( get_the_content(), 25 ) );
									}
									?>
								</p>
								
								<!-- Categories -->
								<?php if ( has_category() ) : ?>
									<div class="blog-card__categories">
										<?php the_category( ' ' ); ?>
									</div>
								<?php endif; ?>
								
								<!-- Read More -->
								<a href="<?php the_permalink(); ?>" class="blog-card__read-more">
									<?php esc_html_e( 'Läs artikel', 'rawaz-portfolio' ); ?> →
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
					<h2><?php esc_html_e( 'Inga inlägg hittades', 'rawaz-portfolio' ); ?></h2>
					<p><?php esc_html_e( 'Tyvärr kunde vi inte hitta några inlägg som matchar din sökning.', 'rawaz-portfolio' ); ?></p>
					<a href="<?php echo esc_url( home_url( '/blogg' ) ); ?>" class="btn btn--primary">
						<?php esc_html_e( 'Tillbaka till bloggen', 'rawaz-portfolio' ); ?>
					</a>
				</div>
				
			<?php endif; ?>
			
		</div>
	</section>
	
	<!-- Newsletter/CTA Section -->
	<section class="blog-cta section-padding">
		<div class="container container--narrow text-center">
			<h2><?php esc_html_e( 'Håll dig uppdaterad', 'rawaz-portfolio' ); ?></h2>
			<p><?php esc_html_e( 'Få tips och insikter om webbutveckling och digital kommunikation direkt i inboxen.', 'rawaz-portfolio' ); ?></p>
			<a href="<?php echo esc_url( home_url( '/kontakt' ) ); ?>" class="btn btn--primary">
				<?php esc_html_e( 'Kontakta mig', 'rawaz-portfolio' ); ?>
			</a>
		</div>
	</section>
	
</main>

<?php
get_footer();
