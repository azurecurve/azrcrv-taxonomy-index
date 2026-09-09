<?php
/*
	settings functions - settings are stored as a single option (see
	SETTINGS_OPTION_NAME), shaped as:

	array(
		'color'      => '',
		'background' => '',
		'width'      => '',
		'height'     => '',
		'lineheight' => '',
		'margin'     => '',
		'padding'    => '',
		'textalign'  => '',
		'fontweight' => '',
	)

	These mirror Page Index's Defaults tab: default inline styling applied
	to every generated <a class='azrcrv-ti'> entry. The pre-2.0.0 plugin
	fetched an 'azrcrv-ti' option on its settings page but never read from
	or wrote to it - these are the first real settings this plugin has had.
*/

/**
 * Declare the Namespace.
 */
namespace azurecurve\TaxonomyIndex;

/**
 * Prevent direct access.
 */
if ( ! defined( 'ABSPATH' ) ) {
	die();
}

/**
 * Render the admin page (Defaults / Other Plugins tabs).
 */
function display_admin_page() {

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'azrcrv-ti' ) );
	}

	echo '<div class="wrap ' . esc_attr( PLUGIN_HYPHEN ) . '-wrap">';
	echo '<h1>';
		echo '<a href="' . esc_url_raw( DEVELOPER_RAW_LINK ) . esc_attr( PLUGIN_SHORT_SLUG ) . '/"><img src="' . esc_url_raw( plugins_url( '../assets/images/logo.svg', __FILE__ ) ) . '" style="padding-right: 6px; height: 20px; width: 20px;" alt="' . esc_attr( DEVELOPER_NAME ) . '" /></a>';
		echo esc_html( get_admin_page_title() );
	echo '</h1>';

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only status flag, not a state-changing action.
	if ( isset( $_GET[ PLUGIN_HYPHEN . '-message' ] ) ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$message_key = sanitize_key( wp_unslash( $_GET[ PLUGIN_HYPHEN . '-message' ] ) );
		render_admin_notice( $message_key );
	}

	require_once __DIR__ . '/tabs-output.php';

	echo '</div>';
}

/**
 * Show a dismissible admin notice for a given message key, set via a
 * redirect query arg after a save action.
 */
function render_admin_notice( $message_key ) {

	$messages = array(
		'settings-saved' => array( 'success', __( 'Settings saved.', 'azrcrv-ti' ) ),
		'invalid-nonce'  => array( 'error', __( 'Security check failed - please try again.', 'azrcrv-ti' ) ),
	);

	if ( ! isset( $messages[ $message_key ] ) ) {
		return;
	}

	list( $type, $text ) = $messages[ $message_key ];
	$css_class            = 'success' === $type ? 'notice-success' : 'notice-error';

	echo '<div class="notice ' . esc_attr( $css_class ) . ' is-dismissible"><p>' . esc_html( $text ) . '</p></div>';
}

/**
 * Build a redirect URL back to the admin page with a status message.
 */
function redirect_with_message( $message_key, $extra_args = array() ) {
	$args = array_merge(
		array(
			'page'                      => PLUGIN_HYPHEN,
			PLUGIN_HYPHEN . '-message' => $message_key,
		),
		$extra_args
	);
	wp_safe_redirect( add_query_arg( $args, admin_url( 'admin.php' ) ) );
	exit;
}

/**
 * The plugin's built-in default values.
 */
function get_builtin_settings() {
	return array(
		'color'      => '',
		'background' => '',
		'width'      => '',
		'height'     => '',
		'lineheight' => '',
		'margin'     => '',
		'padding'    => '',
		'textalign'  => '',
		'fontweight' => '',
		'border'     => '',
	);
}

/**
 * Get the saved settings, merged over the built-in defaults so every key is
 * always present even for a fresh install.
 */
function get_settings() {
	$stored = get_option( SETTINGS_OPTION_NAME, array() );

	if ( ! is_array( $stored ) ) {
		$stored = array();
	}

	return wp_parse_args( $stored, get_builtin_settings() );
}

/**
 * Persist the settings.
 */
function save_settings( $settings ) {
	update_option( SETTINGS_OPTION_NAME, $settings );
}

/**
 * Build a sanitized settings array from a submitted settings form ($_POST).
 */
function sanitize_settings_from_post( $post_data ) {

	$settings = get_settings();

	// Security: these values end up inside a generated style='...'
	// attribute (see functions-shortcodes.php's build_inline_style()), so
	// each one is routed through the CSS sanitizer matching what that
	// specific property can legitimately contain - sanitize_text_field()
	// alone would happily keep a value like
	// '#007fff; border: 3px solid red' intact, which is exactly the
	// injection this closes off.
	$css_field_sanitizers = array(
		'color'      => __NAMESPACE__ . '\\sanitize_css_color',
		'background' => __NAMESPACE__ . '\\sanitize_css_color',
		'width'      => __NAMESPACE__ . '\\sanitize_css_dimension',
		'height'     => __NAMESPACE__ . '\\sanitize_css_dimension',
		'lineheight' => __NAMESPACE__ . '\\sanitize_css_line_height',
		'margin'     => __NAMESPACE__ . '\\sanitize_css_box',
		'padding'    => __NAMESPACE__ . '\\sanitize_css_box',
		'textalign'  => __NAMESPACE__ . '\\sanitize_css_text_align',
		'fontweight' => __NAMESPACE__ . '\\sanitize_css_font_weight',
		'border'     => __NAMESPACE__ . '\\sanitize_css_border',
	);
	foreach ( $css_field_sanitizers as $field => $sanitizer ) {
		if ( isset( $post_data[ $field ] ) ) {
			$settings[ $field ] = call_user_func( $sanitizer, $post_data[ $field ] );
		}
	}

	return $settings;
}

/**
 * Handle the "Save Settings" form.
 */
function handle_save_settings() {

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permissions to perform this action.', 'azrcrv-ti' ) );
	}

	if ( ! isset( $_POST[ PLUGIN_HYPHEN . '-nonce' ] ) || ! check_admin_referer( PLUGIN_HYPHEN . '-save-settings', PLUGIN_HYPHEN . '-nonce' ) ) {
		redirect_with_message( 'invalid-nonce' );
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce already verified above.
	$settings = sanitize_settings_from_post( wp_unslash( $_POST ) );

	save_settings( $settings );

	redirect_with_message( 'settings-saved' );
}
add_action( 'admin_post_' . PLUGIN_UNDERSCORE . '_save_settings', __NAMESPACE__ . '\\handle_save_settings' );

/**
 * Check if a given plugin (by basename) is active.
 */
function is_plugin_active_ti( $plugin ) {
	return in_array( $plugin, (array) get_option( 'active_plugins', array() ), true );
}
