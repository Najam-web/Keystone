<?php
/**
 * Footer Copyright
 */
if (ozark_inherit_option('footer_copyright_visibility', 'footer_copyright_visibility', '1') == '2' && !is_search()) {
	return;
}

$ozark_footer_copyright = get_theme_mod('footer_copyright');
if (!$ozark_footer_copyright && get_theme_mod('footer_copyright_automated', '1') == '1') {
	$ozark_footer_copyright = sprintf(
		'%s %s %s. %s',
		'©',
		date('Y'),
		get_bloginfo('name'),
		esc_html__('All rights reserved.', 'ozark')
	);
}

// Social Media
$ozark_social_media_visibility = ozark_inherit_option('footer_social_media_visibility', 'footer_social_media_visibility', '1');
$ozark_social_media_enabled = get_theme_mod('footer_social_media_enabled', ['facebook', 'twitter', 'dribbble', 'pinterest', 'linkedin']);

if ($ozark_social_media_visibility == '2' && empty($ozark_footer_copyright)) {
	return;
}

// Alignment
if (ozark_inherit_option('footer_copyright_alignment', 'footer_copyright_alignment', '1') == '1') {
	$ozark_footer_row = 'row';
	$ozark_copyright_class = 'subfooter-coypright-text';
	$ozark_social_media_class = 'social-network-links subfooter-social-network gs-text-right';
} else {
	$ozark_footer_row = 'row flex-row-reverse';
	$ozark_copyright_class = 'subfooter-coypright-text gs-text-right';
	$ozark_social_media_class = 'subfooter-social-network';
}
?>
<div class="subfooter-area">
	<div class="container">
		<div class="subfooter-area-inner">
			<div class="<?php echo esc_attr($ozark_footer_row) ?> d-flex align-items-center">
				<div class="col-sm-6">
					<div class="<?php echo esc_attr($ozark_copyright_class) ?>">
						<?php echo wpautop(wp_kses_post($ozark_footer_copyright)) ?>
					</div>
				</div>
				<div class="col-sm-6">
					<div class="<?php echo esc_attr($ozark_social_media_class) ?>">
						<?php ozark_social_media($ozark_social_media_visibility, $ozark_social_media_enabled) ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>