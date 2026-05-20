<?php 
/**
 * Standard Hero
 * 
 * It is called on each post/page,
 * the options can be set from customizer
 * or in each post/page individually.
 */
$ozark_hero_class = ['gs-page-heading-bg-img'];
$ozark_hero_content_class = ['gs-page-heading-inner', 'align-self-center'];
$ozark_hero_style = $ozark_hero_height = $ozark_hero_title_style = $ozark_hero_subtitle_style = [];

/**
 * Visibility
 */
if (ozark_inherit_option('hero_visibility', 'hero_visibility', '2') == '2') {
    return;
}

/**
 * Container
 */
if (ozark_inherit_option('hero_container', 'hero_container', '1') == '2') {
    $ozark_hero_content_class[] = 'gs-fullwidth-container';
}

/**
 * Alignment
 */
switch (ozark_inherit_option('hero_alignment', 'hero_alignment', '2')) {
    case '1':
        $ozark_hero_content_class[] = 'gs-text-left';
        break;
    default:
        $ozark_hero_content_class[] = 'gs-text-center';
        break;
    case '3':
        $ozark_hero_content_class[] = 'gs-text-right';
        break;
}

/**
 * Height
 */
if (get_field('hero_height', get_queried_object()) == '2' && get_field('hero_custom_height', get_queried_object())) {
    $ozark_hero_custom_height = get_field('hero_custom_height', get_queried_object());
} else {
    $ozark_hero_custom_height = get_theme_mod('hero_height', '45vh');
}

if ($ozark_hero_custom_height) {
    $ozark_hero_height[] = 'height: '. $ozark_hero_custom_height .'';
}

/**
 * Image
 */
$ozark_hero_image = ozark_inherit_option('hero_image', 'hero_image', '1');
$ozark_hero_custom_image = (get_field('hero_image', get_queried_object()) == '3') ? get_field('hero_custom_image', get_queried_object()) : get_theme_mod('hero_custom_image');

if ($ozark_hero_image == '1' && has_post_thumbnail()) {
    $ozark_hero_style[] = 'background-image: url('. get_the_post_thumbnail_url(get_the_ID(), 'full') .')';
} elseif ($ozark_hero_image == '2' && $ozark_hero_custom_image) {
    $ozark_hero_style[] = 'background-image: url('. wp_get_attachment_url($ozark_hero_custom_image) .')';
} else {
    $ozark_hero_class[] = 'no-image-background';
}

/**
 * Image Repeat
 */
switch (ozark_inherit_option('hero_image_repeat', 'hero_image_repeat', '1')) {
    case '1':
        $ozark_hero_style[] = 'background-repeat: no-repeat';
        break;
    case '3':
        $ozark_hero_style[] = 'background-repeat: repeat-x';
        break;
    case '4':
        $ozark_hero_style[] = 'background-repeat: repeat-y';
        break;
}

/**
 * Image Attachment
 */
$hero_image_attachment = ozark_inherit_option('hero_image_attachment', 'hero_image_attachment', '1');

if ($hero_image_attachment == '2') {
    $ozark_hero_style[] = 'background-attachment: fixed';
} elseif ($hero_image_attachment == '3') {
    $ozark_hero_style[] = 'background-attachment: local';
}

/**
 * Image Position
 */
switch(ozark_inherit_option('hero_image_position', 'hero_image_position', '5')) {
    case '1':
        $ozark_hero_style[] = 'background-position: left top';
        break;
    case '2':
        $ozark_hero_style[] = 'background-position: left center';
        break;
    case '3':
        $ozark_hero_style[] = 'background-position: left bottom';
        break;
    case '4':
        $ozark_hero_style[] = 'background-position: center top';
        break;
    case '5':
        $ozark_hero_style[] = 'background-position: center center';
        break;
    case '6':
        $ozark_hero_style[] = 'background-position: center bottom';
        break;
    case '7':
        $ozark_hero_style[] = 'background-position: right top';
        break;
    case '8':
        $ozark_hero_style[] = 'background-position: right center';
        break;
    case '9':
        $ozark_hero_style[] = 'background-position: right bottom';
        break;
}

/**
 * Image Size
 */
switch(ozark_inherit_option('hero_image_size', 'hero_image_size', '2')) {
    case '2':
        $ozark_hero_style[] = '-webkit-background-size: cover; -moz-background-size: cover; background-size: cover;';
        break;
    case '3':
        $ozark_hero_style[] = '-webkit-background-size: contain; -moz-background-size: contain; background-size: contain;';
        break;
    case '4':
        $ozark_hero_style[] = '-webkit-background-size: initial; -moz-background-size: initial; background-size: initial;';
        break;
}

/**
 * Overlay
 */
$ozark_hero_image_overlay = ozark_inherit_option('hero_image_overlay', 'hero_image_overlay', '2');
$ozark_hero_image_overlay_opacity = (get_field('hero_image_overlay', get_queried_object()) == '2') ? get_field('hero_image_overlay_opacity', get_queried_object()) : get_theme_mod('hero_image_overlay_opacity');
$ozark_hero_image_overlay_color = (get_field('hero_image_overlay', get_queried_object()) == '2') ? get_field('hero_image_overlay_color', get_queried_object()) : get_theme_mod('hero_image_overlay_color');
$ozark_hero_image_overlay_style = [];

if ($ozark_hero_image_overlay == '1') {
    if ($ozark_hero_image_overlay_opacity) {
        $ozark_hero_image_overlay_style[] = 'opacity: '. $ozark_hero_image_overlay_opacity .'';
    }   
    if ($ozark_hero_image_overlay_color) {
        $ozark_hero_image_overlay_style[] = 'background-color: '. $ozark_hero_image_overlay_color .'';
    }     
}

/**
 * Title
 */
$ozark_hero_title = ozark_inherit_option('hero_title', 'hero_title', '1');
$ozark_hero_custom_title = (get_field('hero_title', get_queried_object()) == '3') ? get_field('hero_custom_title', get_queried_object()) : get_theme_mod('hero_custom_title');
$ozark_hero_title_markup = '';
$ozark_hero_title_class = 'gs-page-heading-title';

if ($ozark_hero_title == '1') {
    $ozark_hero_title_markup = get_the_title();
} elseif ($ozark_hero_title == '2' && $ozark_hero_custom_title) {
    $ozark_hero_title_markup = $ozark_hero_custom_title;
} 

/**
 * Modify Title in Home
 */
if (is_home()) {
    $ozark_hero_title_markup = get_bloginfo('name');
}

/**
 * Title Animation
 */
if (ozark_inherit_option('hero_title_animation', 'hero_title_animation', '2') == '2') {
    $ozark_hero_title_class .= ' gsFadeIn wow';
} elseif (ozark_inherit_option('hero_title_animation', 'hero_title_animation', '2') == '3') {
    $ozark_hero_title_class .= ' gsFadeInUp wow';
}

/**
 * Title Color
 */
$ozark_hero_title_color = get_field('hero_title_color', get_queried_object()) == '1' ? get_theme_mod('hero_title_color', '#232931') : get_field('hero_title_color_custom');
$ozark_hero_title_color && $ozark_hero_title_color != '#232931' ? $ozark_hero_title_style[] = 'color: '. $ozark_hero_title_color .'' : '';

/**
 * Subtitle
 */
$ozark_hero_subtitle_class = 'gs-page-heading-description';

if (get_field('hero_subtitle', get_queried_object()) == '1') {
    $ozark_hero_custom_subtitle = get_theme_mod('hero_subtitle');
} elseif (get_field('hero_subtitle', get_queried_object()) == '2') {
    $ozark_hero_custom_subtitle = ozark_breadcrumbs('1', get_theme_mod('breadcrumbs_separator'), true );
} else {
    $ozark_hero_custom_subtitle = get_field('hero_custom_subtitle', get_queried_object());
}

/**
 * Subtitle Animation
 */
if (ozark_inherit_option('hero_subtitle_animation', 'hero_subtitle_animation', '2') == '2') {
    $ozark_hero_subtitle_class .= ' gsFadeIn wow';
} elseif (ozark_inherit_option('hero_subtitle_animation', 'hero_subtitle_animation', '2') == '3') {
    $ozark_hero_subtitle_class .= ' gsFadeInUp wow';
}

/**
 * Subtitle Color
 */
$ozark_hero_subtitle_color = get_field('hero_subtitle_color', get_queried_object()) == '1' ? get_theme_mod('hero_subtitle_color', '#858585') : get_field('hero_subtitle_color_custom');
$ozark_hero_subtitle_color && $ozark_hero_subtitle_color != '#858585' ? $ozark_hero_subtitle_style[] = 'color: '. $ozark_hero_subtitle_color .'' : '';

/**
 * Type
 */
$ozark_hero_type = ozark_inherit_option('hero_type', 'hero_type', '1');
$ozark_hero_template = '';
if (get_field('hero_type') == '1') {
    $ozark_hero_template = get_theme_mod('hero_template');
} elseif (get_field('hero_type') == '3' && get_field('hero_template')) {
    $ozark_hero_template = get_field('hero_template');
}

/**
 * Output the Hero
 */
if ($ozark_hero_type == '1') {
    echo sprintf(
        '<div class="gs-page-heading-outer d-flex" %s>
            <div class="gs-page-heading-bg">
                <div class="%s" %s></div>
                %s
            </div>
            <div class="%s">
                <div class="container">%s %s</div>
            </div>
        </div>',
        $ozark_hero_custom_height ? 'style="'. implode(';', $ozark_hero_height) .'"' : '',
        implode(' ', $ozark_hero_class),
        $ozark_hero_style ? 'style="'. implode(';', $ozark_hero_style) .'"' : '',
        $ozark_hero_image_overlay == '1' ? '<div class="gs-page-heading-bg-overlay" style="'. implode(';', $ozark_hero_image_overlay_style) .'"></div>' : '',
        implode(' ', $ozark_hero_content_class),
        $ozark_hero_title_markup ? '<div '. ($ozark_hero_title_style ? 'style="'. implode(';', $ozark_hero_title_style) .'"' : '') . ($ozark_hero_title_class ? ' class="'. $ozark_hero_title_class .'"' : '') .'>'. $ozark_hero_title_markup .'</div>' : '',
        $ozark_hero_custom_subtitle ? '<div '. ($ozark_hero_subtitle_style ? 'style="'. implode(';', $ozark_hero_subtitle_style) .'"' : '') . ($ozark_hero_subtitle_class ? ' class="'. $ozark_hero_subtitle_class .'"' : '') .'>'. $ozark_hero_custom_subtitle .'</div>' : ''
    );
} elseif ($ozark_hero_type == '2' && $ozark_hero_template) {
    echo ozark_get_custom_template($ozark_hero_template);
}