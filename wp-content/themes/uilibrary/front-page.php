<?php
/**
 * Front page: aurora hero + component gallery.
 *
 * @package uilibrary
 */

get_header();

$components = new WP_Query( array(
	'post_type'      => 'post',
	'post_status'    => 'publish',
	'posts_per_page' => -1,
	'orderby'        => 'date',
	'order'          => 'DESC',
	'meta_query'     => array(
		array(
			'key'     => '_uilib_html',
			'value'   => '',
			'compare' => '!=',
		),
	),
) );
$total = (int) $components->found_posts;
?>

<section class="uilib-hero">
	<div class="uilib-hero__aurora">
		<div class="aurora-container" data-aurora data-colors="#7cff67,#B497CF,#5227FF"></div>
	</div>
	<div class="uilib-hero__fade"></div>

	<div class="uilib-hero__inner">
		<div class="uilib-hero__badge liquid-glass">
			<svg class="uilib-icon uilib-icon--spark" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"/></svg>
			<?php esc_html_e( 'Free & open source, forever', 'uilibrary' ); ?>
		</div>

		<h1 class="uilib-hero__title">
			<?php esc_html_e( 'Animations', 'uilibrary' ); ?><br>
			<span class="uilib-gradient-text"><?php esc_html_e( 'worth stealing.', 'uilibrary' ); ?></span>
		</h1>

		<p class="uilib-hero__sub">
			<?php esc_html_e( 'A community library of hand-crafted web animations — copy the code, paste it into your project, and ship motion that feels alive. No paywalls, no sign-ups, no strings.', 'uilibrary' ); ?>
		</p>

		<div class="uilib-hero__cta">
			<a href="#library" class="uilib-btn-white">
				<?php esc_html_e( 'Browse animations', 'uilibrary' ); ?>
				<svg class="uilib-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
			</a>
		</div>

		<dl class="uilib-hero__stats">
			<div>
				<dd><?php echo esc_html( $total ); ?>+</dd>
				<dt><?php esc_html_e( 'Animations', 'uilibrary' ); ?></dt>
			</div>
			<div>
				<dd>100%</dd>
				<dt><?php esc_html_e( 'Free to use', 'uilibrary' ); ?></dt>
			</div>
			<div>
				<dd>0</dd>
				<dt><?php esc_html_e( 'Sign-ups needed', 'uilibrary' ); ?></dt>
			</div>
		</dl>
	</div>
</section>

<section id="library" class="uilib-gallery">
	<div class="uilib-gallery__inner">
		<div class="uilib-toolbar">
			<label class="uilib-search liquid-glass">
				<svg class="uilib-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
				<input type="search" data-uilib-search placeholder="<?php esc_attr_e( 'Search animations…', 'uilibrary' ); ?>" aria-label="<?php esc_attr_e( 'Search animations', 'uilibrary' ); ?>">
			</label>

			<div class="uilib-sort" data-uilib-sort>
				<button type="button" class="uilib-sort__btn liquid-glass" data-uilib-sort-toggle aria-expanded="false">
					<span data-uilib-sort-label><?php esc_html_e( 'Latest', 'uilibrary' ); ?></span>
					<svg class="uilib-icon uilib-sort__chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
				</button>
				<div class="uilib-sort__menu" data-uilib-sort-menu>
					<button type="button" data-sort="latest" class="is-active"><?php esc_html_e( 'Latest', 'uilibrary' ); ?></button>
					<button type="button" data-sort="views"><?php esc_html_e( 'Most Viewed', 'uilibrary' ); ?></button>
					<button type="button" data-sort="likes"><?php esc_html_e( 'Most Liked', 'uilibrary' ); ?></button>
				</div>
			</div>
		</div>

		<?php if ( $components->have_posts() ) : ?>
			<div class="uilib-grid" data-uilib-grid>
				<?php
				while ( $components->have_posts() ) {
					$components->the_post();
					uilib_component_card( get_the_ID() );
				}
				wp_reset_postdata();
				?>
			</div>

			<div class="uilib-seemore">
				<button type="button" class="uilib-seemore__btn liquid-glass" data-uilib-seemore>
					<?php esc_html_e( 'See more', 'uilibrary' ); ?>
					<svg class="uilib-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
					<span data-uilib-remaining></span>
				</button>
			</div>

			<p class="uilib-noresults" data-uilib-noresults hidden></p>
		<?php else : ?>
			<p class="uilib-noresults">
				<?php esc_html_e( 'No components yet — add your first one from the WordPress admin (Posts → Add New) or run Tools → UILibrary Import.', 'uilibrary' ); ?>
			</p>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
