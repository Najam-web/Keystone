<?php
/**
 * Portfolio > Style Options > Entry Details
 */

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

$this->add_responsive_control(
	'portfolio_style_entry_details_margin',
	[
		'label' => esc_html__('Margin', 'ozark-plugin'),
		'type' => Controls_Manager::DIMENSIONS,
		'size_units' => ['px', '%'],
		'devices' => ['desktop', 'tablet', 'mobile'],
		'selectors' => [
			'{{WRAPPER}} .gs-portfolio-list .gs-portfolio-item--classic-grid .entry-details__inner' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
			'{{WRAPPER}} .gs-portfolio-list .gs-portfolio-item--meta-overlay .entry-overlay-wrapper .entry-details__inner' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
		]
	]
);

$this->add_responsive_control(
	'portfolio_style_entry_details_padding',
	[
		'label' => esc_html__('Padding', 'ozark-plugin'),
		'type' => Controls_Manager::DIMENSIONS,
		'size_units' => ['px', 'em', '%'],
		'devices' => ['desktop', 'tablet', 'mobile'],
		'selectors' => [
			'{{WRAPPER}} .gs-portfolio-list .gs-portfolio-item--classic-grid .entry-details__inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
			'{{WRAPPER}} .gs-portfolio-list .gs-portfolio-item--meta-overlay .entry-overlay-wrapper .entry-details__inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
		],
	]
);

$this->add_control(
	'portfolio_style_entry_details_spacing',
	[
		'label' => esc_html__('Spacing', 'ozark-plugin'),
		'type' => Controls_Manager::DIMENSIONS,
		'size_units' => ['px', 'em', '%'],
		'devices' => ['desktop', 'tablet', 'mobile'],
		'selectors' => [
			'{{WRAPPER}} .gs-portfolio-list .gs-portfolio-item--meta-overlay .entry-overlay-wrapper .entry-details' => 'top: {{TOP}}{{UNIT}}; right: {{RIGHT}}{{UNIT}}; bottom: {{BOTTOM}}{{UNIT}}; left: {{LEFT}}{{UNIT}}',
		],
		'conditions' => [
			'terms' => [
				[
					'name' => 'portfolio_layout_model',
					'operator' => '==',
					'value' => 'meta-overlay',
				]
			]
		],
	]
);

$this->add_control(
	'portfolio_style_entry_details_border_type',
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
		'selectors' => [
			'{{WRAPPER}} .gs-portfolio-item--meta-overlay .entry-overlay-wrapper .entry-details__inner' => 'border-style: {{VALUE}}',
			'{{WRAPPER}} .gs-portfolio-item--classic-grid .entry-details__inner' => 'border-style: {{VALUE}}'
		],
	]
);

$this->add_control(
	'portfolio_style_entry_details_border_width',
	[
		'label' => esc_html__('Border Width', 'ozark-plugin'),
		'type' => Controls_Manager::DIMENSIONS,
		'conditions' => [
			'terms' => [
				[
					'name' => 'portfolio_style_entry_details_border_type',
					'operator' => '!=',
					'value' => 'none',
				]
			]
		],
		'selectors' => [
			'{{WRAPPER}} .gs-portfolio-item--meta-overlay .entry-overlay-wrapper .entry-details__inner' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
			'{{WRAPPER}} .gs-portfolio-item--classic-grid .entry-details__inner' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}'
		],
	]
);

$this->add_control(
	'portfolio_style_entry_details_border_color',
	[
		'label' => esc_html__('Border Color', 'ozark-plugin'),
		'type' => \Elementor\Controls_Manager::COLOR,
		'conditions' => [
			'terms' => [
				[
					'name' => 'portfolio_style_entry_details_border_type',
					'operator' => '!=',
					'value' => 'none',
				]
			]
		],
		'selectors' => [
			'{{WRAPPER}} .gs-portfolio-item--meta-overlay .entry-overlay-wrapper .entry-details__inner' => 'border-color: {{VALUE}}',
			'{{WRAPPER}} .gs-portfolio-item--classic-grid .entry-details__inner' => 'border-color: {{VALUE}}'
		],
	]
);

$this->add_control(
	'portfolio_style_entry_details_border_radius',
	[
		'label' => esc_html__('Border Radius', 'ozark-plugin'),
		'type' => Controls_Manager::DIMENSIONS,
		'selectors' => [
			'{{WRAPPER}} .gs-portfolio-item--meta-overlay .entry-overlay-wrapper .entry-details__inner' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
			'{{WRAPPER}} .gs-portfolio-item--classic-grid .entry-details__inner' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}'
		],
	]
);