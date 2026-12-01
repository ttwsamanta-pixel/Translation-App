<?php
/* START: File: Header */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<link rel="icon" href="/favicon.ico">
<link rel="shortcut icon" type="image/x-icon" href="/favicon.ico">
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>
/* Set theme before first paint to avoid a light/dark flash. */
(function () {
	try {
		var stored = localStorage.getItem( 'ttw-theme' );
		var theme  = stored || ( window.matchMedia( '(prefers-color-scheme: dark)' ).matches ? 'dark' : 'light' );
		document.documentElement.setAttribute( 'data-theme', theme );
	} catch ( e ) {}
})();
</script>



<?php wp_head(); ?>

</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#primary-content"><?php esc_html_e( 'Skip to content', 'ttw' ); ?></a>

<?php /* START: Section: Site Header */ ?>
<header class="site-header" id="site-header">

<?php /* START: Section: Header Social Links And App Download */ ?>
	<div class="header-topbar">
		<div class="container header-topbar__inner">

			<ul class="social-icons" aria-label="<?php esc_attr_e( 'Social media', 'ttw' ); ?>">
				<li>
					<a href="http://www.linkedin.com/company/travel-and-tour-world" target="_blank" rel="noopener noreferrer" class="social-icons__link social-icons__link--linkedin" aria-label="LinkedIn">
						<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.45 20.45h-3.55v-5.57c0-1.33-.03-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28ZM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13Zm1.78 13.02H3.56V9h3.56v11.45ZM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0Z"/></svg>
					</a>
				</li>
				<li>
					<a href="https://www.facebook.com/ttwemagazine" target="_blank" rel="noopener noreferrer" class="social-icons__link social-icons__link--facebook" aria-label="Facebook">
						<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M22 12.06C22 6.5 17.52 2 12 2S2 6.5 2 12.06c0 5.02 3.66 9.18 8.44 9.94v-7.03H7.9v-2.91h2.54V9.85c0-2.51 1.49-3.89 3.78-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56v1.88h2.78l-.45 2.91h-2.33V22c4.78-.76 8.44-4.92 8.44-9.94Z"/></svg>
					</a>
				</li>
				<li>
					<a href="https://x.com/ttw_digital" target="_blank" rel="noopener noreferrer" class="social-icons__link social-icons__link--x" aria-label="X (Twitter)">
						<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18.24 2H21l-6.53 7.47L22 22h-6.83l-4.79-6.26L4.9 22H2.14l7.03-8.04L2 2h6.91l4.36 5.73L18.24 2Zm-1.2 18h1.87L7.03 3.9H5.02L17.05 20Z"/></svg>
					</a>
				</li>
				<li>
					<a href="https://www.instagram.com/travelandtourworld" target="_blank" rel="noopener noreferrer" class="social-icons__link social-icons__link--instagram" aria-label="Instagram">
						<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.2c3.2 0 3.58.01 4.85.07 1.17.05 1.8.25 2.23.42.56.21.96.48 1.38.9.42.42.68.82.9 1.38.16.42.36 1.06.41 2.23.06 1.26.07 1.65.07 4.85s-.01 3.58-.07 4.85c-.05 1.17-.25 1.8-.41 2.23-.22.56-.48.96-.9 1.38-.42.42-.82.68-1.38.9-.42.16-1.06.36-2.23.41-1.27.06-1.65.07-4.85.07s-3.58-.01-4.85-.07c-1.17-.05-1.8-.25-2.23-.41a3.7 3.7 0 0 1-1.38-.9 3.7 3.7 0 0 1-.9-1.38c-.16-.42-.36-1.06-.41-2.23-.06-1.27-.07-1.65-.07-4.85s.01-3.58.07-4.85c.05-1.17.25-1.8.41-2.23.22-.56.48-.96.9-1.38.42-.42.82-.68 1.38-.9.42-.16 1.06-.36 2.23-.42 1.27-.06 1.65-.07 4.85-.07ZM12 4c-3.14 0-3.51.01-4.74.07-.95.04-1.47.2-1.81.34-.46.17-.78.39-1.12.73-.34.34-.55.66-.73 1.12-.14.34-.3.86-.34 1.81C3.21 9.3 3.2 9.67 3.2 12.8s.01 3.5.06 4.74c.04.95.2 1.47.34 1.81.18.46.39.78.73 1.12.34.34.66.55 1.12.73.34.14.86.3 1.81.34 1.23.05 1.6.06 4.74.06s3.51-.01 4.74-.06c.95-.04 1.47-.2 1.81-.34.46-.18.78-.39 1.12-.73.34-.34.55-.66.73-1.12.14-.34.3-.86.34-1.81.05-1.24.06-1.6.06-4.74s-.01-3.5-.06-4.74c-.04-.95-.2-1.47-.34-1.81a3 3 0 0 0-.73-1.12 3 3 0 0 0-1.12-.73c-.34-.14-.86-.3-1.81-.34C15.51 4.01 15.14 4 12 4Zm0 3.05a5.75 5.75 0 1 1 0 11.5 5.75 5.75 0 0 1 0-11.5Zm0 1.8a3.95 3.95 0 1 0 0 7.9 3.95 3.95 0 0 0 0-7.9Zm5.94-2a1.34 1.34 0 1 1-2.68 0 1.34 1.34 0 0 1 2.68 0Z"/></svg>
					</a>
				</li>
				<li>
					<a href="https://www.youtube.com/user/TravelAndTourWorld" target="_blank" rel="noopener noreferrer" class="social-icons__link social-icons__link--youtube" aria-label="YouTube">
						<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M23.5 6.2a3.02 3.02 0 0 0-2.12-2.14C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.38.56A3.02 3.02 0 0 0 .5 6.2 31.6 31.6 0 0 0 0 12a31.6 31.6 0 0 0 .5 5.8 3.02 3.02 0 0 0 2.12 2.14C4.5 20.5 12 20.5 12 20.5s7.5 0 9.38-.56A3.02 3.02 0 0 0 23.5 17.8 31.6 31.6 0 0 0 24 12a31.6 31.6 0 0 0-.5-5.8ZM9.6 15.6V8.4l6.4 3.6-6.4 3.6Z"/></svg>
					</a>
				</li>
				<li>
					<a href="mailto:pr@travelandtourworld.com" class="social-icons__link social-icons__link--email" aria-label="Email">
						<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 5.5A1.5 1.5 0 0 1 3.5 4h17A1.5 1.5 0 0 1 22 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-17A1.5 1.5 0 0 1 2 18.5v-13Zm2.2.5 7.8 6.1L19.8 6H4.2ZM20 8.1l-7.4 5.8a1 1 0 0 1-1.2 0L4 8.1V18h16V8.1Z"/></svg>
					</a>
				</li>
			</ul>

			<div class="header-topbar__actions">
				<a href="<?php echo esc_url( home_url( '/ttwapp/' ) ); ?>" class="btn header-mobile-download"><?php esc_html_e( 'Download App', 'ttw' ); ?></a>


				<a href="<?php echo esc_url( home_url( '/ttwapp/' ) ); ?>" class="btn btn-download-app">
					<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12m0 0l-4-4m4 4l4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
					<span><?php esc_html_e( 'Download App', 'ttw' ); ?></span>
				</a>

			</div><!-- .header-topbar__actions -->

		</div>
	</div><?php /* END: Section: Header Social Links And App Download */ ?>
<!-- .header-topbar -->

</header><?php /* END: Section: Site Header */ ?>
<!-- .site-header -->

<!--
	.header-main lives outside <header> deliberately: a sticky element
	can only stay pinned for as long as its parent's box extends down
	the page. Nested inside <header> (which is only as tall as the
	topbar + this bar combined), it would immediately run out of room
	and un-stick after ~1 row of scroll. As a sibling of <main> instead,
	its containing block is the full page height.
-->
<?php /* START: Section: Sticky Main Header */ ?>
<div class="header-main" id="header-main">
	<div class="container header-main__inner">

<?php /* START: Section: Logo And Site Switcher */ ?>
			<div class="header-brand">
				<div class="site-logo">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo__link" rel="home">
						<img
							src="<?php echo esc_url( ttw_multilingual_logo() ); ?>"
							alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
							class="site-logo__img"
							width="783"
							height="310"
							loading="eager"
							<?php if ( is_singular( 'post' ) ) : ?>data-no-lazy="1"<?php endif; ?>
						>
					</a>
				</div>

<?php /* START: Section: Site Dropdown Menu */ ?>
				<div class="dropdown brand-switcher" data-dropdown>
					<button type="button" class="dropdown__toggle brand-switcher__toggle" aria-haspopup="true" aria-expanded="false" aria-label="<?php esc_attr_e( 'Our websites', 'ttw' ); ?>">
						<svg class="dropdown__chevron" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
					</button>
					<div class="dropdown__panel brand-switcher__panel" role="menu">
						<?php
						ob_start();
						if ( is_singular() && get_post_meta( get_queried_object_id(), '_ttw_source_key', true ) ) {
							echo '<ul class="brand-switcher__list">';
							ttw_header_language_rows();
							echo '</ul>';
						} elseif ( wp_get_nav_menu_object( 'Site Menu' ) || has_nav_menu( 'network_sites' ) ) {
							wp_nav_menu(
								array(
									'theme_location' => 'network_sites',
									'menu'           => wp_get_nav_menu_object( 'Site Menu' ),
									'container'      => false,
									'menu_class'      => 'brand-switcher__list',
								)
							);
						} else {
							ttw_network_menu_fallback();
						}
						/* START: Section: Open Other Websites In New Tabs */
						$ttw_site_menu = new WP_HTML_Tag_Processor( ob_get_clean() );
						$ttw_home_host = strtolower( (string) wp_parse_url( home_url( '/' ), PHP_URL_HOST ) );
						while ( $ttw_site_menu->next_tag( 'A' ) ) {
							$ttw_site_url = (string) $ttw_site_menu->get_attribute( 'href' );
							$ttw_site_host = strtolower( (string) wp_parse_url( $ttw_site_url, PHP_URL_HOST ) );
							$ttw_site_scheme = strtolower( (string) wp_parse_url( $ttw_site_url, PHP_URL_SCHEME ) );
							if ( $ttw_site_host && $ttw_site_host !== $ttw_home_host && in_array( $ttw_site_scheme, array( '', 'http', 'https' ), true ) ) {
								$ttw_site_menu->set_attribute( 'target', '_blank' );
								$ttw_site_rel = preg_split( '/\s+/', trim( (string) $ttw_site_menu->get_attribute( 'rel' ) ), -1, PREG_SPLIT_NO_EMPTY );
								$ttw_site_menu->set_attribute( 'rel', implode( ' ', array_unique( array_merge( $ttw_site_rel, array( 'noopener', 'noreferrer' ) ) ) ) );
							}
						}
						echo $ttw_site_menu->get_updated_html();
						/* END: Section: Open Other Websites In New Tabs */
						?>
					</div>
				</div>
<?php /* END: Section: Site Dropdown Menu */ ?>
			</div><?php /* END: Section: Logo And Site Switcher */ ?>
<!-- .header-brand -->

<?php /* START: Section: Primary Nav */ ?>
			<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'ttw' ); ?>">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'      => 'primary-nav__list',
						)
					);
				} else {
					ttw_primary_menu_fallback();
				}
				?>
			</nav>
<?php /* END: Section: Primary Nav */ ?>

<?php /* START: Section: Header Search, Language And Subscribe Controls */ ?>
			<div class="header-actions">
				<button type="button" class="theme-toggle" role="switch" aria-label="<?php esc_attr_e( 'Toggle dark mode', 'ttw' ); ?>" aria-checked="false">
					<svg class="theme-toggle__icon theme-toggle__icon--sun" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
					<svg class="theme-toggle__icon theme-toggle__icon--moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
					<span class="theme-toggle__thumb" aria-hidden="true"></span>
				</button>

<?php /* START: Section: Search Dropdown */ ?>
				<div class="dropdown header-search-dropdown" data-dropdown>
					<button type="button" class="dropdown__toggle header-search-toggle" aria-haspopup="true" aria-expanded="false" aria-label="<?php esc_attr_e( 'Search', 'ttw' ); ?>">
						<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 3a7 7 0 1 0 4.35 12.5l5.07 5.08 1.41-1.41-5.07-5.08A7 7 0 0 0 10 3Zm0 2a5 5 0 1 1 0 10 5 5 0 0 1 0-10Z"/></svg>
					</button>
					<div class="dropdown__panel header-search-panel" role="menu">
<?php /* START: Section: Header Search */ ?>
						<form role="search" method="get" class="header-search" target="_top" action="<?php echo esc_url( home_url( '/' ) ); ?>" data-search-base="<?php echo esc_url( home_url( '/' ) ); ?>">
							<input type="hidden" name="post_type" value="post">
							<input type="hidden" name="referrerAdCreative" value="<?php echo esc_attr( ttw_search_referrer() ); ?>">
							<input type="hidden" name="orderby" value="date">
							<input type="hidden" name="order" value="DESC">
							<label class="screen-reader-text" for="header-search-input"><?php esc_html_e( 'Search', 'ttw' ); ?></label>
							<input type="search" id="header-search-input" name="s" class="header-search__input" placeholder="<?php esc_attr_e( 'Search…', 'ttw' ); ?>" value="<?php echo esc_attr( get_search_query( false ) ); ?>" autocomplete="off" required>
							<button type="submit" class="header-search__btn" aria-label="<?php esc_attr_e( 'Search', 'ttw' ); ?>">
								<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 3a7 7 0 1 0 4.35 12.5l5.07 5.08 1.41-1.41-5.07-5.08A7 7 0 0 0 10 3Zm0 2a5 5 0 1 1 0 10 5 5 0 0 1 0-10Z"/></svg>
							</button>
						</form>
<?php /* END: Section: Header Search */ ?>
					</div>
				</div>
<?php /* END: Section: Search Dropdown */ ?>


				<a href="#" class="btn btn-download-app js-newsletter-trigger">
					<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a1 1 0 0 1 1 1v.68A6.5 6.5 0 0 1 18.5 10v4.09l1.7 2.55a1 1 0 0 1-.83 1.56H4.63a1 1 0 0 1-.83-1.56L5.5 14.1V10A6.5 6.5 0 0 1 11 3.68V3a1 1 0 0 1 1-1Zm0 19a2.5 2.5 0 0 0 2.45-2h-4.9A2.5 2.5 0 0 0 12 21Z"/></svg>
					<span><?php esc_html_e( 'Subscribe', 'ttw' ); ?></span>
				</a>

				<button type="button" class="mobile-menu-toggle" data-drawer-open aria-label="<?php esc_attr_e( 'Open menu', 'ttw' ); ?>" aria-expanded="false" aria-controls="mobile-drawer">
					<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</button>

			</div><?php /* END: Section: Header Search, Language And Subscribe Controls */ ?>
<!-- .header-actions -->

		</div>
	</div><?php /* END: Section: Sticky Main Header */ ?>
<!-- .header-main -->

<?php /* START: Section: Mobile Navigation Drawer */ ?>
<div class="mobile-drawer" id="mobile-drawer" aria-hidden="true">
	<div class="mobile-drawer__overlay" data-drawer-close tabindex="-1"></div>
	<div class="mobile-drawer__panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu', 'ttw' ); ?>">
		<div class="mobile-drawer__top">
			<div class="site-logo">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo__link" rel="home">
					<img
						src="<?php echo esc_url( ttw_multilingual_logo() ); ?>"
						alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
						class="site-logo__img"
						width="783"
						height="310"
						loading="eager"
						<?php if ( is_singular( 'post' ) ) : ?>data-no-lazy="1"<?php endif; ?>
					>
				</a>
			</div>
			<button type="button" class="mobile-drawer__close" data-drawer-close aria-label="<?php esc_attr_e( 'Close menu', 'ttw' ); ?>">
				<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
			</button>
		</div>
<?php /* START: Section: Mobile Drawer  Nav */ ?>
		<nav class="mobile-drawer__nav" aria-label="<?php esc_attr_e( 'Mobile primary', 'ttw' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'      => 'mobile-drawer__list',
					)
				);
			} else {
				ttw_primary_menu_fallback( 'mobile-drawer__list' );
			}
			?>
		</nav>
<?php /* END: Section: Mobile Drawer  Nav */ ?>
		<a href="#" class="btn btn-download-app btn-download-app--block js-newsletter-trigger">
			<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a1 1 0 0 1 1 1v.68A6.5 6.5 0 0 1 18.5 10v4.09l1.7 2.55a1 1 0 0 1-.83 1.56H4.63a1 1 0 0 1-.83-1.56L5.5 14.1V10A6.5 6.5 0 0 1 11 3.68V3a1 1 0 0 1 1-1Zm0 19a2.5 2.5 0 0 0 2.45-2h-4.9A2.5 2.5 0 0 0 12 21Z"/></svg>
			<span><?php esc_html_e( 'Subscribe', 'ttw' ); ?></span>
		</a>
		<a href="<?php echo esc_url( home_url( '/ttwapp/' ) ); ?>" class="btn btn-download-app btn-download-app--block">
			<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12m0 0l-4-4m4 4l4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
			<span><?php esc_html_e( 'Download App', 'ttw' ); ?></span>
		</a>
	</div>
</div><?php /* END: Section: Mobile Navigation Drawer */ ?>
<!-- .mobile-drawer -->
<?php /* END: File: Header */ ?>
