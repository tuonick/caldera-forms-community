<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from Caldera_Forms::render_field() (and Caldera_Forms_Admin::render_admin() through ui/edit.php for the builder).
$polyfill = 'false';
if(!empty($field['config']['pollyfill'])){
	$polyfill = 'true';
}
if(!empty($field['config']['suffix'])){
	$field['config']['suffix'] = Caldera_Forms::do_magic_tags($field['config']['suffix']);
}
if(!empty($field['config']['prefix'])){
	$field['config']['prefix'] = Caldera_Forms::do_magic_tags($field['config']['prefix']);
}

if ( is_array( $field_value ) )  {
	if ( isset( $field_value[0] ) ) {
		$field_value = $field_value[0];
	}else{
		$field_value = 0;
	}
}

$field[ 'config' ] = array_merge(
	array( 'handle' => '', 'min' => '', 'max' => '', 'step' => '' ),
	$field[ 'config' ]
);

$attrs = array(
	'type'        => 'range',
	'name'        => $field_name,
	'value'       => intval( $field_value ),
	'data-field'  => $field_base_id,
	'class'       => $field_class,
	'id'          => $field_id,
	'data-handle' => $field[ 'config' ][ 'handle' ],
	'min'         => intval( $field[ 'config' ][ 'min' ] ),
	'max'         => intval($field[ 'config' ][ 'max' ] ),
	'step'        => floatval( $field[ 'config' ][ 'step' ] )
);

$attr_string =  caldera_forms_field_attributes( $attrs, $field, $form );


	echo $wrapper_before; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
	<?php echo $field_label; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
	<?php echo $field_before; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
		<div style="position: relative;" <?php if(!empty($field['config']['showval'])){ ?>class="row"<?php } ?>>
			<?php if(!empty($field['config']['showval'])){ ?><div class="col-xs-8" style="margin: <?php if(!empty($field['config']['pollyfill'])){ echo '2px'; }else{ echo '8px'; } ?> 0px;"><?php }else{ ?><div style="margin: <?php if(!empty($field['config']['pollyfill'])){ echo '6px'; }else{ echo '12px'; } ?> 0px;"><?php } ?>
				<input <?php echo $attr_string . ' ' . $field_required; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?> >
			</div>
			<?php if(!empty($field['config']['showval'])){ ?><div class="col-xs-4"><?php if(!empty($field['config']['prefix'])){echo esc_html( $field['config']['prefix'] ); } ?><span id="<?php echo esc_attr( $field_id ); ?>_value"><?php echo esc_html( $field_value ); ?></span><?php if(!empty($field['config']['suffix'])){echo esc_html( $field['config']['suffix'] ); } ?></div><?php } ?>
		</div>
		<?php echo $field_caption; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
	<?php echo $field_after; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
<?php echo $wrapper_after; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
