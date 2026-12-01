<?php
/* START: File: Videos */
/**
 * Template Name: Videos
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ttw_video_items       = array();
$ttw_video_channel_url = 'https://www.youtube.com/user/TravelAndTourWorld';

if ( class_exists( 'TTW_Form_Video_Plugin' ) ) {
	$ttw_plugin_channel_url = TTW_Form_Video_Plugin::get_channel_link();
	$ttw_plugin_videos      = TTW_Form_Video_Plugin::get_latest_videos( 1000 );

	if ( ! empty( $ttw_plugin_channel_url ) ) {
		$ttw_video_channel_url = $ttw_plugin_channel_url;
	}

	foreach ( $ttw_plugin_videos as $ttw_video ) {
		$ttw_video_items[] = array(
			'title' => ! empty( $ttw_video['headline'] ) ? $ttw_video['headline'] : __( 'Travel video', 'ttw' ),
			'url'   => ! empty( $ttw_video['video_link'] ) ? $ttw_video['video_link'] : '#',
			'image' => ! empty( $ttw_video['image_url'] ) ? $ttw_video['image_url'] : '',
		);
	}
}

$ttw_videos_per_page = 10;
$ttw_current_page    = max( 1, absint( get_query_var( 'paged' ) ), absint( get_query_var( 'page' ) ) );
$ttw_total_videos    = count( $ttw_video_items );
$ttw_total_pages     = $ttw_total_videos ? (int) ceil( $ttw_total_videos / $ttw_videos_per_page ) : 0;
if ( $ttw_total_pages && $ttw_current_page > $ttw_total_pages ) {
	$ttw_current_page = $ttw_total_pages;
}
$ttw_video_items     = array_slice( $ttw_video_items, ( $ttw_current_page - 1 ) * $ttw_videos_per_page, $ttw_videos_per_page );

/* START: Section: Header Include */
get_header();
/* END: Section: Header Include */
?>

<?php /* START: Section: Site Main */ ?>
<main id="primary-content" class="site-main videos-page">
	<div class="container content-layout videos-layout">
<?php /* START: Section: Main Content Column */ ?>
		<div class="content-layout__main">
<?php /* START: Section: Videos Page */ ?>
			<section class="videos-content" aria-labelledby="videos-page-title">
<?php /* START: Section: Videos Content  Header */ ?>
				<header class="videos-content__header">
					<div>
<?php /* START: Section: Videos Breadcrumb */ ?>
						<nav class="videos-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'ttw' ); ?>">
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'ttw' ); ?></a>
							<span aria-hidden="true">/</span>
							<span><?php esc_html_e( 'Videos', 'ttw' ); ?></span>
						</nav>
<?php /* END: Section: Videos Breadcrumb */ ?>
						<h1 id="videos-page-title"><?php esc_html_e( 'Videos', 'ttw' ); ?></h1>
					</div>

					<?php if ( ! empty( $ttw_video_channel_url ) ) : ?>
						<a class="videos-channel-button" href="<?php echo esc_url( $ttw_video_channel_url ); ?>" target="_blank" rel="noopener noreferrer">
							<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M23.5 6.2a3.02 3.02 0 0 0-2.12-2.14C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.38.56A3.02 3.02 0 0 0 .5 6.2 31.6 31.6 0 0 0 0 12a31.6 31.6 0 0 0 .5 5.8 3.02 3.02 0 0 0 2.12 2.14C4.5 20.5 12 20.5 12 20.5s7.5 0 9.38-.56a3.02 3.02 0 0 0 2.12-2.14A31.6 31.6 0 0 0 24 12a31.6 31.6 0 0 0-.5-5.8ZM9.6 15.6V8.4l6.4 3.6-6.4 3.6Z"/></svg>
							<span><?php esc_html_e( 'Visit YouTube', 'ttw' ); ?></span>
						</a>
					<?php endif; ?>
				</header>
<?php /* END: Section: Videos Content  Header */ ?>

				<?php if ( ! empty( $ttw_video_items ) ) : ?>
					<div class="videos-list">
						<?php foreach ( $ttw_video_items as $ttw_index => $ttw_video ) : ?>
<?php /* START: Section: Video Page Card */ ?>
							<article class="video-page-card">
								<a class="video-page-card__media" href="<?php echo esc_url( $ttw_video['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $ttw_video['title'] ); ?>">
									<span class="video-page-card__placeholder" aria-hidden="true">
										<svg viewBox="0 0 24 24"><path d="M23.5 6.2a3.02 3.02 0 0 0-2.12-2.14C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.38.56A3.02 3.02 0 0 0 .5 6.2 31.6 31.6 0 0 0 0 12a31.6 31.6 0 0 0 .5 5.8 3.02 3.02 0 0 0 2.12 2.14C4.5 20.5 12 20.5 12 20.5s7.5 0 9.38-.56a3.02 3.02 0 0 0 2.12-2.14A31.6 31.6 0 0 0 24 12a31.6 31.6 0 0 0-.5-5.8ZM9.6 15.6V8.4l6.4 3.6-6.4 3.6Z"/></svg>
									</span>
									<?php if ( ! empty( $ttw_video['image'] ) ) : ?>
										<img src="<?php echo esc_url( $ttw_video['image'] ); ?>" alt="" loading="<?php echo 0 === $ttw_index ? 'eager' : 'lazy'; ?>" width="260" height="146" onerror="this.remove();">
									<?php endif; ?>
									<span class="video-page-card__play" aria-hidden="true"></span>
								</a>

								<div class="video-page-card__body">
									<h2 class="video-page-card__title">
										<a href="<?php echo esc_url( $ttw_video['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $ttw_video['title'] ); ?></a>
									</h2>
									<a class="video-page-card__button" href="<?php echo esc_url( $ttw_video['url'] ); ?>" target="_blank" rel="noopener noreferrer">
										<span><?php esc_html_e( 'Watch Video', 'ttw' ); ?></span>
										<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h12m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
									</a>
								</div>
							</article>
<?php /* END: Section: Video Page Card */ ?>
						<?php endforeach; ?>
					</div>

					<?php if ( $ttw_total_pages > 1 ) : ?>
						<?php
						$ttw_big = 999999999;
						?>
<?php /* START: Section: Videos Pagination */ ?>
						<nav class="videos-pagination category-pagination" aria-label="<?php esc_attr_e( 'Videos pagination', 'ttw' ); ?>">
							<?php
							echo wp_kses_post(
								paginate_links(
									array(
										'base'      => str_replace( $ttw_big, '%#%', esc_url( get_pagenum_link( $ttw_big ) ) ),
										'format'    => '?paged=%#%',
										'current'   => $ttw_current_page,
										'total'     => $ttw_total_pages,
										'prev_text' => '&lsaquo;',
										'next_text' => '&rsaquo;',
									)
								)
							);
							?>
						</nav>
<?php /* END: Section: Videos Pagination */ ?>
					<?php endif; ?>
				<?php else : ?>
					<p class="videos-content__empty"><?php esc_html_e( 'No videos found. Please add videos from the home page video settings.', 'ttw' ); ?></p>
				<?php endif; ?>
			</section>
<?php /* END: Section: Videos Page */ ?>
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

/* END: File: Videos */
