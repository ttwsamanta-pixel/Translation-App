<?php
/* START: File: Advertise */
/**
 * Template Name: Advertise
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ttw_banner          = TTW_URI . '/uploads/artical-marketing-banner.png';
$ttw_magazine_visual = TTW_URI . '/uploads/Our-Expertise.png';
$ttw_media_kit       = 'https://www.travelandtourworld.com/flipbook/2026/mk26/ttwmk2026.pdf';

if ( ! function_exists( 'ttw_ad_icon_svg' ) ) {
	/* START: Function: Ad Icon Svg (ttw_ad_icon_svg) */
function ttw_ad_icon_svg( $name ) {
		$icons = array(
			'globe'      => '<path d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0 0c2-2.4 3-5.4 3-9s-1-6.6-3-9m0 18c-2-2.4-3-5.4-3-9s1-6.6 3-9M3.6 9h16.8M3.6 15h16.8" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
			'people'     => '<path d="M16 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM8 12a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM3.5 20a4.5 4.5 0 0 1 9 0M12.5 19a4.5 4.5 0 0 1 8-2.8" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
			'document'   => '<path d="M7 3h7l4 4v14H7V3Zm7 0v5h5M10 13h6M10 17h6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
			'chart'      => '<path d="M5 19V9m7 10V5m7 14v-7" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/><path d="M3 21h18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
			'bullhorn'   => '<path d="M4 13h3l9 4V7l-9 4H4v2Zm3 0 1.2 5H11l-1.4-4.3" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M19 9.5a3.2 3.2 0 0 1 0 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
			'handshake'  => '<path d="m8 12 2.2-2.2a2 2 0 0 1 2.7-.1l.7.6a2 2 0 0 0 2.6-.1l.8-.7 3 3-5.8 5.8a2.2 2.2 0 0 1-3.1 0L4 11.2l3-3 1.9 1.9" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>',
			'bookmark'   => '<path d="M7 4h10v16l-5-3-5 3V4Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>',
			'website'    => '<path d="M4 5h16v14H4V5Zm0 4h16M8 13h3M8 16h7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
			'newsletter' => '<path d="M3 6h18v12H3V6Zm2 .8 7 5.2 7-5.2" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
			'share'      => '<path d="M18 8a3 3 0 1 0-2.8-4M6 15a3 3 0 1 0 0 6 3 3 0 0 0 0-6Zm12 0a3 3 0 1 0 0 6 3 3 0 0 0 0-6ZM8.7 16.4l6.6-3.8M8.7 19.6l6.6 3.8" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
		);

		return '<svg viewBox="0 0 24 24" aria-hidden="true">' . ( $icons[ $name ] ?? $icons['document'] ) . '</svg>';
	}
/* END: Function: Ad Icon Svg (ttw_ad_icon_svg) */
}

$ttw_reasons = array(
	array( 'icon' => 'bullhorn', 'title' => 'Increase Brand Visibility', 'text' => 'Get noticed by millions of travel professionals worldwide.' ),
	array( 'icon' => 'people', 'title' => 'Reach Targeted Audience', 'text' => 'Connect with decision-makers across the travel and tourism industry.' ),
	array( 'icon' => 'chart', 'title' => 'Build Credibility', 'text' => 'Be associated with a trusted and respected global travel media brand.' ),
	array( 'icon' => 'handshake', 'title' => 'Drive Business Opportunities', 'text' => 'Generate leads, partnerships and long-term growth for your brand.' ),
);

$ttw_options = array(
	'magazine' => array(
		'icon'  => 'bookmark',
		'title' => 'Magazine Advertising',
		'intro' => 'Be a part of TTW\'s internationally circulated travel trade magazine and get noticed by a global audience of travel professionals. Our magazine is read online and offline at major international travel trade shows, reaching decision-makers worldwide.',
		'items' => array(
			'Ad in Cover Page',
			'Video clip insertion within advertorial',
			'Special Feature',
			'Logo promotion',
			'Full Page Advertisement on magazine Front Page (2598 X 2953 pixels)',
			'Full Page Advertisement on Run-off Page (2598 X 2953 pixels)',
		),
		'button' => 'View Magazine Media Kit',
		'url'    => $ttw_media_kit,
	),
	'website' => array(
		'icon'  => 'website',
		'title' => 'Website Advertising',
		'intro' => 'Showcase your brand across Travel And Tour World\'s digital platform and reach active readers looking for trusted travel trade intelligence.',
		'items' => array(
			'Skyscraper banner on home page (120 X 600 pixels)',
			'Big banner on the website (468 X 60 pixels)',
			'Press release distribution',
			'Video promotion from our website',
		),
		'button' => 'Learn More',
		'url'    => home_url( '/contact/' ),
	),
	'newsletter' => array(
		'icon'  => 'newsletter',
		'title' => 'Newsletter Advertising',
		'intro' => 'Put your campaign inside TTW\'s daily newsletter environment and reach our global travel trade database directly.',
		'items' => array(
			'Big Web Banner in our daily Newsletter (468 X 60 pixels)',
			'Leader-board with brief write-up in our daily newsletter (728 X 90 pixels)',
			'Press release distribution',
			'Exclusive daily newsletters or exclusive e-blast to our readers about your brand to our global database',
		),
		'button' => 'Learn More',
		'url'    => home_url( '/contact/' ),
	),
	'social' => array(
		'icon'  => 'share',
		'title' => 'Social Media Marketing',
		'intro' => 'Amplify your message through TTW\'s social media promotion services and travel industry professional communities.',
		'items' => array(
			'Social Networking in more than 50 sites',
			'LinkedIn marketing services in more than 50 Travel and Tourism industry professionals group',
			'Facebook Marketing Services',
			'Twitter Marketing Services promotion',
			'Dedicated Blog promotion',
		),
		'button' => 'Learn More',
		'url'    => home_url( '/contact/' ),
	),
);

/* START: Section: Header Include */
get_header();
/* END: Section: Header Include */
?>

<?php /* START: Section: Site Main */ ?>
<main id="primary-content" class="site-main advertise-page">
<?php /* START: Section: Ad Hero */ ?>
	<section class="ad-hero" style="background-image:url('<?php echo esc_url( $ttw_banner ); ?>');">
		<div class="container ad-hero__grid">
			<div class="ad-hero__copy">
				<p class="ad-eyebrow"><?php esc_html_e( 'Advertise With TTW', 'ttw' ); ?></p>
				<h1><?php echo wp_kses_post( __( 'The Global Platform <span>for Travel Brands</span>', 'ttw' ) ); ?></h1>
				<p><?php esc_html_e( 'Connect with millions of travel professionals, decision-makers and enthusiasts through Travel And Tour World - the world\'s largest circulated B2B travel media.', 'ttw' ); ?></p>
				<div class="ad-stats">
					<span><?php echo ttw_ad_icon_svg( 'globe' ); ?><strong>23M+</strong><?php esc_html_e( 'Global Readers', 'ttw' ); ?></span>
					<span><?php echo ttw_ad_icon_svg( 'people' ); ?><strong>195+</strong><?php esc_html_e( 'Countries', 'ttw' ); ?></span>
					<span><?php echo ttw_ad_icon_svg( 'document' ); ?><strong>1200+</strong><?php esc_html_e( 'Trade Shows Coverage', 'ttw' ); ?></span>
					<span><?php echo ttw_ad_icon_svg( 'chart' ); ?><strong><?php esc_html_e( 'Real', 'ttw' ); ?></strong><?php esc_html_e( 'Business Impact', 'ttw' ); ?></span>
				</div>
				<a class="ad-button ad-button--primary" href="#advertising-options"><?php esc_html_e( 'Advertise With Us', 'ttw' ); ?></a>
			</div>

			<div class="ad-hero__media">
				<img src="<?php echo esc_url( $ttw_magazine_visual ); ?>" alt="<?php esc_attr_e( 'Travel And Tour World advertising media kit', 'ttw' ); ?>" width="900" height="675">
			</div>
		</div>
	</section>
<?php /* END: Section: Ad Hero */ ?>

<?php /* START: Section: Ad Section */ ?>
	<section class="ad-section ad-why">
		<div class="container">
			<h2><?php esc_html_e( 'Why Advertise with Travel And Tour World?', 'ttw' ); ?></h2>
			<p class="ad-section__intro"><?php esc_html_e( 'Increase your brand visibility, build credibility and connect with a highly targeted global audience of travel industry professionals. Our multi-platform reach ensures your message is seen by the right people, at the right time, across the right channels.', 'ttw' ); ?></p>
			<div class="ad-reason-grid">
				<?php foreach ( $ttw_reasons as $ttw_reason ) : ?>
<?php /* START: Section: Ad Reason Card */ ?>
					<article class="ad-reason-card">
						<span><?php echo ttw_ad_icon_svg( $ttw_reason['icon'] ); ?></span>
						<h3><?php echo esc_html( $ttw_reason['title'] ); ?></h3>
						<p><?php echo esc_html( $ttw_reason['text'] ); ?></p>
					</article>
<?php /* END: Section: Ad Reason Card */ ?>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php /* END: Section: Ad Section */ ?>

<?php /* START: Section: Ad Section */ ?>
	<section id="advertising-options" class="ad-section ad-options">
		<div class="container">
			<h2><?php esc_html_e( 'Advertising Options', 'ttw' ); ?></h2>
			<p class="ad-options__intro"><?php esc_html_e( 'Choose the right platform to showcase your brand and connect with the global travel community.', 'ttw' ); ?></p>

			<div class="ad-options__panel" data-ad-tabs>
				<div class="ad-options__tabs" role="tablist" aria-label="<?php esc_attr_e( 'Advertising options', 'ttw' ); ?>">
					<?php $ttw_tab_index = 0; ?>
					<?php foreach ( $ttw_options as $ttw_key => $ttw_option ) : ?>
						<button class="ad-option-tab<?php echo 0 === $ttw_tab_index ? ' is-active' : ''; ?>" type="button" role="tab" aria-selected="<?php echo 0 === $ttw_tab_index ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( 'ad-option-' . $ttw_key ); ?>" data-ad-tab="<?php echo esc_attr( $ttw_key ); ?>">
							<?php echo ttw_ad_icon_svg( $ttw_option['icon'] ); ?>
							<span><?php echo esc_html( str_replace( ' Advertising', '', $ttw_option['title'] ) ); ?></span>
							<svg class="ad-option-tab__chevron" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</button>
						<?php $ttw_tab_index++; ?>
					<?php endforeach; ?>
				</div>

				<div class="ad-options__content">
					<?php $ttw_panel_index = 0; ?>
					<?php foreach ( $ttw_options as $ttw_key => $ttw_option ) : ?>
<?php /* START: Section: Ad Option Content */ ?>
						<article id="<?php echo esc_attr( 'ad-option-' . $ttw_key ); ?>" class="ad-option-content<?php echo 0 === $ttw_panel_index ? ' is-active' : ''; ?>" data-ad-panel="<?php echo esc_attr( $ttw_key ); ?>" <?php echo 0 === $ttw_panel_index ? '' : 'hidden'; ?>>
							<h3><?php echo esc_html( $ttw_option['title'] ); ?></h3>
							<p><?php echo esc_html( $ttw_option['intro'] ); ?></p>
							<ul>
								<?php foreach ( $ttw_option['items'] as $ttw_item ) : ?>
									<li><?php echo esc_html( $ttw_item ); ?></li>
								<?php endforeach; ?>
							</ul>
							<a class="ad-button ad-button--outline" href="<?php echo esc_url( $ttw_option['url'] ); ?>"<?php echo $ttw_media_kit === $ttw_option['url'] ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html( $ttw_option['button'] ); ?></a>
						</article>
<?php /* END: Section: Ad Option Content */ ?>
						<?php $ttw_panel_index++; ?>
					<?php endforeach; ?>
				</div>

				<div class="ad-options__visual">
					<img src="<?php echo esc_url( $ttw_magazine_visual ); ?>" alt="<?php esc_attr_e( 'Travel And Tour World magazine advertising', 'ttw' ); ?>" width="900" height="675" loading="lazy">
				</div>
			</div>

			<div class="ad-card-grid">
				<?php foreach ( array_slice( $ttw_options, 1 ) as $ttw_option ) : ?>
<?php /* START: Section: Ad Small Card */ ?>
					<article class="ad-small-card">
						<span><?php echo ttw_ad_icon_svg( $ttw_option['icon'] ); ?></span>
						<h3><?php echo esc_html( $ttw_option['title'] ); ?></h3>
						<ul>
							<?php foreach ( array_slice( $ttw_option['items'], 0, 4 ) as $ttw_item ) : ?>
								<li><?php echo esc_html( $ttw_item ); ?></li>
							<?php endforeach; ?>
						</ul>
						<a href="<?php echo esc_url( $ttw_option['url'] ); ?>"><?php esc_html_e( 'Learn More', 'ttw' ); ?></a>
					</article>
<?php /* END: Section: Ad Small Card */ ?>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php /* END: Section: Ad Section */ ?>

<?php /* START: Section: Ad Snapshot */ ?>
	<section class="ad-snapshot">
		<div class="container ad-snapshot__bar">
			<span><?php echo ttw_ad_icon_svg( 'globe' ); ?><strong>23M+</strong><?php esc_html_e( 'Global Readers', 'ttw' ); ?></span>
			<span><?php echo ttw_ad_icon_svg( 'people' ); ?><strong>195+</strong><?php esc_html_e( 'Countries', 'ttw' ); ?></span>
			<span><?php echo ttw_ad_icon_svg( 'document' ); ?><strong>1200+</strong><?php esc_html_e( 'Trade Shows Coverage', 'ttw' ); ?></span>
			<span><?php echo ttw_ad_icon_svg( 'chart' ); ?><strong><?php esc_html_e( 'Real', 'ttw' ); ?></strong><?php esc_html_e( 'Business Impact', 'ttw' ); ?></span>
		</div>
	</section>
<?php /* END: Section: Ad Snapshot */ ?>

<?php /* START: Section: Ad Cta */ ?>
	<section class="ad-cta" style="background-image:url('<?php echo esc_url( $ttw_banner ); ?>');">
		<div class="container ad-cta__inner">
			<div>
				<h2><?php esc_html_e( "Let's Take Your Brand Further", 'ttw' ); ?></h2>
				<p><?php esc_html_e( 'Partner with TTW and reach a global audience of travel professionals, destinations, hotels, airlines and tourism organizations.', 'ttw' ); ?></p>
			</div>
			<a class="ad-button ad-button--primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Advertise With Us', 'ttw' ); ?></a>
		</div>
	</section>
<?php /* END: Section: Ad Cta */ ?>
</main>
<?php /* END: Section: Site Main */ ?>

<?php
/* START: Section: Footer Include */
get_footer();
/* END: Section: Footer Include */

/* END: File: Advertise */
