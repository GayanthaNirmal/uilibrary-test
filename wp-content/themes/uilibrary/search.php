<?php
/**
 * Search results: same card grid.
 *
 * @package uilibrary
 */

get_header();
?>

<section class="uilib-archive">
	<header class="uilib-archive__head">
		<p class="uilib-page-tagline"><?php esc_html_e( 'Search results', 'uilibrary' ); ?></p>
		<h1 class="uilib-archive__title">&ldquo;<?php echo esc_html( get_search_query() ); ?>&rdquo;</h1>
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
		<p class="uilib-noresults"><?php printf( esc_html__( 'No animations match “%s” — try another keyword.', 'uilibrary' ), esc_html( get_search_query() ) ); ?></p>
	<?php endif; ?>
</section>

<?php get_footer(); ?>
