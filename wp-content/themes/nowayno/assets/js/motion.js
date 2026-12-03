/**
 * No Way No: scroll reveals and marquee.
 *
 * Progressive enhancement only: without this file (or with reduced motion,
 * see the inline flag in inc/assets.php) everything is visible and static.
 */

const root = document.documentElement;
const motionAllowed = root.classList.contains( 'nwn-motion' );

/**
 * Reveal-on-scroll for .nwn-reveal, .nwn-reveal-text and .nwn-stagger.
 */
function initReveals() {
	const targets = document.querySelectorAll(
		'.nwn-reveal, .nwn-reveal-text, .nwn-stagger'
	);
	if ( ! targets.length || ! ( 'IntersectionObserver' in window ) ) {
		return;
	}

	// Anything already on screen stays visible: no flash, no delayed LCP.
	const viewport = window.innerHeight;
	targets.forEach( ( el ) => {
		if ( el.getBoundingClientRect().top < viewport ) {
			el.classList.add( 'is-revealed' );
		}
	} );

	const observer = new IntersectionObserver(
		( entries ) => {
			entries.forEach( ( entry ) => {
				if ( entry.isIntersecting ) {
					entry.target.classList.add( 'is-revealed' );
					observer.unobserve( entry.target );
				}
			} );
		},
		// Start slightly BEFORE the element enters (positive bottom margin) so a
		// title is never seen as an empty gap, even if scrolling stops with it
		// at the very bottom of the screen.
		{ rootMargin: '0px 0px 10% 0px', threshold: 0 }
	);

	targets.forEach( ( el ) => {
		if ( ! el.classList.contains( 'is-revealed' ) ) {
			observer.observe( el );
		}
	} );

	root.classList.add( 'nwn-ready' );
}

/**
 * Marquee paragraphs: duplicate the text once (hidden from assistive tech)
 * so the CSS loop is seamless.
 */
function initMarquees() {
	document.querySelectorAll( '.is-style-nwn-marquee' ).forEach( ( el ) => {
		if ( el.querySelector( '.nwn-marquee__track' ) ) {
			return;
		}
		const track = document.createElement( 'span' );
		track.className = 'nwn-marquee__track';

		const original = document.createElement( 'span' );
		original.append( ...el.childNodes );
		const copy = original.cloneNode( true );
		copy.setAttribute( 'aria-hidden', 'true' );

		track.append( original, copy );
		el.append( track );
	} );
}

initMarquees();
if ( motionAllowed ) {
	initReveals();
}
