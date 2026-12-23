<?php defined( 'ABSPATH' ) || exit; ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#04050c">
<link rel="preload" href="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/fonts/chakra-petch-latin-700-normal.woff2' ); ?>" as="font" type="font/woff2" crossorigin>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main"><?php esc_html_e( 'Skip to content', 'replex' ); ?></a>
<header class="top">
	<div class="top__bar">
		<?php if ( has_custom_logo() ) : ?>
			<?php the_custom_logo(); ?>
		<?php else : ?>
			<a class="top__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( replex_cyber_asset( 'logo.webp' ) ); ?>" alt="Replex Solutions" width="900" height="183"></a>
		<?php endif; ?>
		<button class="top__toggle" type="button" aria-expanded="false" aria-controls="nav"><?php esc_html_e( 'Menu', 'replex' ); ?></button>
		<nav id="nav" class="top__nav" aria-label="<?php esc_attr_e( 'Main', 'replex' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'menu',
					'depth'          => 1,
					'fallback_cb'    => 'replex_fallback_menu',
				)
			);
			?>
		</nav>
	</div>
</header>
<main id="main">
