<?php
/* START: File: Footer */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<?php /* START: Section: Site Footer */ ?>
<footer class="site-footer">

	<div class="container site-footer__grid">

<?php /* START: Section: Footer Logo */ ?>
		<div class="footer-col footer-col--brand">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-logo-badge" rel="home">
				<img
					src="<?php echo esc_url( ttw_multilingual_logo() ); ?>"
					alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
					width="783"
					height="310"
				>
			</a>
		</div><?php /* END: Section: Footer Logo */ ?>
<!-- .footer-col--brand -->

<?php /* START: Section: Footer Useful Links */ ?>
		<nav class="footer-col footer-col--links" aria-label="<?php esc_attr_e( 'Useful links', 'ttw' ); ?>">
			<h3 class="footer-col__title"><?php esc_html_e( 'Useful Links', 'ttw' ); ?></h3>
			<?php
			if ( wp_get_nav_menu_object( 'Useful Links Menu' ) || has_nav_menu( 'footer' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'menu'           => wp_get_nav_menu_object( 'Useful Links Menu' ),
						'container'      => false,
						'menu_class'      => 'footer-links',
					)
				);
			} else {
				ttw_footer_links_fallback();
			}
			?>
		</nav>
<?php /* END: Section: Footer Useful Links */ ?>

<?php /* START: Section: Footer Continents News */ ?>
		<div class="footer-col">
			<h3 class="footer-col__title"><?php esc_html_e( 'Continents News', 'ttw' ); ?></h3>
			<?php
			wp_nav_menu(
				array(
					'menu'           => 'Continents News Menu',
					'theme_location' => 'continents_news',
					'container'      => false,
					'menu_class'     => 'footer-links footer-links--icon',
					'fallback_cb'    => false,
					'link_before'    => '<svg class="footer-links__icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M3 12h18M12 3c2.5 2.5 3.8 5.7 3.8 9s-1.3 6.5-3.8 9c-2.5-2.5-3.8-5.7-3.8-9S9.5 5.5 12 3Z" fill="none" stroke="currentColor" stroke-width="1.6"/></svg>',
				)
			);
			?>
		</div>
<?php /* END: Section: Footer Continents News */ ?>

<?php /* START: Section: Footer Social And Contact Links */ ?>
		<div class="footer-col footer-col--social">
			<h3 class="footer-col__title"><?php esc_html_e( 'Follow Us', 'ttw' ); ?></h3>
			<ul class="footer-social">
				<li>
					<a href="<?php echo esc_url( get_theme_mod( 'ttw_edition_linkedin', 'http://www.linkedin.com/company/travel-and-tour-world' ) ); ?>" target="_blank" rel="noopener noreferrer" class="footer-social__link footer-social__link--linkedin" aria-label="LinkedIn">
						<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.45 20.45h-3.55v-5.57c0-1.33-.03-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28ZM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13Zm1.78 13.02H3.56V9h3.56v11.45ZM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0Z"/></svg>
					</a>
				</li>
				<li>
					<a href="<?php echo esc_url( get_theme_mod( 'ttw_edition_facebook', 'https://www.facebook.com/ttwemagazine' ) ); ?>" target="_blank" rel="noopener noreferrer" class="footer-social__link footer-social__link--facebook" aria-label="Facebook">
						<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M22 12.06C22 6.5 17.52 2 12 2S2 6.5 2 12.06c0 5.02 3.66 9.18 8.44 9.94v-7.03H7.9v-2.91h2.54V9.85c0-2.51 1.49-3.89 3.78-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56v1.88h2.78l-.45 2.91h-2.33V22c4.78-.76 8.44-4.92 8.44-9.94Z"/></svg>
					</a>
				</li>
				<li>
					<a href="<?php echo esc_url( get_theme_mod( 'ttw_edition_x', 'https://x.com/ttw_digital' ) ); ?>" target="_blank" rel="noopener noreferrer" class="footer-social__link footer-social__link--x" aria-label="X (Twitter)">
						<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18.24 2H21l-6.53 7.47L22 22h-6.83l-4.79-6.26L4.9 22H2.14l7.03-8.04L2 2h6.91l4.36 5.73L18.24 2Zm-1.2 18h1.87L7.03 3.9H5.02L17.05 20Z"/></svg>
					</a>
				</li>
				<li>
					<a href="<?php echo esc_url( get_theme_mod( 'ttw_edition_instagram', 'https://www.instagram.com/travelandtourworld' ) ); ?>" target="_blank" rel="noopener noreferrer" class="footer-social__link footer-social__link--instagram" aria-label="Instagram">
						<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.2c3.2 0 3.58.01 4.85.07 1.17.05 1.8.25 2.23.42.56.21.96.48 1.38.9.42.42.68.82.9 1.38.16.42.36 1.06.41 2.23.06 1.26.07 1.65.07 4.85s-.01 3.58-.07 4.85c-.05 1.17-.25 1.8-.41 2.23-.22.56-.48.96-.9 1.38-.42.42-.82.68-1.38.9-.42.16-1.06.36-2.23.41-1.27.06-1.65.07-4.85.07s-3.58-.01-4.85-.07c-1.17-.05-1.8-.25-2.23-.41a3.7 3.7 0 0 1-1.38-.9 3.7 3.7 0 0 1-.9-1.38c-.16-.42-.36-1.06-.41-2.23-.06-1.27-.07-1.65-.07-4.85s.01-3.58.07-4.85c.05-1.17.25-1.8.41-2.23.22-.56.48-.96.9-1.38.42-.42.82-.68 1.38-.9.42-.16 1.06-.36 2.23-.42 1.27-.06 1.65-.07 4.85-.07ZM12 4c-3.14 0-3.51.01-4.74.07-.95.04-1.47.2-1.81.34-.46.17-.78.39-1.12.73-.34.34-.55.66-.73 1.12-.14.34-.3.86-.34 1.81C3.21 9.3 3.2 9.67 3.2 12.8s.01 3.5.06 4.74c.04.95.2 1.47.34 1.81.18.46.39.78.73 1.12.34.34.66.55 1.12.73.34.14.86.3 1.81.34 1.23.05 1.6.06 4.74.06s3.51-.01 4.74-.06c.95-.04 1.47-.2 1.81-.34.46-.18.78-.39 1.12-.73.34-.34.55-.66.73-1.12.14-.34.3-.86.34-1.81.05-1.24.06-1.6.06-4.74s-.01-3.5-.06-4.74c-.04-.95-.2-1.47-.34-1.81a3 3 0 0 0-.73-1.12 3 3 0 0 0-1.12-.73c-.34-.14-.86-.3-1.81-.34C15.51 4.01 15.14 4 12 4Zm0 3.05a5.75 5.75 0 1 1 0 11.5 5.75 5.75 0 0 1 0-11.5Zm0 1.8a3.95 3.95 0 1 0 0 7.9 3.95 3.95 0 0 0 0-7.9Zm5.94-2a1.34 1.34 0 1 1-2.68 0 1.34 1.34 0 0 1 2.68 0Z"/></svg>
					</a>
				</li>
				<li>
					<a href="<?php echo esc_url( get_theme_mod( 'ttw_edition_youtube', 'https://www.youtube.com/user/TravelAndTourWorld' ) ); ?>" target="_blank" rel="noopener noreferrer" class="footer-social__link footer-social__link--youtube" aria-label="YouTube">
						<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M23.5 6.2a3.02 3.02 0 0 0-2.12-2.14C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.38.56A3.02 3.02 0 0 0 .5 6.2 31.6 31.6 0 0 0 0 12a31.6 31.6 0 0 0 .5 5.8 3.02 3.02 0 0 0 2.12 2.14C4.5 20.5 12 20.5 12 20.5s7.5 0 9.38-.56A3.02 3.02 0 0 0 23.5 17.8 31.6 31.6 0 0 0 24 12a31.6 31.6 0 0 0-.5-5.8ZM9.6 15.6V8.4l6.4 3.6-6.4 3.6Z"/></svg>
					</a>
				</li>
				<li>
					<a href="<?php echo esc_url( 'mailto:' . get_theme_mod( 'ttw_edition_contact', 'pr@travelandtourworld.com' ) ); ?>" class="footer-social__link footer-social__link--email" aria-label="Email">
						<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 5.5A1.5 1.5 0 0 1 3.5 4h17A1.5 1.5 0 0 1 22 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-17A1.5 1.5 0 0 1 2 18.5v-13Zm2.2.5 7.8 6.1L19.8 6H4.2ZM20 8.1l-7.4 5.8a1 1 0 0 1-1.2 0L4 8.1V18h16V8.1Z"/></svg>
					</a>
				</li>
			</ul>

<?php /* START: Section: Footer Contact Email */ ?>
			<div class="footer-contact">
				<h4 class="footer-contact__title"><?php esc_html_e( 'Quick Contact', 'ttw' ); ?></h4>
				<a href="<?php echo esc_url( 'mailto:' . get_theme_mod( 'ttw_edition_contact', 'pr@travelandtourworld.com' ) ); ?>"><?php echo esc_html( get_theme_mod( 'ttw_edition_contact', 'pr@travelandtourworld.com' ) ); ?></a>
			</div>
<?php /* END: Section: Footer Contact Email */ ?>
		</div>
<?php /* END: Section: Footer Social And Contact Links */ ?>

	</div><!-- .site-footer__grid -->

<?php /* START: Section: Footer Copyright */ ?>
	<div class="site-footer__bottom">
		<div class="container site-footer__bottom-inner">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php echo esc_html( get_theme_mod( 'ttw_edition_footer', __( 'All Rights Reserved.', 'ttw' ) ) ); ?></span>

		</div>
	</div>
<?php /* END: Section: Footer Copyright */ ?>

</footer><?php /* END: Section: Site Footer */ ?>
<!-- .site-footer -->

<!--
	Back-to-top button removed for now to test whether it's contributing
	to the mobile "page wider than viewport" bug (position: fixed;
	right: 24px element). header.js/footer.js's initBackToTop() already
	no-ops safely if #back-to-top isn't found, so no JS changes needed.
	CSS (.back-to-top*) is left in place. Markup to restore:

	<button type="button" id="back-to-top" class="back-to-top" aria-label="Back to top">
		<svg class="back-to-top__progress" viewBox="0 0 56 56" aria-hidden="true">
			<circle class="back-to-top__progress-track" cx="28" cy="28" r="24" />
			<circle class="back-to-top__progress-bar" cx="28" cy="28" r="24" />
		</svg>
		<svg class="back-to-top__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5M5 12l7-7 7 7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
	</button>
-->

<button type="button" id="back-to-top" class="back-to-top" aria-label="<?php esc_attr_e( 'Back to top', 'ttw' ); ?>">
	<svg class="back-to-top__progress" viewBox="0 0 56 56" aria-hidden="true">
		<circle class="back-to-top__progress-track" cx="28" cy="28" r="24" />
		<circle class="back-to-top__progress-bar" cx="28" cy="28" r="24" />
	</svg>
	<svg class="back-to-top__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5M5 12l7-7 7 7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
</button>

<!--
	Mobile bottom nav removed again while the mobile "page wider than
	viewport" bug is isolated — user wants it re-added once that's
	confirmed fixed. See functions.php/footer.css for the CSS (kept in
	place, just not rendered). Markup:

	<nav class="mobile-bottom-nav" aria-label="Quick navigation">
		<a href="..." class="mobile-bottom-nav__item">News</a>
		<a href="..." class="mobile-bottom-nav__item">Categories</a>
		<a href="..." class="mobile-bottom-nav__item mobile-bottom-nav__item--home">Home</a>
		<a href="..." class="mobile-bottom-nav__item">Videos</a>
		<button ... data-drawer-open>More</button>
	</nav>
-->

<?php
$ttw_mobile_news_url = get_category_link( 25 );
if ( is_wp_error( $ttw_mobile_news_url ) ) {
	$ttw_mobile_news_url = home_url( '/news/' );
}

$ttw_mobile_news_active      = is_category( 25 ) || ( is_single() && has_category( 25 ) );
$ttw_mobile_category_active  = ttw_is_category_directory() || ( is_category() && ! is_category( 25 ) );
$ttw_mobile_home_active      = is_front_page() && ! ttw_is_category_directory();
$ttw_mobile_videos_active    = is_page( 'videos' ) || is_page_template( 'page-videos.php' );
?>
<?php /* START: Section: Mobile Bottom Nav */ ?>
<nav class="mobile-bottom-nav" aria-label="<?php esc_attr_e( 'Quick navigation', 'ttw' ); ?>">
	<a href="<?php echo esc_url( $ttw_mobile_news_url ); ?>" class="mobile-bottom-nav__item<?php echo $ttw_mobile_news_active ? ' is-active' : ''; ?>"<?php echo $ttw_mobile_news_active ? ' aria-current="page"' : ''; ?>>
		<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4.5h8.5L19 8v11.5H7V4.5Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M15.5 4.5V8H19M10 11h6M10 14h6M10 17h4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
		<span><?php esc_html_e( 'News', 'ttw' ); ?></span>
	</a>
	<a href="<?php echo esc_url( ttw_category_directory_url() ); ?>" class="mobile-bottom-nav__item<?php echo $ttw_mobile_category_active ? ' is-active' : ''; ?>"<?php echo $ttw_mobile_category_active ? ' aria-current="page"' : ''; ?>>
		<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 5h5v5H5V5Zm9 0h5v5h-5V5ZM5 14h5v5H5v-5Zm9 0h5v5h-5v-5Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
		<span><?php esc_html_e( 'Category', 'ttw' ); ?></span>
	</a>
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="mobile-bottom-nav__item mobile-bottom-nav__item--home<?php echo $ttw_mobile_home_active ? ' is-active' : ''; ?>" rel="home"<?php echo $ttw_mobile_home_active ? ' aria-current="page"' : ''; ?>>
		<span class="mobile-bottom-nav__home-circle">
			<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 11.5 12 5l8 6.5V20a1 1 0 0 1-1 1h-5v-6h-4v6H5a1 1 0 0 1-1-1v-8.5Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
		</span>
		<span><?php esc_html_e( 'Home', 'ttw' ); ?></span>
	</a>
	<a href="<?php echo esc_url( home_url( '/videos/' ) ); ?>" class="mobile-bottom-nav__item<?php echo $ttw_mobile_videos_active ? ' is-active' : ''; ?>"<?php echo $ttw_mobile_videos_active ? ' aria-current="page"' : ''; ?>>
		<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="m10.5 8.8 5 3.2-5 3.2V8.8Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
		<span><?php esc_html_e( 'Videos', 'ttw' ); ?></span>
	</a>
	<a href="<?php echo esc_url( home_url( '/ttwapp/' ) ); ?>" class="mobile-bottom-nav__item mobile-bottom-nav__item--download" aria-label="<?php esc_attr_e( 'Download App', 'ttw' ); ?>">
		<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12m0 0l-4-4m4 4l4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
		<span><?php esc_html_e( 'App', 'ttw' ); ?></span>
	</a>
</nav>
<?php /* END: Section: Mobile Bottom Nav */ ?>

<?php wp_footer(); ?>
</body>
</html>
<?php /* END: File: Footer */ ?>
