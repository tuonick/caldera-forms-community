<?php
if( ! defined( 'ABSPATH' ) ){
	exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from Caldera_Forms_Admin::render_admin().
?>
<div class="caldera-editor-header">
	<ul class="caldera-editor-header-nav">
		<li class="caldera-editor-logo">
			<span class="caldera-forms-name"><?php echo esc_html(  $form[ 'name' ] ); ?><span class="caldera-forms-name">
		</li>
		<?php if( current_user_can( Caldera_Forms::get_manage_cap( 'admin' ) ) && empty( $form['_external_form'] ) ){ ?>
			<li class="caldera-forms-toolbar-item">
				<a class="button" href="admin.php?page=caldera-forms&edit=<?php echo esc_attr( $form['ID'] ); ?>">
					<?php esc_html_e('Edit', 'caldera-forms-community' ); ?>
				</a>
			</li>
		<?php } ?>
	</ul>
</div>
<div class="form-extend-page-wrap">
<?php
// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Admin screen routing/display only; no state change.
if( isset( $_GET[ 'cf-alt-viewer' ] ) ){
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Admin screen routing/display only; no state change.
	$form = Caldera_Forms_Forms::get_form( sanitize_text_field( wp_unslash( $_GET[ 'cf-alt-viewer' ] ) ) );
	echo Caldera_Forms_Entry_Viewer::form_entry_viewer_2( $form ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup generated and escaped by Caldera_Forms_Entry_Viewer.
}else{
	?>
	<span class="form_entry_row highlight">
	<?php echo Caldera_Forms_Entry_Viewer::entry_trigger( $form[ 'ID' ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup generated and escaped by Caldera_Forms_Entry_Viewer. ?>
</span>
	<?php
	$is_pinned = true;
	include CFCORE_PATH . 'ui/entries/toolbar.php';
	?>

	<div id="form-entries-viewer"></div>
	<?php include CFCORE_PATH . 'ui/entries/pagination.php'; ?>
</div>

<?php
Caldera_Forms_Entry_Viewer::print_scripts();
?>

<?php
}
?>
</div>





