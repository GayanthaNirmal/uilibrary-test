<?php
/**
 * Template Name: Contact (UILibrary)
 *
 * Working contact form — messages are emailed to the address set in
 * Customizer → UILibrary Settings (defaults to the site admin email).
 *
 * @package uilibrary
 */

get_header();

$email    = get_theme_mod( 'uilib_contact_email', get_option( 'admin_email' ) );
$location = get_theme_mod( 'uilib_location', 'Jaffna, Sri Lanka' );
$sent     = isset( $_GET['sent'] );
$error    = isset( $_GET['error'] );

while ( have_posts() ) :
	the_post();
	?>
	<section class="uilib-page uilib-contact">
		<p class="uilib-page-tagline"><?php esc_html_e( "Let's contact me together", 'uilibrary' ); ?></p>

		<h1 class="uilib-page-hugetitle" aria-label="<?php the_title_attribute(); ?>">CONTACT&nbsp;ME</h1>

		<div class="uilib-contact__wrap">
			<div class="uilib-panelcard uilib-contact__grid">
				<div class="uilib-contact__info">
					<p class="uilib-contact__strong"><?php echo esc_html( $location ); ?></p>
					<?php if ( trim( get_the_content() ) !== '' ) : ?>
						<div class="uilib-contact__extra"><?php the_content(); ?></div>
					<?php else : ?>
						<p><?php esc_html_e( 'Faculty of Engineering,', 'uilibrary' ); ?></p>
						<p><?php esc_html_e( 'University of Jaffna', 'uilibrary' ); ?></p>
					<?php endif; ?>

					<p class="uilib-contact__strong uilib-contact__spaced"><?php esc_html_e( 'Availability', 'uilibrary' ); ?></p>
					<p><?php esc_html_e( 'Monday – Friday', 'uilibrary' ); ?></p>
					<p><?php esc_html_e( 'Replies within 24 hours', 'uilibrary' ); ?></p>

					<a class="uilib-contact__mail" href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
				</div>

				<form class="uilib-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="uilib_contact">
					<?php wp_nonce_field( 'uilib_contact', 'uilib_contact_nonce' ); ?>
					<input type="text" name="uilib_website" value="" tabindex="-1" autocomplete="off" class="uilib-hp" aria-hidden="true">

					<p class="uilib-form__label"><?php esc_html_e( 'Name', 'uilibrary' ); ?> <span>(<?php esc_html_e( 'required', 'uilibrary' ); ?>)</span></p>
					<div class="uilib-form__row">
						<label>
							<input type="text" name="first_name" required>
							<span class="uilib-form__caption"><?php esc_html_e( 'First Name', 'uilibrary' ); ?></span>
						</label>
						<label>
							<input type="text" name="last_name">
							<span class="uilib-form__caption"><?php esc_html_e( 'Last Name', 'uilibrary' ); ?></span>
						</label>
					</div>

					<label class="uilib-form__block">
						<span class="uilib-form__label"><?php esc_html_e( 'Email', 'uilibrary' ); ?> <span>(<?php esc_html_e( 'required', 'uilibrary' ); ?>)</span></span>
						<input type="email" name="email" required>
					</label>

					<label class="uilib-form__block">
						<span class="uilib-form__label"><?php esc_html_e( 'Message', 'uilibrary' ); ?> <span>(<?php esc_html_e( 'required', 'uilibrary' ); ?>)</span></span>
						<textarea name="message" rows="4" required placeholder="<?php esc_attr_e( 'Type your message here…', 'uilibrary' ); ?>"></textarea>
					</label>

					<label class="uilib-form__check">
						<input type="checkbox" name="newsletter" value="1">
						<span><?php esc_html_e( 'Sign up for news and updates', 'uilibrary' ); ?></span>
					</label>

					<div class="uilib-form__submitrow">
						<?php if ( $sent ) : ?>
							<p class="uilib-form__success">
								<svg class="uilib-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
								<?php esc_html_e( "Thanks! I'll get back to you within 24 hours.", 'uilibrary' ); ?>
							</p>
						<?php else : ?>
							<?php if ( $error ) : ?>
								<p class="uilib-form__error"><?php esc_html_e( 'Something went wrong — please fill every required field and try again.', 'uilibrary' ); ?></p>
							<?php endif; ?>
							<button type="submit" class="uilib-btn-white">
								<?php esc_html_e( 'Submit', 'uilibrary' ); ?>
								<svg class="uilib-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
							</button>
						<?php endif; ?>
					</div>
				</form>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();
