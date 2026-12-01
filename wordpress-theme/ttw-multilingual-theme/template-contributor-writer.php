<?php
/* START: File: Contributor Writer */
/**
 * Template Name: Contributor Writer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ttw_hero_bg             = get_the_post_thumbnail_url( get_the_ID(), 'full' );
$ttw_contributor_writers = ttw_team_users_by_meta( 'ttw_team_section', 'contributor_writer' );

/* START: Section: Header Include */
get_header();
/* END: Section: Header Include */
?>

<?php /* START: Section: Site Main */ ?>
<main id="primary-content" class="site-main ttw-team-page">
<?php /* START: Section: Ttw Team Hero */ ?>
	<section class="ttw-team-hero"<?php echo $ttw_hero_bg ? ' style="background-image:url(' . esc_url( $ttw_hero_bg ) . ');"' : ''; ?>>
		<div class="container ttw-team-hero__inner">
			<p class="ttw-team-hero__eyebrow"><?php esc_html_e( 'Meet The Team', 'ttw' ); ?></p>
			<h1><?php the_title(); ?></h1>
		</div>
	</section>
<?php /* END: Section: Ttw Team Hero */ ?>

<?php /* START: Section: Ttw Team Section */ ?>
	<section class="ttw-team-section">
		<div class="container">
			<?php if ( ! empty( $ttw_contributor_writers ) ) : ?>
				<div class="ttw-team-grid">
					<?php foreach ( $ttw_contributor_writers as $ttw_member ) : ?>
						<a class="ttw-team-card" href="<?php echo esc_url( get_author_posts_url( $ttw_member->ID ) ); ?>">
							<span class="ttw-team-card__photo"><?php echo ttw_team_avatar_html( $ttw_member->ID, 300 ); ?></span>
							<span class="ttw-team-card__name"><?php echo esc_html( $ttw_member->display_name ); ?></span>
						</a>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<p class="ttw-team-empty"><?php esc_html_e( 'No contributor writers to show yet.', 'ttw' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
<?php /* END: Section: Ttw Team Section */ ?>
</main>
<?php /* END: Section: Site Main */ ?>

<?php
/* START: Section: Footer Include */
get_footer();
/* END: Section: Footer Include */

/* END: File: Contributor Writer */
