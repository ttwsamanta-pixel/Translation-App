<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$ttw_current_category = $args['category'];
$ttw_category_title   = $args['title'];
$ttw_news_query       = $args['query'];
$ttw_pagination       = $args['pagination'] ?? array();
$ttw_rail_items       = $args['menu_items'] ?? ttw_category_menu_items();
?>
<?php /* START: Section: Site Main */ ?>
<main id="primary-content" class="site-main category-archive">
	<div class="container content-layout category-layout">
<?php /* START: Section: Main Content Column */ ?>
		<div class="content-layout__main category-layout__main">
<?php /* START: Section: Category Rail */ ?>
			<nav class="category-rail" aria-label="<?php esc_attr_e( 'Category Menu', 'ttw' ); ?>">
				<?php foreach ( $ttw_rail_items as $ttw_menu_item ) : ?>
					<?php
					$ttw_item_term_id = isset( $ttw_menu_item['term_id'] ) ? absint( $ttw_menu_item['term_id'] ) : 0;
					$ttw_item_label   = isset( $ttw_menu_item['name'] ) ? $ttw_menu_item['name'] : '';
					$ttw_item_url     = isset( $ttw_menu_item['url'] ) ? $ttw_menu_item['url'] : '#';
					$ttw_is_active    = $ttw_menu_item['active'] ?? ( $ttw_current_category instanceof WP_Term && $ttw_item_term_id === (int) $ttw_current_category->term_id );
					?>
					<a class="category-rail__link<?php echo $ttw_is_active ? ' is-active' : ''; ?>" href="<?php echo esc_url( $ttw_item_url ); ?>" aria-label="<?php echo esc_attr( $ttw_item_label ); ?>"<?php echo $ttw_is_active ? ' aria-current="page"' : ''; ?>>
						<span class="category-rail__icon"><?php echo ttw_category_image_markup( $ttw_item_term_id, $ttw_item_label, 'category-rail__image' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Icon markup is escaped or locally generated. ?></span>
						<span class="category-rail__tooltip"><?php echo esc_html( $ttw_item_label ); ?></span>
					</a>
				<?php endforeach; ?>
			</nav>
<?php /* END: Section: Category Rail */ ?>

<?php /* START: Section: Category */ ?>
			<section class="category-content" aria-labelledby="category-title">
<?php /* START: Section: Category Content  Header */ ?>
				<header class="category-content__header">
					<div>
<?php /* START: Section: Category Breadcrumb */ ?>
						<nav class="category-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'ttw' ); ?>">
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'ttw' ); ?></a>
							<span aria-hidden="true">/</span>
							<a href="<?php echo esc_url( home_url( '/news/' ) ); ?>"><?php esc_html_e( 'News', 'ttw' ); ?></a>
							<span aria-hidden="true">/</span>
							<span><?php echo esc_html( $ttw_category_title ); ?></span>
						</nav>
<?php /* END: Section: Category Breadcrumb */ ?>
						<h1 id="category-title"><?php echo esc_html( $ttw_category_title ); ?></h1>
					</div>
				</header>
<?php /* END: Section: Category Content  Header */ ?>

				<?php if ( $ttw_news_query->have_posts() ) : ?>
					<div class="category-news-list">
						<?php
						$ttw_category_news_counter = 0;
						while ( $ttw_news_query->have_posts() ) :
							$ttw_news_query->the_post();
							$ttw_category_news_counter++;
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
<?php /* START: Section: Category In-Feed Advertisements */ ?>
							<?php if ( 1 === $ttw_category_news_counter ) : ?>
								<?php ttw_ad_slot( 'category-feed' ); ?>
							<?php endif; ?>
							<?php if ( 4 === $ttw_category_news_counter ) { ttw_ad_slot( 'category-feed-secondary' ); } ?>
<?php /* END: Section: Category In-Feed Advertisements */ ?>
						<?php endwhile; ?>
					</div>

<?php /* START: Section: Category Pagination */ ?>
					<nav class="category-pagination" aria-label="<?php esc_attr_e( 'Category pagination', 'ttw' ); ?>">
						<?php
						echo wp_kses_post(
							paginate_links(
								array_merge( $ttw_pagination, array(
									'prev_text' => '<span aria-hidden="true">&lsaquo;</span><span class="screen-reader-text">' . esc_html__( 'Previous', 'ttw' ) . '</span>',
									'next_text' => '<span aria-hidden="true">&rsaquo;</span><span class="screen-reader-text">' . esc_html__( 'Next', 'ttw' ) . '</span>',
								) )
							)
						);
						?>
					</nav>
<?php /* END: Section: Category Pagination */ ?>
				<?php else : ?>
					<p class="category-content__empty"><?php esc_html_e( 'No news found in this category.', 'ttw' ); ?></p>
				<?php endif; ?>
			</section>
<?php /* END: Section: Category */ ?>
		</div>
<?php /* END: Section: Main Content Column */ ?>

<?php wp_reset_postdata(); ?>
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
