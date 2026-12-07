<?php
/**
 * Institution profile template, shown on single institution pages.
 *
 * Copy to yourtheme/kaae-institution-directory/profile.php to override.
 *
 * @var array $args {
 *     @type int    $post_id     Institution ID.
 *     @type string $description The filtered post content.
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id = $args['post_id'];
$logo    = kaae_id_get_logo( $post_id, 'medium' );
$acronym = kaae_id_get_value( 'institution_acronym', $post_id );
$types   = kaae_id_get_types( $post_id );
$website = kaae_id_get_website( $post_id );
$email   = kaae_id_get_email( $post_id );

$sections = array(
	array(
		'title' => __( 'General Information', 'kaae-institution-directory' ),
		'rows'  => array(
			__( 'Acronym', 'kaae-institution-directory' )          => esc_html( $acronym ),
			__( 'City', 'kaae-institution-directory' )             => esc_html( kaae_id_get_value( 'institution_city', $post_id ) ),
			__( 'Institution Type', 'kaae-institution-directory' ) => esc_html( implode( ', ', $types ) ),
		),
	),
	array(
		'title' => __( 'Contact Details', 'kaae-institution-directory' ),
		'rows'  => array(
			__( 'Website', 'kaae-institution-directory' )       => $website ? sprintf( '<a href="%s" rel="noopener" target="_blank">%s</a>', esc_url( $website['url'] ), esc_html( $website['label'] ) ) : '',
			__( 'Contact email', 'kaae-institution-directory' ) => $email ? sprintf( '<a href="%s">%s</a>', esc_url( 'mailto:' . $email ), esc_html( $email ) ) : '',
		),
	),
	array(
		'title' => __( 'Accreditation Information', 'kaae-institution-directory' ),
		'rows'  => array(
			__( 'Accreditation Liaison Officer (ALO)', 'kaae-institution-directory' ) => esc_html( kaae_id_get_value( 'alo_name', $post_id ) ),
			__( 'Phase', 'kaae-institution-directory' )                               => esc_html( kaae_id_get_value( 'accreditation_phase', $post_id ) ),
			__( 'Phase Status', 'kaae-institution-directory' )                        => esc_html( kaae_id_get_value( 'phase_status', $post_id ) ),
			__( 'Accreditation Date', 'kaae-institution-directory' )                  => esc_html( kaae_id_get_date( $post_id ) ),
		),
	),
);
?>
<div class="kaae-id-profile">
	<?php if ( $logo || $acronym || $types ) : ?>
		<div class="kaae-id-profile__header">
			<?php if ( $logo ) : ?>
				<div class="kaae-id-profile__logo"><?php echo $logo; // phpcs:ignore WordPress.Security.EscapeOutput -- built by wp_get_attachment_image(). ?></div>
			<?php endif; ?>
			<div class="kaae-id-badges">
				<?php if ( $acronym ) : ?>
					<span class="kaae-id-badge kaae-id-badge--strong" dir="auto"><?php echo esc_html( $acronym ); ?></span>
				<?php endif; ?>
				<?php foreach ( $types as $type ) : ?>
					<span class="kaae-id-badge" dir="auto"><?php echo esc_html( $type ); ?></span>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( '' !== trim( wp_strip_all_tags( $args['description'] ) ) ) : ?>
		<div class="kaae-id-profile__description" dir="auto">
			<?php echo $args['description']; // phpcs:ignore WordPress.Security.EscapeOutput -- post content already passed through the_content filters. ?>
		</div>
	<?php endif; ?>

	<div class="kaae-id-profile__sections">
		<?php foreach ( $sections as $section ) : ?>
			<?php
			$rows = array_filter( $section['rows'], 'strlen' );
			if ( ! $rows ) {
				continue;
			}
			?>
			<section class="kaae-id-section">
				<h2 class="kaae-id-section__title"><?php echo esc_html( $section['title'] ); ?></h2>
				<dl class="kaae-id-details">
					<?php foreach ( $rows as $label => $value ) : ?>
						<div class="kaae-id-details__row">
							<dt><?php echo esc_html( $label ); ?></dt>
							<dd dir="auto"><?php echo $value; // phpcs:ignore WordPress.Security.EscapeOutput -- each value is escaped when the row is built above. ?></dd>
						</div>
					<?php endforeach; ?>
				</dl>
			</section>
		<?php endforeach; ?>
	</div>

	<?php $directory_url = kaae_id_directory_url(); ?>
	<?php if ( $directory_url ) : ?>
		<p class="kaae-id-profile__back">
			<a href="<?php echo esc_url( $directory_url ); ?>"><?php esc_html_e( 'Back to the institution directory', 'kaae-institution-directory' ); ?></a>
		</p>
	<?php endif; ?>
</div>
