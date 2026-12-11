<?php
/**
 * 404 page.
 *
 * @package uilibrary
 */

get_header();
?>

<section class="uilib-page uilib-404">
	<p class="uilib-page-tagline"><?php esc_html_e( 'Lost in the void', 'uilibrary' ); ?></p>
	<h1 class="uilib-page-hugetitle">404</h1>
	<p class="uilib-404__text"><?php esc_html_e( 'That page has drifted off into deep space.', 'uilibrary' ); ?></p>
	<div class="uilib-hero__cta">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="uilib-btn-white"><?php esc_html_e( 'Back home', 'uilibrary' ); ?></a>
	</div>
</section>

<?php get_footer(); ?>
