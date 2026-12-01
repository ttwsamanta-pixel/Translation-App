<?php
/** Keep injected advert markup from enclosing subsequent editorial content. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ttw_balance_injected_article_fragment( $html ) {
	// Raw script/style text is not HTML and must survive balancing byte-for-byte.
	$raw = array();
	$prefix = 'ttw-raw-' . wp_generate_uuid4();
	$html = preg_replace_callback( '~<(script|style)\b[^>]*>.*?</\1\s*>~is', function ( $match ) use ( &$raw, $prefix ) {
		$key = '<!--' . $prefix . '-' . count( $raw ) . '-->';
		$raw[ $key ] = $match[0];
		return $key;
	}, $html );
	return strtr( force_balance_tags( $html ), $raw );
}

function ttw_inject_article_ads_with_boundaries( $content ) {
	if ( ! apply_filters( 'ttw_edition_ads_allowed', false ) ) {
		return $content;
	}
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return adrotate_inject_posts( $content );
	}

	// Retain the original paragraph delimiters for AdRotate's placement counting.
	$prefix = 'ttw-editorial-' . wp_generate_uuid4();
	$chunks = explode( '</p>', $content );
	$marked = '';
	$original = array();
	$last = count( $chunks ) - 1;
	foreach ( $chunks as $index => $chunk ) {
		$closing = $index < $last ? '</p>' : '';
		$original[] = $chunk . $closing;
		$marked .= '<!--' . $prefix . '-start-' . $index . '-->' . $chunk
			. '<!--' . $prefix . '-end-' . $index . '-->' . $closing;
	}
	$injected = adrotate_inject_posts( $marked );
	$pattern = '~<!--' . preg_quote( $prefix, '~' ) . '-start-(\d+)-->.*?<!--'
		. preg_quote( $prefix, '~' ) . '-end-\1-->~s';
	preg_match_all( $pattern, $injected, $matches, PREG_OFFSET_CAPTURE );
	if ( count( $matches[0] ) !== count( $original ) ) {
		// Unexpected plugin rewriting: keep its output, without leaking markers.
		return preg_replace( '~<!--' . preg_quote( $prefix, '~' ) . '-(?:start|end)-\d+-->~', '', $injected );
	}

	$output = '';
	$offset = 0;
	foreach ( $matches[0] as $index => $match ) {
		$fragment = substr( $injected, $offset, $match[1] - $offset );
		// Some versions retain </p>; others discard it. Original chunks restore it.
		$fragment = preg_replace( '~^</p>~', '', $fragment );
		$output .= ttw_balance_injected_article_fragment( $fragment ) . $original[ $index ];
		$offset = $match[1] + strlen( $match[0] );
	}
	$output .= ttw_balance_injected_article_fragment( substr( $injected, $offset ) );
	return $output;
}

function ttw_register_article_injection_boundaries() {
	if ( ! is_singular( 'post' ) || ttw_is_sponsored_view() ) {
		return;
	}
	while ( false !== ( $priority = has_filter( 'the_content', 'adrotate_inject_posts' ) ) ) {
		remove_filter( 'the_content', 'adrotate_inject_posts', $priority );
		add_filter( 'the_content', 'ttw_inject_article_ads_with_boundaries', $priority );
	}
}
add_action( 'wp', 'ttw_register_article_injection_boundaries', 100 );
