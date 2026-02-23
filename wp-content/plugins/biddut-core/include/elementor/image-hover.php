<?php
namespace TPCore\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use \Elementor\Group_Control_Background;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Repeater;
use \Elementor\Utils;
use \Elementor\Control_Media;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Tp Core
 *
 * Elementor widget for hello world.
 *
 * @since 1.0.0
 */
class TP_Image_Hover extends Widget_Base {

	use \TPCore\Widgets\TPCoreElementFunctions;

	use  TP_Animation_Trait;

	/**
	 * Retrieve the widget name.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return string Widget name.
	 */
	public function get_name() {
		return 'tp-image-hover';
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
	public function get_title() {
		return __( 'Image Hover', 'tpcore' );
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
	public function get_icon() {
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
	public function get_categories() {
		return [ 'tpcore' ];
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
	public function get_script_depends() {
		return [ 'tpcore' ];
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
    protected function register_controls(){
        $this->register_controls_section();
        $this->style_tab_content();
    }  

    protected function register_controls_section(){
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
		 'tp_image_sec',
			 [
			   'label' => esc_html__( 'Content', 'tpcore' ),
			   'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			 ]
		);
        
		$this->add_control(
		 'tp_image',
		 [
		   'label'   => esc_html__( 'Image', 'tpcore' ),
		   'type'    => \Elementor\Controls_Manager::MEDIA,
			 'default' => [
			   'url' => \Elementor\Utils::get_placeholder_image_src(),
		   ],
		 ]
		);
		$this->end_controls_section();
       
    }

    protected function style_tab_content(){
        $this->tp_section_style_controls('list_section', 'Section Style', '.tp-el-section');

		$this->start_controls_section(
		 'tp_image_hover_size_Style',
			 [
			   'label' => esc_html__( 'Image Size', 'tpcore' ),
			   'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			 ]
		);
		
		$this->add_responsive_control(
				'tp_image_hover_size_w',
				[
					'label' => esc_html__( 'Width', 'tpcore' ),
					'type' => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px', '%'],
					'range' => [
						'px' => [
							'min' => 0,
							'max' => 1000,
							'step' => 1,
						],
					],
					'default' => [
						'unit' => 'px',
					],
					'selectors' => [
						'{{WRAPPER}} .tp-el-Image img' => 'width: {{SIZE}}{{UNIT}};',
					],
				]
			);

			$this->add_responsive_control(
				'tp_image_hover_size_h',
				[
					'label' => esc_html__( 'Height', 'tpcore' ),
					'type' => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px', '%'],
					'range' => [
						'px' => [
							'min' => 0,
							'max' => 1000,
							'step' => 1,
						],
					],
					'default' => [
						'unit' => 'px',
					],
					'selectors' => [
						'{{WRAPPER}} .tp-el-Image img' => 'height: {{SIZE}}{{UNIT}};',
					],
				]
			);
		

			$this->add_responsive_control(
			 'tp_image_hover_object',
			 [
			   'label'   => esc_html__( 'Object Fit', 'tpcore' ),
			   'type' => \Elementor\Controls_Manager::SELECT,
			   'options' => [
				 'none'  => esc_html__( 'None', 'tpcore' ),
				 'cover'  => esc_html__( 'Cover', 'tpcore' ),
				 'contain'  => esc_html__( 'Contain', 'tpcore' ),
			   ],
			   'default' => 'cover',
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
	protected function render() {
		$settings = $this->get_settings_for_display();
		if (!empty($settings['tp_image']['url'])) {
			$img = tp_get_img($settings, 'tp_image', 'full', false);  
        }
		?>
    <?php if ( $settings['tp_design_style']  == 'layout-2' ): ?>
		<div class="tp-cta-3-left-wrap tp-el-section">
			<div class="tp-cta-3-left-thumb p-0 tp-el-Image">
				<img style="object-fit: <?php echo esc_attr($settings['tp_image_hover_object']);?>" src="<?php echo esc_url($img['tp_image']); ?>" 
				alt="<?php echo esc_attr($img['tp_image_alt']); ?>">
			</div>
		</div>
    <?php else: ?>	
		<div class="tp-about-4-thumb tp-el-section tp-el-Image">
			<img style="object-fit: <?php echo esc_attr($settings['tp_image_hover_object']);?>" src="<?php echo esc_url($img['tp_image']); ?>" 
			alt="<?php echo esc_attr($img['tp_image_alt']); ?>">
		</div>

	<?php endif; 
	}
}

$widgets_manager->register( new TP_Image_Hover() );