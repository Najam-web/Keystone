<?php
/**
 * Style Options
 */

// Create Panel and Sections
Kirki::add_section('style_options', array(
	'title'          => esc_html__('Style', 'ozark-plugin'),
	'priority'    => 8
));

// Settings
Kirki::add_field('grada_kirki', array(
	'type'        => 'custom',
	'settings'    => 'style_options_message',
	'section'     => 'style_options',
	'default'     => '<h1>' . esc_html__('General', 'ozark-plugin') . '</h1><hr>'
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'color',
	'settings'    => 'style_bg_color',
	'label'       => esc_html__('Background Color', 'ozark-plugin'),
	'description' => esc_html__('Change the background color of theme.', 'ozark-plugin'),
	'section'     => 'style_options',
	'default'     => '#FFFFFF',
));

Kirki::add_field('grada_kirki', array(
	'type'        => 'color',
	'settings'    => 'style_main_color',
	'label'       => esc_html__('Main Color', 'ozark-plugin'),
	'description' => esc_html__('Change the color of all main elements.', 'ozark-plugin'),
	'section'     => 'style_options',
	'default'     => '#050505',
));

Kirki::add_field('grada_kirki', array(
	'type'        => 'color',
	'settings'    => 'style_headings_color',
	'label'       => esc_html__('Headings Color', 'ozark-plugin'),
	'description' => esc_html__('Change the color of all headings.', 'ozark-plugin'),
	'section'     => 'style_options',
	'default'     => '#050505',
));

Kirki::add_field('grada_kirki', array(
	'type'        => 'color',
	'settings'    => 'style_paragraphs_color',
	'label'       => esc_html__('Paragraphs Color', 'ozark-plugin'),
	'description' => esc_html__('Change the color of all paragraphs.', 'ozark-plugin'),
	'section'     => 'style_options',
	'default'     => '#333',
));

Kirki::add_field('grada_kirki', array(
	'type'        => 'color',
	'settings'    => 'style_border_color',
	'label'       => esc_html__('Border Color', 'ozark-plugin'),
	'description' => esc_html__('Change the color of the thin borders.', 'ozark-plugin'),
	'section'     => 'style_options',
	'default'     => '#e5e5e5',
));

Kirki::add_field('grada_kirki', array(
	'type'        => 'color',
	'settings'    => 'style_pattern_color',
	'label'       => esc_html__('Pattern Color', 'ozark-plugin'),
	'description' => esc_html__('Change the color of the patterns.', 'ozark-plugin'),
	'section'     => 'style_options',
	'default'     => '#f8f5f4',
));