<?php
namespace TPCore\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use \Elementor\Group_Control_Background;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Repeater;
use \Elementor\Utils;
use TPCore\Elementor\Controls\Group_Control_TPBGGradient;

if (!defined('ABSPATH'))
    exit; // Exit if accessed directly

/**
 * Tp Core
 *
 * Elementor widget for hello world.
 *
 * @since 1.0.0
 */
class TP_Testimonial2 extends Widget_Base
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
        return 'tp-testimonial-2';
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
        return __('Testimonial 2', 'tpcore');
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


        // Review group
        $this->start_controls_section(
            'review_list',
            [
                'label' => esc_html__('Review List', 'tpcore'),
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
         'tp_el_quote_switch',
         [
           'label'        => esc_html__( 'Quote Switch', 'tpcore' ),
           'type'         => Controls_Manager::SWITCHER,
           'label_on'     => esc_html__( 'Show', 'tpcore' ),
           'label_off'    => esc_html__( 'Hide', 'tpcore' ),
           'return_value' => 'yes',
           'default'      => 'yes',
                'condition' => [
                    'repeater_condition' => ['style_2']
                ]
         ]
        );

        // rating
        $repeater->add_control(
            'tp_testi_rating',
            [
                'label' => esc_html__('Select Rating Count', 'tpcore'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '1' => esc_html__('1 Star', 'tpcore'),
                    '2' => esc_html__('2 Star', 'tpcore'),
                    '3' => esc_html__('3 Star', 'tpcore'),
                    '4' => esc_html__('4 Star', 'tpcore'),
                    '5' => esc_html__('5 Star', 'tpcore'),
                ],
                'default' => '5',
                'condition' => [
                    'repeater_condition' => ['style_1', 'style_2', 'style_5', 'style_6', 'style_7']
                ]
            ]
        );

        $repeater->add_control(
            'reviewer_image',
            [
                'label' => esc_html__('Reviewer Image', 'tpcore'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'dynamic' => [
                    'active' => true,
                ],
                'condition' => [
                    'repeater_condition' => ['style_1', 'style_2', 'style_4', 'style_5', 'style_6']
                ]
            ]
        );
        $repeater->add_control(
            'review_content',
            [
                'label' => esc_html__('Review Content', 'tpcore'),
                'type' => Controls_Manager::TEXTAREA,
                'rows' => 10,
                'default' => 'Aklima The standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections Bonorum et Malorum original.',
                'placeholder' => esc_html__('Type your review content here', 'tpcore'),
            ]
        );
        $repeater->add_control(
            'reviewer_name',
            [
                'label' => esc_html__('Reviewer Name', 'tpcore'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Rasalina William', 'tpcore'),
                'label_block' => true,
                'condition' => [
                    'repeater_condition' => ['style_1', 'style_2', 'style_3', 'style_5', 'style_7']
                ]
            ]
        );

        $repeater->add_control(
            'reviewer_title',
            [
                'label' => esc_html__('Reviewer Designation', 'tpcore'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('CEO at YES Germany', 'tpcore'),
                'label_block' => true,
                'condition' => [
                    'repeater_condition' => ['style_1', 'style_2', 'style_3', 'style_5', 'style_7']
                ]
            ]
        );

        $this->add_control(
            'reviews_list',
            [
                'label' => esc_html__('Review List', 'tpcore'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'reviewer_name' => esc_html__('Rasalina William', 'tpcore'),
                        'reviewer_title' => esc_html__('CEO at YES Germany', 'tpcore'),
                        'review_content' => esc_html__('Construction can be defined as the art of building something. These construction quotes will put into perspective the fact that construction can be', 'tpcore'),
                    ],
                    [
                        'reviewer_name' => esc_html__('Rasalina William', 'tpcore'),
                        'reviewer_title' => esc_html__('CEO at YES Germany', 'tpcore'),
                        'review_content' => esc_html__('Construction can be defined as the art of building something. These construction quotes will put into perspective the fact that construction can be', 'tpcore'),
                    ],
                    [
                        'reviewer_name' => esc_html__('Rasalina William', 'tpcore'),
                        'reviewer_title' => esc_html__('CEO at YES Germany', 'tpcore'),
                        'review_content' => esc_html__('Construction can be defined as the art of building something. These construction quotes will put into perspective the fact that construction can be', 'tpcore'),
                    ],

                ],
                'title_field' => '{{{ reviewer_name }}}',
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'thumbnail_size',
                'default' => 'thumbnail',
                'exclude' => ['custom'],
                'separator' => 'none',
                'condition' => [
                    'tp_design_style' => ['layout-1', 'layout-2']
                ]
            ]
        );

        $this->end_controls_section();

    }

    // style_tab_content
    protected function style_tab_content()
    {
        $this->tp_section_style_controls('testi_section', 'Section - Style', '.tp-el-section');

        # repeater 
        $this->tp_basic_style_controls('rep_content_style', 'Testimonial Content', '.tp-el-rep-content', ['layout-1', 'layout-2', 'layout-3', 'layout-4', 'layout-5', 'layout-6', 'layout-7']);
        $this->tp_basic_style_controls('rep_name_style', 'Name', '.tp-el-rep-name', ['layout-1', 'layout-2', 'layout-3', 'layout-5', 'layout-7']);
        $this->tp_basic_style_controls('rep_desi_style', 'Designation', '.tp-el-rep-desi', ['layout-1', 'layout-2', 'layout-3', 'layout-5', 'layout-7']);
        $this->tp_icon_style('rep_star_style', 'Repeater Review Star', '.tp-el-rep-star i', ['layout-1', 'layout-2', 'layout-3', 'layout-7']);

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

        <!--	testimonial style 2 -->
        <?php if ($settings['tp_design_style'] == 'layout-2'): ?>

            <div class="tp-testimonial-area2">
                <div class="tp-testimonial-wrapper">
                    <div class="swiper-container tp-testimonial-active">
                        <div class="swiper-wrapper">
                            <?php foreach ($settings['reviews_list'] as $index => $item):
                                if (!empty($item['reviewer_image']['url'])) {
                                    $tp_reviewer_image = !empty($item['reviewer_image']['id']) ? wp_get_attachment_image_url($item['reviewer_image']['id'], $settings['thumbnail_size_size']) : $item['reviewer_image']['url'];
                                    $tp_reviewer_image_alt = get_post_meta($item["reviewer_image"]["id"], "_wp_attachment_image_alt", true);
                                }
                                ?>
                                <div class="swiper-slide">
                                    <div class="tp-testimonial-item z-index p-relative">
                                        <?php if (!empty($tp_reviewer_image)): ?>
                                            <div class="tp-testimonial-thumb">
                                                <img src="<?php echo esc_url($tp_reviewer_image); ?>"
                                                    alt="<?php echo esc_attr($tp_reviewer_image_alt); ?>">
                                                <?php if (!empty($item['tp_el_quote_switch'])) : ?>
                                                    <div class="tp-testimonial-thumb-quot">
                                                        <span><i class="flaticon-quote"></i></span>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if (!empty($item['review_content'])): ?>
                                            <div class="tp-testimonial-text">
                                                <p class="tp-el-rep-content"><?php echo tp_kses($item['review_content']); ?></p>
                                            </div>
                                        <?php endif; ?>
                                        <div
                                            class="tp-testimonial-author-box d-flex align-items-center justify-content-between">
                                            <div class="tp-testimonial-author-info">
                                                <?php if (!empty($item['reviewer_name'])): ?>
                                                    <h6 class="tp-testimonial-author-name tp-el-rep-name">
                                                        <?php echo tp_kses($item['reviewer_name']); ?></h6>
                                                <?php endif; ?>
                                                <?php if (!empty($item['reviewer_title'])): ?>
                                                    <span class="tp-el-rep-desi"><?php echo tp_kses($item['reviewer_title']); ?></span>
                                                <?php endif; ?>
                                            </div>

                                            <?php if (!empty($item['tp_testi_rating'])): ?>
                                                    <div class="tp-testimonial-star d-none d-sm-block tp-el-rep-star tp-el-rep-star">
                                                        <?php
                                                        $tp_rating = $item['tp_testi_rating'];
                                                        $tp_rating_minus = 5 - $item['tp_testi_rating'];
                                                        for ($i = 1; $i <= $tp_rating; $i++):
                                                            ?>
                                                            <i class="fas fa-star"></i>
                                                        <?php endfor; ?>
                                                        <?php
                                                        for ($i = 1; $i <= $tp_rating_minus; $i++):
                                                            ?>
                                                            <i class="far fa-star"></i>
                                                        <?php endfor; ?>
                                                    </div>
                                                <?php endif; ?>
                                        </div>
                                        <div class="tp-testimonial-shape-3">
                                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/testimonial/shape-1-3.png"
                                                alt="">
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

        <?php elseif ($settings['tp_design_style'] == 'layout-3'):
            $this->add_render_attribute('title_args', 'class', 'tp-section-title tp-el-title');
            ?>

            <div class="tp-testimonial-area p-relative fix grey-bg pt-120 pb-120 tp-el-section">
                <div class="tp-testimonial-shape-1">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/testimonial/shape-1-1.png" alt="">
                </div>
                <div class="tp-testimonial-shape-2 d-none d-xl-block">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/testimonial/shape-1-2.png" alt="">
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="tp-testimonial-section-box z-index text-center mb-60">
                                <?php if (!empty($settings['tp_testimonial_sub_title'])): ?>
                                    <span
                                        class="tp-section-subtitle tp-el-subtitle"><?php echo tp_kses($settings['tp_testimonial_sub_title']); ?></span>
                                <?php endif; ?>
                                <?php
                                if (!empty($settings['tp_testimonial_title'])):
                                    printf(
                                        '<%1$s %2$s>%3$s</%1$s>',
                                        tag_escape($settings['tp_testimonial_title_tag']),
                                        $this->get_render_attribute_string('title_args'),
                                        tp_kses($settings['tp_testimonial_title'])
                                    );
                                endif;
                                ?>
                                <?php if (!empty($settings['tp_testimonial_description'])): ?>
                                    <p class="tp-el-content"><?php echo tp_kses($settings['tp_testimonial_description']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="tp-testimonial-wrapper">
                                <div class="swiper-container tp-testimonial-active">
                                    <div class="swiper-wrapper">
                                        <?php foreach ($settings['reviews_list'] as $index => $item):
                                            if (!empty($item['reviewer_image']['url'])) {
                                                $tp_reviewer_image = !empty($item['reviewer_image']['id']) ? wp_get_attachment_image_url($item['reviewer_image']['id'], $settings['thumbnail_size_size']) : $item['reviewer_image']['url'];
                                                $tp_reviewer_image_alt = get_post_meta($item["reviewer_image"]["id"], "_wp_attachment_image_alt", true);
                                            }
                                            ?>
                                            <div class="swiper-slide">
                                                <div class="tp-testimonial-item z-index p-relative">
                                                    <?php if (!empty($tp_reviewer_image)): ?>
                                                        <div class="tp-testimonial-thumb">
                                                            <img src="<?php echo esc_url($tp_reviewer_image); ?>"
                                                                alt="<?php echo esc_attr($tp_reviewer_image_alt); ?>">
                                                            <div class="tp-testimonial-thumb-quot">
                                                                <span><i class="flaticon-quote"></i></span>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php if (!empty($item['review_content'])): ?>
                                                        <div class="tp-testimonial-text">
                                                            <p class="tp-el-rep-content"><?php echo tp_kses($item['review_content']); ?></p>
                                                        </div>
                                                    <?php endif; ?>
                                                    <div
                                                        class="tp-testimonial-author-box d-flex align-items-center justify-content-between">
                                                        <div class="tp-testimonial-author-info">
                                                            <?php if (!empty($item['reviewer_name'])): ?>
                                                                <h6 class="tp-testimonial-author-name">
                                                                    <?php echo tp_kses($item['reviewer_name']); ?></h6>
                                                            <?php endif; ?>
                                                            <?php if (!empty($item['reviewer_title'])): ?>
                                                                <span><?php echo tp_kses($item['reviewer_title']); ?></span>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="tp-testimonial-star d-none d-sm-block">
                                                            <i class="fa-solid fa-star"></i>
                                                            <i class="fa-solid fa-star"></i>
                                                            <i class="fa-solid fa-star"></i>
                                                            <i class="fa-solid fa-star"></i>
                                                            <i class="fa-solid fa-star"></i>
                                                        </div>
                                                    </div>
                                                    <div class="tp-testimonial-shape-3">
                                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/testimonial/shape-1-3.png"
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


        <?php else:
            $this->add_render_attribute('title_args', 'class', 'tp-section-title tp-el-title');
            ?>

            <div class="tp-biddut-testi">
                <div class="tp-testimonial-3-wrapper">
                    <div class="swiper-container tp-testimonial-3-active">
                        <div class="swiper-wrapper">
                            <?php foreach ($settings['reviews_list'] as $index => $item):
                                if (!empty($item['reviewer_image']['url'])) {
                                    $tp_reviewer_image = !empty($item['reviewer_image']['id']) ? wp_get_attachment_image_url($item['reviewer_image']['id'], $settings['thumbnail_size_size']) : $item['reviewer_image']['url'];
                                    $tp_reviewer_image_alt = get_post_meta($item["reviewer_image"]["id"], "_wp_attachment_image_alt", true);
                                }
                                ?>
                                <div class="swiper-slide">
                                    <div class="tp-testimonial-3-item-wrap p-relative">
                                        <div class="tp-testimonial-3-item p-relative text-center tp-el-section">
                                            <div class="tp-testimonial-3-shape-1">
                                                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/testimonial/shape-3-1.png"
                                                    alt="">
                                            </div>
                                            <?php if (!empty($tp_reviewer_image)): ?>
                                                <div class="tp-testimonial-3-avata">
                                                    <img src="<?php echo esc_url($tp_reviewer_image); ?>"
                                                        alt="<?php echo esc_attr($tp_reviewer_image_alt); ?>">
                                                </div>
                                            <?php endif; ?>
                                            <div class="tp-testimonial-3-content z-index-5">
                                                <div class="tp-testimonial-3-author-info pb-20">
                                                    <?php if (!empty($item['reviewer_name'])): ?>
                                                        <h5 class="tp-testimonial-3-title  tp-el-rep-name">
                                                            <?php echo tp_kses($item['reviewer_name']); ?></h5>
                                                    <?php endif; ?>
                                                    <?php if (!empty($item['reviewer_title'])): ?>
                                                        <span class="tp-el-rep-desi"><?php echo tp_kses($item['reviewer_title']); ?></span>
                                                    <?php endif; ?>
                                                </div>
                                                <?php if (!empty($item['review_content'])): ?>
                                                    <div class="tp-testimonial-3-text pb-5">
                                                        <p class="tp-el-rep-content">
                                                            <?php echo tp_kses($item['review_content']); ?></p>
                                                    </div>
                                                <?php endif; ?>

                                                <?php if (!empty($item['tp_testi_rating'])): ?>
                                                    <div class="tp-testimonial-3-star  tp-el-rep-star">
                                                        <?php
                                                        $tp_rating = $item['tp_testi_rating'];
                                                        $tp_rating_minus = 5 - $item['tp_testi_rating'];
                                                        for ($i = 1; $i <= $tp_rating; $i++):
                                                            ?>
                                                            <i class="fas fa-star"></i>
                                                        <?php endfor; ?>
                                                        <?php
                                                        for ($i = 1; $i <= $tp_rating_minus; $i++):
                                                            ?>
                                                            <i class="far fa-star"></i>
                                                        <?php endfor; ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

        <?php endif;
    }
}

$widgets_manager->register(new TP_Testimonial2());