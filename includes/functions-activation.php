<?php
/*
	activation / deactivation functions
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
 * Plugin activation. Nothing to set up beyond what get_settings() already
 * handles lazily via wp_parse_args() against the defaults.
 */
function activate_plugin() {
	// Nothing to do yet.
}

/**
 * Plugin deactivation. Deliberately does not delete the settings option.
 */
function deactivate_plugin() {
	// Nothing to do yet.
}
