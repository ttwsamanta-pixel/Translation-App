<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

function ttw_category_hub_menu_items( $current_page_id ) {
    $locations = get_nav_menu_locations();
    $menu = ! empty( $locations['category_hub_menu'] )
        ? wp_get_nav_menu_object( $locations['category_hub_menu'] )
        : wp_get_nav_menu_object( 'Category Hub menu' );
    $items = $menu ? wp_get_nav_menu_items( $menu->term_id ) : array();
    $result = array();
    foreach ( (array) $items as $item ) {
        if ( ! empty( $item->_invalid ) ) { continue; }
        $term_id = 0;
        $active = false;
        if ( 'post_type' === $item->type && 'page' === $item->object ) {
            $page_id = absint( $item->object_id );
            if ( 'publish' !== get_post_status( $page_id ) ) { continue; }
            // Page links reuse the icon of their selected news category.
            $term_id = absint( get_post_meta( $page_id, '_ttw_hub_category', true ) );
            $active = $page_id === (int) $current_page_id;
        } elseif ( 'taxonomy' === $item->type && 'category' === $item->object ) {
            $term_id = absint( $item->object_id );
        }
        $result[] = array(
            'name' => $item->title,
            'url' => $item->url,
            'term_id' => $term_id,
            'active' => $active,
        );
    }
    return $result;
}

function ttw_category_hub_register_meta() {
    register_post_meta( 'page', '_ttw_hub_category', array(
        'type' => 'integer',
        'single' => true,
        'default' => 0,
        'show_in_rest' => true,
        'sanitize_callback' => 'absint',
        'auth_callback' => function ( $allowed, $key, $post_id ) {
            return current_user_can( 'edit_post', $post_id );
        },
    ) );
}
add_action( 'init', 'ttw_category_hub_register_meta' );

function ttw_category_hub_validate_rest( $prepared, $request ) {
    $meta = $request->get_param( 'meta' );
    if ( is_array( $meta ) && isset( $meta['_ttw_hub_category'] ) ) {
        $id = absint( $meta['_ttw_hub_category'] );
        if ( $id && ! ( get_term( $id, 'category' ) instanceof WP_Term ) ) {
            return new WP_Error( 'ttw_invalid_hub_category', __( 'Select an existing news category.', 'ttw' ), array( 'status' => 400 ) );
        }
    }
    return $prepared;
}
add_filter( 'rest_pre_insert_page', 'ttw_category_hub_validate_rest', 10, 2 );

function ttw_category_hub_meta_box() {
    add_meta_box( 'ttw-category-hub', __( 'Category Hub Page', 'ttw' ), 'ttw_category_hub_field', 'page', 'side' );
}
add_action( 'add_meta_boxes_page', 'ttw_category_hub_meta_box' );

function ttw_category_hub_field( $post ) {
    wp_nonce_field( 'ttw_category_hub_save', 'ttw_category_hub_nonce' );
    $term = get_term( absint( get_post_meta( $post->ID, '_ttw_hub_category', true ) ), 'category' );
    $selected = $term instanceof WP_Term;
    ?>
    <div class="ttw-hub-picker">
        <label for="ttw-hub-search"><?php esc_html_e( 'Find a news category', 'ttw' ); ?></label>
        <input type="search" id="ttw-hub-search" class="widefat" autocomplete="off" placeholder="<?php esc_attr_e( 'Search categories...', 'ttw' ); ?>">
        <div class="ttw-hub-results" aria-label="<?php esc_attr_e( 'Matching categories', 'ttw' ); ?>" hidden></div>
        <input type="hidden" id="ttw-hub-category" name="ttw_hub_category" value="<?php echo $selected ? (int) $term->term_id : 0; ?>">
        <div class="ttw-hub-selection">
            <span id="ttw-hub-selected"><?php echo $selected ? esc_html( $term->name . ' (#' . $term->term_id . ')' ) : esc_html__( 'No category selected', 'ttw' ); ?></span>
            <button type="button" id="ttw-hub-clear" class="button-link-delete" aria-label="<?php esc_attr_e( 'Remove category', 'ttw' ); ?>" title="<?php esc_attr_e( 'Remove category', 'ttw' ); ?>" <?php echo $selected ? '' : 'hidden'; ?>><span class="dashicons dashicons-no-alt" aria-hidden="true"></span></button>
        </div>
        <p id="ttw-hub-status" role="status" aria-live="polite"></p>
    </div>
    <?php
}

function ttw_category_hub_admin_assets( $hook ) {
    $screen = get_current_screen();
    if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) || ! $screen || 'page' !== $screen->post_type ) { return; }
    wp_enqueue_style( 'ttw-category-hub-admin', TTW_URI . '/assets/css/category-hub-admin.css', array(), ttw_asset_version( '/assets/css/category-hub-admin.css' ) );
    $dependencies = array();
    if ( $screen->is_block_editor() ) {
        $dependencies[] = 'wp-data';
        $dependencies[] = 'wp-editor';
    }
    wp_enqueue_script( 'ttw-category-hub-admin', TTW_URI . '/assets/js/category-hub-admin.js', $dependencies, ttw_asset_version( '/assets/js/category-hub-admin.js' ), true );
    wp_localize_script( 'ttw-category-hub-admin', 'ttwHubPicker', array(
        'url' => admin_url( 'admin-ajax.php' ),
        'nonce' => wp_create_nonce( 'ttw_hub_category_search' ),
        'empty' => __( 'No category selected', 'ttw' ),
        'noResults' => __( 'No matching categories.', 'ttw' ),
        'error' => __( 'Unable to search. Please try again.', 'ttw' ),
    ) );
}
add_action( 'admin_enqueue_scripts', 'ttw_category_hub_admin_assets' );

function ttw_category_hub_search() {
    check_ajax_referer( 'ttw_hub_category_search', 'nonce' );
    if ( ! current_user_can( 'edit_pages' ) ) { wp_send_json_error( null, 403 ); }
    $search = isset( $_GET['q'] ) && is_string( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
    if ( '' === $search ) { wp_send_json_success( array() ); }
    $terms = get_terms( array( 'taxonomy' => 'category', 'hide_empty' => false, 'search' => $search, 'number' => 30, 'orderby' => 'name' ) );
    if ( is_wp_error( $terms ) ) { wp_send_json_error( null, 500 ); }
    $results = array();
    foreach ( $terms as $term ) {
        $results[] = array( 'id' => $term->term_id, 'label' => html_entity_decode( $term->name, ENT_QUOTES, get_bloginfo( 'charset' ) ) . ' (#' . $term->term_id . ')', 'value' => $term->name );
    }
    wp_send_json_success( $results );
}
add_action( 'wp_ajax_ttw_hub_category_search', 'ttw_category_hub_search' );

function ttw_category_hub_save( $post_id ) {
    if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) { return; }
    if ( ! current_user_can( 'edit_post', $post_id ) || ! isset( $_POST['ttw_category_hub_nonce'], $_POST['ttw_hub_category'] )
        || ! is_string( $_POST['ttw_category_hub_nonce'] )
        || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ttw_category_hub_nonce'] ) ), 'ttw_category_hub_save' )
        || ! is_scalar( $_POST['ttw_hub_category'] ) ) { return; }
    $category_id = absint( wp_unslash( $_POST['ttw_hub_category'] ) );
    if ( ! $category_id ) {
        delete_post_meta( $post_id, '_ttw_hub_category' );
    } elseif ( get_term( $category_id, 'category' ) instanceof WP_Term ) {
        update_post_meta( $post_id, '_ttw_hub_category', $category_id );
    }
}
add_action( 'save_post_page', 'ttw_category_hub_save' );
