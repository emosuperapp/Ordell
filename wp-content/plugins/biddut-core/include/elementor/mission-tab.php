<?php
namespace TPCore\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Repeater;
use \Elementor\Utils;

use \Elementor\Group_Control_Border;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Group_Control_Text_Shadow;
use \Elementor\Group_Control_Typography;
Use \Elementor\Core\Schemes\Typography;
use \Elementor\Group_Control_Background;
use TPCore\Elementor\Controls\Group_Control_TPBGGradient;


if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Tp Core
 *
 * Elementor widget for hello world.
 *
 * @since 1.0.0
 */
class TP_Mission_Tab extends Widget_Base {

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
		return 'tp-mission-tab';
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
		return __( 'Mission Tab', 'tpcore' );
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

        // title/content
        $this->tp_section_title_render_controls('section', 'Section Title', 'Sub Title', 'your title here', $default_description = 'Hic nesciunt galisum aut dolorem aperiam eum soluta quod ea cupiditate.');

        // fact group 1
        $this->start_controls_section(
            'tp_info',
            [
                'label' => esc_html__('Tab List', 'tpcore'),
                'description' => esc_html__( 'Control all the style settings from Style tab', 'tpcore' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );


        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'tp_info_menu_title', [
                'label' => esc_html__('Menu Title', 'tpcore'),
                'description' => tp_get_allowed_html_desc( 'basic' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Tab Menu', 'tpcore'),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'tp_info_title',
            [
                'label' => esc_html__('Title', 'tpcore'),
                'description' => tp_get_allowed_html_desc( 'intermediate' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('This is title', 'tpcore'),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'tp_info_content',
            [
                'label' => esc_html__('Content List', 'tpcore'),
                'description' => tp_get_allowed_html_desc( 'intermediate' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
            ]
        );

        $repeater->add_control(
            'tp_info_image',
            [
                'label' => esc_html__( 'Choose Image', 'tp-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $repeater->add_control(
            'tp_info_video_url',
            [
                'label' => esc_html__('Video URL', 'tpcore'),
                'description' => tp_get_allowed_html_desc( 'intermediate' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('#', 'tpcore'),
            ]
        );
        
        $this->add_control(
            'tp_info_list',
            [
                'label' => esc_html__('Fact - List', 'tpcore'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'tp_info_menu_title' => esc_html__('Title #01', 'tpcore'),
                    ]
                ],
                'title_field' => '{{{ tp_info_menu_title }}}',
            ]
        );
        $this->end_controls_section();

        
        // _tp_image
		$this->start_controls_section(
            '_tp_image',
            [
                'label' => esc_html__('Thumbnail', 'tp-core'),
                'condition' => [
                    'tp_design_style' => 'layout-1'
                ]
            ]
        );

        $this->add_control(
            'tp_image',
            [
                'label' => esc_html__( 'Choose Image', 'tp-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_control(
            'tp_image2',
            [
                'label' => esc_html__( 'Choose Image 2', 'tp-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );
        
        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'tp_image_size',
                'default' => 'full',
                'exclude' => [
                    'custom'
                ]
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'cta_section',
            [
                'label' => esc_html__( 'CTA Info', 'textdomain' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'cta_title',
            [
                'label' => esc_html__( 'Title', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__( 'For emergency ', 'textdomain' ),
                'placeholder' => esc_html__( 'Type your title here', 'textdomain' ),
            ]
        );
        $this->add_control(
            'cta_number',
            [
                'label' => esc_html__( 'Number', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__( '+999 4545 94569', 'textdomain' ),
                'placeholder' => esc_html__( 'Type your number here', 'textdomain' ),
                'label_block' => true,
            ]
        );
         $this->end_controls_section(); 
	}

    // style_tab_content
    protected function style_tab_content(){
        $this->tp_section_style_controls('fact_section', 'Section - Style', '.tp-el-section');
        $this->tp_basic_style_controls('section_subtitle', 'Section - Subtitle', '.tp-el-subtitle', 'layout-1');
        $this->tp_basic_style_controls('section_title', 'Section - Title', '.tp-el-title', 'layout-1');
        $this->tp_basic_style_controls('section_desc', 'Section - Description', '.tp-el-content', 'layout-1');
        $this->tp_basic_style_controls('tab_title', 'Tab Button Title', '.tp-el-tab-title', 'layout-1');
        $this->tp_basic_style_controls('tab_num', 'Tab Number', '.tp-el-tab-num', 'layout-1');
        $this->tp_basic_style_controls('tab_content', 'Tab Content', '.tp-el-tab-content', 'layout-1');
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

<?php if ( $settings['tp_design_style']  == 'layout-2' ): ?>

<?php else : 

    // thumbnail
    if ( !empty($settings['tp_image']['url']) ) {
        $tp_image = !empty($settings['tp_image']['id']) ? wp_get_attachment_image_url( $settings['tp_image']['id'], $settings['tp_image_size_size']) : $settings['tp_image']['url'];
        $tp_image_alt = get_post_meta($settings["tp_image"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['tp_image2']['url']) ) {
        $tp_image2 = !empty($settings['tp_image2']['id']) ? wp_get_attachment_image_url( $settings['tp_image2']['id'], $settings['tp_image_size_size']) : $settings['tp_image2']['url'];
        $tp_image_alt2 = get_post_meta($settings["tp_image2"]["id"], "_wp_attachment_image_alt", true);
    }

    $this->add_render_attribute('title_args', 'class', 'tp-section-title-2 tp-el-title');       
?>

  <div class="tp-contact-area">
     <div class="tp-contact-bg p-relative jarallax pt-120 tp-el-section">
        <div class="tp-contact-shape-2 d-none d-xl-block">
           <img src="<?php echo get_template_directory_uri(); ?>/assets/img/contact/shape-1-2.png" alt="">
        </div>
        <div class="container">
           <div class="row">
              <div class="col-xl-6 col-lg-6">
                 <div class="tp-contact-wrap z-index wow tpfadeLeft" data-wow-duration=".9s" data-wow-delay=".5s">
                    <div class="tp-contact-tab mb-50">
                       <ul class="nav nav-tab" id="myTab" role="tablist">
                        <?php foreach ($settings['tp_info_list'] as $key => $item) : 
                            $active = ($key == 0) ? 'active' : '';
                        ?>
                          <li class="nav-items" role="presentation">
                             <button class="nav-link <?php echo esc_attr($active); ?>" id="home-tab-<?php echo esc_attr($key); ?>" data-bs-toggle="tab"
                                data-bs-target="#home-<?php echo esc_attr($key); ?>" type="button" role="tab" aria-controls="home-<?php echo esc_attr($key); ?>"
                                aria-selected="true"><?php echo esc_html($item['tp_info_menu_title']); ?></button>
                          </li>
                          <?php endforeach; ?>
                       </ul>
                    </div>
                    <div class="tp-contact-tab-content">
                       <div class="tab-content" id="myTabContent">
                        <?php foreach ($settings['tp_info_list'] as $key => $item) : 
                            $show_active = ($key == 0) ? 'show active' : '';
                        ?>
                          <div class="tab-pane fade <?php echo esc_attr($show_active); ?>" id="home-<?php echo esc_attr($key); ?>" role="tabpanel"
                             aria-labelledby="home-tab">
                             <div class="row">
                                <div class="col-xl-5 col-lg-5 col-md-5">
                                   <div class="tp-contact-tab-content-left p-relative">
                                      <div class="tp-contact-tab-content-thumb">
                                         <img class="w-100" src="<?php echo esc_url($item['tp_info_image']['url']); ?>" alt="">
                                      </div>
                                      <div class="tp-contact-tab-play-icon">
                                         <a class="popup-video" href="<?php echo esc_url($item['tp_info_video_url']); ?>"><i class="flaticon-play-button"></i></a>
                                      </div>
                                   </div>
                                </div>
                                <div class="col-xl-7 col-lg-7 col-md-7">
                                   <div class="tp-contact-tab-content-right">
                                      <h5 class="tp-contact-tab-content-title"><?php echo esc_html($item['tp_info_title']); ?></h5>
                                      <div class="tp-contact-tab-content-list">
                                         <?php echo tp_kses($item['tp_info_content']); ?>
                                      </div>
                                   </div>
                                </div>
                             </div>
                          </div>
                        <?php endforeach; ?>  
                       </div>
                    </div>
                 </div>
              </div>
              <div class="col-xl-6 col-lg-6">
                 <div class="tp-contact-right-box p-relative z-index">
                    <div class="tp-contact-section-box mb-25">
                    <?php if ( !empty($settings['tp_section_sub_title']) ) : ?>
                       <span class="tp-section-subtitle"><?php echo tp_kses($settings['tp_section_sub_title']); ?></span>
                    <?php endif; ?>
                    <?php
                    if ( !empty($settings['tp_section_title' ]) ) :
                        printf( '<%1$s %2$s>%3$s</%1$s>',
                        tag_escape( $settings['tp_section_title_tag'] ),
                        $this->get_render_attribute_string( 'title_args' ),
                        tp_kses( $settings['tp_section_title' ] )
                        );
                    endif;
                    ?>
                    </div>
                    <div class="tp-contact-text">
                    <?php if ( !empty($settings['tp_section_description']) ) : ?>
                    <p class="mb-35 tp-el-content"><?php echo tp_kses( $settings['tp_section_description'] ); ?></p>
                    <?php endif; ?>
                      <?php if ( !empty($settings['cta_number']) ) : ?>
                       <div class="tp-contact-right-tel-box">
                          <div class="tp-contact-right-tel-icon d-flex align-items-center">
                             <i class="flaticon-phone-call"></i>
                             <div class="tp-contact-right-tel-content">
                                <span><?php echo tp_kses( $settings['cta_title'] ); ?></span>
                                <a href="tel:<?php echo tp_kses( $settings['cta_number'] ); ?>"><?php echo tp_kses( $settings['cta_number'] ); ?></a>
                             </div>
                          </div>
                       </div>
                       <?php endif; ?>
                    </div>
                    <div class="tp-contact-shape-1">
                       <img src="<?php echo get_template_directory_uri(); ?>/assets/img/contact/shape-1-1.png" alt="">
                    </div>
                 </div>
              </div>
           </div>
        </div>
     </div>
  </div>


<section class="analysis__area pb-80 tp-el-section d-none">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="tpsection__content text-center mb-70">
                    <?php if ( !empty($settings['tp_section_sub_title']) ) : ?>
                    <div class="tpbanner__sub-title mb-15">
                        <span class="tp-el-subtitle"><?php echo tp_kses($settings['tp_section_sub_title']); ?></span>
                        <i>
                            <svg width="200" height="43" viewBox="0 0 200 43" fill="none"
                                xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <rect width="200" height="42.2222" fill="url(#pattern2)" fill-opacity="0.06" />
                                <defs>
                                    <pattern id="pattern2" patternContentUnits="objectBoundingBox" width="1" height="1">
                                        <use xlink:href="#image0_929_1201"
                                            transform="translate(-0.0596774) scale(0.00612903 0.02)" />
                                    </pattern>
                                    <image id="image0_929_1201" width="180" height="50"
                                        xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAALQAAAAyCAYAAAD1JPH3AAAAGXRFWHRTb2Z0d2FyZQBBZG9iZSBJbWFnZVJlYWR5ccllPAAAAyZpVFh0WE1MOmNvbS5hZG9iZS54bXAAAAAAADw/eHBhY2tldCBiZWdpbj0i77u/IiBpZD0iVzVNME1wQ2VoaUh6cmVTek5UY3prYzlkIj8+IDx4OnhtcG1ldGEgeG1sbnM6eD0iYWRvYmU6bnM6bWV0YS8iIHg6eG1wdGs9IkFkb2JlIFhNUCBDb3JlIDcuMS1jMDAwIDc5LmVkYTJiM2ZhYywgMjAyMS8xMS8xNy0xNzoyMzoxOSAgICAgICAgIj4gPHJkZjpSREYgeG1sbnM6cmRmPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5LzAyLzIyLXJkZi1zeW50YXgtbnMjIj4gPHJkZjpEZXNjcmlwdGlvbiByZGY6YWJvdXQ9IiIgeG1sbnM6eG1wTU09Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9tbS8iIHhtbG5zOnN0UmVmPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvc1R5cGUvUmVzb3VyY2VSZWYjIiB4bWxuczp4bXA9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC8iIHhtcE1NOkRvY3VtZW50SUQ9InhtcC5kaWQ6RUMyMzkwQTczMTM3MTFFRDg3NUZBOUZCRDk1MThFMTMiIHhtcE1NOkluc3RhbmNlSUQ9InhtcC5paWQ6RUMyMzkwQTYzMTM3MTFFRDg3NUZBOUZCRDk1MThFMTMiIHhtcDpDcmVhdG9yVG9vbD0iQWRvYmUgUGhvdG9zaG9wIDIzLjEgKFdpbmRvd3MpIj4gPHhtcE1NOkRlcml2ZWRGcm9tIHN0UmVmOmluc3RhbmNlSUQ9InhtcC5paWQ6MjFBQkIwMjIzMTA2MTFFREEzRkNBQzVFOTRFRTVERTgiIHN0UmVmOmRvY3VtZW50SUQ9InhtcC5kaWQ6MjFBQkIwMjMzMTA2MTFFREEzRkNBQzVFOTRFRTVERTgiLz4gPC9yZGY6RGVzY3JpcHRpb24+IDwvcmRmOlJERj4gPC94OnhtcG1ldGE+IDw/eHBhY2tldCBlbmQ9InIiPz5lgZ3iAAAB2ElEQVR42uzd7U3CUBiA0Wr4DxvQDWQE4gS6gSO6ibhB2aBMoCG5ja83pVRaSSnnJE2/MII+t7386sPz21dxQ1ZpKdNSpPUynItL/nNd6rSc2t6n/Sot+TYTsJhgrJsU6TqLt7zS779EE3ad1vuwvwuDg5kF3QQao92E47fq3ICrQ/RN8LsQPBMPOob7lEV8j5o7z6Yj+Cbwzyx+U5orB32MdCvcwcFv0/ZLx5SmubrHAVCZ0lwW9CrEu07rcsC8k/GmNPk8vg7hx2P13K/4fYP+6LhdcjvR5wMgrmP0h5bXxdecmjadu1N0ffFuOxc/zzKcP65fhwQt5nkOgGJu08NH/1cEDYIGQYOgETQIGgQNggZBI2gQNAgaBA2CRtAgaBA0CBoEjaBB0CBoEDQIGkGDoEHQIGgQNIIGQYOgQdAgaAQNE7aY+Ptre7JSn6ct9VWe2UfQvx4XFuPbZ+fz1/5HsGPEHh831mw359bhWH6OCQf9Xvw8v67OQmyLcg6GfJ4Yd769Dvviv+yuXQ0N+tXf8aKpUtUz/rJlvWw5Pmf5RfIQ7vJV0fO55wvtTSL+3R+mQasTd4BlyzRpdeWBEKeL+aC+yt1d0PczDSpH/PJbjfi+RvUtwADssXzgKiX3gwAAAABJRU5ErkJggg==" />
                                </defs>
                            </svg>
                        </i>
                    </div>
                    <?php endif; ?>
                    <?php
                    if ( !empty($settings['tp_section_title' ]) ) :
                        printf( '<%1$s %2$s>%3$s</%1$s>',
                        tag_escape( $settings['tp_section_title_tag'] ),
                        $this->get_render_attribute_string( 'title_args' ),
                        tp_kses( $settings['tp_section_title' ] )
                        );
                    endif;
                    ?>
                    <?php if ( !empty($settings['tp_section_description']) ) : ?>
                    <p class="tp-el-content"><?php echo tp_kses( $settings['tp_section_description'] ); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="tpanalysis-chart p-relatives pb-60">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="tpanalysis-different">

                        <?php if(!empty($settings['tp_info_btn1'])) : ?>
                        <label class="analisis-toggler  analisis-toggler--is-active tp-el-tab-title" id="filt-monthly-seo">
                            <?php echo tp_kses($settings['tp_info_btn1']); ?>
                        </label>
                        <?php endif; ?>

                        <div class="analisis-toggle">
                            <input type="checkbox" id="switcher-seo" class="analisis-check">
                            <b class="analisis-switch"></b>
                        </div>

                        <?php if(!empty($settings['tp_info_btn2'])) : ?>
                        <label class="analisis-toggler tp-el-tab-title" id="filt-yearly-seo">
                            <?php echo tp_kses($settings['tp_info_btn2']); ?>
                        </label>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
            <div class="tpanalysis-shape d-none d-lg-block">
                <?php if(!empty($tp_image)) : ?>
                <div class="tpanalysis-shape-one">
                    <img src="<?php echo esc_url($tp_image); ?>" alt="<?php echo esc_attr($tp_image_alt); ?>">
                </div>
                <?php endif; ?>
                <?php if(!empty($tp_image2)) : ?>
                <div class="tpanalysis-shape-two">
                    <img src="<?php echo esc_url($tp_image2); ?>" alt="<?php echo esc_attr($tp_image_alt2); ?>">
                </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-12">
                <div class="tpseo-analisis">
                    <div id="monthly-seo" class="wrapper-full">
                        <div class="tpanalysis__wrapper">
                            <div class="row">

                                <?php foreach ($settings['tp_info_list'] as $key => $item) : ?>
                                <div class="col-lg-4 col-md-4">
                                    <div class="tpanalysis__catagory ml-20 mb-40">
                                        <div class="tpanalysis__item">
                                            <h3 class="tpanalysis__count mb-10 tp-el-tab-num"><span data-purecounter-duration="1"
                                                    data-purecounter-end="<?php echo esc_attr($item['tp_info_number']); ?>"
                                                    class="purecounter"><?php echo tp_kses($item['tp_info_number']); ?></span><?php echo $item['tp_info_after'] ? $item['tp_info_after'] : NULL;  ?></h3>
                                            <?php if(!empty($item['tp_info_title'])) : ?>
                                            <p class="tp-el-tab-content"><?php echo tp_kses($item['tp_info_title']); ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <div id="hourly-seo" class="wrapper-full analisis-hide">
                        <div class="tpanalysis__wrapper">
                            <div class="row">

                                <?php foreach ($settings['tp_info_list2'] as $key => $item) : ?>
                                <div class="col-lg-4 col-md-4">
                                    <div class="tpanalysis__catagory ml-20 mb-40">
                                        <div class="tpanalysis__item">
                                            <h3 class="tpanalysis__count mb-10 tp-el-tab-num"><span data-purecounter-duration="1"
                                                    data-purecounter-end="<?php echo esc_attr($item['tp_info_number2']); ?>"
                                                    class="purecounter"><?php echo tp_kses($item['tp_info_number2']); ?></span><?php echo $item['tp_info_after2'] ? $item['tp_info_after2'] : NULL;  ?></h3>
                                            <?php if(!empty($item['tp_info_title2'])) : ?>
                                            <p class="tp-el-tab-content"><?php echo tp_kses($item['tp_info_title2']); ?></p>
                                            <?php endif; ?>
                                        </div>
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
</section>

<?php endif; 
        
	}
}

$widgets_manager->register( new TP_Mission_Tab() );