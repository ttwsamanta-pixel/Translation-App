<?php
/* START: File: Our Team */
/**
 * Template Name: Our Team
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ttw_hero_bg          = get_the_post_thumbnail_url( get_the_ID(), 'full' );
$ttw_our_team_members = array_merge(
	ttw_team_users_by_meta( 'ttw_team_section', 'ceo' ),
	ttw_team_users_by_meta( 'ttw_team_section', 'vp' ),
	ttw_team_users_by_meta( 'ttw_our_team_video_journalist', '1' )
);
$ttw_correspondents   = ttw_get_international_correspondents();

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
			<?php if ( ! empty( $ttw_our_team_members ) ) : ?>
				<div class="ttw-team-tier">
					<div class="ttw-team-grid">
						<?php foreach ( $ttw_our_team_members as $ttw_member ) : ?>
							<?php $ttw_designation = get_user_meta( $ttw_member->ID, 'ttw_team_designation', true ); ?>
							<a class="ttw-team-card" href="<?php echo esc_url( get_author_posts_url( $ttw_member->ID ) ); ?>">
								<span class="ttw-team-card__photo"><?php echo ttw_team_avatar_html( $ttw_member->ID, 300 ); ?></span>
								<span class="ttw-team-card__name"><?php echo esc_html( $ttw_member->display_name ); ?></span>
								<?php if ( $ttw_designation ) : ?>
									<span class="ttw-team-card__designation"><?php echo esc_html( $ttw_designation ); ?></span>
								<?php endif; ?>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $ttw_correspondents ) ) : ?>
				<div class="ttw-team-tier">
					<div class="ttw-team-grid">
						<?php foreach ( $ttw_correspondents as $ttw_corr ) : ?>
							<?php
							$ttw_corr_designation = get_post_meta( $ttw_corr->ID, '_ttw_ic_designation', true );
							$ttw_corr_location    = get_post_meta( $ttw_corr->ID, '_ttw_ic_location', true );
							?>
							<a class="ttw-team-card" href="<?php echo esc_url( get_permalink( $ttw_corr->ID ) ); ?>">
								<span class="ttw-team-card__photo">
									<?php
									if ( has_post_thumbnail( $ttw_corr->ID ) ) {
										echo get_the_post_thumbnail( $ttw_corr->ID, 'medium', array( 'alt' => '' ) );
									} else {
										echo ttw_team_default_avatar_svg();
									}
									?>
								</span>
								<span class="ttw-team-card__name"><?php echo esc_html( get_the_title( $ttw_corr ) ); ?></span>
								<?php if ( $ttw_corr_designation ) : ?>
									<span class="ttw-team-card__designation ttw-team-card__designation--corr"><?php echo esc_html( $ttw_corr_designation ); ?></span>
								<?php endif; ?>
								<?php if ( $ttw_corr_location ) : ?>
									<span class="ttw-team-card__location"><?php echo esc_html( $ttw_corr_location ); ?></span>
								<?php endif; ?>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>

			<?php if ( empty( $ttw_our_team_members ) && empty( $ttw_correspondents ) ) : ?>
				<p class="ttw-team-empty"><?php esc_html_e( 'No team members to show yet.', 'ttw' ); ?></p>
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

/* END: File: Our Team */
