<?php
/* START: File: Author */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ttw_author          = get_queried_object();
$ttw_author_id       = $ttw_author instanceof WP_User ? (int) $ttw_author->ID : 0;
$ttw_author_name     = $ttw_author_id ? get_the_author_meta( 'display_name', $ttw_author_id ) : '';
$ttw_author_bio      = $ttw_author_id ? get_the_author_meta( 'description', $ttw_author_id ) : '';
$ttw_author_section  = $ttw_author_id ? get_user_meta( $ttw_author_id, 'ttw_team_section', true ) : '';
$ttw_author_sections = ttw_team_sections();
$ttw_author_role     = $ttw_author_sections[ $ttw_author_section ] ?? '';
if ( ! $ttw_author_role && $ttw_author_id ) {
	$ttw_author_role = get_user_meta( $ttw_author_id, 'ttw_team_designation', true );
	$ttw_author_role = $ttw_author_role ? $ttw_author_role : get_the_author_meta( 'job_title', $ttw_author_id );
}
$ttw_author_avatar   = $ttw_author_id ? get_the_author_meta( 'sabox-profile-image', $ttw_author_id ) : '';
$ttw_author_posts    = $ttw_author_id ? count_user_posts( $ttw_author_id, 'post', true ) : 0;
$ttw_author_website  = $ttw_author_id ? get_the_author_meta( 'user_url', $ttw_author_id ) : '';
$ttw_author_socials  = $ttw_author_id ? get_user_meta( $ttw_author_id, 'sabox_social_links', true ) : array();
$ttw_author_socials  = is_array( $ttw_author_socials ) ? array_filter( $ttw_author_socials ) : array();

if ( $ttw_author_website && empty( $ttw_author_socials['user_url'] ) ) {
	$ttw_author_socials['user_url'] = $ttw_author_website;
}

/* START: Section: Header Include */
get_header();
/* END: Section: Header Include */
?>

<?php /* START: Section: Site Main */ ?>
<main id="primary-content" class="site-main category-archive author-archive">
	<div class="container content-layout category-layout archive-news-layout author-news-layout">
<?php /* START: Section: Main Content Column */ ?>
		<div class="content-layout__main">
<?php /* START: Section: Category Breadcrumb */ ?>
			<nav class="category-breadcrumb author-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'ttw' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'ttw' ); ?></a>
				<span aria-hidden="true">/</span>
				<span><?php esc_html_e( 'Authors', 'ttw' ); ?></span>
				<span aria-hidden="true">/</span>
				<span><?php echo esc_html( $ttw_author_name ); ?></span>
			</nav>
<?php /* END: Section: Category Breadcrumb */ ?>

<?php /* START: Section: Author */ ?>
			<section class="author-card" aria-labelledby="author-title">
				<div class="author-card__media">
					<?php if ( $ttw_author_avatar ) : ?>
						<img class="author-card__avatar" src="<?php echo esc_url( $ttw_author_avatar ); ?>" alt="<?php echo esc_attr( $ttw_author_name ); ?>" width="150" height="150">
					<?php else : ?>
						<?php echo get_avatar( $ttw_author_id, 150, '', $ttw_author_name, array( 'class' => 'author-card__avatar' ) ); ?>
					<?php endif; ?>
				</div>

				<div class="author-card__body">
					<h1 id="author-title"><?php echo esc_html( $ttw_author_name ); ?></h1>
					<?php if ( $ttw_author_role ) : ?>
						<p class="author-card__role"><?php echo esc_html( $ttw_author_role ); ?></p>
					<?php endif; ?>
					<?php if ( $ttw_author_bio ) : ?>
						<p class="author-card__bio"><?php echo esc_html( $ttw_author_bio ); ?></p>
					<?php endif; ?>

				</div>

				<div class="author-card__footer">
					<?php if ( $ttw_author_socials ) : ?>
						<div class="author-card__links" aria-label="<?php esc_attr_e( 'Author social links', 'ttw' ); ?>">
							<?php foreach ( $ttw_author_socials as $ttw_social_name => $ttw_social_url ) : ?>
								<?php
								$ttw_social_name = sanitize_key( $ttw_social_name );
								$ttw_social_url  = 'user_email' === $ttw_social_name ? 'mailto:' . sanitize_email( $ttw_social_url ) : $ttw_social_url;
								?>
								<a class="author-card__social author-card__social--<?php echo esc_attr( $ttw_social_name ); ?>" href="<?php echo esc_url( $ttw_social_url ); ?>" target="<?php echo 'user_email' === $ttw_social_name ? '_self' : '_blank'; ?>" rel="noopener noreferrer" aria-label="<?php echo esc_attr( ucwords( str_replace( '_', ' ', $ttw_social_name ) ) ); ?>">
									<?php echo ttw_social_icon_svg( $ttw_social_name ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG output is generated locally. ?>
								</a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<div class="author-card__footer-actions">
						<div class="author-card__stat author-card__stat--compact">
							<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 3h7l4 4v14H7V3Zm7 0v5h5M10 13h6M10 17h6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
							<span><strong><?php echo esc_html( number_format_i18n( $ttw_author_posts ) ); ?>+</strong><?php esc_html_e( 'Articles Published', 'ttw' ); ?></span>
						</div>
					</div>
				</div>
			</section>
<?php /* END: Section: Author */ ?>

<?php /* START: Section: Archive */ ?>
			<section class="category-content author-news-content" aria-labelledby="archive-title">
<?php /* START: Section: Category Content  Header */ ?>
				<header class="category-content__header">
					<div>
						<h2 id="archive-title">
							<?php
							printf(
								esc_html__( 'Articles by %1$s (%2$s)', 'ttw' ),
								esc_html( $ttw_author_name ),
								esc_html( number_format_i18n( $ttw_author_posts ) )
							);
							?>
						</h2>
					</div>
				</header>
<?php /* END: Section: Category Content  Header */ ?>

				<?php if ( have_posts() ) : ?>
					<div class="category-news-list">
						<?php
						while ( have_posts() ) :
							the_post();
							?>
<?php /* START: Section: Article */ ?>
							<article <?php post_class( 'category-news-card' ); ?>>
								<a class="category-news-card__media" href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
									<?php if ( has_post_thumbnail() ) : ?>
										<?php the_post_thumbnail( 'medium_large', array( 'class' => 'category-news-card__image' ) ); ?>
									<?php else : ?>
										<span class="category-news-card__placeholder" aria-hidden="true">
											<svg viewBox="0 0 24 24"><path d="M4 5h16v14H4V5Zm3 10 3.5-4 2.7 3 1.7-1.9L19 16H7Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>
										</span>
									<?php endif; ?>
								</a>

								<div class="category-news-card__body">
									<div class="category-news-card__meta">
										<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></time>
										<button class="category-news-card__favorite" type="button" aria-label="<?php esc_attr_e( 'Save article', 'ttw' ); ?>">
											<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4h10v16l-5-3-5 3V4Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
										</button>
									</div>

									<h2 class="category-news-card__title">
										<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</h2>

									<p class="category-news-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></p>

									<a class="category-news-card__read-more" href="<?php the_permalink(); ?>">
										<?php esc_html_e( 'Read More', 'ttw' ); ?>
										<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h12m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
									</a>
								</div>
							</article>
<?php /* END: Section: Article */ ?>
						<?php endwhile; ?>
					</div>

<?php /* START: Section: Category Pagination */ ?>
					<nav class="category-pagination" aria-label="<?php esc_attr_e( 'Author pagination', 'ttw' ); ?>">
						<?php
						echo wp_kses_post(
							paginate_links(
								array(
									'prev_text' => '<span aria-hidden="true">&lsaquo;</span><span class="screen-reader-text">' . esc_html__( 'Previous', 'ttw' ) . '</span>',
									'next_text' => '<span aria-hidden="true">&rsaquo;</span><span class="screen-reader-text">' . esc_html__( 'Next', 'ttw' ) . '</span>',
								)
							)
						);
						?>
					</nav>
<?php /* END: Section: Category Pagination */ ?>
				<?php else : ?>
					<p class="category-content__empty"><?php esc_html_e( 'No news found for this author.', 'ttw' ); ?></p>
				<?php endif; ?>
			</section>
<?php /* END: Section: Archive */ ?>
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

/* END: File: Author */
