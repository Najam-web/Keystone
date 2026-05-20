<?php
/**
 * Gallery Images > Style Options > Hover
 */

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

$this->add_control(
	'gallery_images_hover_visibility',
	[
		'label' => esc_html__('Visibility', 'ozark-plugin'),
		'description' => esc_html__('Select the visibility of the hover.', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::SELECT,
		'options' => [
			'show'	=> esc_html__('Show', 'ozark-plugin'),
			'hide'	=> esc_html__('Hide', 'ozark-plugin')
		],
		'default' => 'show',
	]
);


$this->add_control(
	'gallery_images_style_hover_active',
	[
		'label' => esc_html__('Active Hover', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::SWITCHER,
		'label_on' => esc_html__('On', 'ozark-plugin'),
		'label_off' => esc_html__('Off', 'ozark-plugin'),
		'return_value' => 'yes',
		'default' => 'no',
	]
);

$this->add_group_control(
	\Elementor\Group_Control_Background::get_type(),
	[
		'name' => 'gallery_images_style_hover_background_type',
		'label' => esc_html__('Background', 'ozark-plugin'),
		'types' => ['classic', 'gradient'],
		'selector' => '{{WRAPPER}} .gs-gallery-item .gallery-item-inner .gallery-item-thumbnail-holder .gallery-item_overlay_bg',
		'separator' => 'before'
	]
);

$this->add_control(
	'gallery_images_style_hover_content_vertical_alignment',
	[
		'label' => esc_html__('Content Vertical Alignment', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::CHOOSE,
		'options' => [
			'start' => [
				'title' => esc_html__('Top', 'ozark-plugin'),
				'icon' => 'eicon-v-align-top'
			],
			'center' => [
				'title' => esc_html__('Middle', 'ozark-plugin'),
				'icon' => 'eicon-v-align-middle'
			],
			'end' => [
				'title' => esc_html__('Bottom', 'ozark-plugin'),
				'icon' => 'eicon-v-align-bottom'
			]
		],
		'separator' => 'before',
		'conditions' => [
			'terms' => [
				[
					'name' => 'gallery_images_layout_model',
					'operator' => '!=',
					'value' => 'info-bottom'
				],
			]
		],
	]
);