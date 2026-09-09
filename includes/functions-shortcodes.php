<?php
/*
	[taxonomy-index] / [TAXONOMY-INDEX] / [ti] shortcode - renders a list of
	a taxonomy term's child terms (for hierarchical taxonomies) followed by
	the posts directly assigned to that term.

	All three shortcode names are registered separately (rather than relying
	on one case-insensitive registration) because ClassicPress/WordPress's
	shortcode matching is case-sensitive against the tag as registered.
	`[ti]` is a genuinely new registration in 2.0.0 - the pre-2.0.0 readme
	documented it as an alternative shortcode, but the code never actually
	registered it.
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

add_shortcode( 'taxonomy-index', __NAMESPACE__ . '\\display_taxonomy_index' );
add_shortcode( 'TAXONOMY-INDEX', __NAMESPACE__ . '\\display_taxonomy_index' );
add_shortcode( 'ti', __NAMESPACE__ . '\\display_taxonomy_index' );

/**
 * Display taxonomy index in shortcode.
 */
function display_taxonomy_index( $atts, $content = null ) {

	$args = shortcode_atts(
		array(
			'taxonomy' => '',
			'slug'     => '',
		),
		$atts
	);

	$taxonomy = sanitize_key( $args['taxonomy'] );
	$slug     = sanitize_text_field( $args['slug'] );

	// Bug fix: the pre-2.0.0 plugin remapped the 'tag' shorthand to the
	// real 'post_tag' taxonomy name *after* already calling get_term_by()
	// with the un-remapped 'tag' value - since there's no taxonomy actually
	// registered under the literal name 'tag', that lookup always failed
	// for taxonomy="tag", which combined with the missing null-check below
	// meant every real-world use of taxonomy="tag" fataled. Remap first.
	if ( 'tag' === $taxonomy ) {
		$taxonomy = 'post_tag';
	}

	$taxonomy_meta = get_term_by( 'slug', $slug, $taxonomy );

	// Bug fix: the pre-2.0.0 plugin read $taxonomy_meta->term_id with no
	// check that get_term_by() actually found a term - get_term_by()
	// returns false for an unknown taxonomy/slug combination, which was a
	// fatal error (PHP 8+) rather than simply rendering nothing.
	if ( ! $taxonomy_meta ) {
		return '';
	}

	$output = '';

	$settings = get_settings();
	$style    = build_inline_style( $settings );

	// Sub-term listing only makes sense for hierarchical taxonomies (e.g.
	// categories, or a hierarchical custom taxonomy) - flat taxonomies like
	// tags have no parent/child relationship between terms, so
	// get_categories() would always return an empty set for them anyway.
	// Skipping the query entirely for non-hierarchical taxonomies avoids a
	// pointless DB call on every use of the shortcode with taxonomy="tag"
	// (or any other flat taxonomy).
	if ( is_taxonomy_hierarchical( $taxonomy ) ) {
		$categories = get_categories(
			array(
				'parent'   => $taxonomy_meta->term_id,
				'taxonomy' => $taxonomy,
			)
		);

		foreach ( $categories as $category ) {
			$category_link = get_category_link( $category->term_id );
			$output       .= "<a href='" . esc_url( $category_link ) . "' class='azrcrv-ti' style='" . esc_attr( $style ) . "'>" . esc_html( $category->name ) . '</a>';
		}
	}

	// Bug fix: the pre-2.0.0 plugin queried posts with
	// get_posts( array( 'category' => $taxonomy_meta->term_id ) ) - the
	// 'category' query var only ever filters by the built-in 'category'
	// taxonomy, so for taxonomy="tag" or any custom taxonomy this silently
	// filtered by an unrelated (and usually non-existent) category term ID
	// instead of the intended term. A tax_query against the actual
	// requested taxonomy works correctly for category, tag, and custom
	// taxonomies alike.
	$posts = get_posts(
		array(
			'tax_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- a single, indexed term lookup; no realistic alternative for "posts in this term".
				array(
					'taxonomy' => $taxonomy,
					'field'    => 'term_id',
					'terms'    => $taxonomy_meta->term_id,
				),
			),
		)
	);

	foreach ( $posts as $post ) {
		$output .= "<a href='" . esc_url( get_permalink( $post->ID ) ) . "' class='azrcrv-ti' style='" . esc_attr( $style ) . "'>" . esc_html( $post->post_title ) . '</a>';
	}

	return "<span class='azrcrv-ti'>" . $output . '</span>';
}

/**
 * Build the CSS declarations for the settings' Defaults tab, mirroring
 * Page Index's approach: any field left blank is omitted, so the plugin's
 * bundled style.css (a.azrcrv-ti { ... }) supplies the actual defaults
 * unless overridden here.
 *
 * Security: every value is re-validated here with the matching
 * sanitize_css_*() helper, in addition to being sanitized on save in
 * functions-settings.php. This is deliberately belt-and-braces: it means a
 * site that already has an unsanitized value sitting in its stored
 * settings (saved before this fix existed) self-heals the moment this
 * runs, without needing anyone to re-save the settings form, and it means
 * there's no path to this output that can skip sanitization by writing the
 * option some other way.
 */
function build_inline_style( $settings ) {

	$color      = sanitize_css_color( $settings['color'] );
	$background = sanitize_css_color( $settings['background'] );
	$width      = sanitize_css_dimension( $settings['width'] );
	$height     = sanitize_css_dimension( $settings['height'] );
	$lineheight = sanitize_css_line_height( $settings['lineheight'] );
	$margin     = sanitize_css_box( $settings['margin'] );
	$padding    = sanitize_css_box( $settings['padding'] );
	$textalign  = sanitize_css_text_align( $settings['textalign'] );
	$fontweight = sanitize_css_font_weight( $settings['fontweight'] );
	$border     = sanitize_css_border( $settings['border'] );

	$style  = '';
	$style .= ( strlen( $color ) > 0 ) ? "color: $color;" : '';
	$style .= ( strlen( $background ) > 0 ) ? "background: $background;" : '';
	$style .= ( strlen( $width ) > 0 ) ? "width: $width;" : '';
	$style .= ( strlen( $height ) > 0 ) ? "height: $height;" : '';
	$style .= ( strlen( $lineheight ) > 0 ) ? "line-height: $lineheight;" : '';
	$style .= ( strlen( $margin ) > 0 ) ? "margin: $margin;" : '';
	$style .= ( strlen( $padding ) > 0 ) ? "padding: $padding;" : '';
	$style .= ( strlen( $textalign ) > 0 ) ? "text-align: $textalign;" : '';
	$style .= ( strlen( $fontweight ) > 0 ) ? "font-weight: $fontweight;" : '';
	$style .= ( strlen( $border ) > 0 ) ? "border: $border;" : '';

	return $style;
}
