<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from Caldera_Forms::render_field() (and Caldera_Forms_Admin::render_admin() through ui/edit.php for the builder).
?>
<?php echo $wrapper_before; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
	<?php echo $field_label; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
		<?php echo $field_before; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
			<input <?php echo $field_placeholder; ?> id="<?php echo esc_attr( $field_id ); ?>" data-field="<?php echo esc_attr( $field_base_id ); ?>" type="text" class="<?php echo esc_attr( $field_class ); ?> minicolor-picker init_field_type" data-type="color_picker" name="<?php echo esc_attr( $field_name ); ?>" value="<?php echo esc_attr( $field_value ); ?>" <?php echo $field_required; ?> <?php echo $field_structure['aria']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>>
		<?php echo $field_after; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
	<?php echo $field_caption; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>
<?php echo $wrapper_after; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Pre-built, escaped markup from Caldera_Forms::render_field() ($field_structure). ?>