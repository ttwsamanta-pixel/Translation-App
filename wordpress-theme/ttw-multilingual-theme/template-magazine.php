<?php
/* START: File: Magazine */
/**
 * Template Name: Download Free
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'ttw_download_feature_icon' ) ) {
	/* START: Function: Download Feature Icon (ttw_download_feature_icon) */
function ttw_download_feature_icon( $icon ) {
		$icons = array(
			'meetings'    => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M8 12.5 10.5 15a2.3 2.3 0 0 0 3.2 0L16 12.7"/><path d="m7.5 13-2.1-2.1a2.4 2.4 0 0 1 0-3.4l1-1a2.4 2.4 0 0 1 3.4 0L12 8.7l2.2-2.2a2.4 2.4 0 0 1 3.4 0l1 1a2.4 2.4 0 0 1 0 3.4L16.5 13"/><path d="m12 8.7-2.4 2.4a1.7 1.7 0 0 0 2.4 2.4l1.2-1.2"/></svg>',
			'cover'       => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 3h9l3 3v15H6z"/><path d="M15 3v4h4"/><path d="M9 11h6"/><path d="M9 15h5"/></svg>',
			'feature'     => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 21s6-5.3 6-10a6 6 0 1 0-12 0c0 4.7 6 10 6 10z"/><circle cx="12" cy="11" r="2"/></svg>',
			'destination' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 20c4-5 7-9 14-15"/><path d="M13 6h6v6"/><path d="M7 14l3 3"/><path d="M4 20h7"/></svg>',
		);

		return $icons[ $icon ] ?? $icons['cover'];
	}
/* END: Function: Download Feature Icon (ttw_download_feature_icon) */
}

$ttw_download_data = include TTW_DIR . '/inc/download-magazine-data.php';
$ttw_download_data = get_option( 'ttw_page_download', $ttw_download_data );
$ttw_current_magazine = $ttw_download_data['current'];
$ttw_mice_magazine = $ttw_download_data['mice'];
$ttw_language_magazines = $ttw_download_data['languages'];

// Add top ad code here later. Empty string keeps this section hidden on the front end.
$ttw_download_top_ad = '';

/* START: Section: Header Include */
get_header();
/* END: Section: Header Include */
?>

<?php /* START: Section: Site Main */ ?>
<main id="primary-content" class="site-main download-magazine-page">
	<?php if ( '' !== trim( $ttw_download_top_ad ) ) : ?>
<?php /* START: Section: Download Top Ad */ ?>
		<section class="download-top-ad" aria-label="<?php esc_attr_e( 'Advertisement', 'ttw' ); ?>">
			<div class="container">
				<div class="download-top-ad__slot">
					<?php echo do_shortcode( $ttw_download_top_ad ); ?>
				</div>
			</div>
		</section>
<?php /* END: Section: Download Top Ad */ ?>
	<?php endif; ?>

	<div class="container content-layout download-magazine-layout">
<?php /* START: Section: Main Content Column */ ?>
		<div class="content-layout__main">
<?php /* START: Section: Download Free */ ?>
			<section class="download-content" aria-labelledby="download-free-title">
<?php /* START: Section: Download Content  Header */ ?>
				<header class="download-content__header">
<?php /* START: Section: Download Breadcrumb */ ?>
					<nav class="download-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'ttw' ); ?>">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'ttw' ); ?></a>
						<span aria-hidden="true">/</span>
						<span><?php esc_html_e( 'Download Free', 'ttw' ); ?></span>
					</nav>
<?php /* END: Section: Download Breadcrumb */ ?>
					<h1 id="download-free-title"><?php esc_html_e( 'Download Free', 'ttw' ); ?></h1>
				</header>
<?php /* END: Section: Download Content  Header */ ?>

<?php /* START: Section: Ttw Current Issue */ ?>
				<section class="download-issue" aria-labelledby="ttw-current-issue-title">
					<div class="download-issue__cover">
						<button type="button" data-magazine-open="<?php echo esc_url( $ttw_current_magazine['read_url'] ); ?>">
							<img src="<?php echo esc_url( $ttw_current_magazine['cover'] ); ?>" alt="<?php echo esc_attr( $ttw_current_magazine['cover_alt'] ); ?>" loading="eager">
						</button>
					</div>
					<div class="download-issue__body">
						<h2 id="ttw-current-issue-title"><?php echo esc_html( $ttw_current_magazine['title'] ); ?></h2>
						<p class="download-issue__publication"><?php echo esc_html( $ttw_current_magazine['publication'] ); ?></p>

						<ul class="download-feature-list">
							<?php foreach ( $ttw_current_magazine['features'] as $ttw_feature ) : ?>
								<li>
									<span class="download-feature-icon"><?php echo ttw_download_feature_icon( $ttw_feature['icon'] ); ?></span>
									<span>
										<strong><?php echo esc_html( $ttw_feature['type'] ); ?></strong>
										<a href="#" data-magazine-open="<?php echo esc_url( $ttw_current_magazine['read_url'] ); ?>"><?php echo esc_html( $ttw_feature['title'] ); ?></a>
									</span>
								</li>
							<?php endforeach; ?>
						</ul>

						<div class="download-actions">
							<button class="download-btn download-btn--primary" type="button" data-magazine-open="<?php echo esc_url( $ttw_current_magazine['read_url'] ); ?>">
								<span class="download-btn__icon download-btn__icon--read" aria-hidden="true"></span>
								<?php esc_html_e( 'Read Online', 'ttw' ); ?>
							</button>
							<button class="download-btn download-btn--outline" type="button" data-magazine-open="<?php echo esc_url( $ttw_current_magazine['download_url'] ); ?>">
								<span class="download-btn__icon download-btn__icon--download" aria-hidden="true"></span>
								<?php esc_html_e( 'Download PDF', 'ttw' ); ?>
							</button>
						</div>

						<p class="download-issue__meta"><?php echo esc_html( implode( ' | ', $ttw_current_magazine['meta'] ) ); ?></p>
					</div>
				</section>
<?php /* END: Section: Ttw Current Issue */ ?>

<?php /* START: Section: Download Languages */ ?>
				<section class="download-languages" aria-labelledby="download-languages-title" data-download-slider>
					<div class="download-section-heading">
						<h2 id="download-languages-title"><?php esc_html_e( 'Read Magazine in Other Languages', 'ttw' ); ?></h2>
						<div class="download-slider-controls">
							<button type="button" class="download-slider-btn download-slider-btn--prev" data-download-slider-prev aria-label="<?php esc_attr_e( 'Previous language magazine', 'ttw' ); ?>">
								<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m15 18-6-6 6-6"/></svg>
							</button>
							<button type="button" class="download-slider-btn download-slider-btn--next" data-download-slider-next aria-label="<?php esc_attr_e( 'Next language magazine', 'ttw' ); ?>">
								<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m9 18 6-6-6-6"/></svg>
							</button>
						</div>
					</div>

					<div class="download-language-viewport">
						<div class="download-language-track">
							<?php foreach ( $ttw_language_magazines as $ttw_language_magazine ) : ?>
<?php /* START: Section: Download Language Card */ ?>
								<article class="download-language-card">
									<button type="button" data-magazine-open="<?php echo esc_url( $ttw_language_magazine['url'] ); ?>">
										<span class="download-language-card__media">
											<img src="<?php echo esc_url( $ttw_language_magazine['image'] ); ?>" alt="<?php echo esc_attr( sprintf( __( 'TTW %s magazine', 'ttw' ), $ttw_language_magazine['language'] ) ); ?>" loading="lazy">
										</span>
										<span class="download-language-card__title"><?php echo esc_html( $ttw_language_magazine['language'] ); ?></span>
									</button>
								</article>
<?php /* END: Section: Download Language Card */ ?>
							<?php endforeach; ?>
						</div>
					</div>
				</section>
<?php /* END: Section: Download Languages */ ?>

<?php /* START: Section: Mice Issue */ ?>
				<section class="download-issue download-issue--mice" aria-labelledby="mice-issue-title">
					<div class="download-issue__cover">
						<button type="button" data-magazine-open="<?php echo esc_url( $ttw_mice_magazine['read_url'] ); ?>">
							<img src="<?php echo esc_url( $ttw_mice_magazine['cover'] ); ?>" alt="<?php echo esc_attr( $ttw_mice_magazine['cover_alt'] ); ?>" loading="lazy">
						</button>
					</div>
					<div class="download-issue__body">
						<h2 id="mice-issue-title"><?php echo esc_html( $ttw_mice_magazine['title'] ); ?></h2>
						<p class="download-issue__publication"><?php echo esc_html( $ttw_mice_magazine['publication'] ); ?></p>

						<ul class="download-feature-list">
							<?php foreach ( $ttw_mice_magazine['features'] as $ttw_feature ) : ?>
								<li>
									<span class="download-feature-icon"><?php echo ttw_download_feature_icon( $ttw_feature['icon'] ); ?></span>
									<span>
										<strong><?php echo esc_html( $ttw_feature['type'] ); ?></strong>
										<a href="#" data-magazine-open="<?php echo esc_url( $ttw_mice_magazine['read_url'] ); ?>"><?php echo esc_html( $ttw_feature['title'] ); ?></a>
									</span>
								</li>
							<?php endforeach; ?>
						</ul>

						<div class="download-actions">
							<button class="download-btn download-btn--primary" type="button" data-magazine-open="<?php echo esc_url( $ttw_mice_magazine['read_url'] ); ?>">
								<span class="download-btn__icon download-btn__icon--read" aria-hidden="true"></span>
								<?php esc_html_e( 'Read Online', 'ttw' ); ?>
							</button>
							<button class="download-btn download-btn--outline" type="button" data-magazine-open="<?php echo esc_url( $ttw_mice_magazine['download_url'] ); ?>">
								<span class="download-btn__icon download-btn__icon--download" aria-hidden="true"></span>
								<?php esc_html_e( 'Download PDF', 'ttw' ); ?>
							</button>
						</div>

						<p class="download-issue__meta"><?php echo esc_html( implode( ' | ', $ttw_mice_magazine['meta'] ) ); ?></p>
					</div>
				</section>
<?php /* END: Section: Mice Issue */ ?>
			</section>
<?php /* END: Section: Download Free */ ?>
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

/* END: File: Magazine */
