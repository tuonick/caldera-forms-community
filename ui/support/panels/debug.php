<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/**
 * Support page -- debug view
 *
 * @package Caldera_Forms
 * @author    Josh Pollock <Josh@JoshPress.net>
 * @license   GPL-2.0+
 * @link
 * @copyright 2016 CalderaWP LLC
 */

?>
<div id="caldera-config-group-short">
	<h3><?php esc_html_e( 'Short Debug Information', 'caldera-forms-community' ); ?></h3>

	<?php echo Caldera_Forms_Support::short_debug_info(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Debug info HTML generated and escaped by Caldera_Forms_Support. ?>

</div>

<div id="caldera-config-group-full">
	<h3><?php esc_html_e( 'Full Debug Information', 'caldera-forms-community' ); ?></h3>

	<?php echo Caldera_Forms_Support::debug_info(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Debug info HTML generated and escaped by Caldera_Forms_Support. ?>

</div>
