<?php
/* START: File: 404 Page */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/* START: Section: Error Response And Header */
status_header( 404 );
nocache_headers();
wp_enqueue_style( 'ttw-page', TTW_URI . '/assets/css/page.css', array( 'ttw-header', 'ttw-sidebar' ), ttw_asset_version( '/assets/css/page.css' ) );
get_header();
/* END: Section: Error Response And Header */
?>

<?php /* START: Section: Not Found Message */ ?>
<main id="primary-content" class="site-main default-page">
	<div class="container default-page-layout">
		<header class="default-page-content__header">
			<p>404</p>
			<h1><?php esc_html_e( 'Oops! Page Not Found', 'ttw' ); ?></h1>
		</header>
		<div class="default-page-content__body">
			<p><?php esc_html_e( 'The page you are looking for is not found. You are being redirected to the home page in 3 seconds.', 'ttw' ); ?></p>
			<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to Home Page', 'ttw' ); ?></a></p>
		</div>
	</div>
</main>
<?php /* END: Section: Not Found Message */ ?>

<?php /* START: Section: Three Second Home Redirect */ ?>
<script>
window.setTimeout(function () {
	window.location.replace(<?php echo wp_json_encode( home_url( '/' ), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?>);
}, 3000);
</script>
<?php /* END: Section: Three Second Home Redirect */ ?>

<?php
/* START: Section: Footer */
get_footer();
/* END: Section: Footer */
/* END: File: 404 Page */
