<?php
/**
 * Featured release block.
 *
 * @var array    $attributes Block attributes.
 * @var WP_Block $block      Block instance.
 *
 * @package NoWayNo\Core
 */

use function NoWayNo\Core\editor_notice;
use function NoWayNo\Core\get_featured_release;
use function NoWayNo\Core\get_release_data;

defined( 'ABSPATH' ) || exit;

$nwn_is_hero = ! empty( $attributes['isHero'] );

switch ( $attributes['source'] ) {
	case 'none':
		$nwn_post = null;
		break;
	case 'selected':
		// get_post( 0 ) would return the current page: an empty choice means "none".
		$nwn_post = $attributes['releaseId'] ? get_post( (int) $attributes['releaseId'] ) : null;
		break;
	case 'current':
		$nwn_post = get_post( isset( $block->context['postId'] ) ? $block->context['postId'] : get_the_ID() );
		break;
	default:
		$nwn_post = get_featured_release();
}

$nwn_release = $nwn_post ? get_release_data( $nwn_post ) : null;

// Left blank on purpose: the hero keeps its background so the page layout
// (and the header overlaid on it) stays intact; elsewhere nothing is printed.
$nwn_is_blank = 'none' === $attributes['source'] || ( 'selected' === $attributes['source'] && ! $attributes['releaseId'] );

if ( ! $nwn_release && $nwn_is_blank ) {
	if ( $nwn_is_hero ) {
		printf(
			'<div %s aria-hidden="true">%s<span class="nwn-release__ring"></span></div>',
			get_block_wrapper_attributes( array( 'class' => 'nwn-release is-hero is-blank' . ( $attributes['backgroundId'] ? ' has-backdrop' : '' ) ) ), // phpcs:ignore WordPress.Security.EscapeOutput
			$attributes['backgroundId'] ? '<div class="nwn-release__backdrop">' . wp_get_attachment_image( (int) $attributes['backgroundId'], 'full', false, array( 'alt' => '', 'sizes' => '100vw', 'loading' => 'eager', 'fetchpriority' => 'high' ) ) . '</div>' : '' // phpcs:ignore WordPress.Security.EscapeOutput
		);
	}
	echo editor_notice( __( 'No release selected: this block is left blank on the site.', 'nowayno-core' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	return;
}

if ( ! $nwn_release ) {
	echo editor_notice( __( 'No release to show yet. Add one under Music → Add release.', 'nowayno-core' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	return;
}

$nwn_level = min( 6, max( 1, (int) $attributes['headingLevel'] ) );

if ( $nwn_release['is_future'] ) {
	$nwn_eyebrow = sprintf(
		/* translators: %s: release date. */
		__( 'Out %s', 'nowayno-core' ),
		wp_date( 'd.m.Y', strtotime( $nwn_release['date'] ) )
	);
} elseif ( $nwn_release['is_recent'] ) {
	$nwn_eyebrow = __( 'New release', 'nowayno-core' );
} else {
	$nwn_eyebrow = __( 'Featured release', 'nowayno-core' );
}
$nwn_meta = implode( ' · ', array_filter( array( $nwn_release['type_label'], $nwn_release['year'] ) ) );

$nwn_wrapper = get_block_wrapper_attributes(
	array(
		'class'                 => 'nwn-release' . ( $nwn_is_hero ? ' is-hero' : '' ) . ( $attributes['backgroundId'] ? ' has-backdrop' : '' ),
		'data-wp-interactive'   => 'nowayno/release',
		'data-wp-context'       => wp_json_encode( array( 'isPlaying' => false ) ),
		'data-wp-class--is-playing' => 'context.isPlaying',
	)
);

// Above-the-fold images on the hero are the LCP candidates: load them eagerly.
$nwn_img_loading = $nwn_is_hero ? array(
	'loading'       => 'eager',
	'fetchpriority' => 'high',
) : array( 'loading' => 'lazy' );
?>
<section <?php echo $nwn_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput ?> aria-labelledby="nwn-release-<?php echo esc_attr( $nwn_release['id'] ); ?>">
	<?php if ( $attributes['backgroundId'] ) : ?>
		<div class="nwn-release__backdrop" aria-hidden="true">
			<?php
			echo wp_get_attachment_image(
				(int) $attributes['backgroundId'],
				'full',
				false,
				array(
					'alt'     => '',
					'sizes'   => '100vw',
					'loading' => $nwn_is_hero ? 'eager' : 'lazy',
				)
			);
			?>
		</div>
	<?php endif; ?>
	<span class="nwn-release__ring" aria-hidden="true"></span>

	<div class="nwn-release__inner">
		<p class="nwn-release__eyebrow">
			<span class="nwn-release__dot" aria-hidden="true"></span>
			<span><?php echo esc_html( $nwn_eyebrow ); ?></span>
			<?php if ( $nwn_meta ) : ?>
				<span class="nwn-release__meta"><?php echo esc_html( $nwn_meta ); ?></span>
			<?php endif; ?>
		</p>

		<?php if ( $nwn_release['cover_id'] ) : ?>
			<figure class="nwn-release__cover">
				<?php
				echo wp_get_attachment_image(
					$nwn_release['cover_id'],
					'large',
					false,
					array_merge(
						array(
							/* translators: %s: release title. */
							'alt'   => sprintf( __( 'Cover art of %s', 'nowayno-core' ), $nwn_release['title'] ),
							'sizes' => '(min-width: 782px) 40vw, 90vw',
						),
						$nwn_img_loading
					)
				);
				?>
			</figure>
		<?php endif; ?>

		<h<?php echo (int) $nwn_level; ?> class="nwn-release__title" id="nwn-release-<?php echo esc_attr( $nwn_release['id'] ); ?>">
			<?php if ( 'current' === $attributes['source'] ) : ?>
				<?php echo esc_html( $nwn_release['title'] ); ?>
			<?php else : ?>
				<a href="<?php echo esc_url( $nwn_release['permalink'] ); ?>"><?php echo esc_html( $nwn_release['title'] ); ?></a>
			<?php endif; ?>
		</h<?php echo (int) $nwn_level; ?>>

		<?php if ( $nwn_release['excerpt'] ) : ?>
			<p class="nwn-release__summary"><?php echo esc_html( $nwn_release['excerpt'] ); ?></p>
		<?php endif; ?>

		<div class="nwn-release__actions">
			<?php if ( $nwn_release['listen_url'] ) : ?>
				<a class="wp-element-button nwn-release__listen" href="<?php echo esc_url( $nwn_release['listen_url'] ); ?>" target="_blank" rel="noopener">
					<span class="nwn-eq" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
					<span><?php esc_html_e( 'Listen now', 'nowayno-core' ); ?></span>
					<span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'nowayno-core' ); ?></span>
				</a>
			<?php endif; ?>

			<?php if ( $nwn_release['audio_url'] ) : ?>
				<button
					type="button"
					class="nwn-release__preview"
					aria-pressed="false"
					data-wp-bind--aria-pressed="context.isPlaying"
					data-wp-on--click="actions.togglePreview"
				>
					<span class="nwn-release__preview-icon" aria-hidden="true"></span>
					<span><?php esc_html_e( 'Preview', 'nowayno-core' ); ?></span>
				</button>
				<audio
					class="nwn-release__audio"
					preload="none"
					src="<?php echo esc_url( $nwn_release['audio_url'] ); ?>"
					data-wp-on--play="actions.syncPlayback"
					data-wp-on--pause="actions.syncPlayback"
					data-wp-on--ended="actions.syncPlayback"
				></audio>
			<?php endif; ?>
		</div>

		<?php if ( $attributes['showPlatforms'] && $nwn_release['platforms'] ) : ?>
			<ul class="nwn-release__platforms" aria-label="<?php esc_attr_e( 'Streaming platforms', 'nowayno-core' ); ?>">
				<?php foreach ( $nwn_release['platforms'] as $nwn_platform ) : ?>
					<li>
						<a href="<?php echo esc_url( $nwn_platform['url'] ); ?>" target="_blank" rel="noopener">
							<?php echo esc_html( $nwn_platform['label'] ); ?><span aria-hidden="true"> ↗</span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
