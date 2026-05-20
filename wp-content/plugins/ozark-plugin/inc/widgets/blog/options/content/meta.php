<?php
/**
 * Posts > Content Options > Meta
 */

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

$this->add_control(
	'posts_meta_thumbnail',
	[
		'label' => esc_html__('Thumbnail', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::SWITCHER,
		'label_on' => esc_html__('Show', 'ozark-plugin'),
		'label_off' => esc_html__('Hide', 'ozark-plugin'),
		'return_value' => 'yes',
		'default' => 'yes',
		'conditions' => [
			'relation' => 'or',
			'terms' => [
				[
					'name' => 'posts_layout_model',
					'operator' => '==',
					'value' => 'classic-grid'
				],
				[
					'name' => 'posts_layout_model',
					'operator' => '==',
					'value' => 'left-image'
				]
			]
		]
	]
);

$this->add_control(
	'posts_meta_title',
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
	'posts_meta_date',
	[
		'label' => esc_html__('Date', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::SWITCHER,
		'label_on' => esc_html__('Show', 'ozark-plugin'),
		'label_off' => esc_html__('Hide', 'ozark-plugin'),
		'return_value' => 'yes',
		'default' => 'yes',
		'conditions' => [
			'relation' => 'or',
			'terms' => [
				[
					'name' => 'posts_layout_model',
					'operator' => '==',
					'value' => 'classic-grid'
				],
				[
					'name' => 'posts_layout_model',
					'operator' => '==',
					'value' => 'left-image'
				]
			]
		]
	]
);

$this->add_control(
	'posts_meta_categories',
	[
		'label' => esc_html__('Categories', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::SWITCHER,
		'label_on' => esc_html__('Show', 'ozark-plugin'),
		'label_off' => esc_html__('Hide', 'ozark-plugin'),
		'return_value' => 'yes',
		'default' => 'yes',
	]
);

$this->add_control(
	'posts_meta_tags',
	[
		'label' => esc_html__('Tags', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::SWITCHER,
		'label_on' => esc_html__('Show', 'ozark-plugin'),
		'label_off' => esc_html__('Hide', 'ozark-plugin'),
		'return_value' => 'yes',
		'default' => 'yes',
		'conditions' => [
			'relation' => 'or',
			'terms' => [
				[
					'name' => 'posts_layout_model',
					'operator' => '==',
					'value' => 'classic-grid'
				],
				[
					'name' => 'posts_layout_model',
					'operator' => '==',
					'value' => 'left-image'
				]
			]
		]
	]
);

$this->add_control(
	'posts_meta_excerpt',
	[
		'label' => esc_html__('Excerpt', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::SWITCHER,
		'label_on' => esc_html__('Show', 'ozark-plugin'),
		'label_off' => esc_html__('Hide', 'ozark-plugin'),
		'return_value' => 'yes',
		'default' => 'yes',
		'conditions' => [
			'relation' => 'or',
			'terms' => [
				[
					'name' => 'posts_layout_model',
					'operator' => '==',
					'value' => 'classic-grid'
				],
				[
					'name' => 'posts_layout_model',
					'operator' => '==',
					'value' => 'left-image'
				]
			]
		]
	]
);

$this->add_control(
	'posts_meta_author',
	[
		'label' => esc_html__('Author', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::SWITCHER,
		'label_on' => esc_html__('Show', 'ozark-plugin'),
		'label_off' => esc_html__('Hide', 'ozark-plugin'),
		'return_value' => 'yes',
		'default' => 'yes',
	]
);