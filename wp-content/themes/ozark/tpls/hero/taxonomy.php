<?php 
/**
 * Taxonomy Hero
 * 
 * It is called on each taxonomy,
 * the options can be set from customizer
 * or in each taxonomy individually.
 */
$ozark_hero_class = ['gs-page-heading-bg-img'];
$ozark_hero_content_class = ['gs-page-heading-inner', 'align-self-center'];
$ozark_hero_style = $ozark_hero_height = $ozark_hero_title_style = $ozark_hero_subtitle_style = [];

/**
 * Queried Object
 */
 if (class_exists('WooCommerce') && is_shop()) {
    $queried_object = wc_get_page_id('shop');
} else if (is_tax() && isset(get_queried_object()->term_id)) {
    $queried_object = 'term_' . get_queried_object()->term_id;
} else {
    $queried_object = get_queried_object();
}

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
if (get_field('hero_height', $queried_object) == '2' && get_field('hero_custom_height', $queried_object)) {
    $ozark_hero_custom_height = get_field('hero_custom_height', $queried_object);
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

// Increase the number for 1, because the taxonomies doesn't have the option use the post/page featured image
if (get_field('hero_image', $queried_object) > 1 && class_exists('WooCommerce') && !is_shop()) {
    $ozark_hero_image++;
}

if (class_exists('WooCommerce') && is_shop()) {
    $ozark_hero_custom_image = get_field('hero_image', $queried_object) == '3' ? get_field('hero_custom_image', $queried_object) : get_theme_mod('hero_custom_image');
} else {
    $ozark_hero_custom_image = get_field('hero_image', $queried_object) == '2' ? get_field('hero_custom_image', $queried_object) : get_theme_mod('hero_custom_image');
}
 
if ($ozark_hero_image == '2' && $ozark_hero_custom_image) {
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
    case '2':
        $ozark_hero_style[] = 'background-repeat: repeat-all';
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
$ozark_hero_image_overlay_opacity = (get_field('hero_image_overlay', $queried_object) == '2') ? get_field('hero_image_overlay_opacity', $queried_object) : get_theme_mod('hero_image_overlay_opacity');
$ozark_hero_image_overlay_color = (get_field('hero_image_overlay', $queried_object) == '2') ? get_field('hero_image_overlay_color', $queried_object) : get_theme_mod('hero_image_overlay_color');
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
$ozark_hero_custom_title = (get_field('hero_title', $queried_object) == '3') ? get_field('hero_custom_title', $queried_object) : get_theme_mod('hero_custom_title');
$ozark_hero_title_markup = '';
$ozark_hero_title_class = 'gs-page-heading-title';

if (class_exists('WooCommerce') && is_shop()) {
    $ozark_hero_title_markup = woocommerce_page_title(false);
} elseif (is_date()) {
    $ozark_hero_title_markup = get_the_date();
} elseif (is_author()) {
    $ozark_hero_title_markup = get_the_author();
} elseif ($ozark_hero_title == '1') {
    $ozark_hero_title_markup = single_term_title('', false);
} elseif ($ozark_hero_title == '2' && $ozark_hero_custom_title) {
    $ozark_hero_title_markup = $ozark_hero_custom_title;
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
$ozark_hero_title_color = get_field('hero_title_color', $queried_object) == '1' ? get_theme_mod('hero_title_color', '#232931') : get_field('hero_title_color_custom', $queried_object);
$ozark_hero_title_color && $ozark_hero_title_color != '#232931' ? $ozark_hero_title_style[] = 'color: '. $ozark_hero_title_color .'' : '';

/**
 * Subtitle
 */
$ozark_hero_subtitle_class = 'gs-page-heading-description';

if (get_field('hero_subtitle', $queried_object) == '1') {
    $ozark_hero_custom_subtitle = get_theme_mod('hero_subtitle');
} else {
    $ozark_hero_custom_subtitle = get_field('hero_custom_subtitle', $queried_object);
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
$ozark_hero_subtitle_color = get_field('hero_subtitle_color', $queried_object) == '1' ? get_theme_mod('hero_subtitle_color', '#858585') : get_field('hero_subtitle_color_custom', $queried_object);
$ozark_hero_subtitle_color && $ozark_hero_subtitle_color != '#858585' ? $ozark_hero_subtitle_style[] = 'color: '. $ozark_hero_subtitle_color .'' : '';

/**
 * Output the Hero
 */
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