<?php
/* START: File: Language */
/**
 * Template Name: Language
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ttw_languages_file = TTW_DIR . '/inc/languages-data.php';
$ttw_languages      = file_exists( $ttw_languages_file ) ? include $ttw_languages_file : array();
$ttw_languages      = get_option( 'ttw_page_languages', $ttw_languages );

/* START: Section: Header Include */
get_header();
/* END: Section: Header Include */
?>

<?php /* START: Section: Site Main */ ?>
<main id="primary-content" class="site-main language-page">
	<div class="container content-layout language-layout">
<?php /* START: Section: Main Content Column */ ?>
		<div class="content-layout__main">
<?php /* START: Section: Language */ ?>
			<section class="language-content" aria-labelledby="language-title">
<?php /* START: Section: Language Content  Header */ ?>
				<header class="language-content__header">
<?php /* START: Section: Language Breadcrumb */ ?>
					<nav class="language-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'ttw' ); ?>">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'ttw' ); ?></a>
						<span aria-hidden="true">/</span>
						<span><?php esc_html_e( 'TTW Regional 104 Language Platform list', 'ttw' ); ?></span>
					</nav>
<?php /* END: Section: Language Breadcrumb */ ?>
					<h1 id="language-title"><?php esc_html_e( 'TTW Regional 104 Language Platform list', 'ttw' ); ?></h1>
				</header>
<?php /* END: Section: Language Content  Header */ ?>

				<?php if ( ! empty( $ttw_languages ) ) : ?>
					<div class="language-grid">
						<?php foreach ( $ttw_languages as $ttw_index => $ttw_language ) : ?>
							<a class="language-card" href="<?php echo esc_url( $ttw_language['url'] ); ?>" target="_blank" rel="noopener">
								<span class="language-card__inner">
									<img class="language-card__image" src="<?php echo esc_url( $ttw_language['image'] ); ?>" alt="<?php echo esc_attr( $ttw_language['name'] ); ?>" width="200" height="100" loading="<?php echo 0 === $ttw_index ? 'eager' : 'lazy'; ?>">
									<span class="language-card__url"><?php echo esc_html( preg_replace( '#^https?://#', '', untrailingslashit( $ttw_language['url'] ) ) ); ?></span>
								</span>
							</a>
						<?php endforeach; ?>
					</div>
				<?php else : ?>
					<p class="language-content__empty"><?php esc_html_e( 'No language platforms found.', 'ttw' ); ?></p>
				<?php endif; ?>
			</section>
<?php /* END: Section: Language */ ?>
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

/* END: File: Language */
