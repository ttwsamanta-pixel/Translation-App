<?php
/* START: File: Contact Us */
/**
 * Template Name: Contact Us
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* START: Section: Header Include */
get_header();
/* END: Section: Header Include */
?>

<?php /* START: Section: Site Main */ ?>
<main id="primary-content" class="site-main contact-page">
	<div class="container content-layout contact-page__inner contact-layout">
<?php /* START: Section: Main Content Column */ ?>
		<div class="content-layout__main contact-page__main">
<?php /* START: Section: Contact Section */ ?>
			<section class="contact-section" aria-label="<?php esc_attr_e( 'Contact details and form', 'ttw' ); ?>">
<?php /* START: Section: Contact Page  Header */ ?>
				<header class="contact-page__header">
<?php /* START: Section: Contact Breadcrumb */ ?>
					<nav class="contact-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'ttw' ); ?>">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'ttw' ); ?></a>
						<span aria-hidden="true">/</span>
						<span><?php esc_html_e( 'Contact Us', 'ttw' ); ?></span>
					</nav>
<?php /* END: Section: Contact Breadcrumb */ ?>
					<h1><?php esc_html_e( 'Contact Us', 'ttw' ); ?></h1>
				</header>
<?php /* END: Section: Contact Page  Header */ ?>

				<div class="contact-grid">
					<div class="contact-info">
<?php /* START: Section: Contact Card */ ?>
						<section class="contact-card">
							<span class="contact-card__icon contact-card__icon--red" aria-hidden="true">
								<svg viewBox="0 0 24 24"><path d="M12 21s7-6.2 7-12A7 7 0 0 0 5 9c0 5.8 7 12 7 12Zm0-9.4a2.6 2.6 0 1 0 0-5.2 2.6 2.6 0 0 0 0 5.2Z"/></svg>
							</span>
							<div>
								<h2><?php esc_html_e( 'USA', 'ttw' ); ?></h2>
								<p>244 5th Avenue, Suite 2468,<br>New York, NY 10001,<br>USA</p>
								<a class="contact-card__phone" href="tel:+19146192229">+1 914 619 2229</a>
							</div>
						</section>
<?php /* END: Section: Contact Card */ ?>

<?php /* START: Section: Contact Card */ ?>
						<section class="contact-card">
							<span class="contact-card__icon contact-card__icon--blue" aria-hidden="true">
								<svg viewBox="0 0 24 24"><path d="M12 21s7-6.2 7-12A7 7 0 0 0 5 9c0 5.8 7 12 7 12Zm0-9.4a2.6 2.6 0 1 0 0-5.2 2.6 2.6 0 0 0 0 5.2Z"/></svg>
							</span>
							<div>
								<h2><?php esc_html_e( 'India', 'ttw' ); ?></h2>
								<div class="contact-card__office">
								<p>S-303, Ideal Plaza,<br>11/1 Sarat Bose Road,<br>Kolkata 700020</p>
								<a class="contact-card__phone" href="tel:+913346034661">+91 33 4603 4661</a>
								</div>
								<div class="contact-card__office">
								<p>5 C, Kilpauk Garden Road,<br>First Street, Kilpauk,<br>Chennai - 600010</p>
								<a class="contact-card__phone" href="tel:+914442617890">+91 44 4261 7890</a>
								</div>
							</div>
						</section>
<?php /* END: Section: Contact Card */ ?>

<?php /* START: Section: Contact Card */ ?>
						<section class="contact-card contact-card--mail">
							<span class="contact-card__icon contact-card__icon--purple" aria-hidden="true">
								<svg viewBox="0 0 24 24"><path d="M2 6.5A2.5 2.5 0 0 1 4.5 4h15A2.5 2.5 0 0 1 22 6.5v11a2.5 2.5 0 0 1-2.5 2.5h-15A2.5 2.5 0 0 1 2 17.5v-11Zm3 .1 7 5.4 7-5.4H5Z"/></svg>
							</span>
							<div>
								<h2><?php esc_html_e( 'Public Relations', 'ttw' ); ?></h2>
								<p><?php esc_html_e( 'For media inquiries, press releases and partnerships, please contact us at:', 'ttw' ); ?></p>
								<a class="contact-card__mail" href="mailto:pr@travelandtourworld.com">pr@travelandtourworld.com</a>
							</div>
						</section>
<?php /* END: Section: Contact Card */ ?>
					</div>

					<div class="contact-form-column">
<?php /* START: Section: Contact Form */ ?>
						<section class="contact-form-card" aria-labelledby="contact-form-title">
							<div class="contact-form-card__heading">
								<span class="contact-form-card__icon" aria-hidden="true">
									<svg viewBox="0 0 24 24"><path d="M22 2 11 13m11-11-7 20-4-9-9-4 20-7Z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
								</span>
								<div>
									<h2 id="contact-form-title"><?php esc_html_e( 'Send Us a Message', 'ttw' ); ?></h2>
									<p><?php esc_html_e( 'Fill out the form below and our team will get back to you shortly.', 'ttw' ); ?></p>
								</div>
							</div>

<?php /* START: Section: Contact Form */ ?>
							<form class="contact-form" action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>" method="post">
								<input type="hidden" name="action" value="ttw_contact_submit">
								<?php wp_nonce_field( 'ttw_contact_submit', 'nonce', false ); ?>
								<div hidden aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
								<div class="contact-form__field contact-form__field--full">
									<label for="contact-name"><?php esc_html_e( 'Name', 'ttw' ); ?> <span>*</span></label>
									<input id="contact-name" name="name" type="text" maxlength="200" autocomplete="name" placeholder="<?php esc_attr_e( 'Enter your full name', 'ttw' ); ?>" required>
								</div>

								<div class="contact-form__field">
									<label for="contact-email"><?php esc_html_e( 'Email', 'ttw' ); ?> <span>*</span></label>
									<input id="contact-email" name="email" type="email" maxlength="254" autocomplete="email" placeholder="<?php esc_attr_e( 'Enter your email', 'ttw' ); ?>" required>
								</div>

								<div class="contact-form__field">
									<label for="contact-phone"><?php esc_html_e( 'Phone', 'ttw' ); ?></label>
									<input id="contact-phone" name="phone" type="tel" maxlength="80" autocomplete="tel" placeholder="<?php esc_attr_e( 'Enter your phone number', 'ttw' ); ?>">
								</div>

								<div class="contact-form__field contact-form__field--full">
									<label for="contact-country"><?php esc_html_e( 'Country', 'ttw' ); ?></label>
									<input id="contact-country" name="country" type="text" maxlength="120" autocomplete="country-name" placeholder="<?php esc_attr_e( 'Enter your country', 'ttw' ); ?>">
								</div>

								<div class="contact-form__field contact-form__field--full">
									<label for="contact-message"><?php esc_html_e( 'Message', 'ttw' ); ?> <span>*</span></label>
									<textarea id="contact-message" name="message" rows="7" maxlength="10000" placeholder="<?php esc_attr_e( 'Write your message here...', 'ttw' ); ?>" required></textarea>
								</div>

								<button class="contact-form__submit" type="submit">
									<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M22 2 11 13m11-11-7 20-4-9-9-4 20-7Z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
									<?php esc_html_e( 'Send Message', 'ttw' ); ?>
								</button>
								<p id="contact-form-status" class="contact-form__field--full" role="status" aria-live="polite" hidden></p>
							</form>
<?php /* END: Section: Contact Form */ ?>
						</section>
<?php /* END: Section: Contact Form */ ?>

<?php /* START: Section: Contact Social Card */ ?>
						<section class="contact-social-card">
							<h2><?php esc_html_e( 'Follow Us', 'ttw' ); ?></h2>
							<p><?php esc_html_e( 'Stay connected for the latest travel news and updates.', 'ttw' ); ?></p>
							<ul class="contact-social">
								<li><a href="http://www.linkedin.com/company/travel-and-tour-world" target="_blank" rel="noopener noreferrer" class="contact-social__link contact-social__link--linkedin" aria-label="LinkedIn"><?php echo ttw_social_icon_svg( 'linkedin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></li>
								<li><a href="https://www.facebook.com/ttwemagazine" target="_blank" rel="noopener noreferrer" class="contact-social__link contact-social__link--facebook" aria-label="Facebook"><?php echo ttw_social_icon_svg( 'facebook' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></li>
								<li><a href="https://x.com/ttw_digital" target="_blank" rel="noopener noreferrer" class="contact-social__link contact-social__link--x" aria-label="X"><?php echo ttw_social_icon_svg( 'x' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></li>
								<li><a href="https://www.instagram.com/travelandtourworld" target="_blank" rel="noopener noreferrer" class="contact-social__link contact-social__link--instagram" aria-label="Instagram"><?php echo ttw_social_icon_svg( 'instagram' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></li>
								<li><a href="https://www.youtube.com/user/TravelAndTourWorld" target="_blank" rel="noopener noreferrer" class="contact-social__link contact-social__link--youtube" aria-label="YouTube"><?php echo ttw_social_icon_svg( 'youtube' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></li>
								<li><a href="mailto:pr@travelandtourworld.com" class="contact-social__link contact-social__link--email" aria-label="Email"><?php echo ttw_social_icon_svg( 'user_email' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></li>
							</ul>
						</section>
<?php /* END: Section: Contact Social Card */ ?>
					</div>
				</div>
			</section>
<?php /* END: Section: Contact Section */ ?>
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

/* END: File: Contact Us */
