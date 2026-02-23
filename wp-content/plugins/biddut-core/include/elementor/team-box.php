<?php
namespace TPCore\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use \Elementor\Group_Control_Background;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Repeater;
use \Elementor\Utils;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Tp Core
 *
 * Elementor widget for hello world.
 *
 * @since 1.0.0
 */
class TP_Team_Box extends Widget_Base {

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
    public function get_name() {
        return 'tp-team-box';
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
        return __( 'Team Box', 'tpcore' );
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

    protected function register_controls_section() {
        

        // layout Panel
        $this->start_controls_section(
            'tp_layout',
            [
                'label' => esc_html__('Design Layout', 'tpcore'),
            ]
        );
        $this->add_control(
            'tp_design_style',
            [
                'label' => esc_html__('Select Layout', 'tpcore'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'layout-1' => esc_html__('Layout 1', 'tpcore'),
                ],
                'default' => 'layout-1',
            ]
        );

        $this->end_controls_section();

        // member list
        $this->start_controls_section(
            'tp_section_teams',
            [
                'label' => __( 'Team Content', 'tpcore' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
         'tp_section_team_image',
         [
           'label'   => esc_html__( 'Image', 'textdomain' ),
           'type'    => \Elementor\Controls_Manager::MEDIA,
             'default' => [
               'url' => \Elementor\Utils::get_placeholder_image_src(),
           ],
         ]
        );

        $this->add_control(
        'tp_section_team_name',
         [
            'label'       => esc_html__( 'Name', 'tpcore' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => esc_html__( 'Tomaas Hirschi', 'tpcore' ),
            'placeholder' => esc_html__( 'Enter Name', 'tpcore' ),
         ]
        );
        $this->add_control(
            'tp_section_team_desig',
             [
                'label'       => esc_html__( 'Designation', 'tpcore' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__( 'Architect', 'tpcore' ),
                'placeholder' => esc_html__( 'Enter Designation', 'tpcore' ),
             ]
            );

        tp_render_links_controls($this, 'team_url');

        $this->end_controls_section();

        $this->start_controls_section(
         'tp_section_team_social_section',
             [
               'label' => esc_html__( 'Team Social', 'tpcore' ),
               'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
             ]
        );
        
        $repeater = new \Elementor\Repeater();
        
         $repeater->add_control(
         'tp_section_team_social_icon_title',
           [
             'label'   => esc_html__( 'Social name', 'textdomain' ),
             'type'        => \Elementor\Controls_Manager::TEXT,
             'default'     => esc_html__( 'Facebook', 'textdomain' ),
             'label_block' => true,
           ]
         );
         
         tp_render_icon_controls($repeater,'team_social_icon');

         tp_render_links_controls($repeater, 'social_url');

         $this->add_control(
           'tp_section_team_social_icon_items',
           [
             'label'       => esc_html__( 'Social Items', 'textdomain' ),
             'type'        => \Elementor\Controls_Manager::REPEATER,
             'fields'      => $repeater->get_controls(),
             'default'     => [
               [
                 'tp_section_team_social_icon_title'   => esc_html__( 'Facebook', 'textdomain' ),
               ],
             ],
             'title_field' => '{{{ tp_section_team_social_icon_title }}}',
           ]
         );
        
        $this->end_controls_section();
    }

    protected function style_tab_content(){
        $this->tp_section_style_controls('team_box_section', 'Section - Style', '.tp-el-section');
        $this->tp_basic_style_controls('team_box_name', 'Team Name', '.tp-el-title');
        $this->tp_basic_style_controls('team_box_desc', 'Team Designation', '.tp-el-desc');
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

        ?>

<?php if ( $settings['tp_design_style'] === 'layout-2' ) :
    $this->add_render_attribute('title_args', 'class', 'tp-section-title');   
?>

<?php else : 
    $name= $settings['tp_section_team_name'];
    $desig= $settings['tp_section_team_desig'];
    $img = tp_get_img($settings, 'tp_section_team_image', 'full', false);

    $attrs= tp_get_repeater_links_attr($settings, 'team_url');
        extract($attrs);
    
        $links_attrs = [
            'href' => $link,
            'target' =>  $target,
            'rel' =>  $rel,
        ];
?>
    <div class="tp-team-item text-center tp-el-section">
        <div class="tp-team-thumb-box p-relative">
            <div class="tp-team-thumb">
            <img src="<?php echo esc_url($img['tp_section_team_image']); ?>" 
            alt="<?php echo esc_attr($img['tp_section_team_image_alt']); ?>">
            </div>
            <div class="tp-team-social-wrap">
                <span><i class="fa-solid fa-share-nodes"></i></span>
                <div class="tp-team-social-box">
                <?php foreach ($settings['tp_section_team_social_icon_items'] as $key => $item) : 
                    $attrs_social= tp_get_repeater_links_attr($item, 'social_url');
                    extract($attrs_social);
                
                    $links_attrs_social = [
                        'href' => $link,
                        'target' =>  $target,
                        'rel' =>  $rel,
                    ];
                    
                    ?>
                   <?php if(!empty($links_attrs_social['href'])):?>
                        <a <?php echo tp_implode_html_attributes($links_attrs_social); ?>>
                            <?php tp_render_signle_icon_html($item, 'team_social_icon'); ?>
                        </a>
                    <?php endif;?>
             
                   
                <?php endforeach;?>
                </div>
            </div>
        </div>
        <div class="tp-team-content">
        <?php if (!empty($name) && !empty($links_attrs['href'])):
            ?>
            <h4 class="tp-team-title tp-el-title">
                <a <?php echo tp_implode_html_attributes($links_attrs); ?>>
                    <?php echo tp_kses($name); ?>
                </a>
            </h4>
            <?php elseif (!empty($name)): ?>
                <h4 class="tp-team-title tp-el-title">
                    <?php echo tp_kses($name); ?>
                </h4>
        <?php endif; ?>

            <?php if(!empty($desig)):?>
                <span class="tp-el-desc"><?php echo tp_kses($desig);?></span>
            <?php endif;?>

        </div>
    </div>
<?php endif;
    }
}

$widgets_manager->register( new TP_Team_Box() );