<?php
namespace Elementor;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

class ACF_Repeater_Widget extends Widget_Base
{

    public function get_name()
    {
        return 'acf_repeater_widget'; // Unique widget name
    }

    public function get_title()
    {
        return __('ACF Repeater', 'allin-elementor-addons');
    }

    public function get_icon()
    {
        return 'eicon-repeater'; // Icon for your widget
    }

    public function get_categories()
    {
        return ['general']; // Category for your widget in Elementor
    }

    protected function _register_controls()
    {
        // Add the repeater field name control
        $this->start_controls_section(
            'section_content',
            [
                'label' => __('Repeater Settings', 'allin-elementor-addons'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        // Control for ACF Repeater Field Name
        $this->add_control(
            'acf_repeater_field',
            [
                'label' => __('ACF Repeater Field', 'allin-elementor-addons'),
                'type' => Controls_Manager::TEXT,
                'default' => 'buon_forno_process', // Default field
                'placeholder' => 'Enter ACF Repeater Field Name',
            ]
        );

        // Control for ACF Subfield Name
        $this->add_control(
            'acf_subfield_name',
            [
                'label' => __('ACF Subfield Name', 'allin-elementor-addons'),
                'type' => Controls_Manager::TEXT,
                'default' => 'process_list', // Default subfield
                'placeholder' => 'Enter ACF Subfield Name',
            ]
        );

        // Control for Image Upload
        $this->add_control(
            'acf_image',
            [
                'label' => __('Image Before Repeater Item', 'allin-elementor-addons'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => '', // Default image URL if needed
                ],
            ]
        );

        // Control for Image Size (Width and Height)
        $this->add_responsive_control(
            'image_size',
            [
                'label' => __('Image Size', 'allin-elementor-addons'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 500,
                        'step' => 1,
                    ],
                ],
                'size_units' => ['px'],
                'default' => [
                    'size' => 25, // Default size is 25px
                ],
                'selectors' => [
                    '{{WRAPPER}} .repeater-image img' => 'width: {{SIZE}}px; height: {{SIZE}}px;',
                ],
            ]
        );

        // Control for Font Size (instead of Typography)
        $this->add_responsive_control(
            'font_size',
            [
                'label' => __('Font Size', 'allin-elementor-addons'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'size_units' => ['px'],
                'default' => [
                    'size' => 18, // Default font size
                ],
                'selectors' => [
                    '{{WRAPPER}} .repeater-item span' => 'font-size: {{SIZE}}px;',
                ],
            ]
        );

        // Text Color for Repeater Text
        $this->add_control(
            'text_color',
            [
                'label' => __('Text Color', 'allin-elementor-addons'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .repeater-item span' => 'color: {{VALUE}};',
                ],
            ]
        );

        // Font Family Control
        $this->add_control(
            'font_family',
            [
                'label' => __('Font Family', 'allin-elementor-addons'),
                'type' => Controls_Manager::FONT,
                'selectors' => [
                    '{{WRAPPER}} .repeater-item span' => 'font-family: {{VALUE}};',
                ],
            ]
        );

        // Font Weight Control
        $this->add_control(
            'font_weight',
            [
                'label' => __('Font Weight', 'allin-elementor-addons'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'normal'  => __('Normal', 'allin-elementor-addons'),
                    'bold'    => __('Bold', 'allin-elementor-addons'),
                    'lighter' => __('Lighter', 'allin-elementor-addons'),
                    'bolder'  => __('Bolder', 'allin-elementor-addons'),
                    '100'     => __('100', 'allin-elementor-addons'),
                    '200'     => __('200', 'allin-elementor-addons'),
                    '300'     => __('300', 'allin-elementor-addons'),
                    '400'     => __('400', 'allin-elementor-addons'),
                    '500'     => __('500', 'allin-elementor-addons'),
                    '600'     => __('600', 'allin-elementor-addons'),
                    '700'     => __('700', 'allin-elementor-addons'),
                    '800'     => __('800', 'allin-elementor-addons'),
                    '900'     => __('900', 'allin-elementor-addons'),
                ],
                'default' => '400', // Default value
                'selectors' => [
                    '{{WRAPPER}} .repeater-item span' => 'font-weight: {{VALUE}};',
                ],
            ]
        );

        // Control for Space Between Repeaters (Margin)
        $this->add_responsive_control(
            'repeater_margin',
            [
                'label' => __('Space Between Repeaters', 'allin-elementor-addons'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'size_units' => ['px'],
                'default' => [
                    'size' => 20, // Default margin between repeaters
                ],
                'selectors' => [
                    '{{WRAPPER}} .repeater-item' => 'margin-bottom: {{SIZE}}px;',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        // Get the repeater field and subfield names from the widget settings
        $repeater_field = $this->get_settings_for_display('acf_repeater_field');
        $subfield_name = $this->get_settings_for_display('acf_subfield_name');
        $image_url = $this->get_settings_for_display('acf_image')['url'];
        $image_size = $this->get_settings_for_display('image_size')['size']; // Get the image size from control
        $repeater_margin = $this->get_settings_for_display('repeater_margin')['size']; // Get the margin value from control

        // Check if the ACF repeater field exists and has rows
        if (!empty($repeater_field) && have_rows($repeater_field)) {
            echo '<div class="acf-repeater-widget">';

            // Loop through each row of the repeater field
            while (have_rows($repeater_field)) {
                the_row();

                // Get the subfield value dynamically
                $subfield_value = get_sub_field($subfield_name);

                // Display the image and subfield value
                echo '<div class="repeater-item" style="margin-bottom: ' . esc_attr($repeater_margin) . 'px;">';

                // Check if image is provided and display it
                if ($image_url) {
                    echo '<div class="repeater-image" style="display: inline-block; width: ' . esc_attr($image_size) . 'px;">';
                    echo '<img src="' . esc_url($image_url) . '" alt="" width="' . esc_attr($image_size) . '" height="' . esc_attr($image_size) . '" />';
                    echo '</div>';
                }

                // Display the value of the subfield (if available) with dynamic width adjustment
                if ($subfield_value) {
                    // Calculate the remaining width for the <span> based on image size
                    echo '<span style="display: inline-block; width: calc(100% - ' . esc_attr($image_size) . 'px);">' . esc_html($subfield_value) . '</span>';
                }

                echo '</div>';
            }

            echo '</div>';
        }
    }
}
