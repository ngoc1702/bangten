<?php
/**
 * Helpers: chuyển đường dẫn "/..." thành URL đầy đủ theo địa chỉ site đang mở.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Paths saved as "/wp-content/..." or "/lien-he" resolve against the address the site is
 * opened on (maynenkhi.test, localhost/maynenkhi, ...), so images and links never break.
 */
function caia_site_url( $url ) {
	$url = trim( (string) $url );
	return preg_match( '#^/(?!/)#', $url ) ? home_url( $url ) : $url;
}

// Same for menu links and src/href in Text widgets (e.g. the header hotline icon).
add_filter( 'nav_menu_link_attributes', function( $atts ) {
	if ( ! empty( $atts['href'] ) ) {
		$atts['href'] = caia_site_url( $atts['href'] );
	}
	return $atts;
} );
add_filter( 'widget_text_content', function( $text ) {
	return preg_replace_callback( '#\b(src|href)="(/(?!/)[^"]*)"#', function( $m ) {
		return $m[1] . '="' . esc_url( home_url( $m[2] ) ) . '"';
	}, $text );
}, 5 );

