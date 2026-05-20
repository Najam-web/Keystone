<?php
/**
 * Portfolio > Style Options > Title
 */

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

$this->add_control(
	'portfolio_style_category_color',
	[
		'label' => esc_html__('Color', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::COLOR,
		'selectors' => [
			'{{WRAPPER}} .gs-portfolio-list .gs-portfolio-item .entry-meta-categories a' => 'color: {{VALUE}} !important'
		]
	]
);

$this->add_group_control(
	\Elementor\Group_Control_Typography::get_type(),
	[
		'name' => 'portfolio_style_category_typography',
		'label' => esc_html__('Typography', 'ozark-plugin'),
		'selector' => '{{WRAPPER}} .gs-portfolio-list .gs-portfolio-item .entry-meta-categories a',
	]
);

$this->add_group_control(
	\Elementor\Group_Control_Text_Shadow::get_type(),
	[
		'name' => 'portfolio_style_category_shadow',
		'label' => esc_html__('Text Shadow', 'ozark-plugin'),
		'selector' =>'
        {{WRAPPER}} .gs-portfolio-list .gs-portfolio-item .entry-meta-categories a',
	]
);

$this->add_control(
	'portfolio_style_category_alignment',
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
			'{{WRAPPER}} .gs-portfolio-list .gs-portfolio-item .entry-details-meta' => 'text-align: {{VALUE}}'
		]
	]
);