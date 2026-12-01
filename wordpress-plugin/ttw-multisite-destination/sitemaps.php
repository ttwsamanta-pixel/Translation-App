<?php
defined('ABSPATH') || exit;

add_action('template_redirect', function () {
    $path = wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
    if ($path !== '/sitemap.xml' && $path !== '/news-sitemap.xml') { return; }
    if (!get_option('blog_public')) { return; }
    if ($path === '/sitemap.xml') {
        wp_safe_redirect(home_url('/wp-sitemap.xml'), 301);
        exit;
    }
    $posts = get_posts(array('post_type'=>'post','post_status'=>'publish','has_password'=>false,
        'meta_key'=>'_ttw_source_key','posts_per_page'=>1000,'no_found_rows'=>true,
        'date_query'=>array(array('column'=>'post_date_gmt','after'=>gmdate('Y-m-d H:i:s', time() - 2 * DAY_IN_SECONDS)))));
    $language = strtolower(explode('_', get_locale())[0]);
    status_header(200);
    header('Content-Type: application/xml; charset=UTF-8');
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:news="http://www.google.com/schemas/sitemap-news/0.9">' . "\n";
    foreach ($posts as $post) {
        $url = get_permalink($post);
        if (!ttw_destination_indexable($post->ID) || wp_parse_url($url, PHP_URL_HOST) !== wp_parse_url(home_url(), PHP_URL_HOST)) { continue; }
        echo '<url><loc>' . esc_xml($url) . '</loc><news:news><news:publication><news:name>' . esc_xml(get_bloginfo('name')) .
            '</news:name><news:language>' . esc_xml($language) . '</news:language></news:publication><news:publication_date>' .
            esc_xml(get_post_time(DATE_W3C, true, $post)) . '</news:publication_date><news:title>' . esc_xml(get_the_title($post)) .
            '</news:title></news:news></url>' . "\n";
    }
    echo '</urlset>';
    exit;
}, 0);

add_filter('robots_txt', function ($output, $public) {
    return $public ? $output . "\nSitemap: " . home_url('/news-sitemap.xml') . "\n" : $output;
}, 10, 2);
