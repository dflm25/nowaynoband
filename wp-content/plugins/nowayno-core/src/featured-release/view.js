/**
 * Audio preview: a single <audio> per release, never autoplayed.
 * The button only starts/stops it; play/pause events keep the state in sync
 * (also when controlled from the OS media keys).
 */
import { store, getContext, getElement } from '@wordpress/interactivity';

store( 'nowayno/release', {
	actions: {
		togglePreview() {
			const { ref } = getElement();
			const audio = ref
				.closest( '.nwn-release' )
				?.querySelector( '.nwn-release__audio' );
			if ( ! audio ) {
				return;
			}
			if ( audio.paused ) {
				// Pause any other preview on the page first.
				document
					.querySelectorAll( '.nwn-release__audio' )
					.forEach( ( other ) => other !== audio && other.pause() );
				audio.play().catch( () => {} );
			} else {
				audio.pause();
			}
		},
		syncPlayback() {
			const context = getContext();
			const { ref } = getElement();
			context.isPlaying = ! ref.paused && ! ref.ended;
		},
	},
} );
