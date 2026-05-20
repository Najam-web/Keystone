<?php
/**
 * Posts > Style Options > Post Box
 */

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

$this->add_responsive_control(
	'posts_style_post_box_padding',
	[
		'label' => esc_html__('Padding', 'ozark-plugin'),
		'type' => Controls_Manager::DIMENSIONS,
		'size_units' => ['px', 'em', '%'],
		'devices' => ['desktop', 'tablet', 'mobile'],
		'selectors' => [
			'{{WRAPPER}} .gs-blog-wrapper .gs-blog-post' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
		],
		'conditions' => [
			'terms' => [
				[
					'name' => 'posts_layout_model',
					'operator' => '!=',
					'value' => 'meta-overlay',
				]
			]
		],
	]
);

$this->add_group_control(
	\Elementor\Group_Control_Background::get_type(),
	[
		'name' => 'posts_style_post_box_background',
		'label' => esc_html__('Background', 'ozark-plugin'),
		'types' => ['classic', 'gradient'],
		'separator' => 'before',
		'selector' => '{{WRAPPER}} .gs-blog-wrapper .gs-blog-post',
		'conditions' => [
			'terms' => [
				[
					'name' => 'posts_layout_model',
					'operator' => '!=',
					'value' => 'meta-overlay',
				]
			]
		],
	]
);

$this->add_control(
	'posts_style_post_box_border_type',
	[
		'label' => esc_html__('Border Type', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::SELECT,
		'options' => [
			'none' => esc_html__('None', 'ozark-plugin'),
			'solid' => esc_html__('Solid', 'ozark-plugin'),
			'double' => esc_html__('Double', 'ozark-plugin'),
			'dotted' => esc_html__('Dotted', 'ozark-plugin'),
			'dashed' => esc_html__('Dashed', 'ozark-plugin'),
			'groove' => esc_html__('Groove', 'ozark-plugin')
		],
		'default' => 'solid',
		'separator' => 'before',
		'selectors' => [
			'{{WRAPPER}} .gs-blog-wrapper .gs-blog-post' => 'border-style: {{VALUE}}'
		],
	]
);

$this->add_control(
	'posts_style_post_box_border_width',
	[
		'label' => esc_html__('Border Width', 'ozark-plugin'),
		'type' => Controls_Manager::DIMENSIONS,
		'conditions' => [
			'terms' => [
				[
					'name' => 'posts_style_post_box_border_type',
					'operator' => '!=',
					'value' => 'none',
				]
			]
		],
		'selectors' => [
			'{{WRAPPER}} .gs-blog-wrapper .gs-blog-post' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}'
		],
	]
);

$this->add_control(
	'posts_style_post_box_border_color',
	[
		'label' => esc_html__('Border Color', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::COLOR,
		'conditions' => [
			'terms' => [
				[
					'name' => 'posts_style_post_box_border_type',
					'operator' => '!=',
					'value' => 'none',
				]
			]
		],
		'selectors' => [
			'{{WRAPPER}} .gs-blog-wrapper .gs-blog-post' => 'border-color: {{VALUE}}'
		],
	]
);

$this->add_control(
	'posts_style_post_box_border_radius',
	[
		'label' => esc_html__('Border Radius', 'ozark-plugin'),
		'type' => Controls_Manager::DIMENSIONS,
		'selectors' => [
			'{{WRAPPER}} .gs-blog-wrapper .gs-blog-post' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
		],
	]
);

$this->add_group_control(
	\Elementor\Group_Control_Box_Shadow::get_type(),
	[
		'name' => 'posts_style_post_box_box_shadow',
		'label' => esc_html__('Box Shadow', 'ozark-plugin'),
		'selector' => '{{WRAPPER}} .gs-blog-wrapper .gs-blog-post',
	]
);