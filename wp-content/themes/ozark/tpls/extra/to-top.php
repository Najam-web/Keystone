<?php
/**
 * To Top
 *
 * Show the to top button
 * at the bottom of footer.
 */
$ozark_to_top_class = ['scrollto-top'];
$ozark_to_top_visibility = ozark_inherit_option('to_top_visibility', 'to_top_visibility', '1');

if ( $ozark_to_top_visibility == '2') {
	return;
}

/**
 * Skin
 */
if (get_theme_mod('to_top_skin', '2') == '2') {
	$ozark_to_top_class[] = 'gotop-light';
} else {
	$ozark_to_top_class[] = 'gotop-dark';
}

/**
 * animation
 */
if (get_theme_mod('to_top_animation', '1') == '1') {
	$ozark_to_top_class[] = 'scrollto-top--translate';
} else {
	$ozark_to_top_class[] = 'gotop-zoom';
}
?>
<a href="#" class="<?php echo esc_attr(implode(' ', $ozark_to_top_class)) ?>">
    <svg width="22" height="22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16.5 13.75L11 8.25l-5.5 5.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
</a>