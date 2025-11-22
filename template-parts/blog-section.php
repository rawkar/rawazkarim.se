<?php
/**
 * Blog Preview Section Template Part
 *
 * @package RawazPortfolio
 * @since 1.0.0
 */

$blog_query = new WP_Query(
	array(
		'post_type'      => 'post',
		'posts_per_page' => 3,
		'orderby'        => 'date',
		'order'          => 'DESC',
	)
);
?>

<section class="blog-section section-padding">
	<div class="container">
		<h2 class="section-title"><?php esc_html_e( 'Senaste från bloggen', 'rawaz-portfolio' ); ?></h2>
		
		<?php if ( $blog_query->have_posts() ) : ?>
			<div class="blog__grid">
				<?php
				while ( $blog_query->have_posts() ) :
					$blog_query->the_post();
					?>
					
					<article class="blog-card">
						<?php if ( has_post_thumbnail() ) : ?>
							<a href="<?php the_permalink(); ?>" class="blog-card__image">
								<?php the_post_thumbnail( 'blog-featured', array( 'loading' => 'lazy' ) ); ?>
							</a>
						<?php endif; ?>
						
						<div class="blog-card__content">
							<time class="blog-card__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
								<?php echo esc_html( get_the_date() ); ?>
							</time>
							
							<h3 class="blog-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h3>
							
							<?php if ( has_excerpt() ) : ?>
								<p class="blog-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
							<?php else : ?>
								<p class="blog-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_content(), 20 ) ); ?></p>
							<?php endif; ?>
							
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
			
			<div class="text-center" style="margin-top: var(--space-xl);">
				<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/blogg/' ) ); ?>" class="btn btn--secondary">
					<?php esc_html_e( 'Se alla artiklar', 'rawaz-portfolio' ); ?>
				</a>
			</div>
		<?php else : ?>
			<p class="text-center"><?php esc_html_e( 'Inga blogginlägg hittades.', 'rawaz-portfolio' ); ?></p>
		<?php endif; ?>
	</div>
</section>

