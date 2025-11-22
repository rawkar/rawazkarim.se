<?php
/**
 * SEO Functions
 *
 * @package RawazPortfolio
 * @since 1.0.0
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enhanced SEO Meta Tags
 */
function rawaz_seo_meta_tags() {
	if ( is_singular() ) {
		global $post;
		
		// Meta description
		$description = '';
		if ( has_excerpt() ) {
			$description = wp_trim_words( get_the_excerpt(), 25 );
		} else {
			$description = wp_trim_words( strip_tags( $post->post_content ), 25 );
		}
		
		// Output meta tags
		if ( ! empty( $description ) ) {
			echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( $description ) ) . '">' . "\n";
		}
		
		// Open Graph tags for social sharing
		echo '<meta property="og:title" content="' . esc_attr( get_the_title() ) . '">' . "\n";
		if ( ! empty( $description ) ) {
			echo '<meta property="og:description" content="' . esc_attr( wp_strip_all_tags( $description ) ) . '">' . "\n";
		}
		echo '<meta property="og:type" content="article">' . "\n";
		echo '<meta property="og:url" content="' . esc_url( get_permalink() ) . '">' . "\n";
		
		if ( has_post_thumbnail() ) {
			$thumbnail = wp_get_attachment_image_src( get_post_thumbnail_id(), 'large' );
			if ( $thumbnail ) {
				echo '<meta property="og:image" content="' . esc_url( $thumbnail[0] ) . '">' . "\n";
				echo '<meta property="og:image:width" content="' . esc_attr( $thumbnail[1] ) . '">' . "\n";
				echo '<meta property="og:image:height" content="' . esc_attr( $thumbnail[2] ) . '">' . "\n";
			}
		}
		
		// Twitter Card
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
		echo '<meta name="twitter:title" content="' . esc_attr( get_the_title() ) . '">' . "\n";
		if ( ! empty( $description ) ) {
			echo '<meta name="twitter:description" content="' . esc_attr( wp_strip_all_tags( $description ) ) . '">' . "\n";
		}
		if ( has_post_thumbnail() ) {
			$thumbnail = wp_get_attachment_image_src( get_post_thumbnail_id(), 'large' );
			if ( $thumbnail ) {
				echo '<meta name="twitter:image" content="' . esc_url( $thumbnail[0] ) . '">' . "\n";
			}
		}
	}
	
	// Homepage specific
	if ( is_front_page() ) {
		$site_description = get_bloginfo( 'description' );
		if ( ! empty( $site_description ) ) {
			echo '<meta name="description" content="' . esc_attr( $site_description ) . '">' . "\n";
		}
	}
}
add_action( 'wp_head', 'rawaz_seo_meta_tags', 1 );

/**
 * Enhanced Schema.org Structured Data
 */
function rawaz_schema_markup() {
	// Homepage - ProfessionalService schema
	if ( is_front_page() ) {
		$contact_email = get_theme_mod( 'rawaz_contact_email', '' );
		$contact_phone = get_theme_mod( 'rawaz_contact_phone', '' );
		
		$schema = array(
			'@context' => 'https://schema.org',
			'@type'    => 'ProfessionalService',
			'name'     => get_bloginfo( 'name' ) . ' - Webb & Kommunikation',
			'description' => get_bloginfo( 'description' ) ?: 'Webbutvecklare och kommunikatör som hjälper småföretagare med moderna webbplatser',
			'url'      => home_url(),
		);
		
		if ( ! empty( $contact_phone ) ) {
			$schema['telephone'] = $contact_phone;
		}
		
		if ( ! empty( $contact_email ) ) {
			$schema['email'] = $contact_email;
		}
		
		$schema['address'] = array(
			'@type' => 'PostalAddress',
			'addressCountry' => 'SE',
		);
		
		$schema['priceRange'] = '$$';
		$schema['areaServed'] = 'SE';
		$schema['serviceType'] = array(
			'Webbutveckling',
			'WordPress',
			'Webbdesign',
			'Digital kommunikation',
		);
		
		if ( has_custom_logo() ) {
			$logo_id = get_theme_mod( 'custom_logo' );
			$logo    = wp_get_attachment_image_src( $logo_id, 'full' );
			if ( $logo ) {
				$schema['logo'] = $logo[0];
			}
		}
		
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) . '</script>' . "\n";
	}
	
	// Article schema for blog posts
	if ( is_single() && get_post_type() === 'post' ) {
		global $post;
		
		$schema = array(
			'@context' => 'https://schema.org',
			'@type'    => 'BlogPosting',
			'headline' => get_the_title(),
			'description' => has_excerpt() ? wp_trim_words( get_the_excerpt(), 25 ) : wp_trim_words( get_the_content(), 25 ),
			'datePublished' => get_the_date( 'c' ),
			'dateModified' => get_the_modified_date( 'c' ),
			'author' => array(
				'@type' => 'Person',
				'name'  => get_the_author(),
			),
			'publisher' => array(
				'@type' => 'Organization',
				'name'  => get_bloginfo( 'name' ),
			),
		);
		
		if ( has_custom_logo() ) {
			$logo_id = get_theme_mod( 'custom_logo' );
			$logo    = wp_get_attachment_image_src( $logo_id, 'full' );
			if ( $logo ) {
				$schema['publisher']['logo'] = array(
					'@type' => 'ImageObject',
					'url'   => $logo[0],
				);
			}
		}
		
		if ( has_post_thumbnail() ) {
			$thumbnail = wp_get_attachment_image_src( get_post_thumbnail_id(), 'large' );
			if ( $thumbnail ) {
				$schema['image'] = $thumbnail[0];
			}
		}
		
		$schema['mainEntityOfPage'] = array(
			'@type' => 'WebPage',
			'@id'   => get_permalink(),
		);
		
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) . '</script>' . "\n";
	}
}
add_action( 'wp_head', 'rawaz_schema_markup', 5 );

/**
 * Enhanced Breadcrumbs Function
 */
function rawaz_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}
	
	echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'rawaz-portfolio' ) . '">';
	echo '<ol class="breadcrumbs__list">';
	
	// Home link
	echo '<li class="breadcrumbs__item"><a href="' . esc_url( home_url() ) . '">' . esc_html__( 'Hem', 'rawaz-portfolio' ) . '</a></li>';
	
	if ( is_category() || is_single() ) {
		if ( is_single() ) {
			$category = get_the_category();
			if ( ! empty( $category ) ) {
				echo '<li class="breadcrumbs__item"><a href="' . esc_url( get_category_link( $category[0]->term_id ) ) . '">' . esc_html( $category[0]->name ) . '</a></li>';
			}
			echo '<li class="breadcrumbs__item" aria-current="page">' . esc_html( get_the_title() ) . '</li>';
		} else {
			echo '<li class="breadcrumbs__item" aria-current="page">' . esc_html( single_cat_title( '', false ) ) . '</li>';
		}
	} elseif ( is_page() ) {
		echo '<li class="breadcrumbs__item" aria-current="page">' . esc_html( get_the_title() ) . '</li>';
	} elseif ( is_search() ) {
		echo '<li class="breadcrumbs__item" aria-current="page">' . esc_html__( 'Sökresultat', 'rawaz-portfolio' ) . '</li>';
	} elseif ( is_404() ) {
		echo '<li class="breadcrumbs__item" aria-current="page">' . esc_html__( 'Sidan hittades inte', 'rawaz-portfolio' ) . '</li>';
	} elseif ( is_archive() ) {
		echo '<li class="breadcrumbs__item" aria-current="page">' . esc_html( get_the_archive_title() ) . '</li>';
	}
	
	echo '</ol>';
	echo '</nav>';
}

/**
 * Calculate Reading Time
 */
function rawaz_reading_time() {
	$content = get_post_field( 'post_content', get_the_ID() );
	$word_count = str_word_count( strip_tags( $content ) );
	$reading_time = ceil( $word_count / 200 ); // Average reading speed: 200 words/min
	
	return max( 1, $reading_time ); // Minimum 1 minute
}

/**
 * XML Sitemap Support (WordPress 5.5+)
 */
function rawaz_sitemap_post_types( $post_types ) {
	$post_types[] = 'portfolio';
	return $post_types;
}
add_filter( 'wp_sitemaps_post_types', 'rawaz_sitemap_post_types' );

/**
 * Add Alt Text Reminder in Admin
 */
function rawaz_alt_text_reminder() {
	?>
	<script>
	jQuery(document).ready(function($) {
		// Add reminder when uploading images
		$('body').on('DOMNodeInserted', function(e) {
			if ($(e.target).hasClass('media-frame')) {
				setTimeout(function() {
					$('.attachment-details .setting[data-setting="alt"] label').append('<span class="description" style="color: #d63638; font-weight: bold;"> * ' + '<?php echo esc_js( __( 'Required for SEO', 'rawaz-portfolio' ) ); ?>' + '</span>');
				}, 100);
			}
		});
	});
	</script>
	<?php
}
add_action( 'admin_footer', 'rawaz_alt_text_reminder' );

/**
 * Image Alt Text Reminder in Media Library
 */
function rawaz_image_alt_reminder( $form_fields, $post ) {
	if ( empty( $post->post_parent ) ) {
		$form_fields['post_title']['helps'] = __( 'SEO-tips: Ge bilden en beskrivande titel', 'rawaz-portfolio' );
	}
	
	if ( isset( $form_fields['image_alt'] ) ) {
		$form_fields['image_alt']['helps'] = __( 'SEO-tips: Alt-text är viktigt för sökmotorer och tillgänglighet. Beskriv vad som syns i bilden.', 'rawaz-portfolio' );
	}
	
	return $form_fields;
}
add_filter( 'attachment_fields_to_edit', 'rawaz_image_alt_reminder', 10, 2 );

/**
 * Clean Permalink Structure
 */
function rawaz_portfolio_permalink( $permalink, $post ) {
	if ( 'portfolio' === $post->post_type ) {
		$permalink = home_url( '/portfolio/' . $post->post_name . '/' );
	}
	return $permalink;
}
add_filter( 'post_type_link', 'rawaz_portfolio_permalink', 10, 2 );
