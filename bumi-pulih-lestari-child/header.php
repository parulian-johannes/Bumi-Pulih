<?php
/**
 * Header template backup.
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'bumi-pulih-lestari' ); ?></a>

<header class="site-header site-header--band" id="site-header">
	<div class="site-header__inner">
		<div class="site-branding">
			<a class="site-branding__link" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else :
					$fallback_path = get_stylesheet_directory() . '/assets/img/logo-bpl.jpeg';
					$fallback_url  = get_stylesheet_directory_uri() . '/assets/img/logo-bpl.jpeg';
					if ( file_exists( $fallback_path ) ) : ?>
						<img src="<?php echo esc_url( $fallback_url ); ?>" class="site-branding__logo" alt="<?php echo esc_attr( bpl_get_company_name() ); ?>" />
					<?php else : ?>
						<span class="site-branding__mark">BPL</span>
						<span class="site-branding__text"><?php echo esc_html( bpl_get_company_name() ); ?></span>
					<?php endif;
				endif; ?>
			</a>
		</div>

		<nav class="site-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'bumi-pulih-lestari' ); ?>">
			<button class="site-nav__toggle" aria-expanded="false" aria-controls="primary-menu"><?php esc_html_e( 'Menu', 'bumi-pulih-lestari' ); ?></button>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_id'        => 'primary-menu',
					'container'      => false,
					'menu_class'     => 'site-nav__menu',
					'fallback_cb'    => 'bpl_primary_menu_fallback',
				)
			);
			?>
		</nav>

		<a class="btn btn--small btn--whatsapp" href="<?php echo esc_url( bpl_get_whatsapp_link( 'Halo Bumi Pulih Lestari, saya ingin konsultasi.' ) ); ?>" target="_blank" rel="noopener noreferrer">
			<?php esc_html_e( 'Contact Us', 'bumi-pulih-lestari' ); ?>
		</a>
	</div>
</header>

<div id="content" class="site-content">
