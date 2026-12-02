/**
 * Lite YouTube embed: the iframe gets its src (and YouTube its first request)
 * only after the visitor presses play. Starting one video pauses the others.
 */
import { store, getContext, getElement } from '@wordpress/interactivity';

const PLAYER_ORIGIN = 'https://www.youtube-nocookie.com';

store( 'nowayno/videos', {
	actions: {
		play() {
			const context = getContext();
			const { ref } = getElement();
			const frame = ref.closest( '.nwn-video__frame' );

			document
				.querySelectorAll( '.nwn-video__player:not([hidden])' )
				.forEach( ( player ) =>
					player.contentWindow?.postMessage(
						JSON.stringify( {
							event: 'command',
							func: 'pauseVideo',
							args: [],
						} ),
						PLAYER_ORIGIN
					)
				);

			context.playerSrc = context.src;
			context.isPlaying = true;

			// Move focus into the player so keyboard users can control it.
			requestAnimationFrame( () =>
				frame?.querySelector( 'iframe' )?.focus()
			);
		},
	},
} );
