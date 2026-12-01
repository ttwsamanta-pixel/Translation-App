<?php
/* START: File: Single */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* START: Section: Header Include */
get_header();
/* END: Section: Header Include */

while ( have_posts() ) :
	the_post();

	$ttw_categories       = get_the_category();
	$ttw_primary_category = ! empty( $ttw_categories ) ? $ttw_categories[0] : null;
	$ttw_word_count       = str_word_count( wp_strip_all_tags( get_the_content() ) );
	$ttw_reading_minutes  = max( 1, (int) ceil( $ttw_word_count / 200 ) );
	$ttw_permalink        = get_permalink();
	$ttw_title            = get_the_title();
	$ttw_author_id        = (int) get_the_author_meta( 'ID' );
	$ttw_author_avatar    = get_the_author_meta( 'sabox-profile-image', $ttw_author_id );
	$ttw_author_url       = get_author_posts_url( $ttw_author_id );
	$ttw_article_timezone = new DateTimeZone( 'Asia/Kolkata' );
	$ttw_published_date   = get_post_datetime( get_the_ID(), 'date', 'gmt' );
	$ttw_modified_date    = get_post_datetime( get_the_ID(), 'modified', 'gmt' );
	// Drafts can have zero GMT dates; use their local dates before formatting.
	$ttw_published_date = $ttw_published_date ?: get_post_datetime( get_the_ID(), 'date', 'local' );
	$ttw_modified_date  = $ttw_modified_date ?: get_post_datetime( get_the_ID(), 'modified', 'local' );
	$ttw_published_date = $ttw_published_date ?: $ttw_modified_date ?: current_datetime();
	$ttw_modified_date  = $ttw_modified_date ?: $ttw_published_date;
	$ttw_published_time = $ttw_published_date->getTimestamp();
	$ttw_modified_time  = $ttw_modified_date->getTimestamp();
	$ttw_is_updated       = $ttw_modified_time > ( $ttw_published_time + MINUTE_IN_SECONDS );

	$ttw_published_date = $ttw_published_date->setTimezone( $ttw_article_timezone );
	$ttw_modified_date  = $ttw_modified_date->setTimezone( $ttw_article_timezone );

	$ttw_exact_date = static function ( $date ) {
		$offset       = $date->format( 'P' );
		$offset_parts = explode( ':', substr( $offset, 1 ) );
		$offset_label = sprintf(
			'GMT%s%d:%s',
			substr( $offset, 0, 1 ),
			(int) $offset_parts[0],
			$offset_parts[1]
		);

		return $date->format( 'M j, Y H:i' ) . ' ' . $offset_label;
	};

	// Add single article ad code in these variables when needed. Empty values do not render any ad space.
	$ttw_single_ad_top     = '';
	$ttw_single_ad_after   = '';
	$ttw_single_ad_bottom  = '';
	if ( ! ttw_is_sponsored_view() ) {
		ob_start();
		ttw_ad_slot( 'single-top' );
		$ttw_single_ad_top = ob_get_clean();
	}
	?>

<?php /* START: Section: Site Main */ ?>
	<main id="primary-content" class="site-main single-news-page">
		<?php if ( '' !== trim( $ttw_single_ad_top ) ) : ?>
<?php /* START: Section: Single News Top Ad */ ?>
			<section class="single-news-top-ad" aria-label="<?php esc_attr_e( 'Advertisement', 'ttw' ); ?>">
				<div class="container">
<?php /* START: Section: Article Advertisement */ ?>
					<div class="single-ad single-ad--top">
						<?php echo do_shortcode( $ttw_single_ad_top ); ?>
					</div>
<?php /* END: Section: Article Advertisement */ ?>
				</div>
			</section>
<?php /* END: Section: Single News Top Ad */ ?>
		<?php endif; ?>

		<div class="container content-layout single-news-layout">
<?php /* START: Section: Article */ ?>
			<article <?php post_class( 'content-layout__main single-news-article' ); ?>>
<?php /* START: Section: Single News Breadcrumb */ ?>
				<nav class="single-news-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'ttw' ); ?>">
					<?php if ( function_exists( 'aioseo_breadcrumbs' ) ) : ?>
						<?php aioseo_breadcrumbs(); ?>
					<?php else : ?>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'ttw' ); ?></a>
						<span aria-hidden="true">/</span>
						<a href="<?php echo esc_url( home_url( '/news/' ) ); ?>"><?php esc_html_e( 'News', 'ttw' ); ?></a>
						<?php if ( $ttw_primary_category ) : ?>
							<span aria-hidden="true">/</span>
							<a href="<?php echo esc_url( get_category_link( $ttw_primary_category ) ); ?>"><?php echo esc_html( $ttw_primary_category->name ); ?></a>
						<?php endif; ?>
						<span aria-hidden="true">/</span>
						<span><?php the_title(); ?></span>
					<?php endif; ?>
				</nav>
<?php /* END: Section: Single News Breadcrumb */ ?>

<?php /* START: Section: Single News Header */ ?>
				<header class="single-news-header">
					<h1><?php the_title(); ?></h1>

<?php /* START: Section: Author, Date And Reading Time */ ?>
					<div class="single-news-meta">
						<div class="single-news-meta__left">
							<div class="single-news-author">
								<a class="single-news-author__avatar-wrap" href="<?php echo esc_url( $ttw_author_url ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'View articles by %s', 'ttw' ), get_the_author() ) ); ?>">
									<?php if ( $ttw_author_avatar ) : ?>
										<img class="single-news-author__avatar" src="<?php echo esc_url( $ttw_author_avatar ); ?>"<?php echo ttw_single_author_image_attributes( $ttw_author_avatar ); ?> alt="<?php echo esc_attr( get_the_author() ); ?>" width="44" height="44">
									<?php else : ?>
										<?php echo get_avatar( $ttw_author_id, 44, '', get_the_author(), array( 'class' => 'single-news-author__avatar' ) ); ?>
									<?php endif; ?>
								</a>
								<span>
									<span class="single-news-meta__label"><?php esc_html_e( 'Written by', 'ttw' ); ?></span>
									<strong><a href="<?php echo esc_url( $ttw_author_url ); ?>"><?php echo esc_html( get_the_author() ); ?></a></strong>
								</span>
							</div>

							<details class="single-news-date">
								<summary>
									<svg class="single-news-date__clock" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 7v5l3 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
									<?php if ( $ttw_is_updated ) : ?>
										<time datetime="<?php echo esc_attr( $ttw_modified_date->format( DATE_W3C ) ); ?>"><?php echo esc_html( $ttw_modified_date->format( 'M j, Y' ) ); ?></time>
									<?php else : ?>
										<time datetime="<?php echo esc_attr( $ttw_published_date->format( DATE_W3C ) ); ?>"><?php echo esc_html( $ttw_published_date->format( 'M j, Y' ) ); ?></time>
									<?php endif; ?>
									<svg class="single-news-date__chevron" viewBox="0 0 20 20" aria-hidden="true"><path d="m6 8 4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
								</summary>
								<div class="single-news-date__details">
									<?php if ( $ttw_is_updated ) : ?>
										<p><strong><?php esc_html_e( 'Updated', 'ttw' ); ?></strong> <time datetime="<?php echo esc_attr( $ttw_modified_date->format( DATE_W3C ) ); ?>"><?php echo esc_html( $ttw_exact_date( $ttw_modified_date ) ); ?></time></p>
									<?php endif; ?>
									<p><strong><?php esc_html_e( 'Published', 'ttw' ); ?></strong> <time datetime="<?php echo esc_attr( $ttw_published_date->format( DATE_W3C ) ); ?>"><?php echo esc_html( $ttw_exact_date( $ttw_published_date ) ); ?></time></p>
								</div>
							</details>

							<span class="single-news-meta__item">
								<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h12M4 18h9" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
								<?php
								printf(
									esc_html( _n( '%s min to read', '%s mins to read', $ttw_reading_minutes, 'ttw' ) ),
									esc_html( number_format_i18n( $ttw_reading_minutes ) )
								);
								?>
							</span>
						</div>

<?php /* START: Section: Google Preferred Source */ ?>
						<div class="single-news-preferred-source">
							<div google-add-preferred-source-btn data-lang="en"></div>
						</div>
<?php /* END: Section: Google Preferred Source */ ?>
					</div>
<?php /* END: Section: Author, Date And Reading Time */ ?>
				</header>
<?php /* END: Section: Single News Header */ ?>

<?php /* START: Section: Article Body Content */ ?>
				<div class="single-news-content">
					<?php the_content(); ?>
				</div>
<?php /* END: Section: Article Body Content */ ?>

				<?php
				$ttw_tags = get_the_tags();
				if ( $ttw_tags ) :
					?>
<?php /* START: Section: Article Tags */ ?>
					<div class="single-news-tags">
						<span><?php esc_html_e( 'Tags:', 'ttw' ); ?></span>
						<?php foreach ( $ttw_tags as $ttw_tag ) : ?>
							<a href="<?php echo esc_url( get_tag_link( $ttw_tag ) ); ?>"><?php echo esc_html( $ttw_tag->name ); ?></a>
						<?php endforeach; ?>
					</div>
<?php /* END: Section: Article Tags */ ?>
				<?php endif; ?>

<?php /* START: Section: Article Sharing Links */ ?>
				<div class="single-news-share">
					<span><?php esc_html_e( 'Share on:', 'ttw' ); ?></span>
					<a class="single-news-share__link single-news-share__link--facebook" href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( $ttw_permalink ) ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Share on Facebook', 'ttw' ); ?>">f</a>
					<a class="single-news-share__link single-news-share__link--x" href="<?php echo esc_url( 'https://twitter.com/intent/tweet?url=' . rawurlencode( $ttw_permalink ) . '&text=' . rawurlencode( $ttw_title ) ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Share on X', 'ttw' ); ?>">X</a>
					<a class="single-news-share__link single-news-share__link--linkedin" href="<?php echo esc_url( 'https://www.linkedin.com/shareArticle?mini=true&url=' . rawurlencode( $ttw_permalink ) . '&title=' . rawurlencode( $ttw_title ) ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Share on LinkedIn', 'ttw' ); ?>">in</a>
					<a class="single-news-share__link single-news-share__link--whatsapp" href="<?php echo esc_url( 'https://api.whatsapp.com/send?text=' . rawurlencode( $ttw_title . ' ' . $ttw_permalink ) ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Share on WhatsApp', 'ttw' ); ?>">w</a>
					<a class="single-news-share__link single-news-share__link--email" href="<?php echo esc_url( 'mailto:?subject=' . rawurlencode( $ttw_title ) . '&body=' . rawurlencode( $ttw_permalink ) ); ?>" aria-label="<?php esc_attr_e( 'Share by email', 'ttw' ); ?>">
						<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16v12H4V6Zm0 1 8 6 8-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
					</a>
					<button class="single-news-share__link single-news-share__link--copy" type="button" onclick="navigator.clipboard && navigator.clipboard.writeText('<?php echo esc_js( $ttw_permalink ); ?>');" aria-label="<?php esc_attr_e( 'Copy article link', 'ttw' ); ?>">
						<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.1 0l2-2a5 5 0 0 0-7.1-7.1l-1.1 1.1M14 11a5 5 0 0 0-7.1 0l-2 2A5 5 0 0 0 12 20.1l1.1-1.1" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
					</button>
				</div>
<?php /* END: Section: Article Sharing Links */ ?>

				<?php if ( ! ttw_is_sponsored_view() && '' !== trim( $ttw_single_ad_after ) ) : ?>
<?php /* START: Section: Article Advertisement */ ?>
					<div class="single-ad single-ad--inline">
						<?php echo do_shortcode( $ttw_single_ad_after ); ?>
					</div>
<?php /* END: Section: Article Advertisement */ ?>
				<?php endif; ?>

				<a class="single-news-app-banner" href="<?php echo esc_url( home_url( '/ttwapp/' ) ); ?>">
					<img src="<?php echo esc_url( TTW_URI . '/uploads/leaderboard-app-design24.jpg' ); ?>" alt="<?php esc_attr_e( 'Download the TTW app', 'ttw' ); ?>" width="728" height="130" loading="lazy" decoding="async">
				</a>

				<?php if ( ! ttw_is_sponsored_view() && '' !== trim( $ttw_single_ad_bottom ) ) : ?>
<?php /* START: Section: Article Advertisement */ ?>
					<div class="single-ad single-ad--inline">
						<?php echo do_shortcode( $ttw_single_ad_bottom ); ?>
					</div>
<?php /* END: Section: Article Advertisement */ ?>
				<?php endif; ?>
			</article>
<?php /* END: Section: Article */ ?>

<?php /* START: Section: Sidebar Column */ ?>
			<div class="content-layout__sidebar">
				<?php /* START: Section: Sidebar Include */
get_sidebar();
/* END: Section: Sidebar Include */ ?>
			</div>
<?php /* END: Section: Sidebar Column */ ?>
		</div>

<?php /* START: Section: Full Width Outbrain Recommendations */ ?>
		<?php if ( ! ttw_is_sponsored_view() ) : ?>
		<div class="container">
			<div class="single-news-outbrain">
				<div class="OUTBRAIN" data-widget-id="GS_1"></div>
			</div>
		</div>
		<?php endif; ?>
<?php /* END: Section: Full Width Outbrain Recommendations */ ?>
	</main>
<?php /* END: Section: Site Main */ ?>

<?php endwhile; ?>

<?php
/* START: Section: Footer Include */
get_footer();
/* END: Section: Footer Include */

/* END: File: Single */
