<?php
/*
	defaults tab - default inline styling applied to every generated
	<a class='azrcrv-ti'> entry (both sub-term links and post links).
	Mirrors Page Index's Defaults tab.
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

$settings = get_settings();

/**
 * Text-input fields on this tab: name => array( label, description ).
 */
$fields = array(
	'color'      => array(
		esc_html__( 'Color', 'azrcrv-ti' ),
		sprintf( esc_html__( 'Set default color (e.g. %1$s#FFF%2$s or %1$sblack%2$s).', 'azrcrv-ti' ), '<strong>', '</strong>' ),
	),
	'background' => array(
		esc_html__( 'Background Color', 'azrcrv-ti' ),
		sprintf( esc_html__( 'Set default background color (e.g. %1$s#000%2$s or %1$swhite%2$s).', 'azrcrv-ti' ), '<strong>', '</strong>' ),
	),
	'width'      => array(
		esc_html__( 'Width', 'azrcrv-ti' ),
		sprintf( esc_html__( 'Set default width (e.g. %1$s48&#37;%2$s or %1$s300px%2$s).', 'azrcrv-ti' ), '<strong>', '</strong>' ),
	),
	'height'     => array(
		esc_html__( 'Height', 'azrcrv-ti' ),
		sprintf( esc_html__( 'Set default height (e.g. %1$s2em%2$s).', 'azrcrv-ti' ), '<strong>', '</strong>' ),
	),
	'lineheight' => array(
		esc_html__( 'Line Height', 'azrcrv-ti' ),
		sprintf( esc_html__( 'Set default line height (e.g. %1$s2em%2$s).', 'azrcrv-ti' ), '<strong>', '</strong>' ),
	),
	'margin'     => array(
		esc_html__( 'Margin', 'azrcrv-ti' ),
		sprintf( esc_html__( 'Set default margin (e.g. %1$s3px auto%2$s).', 'azrcrv-ti' ), '<strong>', '</strong>' ),
	),
	'padding'    => array(
		esc_html__( 'Padding', 'azrcrv-ti' ),
		sprintf( esc_html__( 'Set default padding (e.g. %1$s3px 2px 3px 2px%2$s).', 'azrcrv-ti' ), '<strong>', '</strong>' ),
	),
	'textalign'  => array(
		esc_html__( 'Text Align', 'azrcrv-ti' ),
		sprintf( esc_html__( 'Set default text align (e.g. %1$scenter%2$s or %1$sleft%2$s).', 'azrcrv-ti' ), '<strong>', '</strong>' ),
	),
	'fontweight' => array(
		esc_html__( 'Font-Weight', 'azrcrv-ti' ),
		sprintf( esc_html__( 'Set default font-weight (e.g. %1$s700%2$s).', 'azrcrv-ti' ), '<strong>', '</strong>' ),
	),
	'border'     => array(
		esc_html__( 'Border', 'azrcrv-ti' ),
		sprintf( esc_html__( 'Set default border as %1$swidth style color%2$s (e.g. %1$s3px solid red%2$s or %1$s2px dashed #ff0000%2$s). Must be exactly those three parts - other values are rejected for security reasons.', 'azrcrv-ti' ), '<strong>', '</strong>' ),
	),
);
?>

<table class="form-table azrcrv-ti-settings" role="presentation">
	<tbody>
		<tr>
			<th scope="row" colspan="2">
				<p><?php esc_html_e( 'These defaults apply to every generated entry (both sub-term and post links); leave a field blank to use the value already set in the plugin\'s bundled CSS.', 'azrcrv-ti' ); ?></p>
			</th>
		</tr>
		<?php foreach ( $fields as $name => $field ) : ?>
			<?php list( $label, $description ) = $field; ?>
			<tr>
				<th scope="row"><?php echo $label; // phpcs:ignore. ?></th>
				<td>
					<input type="text" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $settings[ $name ] ); ?>" class="regular-text" />
					<p class="description"><?php echo $description; // phpcs:ignore. ?></p>
				</td>
			</tr>
		<?php endforeach; ?>
	</tbody>
</table>
