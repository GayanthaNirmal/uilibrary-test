<?php
/**
 * Single component page: live preview, code tabs with copy buttons,
 * views + likes. Falls back to a plain article for non-component posts.
 * All code is rendered server-side inside <pre> blocks — fully crawlable.
 *
 * @package uilibrary
 */

get_header();

while ( have_posts() ) :
	the_post();
	$post_id = get_the_ID();

	if ( uilib_is_component( $post_id ) ) :
		$code  = uilib_get_code( $post_id );
		$views = uilib_views( $post_id );
		$likes = uilib_likes( $post_id );
		?>
		<article class="uilib-single" data-uilib-single data-id="<?php echo esc_attr( $post_id ); ?>">
			<header class="uilib-single__head">
				<p class="uilib-page-tagline"><?php echo esc_html( uilib_category_name( $post_id ) ); ?></p>
				<h1 class="uilib-single__title"><?php the_title(); ?></h1>

				<div class="uilib-single__stats">
					<span class="uilib-pill">
						<svg class="uilib-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
						<span data-count="views"><?php echo esc_html( uilib_format_count( $views ) ); ?></span>
					</span>
					<button type="button" class="uilib-pill uilib-like" data-uilib-like data-id="<?php echo esc_attr( $post_id ); ?>" aria-pressed="false" aria-label="<?php esc_attr_e( 'Like', 'uilibrary' ); ?>">
						<svg class="uilib-icon uilib-icon-heart" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
						<span data-count="likes"><?php echo esc_html( uilib_format_count( $likes ) ); ?></span>
					</button>
					<time class="uilib-pill" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				</div>
			</header>

			<div class="uilib-single__preview">
				<iframe title="<?php echo esc_attr( get_the_title() . ' — live preview' ); ?>"
					srcdoc="<?php echo esc_attr( uilib_srcdoc( $post_id ) ); ?>"
					sandbox="allow-scripts"></iframe>
			</div>

			<?php if ( trim( get_the_content() ) !== '' ) : ?>
				<div class="uilib-single__content">
					<?php the_content(); ?>
				</div>
			<?php endif; ?>

			<div class="uilib-single__code">
				<?php
				$blocks = array(
					'html' => array( 'HTML', $code['html'] ),
					'css'  => array( 'CSS', $code['css'] ),
					'js'   => array( 'JavaScript', $code['js'] ),
				);
				foreach ( $blocks as $key => $block ) :
					if ( trim( $block[1] ) === '' ) {
						continue;
					}
					?>
					<section class="uilib-codeblock">
						<div class="uilib-codeblock__head">
							<h2><?php echo esc_html( $block[0] ); ?></h2>
							<button type="button" class="uilib-copy-btn" data-uilib-copy-pre="uilib-code-<?php echo esc_attr( $key ); ?>">
								<span data-label><?php printf( esc_html__( 'Copy %s', 'uilibrary' ), esc_html( $block[0] ) ); ?></span>
							</button>
						</div>
						<pre id="uilib-code-<?php echo esc_attr( $key ); ?>" class="uilib-code code-scroll"><code><?php echo esc_html( $block[1] ); ?></code></pre>
					</section>
				<?php endforeach; ?>
			</div>

			<?php if ( get_the_tag_list() ) : ?>
				<div class="uilib-single__tags">
					<?php the_tags( '', '' ); ?>
				</div>
			<?php endif; ?>

			<?php
			// Related components from the same category.
			$related = new WP_Query( array(
				'post_type'      => 'post',
				'posts_per_page' => 4,
				'post__not_in'   => array( $post_id ),
				'category__in'   => wp_get_post_categories( $post_id ),
				'meta_query'     => array(
					array(
						'key'     => '_uilib_html',
						'value'   => '',
						'compare' => '!=',
					),
				),
			) );
			if ( $related->have_posts() ) :
				?>
				<section class="uilib-related">
					<h2 class="uilib-related__title"><?php esc_html_e( 'More like this', 'uilibrary' ); ?></h2>
					<div class="uilib-grid">
						<?php
						while ( $related->have_posts() ) {
							$related->the_post();
							uilib_component_card( get_the_ID() );
						}
						wp_reset_postdata();
						?>
					</div>
				</section>
			<?php endif; ?>
		</article>
	<?php else : ?>
		<article class="uilib-page uilib-blogpost">
			<header class="uilib-single__head">
				<h1 class="uilib-single__title"><?php the_title(); ?></h1>
				<div class="uilib-single__stats">
					<time class="uilib-pill" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				</div>
			</header>
			<div class="uilib-single__content">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endif; ?>

<?php endwhile; ?>

<?php get_footer(); ?>
