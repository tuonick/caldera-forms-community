<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from Caldera_Forms::render_field() (and Caldera_Forms_Admin::render_admin() through ui/edit.php for the builder).
$field[ 'config' ] = array_merge(
	array( 'number' => '', 'type' => '', 'size' => '', 'space' => '', 'color' => '', 'track_color' => '' ),
	$field[ 'config' ]
);
if ( ! isset( $field[ 'config' ] [ 'default' ] ) ) {
	$field[ 'config' ][ 'default' ] = 2;
}

if ( $field[ 'config' ][ 'number' ] < $field[ 'config' ][ 'default' ] ) {
	$field[ 'config' ][ 'default' ] = $field[ 'config' ][ 'number' ];
}

$default = intval( $field[ 'config' ][ 'default' ] );

$attrs = array(
	'type'        => 'text',
	'name'        => $field_name,
	'data-field'  => $field_base_id,
	'class'       => $field_class,
	'id'          => $field_id,
	'value'      => $default,
	'data-type' => 'star'
);

$attr_string =  caldera_forms_field_attributes( $attrs, $field, $form );
$star_target = Caldera_Forms_Field_Util::star_target( Caldera_Forms_Field_Util::get_base_id( $field, null, $form ) );

?><?php echo $wrapper_before; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
	<?php echo $field_label; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
	<?php echo $field_before; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
		<div style="position: relative;">
			<div id="<?php echo esc_attr( $star_target  ); ?>" style="color:<?php echo esc_attr( $field['config']['track_color'] ); ?>;font-size:<?php echo floatval( $field['config']['size'] ); ?>px;" ></div>
			<input <?php echo $attr_string . ' ' . $field_required; ?> style="position: absolute; width: 0px; height: 0px; padding: 0px; bottom: 0px; left: 12px; opacity: 0; z-index: -1000;" value="<?php esc_attr( $default ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>" />
		</div>
		<?php echo $field_caption; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
	<?php echo $field_after; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
<?php echo $wrapper_after; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure).
	ob_start();
?>

	<script type="text/javascript">
		var <?php echo esc_html( $star_target ); ?>Score = 2;
		function <?php echo esc_html( $field_id ); ?>_stars(){
			jQuery( '#<?php echo esc_html( $field_id ); ?>_stars').raty({
				starOff	: 'raty-<?php echo esc_html( $field['config']['type'] ); ?>-off',
				starOn : 'raty-<?php echo esc_html( $field['config']['type'] ); ?>-on',
				target: '#<?php echo esc_html( $field_id ); ?>',
				spaceWidth: <?php echo esc_html( $field['config']['space'] ); ?>,
				targetKeep: true, targetType: 'score',
				<?php if(!empty($field_value)){ echo esc_html( "score: ".$field_value."," ); }; ?>
				hints: [1,2,3,4,5],
				number: <?php echo esc_html( $field['config']['number'] ); ?>,
				starType: 'f',
				score: <?php echo esc_html( $default ); ?>,
				starColor: '<?php echo esc_html( $field['config']['color'] ); ?>',
				numberMax: 100,
				click :function(nScore){
					<?php echo esc_html( $star_target ); ?>Score = nScore;
					jQuery( '#<?php echo esc_html( $field_id ); ?>').trigger( 'change' );
				}
				<?php if(!empty($field['config']['cancel'])){ echo ",cancel: true"; }; ?>
				<?php if(!empty($field['config']['single'])){ echo ",single: true"; }; ?>
			});
		}

		window.addEventListener("load", function(){

			<?php echo esc_html( $field_id ); ?>_stars();
			jQuery( document ).on('cf.add', <?php echo esc_html( $field_id ); ?>_stars );
		});
	</script>
<?php
Caldera_Forms_Render_Util::add_inline_data( ob_get_clean(), $form );

