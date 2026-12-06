<?php
/**
 * Template Part: Enquiry Form
 *
 * Renders the Enquiry Form.
 * Usage: get_template_part('template-parts/forms/enquiry-form', null, ['form_type' => 'course', 'course_id' => $post->ID]);
 *
 * @package TSA_Theme
 */

$form_type = isset($args['form_type']) ? $args['form_type'] : 'general';
$course_id = isset($args['course_id']) ? $args['course_id'] : 0;
$nonce     = wp_create_nonce('tsa_enquiry_submit');
?>

<div data-tsa-enquiry-form>
    <form id="tsa-enquiry-form" method="post" action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>">
        <div class="tsa-enquiry-form__inner">

            <input type="hidden" name="action" value="tsa_submit_enquiry">
            <input type="hidden" name="_tsa_nonce" value="<?php echo esc_attr($nonce); ?>">
            <input type="hidden" name="form_type" value="<?php echo esc_attr($form_type); ?>">
            <input type="hidden" name="course_id" value="<?php echo esc_attr($course_id); ?>">

            <!-- Honeypot -->
            <div class="tsa-honeypot-container" aria-hidden="true">
                <label for="tsa_website_check">Leave this field blank</label>
                <input type="text" id="tsa_website_check" name="tsa_website_check" tabindex="-1" autocomplete="off">
            </div>

            <!-- Name -->
            <div class="tsa-form-group">
                <label for="tsa_name">
                    <?php esc_html_e('Name', 'tsa-theme'); ?>
                    <span class="tsa-form-required-indicator" aria-hidden="true">*</span>
                </label>
                <input type="text" id="tsa_name" name="name" required aria-required="true">
                <div class="tsa-form-error" id="tsa-name-error"></div>
            </div>

            <!-- Phone -->
            <div class="tsa-form-group">
                <label for="tsa_phone">
                    <?php esc_html_e('Phone', 'tsa-theme'); ?>
                    <span class="tsa-form-required-indicator" aria-hidden="true">*</span>
                </label>
                <input type="tel" id="tsa_phone" name="phone" required aria-required="true">
                <div class="tsa-form-error" id="tsa-phone-error"></div>
            </div>

            <!-- Message -->
            <div class="tsa-form-group">
                <label for="tsa_message"><?php esc_html_e('Message (Optional)', 'tsa-theme'); ?></label>
                <textarea id="tsa_message" name="message"></textarea>
                <div class="tsa-form-error" id="tsa-message-error"></div>
            </div>

            <!-- Privacy -->
            <?php $privacy_url = get_privacy_policy_url(); ?>
            <?php if ( $privacy_url ) : ?>
                <p class="tsa-enquiry-privacy">
                    <a href="<?php echo esc_url( $privacy_url ); ?>"><?php esc_html_e( 'Privacy Notice', 'tsa-theme' ); ?></a>
                </p>
            <?php endif; ?>

            <!-- Submit -->
            <button type="submit" class="tsa-btn tsa-btn--primary tsa-enquiry-form__submit">
                <span class="tsa-btn__label"><?php esc_html_e('Send Enquiry', 'tsa-theme'); ?></span>
                <span class="tsa-btn-spinner" aria-hidden="true"></span>
            </button>

            <!-- Response Areas -->
            <div class="tsa-enquiry-success" id="tsa-enquiry-success" role="alert"></div>
            <div class="tsa-enquiry-error-summary" id="tsa-enquiry-error-summary" role="alert"></div>

        </div>
    </form>
</div>
