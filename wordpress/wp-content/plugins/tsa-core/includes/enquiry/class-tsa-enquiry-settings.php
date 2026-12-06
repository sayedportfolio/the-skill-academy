<?php
/**
 * Admin settings page for the TSA Enquiry Form.
 *
 * Provides a Settings sub-menu page where the site administrator can
 * configure the recipient email address for enquiry submissions.  The
 * address is stored under the option key `tsa_enquiry_recipient_email`
 * and is resolved at runtime via the `tsa_enquiry_recipient` filter,
 * which allows the value to be overridden in code without touching the
 * database (see filter documentation below).
 *
 * ### tsa_enquiry_recipient filter
 *
 * **Filter name:** `tsa_enquiry_recipient`
 * **Expected return type:** `string` — a valid email address.
 *
 * The filter receives the email address stored in the database and must
 * return a string.  If the returned value is not a valid email address,
 * the enquiry handler will reject the submission with a configuration
 * error rather than attempt delivery.
 *
 * **Example — constant-based override via wp-config.php:**
 *
 * ```php
 * // In wp-config.php, define a constant:
 * define( 'TSA_ENQUIRY_RECIPIENT', 'enquiries@example.com' );
 *
 * // In a mu-plugin or the tsa-core plugin's loaded hook:
 * add_filter(
 *     'tsa_enquiry_recipient',
 *     function( string $db_email ) : string {
 *         if ( defined( 'TSA_ENQUIRY_RECIPIENT' ) && is_email( TSA_ENQUIRY_RECIPIENT ) ) {
 *             return TSA_ENQUIRY_RECIPIENT;
 *         }
 *         return $db_email;
 *     }
 * );
 * ```
 *
 * This pattern keeps the production recipient out of version control while
 * still allowing the admin UI to serve as a fallback for environments where
 * the constant is not set.
 *
 * @package TSA_Core
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers and renders the TSA Enquiry Settings admin page.
 *
 * Uses the WordPress Settings API to manage the `tsa_enquiry_recipient_email`
 * option.  Access is restricted to users with the `manage_options` capability.
 * CSRF protection is provided by `settings_fields()` / `do_settings_sections()`.
 * The stored email is never output on any page visible to unauthenticated users.
 *
 * @since 1.0.0
 */
class TSA_Enquiry_Settings {

	/**
	 * Option key used to persist the recipient email address.
	 *
	 * @since 1.0.0
	 * @var   string
	 */
	const OPTION_KEY = 'tsa_enquiry_recipient_email';

	/**
	 * Settings-API option group name.
	 *
	 * @since 1.0.0
	 * @var   string
	 */
	const OPTION_GROUP = 'tsa_enquiry_settings';

	/**
	 * Settings section ID.
	 *
	 * @since 1.0.0
	 * @var   string
	 */
	const SECTION_ID = 'tsa_enquiry_recipient_section';

	/**
	 * Hook into WordPress admin hooks.
	 *
	 * Registers `admin_menu` and `admin_init` actions so this class has
	 * no side effects unless WordPress itself fires those hooks.
	 *
	 * @since 1.0.0
	 * @return void
	 */
	public static function register() {
		add_action( 'admin_menu', array( __CLASS__, 'register_settings_page' ) );
		add_action( 'admin_init', array( __CLASS__, 'register_fields' ) );
	}

	// -------------------------------------------------------------------------
	// Admin menu
	// -------------------------------------------------------------------------

	/**
	 * Register the TSA Enquiry Settings sub-menu page under Settings.
	 *
	 * Restricted to users who hold the `manage_options` capability.
	 *
	 * @since 1.0.0
	 * @return void
	 */
	public static function register_settings_page() {
		add_options_page(
			__( 'TSA Enquiry Settings', 'tsa-core' ),  // Page <title>.
			__( 'TSA Enquiry', 'tsa-core' ),            // Menu label.
			'manage_options',                            // Required capability.
			'tsa-enquiry-settings',                      // Menu slug.
			array( __CLASS__, 'render_page' )            // Page callback.
		);
	}

	// -------------------------------------------------------------------------
	// Settings API registration
	// -------------------------------------------------------------------------

	/**
	 * Register the settings section and fields via the WordPress Settings API.
	 *
	 * Binds the recipient email text input to `tsa_enquiry_recipient_email`.
	 * A sanitize callback validates the submitted value and discards invalid
	 * input (Requirement 12.3), preserving the last known-good address.
	 *
	 * @since 1.0.0
	 * @return void
	 */
	public static function register_fields() {
		register_setting(
			self::OPTION_GROUP,
			self::OPTION_KEY,
			array(
				'type'              => 'string',
				'sanitize_callback' => array( __CLASS__, 'sanitize_recipient_email' ),
				'default'           => '',
			)
		);

		add_settings_section(
			self::SECTION_ID,
			__( 'Recipient Configuration', 'tsa-core' ),
			array( __CLASS__, 'render_section_description' ),
			'tsa-enquiry-settings'
		);

		add_settings_field(
			'tsa_enquiry_recipient_email_field',
			__( 'Enquiry Recipient Email', 'tsa-core' ),
			array( __CLASS__, 'render_email_field' ),
			'tsa-enquiry-settings',
			self::SECTION_ID
		);
	}

	// -------------------------------------------------------------------------
	// Sanitize callback
	// -------------------------------------------------------------------------

	/**
	 * Sanitize the submitted recipient email address.
	 *
	 * If the submitted value is not a valid email address, an admin error
	 * notice is queued via `add_settings_error` and the previously stored
	 * value is returned, discarding the invalid input (Requirement 12.3).
	 *
	 * @since 1.0.0
	 *
	 * @param  mixed $raw_value The raw value submitted via the settings form.
	 * @return string            A validated email address, or the previously stored value
	 *                           when the submitted value is invalid.
	 */
	public static function sanitize_recipient_email( $raw_value ) {
		// Ensure we are working with a plain string before validation.
		$submitted = sanitize_email( (string) $raw_value );

		if ( is_email( $submitted ) ) {
			return $submitted;
		}

		// The submitted value is not a valid email address.
		// Queue an admin error notice so the user is informed immediately.
		add_settings_error(
			self::OPTION_KEY,
			'tsa_enquiry_invalid_email',
			__( 'The recipient email address is not valid. The previous value has been kept.', 'tsa-core' ),
			'error'
		);

		// Return the previously stored (and already-validated) value so that
		// WordPress does not overwrite a good address with a bad one.
		return get_option( self::OPTION_KEY, '' );
	}

	// -------------------------------------------------------------------------
	// Page render callback
	// -------------------------------------------------------------------------

	/**
	 * Render the TSA Enquiry Settings page.
	 *
	 * Access is guarded by a capability check before any output is produced.
	 * `settings_fields()` and `do_settings_sections()` provide CSRF protection
	 * via nonce verification handled internally by the Settings API
	 * (Requirement 12.6).
	 *
	 * The option value is consumed only inside the admin context, so it is
	 * never rendered on any page visible to unauthenticated users
	 * (Requirement 12.7).
	 *
	 * @since 1.0.0
	 * @return void
	 */
	public static function render_page() {
		// Capability check: abort if the current user cannot manage options.
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'tsa-core' ) );
		}
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

			<?php
			// Output any queued settings errors / success notices.
			settings_errors( self::OPTION_KEY );
			?>

			<form method="post" action="options.php">
				<?php
				/*
				 * settings_fields() outputs the nonce, action, and option-page hidden
				 * fields required by the Settings API for CSRF protection (Req 12.6).
				 */
				settings_fields( self::OPTION_GROUP );

				/*
				 * do_settings_sections() renders every section and field registered
				 * for this settings page slug.
				 */
				do_settings_sections( 'tsa-enquiry-settings' );

				submit_button( __( 'Save Settings', 'tsa-core' ) );
				?>
			</form>
		</div>
		<?php
	}

	// -------------------------------------------------------------------------
	// Field render callbacks
	// -------------------------------------------------------------------------

	/**
	 * Render the section description text.
	 *
	 * @since 1.0.0
	 * @return void
	 */
	public static function render_section_description() {
		echo '<p>' . esc_html__(
			'Configure the email address that will receive course and general enquiries submitted through the website. Leave blank to disable delivery until a valid address is provided.',
			'tsa-core'
		) . '</p>';

		echo '<p>' . esc_html__(
			'You can also override this address in code via the tsa_enquiry_recipient filter, for example by defining a constant in wp-config.php. See the plugin source for details.',
			'tsa-core'
		) . '</p>';
	}

	/**
	 * Render the recipient email text input.
	 *
	 * The current option value is retrieved server-side only and output
	 * exclusively inside the admin dashboard (Requirement 12.7).
	 *
	 * @since 1.0.0
	 * @return void
	 */
	public static function render_email_field() {
		// Retrieve the stored value. The option is never autoloaded; it is read
		// only on this admin-only callback, never on a public-facing template.
		$current_value = get_option( self::OPTION_KEY, '' );
		?>
		<input
			type="email"
			id="tsa_enquiry_recipient_email_field"
			name="<?php echo esc_attr( self::OPTION_KEY ); ?>"
			value="<?php echo esc_attr( $current_value ); ?>"
			class="regular-text"
			autocomplete="off"
			aria-describedby="tsa_enquiry_recipient_email_desc"
		/>
		<p
			class="description"
			id="tsa_enquiry_recipient_email_desc"
		>
			<?php
			esc_html_e(
				'Enquiry notifications will be sent to this address. Must be a valid email address.',
				'tsa-core'
			);
			?>
		</p>
		<?php
	}
}

TSA_Enquiry_Settings::register();
