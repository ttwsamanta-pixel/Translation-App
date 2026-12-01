<?php
/* START: File: Page */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* START: Section: Header Include */
get_header();
/* END: Section: Header Include */
?>

<?php /* START: Section: Site Main */ ?>
<main id="primary-content" class="site-main default-page">
	<div class="container content-layout default-page-layout">
<?php /* START: Section: Main Content Column */ ?>
		<div class="content-layout__main">
			<?php if ( have_posts() ) : ?>
				<?php
				while ( have_posts() ) :
					the_post();
					$ttw_page_ancestors = array_reverse( get_post_ancestors( get_the_ID() ) );
					?>
<?php /* START: Section: Article */ ?>
					<article <?php post_class( 'default-page-content' ); ?>>
<?php /* START: Section: Default Page Content  Header */ ?>
						<header class="default-page-content__header">
<?php /* START: Section: Default Page Breadcrumb */ ?>
							<nav class="default-page-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'ttw' ); ?>">
								<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'ttw' ); ?></a>
								<?php foreach ( $ttw_page_ancestors as $ttw_ancestor_id ) : ?>
									<span aria-hidden="true">/</span>
									<a href="<?php echo esc_url( get_permalink( $ttw_ancestor_id ) ); ?>"><?php echo esc_html( get_the_title( $ttw_ancestor_id ) ); ?></a>
								<?php endforeach; ?>
								<span aria-hidden="true">/</span>
								<span><?php the_title(); ?></span>
							</nav>
<?php /* END: Section: Default Page Breadcrumb */ ?>

							<h1><?php the_title(); ?></h1>
						</header>
<?php /* END: Section: Default Page Content  Header */ ?>

						<div class="default-page-content__body">
							<?php
							the_content();

							wp_link_pages(
								array(
									'before' => '<nav class="default-page-links" aria-label="' . esc_attr__( 'Page navigation', 'ttw' ) . '">',
									'after'  => '</nav>',
								)
							);
							?>
						</div>
					</article>
<?php /* END: Section: Article */ ?>
				<?php endwhile; ?>
			<?php else : ?>
<?php /* START: Section: Default Page Content */ ?>
				<section class="default-page-content">
					<p><?php esc_html_e( 'Nothing found.', 'ttw' ); ?></p>
				</section>
<?php /* END: Section: Default Page Content */ ?>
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

/* END: File: Page */
