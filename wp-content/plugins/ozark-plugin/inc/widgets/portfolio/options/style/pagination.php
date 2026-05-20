<?php
/**
 * Posts > Style Options > Pagination
 */

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

$this->add_group_control(
	\Elementor\Group_Control_Typography::get_type(),
	[
		'name' => 'portfolio_style_pagination_typography',
		'label' => esc_html__('Typography', 'ozark-plugin'),
		'selector' => '{{WRAPPER}} .show-more-pagination > a, {{WRAPPER}} .gs-pagination ul.gs-pages-list li a'
	]
);

$this->start_controls_tabs(
	'portfolio_style_pagination_button'
);

$this->start_controls_tab(
	'portfolio_style_pagination_normal_tab',
	[
		'label' => esc_html__('Normal', 'ozark-plugin')
	]
);

$this->add_control(
	'portfolio_style_pagination_color',
	[
		'label' => esc_html__('Color', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::COLOR,
		'selectors' => [
			'{{WRAPPER}} .show-more-pagination > a' => 'color: {{VALUE}} !important',
			'{{WRAPPER}} .gs-pagination ul.gs-pages-list li a' => 'color: {{VALUE}} !important',
		]
	]
);

$this->add_control(
	'portfolio_style_pagination_background_color',
	[
		'label' => esc_html__('Background Color', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::COLOR,
		'selectors' => [
			'{{WRAPPER}} .show-more-pagination > a' => 'background-color: {{VALUE}}',
			'{{WRAPPER}} .gs-pagination ul.gs-pages-list li a' => 'background-color: {{VALUE}}',
		]
	]
);

$this->end_controls_tab();

$this->start_controls_tab(
	'portfolio_style_pagination_hover_tab',
	[
		'label' => esc_html__('Hover', 'ozark-plugin')
	]
);

$this->add_control(
	'portfolio_style_pagination_color_hover',
	[
		'label' => esc_html__('Color', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::COLOR,
		'selectors' => [
			'{{WRAPPER}} .show-more-pagination > a:hover' => 'color: {{VALUE}} !important',
			'{{WRAPPER}} .gs-pagination ul.gs-pages-list li a:hover' => 'color: {{VALUE}}',
			'{{WRAPPER}} .gs-pagination ul.gs-pages-list li.active a' => 'color: {{VALUE}} !important'
		]
	]
);

$this->add_control(
	'portfolio_style_pagination_background_color_hover',
	[
		'label' => esc_html__('Background Color', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::COLOR,
		'selectors' => [
			'{{WRAPPER}} .show-more-pagination > a:hover' => 'background-color: {{VALUE}}',
			'{{WRAPPER}} .gs-pagination ul.gs-pages-list li a:hover' => 'background-color: {{VALUE}}',
			'{{WRAPPER}} .gs-pagination ul.gs-pages-list li.active a' => 'background-color: {{VALUE}} !important',
		]
	]
);

$this->add_control(
	'portfolio_style_pagination_hover_animation',
	[
		'label' => esc_html__('Hover Animation', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::HOVER_ANIMATION,
		'condition' => [
			'portfolio_pagination_style' => 'show-more'
		]
	]
);

$this->end_controls_tab();

$this->end_controls_tabs();

$this->add_control(
	'portfolio_style_pagination_border_type',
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
		'default' => 'none',
		'separator' => 'before',
		'condition' => [
			'portfolio_pagination_style' => 'show-more'
		],
		'selectors' => [
			'{{WRAPPER}} .show-more-pagination > a' => 'border-style: {{VALUE}}',
		],
	]
);

$this->add_control(
	'portfolio_style_pagination_border_width',
	[
		'label' => esc_html__('Border Width', 'ozark-plugin'),
		'type' => Controls_Manager::DIMENSIONS,
		'conditions' => [
			'terms' => [
				[
					'name' => 'portfolio_style_pagination_border_type',
					'operator' => '!=',
					'value' => 'none',
				],
				[
					'name' => 'portfolio_pagination_style',
					'operator' => '==',
					'value' => 'show-more',
				]
			]
		],
		'selectors' => [
			'{{WRAPPER}} .show-more-pagination > a' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
		],
	]
);

$this->add_control(
	'portfolio_style_pagination_border_color',
	[
		'label' => esc_html__('Border Color', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::COLOR,
		'conditions' => [
			'terms' => [
				[
					'name' => 'portfolio_style_pagination_border_type',
					'operator' => '!=',
					'value' => 'none',
				],
				[
					'name' => 'portfolio_pagination_style',
					'operator' => '==',
					'value' => 'show-more',
				],
			]
		],
		'selectors' => [
			'{{WRAPPER}} .show-more-pagination > a' => 'border-color: {{VALUE}}',
		],
	]
);

$this->add_control(
	'portfolio_style_pagination_border_radius',
	[
		'label' => esc_html__('Border Radius', 'ozark-plugin'),
		'type' => Controls_Manager::DIMENSIONS,
		'conditions' => [
			'terms' => [
				[
					'name' => 'portfolio_pagination_style',
					'operator' => '==',
					'value' => 'show-more',
				],
			]
		],
		'selectors' => [
			'{{WRAPPER}} .show-more-pagination > a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
		],
	]
);

$this->add_responsive_control(
	'portfolio_style_pagination_margin',
	[
		'label' => esc_html__('Margin', 'ozark-plugin'),
		'type' => Controls_Manager::DIMENSIONS,
		'size_units' => ['px', '%', 'em'],
		'selectors' => [
			'{{WRAPPER}} .show-more-pagination > a' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
			'{{WRAPPER}} .gs-pagination' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
		],
		'separator' => 'before'
	]
);

$this->add_responsive_control(
	'portfolio_style_pagination_padding',
	[
		'label' => esc_html__('Padding', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::DIMENSIONS,
		'size_units' => ['px', 'em', '%'],
		'selectors' => [
			'{{WRAPPER}} .show-more-pagination > a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
		],
		'condition' => [
			'portfolio_pagination_style' => 'show-more'
		]
	]
);

$this->add_control(
	'portfolio_style_pagination_alignment',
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
		'default' => 'center',
		'condition' => [
			'portfolio_pagination_style' => 'show-more'
		],
	]
);