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
class TP_Image_Animated extends Widget_Base {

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
		return 'tp-image-animated';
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
		return __( 'Image Animated', 'tpcore' );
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
                ],
                'default' => 'layout-1',
            ]
        );

        $this->end_controls_section();

		$this->start_controls_section(
		 'tp_image_animated_sec',
			 [
			   'label' => esc_html__( 'Content', 'tpcore' ),
			   'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			 ]
		);
        
        tp_render_icon_controls($this, 'image_animated_icon');

		$this->end_controls_section();

        $this->start_controls_section(
         'tp_image_animated_type_sec',
             [
               'label' => esc_html__( 'Animation', 'textdomain' ),
               'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
             ]
        );
        
        $this->add_control(
         'tp_image_animated_direction',
         [
           'label'   => esc_html__( 'Direction', 'textdomain' ),
           'type' => \Elementor\Controls_Manager::SELECT,
           'options' => [
             'tptranslateY2'  => esc_html__( 'Up Down', 'textdomain' ),
             'tptranslateX2'  => esc_html__( 'Left Right', 'textdomain' ),
           ],
           'default' => 'tptranslateY2',
         ]
        );
        
        $this->add_control(
         'tp_image_animated_duration',
         [
           'label'   => esc_html__( 'Duration', 'textdomain' ),
		   'description' => __( 'Enter here the second (s) value' ),
           'type'    => \Elementor\Controls_Manager::NUMBER,
           'min'     => 1,
           'max'     => 100,
           'step'    => 1,
           'default' => 3,
         ]
        );
        
        $this->end_controls_section();

    }

    protected function style_tab_content(){
        $this->tp_section_style_controls('list_section', 'Section Style', '.tp-el-section');
        $this->tp_basic_style_controls('list_title', 'Section Title', '.tp-el-title');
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

        $direction = $settings['tp_image_animated_direction'];
        $duration = $settings['tp_image_animated_duration'];
		?>

    <?php if ( $settings['tp_design_style']  == 'layout-2' ): ?>



    <?php else: 
	?>	
    <div class="tp_custom_animation" style="animation: <?php echo esc_attr($direction);?> <?php echo esc_attr($duration);?>s infinite alternate;">
        <?php tp_render_signle_icon_html($settings, 'image_animated_icon'); ?>
    </div>
	<?php endif; 
	}
}

$widgets_manager->register( new TP_Image_Animated() );