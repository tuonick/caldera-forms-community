<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from Caldera_Forms::render_field() (and Caldera_Forms_Admin::render_admin() through ui/edit.php for the builder).

$selectedClassName = 'btn-success';
if(!empty($field['config']['selected_class'])){
	$selectedClassName = $field['config']['selected_class'];
}

$defaultClassName = 'btn-default';
if(!empty($field['config']['default_class'])){
	$defaultClassName = $field['config']['default_class'];
}

$groupOrientation = 'btn-group';
if(!empty($field['config']['orientation']) && $field['config']['orientation'] == 'justified'){
	$groupOrientation = 'btn-group btn-group-justified';
}elseif(!empty($field['config']['orientation']) && $field['config']['orientation'] == 'vertical'){
	$groupOrientation = 'btn-group-vertical';
}

?><?php echo $wrapper_before; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
	<?php echo $field_label; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
	<?php echo $field_before; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
	<div class="caldera-config-field init_field_type" data-type="toggle_button">
		<div class="cf-toggle-group-buttons <?php echo esc_attr( $groupOrientation ); ?>">
			<?php

			$field_value = Caldera_Forms_Field_Util::find_select_field_value( $field, $field_value );
			if(empty($field['config']['option'])){ ?>
					
					<a id="<?php echo esc_attr( $field_id ); ?>_1" class="button" data-value="true" <?php echo $field_structure['aria']; ?>><?php  esc_html_e('Enable', 'caldera-forms-community'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?></a>

			<?php }else{
				foreach($field['config']['option'] as $option_key=>$option){
				if(!isset($option['value'])){
					$option['value'] = $option['label'];
				}
				$selclass = $defaultClassName;
				if($field_value === $option['value']){
					$selclass = $selectedClassName;
				}

					?><a id="<?php echo esc_attr(Caldera_Forms_Field_Util::opt_id_attr( $field_id, $option_key ) ); ?>" data-label="<?php echo esc_attr( $option['label'] );?>" data-field="<?php echo esc_attr( $field_base_id ); ?>" data-active="<?php echo $selectedClassName; ?>" data-default="<?php echo $defaultClassName; ?>" class="btn <?php echo $selclass; ?>" data-value="<?php echo esc_attr( $option['value'] ); ?>" <?php echo $field_structure['aria']; ?> title="<?php echo esc_attr( __( 'Choose Option', 'caldera-forms-community' ) .  $option['label']  ); ?>"><?php echo $option['label']; ?></a><?php // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Option label may intentionally contain HTML; attribute fragment built and escaped earlier in this template; Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure).
				}
			} ?>		
		</div>
		<div style="display:none;" aria-hidden="true">
		<?php
		if(!empty($field['config']['option'])){
			foreach($field['config']['option'] as $option_key=>$option){
				if(!isset($option['value'])){
					$option['value'] = $option['label'];
				}
				$sel = '';
				if($field_value === $option['value']){
					$sel = 'checked="checked"';
				}
				?>
				<input <?php if( !empty( $field['required'] ) ){ ?>required="required"<?php } ?> type="radio" id="<?php echo esc_attr(Caldera_Forms_Field_Util::opt_id_attr( $field_id, $option_key ) ); ?>" data-label="<?php echo esc_attr( $option['label'] );?>" data-field="<?php echo esc_attr( $field_base_id ); ?>" data-ref="<?php echo esc_attr( $field_id.'_'.$option_key ); ?>" class="cf-toggle-group-radio <?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $field_name ); ?>" value="<?php echo esc_attr( $option['value'] ); ?>" <?php echo esc_attr( $sel ); ?> data-radio-field="<?php echo esc_attr( $field_id ); ?>" data-calc-value="<?php echo esc_attr( Caldera_Forms_Field_Util::get_option_calculation_value( $option, $field, $form ) ); ?>" >
				<?php
			}
		}
		?></div>
		<?php echo $field_caption; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
	</div>
	<?php echo $field_after; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
<?php echo $wrapper_after; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
