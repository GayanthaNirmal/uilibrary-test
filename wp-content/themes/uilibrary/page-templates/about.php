<?php
/**
 * Template Name: About (UILibrary)
 *
 * Oversized heading + portrait + story. Set a Featured Image on the page
 * to replace the portrait; the page content replaces the story text.
 *
 * @package uilibrary
 */

get_header();

while ( have_posts() ) :
	the_post();
	$portrait = get_the_post_thumbnail_url( get_the_ID(), 'large' );
	if ( ! $portrait ) {
		$portrait = 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=800&auto=format&fit=crop';
	}
	?>
	<section class="uilib-page uilib-about">
		<p class="uilib-page-tagline"><?php esc_html_e( 'Hand-coding free web animations for the youthful and care-free', 'uilibrary' ); ?></p>

		<h1 class="uilib-page-hugetitle" aria-label="<?php the_title_attribute(); ?>">ABOUT&nbsp;ME</h1>

		<div class="uilib-about__grid">
			<div class="uilib-about__photo">
				<img src="<?php echo esc_url( $portrait ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
				<div class="uilib-about__glow" aria-hidden="true"></div>
			</div>

			<div class="uilib-about__story">
				<?php
				if ( trim( get_the_content() ) !== '' ) {
					the_content();
				} else {
					?>
					<p>Howdy! I'm <strong>Gayantha Nirmal</strong> from Sri Lanka — an undergraduate at the Faculty of Engineering, University of Jaffna. Still studying, forever building: I work as a <strong>fullstack developer</strong> and a <strong>WordPress expert</strong>.</p>
					<p>Every animation in this library is coded by my own hands — no generators, no copy-farms, just late nights and a text editor. And every single one is yours: <strong>free to use, no license needed, no strings attached</strong>. Use them in personal projects, client work, anything.</p>
					<p>Code is magical, code is real, code is yours. And I can't wait to see what you build with it.</p>
					<?php
				}
				?>
				<a href="<?php echo esc_url( uilib_page_url( 'contact' ) ); ?>" class="uilib-btn-white uilib-about__cta">
					<?php esc_html_e( 'Contact Me', 'uilibrary' ); ?>
					<svg class="uilib-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
				</a>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();
