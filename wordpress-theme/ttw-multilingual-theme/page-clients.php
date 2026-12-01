<?php
/* START: File: Clients */
/**
 * Template Name: Clients
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ttw_clients_file = TTW_DIR . '/inc/clients-data.php';
$ttw_clients      = file_exists( $ttw_clients_file ) ? include $ttw_clients_file : array();
$ttw_clients      = get_option( 'ttw_page_clients', $ttw_clients );
$ttw_sections     = array();

foreach ( $ttw_clients as $ttw_client ) {
	$ttw_section = ! empty( $ttw_client['section'] ) ? $ttw_client['section'] : __( 'Clients', 'ttw' );

	if ( ! isset( $ttw_sections[ $ttw_section ] ) ) {
		$ttw_sections[ $ttw_section ] = array();
	}

	$ttw_sections[ $ttw_section ][] = $ttw_client;
}

/* START: Section: Header Include */
get_header();
/* END: Section: Header Include */
?>

<?php /* START: Section: Site Main */ ?>
<main id="primary-content" class="site-main clients-page">
	<div class="container content-layout clients-layout">
<?php /* START: Section: Main Content Column */ ?>
		<div class="content-layout__main">
<?php /* START: Section: Clients */ ?>
			<section class="clients-content" aria-labelledby="clients-title">
<?php /* START: Section: Clients Content  Header */ ?>
				<header class="clients-content__header">
<?php /* START: Section: Clients Breadcrumb */ ?>
					<nav class="clients-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'ttw' ); ?>">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'ttw' ); ?></a>
						<span aria-hidden="true">/</span>
						<span><?php esc_html_e( 'Clients', 'ttw' ); ?></span>
					</nav>
<?php /* END: Section: Clients Breadcrumb */ ?>
					<h1 id="clients-title"><?php esc_html_e( 'Clients', 'ttw' ); ?></h1>
				</header>
<?php /* END: Section: Clients Content  Header */ ?>

				<?php if ( ! empty( $ttw_sections ) ) : ?>
					<?php foreach ( $ttw_sections as $ttw_section_name => $ttw_section_clients ) : ?>
<?php /* START: Section: Clients Section */ ?>
						<section class="clients-section" aria-labelledby="<?php echo esc_attr( 'clients-section-' . sanitize_title( $ttw_section_name ) ); ?>">
							<?php if ( 'Clients' !== $ttw_section_name ) : ?>
								<h2 id="<?php echo esc_attr( 'clients-section-' . sanitize_title( $ttw_section_name ) ); ?>" class="clients-section__title"><?php echo esc_html( $ttw_section_name ); ?></h2>
							<?php endif; ?>

							<div class="clients-grid">
								<?php foreach ( $ttw_section_clients as $ttw_index => $ttw_client ) : ?>
<?php /* START: Section: Client Card */ ?>
									<article class="client-card">
										<div class="client-card__body">
											<h3><?php echo esc_html( $ttw_client['name'] ); ?></h3>
											<?php if ( ! empty( $ttw_client['location'] ) ) : ?>
												<p><?php echo esc_html( $ttw_client['location'] ); ?></p>
											<?php endif; ?>
										</div>

										<?php if ( ! empty( $ttw_client['logo'] ) ) : ?>
											<img class="client-card__logo" src="<?php echo esc_url( $ttw_client['logo'] ); ?>" alt="<?php echo esc_attr( $ttw_client['name'] ); ?>" loading="<?php echo 0 === $ttw_index ? 'eager' : 'lazy'; ?>">
										<?php endif; ?>
									</article>
<?php /* END: Section: Client Card */ ?>
								<?php endforeach; ?>
							</div>
						</section>
<?php /* END: Section: Clients Section */ ?>
					<?php endforeach; ?>
				<?php else : ?>
					<p class="clients-content__empty"><?php esc_html_e( 'No clients found.', 'ttw' ); ?></p>
				<?php endif; ?>
			</section>
<?php /* END: Section: Clients */ ?>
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

/* END: File: Clients */
