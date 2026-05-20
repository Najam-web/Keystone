<?php
/**
 * Posts > Content Options > Functionality
 */

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

$this->add_control(
	'posts_layout',
	[
		'label' => esc_html__('Layout', 'ozark-plugin'),
		'description' => esc_html__('Select the layout of posts.', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::SELECT,
		'options' => [
			'isotope' => esc_html__('Isotope', 'ozark-plugin'),
			'carousel' => esc_html__('Carousel', 'ozark-plugin')
		],
		'default' => 'isotope'
	]
);

$this->add_control(
	'posts_layout_type',
	[
		'label' => esc_html__('Layout Type', 'ozark-plugin'),
		'description' => esc_html__('Select the layout type of isotope.', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::SELECT,
		'options' => [
			'masonry' => esc_html__('Masonry', 'ozark-plugin'),
			'metro' => esc_html__('Metro', 'ozark-plugin'),
			'fitrows' => esc_html__('FitRows', 'ozark-plugin'),
			'justified' => esc_html__('Justified', 'ozark-plugin')
		],
		'default' => 'masonry',
		'condition' => [
			'posts_layout' => 'isotope'
		]
	]
);

$this->add_control(
	'posts_layout_model',
	[
		'label' => esc_html__('Layout Model', 'ozark-plugin'),
		'description' => esc_html__('Select the layout model.', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::SELECT,
		'options' => [
			'left-image' => esc_html__('Featured Image left', 'ozark-plugin'),
			'classic-grid' => esc_html__('Grid Classic', 'ozark-plugin'),
		],
		'default' => 'left-image',
		'condition' => [
			'posts_layout_type!' => 'justified'
		]
	]
);

$this->add_control(
	'posts_hover_effect',
	[
		'label' => esc_html__('Image Hover Style', 'ozark-plugin'),
		'description' => esc_html__('Select the layout model.', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::SELECT,
		'options' => [
			'none' => esc_html__('None', 'ozark-plugin'),
			'grayscale' => esc_html__('Grayscale', 'ozark-plugin'),
			'image-clip' => esc_html__('Clip Effect', 'ozark-plugin'),
			'scale' => esc_html__('Scale', 'ozark-plugin'),
		],
		'default' => 'none',
		'condition' => [
			'posts_layout_type!' => 'justified'
		]
	]
);