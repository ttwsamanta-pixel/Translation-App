<?php
/* START: File: Continent */
/**
 * Template Name: Continent Page
 * Template Post Type: page
 *
 * @package TTW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* START: Section: Header Include */
get_header();
/* END: Section: Header Include */

while ( have_posts() ) :
	the_post();

	$page_id = get_the_ID();
	?>

<?php /* START: Section: Site Main */ ?>
	<main id="primary-content" class="site-main">
		<div class="container">
			<?php ttw_ad_slot( 'home-top' ); ?>
		</div>

		<div class="container content-layout content-layout--top-spaced">
<?php /* START: Section: Main Content Column */ ?>
			<div class="content-layout__main">
				<?php if ( function_exists( 'mlp_render_location_sections' ) ) : ?>
					<?php /* START: Section: Location News Sections */
mlp_render_location_sections( $page_id );
/* END: Section: Location News Sections */ ?>
				<?php endif; ?>
			</div>
<?php /* END: Section: Main Content Column */ ?>
<?php /* START: Section: Sidebar Column */ ?>
			<div class="content-layout__sidebar">
				<?php /* START: Section: Sidebar Include */
get_sidebar( 'home' );
/* END: Section: Sidebar Include */ ?>
			</div>
<?php /* END: Section: Sidebar Column */ ?>
		</div>
	</main>
<?php /* END: Section: Site Main */ ?>

<?php endwhile; ?>

<?php /* START: Section: Footer Include */
get_footer();
/* END: Section: Footer Include */ ?>
<?php /* END: File: Continent */ ?>
