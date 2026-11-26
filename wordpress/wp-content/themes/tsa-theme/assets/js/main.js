/**
 * TSA Theme — main.js
 *
 * Handles mobile navigation drawer and other approved interactions.
 * Respects prefers-reduced-motion.
 *
 * @package TSA_Theme
 */

( function () {
	'use strict';

	const prefersReducedMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	// =========================================================================
	// Mobile navigation drawer
	// =========================================================================

	const toggleBtn = document.querySelector( '.tsa-nav-toggle' );
	const drawer    = document.getElementById( 'tsa-mobile-drawer' );
	const closeBtn  = document.querySelector( '.tsa-mobile-drawer__close' );
	const overlay   = document.querySelector( '.tsa-mobile-drawer__overlay' );

	if ( ! toggleBtn || ! drawer ) {
		return;
	}

	function openDrawer() {
		drawer.hidden  = false;
		overlay.hidden = false;
		drawer.classList.add( 'is-open' );
		toggleBtn.setAttribute( 'aria-expanded', 'true' );
		document.body.classList.add( 'tsa-drawer-open' );

		// Move focus to the close button
		if ( closeBtn ) {
			closeBtn.focus();
		}
	}

	function closeDrawer() {
		drawer.classList.remove( 'is-open' );
		toggleBtn.setAttribute( 'aria-expanded', 'false' );
		document.body.classList.remove( 'tsa-drawer-open' );

		const duration = prefersReducedMotion ? 0 : 300;

		setTimeout( function () {
			drawer.hidden  = true;
			overlay.hidden = true;
		}, duration );

		// Return focus to the toggle button
		toggleBtn.focus();
	}

	toggleBtn.addEventListener( 'click', openDrawer );

	if ( closeBtn ) {
		closeBtn.addEventListener( 'click', closeDrawer );
	}

	if ( overlay ) {
		overlay.addEventListener( 'click', closeDrawer );
	}

	// Close on Escape key
	document.addEventListener( 'keydown', function ( e ) {
		if ( e.key === 'Escape' && ! drawer.hidden ) {
			closeDrawer();
		}
	} );

} )();
