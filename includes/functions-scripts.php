<?php
/*
	script/style enqueue functions - admin assets (only on this plugin's own
	admin screen or the shared azurecurve cross-plugin menu screen) and the
	front-end index stylesheet (only on pages that actually contain one of
	the taxonomy-index shortcodes).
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
 * Enqueue admin CSS/JS, only on this plugin's own admin page or the shared
 * azurecurve cross-plugin menu page.
 */
function enqueue_admin_assets( $hook ) {

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only page identifier, not a state-changing action.
	$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';

	if ( PLUGIN_HYPHEN !== $page && 'azrcrv-plugin-menu' !== $page ) {
		return;
	}

	wp_enqueue_style(
		PLUGIN_HYPHEN . '-admin-standard',
		plugins_url( 'assets/css/admin-standard.css', PLUGIN_FILE ),
		array(),
		'2.0.2'
	);

	wp_enqueue_style(
		PLUGIN_HYPHEN . '-admin-pluginmenu',
		plugins_url( 'assets/css/admin-pluginmenu.css', PLUGIN_FILE ),
		array(),
		'2.0.2'
	);

	wp_enqueue_style(
		PLUGIN_HYPHEN . '-admin',
		plugins_url( 'assets/css/admin.css', PLUGIN_FILE ),
		array( PLUGIN_HYPHEN . '-admin-standard' ),
		'2.0.2'
	);

	wp_enqueue_script(
		PLUGIN_HYPHEN . '-admin-standard',
		plugins_url( 'assets/js/admin-standard.js', PLUGIN_FILE ),
		array(),
		'2.0.2',
		true
	);
}

/**
 * Front-end index stylesheet: only enqueued when the current request's
 * queried posts actually contain one of the shortcodes.
 */
function check_for_shortcode_and_enqueue_style( $posts ) {

	if ( empty( $posts ) ) {
		return $posts;
	}

	$shortcodes = array( 'taxonomy-index', 'TAXONOMY-INDEX', 'ti' );

	foreach ( $posts as $post ) {
		foreach ( $shortcodes as $shortcode ) {
			if ( has_shortcode( $post->post_content, $shortcode ) ) {
				wp_enqueue_style( PLUGIN_HYPHEN, plugins_url( 'assets/css/style.css', PLUGIN_FILE ), array(), '2.0.2' );
				return $posts;
			}
		}
	}

	return $posts;
}
