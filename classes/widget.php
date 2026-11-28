<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}


class Caldera_Forms_Widget extends WP_Widget {

	/**
	 * Create widget
	 *
	 * @since unknown
	 */
	function __construct() {
		// Instantiate the parent object
		parent::__construct( false, __('Caldera Form', 'caldera-forms-community' ) );

		/**
		 * Runs after Caldera Forms widget is initialized
		 *
		 * @since 1.4.0
		 */
		do_action( 'caldera_forms_widget_init' );
	}

	/**
	 * Widget output
	 *
	 * @since unknown
	 *
	 * @param array $args
	 * @param array $instance
	 */
	function widget( $args, $instance ) {

		if(!empty($instance['form'])){

			extract($args, EXTR_SKIP);



			echo $before_widget; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Wrapper markup supplied by the theme sidebar registration (register_sidebar), as in core widgets.
			$title = empty($instance['title']) ? ' ' : apply_filters( 'widget_title', $instance['title']);
			if ( !empty( $title ) ) { echo $before_title . esc_html( $title ) . $after_title; }; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Wrapper markup supplied by the theme sidebar registration (register_sidebar), as in core widgets.

				echo Caldera_Forms::render_form( $instance[ 'form' ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Form HTML rendered and escaped by Caldera_Forms::render_form().
			
			echo $after_widget; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Wrapper markup supplied by the theme sidebar registration (register_sidebar), as in core widgets.

				
		}
	}

	/**
	 * Update widget settings
	 *
	 * @since unknown
	 *
	 * @param array $new_instance
	 * @param array $old_instance
	 *
	 * @return array
	 */
	function update( $new_instance, $old_instance ) {
		// Save widget options
		return $new_instance;
	}

	/**
	 * Widget UI form
	 *
	 * @since unknown
	 *
	 * @param array $instance
	 */
	function form( $instance ) {

		$instance = wp_parse_args( (array) $instance, array( 'title' => '' ) );
		$title = wp_strip_all_tags($instance['title']);
		
		do_action( 'caldera_forms_widget_form_start', $instance );

		echo "<p><label for=\" " . esc_attr( $this->get_field_id('title') ) . "\">" . esc_html__('Title', 'caldera-forms-community') . ": <input class=\"widefat\" id=\"" . esc_attr( $this->get_field_id('title') ) . "\" name=\"" . esc_attr( $this->get_field_name('title') ) . "\" type=\"text\" value=\"" . esc_attr($title). "\" /></label></p>\r\n";
		// get forms
		$forms = Caldera_Forms_Forms::get_forms( true );

		echo "<p><label for=\" " . esc_attr( $this->get_field_id('title') ) . "\">" . esc_html__('Form', 'caldera-forms-community') . ": </label><select style=\"width:100%;\" name=\"" . esc_attr( $this->get_field_name('form') ) . "\">\r\n";
		echo "<option value=\"\"></option>\r\n";
		if(!empty($forms)){

			foreach($forms as $formid=>$form){
				$sel = "";
				if(!empty($instance['form'])){
					if($instance['form'] == $formid){
						$sel = ' selected="selected"';
					}
				}
				echo "<option value=\"" . esc_attr( $formid ) . "\"".$sel.">" . esc_html( $form['name'] ) ."</option>\r\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $sel is a static selected attribute set above.
			}
		}

		echo "</select></p>\r\n";
		do_action( 'caldera_forms_widget_form_end', $instance, $this );
	}
}

function caldera_forms_register_widget() {
	if( ! did_action( 'caldera_forms_widget_init' ) ){
		register_widget( 'Caldera_Forms_Widget' );
	}

}

add_action( 'widgets_init', 'caldera_forms_register_widget' );
