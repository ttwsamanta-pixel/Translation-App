<?php
/* START: File: Shows */
/**
 * Template Name: Shows
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ttw_shows_month = current_datetime();
$ttw_shows_shortcode = sprintf(
	'[add_eventon event_count="10" show_limit="yes" show_limit_ajax="yes" month_incre="+1" bottom_nav="no" show_et_ft_img="yes" eventtop_style="4" ux_val="3a" hide_past="yes" hide_past_by="ee" event_order="ASC" fixed_month="%1$d" fixed_year="%2$d"]',
	(int) $ttw_shows_month->format( 'n' ),
	(int) $ttw_shows_month->format( 'Y' )
);

/* START: Section: Header Include */
get_header();
/* END: Section: Header Include */
?>

<?php /* START: Section: Site Main */ ?>
<main id="primary-content" class="site-main shows-page">
	<div class="container content-layout shows-layout">
<?php /* START: Section: Main Content Column */ ?>
		<div class="content-layout__main">
<?php /* START: Section: Shows */ ?>
			<section class="shows-content" aria-labelledby="shows-title">
<?php /* START: Section: Shows Content  Header */ ?>
				<header class="shows-content__header">
<?php /* START: Section: Shows Breadcrumb */ ?>
					<nav class="shows-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'ttw' ); ?>">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'ttw' ); ?></a>
						<span aria-hidden="true">/</span>
						<span><?php esc_html_e( 'Shows', 'ttw' ); ?></span>
					</nav>
<?php /* END: Section: Shows Breadcrumb */ ?>
					<h1 id="shows-title"><?php esc_html_e( 'Shows', 'ttw' ); ?></h1>
				</header>
<?php /* END: Section: Shows Content  Header */ ?>

				<div class="shows-plugin-list wp-block-eventon-blocks-evo-eventon-main">
					<?php echo do_shortcode( $ttw_shows_shortcode ); ?>
				</div>
			</section>
<?php /* END: Section: Shows */ ?>
		</div>
<?php /* END: Section: Main Content Column */ ?>

<?php /* START: Section: Sidebar Column */ ?>
		<div class="content-layout__sidebar">
			<?php /* START: Section: Sidebar Include */
get_sidebar();
/* END: Section: Sidebar Include */ ?>
		</div>
<?php /* END: Section: Sidebar Column */ ?>
	</div>
</main>
<?php /* END: Section: Site Main */ ?>

<?php
/* START: Section: Footer Include */
get_footer();
/* END: Section: Footer Include */

/* END: File: Shows */
