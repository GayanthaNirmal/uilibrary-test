<?php
/**
 * Site header: liquid-glass navbar.
 *
 * @package uilibrary
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<nav class="uilib-nav" aria-label="<?php esc_attr_e( 'Main navigation', 'uilibrary' ); ?>">
	<div class="uilib-nav__inner">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="uilib-nav__logo liquid-glass" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			<?php bloginfo( 'name' ); ?>
		</a>

		<div class="uilib-nav__links liquid-glass">
			<?php uilib_nav_links(); ?>
		</div>

		<div class="uilib-nav__right">
			<a href="<?php echo esc_url( uilib_page_url( 'donate' ) ); ?>" class="uilib-nav__donate">
				<?php esc_html_e( 'Donate', 'uilibrary' ); ?>
				<svg class="uilib-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
			</a>
			<button type="button" class="uilib-nav__burger liquid-glass" data-uilib-menu-toggle aria-label="<?php esc_attr_e( 'Open menu', 'uilibrary' ); ?>" aria-expanded="false">
				<svg class="uilib-icon uilib-icon--menu" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
				<svg class="uilib-icon uilib-icon--close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
			</button>
		</div>
	</div>

	<div class="uilib-nav__mobile" data-uilib-mobile-menu>
		<div class="uilib-nav__mobile-panel liquid-glass">
			<?php uilib_nav_links(); ?>
			<a href="<?php echo esc_url( uilib_page_url( 'donate' ) ); ?>" class="uilib-nav__mobile-donate">
				<?php esc_html_e( 'Donate', 'uilibrary' ); ?>
				<svg class="uilib-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
			</a>
		</div>
	</div>
</nav>

<main class="uilib-main">
