<?php

namespace TPCore\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Base;
use Elementor\REPEA;
use \Elementor\Utils;
use \Elementor\Group_Control_Background;
use \Elementor\Group_Control_Typography;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Group_Control_Image_Size;
use TPCore\Elementor\Controls\Group_Control_TPBGGradient;
use TPCore\Elementor\Controls\Group_Control_TPGradient;

trait TP_Animation_Trait
{

	protected function tp_creative_animation($condition = null, $control_id = 'ani_demo', $style = 'tp_design_style', $control_name = 'Creative Animation')
	{

		$section_args = [
			'label' => esc_html__($control_name, 'tpcore'),
			'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
		];

		if ($condition) {
			$section_args['condition'] = [
				$style => $condition
			];
		}
		;

		$this->start_controls_section(
			'creative_animation_sec',
			$section_args
		);

		$this->add_control(
			'tp_creative_anima_switcher',
			[
				'label' => esc_html__('Active Animation', 'tpcore'),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__('Yes', 'tpcore'),
				'label_off' => esc_html__('No', 'tpcore'),
				'return_value' => 'yes',
				'default' => '0',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'tp_anima_type',
			[
				'label' => __('Animation Type', 'tpcore'),
				'type' => Controls_Manager::SELECT,
				'options' => [
					'fadeInUp' => __('fadeInUp', 'tpcore'),
					'fadeInDown' => __('fadeInDown', 'tpcore'),
					'fadeInLeft' => __('fadeInLeft', 'tpcore'),
					'fadeInRight' => __('fadeInRight', 'tpcore'),
					'bounceIn' => __('bounceIn', 'tpcore'),
				],
				'default' => 'fadeInUp',
				'frontend_available' => true,
				'style_transfer' => true,
				'condition' => [
					'tp_creative_anima_switcher' => 'yes',
				],
			]
		);

		$this->add_control(
			'tp_anima_dura',
			[
				'label' => esc_html__('Animation Duration', 'tpcore'),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__('0.3s', 'tpcore'),
				'condition' => [
					'tp_creative_anima_switcher' => 'yes',
				],
			]
		);

		$this->add_control(
			'tp_anima_delay',
			[
				'label' => esc_html__('Animation Delay', 'tpcore'),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__('0.3s', 'tpcore'),
				'condition' => [
					'tp_creative_anima_switcher' => 'yes',
				],
			]
		);

		$this->end_controls_section();
	}

	// creative animation value
	protected function tp_animation_show($data)
	{
		$animation = $data['tp_creative_anima_switcher'] ? 'wow ' . $data['tp_anima_type'] : NULL;
		$duration = $data['tp_anima_dura'] ? 'data-wow-duration="' . $data['tp_anima_dura'] . '"' : NULL;
		$delay = $data['tp_anima_delay'] ? 'data-wow-delay="' . $data['tp_anima_delay'] . '"' : NULL;

		return [
			'animation' => $animation,
			'duration' => $duration,
			'delay' => $delay,
		];
	}

	// Multi creative animation 
	protected function tp_creative_animation_multi($condition = null, $control_id = 'ani_demo', $style = 'tp_design_style', $control_name = 'Creative Animation')
	{

		$section_args = [
			'label' => esc_html__($control_name, 'tpcore'),
			'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
		];

		if ($condition) {
			$section_args['condition'] = [
				$style => $condition
			];
		}
		;

		$this->start_controls_section(
			'creative_animation_sec'.$control_id,
			$section_args
		);

		$this->add_control(
			'tp_creative_anima_switcher'.$control_id,
			[
				'label' => esc_html__('Active Animation', 'tpcore'),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__('Yes', 'tpcore'),
				'label_off' => esc_html__('No', 'tpcore'),
				'return_value' => 'yes',
				'default' => '0',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'tp_anima_type'.$control_id,
			[
				'label' => __('Animation Type', 'tpcore'),
				'type' => Controls_Manager::SELECT,
				'options' => [
					'fadeInUp' => __('fadeInUp', 'tpcore'),
					'fadeInDown' => __('fadeInDown', 'tpcore'),
					'fadeInLeft' => __('fadeInLeft', 'tpcore'),
					'fadeInRight' => __('fadeInRight', 'tpcore'),
					'bounceIn' => __('bounceIn', 'tpcore'),
				],
				'default' => 'fadeInUp',
				'frontend_available' => true,
				'style_transfer' => true,
				'condition' => [
					'tp_creative_anima_switcher'.$control_id => 'yes',
				],
			]
		);

		$this->add_control(
			'tp_anima_dura'.$control_id,
			[
				'label' => esc_html__('Animation Duration', 'tpcore'),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__('0.3s', 'tpcore'),
				'condition' => [
					'tp_creative_anima_switcher'.$control_id => 'yes',
				],
			]
		);

		$this->add_control(
			'tp_anima_delay'.$control_id,
			[
				'label' => esc_html__('Animation Delay', 'tpcore'),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__('0.3s', 'tpcore'),
				'condition' => [
					'tp_creative_anima_switcher'.$control_id => 'yes',
				],
			]
		);

		$this->end_controls_section();
	}

	// creative animation value
	protected function tp_animation_show_multi($data, $control_id= 'ani_demo')
	{
		$animation = $data['tp_creative_anima_switcher'.$control_id] ? 'wow ' . $data['tp_anima_type'.$control_id] : NULL;
		$duration = $data['tp_anima_dura'.$control_id] ? 'data-wow-duration="' . $data['tp_anima_dura'.$control_id] . '"' : NULL;
		$delay = $data['tp_anima_delay'.$control_id] ? 'data-wow-delay="' . $data['tp_anima_delay'.$control_id] . '"' : NULL;

		return [
			'animation' => $animation,
			'duration' => $duration,
			'delay' => $delay,
		];
	}

	// sectoion_animation_controll
	protected function tp_section_animation($condition = null, $control_id = 'sec_animation', $style = 'tp_design_style', $control_name = 'Animation')
	{

		$section_args = [
			'label' => esc_html__($control_name, 'tpcore'),
			'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
		];

		if ($condition) {
			$section_args['condition'] = [
				$style => $condition
			];
		}
		;

		$this->start_controls_section(
			'tp_'.$control_id.'_sec',
			$section_args
		);

		$this->add_control(
			'tp_'.$control_id.'_switcher',
			[
				'label' => esc_html__('Active Animation', 'tpcore'),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__('Yes', 'tpcore'),
				'label_off' => esc_html__('No', 'tpcore'),
				'return_value' => 'yes',
				'default' => '0',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'tp_'.$control_id.'_type',
			[
				'label' => __('Animation Type', 'tpcore'),
				'type' => Controls_Manager::SELECT,
				'options' => [
					'tp_reveal_anim' => __('Text Reveal', 'tpcore'),
					'tp_fade_anim' => __('Fade In', 'tpcore'),
				],
				'default' => 'tp_fade_anim',
				'frontend_available' => true,
				'style_transfer' => true,
				'condition' => [
					'tp_'.$control_id.'_switcher' => 'yes',
				],
			]
		);

		$this->end_controls_section();
	}


	// section animation render 
		// creative animation value
		protected function tp_section_animation_show($data)
		{
			$animation = $data['tp_sec_animation_switcher'] ? ' ' . $data['tp_sec_animation_type'] : NULL;
	
			return [
				'animation' => $animation,
			];
		}
	
}