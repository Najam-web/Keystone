<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
    <?php
    /**
     * Queried Object
     *
     * In case it is shop page get_queried_object won't
     * work, it needs to be changed to a custom WooCommerce
     * function wc_get_page_id.
     */
    $ozark_queried_object = class_exists('WooCommerce') && is_shop() ? wc_get_page_id('shop') : get_queried_object();

    /**
     * Redirect
     */
    if (get_field('general_redirect', $ozark_queried_object) && get_field('general_redirect_url', $ozark_queried_object)) {
	    wp_redirect(get_field('general_redirect_url', $ozark_queried_object));
	    exit;
    }

    wp_head();
    ?>
	<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-NDPB25HG');</script>
<!-- End Google Tag Manager -->
</head>
<body <?php body_class(); ?>>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NDPB25HG"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
    <?php wp_body_open(); ?>

    <?php
        /**
         * Borders
         */
        if (ozark_inherit_option('theme_borders', 'theme_borders', '2') == '1') {
            get_template_part('tpls/borders/base');
        }
    ?>

	<div class="site-content">

        <?php
        /**
         * Header Visibility
         */
        if (ozark_inherit_option('header_visibility', 'header_visibility', '1') == '2' && !is_search()) {
            add_filter('ozark_display_header', '__return_false');
        }

        /**
         * Type
         */
        $ozark_header_type = ozark_inherit_option('header_type', 'header_type', '1');
        $ozark_header_template = '';
        if (get_field('header_type', get_queried_object()) == '1') {
	        $ozark_header_template = get_theme_mod('header_template');
        } elseif (get_field('header_type', get_queried_object()) == '3' && get_field('header_template')) {
	        $ozark_header_template = get_field('header_template');
        } else {
	        $ozark_header_template = get_theme_mod('header_template');
        }

        /**
         * Sticky Type
         */
        $ozark_header_sticky_template = '';
        if (get_field('header_transparency') == '1' && $ozark_header_type == '2') {
            $ozark_header_sticky_template = get_theme_mod('header_sticky_template');
        } elseif (get_field('header_sticky_template') && $ozark_header_type == '2') {
            $ozark_header_sticky_template = get_field('header_sticky_template');
        }

        /*
        * Header Options
        *
        * Variables are attached via a custom
        * function which inherits the page values
        * incase the options is set at Inherit
        */
        $ozark_header_skin = ozark_inherit_option('header_skin', 'header_skin', '1');
        $ozark_header_position = ozark_inherit_option('header_position', 'header_position', '1');
        $ozark_header_transparency = ozark_inherit_option('header_transparency', 'header_transparency', '1');
        $ozark_header_autohide = ozark_inherit_option('header_autohide', 'header_autohide', '1');
        $ozark_header_container = ozark_inherit_option('header_container', 'header_container', '2');

        $header_wrapper_class = ['gs-site-header-holder'];
        $header_class = ['gs-site-header-default'];
        $header_sticky_template_class = ['gs-template-header', 'gs-template-header-is-sticky'];
        $header_template_class = ['gs-template-header'];

        // Skin
        ($ozark_header_skin == '2' && !is_search()) ? $header_class[] = 'gs-site-header-light' : '';

        // Position
        ($ozark_header_position == '2' && !is_search()) || is_404() ? $header_wrapper_class[] = 'header-is-absolute' : '';
        $ozark_header_position == '2' ? $header_template_class[] = 'gs-template-header--absolute' : '';

        // Transparency
        if ($ozark_header_transparency == '2') {
            $header_wrapper_class[] = 'header-is-sticky';

            // Sticky Enabled & Skin Light
            $ozark_header_skin == '2' ? $header_wrapper_class[] = 'header-sticky-scheme' : '';

            // Sticky Enabled & Position Static
            $ozark_header_position == '1' ? $header_wrapper_class[] = 'gs-site-header-default-height' : '';

            // Sticky Enabled & Autohide On
            $ozark_header_autohide == '1' ? $header_wrapper_class[] = 'gs-smart-header' : '';
            $ozark_header_autohide == '1' ? $header_sticky_template_class[] = 'gs-template-smart-header' : '';
        }

        // Container
        $ozark_header_container == '2' ? $header_class[] = 'gs-site-header-full-width' : '';

        /*
        * Modify Classes for Responsive
        *
        * Replaces classes from default to responsive
        * in wrapper and in header class
        */
        $header_responsive_wrapper_class = $header_responsive_class = [];

        $header_wrapper_class ? $header_responsive_wrapper_class = str_replace('site-header', 'mobile-header', $header_wrapper_class) : '';
        $header_class ? $header_responsive_class = str_replace('site-header', 'mobile-header', $header_class) : '';

        // Display Header Filter
        if ((apply_filters('ozark_display_header', true) && $ozark_header_type != '2') || is_search()) :
            ?>
            <div class="<?php echo esc_attr(implode(' ', $header_responsive_wrapper_class)) ?>">
                <div class="gs-site-header <?php echo esc_attr(implode(' ', $header_responsive_class)) ?>">
			        <?php get_template_part('tpls/header/menu/responsive') ?>
                </div>
            </div>

            <div class="<?php echo esc_attr(implode(' ', $header_wrapper_class)) ?>">
                <div class="gs-site-header <?php echo esc_attr(implode(' ', $header_class)) ?>">
			        <?php get_template_part('tpls/header/menu/primary') ?>
                </div>
            </div>
	        <?php

	        get_template_part('tpls/header/search/base');

	        get_template_part('tpls/header/off-canvas-sidebar/base');

	        // End of Display Header Filter
        endif;

        // Elementor
        if ($ozark_header_type == '2' && $ozark_header_template && apply_filters('ozark_display_header_template', true) && !is_search()) :
        ?>
            <div class="gs-template-header-wrapper">
		        <?php if ($ozark_header_transparency == '2' && $ozark_header_sticky_template) : ?>
                    <div class="<?php echo esc_attr(implode(' ', $header_sticky_template_class)) ?>">
				        <?php echo ozark_get_custom_template($ozark_header_sticky_template) ?>
                    </div>
		        <?php endif; ?>

                <div class="<?php echo esc_attr(implode(' ', $header_template_class)) ?>">
			        <?php echo ozark_get_custom_template($ozark_header_template) ?>
                </div>
            </div>
        <?php endif; ?>
        <div class="gs-content-wrapper">
