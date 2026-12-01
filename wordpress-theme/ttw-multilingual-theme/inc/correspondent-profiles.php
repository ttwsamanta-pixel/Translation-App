<?php
/* START: File: Correspondent Profiles */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/* START: Section: Author Style Correspondent Links */
add_filter( 'post_type_link', function ( $url, $post, $leavename ) {
	global $wp_rewrite;
	if ( 'ttw_intl_corr' !== $post->post_type || ! $post->post_name || get_user_by( 'slug', $post->post_name ) ) {
		return $url;
	}
	$structure = $wp_rewrite->get_author_permastruct();
	return $structure ? home_url( user_trailingslashit( str_replace( '%author%', $leavename ? '%postname%' : $post->post_name, $structure ) ) ) : $url;
}, 20, 3 );

// Only resolve unused author slugs to published correspondent records.
add_filter( 'request', function ( $vars ) {
	if ( empty( $vars['author_name'] ) || get_user_by( 'slug', $vars['author_name'] ) ) { return $vars; }
	$profile = get_page_by_path( $vars['author_name'], OBJECT, 'ttw_intl_corr' );
	if ( $profile && 'publish' === $profile->post_status ) {
		unset( $vars['author_name'], $vars['author'] );
		$vars['post_type'] = 'ttw_intl_corr';
		$vars['name'] = $profile->post_name;
	}
	return $vars;
} );

add_action( 'template_redirect', function () {
	if ( ! is_singular( 'ttw_intl_corr' ) || is_preview() || is_feed() ) { return; }
	$url = get_permalink( get_queried_object_id() );
	$path = wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH );
	if ( untrailingslashit( (string) $path ) !== untrailingslashit( (string) wp_parse_url( $url, PHP_URL_PATH ) ) ) {
		wp_safe_redirect( $url, 301 );
		exit;
	}
}, 8 );
/* END: Section: Author Style Correspondent Links */

/* START: Section: Profile Template And Assets */
add_filter( 'template_include', function ( $template ) {
	return is_singular( 'ttw_intl_corr' ) ? TTW_DIR . '/team-profile.php' : $template;
}, 20 );
add_action( 'wp_enqueue_scripts', function () {
	if ( is_singular( 'ttw_intl_corr' ) ) {
		wp_enqueue_style( 'ttw-team', TTW_URI . '/assets/css/team.css', array( 'ttw-header' ), ttw_asset_version( '/assets/css/team.css' ) );
	}
}, 20 );
/* END: Section: Profile Template And Assets */
/* END: File: Correspondent Profiles */
