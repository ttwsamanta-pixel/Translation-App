<?php
/* START: File: Category News */
/**
 * Template Name: Category News Page
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* START: Section: Header Include */
get_header();
/* END: Section: Header Include */
?>

<?php /* START: Section: Site Main */ ?>
<main id="primary-content" class="site-main category-archive category-news-page">
	<div class="container content-layout category-layout archive-news-layout">
<?php /* START: Section: Main Content Column */ ?>
		<div class="content-layout__main">
			<?php if ( have_posts() ) : ?>
				<?php
				while ( have_posts() ) :
					the_post();
					?>
<?php /* START: Section: Category News Page */ ?>
					<section <?php post_class( 'category-content category-news-page__content' ); ?> aria-labelledby="category-news-page-title">
<?php /* START: Section: Category Content  Header */ ?>
						<header class="category-content__header">
							<div>
<?php /* START: Section: Category Breadcrumb */ ?>
								<nav class="category-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'ttw' ); ?>">
									<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'ttw' ); ?></a>
									<span aria-hidden="true">/</span>
									<a href="<?php echo esc_url( home_url( '/news/' ) ); ?>"><?php esc_html_e( 'News', 'ttw' ); ?></a>
									<span aria-hidden="true">/</span>
									<span><?php the_title(); ?></span>
								</nav>
<?php /* END: Section: Category Breadcrumb */ ?>
								<h1 id="category-news-page-title"><?php the_title(); ?></h1>
							</div>
						</header>
<?php /* END: Section: Category Content  Header */ ?>

						<div class="category-news-page__body">
							<?php the_content(); ?>
						</div>
					</section>
<?php /* END: Section: Category News Page */ ?>
				<?php endwhile; ?>
			<?php else : ?>
<?php /* START: Section: Category Content */ ?>
				<section class="category-content">
					<p class="category-content__empty"><?php esc_html_e( 'Nothing found.', 'ttw' ); ?></p>
				</section>
<?php /* END: Section: Category Content */ ?>
			<?php endif; ?>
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

/* END: File: Category News */
