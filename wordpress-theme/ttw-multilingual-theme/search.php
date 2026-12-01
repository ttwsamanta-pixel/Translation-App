<?php
/* START: File: Search */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ttw_search_query = get_search_query( false );

global $wp_query;
$ttw_search_page = max( 1, (int) get_query_var( 'paged' ) );
$ttw_search_has_next = count( $wp_query->posts ) > 10;
if ( $ttw_search_has_next ) {
	$wp_query->posts = array_slice( $wp_query->posts, 0, 10 );
	$wp_query->post_count = count( $wp_query->posts );
}

/* START: Section: Header Include */
get_header();
/* END: Section: Header Include */
?>

<?php /* START: Section: Site Main */ ?>
<main id="primary-content" class="site-main category-archive">
	<div class="container content-layout category-layout archive-news-layout">
<?php /* START: Section: Main Content Column */ ?>
		<div class="content-layout__main">
<?php /* START: Section: Archive */ ?>
			<section class="category-content" aria-labelledby="archive-title">
<?php /* START: Section: Category Content  Header */ ?>
				<header class="category-content__header">
					<div>
<?php /* START: Section: Category Breadcrumb */ ?>
						<nav class="category-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'ttw' ); ?>">
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'ttw' ); ?></a>
							<span aria-hidden="true">/</span>
							<a href="<?php echo esc_url( home_url( '/news/' ) ); ?>"><?php esc_html_e( 'News', 'ttw' ); ?></a>
							<span aria-hidden="true">/</span>
							<span><?php esc_html_e( 'Search', 'ttw' ); ?></span>
						</nav>
<?php /* END: Section: Category Breadcrumb */ ?>
						<h1 id="archive-title">
							<?php
							if ( $ttw_search_query ) {
								printf(
									esc_html__( 'Search : %s', 'ttw' ),
									esc_html( $ttw_search_query )
								);
							} else {
								esc_html_e( 'Search :', 'ttw' );
							}
							?>
						</h1>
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
					<nav class="category-pagination" aria-label="<?php esc_attr_e( 'Search pagination', 'ttw' ); ?>">
						<?php if ( $ttw_search_page > 1 ) : ?>
							<a class="page-numbers" href="<?php echo esc_url( get_pagenum_link( $ttw_search_page - 1 ) ); ?>"><?php esc_html_e( 'Previous', 'ttw' ); ?></a>
						<?php endif; ?>
						<?php if ( $ttw_search_has_next ) : ?>
							<a class="page-numbers" href="<?php echo esc_url( get_pagenum_link( $ttw_search_page + 1 ) ); ?>"><?php esc_html_e( 'Next', 'ttw' ); ?></a>
						<?php endif; ?>
					</nav>
<?php /* END: Section: Category Pagination */ ?>
				<?php else : ?>
					<p class="category-content__empty">
						<?php esc_html_e( 'No news found for this search.', 'ttw' ); ?>
					</p>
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

/* END: File: Search */
