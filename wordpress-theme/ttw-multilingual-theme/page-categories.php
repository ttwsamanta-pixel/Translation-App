<?php
/* START: File: Categories */
/**
 * Category directory route template.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ttw_directory_categories = ttw_category_menu_items();

/* START: Section: Header Include */
get_header();
/* END: Section: Header Include */
?>

<?php /* START: Section: Site Main */ ?>
<main id="primary-content" class="site-main category-directory">
	<div class="container category-directory__layout">
<?php /* START: Section: Category Directory */ ?>
		<section class="category-directory__content" aria-labelledby="category-directory-title">
<?php /* START: Section: Category Directory  Header */ ?>
			<header class="category-directory__header">
<?php /* START: Section: Category Directory  Breadcrumb */ ?>
				<nav class="category-directory__breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'ttw' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'ttw' ); ?></a>
					<span aria-hidden="true">/</span>
					<span><?php esc_html_e( 'Categories', 'ttw' ); ?></span>
				</nav>
<?php /* END: Section: Category Directory  Breadcrumb */ ?>
				<h1 id="category-directory-title"><?php esc_html_e( 'Categories', 'ttw' ); ?></h1>
			</header>
<?php /* END: Section: Category Directory  Header */ ?>

			<div class="category-directory__grid">
				<?php foreach ( $ttw_directory_categories as $ttw_category ) : ?>
					<?php
					$ttw_category_url     = isset( $ttw_category['url'] ) ? $ttw_category['url'] : '#';
					$ttw_category_term_id = isset( $ttw_category['term_id'] ) ? absint( $ttw_category['term_id'] ) : 0;
					$ttw_category_name    = isset( $ttw_category['name'] ) ? $ttw_category['name'] : '';
					?>
					<a class="category-directory-card" href="<?php echo esc_url( $ttw_category_url ); ?>">
						<span class="category-directory-card__icon" aria-hidden="true"><?php echo ttw_category_image_markup( $ttw_category_term_id, $ttw_category_name, 'category-directory-card__image' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Helper returns escaped local markup. ?></span>
						<span class="category-directory-card__name"><?php echo esc_html( $ttw_category_name ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</section>
<?php /* END: Section: Category Directory */ ?>
	</div>
</main>
<?php /* END: Section: Site Main */ ?>

<?php
/* START: Section: Footer Include */
get_footer();
/* END: Section: Footer Include */

/* END: File: Categories */
