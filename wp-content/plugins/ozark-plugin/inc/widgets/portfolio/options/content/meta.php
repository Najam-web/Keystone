<?php
/**
 * Portfolio > Content Options > Meta
 */

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

$this->add_control(
	'portfolio_meta_thumbnail',
	[
		'label' => esc_html__('Thumbnail', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::SWITCHER,
		'label_on' => esc_html__('Show', 'ozark-plugin'),
		'label_off' => esc_html__('Hide', 'ozark-plugin'),
		'return_value' => 'yes',
		'default' => 'yes',
		'condition' => [
			'portfolio_layout_model' => ['left-image', 'classic-grid'],
		]
	]
);

$this->add_control(
	'portfolio_meta_title',
	[
		'label' => esc_html__('Title', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::SWITCHER,
		'label_on' => esc_html__('Show', 'ozark-plugin'),
		'label_off' => esc_html__('Hide', 'ozark-plugin'),
		'return_value' => 'yes',
		'default' => 'yes',
	]
);

$this->add_control(
	'portfolio_meta_categories',
	[
		'label' => esc_html__('Categories', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::SWITCHER,
		'label_on' => esc_html__('Show', 'ozark-plugin'),
		'label_off' => esc_html__('Hide', 'ozark-plugin'),
		'return_value' => 'yes',
		'default' => 'yes',
	]
);