<?php
/**
 * UILibrary theme functions.
 *
 * Every WordPress post is a "component": the HTML/CSS/JS lives in post meta
 * (see the "UILibrary Component Code" meta box on the post edit screen).
 * Views/likes = an editable "starting" number + a real counter that grows
 * when actual visitors open the component.
 *
 * @package uilibrary
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'UILIB_VERSION', '1.0.0' );

/* -------------------------------------------------------------------------
 * Theme setup
 * ---------------------------------------------------------------------- */

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo' );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'uilibrary' ),
	) );
} );

/* -------------------------------------------------------------------------
 * Assets
 * ---------------------------------------------------------------------- */

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'uilibrary-fonts',
		'https://fonts.googleapis.com/css2?family=Boldonse&family=Bodoni+Moda:ital,opsz,wght@0,6..96,400;0,6..96,700;1,6..96,400&family=Instrument+Serif:ital@0;1&family=Barlow:wght@300;400;500;600&family=Michroma&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'uilibrary-main', get_template_directory_uri() . '/assets/css/main.css', array(), UILIB_VERSION );

	wp_enqueue_script( 'uilibrary-aurora', get_template_directory_uri() . '/assets/js/aurora.js', array(), UILIB_VERSION, true );
	wp_enqueue_script( 'uilibrary-main', get_template_directory_uri() . '/assets/js/main.js', array(), UILIB_VERSION, true );

	wp_localize_script( 'uilibrary-main', 'UILIB', array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'uilib_nonce' ),
	) );
} );

/* -------------------------------------------------------------------------
 * Navigation helpers
 * ---------------------------------------------------------------------- */

/** URL of a theme page by slug, with a safe fallback to the home page. */
function uilib_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' );
}

/** Primary menu; falls back to Home / About / Contact / Donate pages. */
function uilib_nav_links() {
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu( array(
			'theme_location' => 'primary',
			'container'      => false,
			'items_wrap'     => '%3$s',
			'walker'         => new Uilib_Link_Walker(),
			'depth'          => 1,
		) );
		return;
	}

	printf( '<a href="%s">%s</a>', esc_url( home_url( '/' ) ), esc_html__( 'Home', 'uilibrary' ) );
	foreach ( array( 'about', 'contact', 'donate' ) as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page ) {
			printf( '<a href="%s">%s</a>', esc_url( get_permalink( $page ) ), esc_html( get_the_title( $page ) ) );
		}
	}
}

/** Renders menu items as plain <a> tags (no <li>) for the pill navbar. */
class Uilib_Link_Walker extends Walker_Nav_Menu {
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$output .= sprintf(
			'<a href="%s">%s</a>',
			esc_url( $item->url ),
			esc_html( $item->title )
		);
	}
	public function end_el( &$output, $item, $depth = 0, $args = null ) {}
}

/* -------------------------------------------------------------------------
 * Component data helpers
 * ---------------------------------------------------------------------- */

/** Raw component code stored on a post. */
function uilib_get_code( $post_id ) {
	return array(
		'html' => (string) get_post_meta( $post_id, '_uilib_html', true ),
		'css'  => (string) get_post_meta( $post_id, '_uilib_css', true ),
		'js'   => (string) get_post_meta( $post_id, '_uilib_js', true ),
	);
}

/** A post is a component when it has HTML code saved. */
function uilib_is_component( $post_id ) {
	$code = uilib_get_code( $post_id );
	return trim( $code['html'] ) !== '';
}

/** Displayed views = editable starting number + real visitor views. */
function uilib_views( $post_id ) {
	$base = (int) get_post_meta( $post_id, '_uilib_views_base', true );
	$real = (int) get_post_meta( $post_id, '_uilib_views_real', true );
	return max( 0, $base + $real );
}

/** Displayed likes = editable starting number + real visitor likes. */
function uilib_likes( $post_id ) {
	$base = (int) get_post_meta( $post_id, '_uilib_likes_base', true );
	$real = (int) get_post_meta( $post_id, '_uilib_likes_real', true );
	return max( 0, $base + $real );
}

/** 12400 -> "12k", 5680 -> "5.7k". Mirrors the original site. */
function uilib_format_count( $n ) {
	$n = (int) $n;
	if ( $n >= 1000 ) {
		$v = $n / 1000;
		$s = $n >= 10000 ? number_format( $v, 0 ) : number_format( $v, 1 );
		return str_replace( '.0', '', $s ) . 'k';
	}
	return (string) $n;
}

/** Full standalone HTML document used inside the live-preview iframes. */
function uilib_srcdoc( $post_id ) {
	$code = uilib_get_code( $post_id );
	$js   = trim( $code['js'] ) !== '' ? '<script>' . $code['js'] . '</script>' : '';

	return '<!DOCTYPE html><html><head><style>'
		. '*{margin:0;padding:0;box-sizing:border-box}html,body{width:100%;height:100%}'
		. 'body{background:#0a0a0a;display:flex;align-items:center;justify-content:center;overflow:hidden;font-family:system-ui,sans-serif}'
		. '</style><style>' . $code['css'] . '</style></head><body>'
		. $code['html'] . $js . '</body></html>';
}

/** Ready-to-paste snippet (quick copy button on cards). */
function uilib_snippet( $post_id ) {
	$code  = uilib_get_code( $post_id );
	$parts = array(
		'<!-- ' . get_the_title( $post_id ) . ' — ' . get_bloginfo( 'name' ) . ' -->',
		"<style>\n" . $code['css'] . "\n</style>",
		$code['html'],
	);
	if ( trim( $code['js'] ) !== '' ) {
		$parts[] = "<script>\n" . $code['js'] . "\n</script>";
	}
	return implode( "\n\n", $parts );
}

/** First category name (used as the card label). */
function uilib_category_name( $post_id ) {
	$cats = get_the_category( $post_id );
	return $cats ? $cats[0]->name : __( 'Component', 'uilibrary' );
}

/** Keywords string for the client-side search (tags + category). */
function uilib_keywords( $post_id ) {
	$words = array( strtolower( uilib_category_name( $post_id ) ) );
	$tags  = get_the_tags( $post_id );
	if ( $tags ) {
		foreach ( $tags as $t ) {
			$words[] = strtolower( $t->name );
		}
	}
	return implode( ' ', array_unique( $words ) );
}

/* -------------------------------------------------------------------------
 * Meta box: component code + stats seeds
 * ---------------------------------------------------------------------- */

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'uilib_code', __( 'UILibrary Component Code', 'uilibrary' ), 'uilib_render_meta_box', 'post', 'normal', 'high' );
} );

function uilib_render_meta_box( $post ) {
	wp_nonce_field( 'uilib_save_meta', 'uilib_meta_nonce' );
	$code       = uilib_get_code( $post->ID );
	$views_base = (int) get_post_meta( $post->ID, '_uilib_views_base', true );
	$likes_base = (int) get_post_meta( $post->ID, '_uilib_likes_base', true );
	$views_real = (int) get_post_meta( $post->ID, '_uilib_views_real', true );
	$likes_real = (int) get_post_meta( $post->ID, '_uilib_likes_real', true );
	?>
	<style>
		.uilib-meta textarea{width:100%;font-family:Consolas,Monaco,monospace;font-size:12px;tab-size:2}
		.uilib-meta label{display:block;font-weight:600;margin:14px 0 4px}
		.uilib-meta .uilib-stats{display:flex;gap:24px;flex-wrap:wrap;margin-top:14px}
		.uilib-meta .uilib-stats input{width:110px}
		.uilib-meta .description{margin-top:2px}
	</style>
	<div class="uilib-meta">
		<p class="description"><?php esc_html_e( 'Paste the component code below and publish — the component appears in the home gallery automatically. Leave HTML empty for a normal blog post.', 'uilibrary' ); ?></p>

		<label for="uilib_html">HTML</label>
		<textarea id="uilib_html" name="uilib_html" rows="10" placeholder="<button class=&quot;btn&quot;>Hi</button>"><?php echo esc_textarea( $code['html'] ); ?></textarea>

		<label for="uilib_css">CSS</label>
		<textarea id="uilib_css" name="uilib_css" rows="10" placeholder=".btn { color: red; }"><?php echo esc_textarea( $code['css'] ); ?></textarea>

		<label for="uilib_js">JavaScript <span style="font-weight:400">(<?php esc_html_e( 'optional', 'uilibrary' ); ?>)</span></label>
		<textarea id="uilib_js" name="uilib_js" rows="8"><?php echo esc_textarea( $code['js'] ); ?></textarea>

		<div class="uilib-stats">
			<div>
				<label for="uilib_views_base"><?php esc_html_e( 'Starting views', 'uilibrary' ); ?></label>
				<input type="number" min="0" id="uilib_views_base" name="uilib_views_base" value="<?php echo esc_attr( $views_base ); ?>">
				<p class="description"><?php printf( esc_html__( 'Real visitor views so far: %d', 'uilibrary' ), $views_real ); ?></p>
			</div>
			<div>
				<label for="uilib_likes_base"><?php esc_html_e( 'Starting likes', 'uilibrary' ); ?></label>
				<input type="number" min="0" id="uilib_likes_base" name="uilib_likes_base" value="<?php echo esc_attr( $likes_base ); ?>">
				<p class="description"><?php printf( esc_html__( 'Real visitor likes so far: %d', 'uilibrary' ), $likes_real ); ?></p>
			</div>
		</div>
		<p class="description"><?php esc_html_e( 'Shown count = starting number + real visitor count. Real counts grow automatically when visitors view/like the component.', 'uilibrary' ); ?></p>
	</div>
	<?php
}

add_action( 'save_post_post', function ( $post_id ) {
	if ( ! isset( $_POST['uilib_meta_nonce'] ) || ! wp_verify_nonce( $_POST['uilib_meta_nonce'], 'uilib_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	// Component code is raw by design; only users allowed to publish raw
	// markup (admins/editors) may save it.
	if ( current_user_can( 'unfiltered_html' ) ) {
		foreach ( array( 'html', 'css', 'js' ) as $key ) {
			if ( isset( $_POST[ 'uilib_' . $key ] ) ) {
				update_post_meta( $post_id, '_uilib_' . $key, wp_unslash( $_POST[ 'uilib_' . $key ] ) );
			}
		}
	}

	foreach ( array( 'views_base', 'likes_base' ) as $key ) {
		if ( isset( $_POST[ 'uilib_' . $key ] ) ) {
			update_post_meta( $post_id, '_uilib_' . $key, max( 0, (int) $_POST[ 'uilib_' . $key ] ) );
		}
	}
} );

/* -------------------------------------------------------------------------
 * Admin list columns (views / likes at a glance)
 * ---------------------------------------------------------------------- */

add_filter( 'manage_post_posts_columns', function ( $cols ) {
	$cols['uilib_views'] = __( 'Views', 'uilibrary' );
	$cols['uilib_likes'] = __( 'Likes', 'uilibrary' );
	return $cols;
} );

add_action( 'manage_post_posts_custom_column', function ( $col, $post_id ) {
	if ( 'uilib_views' === $col ) {
		echo esc_html( number_format_i18n( uilib_views( $post_id ) ) );
	}
	if ( 'uilib_likes' === $col ) {
		echo esc_html( number_format_i18n( uilib_likes( $post_id ) ) );
	}
}, 10, 2 );

/* -------------------------------------------------------------------------
 * AJAX: fetch component code (modal), track real views & likes
 * ---------------------------------------------------------------------- */

add_action( 'wp_ajax_uilib_component', 'uilib_ajax_component' );
add_action( 'wp_ajax_nopriv_uilib_component', 'uilib_ajax_component' );
function uilib_ajax_component() {
	$post_id = isset( $_GET['post_id'] ) ? absint( $_GET['post_id'] ) : 0;
	if ( ! $post_id || 'publish' !== get_post_status( $post_id ) || ! uilib_is_component( $post_id ) ) {
		wp_send_json_error( 'not_found', 404 );
	}
	$code = uilib_get_code( $post_id );
	wp_send_json_success( array(
		'id'       => $post_id,
		'title'    => get_the_title( $post_id ),
		'category' => uilib_category_name( $post_id ),
		'url'      => get_permalink( $post_id ),
		'html'     => $code['html'],
		'css'      => $code['css'],
		'js'       => $code['js'],
		'views'    => uilib_views( $post_id ),
		'likes'    => uilib_likes( $post_id ),
	) );
}

add_action( 'wp_ajax_uilib_track', 'uilib_ajax_track' );
add_action( 'wp_ajax_nopriv_uilib_track', 'uilib_ajax_track' );
function uilib_ajax_track() {
	check_ajax_referer( 'uilib_nonce', 'nonce' );

	$post_id = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;
	$type    = isset( $_POST['type'] ) ? sanitize_key( $_POST['type'] ) : '';

	if ( ! $post_id || 'publish' !== get_post_status( $post_id ) ) {
		wp_send_json_error( 'not_found', 404 );
	}

	if ( 'view' === $type ) {
		$real = (int) get_post_meta( $post_id, '_uilib_views_real', true );
		update_post_meta( $post_id, '_uilib_views_real', $real + 1 );
	} elseif ( 'like' === $type ) {
		$real = (int) get_post_meta( $post_id, '_uilib_likes_real', true );
		update_post_meta( $post_id, '_uilib_likes_real', $real + 1 );
	} elseif ( 'unlike' === $type ) {
		$real = (int) get_post_meta( $post_id, '_uilib_likes_real', true );
		update_post_meta( $post_id, '_uilib_likes_real', max( 0, $real - 1 ) );
	} else {
		wp_send_json_error( 'bad_type', 400 );
	}

	wp_send_json_success( array(
		'views' => uilib_views( $post_id ),
		'likes' => uilib_likes( $post_id ),
	) );
}

/**
 * Count a real view when a visitor opens the single component page directly
 * (search engines / bots are ignored, repeat views throttled by cookie).
 */
add_action( 'template_redirect', function () {
	if ( ! is_singular( 'post' ) || is_preview() || is_user_logged_in() ) {
		return;
	}
	$post_id = get_queried_object_id();
	if ( ! uilib_is_component( $post_id ) ) {
		return;
	}
	$ua = isset( $_SERVER['HTTP_USER_AGENT'] ) ? $_SERVER['HTTP_USER_AGENT'] : '';
	if ( '' === $ua || preg_match( '/bot|crawl|slurp|spider|mediapartners|lighthouse/i', $ua ) ) {
		return;
	}
	$cookie = 'uilib_v_' . $post_id;
	if ( isset( $_COOKIE[ $cookie ] ) ) {
		return;
	}
	setcookie( $cookie, '1', time() + DAY_IN_SECONDS, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN );
	$real = (int) get_post_meta( $post_id, '_uilib_views_real', true );
	update_post_meta( $post_id, '_uilib_views_real', $real + 1 );
} );

/* -------------------------------------------------------------------------
 * Contact form (no plugin needed — sends to the site admin email)
 * ---------------------------------------------------------------------- */

add_action( 'admin_post_uilib_contact', 'uilib_handle_contact' );
add_action( 'admin_post_nopriv_uilib_contact', 'uilib_handle_contact' );
function uilib_handle_contact() {
	$redirect = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$redirect = remove_query_arg( array( 'sent', 'error' ), $redirect );

	if ( ! isset( $_POST['uilib_contact_nonce'] ) || ! wp_verify_nonce( $_POST['uilib_contact_nonce'], 'uilib_contact' ) ) {
		wp_safe_redirect( add_query_arg( 'error', '1', $redirect ) );
		exit;
	}
	// Honeypot: real people never fill this hidden field.
	if ( ! empty( $_POST['uilib_website'] ) ) {
		wp_safe_redirect( add_query_arg( 'sent', '1', $redirect ) );
		exit;
	}

	$first   = sanitize_text_field( wp_unslash( $_POST['first_name'] ?? '' ) );
	$last    = sanitize_text_field( wp_unslash( $_POST['last_name'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );
	$news    = ! empty( $_POST['newsletter'] ) ? 'Yes' : 'No';

	if ( ! $first || ! $email || ! $message ) {
		wp_safe_redirect( add_query_arg( 'error', '1', $redirect ) );
		exit;
	}

	$to      = get_theme_mod( 'uilib_contact_email', get_option( 'admin_email' ) );
	$subject = sprintf( '[%s] New message from %s %s', get_bloginfo( 'name' ), $first, $last );
	$body    = "Name: $first $last\nEmail: $email\nNewsletter: $news\n\nMessage:\n$message";
	$headers = array( 'Reply-To: ' . $first . ' <' . $email . '>' );

	wp_mail( $to, $subject, $body, $headers );
	wp_safe_redirect( add_query_arg( 'sent', '1', $redirect ) );
	exit;
}

/* -------------------------------------------------------------------------
 * Customizer: donate URL, contact info, social links
 * ---------------------------------------------------------------------- */

add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_section( 'uilib_settings', array(
		'title'    => __( 'UILibrary Settings', 'uilibrary' ),
		'priority' => 30,
	) );

	$fields = array(
		'uilib_donate_url'    => array( __( 'Buy Me a Coffee URL', 'uilibrary' ), 'https://www.buymeacoffee.com/gayantha', 'url' ),
		'uilib_contact_email' => array( __( 'Contact email (form + page)', 'uilibrary' ), get_option( 'admin_email' ), 'email' ),
		'uilib_location'      => array( __( 'Location line (Contact page)', 'uilibrary' ), 'Jaffna, Sri Lanka', 'text' ),
		'uilib_twitter'       => array( __( 'Twitter / X URL', 'uilibrary' ), '', 'url' ),
		'uilib_instagram'     => array( __( 'Instagram URL', 'uilibrary' ), '', 'url' ),
		'uilib_linkedin'      => array( __( 'LinkedIn URL', 'uilibrary' ), '', 'url' ),
		'uilib_github'        => array( __( 'GitHub URL', 'uilibrary' ), '', 'url' ),
	);

	foreach ( $fields as $id => $f ) {
		$wp_customize->add_setting( $id, array(
			'default'           => $f[1],
			'sanitize_callback' => 'email' === $f[2] ? 'sanitize_email' : ( 'url' === $f[2] ? 'esc_url_raw' : 'sanitize_text_field' ),
		) );
		$wp_customize->add_control( $id, array(
			'label'   => $f[0],
			'section' => 'uilib_settings',
			'type'    => 'email' === $f[2] ? 'email' : ( 'url' === $f[2] ? 'url' : 'text' ),
		) );
	}
} );

/* -------------------------------------------------------------------------
 * Template part: component card (used by front page + archives)
 * ---------------------------------------------------------------------- */

function uilib_component_card( $post_id ) {
	$views = uilib_views( $post_id );
	$likes = uilib_likes( $post_id );
	?>
	<article class="uilib-card"
		data-id="<?php echo esc_attr( $post_id ); ?>"
		data-title="<?php echo esc_attr( strtolower( get_the_title( $post_id ) ) ); ?>"
		data-category="<?php echo esc_attr( strtolower( uilib_category_name( $post_id ) ) ); ?>"
		data-keywords="<?php echo esc_attr( uilib_keywords( $post_id ) ); ?>"
		data-views="<?php echo esc_attr( $views ); ?>"
		data-likes="<?php echo esc_attr( $likes ); ?>"
		data-date="<?php echo esc_attr( get_the_date( 'Y-m-d', $post_id ) ); ?>">

		<a class="uilib-card__thumb" href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" data-uilib-open aria-label="<?php echo esc_attr( sprintf( __( 'Preview %s', 'uilibrary' ), get_the_title( $post_id ) ) ); ?>">
			<iframe title="<?php echo esc_attr( get_the_title( $post_id ) . ' preview' ); ?>"
				srcdoc="<?php echo esc_attr( uilib_srcdoc( $post_id ) ); ?>"
				loading="lazy" sandbox="allow-scripts" tabindex="-1"></iframe>
			<span class="uilib-card__hint"><?php esc_html_e( 'Click for full preview', 'uilibrary' ); ?></span>
		</a>

		<div class="uilib-card__meta">
			<div class="uilib-card__info">
				<h3 class="uilib-card__title"><a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" data-uilib-open><?php echo esc_html( get_the_title( $post_id ) ); ?></a></h3>
				<p class="uilib-card__cat"><?php echo esc_html( uilib_category_name( $post_id ) ); ?></p>
				<div class="uilib-card__stats">
					<span class="uilib-stat" data-stat="likes"><svg class="uilib-icon uilib-icon-heart" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg><span data-count="likes"><?php echo esc_html( uilib_format_count( $likes ) ); ?></span></span>
					<span class="uilib-stat" data-stat="views"><svg class="uilib-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg><span data-count="views"><?php echo esc_html( uilib_format_count( $views ) ); ?></span></span>
				</div>
			</div>
			<button type="button" class="uilib-copy-btn" data-uilib-copy-card><span data-label><?php esc_html_e( 'Copy', 'uilibrary' ); ?></span></button>
		</div>
	</article>
	<?php
}

/* -------------------------------------------------------------------------
 * Demo importer: Tools → UILibrary Import
 * ---------------------------------------------------------------------- */

add_action( 'admin_menu', function () {
	add_management_page(
		__( 'UILibrary Import', 'uilibrary' ),
		__( 'UILibrary Import', 'uilibrary' ),
		'manage_options',
		'uilib-import',
		'uilib_render_import_page'
	);
} );

function uilib_render_import_page() {
	$imported = null;

	if ( isset( $_POST['uilib_do_import'] ) && check_admin_referer( 'uilib_import' ) && current_user_can( 'manage_options' ) ) {
		$imported = uilib_run_demo_import();
	}

	$file  = get_template_directory() . '/assets/data/components.json';
	$count = 0;
	if ( file_exists( $file ) ) {
		$data  = json_decode( file_get_contents( $file ), true );
		$count = is_array( $data ) ? count( $data ) : 0;
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'UILibrary Demo Import', 'uilibrary' ); ?></h1>
		<?php if ( null !== $imported ) : ?>
			<div class="notice notice-success"><p>
				<?php printf( esc_html__( 'Done! %1$d components imported, %2$d skipped (already exist).', 'uilibrary' ), (int) $imported['created'], (int) $imported['skipped'] ); ?>
			</p></div>
		<?php endif; ?>
		<p><?php printf( esc_html__( 'This imports the %d demo components bundled with the theme as normal WordPress posts (with code, categories, tags and starting view/like counts). Components that already exist are skipped, so it is safe to run twice.', 'uilibrary' ), (int) $count ); ?></p>
		<form method="post">
			<?php wp_nonce_field( 'uilib_import' ); ?>
			<p><button type="submit" name="uilib_do_import" value="1" class="button button-primary button-hero"><?php esc_html_e( 'Import demo components', 'uilibrary' ); ?></button></p>
		</form>
	</div>
	<?php
}

function uilib_run_demo_import() {
	$file = get_template_directory() . '/assets/data/components.json';
	if ( ! file_exists( $file ) ) {
		return array( 'created' => 0, 'skipped' => 0 );
	}
	$items = json_decode( file_get_contents( $file ), true );
	if ( ! is_array( $items ) ) {
		return array( 'created' => 0, 'skipped' => 0 );
	}

	$created = 0;
	$skipped = 0;

	foreach ( $items as $item ) {
		$slug = sanitize_title( $item['id'] );
		if ( get_page_by_path( $slug, OBJECT, 'post' ) ) {
			$skipped++;
			continue;
		}

		$cat_id = 0;
		$cat    = get_term_by( 'name', $item['category'], 'category' );
		if ( $cat ) {
			$cat_id = (int) $cat->term_id;
		} else {
			$new = wp_insert_term( $item['category'], 'category' );
			if ( ! is_wp_error( $new ) ) {
				$cat_id = (int) $new['term_id'];
			}
		}

		$content = sprintf(
			"<p>%s is a free, hand-crafted %s component from %s. Preview it live above, then copy the HTML, CSS and JavaScript below and paste it straight into your own project — no license, no sign-up, no strings attached.</p>",
			esc_html( $item['title'] ),
			esc_html( strtolower( $item['category'] ) ),
			esc_html( get_bloginfo( 'name' ) )
		);

		$post_id = wp_insert_post( array(
			'post_title'    => $item['title'],
			'post_name'     => $slug,
			'post_status'   => 'publish',
			'post_type'     => 'post',
			'post_content'  => $content,
			'post_date'     => $item['addedAt'] . ' 10:00:00',
			'post_category' => $cat_id ? array( $cat_id ) : array(),
			'tags_input'    => isset( $item['keywords'] ) ? (array) $item['keywords'] : array(),
		) );

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			$skipped++;
			continue;
		}

		update_post_meta( $post_id, '_uilib_html', $item['html'] );
		update_post_meta( $post_id, '_uilib_css', $item['css'] );
		update_post_meta( $post_id, '_uilib_js', $item['js'] );
		update_post_meta( $post_id, '_uilib_views_base', (int) $item['views'] );
		update_post_meta( $post_id, '_uilib_likes_base', (int) $item['likes'] );
		update_post_meta( $post_id, '_uilib_views_real', 0 );
		update_post_meta( $post_id, '_uilib_likes_real', 0 );

		$created++;
	}

	return array( 'created' => $created, 'skipped' => $skipped );
}
