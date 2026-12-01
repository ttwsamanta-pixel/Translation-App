<?php
/**
 * Category archive template.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

get_header();
get_template_part( 'template-parts/category-layout', null, array(
    'category' => get_queried_object(),
    'title'    => single_cat_title( '', false ),
    'query'    => $GLOBALS['wp_query'],
) );
get_footer();
