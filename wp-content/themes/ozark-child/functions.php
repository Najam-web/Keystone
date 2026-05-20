<?php

add_action('wp_enqueue_scripts', 'ozark_child_theme_styles', PHP_INT_MAX);
function ozark_child_theme_styles() {
	wp_enqueue_style('parent-style', get_template_directory_uri(). '/style.css');
	wp_enqueue_style('child-style', get_stylesheet_uri(), array( 'parent-style') );
}

function show_terms_popup_on_homepage() {
    if ( is_front_page() ) {
        echo do_shortcode('[wpterms id="2424"]'); // Replace 123 with your popup ID
    }
}
add_action('wp_footer', 'show_terms_popup_on_homepage');


function keystone_schedule_form() {
    return do_shortcode('[contact-form-7 id="dbeb146" title="schedule"]');
}
add_shortcode('keystone_schedule', 'keystone_schedule_form');