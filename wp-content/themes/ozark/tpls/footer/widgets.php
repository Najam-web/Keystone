<?php
/**
 * Footer Widgets
 */
$ozark_footer_widgets_class = ['footer-widgetized-area'];
$ozark_active_sidebars = is_active_sidebar('sidebar-footer-1') || is_active_sidebar('sidebar-footer-2') || is_active_sidebar('sidebar-footer-3') || is_active_sidebar('sidebar-footer-4') || is_active_sidebar('sidebar-footer-5') || is_active_sidebar('sidebar-footer-6');

if (ozark_inherit_option('footer_widgets', 'footer_widgets', '1') == '2' || $ozark_active_sidebars == false) {
	return;
}

/**
 * Columns
 */
$ozark_widgets_columns = ozark_inherit_option('footer_widgets_columns', 'footer_widgets_columns', '4');

switch ($ozark_widgets_columns) {
	case '1':
		$ozark_item_class = 'col-sm-12';
		break;
	case '2':
		$ozark_item_class = 'col-sm-6';
		break;
	case '3':
		$ozark_item_class = 'col-sm-6 col-md-4';
		break;
	default:
		$ozark_item_class = 'col-sm-6 col-md-3';
		break;
	case '5':
		$ozark_item_class = 'col-sm-6 col-md-4 gs-col-5';
		break;
	case '6':
		$ozark_item_class = 'col-sm-6 col-md-4 col-lg-2';
		break;
}
/**
 * Mobile Visibility
 */
if (ozark_inherit_option('footer_mobile_visibility', 'footer_mobile_visibility', '1') == '2') {
	$ozark_footer_widgets_class[] = 'd-none d-sm-none d-md-block';
}
?>
<div class="<?php echo esc_attr(implode(' ', $ozark_footer_widgets_class)) ?>">
	<div class="container">
		<div class="footer-widgets-inner">
			<div class="row">
				<?php for ($i = 1; $i <= $ozark_widgets_columns; $i++) { ?>
					<div class="<?php echo esc_attr($ozark_item_class) ?>">
						<?php is_active_sidebar('sidebar-footer-' . $i) ? dynamic_sidebar('sidebar-footer-' . $i) : ''; ?>
					</div>
				<?php } ?>
			</div>
		</div>
	</div>
</div>