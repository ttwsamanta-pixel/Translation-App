<?php
/** Enforce title-only matching for the public news search, not dashboard queries. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function ttw_is_public_news_search( $query ) {
	return ! is_admin() && $query->is_main_query() && $query->is_search();
}

function ttw_enforce_news_search( $query ) {
	if ( ! ttw_is_public_news_search( $query ) ) { return; }
	$query->set( 'post_type', 'post' );
	$query->set( 'post_status', 'publish' );
	$query->set( 'search_columns', array( 'post_title' ) );
	$query->set( 'search_fields', array( 'post_title' ) );
	// ElasticPress does not use WordPress's SQL search_columns setting.
	// Keep this one strict search on the native query; other searches are unchanged.
	$query->set( 'ep_integrate', false );
	$query->set( 'suppress_filters', false );
}
add_action( 'pre_get_posts', 'ttw_enforce_news_search', PHP_INT_MAX );

function ttw_news_title_search_sql( $search, $query ) {
	if ( ! ttw_is_public_news_search( $query ) ) { return $search; }
	global $wpdb;
	// Reuse WordPress's parsed terms (including quoted phrases and exclusions).
	$terms = $query->get( 'search_terms' );
	if ( ! is_array( $terms ) || ! $terms ) { return ' AND 1=0 '; }
	$wildcard = $query->get( 'exact' ) ? '' : '%';
	$prefix = apply_filters( 'wp_query_search_exclusion_prefix', '-' );
	$parts = array();
	foreach ( $terms as $term ) {
		$exclude = $prefix && strpos( $term, $prefix ) === 0;
		if ( $exclude ) { $term = substr( $term, strlen( $prefix ) ); }
		$operator = $exclude ? 'NOT LIKE' : 'LIKE';
		$parts[] = $wpdb->prepare( "{$wpdb->posts}.post_title $operator %s", $wildcard . $wpdb->esc_like( $term ) . $wildcard );
	}
	$search = ' AND (' . implode( ' AND ', $parts ) . ')';
	if ( ! is_user_logged_in() ) { $search .= " AND ({$wpdb->posts}.post_password = '')"; }
	return $search;
}
add_filter( 'posts_search', 'ttw_news_title_search_sql', PHP_INT_MAX, 2 );
