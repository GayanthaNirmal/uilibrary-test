<?php
/**
 * Template Name: Donate (UILibrary)
 *
 * Buy Me a Coffee card — set the link in Customizer → UILibrary Settings.
 *
 * @package uilibrary
 */

get_header();

$bmc_url = get_theme_mod( 'uilib_donate_url', 'https://www.buymeacoffee.com/gayantha' );

while ( have_posts() ) :
	the_post();
	?>
	<section class="uilib-page uilib-donate">
		<p class="uilib-page-tagline"><?php esc_html_e( 'Fuel the next free animation', 'uilibrary' ); ?></p>

		<h1 class="uilib-page-hugetitle" aria-label="<?php the_title_attribute(); ?>">DONATE&nbsp;ME</h1>

		<div class="uilib-donate__wrap">
			<div class="uilib-panelcard uilib-donate__card">
				<div class="uilib-donate__cup">
					<svg class="uilib-icon uilib-donate__coffee" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 2v2"/><path d="M14 2v2"/><path d="M16 8a1 1 0 0 1 1 1v8a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1h14a4 4 0 1 1 0 8h-1"/><path d="M6 2v2"/></svg>
					<span class="steam" style="left:38%"></span>
					<span class="steam" style="left:50%;animation-delay:.6s"></span>
					<span class="steam" style="left:62%;animation-delay:1.2s"></span>
				</div>

				<?php if ( trim( get_the_content() ) !== '' ) : ?>
					<div class="uilib-donate__content"><?php the_content(); ?></div>
				<?php else : ?>
					<p class="uilib-donate__lead"><?php esc_html_e( 'Every animation here is free — and always will be.', 'uilibrary' ); ?></p>
					<p class="uilib-donate__sub"><?php esc_html_e( 'If these animations saved you time or made your project shine, you can buy me a coffee.', 'uilibrary' ); ?></p>
				<?php endif; ?>

				<a href="<?php echo esc_url( $bmc_url ); ?>" target="_blank" rel="noopener noreferrer" class="donate-glow uilib-donate-pill uilib-donate-pill--big">
					<span>
						<svg class="uilib-icon donate-heart" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 2v2"/><path d="M14 2v2"/><path d="M16 8a1 1 0 0 1 1 1v8a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1h14a4 4 0 1 1 0 8h-1"/><path d="M6 2v2"/></svg>
						<?php esc_html_e( 'Buy me a coffee', 'uilibrary' ); ?>
					</span>
				</a>
				<p class="uilib-donate__note"><?php esc_html_e( 'Secure payment via Buy Me a Coffee — one-time, no account needed.', 'uilibrary' ); ?></p>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();
