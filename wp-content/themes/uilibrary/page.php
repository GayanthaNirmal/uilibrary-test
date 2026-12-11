<?php
/**
 * Generic page template.
 *
 * @package uilibrary
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<section class="uilib-page">
		<h1 class="uilib-page-hugetitle uilib-page-hugetitle--fit"><?php the_title(); ?></h1>
		<div class="uilib-page__content uilib-single__content">
			<?php the_content(); ?>
		</div>
	</section>
	<?php
endwhile;

get_footer();
