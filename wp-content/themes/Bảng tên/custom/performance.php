<?php
/**
 * Front-end performance: drop requests and markup the site never uses.
 */

// One Google Fonts request instead of two (Geist + Manrope).
add_action( 'wp_head', function () {
	remove_action( 'wp_head', 'caia_add_font_website', 1 );
	?>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Geist:ital,wght@0,100..900;1,100..900&amp;family=Manrope:wght@200..800&amp;display=swap">
	<link rel="preload" href="<?php echo esc_url( CHILD_URL . '/assets/fontawesome/webfonts/fa-solid-900.woff2' ); ?>" as="font" type="font/woff2" crossorigin>
	<?php
}, 0 );

// Front-end only: oEmbed script, block/global styles and head links nobody reads.
add_action( 'init', function () {
	if ( is_admin() ) {
		return;
	}
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head', 10 );
	remove_action( 'wp_head', 'rest_output_link_wp_head', 10 );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
	remove_action( 'wp_head', 'wp_oembed_add_host_js' );
	remove_action( 'template_redirect', 'rest_output_link_header', 11 );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_dequeue_script( 'wp-embed' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	if ( ! is_user_logged_in() ) {
		wp_dequeue_style( 'dashicons' );
	}
}, 200 );
