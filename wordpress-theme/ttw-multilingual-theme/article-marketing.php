<?php
/* START: File: Article Marketing */
/**
 * Template Name: Article Marketing
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ttw_banner          = TTW_URI . '/uploads/artical-marketing-banner.png';
$ttw_expertise_image = TTW_URI . '/uploads/Our-Expertise.png';
$ttw_status          = isset( $_GET['ttw_am_status'] ) ? sanitize_key( wp_unslash( $_GET['ttw_am_status'] ) ) : '';

$ttw_trusted_brands = array(
	array( 'name' => 'FC Barcelona', 'meta' => 'Spain', 'logo' => 'https://www.travelandtourworld.com/IMG2/clients/FCB.jpg' ),
	array( 'name' => 'WTM Global', 'meta' => 'London, UK', 'logo' => 'https://www.travelandtourworld.com/IMG2/clients/WTM.jpg' ),
	array( 'name' => 'TBO', 'meta' => 'TBO.com', 'logo' => 'https://www.travelandtourworld.com/IMG2/clients/tbo-logo.jpg' ),
	array( 'name' => 'ITB Berlin', 'meta' => 'Berlin, Germany', 'logo' => 'https://www.travelandtourworld.com/IMG2/clients/TB-BERLIN.jpg' ),
	array( 'name' => 'Visit Saudi', 'meta' => 'Saudi Arabia', 'logo' => 'https://www.travelandtourworld.com/IMG2/clients/Saudi-logo.jpg' ),
	array( 'name' => 'SABAH', 'meta' => 'Malaysia', 'logo' => 'https://www.travelandtourworld.com/IMG2/clients/Sabah.jpg' ),
);

$ttw_faqs = array(
	array(
		'question' => 'Who can benefit from article marketing with Travel And Tour World?',
		'answer'   => 'Travel And Tour World reaches over 15 million+ global industry leaders from the travel, tourism, hospitality, aviation, MICE, and cruise sectors. By collaborating with us, your brand gains the opportunity to connect with a highly targeted, global B2B audience and build visibility across these industries.',
	),
	array(
		'question' => 'Can I target my article to specific countries or regions?',
		'answer'   => 'Yes, you can. We do offer the option to target articles to specific countries or regions. However, all content is subject to final approval by our editorial team to ensure quality and alignment with our readership.',
	),
	array(
		'question' => 'What is included in the article marketing package?',
		'answer'   => 'For complete details of our article marketing package, you can email us at communique@travelandtourworld.com and our team will share the inclusions.',
	),
	array(
		'question' => 'Will my article appear in both the magazine and the website?',
		'answer'   => 'Yes, it can. The rates vary depending on whether you choose publication in the magazine, website, or both. Many clients prefer dual placement for maximum reach and visibility.',
	),
	array(
		'question' => 'Do you offer SEO optimization for the articles?',
		'answer'   => 'Yes, we provide SEO optimization to ensure your article ranks better on search engines and reaches a wider digital audience.',
	),
	array(
		'question' => 'What industries or sectors do your readers belong to?',
		'answer'   => 'Our readers are globally spread decision-makers, professionals, and stakeholders from the travel, tourism, hospitality, aviation, MICE, cruise, and allied industries.',
	),
	array(
		'question' => 'How long will my article stay live on your platform?',
		'answer'   => 'We guarantee that your article will remain live for a minimum of 12 months on our website. In practice, articles typically stay for 2-3 years before being moved to the archived section, where they continue to remain accessible.',
	),
	array(
		'question' => 'Are there any restrictions on the type of articles you accept?',
		'answer'   => 'Yes. We do not accept articles related to gambling, casinos, crypto, CBD, sports betting, or adult content. Only articles related to travel, tourism, hospitality, aviation, MICE, cruise, and allied industries are accepted.',
	),
);

if ( ! function_exists( 'ttw_am_icon_svg' ) ) {
/* START: Function: Am Icon Svg (ttw_am_icon_svg) */
function ttw_am_icon_svg( $name ) {
	$icons = array(
		'visibility' => '<path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="1.8"/>',
		'award'      => '<path d="M12 15.5a6 6 0 1 0 0-12 6 6 0 0 0 0 12Z" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="m8.8 14.9-1 5.6 4.2-2.4 4.2 2.4-1-5.6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="m10.2 9.7 1.2 1.2 2.6-2.8" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
		'link'       => '<path d="M10.5 13.5a4 4 0 0 0 5.7 0l2.1-2.1a4 4 0 0 0-5.7-5.7l-1.2 1.2" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M13.5 10.5a4 4 0 0 0-5.7 0l-2.1 2.1a4 4 0 0 0 5.7 5.7l1.2-1.2" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
		'audience'   => '<path d="M16 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM8 12a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM3.5 20a4.5 4.5 0 0 1 9 0M12.5 19a4.5 4.5 0 0 1 8-2.8" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
		'globe'      => '<path d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0 0c2-2.4 3-5.4 3-9s-1-6.6-3-9m0 18c-2-2.4-3-5.4-3-9s1-6.6 3-9M3.6 9h16.8M3.6 15h16.8" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
		'image'      => '<path d="M4 5h16v14H4V5Zm3 10 3.5-4 2.7 3 1.7-1.9L19 16H7Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="15.5" cy="8.5" r="1.5" fill="currentColor"/>',
	);

	return '<svg viewBox="0 0 24 24" aria-hidden="true">' . ( $icons[ $name ] ?? $icons['link'] ) . '</svg>';
}
/* END: Function: Am Icon Svg (ttw_am_icon_svg) */
}

/* START: Section: Header Include */
get_header( 'article-marketing' );
/* END: Section: Header Include */
?>

<?php /* START: Section: Site Main */ ?>
<main id="primary-content" class="site-main article-marketing-page">
<?php /* START: Section: Am Hero */ ?>
	<section id="enquiry" class="am-hero" style="background-image:url('<?php echo esc_url( $ttw_banner ); ?>');">
		<div class="container am-hero__grid">
			<div class="am-hero__copy">
				<p class="am-eyebrow"><?php esc_html_e( 'Article Marketing With TTW', 'ttw' ); ?></p>
				<h1><?php echo wp_kses_post( __( "Get Your Travel Brand <span>Featured</span> in the World's Leading B2B Travel Media", 'ttw' ) ); ?></h1>
				<p><?php esc_html_e( 'Reach 20+ Million Industry Professionals Across 195 Countries. Feature-rich article marketing that increases visibility, credibility, and engagement.', 'ttw' ); ?></p>

				<div class="am-stats" aria-label="<?php esc_attr_e( 'Audience highlights', 'ttw' ); ?>">
					<span><strong>195</strong><?php esc_html_e( 'Countries', 'ttw' ); ?></span>
					<span><strong>20M+</strong><?php esc_html_e( 'Industry Professionals', 'ttw' ); ?></span>
					<span><strong>1200+</strong><?php esc_html_e( 'Global Travel Trade Shows', 'ttw' ); ?></span>
					<span><strong><?php esc_html_e( 'Real', 'ttw' ); ?></strong><?php esc_html_e( 'Industry Impact', 'ttw' ); ?></span>
				</div>
			</div>

<?php /* START: Section: Am Form */ ?>
			<aside class="am-form-card" aria-labelledby="am-form-title">
				<div class="am-form-card__offer">
					<h2><?php esc_html_e( 'Get Special Offer', 'ttw' ); ?></h2>
					<p><strong><?php esc_html_e( '50% OFF', 'ttw' ); ?></strong> <?php esc_html_e( 'your first sponsored article', 'ttw' ); ?></p>
				</div>

<?php /* START: Section: Am Form */ ?>
				<form class="am-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
					<input type="hidden" name="action" value="ttw_article_marketing_submit">
					<?php wp_nonce_field( 'ttw_article_marketing_submit', 'ttw_article_marketing_nonce' ); ?>
					<h3 id="am-form-title"><?php esc_html_e( 'Submit Enquiry', 'ttw' ); ?></h3>

					<?php if ( 'success' === $ttw_status ) : ?>
						<p class="am-form__notice am-form__notice--success"><?php esc_html_e( 'Thank you. Your enquiry has been submitted.', 'ttw' ); ?></p>
					<?php elseif ( 'error' === $ttw_status ) : ?>
						<p class="am-form__notice am-form__notice--error"><?php esc_html_e( 'Please add your name, valid email, and message.', 'ttw' ); ?></p>
					<?php endif; ?>

					<label for="am-name"><?php esc_html_e( 'Name', 'ttw' ); ?></label>
					<input id="am-name" name="ttw_am_name" type="text" placeholder="<?php esc_attr_e( 'Your Name', 'ttw' ); ?>" required>

					<label for="am-email"><?php esc_html_e( 'Email', 'ttw' ); ?></label>
					<input id="am-email" name="ttw_am_email" type="email" placeholder="<?php esc_attr_e( 'Email', 'ttw' ); ?>" required>

					<label for="am-country"><?php esc_html_e( 'Country', 'ttw' ); ?></label>
					<input id="am-country" name="ttw_am_country" type="text" placeholder="<?php esc_attr_e( 'Country', 'ttw' ); ?>">

					<label for="am-website"><?php esc_html_e( 'Website', 'ttw' ); ?></label>
					<input id="am-website" name="ttw_am_website" type="url" placeholder="<?php esc_attr_e( 'Website', 'ttw' ); ?>">

					<label for="am-message"><?php esc_html_e( 'Message', 'ttw' ); ?></label>
					<textarea id="am-message" name="ttw_am_message" rows="4" placeholder="<?php esc_attr_e( 'Tell us about your campaign', 'ttw' ); ?>" required></textarea>

					<button type="submit"><?php esc_html_e( 'Submit Enquiry', 'ttw' ); ?></button>
					<p class="am-form__secure"><?php esc_html_e( 'Your information is secure with us.', 'ttw' ); ?></p>
				</form>
<?php /* END: Section: Am Form */ ?>
			</aside>
<?php /* END: Section: Am Form */ ?>
		</div>
	</section>
<?php /* END: Section: Am Hero */ ?>

<?php /* START: Section: Am Section */ ?>
	<section class="am-section am-intro">
		<div class="container">
			<h2><?php esc_html_e( 'Elevate Your Brand with Article Marketing', 'ttw' ); ?></h2>
			<p><?php esc_html_e( 'Article marketing with Travel And Tour World enables tourism boards, travel businesses, and events to gain immediate exposure among highly targeted travel industry professionals worldwide. Our articles integrate seamlessly with editorial content, delivering value to readers while enhancing their experience without interruption. At TTW, we recognize that budgets can be limited and that your content may not always receive the visibility it deserves. That is why we make it our priority to ensure your stories are prominently featured in the media, maximizing their reach and impact.', 'ttw' ); ?></p>

			<div class="am-benefits">
				<div><span><?php echo ttw_am_icon_svg( 'visibility' ); ?></span><h3><?php esc_html_e( 'Instant visibility', 'ttw' ); ?></h3><p><?php esc_html_e( 'Get your brand in front of millions of travel professionals.', 'ttw' ); ?></p></div>
				<div><span><?php echo ttw_am_icon_svg( 'award' ); ?></span><h3><?php esc_html_e( 'Enhanced brand credibility', 'ttw' ); ?></h3><p><?php esc_html_e( 'Be associated with a trusted global travel media.', 'ttw' ); ?></p></div>
				<div><span><?php echo ttw_am_icon_svg( 'link' ); ?></span><h3><?php esc_html_e( 'SEO-friendly backlinks', 'ttw' ); ?></h3><p><?php esc_html_e( 'Improve search rankings and online presence.', 'ttw' ); ?></p></div>
				<div><span><?php echo ttw_am_icon_svg( 'audience' ); ?></span><h3><?php esc_html_e( 'Direct audience engagement', 'ttw' ); ?></h3><p><?php esc_html_e( 'Connect with a highly relevant B2B travel audience.', 'ttw' ); ?></p></div>
			</div>
		</div>
	</section>
<?php /* END: Section: Am Section */ ?>

<?php /* START: Section: Am Section */ ?>
	<section class="am-section am-audience">
		<div class="container">
			<h2><?php esc_html_e( 'Reach a Global Audience', 'ttw' ); ?></h2>
			<div class="am-audience__grid">
				<div><img src="https://www.travelandtourworld.com/IMG2/1b.jpg" alt=""><h3><?php esc_html_e( 'Global Coverage', 'ttw' ); ?></h3><p><?php esc_html_e( '195 Countries', 'ttw' ); ?></p></div>
				<div><img src="https://www.travelandtourworld.com/IMG2/b2.jpg" alt=""><h3><?php esc_html_e( 'Partnerships', 'ttw' ); ?></h3><p><?php esc_html_e( '1200+ Global Travel Trade Shows', 'ttw' ); ?></p></div>
				<div><img src="https://www.travelandtourworld.com/IMG2/b3.jpg" alt=""><h3><?php esc_html_e( 'Readers', 'ttw' ); ?></h3><p><?php esc_html_e( '20+ Million Travel Professionals', 'ttw' ); ?></p></div>
				<div><img src="https://www.travelandtourworld.com/IMG2/b4.jpg" alt=""><h3><?php esc_html_e( 'Subscriber Base', 'ttw' ); ?></h3><p><?php esc_html_e( '1 Million+ Active Subscribers', 'ttw' ); ?></p></div>
			</div>
		</div>
	</section>
<?php /* END: Section: Am Section */ ?>

<?php /* START: Section: Am Section */ ?>
	<section class="am-section am-expertise">
		<div class="container am-expertise__grid">
			<div class="am-expertise__visual" aria-hidden="true">
				<img src="<?php echo esc_url( $ttw_expertise_image ); ?>" alt="">
			</div>
			<div>
				<h2><?php esc_html_e( 'Our Expertise', 'ttw' ); ?></h2>
				<p><?php esc_html_e( 'Travel And Tour World is a premier B2B digital travel media and trade network dedicated to the travel, tourism, hospitality, cruise, and airline industries. With a readership of over 20 million readers across 195 countries, we serve travel agents, tour operators, DMCs, MICE planners, luxury planners, and more. Our readers include social media influencers and think tanks, making us a key player in shaping the travel landscape.', 'ttw' ); ?></p>
				<p><?php esc_html_e( 'Since 2009, we have proudly partnered with over 1200 prestigious travel trade shows globally, providing in-depth coverage and exclusive insights tailored to our specialized audience. Our unique blend of expertise and specialization enables us to meet the distinct needs and interests of our readers, fostering meaningful connections and driving industry growth.', 'ttw' ); ?></p>
				<ul>
					<li>
						<span class="am-expertise__icon"><?php echo ttw_am_icon_svg( 'globe' ); ?></span>
						<span><strong><?php esc_html_e( 'Global Reach:', 'ttw' ); ?></strong> <?php esc_html_e( 'Your article will be published in 104 regional languages platform or any language of your choice, ensuring it reaches a wide, international audience.', 'ttw' ); ?></span>
					</li>
					<li>
						<span class="am-expertise__icon"><?php echo ttw_am_icon_svg( 'link' ); ?></span>
						<span><strong><?php esc_html_e( 'Custom Link:', 'ttw' ); ?></strong> <?php esc_html_e( 'You can include 1 link of your choice in your article to drive traffic and enhance visibility.', 'ttw' ); ?></span>
					</li>
					<li>
						<span class="am-expertise__icon"><?php echo ttw_am_icon_svg( 'image' ); ?></span>
						<span><strong><?php esc_html_e( 'High-Quality Visuals:', 'ttw' ); ?></strong> <?php esc_html_e( 'Up to 3 high-resolution images can be included, making your content more engaging and visually appealing.', 'ttw' ); ?></span>
					</li>
				</ul>
				<p><?php echo wp_kses_post( __( 'Our readership is primarily based from the <strong>USA (46%)</strong>, <strong>UK (20%)</strong>, <strong>Germany (22%)</strong> and <strong>UAE (27%)</strong>. We specialize in crafting SEO-optimized content.', 'ttw' ) ); ?></p>
			</div>
		</div>
	</section>
<?php /* END: Section: Am Section */ ?>

<?php /* START: Section: Am Trusted */ ?>
	<section class="am-trusted">
		<div class="container">
			<h2><?php esc_html_e( 'Trusted by Leading Travel Brands Worldwide', 'ttw' ); ?></h2>
			<div class="am-brand-slider" aria-label="<?php esc_attr_e( 'Trusted brands', 'ttw' ); ?>" data-am-slider>
				<button class="am-brand-slider__nav am-brand-slider__nav--prev" type="button" data-am-slider-prev aria-label="<?php esc_attr_e( 'Previous brand', 'ttw' ); ?>">
					<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 6-6 6 6 6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</button>
				<div class="am-brand-slider__track">
					<?php foreach ( $ttw_trusted_brands as $ttw_brand_index => $ttw_brand ) : ?>
<?php /* START: Section: Am Brand Card */ ?>
						<article class="am-brand-card">
							<img src="<?php echo esc_url( $ttw_brand['logo'] ); ?>" alt="<?php echo esc_attr( $ttw_brand['name'] ); ?>" loading="lazy">
							<h3><?php echo esc_html( $ttw_brand['name'] ); ?></h3>
							<p><?php echo esc_html( $ttw_brand['meta'] ); ?></p>
						</article>
<?php /* END: Section: Am Brand Card */ ?>
					<?php endforeach; ?>
				</div>
				<button class="am-brand-slider__nav am-brand-slider__nav--next" type="button" data-am-slider-next aria-label="<?php esc_attr_e( 'Next brand', 'ttw' ); ?>">
					<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</button>
			</div>
		</div>
	</section>
<?php /* END: Section: Am Trusted */ ?>

<?php /* START: Section: Am Section */ ?>
	<section class="am-section am-faq">
		<div class="container am-faq__grid">
			<div class="am-faq__aside">
				<span>?</span>
				<h2><?php esc_html_e( 'Have questions?', 'ttw' ); ?></h2>
				<p><?php esc_html_e( 'Find quick answers about our article marketing services.', 'ttw' ); ?></p>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact Us', 'ttw' ); ?></a>
			</div>

			<div class="am-faq__list">
				<h2><?php esc_html_e( 'Frequently Asked Questions', 'ttw' ); ?></h2>
				<?php foreach ( $ttw_faqs as $ttw_faq_index => $ttw_faq ) : ?>
					<div class="am-faq-item">
						<button class="am-faq-question" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr( 'am-faq-answer-' . $ttw_faq_index ); ?>">
							<?php echo esc_html( $ttw_faq['question'] ); ?>
						</button>
						<div id="<?php echo esc_attr( 'am-faq-answer-' . $ttw_faq_index ); ?>" class="am-faq-answer" hidden>
							<p><?php echo esc_html( $ttw_faq['answer'] ); ?></p>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php /* END: Section: Am Section */ ?>

<?php /* START: Section: Am Cta */ ?>
	<section class="am-cta" style="background-image:url('<?php echo esc_url( $ttw_banner ); ?>');">
		<div class="container am-cta__inner">
			<div>
				<h2><?php esc_html_e( 'Ready to Feature Your Brand?', 'ttw' ); ?></h2>
				<p><?php esc_html_e( 'There has never been a better time to promote your travel brand with Travel And Tour World. For a limited period, enjoy 50% OFF your first article marketing campaign and reach an audience of over 15 million travel professionals worldwide.', 'ttw' ); ?></p>
				<p class="am-cta__contact"><?php esc_html_e( 'For any queries:', 'ttw' ); ?> <a class="am-cta__mail" href="mailto:communique@travelandtourworld.com">communique@travelandtourworld.com</a></p>
			</div>
			<a href="#enquiry"><?php esc_html_e( 'Claim My Discount', 'ttw' ); ?></a>
		</div>
	</section>
<?php /* END: Section: Am Cta */ ?>
</main>
<?php /* END: Section: Site Main */ ?>

<?php
/* START: Section: Footer Include */
get_footer();
/* END: Section: Footer Include */

/* END: File: Article Marketing */
