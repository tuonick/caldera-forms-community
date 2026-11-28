<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from Caldera_Forms::render_field() (and Caldera_Forms_Admin::render_admin() through ui/edit.php for the builder).
foreach ( Caldera_Forms_Field_Utm::tags() as $tag ){
	$utm_field_config = Caldera_Forms_Field_Utm::config( $field, $tag );
	echo Caldera_Forms_Field_Input::html( $utm_field_config, $field_structure, $form ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped attribute markup built by Caldera_Forms_Field_Input::html().
}

