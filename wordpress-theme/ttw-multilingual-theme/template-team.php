<?php
/* START: File: Team */
/**
 * Template Name: Editor Team
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ttw_hero_bg              = get_the_post_thumbnail_url( get_the_ID(), 'full' );
$ttw_leadership_tier_keys = array( 'ceo', 'vp', 'editor', 'video_journalist', 'associate_editor' );
$ttw_leadership_members   = array();

foreach ( $ttw_leadership_tier_keys as $ttw_tier_key ) {
	foreach ( ttw_team_users_by_meta( 'ttw_team_section', $ttw_tier_key ) as $ttw_tier_user ) {
		$ttw_leadership_members[] = $ttw_tier_user;
	}
}

$ttw_senior_writer_members = ttw_team_users_by_meta( 'ttw_team_section', 'senior_writer' );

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
			<?php if ( ! empty( $ttw_leadership_members ) ) : ?>
				<div class="ttw-team-tier">
					<h2 class="ttw-team-tier__title"><?php esc_html_e( 'Leadership Team', 'ttw' ); ?></h2>
					<div class="ttw-team-grid">
						<?php foreach ( $ttw_leadership_members as $ttw_member ) : ?>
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

			<?php if ( ! empty( $ttw_senior_writer_members ) ) : ?>
				<div class="ttw-team-tier">
					<h2 class="ttw-team-tier__title"><?php esc_html_e( 'Senior Writer & Content Editor', 'ttw' ); ?></h2>
					<div class="ttw-team-grid">
						<?php foreach ( $ttw_senior_writer_members as $ttw_member ) : ?>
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

			<?php if ( empty( $ttw_leadership_members ) && empty( $ttw_senior_writer_members ) ) : ?>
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

/* END: File: Team */
