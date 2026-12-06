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

	const revealTargets = [
		'main .tsa-intro__visual',
		'main .tsa-intro__copy > *',
		'main .tsa-section-header > *',
		'main .tsa-why-choose > .tsa-container > *',
		'main .tsa-contact-preview__content > *',
		'main .tsa-contact-preview__link',
		'main .tsa-enquiry-cta > .tsa-container > *',
		'main .tsa-page-header > *',
		'main .tsa-page-content > :not(section)',
		'main .tsa-page-content section > :not(section)',
		'main .tsa-page-cta > *',
		'main .tsa-archive-header > *',
		'main .tsa-archive-cta > *',
		'main .tsa-cu-hub__section-header > *',
		'main .tsa-cu-hub__empty',
		'main .tsa-contact-info > .tsa-section-title',
		'main .tsa-contact-item',
		'main .tsa-contact-form-section > .tsa-section-title',
		'main .tsa-contact-form',
		'main .tsa-contact-map > .tsa-section-title',
		'main .tsa-contact-map__embed',
		'main .tsa-course-detail__header > *',
		'main .tsa-course-detail__featured-image',
		'main .tsa-course-detail__content > :not(section)',
		'main .tsa-course-detail__sections > *',
		'main .tsa-course-detail__modules > *',
		'main .tsa-course-detail__footer .tsa-course-cta > *',
		'main .tsa-news-detail__header > *',
		'main .tsa-news-detail__featured-image',
		'main .tsa-news-detail__content > :not(section)',
		'main .tsa-job-detail__header > *',
		'main .tsa-job-detail__featured-image',
		'main .tsa-job-detail__content > :not(section)',
		'main .tsa-opportunity-detail__header > *',
		'main .tsa-opportunity-detail__featured-image',
		'main .tsa-opportunity-detail__content > :not(section)',
		'main .tsa-article-detail__content > :not(section)',
		'main .tsa-announcement-detail__content > :not(section)',
		'main .tsa-course-card',
		'main .tsa-career-card',
		'main .tsa-cu-card',
	].join( ', ' );
	const staggerTargets = '.tsa-course-card, .tsa-career-card, .tsa-cu-card';
	const revealElements = document.querySelectorAll( revealTargets );

	if ( ! prefersReducedMotion && 'IntersectionObserver' in window && revealElements.length ) {
		document.body.classList.add( 'tsa-motion-ready' );

		const revealObserver = new IntersectionObserver( function ( entries, observer ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					entry.target.classList.add( 'is-visible' );
					observer.unobserve( entry.target );
				}
			} );
		}, {
			threshold: 0.12,
			rootMargin: '0px 0px -32px 0px',
		} );

		revealElements.forEach( function ( element ) {
			element.setAttribute( 'data-tsa-reveal', '' );

			if ( element.matches( staggerTargets ) && element.parentElement ) {
				const siblings = Array.from( element.parentElement.children ).filter( function ( sibling ) {
					return sibling.matches( staggerTargets );
				} );
				const index = siblings.indexOf( element );
				element.style.setProperty( '--tsa-reveal-delay', Math.min( index, 4 ) * 70 + 'ms' );
			}

			revealObserver.observe( element );
		} );
	}

	// =========================================================================
	// Mobile navigation drawer
	// =========================================================================

	const toggleBtn = document.querySelector( '.tsa-nav-toggle' );
	const drawer    = document.getElementById( 'tsa-mobile-drawer' );
	const closeBtn  = document.querySelector( '.tsa-mobile-drawer__close' );
	const overlay   = document.querySelector( '.tsa-mobile-drawer__overlay' );
	let closeTimeout;
	let openFrame;

	if ( toggleBtn && drawer && closeBtn && overlay ) {
		const focusableSelector = 'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

		function openDrawer() {
			window.clearTimeout( closeTimeout );
			window.cancelAnimationFrame( openFrame );
			drawer.hidden  = false;
			overlay.hidden = false;
			openFrame = window.requestAnimationFrame( function () {
				openFrame = null;
				drawer.classList.add( 'is-open' );
			} );
			toggleBtn.setAttribute( 'aria-expanded', 'true' );
			toggleBtn.setAttribute( 'aria-label', toggleBtn.getAttribute( 'data-close-label' ) );
			document.body.classList.add( 'tsa-drawer-open' );
			closeBtn.focus();
		}

		function closeDrawer() {
			if ( drawer.hidden ) {
				return;
			}

			window.cancelAnimationFrame( openFrame );
			openFrame = null;
			const wasOpen = drawer.classList.contains( 'is-open' );
			drawer.classList.remove( 'is-open' );
			toggleBtn.setAttribute( 'aria-expanded', 'false' );
			toggleBtn.setAttribute( 'aria-label', toggleBtn.getAttribute( 'data-open-label' ) );
			document.body.classList.remove( 'tsa-drawer-open' );

			const duration = prefersReducedMotion || ! wasOpen ? 0 : 400;

			window.clearTimeout( closeTimeout );
			closeTimeout = window.setTimeout( function () {
				drawer.hidden  = true;
				overlay.hidden = true;
			}, duration );

			toggleBtn.focus();
		}

		toggleBtn.addEventListener( 'click', function () {
			if ( drawer.hidden ) {
				openDrawer();
			} else {
				closeDrawer();
			}
		} );
		closeBtn.addEventListener( 'click', closeDrawer );
		overlay.addEventListener( 'click', closeDrawer );

		drawer.addEventListener( 'click', function ( event ) {
			if ( event.target.closest( 'a[href]' ) ) {
				closeDrawer();
			}
		} );

		document.addEventListener( 'keydown', function ( e ) {
			if ( drawer.hidden ) {
				return;
			}

			if ( e.key === 'Escape' ) {
				closeDrawer();
				return;
			}

			if ( e.key === 'Tab' ) {
				const focusable = Array.from( drawer.querySelectorAll( focusableSelector ) )
					.filter( function ( element ) {
						return element.getClientRects().length > 0;
					} );
				const first = focusable[0];
				const last  = focusable[focusable.length - 1];

				if ( ! first ) {
					e.preventDefault();
					closeBtn.focus();
				} else if ( e.shiftKey && ( document.activeElement === first || ! drawer.contains( document.activeElement ) ) ) {
					e.preventDefault();
					last.focus();
				} else if ( ! e.shiftKey && ( document.activeElement === last || ! drawer.contains( document.activeElement ) ) ) {
					e.preventDefault();
					first.focus();
				}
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
