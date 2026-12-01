<?php
/** Performance changes limited to single news articles. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function ttw_single_performance_assets() {
	if ( is_admin() || ! is_singular( 'post' ) || is_customize_preview() ) { return; }
	foreach ( array( 'ttw-header', 'ttw-footer', 'ttw-single' ) as $handle ) {
		wp_script_add_data( $handle, 'strategy', 'defer' );
	}
	// Keep calendar styles for shortcodes, reusable blocks and active widgets.
	if ( ! ttw_homepage_needs_eventon_styles() && ! apply_filters( 'ttw_single_keep_eventon_styles', false ) ) {
		wp_dequeue_style( 'evcal_cal_default' );
		wp_dequeue_style( 'evcal_google_fonts' );
	}
}
add_action( 'wp_enqueue_scripts', 'ttw_single_performance_assets', 1000 );

function ttw_single_priority_image( $html, $context, $attachment_id ) {
	if ( ! is_singular( 'post' ) || 'the_content' !== $context || ! class_exists( 'WP_HTML_Tag_Processor' ) ) { return $html; }
	$image = new WP_HTML_Tag_Processor( $html );
	if ( $image->next_tag( 'IMG' ) && 'high' === $image->get_attribute( 'fetchpriority' ) ) {
		// Honor WordPress's LCP choice without eager-loading every article image.
		$image->set_attribute( 'loading', 'eager' );
		$image->set_attribute( 'data-no-lazy', '1' );
		return $image->get_updated_html();
	}
	return $html;
}
add_filter( 'wp_content_img_tag', 'ttw_single_priority_image', 25, 3 );

function ttw_single_author_image_attributes( $url ) {
	// Keep the existing template call compatible, without a postmeta URL lookup.
	// The template retains the original author image URL and display dimensions.
	return ' decoding="async" data-no-lazy="1"';
}
