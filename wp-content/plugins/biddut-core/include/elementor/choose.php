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
class TP_Choose extends Widget_Base {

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
		return 'tp-choose';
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
		return __( 'Choose', 'tpcore' );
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
                    'layout-2' => esc_html__('Layout 2', 'tpcore'), 
                    'layout-3' => esc_html__('Layout 3', 'tpcore'), 
                    'layout-4' => esc_html__('Layout 4', 'tpcore'), 
                    'layout-5' => esc_html__('Layout 5', 'tpcore'), 
                    'layout-6' => esc_html__('Layout 6', 'tpcore'), 
                ],
                'default' => 'layout-1',
            ]
        );

        $this->end_controls_section();

        
        // tp_section_title
        $this->tp_section_title_render_controls('choose', 'Section Title', 'Sub Title', 'your title here', $default_description = 'Hic nesciunt galisum aut dolorem aperiam eum soluta quod ea cupiditate.', ['layout-1', 'layout-2', 'layout-3']);

        $this->start_controls_section(
            'tp_choose_section',
            [
                'label' => esc_html__( 'Experience Info', 'textdomain' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                'condition' => [
                    'tp_design_style' => ['layout-1']
                ]
            ]
        );

        $this->add_control(
            'tp_number',
            [
                'label' => esc_html__( 'Number', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__( '+99934564234297', 'textdomain' ),
                'placeholder' => esc_html__( 'Type your text here', 'textdomain' ),
                'label_block' => true,
            ]
        ); 
        $this->add_control(
            'tp_content',
            [
                'label' => esc_html__( 'Content', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => esc_html__( 'Content Here', 'textdomain' ),
                'placeholder' => esc_html__( 'Type your content here', 'textdomain' ),
            ]
        );

        $this->end_controls_section();


        $this->start_controls_section(
            'tp_choose_img_section',
            [
                'label' => esc_html__( 'Image', 'textdomain' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'tp_image',
            [
                'label' => esc_html__( 'Choose Image', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );


        $this->end_controls_section();


        // Process group
        $this->start_controls_section(
            'tp_choose',
            [
                'label' => esc_html__('List Item', 'tpcore'),
                'description' => esc_html__( 'Control all the style settings from Style tab', 'tpcore' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'repeater_condition',
            [
                'label' => __( 'Field condition', 'tpcore' ),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'style_1' => __( 'Style 1', 'tpcore' ),
                    'style_2' => __( 'Style 2', 'tpcore' ),
                ],
                'default' => 'style_1',
                'frontend_available' => true,
                'style_transfer' => true,
            ]
        );

        $repeater->add_control(
            'tp_box_icon_type',
            [
                'label' => esc_html__('Select Icon Type', 'tpcore'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'icon',
                'options' => [
                    'image' => esc_html__('Image', 'tpcore'),
                    'icon' => esc_html__('Icon', 'tpcore'),
                    'svg' => esc_html__('SVG', 'tpcore'),
                ],
                'condition' => [
                    'repeater_condition' => ['style_1', 'style_2']
                ]
            ]
        );

        $repeater->add_control(
            'tp_box_icon_svg',
            [
                'show_label' => false,
                'type' => Controls_Manager::TEXTAREA,
                'label_block' => true,
                'placeholder' => esc_html__('SVG Code Here', 'tpcore'),
                'condition' => [
                    'tp_box_icon_type' => 'svg',
                    'repeater_condition' => ['style_1', 'style_2']
                ]
            ]
        );

        $repeater->add_control(
            'tp_box_icon_image',
            [
                'label' => esc_html__('Upload Icon Image', 'tpcore'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'tp_box_icon_type' => 'image',
                    'repeater_condition' => ['style_1', 'style_2']
                ]
            ]
        );

        if (tp_is_elementor_version('<', '2.6.0')) {
            $repeater->add_control(
                'tp_box_icon',
                [
                    'show_label' => false,
                    'type' => Controls_Manager::ICON,
                    'label_block' => true,
                    'default' => 'fa fa-star',
                    'condition' => [
                        'tp_box_icon_type' => 'icon',
                        'repeater_condition' => ['style_1', 'style_2']
                    ]
                ]
            );
        } else {
            $repeater->add_control(
                'tp_box_selected_icon',
                [
                    'show_label' => false,
                    'type' => Controls_Manager::ICONS,
                    'fa4compatibility' => 'icon',
                    'label_block' => true,
                    'default' => [
                        'value' => 'fas fa-star',
                        'library' => 'solid',
                    ],
                    'condition' => [
                        'tp_box_icon_type' => 'icon',
                        'repeater_condition' => ['style_1', 'style_2']
                    ]
                ]
            );
        }

        $repeater->add_control(
            'tp_choose_subtitle', [
                'label' => esc_html__('Sub Title', 'tpcore'),
                'description' => tp_get_allowed_html_desc( 'basic' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Sub Title', 'tpcore'),
                'label_block' => true,
                'condition' => [
                    'repeater_condition' => ['style_10']
                ]
            ]
        );

        $repeater->add_control(
            'tp_choose_title', [
                'label' => esc_html__('Title', 'tpcore'),
                'description' => tp_get_allowed_html_desc( 'basic' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => esc_html__('Process Title', 'tpcore'),
                'label_block' => true,
            ]
        );        

        $repeater->add_control(
            'tp_choose_desc', [
                'label' => esc_html__('Content', 'tpcore'),
                'description' => tp_get_allowed_html_desc( 'basic' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => esc_html__('Content here..', 'tpcore'),
                'label_block' => true,
                'condition' => [
                    'repeater_condition' => ['style_2']
                ]
            ]
        );

        $this->add_control(
            'tp_choose_list',
            [
                'label' => esc_html__('Processs - List', 'tpcore'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'tp_choose_title' => esc_html__('Discover', 'tpcore'),
                    ],
                    [
                        'tp_choose_title' => esc_html__('Define', 'tpcore')
                    ],
                    [
                        'tp_choose_title' => esc_html__('Develop', 'tpcore')
                    ],
                ],
                'title_field' => '{{{ tp_choose_title }}}',
            ]
        );
        
        $this->end_controls_section();

        // section column
        $this->tp_columns('col', 'layout-5');

	}

    // style_tab_content
    protected function style_tab_content(){
        $this->tp_section_style_controls('choose_section', 'Section - Style', '.tp-el-section');
        $this->tp_basic_style_controls('section_subtitle', 'Section - Subtitle', '.tp-el-subtitle', ['layout-1', 'layout-2', 'layout-3']);
        $this->tp_basic_style_controls('section_title', 'Section - Title', '.tp-el-title', ['layout-1', 'layout-2', 'layout-3']);
        $this->tp_basic_style_controls('section_desc', 'Section - Description', '.tp-el-content', ['layout-1', 'layout-2', 'layout-3']);

        # repeater 
        $this->tp_icon_style('rep_icon_style', 'Repeater Icon/Image/SVG', '.tp-el-rep-icon', ['layout-3', 'layout-4', 'layout-5', 'layout-6']);
        $this->tp_link_controls_style('rep_num_style', 'Repeater Number', '.tp-el-rep-num', 'layout-1');
        $this->tp_basic_style_controls('rep_subtitle_style', 'Repeater Subtitle', '.tp-el-rep-subtitle', ['layout-2', 'layout-3']);
        $this->tp_basic_style_controls('rep_title_style', 'Repeater Title', '.tp-el-rep-title', ['layout-1', 'layout-2', 'layout-3', 'layout-4', 'layout-5', 'layout-6']);
        $this->tp_basic_style_controls('rep_des_style', 'Repeater Description', '.tp-el-rep-des', ['layout-4', 'layout-5', 'layout-6']);
        $this->tp_basic_style_controls('rep_addi_style', 'Repeater Additional Info', '.tp-el-rep-addi', 'layout-2');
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

<?php if ( $settings['tp_design_style']  == 'layout-2' ) : 
    // shape image
    if ( !empty($settings['tp_image']['url']) ) {
        $tp_bg_image = !empty($settings['tp_image']['id']) ? wp_get_attachment_image_url( $settings['tp_image']['id'], 'full') : $settings['tp_image']['url'];
        $tp_bg_image_alt = get_post_meta($settings["tp_image"]["id"], "_wp_attachment_image_alt", true);
    }

    $this->add_render_attribute('title_args', 'class', 'tp-section-title tp-el-title');
?>

      <div class="tp-choose-2-area p-relative fix pt-110 pb-115 tp-el-section">
         <div class="tp-choose-2-shape-1 d-none d-lg-block">
            <img src="<?php echo get_template_directory_uri(); ?> /assets/img/choose/shape-2-1.png" alt="">
         </div>
         <div class="tp-choose-2-shape-2 d-none d-xxl-block">
            <img src="<?php echo get_template_directory_uri(); ?> /assets/img/choose/shape-2-2.png" alt="">
         </div>
         <?php if ( !empty($tp_bg_image) ) : ?>
         <div class="tp-choose-2-bg" style="background-image:url(<?php echo esc_url($tp_bg_image); ?>"></div>
         <?php endif; ?> 
         <div class="container">
            <div class="row">
               <div class="col-xl-6 col-lg-6">
                  <div class="tp-choose-2-item z-index-3">
                     <div class="tp-choose-2-section-box mb-25">
                        <?php if ( !empty($settings['tp_choose_sub_title']) ) : ?>
                        <span class="tp-section-subtitle text-color"><?php echo tp_kses($settings['tp_choose_sub_title']); ?></span>
                        <?php endif; ?>
                        <?php
                        if ( !empty($settings['tp_choose_title' ]) ) :
                            printf( '<%1$s %2$s>%3$s</%1$s>',
                            tag_escape( $settings['tp_choose_title_tag'] ),
                            $this->get_render_attribute_string( 'title_args' ),
                            tp_kses( $settings['tp_choose_title' ] )
                            );
                        endif;
                        ?>
                     </div>
                     <?php if ( !empty($settings['tp_choose_description']) ) : ?>
                     <div class="tp-choose-2-text mb-45">
                        <p class="pb-15 tp-el-content"><?php echo tp_kses( $settings['tp_choose_description'] ); ?></p>
                     </div>
                     <?php endif; ?>
                     <div class="tp-choose-2-icon-wrap">
                        <?php foreach ($settings['tp_choose_list'] as $key => $item) : ?>    
                        <div class="tp-choose-2-icon-box mb-30 d-flex align-items-start">
                           <div class="tp-choose-2-icon">
                            <?php if($item['tp_box_icon_type'] == 'icon') : ?>
                            <?php if (!empty($item['tp_box_icon']) || !empty($item['tp_box_selected_icon']['value'])) : ?>
                            <span class="tp-el-rep-icon">
                                <?php tp_render_icon($item, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                            </span>
                            <?php endif; ?>

                            <?php elseif( $item['tp_box_icon_type'] == 'image' ) : ?>
                            <?php if (!empty($item['tp_box_icon_image']['url'])): ?>
                            <span class="tp-el-rep-icon">
                                <img src="<?php echo $item['tp_box_icon_image']['url']; ?>"
                                    alt="<?php echo get_post_meta(attachment_url_to_postid($item['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                            </span>
                            <?php endif; ?>
                            <?php else : ?>
                            <?php if (!empty($item['tp_box_icon_svg'])): ?>
                            <span class="tp-el-rep-icon">
                                <?php echo $item['tp_box_icon_svg']; ?>
                            </span>
                            <?php endif; ?>
                            <?php endif; ?>

                           </div>
                           <div class="tp-choose-2-icon-text">
                                <?php if(!empty($item['tp_choose_title'])) : ?>
                                 <h5><?php echo tp_kses($item['tp_choose_title']); ?></h5>
                                 <?php endif; ?>
                                  <?php if(!empty($item['tp_choose_desc'])) : ?>
                                  <p><?php echo tp_kses($item['tp_choose_desc']); ?></p>
                                  <?php endif; ?>
                           </div>
                        </div>
                        <?php endforeach; ?>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>

<?php elseif ( $settings['tp_design_style']  == 'layout-3' ) : 
    // shape image
    if ( !empty($settings['tp_image']['url']) ) {
        $tp_bg_image = !empty($settings['tp_image']['id']) ? wp_get_attachment_image_url( $settings['tp_image']['id'], 'full') : $settings['tp_image']['url'];
        $tp_bg_image_alt = get_post_meta($settings["tp_image"]["id"], "_wp_attachment_image_alt", true);
    }

    $this->add_render_attribute('title_args', 'class', 'tp-section-title tp-el-title');
?>
  <div class="tp-choose-area tp-choose-space fix p-relative black-bg tp-el-section">
     <div class="tp-choose-shape-1 d-none d-lg-block">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/choose/shape-1-1.png" alt="">
     </div>
     <div class="tp-choose-shape-2 d-none d-xl-block">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/choose/shape-1-2.png" alt="">
     </div>
     <div class="tp-choose-shape-3 d-none d-md-block">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/choose/shape-1-3.png" alt="">
     </div>
     <div class="tp-choose-shape-4 d-none d-md-block">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/choose/shape-1-4.png" alt="">
     </div>
     <div class="tp-choose-shape-5 d-none d-xl-block">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/choose/shape-1-5.png" alt="">
     </div>
     <div class="container">
        <div class="row">
           <div class="col-xl-6 col-lg-6">
              <div class="tp-choose-content z-index">
                 <div class="tp-choose-section-box mb-30">
                    <?php if ( !empty($settings['tp_choose_sub_title']) ) : ?>
                    <span class="tp-section-subtitle text-color"><?php echo tp_kses($settings['tp_choose_sub_title']); ?></span>
                    <?php endif; ?>

                    <?php
                    if ( !empty($settings['tp_choose_title' ]) ) :
                        printf( '<%1$s %2$s>%3$s</%1$s>',
                        tag_escape( $settings['tp_choose_title_tag'] ),
                        $this->get_render_attribute_string( 'title_args' ),
                        tp_kses( $settings['tp_choose_title' ] )
                        );
                    endif;
                    ?>
                 </div>
                 <?php if ( !empty($settings['tp_choose_description']) ) : ?>
                 <div class="tp-choose-text mb-50">
                    <p><?php echo tp_kses( $settings['tp_choose_description'] ); ?></p>
                 </div>
                 <?php endif; ?>
                 <div class="tp-choose-wrap">
                    <div class="row">
                        <?php foreach ($settings['tp_choose_list'] as $key => $item) : ?>
                       <div class="col-xl-6 col-lg-6 col-md-6 mb-20">
                          <div class="tp-choose-item d-flex align-items-center">
                            <?php if($item['tp_box_icon_type'] == 'icon') : ?>
                            <?php if (!empty($item['tp_box_icon']) || !empty($item['tp_box_selected_icon']['value'])) : ?>
                            <span class="tp-el-rep-icon">
                                <?php tp_render_icon($item, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                            </span>
                            <?php endif; ?>

                            <?php elseif( $item['tp_box_icon_type'] == 'image' ) : ?>
                            <?php if (!empty($item['tp_box_icon_image']['url'])): ?>
                            <span class="tp-el-rep-icon">
                                <img src="<?php echo $item['tp_box_icon_image']['url']; ?>"
                                    alt="<?php echo get_post_meta(attachment_url_to_postid($item['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                            </span>
                            <?php endif; ?>
                            <?php else : ?>
                            <?php if (!empty($item['tp_box_icon_svg'])): ?>
                            <span class="tp-el-rep-icon">
                                <?php echo $item['tp_box_icon_svg']; ?>
                            </span>
                            <?php endif; ?>
                            <?php endif; ?>
                            <?php if(!empty($item['tp_choose_title'])) : ?>
                             <h5 class="tp-choose-item-title"><?php echo tp_kses($item['tp_choose_title']); ?></h5>
                             <?php endif; ?>
                          </div>
                       </div>
                       <?php endforeach; ?>
                    </div>
                 </div>
              </div>
           </div>
        </div>
     </div>
     <?php if ( !empty($tp_bg_image) ) : ?>
     <div class="tp-choose-thumb-box">
        <img src="<?php echo esc_url($tp_bg_image); ?>" alt="">
     </div>
     <?php endif; ?>
  </div>  


<?php else: 
    // shape image
    if ( !empty($settings['tp_image']['url']) ) {
        $tp_bg_image = !empty($settings['tp_image']['id']) ? wp_get_attachment_image_url( $settings['tp_image']['id'], 'full') : $settings['tp_image']['url'];
        $tp_bg_image_alt = get_post_meta($settings["tp_image"]["id"], "_wp_attachment_image_alt", true);
    }

    $this->add_render_attribute('title_args', 'class', 'tp-section-title text-white tp-el-title');
?>

  <div class="tp-choose-3-area p-relative black-bg-2 pt-120 pb-70 tp-el-section">
    <?php if ( !empty($tp_bg_image) ) : ?>
     <div class="tp-choose-3-bg" style="background-image:url(<?php echo esc_url($tp_bg_image); ?>">
        <?php if ( !empty($settings['tp_number']) ) : ?>
        <div class="tp-choose-3-text d-none d-lg-block">
           <span><?php echo tp_kses($settings['tp_content']); ?></span>
           <a href="tel:<?php echo tp_kses($settings['tp_number']); ?>"><?php echo tp_kses($settings['tp_number']); ?></a>
        </div>
        <?php endif; ?>     
     </div>
     <?php endif; ?>   
     <div class="container">
        <div class="row">
           <div class="col-xl-6 col-lg-6 offset-lg-6 offset-xl-6  wow tpfadeRight" data-wow-duration=".9s" data-wow-delay=".7s">
              <div class="tp-choose-content tp-choose-item-wrap z-index">
                 <div class="tp-choose-section-box mb-30">
                    <?php if ( !empty($settings['tp_choose_sub_title']) ) : ?>
                    <span class="tp-section-subtitle text-color"><?php echo tp_kses($settings['tp_choose_sub_title']); ?></span>
                    <?php endif; ?>
                    <?php
                    if ( !empty($settings['tp_choose_title' ]) ) :
                        printf( '<%1$s %2$s>%3$s</%1$s>',
                        tag_escape( $settings['tp_choose_title_tag'] ),
                        $this->get_render_attribute_string( 'title_args' ),
                        tp_kses( $settings['tp_choose_title' ] )
                        );
                    endif;
                    ?>
                 </div>
                 <?php if ( !empty($settings['tp_choose_description']) ) : ?>
                 <div class="tp-choose-text mb-50">
                    <p class="pb-15 tp-el-content"><?php echo tp_kses( $settings['tp_choose_description'] ); ?></p>
                 </div>
                 <?php endif; ?>
                 <div class="tp-choose-wrap">
                    <div class="row">
                        <?php foreach ($settings['tp_choose_list'] as $key => $item) : ?>
                       <div class="col-xl-6 col-lg-6 col-md-6 mb-20">
                          <div class="tp-choose-item d-flex align-items-center">
                            <?php if($item['tp_box_icon_type'] == 'icon') : ?>
                            <?php if (!empty($item['tp_box_icon']) || !empty($item['tp_box_selected_icon']['value'])) : ?>
                            <span class="tp-el-rep-icon">
                                <?php tp_render_icon($item, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                            </span>
                            <?php endif; ?>

                            <?php elseif( $item['tp_box_icon_type'] == 'image' ) : ?>
                            <?php if (!empty($item['tp_box_icon_image']['url'])): ?>
                            <span class="tp-el-rep-icon">
                                <img src="<?php echo $item['tp_box_icon_image']['url']; ?>"
                                    alt="<?php echo get_post_meta(attachment_url_to_postid($item['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                            </span>
                            <?php endif; ?>
                            <?php else : ?>
                            <?php if (!empty($item['tp_box_icon_svg'])): ?>
                            <span class="tp-el-rep-icon">
                                <?php echo $item['tp_box_icon_svg']; ?>
                            </span>
                            <?php endif; ?>
                            <?php endif; ?>
                            <?php if(!empty($item['tp_choose_title'])) : ?>
                             <h5 class="tp-choose-item-title"><?php echo tp_kses($item['tp_choose_title']); ?></h5>
                             <?php endif; ?>
                          </div>
                       </div>
                       <?php endforeach; ?>
                    </div>
                 </div>
              </div>
           </div>
        </div>
     </div>
  </div>

<?php endif; 
	}
}

$widgets_manager->register( new TP_Choose() );