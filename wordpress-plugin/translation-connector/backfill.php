<?php
defined('ABSPATH') || exit;

add_action('application_password_did_authenticate', function ($user) {
    $GLOBALS['ttw_backfill_application_password_user'] = $user->ID;
});

add_action('rest_api_init', function () {
    register_rest_route('ttw-source/v1', '/backfill', array(
        'methods' => 'POST',
        'permission_callback' => function () {
            $user = get_current_user_id();
            return defined('TTW_TRANSLATION_READ_BACKFILL') && TTW_TRANSLATION_READ_BACKFILL &&
                defined('TTW_TRANSLATION_BACKFILL_USER_ID') && $user && $user === (int) TTW_TRANSLATION_BACKFILL_USER_ID &&
                is_ssl() && $user === (int) ($GLOBALS['ttw_backfill_application_password_user'] ?? 0) && current_user_can('read');
        },
        'callback' => 'ttw_translation_backfill',
    ));
});

function ttw_translation_backfill(WP_REST_Request $request) {
    global $wpdb;
    $start = $request->get_param('startDate');
    $end = $request->get_param('endDate');
    $cursor = filter_var($request->get_param('cursor'), FILTER_VALIDATE_INT, array('options' => array('min_range' => 0)));
    $limit = filter_var($request->get_param('limit'), FILTER_VALIDATE_INT, array('options' => array('min_range' => 1, 'max_range' => 20)));
    $categories = $request->get_param('categories');
    $today = gmdate('Y-m-d');
    $first = gmdate('Y-m-d', strtotime($today . ' -29 days UTC'));
    foreach (array($start, $end) as $date) {
        if (!is_string($date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $date) ||
            !checkdate((int) substr($date, 5, 2), (int) substr($date, 8, 2), (int) substr($date, 0, 4))) {
            return new WP_Error('ttw_backfill_date', 'Expected UTC calendar dates.', array('status' => 400));
        }
    }
    if ($start < $first || $start > $end || $end > $today || $cursor === false || $limit === false ||
        !is_array($categories) || count($categories) > 100) {
        return new WP_Error('ttw_backfill_range', 'Invalid backfill selection.', array('status' => 400));
    }
    $selected = array();
    foreach ($categories as $category) {
        if (!is_string($category) || trim($category) === '' || strlen($category) > 800) {
            return new WP_Error('ttw_backfill_category', 'Invalid category name.', array('status' => 400));
        }
        $selected[] = sanitize_title($category);
    }
    $ids = $wpdb->get_col($wpdb->prepare(
        "SELECT ID FROM {$wpdb->posts} WHERE post_type='post' AND post_status='publish' AND post_password=''
         AND post_date_gmt BETWEEN %s AND %s AND ID>%d ORDER BY ID LIMIT %d",
        $start . ' 00:00:00', $end . ' 23:59:59', $cursor, $limit
    ));
    if ($wpdb->last_error) { return new WP_Error('ttw_backfill_unavailable', 'Source query failed.', array('status' => 503)); }
    $items = array();
    foreach ($ids as $id) {
        $cursor = (int) $id;
        $post = get_post($id);
        if (!$post || $post->post_status !== 'publish' || $post->post_password !== '' ||
            ttw_translation_mode($id) === 'disabled') { continue; }
        if ($selected) {
            $slugs = array();
            foreach (get_the_category($id) as $term) {
                $slugs[] = sanitize_title($term->name);
                foreach (get_ancestors($term->term_id, 'category', 'taxonomy') as $ancestor) {
                    $parent = get_category($ancestor);
                    if ($parent && !is_wp_error($parent)) { $slugs[] = sanitize_title($parent->name); }
                }
            }
            if (!array_intersect($selected, $slugs)) { continue; }
        }
        $payload = ttw_translation_payload($post, 'publish');
        $payload['modifiedAt'] = get_post_modified_time(DATE_ATOM, true, $post);
        $items[] = $payload;
    }
    return rest_ensure_response(array('items' => $items, 'cursor' => $cursor, 'done' => count($ids) < $limit));
}
