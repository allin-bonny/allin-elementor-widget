<?php
namespace Elementor;

if (!defined('ABSPATH'))
    exit; // Exit if accessed directly

class Allin_FAQ_Widget extends \Elementor\Widget_Base
{

    public function get_name()
    {
        return 'allin_faq';
    }

    public function get_title()
    {
        return __('Allin FAQ', 'allin-elementor-addons');
    }

    public function get_icon()
    {
        return 'eicon-accordion';
    }

    public function get_categories()
    {
        return ['general'];
    }

    protected function register_controls()
    {
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('FAQ Settings', 'allin-elementor-addons'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'acf_repeater_field',
            [
                'label' => __('ACF Repeater Field Name', 'allin-elementor-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'faq_repeater',
                'description' => __('Enter the ACF repeater field name', 'allin-elementor-addons'),
            ]
        );

        $this->add_control(
            'acf_question_field',
            [
                'label' => __('ACF Question Field Name', 'allin-elementor-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'faq_question',
                'description' => __('Enter the ACF question field name', 'allin-elementor-addons'),
            ]
        );

        $this->add_control(
            'acf_answer_field',
            [
                'label' => __('ACF Answer Field Name', 'allin-elementor-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'faq_answer',
                'description' => __('Enter the ACF answer field name', 'allin-elementor-addons'),
            ]
        );

        $this->add_control(
            'enable_faq_schema',
            [
                'label' => __('Enable FAQ Schema', 'allin-elementor-addons'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'allin-elementor-addons'),
                'label_off' => __('No', 'allin-elementor-addons'),
                'return_value' => 'yes',
                'default' => 'yes',
                'description' => __('Automatically add JSON-LD FAQ schema for SEO.', 'allin-elementor-addons'),
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'selected_icon',
            [
                'label' => esc_html__('Icon', 'elementor'),
                'type' => Controls_Manager::ICONS,
                'separator' => 'before',
                'fa4compatibility' => 'icon',
                'default' => [
                    'value' => 'fas fa-plus',
                    'library' => 'fa-solid',
                ],
                'recommended' => [
                    'fa-solid' => [
                        'chevron-down',
                        'angle-down',
                        'angle-double-down',
                        'caret-down',
                        'caret-square-down',
                    ],
                    'fa-regular' => [
                        'caret-square-down',
                    ],
                ],
                'skin' => 'inline',
                'label_block' => false,
            ]
        );

        $this->add_control(
            'selected_active_icon',
            [
                'label' => esc_html__('Active Icon', 'elementor'),
                'type' => Controls_Manager::ICONS,
                'fa4compatibility' => 'icon_active',
                'default' => [
                    'value' => 'fas fa-minus',
                    'library' => 'fa-solid',
                ],
                'recommended' => [
                    'fa-solid' => [
                        'chevron-up',
                        'angle-up',
                        'angle-double-up',
                        'caret-up',
                        'caret-square-up',
                    ],
                    'fa-regular' => [
                        'caret-square-up',
                    ],
                ],
                'skin' => 'inline',
                'label_block' => false,
                'condition' => [
                    'selected_icon[value]!' => '',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $acf_repeater = $settings['acf_repeater_field'];
        $acf_question = $settings['acf_question_field'];
        $acf_answer = $settings['acf_answer_field'];
        $enable_schema = $settings['enable_faq_schema'];

        $icon_closed = isset($settings['selected_icon']['value']) ? $settings['selected_icon']['value'] : 'fas fa-plus';
        $icon_open = isset($settings['selected_active_icon']['value']) ? $settings['selected_active_icon']['value'] : 'fas fa-minus';

        if (empty($acf_repeater) || empty($acf_question) || empty($acf_answer)) {
            echo '<p style="color: red;">' . __('Please set the ACF field names in the widget settings.', 'allin-elementor-addons') . '</p>';
            return;
        }

        if (!function_exists('get_field')) {
            echo '<p style="color: red;">' . __('ACF Plugin is not installed or activated.', 'allin-elementor-addons') . '</p>';
            return;
        }

        $faq_items = get_field($acf_repeater);
        if (!$faq_items) {
            echo '<p>' . __('No FAQs found.', 'allin-elementor-addons') . '</p>';
            return;
        }

        $schema_entities = []; // Array to hold schema data

        echo '<div class="allin-elementor-addons-accordion">';
        foreach ($faq_items as $index => $faq) {
            $question_text = wp_strip_all_tags($faq[$acf_question]);
            $answer_html = wp_kses_post($faq[$acf_answer]);

            // Build schema entity if enabled
            if ($enable_schema === 'yes') {
                $schema_entities[] = [
                    '@type' => 'Question',
                    'name' => $question_text,
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $answer_html
                    ]
                ];
            }

            echo '<div class="faq-item">';
            echo '<button class="faq-question" data-index="' . $index . '">
                    <span>' . esc_html($faq[$acf_question]) . '</span>
                    <i class="' . esc_attr($icon_closed) . ' faq-icon"></i>
                  </button>';
            echo '<div class="faq-answer">' . $answer_html . '</div>';
            echo '</div>';
        }
        echo '</div>';

        // Render Schema JSON-LD script if toggled on
        if ($enable_schema === 'yes' && !empty($schema_entities)) {
            $faq_schema = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $schema_entities
            ];

            echo '<script type="application/ld+json">';
            echo wp_json_encode($faq_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            echo '</script>';
        }
    }

    public function _content_template()
    {
    }
}
