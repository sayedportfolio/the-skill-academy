<?php
/**
 * Template Part: Career & Updates — Share Buttons
 *
 * Renders share buttons (WhatsApp, Facebook, LinkedIn, Copy Link)
 * for single post views.
 *
 * @package TSA_Theme
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$permalink = get_permalink();
$title     = get_the_title();

// Encode for URL query parameters
$encoded_url   = rawurlencode( $permalink );
$encoded_title = rawurlencode( $title );

// WhatsApp: text = title + space + url
$whatsapp_url = 'https://api.whatsapp.com/send?text=' . $encoded_title . '%20' . $encoded_url;
// Facebook: u = url
$facebook_url = 'https://www.facebook.com/sharer/sharer.php?u=' . $encoded_url;
// LinkedIn: url = url
$linkedin_url = 'https://www.linkedin.com/sharing/share-offsite/?url=' . $encoded_url;

?>
<div class="tsa-cu-share" aria-label="<?php esc_attr_e( 'Share this post', 'tsa-theme' ); ?>">
	<span class="tsa-cu-share__label"><?php esc_html_e( 'Share:', 'tsa-theme' ); ?></span>
	<ul class="tsa-cu-share__list">
		<li class="tsa-cu-share__item">
			<a class="tsa-cu-share__btn tsa-cu-share__btn--whatsapp"
			   href="<?php echo esc_url( $whatsapp_url ); ?>"
			   target="_blank"
			   rel="noopener noreferrer"
			   aria-label="<?php esc_attr_e( 'Share on WhatsApp', 'tsa-theme' ); ?>">
				<svg class="tsa-icon" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
					<path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.466-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.454.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.085 2.875 1.253 3.174.149.298.198.422.296.641.098.223.148.645.049.791-.098.149-.248.198-.47.248-.443.075-.766.173-1.163.197-.222.024-.871.173-1.762.322-.69.124-1.206.024-1.481-.074-.274-.098-.523-.198-.644-.397l-.741-.742c-.422-.422-1.015-1.04-1.364-1.612-.322-.52-.397-1.015-.397-1.139 0-.148.272-.223.47-.223.148 0 .247.123.222.223-.074.222-.198.618-.322 1.162-.248 1.085-1.58 3.399-1.604 3.523-.049.322-.174.445-.224.544-.148.297-.445.84-.816 1.162-.791.69-1.762 1.414-2.367 1.834-.605.422-.976.544-1.224.52-.247-.024-.494-.224-.742-.446-.297-.198-.643-.397-.965-.52-.322-.123-.669-.173-.992-.149-.347.024-.767.222-1.266.57-.446.322-.69.643-.79.84-.098.198-.197.397-.222.52-.024.099-.024.198 0 .296.024.123.198.397.544.643 2.273 1.643 4.13 3.774 4.525 4.044.272.198.618.248.865.149.297-.149.94-.915 1.582-1.943.52-.816 1.015-1.84 1.113-2.217.148-.223.346-.544.247-.766-.098-.297-.544-.717-.94-.791-.397-.074-.892.025-1.24.248-.371.173-.69.397-.892.546-.173.149-.247.223-.346.323-.198.099-.445.173-.69.098-.223-.049-.618-.272-.94-.544z"></path>
				</svg>
			</a>
		</li>
		<li class="tsa-cu-share__item">
			<a class="tsa-cu-share__btn tsa-cu-share__btn--facebook"
			   href="<?php echo esc_url( $facebook_url ); ?>"
			   target="_blank"
			   rel="noopener noreferrer"
			   aria-label="<?php esc_attr_e( 'Share on Facebook', 'tsa-theme' ); ?>">
				<svg class="tsa-icon" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
					<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
				</svg>
			</a>
		</li>
		<li class="tsa-cu-share__item">
			<a class="tsa-cu-share__btn tsa-cu-share__btn--linkedin"
			   href="<?php echo esc_url( $linkedin_url ); ?>"
			   target="_blank"
			   rel="noopener noreferrer"
			   aria-label="<?php esc_attr_e( 'Share on LinkedIn', 'tsa-theme' ); ?>">
				<svg class="tsa-icon" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
					<path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"></path>
				</svg>
			</a>
		</li>
		<li class="tsa-cu-share__item">
			<button type="button"
			        class="tsa-cu-share__btn tsa-cu-share__btn--copy"
			        data-copy-url="<?php echo esc_attr( $permalink ); ?>"
			        aria-label="<?php esc_attr_e( 'Copy link', 'tsa-theme' ); ?>">
				<svg class="tsa-icon" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
					<rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
					<path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
				</svg>
			</button>
		</li>
	</ul>
	<span class="tsa-cu-share__confirmation" role="status" aria-live="polite"></span>
</div>