/**
 * TSA Theme — Enquiry Form JavaScript
 *
 * Handles AJAX submission of the enquiry form with validation feedback,
 * loading states, and accessibility-friendly error/success messaging.
 * Respects prefers-reduced-motion.
 *
 * @package TSA_Theme
 */

( function () {
	'use strict';

	const prefersReducedMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	/**
	 * Initialize enquiry form handling.
	 */
	function initEnquiryForm() {
		const form = document.getElementById( 'tsa-enquiry-form' );
		if ( ! form ) {
			return;
		}

		form.addEventListener( 'submit', handleSubmit );
	}

	/**
	 * Handle form submission via AJAX.
	 *
	 * @param {Event} e - Submit event.
	 */
	function handleSubmit( e ) {
		e.preventDefault();

		const form = e.currentTarget;
		const submitBtn = form.querySelector( '.tsa-enquiry-form__submit' );
		const successRegion = document.getElementById( 'tsa-enquiry-success' );
		const errorSummary = document.getElementById( 'tsa-enquiry-error-summary' );

		// Clear previous messages
		clearMessages( form );
		hideRegion( successRegion );
		hideRegion( errorSummary );

		// Gather form data
		const formData = new FormData( form );

		// Show loading state
		setLoading( submitBtn, true );

		// Submit via fetch
		fetch( form.action, {
			method: 'POST',
			body: formData,
			credentials: 'same-origin',
		} )
			.then( function ( response ) {
				return response.json();
			} )
			.then( function ( data ) {
				if ( data.success ) {
					showSuccess( successRegion, data.message );
					form.reset();
				} else {
					if ( data.fields ) {
						showFieldErrors( form, data.fields );
						showErrorSummary( errorSummary, data.fields );
					} else {
						showErrorSummary( errorSummary, { general: data.message } );
					}
				}
			} )
			.catch( function () {
				showErrorSummary( errorSummary, {
					general: 'An unexpected error occurred. Please try again later.',
				} );
			} )
			.finally( function () {
				setLoading( submitBtn, false );
			} );
	}

	/**
	 * Clear all inline error messages.
	 *
	 * @param {HTMLFormElement} form
	 */
	function clearMessages( form ) {
		const errorElements = form.querySelectorAll( '.tsa-form-error' );
		errorElements.forEach( function ( el ) {
			el.textContent = '';
			el.classList.remove( 'is-visible' );
		} );

		const invalidInputs = form.querySelectorAll( '.is-invalid' );
		invalidInputs.forEach( function ( input ) {
			input.classList.remove( 'is-invalid' );
		} );
	}

	/**
	 * Show field-level validation errors.
	 *
	 * @param {HTMLFormElement} form
	 * @param {Object} fields - Keyed by field name.
	 */
	function showFieldErrors( form, fields ) {
		Object.keys( fields ).forEach( function ( fieldName ) {
			const errorMsg = fields[ fieldName ];
			const errorEl = document.getElementById( 'tsa-' + fieldName + '-error' );
			const input = form.querySelector( '[name="' + fieldName + '"]' );

			if ( errorEl ) {
				errorEl.textContent = errorMsg;
				errorEl.classList.add( 'is-visible' );
				errorEl.setAttribute( 'role', 'alert' );
			}

			if ( input ) {
				input.classList.add( 'is-invalid' );
				input.setAttribute( 'aria-invalid', 'true' );
				input.setAttribute( 'aria-describedby', 'tsa-' + fieldName + '-error' );
			}
		} );

		// Focus first invalid field
		const firstInvalid = form.querySelector( '.is-invalid' );
		if ( firstInvalid ) {
			firstInvalid.focus();
		}
	}

	/**
	 * Show summary error region.
	 *
	 * @param {HTMLElement} errorSummary
	 * @param {Object} fields
	 */
	function showErrorSummary( errorSummary, fields ) {
		const messages = Object.values( fields ).filter( Boolean );
		if ( messages.length === 0 ) {
			return;
		}

		errorSummary.innerHTML = messages.map( function ( msg ) {
			return '<p>' + escapeHtml( msg ) + '</p>';
		} ).join( '' );
		errorSummary.setAttribute( 'role', 'alert' );
		showRegion( errorSummary );
		errorSummary.focus();
	}

	/**
	 * Show success region.
	 *
	 * @param {HTMLElement} successRegion
	 * @param {string} message
	 */
	function showSuccess( successRegion, message ) {
		successRegion.textContent = message;
		successRegion.setAttribute( 'role', 'alert' );
		showRegion( successRegion );
		successRegion.focus();
	}

	/**
	 * Show a region element.
	 *
	 * @param {HTMLElement} region
	 */
	function showRegion( region ) {
		if ( ! region ) {
			return;
		}
		region.hidden = false;
		region.classList.add( 'is-visible' );
	}

	/**
	 * Hide a region element.
	 *
	 * @param {HTMLElement} region
	 */
	function hideRegion( region ) {
		if ( ! region ) {
			return;
		}
		region.hidden = true;
		region.classList.remove( 'is-visible' );
	}

	/**
	 * Set loading state on submit button.
	 *
	 * @param {HTMLButtonElement} btn
	 * @param {boolean} isLoading
	 */
	function setLoading( btn, isLoading ) {
		if ( ! btn ) {
			return;
		}

		if ( isLoading ) {
			btn.classList.add( 'is-loading' );
			btn.setAttribute( 'aria-busy', 'true' );
			btn.disabled = true;
		} else {
			btn.classList.remove( 'is-loading' );
			btn.setAttribute( 'aria-busy', 'false' );
			btn.disabled = false;
		}
	}

	/**
	 * Escape HTML for safe output.
	 *
	 * @param {string} str
	 * @return {string}
	 */
	function escapeHtml( str ) {
		const div = document.createElement( 'div' );
		div.appendChild( document.createTextNode( String( str ) ) );
		return div.innerHTML;
	}

	// Initialize on DOMContentLoaded
	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', initEnquiryForm );
	} else {
		initEnquiryForm();
	}

} )();