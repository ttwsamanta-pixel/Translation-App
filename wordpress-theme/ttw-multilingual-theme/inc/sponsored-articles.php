<?php
/* START: File: Sponsored Articles */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* START: Section: Sponsored Category Detection */
function ttw_is_sponsored_article( $post = null ) {
	$post = get_post( $post );
	return $post instanceof WP_Post && 'post' === $post->post_type && has_category( 196335, $post );
}

function ttw_is_sponsored_view() {
	return is_singular( 'post' ) && ttw_is_sponsored_article( get_queried_object_id() );
}
/* END: Section: Sponsored Category Detection */

/* START: Section: Permalinks And Rewrite Rules */
add_filter( 'post_link', function ( $url, $post, $leavename ) {
	if ( ttw_is_sponsored_article( $post ) ) {
		$slug = $leavename ? '%postname%' : $post->post_name;
		if ( '' !== $slug ) {
			return home_url( user_trailingslashit( '/sponsored/article/' . $slug ) );
		}
	}
	return $url;
}, 99, 3 );

add_action( 'init', function () {
	add_rewrite_rule( '^sponsored/article/([^/]+)(?:/([0-9]+))?/?$', 'index.php?post_type=post&name=$matches[1]&page=$matches[2]&ttw_sponsored_route=1', 'top' );
} );

add_filter( 'query_vars', function ( $vars ) {
	$vars[] = 'ttw_sponsored_route';
	return $vars;
} );

// Refresh once after upload, without rewriting the server's .htaccess file.
add_action( 'wp_loaded', function () {
	if ( is_admin() && current_user_can( 'manage_options' ) && '1' !== get_option( 'ttw_sponsored_routes_version' ) ) {
		flush_rewrite_rules( false );
		update_option( 'ttw_sponsored_routes_version', '1', false );
	}
} );

add_action( 'template_redirect', function () {
	if ( ! is_singular( 'post' ) || is_preview() || is_feed() || is_embed() ) {
		return;
	}
	if ( ! ttw_is_sponsored_view() && ! get_query_var( 'ttw_sponsored_route' ) ) {
		return;
	}
	$url = get_permalink( get_queried_object_id() );
	$page = (int) get_query_var( 'page' );
	if ( $page > 1 ) {
		$url = trailingslashit( $url ) . user_trailingslashit( (string) $page, 'single_paged' );
	}
	$requested = wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH );
	if ( untrailingslashit( (string) $requested ) !== untrailingslashit( (string) wp_parse_url( $url, PHP_URL_PATH ) ) ) {
		wp_safe_redirect( $url, 301 );
		exit;
	}
}, 9 );
/* END: Section: Permalinks And Rewrite Rules */

/* START: Section: Shared Template And Ad Shortcode Exclusions */
add_filter( 'single_template', function ( $template ) {
	return ttw_is_sponsored_view() ? TTW_DIR . '/single-sponsored.php' : $template;
}, 99 );

add_filter( 'pre_do_shortcode_tag', function ( $output, $tag ) {
	if ( ttw_is_sponsored_view() && 'adrotate' === $tag ) {
		return '';
	}
	return $output;
}, 10, 2 );
/* END: Section: Shared Template And Ad Shortcode Exclusions */

/* START: Section: Single Article Injection Safety */
function ttw_disable_single_article_adrotate_injection() {
	if ( ! ttw_is_sponsored_view() ) {
		return;
	}

	// Protect sponsored single articles from AdRotate's automatic in-content injection.
	// Regular (non-sponsored) articles keep AdRotate's paragraph-based ad injection.
	// Separate theme ad placements and partner widgets are not affected.
	// Run after the main query, before content can load ad scripts or floating ads.
	// Keep AdRotate's presentation assets available for any retained partner widgets.
	while ( false !== ( $priority = has_filter( 'the_content', 'adrotate_inject_posts' ) ) ) {
		remove_filter( 'the_content', 'adrotate_inject_posts', $priority );
	}
}
add_action( 'wp', 'ttw_disable_single_article_adrotate_injection', 99 );
/* END: Section: Single Article Injection Safety */
/* END: File: Sponsored Articles */
