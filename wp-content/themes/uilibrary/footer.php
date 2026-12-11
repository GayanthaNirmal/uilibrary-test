<?php
/**
 * Site footer: card, socials, donate glow button and ghost wordmark.
 *
 * @package uilibrary
 */

$socials = array(
	'twitter'   => array( get_theme_mod( 'uilib_twitter' ), 'Twitter', '<path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"/>' ),
	'instagram' => array( get_theme_mod( 'uilib_instagram' ), 'Instagram', '<rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/>' ),
	'linkedin'  => array( get_theme_mod( 'uilib_linkedin' ), 'LinkedIn', '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/>' ),
	'github'    => array( get_theme_mod( 'uilib_github' ), 'GitHub', '<path d="M15 22v-4a4.8 4.8 0 0 0-1-3.5c3 0 6-2 6-5.5.08-1.25-.27-2.48-1-3.5.28-1.15.28-2.35 0-3.5 0 0-1 0-3 1.5-2.64-.5-5.36-.5-8 0C6 2 5 2 5 2c-.3 1.15-.3 2.35 0 3.5A5.403 5.403 0 0 0 4 9c0 3.5 3 5.5 6 5.5-.39.49-.68 1.05-.85 1.65-.17.6-.22 1.23-.15 1.85v4"/><path d="M9 18c-4.51 2-5-2-7-2"/>' ),
);
?>
</main>

<footer class="uilib-footer">
	<div class="uilib-footer__card">
		<div class="uilib-footer__grid">
			<div class="uilib-footer__brand">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="uilib-footer__logo"><?php bloginfo( 'name' ); ?></a>
				<p class="uilib-footer__desc">
					<?php
					$desc = get_bloginfo( 'description' );
					echo esc_html( $desc ? $desc : __( 'A free, community-driven collection of hand-crafted web animations — copy the code, paste it into your project, and ship motion that feels alive.', 'uilibrary' ) );
					?>
				</p>

				<div class="uilib-footer__actions">
					<div class="uilib-footer__socials">
						<?php foreach ( $socials as $s ) : if ( empty( $s[0] ) ) { continue; } ?>
							<a href="<?php echo esc_url( $s[0] ); ?>" aria-label="<?php echo esc_attr( $s[1] ); ?>" target="_blank" rel="noopener noreferrer">
								<svg class="uilib-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $s[2]; // phpcs:ignore -- static svg ?></svg>
							</a>
						<?php endforeach; ?>
					</div>

					<a href="<?php echo esc_url( uilib_page_url( 'donate' ) ); ?>" class="donate-glow uilib-donate-pill">
						<span>
							<svg class="uilib-icon donate-heart" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
							<?php esc_html_e( 'Donate', 'uilibrary' ); ?>
						</span>
					</a>
				</div>
			</div>

			<div class="uilib-footer__cols">
				<div>
					<h3><?php esc_html_e( 'Library', 'uilibrary' ); ?></h3>
					<ul>
						<li><a href="<?php echo esc_url( home_url( '/#library' ) ); ?>"><?php esc_html_e( 'Browse Animations', 'uilibrary' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/#library' ) ); ?>"><?php esc_html_e( 'Latest Drops', 'uilibrary' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/#library' ) ); ?>"><?php esc_html_e( 'Most Liked', 'uilibrary' ); ?></a></li>
						<?php $cats = get_categories( array( 'number' => 1 ) ); ?>
						<li><a href="<?php echo esc_url( $cats ? get_category_link( $cats[0] ) : home_url( '/#library' ) ); ?>"><?php esc_html_e( 'Categories', 'uilibrary' ); ?></a></li>
					</ul>
				</div>
				<div>
					<h3><?php esc_html_e( 'Resources', 'uilibrary' ); ?></h3>
					<ul>
						<li><a href="<?php echo esc_url( home_url( '/#library' ) ); ?>"><?php esc_html_e( 'Documentation', 'uilibrary' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/#library' ) ); ?>"><?php esc_html_e( 'Tutorials', 'uilibrary' ); ?></a></li>
						<li><a href="<?php echo esc_url( uilib_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Support', 'uilibrary' ); ?></a></li>
					</ul>
				</div>
				<div>
					<h3><?php esc_html_e( 'Company', 'uilibrary' ); ?></h3>
					<ul>
						<li><a href="<?php echo esc_url( uilib_page_url( 'about' ) ); ?>"><?php esc_html_e( 'About', 'uilibrary' ); ?></a></li>
						<li><a href="<?php echo esc_url( uilib_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Contact', 'uilibrary' ); ?></a></li>
						<li><a href="<?php echo esc_url( uilib_page_url( 'donate' ) ); ?>"><?php esc_html_e( 'Donate', 'uilibrary' ); ?></a></li>
					</ul>
				</div>
			</div>
		</div>

		<div class="uilib-footer__bottom">
			<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'uilibrary' ); ?></p>
			<div class="uilib-footer__legal">
				<a href="<?php echo esc_url( get_privacy_policy_url() ? get_privacy_policy_url() : home_url( '/' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'uilibrary' ); ?></a>
			</div>
		</div>
	</div>

	<div class="uilib-footer__ghost" aria-hidden="true">
		<span><?php bloginfo( 'name' ); ?></span>
	</div>
</footer>

<?php get_template_part( 'template-parts/modal' ); ?>

<?php wp_footer(); ?>
</body>
</html>
