<?php
/**
 * Single Post Template - Enhanced Blog Post
 *
 * @package RawazPortfolio
 * @since 1.0.0
 */

get_header();
?>

<main id="main" class="site-main main-content">
	
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		
		<!-- Article Header -->
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'blog-post' ); ?>>
			
			<header class="blog-post__header">
				<div class="container container--narrow">
					
					<?php rawaz_breadcrumbs(); ?>
					
					<!-- Categories -->
					<?php if ( has_category() ) : ?>
						<div class="blog-post__categories">
							<?php the_category( ' ' ); ?>
						</div>
					<?php endif; ?>
					
					<!-- Title -->
					<h1 class="blog-post__title"><?php the_title(); ?></h1>
					
					<!-- Meta -->
					<div class="blog-post__meta">
						<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
							<?php esc_html_e( 'Publicerad:', 'rawaz-portfolio' ); ?> <?php echo esc_html( get_the_date() ); ?>
						</time>
						<span class="separator">•</span>
						<span><?php echo esc_html( rawaz_reading_time() ); ?> <?php esc_html_e( 'min läsning', 'rawaz-portfolio' ); ?></span>
						<?php if ( get_the_modified_date() !== get_the_date() ) : ?>
							<span class="separator">•</span>
							<time datetime="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>">
								<?php esc_html_e( 'Uppdaterad:', 'rawaz-portfolio' ); ?> <?php echo esc_html( get_the_modified_date() ); ?>
							</time>
						<?php endif; ?>
					</div>
					
				</div>
			</header>
			
			<!-- Featured Image -->
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="blog-post__featured-image">
					<div class="container">
						<?php the_post_thumbnail( 'full', array( 'loading' => 'eager' ) ); ?>
					</div>
				</div>
			<?php endif; ?>
			
			<!-- Article Content -->
			<div class="blog-post__content">
				<div class="container container--narrow">
					<?php
					the_content();
					
					wp_link_pages(
						array(
							'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'rawaz-portfolio' ),
							'after'  => '</div>',
						)
					);
					?>
				</div>
			</div>
			
			<!-- Tags -->
			<?php if ( has_tag() ) : ?>
				<footer class="blog-post__footer">
					<div class="container container--narrow">
						<div class="blog-post__tags">
							<span class="blog-post__tags-label"><?php esc_html_e( 'Taggar:', 'rawaz-portfolio' ); ?></span>
							<?php the_tags( '', ' ', '' ); ?>
						</div>
					</div>
				</footer>
			<?php endif; ?>
			
		</article>
		
		<!-- Author Box -->
		<section class="author-box section-padding">
			<div class="container container--narrow">
				<div class="author-box__content">
					<div class="author-box__avatar">
						<?php echo get_avatar( get_the_author_meta( 'ID' ), 120 ); ?>
					</div>
					<div class="author-box__text">
						<h3 class="author-box__name"><?php esc_html_e( 'Om', 'rawaz-portfolio' ); ?> <?php the_author(); ?></h3>
						<?php if ( get_the_author_meta( 'description' ) ) : ?>
							<p class="author-box__bio"><?php the_author_meta( 'description' ); ?></p>
						<?php else : ?>
							<p class="author-box__bio"><?php esc_html_e( 'Webbutvecklare och kommunikatör som hjälper småföretagare med moderna webbplatser.', 'rawaz-portfolio' ); ?></p>
						<?php endif; ?>
						<a href="<?php echo esc_url( home_url( '/kontakt' ) ); ?>" class="btn btn--secondary btn--small">
							<?php esc_html_e( 'Kontakta mig', 'rawaz-portfolio' ); ?>
						</a>
					</div>
				</div>
			</div>
		</section>
		
		<!-- Related Posts -->
		<?php
		$related = new WP_Query(
			array(
				'post_type'      => 'post',
				'posts_per_page' => 3,
				'post__not_in'   => array( get_the_ID() ),
				'category__in'   => wp_get_post_categories( get_the_ID() ),
			)
		);
		
		if ( $related->have_posts() ) :
			?>
			<section class="related-posts section-padding">
				<div class="container">
					<h2 class="section-title text-center"><?php esc_html_e( 'Relaterade artiklar', 'rawaz-portfolio' ); ?></h2>
					<div class="blog__grid">
						<?php
						while ( $related->have_posts() ) :
							$related->the_post();
							?>
							
							<article class="blog-card">
								<?php if ( has_post_thumbnail() ) : ?>
									<a href="<?php the_permalink(); ?>" class="blog-card__image">
										<?php the_post_thumbnail( 'blog-featured', array( 'loading' => 'lazy' ) ); ?>
									</a>
								<?php endif; ?>
								
								<div class="blog-card__content">
									<time class="blog-card__date"><?php echo esc_html( get_the_date() ); ?></time>
									<h3 class="blog-card__title">
										<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</h3>
									<a href="<?php the_permalink(); ?>" class="blog-card__read-more">
										<?php esc_html_e( 'Läs mer', 'rawaz-portfolio' ); ?> →
									</a>
								</div>
							</article>
							
							<?php
						endwhile;
						wp_reset_postdata();
						?>
					</div>
				</div>
			</section>
		<?php endif; ?>
		
		<!-- Post Navigation -->
		<?php
		the_post_navigation(
			array(
				'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Föregående:', 'rawaz-portfolio' ) . '</span> <span class="nav-title">%title</span>',
				'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Nästa:', 'rawaz-portfolio' ) . '</span> <span class="nav-title">%title</span>',
			)
		);
		?>
		
		<?php
		// Comments
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
		
		<?php
	endwhile;
	?>
	
</main>

<?php
get_footer();
