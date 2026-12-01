<?php
/* START: File: Sidebar */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<?php /* START: Section: Sidebar */ ?>
<aside class="sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'ttw' ); ?>">
	<?php
	/* START: Section: Sidebar Banner Settings */
	// Add sidebar ad code inside these variables when needed. Empty values do not render any ad box.
	$ttw_sidebar_ad_top    = '[adrotate group="12"]';
	$ttw_sidebar_ad_middle = '[adrotate group="16"]';
	$ttw_sidebar_ad_bottom = '[adrotate group="21"]';

	// Partner banner shortcode/code. Replace this line when you need a different partner banner.
	$ttw_sidebar_partner_banner = '[partners_banner]';

	// Newsletter banner code. Replace this block when you need a different subscribe banner/shortcode.
	$ttw_sidebar_newsletter_banner = sprintf(
		'<a href="#" class="home-subscribe-img"><img src="%s" alt="%s" width="600" height="204" loading="lazy"></a>',
		esc_url( TTW_URI . '/uploads/wpe-Subscribe1.jpg' ),
		esc_attr__( 'Subscribe to our newsletters and stay updated', 'ttw' )
	);

	/* END: Section: Sidebar Banner Settings */

	/* START: Section: Magazine Widget */
	echo do_shortcode( '[ttw_magazine]' );
	/* END: Section: Magazine Widget */
	/* START: Section: Top Sidebar Advertisement */
	if ( ! ttw_is_sponsored_view() ) {
		ttw_sidebar_widget_ad( $ttw_sidebar_ad_top );
	}
	/* END: Section: Top Sidebar Advertisement */
	/* START: Section: Partner Banners */
	ttw_sidebar_widget_partner( $ttw_sidebar_partner_banner );
	/* END: Section: Partner Banners */
	/* START: Section: Middle Sidebar Advertisement */
	if ( ! ttw_is_sponsored_view() ) {
		ttw_sidebar_widget_ad( $ttw_sidebar_ad_middle );
	}
	/* END: Section: Middle Sidebar Advertisement */
	/* START: Section: Newsletter Subscribe Banner */
	ttw_sidebar_widget_subscribe_image( $ttw_sidebar_newsletter_banner );
	/* END: Section: Newsletter Subscribe Banner */
	/* START: Section: Regional News */
	ttw_sidebar_widget_regional_news();
	/* END: Section: Regional News */
	/* START: Section: Bottom Sidebar Advertisement */
	if ( ! ttw_is_sponsored_view() ) {
		ttw_sidebar_widget_ad( $ttw_sidebar_ad_bottom );
	}
	/* END: Section: Bottom Sidebar Advertisement */
	?>
</aside>
<?php /* END: Section: Sidebar */ ?>
<?php /* END: File: Sidebar */ ?>
