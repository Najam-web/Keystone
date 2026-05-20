<?php
/**
 * Default Logo
 */
$ozark_logo_display = $ozark_light_logo_display = $ozark_logo_style = [];

/**
 * Logos
 */
$ozark_dark_logo = get_theme_mod('header_dark_logo');
$ozark_light_logo = get_theme_mod('header_light_logo');
$ozark_text_logo = get_theme_mod('header_logo_text');
$ozark_custom_dark_logo = get_field('header_dark_logo');
$ozark_custom_light_logo = get_field('header_light_logo');

/**
 * Logo Attributes
 */
$ozark_logo_width = get_theme_mod('header_logo_width');
$ozark_logo_height = get_theme_mod('header_logo_height');
$ozark_logo_custom_width = get_field('header_logo_width');
$ozark_logo_custom_height = get_field('header_logo_height');
$ozark_logo_text_size = get_theme_mod('header_logo_text_size');

/**
 * Logo Classes & Extensions
 */
$ozark_logo_class = 'gs-logo gs-logo-img';
$ozark_dark_logo_img_class = 'logo-img-holder logo-default';
$ozark_light_logo_img_class = 'logo-img-holder logo-light';
$ozark_logo_ext = 'png';

/**
 * Dark Logo
 */
if ($ozark_custom_dark_logo) {
	$ozark_logo_display = $ozark_custom_dark_logo;
} elseif ($ozark_custom_light_logo) {
	$ozark_logo_display = $ozark_custom_light_logo;
} elseif ($ozark_dark_logo) {
	$ozark_logo_display = $ozark_dark_logo;
} elseif ($ozark_light_logo) {
	$ozark_logo_display = $ozark_light_logo;
} else {
	$ozark_logo_class = 'gs-logo gs-logo-text';
}

/**
 * Light Logo
 */
if ($ozark_custom_light_logo) {
	$ozark_light_logo_display = $ozark_custom_light_logo;
} elseif ($ozark_light_logo) {
	$ozark_light_logo_display = $ozark_light_logo;
}

/**
 * Logo Attributes
 */
if ($ozark_logo_display) {
	if ($ozark_logo_custom_width) {
		$ozark_logo_style[] = 'width: '. $ozark_logo_custom_width .'px';
	} elseif ($ozark_logo_width) {
		$ozark_logo_style[] = 'width: '. $ozark_logo_width .'px';
	} elseif (!strpos(wp_get_attachment_url($ozark_logo_display), '.svg')) {
		$ozark_logo_style[] = 'width: '. wp_get_attachment_metadata($ozark_logo_display)['width'] .'px';
	}

	if ($ozark_logo_custom_height) {
		$ozark_logo_style[] = 'height: '. $ozark_logo_custom_height .'px';
	} elseif ($ozark_logo_height) {
		$ozark_logo_style[] = 'height: '. $ozark_logo_height .'px';
	} elseif (!strpos(wp_get_attachment_url($ozark_logo_display), '.svg')) {
		$ozark_logo_style[] = 'height: '. wp_get_attachment_metadata($ozark_logo_display)['height'] .'px';
	}
}

/**
 * Logo Text Size
 */
if ($ozark_logo_text_size && !$ozark_logo_display && !$ozark_light_logo_display) {
	$ozark_logo_style[] = 'font-size: '. $ozark_logo_text_size .'px';
}



?>
<div class="<?php echo esc_attr($ozark_logo_class) ?>">
	<a href="<?php echo esc_url(home_url('/')); ?>" style="<?php echo esc_attr(implode(';', $ozark_logo_style)) ?>">
		<?php
		// Dark Logo
		if ($ozark_logo_display) {
			echo wp_get_attachment_image($ozark_logo_display, 'full', '', array('class' => $ozark_dark_logo_img_class, 'alt' => get_bloginfo('name')));
		} elseif ($ozark_text_logo) {
			echo esc_attr($ozark_text_logo);
		} else {
			bloginfo('name');
		}

		// Light Logo
		if ($ozark_light_logo_display) {
			echo wp_get_attachment_image($ozark_light_logo_display, 'full', '', array('class' => $ozark_light_logo_img_class, 'alt' => get_bloginfo('name')));
		}
		?>
	</a>
</div>