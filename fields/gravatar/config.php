<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from ui/edit.php (itself included inside Caldera_Forms_Admin::render_admin()).
?>
<div class="caldera-config-group">
	<label>
        <?php esc_html_e('Email Field', 'caldera-forms-community'); ?>
    </label>
	<div class="caldera-config-field">
		{{{_field slug="email" type="email"}}}
	</div>
</div>

<?php
$avatar_defaults = array(
	'mystery' => __('Mystery Person', 'caldera-forms-community'),
	'blank' => __('Blank', 'caldera-forms-community'),
	'gravatar_default' => __('Gravatar Logo', 'caldera-forms-community'),
	'identicon' => __('Identicon (Generated)', 'caldera-forms-community'),
	'wavatar' => __('Wavatar (Generated)', 'caldera-forms-community'),
	'monsterid' => __('MonsterID (Generated)', 'caldera-forms-community'),
	'retro' => __('Retro (Generated)', 'caldera-forms-community')
);

?>
<div class="caldera-config-group">
	<label for="{{_id}}_fallback">
        <?php esc_html_e('Fallback', 'caldera-forms-community'); ?>
    </label>
	<div class="caldera-config-field">

		<select class="field-config block-input" name="{{_name}}[generator]" id="{{_id}}_fallback">
		<?php foreach($avatar_defaults as $av_type=>$av_name){
			echo "<option value=\"".esc_attr( $av_type )."\" {{#is generator value=\"".esc_attr( $av_type )."\"}}selected=\"selected\"{{/is}}>".esc_html( $av_name )."</option>\r\n";
		}
		?>
		</select> 
	</div>
</div>


<div class="caldera-config-group">
	<label for="{{_id}}_size">
        <?php esc_html_e('Size', 'caldera-forms-community'); ?>
    </label>
	<div class="caldera-config-field">
		<input id="{{_id}}_size" type="number" class="field-config" name="{{_name}}[size]" value="{{#if size}}{{size}}{{else}}100{{/if}}" style="width:70px;"> px
	</div>
</div>

<div class="caldera-config-group">
	<label for="{{_id}}_border_color">
		<?php esc_html_e('Border Color', 'caldera-forms-community' ); ?>
	</label>
	<div class="caldera-config-field">
		<input type="text" class="color-field field-config" id="{{_id}}_border_color" name="{{_name}}[border_color]" value="{{#if config/border_color}}{{config/border_color}}{{else}}#efefef{{/if}}">
	</div>
</div>

<div class="caldera-config-group">
	<label for="{{_id}}_border_size">
		<?php esc_html_e('Border Size', 'caldera-forms-community'); ?>
	</label>
	<div class="caldera-config-field">
		<input type="number" class="field-config" name="{{_name}}[border_size]" id="{{_id}}_border_size" value="{{#if border_size}}{{border_size}}{{else}}3{{/if}}" style="width:70px;"> px
	</div>
</div>

<div class="caldera-config-group">
	<label for="{{_id}}_border_radius">
		<?php esc_html_e('Border Radius', 'caldera-forms-community'); ?>
	</label>
	<div class="caldera-config-field">
		<input type="number" class="field-config" id="{{_id}}_border_radius" name="{{_name}}[border_radius]" value="{{#if border_radius}}{{border_radius}}{{else}}3{{/if}}" style="width:70px;"> px
	</div>
</div>