<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from Caldera_Forms::render_field() (and Caldera_Forms_Admin::render_admin() through ui/edit.php for the builder).
?>
<?php echo $wrapper_before; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
<?php echo $field_label; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
<?php if(false !== strpos($field_input_class, 'has-error')){
	echo '<span class="has-error">';
		echo $field_caption; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure).
	echo '</span>';
}
if( empty( $field['config']['public_key'] ) ){
	$field['config']['public_key'] = null;
}
?>
<?php echo $field_before; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
	<input type="hidden" name="<?php echo esc_attr( $field_name ); ?>" value="<?php echo esc_attr( $field_id ); ?>" data-field="<?php echo esc_attr( $field_base_id ); ?>">
	<div id="cap<?php echo esc_attr( $field_id ); ?>" class="g-recaptcha" data-theme="<?php echo esc_attr( $field['config']['theme'] ); ?>" data-sitekey="<?php echo esc_attr( $field['config']['public_key'] ); ?>"></div>

	<?php echo $field_caption; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
<?php echo $field_after; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
<?php echo $wrapper_after; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure).

ob_start();
?>
	<script>
		jQuery( function($){
			function init_recaptcha(){
				var captch = $('#cap<?php echo esc_html( $field_id ); ?>');
				captch.empty();
				grecaptcha.render( captch[0], { "sitekey" : "<?php echo esc_html( $field['config']['public_key'] ); ?>", "theme" : "<?php echo esc_html( $field['config']['theme'] ); ?>" } );
			}
			jQuery(document).on('click', '.reset_<?php echo esc_html( $field_id ); ?>', function(e){
				e.preventDefault();
				init_recaptcha();
			} );
		});
	</script><?php

$script_template = ob_get_clean();
Caldera_Forms_Render_Util::add_inline_data( $script_template, $form );
