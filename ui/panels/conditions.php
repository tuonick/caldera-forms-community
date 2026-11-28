<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from ui/edit.php (inside Caldera_Forms_Admin::render_admin()) or Caldera_Forms_Admin_Panel::panel_html().
// conditional groups template
$element['conditional_groups']['magic'] = $magic_tags['system']['tags'];
if( !empty( $element['conditional_groups']['fields'] ) ){
	unset( $element['conditional_groups']['fields'] );
}

//As of CF 1.9.0, conditionals panel is powered by form-builder client
?>
<div id="caldera-forms-conditions-panel"></div>
