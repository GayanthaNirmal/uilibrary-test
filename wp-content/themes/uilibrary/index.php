<?php
/**
 * Fallback template: also used for blog listing, archives handled by
 * archive.php / search.php which reuse the same grid.
 *
 * @package uilibrary
 */

get_header();
?>

<section class="uilib-archive">
	<header class="uilib-archive__head">
		<h1 class="uilib-archive__title"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="uilib-grid uilib-archive__grid">
			<?php
			while ( have_posts() ) {
				the_post();
				if ( uilib_is_component( get_the_ID() ) ) {
					uilib_component_card( get_the_ID() );
				} else {
					?>
					<article class="uilib-card uilib-card--text">
						<div class="uilib-card__meta">
							<div class="uilib-card__info">
								<h3 class="uilib-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<p class="uilib-card__cat"><?php echo esc_html( get_the_date() ); ?></p>
							</div>
						</div>
					</article>
					<?php
				}
			}
			?>
		</div>
		<div class="uilib-pagination">
			<?php the_posts_pagination(); ?>
		</div>
	<?php else : ?>
		<p class="uilib-noresults"><?php esc_html_e( 'Nothing found.', 'uilibrary' ); ?></p>
	<?php endif; ?>
</section>

<?php get_footer(); ?>
