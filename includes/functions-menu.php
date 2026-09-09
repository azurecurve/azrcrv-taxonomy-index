<?php
/*
	menu functions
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
 * Add settings link on the Plugins list page.
 *
 * Bug fix: hooks the plugin-specific `plugin_action_links_{$this_plugin}`
 * filter instead of the generic `plugin_action_links` filter that the
 * pre-2.0.0 plugin hooked (which fires once per plugin row on the Plugins
 * list page, requiring a manual $file comparison).
 */
function add_plugin_action_link( $links, $file ) {

	$settings_link = '<a href="' . esc_url( admin_url( 'admin.php?page=' . PLUGIN_HYPHEN ) ) . '"><img src="' . esc_url( plugins_url( '../assets/images/logo.svg', __FILE__ ) ) . '" style="padding-top: 2px; margin-right: -5px; height: 16px; width: 16px;" alt="azurecurve" />' . esc_html__( 'Settings', 'azrcrv-ti' ) . '</a>';
	array_unshift( $links, $settings_link );

	return $links;
}

/**
 * Add this plugin's entry under the shared azurecurve cross-plugin menu.
 */
function create_admin_menu() {

	add_submenu_page(
		'azrcrv-plugin-menu',
		esc_html__( 'Taxonomy Index Settings', 'azrcrv-ti' ),
		esc_html__( 'Taxonomy Index', 'azrcrv-ti' ),
		'manage_options',
		PLUGIN_HYPHEN,
		__NAMESPACE__ . '\\display_admin_page'
	);
}
