<?php
namespace TPCore\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use \Elementor\Group_Control_Background;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Repeater;
use \Elementor\Utils;
use TPCore\Elementor\Controls\Group_Control_TPBGGradient;
use TPCore\Elementor\Controls\Group_Control_TPGradient;

if (!defined('ABSPATH'))
    exit; // Exit if accessed directly

/**
 * Tp Core
 *
 * Elementor widget for hello world.
 *
 * @since 1.0.0
 */
class TP_Services_Box extends Widget_Base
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
        return 'tp-services-box';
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
        return __('Services Box', 'tpcore');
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
                ],
                'default' => 'layout-1',
            ]
        );

        $this->end_controls_section();

        // Service group
        $this->start_controls_section(
            'tp_services',
            [
                'label' => esc_html__('Services List', 'tpcore'),
                'description' => esc_html__('Control all the style settings from Style tab', 'tpcore'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'repeater_condition',
            [
                'label' => __('Field condition', 'tpcore'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'style_1' => __('Style 1', 'tpcore'),
                    'style_2' => __('Style 2', 'tpcore'),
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
                    'repeater_condition' => ['style_1', 'style_2', 'style_3']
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
                    'repeater_condition' => ['style_1', 'style_2', 'style_3']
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
                    'repeater_condition' => ['style_1', 'style_2', 'style_3']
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
                        'repeater_condition' => ['style_1', 'style_2', 'style_3']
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
                        'repeater_condition' => ['style_1', 'style_2', 'style_3']
                    ]
                ]
            );
        }


        $repeater->add_control(
            'tp_service_title',
            [
                'label' => esc_html__('Title', 'tpcore'),
                'description' => tp_get_allowed_html_desc('basic'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Service Title', 'tpcore'),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'tp_service_des',
            [
                'label' => esc_html__('Description', 'tpcore'),
                'description' => tp_get_allowed_html_desc('basic'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => esc_html__('With this, you get everything you need for a fast website', 'tpcore'),
                'label_block' => true,
                'condition' => [
                    'repeater_condition' => ['style_1', 'style_2', 'style_3', 'style_4']
                ]
            ]
        );

        $repeater->add_control(
            'tp_services_link_switcher',
            [
                'label' => esc_html__('Add Services link', 'tpcore'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'tpcore'),
                'label_off' => esc_html__('No', 'tpcore'),
                'return_value' => 'yes',
                'default' => 'yes',
                'separator' => 'before',
            ]
        );

        $repeater->add_control(
            'tp_service_btn_text',
            [
                'label' => esc_html__('Button Text', 'tpcore'),
                'description' => tp_get_allowed_html_desc('basic'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Learn More', 'tpcore'),
                'label_block' => true,
                'condition' => [
                    'repeater_condition' => ['style_1', 'style_2', 'style_3'],
                    'tp_services_link_switcher' => 'yes'
                ]
            ]
        );

        $repeater->add_control(
            'tp_services_link_type',
            [
                'label' => esc_html__('Service Link Type', 'tpcore'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    '1' => 'Custom Link',
                    '2' => 'Internal Page',
                ],
                'default' => '1',
                'condition' => [
                    'tp_services_link_switcher' => 'yes',
                    'repeater_condition' => ['style_1', 'style_20', 'style_3'],
                ]
            ]
        );

        $repeater->add_control(
            'tp_services_link',
            [
                'label' => esc_html__('Service Link link', 'tpcore'),
                'type' => \Elementor\Controls_Manager::URL,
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
                    'tp_services_link_type' => '1',
                    'tp_services_link_switcher' => 'yes',
                    'repeater_condition' => ['style_1', 'style_20', 'style_3'],
                ]
            ]
        );
        $repeater->add_control(
            'tp_services_page_link',
            [
                'label' => esc_html__('Select Service Link Page', 'tpcore'),
                'type' => \Elementor\Controls_Manager::SELECT2,
                'label_block' => true,
                'options' => tp_get_all_pages(),
                'condition' => [
                    'tp_services_link_type' => '2',
                    'tp_services_link_switcher' => 'yes',
                    'repeater_condition' => ['style_1', 'style_20', 'style_3'],
                ]
            ]
        );

        $repeater->add_control(
            'tp_box_image',
            [
                'label' => esc_html__('Upload Image', 'tpcore'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'repeater_condition' => ['style_1', 'style_3', 'style_4']
                ]
            ]
        );

        $repeater->add_responsive_control(
            'tp_box_padding',
            [
                'label' => esc_html__('Box Padding', 'tpcore'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}}' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'repeater_condition' => ['style_2']
                ]
            ]
        );

        $this->add_control(
            'tp_service_list',
            [
                'label' => esc_html__('Services - List', 'tpcore'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'tp_service_title' => esc_html__('Business Stratagy', 'tpcore'),
                    ],
                    [
                        'tp_service_title' => esc_html__('Website Development', 'tpcore')
                    ],
                    [
                        'tp_service_title' => esc_html__('Marketing & Reporting', 'tpcore')
                    ]
                ],
                'title_field' => '{{{ tp_service_title }}}',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'cta_section',
            [
                'label' => esc_html__('CTA Info', 'tpcore'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                'condition' => [
                    'tp_design_style' => 'layout-4',
                ]
            ]
        );

        $this->add_control(
            'cta_title',
            [
                'label' => esc_html__('Title', 'tpcore'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('For emergency ', 'tpcore'),
                'placeholder' => esc_html__('Type your title here', 'tpcore'),
            ]
        );
        $this->add_control(
            'cta_number',
            [
                'label' => esc_html__('Number', 'tpcore'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('+999 4545 94569', 'tpcore'),
                'placeholder' => esc_html__('Type your number here', 'tpcore'),
                'label_block' => true,
            ]
        );
        $this->end_controls_section();


        // tp_btn_button_group
        $this->start_controls_section(
            'tp_btn_button_group',
            [
                'label' => esc_html__('Button', 'tpcore'),
                'condition' => [
                    'tp_design_style' => 'layout-4'
                ]
            ]
        );

        $this->add_control(
            'tp_btn_button_show',
            [
                'label' => esc_html__('Show Button', 'tpcore'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Show', 'tpcore'),
                'label_off' => esc_html__('Hide', 'tpcore'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'tp_btn_text',
            [
                'label' => esc_html__('Button Text', 'tpcore'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Button Text', 'tpcore'),
                'title' => esc_html__('Enter button text', 'tpcore'),
                'label_block' => true,
                'condition' => [
                    'tp_btn_button_show' => 'yes'
                ],
            ]
        );
        $this->add_control(
            'tp_btn_link_type',
            [
                'label' => esc_html__('Button Link Type', 'tpcore'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '1' => 'Custom Link',
                    '2' => 'Internal Page',
                ],
                'default' => '1',
                'label_block' => true,
                'condition' => [
                    'tp_btn_button_show' => 'yes'
                ],
            ]
        );

        $this->add_control(
            'tp_btn_link',
            [
                'label' => esc_html__('Button link', 'tpcore'),
                'type' => Controls_Manager::URL,
                'dynamic' => [
                    'active' => true,
                ],
                'placeholder' => esc_html__('https://your-link.com', 'tpcore'),
                'show_external' => false,
                'default' => [
                    'url' => '#',
                    'is_external' => true,
                    'nofollow' => true,
                    'custom_attributes' => '',
                ],
                'condition' => [
                    'tp_btn_link_type' => '1',
                    'tp_btn_button_show' => 'yes'
                ],
                'label_block' => true,
            ]
        );
        $this->add_control(
            'tp_btn_page_link',
            [
                'label' => esc_html__('Select Button Page', 'tpcore'),
                'type' => Controls_Manager::SELECT2,
                'label_block' => true,
                'options' => tp_get_all_pages(),
                'condition' => [
                    'tp_btn_link_type' => '2',
                    'tp_btn_button_show' => 'yes'
                ]
            ]
        );

        $this->add_responsive_control(
            'tp_align',
            [
                'label' => esc_html__('Alignment', 'tpcore'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__('Left', 'tpcore'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'tpcore'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__('Right', 'tpcore'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'left',
                'toggle' => false,
                'selectors' => [
                    '{{WRAPPER}} .tp-el-btn' => 'text-align: {{VALUE}};'
                ]
            ]
        );
        $this->end_controls_section();

        // section column
        $this->tp_columns('col', ['layout-1', 'layout-2']);

    }

    // style_tab_content
    protected function style_tab_content()
    {
        $this->tp_section_style_controls('services_section', 'Section - Style', '.tp-el-section');
        $this->tp_basic_style_controls('section_subtitle', 'Section - Subtitle', '.tp-el-subtitle', ['layout-10', 'layout-3', 'layout-5']);
        $this->tp_basic_style_controls('section_title', 'Section - Title', '.tp-el-title', ['layout-10', 'layout-3', 'layout-5']);
        $this->tp_basic_style_controls('section_desc', 'Section - Description', '.tp-el-content', ['layout-10', 'layout-3', 'layout-5']);

        # repeater 
        $this->tp_icon_style('rep_icon_style', 'Repeater Icon/Image/SVG', '.tp-el-rep-icon', ['layout-1', 'layout-2', 'layout-3', 'layout-5', 'layout-6']);
        $this->tp_basic_style_controls('rep_subtitle_style', 'Repeater Subtitle', '.tp-el-rep-subtitle', ['layout-1', 'layout-4']);
        $this->tp_basic_style_controls('rep_title_style', 'Repeater Title', '.tp-el-rep-title', ['layout-1', 'layout-2', 'layout-3', 'layout-4', 'layout-5', 'layout-6', 'layout-7']);
        $this->tp_basic_style_controls('rep_des_style', 'Repeater Description', '.tp-el-rep-des', ['layout-2', 'layout-3', 'layout-5', 'layout-6', 'layout-7']);
        $this->tp_link_controls_style('rep_btn_style', 'Repeater Button', '.tp-el-rep-btn', ['layout-2', 'layout-1', 'layout-4', 'layout-5', 'layout-6', 'layout-7']);

        $this->start_controls_section(
            'tp_icon_box_shape',
            [
                'label' => esc_html__('Shape Bg Style', 'tpcore'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'tp_design_style' => 'layout-1',
                ],
            ]
        );
        $this->add_control(
            'tp_el_shape_color',
            [
                'label' => esc_html__('Shape Bg Color', 'tpcore'),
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

        ?>

        <?php if ($settings['tp_design_style'] == 'layout-2'): ?>

            <div class="tp-service-biddut">

                <div class="row">
                    <?php foreach ($settings['tp_service_list'] as $key => $item):

                        $active = ($key == 1) ? 'active' : '';
                        ?>
                        <div class="elementor-repeater-item-<?php echo esc_attr($item['_id']); ?> tp-el-box-items col-xl-<?php echo esc_attr($settings['tp_col_for_desktop']); ?> col-lg-<?php echo esc_attr($settings['tp_col_for_laptop']); ?> col-md-<?php echo esc_attr($settings['tp_col_for_tablet']); ?> col-<?php echo esc_attr($settings['tp_col_for_mobile']); ?> mb-30  wow tpfadeUp"
                            data-wow-duration=".9s" data-wow-delay=".5s">

                            <div class="tp-step-item-box <?php echo esc_attr($active); ?>">
                                <div class="tp-step-item p-relative text-center">
                                    <div class="tp-step-icon">
                                        <?php if ($item['tp_box_icon_type'] == 'icon'): ?>
                                            <?php if (!empty($item['tp_box_icon']) || !empty($item['tp_box_selected_icon']['value'])): ?>
                                                <span class="tp-el-rep-icon">
                                                    <?php tp_render_icon($item, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                                                </span>
                                            <?php endif; ?>
                                        <?php elseif ($item['tp_box_icon_type'] == 'image'): ?>
                                            <?php if (!empty($item['tp_box_icon_image']['url'])): ?>
                                                <span class="tp-el-rep-icon">
                                                    <img src="<?php echo $item['tp_box_icon_image']['url']; ?>"
                                                        alt="<?php echo get_post_meta(attachment_url_to_postid($item['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                                                </span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <?php if (!empty($item['tp_box_icon_svg'])): ?>
                                                <span class="tp-el-rep-icon">
                                                    <?php echo $item['tp_box_icon_svg']; ?>
                                                </span>
                                            <?php endif; ?>
                                        <?php endif; ?>

                                    </div>

                                    <div class="tp-step-text">
                                        <?php if (!empty($item['tp_service_title'])): ?>
                                            <h5 class="tp-step-title tp-el-rep-title">
                                                <?php echo tp_kses($item['tp_service_title']); ?>
                                            </h5>
                                        <?php endif; ?>

                                        <?php if (!empty($item['tp_service_des'])): ?>
                                            <p class="tp-el-rep-des">
                                                <?php echo tp_kses($item['tp_service_des']); ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>

                                    <?php if (!empty($item['tp_service_btn_text'])): ?>
                                        <div class="tp-step-number">
                                            <span>
                                                <?php echo tp_kses($item['tp_service_btn_text']); ?>
                                            </span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        <?php elseif ($settings['tp_design_style'] == 'layout-3'): ?>
            <div class="tp-service-area tp-service-bg p-relative pt-120 pb-120 tp-el-section">
                <div class="tp-service-shape-2 d-none d-xxl-block">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/service/shape-1-3.png" alt="">
                </div>
                <div class="container">
                    <div class="tp-service-wrap mb-50">
                        <div class="row align-items-end">
                            <div class="col-xl-6 col-lg-6 col-md-9">
                                <div class="tp-service-section-box">
                                    <?php if (!empty($settings['tp_services_sub_title'])): ?>
                                        <span
                                            class="tp-section-subtitle"><?php echo tp_kses($settings['tp_services_sub_title']); ?></span>
                                    <?php endif; ?>
                                    <?php
                                    if (!empty($settings['tp_services_title'])):
                                        printf(
                                            '<%1$s %2$s>%3$s</%1$s>',
                                            tag_escape($settings['tp_services_title_tag']),
                                            $this->get_render_attribute_string('title_args'),
                                            tp_kses($settings['tp_services_title'])
                                        );
                                    endif;
                                    ?>
                                    <?php if (!empty($settings['tp_services_description'])): ?>
                                        <p class="tp-el-content"><?php echo tp_kses($settings['tp_services_description']); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-3">
                                <div class="tp-service-slider-arrow d-flex justify-content-start  justify-content-md-end">
                                    <button class="test-next"><i class="far fa-arrow-left"></i></button>
                                    <button class="test-prev active"><i class="far fa-arrow-right"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="tp-service-wrapper">
                                <div class="swiper-container tp-service-active">
                                    <div class="swiper-wrapper">
                                        <?php foreach ($settings['tp_service_list'] as $key => $item):

                                            $active = ($key == 1) ? 'active' : '';

                                            // Link
                                            if ('2' == $item['tp_services_link_type']) {
                                                $link = get_permalink($item['tp_services_page_link']);
                                                $target = '_self';
                                                $rel = 'nofollow';
                                            } else {
                                                $link = !empty($item['tp_services_link']['url']) ? $item['tp_services_link']['url'] : '';
                                                $target = !empty($item['tp_services_link']['is_external']) ? '_blank' : '';
                                                $rel = !empty($item['tp_services_link']['nofollow']) ? 'nofollow' : '';
                                            }

                                            // thumbnail
                                            if (!empty($item['tp_box_image']['url'])) {
                                                $tp_box_image = !empty($item['tp_box_image']['id']) ? wp_get_attachment_image_url($item['tp_box_image']['id'], 'full') : $item['tp_box_image']['url'];
                                                $tp_box_image_alt = get_post_meta($item["tp_box_image"]["id"], "_wp_attachment_image_alt", true);
                                            }

                                            ?>
                                            <div class="swiper-slide">
                                                <div class="tp-service-item p-relative">
                                                    <div class="tp-service-thumb">
                                                        <img src="<?php echo esc_url($tp_box_image); ?>" alt="">
                                                    </div>
                                                    <div class="tp-service-content-box">
                                                        <div class="tp-service-content fix">
                                                            <div class="tp-service-icon p-relative">
                                                                <?php if ($item['tp_box_icon_type'] == 'icon'): ?>
                                                                    <?php if (!empty($item['tp_box_icon']) || !empty($item['tp_box_selected_icon']['value'])): ?>
                                                                        <span class="tp-el-rep-icon">
                                                                            <?php tp_render_icon($item, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                                                                        </span>
                                                                    <?php endif; ?>
                                                                <?php elseif ($item['tp_box_icon_type'] == 'image'): ?>
                                                                    <?php if (!empty($item['tp_box_icon_image']['url'])): ?>
                                                                        <span class="tp-el-rep-icon">
                                                                            <img src="<?php echo $item['tp_box_icon_image']['url']; ?>"
                                                                                alt="<?php echo get_post_meta(attachment_url_to_postid($item['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                                                                        </span>
                                                                    <?php endif; ?>
                                                                <?php else: ?>
                                                                    <?php if (!empty($item['tp_box_icon_svg'])): ?>
                                                                        <span class="tp-el-rep-icon">
                                                                            <?php echo $item['tp_box_icon_svg']; ?>
                                                                    </div>
                                                                <?php endif; ?>
                                                            <?php endif; ?>
                                                            <div class="tp-service-icon-shape">
                                                                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/service/shape-1-1.png"
                                                                    alt="">
                                                            </div>
                                                        </div>
                                                        <div class="tp-service-text pb-5">
                                                            <h4 class="tp-service-title">
                                                                <?php if ($item['tp_services_link_switcher'] == 'yes'): ?>
                                                                    <a
                                                                        href="<?php echo esc_url($link); ?>"><?php echo tp_kses($item['tp_service_title']); ?></a>
                                                                <?php else: ?>
                                                                    <?php echo tp_kses($item['tp_service_title']); ?>
                                                                <?php endif; ?>
                                                            </h4>
                                                            <?php if (!empty($item['tp_service_des'])): ?>
                                                                <p class="tp-el-rep-des"><?php echo tp_kses($item['tp_service_des']); ?></p>
                                                            <?php endif; ?>
                                                        </div>
                                                        <?php if (!empty($item['tp_service_btn_text'])): ?>
                                                            <div class="tp-service-arrow">
                                                                <a href="<?php echo esc_url($link); ?>"
                                                                    target="<?php echo esc_attr($target); ?>"
                                                                    rel="<?php echo esc_attr($rel); ?>"><?php echo tp_kses($item['tp_service_btn_text']); ?><i
                                                                        class="flaticon-right-arrow"></i></a>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                <div class="tp-service-shape-1">
                                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/service/shape-1-2.png"
                                                        alt="">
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
        <?php elseif ($settings['tp_design_style'] == 'layout-4'):
            $this->add_render_attribute('title_args', 'class', 'tp-section-title tp-el-title');
            // Link
            if ('2' == $settings['tp_btn_link_type']) {
                $this->add_render_attribute('tp-button-arg', 'href', get_permalink($settings['tp_btn_page_link']));
                $this->add_render_attribute('tp-button-arg', 'target', '_self');
                $this->add_render_attribute('tp-button-arg', 'rel', 'nofollow');
                $this->add_render_attribute('tp-button-arg', 'class', 'tp-btn tp-el-btn');
            } else {
                if (!empty($settings['tp_btn_link']['url'])) {
                    $this->add_link_attributes('tp-button-arg', $settings['tp_btn_link']);
                    $this->add_render_attribute('tp-button-arg', 'class', 'tp-btn tp-el-btn');
                }
            }

            ?>
            <div class="tp-service-4-area p-relative fix grey-bg pt-120 pb-120 z-index tp-el-sections">
                <div class="tp-service-4-shape-1 d-none d-xxl-block">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/service/shape-4-1.png" alt="">
                </div>
                <div class="container">
                    <div class="tp-service-4-top-box pb-70">
                        <div class="row align-items-end">
                            <div class="col-xl-6">
                                <div class="tp-service-4-section-box">
                                    <?php if (!empty($settings['tp_services_sub_title'])): ?>
                                        <span
                                            class="tp-section-subtitle"><?php echo tp_kses($settings['tp_services_sub_title']); ?></span>
                                    <?php endif; ?>
                                    <?php
                                    if (!empty($settings['tp_services_title'])):
                                        printf(
                                            '<%1$s %2$s>%3$s</%1$s>',
                                            tag_escape($settings['tp_services_title_tag']),
                                            $this->get_render_attribute_string('title_args'),
                                            tp_kses($settings['tp_services_title'])
                                        );
                                    endif;
                                    ?>
                                    <?php if (!empty($settings['tp_services_description'])): ?>
                                        <p class="tp-el-content"><?php echo tp_kses($settings['tp_services_description']); ?></p>
                                    <?php endif; ?>

                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="tp-service-4-right-box d-flex justify-content-lg-end">


                                    <?php if (!empty($settings['tp_btn_text'])): ?>
                                        <div
                                            class="tp-header-right-btn d-none d-md-block <?php echo esc_attr($settings['tp_align']); ?>">
                                            <a <?php echo $this->get_render_attribute_string('tp-button-arg'); ?>><span><?php echo tp_kses($settings['tp_btn_text']); ?></span></a>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (!empty($settings['cta_number'])): ?>
                                        <div class="tp-header-right-tel-box d-none d-xxl-block">
                                            <div class="tp-header-right-tel-icon d-flex align-items-center">
                                                <i class="flaticon-phone-call"></i>
                                                <div class="tp-header-right-tel-content">
                                                    <span><?php echo tp_kses($settings['cta_title']); ?> </span>
                                                    <a href="tel:<?php echo tp_kses($settings['cta_number']); ?>"><span>Free</span>
                                                        <?php echo tp_kses($settings['cta_number']); ?></a>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="container custom-container-5">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="tp-service-4-wrapper">
                                <div class="swiper-container tp-service-4-active">
                                    <div class="swiper-wrapper">
                                        <?php foreach ($settings['tp_service_list'] as $key => $item):

                                            $active = ($key == 1) ? 'active' : '';

                                            // Link
                                            if ('2' == $item['tp_services_link_type']) {
                                                $link = get_permalink($item['tp_services_page_link']);
                                                $target = '_self';
                                                $rel = 'nofollow';
                                            } else {
                                                $link = !empty($item['tp_services_link']['url']) ? $item['tp_services_link']['url'] : '';
                                                $target = !empty($item['tp_services_link']['is_external']) ? '_blank' : '';
                                                $rel = !empty($item['tp_services_link']['nofollow']) ? 'nofollow' : '';
                                            }

                                            // thumbnail
                                            if (!empty($item['tp_box_image']['url'])) {
                                                $tp_box_image = !empty($item['tp_box_image']['id']) ? wp_get_attachment_image_url($item['tp_box_image']['id'], 'full') : $item['tp_box_image']['url'];
                                                $tp_box_image_alt = get_post_meta($item["tp_box_image"]["id"], "_wp_attachment_image_alt", true);
                                            }

                                            ?>
                                            <div class="swiper-slide">
                                                <div class="tp-service-4-item p-relative">
                                                    <?php if (!empty($tp_box_image)): ?>
                                                        <div class="tp-service-4-item-bg">
                                                            <img src="<?php echo esc_url($tp_box_image); ?>" alt="">
                                                        </div>
                                                    <?php endif; ?>
                                                    <div class="tp-service-4-content-wrap d-flex justify-content-between flex-column">
                                                        <div class="tp-service-4-text">
                                                            <?php if (!empty($item['tp_service_des'])): ?>
                                                                <p class="tp-el-rep-des"><?php echo tp_kses($item['tp_service_des']); ?></p>
                                                            <?php endif; ?>
                                                            <h5 class="tp-service-4-title-1 title-transparent">
                                                                <?php echo tp_kses($item['tp_service_title']); ?>
                                                            </h5>
                                                        </div>
                                                        <div
                                                            class="tp-service-4-title-box d-flex justify-content-between align-items-end">
                                                            <h5 class="tp-service-4-title-2"><a
                                                                    href="<?php echo esc_url($link); ?>"><?php echo tp_kses($item['tp_service_title']); ?></a>
                                                            </h5>
                                                            <h5 class="tp-service-4-title-3 title-transparent ">GO</h5>
                                                            <div class="tp-service-4-icon">
                                                                <a href="<?php echo esc_url($link); ?>"><i
                                                                        class="flaticon-right-arrow"></i></a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <div class="tp-scrollbar"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <?php elseif ($settings['tp_design_style'] == 'layout-5'):
            $this->add_render_attribute('title_args', 'class', 'tp-section-title tp-el-title');
            // Link
            if ('2' == $settings['tp_btn_link_type']) {
                $this->add_render_attribute('tp-button-arg', 'href', get_permalink($settings['tp_btn_page_link']));
                $this->add_render_attribute('tp-button-arg', 'target', '_self');
                $this->add_render_attribute('tp-button-arg', 'rel', 'nofollow');
                $this->add_render_attribute('tp-button-arg', 'class', 'tp-btn tp-el-btn');
            } else {
                if (!empty($settings['tp_btn_link']['url'])) {
                    $this->add_link_attributes('tp-button-arg', $settings['tp_btn_link']);
                    $this->add_render_attribute('tp-button-arg', 'class', 'tp-btn tp-el-btn');
                }
            }

            ?>

            <div class="tp-service-area tp-service-bg p-relative pt-120 pb-90 tp-el-section">
                <div class="tp-service-shape-2 d-none d-xxl-block">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/service/shape-1-3.png" alt="">
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="tp-service-section-box text-center mb-50">
                                <?php if (!empty($settings['tp_services_sub_title'])): ?>
                                    <span class="tp-section-subtitle"><?php echo tp_kses($settings['tp_services_sub_title']); ?></span>
                                <?php endif; ?>
                                <?php
                                if (!empty($settings['tp_services_title'])):
                                    printf(
                                        '<%1$s %2$s>%3$s</%1$s>',
                                        tag_escape($settings['tp_services_title_tag']),
                                        $this->get_render_attribute_string('title_args'),
                                        tp_kses($settings['tp_services_title'])
                                    );
                                endif;
                                ?>
                                <?php if (!empty($settings['tp_services_description'])): ?>
                                    <p class="tp-el-content"><?php echo tp_kses($settings['tp_services_description']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <?php foreach ($settings['tp_service_list'] as $key => $item):

                            $active = ($key == 1) ? 'active' : '';

                            // Link
                            if ('2' == $item['tp_services_link_type']) {
                                $link = get_permalink($item['tp_services_page_link']);
                                $target = '_self';
                                $rel = 'nofollow';
                            } else {
                                $link = !empty($item['tp_services_link']['url']) ? $item['tp_services_link']['url'] : '';
                                $target = !empty($item['tp_services_link']['is_external']) ? '_blank' : '';
                                $rel = !empty($item['tp_services_link']['nofollow']) ? 'nofollow' : '';
                            }

                            // thumbnail
                            if (!empty($item['tp_box_image']['url'])) {
                                $tp_box_image = !empty($item['tp_box_image']['id']) ? wp_get_attachment_image_url($item['tp_box_image']['id'], 'full') : $item['tp_box_image']['url'];
                                $tp_box_image_alt = get_post_meta($item["tp_box_image"]["id"], "_wp_attachment_image_alt", true);
                            }

                            ?>
                            <div class="col-xl-4 col-lg-4 col-md-6 mb-30  wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".3s">
                                <div class="tp-service-item p-relative">
                                    <div class="tp-service-thumb">
                                        <img src="<?php echo esc_url($tp_box_image); ?>" alt="">
                                    </div>
                                    <div class="tp-service-content-box">
                                        <div class="tp-service-content fix">
                                            <div class="tp-service-icon p-relative">
                                                <?php if ($item['tp_box_icon_type'] == 'icon'): ?>
                                                    <?php if (!empty($item['tp_box_icon']) || !empty($item['tp_box_selected_icon']['value'])): ?>
                                                        <span class="tp-el-rep-icon">
                                                            <?php tp_render_icon($item, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                                                        </span>
                                                    <?php endif; ?>
                                                <?php elseif ($item['tp_box_icon_type'] == 'image'): ?>
                                                    <?php if (!empty($item['tp_box_icon_image']['url'])): ?>
                                                        <span class="tp-el-rep-icon">
                                                            <img src="<?php echo $item['tp_box_icon_image']['url']; ?>"
                                                                alt="<?php echo get_post_meta(attachment_url_to_postid($item['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                                                        </span>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <?php if (!empty($item['tp_box_icon_svg'])): ?>
                                                        <span class="tp-el-rep-icon">
                                                            <?php echo $item['tp_box_icon_svg']; ?>
                                                    </div>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                            <div class="tp-service-icon-shape">
                                                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/service/shape-1-1.png"
                                                    alt="">
                                            </div>
                                        </div>
                                        <div class="tp-service-text pb-5">
                                            <h4 class="tp-service-title">
                                                <?php if ($item['tp_services_link_switcher'] == 'yes'): ?>
                                                    <a
                                                        href="<?php echo esc_url($link); ?>"><?php echo tp_kses($item['tp_service_title']); ?></a>
                                                <?php else: ?>
                                                    <?php echo tp_kses($item['tp_service_title']); ?>
                                                <?php endif; ?>
                                            </h4>
                                            <?php if (!empty($item['tp_service_des'])): ?>
                                                <p class="tp-el-rep-des"><?php echo tp_kses($item['tp_service_des']); ?></p>
                                            <?php endif; ?>
                                        </div>
                                        <?php if (!empty($item['tp_service_btn_text'])): ?>
                                            <div class="tp-service-arrow">
                                                <a href="<?php echo esc_url($link); ?>" target="<?php echo esc_attr($target); ?>"
                                                    rel="<?php echo esc_attr($rel); ?>"><?php echo tp_kses($item['tp_service_btn_text']); ?><i
                                                        class="flaticon-right-arrow"></i></a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="tp-service-shape-1">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/service/shape-1-2.png" alt="">
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            </div>

        <?php else:
            $this->add_render_attribute('title_args', 'class', 'tp-section-title tp-el-title');
            ?>

            <div class="tp-service-biddut">

                <div class="row">
                    <?php foreach ($settings['tp_service_list'] as $key => $item):

                        $active = ($key == 1) ? 'active' : '';

                        // Link
                        if ('2' == $item['tp_services_link_type']) {
                            $link = get_permalink($item['tp_services_page_link']);
                            $target = '_self';
                            $rel = 'nofollow';
                        } else {
                            $link = !empty($item['tp_services_link']['url']) ? $item['tp_services_link']['url'] : '';
                            $target = !empty($item['tp_services_link']['is_external']) ? '_blank' : '';
                            $rel = !empty($item['tp_services_link']['nofollow']) ? 'nofollow' : '';
                        }

                        // thumbnail
                        if (!empty($item['tp_box_image']['url'])) {
                            $tp_box_image = !empty($item['tp_box_image']['id']) ? wp_get_attachment_image_url($item['tp_box_image']['id'], 'full') : $item['tp_box_image']['url'];
                            $tp_box_image_alt = get_post_meta($item["tp_box_image"]["id"], "_wp_attachment_image_alt", true);
                        }

                        ?>
                        <div class="col-xl-<?php echo esc_attr($settings['tp_col_for_desktop']); ?> col-lg-<?php echo esc_attr($settings['tp_col_for_laptop']); ?> col-md-<?php echo esc_attr($settings['tp_col_for_tablet']); ?> col-<?php echo esc_attr($settings['tp_col_for_mobile']); ?> mb-30  wow tpfadeUp"
                            data-wow-duration=".9s" data-wow-delay=".5s">

                            <div class="tp-service-3-item tp-el-section <?php echo esc_attr($active); ?> fix"
                                style="background-image:url(<?php echo esc_url($tp_box_image); ?>);">

                                <div class="tp-service-3-shape-3">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/service/shape-3-2.png" alt="">
                                </div>
                                <div class="tp-service-3-content z-index">
                                    <div class="tp-service-3-icon pb-40">
                                        <?php if ($item['tp_box_icon_type'] == 'icon'): ?>
                                            <?php if (!empty($item['tp_box_icon']) || !empty($item['tp_box_selected_icon']['value'])): ?>
                                                <span class="tp-el-rep-icon">
                                                    <?php tp_render_icon($item, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                                                </span>
                                            <?php endif; ?>
                                        <?php elseif ($item['tp_box_icon_type'] == 'image'): ?>
                                            <?php if (!empty($item['tp_box_icon_image']['url'])): ?>
                                                <span class="tp-el-rep-icon">
                                                    <img src="<?php echo $item['tp_box_icon_image']['url']; ?>"
                                                        alt="<?php echo get_post_meta(attachment_url_to_postid($item['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                                                </span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <?php if (!empty($item['tp_box_icon_svg'])): ?>
                                                <span class="tp-el-rep-icon">
                                                    <?php echo $item['tp_box_icon_svg']; ?>
                                                </span>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="tp-service-3-text pb-30">
                                    <?php if (!empty($item['tp_service_title'])): ?>
                                        <h4 class="tp-service-3-title pb-15 tp-el-rep-title">
                                            <?php if ($item['tp_services_link_switcher'] == 'yes'): ?>
                                                <a href="<?php echo esc_url($link); ?>"><?php echo tp_kses($item['tp_service_title']); ?></a>
                                            <?php else: ?>
                                                <?php echo tp_kses($item['tp_service_title']); ?>
                                            <?php endif; ?>
                                        </h4>
                                    <?php endif; ?>

                                    <?php if (!empty($item['tp_service_des'])): ?>
                                        <p class="tp-el-rep-des"><?php echo tp_kses($item['tp_service_des']); ?></p>
                                    <?php endif; ?>

                                </div>

                                <?php if (!empty($item['tp_service_btn_text'])): ?>
                                    <div>
                                        <a href="<?php echo esc_url($link); ?>"
                                            target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>">
                                            <div class="tp-service-3-link tp-el-rep-btn d-flex justify-content-between">
                                                <span>
                                                    <?php echo tp_kses($item['tp_service_btn_text']); ?>
                                                </span>
                                                <i class="flaticon-right-arrow"></i>
                                            </div>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        <?php endif;
    }
}

$widgets_manager->register(new TP_Services_Box());