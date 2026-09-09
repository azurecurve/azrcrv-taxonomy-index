<?php
/*
	instructions tab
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
?>

<h2><?php esc_html_e( 'Instructions', 'azrcrv-ti' ); ?></h2>

<p><?php esc_html_e( 'This plugin displays an index of a taxonomy term\'s child terms (for hierarchical taxonomies) followed by the posts directly assigned to that term, using a shortcode.', 'azrcrv-ti' ); ?></p>

<h3><?php esc_html_e( 'Basic use', 'azrcrv-ti' ); ?></h3>
<ol>
	<li><?php printf( esc_html__( 'Add %s to any page or post, with the %s attribute set to the taxonomy you want to index (e.g. %s or %s) and %s set to the term\'s slug.', 'azrcrv-ti' ), '<code>[taxonomy-index]</code>', '<code>taxonomy</code>', '<code>category</code>', '<code>tag</code>', '<code>slug</code>' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static <code> markup, translated text already escaped. ?></li>
</ol>
<p><code>[taxonomy-index taxonomy="category" slug="ice-cream"]</code></p>
<p><?php printf( esc_html__( 'The alternative capitalisation %1$s, and the shorter %2$s alias, can also be used instead of %3$s.', 'azrcrv-ti' ), '<code>[TAXONOMY-INDEX]</code>', '<code>[ti]</code>', '<code>[taxonomy-index]</code>' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
<p><?php printf( esc_html__( 'Taxonomy can be set to %1$s, %2$s, or any other registered taxonomy (e.g. a custom taxonomy from another plugin).', 'azrcrv-ti' ), '<strong>category</strong>', '<strong>tag</strong>' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>

<h3><?php esc_html_e( 'What gets listed', 'azrcrv-ti' ); ?></h3>
<ul>
	<li><?php esc_html_e( 'For a hierarchical taxonomy (e.g. categories), the term\'s direct child terms are listed first, followed by the posts assigned directly to the term itself.', 'azrcrv-ti' ); ?></li>
	<li><?php esc_html_e( 'For a non-hierarchical taxonomy (e.g. tags), there is no concept of a child term, so only the posts assigned to the term are listed.', 'azrcrv-ti' ); ?></li>
	<li><?php esc_html_e( 'An unrecognised taxonomy/slug combination renders nothing.', 'azrcrv-ti' ); ?></li>
</ul>

<h3><?php esc_html_e( 'Styling', 'azrcrv-ti' ); ?></h3>
<p><?php esc_html_e( 'The Defaults tab sets the styling used for every generated entry (both term and post links). Leave a field blank to keep the value already set in the plugin\'s bundled CSS.', 'azrcrv-ti' ); ?></p>
<p><?php printf( esc_html__( 'Supported settings: %s.', 'azrcrv-ti' ), '<code>color</code>, <code>background</code>, <code>width</code>, <code>height</code>, <code>lineheight</code>, <code>margin</code>, <code>padding</code>, <code>textalign</code>, <code>fontweight</code>, <code>border</code>' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
<p><?php esc_html_e( 'For security reasons, every one of these values is validated against the specific shape that CSS property can take (e.g. a color, a length, or a "width style color" border) before it is used - a value that doesn\'t match is silently ignored rather than passed through, so these fields cannot be used to inject arbitrary CSS.', 'azrcrv-ti' ); ?></p>
