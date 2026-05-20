<?php
/**
 * Gallery Images > Style Options > Subtitle
 */

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

$this->add_control(
	'gallery_images_style_subtitle_color',
	[
		'label' => esc_html__('Color', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::COLOR,
		'selectors' => [
			'{{WRAPPER}} .gs-gallery-images .gs-gallery-item .gallery-item-subtitle span' => 'color: {{VALUE}} !important'
		]
	]
);

$this->add_group_control(
	\Elementor\Group_Control_Typography::get_type(),
	[
		'name' => 'gallery_images_style_subtitle_typography',
		'label' => esc_html__('Typography', 'ozark-plugin'),
		'selector' => '{{WRAPPER}} .gs-gallery-images .gs-gallery-item .gallery-item-subtitle span'
	]
);

$this->add_group_control(
	\Elementor\Group_Control_Text_Shadow::get_type(),
	[
		'name' => 'gallery_images_style_subtitle_shadow',
		'label' => esc_html__('Text Shadow', 'ozark-plugin'),
		'selector' => '{{WRAPPER}} .gs-gallery-images .gs-gallery-item .gallery-item-subtitle span'
	]
);

$this->add_control(
	'gallery_images_style_subtitle_alignment',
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
		'separator' => 'before',
		'selectors' => [
			'{{WRAPPER}} .gs-gallery-images .gs-gallery-item .gallery-item-subtitle' => 'text-align: {{VALUE}}'
		]
	]
);