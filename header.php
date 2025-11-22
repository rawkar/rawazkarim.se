<?php
/**
 * Header Template - Andy Hardy Style
 *
 * @package RawazPortfolio
 * @since 1.0.0
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
	<a class="skip-link" href="#main"><?php esc_html_e( 'Hoppa till innehåll', 'rawaz-portfolio' ); ?></a>

	<header id="masthead" class="site-header">
		<div class="site-header-inner">
			<!-- Logo - Left (moved down) -->
			<div class="site-logo site-logo--offset">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<img src="<?php echo esc_url( RAWAZ_THEME_URI . '/assets/logo/logo.png' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" class="site-logo__image">
				</a>
			</div>

			<!-- Navigation - Right (mobile menu only) -->
			<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Huvudnavigation', 'rawaz-portfolio' ); ?>">
				<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false" aria-label="<?php esc_attr_e( 'Öppna meny', 'rawaz-portfolio' ); ?>">
					<span class="screen-reader-text"><?php esc_html_e( 'Primary Menu', 'rawaz-portfolio' ); ?></span>
					<span class="menu-icon"></span>
				</button>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_id'        => 'primary-menu',
						'container'      => false,
					)
				);
				?>
			</nav>
		</div>
	</header>

	<!-- Social Icons - Fixed Right Side (Mail, Phone, LinkedIn) -->
	<div class="social-icons-fixed">
		<a href="mailto:kontakt@rawazkarim.se" aria-label="Email">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
				<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
				<polyline points="22,6 12,13 2,6"></polyline>
			</svg>
		</a>
		<a href="tel:+46701234567" aria-label="Telefon">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
				<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
			</svg>
		</a>
		<a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
				<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
				<rect x="2" y="9" width="4" height="12"></rect>
				<circle cx="4" cy="4" r="2"></circle>
			</svg>
		</a>
	</div>

	<div id="content" class="site-content">