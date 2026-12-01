<?php
/* START: File: Flight Tracker */
/**
 * Template Name: Flight Tracker
 * Template Post Type: page
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/* START: Section: Header */
get_header();
/* END: Section: Header */
?>
<?php /* START: Section: Flight Tracker Layout */ ?>
<main id="primary-content" class="site-main default-page flight-tracker-page">
	<div class="container content-layout default-page-layout">
		<div class="content-layout__main">
			<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'default-page-content' ); ?>>
				<?php /* START: Section: Page Heading */ ?>
				<header class="default-page-content__header">
					<nav class="default-page-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'ttw' ); ?>">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'ttw' ); ?></a>
						<span aria-hidden="true">/</span><span aria-current="page"><?php the_title(); ?></span>
					</nav>
					<h1><?php the_title(); ?></h1>
				</header>
				<?php /* END: Section: Page Heading */ ?>
				<?php /* START: Section: Flight Search And Results */ ?>
				<?php if ( post_password_required() ) : ?>
					<?php echo get_the_password_form(); ?>
				<?php else : ?>
					<section class="flight-tracker-results" aria-labelledby="flight-search-heading">
						<h2 id="flight-search-heading"><?php esc_html_e( 'Enter Flight Number', 'ttw' ); ?></h2>
						<?php
						// Existing shortcode content may configure ident/max_pages. Otherwise retain the old default.
						if ( has_shortcode( get_the_content(), 'flightaware' ) ) {
							the_content();
						} else {
							the_content();
							echo do_shortcode( '[flightaware]' );
						}
						?>
					</section>
				<?php endif; ?>
				<?php /* END: Section: Flight Search And Results */ ?>
			</article>
			<?php endwhile; ?>
		</div>
		<?php /* START: Section: Shared News Sidebar */ ?>
		<div class="content-layout__sidebar"><?php get_sidebar(); ?></div>
		<?php /* END: Section: Shared News Sidebar */ ?>
	</div>
</main>
<?php /* END: Section: Flight Tracker Layout */ ?>
<?php
/* START: Section: Footer */
get_footer();
/* END: Section: Footer */
/* END: File: Flight Tracker */
