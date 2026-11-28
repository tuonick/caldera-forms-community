<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<div class="caldera-config-group">
	<label><?php echo esc_html__('URL', 'caldera-forms-community'); ?> </label>
	<div class="caldera-config-field">
		<input type="text" class="block-input field-config magic-tag-enabled required" name="{{_name}}[url]" value="{{url}}">
	</div>
</div>
<div class="caldera-config-group">
	<label><?php echo esc_html__('Redirect Message', 'caldera-forms-community'); ?> </label>
	<div class="caldera-config-field">
		<input type="text" class="block-input field-config magic-tag-enabled required" name="{{_name}}[message]" value="{{#if message}}{{message}}{{else}}<?php esc_attr_e('Redirecting', 'caldera-forms-community'); ?>{{/if}}">
		<p class="description"><?php esc_html_e('Message text shown when redirecting in Ajax mode.', 'caldera-forms-community'); ?></p>
	</div>
</div>