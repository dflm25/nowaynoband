<?php
/**
 * Concerts block.
 *
 * @var array $attributes Block attributes.
 *
 * @package NoWayNo\Core
 */

use function NoWayNo\Core\get_event_data;
use function NoWayNo\Core\get_events;

defined( 'ABSPATH' ) || exit;

$nwn_show   = in_array( $attributes['show'], array( 'upcoming', 'past', 'all' ), true ) ? $attributes['show'] : 'upcoming';
$nwn_count  = max( 1, min( 50, (int) $attributes['count'] ) );
$nwn_events = array_filter( array_map( static fn( $post ) => get_event_data( $post ), get_events( $nwn_show, $nwn_count ) ) );
$nwn_empty  = $attributes['emptyMessage'] ? $attributes['emptyMessage'] : __( 'No dates announced yet.', 'nowayno-core' );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'nwn-events is-' . $nwn_show ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<?php if ( ! $nwn_events ) : ?>
		<p class="nwn-events__empty"><?php echo esc_html( $nwn_empty ); ?></p>
	<?php else : ?>
		<ol class="nwn-events__list" role="list">
			<?php foreach ( $nwn_events as $nwn_event ) : ?>
				<li class="nwn-event is-<?php echo esc_attr( $nwn_event['status'] ); ?>">
					<time class="nwn-event__date" datetime="<?php echo esc_attr( $nwn_event['datetime'] ); ?>">
						<span class="nwn-event__day"><?php echo esc_html( $nwn_event['day'] ); ?></span>
						<span class="nwn-event__month"><?php echo esc_html( rtrim( $nwn_event['month'], '.' ) ); ?></span>
						<span class="nwn-event__year"><?php echo esc_html( $nwn_event['year'] ); ?></span>
					</time>

					<div class="nwn-event__place">
						<h3 class="nwn-event__city"><?php echo esc_html( $nwn_event['city'] ? $nwn_event['city'] : $nwn_event['title'] ); ?></h3>
						<p class="nwn-event__details">
							<?php
							echo esc_html(
								implode(
									' · ',
									array_filter(
										array(
											$nwn_event['city'] ? $nwn_event['title'] : '',
											$nwn_event['venue'],
											$nwn_event['weekday'] ? rtrim( $nwn_event['weekday'], '.' ) . ( $nwn_event['time'] ? ' ' . $nwn_event['time'] : '' ) : '',
										)
									)
								)
							);
							?>
						</p>
					</div>

					<div class="nwn-event__action">
						<?php if ( 'available' === $nwn_event['status'] && $nwn_event['ticket_url'] && 'past' !== $nwn_show ) : ?>
							<a class="wp-element-button nwn-event__tickets" href="<?php echo esc_url( $nwn_event['ticket_url'] ); ?>" target="_blank" rel="noopener">
								<?php echo esc_html( $nwn_event['status_label'] ); ?>
								<span class="screen-reader-text">
									<?php
									/* translators: 1: city, 2: date. */
									echo esc_html( sprintf( __( 'for %1$s, %2$s (opens in a new tab)', 'nowayno-core' ), $nwn_event['city'] ? $nwn_event['city'] : $nwn_event['title'], $nwn_event['day'] . ' ' . $nwn_event['month'] ) );
									?>
								</span>
							</a>
						<?php elseif ( 'available' !== $nwn_event['status'] ) : ?>
							<span class="nwn-event__status"><?php echo esc_html( $nwn_event['status_label'] ); ?></span>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
	<?php endif; ?>
</div>
