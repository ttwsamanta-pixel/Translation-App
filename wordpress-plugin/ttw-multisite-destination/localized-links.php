<?php
defined('ABSPATH') || exit;

add_filter('the_content', function ($content) {
    if (!is_singular() || !in_the_loop() || !is_main_query()) { return $content; }
    $source = get_post_meta(get_queried_object_id(), '_ttw_source_canonical', true);
    $source_host = preg_replace('/^www\./i', '', (string) wp_parse_url($source, PHP_URL_HOST));
    if (!$source_host) { return $content; }
    $tags = new WP_HTML_Tag_Processor($content);
    $targets = array();
    while ($tags->next_tag('A')) {
        $href = $tags->get_attribute('href');
        if (!is_string($href) || $href === '' || $href[0] === '#') { continue; }
        $url = WP_Http::make_absolute_url($href, $source);
        $host = preg_replace('/^www\./i', '', (string) wp_parse_url($url, PHP_URL_HOST));
        if (strcasecmp($host, $source_host) !== 0) { continue; }
        $path = untrailingslashit((string) wp_parse_url($url, PHP_URL_PATH));
        $targets[$href] = $path;
    }
    if (!$targets) { return $content; }
    $alternates = array();
    foreach (array_slice(array_unique($targets), 0, 80) as $path) {
        foreach (array('https://', 'http://') as $scheme) {
            foreach (array($source_host, 'www.' . $source_host) as $host) {
                $alternates[] = $scheme . $host . $path;
                $alternates[] = $scheme . $host . $path . '/';
            }
        }
    }
    $matches = get_posts(array('post_type'=>array('post','page'),'post_status'=>'publish','has_password'=>false,
        'fields'=>'ids','numberposts'=>160,'meta_query'=>array(array('key'=>'_ttw_source_canonical','value'=>$alternates,'compare'=>'IN'))));
    $links = array('' => home_url('/'));
    foreach ($matches as $id) {
        $canonical = get_post_meta($id, '_ttw_source_canonical', true);
        $links[untrailingslashit((string) wp_parse_url($canonical, PHP_URL_PATH))] = get_permalink($id);
    }
    $tags = new WP_HTML_Tag_Processor($content);
    while ($tags->next_tag('A')) {
        $href = $tags->get_attribute('href');
        if (!is_string($href) || !array_key_exists($href, $targets)) { continue; }
        if (isset($links[$targets[$href]])) {
            $fragment = wp_parse_url($href, PHP_URL_FRAGMENT);
            $tags->set_attribute('href', $links[$targets[$href]] . ($fragment ? '#' . $fragment : ''));
        } else {
            $tags->remove_attribute('href');
        }
    }
    return $tags->get_updated_html();
}, 12);
