<?php 

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from Caldera_Forms::render_field() (and Caldera_Forms_Admin::render_admin() through ui/edit.php for the builder).
	echo $wrapper_before; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure).
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only prefill of the field value from the query string.
	if ( isset( $field[ 'slug' ] ) && isset( $_GET[ $field[ 'slug' ] ] ) ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.MissingUnslash, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Read-only prefill of the field value from the query string. Value is sanitized by Caldera_Forms_Sanitize::sanitize().
		$field_value = Caldera_Forms_Sanitize::sanitize( $_GET[ $field[ 'slug' ] ] );
	}

$attrs = array(
	'name' => $field_name,
	'value' => $field_value,
	'data-field' => $field_base_id,
	'class' => $field_class,
	'id' => $field_id,
);
$attr_string =  caldera_forms_field_attributes( $attrs, $field, $form );

?>
	<?php echo $field_label; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
	<?php echo $field_before; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
		<select <?php echo $attr_string . ' ' . $field_required . ' ' . $field_structure['aria']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?> >
		<?php

		$field_value = Caldera_Forms_Field_Util::find_select_field_value( $field, $field_value );
		$showed_empty = false;
		if( ! empty( $field['config']['placeholder'] ) ){
				$showed_empty = true;
				$sel = '';
				if( empty( $field_value ) ){
					$sel = 'selected';
				}
				$placeholder = Caldera_Forms::do_magic_tags( $field['config']['placeholder'] );

				echo '<option value="" disabled ' . esc_attr( $sel ) . '>' . $placeholder . '</option>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Placeholder may intentionally contain HTML (magic tags already resolved).
			}

			if ( ! empty( $field[ 'config' ][ 'option' ] ) ) {
				if (  ( empty( $field_value ) && ! $showed_empty ) && 0 !== $field_value ) {
					echo "<option value=\"\"></option>\r\n";
				}


				foreach ( $field[ 'config' ][ 'option' ] as $option_key => $option ) {
					if ( ! isset( $option[ 'value' ] ) ) {
						$option[ 'value' ] = $option[ 'label' ];
					}
					if ( ! empty( $option['disabled'] ) ) {
						$disabled[$option_key] = true;
					}

					?>
					<option value="<?php echo esc_attr( $option[ 'value' ] ); ?>" <?php if ( $field_value == $option[ 'value' ] ){ ?>selected="selected"<?php } ?> data-calc-value="<?php echo esc_attr( Caldera_Forms_Field_Util::get_option_calculation_value( $option, $field, $form ) ); ?>" <?php if ( isset( $disabled[$option_key] ) &&  $disabled[$option_key] === true ) { ?>disabled<?php } ?>>
						<?php echo esc_html( $option[ 'label' ] ); ?>
					</option>
					<?php
				}
			}else{
				if( ! $showed_empty ) {
					echo "<option value=\"\"></option>\r\n";
				}
			}


			?>
		</select>
		<?php echo $field_caption; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
	<?php echo $field_after; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
<?php echo $wrapper_after; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
