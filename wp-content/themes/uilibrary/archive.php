<?php
/**
 * Category / tag / date archives: reuse the component card grid.
 *
 * @package uilibrary
 */

get_header();
?>

<section class="uilib-archive">
	<header class="uilib-archive__head">
		<p class="uilib-page-tagline"><?php esc_html_e( 'Browse', 'uilibrary' ); ?></p>
		<h1 class="uilib-archive__title"><?php echo esc_html( single_term_title( '', false ) ? single_term_title( '', false ) : get_the_archive_title() ); ?></h1>
		<?php if ( term_description() ) : ?>
			<div class="uilib-archive__desc"><?php echo wp_kses_post( term_description() ); ?></div>
		<?php endif; ?>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="uilib-grid uilib-archive__grid">
			<?php
			while ( have_posts() ) {
				the_post();
				if ( uilib_is_component( get_the_ID() ) ) {
					uilib_component_card( get_the_ID() );
				}
			}
			?>
		</div>
		<div class="uilib-pagination">
			<?php the_posts_pagination(); ?>
		</div>
	<?php else : ?>
		<p class="uilib-noresults"><?php esc_html_e( 'Nothing found in this category yet.', 'uilibrary' ); ?></p>
	<?php endif; ?>
</section>

<?php get_footer(); ?>
