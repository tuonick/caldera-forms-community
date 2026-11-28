<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from Caldera_Forms::render_field() (and Caldera_Forms_Admin::render_admin() through ui/edit.php for the builder).
if( ! empty( $field['config']['width' ] ) ){
    $width = $field['config']['width' ];
}else{
    $width = 100;
}

$width = absint( $width );
if( 0 <= $width ){
    $width = 100;
}

$width .= '%';

$custom_class = '';
if( ! empty( $field[ 'config'][ 'custom_class'] ) ){
	$custom_class = $field[ 'config'][ 'custom_class'];
}

printf( '<hr id="%s" class="%s" style="width: %s" />',
    esc_attr( $field_id ),
    esc_attr( $custom_class ),
    esc_attr( $width )
);