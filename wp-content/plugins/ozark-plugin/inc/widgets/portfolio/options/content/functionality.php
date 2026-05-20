<?php
/**
 * Portfolio > Content Options > Functionality
 */

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

$this->add_control(
	'portfolio_layout',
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
	'portfolio_layout_type',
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
			'portfolio_layout' => 'isotope'
		]
	]
);

$this->add_control(
	'portfolio_layout_model',
	[
		'label' => esc_html__('Layout Model', 'ozark-plugin'),
		'description' => esc_html__('Select the layout model.', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::SELECT,
		'options' => [
			'classic-grid' => esc_html__('Grid Classic', 'ozark-plugin'),
			'meta-overlay' => esc_html__('Meta Overlay', 'ozark-plugin'),
			'list' => esc_html__('List Image Switch', 'ozark-plugin'),
		],
		'default' => 'classic-grid',
		'condition' => [
			'portfolio_layout_type!' => 'justified'
		]
	]
);