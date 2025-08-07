<?php
namespace Elementor;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

use Elementor\Core\Kits\Documents\Tabs\Global_Colors;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;

class ACF_Image_Box_Repeater_Widget extends Widget_Base {

    public function get_name() {
        return 'acf_image_box_repeater_widget'; // Unique widget name
    }

    public function get_title() {
        return __( 'ACF Image Box Repeater', 'allin-elementor-addons' );
    }

    public function get_icon() {
        return 'eicon-gallery-grid'; // Icon for your widget
    }

    public function get_categories() {
        return [ 'general' ]; // Category for your widget in Elementor
    }

    protected function _register_controls() {
        
        // Add the repeater field name control
        $this->start_controls_section(
            'section_content',
            [
                'label' => __( 'Repeater Settings', 'allin-elementor-addons' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        // Control for ACF Repeater Field Name
        $this->add_control(
            'acf_repeater_field',
            [
                'label' => __( 'ACF Repeater Field', 'allin-elementor-addons' ),
                'type' => Controls_Manager::TEXT,
                'default' => 'image_box_repeater', // Default field
                'placeholder' => 'Enter ACF Repeater Field Name',
            ]
        );

        // Control for ACF Image Subfield
        $this->add_control(
            'acf_image_subfield',
            [
                'label' => __( 'ACF Image Subfield', 'allin-elementor-addons' ),
                'type' => Controls_Manager::TEXT,
                'default' => 'image', // Default subfield
                'placeholder' => 'Enter ACF Image Subfield Name',
            ]
        );

        // Control for ACF Title Subfield
        $this->add_control(
            'acf_title_subfield',
            [
                'label' => __( 'ACF Title Subfield', 'allin-elementor-addons' ),
                'type' => Controls_Manager::TEXT,
                'default' => 'title', // Default subfield
                'placeholder' => 'Enter ACF Title Subfield Name',
            ]
        );

        // Control for ACF Description Subfield
        $this->add_control(
            'acf_description_subfield',
            [
                'label' => __( 'ACF Description Subfield', 'allin-elementor-addons' ),
                'type' => Controls_Manager::TEXT,
                'default' => 'description', // Default subfield
                'placeholder' => 'Enter ACF Description Subfield Name',
            ]
        );


        $this->end_controls_section();

        // Style Tab for Responsive Controls
        $this->start_controls_section(
            'section_responsive',
            [
                'label' => __( 'Responsive Settings', 'allin-elementor-addons' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
			'title_color',
			[
				'label' => esc_html__( 'Title Color', 'allin-elementor-addons' ),
				'type' => Controls_Manager::COLOR,
				'default' => '',
				'selectors' => [
					'{{WRAPPER}} .acf-image-box-repeater-widget .image-box-title' => 'color: {{VALUE}};',
				],
				'global' => [
					'default' => Global_Colors::COLOR_PRIMARY,
				],
			]
		);

        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
                'label' => esc_html__( 'Title', 'allin-elementor-addons' ),
				'name' => 'title_typography',
				'selector' => '{{WRAPPER}} .acf-image-box-repeater-widget .image-box-title',
				'global' => [
					'default' => Global_Typography::TYPOGRAPHY_PRIMARY,
				],
			]
		);

        $this->add_control(
			'description_color',
			[
				'label' => esc_html__( 'Description Color', 'allin-elementor-addons' ),
				'type' => Controls_Manager::COLOR,
				'default' => '',
				'selectors' => [
					'{{WRAPPER}} .acf-image-box-repeater-widget .image-box-description' => 'color: {{VALUE}};',
				],
				'global' => [
					'default' => Global_Colors::COLOR_PRIMARY,
				],
			]
		);


        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
                'label' => esc_html__( 'Description', 'allin-elementor-addons' ),
				'name' => 'description_typography',
				'selector' => '{{WRAPPER}} .acf-image-box-repeater-widget .image-box-description',
				'global' => [
					'default' => Global_Typography::TYPOGRAPHY_TEXT,
				],
			]
		);


        

        // Control for Image Size
        $this->add_responsive_control(
            'image_size',
            [
                'label' => __( 'Image Size', 'allin-elementor-addons' ),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 50,
                        'max' => 1200,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .acf-image-box-repeater-widget .image-box-image img' => 'width: {{SIZE}}px; height: auto;',
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 300,
                ],
            ]
        );

        $this->add_responsive_control(
			'image_space',
			[
				'label' => esc_html__( 'Image Spacing', 'allin-elementor-addons' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'custom' ],
				'default' => [
					'size' => 15,
				],
				'range' => [
					'px' => [
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .image-box-image' => 'margin-right: {{SIZE}}{{UNIT}};',
					'(mobile){{WRAPPER}} .image-box-image' => 'margin-right: {{SIZE}}{{UNIT}};',
				]
			]
		);

        $this->add_responsive_control(
			'title_bottom_space',
			[
				'label' => esc_html__( 'Content Spacing', 'elementor' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem', 'custom' ],
				'range' => [
					'px' => [
						'max' => 100,
					],
					'em' => [
						'min' => 0,
						'max' => 10,
					],
					'rem' => [
						'min' => 0,
						'max' => 10,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .image-box-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);


       


        

        // Control for Grid Columns
        $this->add_responsive_control(
            'grid_columns',
            [
                'label' => __( 'Number of Grid Columns', 'allin-elementor-addons' ),
                'type' => Controls_Manager::NUMBER,
                'default' => 3, // Default 3 columns
                'min' => 1,
                'max' => 6, // Allow up to 6 columns
                'step' => 1,
                'tablet_default' => 2, // Default columns for tablet
                'mobile_default' => 1, // Default columns for mobile
                'description' => __('Set the number of columns for the grid layout. The list will be displayed accordingly.', 'allin-elementor-addons'),
                'selectors' => [
                    '{{WRAPPER}} .acf-image-box-repeater-widget' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
                ],
            ]
        );

        // Control for Row Gap
        $this->add_responsive_control(
            'row_gap',
            [
                'label' => __( 'Row Gap', 'allin-elementor-addons' ),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .acf-image-box-repeater-widget' => 'row-gap: {{SIZE}}px;',
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 20,
                ],
            ]
        );

        $this->add_responsive_control(
            'column_gap',
            [
                'label' => __( 'Column Gap', 'allin-elementor-addons' ),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .acf-image-box-repeater-widget' => 'column-gap: {{SIZE}}px;',
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 20,
                ],
            ]
        );

        $this->end_controls_section();


        
    }

    protected function render() {
        // Get the repeater field and subfield names from the widget settings
        $repeater_field = $this->get_settings_for_display( 'acf_repeater_field' );
        $image_subfield = $this->get_settings_for_display( 'acf_image_subfield' );
        $title_subfield = $this->get_settings_for_display( 'acf_title_subfield' );
        $description_subfield = $this->get_settings_for_display( 'acf_description_subfield' );
    
        // Get grid columns for different screen sizes
        $grid_columns = $this->get_settings_for_display( 'grid_columns' );
        $tablet_grid_columns = $this->get_settings_for_display( 'grid_columns_tablet' );
        $mobile_grid_columns = $this->get_settings_for_display( 'grid_columns_mobile' );
        $row_gap = $this->get_settings_for_display( 'row_gap' );

        // Apply classes dynamically based on the number of columns and row gap
        $grid_class = 'grid-' . (int) $grid_columns;
        $tablet_grid_class = 'grid-tablet-' . (int) $tablet_grid_columns;
        $mobile_grid_class = 'grid-mobile-' . (int) $mobile_grid_columns;
    
        // Check if the ACF repeater field exists and has rows
        if ( ! empty( $repeater_field ) && have_rows( $repeater_field ) ) {
            // Dynamically add the grid class based on the number of columns for each device
            echo '<div class="acf-image-box-repeater-widget ' . esc_attr( $grid_class ) . ' ' . esc_attr( $tablet_grid_class ) . ' ' . esc_attr( $mobile_grid_class ) . '" style="grid-gap: ' . esc_attr( $row_gap ) . 'px;">';
    
            // Loop through each row of the repeater field
            while ( have_rows( $repeater_field ) ) {
                the_row();
    
                // Get the values for the image, title, and description dynamically
                $image = get_sub_field( $image_subfield );
                $title = get_sub_field( $title_subfield );
                $description = get_sub_field( $description_subfield );
    
                // Display the content if available
                if ( $image || $title || $description ) {
                    echo '<div class="image-box-item">';
    
                    // Display the image if it's available
                    if ( $image ) {
                        echo '<div class="image-box-image">';
                        echo '<img src="' . esc_url( $image['url'] ) . '" alt="' . esc_attr( $image['alt'] ) . '" />';
                        echo '</div>';
                    }
    
                    // Display the content (title or description)
                    if ( $title || $description ) {
                        echo '<div class="image-box-content">';
                    }
    
                    // Display the title if it's available
                    if ( $title ) {
                        echo '<h3 class="image-box-title">' . esc_html( $title ) . '</h3>';
                    }
    
                    // Display the description if it's available
                    if ( $description ) {
                        echo '<div class="image-box-description">' . wp_kses_post( $description ) . '</div>';
                    }
                    if ( $title || $description ) {
                        echo '</div>';
                    }
    
                    echo '</div>';
                }
            }
    
            echo '</div>';
        }
    }
}
