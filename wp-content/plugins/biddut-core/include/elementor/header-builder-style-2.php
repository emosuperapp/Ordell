<?php
namespace TPCore\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use \Elementor\Utils;
use \Elementor\Control_Media;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Group_Control_Border;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Group_Control_Text_Shadow;
use \Elementor\Group_Control_Typography;
Use \Elementor\Core\Schemes\Typography;
use \Elementor\Group_Control_Background;
use \Elementor\Repeater;


if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Tp Core
 *
 * Elementor widget for hello world.
 *
 * @since 1.0.0
 */
class TP_Header_02 extends Widget_Base {

    use \TPCore\Widgets\TPCoreElementFunctions;
    use \TPCore\Widgets\tpTraitBuilder;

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
		return 'tp-header2';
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
		return __( 'Header Builder 2', 'tpcore' );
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
     * Menu index.
     *
     * @access protected
     * @var $nav_menu_index
     */
    protected $nav_menu_index = 1;

    /**
     * Retrieve the menu index.
     *
     * Used to get index of nav menu.
     *
     * @since 1.3.0
     * @access protected
     *
     * @return string nav index.
     */
    protected function get_nav_menu_index() {
        return $this->nav_menu_index++;
    }

    /**
     * Retrieve the list of available menus.
     *
     * Used to get the list of available menus.
     *
     * @since 1.3.0
     * @access private
     *
     * @return array get WordPress menus list.
     */
    private function get_available_menus() {

        $menus = wp_get_nav_menus();

        $options = [];

        foreach ( $menus as $menu ) {
            $options[ $menu->slug ] = $menu->name;
        }

        return $options;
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


        // layout Panel
        $this->start_controls_section(
            'tp_header_top',
            [
                'label' => esc_html__('Header Info', 'tpcore'),
            ]
        ); 
            
        $this->add_control(
            'tp_header_top_switch',
            [
                'label' => esc_html__( 'Header Top Switch', 'tpcore' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'tpcore' ),
                'label_off' => esc_html__( 'Hide', 'tpcore' ),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );        
        $this->add_control(
            'tp_header_right_switch',
            [
                'label' => esc_html__( 'Header Right Switch', 'tpcore' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'tpcore' ),
                'label_off' => esc_html__( 'Hide', 'tpcore' ),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );        

        $this->add_control(
            'tp_header_search_switch',
            [
                'label' => esc_html__( 'Header Search Switch', 'tpcore' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'tpcore' ),
                'label_off' => esc_html__( 'Hide', 'tpcore' ),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );  

        $this->add_control(
            'tp_header_trans_switch',
            [
                'label' => esc_html__( 'Header Transparent Switch', 'tpcore' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'tpcore' ),
                'label_off' => esc_html__( 'Hide', 'tpcore' ),
                'return_value' => 'yes',
                'default' => 0,
            ]
        );

        $this->add_control(
            'tp_header_one_active',
            [
                'label' => esc_html__( 'Header One Page Active?', 'tpcore' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'tpcore' ),
                'label_off' => esc_html__( 'Hide', 'tpcore' ),
                'return_value' => 'yes',
                'default' => 0,
            ]
        );  
        $this->end_controls_section();

		// _tp_image
		$this->start_controls_section(
            '_tp_image',
            [
                'label' => esc_html__('Site Logo', 'tp-core'),
            ]
        );
        

        $this->add_control(
            'tp_image',
            [
                'label' => esc_html__( 'Choose Logo', 'tp-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_control(
            'tp_logo_size',
            [
                'label' => esc_html__('Logo Width', 'tpcore'),
                'type' => Controls_Manager::TEXT,
                'default' => __('152', 'tpcore'),
                'label_block' => true,
            ]
        );


        $this->end_controls_section();


        $this->start_controls_section(
            'tp_topbar_secs',
                [
                  'label' => esc_html__( 'Header Topbar Info', 'tpcore' ),
                  'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
                ]
        );

        $this->add_control(
            'tp_address',
            [
                'label' => esc_html__('Address', 'tpcore'),
                'type' => Controls_Manager::TEXT,
                'default' => __('76 San Fransisco Street. New York', 'tpcore'),
                'label_block' => true,
                'description' => tp_get_allowed_html_desc( 'basic' ),
            ]
        );
        $this->add_control(
            'tp_address_url',
            [
                'label' => esc_html__('Address URL', 'tpcore'),
                'type' => Controls_Manager::TEXT,
                'default' => __('#', 'tpcore'),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'tp_topbar_email',
            [
                'label' => esc_html__('Email', 'tpcore'),
                'type' => Controls_Manager::TEXT,
                'default' => __('needhelp@company.com', 'tpcore'),
                'label_block' => true,
                'description' => tp_get_allowed_html_desc( 'basic' ),
            ]
        );

        $this->add_control(
            'tp_topbar_phone',
            [
                'label' => esc_html__('Phone', 'tpcore'),
                'type' => Controls_Manager::TEXT,
                'default' => __('+99 (786) 8765', 'tpcore'),
                'label_block' => true,
                'description' => tp_get_allowed_html_desc( 'basic' ),
            ]
        );

        $this->add_control(
            'tp_topbar_menu',
            [
                'label' => esc_html__('Topbar Menu', 'tpcore'),
                'type' => Controls_Manager::TEXTAREA,
                'label_block' => true,
                'description' => tp_get_allowed_html_desc( 'basic' ),
            ]
        );

        $this->end_controls_section();

		$this->start_controls_section(
            'section_menu',
            [
                'label' => __( 'Menu', 'header-footer-elementor' ),
            ]
        );

        $menus = $this->get_available_menus();

        if ( ! empty( $menus ) ) {
            $this->add_control(
                'menu',
                [
                    'label'        => __( 'Menu', 'header-footer-elementor' ),
                    'type'         => Controls_Manager::SELECT,
                    'options'      => $menus,
                    'default'      => array_keys( $menus )[0],
                    'save_default' => true,
                    /* translators: %s Nav menu URL */
                    'description'  => sprintf( __( 'Go to the <a href="%s" target="_blank">Menus screen</a> to manage your menus.', 'header-footer-elementor' ), admin_url( 'nav-menus.php' ) ),
                ]
            );
        } else {
            $this->add_control(
                'menu',
                [
                    'type'            => Controls_Manager::RAW_HTML,
                    /* translators: %s Nav menu URL */
                    'raw'             => sprintf( __( '<strong>There are no menus in your site.</strong><br>Go to the <a href="%s" target="_blank">Menus screen</a> to create one.', 'header-footer-elementor' ), admin_url( 'nav-menus.php?action=edit&menu=0' ) ),
                    'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
                ]
            );
        }

        $this->add_control(
            'menu_last_item',
            [
                'label'     => __( 'Last Menu Item', 'header-footer-elementor' ),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    'none' => __( 'Default', 'header-footer-elementor' ),
                    'cta'  => __( 'Button', 'header-footer-elementor' ),
                ],
                'default'   => 'none',
                'condition' => [
                    'layout!' => 'expandible',
                ],
            ]
        );

        $this->end_controls_section();


        // Button    
        $this->tp_button_render('header', 'Button',['layout-1']); 


        $this->start_controls_section(
         'tp_offcanvas_secs',
             [
               'label' => esc_html__( 'Offcanvas Controls', 'tpcore' ),
               'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
             ]
        );
        

        $this->add_control(
               'tp_side_logo',
               [
                  'label' => esc_html__( 'Choose Logo', 'tp-core' ),
                  'type' => \Elementor\Controls_Manager::MEDIA,
                  'default' => [
                     'url' => \Elementor\Utils::get_placeholder_image_src(),
                  ],
               ]
         );
         
         $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
               'name'    => 'tp_side_logo_size',
               'label'   => __( 'Image Size', 'header-footer-elementor' ),
               'default' => 'medium',
            ]
         );

         $this->add_control(
            'tp_side_content',
            [
                'label' => esc_html__('Side Content', 'tpcore'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Lorem ipsum dolor sit amet consectetur...', 'tpcore'),
                'label_block' => true,
                'description' => tp_get_allowed_html_desc( 'basic' ),
            ]
        );

         $this->add_control(
            'tp_side_address',
            [
                'label' => esc_html__('Address', 'tpcore'),
                'type' => Controls_Manager::TEXT,
                'default' => __('76 San Fransisco Street. New York', 'tpcore'),
                'label_block' => true,
                'description' => tp_get_allowed_html_desc( 'basic' ),
            ]
        );
        $this->add_control(
            'tp_side_address_url',
            [
                'label' => esc_html__('Address URL', 'tpcore'),
                'type' => Controls_Manager::TEXT,
                'default' => __('#', 'tpcore'),
                'label_block' => true,
            ]
        );


        $this->add_control(
            'tp_ofc_phone',
            [
                'label' => esc_html__('Phone Number', 'tpcore'),
                'type' => Controls_Manager::TEXT,
                'default' => __('0123456789', 'tpcore'),
                'label_block' => true,
                'description' => tp_get_allowed_html_desc( 'basic' ),
            ]
        );


        $this->add_control(
            'tp_ofc_email',
            [
                'label' => esc_html__('Email Address', 'tpcore'),
                'type' => Controls_Manager::TEXT,
                'default' => __('seomy@gmail.com', 'tpcore'),
                'label_block' => true,
                'description' => tp_get_allowed_html_desc( 'basic' ),
            ]
        );

        $this->add_control(
            'tp_ofc_subscribe',
            [
                'label' => esc_html__('Subscribe Shortcode', 'tpcore'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Shortcode here', 'tpcore'),
                'label_block' => true,
            ]
        );
       
        $this->end_controls_section();


        // Social Icon
        $this->start_controls_section(
        'tp_ofc_social_sec',
            [
                'label' => esc_html__( 'Offcanvas Social', 'tpcore' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        
        $repeater = new \Elementor\Repeater();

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
                    ]
                ]
            );
        }

        $repeater->add_control(
            'tp_ofc_social_link',
            [
                'label' => esc_html__('Social Link', 'tpcore'),
                'type' => Controls_Manager::TEXT,
                'default' => __('#', 'tpcore'),
                'label_block' => true,
                'description' => tp_get_allowed_html_desc( 'basic' ),
            ]
        );
            
        $this->add_control(
            'tp_ofc_social_list',
            [
            'label'       => esc_html__( 'Social Icon List', 'tpcore' ),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $repeater->get_controls(),
            'default'     => [
                [
                'tp_ofc_social_link'   => esc_html__( 'fb.com', 'tpcore' ),
                ],
                [
                'tp_ofc_social_link'   => esc_html__( 'tw.com', 'tpcore' ),
                ],
            ],
            ]
        );
           
        $this->end_controls_section();
   

	}

    // style_tab_content
    protected function style_tab_content(){
        $this->tp_section_style_controls('header_section', 'Section - Style', '.tp-el-section');
        $this->tp_icon_style('logo_style', 'Logo', '.tp-el-logo');
        $this->tp_link_controls_style('menu_style', 'Menu', '.tp-el-menu a');
        # offcanvas
        $this->tp_icon_style('off_logo_style', 'Offcanvas Logo', '.tp-el-off-logo');
        $this->tp_link_controls_style('off_num_style', 'Offcanvas Number', '.tp-el-off-num');
        $this->tp_link_controls_style('off_mail_style', 'Offcanvas Email', '.tp-el-off-mail');
        $this->tp_link_controls_style('off_social_style', 'Offcanvas Social', '.tp-el-off-social');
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

        $one_page_active = $settings['tp_header_one_active'] ? 'tp-onepage-menu' : NULL;

      
        $menus = $this->get_available_menus();

        if ( empty( $menus ) ) {
            return false;
        }

        require_once get_parent_theme_file_path(). '/inc/class-navwalker.php';

        $args = [
            'echo'        => false,
            'menu'        => $settings['menu'],
            'menu_class'  => 'tp-nav-menu ' . $one_page_active ,
            'menu_id'     => 'menu-' . $this->get_nav_menu_index() . '-' . $this->get_id(),
            'fallback_cb' => 'Biddut_Navwalker_Class::fallback',
            'container'   => '',
            'walker'         => new Biddut_Navwalker_Class,
        ];

        $menu_html = wp_nav_menu( $args );

        $tp_image = tp_get_img($settings, 'tp_image', 'full', false);
        $tp_side_logo = tp_get_img($settings, 'tp_side_logo', 'full', false);


        $header_btn = $settings['tp_header_trans_switch'] ? "tp-btn hover-2 tp-el-btn" : 'tp-btn tp-el-btn';
        // Link
        if ('2' == $settings['tp_header_btn_link_type']) {
            $this->add_render_attribute('tp-button-arg', 'href', get_permalink($settings['tp_header_btn_page_link']));
            $this->add_render_attribute('tp-button-arg', 'target', '_self');
            $this->add_render_attribute('tp-button-arg', 'rel', 'nofollow');
            $this->add_render_attribute('tp-button-arg', 'class', $header_btn);
        } else {
            if ( ! empty( $settings['tp_header_btn_link']['url'] ) ) {
                $this->add_link_attributes( 'tp-button-arg', $settings['tp_header_btn_link'] );
                $this->add_render_attribute('tp-button-arg', 'class', $header_btn);
            }
        }  


		?>


<header>
      <div class="<?php echo $settings['tp_header_trans_switch'] ? "tp-header-transparent" : NULL; ?>">
         <!-- header top area start -->
         <div class="tp-header-top-area tp-header-top-wrap tp-header-top-space p-relative black-bg">
            <div class="container custom-container-1">
               <div class="row align-items-center">
                  <div class="col-xl-6 col-lg-8 col-md-8 col-sm-6">
                     <div class="tp-header-top-left-box text-center text-md-start">
                        <ul>
                           <?php if ( $settings['tp_address'] ) : ?>
                           <li>
                              <i class="flaticon-pin"></i>
                              <a href="<?php echo esc_attr($settings['tp_address_url']); ?>"><?php echo esc_html($settings['tp_address']); ?></a>
                           </li>
                           <?php endif; ?> 
                           <?php if ( $settings['tp_topbar_email'] ) : ?>
                           <li class="d-none d-md-inline-block">
                              <i class="flaticon-mail-1"></i>
                              <a href="mailto:<?php echo esc_attr($settings['tp_topbar_email']); ?>"><?php echo esc_html($settings['tp_topbar_email']); ?></a>
                           </li>
                           <?php endif; ?> 
                        </ul>
                     </div>
                  </div>
                  <div class="col-xl-6 col-lg-4 col-md-4 col-sm-6 d-none d-sm-block">
                     <div class="tp-header-top-right-box text-end">
                        <ul>
                        <?php if ( $settings['tp_topbar_menu'] ) : ?>
                           <li>
                              <div class="tp-header-top-right-text d-none d-xl-block">
                              
                              <?php echo biddut_kses($settings['tp_topbar_menu']); ?>

                              </div>
                           </li>
                           <?php endif; ?> 
                           <li>
                              <div class="tp-header-top-right-social">
                              <?php foreach($settings['tp_ofc_social_list'] as $item) : if(!empty($item['tp_ofc_social_link'])) : ?>
                                <a class="tp-el-off-social" href="<?php echo esc_url($item['tp_ofc_social_link']); ?>">
                                <?php if($item['tp_box_icon_type'] == 'icon') : ?>
                                    <?php if (!empty($item['tp_box_icon']) || !empty($item['tp_box_selected_icon']['value'])) : ?>
                                    <?php tp_render_icon($item, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                                    <?php endif; ?>
                                <?php elseif( $item['tp_box_icon_type'] == 'image' ) : ?>
                                    <?php if (!empty($item['tp_box_icon_image']['url'])): ?>
                                    <img src="<?php echo $item['tp_box_icon_image']['url']; ?>" alt="<?php echo get_post_meta(attachment_url_to_postid($item['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                                    <?php endif; ?>
                                <?php else : ?>
                                    <?php if (!empty($item['tp_box_icon_svg'])): ?>
                                    <?php echo $item['tp_box_icon_svg']; ?>
                                    <?php endif; ?>
                                <?php endif; ?>
                                </a>
                                <?php endif; endforeach; ?>
                              </div>
                           </li>
                        </ul>
                     </div>
                  </div>
               </div>
            </div>
         </div>      
         <!-- header top area end -->
   
         <!-- header area start -->
         <div id="header-sticky" class="tp-header-area <?php echo $settings['tp_header_trans_switch'] ? "tp-header-style-2" : ''; ?>">
            <div class="container custom-container-1">
               <div class="row align-items-center">
               <?php if(!empty($tp_image)) :?>
                  <div class="col-xxl-2 col-xl-2 col-lg-4 col-md-4 col-6">
                     <div class="tp-header-logo tp-el-logo">
                        <a href="<?php print esc_url( home_url( '/' ) );?>">
                            <img style="width:<?php echo $settings['tp_logo_size']; ?>px" src="<?php echo esc_url($tp_image['tp_image']); ?>" alt="<?php echo esc_attr($tp_image_alt); ?>">
                        </a>
                     </div>
                  </div>
                  <?php endif; ?> 
                  <div class="col-xxl-5 col-xl-6 d-none d-xl-block">
                     <div class="tp-header-main-menu text-end text-xxl-start">
                        <nav class="tp-main-menu-content">
                            <?php echo $menu_html; ?>
                        </nav>
                     </div>
                  </div>
                  
                  <div class="col-xxl-5 col-xl-4 col-lg-8 col-md-8 col-6">
                     <div class="tp-header-right-box">
                        <div class="tp-header-right-action d-flex align-items-center justify-content-end">
   
                           <div class="tp-header-right-icon-action d-none d-lg-block">
                              <div class="tp-header-right-icon d-flex align-items-center">
                              <?php if ( $settings['tp_header_right_switch'] ) : ?>

                                <?php if ( $settings['tp_header_search_switch'] ) : ?>
                                 <button class="search-open-btn"><i class="flaticon-loupe"></i></button>
                                 <?php endif; ?>

                                <?php if ( class_exists( 'WooCommerce' ) ) : 
                                    $cart_num = !is_null(WC()->cart) ?  WC()->cart->cart_contents_count : "0"; 
                                ?>
                                 <div class="tp-header-right-shop p-relative">
                                    <a href="<?php echo wc_get_cart_url(); ?>">
                                       <i class="fa-light fa-bag-shopping"></i>
                                       <span id="tp-cart-item" class="cart__count"><?php echo esc_html($cart_num); ?></span>
                                    </a> 
                                    <div class="mini_shopping_cart_box"><?php woocommerce_mini_cart(); ?></div>
                                 </div>
                                 <?php endif; ?>

                              </div>
                           </div>                        
                           <?php if ( !empty($settings['tp_header_btn_text']) ) : ?>
                           <div class="tp-header-right-btn d-none d-md-block">
                                <a <?php echo $this->get_render_attribute_string( 'tp-button-arg' ); ?>><span><?php echo tp_kses($settings['tp_header_btn_text']); ?></span></a>
                           </div>
                           <?php endif; ?>

                           <?php if ( !empty($settings['tp_topbar_phone']) ) : ?> 
                           <div class="tp-header-right-tel-box d-none d-xxl-block">
                              <div class="tp-header-right-tel-icon d-flex align-items-center">
                                 <i class="flaticon-phone-call"></i>
                                 <div class="tp-header-right-tel-content">
                                    <span><?php echo esc_html__('Talk to an expert','tpcore'); ?> </span>
                                    <a href="tel:+997868765"><span><?php echo esc_html__('Free','tpcore'); ?> </span> <?php echo tp_kses($settings['tp_topbar_phone']); ?></a>
                                 </div>
                              </div>
                           </div>
                           <?php endif; ?>

                           <?php endif; ?>

                           <div class="tp-header-bar d-xl-none">
                              <button class="tp-menu-bar"><i class="fa-sharp fa-regular fa-bars-staggered"></i></button>
                           </div>
                        </div>
                     </div>
                  </div>
                  
               </div>
            </div>
         </div>
         <!-- header area end -->
      </div>
   </header>


<?php include(TPCORE_ELEMENTS_PATH . '/header-side/header-side-1.php'); 

	}
}

$widgets_manager->register( new TP_Header_02() );
