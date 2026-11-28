<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from Caldera_Forms::render_field() (and Caldera_Forms_Admin::render_admin() through ui/edit.php for the builder).
?>
<?php echo $wrapper_before; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
	<?php echo $field_label; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
	<?php echo $field_before; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
		<?php

		$req_class = '';
		$parsley_req = '';
		if( !empty( $field['required'] ) ){
			$req_class = ' option-required';
			$parsley_req = 'data-parsley-required="true" data-parsley-group="' . esc_attr( $field_id ) . '" data-parsley-multiple="' . esc_attr( $field_id ). '"';
		}

		$field_value = Caldera_Forms_Field_Util::find_select_field_value( $field, $field_value );


		if ( ! empty( $field[ 'config' ][ 'option' ] ) ) {


			foreach($field['config']['option'] as $option_key=>$option){
				if(!isset($option['value'])){
					$option['value'] = $option['label'];
				}
				if( ! empty( $option['disabled'] ) ) {
					$disabled[$option_key] = true;
				}
				?>
				<?php if(empty($field['config']['inline'])){ ?>
					<div class="checkbox">
				<?php } ?>

                <label <?php if (!empty($field['config']['inline'])) { ?> class="checkbox-inline"<?php } ?>
                        for="<?php echo esc_attr($field_id . '_' . $option_key); ?>"
                >
                            <input
                                <?php echo $parsley_req; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Attribute fragment built and escaped earlier in this template. ?>
                                type="checkbox"
                                data-label="<?php echo esc_attr($option['label']); ?>"
                                data-field="<?php echo esc_attr($field_base_id); ?>"
                                id="<?php echo esc_attr(Caldera_Forms_Field_Util::opt_id_attr($field_id, $option_key)); ?>"
                                class="<?php echo $field_id . $req_class; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Attribute fragment built and escaped earlier in this template. ?>"
                                name="<?php echo esc_attr($field_name); ?>[<?php echo esc_attr($option_key); ?>]"
                                value="<?php echo esc_attr($option['value']); ?>"
                                <?php if (Caldera_Forms_Field_Util::is_checked_option($option['value'], (array)$field_value)){ ?>checked="checked"<?php } ?>
                                data-type="checkbox"
                                data-checkbox-field="<?php echo esc_attr($field_id); ?>"
                                <?php if ( isset( $disabled[$option_key] ) && $disabled[$option_key] === true  ) { ?>disabled<?php } ?>
                                data-calc-value="<?php echo esc_attr(Caldera_Forms_Field_Util::get_option_calculation_value($option, $field, $form)); ?>"
                            >
                    <?php echo $option['label']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Option label may intentionally contain HTML, same as the stored field config. ?>
                </label>

                <?php if(empty($field['config']['inline'])){ ?>
					</div>
				<?php } ?>
				<?php
			}
		} ?>
		<?php echo $field_caption; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
	<?php echo $field_after; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
<?php echo $wrapper_after; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
