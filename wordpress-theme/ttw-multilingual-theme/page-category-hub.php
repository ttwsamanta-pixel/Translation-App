<?php
/**
 * Template Name: Category Hub Page
 * Template Post Type: page
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

$ttw_hub_id = get_queried_object_id();
$ttw_hub_category = get_term( absint( get_post_meta( $ttw_hub_id, '_ttw_hub_category', true ) ), 'category' );
$ttw_hub_valid = $ttw_hub_category instanceof WP_Term;
$ttw_hub_page = isset( $_GET['news_page'] ) && is_scalar( $_GET['news_page'] )
    ? max( 1, absint( wp_unslash( $_GET['news_page'] ) ) ) : 1;
$ttw_hub_query = new WP_Query( array(
    'post_type'           => 'post',
    'post_status'         => 'publish',
    'cat'                 => $ttw_hub_valid ? $ttw_hub_category->term_id : 0,
    'post__in'            => $ttw_hub_valid ? array() : array( 0 ),
    'posts_per_page'      => 10,
    'paged'               => $ttw_hub_page,
    'ignore_sticky_posts' => true,
    'orderby'            => 'date',
    'order'              => 'DESC',
) );

get_header();
get_template_part( 'template-parts/category-layout', null, array(
    'category'   => $ttw_hub_valid ? $ttw_hub_category : null,
    'title'      => $ttw_hub_valid ? $ttw_hub_category->name : get_the_title( $ttw_hub_id ),
    'query'      => $ttw_hub_query,
    'menu_items' => ttw_category_hub_menu_items( $ttw_hub_id ),
    'pagination' => array(
        'base'    => add_query_arg( 'news_page', '%#%', get_permalink( $ttw_hub_id ) ),
        'format'  => '',
        'current' => $ttw_hub_page,
        'total'   => $ttw_hub_query->max_num_pages,
    ),
) );
get_footer();
