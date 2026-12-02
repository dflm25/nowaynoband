<?php
/**
 * Music videos block: privacy-friendly "lite" YouTube embeds. Nothing is
 * requested from YouTube's player until the visitor presses play.
 *
 * @var array $attributes Block attributes.
 *
 * @package NoWayNo\Core
 */

use function NoWayNo\Core\editor_notice;
use function NoWayNo\Core\get_video_data;

use const NoWayNo\Core\VIDEO;

defined( 'ABSPATH' ) || exit;

$nwn_posts  = get_posts(
	array(
		'post_type'      => VIDEO,
		'posts_per_page' => max( 1, min( 12, (int) $attributes['count'] ) ),
		'no_found_rows'  => true,
	)
);
$nwn_videos = array_values( array_filter( array_map( static fn( $post ) => get_video_data( $post ), $nwn_posts ) ) );

if ( ! $nwn_videos ) {
	echo editor_notice( __( 'No videos yet. Add one under Videos → Add video.', 'nowayno-core' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	return;
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'nwn-videos' . ( count( $nwn_videos ) > 1 ? ' has-list' : '' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?> data-wp-interactive="nowayno/videos">
	<ul class="nwn-videos__list" role="list">
		<?php foreach ( $nwn_videos as $nwn_index => $nwn_video ) : ?>
			<?php
			$nwn_is_featured = 0 === $nwn_index;
			$nwn_embed       = $nwn_video['youtube_id']
				? 'https://www.youtube-nocookie.com/embed/' . rawurlencode( $nwn_video['youtube_id'] ) . '?autoplay=1&rel=0&enablejsapi=1'
				: '';
			?>
			<li
				class="nwn-video<?php echo $nwn_is_featured ? ' is-featured' : ''; ?>"
				data-wp-context="<?php echo esc_attr( wp_json_encode( array( 'src' => $nwn_embed, 'isPlaying' => false ) ) ); ?>"
				data-wp-class--is-playing="context.isPlaying"
			>
				<div class="nwn-video__frame">
					<?php if ( $nwn_embed ) : ?>
						<button
							type="button"
							class="nwn-video__play"
							data-wp-on--click="actions.play"
							data-wp-bind--hidden="context.isPlaying"
						>
					<?php elseif ( $nwn_video['url'] ) : ?>
						<a class="nwn-video__play" href="<?php echo esc_url( $nwn_video['url'] ); ?>" target="_blank" rel="noopener">
					<?php else : ?>
						<span class="nwn-video__play">
					<?php endif; ?>

						<?php
						if ( $nwn_video['thumb_id'] ) {
							echo wp_get_attachment_image(
								$nwn_video['thumb_id'],
								$nwn_is_featured ? 'full' : 'large',
								false,
								array(
									'alt'     => '',
									'loading' => 'lazy',
									'sizes'   => $nwn_is_featured ? '(min-width: 782px) 66vw, 100vw' : '(min-width: 782px) 30vw, 100vw',
								)
							);
						} elseif ( $nwn_video['youtube_id'] ) {
							printf(
								'<img src="%s" alt="" loading="lazy" decoding="async" width="640" height="480">',
								esc_url( 'https://i.ytimg.com/vi/' . rawurlencode( $nwn_video['youtube_id'] ) . '/' . ( $nwn_is_featured ? 'sddefault' : 'mqdefault' ) . '.jpg' )
							);
						}
						?>
						<span class="nwn-video__icon" aria-hidden="true"></span>
						<span class="screen-reader-text">
							<?php
							/* translators: %s: video title. */
							echo esc_html( sprintf( __( 'Play video: %s', 'nowayno-core' ), $nwn_video['title'] ) );
							?>
						</span>

					<?php if ( $nwn_embed ) : ?>
						</button>
						<iframe
							class="nwn-video__player"
							title="<?php echo esc_attr( $nwn_video['title'] ); ?>"
							allow="autoplay; encrypted-media; picture-in-picture; fullscreen"
							allowfullscreen
							hidden
							data-wp-bind--hidden="!context.isPlaying"
							data-wp-bind--src="context.playerSrc"
						></iframe>
					<?php elseif ( $nwn_video['url'] ) : ?>
						</a>
					<?php else : ?>
						</span>
					<?php endif; ?>
				</div>

				<div class="nwn-video__caption">
					<span class="nwn-video__index" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $nwn_index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
					<h3 class="nwn-video__title"><?php echo esc_html( $nwn_video['title'] ); ?></h3>
					<?php if ( $nwn_is_featured && $nwn_video['excerpt'] ) : ?>
						<p class="nwn-video__excerpt"><?php echo esc_html( $nwn_video['excerpt'] ); ?></p>
					<?php endif; ?>
				</div>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
