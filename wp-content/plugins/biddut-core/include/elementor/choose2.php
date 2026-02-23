<?php
namespace TPCore\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use \Elementor\Group_Control_Background;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Repeater;
use \Elementor\Utils;

if (!defined('ABSPATH'))
    exit; // Exit if accessed directly

/**
 * Tp Core
 *
 * Elementor widget for hello world.
 *
 * @since 1.0.0
 */
class TP_Choose2 extends Widget_Base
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
        return 'tp-choose2';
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
        return __('Choose 2', 'tpcore');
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
                    // 'layout-2' => esc_html__('Layout 2', 'tpcore'),
                    // 'layout-3' => esc_html__('Layout 3', 'tpcore'),
                    // 'layout-4' => esc_html__('Layout 4', 'tpcore'),
                    // 'layout-5' => esc_html__('Layout 5', 'tpcore'),
                    // 'layout-6' => esc_html__('Layout 6', 'tpcore'),
                ],
                'default' => 'layout-1',
            ]
        );

        $this->end_controls_section();


        $this->start_controls_section(
            'tp_choose_section',
            [
                'label' => esc_html__('Info Section', 'tpcore'),
                'tab' => Controls_Manager::TAB_CONTENT,
                'condition' => [
                    'tp_design_style' => ['layout-1']
                ]
            ]
        );

        $this->add_control(
            'tp_content',
            [
                'label' => esc_html__('Content', 'tpcore'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => esc_html__('Content Here', 'tpcore'),
                'placeholder' => esc_html__('Type your content here', 'tpcore'),
            ]
        );
        $this->add_control(
            'tp_number',
            [
                'label' => esc_html__('Number', 'tpcore'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('+99934564234297', 'tpcore'),
                'placeholder' => esc_html__('Type your text here', 'tpcore'),
                'label_block' => true,
            ]
        );

        $this->end_controls_section();

    }

    // style_tab_content
    protected function style_tab_content()
    {
        $this->tp_section_style_controls('choose_section', 'Section - Style', '.tp-el-section');
        $this->tp_basic_style_controls('section_subtitle', 'Section - Subtitle', '.tp-el-subtitle', ['layout-1', 'layout-2', 'layout-3']);
        $this->tp_basic_style_controls('section_title', 'Section - Title', '.tp-el-title', ['layout-1', 'layout-2', 'layout-3']);
        $this->tp_basic_style_controls('section_desc', 'Section - Description', '.tp-el-content', ['layout-10', 'layout-2', 'layout-3']);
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

        <?php if ($settings['tp_design_style'] == 'layout-2'):
            // shape image
            if (!empty($settings['tp_image']['url'])) {
                $tp_bg_image = !empty($settings['tp_image']['id']) ? wp_get_attachment_image_url($settings['tp_image']['id'], 'full') : $settings['tp_image']['url'];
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
                <?php if (!empty($tp_bg_image)): ?>
                    <div class="tp-choose-2-bg" style="background-image:url(<?php echo esc_url($tp_bg_image); ?>"></div>
                <?php endif; ?>
                <div class="container">
                    <div class="row">
                        <div class="col-xl-6 col-lg-6">
                            <div class="tp-choose-2-item z-index-3">
                                <div class="tp-choose-2-section-box mb-25">
                                    <?php if (!empty($settings['tp_choose_sub_title'])): ?>
                                        <span
                                            class="tp-section-subtitle text-color"><?php echo tp_kses($settings['tp_choose_sub_title']); ?></span>
                                    <?php endif; ?>
                                    <?php
                                    if (!empty($settings['tp_choose_title'])):
                                        printf(
                                            '<%1$s %2$s>%3$s</%1$s>',
                                            tag_escape($settings['tp_choose_title_tag']),
                                            $this->get_render_attribute_string('title_args'),
                                            tp_kses($settings['tp_choose_title'])
                                        );
                                    endif;
                                    ?>
                                </div>
                                <?php if (!empty($settings['tp_choose_description'])): ?>
                                    <div class="tp-choose-2-text mb-45">
                                        <p class="pb-15 tp-el-content"><?php echo tp_kses($settings['tp_choose_description']); ?></p>
                                    </div>
                                <?php endif; ?>
                                <div class="tp-choose-2-icon-wrap">
                                    <?php foreach ($settings['tp_choose_list'] as $key => $item): ?>
                                        <div class="tp-choose-2-icon-box mb-30 d-flex align-items-start">
                                            <div class="tp-choose-2-icon">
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
                                            <div class="tp-choose-2-icon-text">
                                                <?php if (!empty($item['tp_choose_title'])): ?>
                                                    <h5><?php echo tp_kses($item['tp_choose_title']); ?></h5>
                                                <?php endif; ?>
                                                <?php if (!empty($item['tp_choose_desc'])): ?>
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

        <?php else: ?>
            <?php if (!empty($settings['tp_number'])): ?>
                <div class="tp-choose-3-text tp-choose-3-text2 tp-el-section">
                    <span class="tp-el-title">
                        <?php echo tp_kses($settings['tp_content']); ?>
                    </span>

                    <a class="tp-el-subtitle" href="tel:<?php echo tp_kses($settings['tp_number']); ?>">
                        <?php echo tp_kses($settings['tp_number']); ?>
                    </a>
                </div>
            <?php endif; ?>

        <?php endif;
    }
}

$widgets_manager->register(new TP_Choose2());