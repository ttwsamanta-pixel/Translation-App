<?php
if (!defined('ABSPATH')) { exit; }

function ttw_multilingual_logo() {
    return (string) (wp_get_attachment_image_url((int) get_theme_mod('custom_logo'), 'full') ?: TTW_URI . '/uploads/TTW-Logo.svg');
}

add_action('customize_register', function ($customizer) {
    $section = 'ttw_multilingual';
    $customizer->add_section($section, array('title'=>__('TTW edition settings', 'ttw')));
    foreach (array('ga4'=>'GA4 measurement ID','gtm'=>'Google Tag Manager ID','pixel'=>'Meta Pixel ID',
        'contact'=>'Public contact email','footer'=>'Footer text','currency'=>'Currency','linkedin'=>'LinkedIn URL',
        'facebook'=>'Facebook URL','x'=>'X URL','instagram'=>'Instagram URL','youtube'=>'YouTube URL') as $field => $label) {
        $key = 'ttw_edition_' . $field;
        $sanitize = $field === 'contact' ? 'sanitize_email' :
            (in_array($field,array('linkedin','facebook','x','instagram','youtube'),true) ? 'esc_url_raw' : 'sanitize_text_field');
        $customizer->add_setting($key, array('sanitize_callback'=>$sanitize));
        $customizer->add_control($key, array('label'=>__($label,'ttw'),'section'=>$section,'type'=>'text'));
    }
    foreach (array('home-top','home-bottom','category-feed','category-feed-secondary','single-top','single-inline') as $slot) {
        $key = 'ttw_edition_ad_' . $slot;
        $customizer->add_setting($key, array('sanitize_callback'=>'absint'));
        $customizer->add_control($key, array('label'=>sprintf(__('AdRotate group for %s','ttw'),$slot),'section'=>$section,'type'=>'number'));
    }
    foreach (array('ads_txt'=>'ads.txt records','labels'=>'Localized labels as a JSON object') as $field => $label) {
        $key = 'ttw_edition_' . $field;
        $customizer->add_setting($key, array('sanitize_callback'=>'sanitize_textarea_field'));
        $customizer->add_control($key, array('label'=>__($label,'ttw'),'section'=>$section,'type'=>'textarea'));
    }
});

add_filter('gettext', function ($translation, $label, $domain) {
    if ($domain !== 'ttw') { return $translation; }
    static $site_labels = array();
    $site = get_current_blog_id();
    if (!isset($site_labels[$site])) {
        $site_labels[$site] = (array) json_decode((string) get_theme_mod('ttw_edition_labels', ''), true);
    }
    return isset($site_labels[$site][$label]) && is_string($site_labels[$site][$label])
        ? sanitize_text_field($site_labels[$site][$label]) : $translation;
}, 10, 3);

add_filter('ttw_multilingual_ad_shortcode', function ($shortcode, $slot) {
    if (!apply_filters('ttw_edition_ads_allowed', false)) { return ''; }
    $group = (int) get_theme_mod('ttw_edition_ad_' . $slot, 0);
    return $group && shortcode_exists('adrotate') ? '[adrotate group="' . $group . '"]' : '';
}, 10, 2);

add_action('wp_head', function () {
    if (!apply_filters('ttw_edition_analytics_allowed', false)) { return; }
    $ga = strtoupper(trim((string) get_theme_mod('ttw_edition_ga4', '')));
    $gtm = strtoupper(trim((string) get_theme_mod('ttw_edition_gtm', '')));
    $pixel = trim((string) get_theme_mod('ttw_edition_pixel', ''));
    if (preg_match('/^GTM-[A-Z0-9]{4,}$/D', $gtm)) {
        echo '<script>window.dataLayer=window.dataLayer||[];window.dataLayer.push({"gtm.start":Date.now(),event:"gtm.js"});</script>';
        printf('<script async src="%s"></script>', esc_url('https://www.googletagmanager.com/gtm.js?id=' . $gtm));
    } elseif (preg_match('/^G-[A-Z0-9]{4,}$/D', $ga)) {
        printf('<script async src="%s"></script>', esc_url('https://www.googletagmanager.com/gtag/js?id=' . $ga));
        echo '<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag("js",new Date());gtag("config",' . wp_json_encode($ga) . ');</script>';
    }
    if (preg_match('/^\d{5,30}$/D', $pixel)) {
        echo '<script>window.fbq=window.fbq||function(){(fbq.queue=fbq.queue||[]).push(arguments)};fbq.version="2.0";fbq("init",' . wp_json_encode($pixel) . ');fbq("track","PageView");</script>';
        echo '<script async src="https://connect.facebook.net/en_US/fbevents.js"></script>';
    }
});

add_action('template_redirect', function () {
    if (wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) !== '/ads.txt') { return; }
    $records = trim((string) get_theme_mod('ttw_edition_ads_txt', ''));
    if ($records === '') { return; }
    status_header(200);
    header('Content-Type: text/plain; charset=utf-8');
    echo str_replace("\r", '', $records) . "\n";
    exit;
}, 0);
