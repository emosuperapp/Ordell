<?php
namespace TPCore\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use \Elementor\Group_Control_Background;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Repeater;
use \Elementor\Utils;
use \Elementor\Control_Media;

if (!defined('ABSPATH'))
	exit; // Exit if accessed directly

/**
 * Tp Core
 *
 * Elementor widget for hello world.
 *
 * @since 1.0.0
 */
class TP_Icon_Box extends Widget_Base
{

	use \TPCore\Widgets\TPCoreElementFunctions;

	use TP_Animation_Trait;

	/**
	 * Retrieve the widget name.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return string Widget name.
	 */
	public function get_name()
	{
		return 'tp-icon-box';
	}

	/**
	 * Retrieve the widget title.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return string Widget title.
	 */
	public function get_title()
	{
		return __('Icon Box', 'tpcore');
	}

	/**
	 * Retrieve the widget icon.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon()
	{
		return 'tp-icon';
	}

	/**
	 * Retrieve the list of categories the widget belongs to.
	 *
	 * Used to determine where to display the widget in the editor.
	 *
	 * Note that currently Elementor supports only one category.
	 * When multiple categories passed, Elementor uses the first one.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories()
	{
		return ['tpcore'];
	}

	/**
	 * Retrieve the list of scripts the widget depended on.
	 *
	 * Used to set scripts dependencies required to run the widget.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return array Widget scripts dependencies.
	 */
	public function get_script_depends()
	{
		return ['tpcore'];
	}

	/**
	 * Register the widget controls.
	 *
	 * Adds different input fields to allow the user to change and customize the widget settings.
	 *
	 * @since 1.0.0
	 *
	 * @access protected
	 */
	protected function register_controls()
	{
		$this->register_controls_section();
		$this->style_tab_content();
	}

	protected function register_controls_section()
	{
		// layout Panel
		$this->start_controls_section(
			'tp_layout',
			[
				'label' => esc_html__('Design Layout', 'tp-core'),
			]
		);
		$this->add_control(
			'tp_design_style',
			[
				'label' => esc_html__('Select Layout', 'tp-core'),
				'type' => Controls_Manager::SELECT,
				'options' => [
					'layout-1' => esc_html__('Layout 1', 'tp-core'),
					'layout-2' => esc_html__('Layout 2', 'tp-core'),
					'layout-3' => esc_html__('Layout 3', 'tp-core'),
					'layout-4' => esc_html__('Layout 4', 'tp-core'),
					'layout-5' => esc_html__('Layout 5', 'tp-core'),
					'layout-6' => esc_html__('Layout 6', 'tp-core'),
				],
				'default' => 'layout-1',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'tp_icon_box_sec',
			[
				'label' => esc_html__('Content', 'tpcore'),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);

		tp_render_icon_controls($this, 'icon_box_icon');

		$this->add_control(
			'tp_icon_box_title',
			[
				'label' => esc_html__('Title', 'tpcore'),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html__('Icon title', 'tpcore'),
				'placeholder' => esc_html__('Enter Icon title', 'tpcore'),
				'label_block' => true
			]
		);
		$this->add_control(
			'tp_icon_box_title_tag',
			[
				'label' => esc_html__('Title HTML Tag', 'tpcore'),
				'type' => Controls_Manager::SELECT,
				'options' => [
					'h1' => 'H1',
					'h2' => 'H2',
					'h3' => 'H3',
					'h4' => 'H4',
					'h5' => 'H5',
					'h6' => 'H6',
					'div' => 'div',
					'span' => 'span',
					'p' => 'p',
				],
				'default' => 'h4',
			]
		);

		$this->add_control(
			'tp_icon_box_desc',
			[
				'label' => esc_html__('Description', 'tpcore'),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__('Enter Icon Description', 'tpcore'),
				'default' => esc_html__('Description here', 'tpcore'),
				'label_block' => true,
				'condition' => [
					'tp_design_style!' => 'layout-2',
				],
			]
		);
		tp_render_links_controls($this, 'icon_box_url');

		$this->end_controls_section();

		$this->tp_creative_animation();

	}

	protected function style_tab_content()
	{
		$this->tp_section_style_controls('list_section', 'Section Style', '.tp-el-section');	

		$this->tp_basic_style_controls('list_title', 'Section Title', '.tp-el-title');
		$this->tp_basic_style_controls('list_desc', 'Section Desctiption', '.tp-el-desc');

		$this->start_controls_section(
			'tp_icon_box_shape',
			[
				'label' => esc_html__('Shape Style', 'tpcore'),
				'tab' => Controls_Manager::TAB_STYLE,
				'condition' => [
					'tp_design_style' => 'layout-1',
				],
			]
		);
		$this->add_control(
			'tp_el_shape_color',
			[
				'label' => esc_html__('Shape Color', 'tpcore'),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tp-el-section:after' => 'background: {{VALUE}}',
				],

			]
		);
		$this->end_controls_section();
	}

	/**
	 * Render the widget output on the frontend.
	 *
	 * Written in PHP and used to generate the final HTML.
	 *
	 * @since 1.0.0
	 *
	 * @access protected
	 */
	protected function render()
	{
		$settings = $this->get_settings_for_display();
		$title = $settings['tp_icon_box_title'];
		$desc = $settings['tp_icon_box_desc'];
		$title_tag = $settings['tp_icon_box_title_tag'];
		$animation = $this->tp_animation_show($settings);
		?>

		<?php if ($settings['tp_design_style'] == 'layout-6'):
			$this->add_render_attribute('title_args', 'class', 'tp-contact-3-title tp-el-title');
			$attrs= tp_get_repeater_links_attr($settings, 'icon_box_url');
				extract($attrs);
			
				$links_attrs = [
					'href' => $link,
					'target' => $target,
					'rel' => $rel,
				];

		?>
			<div class="tp-contact-3-item text-center tp-el-section">
				<div class="tp-contact-3-icon">
					<?php tp_render_signle_icon_html($settings, 'icon_box_icon'); ?>
				</div>
				<div class="tp-contact-3-text tp-el-desc">
					<?php if (!empty($title)):
					printf(
						'<%1$s %2$s>%3$s </%1$s>',
						tag_escape($title_tag),
						$this->get_render_attribute_string('title_args'),
						tp_kses($title),
					);
				endif; ?>
				<?php if(!empty($links_attrs['href'])):?>
					<a <?php echo tp_implode_html_attributes($links_attrs); ?>>
						<?php echo tp_kses($desc);?>
					</a>
					<?php endif;?>
				</div>
			</div>
		<?php elseif ($settings['tp_design_style'] == 'layout-5'):
			$this->add_render_attribute('title_args', 'class', 'tp-choose-item-title tp-el-title');
			?>
			<div class="tp-choose-item d-flex align-items-center">
				<span class="tp-el-rep-icon">
					<?php tp_render_signle_icon_html($settings, 'icon_box_icon'); ?>
				</span>
				<?php if (!empty($title)):
					printf(
						'<%1$s %2$s>%3$s </%1$s>',
						tag_escape($title_tag),
						$this->get_render_attribute_string('title_args'),
						tp_kses($title),
					);
				endif; ?>
			</div>

		<?php elseif ($settings['tp_design_style'] == 'layout-4'):
			$this->add_render_attribute('title_args', 'class', 'tp-el-title');
			?>
			<div class="tp-about-ml ml-0 <?php echo esc_attr($animation['animation']); ?>"
			<?php echo $animation['duration'] . ' ' . $animation['delay']; ?>>
				<div class="tp-about-icon-box d-flex align-items-center">
					<div class="tp-about-icon icon-color">
						<?php tp_render_signle_icon_html($settings, 'icon_box_icon'); ?>
					</div>
					<div class="tp-about-icon-text">
						<?php if (!empty($title)):
							printf(
								'<%1$s %2$s>%3$s </%1$s>',
								tag_escape($title_tag),
								$this->get_render_attribute_string('title_args'),
								tp_kses($title),
							);
						endif; ?>
					</div>
				</div>
			</div>
		<?php elseif ($settings['tp_design_style'] == 'layout-3'):
			$this->add_render_attribute('title_args', 'class', 'tp-el-title');
			?>
			<div class="tp-choose-2-icon-box d-flex align-items-start">
				<div class="tp-choose-2-icon">
					<?php tp_render_signle_icon_html($settings, 'icon_box_icon'); ?>
				</div>
				<div class="tp-choose-2-icon-text">
					<?php if (!empty($title)):
						printf(
							'<%1$s %2$s>%3$s </%1$s>',
							tag_escape($title_tag),
							$this->get_render_attribute_string('title_args'),
							tp_kses($title),
						);
					endif; ?>
					<?php if (!empty($desc)): ?>
						<p class="tp-el-desc"><?php echo tp_kses($desc); ?></p>
					<?php endif; ?>
				</div>
			</div>
		<?php elseif ($settings['tp_design_style'] == 'layout-2'):
			$this->add_render_attribute('title_args', 'class', 'tp-choose-item-title tp-el-title');
			?>

			<div class="tp-choose-item d-flex align-items-center tp-el-section <?php echo esc_attr($animation['animation']); ?>"
				<?php echo $animation['duration'] . ' ' . $animation['delay']; ?>>
				<span class="tp-el-rep-icon icon-color">
					<?php tp_render_signle_icon_html($settings, 'icon_box_icon'); ?>
				</span>
				<?php if (!empty($title)):
					printf(
						'<%1$s %2$s>%3$s </%1$s>',
						tag_escape($title_tag),
						$this->get_render_attribute_string('title_args'),
						tp_kses($title),
					);
				endif; ?>
			</div>
		<?php else:
			$this->add_render_attribute('title_args', 'class', 'tp-feature-2-title tp-el-title');
			?>

			<div class="tp-feature-2-item tp-el-section <?php echo esc_attr($animation['animation']); ?>" <?php echo $animation['duration'] . ' ' . $animation['delay']; ?>>
				<div class="tp-feature-2-icon">
					<?php tp_render_signle_icon_html($settings, 'icon_box_icon'); ?>
				</div>
				<div class="tp-feature-2-text">
					<?php if (!empty($title)):

						printf(
							'<%1$s %2$s>%3$s </%1$s>',
							tag_escape($title_tag),
							$this->get_render_attribute_string('title_args'),
							tp_kses($title),
						);
					endif; ?>
				</div>
			</div>
		<?php endif;
	}
}

$widgets_manager->register(new TP_Icon_Box());