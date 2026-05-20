<?php
/**
 * Gallery Images > Style Options > Filters
 */

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

$this->add_control(
	'gallery_images_style_filters_color',
	[
		'label' => esc_html__('Color', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::COLOR,
		'selectors' => [
			'{{WRAPPER}} .gs-filters ul li a' => 'color: {{VALUE}}',
		]
	]
);

$this->add_control(
	'gallery_images_style_filters_hover_color',
	[
		'label' => esc_html__('Hover & Active', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::COLOR,
		'selectors' => [
			'{{WRAPPER}} .gs-filters ul li.active a' => 'color: {{VALUE}}',
			'{{WRAPPER}} .gs-filters ul li:hover a' => 'color: {{VALUE}}'
		]
	]
);

$this->add_group_control(
	\Elementor\Group_Control_Typography::get_type(),
	[
		'name' => 'gallery_images_style_filters_typography',
		'label' => esc_html__('Typography', 'ozark-plugin'),
		'selector' => '{{WRAPPER}} .gs-filters ul li a'
	]
);

$this->add_group_control(
	\Elementor\Group_Control_Text_Shadow::get_type(),
	[
		'name' => 'gallery_images_style_filters_shadow',
		'label' => esc_html__('Text Shadow', 'ozark-plugin'),
		'selector' => '{{WRAPPER}} .gs-filters ul li a'
	]
);

$this->add_responsive_control(
	'gallery_images_style_filters_spacing',
	[
		'label' => esc_html__('Spacing', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::SLIDER,
		'size_units' => ['vw', 'px', '%'],
		'selectors' => [
			'{{WRAPPER}} .gs-filters ul li' => 'margin-left: {{SIZE}}{{UNIT}};',
		],
	]
);

$this->add_control(
	'gallery_images_style_filters_alignment',
	[
		'label' => esc_html__('Alignment', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::CHOOSE,
		'options' => [
			'left' => [
				'title' => esc_html__('Left', 'ozark-plugin'),
				'icon' => 'fa fa-align-left',
			],
			'center' => [
				'title' => esc_html__('Center', 'ozark-plugin'),
				'icon' => 'fa fa-align-center',
			],
			'right' => [
				'title' => esc_html__('Right', 'ozark-plugin'),
				'icon' => 'fa fa-align-right',
			],
		],
		'default' => 'left'
	]
);