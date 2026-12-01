<?php
if (!defined('ABSPATH')) { exit; }

function ttw_header_language_current() {
    return strtolower(str_replace('_', '-', get_locale()));
}

function ttw_header_language_rows() {
    if (!is_multisite()) { return; }
    $key = is_singular() ? get_post_meta(get_queried_object_id(), '_ttw_source_key', true) : '';
    if ($key) {
        $links = function_exists('ttw_destination_variants') ? ttw_destination_variants($key) : array();
    } elseif (is_singular()) {
        $links = array();
    } else {
        $links = array();
        foreach (get_sites(array('fields'=>'ids','number'=>0,'public'=>1,'archived'=>0,'spam'=>0,'deleted'=>0)) as $site_id) {
            if ((int) $site_id === (int) get_main_site_id()) { continue; }
            switch_to_blog((int) $site_id);
            try {
                if (get_option('blog_public')) { $links[str_replace('_','-',get_option('WPLANG') ?: 'en_US')] = home_url('/'); }
            } finally { restore_current_blog(); }
        }
    }
    foreach ($links as $code => $url) {
        $name = class_exists('Locale') ? Locale::getDisplayLanguage($code, get_locale()) : $code;
        echo '<li class="ttw-language-row"><a role="menuitem" hreflang="' . esc_attr($code) . '" href="' . esc_url($url) . '">' . esc_html($name ?: $code) . '</a></li>';
    }
}

add_action('template_redirect', function () {
    if (($_GET['ttw_language_options'] ?? '') !== '1' || is_admin()) { return; }
    nocache_headers();
    header('X-Robots-Tag: noindex', true);
    ob_start();
    ttw_header_language_rows();
    wp_send_json_success(array('html' => ob_get_clean()));
}, 0);
