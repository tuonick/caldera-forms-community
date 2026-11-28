<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
global $field_config_panels;
?>
<div id="field_config_panels"><?php

if(!empty($field_config_panels)){
	echo implode("\r\n", $field_config_panels); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Field config panel templates captured from the field config files, printed as is.
}

?></div>
<?php do_action( 'caldera_forms_layout_sidebar', $element ); ?>