<?php
/**
 * Template Name: Magazine Archive Page Year Wise
 * Template Post Type: page
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="primary-content" class="site-main ttw-magazine-archive-page">
	<?php while ( have_posts() ) : the_post(); ?>
		<div class="container content-layout ttw-archive-layout">
			<article <?php post_class( 'content-layout__main ttw-archive-content' ); ?>>
			<header class="ttw-archive-heading">
				<nav class="ttw-archive-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'ttw' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'ttw' ); ?></a>
					<span aria-hidden="true">/</span>
					<span aria-current="page"><?php the_title(); ?></span>
				</nav>
				<h1><?php the_title(); ?></h1>
			</header>
				<?php
				if ( shortcode_exists( 'magazine_archive' ) ) {
					the_content();
				} else {
					echo '<p>' . esc_html__( 'Magazine archives are currently unavailable.', 'ttw' ) . '</p>';
				}
				wp_link_pages();
				?>
			</article>
			<aside class="content-layout__sidebar" aria-label="<?php esc_attr_e( 'More from Travel And Tour World', 'ttw' ); ?>">
				<?php get_sidebar(); ?>
			</aside>
		</div>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
