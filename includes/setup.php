<?php
/*
	setup - registration of activation/deactivation hooks, actions and
	filters. The admin_post_azrcrv_ti_save_settings handler is registered in
	functions-settings.php, and the shortcodes are registered in
	functions-shortcodes.php, alongside the functions they call.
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

// Activation / deactivation.
register_activation_hook( PLUGIN_FILE, __NAMESPACE__ . '\\activate_plugin' );
register_deactivation_hook( PLUGIN_FILE, __NAMESPACE__ . '\\deactivate_plugin' );

// Admin menu.
add_action( 'admin_menu', __NAMESPACE__ . '\\create_admin_menu' );
add_filter( 'plugin_action_links_' . plugin_basename( PLUGIN_FILE ), __NAMESPACE__ . '\\add_plugin_action_link', 10, 2 );

// Update Manager: this plugin's own icon/banner images.
$plugin_slug_for_um = plugin_basename( trim( PLUGIN_FILE ) );
add_filter( 'codepotent_update_manager_' . $plugin_slug_for_um . '_image_path', __NAMESPACE__ . '\\custom_image_path' );
add_filter( 'codepotent_update_manager_' . $plugin_slug_for_um . '_image_url', __NAMESPACE__ . '\\custom_image_url' );

// Admin assets.
add_action( 'admin_enqueue_scripts', __NAMESPACE__ . '\\enqueue_admin_assets' );

// Front-end index stylesheet, only enqueued on requests whose queried posts
// actually contain the shortcode.
add_filter( 'the_posts', __NAMESPACE__ . '\\check_for_shortcode_and_enqueue_style' );

// Language.
add_action( 'plugins_loaded', __NAMESPACE__ . '\\load_languages' );
