<?php
/**
 * Portfolio Options
 */

// Create Panel and Sections
Kirki::add_panel('portfolio_options', array(
	'title'       => esc_attr__('Portfolio', 'ozark-plugin'),
	'priority'    => 4
));
Kirki::add_section('portfolio_functionality_options', array(
	'title'       => esc_attr__('Functionality', 'ozark-plugin'),
	'panel'		  => 'portfolio_options',
	'priority'    => 1
));
Kirki::add_section('portfolio_item_options', array(
	'title'       => esc_attr__('Portfolio Item', 'ozark-plugin'),
	'panel'		  => 'portfolio_options',
	'priority'    => 2
));

Kirki::add_field('grada_kirki', array(
	'type'        => 'text',
	'settings'    => 'portfolio_prefix',
	'label'       => esc_html__('Prefix', 'ozark-plugin'),
	'description' => __('Change the portfolio prefix before the post, e.g. <br /> https://gradastudio.com/<b>portfolio</b>/portfolio-1#.<br /> <small>Note: The default prefix is portfolio. Do not forget to click save changes on the the permalinks after.</small>', 'ozark-plugin'),
	'section'     => 'portfolio_functionality_options'
));

/**
 * Portfolio Item Settings
 */
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'portfolio_item_share',
	'label'       => esc_html__('Share', 'ozark-plugin'),
	'description' => __('Select the visibility of share icons. <br /><small>Note: Make sure to install and activate the GradaStudio Share plugin.</small>', 'ozark-plugin'),
	'section'     => 'portfolio_item_options',
	'default'     => '2',
	'choices'     => array(
		'1' => esc_attr__('Show', 'ozark-plugin'),
		'2' => esc_attr__('Hide', 'ozark-plugin')
	),
));


// Navigation
Kirki::add_field('grada_kirki', array(
	'type'        => 'custom',
	'settings'    => 'portfolio_item_navigation_message',
	'section'     => 'portfolio_item_options',
	'default'     => '<h1>' . esc_html__('Navigation', 'ozark-plugin') . '</h1><hr>'
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'portfolio_item_navigation_visibility',
	'label'       => esc_html__('Visibility', 'ozark-plugin'),
	'description' => __('Show or hide the navigation on portfolio item.', 'ozark-plugin'),
	'section'     => 'portfolio_item_options',
	'default'     => '1',
	'choices'     => array(
		'1' => esc_attr__('Show', 'ozark-plugin'),
		'2' => esc_attr__('Hide', 'ozark-plugin')
	),
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'portfolio_item_navigation_category',
	'label'       => esc_html__('Category', 'ozark-plugin'),
	'description' => __('Enable if you want the posts to be navigated only in the same category.', 'ozark-plugin'),
	'section'     => 'portfolio_item_options',
	'default'     => '2',
	'choices'     => array(
		'1' => esc_attr__('Enable', 'ozark-plugin'),
		'2' => esc_attr__('Disable', 'ozark-plugin')
	),
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'portfolio_item_navigation_back_url',
	'label'       => esc_html__('Back URL', 'ozark-plugin'),
	'description' => __('Add an url which will be displayed on the center and will send you to portfolio.', 'ozark-plugin'),
	'section'     => 'portfolio_item_options',
	'default'     => '2',
	'choices'     => array(
		'1' => esc_attr__('Show', 'ozark-plugin'),
		'2' => esc_attr__('Hide', 'ozark-plugin')
	),
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'text',
	'settings'    => 'portfolio_item_navigation_back_url_link',
	'label'       => esc_html__('Link', 'ozark-plugin'),
	'description' => __('Change the link of the text.', 'ozark-plugin'),
	'section'     => 'portfolio_item_options',
	'active_callback' => array(
		array(
			'setting'  => 'portfolio_item_navigation_back_url',
			'operator' => '==',
			'value'    => '1'
		),
	)
));

// Gallery
Kirki::add_field('grada_kirki', array(
	'type'        => 'custom',
	'settings'    => 'portfolio_item_gallery_message',
	'section'     => 'portfolio_item_options',
	'default'     => '<h1>' . esc_html__('Gallery', 'ozark-plugin') . '</h1><hr>'
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'portfolio_item_gallery_columns',
	'label'       => esc_html__('Columns', 'ozark-plugin'),
	'description' => __('Select the columns of gallery.', 'ozark-plugin'),
	'section'     => 'portfolio_item_options',
	'default'     => '1',
	'choices'     => array(
		'1' => esc_attr__('1 Column', 'ozark-plugin'),
		'2' => esc_attr__('2 Columns', 'ozark-plugin'),
		'3' => esc_attr__('3 Columns', 'ozark-plugin'),
		'4' => esc_attr__('4 Columns', 'ozark-plugin')
	),
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'portfolio_item_gallery_animation',
	'label'       => esc_html__('Animation', 'ozark-plugin'),
	'description' => __('Select initial loading animation for gallery.', 'ozark-plugin'),
	'section'     => 'portfolio_item_options',
	'default'     => '2',
	'choices'     => array(
		'1' => esc_attr__('None', 'ozark-plugin'),
		'2' => esc_attr__('Fade In', 'ozark-plugin'),
		'3' => esc_attr__('Fade In Up', 'ozark-plugin'),
		'4' => esc_attr__('Fade In (with delay)', 'ozark-plugin'),
		'5' => esc_attr__('Fade In Up (with delay)', 'ozark-plugin')
	),
));