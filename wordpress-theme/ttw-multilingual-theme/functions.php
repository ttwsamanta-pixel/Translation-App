<?php
/* START: File: Functions */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TTW_VERSION', '4.0.0' );
define( 'TTW_DIR', get_template_directory() );
define( 'TTW_URI', get_template_directory_uri() );
require_once TTW_DIR . '/inc/homepage-assets.php';
require_once TTW_DIR . '/inc/single-performance.php';
require_once TTW_DIR . '/inc/correspondent-profiles.php';
require_once TTW_DIR . '/inc/category-hub.php';
require_once TTW_DIR . '/inc/title-search.php';
require_once TTW_DIR . '/inc/multisite-settings.php';
require_once TTW_DIR . '/inc/header-languages.php';

/** Stop GTranslate from advertising language domains in the page source. */
function ttw_remove_gtranslate_language_alternates() {
	remove_action( 'wp_head', 'gtranslate_add_hreflang_tags', 1 );
}
add_action( 'wp_head', 'ttw_remove_gtranslate_language_alternates', 0 );

/* START: Section: Sponsored Article Routing */
require_once TTW_DIR . '/inc/sponsored-articles.php';
require_once TTW_DIR . '/inc/article-injection-boundaries.php';
/* END: Section: Sponsored Article Routing */

/* START: Function: Setup (ttw_setup) */
/**
 * Theme setup.
 */
function ttw_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 200,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary'       => __( 'Primary Menu', 'ttw' ),
			'network_sites' => __( 'Header — Our Websites Dropdown', 'ttw' ),
			'footer'        => __( 'Useful Links Menu', 'ttw' ),
			'continents_news' => __( 'Continents News Menu', 'ttw' ),
			'category_menu' => __( 'Category Menu', 'ttw' ),
			'category_hub_menu' => __( 'Category Hub Menu', 'ttw' ),
		)
	);
}
/* END: Function: Setup (ttw_setup) */
add_action( 'after_setup_theme', 'ttw_setup' );

/* START: Function: Asset Version (ttw_asset_version) */
/**
 * Version a local theme asset by its file's last-modified time, so the
 * browser is forced to fetch the new copy the moment a file changes
 * instead of serving a stale cached one under an unchanged ?ver=.
 */
function ttw_asset_version( $relative_path ) {
	$file = TTW_DIR . $relative_path;
	return file_exists( $file ) ? (string) filemtime( $file ) : TTW_VERSION;
}
/* END: Function: Asset Version (ttw_asset_version) */

/* START: Function: Enqueue Assets (ttw_enqueue_assets) */
/**
 * Enqueue styles and scripts.
 */
function ttw_enqueue_assets() {
	wp_enqueue_style( 'ttw-google-fonts', TTW_URI . '/assets/css/fonts.css', array(), ttw_asset_version( '/assets/css/fonts.css' ) );
	wp_enqueue_style( 'ttw-style', get_stylesheet_uri(), array(), ttw_asset_version( '/style.css' ) );
	wp_enqueue_style( 'ttw-header', TTW_URI . '/assets/css/header.css', array( 'ttw-style', 'ttw-google-fonts' ), ttw_asset_version( '/assets/css/header.css' ) );
	wp_enqueue_style( 'ttw-footer', TTW_URI . '/assets/css/footer.css', array( 'ttw-header' ), ttw_asset_version( '/assets/css/footer.css' ) );
	wp_enqueue_style( 'ttw-sidebar', TTW_URI . '/assets/css/sidebar.css', array( 'ttw-header' ), ttw_asset_version( '/assets/css/sidebar.css' ) );
	wp_enqueue_script( 'ttw-header', TTW_URI . '/assets/js/header.js', array(), ttw_asset_version( '/assets/js/header.js' ), true );
	wp_enqueue_script( 'ttw-footer', TTW_URI . '/assets/js/footer.js', array(), ttw_asset_version( '/assets/js/footer.js' ), true );

	// Homepage-only assets — kept off every other page for performance.
	if ( is_front_page() || is_page_template( array( 'page-continent.php', 'page-country.php' ) ) ) {
		wp_enqueue_style( 'ttw-home', TTW_URI . '/assets/css/home.css', array( 'ttw-header' ), ttw_asset_version( '/assets/css/home.css' ) );
		wp_enqueue_script( 'ttw-home', TTW_URI . '/assets/js/home.js', array(), ttw_asset_version( '/assets/js/home.js' ), true );
	}

	if ( is_category() || is_tag() || is_search() || is_author() || is_page_template( 'page-category-news.php' ) || is_page_template( 'page-category-hub.php' ) ) {
		wp_enqueue_style( 'ttw-category', TTW_URI . '/assets/css/category.css', array( 'ttw-header', 'ttw-sidebar' ), ttw_asset_version( '/assets/css/category.css' ) );
	}

	if ( is_single() ) {
		wp_enqueue_style( 'ttw-single', TTW_URI . '/assets/css/single.css', array( 'ttw-header', 'ttw-sidebar' ), ttw_asset_version( '/assets/css/single.css' ) );
		wp_enqueue_script( 'ttw-single', TTW_URI . '/assets/js/single.js', array(), ttw_asset_version( '/assets/js/single.js' ), true );
	}

	if ( is_page() && ! is_front_page() ) {
		wp_enqueue_style( 'ttw-page', TTW_URI . '/assets/css/page.css', array( 'ttw-header', 'ttw-sidebar' ), ttw_asset_version( '/assets/css/page.css' ) );
	}
	if ( is_page_template( 'page-magazine-archive.php' ) ) {
		wp_enqueue_style( 'ttw-magazine-archive', TTW_URI . '/assets/css/magazine-archive.css', array( 'ttw-header', 'ttw-sidebar', 'ttw-typography' ), ttw_asset_version( '/assets/css/magazine-archive.css' ) );
		wp_enqueue_script( 'ttw-magazine-archive', TTW_URI . '/assets/js/magazine-archive.js', array(), ttw_asset_version( '/assets/js/magazine-archive.js' ), true );
	}

	if ( is_page( 'contact-us' ) || is_page_template( 'page-contact-us.php' ) ) {
		wp_enqueue_style( 'ttw-contact', TTW_URI . '/assets/css/contact.css', array( 'ttw-page' ), ttw_asset_version( '/assets/css/contact.css' ) );
	}

	if ( is_page( 'clients' ) || is_page_template( 'page-clients.php' ) ) {
		wp_enqueue_style( 'ttw-clients', TTW_URI . '/assets/css/clients.css', array( 'ttw-page', 'ttw-sidebar' ), ttw_asset_version( '/assets/css/clients.css' ) );
	}

	if ( is_page( 'language' ) || is_page_template( 'page-language.php' ) ) {
		wp_enqueue_style( 'ttw-language', TTW_URI . '/assets/css/language.css', array( 'ttw-page', 'ttw-sidebar' ), ttw_asset_version( '/assets/css/language.css' ) );
	}

	if ( is_page( 'article-marketing' ) || is_page( 'artical-marketing' ) || is_page_template( 'article-marketing.php' ) ) {
		wp_enqueue_style( 'ttw-article-marketing', TTW_URI . '/assets/css/article-marketing.css', array( 'ttw-header' ), ttw_asset_version( '/assets/css/article-marketing.css' ) );
		wp_enqueue_script( 'ttw-article-marketing', TTW_URI . '/assets/js/article-marketing.js', array(), ttw_asset_version( '/assets/js/article-marketing.js' ), true );
	}

	if ( is_page( 'advertise' ) || is_page_template( 'advertise.php' ) ) {
		wp_enqueue_style( 'ttw-advertise', TTW_URI . '/assets/css/advertise.css', array( 'ttw-header' ), ttw_asset_version( '/assets/css/advertise.css' ) );
		wp_enqueue_script( 'ttw-advertise', TTW_URI . '/assets/js/advertise.js', array(), ttw_asset_version( '/assets/js/advertise.js' ), true );
	}

	if ( is_page( 'download-free' ) || is_page_template( 'template-magazine.php' ) ) {
		wp_enqueue_style( 'ttw-download-magazine', TTW_URI . '/assets/css/download-magazine.css', array( 'ttw-page', 'ttw-sidebar' ), ttw_asset_version( '/assets/css/download-magazine.css' ) );
		wp_enqueue_script( 'ttw-download-magazine', TTW_URI . '/assets/js/download-magazine.js', array(), ttw_asset_version( '/assets/js/download-magazine.js' ), true );
	}

	if ( is_page_template( 'template-shows.php' ) ) {
		wp_enqueue_style( 'ttw-shows', TTW_URI . '/assets/css/shows.css', array( 'ttw-page', 'ttw-sidebar' ), ttw_asset_version( '/assets/css/shows.css' ) );
	}

	if ( is_page_template( 'template-team.php' ) || is_page_template( 'template-our-team.php' ) || is_page_template( 'template-contributor-writer.php' ) || is_author() || is_singular( 'ttw_intl_corr' ) ) {
		wp_enqueue_style( 'ttw-team', TTW_URI . '/assets/css/team.css', array( 'ttw-header' ), ttw_asset_version( '/assets/css/team.css' ) );
	}

	if ( is_page( 'videos' ) || is_page_template( 'page-videos.php' ) ) {
		wp_enqueue_style( 'ttw-videos', TTW_URI . '/assets/css/videos.css', array( 'ttw-page', 'ttw-sidebar' ), ttw_asset_version( '/assets/css/videos.css' ) );
	}

	if ( ttw_is_category_directory() ) {
		wp_enqueue_style( 'ttw-category-directory', TTW_URI . '/assets/css/category-directory.css', array( 'ttw-header' ), ttw_asset_version( '/assets/css/category-directory.css' ) );
	}

}
/* END: Function: Enqueue Assets (ttw_enqueue_assets) */
add_action( 'wp_enqueue_scripts', 'ttw_enqueue_assets' );

/* START: Function: Register Category Directory Route (ttw_register_category_directory_route) */
/**
 * Provide a category directory without requiring an editor-created page.
 */
function ttw_register_category_directory_route() {
	add_rewrite_rule( '^categories/?$', 'index.php?ttw_category_directory=1', 'top' );
}
/* END: Function: Register Category Directory Route (ttw_register_category_directory_route) */
add_action( 'init', 'ttw_register_category_directory_route' );

/* START: Function: Category Directory Query Vars (ttw_category_directory_query_vars) */
function ttw_category_directory_query_vars( $vars ) {
	$vars[] = 'ttw_category_directory';
	return $vars;
}
/* END: Function: Category Directory Query Vars (ttw_category_directory_query_vars) */
add_filter( 'query_vars', 'ttw_category_directory_query_vars' );

/* START: Function: Is Category Directory (ttw_is_category_directory) */
function ttw_is_category_directory() {
	return (bool) get_query_var( 'ttw_category_directory' );
}
/* END: Function: Is Category Directory (ttw_is_category_directory) */

/* START: Function: Category Directory Url (ttw_category_directory_url) */
function ttw_category_directory_url() {
	return home_url( '/categories/' );
}
/* END: Function: Category Directory Url (ttw_category_directory_url) */

/* START: Function: Category Directory Template (ttw_category_directory_template) */
function ttw_category_directory_template( $template ) {
	if ( ! ttw_is_category_directory() ) {
		return $template;
	}

	$directory_template = locate_template( 'page-categories.php' );
	return $directory_template ? $directory_template : $template;
}
/* END: Function: Category Directory Template (ttw_category_directory_template) */
add_filter( 'template_include', 'ttw_category_directory_template' );

/* START: Function: Category Directory Request State (ttw_category_directory_request_state) */
function ttw_category_directory_request_state() {
	if ( ! ttw_is_category_directory() ) {
		return;
	}

	global $wp_query;
	$wp_query->is_404  = false;
	$wp_query->is_home = false;
	status_header( 200 );
}
/* END: Function: Category Directory Request State (ttw_category_directory_request_state) */
add_action( 'template_redirect', 'ttw_category_directory_request_state', 0 );

/* START: Function: Category Directory Title (ttw_category_directory_title) */
function ttw_category_directory_title( $parts ) {
	if ( ttw_is_category_directory() ) {
		$parts['title'] = __( 'Categories', 'ttw' );
	}

	return $parts;
}
/* END: Function: Category Directory Title (ttw_category_directory_title) */
add_filter( 'document_title_parts', 'ttw_category_directory_title' );

/* START: Function: Category Directory Body Class (ttw_category_directory_body_class) */
function ttw_category_directory_body_class( $classes ) {
	if ( ttw_is_category_directory() ) {
		$classes[] = 'category-directory-view';
	}

	return $classes;
}
/* END: Function: Category Directory Body Class (ttw_category_directory_body_class) */
add_filter( 'body_class', 'ttw_category_directory_body_class' );

/* START: Function: Maybe Flush Category Directory Rewrite (ttw_maybe_flush_category_directory_rewrite) */
function ttw_maybe_flush_category_directory_rewrite() {
	$rewrite_version = '1';

	if ( get_option( 'ttw_category_directory_rewrite_version' ) !== $rewrite_version ) {
		flush_rewrite_rules( false );
		update_option( 'ttw_category_directory_rewrite_version', $rewrite_version );
	}
}
/* END: Function: Maybe Flush Category Directory Rewrite (ttw_maybe_flush_category_directory_rewrite) */
add_action( 'init', 'ttw_maybe_flush_category_directory_rewrite', 20 );

/* START: Function: Enqueue Dark Mode Styles (ttw_enqueue_dark_mode_styles) */
/**
 * Load shared dark-mode corrections after template and plugin styles.
 */
function ttw_enqueue_dark_mode_styles() {
	wp_enqueue_style( 'ttw-dark-mode', TTW_URI . '/assets/css/dark-mode.css', array( 'ttw-header' ), ttw_asset_version( '/assets/css/dark-mode.css' ) );
	wp_enqueue_style( 'ttw-typography', TTW_URI . '/assets/css/typography.css', array( 'ttw-dark-mode' ), ttw_asset_version( '/assets/css/typography.css' ) );
}
/* END: Function: Enqueue Dark Mode Styles (ttw_enqueue_dark_mode_styles) */
add_action( 'wp_enqueue_scripts', 'ttw_enqueue_dark_mode_styles', 100 );

/* START: Function: Disable Eventon Comments (ttw_disable_eventon_comments) */
function ttw_disable_eventon_comments( $open, $post_id ) {
	if ( 'ajde_events' === get_post_type( $post_id ) ) {
		return false;
	}

	return $open;
}
/* END: Function: Disable Eventon Comments (ttw_disable_eventon_comments) */
add_filter( 'comments_open', 'ttw_disable_eventon_comments', 10, 2 );
add_filter( 'pings_open', 'ttw_disable_eventon_comments', 10, 2 );

/* START: Function: Ic Force Enable Publish (ttw_ic_force_enable_publish) */
/**
 * Team profile fields, ordering, and International Correspondents.
 */
function ttw_ic_force_enable_publish() {
	$screen = get_current_screen();
	if ( ! $screen || 'ttw_intl_corr' !== $screen->post_type ) {
		return;
	}
	?>
	<script>
	(function(){
		function ttwEnablePublish(){
			['publish', 'save-post'].forEach(function(id){
				var btn = document.getElementById(id);
				if ( btn ) {
					btn.disabled = false;
					btn.classList.remove('disabled');
				}
			});
		}
		document.addEventListener('DOMContentLoaded', ttwEnablePublish);
		window.addEventListener('pageshow', function(e){
			if ( e.persisted ) {
				ttwEnablePublish();
			}
		});
		setTimeout(ttwEnablePublish, 500);
		setTimeout(ttwEnablePublish, 1500);
		setTimeout(ttwEnablePublish, 3000);
	})();
	</script>
	<?php
}
/* END: Function: Ic Force Enable Publish (ttw_ic_force_enable_publish) */
add_action( 'admin_footer-post.php', 'ttw_ic_force_enable_publish' );
add_action( 'admin_footer-post-new.php', 'ttw_ic_force_enable_publish' );

/* START: Function: Team Sections (ttw_team_sections) */
function ttw_team_sections() {
	return array(
		'ceo'                => __( 'CEO, Founder & Editor-in-Chief', 'ttw' ),
		'vp'                 => __( 'Vice President & Senior Editor', 'ttw' ),
		'editor'             => __( 'Executive Editor', 'ttw' ),
		'video_journalist'   => __( 'Video Journalist & Associate Editor', 'ttw' ),
		'associate_editor'   => __( 'Associate Editor', 'ttw' ),
		'senior_writer'      => __( 'Senior Writer & Content Editor', 'ttw' ),
		'contributor_writer' => __( 'Contributor Writer', 'ttw' ),
	);
}
/* END: Function: Team Sections (ttw_team_sections) */

/* START: Function: Team Default Avatar Svg (ttw_team_default_avatar_svg) */
function ttw_team_default_avatar_svg() {
	return '<svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:100%;display:block;" aria-hidden="true">'
		. '<circle cx="100" cy="100" r="100" fill="#dcdfe4"/>'
		. '<circle cx="100" cy="82" r="38" fill="#aeb4bd"/>'
		. '<path d="M30 190c0-42 31-70 70-70s70 28 70 70" fill="#aeb4bd"/>'
		. '</svg>';
}
/* END: Function: Team Default Avatar Svg (ttw_team_default_avatar_svg) */

/* START: Function: Team Avatar Html (ttw_team_avatar_html) */
function ttw_team_avatar_html( $user_id, $size = 300 ) {
	$custom_image = get_user_meta( $user_id, 'sabox-profile-image', true );
	if ( $custom_image ) {
		return '<img src="' . esc_url( $custom_image ) . '" width="' . (int) $size . '" height="' . (int) $size . '" alt="">';
	}

	$avatar = get_avatar( $user_id, $size );
	return $avatar ? $avatar : ttw_team_default_avatar_svg();
}
/* END: Function: Team Avatar Html (ttw_team_avatar_html) */

/* START: Function: Team Sort By Order (ttw_team_sort_by_order) */
function ttw_team_sort_by_order( $members ) {
	usort(
		$members,
		function ( $a, $b ) {
			$order_a = get_user_meta( $a->ID, 'ttw_team_order', true );
			$order_b = get_user_meta( $b->ID, 'ttw_team_order', true );
			$order_a = ( '' === $order_a ) ? PHP_INT_MAX : (int) $order_a;
			$order_b = ( '' === $order_b ) ? PHP_INT_MAX : (int) $order_b;

			if ( $order_a === $order_b ) {
				return strcasecmp( $a->display_name, $b->display_name );
			}

			return $order_a <=> $order_b;
		}
	);

	return $members;
}
/* END: Function: Team Sort By Order (ttw_team_sort_by_order) */

/* START: Function: Team Users By Meta (ttw_team_users_by_meta) */
function ttw_team_users_by_meta( $meta_key, $meta_value ) {
	return ttw_team_sort_by_order(
		get_users(
			array(
				'meta_key'   => $meta_key,
				'meta_value' => $meta_value,
			)
		)
	);
}
/* END: Function: Team Users By Meta (ttw_team_users_by_meta) */

/* START: Function: Get Team Page Url (ttw_get_team_page_url) */
function ttw_get_team_page_url() {
	static $url = null;
	if ( null === $url ) {
		$pages = get_posts(
			array(
				'post_type'      => 'page',
				'posts_per_page' => 1,
				'meta_key'       => '_wp_page_template',
				'meta_value'     => 'template-team.php',
				'fields'         => 'ids',
			)
		);
		$url   = $pages ? get_permalink( $pages[0] ) : home_url( '/' );
	}
	return $url;
}
/* END: Function: Get Team Page Url (ttw_get_team_page_url) */

/* START: Function: Get Our Team Page Url (ttw_get_our_team_page_url) */
function ttw_get_our_team_page_url() {
	static $url = null;
	if ( null === $url ) {
		$pages = get_posts(
			array(
				'post_type'      => 'page',
				'posts_per_page' => 1,
				'meta_key'       => '_wp_page_template',
				'meta_value'     => 'template-our-team.php',
				'fields'         => 'ids',
			)
		);
		$url   = $pages ? get_permalink( $pages[0] ) : home_url( '/' );
	}
	return $url;
}
/* END: Function: Get Our Team Page Url (ttw_get_our_team_page_url) */

/* START: Function: Get Back To Team Url (ttw_get_back_to_team_url) */
function ttw_get_back_to_team_url() {
	$referer      = wp_get_referer();
	$our_team_url = untrailingslashit( ttw_get_our_team_page_url() );
	$editor_url   = untrailingslashit( ttw_get_team_page_url() );

	if ( $referer && 0 === strpos( untrailingslashit( $referer ), $our_team_url ) ) {
		return $our_team_url;
	}

	if ( $referer && 0 === strpos( untrailingslashit( $referer ), $editor_url ) ) {
		return $editor_url;
	}

	return $editor_url;
}
/* END: Function: Get Back To Team Url (ttw_get_back_to_team_url) */

/* START: Function: Team Profile Fields (ttw_team_profile_fields) */
function ttw_team_profile_fields( $user ) {
	$designation = get_user_meta( $user->ID, 'ttw_team_designation', true );
	$section     = get_user_meta( $user->ID, 'ttw_team_section', true );
	$order       = get_user_meta( $user->ID, 'ttw_team_order', true );
	$our_team_vj = get_user_meta( $user->ID, 'ttw_our_team_video_journalist', true );
	?>
	<h2><?php esc_html_e( 'Team Page', 'ttw' ); ?></h2>
	<table class="form-table">
		<tr>
			<th><label for="ttw_team_designation"><?php esc_html_e( 'Designation', 'ttw' ); ?></label></th>
			<td>
				<input type="text" name="ttw_team_designation" id="ttw_team_designation" value="<?php echo esc_attr( $designation ); ?>" class="regular-text">
				<p class="description"><?php esc_html_e( 'Example: CEO, Founder & Editor-in-Chief', 'ttw' ); ?></p>
			</td>
		</tr>
		<?php if ( current_user_can( 'edit_users' ) ) : ?>
			<tr>
				<th><label for="ttw_team_section"><?php esc_html_e( 'Show on Team page', 'ttw' ); ?></label></th>
				<td>
					<select name="ttw_team_section" id="ttw_team_section">
						<option value="" <?php selected( $section, '' ); ?>><?php esc_html_e( '- Select (not shown) -', 'ttw' ); ?></option>
						<?php foreach ( ttw_team_sections() as $key => $label ) : ?>
							<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $section, $key ); ?>><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</td>
			</tr>
			<tr>
				<th><label for="ttw_team_order"><?php esc_html_e( 'Display Order', 'ttw' ); ?></label></th>
				<td>
					<input type="number" name="ttw_team_order" id="ttw_team_order" value="<?php echo esc_attr( $order ); ?>" class="small-text" min="1" step="1">
					<p class="description"><?php esc_html_e( 'Position within their section. Leave blank to sort alphabetically after numbered people.', 'ttw' ); ?></p>
				</td>
			</tr>
			<tr>
				<th><label for="ttw_our_team_video_journalist"><?php esc_html_e( 'Our Team page - Video Journalist & Associate Editor', 'ttw' ); ?></label></th>
				<td>
					<label>
						<input type="checkbox" name="ttw_our_team_video_journalist" id="ttw_our_team_video_journalist" value="1" <?php checked( $our_team_vj, '1' ); ?>>
						<?php esc_html_e( 'Show this person under Video Journalist & Associate Editor on the Our Team page', 'ttw' ); ?>
					</label>
				</td>
			</tr>
		<?php endif; ?>
	</table>
	<?php
}
/* END: Function: Team Profile Fields (ttw_team_profile_fields) */
add_action( 'show_user_profile', 'ttw_team_profile_fields' );
add_action( 'edit_user_profile', 'ttw_team_profile_fields' );

/* START: Function: Save Team Profile Fields (ttw_save_team_profile_fields) */
function ttw_save_team_profile_fields( $user_id ) {
	if ( ! current_user_can( 'edit_user', $user_id ) ) {
		return;
	}

	if ( isset( $_POST['ttw_team_designation'] ) ) {
		update_user_meta( $user_id, 'ttw_team_designation', sanitize_text_field( wp_unslash( $_POST['ttw_team_designation'] ) ) );
	}

	if ( current_user_can( 'edit_users' ) ) {
		$valid   = array_keys( ttw_team_sections() );
		$section = isset( $_POST['ttw_team_section'] ) ? sanitize_text_field( wp_unslash( $_POST['ttw_team_section'] ) ) : '';
		update_user_meta( $user_id, 'ttw_team_section', in_array( $section, $valid, true ) ? $section : '' );

		if ( isset( $_POST['ttw_team_order'] ) && '' !== $_POST['ttw_team_order'] ) {
			update_user_meta( $user_id, 'ttw_team_order', absint( $_POST['ttw_team_order'] ) );
		} else {
			delete_user_meta( $user_id, 'ttw_team_order' );
		}

		update_user_meta( $user_id, 'ttw_our_team_video_journalist', isset( $_POST['ttw_our_team_video_journalist'] ) ? '1' : '' );
	}
}
/* END: Function: Save Team Profile Fields (ttw_save_team_profile_fields) */
add_action( 'personal_options_update', 'ttw_save_team_profile_fields' );
add_action( 'edit_user_profile_update', 'ttw_save_team_profile_fields' );

/* START: Function: Team Profile Template (ttw_team_profile_template) */
function ttw_team_profile_template( $template ) {
	if ( ! is_author() ) {
		return $template;
	}

	$author = get_queried_object();
	if ( ! ( $author instanceof WP_User ) ) {
		return $template;
	}

	$section          = get_user_meta( $author->ID, 'ttw_team_section', true );
	$our_team_vj      = get_user_meta( $author->ID, 'ttw_our_team_video_journalist', true );
	$profile_sections = array( 'ceo', 'vp', 'editor', 'video_journalist', 'associate_editor' );

	if ( in_array( $section, $profile_sections, true ) || '1' === $our_team_vj ) {
		$custom = locate_template( 'team-profile.php' );
		if ( $custom ) {
			return $custom;
		}
	}

	return $template;
}
/* END: Function: Team Profile Template (ttw_team_profile_template) */
add_filter( 'template_include', 'ttw_team_profile_template' );

/* START: Function: Register International Correspondent Cpt (ttw_register_international_correspondent_cpt) */
function ttw_register_international_correspondent_cpt() {
	register_post_type(
		'ttw_intl_corr',
		array(
			'labels'              => array(
				'name'          => __( 'International Correspondents', 'ttw' ),
				'singular_name' => __( 'International Correspondent', 'ttw' ),
				'add_new'       => __( 'Add New', 'ttw' ),
				'add_new_item'  => __( 'Add New Correspondent', 'ttw' ),
				'edit_item'     => __( 'Edit Correspondent', 'ttw' ),
				'all_items'     => __( 'All Correspondents', 'ttw' ),
				'menu_name'     => __( 'Int. Correspondents', 'ttw' ),
			),
			'public'              => true,
			'publicly_queryable'  => true,
			'exclude_from_search' => true,
			'show_in_nav_menus'   => false,
			'has_archive'         => false,
			'rewrite'             => array( 'slug' => 'international-correspondent' ),
			'show_ui'             => true,
			'show_in_menu'        => true,
			'menu_icon'           => 'dashicons-admin-site-alt3',
			'menu_position'       => 26,
			'supports'            => array( 'title', 'editor', 'thumbnail' ),
		)
	);
}
/* END: Function: Register International Correspondent Cpt (ttw_register_international_correspondent_cpt) */
add_action( 'init', 'ttw_register_international_correspondent_cpt' );

/* START: Function: Maybe Flush Rewrite Rules (ttw_maybe_flush_rewrite_rules) */
function ttw_maybe_flush_rewrite_rules() {
	if ( ! get_option( 'ttw_intl_corr_rewrite_v2' ) ) {
		flush_rewrite_rules();
		update_option( 'ttw_intl_corr_rewrite_v2', 1 );
	}
}
/* END: Function: Maybe Flush Rewrite Rules (ttw_maybe_flush_rewrite_rules) */
add_action( 'init', 'ttw_maybe_flush_rewrite_rules', 20 );

/* START: Function: Ic Add Meta Box (ttw_ic_add_meta_box) */
function ttw_ic_add_meta_box() {
	add_meta_box( 'ttw_ic_details', __( 'Correspondent Details', 'ttw' ), 'ttw_ic_meta_box_html', 'ttw_intl_corr', 'normal', 'high' );
}
/* END: Function: Ic Add Meta Box (ttw_ic_add_meta_box) */
add_action( 'add_meta_boxes', 'ttw_ic_add_meta_box' );

/* START: Function: Ic Social Platforms (ttw_ic_social_platforms) */
function ttw_ic_social_platforms() {
	return array(
		'linkedin'  => __( 'LinkedIn', 'ttw' ),
		'twitter'   => __( 'X / Twitter', 'ttw' ),
		'facebook'  => __( 'Facebook', 'ttw' ),
		'instagram' => __( 'Instagram', 'ttw' ),
		'youtube'   => __( 'YouTube', 'ttw' ),
		'website'   => __( 'Website', 'ttw' ),
		'email'     => __( 'Email', 'ttw' ),
	);
}
/* END: Function: Ic Social Platforms (ttw_ic_social_platforms) */

/* START: Function: Ic Social Row Html (ttw_ic_social_row_html) */
function ttw_ic_social_row_html( $platform = '', $url = '' ) {
	$platforms = ttw_ic_social_platforms();
	?>
	<div class="ttw-ic-social-row" style="margin-bottom:6px;">
		<select name="ttw_ic_social_platform[]">
			<?php foreach ( $platforms as $key => $label ) : ?>
				<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $platform, $key ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
		<input type="url" name="ttw_ic_social_url[]" value="<?php echo esc_attr( $url ); ?>" placeholder="https://..." style="width:50%;">
		<button type="button" class="button ttw-ic-remove-social"><?php esc_html_e( 'Remove', 'ttw' ); ?></button>
	</div>
	<?php
}
/* END: Function: Ic Social Row Html (ttw_ic_social_row_html) */

/* START: Function: Ic Meta Box Html (ttw_ic_meta_box_html) */
function ttw_ic_meta_box_html( $post ) {
	wp_nonce_field( 'ttw_ic_save', 'ttw_ic_nonce' );
	$designation = get_post_meta( $post->ID, '_ttw_ic_designation', true );
	$location    = get_post_meta( $post->ID, '_ttw_ic_location', true );
	$order       = get_post_meta( $post->ID, '_ttw_ic_order', true );
	$status      = get_post_meta( $post->ID, '_ttw_ic_status', true );
	$socials     = get_post_meta( $post->ID, '_ttw_ic_socials', true );

	if ( '' === $status ) {
		$status = 'active';
	}

	if ( ! is_array( $socials ) || empty( $socials ) ) {
		$socials = array( array( 'platform' => '', 'url' => '' ) );
	}
	?>
	<p>
		<label for="ttw_ic_status"><strong><?php esc_html_e( 'Status', 'ttw' ); ?></strong></label><br>
		<select id="ttw_ic_status" name="ttw_ic_status">
			<option value="active" <?php selected( $status, 'active' ); ?>><?php esc_html_e( 'Active - show on Team page', 'ttw' ); ?></option>
			<option value="inactive" <?php selected( $status, 'inactive' ); ?>><?php esc_html_e( 'Inactive - hidden', 'ttw' ); ?></option>
		</select>
	</p>
	<p>
		<label for="ttw_ic_designation"><strong><?php esc_html_e( 'Designation', 'ttw' ); ?></strong></label><br>
		<input type="text" id="ttw_ic_designation" name="ttw_ic_designation" class="widefat" value="<?php echo esc_attr( $designation ); ?>" placeholder="<?php esc_attr_e( 'Example: International Correspondent, Europe', 'ttw' ); ?>">
	</p>
	<p>
		<label for="ttw_ic_location"><strong><?php esc_html_e( 'Location', 'ttw' ); ?></strong></label><br>
		<input type="text" id="ttw_ic_location" name="ttw_ic_location" class="widefat" value="<?php echo esc_attr( $location ); ?>" placeholder="<?php esc_attr_e( 'Example: Kuala Lumpur, Malaysia', 'ttw' ); ?>">
	</p>
	<p>
		<label for="ttw_ic_order"><strong><?php esc_html_e( 'Display Order', 'ttw' ); ?></strong></label><br>
		<input type="number" id="ttw_ic_order" name="ttw_ic_order" min="1" step="1" value="<?php echo esc_attr( $order ); ?>">
	</p>
	<p><strong><?php esc_html_e( 'Social Media Links', 'ttw' ); ?></strong></p>
	<div id="ttw_ic_socials_wrap">
		<?php foreach ( $socials as $row ) : ?>
			<?php ttw_ic_social_row_html( $row['platform'] ?? '', $row['url'] ?? '' ); ?>
		<?php endforeach; ?>
	</div>
	<p><button type="button" class="button button-secondary" id="ttw_ic_add_social"><?php esc_html_e( '+ Add social link', 'ttw' ); ?></button></p>
	<template id="ttw_ic_social_row_template"><?php ttw_ic_social_row_html(); ?></template>
	<script>
	document.addEventListener('DOMContentLoaded', function(){
		var addBtn = document.getElementById('ttw_ic_add_social');
		var wrap = document.getElementById('ttw_ic_socials_wrap');
		var tpl = document.getElementById('ttw_ic_social_row_template');
		if ( ! addBtn || ! wrap || ! tpl ) {
			return;
		}
		addBtn.addEventListener('click', function(){
			wrap.appendChild(tpl.content.cloneNode(true));
		});
		wrap.addEventListener('click', function(e){
			if ( e.target && e.target.classList.contains('ttw-ic-remove-social') ) {
				e.target.closest('.ttw-ic-social-row').remove();
			}
		});
	});
	</script>
	<?php
}
/* END: Function: Ic Meta Box Html (ttw_ic_meta_box_html) */

/* START: Function: Ic Save Meta Box (ttw_ic_save_meta_box) */
function ttw_ic_save_meta_box( $post_id ) {
	if ( ! isset( $_POST['ttw_ic_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ttw_ic_nonce'] ) ), 'ttw_ic_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['ttw_ic_designation'] ) ) {
		update_post_meta( $post_id, '_ttw_ic_designation', sanitize_text_field( wp_unslash( $_POST['ttw_ic_designation'] ) ) );
	}

	if ( isset( $_POST['ttw_ic_location'] ) ) {
		update_post_meta( $post_id, '_ttw_ic_location', sanitize_text_field( wp_unslash( $_POST['ttw_ic_location'] ) ) );
	}

	$status = isset( $_POST['ttw_ic_status'] ) && 'inactive' === $_POST['ttw_ic_status'] ? 'inactive' : 'active';
	update_post_meta( $post_id, '_ttw_ic_status', $status );

	if ( isset( $_POST['ttw_ic_order'] ) && '' !== $_POST['ttw_ic_order'] ) {
		update_post_meta( $post_id, '_ttw_ic_order', absint( $_POST['ttw_ic_order'] ) );
	} else {
		delete_post_meta( $post_id, '_ttw_ic_order' );
	}

	$valid_platforms = array_keys( ttw_ic_social_platforms() );
	$socials         = array();

	if ( isset( $_POST['ttw_ic_social_platform'], $_POST['ttw_ic_social_url'] ) ) {
		$platforms_in = (array) wp_unslash( $_POST['ttw_ic_social_platform'] );
		$urls_in      = (array) wp_unslash( $_POST['ttw_ic_social_url'] );

		foreach ( $platforms_in as $i => $platform ) {
			$platform = in_array( $platform, $valid_platforms, true ) ? $platform : '';
			$url      = isset( $urls_in[ $i ] ) ? esc_url_raw( trim( $urls_in[ $i ] ) ) : '';

			if ( $platform && $url ) {
				$socials[] = array( 'platform' => $platform, 'url' => $url );
			}
		}
	}

	update_post_meta( $post_id, '_ttw_ic_socials', $socials );
}
/* END: Function: Ic Save Meta Box (ttw_ic_save_meta_box) */
add_action( 'save_post_ttw_intl_corr', 'ttw_ic_save_meta_box' );

/* START: Function: Get International Correspondents (ttw_get_international_correspondents) */
function ttw_get_international_correspondents() {
	if ( ! post_type_exists( 'ttw_intl_corr' ) ) {
		return array();
	}

	$posts = get_posts(
		array(
			'post_type'      => 'ttw_intl_corr',
			'posts_per_page' => -1,
			'post_status'    => array( 'publish', 'draft', 'pending' ),
			'orderby'        => 'title',
			'order'          => 'ASC',
		)
	);

	$posts = array_filter(
		$posts,
		function ( $post ) {
			$status = get_post_meta( $post->ID, '_ttw_ic_status', true );
			return 'inactive' !== $status;
		}
	);

	usort(
		$posts,
		function ( $a, $b ) {
			$order_a = get_post_meta( $a->ID, '_ttw_ic_order', true );
			$order_b = get_post_meta( $b->ID, '_ttw_ic_order', true );
			$order_a = ( '' === $order_a ) ? PHP_INT_MAX : (int) $order_a;
			$order_b = ( '' === $order_b ) ? PHP_INT_MAX : (int) $order_b;

			if ( $order_a === $order_b ) {
				return strcasecmp( $a->post_title, $b->post_title );
			}

			return $order_a <=> $order_b;
		}
	);

	return $posts;
}
/* END: Function: Get International Correspondents (ttw_get_international_correspondents) */

/* START: Function: Archive Posts Per Page (ttw_archive_posts_per_page) */
/**
 * Category archive pages show 10 posts per page.
 */
function ttw_search_referrer() {
	$value = isset( $_GET['referrerAdCreative'] ) && is_string( $_GET['referrerAdCreative'] )
		? sanitize_text_field( wp_unslash( $_GET['referrerAdCreative'] ) ) : '';
	return '' !== trim( $value ) ? $value : 'Search News Page Ad';
}

function ttw_archive_posts_per_page( $query ) {
	if ( ! is_admin() && $query->is_main_query() && ( $query->is_category() || $query->is_tag() || $query->is_search() || $query->is_author() ) ) {
		$query->set( 'posts_per_page', 10 );

		if ( $query->is_search() ) {
			$query->set( 'post_type', 'post' );
			$query->set( 'search_columns', array( 'post_title' ) );
			// Relevance sorting scans all matches before LIMIT on large archives.
			$query->set( 'orderby', array( 'date' => 'DESC', 'ID' => 'DESC' ) );
			$query->set( 'order', 'DESC' );
			// Fetch one extra result for Next without counting the entire archive.
			$query->set( 'posts_per_page', 11 );
			$query->set( 'offset', ( max( 1, (int) $query->get( 'paged' ) ) - 1 ) * 10 );
			$query->set( 'no_found_rows', true );
		}
	}
}
/* END: Function: Archive Posts Per Page (ttw_archive_posts_per_page) */
add_action( 'pre_get_posts', 'ttw_archive_posts_per_page' );

/* START: Function: Category News Shortcode (ttw_category_news_shortcode) */
function ttw_category_news_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'id'             => 0,
			'category_id'    => 0,
			'all'            => 'false',
			'posts_per_page' => 10,
		),
		$atts,
		'ttw_category_news'
	);

	$all_categories = filter_var( $atts['all'], FILTER_VALIDATE_BOOLEAN );
	$category_id = $all_categories ? 0 : absint( $atts['category_id'] ? $atts['category_id'] : $atts['id'] );
	$category    = $category_id ? get_category( $category_id ) : null;

	if ( ! $all_categories && ( ! $category || is_wp_error( $category ) ) ) {
		return '<p class="category-content__empty">' . esc_html__( 'Please add a valid category ID in the shortcode.', 'ttw' ) . '</p>';
	}

	$page_number = 1;
	if ( get_query_var( 'paged' ) ) {
		$page_number = absint( get_query_var( 'paged' ) );
	} elseif ( get_query_var( 'page' ) ) {
		$page_number = absint( get_query_var( 'page' ) );
	} elseif ( isset( $_GET['news_page'] ) ) {
		$page_number = absint( wp_unslash( $_GET['news_page'] ) );
	}
	$page_number = max( 1, $page_number );

	$news_query = new WP_Query(
		array(
			'cat'                 => $category_id,
			'post_type'           => 'post',
			'posts_per_page'      => max( 1, absint( $atts['posts_per_page'] ) ),
			'paged'               => $page_number,
			'post_status'         => 'publish',
			'ignore_sticky_posts' => true,
		)
	);

	ob_start();

	if ( $news_query->have_posts() ) :
		?>
		<div class="category-news-list">
			<?php
			while ( $news_query->have_posts() ) :
				$news_query->the_post();
				?>
<?php /* START: Section: Article */ ?>
				<article <?php post_class( 'category-news-card' ); ?>>
					<a class="category-news-card__media" href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'medium_large', array( 'class' => 'category-news-card__image' ) ); ?>
						<?php else : ?>
							<span class="category-news-card__placeholder" aria-hidden="true">
								<svg viewBox="0 0 24 24"><path d="M4 5h16v14H4V5Zm3 10 3.5-4 2.7 3 1.7-1.9L19 16H7Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>
							</span>
						<?php endif; ?>
					</a>

					<div class="category-news-card__body">
						<div class="category-news-card__meta">
							<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></time>
							<button class="category-news-card__favorite" type="button" aria-label="<?php esc_attr_e( 'Save article', 'ttw' ); ?>">
								<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4h10v16l-5-3-5 3V4Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
							</button>
						</div>

						<h2 class="category-news-card__title">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h2>

						<p class="category-news-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></p>

						<a class="category-news-card__read-more" href="<?php the_permalink(); ?>">
							<?php esc_html_e( 'Read More', 'ttw' ); ?>
							<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h12m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</a>
					</div>
				</article>
<?php /* END: Section: Article */ ?>
			<?php endwhile; ?>
		</div>

		<?php if ( $news_query->max_num_pages > 1 ) : ?>
<?php /* START: Section: Category Pagination */ ?>
			<nav class="category-pagination" aria-label="<?php esc_attr_e( 'Category news pagination', 'ttw' ); ?>">
				<?php
				echo wp_kses_post(
					paginate_links(
						array(
							'base'      => esc_url_raw( add_query_arg( 'news_page', '%#%' ) ),
							'format'    => '',
							'current'   => $page_number,
							'total'     => $news_query->max_num_pages,
							'prev_text' => '<span aria-hidden="true">&lsaquo;</span><span class="screen-reader-text">' . esc_html__( 'Previous', 'ttw' ) . '</span>',
							'next_text' => '<span aria-hidden="true">&rsaquo;</span><span class="screen-reader-text">' . esc_html__( 'Next', 'ttw' ) . '</span>',
						)
					)
				);
				?>
			</nav>
<?php /* END: Section: Category Pagination */ ?>
		<?php endif; ?>
		<?php
	else :
		?>
		<p class="category-content__empty">
			<?php
			if ( $all_categories ) {
				esc_html_e( 'No published news found.', 'ttw' );
			} else {
				printf( esc_html__( 'No news found for %s.', 'ttw' ), esc_html( $category->name ) );
			}
			?>
		</p>
		<?php
	endif;

	wp_reset_postdata();

	return ob_get_clean();
}
/* END: Function: Category News Shortcode (ttw_category_news_shortcode) */
add_shortcode( 'ttw_category_news', 'ttw_category_news_shortcode' );

/* START: Function: Category Menu Items (ttw_category_menu_items) */
function ttw_category_menu_items() {
	$locations = get_nav_menu_locations();
	$menu_id   = isset( $locations['category_menu'] ) ? $locations['category_menu'] : 0;
	$menu      = $menu_id ? wp_get_nav_menu_object( $menu_id ) : wp_get_nav_menu_object( 'Category Menu' );
	$items     = $menu ? wp_get_nav_menu_items( $menu->term_id ) : array();

	if ( $items ) {
		return array_map(
			function ( $item ) {
				$term_id = 0;
				if ( 'taxonomy' === $item->type && 'category' === $item->object ) {
					$term_id = absint( $item->object_id );
				} elseif ( 'post_type' === $item->type && 'page' === $item->object ) {
					// A hub page uses its selected category's image, not its page ID.
					$term_id = absint( get_post_meta( $item->object_id, '_ttw_hub_category', true ) );
				}
				$term    = $term_id ? get_term( $term_id, 'category' ) : null;
				$term_id = $term instanceof WP_Term ? $term->term_id : 0;

				return array(
					'name'    => isset( $item->title ) ? $item->title : '',
					'url'     => isset( $item->url ) ? $item->url : '#',
					'term_id' => $term_id,
					'slug'    => $term instanceof WP_Term ? $term->slug : sanitize_title( isset( $item->title ) ? $item->title : '' ),
				);
			},
			$items
		);
	}

	$categories = get_categories(
		array(
			'hide_empty' => false,
			'number'     => 14,
			'orderby'    => 'name',
			'order'      => 'ASC',
		)
	);

	return array_map(
		function ( $category ) {
			return array(
				'name'    => $category->name,
				'url'     => get_category_link( $category ),
				'term_id' => $category->term_id,
				'slug'    => $category->slug,
			);
		},
		$categories
	);
}
/* END: Function: Category Menu Items (ttw_category_menu_items) */

/* START: Function: Category Icon Svg (ttw_category_icon_svg) */
function ttw_category_icon_svg( $label = '', $class = '' ) {
	$key = strtolower( sanitize_title( $label ) );

	$icons = array(
		'airline'     => '<path d="M4 13.5 20 5l-4.5 14-4-5-5.5 3 2.7-5.4L4 13.5Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>',
		'aviation'    => '<path d="M4 13.5 20 5l-4.5 14-4-5-5.5 3 2.7-5.4L4 13.5Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>',
		'cruise'      => '<path d="M5 14h14l-2 5H7l-2-5Zm2-4h10v4H7v-4Zm2-4h6v4H9V6Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>',
		'hotel'       => '<path d="M5 20V5h10a4 4 0 0 1 4 4v11M8 9h3M8 13h3M8 17h3M15 12h4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
		'tourism'     => '<path d="M12 21s7-6.2 7-12A7 7 0 0 0 5 9c0 5.8 7 12 7 12Zm0-9a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" fill="none" stroke="currentColor" stroke-width="1.8"/>',
		'destination' => '<path d="M12 21s7-6.2 7-12A7 7 0 0 0 5 9c0 5.8 7 12 7 12Zm0-9a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" fill="none" stroke="currentColor" stroke-width="1.8"/>',
		'event'       => '<path d="M7 4v3M17 4v3M5 8h14M6 6h12a1 1 0 0 1 1 1v12H5V7a1 1 0 0 1 1-1Zm3 6h3M14 14h2" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
		'railway'     => '<path d="M7 4h10a2 2 0 0 1 2 2v8a4 4 0 0 1-4 4H9a4 4 0 0 1-4-4V6a2 2 0 0 1 2-2Zm1 16 2-2m6 0 2 2M8 8h8M8 13h8" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
		'technology'  => '<path d="M5 5h14v10H5V5Zm4 14h6m-3-4v4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
	);

	$path = '<path d="M4 6h16M4 12h16M4 18h10" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>';

	foreach ( $icons as $needle => $icon ) {
		if ( false !== strpos( $key, $needle ) ) {
			$path = $icon;
			break;
		}
	}

	return sprintf( '<svg class="%s" viewBox="0 0 24 24" aria-hidden="true">%s</svg>', esc_attr( $class ), $path );
}
/* END: Function: Category Icon Svg (ttw_category_icon_svg) */

/* START: Function: Category Image Markup (ttw_category_image_markup) */
function ttw_category_image_markup( $term_id, $label, $class ) {
	$image_id = 0;
	foreach ( array( 'thumbnail_id', 'image_id', 'category_image_id', '_thumbnail_id' ) as $key ) {
		$image_id = absint( get_term_meta( $term_id, $key, true ) );
		if ( $image_id ) {
			break;
		}
	}

	if ( $image_id ) {
		return wp_get_attachment_image( $image_id, 'thumbnail', false, array( 'class' => $class, 'alt' => $label ) );
	}

	foreach ( array( 'image', 'category_image' ) as $key ) {
		$image_url = get_term_meta( $term_id, $key, true );
		if ( $image_url ) {
			return sprintf( '<img class="%s" src="%s" alt="%s" loading="lazy">', esc_attr( $class ), esc_url( $image_url ), esc_attr( $label ) );
		}
	}

	return ttw_category_icon_svg( $label, $class );
}
/* END: Function: Category Image Markup (ttw_category_image_markup) */

/* START: Function: Social Icon Svg (ttw_social_icon_svg) */
function ttw_social_icon_svg( $name ) {
	$name = strtolower( sanitize_key( $name ) );

	$icons = array(
		'linkedin'  => '<path d="M20.45 20.45h-3.55v-5.57c0-1.33-.03-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28ZM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13Zm1.78 13.02H3.56V9h3.56v11.45ZM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0Z"/>',
		'facebook'  => '<path d="M22 12.06C22 6.5 17.52 2 12 2S2 6.5 2 12.06c0 5.02 3.66 9.18 8.44 9.94v-7.03H7.9v-2.91h2.54V9.85c0-2.51 1.49-3.89 3.78-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56v1.88h2.78l-.45 2.91h-2.33V22c4.78-.76 8.44-4.92 8.44-9.94Z"/>',
		'twitter'   => '<path d="M18.24 2H21l-6.53 7.47L22 22h-6.83l-4.79-6.26L4.9 22H2.14l7.03-8.04L2 2h6.91l4.36 5.73L18.24 2Zm-1.2 18h1.87L7.03 3.9H5.02L17.05 20Z"/>',
		'x'         => '<path d="M18.24 2H21l-6.53 7.47L22 22h-6.83l-4.79-6.26L4.9 22H2.14l7.03-8.04L2 2h6.91l4.36 5.73L18.24 2Zm-1.2 18h1.87L7.03 3.9H5.02L17.05 20Z"/>',
		'instagram' => '<path d="M12 2.2c3.2 0 3.58.01 4.85.07 1.17.05 1.8.25 2.23.42.56.21.96.48 1.38.9.42.42.68.82.9 1.38.16.42.36 1.06.41 2.23.06 1.26.07 1.65.07 4.85s-.01 3.58-.07 4.85c-.05 1.17-.25 1.8-.41 2.23-.22.56-.48.96-.9 1.38-.42.42-.82.68-1.38.9-.42.16-1.06.36-2.23.41-1.27.06-1.65.07-4.85.07s-3.58-.01-4.85-.07c-1.17-.05-1.8-.25-2.23-.41a3.7 3.7 0 0 1-1.38-.9 3.7 3.7 0 0 1-.9-1.38c-.16-.42-.36-1.06-.41-2.23-.06-1.27-.07-1.65-.07-4.85s.01-3.58.07-4.85c.05-1.17.25-1.8.41-2.23.22-.56.48-.96.9-1.38.42-.42.82-.68 1.38-.9.42-.16 1.06-.36 2.23-.42 1.27-.06 1.65-.07 4.85-.07ZM12 4c-3.14 0-3.51.01-4.74.07-.95.04-1.47.2-1.81.34-.46.17-.78.39-1.12.73-.34.34-.55.66-.73 1.12-.14.34-.3.86-.34 1.81C3.21 9.3 3.2 9.67 3.2 12.8s.01 3.5.06 4.74c.04.95.2 1.47.34 1.81.18.46.39.78.73 1.12.34.34.66.55 1.12.73.34.14.86.3 1.81.34 1.23.05 1.6.06 4.74.06s3.51-.01 4.74-.06c.95-.04 1.47-.2 1.81-.34.46-.18.78-.39 1.12-.73.34-.34.55-.66.73-1.12.14-.34.3-.86.34-1.81.05-1.24.06-1.6.06-4.74s-.01-3.5-.06-4.74c-.04-.95-.2-1.47-.34-1.81a3 3 0 0 0-.73-1.12 3 3 0 0 0-1.12-.73c-.34-.14-.86-.3-1.81-.34C15.51 4.01 15.14 4 12 4Zm0 3.05a5.75 5.75 0 1 1 0 11.5 5.75 5.75 0 0 1 0-11.5Zm0 1.8a3.95 3.95 0 1 0 0 7.9 3.95 3.95 0 0 0 0-7.9Zm5.94-2a1.34 1.34 0 1 1-2.68 0 1.34 1.34 0 0 1 2.68 0Z"/>',
		'youtube'   => '<path d="M23.5 6.2a3.02 3.02 0 0 0-2.12-2.14C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.38.56A3.02 3.02 0 0 0 .5 6.2 31.6 31.6 0 0 0 0 12a31.6 31.6 0 0 0 .5 5.8 3.02 3.02 0 0 0 2.12 2.14C4.5 20.5 12 20.5 12 20.5s7.5 0 9.38-.56A3.02 3.02 0 0 0 23.5 17.8 31.6 31.6 0 0 0 24 12a31.6 31.6 0 0 0-.5-5.8ZM9.6 15.6V8.4l6.4 3.6-6.4 3.6Z"/>',
		'user_url'  => '<path d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0 0c2-2.4 3-5.4 3-9s-1-6.6-3-9m0 18c-2-2.4-3-5.4-3-9s1-6.6 3-9M3.6 9h16.8M3.6 15h16.8" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
		'website'   => '<path d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0 0c2-2.4 3-5.4 3-9s-1-6.6-3-9m0 18c-2-2.4-3-5.4-3-9s1-6.6 3-9M3.6 9h16.8M3.6 15h16.8" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
		'user_email' => '<path d="M2 5.5A1.5 1.5 0 0 1 3.5 4h17A1.5 1.5 0 0 1 22 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-17A1.5 1.5 0 0 1 2 18.5v-13Zm2.2.5 7.8 6.1L19.8 6H4.2ZM20 8.1l-7.4 5.8a1 1 0 0 1-1.2 0L4 8.1V18h16V8.1Z"/>',
	);

	$icon = isset( $icons[ $name ] ) ? $icons[ $name ] : $icons['website'];

	return sprintf( '<svg viewBox="0 0 24 24" aria-hidden="true">%s</svg>', $icon );
}
/* END: Function: Social Icon Svg (ttw_social_icon_svg) */

/* START: Function: Category Image Add Field (ttw_category_image_add_field) */
/**
 * Add an image picker to post categories for archive/category menu icons.
 */
function ttw_category_image_add_field() {
	wp_nonce_field( 'ttw_save_category_image', 'ttw_category_image_nonce' );
	?>
	<div class="form-field term-group">
		<label for="ttw-category-image-id"><?php esc_html_e( 'Category Image', 'ttw' ); ?></label>
		<input type="hidden" id="ttw-category-image-id" name="ttw_category_image_id" value="">
		<div class="ttw-category-image-preview" data-ttw-category-image-preview></div>
		<button type="button" class="button ttw-category-image-upload"><?php esc_html_e( 'Upload Image', 'ttw' ); ?></button>
		<button type="button" class="button ttw-category-image-remove" style="display:none;"><?php esc_html_e( 'Remove Image', 'ttw' ); ?></button>
		<p><?php esc_html_e( 'Used as the category icon/image in the category menu bar.', 'ttw' ); ?></p>
	</div>
	<?php
}
/* END: Function: Category Image Add Field (ttw_category_image_add_field) */
add_action( 'category_add_form_fields', 'ttw_category_image_add_field' );

/* START: Function: Category Image Edit Field (ttw_category_image_edit_field) */
function ttw_category_image_edit_field( $term ) {
	$image_id  = absint( get_term_meta( $term->term_id, 'category_image_id', true ) );
	$image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'thumbnail' ) : '';
	?>
	<tr class="form-field term-group-wrap">
		<th scope="row">
			<label for="ttw-category-image-id"><?php esc_html_e( 'Category Image', 'ttw' ); ?></label>
		</th>
		<td>
			<?php wp_nonce_field( 'ttw_save_category_image', 'ttw_category_image_nonce' ); ?>
			<input type="hidden" id="ttw-category-image-id" name="ttw_category_image_id" value="<?php echo esc_attr( $image_id ); ?>">
			<div class="ttw-category-image-preview" data-ttw-category-image-preview>
				<?php if ( $image_url ) : ?>
					<img src="<?php echo esc_url( $image_url ); ?>" alt="" style="max-width:80px;height:auto;border:1px solid #c3c4c7;border-radius:4px;padding:3px;background:#fff;">
				<?php endif; ?>
			</div>
			<button type="button" class="button ttw-category-image-upload"><?php esc_html_e( 'Upload Image', 'ttw' ); ?></button>
			<button type="button" class="button ttw-category-image-remove"<?php echo $image_url ? '' : ' style="display:none;"'; ?>><?php esc_html_e( 'Remove Image', 'ttw' ); ?></button>
			<p class="description"><?php esc_html_e( 'Used as the category icon/image in the category menu bar.', 'ttw' ); ?></p>
		</td>
	</tr>
	<?php
}
/* END: Function: Category Image Edit Field (ttw_category_image_edit_field) */
add_action( 'category_edit_form_fields', 'ttw_category_image_edit_field' );

/* START: Function: Save Category Image (ttw_save_category_image) */
function ttw_save_category_image( $term_id ) {
	if ( ! isset( $_POST['ttw_category_image_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ttw_category_image_nonce'] ) ), 'ttw_save_category_image' ) ) {
		return;
	}

	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}

	$image_id = isset( $_POST['ttw_category_image_id'] ) ? absint( $_POST['ttw_category_image_id'] ) : 0;

	if ( $image_id ) {
		update_term_meta( $term_id, 'category_image_id', $image_id );
	} else {
		delete_term_meta( $term_id, 'category_image_id' );
	}
}
/* END: Function: Save Category Image (ttw_save_category_image) */
add_action( 'created_category', 'ttw_save_category_image' );
add_action( 'edited_category', 'ttw_save_category_image' );

/* START: Function: Category Image Admin Assets (ttw_category_image_admin_assets) */
function ttw_category_image_admin_assets( $hook_suffix ) {
	if ( ! in_array( $hook_suffix, array( 'edit-tags.php', 'term.php' ), true ) ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || 'category' !== $screen->taxonomy ) {
		return;
	}

	wp_enqueue_media();
	wp_add_inline_script(
		'jquery-core',
		"(function($){
			$(document).on('click', '.ttw-category-image-upload', function(e){
				e.preventDefault();
				var button = $(this);
				var holder = button.closest('.form-field, td');
				var input = holder.find('#ttw-category-image-id');
				var preview = holder.find('[data-ttw-category-image-preview]');
				var remove = holder.find('.ttw-category-image-remove');
				var frame = wp.media({
					title: 'Select Category Image',
					button: { text: 'Use This Image' },
					multiple: false
				});
				frame.on('select', function(){
					var attachment = frame.state().get('selection').first().toJSON();
					var src = attachment.sizes && attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url;
					input.val(attachment.id);
					preview.html('<img src=\"' + src + '\" alt=\"\" style=\"max-width:80px;height:auto;border:1px solid #c3c4c7;border-radius:4px;padding:3px;background:#fff;\">');
					remove.show();
				});
				frame.open();
			});

			$(document).on('click', '.ttw-category-image-remove', function(e){
				e.preventDefault();
				var holder = $(this).closest('.form-field, td');
				holder.find('#ttw-category-image-id').val('');
				holder.find('[data-ttw-category-image-preview]').empty();
				$(this).hide();
			});
		})(jQuery);"
	);
}
/* END: Function: Category Image Admin Assets (ttw_category_image_admin_assets) */
add_action( 'admin_enqueue_scripts', 'ttw_category_image_admin_assets' );

/* START: Function: Preload Body Font (ttw_preload_body_font) */
function ttw_preload_body_font() {
	printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>', esc_url( TTW_URI . '/assets/fonts/S6uyw4BMUTPHjx4wXg.woff2' ) );
	/* START: Section: Homepage Heading Font Preloads */
	if ( is_front_page() ) {
		// Match the existing Latin 700/900 faces used by navigation and headlines.
		foreach ( array( 'S6u9w4BMUTPHh6UVSwiPGQ.woff2', 'S6u9w4BMUTPHh50XSwiPGQ.woff2' ) as $font ) {
			printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>', esc_url( TTW_URI . '/assets/fonts/' . $font ) );
		}
	}
	/* END: Section: Homepage Heading Font Preloads */
}
/* END: Function: Preload Body Font (ttw_preload_body_font) */
add_action( 'wp_head', 'ttw_preload_body_font', 2 );

/* START: Function: Is News Menu Item (ttw_is_news_menu_item) */
function ttw_is_news_menu_item( $item ) {
	if ( ! $item instanceof WP_Post ) {
		return false;
	}

	$title = isset( $item->title ) ? trim( wp_strip_all_tags( $item->title ) ) : '';
	$url   = isset( $item->url ) ? untrailingslashit( $item->url ) : '';

	return 'news' === strtolower( $title ) || untrailingslashit( home_url( '/news' ) ) === $url;
}
/* END: Function: Is News Menu Item (ttw_is_news_menu_item) */

/* START: Function: Primary News Menu Class (ttw_primary_news_menu_class) */
function ttw_primary_news_menu_class( $classes, $item, $args, $depth ) {
	if ( 0 === (int) $depth && isset( $args->theme_location, $args->menu_class ) && 'primary' === $args->theme_location && 'primary-nav__list' === $args->menu_class && ttw_is_news_menu_item( $item ) ) {
		$classes[] = 'primary-nav__news-item';
		$classes[] = 'menu-item-has-children';
	}

	return $classes;
}
/* END: Function: Primary News Menu Class (ttw_primary_news_menu_class) */
add_filter( 'nav_menu_css_class', 'ttw_primary_news_menu_class', 10, 4 );

/* START: Function: News Megamenu Markup (ttw_news_megamenu_markup) */
function ttw_news_megamenu_markup() {
	$items = ttw_category_menu_items();

	if ( ! $items ) {
		return '';
	}

	$columns = array_chunk( $items, (int) ceil( count( $items ) / 2 ) );

	ob_start();
	?>
	<div class="news-mega-menu" aria-label="<?php esc_attr_e( 'News categories', 'ttw' ); ?>">
		<div class="news-mega-menu__inner">
			<?php foreach ( $columns as $ttw_column_index => $ttw_column_items ) : ?>
				<ul class="news-mega-menu__column">
					<?php foreach ( $ttw_column_items as $ttw_menu_item ) : ?>
						<?php
						$ttw_item_term_id = isset( $ttw_menu_item['term_id'] ) ? absint( $ttw_menu_item['term_id'] ) : 0;
						$ttw_item_label   = isset( $ttw_menu_item['name'] ) ? $ttw_menu_item['name'] : '';
						$ttw_item_url     = isset( $ttw_menu_item['url'] ) ? $ttw_menu_item['url'] : '#';
						$ttw_is_current   = is_category( $ttw_item_term_id );
						?>
						<li>
							<a class="news-mega-menu__link<?php echo $ttw_is_current ? ' is-current' : ''; ?>" href="<?php echo esc_url( $ttw_item_url ); ?>"<?php echo $ttw_is_current ? ' aria-current="page"' : ''; ?>>
								<span class="news-mega-menu__image-wrap" aria-hidden="true">
									<?php echo ttw_category_image_markup( $ttw_item_term_id, $ttw_item_label, 'news-mega-menu__image' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Image/icon markup is escaped or locally generated. ?>
								</span>
								<span class="news-mega-menu__label"><?php echo esc_html( $ttw_item_label ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
/* END: Function: News Megamenu Markup (ttw_news_megamenu_markup) */

/* START: Function: Primary News Megamenu Output (ttw_primary_news_megamenu_output) */
function ttw_primary_news_megamenu_output( $item_output, $item, $depth, $args ) {
	if ( 0 === (int) $depth && isset( $args->theme_location, $args->menu_class ) && 'primary' === $args->theme_location && 'primary-nav__list' === $args->menu_class && ttw_is_news_menu_item( $item ) ) {
		$item_output .= ttw_news_megamenu_markup();
	}

	return $item_output;
}
/* END: Function: Primary News Megamenu Output (ttw_primary_news_megamenu_output) */
add_filter( 'walker_nav_menu_start_el', 'ttw_primary_news_megamenu_output', 10, 4 );

/* START: Function: Primary Menu Fallback (ttw_primary_menu_fallback) */
/**
 * Fallback primary menu (mirrors the old site's nav) used until a menu
 * is assigned at Appearance > Menus > Primary Menu.
 */
function ttw_primary_menu_fallback( $menu_class = 'primary-nav__list' ) {
	$items = array(
		'News'         => home_url( '/news/' ),
		'Interviews'   => home_url( '/interviews/' ),
		'Videos'       => home_url( '/videos/' ),
		'Shows'        => home_url( '/shows/' ),
		'Clients'      => home_url( '/clients/' ),
		'TTW App'      => home_url( '/ttw-app/' ),
		'About Us'     => home_url( '/about-us/' ),
		'Our Team'     => home_url( '/our-team/' ),
		'Contact Us'   => home_url( '/contact-us/' ),
	);

	printf( '<ul class="%s">', esc_attr( $menu_class ) );
	foreach ( $items as $label => $url ) {
		$page = get_page_by_path( basename( untrailingslashit( $url ) ) );
		if ( ! $page || 'publish' !== $page->post_status ) {
			continue;
		}
		$class = 'News' === $label && 'primary-nav__list' === $menu_class ? 'menu-item menu-item-has-children primary-nav__news-item' : 'menu-item';
		printf( '<li class="%s"><a href="%s">%s</a>%s</li>', esc_attr( $class ), esc_url( $url ), esc_html( $label ), 'News' === $label && 'primary-nav__list' === $menu_class ? ttw_news_megamenu_markup() : '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Mega menu markup is escaped by helper.
	}
	echo '</ul>';
}
/* END: Function: Primary Menu Fallback (ttw_primary_menu_fallback) */

/* START: Function: Network Menu Fallback (ttw_network_menu_fallback) */
/**
 * Fallback "our websites" dropdown used until a menu is assigned at
 * Appearance > Menus > Header — Our Websites Dropdown.
 */
function ttw_network_menu_fallback() {
	echo '<ul class="brand-switcher__list">';
	ttw_header_language_rows();
	echo '</ul>';
}
/* END: Function: Network Menu Fallback (ttw_network_menu_fallback) */

/* START: Function: Footer Links Fallback (ttw_footer_links_fallback) */
/**
 * Fallback footer "Useful Links" list used until a menu is assigned at
 * Appearance > Menus > Footer Menu.
 */
function ttw_footer_links_fallback() {
	$items = array(
		'About Us'                => home_url( '/about-us/' ),
		'RSS Feeds'                => home_url( '/rss-feeds/' ),
		'Links'                    => home_url( '/links/' ),
		'Magazines'                => home_url( '/magazines/' ),
		'List Your Event'         => home_url( '/list-your-event/' ),
		'Contact Us'               => home_url( '/contact-us/' ),
		'Content Integrity Policy' => home_url( '/content-integrity-policy/' ),
		'AI Transparency'          => home_url( '/ai-transparency/' ),
		'Editorial Team'           => home_url( '/editorial-team/' ),
		'Contributor Writer'       => home_url( '/contributor-writer/' ),
		'Copyright Policy'         => home_url( '/copyright-policy/' ),
		'Privacy Policy'           => home_url( '/privacy-policy/' ),
	);

	echo '<ul class="footer-links">';
	foreach ( $items as $label => $url ) {
		$page = get_page_by_path( basename( untrailingslashit( $url ) ) );
		if ( ! $page || 'publish' !== $page->post_status ) {
			continue;
		}
		printf( '<li class="menu-item"><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}
/* END: Function: Footer Links Fallback (ttw_footer_links_fallback) */

/* START: Function: Sidebar Widget Ad (ttw_sidebar_widget_ad) */
/**
 * Sidebar widgets.
 *
 * Shared between sidebar-home.php and sidebar.php so both files stay
 * short instead of duplicating the same markup twice.
 */

function ttw_sidebar_widget_ad( $ad_code = '' ) {
	$ad_code = trim( (string) $ad_code );

	if ( '' === $ad_code ) {
		return;
	}
	?>
	<div class="sidebar-widget sidebar-widget--ad">
		<?php echo do_shortcode( $ad_code ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sidebar ad code is trusted admin/theme code. ?>
	</div>
	<?php
}
/* END: Function: Sidebar Widget Ad (ttw_sidebar_widget_ad) */

/* START: Function: Sidebar Widget Partner (ttw_sidebar_widget_partner) */
function ttw_sidebar_widget_partner( $partner_code = '' ) {
	$partners_banner = trim( do_shortcode( (string) $partner_code ) );

	if ( '' === $partners_banner || $partner_code === $partners_banner ) {
		return;
	}
	?>
	<div class="sidebar-widget sidebar-widget--partner">
		<h2 class="sidebar-widget__title"><?php esc_html_e( 'Partners', 'ttw' ); ?></h2>
		<?php echo $partners_banner; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Shortcode output is generated by the partner banner plugin. ?>
	</div>
	<?php
}
/* END: Function: Sidebar Widget Partner (ttw_sidebar_widget_partner) */

/* START: Function: Sidebar Widget Subscribe Image (ttw_sidebar_widget_subscribe_image) */
function ttw_sidebar_widget_subscribe_image( $subscribe_code = '' ) {
	$subscribe_banner = trim( do_shortcode( (string) $subscribe_code ) );

	if ( '' === $subscribe_banner ) {
		return;
	}
	?>
	<div class="sidebar-widget sidebar-widget--subscribe">
		<?php echo $subscribe_banner; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sidebar newsletter code is trusted theme/admin code. ?>
	</div>
	<?php
}
/* END: Function: Sidebar Widget Subscribe Image (ttw_sidebar_widget_subscribe_image) */

/* START: Function: Sidebar Widget Regional News (ttw_sidebar_widget_regional_news) */
function ttw_sidebar_widget_regional_news( $excluded_post_ids = array() ) {
	$excluded_post_ids = array_values( array_unique( array_filter( array_map( 'absint', (array) $excluded_post_ids ) ) ) );
	$regions = array(
		'Europe'      => array( 'slugs' => array( 'europe-travel-news', 'europe' ) ),
		'America'     => array( 'slugs' => array( 'america-travel-news', 'americas-travel-news' ) ),
		'Middle East' => array( 'slugs' => array( 'middle-east', 'middle-east-travel-news' ) ),
		'Asia'        => array( 'slugs' => array( 'asia', 'asia-travel-news' ) ),
	);
	foreach ( $regions as $region => &$region_data ) {
		$category = null;
		foreach ( $region_data['slugs'] as $slug ) {
			$category = get_category_by_slug( $slug );
			if ( $category ) {
				break;
			}
		}
		$region_data['items'] = $category ? ttw_get_news_items( (int) $category->term_id, 2, 0, $excluded_post_ids ) : array();
		foreach ( $region_data['items'] as $item ) {
			if ( ! empty( $item['id'] ) ) {
				$excluded_post_ids[] = absint( $item['id'] );
			}
		}
	}
	unset( $region_data );
	$regions = array_filter( $regions, static function ( $region_data ) { return ! empty( $region_data['items'] ); } );
	if ( ! $regions ) {
		return;
	}
	?>
	<div class="sidebar-widget sidebar-widget--regional">
		<h2 class="sidebar-widget__title"><?php esc_html_e( 'Regional News', 'ttw' ); ?></h2>
		<?php foreach ( $regions as $region => $region_data ) : ?>
			<?php
			$items = $region_data['items'];

			$items = array_map(
				static function ( $item ) {
					if ( empty( $item['time'] ) ) {
						$item['time'] = date_i18n( get_option( 'date_format' ) );
					}

					return $item;
				},
				$items
			);
			?>
			<div class="regional-group">
				<h3 class="regional-group__title">
					<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M3 12h18M12 3c2.5 2.5 3.8 5.7 3.8 9s-1.3 6.5-3.8 9c-2.5-2.5-3.8-5.7-3.8-9S9.5 5.5 12 3Z" fill="none" stroke="currentColor" stroke-width="1.6"/></svg>
					<?php echo esc_html( $region ); ?>
				</h3>
				<ul class="regional-group__list">
					<?php foreach ( $items as $item ) : ?>
						<li>
							<a href="<?php echo esc_url( $item['url'] ); ?>" class="regional-news-card">
								<span class="regional-news-card__media" aria-hidden="true">
									<?php if ( ! empty( $item['image'] ) ) : ?>
										<img src="<?php echo esc_url( $item['image'] ); ?>"<?php echo ttw_news_image_attributes( $item, '(max-width: 767px) calc(100vw - 64px), 320px' ); ?> alt="" loading="lazy">
									<?php else : ?>
										<svg viewBox="0 0 24 24"><path d="M5 5h14v14H5V5Zm2 10 3.1-3.1a1 1 0 0 1 1.4 0l1.5 1.5 1.1-1.1a1 1 0 0 1 1.4 0L17 13.8V7H7v8Z"/></svg>
									<?php endif; ?>
								</span>
								<span class="regional-news-card__content">
									<span class="regional-news-card__title"><?php echo esc_html( $item['title'] ); ?></span>
									<span class="regional-news-card__time"><?php echo esc_html( $item['time'] ); ?></span>
								</span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endforeach; ?>
	</div>
	<?php
}
/* END: Function: Sidebar Widget Regional News (ttw_sidebar_widget_regional_news) */

/* START: Function: Format Post Time (ttw_format_post_time) */
/**
 * Relative time ("3 hours ago") for anything under 24 hours old; a plain
 * date beyond that, everywhere a post timestamp is shown site-wide.
 */
function ttw_format_post_time( $timestamp ) {
	$now = current_time( 'timestamp' );
	if ( ( $now - $timestamp ) < DAY_IN_SECONDS ) {
		/* translators: %s: human-readable time difference, e.g. "3 hours" */
		return sprintf( __( '%s ago', 'ttw' ), human_time_diff( $timestamp, $now ) );
	}
	return date_i18n( get_option( 'date_format' ), $timestamp );
}
/* END: Function: Format Post Time (ttw_format_post_time) */

/* START: Function: Get News Items (ttw_get_news_items) */
/**
 * Fetch published category posts as display-ready fields with attachment IDs.
 */
function ttw_get_news_items( $category_id, $count, $offset = 0, $excluded_post_ids = array() ) {
	if ( ! $category_id || ! term_exists( (int) $category_id, 'category' ) ) {
		return array();
	}
	$excluded_post_ids = array_values( array_unique( array_filter( array_map( 'absint', (array) $excluded_post_ids ) ) ) );
	$query = new WP_Query(
		array(
			'cat'                 => $category_id,
			'posts_per_page'      => $count,
			'offset'              => $offset,
			'no_found_rows'       => true,
			'ignore_sticky_posts' => true,
			'post_status'         => 'publish',
			'post__not_in'        => $excluded_post_ids,
		)
	);

	$items = array();

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$categories = get_the_category();
			$items[]    = array(
				'id'       => get_the_ID(),
				'title'    => get_the_title(),
				'url'      => get_permalink(),
				'image'    => get_the_post_thumbnail_url( get_the_ID(), 'large' ),
				'image_id' => get_post_thumbnail_id(),
				'excerpt'  => wp_trim_words( get_the_excerpt(), 26 ),
				'time'     => ttw_format_post_time( get_the_time( 'U' ) ),
				'category' => $categories ? $categories[0]->name : __( 'Travel News', 'ttw' ),
			);
		}
		wp_reset_postdata();
	}

	return $items;
}
/* END: Function: Get News Items (ttw_get_news_items) */

/* START: Function: Article Image Sizes (ttw_article_image_sizes) */
/** Match article image downloads to the article column, not the full viewport. */
function ttw_article_image_sizes( $html, $context, $attachment_id ) {
	if ( ! is_singular( 'post' ) || 'the_content' !== $context || ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
		return $html;
	}
	$image = new WP_HTML_Tag_Processor( $html );
	if ( ! $image->next_tag( 'IMG' ) || ! $image->get_attribute( 'srcset' ) ) {
		return $html;
	}
	$width = (int) $image->get_attribute( 'width' );
	if ( $width < 600 ) {
		return $html;
	}
	$sizes = sprintf( '(max-width: 767px) calc(100vw - 66px), (max-width: 991px) calc(100vw - 94px), (max-width: 1319px) calc(100vw - 446px), %dpx', min( 874, $width ) );
	$existing = (string) $image->get_attribute( 'sizes' );
	$image->set_attribute( 'sizes', ( str_starts_with( $existing, 'auto,' ) ? 'auto, ' : '' ) . $sizes );
	return $image->get_updated_html();
}
/* END: Function: Article Image Sizes (ttw_article_image_sizes) */
add_filter( 'wp_content_img_tag', 'ttw_article_image_sizes', 20, 3 );

/* START: Function: Get Category Url (ttw_get_category_url) */
function ttw_get_category_url( $category_id ) {
	$url = get_category_link( $category_id );
	return is_wp_error( $url ) ? '#' : $url;
}
/* END: Function: Get Category Url (ttw_get_category_url) */

/* START: Function: News Image Attributes (ttw_news_image_attributes) */
/** Responsive sources for theme cards, without changing their existing markup. */
function ttw_news_image_attributes( $item, $sizes = '320px' ) {
	$id = ! empty( $item['image_id'] ) ? (int) $item['image_id'] : 0;
	$attributes = ' decoding="async"';
	if ( $id ) {
		$srcset = wp_get_attachment_image_srcset( $id, 'large' );
		if ( $srcset ) {
			$attributes .= ' srcset="' . esc_attr( $srcset ) . '" sizes="' . esc_attr( $sizes ) . '"';
		}
	}
	return $attributes;
}
/* END: Function: News Image Attributes (ttw_news_image_attributes) */

/* START: Function: Location Items Or Placeholders (ttw_location_items_or_placeholders) */
function ttw_location_items_or_placeholders( $category_id, $count, $offset = 0 ) {
	return ttw_get_news_items( $category_id, $count, $offset );
}
/* END: Function: Location Items Or Placeholders (ttw_location_items_or_placeholders) */

/* START: Function: Build Location Section Title (ttw_build_location_section_title) */
/**
 * Return a section title with an optional location suffix.
 * Keeps existing titles stable on pages that are not location templates.
 */
function ttw_build_location_section_title( $base_title, $location_name = '' ) {
	$base_title = trim( (string) $base_title );
	$location_name = trim( (string) $location_name );
	if ( '' === $location_name || '' === $base_title ) {
		return $base_title;
	}

	if ( false !== stripos( $base_title, $location_name ) ) {
		return $base_title;
	}

	return sprintf( __( '%1$s of %2$s', 'ttw' ), $base_title, $location_name );
}
/* END: Function: Build Location Section Title (ttw_build_location_section_title) */

/* START: Function: Section Category Url (ttw_section_category_url) */
function ttw_section_category_url( $category_id ) {
	$url = get_category_link( (int) $category_id );
	return is_wp_error( $url ) || ! $url ? add_query_arg( 'cat', (int) $category_id, home_url( '/' ) ) : $url;
}
/* END: Function: Section Category Url (ttw_section_category_url) */

/* START: Function: Render Latest News Section (ttw_render_latest_news_section) */
function ttw_render_latest_news_section( $category_id, $section_id = 'latest-news-carousel', $title = '' ) {
	$heading_tag = is_page_template( array( 'page-continent.php', 'page-country.php' ) ) ? 'h1' : 'h2';
	$title = $title ? $title : ttw_build_location_section_title( __( 'Latest Travel News', 'ttw' ) );
	$banner_items = ttw_location_items_or_placeholders( $category_id, 6, 0 );
	$side_items   = ttw_location_items_or_placeholders( $category_id, 4, 6 );
	if ( ! $banner_items && ! $side_items ) {
		return;
	}
	?>
<?php /* START: Section: Latest Travel News */ ?>
	<section class="home-section latest-news" aria-label="<?php echo esc_attr( $title ); ?>">
		<div class="latest-news__box">
			<<?php echo $heading_tag; ?> class="section-title"><a href="<?php echo esc_url( ttw_section_category_url( $category_id ) ); ?>"><?php echo esc_html( $title ); ?></a></<?php echo $heading_tag; ?>>
			<div class="latest-news__grid">
				<div class="news-carousel" id="<?php echo esc_attr( $section_id ); ?>">
					<?php foreach ( $banner_items as $i => $item ) : ?>
						<div class="news-carousel__slide<?php echo 0 === $i ? ' is-active' : ''; ?>">
							<div class="news-carousel__placeholder" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5v-13Zm2 11.5 4-4.5 3 3 4-5 4.5 5V6H6v11Z" fill="currentColor"/></svg></div>
							<?php if ( ! empty( $item['image'] ) ) : ?><img src="<?php echo esc_url( $item['image'] ); ?>"<?php echo ttw_news_image_attributes( $item, '(max-width: 767px) calc(100vw - 64px), (max-width: 1100px) 60vw, 640px' ); ?> alt="<?php echo esc_attr( $item['title'] ); ?>" <?php echo 0 === $i ? 'loading="eager" fetchpriority="high"' : 'loading="lazy"'; ?> onerror="this.remove();"><?php endif; ?>
							<div class="news-carousel__overlay">
								<h3 class="news-carousel__title"><a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a></h3>
								<p class="news-carousel__excerpt"><?php echo esc_html( $item['excerpt'] ); ?></p>
								<div class="news-carousel__meta"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M12 7v5l3.5 2" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg><span><?php echo esc_html( $item['time'] ); ?></span></div>
							</div>
						</div>
					<?php endforeach; ?>
					<?php if ( count( $banner_items ) > 1 ) : ?>
						<button type="button" class="news-carousel__arrow news-carousel__arrow--prev" aria-label="<?php esc_attr_e( 'Previous story', 'ttw' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 6l-6 6 6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
						<button type="button" class="news-carousel__arrow news-carousel__arrow--next" aria-label="<?php esc_attr_e( 'Next story', 'ttw' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
						<div class="news-carousel__dots" role="tablist" aria-label="<?php esc_attr_e( 'Story slides', 'ttw' ); ?>">
							<?php foreach ( $banner_items as $i => $item ) : ?><button type="button" class="news-carousel__dot<?php echo 0 === $i ? ' is-active' : ''; ?>" role="tab" aria-label="<?php echo esc_attr( sprintf( __( 'Go to slide %d', 'ttw' ), $i + 1 ) ); ?>" aria-current="<?php echo 0 === $i ? 'true' : 'false'; ?>"></button><?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
				<div class="news-side-list">
					<?php foreach ( $side_items as $item ) : ?>
						<a href="<?php echo esc_url( $item['url'] ); ?>" class="news-side-card">
							<div class="news-side-card__media"><span class="news-side-card__placeholder" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5v-13Zm2 11.5 4-4.5 3 3 4-5 4.5 5V6H6v11Z" fill="currentColor"/></svg></span><?php if ( ! empty( $item['image'] ) ) : ?><img src="<?php echo esc_url( $item['image'] ); ?>"<?php echo ttw_news_image_attributes( $item, '110px' ); ?> alt="" loading="lazy" width="110" height="80" onerror="this.remove();"><?php endif; ?></div>
							<div class="news-side-card__body"><h4 class="news-side-card__title"><?php echo esc_html( $item['title'] ); ?></h4><div class="news-side-card__meta"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M12 7v5l3.5 2" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg><span><?php echo esc_html( $item['time'] ); ?></span></div></div>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>
<?php /* END: Section: Latest Travel News */ ?>
	<?php
}
/* END: Function: Render Latest News Section (ttw_render_latest_news_section) */

/* START: Function: Render Travel News Showcase (ttw_render_travel_news_showcase) */
function ttw_render_travel_news_showcase( $category_id, $title = '' ) {
	$title = $title ? $title : ttw_build_location_section_title( __( 'Travel News', 'ttw' ) );
	$items = ttw_location_items_or_placeholders( $category_id, 7, 0 );
	$url   = ttw_get_category_url( $category_id );
	if ( ! $items ) {
		return;
	}
	?>
<?php /* START: Section: Travel News */ ?>
	<section class="home-section travel-news-showcase">
		<div class="travel-news-showcase__box">
			<h2 class="section-title"><?php echo esc_html( $title ); ?></h2>
			<div class="travel-news-showcase__inner">
				<div class="travel-news-showcase__header"><p class="travel-news-showcase__kicker"><?php esc_html_e( 'Fresh routes, destinations and traveler demand signals', 'ttw' ); ?></p><a class="travel-news-showcase__view-all" href="<?php echo esc_url( $url ); ?>"><span><?php esc_html_e( 'View all', 'ttw' ); ?></span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div>
				<div class="travel-news-showcase__grid">
					<div class="travel-news-list">
						<?php foreach ( array_slice( $items, 1, 3 ) as $item ) : ?>
							<a class="travel-list-card" href="<?php echo esc_url( $item['url'] ); ?>"><div class="travel-list-card__media"><span class="travel-news-placeholder" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5v-13Zm2 11.5 4-4.5 3 3 4-5 4.5 5V6H6v11Z" fill="currentColor"/></svg></span><?php if ( ! empty( $item['image'] ) ) : ?><img src="<?php echo esc_url( $item['image'] ); ?>"<?php echo ttw_news_image_attributes( $item, '(max-width: 767px) calc(100vw - 64px), 320px' ); ?> alt="" loading="lazy" width="220" height="124" onerror="this.remove();"><?php endif; ?></div><div class="travel-list-card__body"><h3 class="travel-list-card__title"><?php echo esc_html( $item['title'] ); ?></h3><span class="travel-news-time"><?php echo esc_html( $item['time'] ); ?></span></div></a>
						<?php endforeach; ?>
					</div>
					<div class="travel-feature-carousel" data-travel-feature-carousel>
						<?php foreach ( array_slice( $items, 0, 5 ) as $i => $item ) : ?>
							<a class="travel-feature-card travel-feature-card--banner<?php echo 0 === $i ? ' is-active' : ''; ?>" href="<?php echo esc_url( $item['url'] ); ?>"><div class="travel-feature-card__media"><span class="travel-news-placeholder" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5v-13Zm2 11.5 4-4.5 3 3 4-5 4.5 5V6H6v11Z" fill="currentColor"/></svg></span><?php if ( ! empty( $item['image'] ) ) : ?><img src="<?php echo esc_url( $item['image'] ); ?>"<?php echo ttw_news_image_attributes( $item, '(max-width: 767px) calc(100vw - 64px), (max-width: 1100px) 60vw, 640px' ); ?> alt="<?php echo esc_attr( $item['title'] ); ?>" loading="lazy" width="640" height="360" onerror="this.remove();"><?php endif; ?></div><div class="travel-feature-card__body"><h3 class="travel-feature-card__title"><?php echo esc_html( $item['title'] ); ?></h3><p class="travel-feature-card__excerpt"><?php echo esc_html( $item['excerpt'] ); ?></p><span class="travel-news-time"><?php echo esc_html( $item['time'] ); ?></span></div></a>
						<?php endforeach; ?>
						<?php if ( count( $items ) > 1 ) : ?><div class="travel-feature-carousel__nav" aria-label="<?php esc_attr_e( 'Travel News featured stories', 'ttw' ); ?>"><button type="button" class="travel-feature-carousel__button" data-travel-feature-prev aria-label="<?php esc_attr_e( 'Previous Travel News story', 'ttw' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 6-6 6 6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button><button type="button" class="travel-feature-carousel__button" data-travel-feature-next aria-label="<?php esc_attr_e( 'Next Travel News story', 'ttw' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button></div><?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</section>
<?php /* END: Section: Travel News */ ?>
	<?php
}
/* END: Function: Render Travel News Showcase (ttw_render_travel_news_showcase) */

/* START: Function: Render Mice News Section (ttw_render_mice_news_section) */
function ttw_render_mice_news_section( $category_id, $title = '' ) {
	$title        = $title ? $title : ttw_build_location_section_title( __( 'Meeting And Event Industry', 'ttw' ) );
	$items        = ttw_location_items_or_placeholders( $category_id, 9, 0 );
	$banner_items = array_slice( $items, 0, 5 );
	$list_items   = array_slice( $items, 5, 4 );
	if ( empty( $list_items ) ) {
		$list_items = array_slice( $items, 1, 4 );
	}
	if ( ! $items ) {
		return;
	}
	?>
<?php /* START: Section: Meeting And Event Industry News */ ?>
	<section class="home-section mice-news">
		<div class="mice-news__box">
			<h2 class="section-title"><?php echo esc_html( $title ); ?></h2>
			<div class="mice-news__inner">
				<div class="mice-news__header"><p class="mice-news__kicker"><?php esc_html_e( 'Latest updates, trends and insights from the global travel industry.', 'ttw' ); ?></p><a class="mice-news__view-all" href="<?php echo esc_url( ttw_get_category_url( $category_id ) ); ?>"><span><?php esc_html_e( 'View all', 'ttw' ); ?></span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div>
				<div class="mice-news__grid">
					<div class="mice-feature-carousel" data-mice-feature-carousel><div class="mice-feature-carousel__track" data-mice-feature-track>
						<?php foreach ( $banner_items as $i => $item ) : ?><a class="mice-feature-card<?php echo 0 === $i ? ' is-active' : ''; ?>" href="<?php echo esc_url( $item['url'] ); ?>"><div class="mice-feature-card__media"><span class="travel-news-placeholder" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5v-13Zm2 11.5 4-4.5 3 3 4-5 4.5 5V6H6v11Z" fill="currentColor"/></svg></span><?php if ( ! empty( $item['image'] ) ) : ?><img src="<?php echo esc_url( $item['image'] ); ?>"<?php echo ttw_news_image_attributes( $item, '(max-width: 767px) calc(100vw - 64px), (max-width: 1100px) 60vw, 640px' ); ?> alt="<?php echo esc_attr( $item['title'] ); ?>" loading="lazy" width="640" height="360" onerror="this.remove();"><?php endif; ?></div><div class="mice-feature-card__body"><h3 class="mice-feature-card__title"><?php echo esc_html( $item['title'] ); ?></h3><p class="mice-feature-card__excerpt"><?php echo esc_html( $item['excerpt'] ); ?></p><span class="travel-news-time"><?php echo esc_html( $item['time'] ); ?></span></div></a><?php endforeach; ?>
					</div><?php if ( count( $banner_items ) > 1 ) : ?><div class="mice-feature-carousel__nav" aria-label="<?php esc_attr_e( 'Meeting and event featured stories', 'ttw' ); ?>"><button type="button" class="mice-feature-carousel__button" data-mice-feature-prev aria-label="<?php esc_attr_e( 'Previous meeting and event story', 'ttw' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 6-6 6 6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button><button type="button" class="mice-feature-carousel__button" data-mice-feature-next aria-label="<?php esc_attr_e( 'Next meeting and event story', 'ttw' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button></div><?php endif; ?></div>
					<div class="mice-news-list"><?php foreach ( $list_items as $i => $item ) : ?><a class="mice-list-card mice-list-card--<?php echo esc_attr( ( $i % 4 ) + 1 ); ?>" href="<?php echo esc_url( $item['url'] ); ?>"><span class="mice-list-card__media" aria-hidden="true"><?php if ( ! empty( $item['image'] ) ) : ?><img src="<?php echo esc_url( $item['image'] ); ?>"<?php echo ttw_news_image_attributes( $item, '96px' ); ?> alt="" loading="lazy" width="96" height="72" onerror="this.remove();"><?php else : ?><svg viewBox="0 0 24 24"><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5v-13Zm2 11.5 4-4.5 3 3 4-5 4.5 5V6H6v11Z" fill="currentColor"/></svg><?php endif; ?></span><span class="mice-list-card__content"><h3 class="mice-list-card__title"><?php echo esc_html( $item['title'] ); ?></h3><span class="travel-news-time"><?php echo esc_html( $item['time'] ); ?></span></span></a><?php endforeach; ?></div>
				</div>
			</div>
		</div>
	</section>
<?php /* END: Section: Meeting And Event Industry News */ ?>
	<?php
}
/* END: Function: Render Mice News Section (ttw_render_mice_news_section) */

/* START: Function: Render Picks View All (ttw_render_picks_view_all) */
function ttw_render_picks_view_all( $url ) {
	?>
	<div class="category-picks__action"><a class="travel-news-showcase__view-all" data-picks-view-all href="<?php echo esc_url( $url ); ?>"><span><?php esc_html_e( 'View all', 'ttw' ); ?></span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div>
	<?php
}
/* END: Function: Render Picks View All (ttw_render_picks_view_all) */

/* START: Function: Render Top Picks Section (ttw_render_top_picks_section) */
function ttw_render_top_picks_section( $category_ids, $title = '' ) {
	$title = $title ? $title : ttw_build_location_section_title( __( 'Top Picks', 'ttw' ) );
	$tabs = array();
	foreach ( array_values( array_filter( array_map( 'absint', (array) $category_ids ) ) ) as $index => $category_id ) {
		$cat = get_category( $category_id );
		if ( ! $cat || is_wp_error( $cat ) ) {
			continue;
		}
		$tabs[] = array(
			'key'   => 'cat-' . $category_id,
			'url'   => ttw_section_category_url( $category_id ),
			'name'  => $cat->name,
			'items' => ttw_location_items_or_placeholders( $category_id, 6, 30 + ( $index * 6 ) ),
		);
	}
	if ( empty( $tabs ) || ! array_filter( array_column( $tabs, 'items' ) ) ) {
		return;
	}
	?>
<?php /* START: Section: Top Picks */ ?>
	<section class="home-section category-picks" data-category-picks>
		<div class="category-picks__box">
			<h2 class="section-title"><?php echo esc_html( $title ); ?></h2>
			<div class="category-picks__inner">
				<?php ttw_render_picks_view_all( $tabs[0]['url'] ); ?>
				<div class="category-picks__tabs" role="tablist" aria-label="<?php esc_attr_e( 'Top pick categories', 'ttw' ); ?>"><?php foreach ( $tabs as $i => $tab ) : ?><button type="button" class="category-picks__tab<?php echo 0 === $i ? ' is-active' : ''; ?>" role="tab" id="category-picks-tab-<?php echo esc_attr( uniqid( $tab['key'] . '-' ) ); ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" data-category-url="<?php echo esc_url( $tab['url'] ); ?>" data-category-pick-tab="<?php echo esc_attr( $tab['key'] ); ?>"><?php echo esc_html( $tab['name'] ); ?></button><?php endforeach; ?></div>
				<div class="category-picks__panels"><?php foreach ( $tabs as $i => $tab ) : ?><div class="category-picks__panel<?php echo 0 === $i ? ' is-active' : ''; ?>" role="tabpanel" <?php echo 0 === $i ? '' : 'hidden'; ?> data-category-pick-panel="<?php echo esc_attr( $tab['key'] ); ?>"><div class="category-picks-grid"><?php foreach ( $tab['items'] as $item ) : ?><a class="category-picks-card" href="<?php echo esc_url( $item['url'] ); ?>"><div class="category-picks-card__media"><span class="travel-news-placeholder" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5v-13Zm2 11.5 4-4.5 3 3 4-5 4.5 5V6H6v11Z" fill="currentColor"/></svg></span><?php if ( ! empty( $item['image'] ) ) : ?><img src="<?php echo esc_url( $item['image'] ); ?>"<?php echo ttw_news_image_attributes( $item, '(max-width: 767px) calc(100vw - 64px), 320px' ); ?> alt="" loading="lazy" width="320" height="190" onerror="this.remove();"><?php endif; ?><span class="category-picks-card__time travel-news-time"><?php echo esc_html( $item['time'] ); ?></span></div><div class="category-picks-card__body"><h3 class="category-picks-card__title"><?php echo esc_html( $item['title'] ); ?></h3></div></a><?php endforeach; ?></div></div><?php endforeach; ?></div>
			</div>
		</div>
	</section>
<?php /* END: Section: Top Picks */ ?>
	<?php
}
/* END: Function: Render Top Picks Section (ttw_render_top_picks_section) */

/* START: Function: Render Travel Updates Section (ttw_render_travel_updates_section) */
function ttw_render_travel_updates_section( $category_id, $title = '' ) {
	$title = $title ? $title : ttw_build_location_section_title( __( 'Travel News Updates', 'ttw' ) );
	$items = ttw_location_items_or_placeholders( $category_id, 10, 50 );
	if ( ! $items ) {
		return;
	}
	?>
<?php /* START: Section: Travel News Updates */ ?>
	<section class="home-section travel-updates">
		<div class="travel-updates__box">
			<h2 class="section-title"><a href="<?php echo esc_url( ttw_section_category_url( $category_id ) ); ?>"><?php echo esc_html( $title ); ?></a></h2>
			<div class="travel-updates__inner"><button type="button" class="travel-updates__nav travel-updates__nav--prev" data-updates-prev aria-label="<?php esc_attr_e( 'Previous travel updates', 'ttw' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 6-6 6 6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button><div class="travel-updates__viewport"><div class="travel-updates__track" data-updates-track><?php foreach ( $items as $i => $item ) : ?><a class="travel-update-card" href="<?php echo esc_url( $item['url'] ); ?>"><div class="travel-update-card__media"><span class="travel-news-placeholder" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5v-13Zm2 11.5 4-4.5 3 3 4-5 4.5 5V6H6v11Z" fill="currentColor"/></svg></span><?php if ( ! empty( $item['image'] ) ) : ?><img src="<?php echo esc_url( $item['image'] ); ?>"<?php echo ttw_news_image_attributes( $item, '(max-width: 767px) calc(100vw - 64px), 320px' ); ?> alt="" loading="lazy" width="150" height="96" onerror="this.remove();"><?php endif; ?></div><div class="travel-update-card__body"><?php if ( 0 === $i ) : ?><span class="travel-update-card__badge"><?php esc_html_e( 'Top', 'ttw' ); ?></span><?php endif; ?><h3 class="travel-update-card__title"><?php echo esc_html( $item['title'] ); ?></h3><span class="travel-news-time"><?php echo esc_html( $item['time'] ); ?></span></div></a><?php endforeach; ?></div></div><button type="button" class="travel-updates__nav travel-updates__nav--next" data-updates-next aria-label="<?php esc_attr_e( 'Next travel updates', 'ttw' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button></div>
		</div>
	</section>
<?php /* END: Section: Travel News Updates */ ?>
	<?php
}
/* END: Function: Render Travel Updates Section (ttw_render_travel_updates_section) */

/* START: Function: Render Luxury Travel Section (ttw_render_luxury_travel_section) */
function ttw_render_luxury_travel_section( $category_id, $title = '' ) {
	$title = $title ? $title : ttw_build_location_section_title( __( 'Luxury Travel', 'ttw' ) );
	$items = ttw_location_items_or_placeholders( $category_id, 6, 90 );
	if ( ! $items ) {
		return;
	}
	?>
<?php /* START: Section: Luxury Travel */ ?>
	<section class="home-section luxury-travel">
		<div class="luxury-travel__box">
			<h2 class="section-title"><?php echo esc_html( $title ); ?></h2>
			<div class="luxury-travel__header"><p class="luxury-travel__kicker"><?php esc_html_e( 'Curated experiences, exclusive stays and unforgettable journeys.', 'ttw' ); ?></p><a class="luxury-travel__view-all" href="<?php echo esc_url( ttw_get_category_url( $category_id ) ); ?>"><span><?php esc_html_e( 'View all', 'ttw' ); ?></span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div>
			<div class="luxury-travel__rail" data-luxury-rail><button type="button" class="luxury-travel__nav luxury-travel__nav--prev" data-luxury-prev aria-label="<?php esc_attr_e( 'Previous luxury travel', 'ttw' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 6-6 6 6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button><div class="luxury-travel__viewport"><div class="luxury-travel__grid" data-luxury-track><?php foreach ( $items as $item ) : ?><a class="luxury-card" href="<?php echo esc_url( $item['url'] ); ?>"><div class="luxury-card__media"><span class="luxury-card__placeholder" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5v-13Zm2 11.5 4-4.5 3 3 4-5 4.5 5V6H6v11Z" fill="currentColor"/></svg></span><?php if ( ! empty( $item['image'] ) ) : ?><img src="<?php echo esc_url( $item['image'] ); ?>"<?php echo ttw_news_image_attributes( $item, '(max-width: 767px) calc(100vw - 64px), 320px' ); ?> alt="<?php echo esc_attr( $item['title'] ); ?>" loading="lazy" onerror="this.remove();"><?php endif; ?></div><div class="luxury-card__content"><span class="luxury-card__date"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2"/><path d="M12 7v5l3 2" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg><?php echo esc_html( $item['time'] ); ?></span><h3><?php echo esc_html( $item['title'] ); ?></h3><span class="luxury-card__arrow" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 12h14m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></div></a><?php endforeach; ?></div></div><button type="button" class="luxury-travel__nav luxury-travel__nav--next" data-luxury-next aria-label="<?php esc_attr_e( 'Next luxury travel', 'ttw' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button></div>
		</div>
	</section>
<?php /* END: Section: Luxury Travel */ ?>
	<?php
}
/* END: Function: Render Luxury Travel Section (ttw_render_luxury_travel_section) */

/* START: Function: News Placeholder Items (ttw_news_placeholder_items) */
/**
 * Compatibility for older templates: never invent news when a category is empty.
 */
function ttw_news_placeholder_items( $count, $offset = 0 ) {
	return array();
}
/* END: Function: News Placeholder Items (ttw_news_placeholder_items) */

/* START: Function: Ad Slot (ttw_ad_slot) */
/**
 * A slot for a third-party ad rotation shortcode (e.g. AdRotate). Prints
 * nothing at all — no wrapper, no reserved space — until a real
 * shortcode is passed in, so empty ad zones never show a blank gap.
 * Once ads are wired up, pass e.g. ttw_ad_slot( 'home-top', '[adrotate group="1"]' ).
 */
function ttw_ad_slot( $position, $shortcode = '' ) {
	$shortcode = apply_filters( 'ttw_multilingual_ad_shortcode', $shortcode, $position );
	$content = $shortcode ? trim( do_shortcode( $shortcode ) ) : '';
	if ( '' === $content || ( $content === $shortcode && preg_match( '/^\s*\[[\w-]+(?:\s[^\]]*)?\]\s*$/', $shortcode ) ) ) {
		return;
	}
	// Configure each active slot's maximum creative height before enabling its ads.
	$sizes = (array) apply_filters( 'ttw_ad_slot_sizes', array(), $position );
	$style = sprintf(
		'--ttw-ad-height:%dpx;--ttw-ad-height-mobile:%dpx',
		absint( $sizes['desktop_height'] ?? 0 ),
		absint( $sizes['mobile_height'] ?? 0 )
	);
	printf(
		'<div class="ad-banner ad-banner--%s" style="%s">%s</div>',
		esc_attr( $position ),
		esc_attr( $style ),
		$content // phpcs:ignore WordPress.Security.EscapeOutput -- third-party ad network markup, not user input.
	);
}
/* END: Function: Ad Slot (ttw_ad_slot) */

/* START: Function: Get Default Geo News Data (ttw_get_default_geo_news_data) */
/**
 * Locations must come from the location plugin, not fabricated fallback links.
 */
function ttw_get_default_geo_news_data() {
	return array( 'continents' => array(), 'countries' => array(), 'cities' => array() );
}
/* END: Function: Get Default Geo News Data (ttw_get_default_geo_news_data) */
/* START: Function: Render Geo News Section (ttw_render_geo_news_section) */
function ttw_render_geo_news_section( $continents, $countries, $cities ) {
	$continents = is_array( $continents ) ? array_values( $continents ) : array();
	$countries  = is_array( $countries ) ? array_values( $countries ) : array();
	$cities     = is_array( $cities ) ? array_values( $cities ) : array();
	/* START: Section: Geography Default Selection */
	$geo_continent = '';
	$geo_country = '';
	foreach ( $continents as $geo_item ) {
		if ( in_array( sanitize_title( $geo_item['name'] ), array( 'america', 'americas' ), true ) ) {
			$geo_continent = sanitize_title( $geo_item['name'] );
			break;
		}
	}
	if ( ! is_front_page() && function_exists( 'mlp_get_linked_entry' ) && function_exists( 'mlp_get_parent_cpt_id' ) ) {
		$geo_entry = mlp_get_linked_entry( get_queried_object_id() );
		if ( ! $geo_entry && in_array( get_post_type( get_queried_object_id() ), array( 'mlp_continent', 'mlp_country' ), true ) ) {
			$geo_entry = get_queried_object_id();
		}
		if ( 'mlp_country' === get_post_type( $geo_entry ) ) {
			$geo_country = sanitize_title( get_the_title( $geo_entry ) );
			$geo_entry = mlp_get_parent_cpt_id( $geo_entry );
		}
		if ( $geo_entry && 'mlp_continent' === get_post_type( $geo_entry ) ) {
			$geo_continent = sanitize_title( get_the_title( $geo_entry ) );
		}
	}
	/* END: Section: Geography Default Selection */

	if ( empty( $continents ) && empty( $countries ) && empty( $cities ) ) {
		return;
	}
	?>
<?php /* START: Section: Regional, Country And City News */ ?>
	<section class="home-section geo-news" aria-labelledby="geo-news-title" data-geo-default-continent="<?php echo esc_attr( $geo_continent ); ?>" data-geo-default-country="<?php echo esc_attr( $geo_country ); ?>">
		<div class="geo-news__box">
			<div class="geo-news__header">
				<div>
					<h2 class="section-title" id="geo-news-title"><?php esc_html_e( 'Continent News', 'ttw' ); ?></h2>
					<p class="geo-news__kicker"><?php esc_html_e( 'Explore travel updates by continent, country and city.', 'ttw' ); ?></p>
				</div>
				<label class="screen-reader-text" for="geo-continent-select"><?php esc_html_e( 'Choose continent', 'ttw' ); ?></label>
				<div class="geo-news__select-wrap">
					<span class="geo-news__select-title"><?php esc_html_e( 'All Continent', 'ttw' ); ?></span>
					<select id="geo-continent-select" class="geo-news__select" data-geo-continent-select>
						<option value=""><?php esc_html_e( 'Select Continent', 'ttw' ); ?></option>
						<?php foreach ( $continents as $ttw_geo_item ) : ?>
							<option value="<?php echo esc_url( $ttw_geo_item['url'] ); ?>"><?php echo esc_html( $ttw_geo_item['name'] ); ?></option>
						<?php endforeach; ?>
					</select>
					<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</div>
			</div>

			<div class="geo-continent-rail" data-geo-continent-rail>
				<button type="button" class="geo-continent-rail__nav geo-continent-rail__nav--prev" data-geo-continent-prev aria-label="<?php esc_attr_e( 'Previous continent news', 'ttw' ); ?>">
					<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 6-6 6 6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</button>

				<div class="geo-continent-rail__viewport">
					<div class="geo-continent-rail__track" data-geo-continent-track>
						<?php foreach ( $continents as $ttw_geo_item ) : ?>
							<a class="geo-continent-card geo-continent-card--<?php echo esc_attr( $ttw_geo_item['accent'] ); ?>" href="<?php echo esc_url( $ttw_geo_item['url'] ); ?>">
								<span class="geo-continent-card__placeholder" aria-hidden="true"></span>
								<?php if ( ! empty( $ttw_geo_item['image'] ) ) : ?>
									<img src="<?php echo esc_url( $ttw_geo_item['image'] ); ?>"<?php echo ttw_news_image_attributes( $ttw_geo_item, '(max-width: 767px) 86vw, 360px' ); ?> alt="<?php echo esc_attr( $ttw_geo_item['name'] ); ?>" loading="lazy" onerror="this.remove();">
								<?php endif; ?>
								<span class="geo-continent-card__name"><?php echo esc_html( $ttw_geo_item['name'] ); ?></span>
							</a>
						<?php endforeach; ?>
					</div>
				</div>

				<button type="button" class="geo-continent-rail__nav geo-continent-rail__nav--next" data-geo-continent-next aria-label="<?php esc_attr_e( 'Next continent news', 'ttw' ); ?>">
					<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</button>
			</div>

			<div class="geo-news__steps" aria-label="<?php esc_attr_e( 'Geography news levels', 'ttw' ); ?>">
				<span class="geo-news__step is-active"><?php esc_html_e( 'Continent', 'ttw' ); ?></span>
				<span class="geo-news__step"><?php esc_html_e( 'Country', 'ttw' ); ?></span>
				<span class="geo-news__step"><?php esc_html_e( 'City', 'ttw' ); ?></span>
			</div>

			<div class="geo-subnews-grid">
				<div class="geo-subnews-panel">
					<h2 class="geo-subnews-panel__title"><?php esc_html_e( 'Country News', 'ttw' ); ?></h2>
					<div class="geo-subnews-panel__header">
						<label class="screen-reader-text" for="geo-country-continent-select"><?php esc_html_e( 'Filter country news by continent', 'ttw' ); ?></label>
						<div class="geo-news__select-wrap geo-news__select-wrap--compact">
							<select id="geo-country-continent-select" class="geo-news__select" data-geo-filter="country" data-geo-filter-type="continent">
								<option value=""><?php esc_html_e( 'Select Continent', 'ttw' ); ?></option>
								<?php foreach ( $continents as $ttw_geo_item ) : ?>
									<option value="<?php echo esc_attr( sanitize_title( $ttw_geo_item['name'] ) ); ?>"><?php echo esc_html( $ttw_geo_item['name'] ); ?></option>
								<?php endforeach; ?>
							</select>
							<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</div>
					</div>
					<div class="geo-subnews-rail" data-geo-rail>
						<button type="button" class="geo-subnews-rail__nav geo-subnews-rail__nav--prev" data-geo-prev aria-label="<?php esc_attr_e( 'Previous country news', 'ttw' ); ?>">
							<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 6-6 6 6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</button>
						<div class="geo-subnews-rail__viewport">
							<div class="geo-subnews-rail__track" data-geo-track>
								<?php foreach ( $countries as $ttw_geo_item ) : ?>
									<a class="geo-mini-card geo-mini-card--<?php echo esc_attr( $ttw_geo_item['accent'] ); ?>" href="<?php echo esc_url( $ttw_geo_item['url'] ); ?>" data-geo-card="country" data-continent="<?php echo esc_attr( $ttw_geo_item['continent'] ); ?>">
										<span class="geo-mini-card__placeholder" aria-hidden="true"></span>
										<?php if ( ! empty( $ttw_geo_item['image'] ) ) : ?>
											<img src="<?php echo esc_url( $ttw_geo_item['image'] ); ?>"<?php echo ttw_news_image_attributes( $ttw_geo_item, '(max-width: 767px) calc(42vw - 38px), 160px' ); ?> alt="<?php echo esc_attr( $ttw_geo_item['name'] ); ?>" loading="lazy" onerror="this.remove();">
										<?php endif; ?>
										<span><?php echo esc_html( $ttw_geo_item['name'] ); ?></span>
									</a>
								<?php endforeach; ?>
							</div>
						</div>
						<button type="button" class="geo-subnews-rail__nav geo-subnews-rail__nav--next" data-geo-next aria-label="<?php esc_attr_e( 'Next country news', 'ttw' ); ?>">
							<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</button>
					</div>
				</div>

				<div class="geo-subnews-panel">
					<h2 class="geo-subnews-panel__title"><?php esc_html_e( 'City News', 'ttw' ); ?></h2>
					<div class="geo-subnews-panel__header">
						<div class="geo-subnews-panel__filters">
							<label class="screen-reader-text" for="geo-city-continent-select"><?php esc_html_e( 'Filter city news by continent', 'ttw' ); ?></label>
							<div class="geo-news__select-wrap geo-news__select-wrap--compact">
								<select id="geo-city-continent-select" class="geo-news__select" data-geo-filter="city" data-geo-filter-type="continent">
									<option value=""><?php esc_html_e( 'Select Continent', 'ttw' ); ?></option>
									<?php foreach ( $continents as $ttw_geo_item ) : ?>
										<option value="<?php echo esc_attr( sanitize_title( $ttw_geo_item['name'] ) ); ?>"><?php echo esc_html( $ttw_geo_item['name'] ); ?></option>
									<?php endforeach; ?>
								</select>
								<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
							</div>
							<label class="screen-reader-text" for="geo-city-country-select"><?php esc_html_e( 'Filter city news by country', 'ttw' ); ?></label>
							<div class="geo-news__select-wrap geo-news__select-wrap--compact">
								<select id="geo-city-country-select" class="geo-news__select" data-geo-filter="city" data-geo-filter-type="country">
									<option value=""><?php esc_html_e( 'Select Country', 'ttw' ); ?></option>
									<?php foreach ( $countries as $ttw_geo_item ) : ?>
										<option value="<?php echo esc_attr( sanitize_title( $ttw_geo_item['name'] ) ); ?>" data-continent="<?php echo esc_attr( $ttw_geo_item['continent'] ); ?>"><?php echo esc_html( $ttw_geo_item['name'] ); ?></option>
									<?php endforeach; ?>
								</select>
								<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
							</div>
						</div>
					</div>
					<div class="geo-subnews-rail" data-geo-rail>
						<button type="button" class="geo-subnews-rail__nav geo-subnews-rail__nav--prev" data-geo-prev aria-label="<?php esc_attr_e( 'Previous city news', 'ttw' ); ?>">
							<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 6-6 6 6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</button>
						<div class="geo-subnews-rail__viewport">
							<div class="geo-subnews-rail__track" data-geo-track>
								<?php foreach ( $cities as $ttw_geo_item ) : ?>
									<a class="geo-mini-card geo-mini-card--<?php echo esc_attr( $ttw_geo_item['accent'] ); ?>" href="<?php echo esc_url( $ttw_geo_item['url'] ); ?>" data-geo-card="city" data-continent="<?php echo esc_attr( $ttw_geo_item['continent'] ); ?>" data-country="<?php echo esc_attr( $ttw_geo_item['country'] ); ?>">
										<span class="geo-mini-card__placeholder" aria-hidden="true"></span>
										<?php if ( ! empty( $ttw_geo_item['image'] ) ) : ?>
											<img src="<?php echo esc_url( $ttw_geo_item['image'] ); ?>"<?php echo ttw_news_image_attributes( $ttw_geo_item, '(max-width: 767px) calc(42vw - 38px), 160px' ); ?> alt="<?php echo esc_attr( $ttw_geo_item['name'] ); ?>" loading="lazy" onerror="this.remove();">
										<?php endif; ?>
										<span><?php echo esc_html( $ttw_geo_item['name'] ); ?></span>
									</a>
								<?php endforeach; ?>
							</div>
						</div>
						<button type="button" class="geo-subnews-rail__nav geo-subnews-rail__nav--next" data-geo-next aria-label="<?php esc_attr_e( 'Next city news', 'ttw' ); ?>">
							<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</button>
					</div>
				</div>
			</div>
		</div>
	</section>
<?php /* END: Section: Regional, Country And City News */ ?>
	<?php
}
/* END: Function: Render Geo News Section (ttw_render_geo_news_section) */

/* START: Section: Migrated Previous-Site Functions */

/* START: Section: Hide Feedify Controls From Authors */
function ttw_legacy_hide_feedify_box() {
	$user = wp_get_current_user();
	if ( in_array( 'author', (array) $user->roles, true ) && ! current_user_can( 'edit_others_posts' ) ) {
		remove_meta_box( 'feedify-meta-box-id', 'post', 'side' );
	}
}
add_action( 'add_meta_boxes', 'ttw_legacy_hide_feedify_box', 999 );
/* END: Section: Hide Feedify Controls From Authors */

/* START: Section: Image Upload Size And Minimum Width */
function ttw_legacy_image_upload_checks( $file ) {
	if ( ! empty( $file['error'] ) ) return $file;
	$path = isset( $file['tmp_name'] ) ? $file['tmp_name'] : '';
	$info = $path && is_file( $path ) ? wp_getimagesize( $path ) : false;
	$is_image = $info || ( isset( $file['type'] ) && str_starts_with( $file['type'], 'image/' ) );
	// Preserve the original calculation: 400 * 400 * 3 = 480,000 bytes, not 3 MB.
	if ( $is_image && isset( $file['size'] ) && (int) $file['size'] > 480000 ) {
		$file['error'] = __( 'Image files must not exceed 480,000 bytes (about 469 KB).', 'ttw' );
		return $file;
	}
	$minimum = absint( get_option( 'ttw_minimum_image_width', 1200 ) );
	if ( $info && $minimum > 0 && $info[0] < $minimum ) {
		$file['error'] = sprintf( __( 'Image upload failed. Minimum required width is %1$dpx. Your image is %2$dpx wide.', 'ttw' ), $minimum, $info[0] );
	}
	return $file;
}
add_filter( 'wp_handle_upload_prefilter', 'ttw_legacy_image_upload_checks' );

function ttw_legacy_register_image_width_setting() {
	register_setting( 'media', 'ttw_minimum_image_width', array( 'type' => 'integer', 'sanitize_callback' => 'absint', 'default' => 1200 ) );
	add_settings_field( 'ttw_minimum_image_width', __( 'Minimum Upload Image Width', 'ttw' ), 'ttw_legacy_image_width_field', 'media' );
}
add_action( 'admin_init', 'ttw_legacy_register_image_width_setting' );

function ttw_legacy_image_width_field() {
	echo '<input type="number" id="ttw_minimum_image_width" name="ttw_minimum_image_width" value="' . esc_attr( get_option( 'ttw_minimum_image_width', 1200 ) ) . '" min="0" class="small-text"> px';
	echo '<p class="description">' . esc_html__( 'Raster images smaller than this width cannot be uploaded. Set 0 to disable the width check.', 'ttw' ) . '</p>';
}
/* END: Section: Image Upload Size And Minimum Width */

/* START: Section: Password Reset Policy */
function ttw_legacy_disable_password_reset( $allowed, $user_id ) {
	return apply_filters( 'ttw_legacy_allow_password_reset', false, $user_id );
}
add_filter( 'allow_password_reset', 'ttw_legacy_disable_password_reset', 10, 2 );
/* END: Section: Password Reset Policy */

/* START: Section: Frontend jQuery Loading */
function ttw_legacy_jquery_loading( $scripts ) {
	if ( is_admin() ) return;
	if ( isset( $scripts->registered['jquery'] ) ) {
		$scripts->registered['jquery']->deps = array_values( array_diff( $scripts->registered['jquery']->deps, array( 'jquery-migrate' ) ) );
	}
	// WordPress can keep jQuery blocking when a registered dependent needs it.
	if ( isset( $scripts->registered['jquery-core'] ) ) $scripts->add_data( 'jquery-core', 'strategy', 'defer' );
}
add_action( 'wp_default_scripts', 'ttw_legacy_jquery_loading', 20 );
/* END: Section: Frontend jQuery Loading */

/* START: Section: SVG Upload Policy */
function ttw_legacy_svg_mimes( $mimes ) {
	unset( $mimes['svgz'] );
	// A maintained SVG sanitization plugin must own parsing and sanitization.
	if ( current_user_can( 'manage_options' ) && class_exists( 'Safe_SVG' ) ) {
		$mimes['svg'] = 'image/svg+xml';
	} else {
		unset( $mimes['svg'], $mimes['svgz'] );
	}
	return $mimes;
}
add_filter( 'upload_mimes', 'ttw_legacy_svg_mimes', 100 );
/* END: Section: SVG Upload Policy */

/* START: Section: FlightAware Search And Flight Board */
function ttw_legacy_flightaware_assets() {
	if ( is_page_template( 'template-flighttracker.php' ) || ( is_singular() && has_shortcode( (string) get_post_field( 'post_content', get_queried_object_id() ), 'flightaware' ) ) ) {
		wp_enqueue_style( 'ttw-flightaware', TTW_URI . '/assets/css/flightaware.css', array(), ttw_asset_version( '/assets/css/flightaware.css' ) );
	}
}
add_action( 'wp_enqueue_scripts', 'ttw_legacy_flightaware_assets' );

function ttw_legacy_flightaware_request( $ident, $max_pages ) {
	if ( ! is_string( $ident ) || ! preg_match( '/^[A-Z0-9][A-Z0-9-]{0,15}$/', $ident ) ) return new WP_Error( 'invalid_ident', __( 'Please enter a valid flight number.', 'ttw' ) );
	$max_pages = min( 5, max( 1, absint( $max_pages ) ) );
	$key = defined( 'TTW_FLIGHTAWARE_API_KEY' ) ? TTW_FLIGHTAWARE_API_KEY : getenv( 'TTW_FLIGHTAWARE_API_KEY' );
	/* START: FlightAware Theme API Key */
	// Server-side fallback. Replace this previously shared key before production deployment.
	if ( ! is_string( $key ) || '' === trim( $key ) ) {
		$key = 'rIxWPBT2mo1AQLGGoo6fVKaWekwGnTMG';
	}
	/* END: FlightAware Theme API Key */
	if ( ! is_string( $key ) || '' === trim( $key ) ) return new WP_Error( 'not_configured', __( 'Flight tracking is temporarily unavailable.', 'ttw' ) );
	$cache_key = 'ttw_flight_' . md5( $ident . ':' . $max_pages . ':' . hash( 'sha256', $key ) );
	$cached = get_transient( $cache_key );
	if ( false !== $cached ) return $cached;
	$response = wp_remote_get( 'https://aeroapi.flightaware.com/aeroapi/flights/' . rawurlencode( $ident ) . '?max_pages=' . absint( $max_pages ), array(
		'timeout' => 8, 'redirection' => 0, 'limit_response_size' => 524288,
		'headers' => array( 'x-apikey' => trim( $key ), 'Accept' => 'application/json' ),
	) );
	if ( is_wp_error( $response ) ) return new WP_Error( 'connection_failed', __( 'Flight data could not be loaded. Please try again later.', 'ttw' ) );
	$status = (int) wp_remote_retrieve_response_code( $response );
	if ( 200 !== $status ) return new WP_Error( 'request_failed', __( 'Flight data could not be loaded. Please try again later.', 'ttw' ), array( 'http_status' => $status ) );
	$data = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( ! is_array( $data ) || ! isset( $data['flights'] ) || ! is_array( $data['flights'] ) ) return new WP_Error( 'invalid_response', __( 'Flight data could not be loaded. Please try again later.', 'ttw' ) );
	$flights = array_values( array_filter( $data['flights'], 'is_array' ) );
	set_transient( $cache_key, $flights, 5 * MINUTE_IN_SECONDS );
	return $flights;
}

function ttw_legacy_flight_time( $value ) {
	$timestamp = is_string( $value ) && $value !== '' ? strtotime( $value ) : false;
	return false === $timestamp ? '-' : gmdate( 'H:i', $timestamp );
}

function ttw_legacy_flightaware_shortcode( $attributes ) {
	$attributes = shortcode_atts( array( 'ident' => '', 'max_pages' => 2 ), $attributes, 'flightaware' );
	$ident = is_scalar( $attributes['ident'] ) ? strtoupper( trim( (string) $attributes['ident'] ) ) : '';
	if ( '' === $ident ) $ident = 'AAL1527';
	$error = '';
	if ( isset( $_POST['flight_ident'] ) ) {
		$nonce = isset( $_POST['ttw_flight_nonce'] ) && is_string( $_POST['ttw_flight_nonce'] ) ? wp_unslash( $_POST['ttw_flight_nonce'] ) : '';
		if ( ! wp_verify_nonce( $nonce, 'ttw_flight_search' ) ) {
			$error = __( 'Please refresh this page and try the flight search again.', 'ttw' );
		} else {
			$ident = is_string( $_POST['flight_ident'] ) ? strtoupper( trim( sanitize_text_field( wp_unslash( $_POST['flight_ident'] ) ) ) ) : '';
		}
	}
	if ( ! preg_match( '/^[A-Z0-9][A-Z0-9-]{0,15}$/', $ident ) ) $error = __( 'Please enter a valid flight number.', 'ttw' );
	$flights = $error ? array() : ttw_legacy_flightaware_request( $ident, min( 5, max( 1, absint( $attributes['max_pages'] ) ) ) );
	if ( is_wp_error( $flights ) ) {
		$error = $flights->get_error_message();
		if ( current_user_can( 'manage_options' ) ) {
			// Never expose credentials or the provider's raw response in diagnostics.
			$details = array(
				'not_configured' => 'Administrator: No API key is configured in the running theme. Check the active theme functions.php and clear the server cache.',
				'connection_failed' => 'Administrator: The server could not connect to FlightAware. Check outbound HTTPS access, SSL certificates and request timeouts with your host.',
				'invalid_response' => 'Administrator: FlightAware returned an unexpected response format.',
			);
			$code = $flights->get_error_code();
			if ( isset( $details[ $code ] ) ) $error .= ' ' . $details[ $code ];
			if ( 'request_failed' === $code ) {
				$data = $flights->get_error_data();
				$error .= ' Administrator: FlightAware returned HTTP ' . absint( $data['http_status'] ?? 0 ) . '. Check the API key, account access and usage limits in FlightAware.';
			}
		}
		$flights = array();
	}
	$input_id = wp_unique_id( 'ttw-flight-ident-' );
	ob_start();
	if ( ! wp_style_is( 'ttw-flightaware', 'done' ) ) {
		wp_enqueue_style( 'ttw-flightaware', TTW_URI . '/assets/css/flightaware.css', array(), ttw_asset_version( '/assets/css/flightaware.css' ) );
		wp_print_styles( 'ttw-flightaware' );
	}
	?>
	<form method="post" class="flightaware-search">
		<?php wp_nonce_field( 'ttw_flight_search', 'ttw_flight_nonce', false ); ?>
		<label class="screen-reader-text" for="<?php echo esc_attr( $input_id ); ?>"><?php esc_html_e( 'Flight number', 'ttw' ); ?></label>
		<input id="<?php echo esc_attr( $input_id ); ?>" type="text" name="flight_ident" maxlength="16" placeholder="Enter Flight Number (e.g. SWA45)" value="<?php echo esc_attr( $ident ); ?>" required>
		<input type="submit" value="<?php esc_attr_e( 'Search Flight', 'ttw' ); ?>">
	</form>
	<?php if ( $error ) : ?>
		<p role="status"><?php echo esc_html( $error ); ?></p>
	<?php elseif ( ! $flights ) : ?>
		<p><?php esc_html_e( 'No flight data found.', 'ttw' ); ?></p>
	<?php else : ?>
		<div class="flightaware-scroll"><table class="flightaware-board">
			<thead><tr><th scope="col">Flight</th><th scope="col">Status</th><th scope="col">Departure (UTC)</th><th scope="col">Arrival (UTC)</th><th scope="col">Origin</th><th scope="col">Destination</th></tr></thead>
			<tbody><?php foreach ( $flights as $flight ) : ?>
				<tr>
					<td><?php echo esc_html( is_scalar( $flight['ident'] ?? null ) ? $flight['ident'] : '-' ); ?></td>
					<td><?php echo esc_html( is_scalar( $flight['status'] ?? null ) ? $flight['status'] : '-' ); ?></td>
					<td><?php echo esc_html( ttw_legacy_flight_time( $flight['scheduled_out'] ?? '' ) ); ?></td>
					<td><?php echo esc_html( ttw_legacy_flight_time( $flight['scheduled_in'] ?? '' ) ); ?></td>
					<td><?php echo esc_html( is_scalar( $flight['origin']['code'] ?? null ) ? $flight['origin']['code'] : '-' ); ?></td>
					<td><?php echo esc_html( is_scalar( $flight['destination']['code'] ?? null ) ? $flight['destination']['code'] : '-' ); ?></td>
				</tr>
			<?php endforeach; ?></tbody>
		</table></div>
	<?php endif;
	return ob_get_clean();
}
add_shortcode( 'flightaware', 'ttw_legacy_flightaware_shortcode' );
/* END: Section: FlightAware Search And Flight Board */

/* START: Section: Heartbeat Interval */
function ttw_legacy_heartbeat_settings( $settings ) {
	$settings['interval'] = 120; // Two minutes, matching the supplied numeric value.
	return $settings;
}
add_filter( 'heartbeat_settings', 'ttw_legacy_heartbeat_settings' );
/* END: Section: Heartbeat Interval */

/* START: Section: Maximum Five Tags And Categories */
function ttw_legacy_limit_post_terms( $post_id, $taxonomy = '' ) {
	static $running = array();
	if ( 'post' !== get_post_type( $post_id ) || wp_is_post_revision( $post_id ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) ) return;
	$taxonomies = $taxonomy ? array( $taxonomy ) : array( 'post_tag', 'category' );
	foreach ( $taxonomies as $tax ) {
		if ( ! in_array( $tax, array( 'post_tag', 'category' ), true ) || ! empty( $running[ $post_id . ':' . $tax ] ) ) continue;
		$terms = 'post_tag' === $tax ? wp_get_post_tags( $post_id, array( 'fields' => 'ids' ) ) : wp_get_post_categories( $post_id );
		if ( is_wp_error( $terms ) || count( $terms ) <= 5 ) continue;
		$running[ $post_id . ':' . $tax ] = true;
		try {
			$result = wp_set_object_terms( $post_id, array_map( 'intval', array_slice( $terms, 0, 5 ) ), $tax, false );
			if ( ! is_wp_error( $result ) && get_current_user_id() ) {
				$key = 'ttw_term_limit_' . get_current_user_id();
				$notices = (array) get_transient( $key );
				$notices[ $tax ] = true;
				set_transient( $key, $notices, 5 * MINUTE_IN_SECONDS );
			}
		} finally {
			unset( $running[ $post_id . ':' . $tax ] );
		}
	}
}

function ttw_legacy_terms_assigned( $object_id, $terms, $tt_ids, $taxonomy ) {
	ttw_legacy_limit_post_terms( $object_id, $taxonomy );
}
add_action( 'set_object_terms', 'ttw_legacy_terms_assigned', 20, 4 );
add_action( 'wp_after_insert_post', 'ttw_legacy_limit_post_terms', 20, 1 );

function ttw_legacy_term_limit_notice() {
	$key = 'ttw_term_limit_' . get_current_user_id();
	$notices = get_transient( $key );
	if ( ! $notices ) return;
	delete_transient( $key );
	foreach ( array( 'post_tag' => 'tags', 'category' => 'categories' ) as $tax => $label ) {
		if ( ! empty( $notices[ $tax ] ) ) echo '<div class="notice notice-warning is-dismissible"><p>' . esc_html( sprintf( 'Maximum 5 %s allowed per post. Extra terms were removed automatically.', $label ) ) . '</p></div>';
	}
}
add_action( 'admin_notices', 'ttw_legacy_term_limit_notice' );
/* END: Section: Maximum Five Tags And Categories */

/* START: Section: Subscriber Dashboard Access */
function ttw_legacy_redirect_subscriber() {
	global $pagenow;
	if ( ! is_admin() || wp_doing_ajax() || 'admin-post.php' === $pagenow || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) return;
	$user = wp_get_current_user();
	if ( in_array( 'subscriber', (array) $user->roles, true ) && ! current_user_can( 'edit_posts' ) && ! current_user_can( 'manage_options' ) ) {
		wp_safe_redirect( home_url( '/' ) );
		exit;
	}
}
add_action( 'admin_init', 'ttw_legacy_redirect_subscriber' );
/* END: Section: Subscriber Dashboard Access */

/* START: Section: Author Ownership Permissions */
function ttw_legacy_author_post_access( $caps, $cap, $user_id, $args ) {
	if ( ! in_array( $cap, array( 'edit_post', 'delete_post' ), true ) || empty( $args[0] ) ) return $caps;
	$user = get_userdata( $user_id );
	$post = get_post( $args[0] );
	if ( ! $user || ! $post || 'post' !== $post->post_type ) return $caps;
	$roles = (array) $user->roles;
	if ( in_array( 'author', $roles, true ) && ! array_intersect( array( 'administrator', 'editor' ), $roles ) && (int) $post->post_author !== (int) $user_id ) return array( 'do_not_allow' );
	return $caps;
}
add_filter( 'map_meta_cap', 'ttw_legacy_author_post_access', 10, 4 );
/* END: Section: Author Ownership Permissions */

/* START: Section: Existing Subscriber Table Synchronization */
function ttw_legacy_sync_subscriber( $user_id ) {
	global $wpdb;
	$user = get_userdata( $user_id );
	if ( ! $user || ! in_array( 'subscriber', (array) $user->roles, true ) ) return;
	$table = apply_filters( 'ttw_legacy_subscriber_table', 'ttw_usersubscriber' );
	if ( ! is_string( $table ) || ! preg_match( '/^[A-Za-z0-9_]+$/', $table ) ) return;
	// Reuse the existing legacy table; do not guess or create an authentication schema.
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table ) ) ) !== $table ) return;
	$data = array();
	foreach ( array( 'user_login', 'user_pass', 'user_nicename', 'user_email', 'user_url', 'user_registered', 'user_status', 'display_name' ) as $key ) $data[ $key ] = $user->$key;
	$data['user_id'] = $user->ID;
	$columns = $wpdb->get_col( "DESCRIBE `{$table}`", 0 );
	if ( array_diff( array_keys( $data ), $columns ) ) return;
	$exists = $wpdb->get_var( $wpdb->prepare( "SELECT user_id FROM `{$table}` WHERE user_id = %d LIMIT 1", $user_id ) );
	if ( $exists ) $wpdb->update( $table, $data, array( 'user_id' => $user_id ) );
	else $wpdb->insert( $table, $data );
}
add_action( 'user_register', 'ttw_legacy_sync_subscriber' );
add_action( 'profile_update', 'ttw_legacy_sync_subscriber' );
add_action( 'set_user_role', 'ttw_legacy_sync_subscriber' );
/* END: Section: Existing Subscriber Table Synchronization */

/* START: Section: Turnstile REST Compatibility */
function ttw_legacy_turnstile_rest() {
	remove_action( 'wp_head', 'cf_turnstile_script' );
}
add_action( 'rest_api_init', 'ttw_legacy_turnstile_rest' );
/* END: Section: Turnstile REST Compatibility */

/* START: Section: Private First-Ten-Minute Visitor Log */
function ttw_legacy_private_log_directory() {
	if ( ! defined( 'TTW_VISITOR_LOG_DIR' ) || ! is_string( TTW_VISITOR_LOG_DIR ) ) return false;
	$directory = realpath( TTW_VISITOR_LOG_DIR );
	if ( ! $directory || ! is_dir( $directory ) || ! is_writable( $directory ) ) return false;
	$directory = trailingslashit( wp_normalize_path( $directory ) );
	foreach ( array( ABSPATH, $_SERVER['DOCUMENT_ROOT'] ?? '' ) as $public_root ) {
		if ( ! $public_root || ! realpath( $public_root ) ) continue;
		$public_root = trailingslashit( wp_normalize_path( realpath( $public_root ) ) );
		if ( str_starts_with( strtolower( $directory ), strtolower( $public_root ) ) ) return false;
	}
	return $directory;
}

function ttw_legacy_track_early_visitors() {
	if ( ! is_singular( 'post' ) || is_preview() ) return;
	$post = get_queried_object();
	if ( ! $post instanceof WP_Post || 'publish' !== $post->post_status ) return;
	$age = time() - (int) get_post_time( 'U', true, $post );
	if ( $age < 0 || $age > 600 ) return;
	$directory = ttw_legacy_private_log_directory();
	if ( ! $directory ) return;
	$ip = filter_var( $_SERVER['REMOTE_ADDR'] ?? '', FILTER_VALIDATE_IP );
	if ( ! $ip ) return;
	$agent = isset( $_SERVER['HTTP_USER_AGENT'] ) && is_string( $_SERVER['HTTP_USER_AGENT'] ) ? substr( $_SERVER['HTTP_USER_AGENT'], 0, 1024 ) : '';
	$device = preg_match( '/tablet|ipad/i', $agent ) ? 'Tablet' : ( preg_match( '/mobile/i', $agent ) ? 'Mobile' : 'Desktop' );
	$entry = array( 'time' => current_time( 'mysql' ), 'ip' => $ip, 'country' => sanitize_text_field( apply_filters( 'ttw_legacy_visitor_country', 'Unknown', $ip ) ), 'device' => $device, 'bot' => preg_match( '/bot|crawl|spider|slurp|curl|python/i', $agent ) ? 'Bot' : 'Human', 'url' => get_permalink( $post ) );
	$file = $directory . 'ttw-visitors-' . gmdate( 'Y-m-d' ) . '.jsonl';
	if ( is_link( $file ) || ( file_exists( $file ) && filesize( $file ) >= 10 * MB_IN_BYTES ) ) return;
	$written = file_put_contents( $file, wp_json_encode( $entry ) . "\n", FILE_APPEND | LOCK_EX );
	if ( false !== $written ) chmod( $file, 0600 );
}
add_action( 'wp', 'ttw_legacy_track_early_visitors' );
/* END: Section: Private First-Ten-Minute Visitor Log */

/* START: Section: TTW Login Page Branding */
function ttw_legacy_login_assets() {
	$logo = ttw_multilingual_logo();
	?>
	<style>
		body.login { background: #fff; }
		body.login #login { box-sizing: border-box; width: 360px; max-width: calc(100% - 32px); padding: 30px 28px 24px; margin-top: 20px; background: #fff; border: 1px solid #e6e6e6; border-radius: 10px; box-shadow: 0 8px 24px rgba(0,0,0,.06); }
		body.login #login h1 { display: block; margin-bottom: 12px; }
		body.login #login h1 a { background-image: url('<?php echo esc_url( $logo ); ?>'); background-size: contain; background-repeat: no-repeat; background-position: center; width: 240px; max-width: 100%; height: 90px; margin: 0 auto 20px; padding: 0; border-radius: 0; }
		#loginform { box-shadow: none; border: none; padding: 0; }
		#loginform label { position: absolute; width: 1px; height: 1px; padding: 0; overflow: hidden; clip-path: inset(50%); white-space: nowrap; }
		#loginform .input { box-sizing: border-box; border-radius: 8px; border: 1px solid #d0d0d0; height: 48px; font-size: 16px; box-shadow: none; padding: 0 14px; }
		#loginform .forgetmenot, #login #backtoblog { display: none; }
		#loginform .submit .button-primary { width: 100%; height: 50px; border-radius: 8px; background: #0b0b0b; border-color: #0b0b0b; box-shadow: none; text-shadow: none; font-weight: 600; font-size: 16px; margin-top: 10px; }
		#loginform .submit .button-primary:hover, #loginform .submit .button-primary:focus { background: #1a1a1a; border-color: #1a1a1a; }
		#nav { margin: 18px 0 0; text-align: center; padding-left: 0; }
		.ttw-login-header { text-align: center; margin-bottom: 16px; }
		.ttw-login-header h2 { margin: 0 0 4px; font-size: 24px; font-weight: 700; color: #1a1a1a; }
		.ttw-divider { display: flex; align-items: center; gap: 10px; color: #666; font-size: 14px; margin: 18px 0 12px; }
		.ttw-divider::before, .ttw-divider::after { content: ''; flex: 1; height: 1px; background: #dcdcdc; }
		.ttw-terms { font-size: 12px; color: #333; line-height: 1.6; margin-top: 10px; }
		.ttw-terms a { color: #0b0b0b; font-weight: 600; }
		.ttw-social-login { margin: 10px 0; }
	</style>
	<?php
	$social = shortcode_exists( 'nextend_social_login_register_flow' ) ? do_shortcode( '[nextend_social_login_register_flow]' ) : '';
	$privacy = get_privacy_policy_url() ?: home_url( '/privacy-policy/' );
	?>
	<script>
	document.addEventListener('DOMContentLoaded', function () {
		var form = document.getElementById('loginform');
		if (!form) return;
		var user = document.getElementById('user_login'), pass = document.getElementById('user_pass');
		if (user) user.placeholder = 'Email address';
		if (pass) pass.placeholder = 'Password';
		var forgot = document.querySelector('#nav a[href*="action=lostpassword"]');
		if (forgot) forgot.textContent = 'Forgot password?';
		var socialHtml = <?php echo wp_json_encode( $social, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?>;
		var node = document.querySelector('.nsl-container, .nsl-container-block'), after = form;
		if (!node && socialHtml.trim()) {
			node = document.createElement('div'); node.innerHTML = socialHtml;
		}
		if (node) {
			var divider = document.createElement('div'); divider.className = 'ttw-divider'; divider.textContent = 'or';
			form.insertAdjacentElement('afterend', divider);
			node.classList.add('ttw-social-login'); divider.insertAdjacentElement('afterend', node); after = node;
		}
		var terms = document.createElement('div'); terms.className = 'ttw-terms';
		terms.appendChild(document.createTextNode("I want to receive travel news and trade event updates from Travel and Tour World. I have read Travel and Tour World's "));
		var link = document.createElement('a'); link.href = <?php echo wp_json_encode( $privacy, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?>;
		link.textContent = 'Privacy Notice'; link.target = '_blank'; link.rel = 'noopener';
		terms.appendChild(link); terms.appendChild(document.createTextNode('.')); after.insertAdjacentElement('afterend', terms);
	});
	</script>
	<?php
}
add_action( 'login_enqueue_scripts', 'ttw_legacy_login_assets' );

function ttw_legacy_login_url() { return home_url( '/' ); }
function ttw_legacy_login_title() { return get_bloginfo( 'name' ); }
function ttw_legacy_login_message( $message ) {
	return $message . '<div class="ttw-login-header"><h2>' . esc_html__( 'Sign In to your TTW account', 'ttw' ) . '</h2></div>';
}
add_filter( 'login_headerurl', 'ttw_legacy_login_url' );
add_filter( 'login_headertext', 'ttw_legacy_login_title' );
add_filter( 'login_message', 'ttw_legacy_login_message' );
/* END: Section: TTW Login Page Branding */

/* END: Section: Migrated Previous-Site Functions */

/* END: File: Functions */
