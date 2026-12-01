<?php
/**
 * Plugin Name: TTW Multisite Destination
 * Description: Receives approved translations through a site-scoped WordPress REST endpoint.
 * Version: 1.0.0
 * Requires PHP: 7.4
 * Requires at least: 6.2
 * Network: true
 */
if (!defined('ABSPATH')) { exit; }

add_action('application_password_did_authenticate', function ($user) {
    $GLOBALS['ttw_destination_application_user'] = $user->ID;
}, 10, 1);

function ttw_destination_permission() {
    $user = get_current_user_id();
    if (!is_multisite() || !is_ssl() || !$user || $user !== (int) ($GLOBALS['ttw_destination_application_user'] ?? 0)
        || is_super_admin($user) || !is_user_member_of_blog($user, get_current_blog_id())
        || !current_user_can('publish_posts') || !current_user_can('publish_pages')
        || !current_user_can('edit_others_posts') || !current_user_can('edit_others_pages')
        || !current_user_can('delete_others_posts') || !current_user_can('delete_others_pages') || !current_user_can('upload_files')) {
        return new WP_Error('ttw_destination_forbidden', 'An authorized application password is required.', array('status' => 403));
    }
    return true;
}

add_action('rest_api_init', function () {
    register_rest_route('ttw-destination/v1', '/identity', array(
        'methods' => 'GET', 'permission_callback' => 'ttw_destination_permission',
        'callback' => function () {
            return array('siteId' => get_current_blog_id(), 'siteName' => mb_substr(get_bloginfo('name'), 0, 190),
                'origin' => untrailingslashit(home_url()),
                'locale' => get_locale(), 'multisite' => is_multisite(), 'canPublish' => true,
                'networkOrigin' => untrailingslashit(network_home_url()));
        },
    ));
    register_rest_route('ttw-destination/v1', '/publications', array(
        'methods' => 'POST', 'permission_callback' => 'ttw_destination_permission', 'callback' => 'ttw_destination_publication',
    ));
});

function ttw_destination_publication($request) {
    global $wpdb;
    $data = $request->get_json_params();
    if (!is_array($data)) {
        return new WP_Error('ttw_invalid_publication', 'Expected a JSON publication.', array('status' => 400));
    }
    $key = $data['key'] ?? '';
    $hash = $data['sourceHash'] ?? '';
    $type = $data['type'] ?? '';
    $action = $data['action'] ?? '';
    $revision = $data['revision'] ?? 0;
    $generation = $data['generation'] ?? 0;
    if (!is_string($key) || !preg_match('/^[a-f0-9]{64}$/D', $key)
        || !is_string($hash) || !preg_match('/^[a-f0-9]{64}$/D', $hash)
        || !in_array($type, array('post','page'), true) || !in_array($action, array('publish','draft','withdraw','expire'), true)
        || !is_int($revision) || $revision < 1 || !is_int($generation) || $generation < 1 || ($data['siteId'] ?? 0) !== get_current_blog_id()
        || ($data['origin'] ?? '') !== untrailingslashit(home_url())) {
        return new WP_Error('ttw_invalid_publication', 'Invalid publication or destination identity.', array('status' => 400));
    }
    $lock = 'ttw-' . substr(hash('sha256', $wpdb->posts . ':' . $key), 0, 55);
    if ((int) $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 4)', $lock)) !== 1) {
        return new WP_Error('ttw_busy', 'Another update is in progress.', array('status' => 409));
    }
    try {
        $marker = 'ttw:' . $key;
        // The marker is part of the post insert, so a retry can recover even before custom metadata is saved.
        $post_id = (int) $wpdb->get_var($wpdb->prepare("SELECT ID FROM {$wpdb->posts} WHERE post_content_filtered=%s AND post_type=%s ORDER BY ID LIMIT 1", $marker, $type));
        if ($post_id && (int) get_post_meta($post_id, '_ttw_generation', true) > $generation) {
            return new WP_Error('ttw_stale_generation', 'A more recent operation already completed.', array('status' => 422));
        }
        if ($action === 'withdraw' || $action === 'expire') {
            if ($post_id && get_post_status($post_id) !== 'trash' && !wp_trash_post($post_id)) {
                return new WP_Error('ttw_remove_failed', 'WordPress could not remove this post.', array('status' => 503));
            }
            if ($post_id) {
                update_post_meta($post_id, '_ttw_revision', $revision);
                update_post_meta($post_id, '_ttw_generation', $generation);
                if ($action === 'expire' && get_option('ttw_destination_delete_unused_media')) {
                    ttw_destination_cleanup_media($post_id);
                }
            }
            return array('postId' => $post_id, 'url' => '', 'mediaId' => 0);
        }
        foreach (array('title','content','excerpt','slug','seoTitle','seoDescription','image','imageAlt','publishedAt','sourceCanonical','sourceAuthor') as $field) {
            if (!isset($data[$field]) || !is_string($data[$field])) {
                return new WP_Error('ttw_invalid_fields', 'Invalid translated fields.', array('status' => 400));
            }
        }
        if (strlen($data['content']) > 2000000 || trim($data['title']) === '' || !strtotime($data['publishedAt'])) {
            return new WP_Error('ttw_invalid_content', 'Invalid translated content.', array('status' => 400));
        }
        $previous_image = $post_id ? (int) get_post_thumbnail_id($post_id) : 0;
        $image = $data['image'] === '' ? 0 : ttw_destination_image($data['image'], $data['imageAlt']);
        if (is_wp_error($image)) { return $image; }
        // Create and update as draft until the taxonomy, image, and SEO metadata are ready.
        // Keep previously published posts live when applying an update.
        $was_live = $post_id && get_post_status($post_id) === 'publish';
        $date_gmt = gmdate('Y-m-d H:i:s', strtotime($data['publishedAt']));
        $post = array(
            'ID' => $post_id, 'post_type' => $type, 'post_status' => $was_live ? 'publish' : 'draft',
            'post_name' => sanitize_title($data['slug']), 'post_title' => sanitize_text_field($data['title']),
            'post_content' => wp_kses_post($data['content']), 'post_excerpt' => wp_strip_all_tags($data['excerpt']),
            'post_content_filtered' => $marker, 'post_date_gmt' => $date_gmt, 'post_date' => get_date_from_gmt($date_gmt),
        );
        $post_id = wp_insert_post(wp_slash($post), true);
        if (is_wp_error($post_id) || !$post_id) {
            return new WP_Error('ttw_save_failed', 'WordPress could not save the post.', array('status' => 503));
        }
        if ($type === 'page') {
            $template = $data['pageTemplate'] ?? '';
            if (is_string($template) && array_key_exists($template, wp_get_theme()->get_page_templates(null, 'page'))) {
                update_post_meta($post_id, '_wp_page_template', $template);
            }
        }
        if ($image) { set_post_thumbnail($post_id, $image); }
        else { delete_post_thumbnail($post_id); }
        if ($type === 'post') {
            foreach (array('categories' => 'category', 'tags' => 'post_tag') as $field => $taxonomy) {
                $terms = array_slice(array_values(array_filter((array) ($data[$field] ?? array()), 'is_string')), 0, 100);
                $translated = array_map('sanitize_text_field', $terms);
                $result = wp_set_object_terms($post_id, array_values(array_filter($translated, 'strlen')), $taxonomy);
                if (is_wp_error($result)) {
                    return new WP_Error('ttw_terms_failed', 'WordPress could not assign taxonomy terms.', array('status' => 503));
                }
            }
        }
        update_post_meta($post_id, '_ttw_seo_title', sanitize_text_field($data['seoTitle']));
        update_post_meta($post_id, '_ttw_seo_description', sanitize_text_field($data['seoDescription']));
        update_post_meta($post_id, '_ttw_source_key', $key);
        update_post_meta($post_id, '_ttw_hash', $hash);
        update_post_meta($post_id, '_ttw_source_canonical', esc_url_raw($data['sourceCanonical'], array('http','https')));
        update_post_meta($post_id, '_ttw_source_author', sanitize_text_field($data['sourceAuthor']));
        if ($action === 'publish' && !$was_live) {
            $result = wp_update_post(array('ID' => $post_id, 'post_status' => 'publish'), true);
            if (is_wp_error($result) || !$result || get_post_status($post_id) !== 'publish') {
                return new WP_Error('ttw_publish_failed', 'WordPress could not publish the post.', array('status' => 503));
            }
        }
        update_post_meta($post_id, '_ttw_revision', $revision);
        update_post_meta($post_id, '_ttw_generation', $generation);
        if ($previous_image && $previous_image !== $image) { ttw_destination_delete_image($previous_image); }
        return ttw_destination_receipt($post_id);
    } finally {
        $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lock));
    }
}

function ttw_destination_receipt($post_id) {
    return array('postId' => (int) $post_id, 'url' => (string) get_permalink($post_id), 'mediaId' => (int) get_post_thumbnail_id($post_id));
}

function ttw_destination_image($url, $alt) {
    global $wpdb;
    $parts = wp_parse_url($url);
    $allowed = (array) get_site_option('ttw_destination_media_hosts', array('travelandtourworld.com','www.travelandtourworld.com'));
    if (!is_array($parts) || ($parts['scheme'] ?? '') !== 'https' || isset($parts['user']) || isset($parts['pass'])
        || isset($parts['port']) || !in_array(strtolower($parts['host'] ?? ''), $allowed, true)) {
        return new WP_Error('ttw_image_host', 'The image host is outside the network media allowlist.', array('status' => 400));
    }
    $hash = hash('sha256', $url);
    $lock = 'ttw-img-' . substr(hash('sha256', $wpdb->posts . ':' . $hash), 0, 50);
    if ((int) $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 4)', $lock)) !== 1) {
        return new WP_Error('ttw_image_busy', 'Another media operation is in progress.', array('status' => 409));
    }
    try {
        $existing = get_posts(array('post_type' => 'attachment','post_status' => 'inherit','fields' => 'ids',
            'posts_per_page' => 1,'meta_key' => '_ttw_imported_image','meta_value' => $hash));
        if ($existing) { return (int) $existing[0]; }
        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';
        $file = wp_tempnam('ttw-featured');
        if (!$file) { return new WP_Error('ttw_image_temp', 'Could not prepare the image.', array('status' => 503)); }
        try {
            $response = wp_safe_remote_get($url, array('stream' => true,'filename' => $file,'timeout' => 12,
                'redirection' => 0,'limit_response_size' => 8000001));
            if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
                return new WP_Error('ttw_image_download', 'The source image could not be downloaded.', array('status' => 503));
            }
            $info = wp_getimagesize($file);
            $extensions = array('image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif');
            $extension = $extensions[$info['mime'] ?? ''] ?? '';
            if (!$extension || filesize($file) > 8000000 || $info[0] * $info[1] > 40000000) {
                return new WP_Error('ttw_image_invalid', 'The source image format or size is unsupported.', array('status' => 400));
            }
            $attachment = media_handle_sideload(array('name' => 'ttw-' . substr($hash,0,20) . '.' . $extension,'tmp_name' => $file), 0);
            if (is_wp_error($attachment)) {
                return new WP_Error('ttw_image_upload', 'WordPress could not add the featured image.', array('status' => 503));
            }
            update_post_meta($attachment, '_ttw_imported_image', $hash);
            update_post_meta($attachment, '_wp_attachment_image_alt', sanitize_text_field($alt));
            return (int) $attachment;
        } finally { if (is_file($file)) { unlink($file); } }
    } finally { $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lock)); }
}

function ttw_destination_cleanup_media($post_id) {
    $image = (int) get_post_thumbnail_id($post_id);
    if ($image && get_post_meta($image, '_ttw_imported_image', true)) {
        delete_post_thumbnail($post_id);
        ttw_destination_delete_image($image);
    }
}

function ttw_destination_delete_image($image) {
    global $wpdb;
    // Enable after auditing other plugins that reference attachments in custom tables or options.
    if (!get_option('ttw_destination_delete_unused_media') || !get_post_meta($image, '_ttw_imported_image', true)) { return; }
    $attachment = get_post($image);
    if (!$attachment || $attachment->post_parent || !($url = wp_get_attachment_url($image))) { return; }
    $ref = $wpdb->get_var($wpdb->prepare("SELECT post_id FROM {$wpdb->postmeta}
        WHERE post_id<>%d AND (meta_value=%s OR meta_value LIKE %s) LIMIT 1", $image, (string) $image, '%' . $wpdb->esc_like(wp_basename($url)) . '%'));
    $inline = $wpdb->get_var($wpdb->prepare("SELECT ID FROM {$wpdb->posts} WHERE ID<>%d AND post_content LIKE %s LIMIT 1",
        $image, '%' . $wpdb->esc_like(wp_basename($url)) . '%'));
    if (!$ref && !$inline) { wp_delete_attachment($image, true); }
}

add_filter('pre_get_document_title', function ($title) {
    if (!is_singular()) { return $title; }
    return get_post_meta(get_queried_object_id(), '_ttw_seo_title', true) ?: $title;
});
add_action('wp_head', function () {
    if (!is_singular() || !($key = get_post_meta(get_queried_object_id(), '_ttw_source_key', true))) { return; }
    $id = get_queried_object_id();
    $title = get_post_meta($id, '_ttw_seo_title', true) ?: get_the_title($id);
    $description = get_post_meta($id, '_ttw_seo_description', true);
    $url = get_permalink($id);
    if ($description) { echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n"; }
    foreach (array('og:title'=>$title,'og:description'=>$description,'og:url'=>$url,'og:type'=>is_singular('post')?'article':'website',
        'og:image'=>get_the_post_thumbnail_url($id, 'full')) as $name => $value) {
        if ($value) { echo '<meta property="' . esc_attr($name) . '" content="' . esc_attr($value) . '">' . "\n"; }
    }
    $image = get_the_post_thumbnail_url($id, 'full');
    foreach (array('twitter:card'=>$image ? 'summary_large_image' : 'summary', 'twitter:title'=>$title,
        'twitter:description'=>$description, 'twitter:image'=>$image) as $name => $value) {
        if ($value) { echo '<meta name="' . esc_attr($name) . '" content="' . esc_attr($value) . '">' . "\n"; }
    }
    if (ttw_destination_indexable($id)) {
        foreach (ttw_destination_variants($key) as $code => $item) {
            echo '<link rel="alternate" hreflang="' . esc_attr($code) . '" href="' . esc_url($item) . '">' . "\n";
        }
    }
    if (is_singular('post')) {
        $schema = array('@context'=>'https://schema.org','@type'=>'NewsArticle','headline'=>$title,
            'mainEntityOfPage'=>$url,'description'=>$description,'inLanguage'=>str_replace('_','-',get_locale()),
            'datePublished'=>get_post_time(DATE_W3C,true,$id),'dateModified'=>get_post_modified_time(DATE_W3C,true,$id),
            'publisher'=>array('@type'=>'Organization','name'=>get_bloginfo('name'),'url'=>home_url('/')));
        if ($image) { $schema['image'] = array($image); }
        $author = get_post_meta($id, '_ttw_source_author', true);
        if ($author) { $schema['author'] = array('@type'=>'Person','name'=>$author); }
        echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP) . '</script>' . "\n";
    }
});

function ttw_destination_indexable($id) {
    $post = get_post($id);
    return $post && $post->post_status === 'publish' && $post->post_password === '' &&
        (bool) get_option('blog_public') && apply_filters('ttw_destination_indexable', true, $id);
}

function ttw_destination_variants($key) {
    static $memo = array();
    if (isset($memo[$key])) { return $memo[$key]; }
    $sites = get_sites(array('fields'=>'ids','number'=>0,'public'=>1,'archived'=>0,'spam'=>0,'deleted'=>0));
    $variants = array();
    foreach ($sites as $site) {
        switch_to_blog((int) $site);
        try {
            if (!get_option('blog_public')) { continue; }
            $items = get_posts(array('fields'=>'ids','post_type'=>array('post','page'),'post_status'=>'publish',
                'has_password'=>false,'posts_per_page'=>1,'meta_key'=>'_ttw_source_key','meta_value'=>$key,'suppress_filters'=>false));
            if ($items && ttw_destination_indexable($items[0])) {
                $variants[str_replace('_','-', get_option('WPLANG') ?: 'en_US')] = get_permalink($items[0]);
            }
        } finally { restore_current_blog(); }
    }
    return $memo[$key] = $variants;
}

require_once __DIR__ . '/sitemaps.php';
require_once __DIR__ . '/localized-links.php';
