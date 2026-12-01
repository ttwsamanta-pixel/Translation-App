<?php
/* START: File: Team Profile */
/**
 * Featured team member author profile.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ttw_author = get_queried_object();
$ttw_is_correspondent = $ttw_author instanceof WP_Post && 'ttw_intl_corr' === $ttw_author->post_type;

if ( ! ( $ttw_author instanceof WP_User ) && ! $ttw_is_correspondent ) {
	/* START: Section: Footer Include */
get_footer();
/* END: Section: Footer Include */
	return;
}

$ttw_user_id     = $ttw_author->ID;
$ttw_designation = get_user_meta( $ttw_user_id, 'ttw_team_designation', true );
$ttw_bio         = get_the_author_meta( 'description', $ttw_user_id );
$ttw_team_url    = ttw_get_back_to_team_url();
$ttw_socials     = array( 'linkedin', 'twitter', 'facebook', 'instagram', 'youtube', 'user_url' );

/* START: Section: Correspondent Profile Data */
$ttw_profile_name = $ttw_author->display_name ?? '';
$ttw_profile_links = array();
if ( $ttw_is_correspondent ) {
	$ttw_profile_name = $ttw_author->post_title;
	$ttw_designation = get_post_meta( $ttw_user_id, '_ttw_ic_designation', true );
	$ttw_bio = post_password_required( $ttw_author ) ? '' : $ttw_author->post_content;
	$ttw_rows = get_post_meta( $ttw_user_id, '_ttw_ic_socials', true );
	foreach ( is_array( $ttw_rows ) ? $ttw_rows : array() as $ttw_row ) {
		$ttw_profile_links[ $ttw_row['platform'] ?? '' ] = $ttw_row['url'] ?? '';
	}
} else {
	foreach ( $ttw_socials as $ttw_field ) {
		$ttw_profile_links[ $ttw_field ] = get_the_author_meta( $ttw_field, $ttw_user_id );
	}
}
/* END: Section: Correspondent Profile Data */

/* START: Section: Header Include */
get_header();
/* END: Section: Header Include */
?>

<?php /* START: Section: Site Main */ ?>
<main id="primary-content" class="site-main ttw-profile-page">
	<div class="container ttw-profile-wrap">
		<a class="ttw-profile-back" href="<?php echo esc_url( $ttw_team_url ); ?>"><?php esc_html_e( 'Back to Team', 'ttw' ); ?></a>

<?php /* START: Section: Ttw Profile Card */ ?>
		<article class="ttw-profile-card">
			<div class="ttw-profile-card__aside">
				<div class="ttw-profile-photo">
					<?php echo $ttw_is_correspondent ? get_the_post_thumbnail( $ttw_user_id, 'medium', array( 'alt' => $ttw_profile_name ) ) : ttw_team_avatar_html( $ttw_user_id, 300 ); ?>
				</div>

				<h1 class="ttw-profile-name"><?php echo esc_html( $ttw_profile_name ); ?></h1>

				<?php if ( $ttw_designation ) : ?>
					<p class="ttw-profile-designation"><?php echo esc_html( $ttw_designation ); ?></p>
				<?php endif; ?>

				<div class="ttw-profile-socials">
					<?php foreach ( $ttw_profile_links as $ttw_field => $ttw_social_url ) : ?>
						<?php
						if ( ! $ttw_social_url ) {
							continue;
						}
						?>
						<a class="ttw-profile-social" href="<?php echo esc_url( $ttw_social_url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $ttw_field ); ?>">
							<?php echo ttw_social_icon_svg( $ttw_field ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="ttw-profile-card__body">
				<?php if ( $ttw_is_correspondent && post_password_required( $ttw_author ) ) : ?>
					<?php echo get_the_password_form( $ttw_author ); ?>
				<?php elseif ( $ttw_bio ) : ?>
					<?php echo wp_kses_post( wpautop( $ttw_is_correspondent ? $ttw_bio : esc_html( $ttw_bio ) ) ); ?>
				<?php else : ?>
					<p><?php esc_html_e( 'No bio available yet.', 'ttw' ); ?></p>
				<?php endif; ?>
			</div>
		</article>
<?php /* END: Section: Ttw Profile Card */ ?>
	</div>
</main>
<?php /* END: Section: Site Main */ ?>

<?php
/* START: Section: Footer Include */
get_footer();
/* END: Section: Footer Include */

/* END: File: Team Profile */
