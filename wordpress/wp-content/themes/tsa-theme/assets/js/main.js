/**
 * TSA Theme — main.js
 *
 * Handles mobile navigation drawer, copy-to-clipboard, and other approved interactions.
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

	if ( toggleBtn && drawer ) {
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
	}

	// =========================================================================
	// Copy to clipboard (share buttons)
	// =========================================================================

	const copyButtons = document.querySelectorAll( '.tsa-share__btn--copy' );

	if ( copyButtons.length > 0 ) {
		copyButtons.forEach( function ( btn ) {
			btn.addEventListener( 'click', function () {
				const url = btn.getAttribute( 'data-url' );
				if ( ! url ) {
					return;
				}

				if ( navigator.clipboard && navigator.clipboard.writeText ) {
					navigator.clipboard.writeText( url ).then( function () {
						showCopyFeedback( btn );
					} ).catch( function () {
						fallbackCopy( url, btn );
					} );
				} else {
					fallbackCopy( url, btn );
				}
			} );
		} );
	}

	function fallbackCopy( url, btn ) {
		const textArea = document.createElement( 'textarea' );
		textArea.value = url;
		textArea.style.position = 'fixed';
		textArea.style.opacity = '0';
		document.body.appendChild( textArea );
		textArea.select();
		try {
			document.execCommand( 'copy' );
			showCopyFeedback( btn );
		} catch ( err ) {
			// Silently fail
		}
		document.body.removeChild( textArea );
	}

	function showCopyFeedback( btn ) {
		const originalHtml = btn.innerHTML;
		const originalAriaLabel = btn.getAttribute( 'aria-label' );

		btn.innerHTML = '<svg class="tsa-icon" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>';
		btn.setAttribute( 'aria-label', 'Copied!' );
		btn.style.backgroundColor = 'var(--tsa-color-teal)';
		btn.style.borderColor = 'var(--tsa-color-teal)';
		btn.style.color = 'var(--tsa-color-white)';

		setTimeout( function () {
			btn.innerHTML = originalHtml;
			btn.setAttribute( 'aria-label', originalAriaLabel );
			btn.style.backgroundColor = '';
			btn.style.borderColor = '';
			btn.style.color = '';
		}, 2000 );
	}

} )();
