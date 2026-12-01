<?php
/* START: File: Front Page */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* START: Section: Header Include */
get_header( 'home' );
/* END: Section: Header Include */

/** Latest Travel News: one featured post followed by four sidebar posts. */
$ttw_news_category_id = 25;

$ttw_home_seen_post_ids = array();
$ttw_get_unique_home_news = static function ( $category_id, $count ) use ( &$ttw_home_seen_post_ids ) {
	$items = ttw_get_news_items( $category_id, $count, 0, $ttw_home_seen_post_ids );
	foreach ( $items as $item ) {
		if ( ! empty( $item['id'] ) ) {
			$ttw_home_seen_post_ids[] = absint( $item['id'] );
		}
	}
	return $items;
};

$ttw_latest_news_items = $ttw_get_unique_home_news( $ttw_news_category_id, 5 );
$ttw_banner_items      = array_slice( $ttw_latest_news_items, 0, 1 );
$ttw_side_items        = array_slice( $ttw_latest_news_items, 1, 4 );
$ttw_mice_category_id  = 37;
$ttw_mice_category_url = get_category_link( $ttw_mice_category_id );
$ttw_mice_items        = $ttw_get_unique_home_news( $ttw_mice_category_id, 5 );

if ( is_wp_error( $ttw_mice_category_url ) ) {
	$ttw_mice_category_url = '#';
}
$ttw_mice_banner_items = array_slice( $ttw_mice_items, 0, 1 );
$ttw_mice_list_items   = array_slice( $ttw_mice_items, 1, 4 );
if ( empty( $ttw_mice_list_items ) ) {
	$ttw_mice_list_items = array_slice( $ttw_mice_items, 1, 4 );
}

$ttw_pick_tabs = array(
	array(
		'key'   => 'hotel',
		'name'  => __( 'Hotel News', 'ttw' ),
		'id'    => 7,
		'icon'  => 'hotel',
		'items' => array(),
	),
	array(
		'key'   => 'airline',
		'name'  => __( 'Airline News', 'ttw' ),
		'id'    => 5,
		'icon'  => 'airline',
		'items' => array(),
	),
	array(
		'key'   => 'cruise',
		'name'  => __( 'Cruise News', 'ttw' ),
		'id'    => 6,
		'icon'  => 'cruise',
		'items' => array(),
	),
);

foreach ( $ttw_pick_tabs as $ttw_i => $ttw_pick_tab ) {
	$ttw_pick_items = $ttw_get_unique_home_news( $ttw_pick_tab['id'], 6 );
	$ttw_pick_tabs[ $ttw_i ]['items'] = $ttw_pick_items;
}



$ttw_event_items = array();
$ttw_events_url  = home_url( '/events/' );

if ( post_type_exists( 'ajde_events' ) ) {
	$ttw_events_query = new WP_Query(
		array(
			'post_type'           => 'ajde_events',
			'posts_per_page'      => 10,
			'post_status'         => 'publish',
			'no_found_rows'       => true,
			'ignore_sticky_posts' => true,
			'meta_key'            => 'evcal_srow',
			'orderby'             => 'meta_value_num',
			'order'               => 'ASC',
			'meta_query'          => array(
				array(
					'key'     => 'evcal_erow',
					'value'   => current_time( 'timestamp' ),
					'compare' => '>=',
					'type'    => 'NUMERIC',
				),
			),
		)
	);

	if ( $ttw_events_query->have_posts() ) {
		while ( $ttw_events_query->have_posts() ) {
			$ttw_events_query->the_post();

			$ttw_event_id    = get_the_ID();
			$ttw_event_start = absint( get_post_meta( $ttw_event_id, 'evcal_srow', true ) );
			$ttw_event_end   = absint( get_post_meta( $ttw_event_id, 'evcal_erow', true ) );
			$ttw_event_terms = wp_get_post_terms( $ttw_event_id, 'event_location', array( 'fields' => 'names' ) );

			if ( ! $ttw_event_end ) {
				$ttw_event_end = $ttw_event_start;
			}

			$ttw_event_date = $ttw_event_start ? date_i18n( 'M d', $ttw_event_start ) : '';
			if ( $ttw_event_start && $ttw_event_end && gmdate( 'Ymd', $ttw_event_start ) !== gmdate( 'Ymd', $ttw_event_end ) ) {
				$ttw_event_date .= ' - ' . date_i18n( 'M d, Y', $ttw_event_end );
			} elseif ( $ttw_event_start ) {
				$ttw_event_date = date_i18n( 'M d, Y', $ttw_event_start );
			}

			$ttw_event_items[] = array(
				'title' => get_the_title(),
				'url'   => get_permalink(),
				'logo'  => get_the_post_thumbnail_url( $ttw_event_id, 'medium' ),
				'date'  => $ttw_event_date,
				'venue' => ! is_wp_error( $ttw_event_terms ) && ! empty( $ttw_event_terms ) ? $ttw_event_terms[0] : __( 'Venue to be announced', 'ttw' ),
			);
		}
		wp_reset_postdata();
	}
}


$ttw_video_items       = array();
$ttw_video_channel_url = home_url( '/videos/' );

if ( class_exists( 'TTW_Form_Video_Plugin' ) ) {
	$ttw_video_channel_url = TTW_Form_Video_Plugin::get_channel_link();
	$ttw_plugin_videos     = TTW_Form_Video_Plugin::get_latest_videos( 8 );

	foreach ( $ttw_plugin_videos as $ttw_video ) {
		$ttw_video_items[] = array(
			'title' => ! empty( $ttw_video['headline'] ) ? $ttw_video['headline'] : __( 'Travel video', 'ttw' ),
			'url'   => ! empty( $ttw_video['video_link'] ) ? $ttw_video['video_link'] : '#',
			'image' => ! empty( $ttw_video['image_url'] ) ? $ttw_video['image_url'] : '',
		);
	}
}

if ( empty( $ttw_video_channel_url ) ) {
	$ttw_video_channel_url = home_url( '/videos/' );
}
// Array offsets start at zero: banners use videos 1–3; the list uses videos 4–7.
$ttw_video_banner_items = array_slice( $ttw_video_items,1, 3 );
$ttw_video_list_items   = array_slice( $ttw_video_items, 3, 4 );

$ttw_interactions_category_id  = 191320;
$ttw_interactions_category_url = get_category_link( $ttw_interactions_category_id );
$ttw_interaction_items         = $ttw_get_unique_home_news( $ttw_interactions_category_id, 3 );

if ( is_wp_error( $ttw_interactions_category_url ) ) {
	$ttw_interactions_category_url = '#';
}

$ttw_interaction_pages = array( array_slice( $ttw_interaction_items, 0, 3 ) );
$ttw_in_focus          = array( 'name' => '', 'designation' => '', 'description' => '', 'image' => '', 'link' => '' );

if ( class_exists( 'TTW_Form_Video_Plugin' ) ) {
	$ttw_plugin_in_focus = TTW_Form_Video_Plugin::get_in_focus();
	if ( ! empty( $ttw_plugin_in_focus['name'] ) || ! empty( $ttw_plugin_in_focus['description'] ) ) {
		$ttw_in_focus = array_merge( $ttw_in_focus, $ttw_plugin_in_focus );
	}
}

$ttw_luxury_category_id  = 192414;
$ttw_luxury_category_url = get_category_link( $ttw_luxury_category_id );
$ttw_luxury_items        = $ttw_get_unique_home_news( $ttw_luxury_category_id, 6 );
$ttw_home_video_ad_code  = apply_filters( 'ttw_home_video_ad_code', '' );

if ( is_wp_error( $ttw_luxury_category_url ) ) {
	$ttw_luxury_category_url = '#';
}


?>

<?php /* START: Section: Site Main */ ?>
<main id="primary-content" class="site-main">
	<div class="container">
		<?php ttw_ad_slot( 'home-top' ); ?>
	</div>

	<div class="container content-layout content-layout--top-spaced">

<?php /* START: Section: Main Content Column */ ?>
		<div class="content-layout__main">

			<?php if ( $ttw_banner_items || $ttw_side_items ) : ?>
<?php /* START: Section: Latest Travel News */ ?>
			<section class="home-section latest-news" aria-label="<?php esc_attr_e( 'Latest Travel News', 'ttw' ); ?>">
				<div class="latest-news__box">
					<h1 class="section-title"><a href="<?php echo esc_url( ttw_section_category_url( $ttw_news_category_id ) ); ?>"><?php esc_html_e( 'Latest Travel News', 'ttw' ); ?></a></h1>

					<div class="latest-news__grid">

					<div class="news-carousel">
						<?php foreach ( $ttw_banner_items as $ttw_i => $ttw_item ) : ?>
							<div class="news-carousel__slide<?php echo 0 === $ttw_i ? ' is-active' : ''; ?>">
								<div class="news-carousel__placeholder" aria-hidden="true">
									<svg viewBox="0 0 24 24"><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5v-13Zm2 11.5 4-4.5 3 3 4-5 4.5 5V6H6v11Z" fill="currentColor"/></svg>
								</div>
								<?php if ( ! empty( $ttw_item['image'] ) ) : ?>
									<img
										src="<?php echo esc_url( $ttw_item['image'] ); ?>"
										<?php echo ttw_news_image_attributes( $ttw_item, '(max-width: 767px) calc(100vw - 64px), (max-width: 1100px) 60vw, 640px' ); ?>
										alt="<?php echo esc_attr( $ttw_item['title'] ); ?>"
										<?php echo 0 === $ttw_i ? 'loading="eager" fetchpriority="high" data-no-lazy="1"' : 'loading="lazy"'; ?>
										onerror="this.remove();"
									>
								<?php endif; ?>
								<div class="news-carousel__overlay">
									<h3 class="news-carousel__title">
										<a href="<?php echo esc_url( $ttw_item['url'] ); ?>"><?php echo esc_html( $ttw_item['title'] ); ?></a>
									</h3>
									<p class="news-carousel__excerpt"><?php echo esc_html( $ttw_item['excerpt'] ); ?></p>
									<div class="news-carousel__meta">
										<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M12 7v5l3.5 2" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
										<span><?php echo esc_html( $ttw_item['time'] ); ?></span>
									</div>
								</div>
							</div>
						<?php endforeach; ?>

					</div><!-- .news-carousel -->

					<div class="news-side-list">
						<?php foreach ( $ttw_side_items as $ttw_item ) : ?>
							<a href="<?php echo esc_url( $ttw_item['url'] ); ?>" class="news-side-card">
								<div class="news-side-card__media">
									<span class="news-side-card__placeholder" aria-hidden="true">
										<svg viewBox="0 0 24 24"><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5v-13Zm2 11.5 4-4.5 3 3 4-5 4.5 5V6H6v11Z" fill="currentColor"/></svg>
									</span>
									<?php if ( ! empty( $ttw_item['image'] ) ) : ?>
										<img src="<?php echo esc_url( $ttw_item['image'] ); ?>"<?php echo ttw_news_image_attributes( $ttw_item, '110px' ); ?> alt="" loading="lazy" width="110" height="80" onerror="this.remove();">
									<?php endif; ?>
								</div>
								<div class="news-side-card__body">
									<h4 class="news-side-card__title"><?php echo esc_html( $ttw_item['title'] ); ?></h4>
									<div class="news-side-card__meta">
										<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M12 7v5l3.5 2" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
										<span><?php echo esc_html( $ttw_item['time'] ); ?></span>
									</div>
								</div>
							</a>
						<?php endforeach; ?>
					</div><!-- .news-side-list -->

					</div><!-- .latest-news__grid -->
				</div><!-- .latest-news__box -->
			</section>
<?php /* END: Section: Latest Travel News */ ?>
			<?php endif; ?>

			<?php /* START: Section: Advertisement Slot */
ttw_ad_slot( 'home-bottom' );
/* END: Section: Advertisement Slot */ ?>





			<?php if ( $ttw_mice_items ) : ?>
<?php /* START: Section: Meeting And Event Industry News */ ?>
			<section class="home-section mice-news" aria-labelledby="mice-news-title">
				<div class="mice-news__box">
					<h2 class="section-title" id="mice-news-title"><?php esc_html_e( 'Meeting And Event Industry', 'ttw' ); ?></h2>

					<div class="mice-news__inner">
						<div class="mice-news__header">
							<p class="mice-news__kicker"><?php esc_html_e( 'Latest updates, trends and insights from the global MICE industry.', 'ttw' ); ?></p>
							<a class="mice-news__view-all" href="<?php echo esc_url( $ttw_mice_category_url ); ?>">
								<span><?php esc_html_e( 'View all', 'ttw' ); ?></span>
								<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
							</a>
						</div>

						<div class="mice-news__grid">
							<div class="mice-feature-carousel">
								<div class="mice-feature-carousel__track">
									<?php foreach ( $ttw_mice_banner_items as $ttw_i => $ttw_mice_lead ) : ?>
										<a class="mice-feature-card<?php echo 0 === $ttw_i ? ' is-active' : ''; ?>" href="<?php echo esc_url( $ttw_mice_lead['url'] ); ?>">
											<div class="mice-feature-card__media">
												<span class="travel-news-placeholder" aria-hidden="true">
													<svg viewBox="0 0 24 24"><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5v-13Zm2 11.5 4-4.5 3 3 4-5 4.5 5V6H6v11Z" fill="currentColor"/></svg>
												</span>
												<?php if ( ! empty( $ttw_mice_lead['image'] ) ) : ?>
													<img src="<?php echo esc_url( $ttw_mice_lead['image'] ); ?>"<?php echo ttw_news_image_attributes( $ttw_mice_lead, '(max-width: 767px) calc(100vw - 64px), (max-width: 1100px) 60vw, 640px' ); ?> alt="<?php echo esc_attr( $ttw_mice_lead['title'] ); ?>" loading="lazy" width="640" height="360" onerror="this.remove();">
												<?php endif; ?>
											</div>
											<div class="mice-feature-card__body">
												<h3 class="mice-feature-card__title"><?php echo esc_html( $ttw_mice_lead['title'] ); ?></h3>
												<p class="mice-feature-card__excerpt"><?php echo esc_html( $ttw_mice_lead['excerpt'] ); ?></p>
												<span class="travel-news-time"><?php echo esc_html( $ttw_mice_lead['time'] ); ?></span>
											</div>
										</a>
									<?php endforeach; ?>
								</div>

							</div>

							<div class="mice-news-list">
								<?php foreach ( $ttw_mice_list_items as $ttw_i => $ttw_mice_item ) : ?>
									<a class="mice-list-card mice-list-card--<?php echo esc_attr( ( $ttw_i % 4 ) + 1 ); ?>" href="<?php echo esc_url( $ttw_mice_item['url'] ); ?>">
										<span class="mice-list-card__media" aria-hidden="true">
											<?php if ( ! empty( $ttw_mice_item['image'] ) ) : ?>
												<img src="<?php echo esc_url( $ttw_mice_item['image'] ); ?>"<?php echo ttw_news_image_attributes( $ttw_mice_item, '(max-width: 767px) 58px, 72px' ); ?> alt="" loading="lazy" width="96" height="72" onerror="this.remove();">
											<?php else : ?>
												<svg viewBox="0 0 24 24"><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5v-13Zm2 11.5 4-4.5 3 3 4-5 4.5 5V6H6v11Z" fill="currentColor"/></svg>
											<?php endif; ?>
										</span>
										<span class="mice-list-card__content">
											<h3 class="mice-list-card__title"><?php echo esc_html( $ttw_mice_item['title'] ); ?></h3>
											<span class="travel-news-time"><?php echo esc_html( $ttw_mice_item['time'] ); ?></span>
										</span>
									</a>
								<?php endforeach; ?>
							</div>
						</div>
					</div>
				</div>
			</section>
<?php /* END: Section: Meeting And Event Industry News */ ?>
			<?php endif; ?>

			<?php if ( array_filter( array_column( $ttw_pick_tabs, 'items' ) ) ) : ?>
<?php /* START: Section: Top Picks */ ?>
			<section class="home-section category-picks" aria-labelledby="category-picks-title" data-category-picks>
				<div class="category-picks__box">
					<h2 class="section-title" id="category-picks-title"><?php esc_html_e( 'Top Picks', 'ttw' ); ?></h2>

					<div class="category-picks__inner">
						<?php ttw_render_picks_view_all( ttw_section_category_url( $ttw_pick_tabs[0]['id'] ) ); ?>
						<div class="category-picks__tabs" role="tablist" aria-label="<?php esc_attr_e( 'Top pick categories', 'ttw' ); ?>">
							<?php foreach ( $ttw_pick_tabs as $ttw_i => $ttw_pick_tab ) : ?>
								<button
									type="button"
									class="category-picks__tab<?php echo 0 === $ttw_i ? ' is-active' : ''; ?>"
									role="tab"
									id="category-picks-tab-<?php echo esc_attr( $ttw_pick_tab['key'] ); ?>"
									aria-controls="category-picks-panel-<?php echo esc_attr( $ttw_pick_tab['key'] ); ?>"
									aria-selected="<?php echo 0 === $ttw_i ? 'true' : 'false'; ?>"
									data-category-pick-tab="<?php echo esc_attr( $ttw_pick_tab['key'] ); ?>"
									data-category-url="<?php echo esc_url( ttw_section_category_url( $ttw_pick_tab['id'] ) ); ?>"
								>
									<?php echo esc_html( $ttw_pick_tab['name'] ); ?>
								</button>
							<?php endforeach; ?>
						</div>

						<div class="category-picks__panels">
							<?php foreach ( $ttw_pick_tabs as $ttw_i => $ttw_pick_tab ) : ?>
								<?php
								$ttw_pick_items = $ttw_pick_tab['items'];
								?>
								<div
									class="category-picks__panel<?php echo 0 === $ttw_i ? ' is-active' : ''; ?>"
									id="category-picks-panel-<?php echo esc_attr( $ttw_pick_tab['key'] ); ?>"
									role="tabpanel"
									aria-labelledby="category-picks-tab-<?php echo esc_attr( $ttw_pick_tab['key'] ); ?>"
									<?php echo 0 === $ttw_i ? '' : 'hidden'; ?>
									data-category-pick-panel="<?php echo esc_attr( $ttw_pick_tab['key'] ); ?>"
								>
									<div class="category-picks-grid">
										<?php foreach ( array_slice( $ttw_pick_items, 0, 3 ) as $ttw_pick_item ) : ?>
											<a class="category-picks-card" href="<?php echo esc_url( $ttw_pick_item['url'] ); ?>">
												<div class="category-picks-card__media">
													<span class="travel-news-placeholder" aria-hidden="true">
														<svg viewBox="0 0 24 24"><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5v-13Zm2 11.5 4-4.5 3 3 4-5 4.5 5V6H6v11Z" fill="currentColor"/></svg>
													</span>
													<?php if ( ! empty( $ttw_pick_item['image'] ) ) : ?>
													<img src="<?php echo esc_url( $ttw_pick_item['image'] ); ?>"<?php echo ttw_news_image_attributes( $ttw_pick_item, '(max-width: 767px) calc((100vw - 74px) / 2), 320px' ); ?> alt="" loading="lazy" width="320" height="190" onerror="this.remove();">
													<?php endif; ?>
													<span class="category-picks-card__time travel-news-time"><?php echo esc_html( $ttw_pick_item['time'] ); ?></span>
												</div>
												<div class="category-picks-card__body">
													<h3 class="category-picks-card__title"><?php echo esc_html( $ttw_pick_item['title'] ); ?></h3>
												</div>
											</a>
										<?php endforeach; ?>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
			</section>
<?php /* END: Section: Top Picks */ ?>
			<?php endif; ?>



			<?php if ( $ttw_interaction_items || $ttw_in_focus['name'] || $ttw_in_focus['description'] ) : ?>
<?php /* START: Section: Interactions And In Focus */ ?>
			<section class="home-section insight-duo" aria-label="<?php esc_attr_e( 'Interactions and In Focus', 'ttw' ); ?>">
				<div class="insight-duo__grid">
<?php /* START: Section: Interactions */ ?>
					<div class="insight-panel interactions-panel">
						<h2 class="section-title"><?php esc_html_e( 'Interactions', 'ttw' ); ?></h2>
						<div class="insight-panel__heading">
							<p class="insight-panel__kicker"><?php esc_html_e( 'Fresh voices from travel leaders.', 'ttw' ); ?></p>
							<a class="insight-panel__view-all" href="<?php echo esc_url( $ttw_interactions_category_url ); ?>">
								<span><?php esc_html_e( 'View all', 'ttw' ); ?></span>
								<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
							</a>

						</div>

						<div class="interactions-slider">
							<div class="interactions-slider__track">
								<?php foreach ( $ttw_interaction_pages as $ttw_page_index => $ttw_interaction_page ) : ?>
									<div class="interactions-slide<?php echo 0 === $ttw_page_index ? ' is-active' : ''; ?>">
										<?php foreach ( $ttw_interaction_page as $ttw_interaction ) : ?>
											<a class="interaction-card" href="<?php echo esc_url( $ttw_interaction['url'] ); ?>">
												<div class="interaction-card__media">
													<span class="news-card-placeholder" aria-hidden="true">
														<svg viewBox="0 0 24 24"><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5v-13Zm2 11.5 4-4.5 3 3 4-5 4.5 5V6H6v11Z" fill="currentColor"/></svg>
													</span>
													<?php if ( ! empty( $ttw_interaction['image'] ) ) : ?>
														<img src="<?php echo esc_url( $ttw_interaction['image'] ); ?>"<?php echo ttw_news_image_attributes( $ttw_interaction, '(max-width: 767px) calc(100vw - 64px), 320px' ); ?> alt="<?php echo esc_attr( $ttw_interaction['title'] ); ?>" loading="lazy" onerror="this.remove();">
													<?php endif; ?>
												</div>
												<div class="interaction-card__body">
													<h3><?php echo esc_html( $ttw_interaction['title'] ); ?></h3>
													<div class="interaction-card__meta">
														<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2"/><path d="M12 7v5l3 2" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
														<span><?php echo esc_html( $ttw_interaction['time'] ); ?></span>
													</div>
												</div>
											</a>
										<?php endforeach; ?>
									</div>
								<?php endforeach; ?>
							</div>
						</div>
					</div>
<?php /* END: Section: Interactions */ ?>

					<?php if ( $ttw_in_focus['name'] || $ttw_in_focus['description'] ) : ?>
<?php /* START: Section: In Focus */ ?>
					<div class="insight-panel in-focus-panel">
						<h2 class="section-title"><?php esc_html_e( 'In Focus', 'ttw' ); ?></h2>

						<div class="in-focus-card">
							<div class="in-focus-card__hero">
								<div class="in-focus-card__portrait">
									<span class="news-card-placeholder" aria-hidden="true">
										<svg viewBox="0 0 24 24"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-7 8a7 7 0 0 1 14 0H5Z" fill="currentColor"/></svg>
									</span>
									<?php if ( ! empty( $ttw_in_focus['image'] ) ) : ?>
										<img src="<?php echo esc_url( $ttw_in_focus['image'] ); ?>" alt="<?php echo esc_attr( $ttw_in_focus['name'] ); ?>" loading="lazy" onerror="this.remove();">
									<?php endif; ?>
								</div>
								<div class="in-focus-card__person">
									<span class="in-focus-card__quote" aria-hidden="true">&ldquo;</span>
									<h3><?php echo esc_html( $ttw_in_focus['name'] ); ?></h3>
									<?php if ( ! empty( $ttw_in_focus['designation'] ) ) : ?>
										<p><?php echo esc_html( $ttw_in_focus['designation'] ); ?></p>
									<?php endif; ?>
								</div>
							</div>

							<div class="in-focus-card__body">
								<p><?php echo esc_html( $ttw_in_focus['description'] ); ?></p>
								<?php if ( $ttw_in_focus['link'] && '#' !== $ttw_in_focus['link'] ) : ?>
								<a class="in-focus-card__button" href="<?php echo esc_url( $ttw_in_focus['link'] ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Read more about %s', 'ttw' ), $ttw_in_focus['name'] ) ); ?>">
									<span><?php esc_html_e( 'Read more', 'ttw' ); ?></span>
									<span class="screen-reader-text"><?php echo esc_html( sprintf( __( ' about %s', 'ttw' ), $ttw_in_focus['name'] ) ); ?></span>
									<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
								</a>
								<?php endif; ?>
							</div>
						</div>
					</div>
<?php /* END: Section: In Focus */ ?>
					<?php endif; ?>
				</div>
			</section>
<?php /* END: Section: Interactions And In Focus */ ?>
			<?php endif; ?>

			<?php if ( $ttw_luxury_items ) : ?>
<?php /* START: Section: Luxury Travel */ ?>
			<section class="home-section luxury-travel" aria-labelledby="luxury-travel-title">
				<div class="luxury-travel__box">
					<h2 class="section-title" id="luxury-travel-title"><?php esc_html_e( 'Luxury Travel', 'ttw' ); ?></h2>

					<div class="luxury-travel__header">
						<p class="luxury-travel__kicker"><?php esc_html_e( 'Curated experiences, exclusive stays and unforgettable journeys.', 'ttw' ); ?></p>
						<a class="luxury-travel__view-all" href="<?php echo esc_url( $ttw_luxury_category_url ); ?>">
							<span><?php esc_html_e( 'View all', 'ttw' ); ?></span>
							<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</a>
					</div>

					<div class="luxury-travel__rail" data-luxury-rail>
						<button type="button" class="luxury-travel__nav luxury-travel__nav--prev" data-luxury-prev aria-label="<?php esc_attr_e( 'Previous luxury travel', 'ttw' ); ?>">
							<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 6-6 6 6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</button>

						<div class="luxury-travel__viewport">
							<div class="luxury-travel__grid" data-luxury-track>
								<?php foreach ( $ttw_luxury_items as $ttw_luxury_item ) : ?>
									<a class="luxury-card" href="<?php echo esc_url( $ttw_luxury_item['url'] ); ?>">
										<div class="luxury-card__media">
											<span class="luxury-card__placeholder" aria-hidden="true">
												<svg viewBox="0 0 24 24"><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5v-13Zm2 11.5 4-4.5 3 3 4-5 4.5 5V6H6v11Z" fill="currentColor"/></svg>
											</span>
											<?php if ( ! empty( $ttw_luxury_item['image'] ) ) : ?>
												<img src="<?php echo esc_url( $ttw_luxury_item['image'] ); ?>"<?php echo ttw_news_image_attributes( $ttw_luxury_item, '(max-width: 767px) calc(100vw - 64px), 320px' ); ?> alt="<?php echo esc_attr( $ttw_luxury_item['title'] ); ?>" loading="lazy" onerror="this.remove();">
											<?php endif; ?>
										</div>
										<div class="luxury-card__content">
											<span class="luxury-card__date">
												<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2"/><path d="M12 7v5l3 2" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
												<?php echo esc_html( $ttw_luxury_item['time'] ); ?>
											</span>
											<h3><?php echo esc_html( $ttw_luxury_item['title'] ); ?></h3>
											<span class="luxury-card__arrow" aria-hidden="true">
												<svg viewBox="0 0 24 24"><path d="M5 12h14m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
											</span>
										</div>
									</a>
								<?php endforeach; ?>
							</div>
						</div>

						<button type="button" class="luxury-travel__nav luxury-travel__nav--next" data-luxury-next aria-label="<?php esc_attr_e( 'Next luxury travel', 'ttw' ); ?>">
							<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</button>
					</div>
				</div>
			</section>
<?php /* END: Section: Luxury Travel */ ?>
			<?php endif; ?>

			<?php if ( $ttw_event_items ) : ?>
<?php /* START: Section: Travel Events */ ?>
			<section class="home-section travel-events" aria-labelledby="travel-events-title">
				<div class="travel-events__box">
					<h2 class="section-title" id="travel-events-title"><?php esc_html_e( 'Travel Events', 'ttw' ); ?></h2>

					<div class="travel-events__header">
						<p class="travel-events__kicker"><?php esc_html_e( 'Upcoming industry events, exhibitions and global travel forums.', 'ttw' ); ?></p>
						<a class="travel-events__view-all" href="<?php echo esc_url( $ttw_events_url ); ?>">
							<span><?php esc_html_e( 'View all', 'ttw' ); ?></span>
							<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</a>
					</div>

					<div class="travel-events__rail" data-events-rail>
						<button type="button" class="travel-events__nav travel-events__nav--prev" data-events-prev aria-label="<?php esc_attr_e( 'Previous travel events', 'ttw' ); ?>">
							<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 6-6 6 6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</button>

						<div class="travel-events__viewport">
							<div class="travel-events__track" data-events-track>
								<?php foreach ( $ttw_event_items as $ttw_event_item ) : ?>
									<a class="travel-event-card" href="<?php echo esc_url( $ttw_event_item['url'] ); ?>">
										<div class="travel-event-card__logo">
											<span class="travel-event-card__placeholder" aria-hidden="true">
												<svg viewBox="0 0 24 24"><path d="M7 3v3m10-3v3M4.5 9h15M6 5h12a1.5 1.5 0 0 1 1.5 1.5v12A1.5 1.5 0 0 1 18 20H6a1.5 1.5 0 0 1-1.5-1.5v-12A1.5 1.5 0 0 1 6 5Z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
											</span>
											<?php if ( ! empty( $ttw_event_item['logo'] ) ) : ?>
												<img src="<?php echo esc_url( $ttw_event_item['logo'] ); ?>" alt="" loading="lazy" width="84" height="64" onerror="this.remove();">
											<?php endif; ?>
										</div>
										<div class="travel-event-card__body">
											<h3><?php echo esc_html( $ttw_event_item['title'] ); ?></h3>
											<p class="travel-event-card__date"><?php echo esc_html( $ttw_event_item['date'] ); ?></p>
											<p class="travel-event-card__venue"><?php echo esc_html( sprintf( __( 'Venue: %s', 'ttw' ), $ttw_event_item['venue'] ) ); ?></p>
										</div>
									</a>
								<?php endforeach; ?>
							</div>
						</div>

						<button type="button" class="travel-events__nav travel-events__nav--next" data-events-next aria-label="<?php esc_attr_e( 'Next travel events', 'ttw' ); ?>">
							<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</button>
					</div>
				</div>
			</section>
<?php /* END: Section: Travel Events */ ?>
			<?php endif; ?>

			<?php
			ob_start();
			/* START: Section: Advertisement Slot */
ttw_ad_slot( 'home-video', $ttw_home_video_ad_code );
/* END: Section: Advertisement Slot */
			$ttw_home_video_ad_markup = trim( ob_get_clean() );
			if ( '' !== $ttw_home_video_ad_markup ) :
				?>
<?php /* START: Section: Video Advertisement */ ?>
				<section class="home-section home-video-ad" aria-label="<?php esc_attr_e( 'Video advertisement', 'ttw' ); ?>">
					<div class="home-video-ad__box">
						<?php echo $ttw_home_video_ad_markup; // phpcs:ignore WordPress.Security.EscapeOutput -- third-party ad network markup rendered through ttw_ad_slot(). ?>
					</div>
				</section>
<?php /* END: Section: Video Advertisement */ ?>
			<?php endif; ?>



		</div><?php /* END: Section: Main Content Column */ ?>
<!-- .content-layout__main -->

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

<?php
/* START: Section: Footer Include */
get_footer();
/* END: Section: Footer Include */

/* END: File: Front Page */
