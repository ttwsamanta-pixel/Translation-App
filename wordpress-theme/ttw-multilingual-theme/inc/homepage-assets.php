<?php
/* START: File: Homepage Asset Loading */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/* START: Section: Preserve Embedded EventON Calendars */
function ttw_homepage_has_calendar_markup( $text ) {
	// Reusable/dynamic content may render a calendar that is not visible here.
	return (bool) preg_match( '/\[(?:add_eventon|eventon|evo_)[a-z0-9_]*\b|<!--\s*wp:(?:eventon\/|evo\/|block\b|shortcode\b)/i', $text );
}

function ttw_homepage_needs_eventon_styles() {
	$post = get_queried_object();
	if ( $post instanceof WP_Post && ttw_homepage_has_calendar_markup( $post->post_content ) ) { return true; }
	foreach ( (array) wp_get_sidebars_widgets() as $sidebar => $widgets ) {
		if ( 'wp_inactive_widgets' === $sidebar || ! is_array( $widgets ) ) { continue; }
		foreach ( $widgets as $widget ) {
			if ( preg_match( '/eventon|evcal|evo_/i', $widget ) ) { return true; }
			if ( preg_match( '/^(.+)-(\d+)$/', $widget, $matches ) ) {
				$settings = get_option( 'widget_' . $matches[1], array() );
				if ( ttw_homepage_has_calendar_markup( wp_json_encode( $settings[ (int) $matches[2] ] ?? array(), JSON_UNESCAPED_SLASHES ) ) ) { return true; }
			}
		}
	}
	return false;
}
/* END: Section: Preserve Embedded EventON Calendars */

/* START: Section: Remove Unused Calendar CSS On The Custom Homepage */
function ttw_trim_homepage_calendar_styles() {
	if ( is_admin() || ! is_front_page() || is_customize_preview() || ttw_homepage_needs_eventon_styles() ) { return; }
	if ( apply_filters( 'ttw_homepage_keep_eventon_styles', false ) ) { return; }
	// The homepage reads event posts but renders its own cards, not EventON calendars.
	// Leave the shared icon font and scripts available to other plugins and ads.
	wp_dequeue_style( 'evcal_cal_default' );
	wp_dequeue_style( 'evcal_google_fonts' );
}
add_action( 'wp_enqueue_scripts', 'ttw_trim_homepage_calendar_styles', 999 );
/* END: Section: Remove Unused Calendar CSS On The Custom Homepage */

function ttw_defer_homepage_theme_scripts() {
	if ( is_admin() || ! is_front_page() || is_customize_preview() ) { return; }
	// These scripts initialize on DOMContentLoaded and have no jQuery dependency.
	// WordPress resolves the strategy against any registered dependent scripts.
	foreach ( array( 'ttw-header', 'ttw-footer', 'ttw-home' ) as $handle ) {
		wp_script_add_data( $handle, 'strategy', 'defer' );
	}
}
add_action( 'wp_enqueue_scripts', 'ttw_defer_homepage_theme_scripts', 1000 );
/* END: File: Homepage Asset Loading */
