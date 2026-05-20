<?php
/**
 * Off Canvas Sidebar Icon
 */

/**
 * Visibility
 */
if (ozark_inherit_option('off_canvas_sidebar_visibility', 'off_canvas_sidebar_visibility', '1') == '2' || !is_active_sidebar('off-canvas-sidebar')) {
	return;
}

/**
 * Mobile
 */
$ozark_site_offcanvas_sidebar_class = 'off-canvas-sidebar-trigger d-none d-lg-flex';

?>
<a class="<?php echo esc_attr($ozark_site_offcanvas_sidebar_class) ?>" href="#">
	<span class="burger-icon">
		<span></span>
		<span></span>
		<span></span>
	</span>
</a>