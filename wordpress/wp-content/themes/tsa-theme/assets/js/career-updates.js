/**
 * TSA Theme — Career & Updates JavaScript
 *
 * Handles Copy Link clipboard functionality for share buttons.
 * Respects prefers-reduced-motion.
 *
 * @package TSA_Theme
 */

( function () {
	'use strict';

	const prefersReducedMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	/**
	 * Initialize copy-to-clipboard functionality for share buttons.
	 * Looks for buttons with [data-copy-url] attribute.
	 */
	function initCopyToClipboard() {
		const copyButtons = document.querySelectorAll( '.tsa-cu-share__btn--copy[data-copy-url]' );

		if ( copyButtons.length === 0 ) {
			return;
		}

		copyButtons.forEach( function ( btn ) {
			btn.addEventListener( 'click', function () {
				const url = btn.getAttribute( 'data-copy-url' );
				if ( ! url ) {
					return;
				}

				const confirmationSpan = btn.closest( '.tsa-cu-share' ).querySelector( '.tsa-cu-share__confirmation' );

				if ( navigator.clipboard && navigator.clipboard.writeText ) {
					navigator.clipboard.writeText( url ).then(
						function () {
							showCopySuccess( btn, confirmationSpan );
						},
						function () {
							fallbackCopy( url, btn, confirmationSpan );
						}
					);
				} else {
					fallbackCopy( url, btn, confirmationSpan );
				}
			} );
		} );
	}

	/**
	 * Fallback copy method using textarea for older browsers.
	 *
	 * @param {string} url - The URL to copy
	 * @param {HTMLButtonElement} btn - The button element
	 * @param {HTMLElement|null} confirmationSpan - The confirmation span element
	 */
	function fallbackCopy( url, btn, confirmationSpan ) {
		const textArea = document.createElement( 'textarea' );
		textArea.value = url;
		textArea.style.position = 'fixed';
		textArea.style.opacity = '0';
		textArea.style.left = '-9999px';
		document.body.appendChild( textArea );
		textArea.focus();
		textArea.select();

		try {
			document.execCommand( 'copy' );
			showCopySuccess( btn, confirmationSpan );
		} catch ( err ) {
			if ( confirmationSpan ) {
				confirmationSpan.textContent = 'Failed to copy link';
				confirmationSpan.style.color = '#dc3545';
			}
		}

		document.body.removeChild( textArea );
	}

	/**
	 * Show visual feedback that copy succeeded.
	 *
	 * @param {HTMLButtonElement} btn - The button element
	 * @param {HTMLElement|null} confirmationSpan - The confirmation span element
	 */
	function showCopySuccess( btn, confirmationSpan ) {
		const originalHtml = btn.innerHTML;
		const originalAriaLabel = btn.getAttribute( 'aria-label' );

		// Update button with checkmark icon
		btn.innerHTML = '<svg class="tsa-icon" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>';
		btn.setAttribute( 'aria-label', 'Copied!' );
		btn.style.backgroundColor = 'var(--tsa-color-teal)';
		btn.style.borderColor = 'var(--tsa-color-teal)';
		btn.style.color = 'var(--tsa-color-white)';

		// Update confirmation span
		if ( confirmationSpan ) {
			confirmationSpan.textContent = 'Link copied!';
			confirmationSpan.style.color = 'var(--tsa-color-teal)';
		}

		// Reset after 2 seconds
		const resetDelay = prefersReducedMotion ? 0 : 2000;

		setTimeout( function () {
			btn.innerHTML = originalHtml;
			btn.setAttribute( 'aria-label', originalAriaLabel );
			btn.style.backgroundColor = '';
			btn.style.borderColor = '';
			btn.style.color = '';

			if ( confirmationSpan ) {
				confirmationSpan.textContent = '';
				confirmationSpan.style.color = '';
			}
		}, resetDelay );
	}

	// Initialize on DOMContentLoaded
	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', initCopyToClipboard );
	} else {
		initCopyToClipboard();
	}

} )();