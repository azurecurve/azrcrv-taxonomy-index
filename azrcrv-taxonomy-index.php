<?php
/**
 * ------------------------------------------------------------------------------
 * Plugin Name:		Taxonomy Index
 * Description:		Displays Index of Categories/Tags or other taxonomy types using taxonomy-index Shortcode.
 * Version:			2.0.0
 * Requires CP:		1.0
 * Requires PHP:	8.2
 * Author:			azurecurve
 * Author URI:		https://development.azurecurve.co.uk/classicpress-plugins/
 * Plugin URI:		https://development.azurecurve.co.uk/classicpress-plugins/taxonomy-index/
 * Donate link:		https://development.azurecurve.co.uk/support-development/
 * Text Domain:		azrcrv-ti
 * Domain Path:		/assets/languages
 * License:			GPLv2 or later
 * License URI:		http://www.gnu.org/licenses/gpl-2.0.html
 * ------------------------------------------------------------------------------
 * This is free software released under the terms of the General Public License,
 * version 2, or later. It is distributed WITHOUT ANY WARRANTY; without even the
 * implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. Full
 * text of the license is available at https://www.gnu.org/licenses/gpl-2.0.html.
 * ------------------------------------------------------------------------------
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
 * Define constants.
 */
const DEVELOPER_SHORTNAME = 'azurecurve';
const DEVELOPER_NAME      = DEVELOPER_SHORTNAME . ' | Development';
const DEVELOPER_RAW_LINK  = 'https://development.azurecurve.co.uk/classicpress-plugins/';
const DEVELOPER_LINK      = '<a href="' . DEVELOPER_RAW_LINK . '">' . DEVELOPER_NAME . '</a>';

const PLUGIN_NAME       = 'Taxonomy Index';
const PLUGIN_SHORT_SLUG = 'taxonomy-index';
const PLUGIN_SLUG       = 'azrcrv-' . PLUGIN_SHORT_SLUG;
const PLUGIN_HYPHEN     = 'azrcrv-ti';
const PLUGIN_UNDERSCORE = 'azrcrv_ti';
const PLUGIN_FILE       = __FILE__;

// Option name under which the settings are stored. The pre-2.0.0 plugin
// fetched this same option name ('azrcrv-ti') but never actually read or
// wrote it - see functions-settings.php for the real settings this version
// adds (mirroring Page Index's Defaults tab).
const SETTINGS_OPTION_NAME = PLUGIN_HYPHEN;

/**
 * Load the remote update client. Untouched vendor code.
 */
require_once dirname( PLUGIN_FILE ) . '/libraries/updateclient/UpdateClient.class.php';

require_once dirname( PLUGIN_FILE ) . '/includes/functions-activation.php';

/**
 * Load CSS-value sanitizer helpers, used by both settings save/validation
 * and the shortcode's own output assembly.
 */
require_once dirname( PLUGIN_FILE ) . '/includes/functions-css-sanitize.php';

require_once dirname( PLUGIN_FILE ) . '/includes/functions-settings.php';
require_once dirname( PLUGIN_FILE ) . '/includes/functions-shortcodes.php';
require_once dirname( PLUGIN_FILE ) . '/includes/functions-menu.php';
require_once dirname( PLUGIN_FILE ) . '/includes/functions-plugin-images.php';

/**
 * Shared azurecurve cross-plugin menu.
 */
require_once dirname( PLUGIN_FILE ) . '/includes/azurecurve-menu-populate.php';
require_once dirname( PLUGIN_FILE ) . '/includes/azurecurve-menu-display.php';

require_once dirname( PLUGIN_FILE ) . '/includes/functions-scripts.php';
require_once dirname( PLUGIN_FILE ) . '/includes/functions-language.php';

/**
 * Setup - required last.
 */
require_once dirname( PLUGIN_FILE ) . '/includes/setup.php';
