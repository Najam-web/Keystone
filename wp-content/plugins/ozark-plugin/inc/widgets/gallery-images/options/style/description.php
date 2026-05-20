<?php
/**
 * Gallery Images > Style Options > Description
 */

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

$this->add_control(
	'gallery_images_style_description_color',
	[
		'label' => esc_html__('Color', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::COLOR,
		'selectors' => [
			'{{WRAPPER}} .gs-gallery-images .gs-gallery-item .gallery-item-description' => 'color: {{VALUE}}'
		]
	]
);

$this->add_group_control(
	\Elementor\Group_Control_Typography::get_type(),
	[
		'name' => 'gallery_images_style_description_typography',
		'label' => esc_html__('Typography', 'ozark-plugin'),
		'selector' =>'{{WRAPPER}} .gs-gallery-images .gs-gallery-item .gallery-item-description'
	]
);

$this->add_group_control(
	\Elementor\Group_Control_Text_Shadow::get_type(),
	[
		'name' => 'gallery_images_style_description_shadow',
		'label' => esc_html__('Text Shadow', 'ozark-plugin'),
		'selector' =>'{{WRAPPER}} .gs-gallery-images .gs-gallery-item .gallery-item-description'
	]
);

$this->add_control(
	'gallery_images_style_description_alignment',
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
		'selectors' => [
			'{{WRAPPER}} .gs-gallery-images .gs-gallery-item .gallery-item-description' => 'text-align: {{VALUE}}',
		]
	]
);