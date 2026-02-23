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
class TP_About_Image extends Widget_Base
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
		return 'tp-about-image';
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
		return __('About Image', 'tpcore');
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
				],
				'default' => 'layout-1',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'tp_about_image_sec',
			[
				'label' => esc_html__('Image Content', 'tpcore'),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'tp_about_image_one',
			[
				'label' => esc_html__('Image One', 'textdomain'),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);

		$this->add_control(
			'tp_about_image_two',
			[
				'label' => esc_html__('Image Two', 'textdomain'),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);

		$this->end_controls_section();

		// exp 

		$this->start_controls_section(
			'tp_about_image_exp',
			[
				'label' => esc_html__('Experience Content', 'textdomain'),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
				'condition'=>[
					'tp_design_style' => ['layout-1','layout-2']
				]
			]
		);

		$this->add_control(
			'tp_about_image_exp_number',
			[
				'label' => esc_html__('Number', 'textdomain'),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__('35', 'textdomain'),
				'placeholder' => esc_html__('Number here', 'textdomain'),
				'label_block' => false,
			]
		);

		$this->add_control(
			'tp_about_image_exp_suffix',
			[
				'label' => esc_html__('Number Suffix', 'textdomain'),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__('+', 'textdomain'),
				'placeholder' => esc_html__('Number here', 'textdomain'),
				'label_block' => false,
			]
		);

		$this->add_control(
			'tp_about_image_exp_desc',
			[
				'label' => esc_html__('Description', 'textdomain'),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__('Years of experience', 'textdomain'),
				'placeholder' => esc_html__('Description here', 'textdomain'),
			]
		);

		$this->add_control(
			'tp_about_image_yr_bg',
			[
				'label' => esc_html__('Experience Banckground', 'textdomain'),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
		 'tp_about_image_shape_sec',
			 [
			   'label' => esc_html__( 'Shape Contect', 'textdomain' ),
			   'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			 ]
		);
		
		$this->add_control(
			'tp_about_image_shape',
			[
				'label' => esc_html__('Image shape', 'textdomain'),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);

		$this->add_control(
			'tp_about_image_shape_2',
			[
				'label' => esc_html__('Image shape Two', 'textdomain'),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
				'condition'=>[
					'tp_design_style' => 'layout-3'
				]
			]
		);
		
		
		$this->end_controls_section();

		$this->tp_creative_animation();

	}

	protected function style_tab_content()
	{
		$this->tp_section_style_controls('about_image_sec', 'Section Style', '.tp-el-section');
		$this->tp_basic_style_controls('about_image_exp_title', 'Section Title', '.tp-el-title');
		$this->tp_basic_style_controls('about_image_exp_desc', 'Section Description', '.tp-el-desc');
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
			$animation = $this->tp_animation_show($settings);
		?>
		<?php if ($settings['tp_design_style'] == 'layout-3'): 
			$img_1 = tp_get_img($settings, 'tp_about_image_one', 'full', false);
			$img_2 = tp_get_img($settings, 'tp_about_image_two', 'full', false);
			$img_3 = tp_get_img($settings, 'tp_about_image_shape', 'full', false);
			$img_4 = tp_get_img($settings, 'tp_about_image_shape_2', 'full', false);
		?>
		<div class="tp-about-right-box p-relative text-end <?php echo esc_attr($animation['animation']); ?>" <?php echo $animation['duration'] . ' ' . $animation['delay']; ?>">
			<div class="tp-about-main-thumb">
				<img src="<?php echo esc_url($img_1['tp_about_image_one']); ?>" 
					alt="<?php echo esc_attr($img_1['tp_about_image_one_alt']); ?>">
			</div>
			<div class="tp-about-thumb-sm">
				<img src="<?php echo esc_url($img_2['tp_about_image_two']); ?>" 
				alt="<?php echo esc_attr($img_2['tp_about_image_two_alt']); ?>">
			</div>
			<div class="tp-about-shape-1 d-none d-lg-block">
				<img src="<?php echo esc_url($img_3['tp_about_image_shape']); ?>" 
				alt="<?php echo esc_attr($img_3['tp_about_image_shape_alt']); ?>">
			</div>
			<div class="tp-about-shape-2  d-none d-lg-block">
				<img src="<?php echo esc_url($img_4['tp_about_image_shape_2']); ?>" 
				alt="<?php echo esc_attr($img_4['tp_about_image_shape_2_alt']); ?>">
			</div>
		</div>
		<?php elseif ($settings['tp_design_style'] == 'layout-2'): 
				$img_1 = tp_get_img($settings, 'tp_about_image_one', 'full', false);
				$img_2 = tp_get_img($settings, 'tp_about_image_two', 'full', false);
				if (!empty($settings['tp_about_image_yr_bg']['url'])) {
					$img_3 = !empty($settings['tp_about_image_yr_bg']['url']) ? $settings['tp_about_image_yr_bg']['url'] : '';
				}

				$number = $settings['tp_about_image_exp_number'];
				$number_suffix = $settings['tp_about_image_exp_suffix'];
				$number_desc = $settings['tp_about_image_exp_desc'];
			?>
			<div class="tp-about-2-area">
            <div class="row">
               <div class="col-12">
                  <div class="tp-about-2-thumb-box p-relative">
                     <div class="tp-about-2-main-thumb z-index">
					 <img src="<?php echo esc_url($img_2['tp_about_image_two']); ?>" alt="<?php echo esc_attr($img_2['tp_about_image_two_alt']); ?>">
                     </div>
                     <div class="tp-about-2-thumb-sm">
					 <img src="<?php echo esc_url($img_1['tp_about_image_one']); ?>" alt="<?php echo esc_attr($img_1['tp_about_image_one_alt']); ?>">
                     </div>
					 <?php if(!empty($number)):?>
						<div class="tp-about-2-thumb-text d-none d-lg-block"  style="background-image: url(<?php echo esc_url($img_3);?>);">
							<h6 class="tp-el-title">
								<i class="purecounter" data-purecounter-duration="0" data-purecounter-end="<?php echo esc_attr($number);?>">
								<?php echo esc_attr($number);?>
								</i>
								</i><?php echo esc_attr($number_suffix);?>
							</h6>
							<span class="tp-el-desc"><?php echo esc_attr($number_desc);?></span>
						</div>
					 <?php endif;?>
                  </div>
               </div>
            </div>
      </div>
		<?php else:
			$img_1 = tp_get_img($settings, 'tp_about_image_one', 'full', false);
			$img_2 = tp_get_img($settings, 'tp_about_image_two', 'full', false);
			if (!empty($settings['tp_about_image_yr_bg']['url'])) {
				$img_3 = !empty($settings['tp_about_image_yr_bg']['url']) ? $settings['tp_about_image_yr_bg']['url'] : '';
			}
			
			$img_4 = tp_get_img($settings, 'tp_about_image_shape', 'full', false);

			$number = $settings['tp_about_image_exp_number'];
			$number_suffix = $settings['tp_about_image_exp_suffix'];
			$number_desc = $settings['tp_about_image_exp_desc'];
		?>


			<div class="tp-about-right-box text-end tp-about-right-wrap p-relative 
			<?php echo esc_attr($animation['animation']); ?>" <?php echo $animation['duration'] . ' ' . $animation['delay']; ?>">
				<?php if(!empty($number)):?>
					<div class="tp-about-2-thumb-text text-start d-none d-lg-block" style="background-image: url(<?php echo esc_url($img_3);?>);" >
						<h6 class="tp-el-title">
							<i class="purecounter" data-purecounter-duration="0" data-purecounter-end="<?php echo esc_attr($number);?>">
								<?php echo esc_attr($number);?>
							</i><?php echo esc_attr($number_suffix);?>
						</h6>
						<span class="tp-el-desc"><?php echo esc_attr($number_desc);?></span>
					</div>
				<?php endif;?>
				<div class="tp-about-main-thumb">
					<img src="<?php echo esc_url($img_1['tp_about_image_one']); ?>" alt="<?php echo esc_attr($img_1['tp_about_image_one_alt']); ?>">
				</div>
				<div class="tp-about-thumb-sm">
					<img src="<?php echo esc_url($img_2['tp_about_image_two']); ?>" alt="<?php echo esc_attr($img_2['tp_about_image_two_alt']); ?>">
				</div>
				<div class="tp-about-shape-6 d-none d-xl-block">
					<img src="<?php echo esc_url($img_4['tp_about_image_shape']); ?>" alt="<?php echo esc_attr($img_4['tp_about_image_shape_alt']); ?>">
				</div>
			</div>

		<?php endif;
	}
}

$widgets_manager->register(new TP_About_Image());