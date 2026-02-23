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
class TP_List extends Widget_Base
{

	use \TPCore\Widgets\TPCoreElementFunctions;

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
		return 'tp-list';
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
		return __('List', 'tpcore');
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
				],
				'default' => 'layout-1',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'tp_list_sec',
			[
				'label' => esc_html__('Info List', 'tpcore'),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'tp_list_active',
			[
				'label' => esc_html__('List Active', 'tpcore'),
				'type' => Controls_Manager::SELECT,
				'options' => [
					'active' => esc_html__('Active', 'tpcore'),
					'none' => esc_html__('None', 'tpcore'),
				],
				'default' => 'none',
			]
		);

		$repeater->add_control(
			'tp_text_list_title',
			[
				'label' => esc_html__('Title', 'tpcore'),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html__('Default-value', 'tpcore'),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'tp_footer_link_switcher',
			[
				'label' => esc_html__('Add link', 'tpcore'),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__('Yes', 'tpcore'),
				'label_off' => esc_html__('No', 'tpcore'),
				'return_value' => 'yes',
				'default' => 'yes',
				'separator' => 'before',
			]
		);

		$repeater->add_control(
			'tp_footer_link_type',
			[
				'label' => esc_html__('Link Type', 'tpcore'),
				'type' => Controls_Manager::SELECT,
				'options' => [
					'1' => 'Custom Link',
					'2' => 'Internal Page',
				],
				'default' => '1',
				'condition' => [
					'tp_footer_link_switcher' => 'yes'
				]
			]
		);
		$repeater->add_control(
			'tp_footer_link',
			[
				'label' => esc_html__('Link', 'tpcore'),
				'type' => Controls_Manager::URL,
				'dynamic' => [
					'active' => true,
				],
				'placeholder' => esc_html__('https://your-link.com', 'tpcore'),
				'show_external' => true,
				'default' => [
					'url' => '#',
					'is_external' => false,
					'nofollow' => false,
				],
				'condition' => [
					'tp_footer_link_type' => '1',
					'tp_footer_link_switcher' => 'yes',
				]
			]
		);
		$repeater->add_control(
			'tp_footer_page_link',
			[
				'label' => esc_html__('Select Link Page', 'tpcore'),
				'type' => Controls_Manager::SELECT2,
				'label_block' => true,
				'options' => tp_get_all_pages(),
				'condition' => [
					'tp_footer_link_type' => '2',
					'tp_footer_link_switcher' => 'yes',
				]
			]
		);

		$this->add_control(
			'tp_text_list_list',
			[
				'label' => esc_html__('Features List', 'tpcore'),
				'type' => Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[
						'tp_text_list_title' => esc_html__('Neque sodales', 'tpcore'),
					],
					[
						'tp_text_list_title' => esc_html__('Adipiscing elit', 'tpcore'),
					],
					[
						'tp_text_list_title' => esc_html__('Mauris commodo', 'tpcore'),
					],
				],
				'title_field' => '{{{ tp_text_list_title }}}',
			]
		);
		$this->end_controls_section();


	}

	protected function style_tab_content()
	{
		$this->tp_section_style_controls('list_section', 'Section Style', '.ele-section');
		$this->tp_basic_style_controls('list_title', 'Section Title', '.tp-el-title',);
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

		?>
		<?php if ($settings['tp_design_style'] == 'layout-2'): ?>
			<div class="tp-footer-widget ele-section">
				<ul>
				<?php foreach ($settings['tp_text_list_list'] as $key => $item):
							// Link
						if ('2' == $item['tp_footer_link_type']) {
							$link = get_permalink($item['tp_footer_page_link']);
							$target = '_self';
							$rel = 'nofollow';
						} else {
							$link = !empty($item['tp_footer_link']['url']) ? $item['tp_footer_link']['url'] : '';
							$target = !empty($item['tp_footer_link']['is_external']) ? '_blank' : '';
							$rel = !empty($item['tp_footer_link']['nofollow']) ? 'nofollow' : '';
						}
					?>
					<li><a class="tp-el-title" href="<?php echo esc_url($link); ?>">
						<i class="fa-sharp fa-solid fa-plus"></i>
						<?php echo tp_kses($item['tp_text_list_title']); ?>
					</a>
					</li>
				<?php endforeach; ?>
				</ul>
			</div>

		<?php else: ?>
			<div class="tp-service-details-category">
				<ul>
					<?php foreach ($settings['tp_text_list_list'] as $key => $item):

						// Link
						if ('2' == $item['tp_footer_link_type']) {
							$link = get_permalink($item['tp_footer_page_link']);
							$target = '_self';
							$rel = 'nofollow';
						} else {
							$link = !empty($item['tp_footer_link']['url']) ? $item['tp_footer_link']['url'] : '';
							$target = !empty($item['tp_footer_link']['is_external']) ? '_blank' : '';
							$rel = !empty($item['tp_footer_link']['nofollow']) ? 'nofollow' : '';
						}

						?>
						<li class="<?php echo esc_attr($item['tp_list_active']); ?>">
							<a class="p-relative" href="<?php echo esc_url($link); ?>">
								<span><?php echo tp_kses($item['tp_text_list_title']); ?></span>
								<i class="flaticon-right-arrow"></i>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>

		<?php endif;
	}
}

$widgets_manager->register(new TP_List());