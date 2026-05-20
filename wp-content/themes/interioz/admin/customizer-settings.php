<?php

	function interioz_customize_register__settings($wp_customize)
	{
		$interioz_font_weights = array(
			'100' => '100',
			'200' => '200',
			'300' => '300',
			'400' => '400',
			'500' => '500',
			'600' => '600',
			'700' => '700',
			'800' => '800',
			'900' => '900'
		);
		
		
		$interioz_setting_yes_no = array(
			'Yes' => esc_html__('Yes', 'interioz'),
			'No'  => esc_html__('No', 'interioz')
		);
		
		
		/* ================================================== */
		
		
		$wp_customize->add_setting(
			'interioz_setting_color_link',
			array(
				'default'           => '#d84156',
				'sanitize_callback' => 'sanitize_hex_color',
				'transport'         => 'postMessage'
			)
		);
		
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				'interioz_control_color_link',
				array(
					'label'    => esc_html__('Link Color', 'interioz'),
					'section'  => 'interioz_section_colors',
					'settings' => 'interioz_setting_color_link'
				)
			)
		);
		
		
		$wp_customize->add_setting(
			'interioz_setting_color_link_hover',
			array(
				'default'           => '#c60035',
				'sanitize_callback' => 'sanitize_hex_color',
				'transport'         => 'postMessage'
			)
		);
		
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				'interioz_control_color_link_hover',
				array(
					'label'    => esc_html__('Link Hover Color', 'interioz'),
					'section'  => 'interioz_section_colors',
					'settings' => 'interioz_setting_color_link_hover'
				)
			)
		);
		
		
		$wp_customize->add_setting(
			'interioz_setting_color_headings_text',
			array(
				'default'           => '#0a0a0a',
				'sanitize_callback' => 'sanitize_hex_color',
				'transport'         => 'postMessage'
			)
		);
		
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				'interioz_control_color_headings_text',
				array(
					'label'    => esc_html__('Headings Text Color', 'interioz'),
					'section'  => 'interioz_section_colors',
					'settings' => 'interioz_setting_color_headings_text'
				)
			)
		);
		
		
		$wp_customize->add_setting(
			'interioz_setting_color_body_text',
			array(
				'default'           => '#332222',
				'sanitize_callback' => 'sanitize_hex_color',
				'transport'         => 'postMessage'
			)
		);
		
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				'interioz_control_color_body_text',
				array(
					'label'    => esc_html__('Body Text Color', 'interioz'),
					'section'  => 'interioz_section_colors',
					'settings' => 'interioz_setting_color_body_text'
				)
			)
		);
		
		
		$wp_customize->add_setting(
			'interioz_setting_color_body_bg',
			array(
				'default'           => '#ffffff',
				'sanitize_callback' => 'sanitize_hex_color',
				'transport'         => 'postMessage'
			)
		);
		
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				'interioz_control_color_body_bg',
				array(
					'label'    => esc_html__('Body Background Color', 'interioz'),
					'section'  => 'interioz_section_colors',
					'settings' => 'interioz_setting_color_body_bg'
				)
			)
		);
		
		
		/* ================================================== */
		
		
		$wp_customize->add_setting('interioz_setting_buttons__generic_buttons_style',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_buttons__generic_buttons_style',
								   array('label'    => esc_html__('Generic Buttons Style', 'interioz'),
										 'section'  => 'interioz_section_buttons',
										 'settings' => 'interioz_setting_buttons__generic_buttons_style',
										 'type'     => 'select',
										 'choices'  => array(""                => esc_html__('Line', 'interioz'),
															 'is-underline'    => esc_html__('Underline', 'interioz'),
															 'is-solid'        => esc_html__('Solid', 'interioz'),
															 'is-solid-light'  => esc_html__('Solid Light', 'interioz'),
															 'is-3d'           => esc_html__('3D', 'interioz'),
															 'is-shadow'       => esc_html__('Shadow', 'interioz'),
															 'is-shadow-light' => esc_html__('Shadow Light', 'interioz'),
															 'is-paper'        => esc_html__('Paper', 'interioz'),
															 'is-shift'        => esc_html__('Shift', 'interioz'),
															 'is-circle'       => esc_html__('Circle', 'interioz'),
															 'is-naked'        => esc_html__('Naked', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_font_buttons',
								   array('default'           => interioz_default_fonts('buttons'),
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_buttons',
								   array('label'    => esc_html__('Buttons Font', 'interioz'),
										 'section'  => 'interioz_section_buttons',
										 'settings' => 'interioz_setting_font_buttons',
										 'type'     => 'select',
										 'choices'  => interioz_core_fonts()));
		
		
		$wp_customize->add_setting('interioz_setting_font_size_buttons',
								   array('default'           => '12',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_size_buttons',
								   array('label'    => esc_html__('Buttons Font Size (px)', 'interioz'),
										 'section'  => 'interioz_section_buttons',
										 'settings' => 'interioz_setting_font_size_buttons',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 8,
																'max'  => 300,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_font_weight_buttons',
								   array('default'           => '500',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_weight_buttons',
								   array('label'    => esc_html__('Buttons Font Weight', 'interioz'),
										 'section'  => 'interioz_section_buttons',
										 'settings' => 'interioz_setting_font_weight_buttons',
										 'type'     => 'select',
										 'choices'  => $interioz_font_weights));
		
		
		$wp_customize->add_setting('interioz_setting_letter_spacing_buttons',
								   array('default'           => '1',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_letter_spacing_buttons',
								   array('label'    => esc_html__('Buttons Letter Spacing (px)', 'interioz'),
										 'section'  => 'interioz_section_buttons',
										 'settings' => 'interioz_setting_letter_spacing_buttons',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 0,
																'max'  => 50,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_text_transform_buttons',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_text_transform_buttons',
								   array('label'    => esc_html__('Buttons Text Transform', 'interioz'),
										 'section'  => 'interioz_section_buttons',
										 'settings' => 'interioz_setting_text_transform_buttons',
										 'type'     => 'select',
										 'choices'  => array(""                     => esc_html__('Uppercase', 'interioz'),
															 'is-buttons-lowercase' => esc_html__('None', 'interioz'))));
		
		
		$wp_customize->add_setting(
			'interioz_setting_color_primary_button',
			array(
				'default'           => '#dd3333',
				'sanitize_callback' => 'sanitize_hex_color',
				'transport'         => 'postMessage'
			)
		);
		
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				'interioz_control_color_primary_button',
				array(
					'label'    => esc_html__('Primary Button Color', 'interioz'),
					'section'  => 'interioz_section_buttons',
					'settings' => 'interioz_setting_color_primary_button'
				)
			)
		);
		
		
		$wp_customize->add_setting(
			'interioz_setting_color_primary_button_hover',
			array(
				'default'           => '#0a0707',
				'sanitize_callback' => 'sanitize_hex_color',
				'transport'         => 'postMessage'
			)
		);
		
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				'interioz_control_color_primary_button_hover',
				array(
					'label'    => esc_html__('Primary Button Hover Color', 'interioz'),
					'section'  => 'interioz_section_buttons',
					'settings' => 'interioz_setting_color_primary_button_hover'
				)
			)
		);
		
		
		$wp_customize->add_setting('interioz_setting_buttons__primary_button_border_radius',
								   array('default'           => '20',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_buttons__primary_button_border_radius',
								   array('label'    => esc_html__('Primary Button Border Radius (px)', 'interioz'),
										 'section'  => 'interioz_section_buttons',
										 'settings' => 'interioz_setting_buttons__primary_button_border_radius',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 0,
																'max'  => 100,
																'step' => 1)));
		
		
		$wp_customize->add_setting(
			'interioz_setting_color_secondary_button',
			array(
				'default'           => '#f05365',
				'sanitize_callback' => 'sanitize_hex_color',
				'transport'         => 'postMessage'
			)
		);
		
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				'interioz_control_color_secondary_button',
				array(
					'label'    => esc_html__('Secondary Button Color', 'interioz'),
					'section'  => 'interioz_section_buttons',
					'settings' => 'interioz_setting_color_secondary_button'
				)
			)
		);
		
		
		$wp_customize->add_setting(
			'interioz_setting_color_secondary_button_hover',
			array(
				'default'           => '#8a797b',
				'sanitize_callback' => 'sanitize_hex_color',
				'transport'         => 'postMessage'
			)
		);
		
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				'interioz_control_color_secondary_button_hover',
				array(
					'label'    => esc_html__('Secondary Button Hover Color', 'interioz'),
					'section'  => 'interioz_section_buttons',
					'settings' => 'interioz_setting_color_secondary_button_hover'
				)
			)
		);
		
		
		$wp_customize->add_setting('interioz_setting_buttons__secondary_button_border_radius',
								   array('default'           => '0',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_buttons__secondary_button_border_radius',
								   array('label'    => esc_html__('Secondary Button Border Radius (px)', 'interioz'),
										 'section'  => 'interioz_section_buttons',
										 'settings' => 'interioz_setting_buttons__secondary_button_border_radius',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 0,
																'max'  => 100,
																'step' => 1)));
		
		
		/* ================================================== */
		
		
		$wp_customize->add_setting('interioz_setting_image_logo',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control(new WP_Customize_Media_Control($wp_customize,
																  'interioz_control_image_logo',
																  array('label'       => esc_html__('Image Logo', 'interioz'),
																		'description' => esc_html__('Upload a logo or choose an image from your media library.', 'interioz'),
																		'section'     => 'title_tagline',
																		'settings'    => 'interioz_setting_image_logo',
																		'mime_type'   => 'image')));
		
		
		$wp_customize->add_setting('interioz_setting_image_logo_negative',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control(new WP_Customize_Media_Control($wp_customize,
																  'interioz_control_image_logo_negative',
																  array('label'       => esc_html__('Image Logo Negative', 'interioz'),
																		'description' => esc_html__('Upload a logo or choose an image from your media library. Only needed when your header color is in contrast with your header transparent color.', 'interioz'),
																		'section'     => 'title_tagline',
																		'settings'    => 'interioz_setting_image_logo_negative',
																		'mime_type'   => 'image')));
		
		
		$wp_customize->add_setting('interioz_setting_font_text_logo',
								   array('default'           => interioz_default_fonts('text_logo'),
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_text_logo',
								   array('label'    => esc_html__('Text Logo Font', 'interioz'),
										 'section'  => 'title_tagline',
										 'settings' => 'interioz_setting_font_text_logo',
										 'type'     => 'select',
										 'choices'  => interioz_core_fonts()));
		
		
		$wp_customize->add_setting('interioz_setting_font_size_text_logo',
								   array('default'           => '24',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_size_text_logo',
								   array('label'    => esc_html__('Text Logo Font Size (px)', 'interioz'),
										 'section'  => 'title_tagline',
										 'settings' => 'interioz_setting_font_size_text_logo',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 8,
																'max'  => 300,
																'step' => 4)));
		
		
		$wp_customize->add_setting('interioz_setting_font_size_text_logo_sticky',
								   array('default'           => '24',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_size_text_logo_sticky',
								   array('label'    => esc_html__('Text Logo Sticky Font Size (px)', 'interioz'),
										 'section'  => 'title_tagline',
										 'settings' => 'interioz_setting_font_size_text_logo_sticky',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 8,
																'max'  => 300,
																'step' => 4)));
		
		
		$wp_customize->add_setting('interioz_setting_font_size_text_logo_mobile',
								   array('default'           => '14',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_size_text_logo_mobile',
								   array('label'    => esc_html__('Text Logo Font Size Mobile (px)', 'interioz'),
										 'section'  => 'title_tagline',
										 'settings' => 'interioz_setting_font_size_text_logo_mobile',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 8,
																'max'  => 300,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_font_weight_text_logo',
								   array('default'           => '700',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_weight_text_logo',
								   array('label'    => esc_html__('Text Logo Font Weight', 'interioz'),
										 'section'  => 'title_tagline',
										 'settings' => 'interioz_setting_font_weight_text_logo',
										 'type'     => 'select',
										 'choices'  => $interioz_font_weights));
		
		
		$wp_customize->add_setting('interioz_setting_text_transform_text_logo',
								   array('default'           => 'is-site-title-uppercase',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_text_transform_text_logo',
								   array('label'    => esc_html__('Text Logo Text Transform', 'interioz'),
										 'section'  => 'title_tagline',
										 'settings' => 'interioz_setting_text_transform_text_logo',
										 'type'     => 'select',
										 'choices'  => array(""                        => esc_html__('None', 'interioz'),
															 'is-site-title-uppercase' => esc_html__('Uppercase', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_font_tagline',
								   array('default'           => interioz_default_fonts('tagline'),
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_tagline',
								   array('label'    => esc_html__('Tagline Font', 'interioz'),
										 'section'  => 'title_tagline',
										 'settings' => 'interioz_setting_font_tagline',
										 'type'     => 'select',
										 'choices'  => interioz_core_fonts()));
		
		
		$wp_customize->add_setting('interioz_setting_font_size_tagline',
								   array('default'           => '12',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_size_tagline',
								   array('label'    => esc_html__('Tagline Font Size (px)', 'interioz'),
										 'section'  => 'title_tagline',
										 'settings' => 'interioz_setting_font_size_tagline',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 8,
																'max'  => 300,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_font_weight_tagline',
								   array('default'           => '400',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_weight_tagline',
								   array('label'    => esc_html__('Tagline Font Weight', 'interioz'),
										 'section'  => 'title_tagline',
										 'settings' => 'interioz_setting_font_weight_tagline',
										 'type'     => 'select',
										 'choices'  => $interioz_font_weights));
		
		
		$wp_customize->add_setting('interioz_setting_letter_spacing_tagline',
								   array('default'           => '0',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_letter_spacing_tagline',
								   array('label'       => esc_html__('Tagline Letter Spacing (px)', 'interioz'),
										 'section'     => 'title_tagline',
										 'settings'    => 'interioz_setting_letter_spacing_tagline',
										 'type'        => 'number',
										 'input_attrs' => array('min'  => -5,
																'max'  => 20,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_text_transform_tagline',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_text_transform_tagline',
								   array('label'    => esc_html__('Tagline Text Transform', 'interioz'),
										 'section'  => 'title_tagline',
										 'settings' => 'interioz_setting_text_transform_tagline',
										 'type'     => 'select',
										 'choices'  => array(""                     => esc_html__('None', 'interioz'),
															 'is-tagline-uppercase' => esc_html__('Uppercase', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_tagline_visibility',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_tagline_visibility',
								   array('label'    => esc_html__('Tagline Visibility', 'interioz'),
										 'section'  => 'title_tagline',
										 'settings' => 'interioz_setting_tagline_visibility',
										 'type'     => 'select',
										 'choices'  => array(""                  => esc_html__('Show', 'interioz'),
															 'is-tagline-hidden' => esc_html__('Hide', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_logo_height',
								   array('default'           => '44',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_logo_height',
								   array('label'    => esc_html__('Image Logo Height (px)', 'interioz'),
										 'section'  => 'title_tagline',
										 'settings' => 'interioz_setting_logo_height',
										 'type'     => 'range',
										 'input_attrs' => array('min'  => 10,
																'max'  => 300,
																'step' => 2)));
		
		
		$wp_customize->add_setting('interioz_setting_logo_height_mobile',
								   array('default'           => '24',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_logo_height_mobile',
								   array('label'    => esc_html__('Image Logo Height Mobile (px)', 'interioz'),
										 'section'  => 'title_tagline',
										 'settings' => 'interioz_setting_logo_height_mobile',
										 'type'     => 'range',
										 'input_attrs' => array('min'  => 10,
																'max'  => 300,
																'step' => 2)));
		
		
		$wp_customize->add_setting('interioz_setting_logo_height_sticky',
								   array('default'           => '30',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_logo_height_sticky',
								   array('label'    => esc_html__('Image Logo Sticky Height (px)', 'interioz'),
										 'section'  => 'title_tagline',
										 'settings' => 'interioz_setting_logo_height_sticky',
										 'type'     => 'range',
										 'input_attrs' => array('min'  => 10,
																'max'  => 300,
																'step' => 2)));
		
		
		$wp_customize->add_setting('interioz_setting_logo_margin',
								   array('default'           => '50',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_logo_margin',
								   array('label'    => esc_html__('Logo Margin (px)', 'interioz'),
										 'section'  => 'title_tagline',
										 'settings' => 'interioz_setting_logo_margin',
										 'type'     => 'range',
										 'input_attrs' => array('min'  => 0,
																'max'  => 500,
																'step' => 5)));
		
		
		$wp_customize->add_setting('interioz_setting_logo_margin_mobile',
								   array('default'           => '14',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_logo_margin_mobile',
								   array('label'    => esc_html__('Logo Margin Mobile (px)', 'interioz'),
										 'section'  => 'title_tagline',
										 'settings' => 'interioz_setting_logo_margin_mobile',
										 'type'     => 'range',
										 'input_attrs' => array('min'  => 0,
																'max'  => 500,
																'step' => 5)));
		
		
		$wp_customize->add_setting('interioz_setting_logo_container_width',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_logo_container_width',
								   array('label'    => esc_html__('Logo Container Width', 'interioz'),
										 'section'  => 'title_tagline',
										 'settings' => 'interioz_setting_logo_container_width',
										 'type'     => 'select',
										 'choices'  => array(""                       => esc_html__('Fixed', 'interioz'),
															 'is-logo-container-full' => esc_html__('Full', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_color_logo_text',
								   array('default'           => "",
										 'sanitize_callback' => 'sanitize_hex_color',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,
																  'interioz_control_color_logo_text',
																  array('label'    => esc_html__('Logo Text Color', 'interioz'),
																		'section'  => 'title_tagline',
																		'settings' => 'interioz_setting_color_logo_text')));
		
		
		$wp_customize->add_setting('interioz_setting_color_logo_bg',
								   array('default'           => "",
										 'sanitize_callback' => 'sanitize_hex_color',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,
																  'interioz_control_color_logo_bg',
																  array('label'    => esc_html__('Logo Bg Color', 'interioz'),
																		'section'  => 'title_tagline',
																		'settings' => 'interioz_setting_color_logo_bg')));
		
		
		$wp_customize->add_setting('interioz_setting_color_logo_bg_gradient',
								   array('default'           => "",
										 'sanitize_callback' => 'sanitize_hex_color',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,
																  'interioz_control_color_logo_bg_gradient',
																  array('label'    => esc_html__('Logo Bg Gradient Color', 'interioz'),
																		'section'  => 'title_tagline',
																		'settings' => 'interioz_setting_color_logo_bg_gradient')));
		
		
		$wp_customize->add_setting('interioz_setting_logo_bg_stretch_left',
								   array('default'           => 'is-logo-bg-stretch-left',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_logo_bg_stretch_left',
								   array('label'       => esc_html__('Logo Bg Stretch Left', 'interioz'),
										 'description' => esc_html__('Only available with header small layouts.', 'interioz'),
										 'section'     => 'title_tagline',
										 'settings'    => 'interioz_setting_logo_bg_stretch_left',
										 'type'        => 'select',
										 'choices'     => array(""                        => esc_html__('No',  'interioz'),
															    'is-logo-bg-stretch-left' => esc_html__('Yes', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_logo_padding',
								   array('default'           => '12',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_logo_padding',
								   array('label'       => esc_html__('Logo Padding (px)', 'interioz'),
										 'section'     => 'title_tagline',
										 'settings'    => 'interioz_setting_logo_padding',
										 'type'        => 'number',
										 'input_attrs' => array('min'  => 0,
																'max'  => 500,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_logo_border_radius',
								   array('default'           => '0',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_logo_border_radius',
								   array('label'       => esc_html__('Logo Border Radius (px)', 'interioz'),
										 'section'     => 'title_tagline',
										 'settings'    => 'interioz_setting_logo_border_radius',
										 'type'        => 'number',
										 'input_attrs' => array('min'  => 0,
																'max'  => 100,
																'step' => 2)));
		
		
		$wp_customize->add_setting('interioz_setting_logo_behaviour',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_logo_behaviour',
								   array('label'    => esc_html__('Logo Behaviour', 'interioz'),
										 'section'  => 'title_tagline',
										 'settings' => 'interioz_setting_logo_behaviour',
										 'type'     => 'select',
										 'choices'  => array(""                        => esc_html__('Default', 'interioz'),
															 'is-logo-stick-with-menu' => esc_html__('Stick with Menu', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_logo_hover_effect',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_logo_hover_effect',
								   array('label'    => esc_html__('Logo Hover Effect', 'interioz'),
										 'section'  => 'title_tagline',
										 'settings' => 'interioz_setting_logo_hover_effect',
										 'type'     => 'select',
										 'choices'  => array(""                          => esc_html__('None', 'interioz'),
															 'is-logo-hover-shine'       => esc_html__('Shine', 'interioz'),
															 'is-logo-hover-zoom'        => esc_html__('Zoom', 'interioz'),
															 'is-logo-hover-zoom-rotate' => esc_html__('Zoom Rotate', 'interioz'),
															 'is-logo-hover-drop-shadow' => esc_html__('Drop Shadow', 'interioz'),
															 'is-logo-hover-skew'        => esc_html__('Skew', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_before_logo_area_visibility',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_before_logo_area_visibility',
								   array('label'    => esc_html__('Before Logo Area Visibility', 'interioz'),
										 'section'  => 'title_tagline',
										 'settings' => 'interioz_setting_before_logo_area_visibility',
										 'type'     => 'select',
										 'choices'  => array(""                           => esc_html__('Show on desktop only', 'interioz'),
															 'is-site-branding-left-show' => esc_html__('Show on any device', 'interioz'),
															 'is-site-branding-left-hide' => esc_html__('Hide', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_after_logo_area_visibility',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_after_logo_area_visibility',
								   array('label'    => esc_html__('After Logo Area Visibility', 'interioz'),
										 'section'  => 'title_tagline',
										 'settings' => 'interioz_setting_after_logo_area_visibility',
										 'type'     => 'select',
										 'choices'  => array(""                            => esc_html__('Show on desktop only', 'interioz'),
															 'is-site-branding-right-show' => esc_html__('Show on any device', 'interioz'),
															 'is-site-branding-right-hide' => esc_html__('Hide', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_before_logo_area_items_align',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_before_logo_area_items_align',
								   array('label'    => esc_html__('Before Logo Area Items Align', 'interioz'),
										 'section'  => 'title_tagline',
										 'settings' => 'interioz_setting_before_logo_area_items_align',
										 'type'     => 'select',
										 'choices'  => array(""                                        => esc_html__('Center', 'interioz'),
															 'is-site-branding-left-align-items-left'  => esc_html__('Left', 'interioz'),
															 'is-site-branding-left-align-items-right' => esc_html__('Right', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_after_logo_area_items_align',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_after_logo_area_items_align',
								   array('label'    => esc_html__('After Logo Area Items Align', 'interioz'),
										 'section'  => 'title_tagline',
										 'settings' => 'interioz_setting_after_logo_area_items_align',
										 'type'     => 'select',
										 'choices'  => array(""                                         => esc_html__('Center', 'interioz'),
															 'is-site-branding-right-align-items-left'  => esc_html__('Left', 'interioz'),
															 'is-site-branding-right-align-items-right' => esc_html__('Right', 'interioz'))));
		
		
		/* ================================================== */
		
		
		$wp_customize->add_setting('interioz_setting_font_h1',
								   array('default'           => interioz_default_fonts('h1'),
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_h1',
								   array('label'    => esc_html__('Heading Font (H1)', 'interioz'),
										 'section'  => 'interioz_section_fonts',
										 'settings' => 'interioz_setting_font_h1',
										 'type'     => 'select',
										 'choices'  => interioz_core_fonts()));
		
		
		$wp_customize->add_setting('interioz_setting_font_size_h1',
								   array('default'           => '74',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_size_h1',
								   array('label'    => esc_html__('Heading (H1) Font Size (px)', 'interioz'),
										 'section'  => 'interioz_section_fonts',
										 'settings' => 'interioz_setting_font_size_h1',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 9,
																'max'  => 200,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_font_weight_h1',
								   array('default'           => '700',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_weight_h1',
								   array('label'    => esc_html__('Heading Font Weight (H1)', 'interioz'),
										 'section'  => 'interioz_section_fonts',
										 'settings' => 'interioz_setting_font_weight_h1',
										 'type'     => 'select',
										 'choices'  => $interioz_font_weights));
		
		
		$wp_customize->add_setting('interioz_setting_text_transform_h1',
								   array('default'           => 'none',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_text_transform_h1',
								   array('label'    => esc_html__('Heading Font Text Transform (H1)', 'interioz'),
										 'section'  => 'interioz_section_fonts',
										 'settings' => 'interioz_setting_text_transform_h1',
										 'type'     => 'select',
										 'choices'  => array('none'      => esc_html__('None', 'interioz'),
															 'uppercase' => esc_html__('Uppercase', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_font_h2_h6',
								   array('default'           => interioz_default_fonts('h2_h6'),
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_h2_h6',
								   array('label'    => esc_html__('Sub Heading Font (H2-H6)', 'interioz'),
										 'section'  => 'interioz_section_fonts',
										 'settings' => 'interioz_setting_font_h2_h6',
										 'type'     => 'select',
										 'choices'  => interioz_core_fonts()));
		
		
		$wp_customize->add_setting('interioz_setting_font_weight_h2_h6',
								   array('default'           => '400',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_weight_h2_h6',
								   array('label'    => esc_html__('Sub Heading Font Weight (H2-H6)', 'interioz'),
										 'section'  => 'interioz_section_fonts',
										 'settings' => 'interioz_setting_font_weight_h2_h6',
										 'type'     => 'select',
										 'choices'  => $interioz_font_weights));
		
		
		$wp_customize->add_setting('interioz_setting_text_transform_h2_h6',
								   array('default'           => 'none',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_text_transform_h2_h6',
								   array('label'    => esc_html__('Sub Heading Font Text Transform (H2-H6)', 'interioz'),
										 'section'  => 'interioz_section_fonts',
										 'settings' => 'interioz_setting_text_transform_h2_h6',
										 'type'     => 'select',
										 'choices'  => array('none'      => esc_html__('None', 'interioz'),
															 'uppercase' => esc_html__('Uppercase', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_font_body',
								   array('default'           => interioz_default_fonts('body'),
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_body',
								   array('label'    => esc_html__('Body Font', 'interioz'),
										 'section'  => 'interioz_section_fonts',
										 'settings' => 'interioz_setting_font_body',
										 'type'     => 'select',
										 'choices'  => interioz_core_fonts()));
		
		
		$wp_customize->add_setting('interioz_setting_font_size_body',
								   array('default'           => '17',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_size_body',
								   array('label'    => esc_html__('Body Font Size (px)', 'interioz'),
										 'section'  => 'interioz_section_fonts',
										 'settings' => 'interioz_setting_font_size_body',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 9,
																'max'  => 200,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_font_size_body_mobile',
								   array('default'           => '15',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_size_body_mobile',
								   array('label'    => esc_html__('Body Font Size Mobile (px)', 'interioz'),
										 'section'  => 'interioz_section_fonts',
										 'settings' => 'interioz_setting_font_size_body_mobile',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 9,
																'max'  => 200,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_body_line_height',
								   array('default'           => '1.7',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_body_line_height',
								   array('label'       => esc_html__('Body Line Height', 'interioz'),
										 'section'     => 'interioz_section_fonts',
										 'settings'    => 'interioz_setting_body_line_height',
										 'type'        => 'number',
										 'input_attrs' => array('min'  => 1,
																'max'  => 3,
																'step' => 0.1)));
		
		
		$wp_customize->add_setting('interioz_setting_font_styles',
								   array('default'           => 'Yes',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_font_styles',
								   array('label'       => esc_html__('Include All Font Weights (100-900)', 'interioz'),
										 'description' => esc_html__('Bold/italic styles.', 'interioz'),
										 'section'     => 'interioz_section_fonts',
										 'settings'    => 'interioz_setting_font_styles',
										 'type'        => 'select',
										 'choices'     => array('No'  => esc_html__('No', 'interioz'),
																'Yes' => esc_html__('Yes', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_font_char_sets_latin',
								   array('default'   		 => 1,
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport' 		 => 'refresh'));
		
		$wp_customize->add_control('interioz_control_font_char_sets_latin',
								   array('label'    => esc_html__('Latin Characters', 'interioz'),
										 'section'  => 'interioz_section_chars',
										 'settings' => 'interioz_setting_font_char_sets_latin',
										 'type'     => 'checkbox'));
		
		
		$wp_customize->add_setting('interioz_setting_font_char_sets_latin_ext',
								   array('default'   		 => 0,
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport' 		 => 'refresh'));
		
		$wp_customize->add_control('interioz_control_font_char_sets_latin_ext',
								   array('label'    => esc_html__('Latin Characters (extended)', 'interioz'),
										 'section'  => 'interioz_section_chars',
										 'settings' => 'interioz_setting_font_char_sets_latin_ext',
										 'type'     => 'checkbox'));
		
		
		$wp_customize->add_setting('interioz_setting_font_char_sets_cyrillic',
								   array('default'   	     => 0,
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport' 		 => 'refresh'));
		
		$wp_customize->add_control('interioz_control_font_char_sets_cyrillic',
								   array('label'    => esc_html__('Cyrillic Characters', 'interioz'),
										 'section'  => 'interioz_section_chars',
										 'settings' => 'interioz_setting_font_char_sets_cyrillic',
										 'type'     => 'checkbox'));
		
		
		$wp_customize->add_setting('interioz_setting_font_char_sets_cyrillic_ext',
								   array('default'      	 => 0,
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport' 		 => 'refresh'));
		
		$wp_customize->add_control('interioz_control_font_char_sets_cyrillic_ext',
								   array('label'    => esc_html__('Cyrillic Characters (extended)', 'interioz'),
										 'section'  => 'interioz_section_chars',
										 'settings' => 'interioz_setting_font_char_sets_cyrillic_ext',
										 'type'     => 'checkbox'));
		
		
		$wp_customize->add_setting('interioz_setting_font_char_sets_greek',
								   array('default'   		 => 0,
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport' 		 => 'refresh'));
		
		$wp_customize->add_control('interioz_control_font_char_sets_greek',
								   array('label'    => esc_html__('Greek Characters', 'interioz'),
										 'section'  => 'interioz_section_chars',
										 'settings' => 'interioz_setting_font_char_sets_greek',
										 'type'     => 'checkbox'));
		
		
		$wp_customize->add_setting('interioz_setting_font_char_sets_greek_ext',
								   array('default'   		 => 0,
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport' 		 => 'refresh'));
		
		$wp_customize->add_control('interioz_control_font_char_sets_greek_ext',
								   array('label'    => esc_html__('Greek Characters (extended)', 'interioz'),
										 'section'  => 'interioz_section_chars',
										 'settings' => 'interioz_setting_font_char_sets_greek_ext',
										 'type'     => 'checkbox'));
		
		
		$wp_customize->add_setting('interioz_setting_font_char_sets_vietnamese',
								   array('default'   		 => 0,
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport' 		 => 'refresh'));
		
		$wp_customize->add_control('interioz_control_font_char_sets_vietnamese',
								   array('label'    => esc_html__('Vietnamese Characters', 'interioz'),
										 'section'  => 'interioz_section_chars',
										 'settings' => 'interioz_setting_font_char_sets_vietnamese',
										 'type'     => 'checkbox'));
		
		
		/* ================================================== */
		
		
		$wp_customize->add_setting('interioz_setting_body_layout',
								   array('default'           => 'is-body-full-width',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_body_layout',
								   array('label'    => esc_html__('Body Layout', 'interioz'),
										 'section'  => 'interioz_section_layout',
										 'settings' => 'interioz_setting_body_layout',
										 'type'     => 'select',
										 'choices'  => array('is-body-full-width' => esc_html__('Full-width',   'interioz'),
															 'is-body-boxed' 	  => esc_html__('Boxed',        'interioz'),
															 'is-middle-boxed' 	  => esc_html__('Middle Boxed', 'interioz'),
															 'is-posts-boxed' 	  => esc_html__('Posts Boxed',  'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_body_top_bottom_margin',
								   array('default'           => '0',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_body_top_bottom_margin',
								   array('label'       => esc_html__('Body Top-Bottom Margin', 'interioz'),
										 'section'     => 'interioz_section_layout',
										 'settings'    => 'interioz_setting_body_top_bottom_margin',
										 'type'        => 'range',
										 'input_attrs' => array('min'  => 0,
																'max'  => 400,
																'step' => 20)));
		
		
		$wp_customize->add_setting('interioz_setting_content_width',
								   array('default'           => '1280',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_content_width',
								   array('label'       => esc_html__('Content Width (px)', 'interioz'),
										 'section'     => 'interioz_section_layout',
										 'settings'    => 'interioz_setting_content_width',
										 'type'        => 'number',
										 'input_attrs' => array('min'  => 500,
																'max'  => 5000,
																'step' => 10)));
		
		
		$wp_customize->add_setting('interioz_setting_page_post_content_width',
								   array('default'           => '800',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_page_post_content_width',
								   array('label'       => esc_html__('Page/Post Content Width (px)', 'interioz'),
										 'section'     => 'interioz_section_layout',
										 'settings'    => 'interioz_setting_page_post_content_width',
										 'type'        => 'number',
										 'input_attrs' => array('min'  => 320,
																'max'  => 2000,
																'step' => 10)));
		
		
		$wp_customize->add_setting('interioz_setting_mobile_zoom',
								   array('default'           => 'Yes',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_mobile_zoom',
								   array('label'    => esc_html__('Mobile Zoom', 'interioz'),
										 'section'  => 'interioz_section_layout',
										 'settings' => 'interioz_setting_mobile_zoom',
										 'type'     => 'select',
										 'choices'  => $interioz_setting_yes_no));
		
		
		$wp_customize->add_setting('interioz_setting_smooth_scroll',
								   array('default'           => 'no',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_smooth_scroll',
								   array('label'    => esc_html__('Smooth Scroll', 'interioz'),
										 'section'  => 'interioz_section_layout',
										 'settings' => 'interioz_setting_smooth_scroll',
										 'type'     => 'select',
										 'choices'  => array('no'  => esc_html__('No', 'interioz'),
															 'yes' => esc_html__('Yes', 'interioz'))));
		
		
		/* ================================================== */
		
		
		$wp_customize->add_setting('interioz_setting_header_layout',
								   array('default'           => 'is-header-small is-header-logo-center',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_header_layout',
								   array('label'    => esc_html__('Header Layout', 'interioz'),
										 'section'  => 'interioz_section_header_general',
										 'settings' => 'interioz_setting_header_layout',
										 'type'     => 'select',
										 'choices'  => array('is-menu-top is-menu-bar'                            => esc_html__('Menu Top',                 'interioz'),
															 'is-menu-top is-menu-bar is-logo-overflow'           => esc_html__('Menu Top Logo Overflow',   'interioz'),
															 'is-menu-bottom is-menu-bar'                         => esc_html__('Menu Bottom',              'interioz'),
															 'is-menu-bottom is-menu-bar is-menu-bottom-overflow' => esc_html__('Menu Bottom Overflow',     'interioz'),
															 'is-header-row'                                      => esc_html__('Header One Row',           'interioz'),
															 'is-header-small'                                    => esc_html__('Header Small',             'interioz'),
															 'is-header-small is-header-logo-center'              => esc_html__('Header Small Logo Center', 'interioz'),
															 'is-header-vertical is-header-vertical-left'         => esc_html__('Header Vertical Left',     'interioz'),
															 'is-header-vertical is-header-vertical-right'        => esc_html__('Header Vertical Right',    'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_header_width',
								   array('default'           => 'is-header-full-width',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_width',
								   array('label'    => esc_html__('Header Width', 'interioz'),
										 'section'  => 'interioz_section_header_general',
										 'settings' => 'interioz_setting_header_width',
										 'type'     => 'select',
										 'choices'  => array('is-header-full-width'        => esc_html__('Full', 'interioz'),
															 'is-header-fixed-width'       => esc_html__('Fixed', 'interioz'),
															 'is-header-full-with-margins' => esc_html__('Full with Margins', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_header_padding',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_padding',
								   array('label'    => esc_html__('Header Padding', 'interioz'),
										 'section'  => 'interioz_section_header_general',
										 'settings' => 'interioz_setting_header_padding',
										 'type'     => 'select',
										 'choices'  => array(""                        => esc_html__('Left and Right', 'interioz'),
															 'is-header-padding-left'  => esc_html__('Left Only', 'interioz'),
															 'is-header-padding-right' => esc_html__('Right Only', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_header_bg_img',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,
																  'interioz_control_header_bg_img',
																  array('label'       => esc_html__('Header Background Image', 'interioz'),
																		'description' => esc_html__('Upload an image or choose from your media library.', 'interioz'),
																		'section'     => 'interioz_section_header_general',
																		'settings'    => 'interioz_setting_header_bg_img')));
		
		
		$wp_customize->add_setting('interioz_setting_header_parallax_effect',
								   array('default'           => 'is-header-parallax-no',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_header_parallax_effect',
								   array('label'    => esc_html__('Header Parallax Effect', 'interioz'),
										 'section'  => 'interioz_section_header_general',
										 'settings' => 'interioz_setting_header_parallax_effect',
										 'type'     => 'select',
										 'choices'  => array('is-header-parallax-no' => esc_html__('No', 'interioz'),
															 'is-header-parallax' 	 => esc_html__('Yes', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_header_shadow',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_shadow',
								   array('label'    => esc_html__('Header Shadow', 'interioz'),
										 'section'  => 'interioz_section_header_general',
										 'settings' => 'interioz_setting_header_shadow',
										 'type'     => 'select',
										 'choices'  => array(''                              => esc_html__('None', 'interioz'),
															 'is-header-shadow-soft'         => esc_html__('Soft', 'interioz'),
															 'is-header-shadow-soft-short'   => esc_html__('Soft Short', 'interioz'),
															 'is-header-shadow-soft-shorter' => esc_html__('Soft Shorter', 'interioz'),
															 'is-header-shadow-soft-long'    => esc_html__('Soft Long', 'interioz'),
															 'is-header-shadow-offset'       => esc_html__('Offset', 'interioz'),
															 'is-header-shadow-sides'        => esc_html__('Sides', 'interioz'),
															 'is-header-shadow-layers'       => esc_html__('Layers', 'interioz'),
															 'is-header-shadow-inset'        => esc_html__('Inset', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_header_sticky_shadow',
								   array('default'           => 'is-header-sticky-shadow-soft-shorter',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_sticky_shadow',
								   array('label'    => esc_html__('Header Sticky Shadow', 'interioz'),
										 'section'  => 'interioz_section_header_general',
										 'settings' => 'interioz_setting_header_sticky_shadow',
										 'type'     => 'select',
										 'choices'  => array(''                                     => esc_html__('Inherit',      'interioz'),
															 'is-header-sticky-shadow-soft'         => esc_html__('Soft',         'interioz'),
															 'is-header-sticky-shadow-soft-short'   => esc_html__('Soft Short',   'interioz'),
															 'is-header-sticky-shadow-soft-shorter' => esc_html__('Soft Shorter', 'interioz'),
															 'is-header-sticky-shadow-soft-long'    => esc_html__('Soft Long',    'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_header_inner_style',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_inner_style',
								   array('label'    => esc_html__('Header Inner Style', 'interioz'),
										 'section'  => 'interioz_section_header_general',
										 'settings' => 'interioz_setting_header_inner_style',
										 'type'     => 'select',
										 'choices'  => array(''                                                        => esc_html__('Minimal',              'interioz'),
															 'is-header-inline-borders'                                => esc_html__('Inline Borders',       'interioz'),
															 'is-header-inline-borders is-header-inline-borders-light' => esc_html__('Inline Borders Light', 'interioz'),
															 'is-header-inline-borders is-header-inline-borders-bold'  => esc_html__('Inline Borders Bold',  'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_header_transparent_style',
								   array('default'           => 'is-header-transparent-border-bottom',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_transparent_style',
								   array('label'    => esc_html__('Header Transparent Style', 'interioz'),
										 'section'  => 'interioz_section_header_general',
										 'settings' => 'interioz_setting_header_transparent_style',
										 'type'     => 'select',
										 'choices'  => array(''                                    => esc_html__('Minimal',             'interioz'),
															 'is-header-transparent-border-bottom' => esc_html__('Border Bottom',       'interioz'),
															 'is-header-border-fixed'              => esc_html__('Border Bottom Fixed', 'interioz'),
															 'is-header-transparent-border-all'    => esc_html__('Border All',          'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_header_bg_blur',
								   array('default'           => 'is-header-bg-blur-intense',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_bg_blur',
								   array('label'       => esc_html__('Header Bg Blur (Experimental)', 'interioz'),
										 'description' => esc_html__('Incompatible with header smart sticky.', 'interioz'),
										 'section'     => 'interioz_section_header_general',
										 'settings'    => 'interioz_setting_header_bg_blur',
										 'type'        => 'select',
										 'choices'     => array(''                           => esc_html__('None',     'interioz'),
																'is-header-bg-blur-slightly' => esc_html__('Slightly', 'interioz'),
																'is-header-bg-blur-medium'   => esc_html__('Medium',   'interioz'),
																'is-header-bg-blur-more'     => esc_html__('More',     'interioz'),
																'is-header-bg-blur-intense'  => esc_html__('Intense',  'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_header_bg_video',
								   array('default' 			 => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport' 		 => 'refresh'));
		
		$wp_customize->add_control('interioz_control_header_bg_video',
								   array('label'       => esc_html__('Header Background Video',  'interioz'),
										 'description' => esc_html__('YouTube, Vimeo page url.', 'interioz'),
										 'section'     => 'interioz_section_header_general',
										 'settings'    => 'interioz_setting_header_bg_video',
										 'type'        => 'text'));
		
		
		$wp_customize->add_setting('interioz_setting_header_mask_style',
								   array('default'           => 'solid',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_mask_style',
								   array('label'    => esc_html__('Header Mask Style', 'interioz'),
										 'section'  => 'interioz_section_header_general',
										 'settings' => 'interioz_setting_header_mask_style',
										 'type'     => 'select',
										 'choices'  => array('horizontal' => esc_html__('Horizontal Gradient', 'interioz'),
															 'vertical'   => esc_html__('Vertical Gradient',   'interioz'),
															 'radial' 	  => esc_html__('Radial Gradient',     'interioz'),
															 'solid'      => esc_html__('Solid Color',         'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_color_header_mask_1',
								   array('default'           => '#0009ba',
										 'sanitize_callback' => 'sanitize_hex_color',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,
																  'interioz_control_color_header_mask_1',
																  array('label'    => esc_html__('Header Mask Color 1', 'interioz'),
																		'section'  => 'interioz_section_header_general',
																		'settings' => 'interioz_setting_color_header_mask_1')));
		
		
		$wp_customize->add_setting('interioz_setting_color_header_mask_2',
								   array('default'           => '#cc8b47',
										 'sanitize_callback' => 'sanitize_hex_color',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,
																  'interioz_control_color_header_mask_2',
																  array('label'    => esc_html__('Header Mask Color 2', 'interioz'),
																		'section'  => 'interioz_section_header_general',
																		'settings' => 'interioz_setting_color_header_mask_2')));
		
		
		$wp_customize->add_setting('interioz_setting_header_mask_opacity',
								   array('default'           => '0',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_mask_opacity',
								   array('label'       => esc_html__('Header Mask Opacity', 'interioz'),
										 'section'     => 'interioz_section_header_general',
										 'settings'    => 'interioz_setting_header_mask_opacity',
										 'type'        => 'range',
										 'input_attrs' => array('min'  => 0,
																'max'  => 1,
																'step' => 0.05)));
		
		
		$wp_customize->add_setting('interioz_setting_header_half_transparent_bg_opacity',
								   array('default'           => '0.1',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_half_transparent_bg_opacity',
								   array('label'       => esc_html__('Header Half Transparent Bg Opacity', 'interioz'),
										 'section'     => 'interioz_section_header_general',
										 'settings'    => 'interioz_setting_header_half_transparent_bg_opacity',
										 'type'        => 'range',
										 'input_attrs' => array('min'  => 0,
																'max'  => 1,
																'step' => 0.05)));
		
		
		$wp_customize->add_setting('interioz_setting_header_text_color',
								   array('default'           => 'is-header-light',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_text_color',
								   array('label'    => esc_html__('Header Text Color', 'interioz'),
										 'section'  => 'interioz_section_header_general',
										 'settings' => 'interioz_setting_header_text_color',
										 'type'     => 'select',
										 'choices'  => array('is-header-light' => esc_html__('Light', 'interioz'),
															 'is-header-dark'  => esc_html__('Dark', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_color_header_text_custom',
								   array('default'           => '#0a0a0a',
										 'sanitize_callback' => 'sanitize_hex_color',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,
																  'interioz_control_color_header_text_custom',
																  array('label'    => esc_html__('Header Text Custom Color', 'interioz'),
																		'section'  => 'interioz_section_header_general',
																		'settings' => 'interioz_setting_color_header_text_custom')));
		
		
		$wp_customize->add_setting('interioz_setting_color_header_border',
								   array('default'           => "",
										 'sanitize_callback' => 'sanitize_hex_color',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,
																  'interioz_control_color_header_border',
																  array('label'    => esc_html__('Header Border Color', 'interioz'),
																		'section'  => 'interioz_section_header_general',
																		'settings' => 'interioz_setting_color_header_border')));
		
		
		$wp_customize->add_setting('interioz_setting_color_header_border_gradient',
								   array('default'           => "",
										 'sanitize_callback' => 'sanitize_hex_color',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,
																  'interioz_control_color_header_border_gradient',
																  array('label'    => esc_html__('Header Border Gradient Color', 'interioz'),
																		'section'  => 'interioz_section_header_general',
																		'settings' => 'interioz_setting_color_header_border_gradient')));
		
		
		$wp_customize->add_setting('interioz_setting_header_border_opacity',
								   array('default'           => '0',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_border_opacity',
								   array('label'    => esc_html__('Header Border Opacity', 'interioz'),
										 'section'  => 'interioz_section_header_general',
										 'settings' => 'interioz_setting_header_border_opacity',
										 'type'     => 'range',
										 'input_attrs' => array('min'  => 0,
																'max'  => 1,
																'step' => 0.04)));
		
		
		$wp_customize->add_setting('interioz_setting_color_header_bg',
								   array('default'           => '#ffffff',
										 'sanitize_callback' => 'sanitize_hex_color',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,
																  'interioz_control_color_header_bg',
																  array('label'    => esc_html__('Header Background Color', 'interioz'),
																		'section'  => 'interioz_section_header_general',
																		'settings' => 'interioz_setting_color_header_bg')));
		
		
		$wp_customize->add_setting('interioz_setting_color_header_background_gradient',
								   array('default'           => "",
										 'sanitize_callback' => 'sanitize_hex_color',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,
																  'interioz_control_color_header_background_gradient',
																  array('label'    => esc_html__('Header Background Gradient Color', 'interioz'),
																		'section'  => 'interioz_section_header_general',
																		'settings' => 'interioz_setting_color_header_background_gradient')));
		
		
		$wp_customize->add_setting('interioz_setting_header_search',
								   array('default'           => 'is-header-search-disabled',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_header_search',
								   array('label'    => esc_html__('Header Search', 'interioz'),
										 'section'  => 'interioz_section_header_general',
										 'settings' => 'interioz_setting_header_search',
										 'type'     => 'select',
										 'choices'  => array(""                          => esc_html__('Yes', 'interioz'),
										                     'is-header-search-disabled' => esc_html__('No',  'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_header_row_padding',
								   array('default'           => '12',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_row_padding',
								   array('label'    => esc_html__('Header Row Padding (px)', 'interioz'),
										 'section'  => 'interioz_section_header_general',
										 'settings' => 'interioz_setting_header_row_padding',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 0,
																'max'  => 500,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_header_vertical_width',
								   array('default'           => '260',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_vertical_width',
								   array('label'    => esc_html__('Header Vertical Width (px)', 'interioz'),
										 'section'  => 'interioz_section_header_general',
										 'settings' => 'interioz_setting_header_vertical_width',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 100,
																'max'  => 600,
																'step' => 10)));
		
		
		$wp_customize->add_setting('interioz_setting_header_bg_shape',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_header_bg_shape',
								   array('label'    => esc_html__('Header Bg Shape', 'interioz'),
										 'section'  => 'interioz_section_header_general',
										 'settings' => 'interioz_setting_header_bg_shape',
										 'type'     => 'select',
										 'choices'  => array(""                => esc_html__('None', 'interioz'),
															 'round'           => esc_html__('Round', 'interioz'),
															 'round_layers'    => esc_html__('Round Layers', 'interioz'),
															 'curtain'         => esc_html__('Curtain', 'interioz'),
															 'chevron'         => esc_html__('Chevron', 'interioz'),
															 'cut_left'        => esc_html__('Cut Left', 'interioz'),
															 'cut_left_round'  => esc_html__('Cut Left Round', 'interioz'),
															 'cut_right'       => esc_html__('Cut Right', 'interioz'),
															 'cut_right_round' => esc_html__('Cut Right Round', 'interioz'),
															 'wave_1'          => esc_html__('Wave 1', 'interioz'),
															 'wave_2'          => esc_html__('Wave 2', 'interioz'),
															 'wave_3'          => esc_html__('Wave 3', 'interioz'),
															 'ribbon'          => esc_html__('Ribbon', 'interioz'),
															 'ribbon_round'    => esc_html__('Ribbon Round', 'interioz'),
															 'lines'           => esc_html__('Lines', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_header_bg_shape_height',
								   array('default'           => '50',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_bg_shape_height',
								   array('label'    => esc_html__('Header Bg Shape Height (px)', 'interioz'),
										 'section'  => 'interioz_section_header_general',
										 'settings' => 'interioz_setting_header_bg_shape_height',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 0,
																'max'  => 100,
																'step' => 5)));
		
		
		$wp_customize->add_setting('interioz_setting_header_border_top_width',
								   array('default'           => '0',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_border_top_width',
								   array('label'    => esc_html__('Header Border Top Width (px)', 'interioz'),
										 'section'  => 'interioz_section_header_general',
										 'settings' => 'interioz_setting_header_border_top_width',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => -30,
																'max'  => 30,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_header_border_bottom_width',
								   array('default'           => '0',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_border_bottom_width',
								   array('label'    => esc_html__('Header Border Bottom Width (px)', 'interioz'),
										 'section'  => 'interioz_section_header_general',
										 'settings' => 'interioz_setting_header_border_bottom_width',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => -30,
																'max'  => 30,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_header_border_left_width',
								   array('default'           => '0',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_border_left_width',
								   array('label'    => esc_html__('Header Border Left Width (px)', 'interioz'),
										 'section'  => 'interioz_section_header_general',
										 'settings' => 'interioz_setting_header_border_left_width',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => -30,
																'max'  => 30,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_header_border_right_width',
								   array('default'           => '0',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_border_right_width',
								   array('label'    => esc_html__('Header Border Right Width (px)', 'interioz'),
										 'section'  => 'interioz_section_header_general',
										 'settings' => 'interioz_setting_header_border_right_width',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => -30,
																'max'  => 30,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_header_border_top_radius',
								   array('default'           => '0',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_border_top_radius',
								   array('label'    => esc_html__('Header Border Top Radius (px)', 'interioz'),
										 'section'  => 'interioz_section_header_general',
										 'settings' => 'interioz_setting_header_border_top_radius',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 0,
																'max'  => 200,
																'step' => 2)));
		
		
		$wp_customize->add_setting('interioz_setting_header_border_bottom_radius',
								   array('default'           => '0',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_border_bottom_radius',
								   array('label'    => esc_html__('Header Border Bottom Radius (px)', 'interioz'),
										 'section'  => 'interioz_section_header_general',
										 'settings' => 'interioz_setting_header_border_bottom_radius',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 0,
																'max'  => 200,
																'step' => 2)));
		
		
		/* ================================================== */
		
		
		$wp_customize->add_setting('interioz_setting_menu_behaviour',
								   array('default'       	 => 'is-menu-sticky',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_menu_behaviour',
								   array('label'    => esc_html__('Menu Behaviour', 'interioz'),
										 'section'  => 'interioz_section_header_menu',
										 'settings' => 'interioz_setting_menu_behaviour',
										 'type'     => 'select',
										 'choices'  => array('is-menu-sticky' 					   => esc_html__('Sticky', 'interioz'),
														     'is-menu-sticky is-menu-smart-sticky' => esc_html__('Smart Sticky', 'interioz'),
														     'is-menu-static' 					   => esc_html__('Static', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_menu_width',
								   array('default'       	 => 'is-menu-full',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_menu_width',
								   array('label'    => esc_html__('Menu Width', 'interioz'),
										 'section'  => 'interioz_section_header_menu',
										 'settings' => 'interioz_setting_menu_width',
										 'type'     => 'select',
										 'choices'  => array('is-menu-fixed-width' => esc_html__('Fixed',    'interioz'),
														     'is-menu-fixed-bg'    => esc_html__('Fixed Bg', 'interioz'),
														     'is-menu-full'        => esc_html__('Full',     'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_menu_height',
								   array('default'           => '64',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_menu_height',
								   array('label'    => esc_html__('Menu Height (px)', 'interioz'),
										 'section'  => 'interioz_section_header_menu',
										 'settings' => 'interioz_setting_menu_height',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 10,
																'max'  => 200,
																'step' => 5)));
		
		
		$wp_customize->add_setting('interioz_setting_menu_sticky_height',
								   array('default'           => '64',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_menu_sticky_height',
								   array('label'    => esc_html__('Menu Sticky Height (px)', 'interioz'),
										 'section'  => 'interioz_section_header_menu',
										 'settings' => 'interioz_setting_menu_sticky_height',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 10,
																'max'  => 200,
																'step' => 5)));
		
		
		$wp_customize->add_setting('interioz_setting_header_menu_align',
								   array('default'           => 'is-menu-align-center',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_menu_align',
								   array('label'    => esc_html__('Menu Align', 'interioz'),
										 'section'  => 'interioz_section_header_menu',
										 'settings' => 'interioz_setting_header_menu_align',
										 'type'     => 'select',
										 'choices'  => array('is-menu-align-center' => esc_html__('Center', 'interioz'),
															 'is-menu-align-left'   => esc_html__('Left', 'interioz'),
															 'is-menu-align-right'  => esc_html__('Right', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_menu_shadow',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_menu_shadow',
								   array('label'    => esc_html__('Menu Shadow', 'interioz'),
										 'section'  => 'interioz_section_header_menu',
										 'settings' => 'interioz_setting_menu_shadow',
										 'type'     => 'select',
										 'choices'  => array(''                            => esc_html__('None', 'interioz'),
															 'is-menu-shadow-soft'         => esc_html__('Soft', 'interioz'),
															 'is-menu-shadow-soft-short'   => esc_html__('Soft Short', 'interioz'),
															 'is-menu-shadow-soft-shorter' => esc_html__('Soft Shorter', 'interioz'),
															 'is-menu-shadow-soft-long'    => esc_html__('Soft Long', 'interioz'),
															 'is-menu-shadow-offset'       => esc_html__('Offset', 'interioz'),
															 'is-menu-shadow-sides'        => esc_html__('Sides', 'interioz'),
															 'is-menu-shadow-layers'       => esc_html__('Layers', 'interioz'),
															 'is-menu-shadow-inset'        => esc_html__('Inset', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_menu_sticky_shadow',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_menu_sticky_shadow',
								   array('label'    => esc_html__('Menu Sticky Shadow', 'interioz'),
										 'section'  => 'interioz_section_header_menu',
										 'settings' => 'interioz_setting_menu_sticky_shadow',
										 'type'     => 'select',
										 'choices'  => array(''                                   => esc_html__('Inherit', 'interioz'),
															 'is-menu-sticky-shadow-soft'         => esc_html__('Soft', 'interioz'),
															 'is-menu-sticky-shadow-soft-short'   => esc_html__('Soft Short', 'interioz'),
															 'is-menu-sticky-shadow-soft-shorter' => esc_html__('Soft Shorter', 'interioz'),
															 'is-menu-sticky-shadow-soft-long'    => esc_html__('Soft Long', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_font_menu',
								   array('default'           => interioz_default_fonts('menu'),
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_menu',
								   array('label'       => esc_html__('Menu Font', 'interioz'),
										 'description' => "",
										 'section'     => 'interioz_section_header_menu',
										 'settings'    => 'interioz_setting_font_menu',
										 'type'        => 'select',
										 'choices'     => interioz_core_fonts()));
		
		
		$wp_customize->add_setting('interioz_setting_font_size_nav_menu',
								   array('default'           => '13',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_size_nav_menu',
								   array('label'    => esc_html__('Menu Font Size (px)', 'interioz'),
										 'section'  => 'interioz_section_header_menu',
										 'settings' => 'interioz_setting_font_size_nav_menu',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 9,
																'max'  => 200,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_font_weight_nav_menu',
								   array('default'           => '500',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_weight_nav_menu',
								   array('label'    => esc_html__('Menu Font Weight', 'interioz'),
										 'section'  => 'interioz_section_header_menu',
										 'settings' => 'interioz_setting_font_weight_nav_menu',
										 'type'     => 'select',
										 'choices'  => $interioz_font_weights));
		
		
		$wp_customize->add_setting('interioz_setting_letter_spacing_nav_menu',
								   array('default'           => '1',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_letter_spacing_nav_menu',
								   array('label'    => esc_html__('Menu Letter Spacing (px)', 'interioz'),
										 'section'  => 'interioz_section_header_menu',
										 'settings' => 'interioz_setting_letter_spacing_nav_menu',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => -5,
																'max'  => 20,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_header_menu_text_transform',
								   array('default'           => 'is-menu-uppercase',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_menu_text_transform',
								   array('label'    => esc_html__('Menu Text Transform', 'interioz'),
										 'section'  => 'interioz_section_header_menu',
										 'settings' => 'interioz_setting_header_menu_text_transform',
										 'type'     => 'select',
										 'choices'  => array('is-menu-uppercase'      => esc_html__('Uppercase', 'interioz'),
															 'is-menu-none-uppercase' => esc_html__('None', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_header_menu_border_top_width',
								   array('default'           => '0',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_menu_border_top_width',
								   array('label'    => esc_html__('Menu Border Top Width (px)', 'interioz'),
										 'section'  => 'interioz_section_header_menu',
										 'settings' => 'interioz_setting_header_menu_border_top_width',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => -30,
																'max'  => 30,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_header_menu_border_bottom_width',
								   array('default'           => '0',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_menu_border_bottom_width',
								   array('label'    => esc_html__('Menu Border Bottom Width (px)', 'interioz'),
										 'section'  => 'interioz_section_header_menu',
										 'settings' => 'interioz_setting_header_menu_border_bottom_width',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => -30,
																'max'  => 30,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_header_menu_border_left_width',
								   array('default'           => '0',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_menu_border_left_width',
								   array('label'    => esc_html__('Menu Border Left Width (px)', 'interioz'),
										 'section'  => 'interioz_section_header_menu',
										 'settings' => 'interioz_setting_header_menu_border_left_width',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => -30,
																'max'  => 30,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_header_menu_border_right_width',
								   array('default'           => '0',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_menu_border_right_width',
								   array('label'    => esc_html__('Menu Border Right Width (px)', 'interioz'),
										 'section'  => 'interioz_section_header_menu',
										 'settings' => 'interioz_setting_header_menu_border_right_width',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => -30,
																'max'  => 30,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_header_menu_border_top_radius',
								   array('default'           => '0',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_menu_border_top_radius',
								   array('label'    => esc_html__('Menu Border Top Radius (px)', 'interioz'),
										 'section'  => 'interioz_section_header_menu',
										 'settings' => 'interioz_setting_header_menu_border_top_radius',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 0,
																'max'  => 200,
																'step' => 2)));
		
		
		$wp_customize->add_setting('interioz_setting_header_menu_border_bottom_radius',
								   array('default'           => '0',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_menu_border_bottom_radius',
								   array('label'    => esc_html__('Menu Border Bottom Radius (px)', 'interioz'),
										 'section'  => 'interioz_section_header_menu',
										 'settings' => 'interioz_setting_header_menu_border_bottom_radius',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 0,
																'max'  => 200,
																'step' => 2)));
		
		
		$wp_customize->add_setting('interioz_setting_menu_links_borders',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_menu_links_borders',
								   array('label'    => esc_html__('Menu Links Borders', 'interioz'),
										 'section'  => 'interioz_section_header_menu',
										 'settings' => 'interioz_setting_menu_links_borders',
										 'type'     => 'select',
										 'choices'  => array(''                                                     => esc_html__('None', 'interioz'),
															 'is-menu-inline-borders'                               => esc_html__('Side', 'interioz'),
															 'is-menu-inline-borders is-menu-inline-borders-top'    => esc_html__('Side and Top', 'interioz'),
															 'is-menu-inline-borders is-menu-inline-borders-bottom' => esc_html__('Side and Bottom', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_menu_links_borders_style',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_menu_links_borders_style',
								   array('label'    => esc_html__('Menu Links Borders Style', 'interioz'),
										 'section'  => 'interioz_section_header_menu',
										 'settings' => 'interioz_setting_menu_links_borders_style',
										 'type'     => 'select',
										 'choices'  => array(''                             => esc_html__('Thin', 'interioz'),
															 'is-menu-inline-borders-bold'  => esc_html__('Bold', 'interioz'),
															 'is-menu-inline-borders-light' => esc_html__('Light', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_header_menu_link_hover_style',
								   array('default'           => 'is-menu-hover-badge is-menu-hover-badge-round',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_menu_link_hover_style',
								   array('label'    => esc_html__('Menu Link Hover Style', 'interioz'),
										 'section'  => 'interioz_section_header_menu',
										 'settings' => 'interioz_setting_header_menu_link_hover_style',
										 'type'     => 'select',
										 'choices'  => array(""                                                                               => esc_html__('Legacy',                 'interioz'),
															 'is-menu-hover-underline'                                                        => esc_html__('Underline',              'interioz'),
															 'is-menu-hover-underline is-menu-hover-underline-bold'                           => esc_html__('Underline Bold',         'interioz'),
															 'is-menu-hover-overline'                                                         => esc_html__('Overline',               'interioz'),
															 'is-menu-hover-badge'                                                            => esc_html__('Badge',                  'interioz'),
															 'is-menu-hover-badge is-menu-hover-badge-horizontal'                             => esc_html__('Badge Horizontal',       'interioz'),
															 'is-menu-hover-badge is-menu-hover-badge-center'                                 => esc_html__('Badge Center',           'interioz'),
															 'is-menu-hover-badge is-menu-hover-badge-round'                                  => esc_html__('Badge Round',            'interioz'),
															 'is-menu-hover-solid'                                                            => esc_html__('Solid',                  'interioz'),
															 'is-menu-hover-solid-horizontal is-menu-hover-solid'                             => esc_html__('Solid Horizontal',       'interioz'),
															 'is-menu-hover-solid is-menu-hover-skew'                                         => esc_html__('Solid Skew',             'interioz'),
															 'is-menu-hover-solid is-menu-hover-skew is-menu-hover-solid-horizontal'          => esc_html__('Solid Skew Horizontal',  'interioz'),
															 'is-menu-hover-solid is-menu-hover-overflow'                                     => esc_html__('Solid Overflow',         'interioz'),
															 'is-menu-hover-solid is-menu-hover-overflow is-menu-hover-arrow'                 => esc_html__('Solid Arrow',            'interioz'),
															 'is-menu-hover-solid is-menu-hover-overflow is-menu-hover-arrow-left'            => esc_html__('Solid Arrow Left',       'interioz'),
															 'is-menu-hover-solid is-menu-hover-overflow is-menu-hover-arrow-right'           => esc_html__('Solid Arrow Right',      'interioz'),
															 'is-menu-hover-solid is-menu-hover-overflow is-menu-hover-cut-left'              => esc_html__('Solid Cut Left',         'interioz'),
															 'is-menu-hover-solid is-menu-hover-overflow is-menu-hover-cut-right'             => esc_html__('Solid Cut Right',        'interioz'),
															 'is-menu-hover-solid is-menu-hover-overflow is-menu-hover-chat-box'              => esc_html__('Solid Chat Box',         'interioz'),
															 'is-menu-hover-solid is-menu-hover-overflow is-menu-hover-ribbon'                => esc_html__('Ribbon',                 'interioz'),
															 'is-menu-hover-solid is-menu-hover-overflow is-menu-hover-chevron'               => esc_html__('Chevron',                'interioz'),
															 'is-menu-hover-solid is-menu-hover-overflow is-menu-hover-paper-tear'            => esc_html__('Paper Tear',             'interioz'),
															 'is-menu-hover-borders'                                                          => esc_html__('Borders',                'interioz'),
															 'is-menu-hover-borders is-menu-hover-borders-bold'                               => esc_html__('Borders Bold',           'interioz'),
															 'is-menu-hover-borders is-menu-hover-borders-round'                              => esc_html__('Borders Round',          'interioz'),
															 'is-menu-hover-borders is-menu-hover-borders-round is-menu-hover-borders-bold'   => esc_html__('Borders Round Bold',     'interioz'),
															 'is-menu-hover-border-top'                                                       => esc_html__('Border Top',             'interioz'),
															 'is-menu-hover-border-bottom'                                                    => esc_html__('Border Bottom',          'interioz'),
															 'is-menu-hover-marker'                                                           => esc_html__('Marker',                 'interioz'),
															 'is-menu-hover-marker is-menu-hover-marker-bold'                                 => esc_html__('Marker Bold',            'interioz'),
															 'is-menu-hover-marker is-menu-hover-marker-horizontal'                           => esc_html__('Marker Horizontal',      'interioz'),
															 'is-menu-hover-marker is-menu-hover-marker-horizontal is-menu-hover-marker-bold' => esc_html__('Marker Horizontal Bold', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_header_menu_style',
								   array('default'           => 'is-menu-light',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_menu_style',
								   array('label'    => esc_html__('Menu Text Color', 'interioz'),
										 'section'  => 'interioz_section_header_menu',
										 'settings' => 'interioz_setting_header_menu_style',
										 'type'     => 'select',
										 'choices'  => array('is-menu-light' => esc_html__('Light', 'interioz'),
															 'is-menu-dark'  => esc_html__('Dark',  'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_color_menu_active_link_text',
								   array('default'           => '#ffffff',
										 'sanitize_callback' => 'sanitize_hex_color',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,
																  'interioz_control_color_menu_active_link_text',
																  array('label'    => esc_html__('Menu Active Link Text Color', 'interioz'),
																		'section'  => 'interioz_section_header_menu',
																		'settings' => 'interioz_setting_color_menu_active_link_text')));
		
		
		$wp_customize->add_setting('interioz_setting_color_menu_active_link_bg_border',
								   array('default'           => '#0a0000',
										 'sanitize_callback' => 'sanitize_hex_color',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,
																  'interioz_control_color_menu_active_link_bg_border',
																  array('label'    => esc_html__('Menu Active Link Bg-Border Color', 'interioz'),
																		'section'  => 'interioz_section_header_menu',
																		'settings' => 'interioz_setting_color_menu_active_link_bg_border')));
		
		
		$wp_customize->add_setting('interioz_setting_color_menu_link_hover_text',
								   array('default'           => '#0a0a0a',
										 'sanitize_callback' => 'sanitize_hex_color',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,
																  'interioz_control_color_menu_link_hover_text',
																  array('label'    => esc_html__('Menu Link Hover Text Color', 'interioz'),
																		'section'  => 'interioz_section_header_menu',
																		'settings' => 'interioz_setting_color_menu_link_hover_text')));
		
		
		$wp_customize->add_setting('interioz_setting_color_menu_link_hover_bg_border',
								   array('default'           => '#ededed',
										 'sanitize_callback' => 'sanitize_hex_color',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,
																  'interioz_control_color_menu_link_hover_bg_border',
																  array('label'    => esc_html__('Menu Link Hover Bg-Border Color', 'interioz'),
																		'section'  => 'interioz_section_header_menu',
																		'settings' => 'interioz_setting_color_menu_link_hover_bg_border')));
		
		$wp_customize->add_setting('interioz_setting_color_menu_bg',
								   array('default'           => '#ffffff',
										 'sanitize_callback' => 'sanitize_hex_color',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,
																  'interioz_control_color_menu_bg',
																  array('label'    => esc_html__('Menu Background Color', 'interioz'),
																		'section'  => 'interioz_section_header_menu',
																		'settings' => 'interioz_setting_color_menu_bg')));
		
		
		$wp_customize->add_setting('interioz_setting_color_menu_background_gradient',
								   array('default'           => "",
										 'sanitize_callback' => 'sanitize_hex_color',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,
																  'interioz_control_color_menu_background_gradient',
																  array('label'    => esc_html__('Menu Background Gradient Color', 'interioz'),
																		'section'  => 'interioz_section_header_menu',
																		'settings' => 'interioz_setting_color_menu_background_gradient')));
		
		
		$wp_customize->add_setting('interioz_setting_color_menu_border',
								   array('default'           => "",
										 'sanitize_callback' => 'sanitize_hex_color',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,
																  'interioz_control_color_menu_border',
																  array('label'    => esc_html__('Menu Border Color', 'interioz'),
																		'section'  => 'interioz_section_header_menu',
																		'settings' => 'interioz_setting_color_menu_border')));
		
		
		$wp_customize->add_setting('interioz_setting_color_menu_border_gradient',
								   array('default'           => "",
										 'sanitize_callback' => 'sanitize_hex_color',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,
																  'interioz_control_color_menu_border_gradient',
																  array('label'    => esc_html__('Menu Border Gradient Color', 'interioz'),
																		'section'  => 'interioz_section_header_menu',
																		'settings' => 'interioz_setting_color_menu_border_gradient')));
		
		
		$wp_customize->add_setting('interioz_setting_menu_border_opacity',
								   array('default'           => '1',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_menu_border_opacity',
								   array('label'    => esc_html__('Menu Border Opacity', 'interioz'),
										 'section'  => 'interioz_section_header_menu',
										 'settings' => 'interioz_setting_menu_border_opacity',
										 'type'     => 'range',
										 'input_attrs' => array('min'  => 0,
																'max'  => 1,
																'step' => 0.04)));
		
		
		$wp_customize->add_setting('interioz_setting_header_sub_menu_style',
								   array('default'           => 'is-submenu-light',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_sub_menu_style',
								   array('label'    => esc_html__('Sub Menu Style', 'interioz'),
										 'section'  => 'interioz_section_header_menu',
										 'settings' => 'interioz_setting_header_sub_menu_style',
										 'type'     => 'select',
										 'choices'  => array('is-submenu-light'        => esc_html__('Light',        'interioz'),
															 'is-submenu-light-border' => esc_html__('Light Border', 'interioz'),
															 'is-submenu-dark'         => esc_html__('Dark',         'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_header_sub_menu_align',
								   array('default'           => 'is-submenu-align-left',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_sub_menu_align',
								   array('label'    => esc_html__('Sub Menu Align', 'interioz'),
										 'section'  => 'interioz_section_header_menu',
										 'settings' => 'interioz_setting_header_sub_menu_align',
										 'type'     => 'select',
										 'choices'  => array('is-submenu-align-center' => esc_html__('Center', 'interioz'),
															 'is-submenu-align-left'   => esc_html__('Left', 'interioz'),
															 'is-submenu-align-right'  => esc_html__('Right', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_header_sub_menu_animation',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_sub_menu_animation',
								   array('label'    => esc_html__('Sub Menu Animation', 'interioz'),
										 'section'  => 'interioz_section_header_menu',
										 'settings' => 'interioz_setting_header_sub_menu_animation',
										 'type'     => 'select',
										 'choices'  => array(""                              => esc_html__('Fade In',       'interioz'),
															 'is-sub-menu-ani-fade-in-left'  => esc_html__('Fade In Left',  'interioz'),
															 'is-sub-menu-ani-fade-in-right' => esc_html__('Fade In Right', 'interioz'),
															 'is-sub-menu-ani-fade-in-up'    => esc_html__('Fade In Up',    'interioz'),
															 'is-sub-menu-ani-fade-in-down'  => esc_html__('Fade In Down',  'interioz'),
															 'is-sub-menu-ani-zoom-in'       => esc_html__('Zoom In',       'interioz'),
															 'is-sub-menu-ani-blur-in'       => esc_html__('Blur In',       'interioz'),
															 'is-sub-menu-ani-blur-in-left'  => esc_html__('Blur In Left',  'interioz'),
															 'is-sub-menu-ani-blur-in-right' => esc_html__('Blur In Right', 'interioz'),
															 'is-sub-menu-ani-blur-in-up'    => esc_html__('Blur In Up',    'interioz'),
															 'is-sub-menu-ani-blur-in-down'  => esc_html__('Blur In Down',  'interioz'),
															 'is-sub-menu-ani-slide-down'    => esc_html__('Slide Down',    'interioz'),
															 'is-sub-menu-ani-flip-in'       => esc_html__('Flip In',       'interioz'),
															 'is-sub-menu-ani-flip-in-half'  => esc_html__('Flip In Half',  'interioz'),
															 'is-sub-menu-ani-rotate-in'     => esc_html__('Rotate In',     'interioz'),
															 'is-sub-menu-ani-fly-in'        => esc_html__('Fly In',        'interioz'),
															 'is-sub-menu-ani-tilt-in'       => esc_html__('Tilt In',       'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_header_sub_menu_animation_duration',
								   array('default'           => '0.15',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_sub_menu_animation_duration',
								   array('label'    => esc_html__('Sub Menu Animation Duration', 'interioz'),
										 'section'  => 'interioz_section_header_menu',
										 'settings' => 'interioz_setting_header_sub_menu_animation_duration',
										 'type'     => 'range',
										 'input_attrs' => array('min'  => 0.05,
																'max'  => 1,
																'step' => 0.05)));
		
		
		$wp_customize->add_setting('interioz_setting_font_size_nav_sub_menu',
								   array('default'           => '12',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_size_nav_sub_menu',
								   array('label'    => esc_html__('Sub Menu Font Size (px)', 'interioz'),
										 'section'  => 'interioz_section_header_menu',
										 'settings' => 'interioz_setting_font_size_nav_sub_menu',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 9,
																'max'  => 200,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_font_weight_nav_sub_menu',
								   array('default'           => '600',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_weight_nav_sub_menu',
								   array('label'    => esc_html__('Sub Menu Font Weight', 'interioz'),
										 'section'  => 'interioz_section_header_menu',
										 'settings' => 'interioz_setting_font_weight_nav_sub_menu',
										 'type'     => 'select',
										 'choices'  => $interioz_font_weights));
		
		
		$wp_customize->add_setting('interioz_setting_letter_spacing_nav_sub_menu',
								   array('default'           => '0',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_letter_spacing_nav_sub_menu',
								   array('label'    => esc_html__('Sub Menu Letter Spacing (px)', 'interioz'),
										 'section'  => 'interioz_section_header_menu',
										 'settings' => 'interioz_setting_letter_spacing_nav_sub_menu',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => -5,
																'max'  => 20,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_make_sticky_header_menu_width_always_full',
								   array('default'   		 => 0,
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport' 		 => 'refresh'));
		
		$wp_customize->add_control('interioz_control_make_sticky_header_menu_width_always_full',
								   array('label'    => esc_html__('Make sticky Header/Menu width always full even the Header/Menu layout is fixed width', 'interioz'),
										 'section'  => 'interioz_section_header_menu',
										 'settings' => 'interioz_setting_make_sticky_header_menu_width_always_full',
										 'type'     => 'checkbox'));
		
		
		/* ================================================== */
		
		
		$wp_customize->add_setting('interioz_setting_header_top_bar_mobile_visibility',
								   array('default'           => 'is-top-bar-mobile-left-visible',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_top_bar_mobile_visibility',
								   array('label'    => esc_html__('Top Bar Mobile Visibility', 'interioz'),
										 'section'  => 'interioz_section_header_top_bar',
										 'settings' => 'interioz_setting_header_top_bar_mobile_visibility',
										 'type'     => 'select',
										 'choices'  => array(""                                => esc_html__('Show All',   'interioz'),
															 'is-top-bar-mobile-left-visible'  => esc_html__('Show Left',  'interioz'),
															 'is-top-bar-mobile-right-visible' => esc_html__('Show Right', 'interioz'),
															 'is-top-bar-mobile-hidden'        => esc_html__('Hidden',     'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_header_top_bar_text_color',
								   array('default'           => 'is-top-bar-light',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_top_bar_text_color',
								   array('label'    => esc_html__('Top Bar Text Color', 'interioz'),
										 'section'  => 'interioz_section_header_top_bar',
										 'settings' => 'interioz_setting_header_top_bar_text_color',
										 'type'     => 'select',
										 'choices'  => array(""                 => esc_html__('Dark',  'interioz'),
															 'is-top-bar-light' => esc_html__('Light', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_header_top_bar_text_transform',
								   array('default'           => 'is-top-bar-uppercase',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_top_bar_text_transform',
								   array('label'    => esc_html__('Top Bar Text Transform', 'interioz'),
										 'section'  => 'interioz_section_header_top_bar',
										 'settings' => 'interioz_setting_header_top_bar_text_transform',
										 'type'     => 'select',
										 'choices'  => array(""                     => esc_html__('None', 'interioz'),
															 'is-top-bar-uppercase' => esc_html__('Uppercase', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_header_top_bar_style',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_top_bar_style',
								   array('label'    => esc_html__('Top Bar Style', 'interioz'),
										 'section'  => 'interioz_section_header_top_bar',
										 'settings' => 'interioz_setting_header_top_bar_style',
										 'type'     => 'select',
										 'choices'  => array(""                              => esc_html__('Minimal', 'interioz'),
															 'is-top-bar-transparent'        => esc_html__('Transparent', 'interioz'),
															 'is-top-bar-shadow'             => esc_html__('Shadow', 'interioz'),
															 'is-top-bar-shadow-inset'       => esc_html__('Shadow Inset', 'interioz'),
															 'is-top-bar-border-bottom'      => esc_html__('Border Bottom', 'interioz'),
															 'is-top-bar-border-bottom-bold' => esc_html__('Border Bottom Bold', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_header_top_bar_width',
								   array('default'           => 'is-top-bar-full',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_top_bar_width',
								   array('label'    => esc_html__('Top Bar Width', 'interioz'),
										 'section'  => 'interioz_section_header_top_bar',
										 'settings' => 'interioz_setting_header_top_bar_width',
										 'type'     => 'select',
										 'choices'  => array('is-top-bar-full'     => esc_html__('Full',          'interioz'),
															 ""                    => esc_html__('Fixed Content', 'interioz'),
															 'is-top-bar-fixed'    => esc_html__('Fixed',         'interioz'),
															 'is-top-bar-fixed-bg' => esc_html__('Fixed BG',      'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_font_top_bar',
								   array('default'           => interioz_default_fonts('top_bar'),
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_top_bar',
								   array('label'    => esc_html__('Top Bar Font', 'interioz'),
										 'section'  => 'interioz_section_header_top_bar',
										 'settings' => 'interioz_setting_font_top_bar',
										 'type'     => 'select',
										 'choices'  => interioz_core_fonts()));
		
		
		$wp_customize->add_setting('interioz_setting_font_size_top_bar',
								   array('default'           => '12',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_size_top_bar',
								   array('label'    => esc_html__('Top Bar Font Size (px)', 'interioz'),
										 'section'  => 'interioz_section_header_top_bar',
										 'settings' => 'interioz_setting_font_size_top_bar',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 8,
																'max'  => 300,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_font_weight_top_bar',
								   array('default'           => '500',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_weight_top_bar',
								   array('label'    => esc_html__('Top Bar Font Weight', 'interioz'),
										 'section'  => 'interioz_section_header_top_bar',
										 'settings' => 'interioz_setting_font_weight_top_bar',
										 'type'     => 'select',
										 'choices'  => $interioz_font_weights));
		
		
		$wp_customize->add_setting('interioz_setting_header_top_bar_height',
								   array('default'           => '36',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_header_top_bar_height',
								   array('label'    => esc_html__('Top Bar Height (px)', 'interioz'),
										 'section'  => 'interioz_section_header_top_bar',
										 'settings' => 'interioz_setting_header_top_bar_height',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 10,
																'max'  => 500,
																'step' => 1)));
		
		
		$wp_customize->add_setting(
			'interioz_setting_color_top_bar_background',
			array(
				'default'           => '#262251',
				'sanitize_callback' => 'sanitize_hex_color',
				'transport'         => 'postMessage'
			)
		);
		
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				'interioz_control_color_top_bar_background',
				array(
					'label'    => esc_html__('Top Bar Background Color', 'interioz'),
					'section'  => 'interioz_section_header_top_bar',
					'settings' => 'interioz_setting_color_top_bar_background'
				)
			)
		);
		
		
		$wp_customize->add_setting('interioz_setting_color_top_bar_background_gradient',
								   array('default'           => '#d10600',
										 'sanitize_callback' => 'sanitize_hex_color',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,
																  'interioz_control_color_top_bar_background_gradient',
																  array('label'    => esc_html__('Top Bar Background Gradient Color', 'interioz'),
																		'section'  => 'interioz_section_header_top_bar',
																		'settings' => 'interioz_setting_color_top_bar_background_gradient')));
		
		
		/* ================================================== */
		
		
		$wp_customize->add_setting('interioz_setting_font_icon_box_title',
								   array('default'           => interioz_default_fonts('icon_box_title'),
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_icon_box_title',
								   array('label'       => esc_html__('Icon Box Title Font', 'interioz'),
										 'description' => "",
										 'section'     => 'interioz_section_header_icon_box',
										 'settings'    => 'interioz_setting_font_icon_box_title',
										 'type'        => 'select',
										 'choices'     => interioz_core_fonts()));
		
		
		$wp_customize->add_setting('interioz_setting_font_size_icon_box_title',
								   array('default'           => '15',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_size_icon_box_title',
								   array('label'    => esc_html__('Icon Box Title Font Size (px)', 'interioz'),
										 'section'  => 'interioz_section_header_icon_box',
										 'settings' => 'interioz_setting_font_size_icon_box_title',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 9,
																'max'  => 200,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_font_weight_icon_box_title',
								   array('default'           => '500',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_weight_icon_box_title',
								   array('label'    => esc_html__('Icon Box Title Font Weight', 'interioz'),
										 'section'  => 'interioz_section_header_icon_box',
										 'settings' => 'interioz_setting_font_weight_icon_box_title',
										 'type'     => 'select',
										 'choices'  => $interioz_font_weights));
		
		
		$wp_customize->add_setting('interioz_setting_letter_spacing_icon_box_title',
								   array('default'           => '0',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_letter_spacing_icon_box_title',
								   array('label'    => esc_html__('Icon Box Title Letter Spacing (px)', 'interioz'),
										 'section'  => 'interioz_section_header_icon_box',
										 'settings' => 'interioz_setting_letter_spacing_icon_box_title',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 0,
																'max'  => 10,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_text_transform_icon_box_title',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_text_transform_icon_box_title',
								   array('label'    => esc_html__('Icon Box Title Text Transform', 'interioz'),
										 'section'  => 'interioz_section_header_icon_box',
										 'settings' => 'interioz_setting_text_transform_icon_box_title',
										 'type'     => 'select',
										 'choices'  => array(''                            => esc_html__('None', 'interioz'),
															 'is-icon-box-title-uppercase' => esc_html__('Uppercase', 'interioz'))));
		
		
		/* ================================================== */
		
		
		$wp_customize->add_setting('interioz_setting_footer_layout',
								   array('default'           => 'is-footer-full-width',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_footer_layout',
								   array('label'    => esc_html__('Footer Layout', 'interioz'),
										 'section'  => 'interioz_section_footer',
										 'settings' => 'interioz_setting_footer_layout',
										 'type'     => 'select',
										 'choices'  => array('is-footer-full-width' => esc_html__('Full-width', 'interioz'),
															 'is-footer-boxed'  	=> esc_html__('Boxed', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_footer_columns',
								   array('default'           => '4',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_footer_columns',
								   array('label'       => esc_html__('Footer Columns', 'interioz'),
										 'description' => esc_html__('Footer widget areas.', 'interioz'),
										 'section'     => 'interioz_section_footer',
										 'settings'    => 'interioz_setting_footer_columns',
										 'type'        => 'select',
										 'choices'     => array('4' => esc_html__('4 Columns', 'interioz'),
																'3' => esc_html__('3 Columns', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_color_footer_bg',
								   array('default'           => "",
										 'sanitize_callback' => 'sanitize_hex_color',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,
																  'interioz_control_color_footer_bg',
																  array('label'    => esc_html__('Footer Background Color', 'interioz'),
																		'section'  => 'interioz_section_footer',
																		'settings' => 'interioz_setting_color_footer_bg')));
		
		
		$wp_customize->add_setting('interioz_setting_color_footer_background_gradient',
								   array('default'           => "",
										 'sanitize_callback' => 'sanitize_hex_color',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,
																  'interioz_control_color_footer_background_gradient',
																  array('label'    => esc_html__('Footer Background Gradient Color', 'interioz'),
																		'section'  => 'interioz_section_footer',
																		'settings' => 'interioz_setting_color_footer_background_gradient')));
		
		
		$wp_customize->add_setting('interioz_setting_footer_borders',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_footer_borders',
								   array('label'    => esc_html__('Footer Borders', 'interioz'),
										 'section'  => 'interioz_section_footer',
										 'settings' => 'interioz_setting_footer_borders',
										 'type'     => 'select',
										 'choices'  => array(''                     => esc_html__('None', 'interioz'),
															 'is-footer-border-top' => esc_html__('Border Top', 'interioz'),
															 'is-footer-border-all' => esc_html__('Border All', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_footer_border_style',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_footer_border_style',
								   array('label'    => esc_html__('Footer Border Style', 'interioz'),
										 'section'  => 'interioz_section_footer',
										 'settings' => 'interioz_setting_footer_border_style',
										 'type'     => 'select',
										 'choices'  => array(''                                             => esc_html__('Thin', 'interioz'),
															 'is-footer-border-light'                       => esc_html__('Thin Light', 'interioz'),
															 'is-footer-border-bold'                        => esc_html__('Bold', 'interioz'),
															 'is-footer-border-bold is-footer-border-light' => esc_html__('Bold Light', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_footer_subscribe_style',
								   array('default'           => 'is-footer-subscribe-light',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_footer_subscribe_style',
								   array('label'    => esc_html__('Footer Subscribe Style', 'interioz'),
										 'section'  => 'interioz_section_footer',
										 'settings' => 'interioz_setting_footer_subscribe_style',
										 'type'     => 'select',
										 'choices'  => array('is-footer-subscribe-light' => esc_html__('Light', 'interioz'),
															 'is-footer-subscribe-dark'  => esc_html__('Dark', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_color_footer_subscribe_bg',
								   array('default'           => '#ebe6da',
										 'sanitize_callback' => 'sanitize_hex_color',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,
																  'interioz_control_color_footer_subscribe_bg',
																  array('label'    => esc_html__('Footer Subscribe Background Color', 'interioz'),
																		'section'  => 'interioz_section_footer',
																		'settings' => 'interioz_setting_color_footer_subscribe_bg')));
		
		
		$wp_customize->add_setting('interioz_setting_color_footer_subscribe_background_gradient',
								   array('default'           => "",
										 'sanitize_callback' => 'sanitize_hex_color',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,
																  'interioz_control_color_footer_subscribe_background_gradient',
																  array('label'    => esc_html__('Footer Subscribe Background Gradient Color', 'interioz'),
																		'section'  => 'interioz_section_footer',
																		'settings' => 'interioz_setting_color_footer_subscribe_background_gradient')));
		
		
		$wp_customize->add_setting('interioz_setting_font_size_copyright',
								   array('default'           => '13',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_size_copyright',
								   array('label'    => esc_html__('Copyright Font Size (px)', 'interioz'),
										 'section'  => 'interioz_section_footer',
										 'settings' => 'interioz_setting_font_size_copyright',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 8,
																'max'  => 300,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_font_weight_copyright',
								   array('default'           => '500',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_weight_copyright',
								   array('label'    => esc_html__('Copyright Font Weight', 'interioz'),
										 'section'  => 'interioz_section_footer',
										 'settings' => 'interioz_setting_font_weight_copyright',
										 'type'     => 'select',
										 'choices'  => $interioz_font_weights));
		
		
		$wp_customize->add_setting('interioz_setting_letter_spacing_copyright',
								   array('default'           => '4',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_letter_spacing_copyright',
								   array('label'    => esc_html__('Copyright Letter Spacing (px)', 'interioz'),
										 'section'  => 'interioz_section_footer',
										 'settings' => 'interioz_setting_letter_spacing_copyright',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 0,
																'max'  => 50,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_text_transform_copyright',
								   array('default'           => 'is-copyright-uppercase',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_text_transform_copyright',
								   array('label'    => esc_html__('Copyright Text Transform', 'interioz'),
										 'section'  => 'interioz_section_footer',
										 'settings' => 'interioz_setting_text_transform_copyright',
										 'type'     => 'select',
										 'choices'  => array(""                       => esc_html__('None', 'interioz'),
															 'is-copyright-uppercase' => esc_html__('Uppercase', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_copyright_border_style',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_copyright_border_style',
								   array('label'    => esc_html__('Copyright Border Style', 'interioz'),
										 'section'  => 'interioz_section_footer',
										 'settings' => 'interioz_setting_copyright_border_style',
										 'type'     => 'select',
										 'choices'  => array(''                                                                           => esc_html__('None', 'interioz'),
															 'is-copyright-border-top'                                                    => esc_html__('Border Top', 'interioz'),
															 'is-copyright-border-top is-copyright-border-bold'                           => esc_html__('Border Top Bold', 'interioz'),
															 'is-copyright-border-top is-copyright-border-light'                          => esc_html__('Border Top Light', 'interioz'),
															 'is-copyright-border-top is-copyright-border-bold is-copyright-border-light' => esc_html__('Border Top Bold Light', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_color_copyright_bar_bg',
								   array('default'           => "",
										 'sanitize_callback' => 'sanitize_hex_color',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,
																  'interioz_control_color_copyright_bar_bg',
																  array('label'    => esc_html__('Copyright Bar Background Color', 'interioz'),
																		'section'  => 'interioz_section_footer',
																		'settings' => 'interioz_setting_color_copyright_bar_bg')));
		
		
		$wp_customize->add_setting('interioz_setting_color_copyright_bar_text',
								   array('default'           => '#0a0a0a',
										 'sanitize_callback' => 'sanitize_hex_color',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,
																  'interioz_control_color_copyright_bar_text',
																  array('label'    => esc_html__('Copyright Bar Text Color', 'interioz'),
																		'section'  => 'interioz_section_footer',
																		'settings' => 'interioz_setting_color_copyright_bar_text')));
		
		
		$wp_customize->add_setting('interioz_setting_footer_widget_text_align',
								   array('default'           => 'is-footer-widgets-align-center',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_footer_widget_text_align',
								   array('label'    => esc_html__('Footer Widgets Text Align', 'interioz'),
										 'section'  => 'interioz_section_footer',
										 'settings' => 'interioz_setting_footer_widget_text_align',
										 'type'     => 'select',
										 'choices'  => array('is-footer-widgets-align-left'   => esc_html__('Left',   'interioz'),
															 'is-footer-widgets-align-center' => esc_html__('Center', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_color_footer_text',
								   array('default'           => "",
										 'sanitize_callback' => 'sanitize_hex_color',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,
																  'interioz_control_color_footer_text',
																  array('label'    => esc_html__('Footer Text Color', 'interioz'),
																		'section'  => 'interioz_section_footer',
																		'settings' => 'interioz_setting_color_footer_text')));
		
		
		/* ================================================== */
		
		
		$wp_customize->add_setting('interioz_setting_sidebar_blog',
								   array('default'           => 'No',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_sidebar_blog',
								   array('label'       => esc_html__('Blog Sidebar', 'interioz'),
										 'description' => esc_html__('Activate sidebar area for blog page.', 'interioz'),
										 'section'     => 'interioz_section_sidebar',
										 'settings'    => 'interioz_setting_sidebar_blog',
										 'type'        => 'select',
										 'choices'     => $interioz_setting_yes_no));
		
		
		$wp_customize->add_setting('interioz_setting_sidebar_archive',
								   array('default'           => 'No',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_sidebar_archive',
								   array('label'       => esc_html__('Blog Archive Sidebar', 'interioz'),
										 'description' => esc_html__('Applies to category/tag/author/date/search archives.', 'interioz'),
										 'section'     => 'interioz_section_sidebar',
										 'settings'    => 'interioz_setting_sidebar_archive',
										 'type'        => 'select',
										 'choices'     => array('No'  => esc_html__('No', 'interioz'),
																'Yes' => esc_html__('Yes', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_sidebar_post',
								   array('default'           => 'No',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_sidebar_post',
								   array('label'       => esc_html__('Post Sidebar', 'interioz'),
										 'description' => esc_html__('Activate sidebar area for single posts.', 'interioz'),
										 'section'     => 'interioz_section_sidebar',
										 'settings'    => 'interioz_setting_sidebar_post',
										 'type'        => 'select',
										 'choices'     => $interioz_setting_yes_no));
		
		
		$wp_customize->add_setting('interioz_setting_sidebar_portfolio_category',
								   array('default'           => 'No',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_sidebar_portfolio_category',
								   array('label'       => esc_html__('Portfolio Category Sidebar', 'interioz'),
										 'description' => esc_html__('Activate sidebar area for portfolio category pages.', 'interioz'),
										 'section'     => 'interioz_section_sidebar',
										 'settings'    => 'interioz_setting_sidebar_portfolio_category',
										 'type'        => 'select',
										 'choices'     => $interioz_setting_yes_no));
		
		
		$wp_customize->add_setting('interioz_setting_sidebar_portfolio_post',
								   array('default'           => 'No',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_sidebar_portfolio_post',
								   array('label'       => esc_html__('Portfolio Post Sidebar', 'interioz'),
										 'description' => esc_html__('Activate sidebar area for single portfolio posts.', 'interioz'),
										 'section'     => 'interioz_section_sidebar',
										 'settings'    => 'interioz_setting_sidebar_portfolio_post',
										 'type'        => 'select',
										 'choices'     => $interioz_setting_yes_no));
		
		
		$wp_customize->add_setting('interioz_setting_sidebar_product_category',
								   array('default'           => 'No',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_sidebar_product_category',
								   array('label'       => esc_html__('Product Category Sidebar', 'interioz'),
										 'description' => esc_html__('Activate sidebar area for shop categories. (for WooCommerce plugin)', 'interioz'),
										 'section'     => 'interioz_section_sidebar',
										 'settings'    => 'interioz_setting_sidebar_product_category',
										 'type'        => 'select',
										 'choices'     => $interioz_setting_yes_no));
		
		
		$wp_customize->add_setting('interioz_setting_sidebar_single_product',
								   array('default'           => 'No',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_sidebar_single_product',
								   array('label'       => esc_html__('Single Product Sidebar', 'interioz'),
										 'description' => esc_html__('Activate sidebar area for individual product page. (for WooCommerce plugin)', 'interioz'),
										 'section'     => 'interioz_section_sidebar',
										 'settings'    => 'interioz_setting_sidebar_single_product',
										 'type'        => 'select',
										 'choices'     => $interioz_setting_yes_no));
		
		
		$wp_customize->add_setting('interioz_setting_sidebar_course',
								   array('default'           => 'No',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_sidebar_course',
								   array('label'       => esc_html__('Course Sidebar', 'interioz'),
										 'description' => esc_html__('Activate sidebar area for courses. (for LearnPress plugin)', 'interioz'),
										 'section'     => 'interioz_section_sidebar',
										 'settings'    => 'interioz_setting_sidebar_course',
										 'type'        => 'select',
										 'choices'     => array(
															'No'  => esc_html__('No', 'interioz'),
															'Yes' => esc_html__('Yes', 'interioz')
														)));
		
		
		/* ================================================== */
		
		
		$wp_customize->add_setting('interioz_setting_sidebar_position',
								   array('default'           => 'is-sidebar-right',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_sidebar_position',
								   array('label'    => esc_html__('Sidebar Position', 'interioz'),
										 'section'  => 'interioz_section_sidebar',
										 'settings' => 'interioz_setting_sidebar_position',
										 'type'     => 'select',
										 'choices'  => array('is-sidebar-right' => esc_html__('Right', 'interioz'),
															 'is-sidebar-left'  => esc_html__('Left', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_sidebar_sticky',
								   array('default'           => 'is-sidebar-sticky',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_sidebar_sticky',
								   array('label'    => esc_html__('Sticky Sidebar', 'interioz'),
										 'section'  => 'interioz_section_sidebar',
										 'settings' => 'interioz_setting_sidebar_sticky',
										 'type'     => 'select',
										 'choices'  => array('is-sidebar-sticky' 	=> esc_html__('Yes', 'interioz'),
															 'is-sidebar-sticky-no' => esc_html__('No', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_font_size_sidebar',
								   array('default'           => '13',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_size_sidebar',
								   array('label'    => esc_html__('Sidebar Font Size (px)', 'interioz'),
										 'section'  => 'interioz_section_sidebar',
										 'settings' => 'interioz_setting_font_size_sidebar',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 9,
																'max'  => 200,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_sidebar_widget_text_align',
								   array('default'           => 'is-sidebar-align-left',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_sidebar_widget_text_align',
								   array('label'    => esc_html__('Sidebar Widgets Text Align', 'interioz'),
										 'section'  => 'interioz_section_sidebar',
										 'settings' => 'interioz_setting_sidebar_widget_text_align',
										 'type'     => 'select',
										 'choices'  => array('is-sidebar-align-center' => esc_html__('Center', 'interioz'),
															 'is-sidebar-align-left'   => esc_html__('Left', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_sidebar_widget_title_align',
								   array('default'           => 'is-widget-title-align-left',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_sidebar_widget_title_align',
								   array('label'    => esc_html__('Widget Title Align', 'interioz'),
										 'section'  => 'interioz_section_sidebar',
										 'settings' => 'interioz_setting_sidebar_widget_title_align',
										 'type'     => 'select',
										 'choices'  => array('is-widget-title-align-center' => esc_html__('Center', 'interioz'),
															 'is-widget-title-align-left'   => esc_html__('Left', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_sidebar_widget_title_style',
								   array('default'           => 'is-widget-bottomline',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_sidebar_widget_title_style',
								   array('label'    => esc_html__('Widget Title Style', 'interioz'),
										 'section'  => 'interioz_section_sidebar',
										 'settings' => 'interioz_setting_sidebar_widget_title_style',
										 'type'     => 'select',
										 'choices'  => array('is-widget-minimal'             => esc_html__('Minimal', 'interioz'),
															 'is-widget-ribbon'              => esc_html__('Ribbon', 'interioz'),
															 'is-widget-border'              => esc_html__('Border', 'interioz'),
															 'is-widget-border-arrow'        => esc_html__('Border Arrow', 'interioz'),
															 'is-widget-solid'               => esc_html__('Solid', 'interioz'),
															 'is-widget-solid-arrow'         => esc_html__('Solid Arrow', 'interioz'),
															 'is-widget-underline'           => esc_html__('Underline', 'interioz'),
															 'is-widget-bottomline'          => esc_html__('Bottomline', 'interioz'),
															 'is-widget-first-letter-border' => esc_html__('First Letter Border', 'interioz'),
															 'is-widget-first-letter-solid'  => esc_html__('First Letter Solid', 'interioz'),
															 'is-widget-line-cut'            => esc_html__('Line Cut', 'interioz'),
															 'is-widget-line-cut-center'     => esc_html__('Line Cut Center', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_font_widget_title',
								   array('default'           => interioz_default_fonts('widget_title'),
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_widget_title',
								   array('label'    => esc_html__('Widget Title Font', 'interioz'),
										 'section'  => 'interioz_section_sidebar',
										 'settings' => 'interioz_setting_font_widget_title',
										 'type'     => 'select',
										 'choices'  => interioz_core_fonts()));
		
		
		$wp_customize->add_setting('interioz_setting_font_size_sidebar_widget_title',
								   array('default'           => '13',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_size_sidebar_widget_title',
								   array('label'    => esc_html__('Widget Title Font Size (px)', 'interioz'),
										 'section'  => 'interioz_section_sidebar',
										 'settings' => 'interioz_setting_font_size_sidebar_widget_title',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 9,
																'max'  => 200,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_font_weight_sidebar_widget_title',
								   array('default'           => '700',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_weight_sidebar_widget_title',
								   array('label'    => esc_html__('Widget Title Font Weight', 'interioz'),
										 'section'  => 'interioz_section_sidebar',
										 'settings' => 'interioz_setting_font_weight_sidebar_widget_title',
										 'type'     => 'select',
										 'choices'  => $interioz_font_weights));
		
		
		$wp_customize->add_setting('interioz_setting_letter_spacing_sidebar_widget_title',
								   array('default'           => '3',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_letter_spacing_sidebar_widget_title',
								   array('label'    => esc_html__('Widget Title Letter Spacing (px)', 'interioz'),
										 'section'  => 'interioz_section_sidebar',
										 'settings' => 'interioz_setting_letter_spacing_sidebar_widget_title',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => -5,
																'max'  => 20,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_color_widget_witle_bg_border',
								   array('default'           => "",
										 'sanitize_callback' => 'sanitize_hex_color',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,
																  'interioz_control_color_widget_witle_bg_border',
																  array('label'    => esc_html__('Widget Title Bg/Border Color', 'interioz'),
																		'section'  => 'interioz_section_sidebar',
																		'settings' => 'interioz_setting_color_widget_witle_bg_border')));
		
		
		$wp_customize->add_setting('interioz_setting_sidebar_trending_posts_style',
								   array('default'           => 'is-trending-posts-default',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_sidebar_trending_posts_style',
								   array('label'    => esc_html__('Trending Posts Style', 'interioz'),
										 'section'  => 'interioz_section_sidebar',
										 'settings' => 'interioz_setting_sidebar_trending_posts_style',
										 'type'     => 'select',
										 'choices'  => array('is-trending-posts-default' => esc_html__('Default', 'interioz'),
															 'is-trending-posts-rounded' => esc_html__('Rounded', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_sidebar_width',
								   array('default'           => '280',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_sidebar_width',
								   array('label'    => esc_html__('Sidebar Width (px)', 'interioz'),
										 'section'  => 'interioz_section_sidebar',
										 'settings' => 'interioz_setting_sidebar_width',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 100,
																'max'  => 600,
																'step' => 5)));
		
		
		/* ================================================== */
		
		
		$wp_customize->add_setting('interioz_setting_custom_post_style_global',
								   array('default'           => 'is-top-content-single-full with-overlay',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_custom_post_style_global',
								   array('label'       => esc_html__('Post Style', 'interioz'),
										 'description' => esc_html__('For portfolio posts and other custom post types. This setting may be overridden for individual posts.', 'interioz'),
										 'section'     => 'interioz_section_portfolio',
										 'settings'    => 'interioz_setting_custom_post_style_global',
										 'type'        => 'select',
										 'choices'     => array('post-header-classic' 						 	  			  => esc_html__('Classic', 'interioz'),
																'is-top-content-single-medium' 	  						   	  => esc_html__('Classic Medium', 'interioz'),
																'is-top-content-single-medium with-parallax' 	  			  => esc_html__('Classic Medium Parallax', 'interioz'),
																'is-top-content-single-full' 		  						  => esc_html__('Classic Full', 'interioz'),
																'is-top-content-single-full with-parallax' 				   	  => esc_html__('Classic Full Parallax', 'interioz'),
																'is-top-content-single-full-margins' 						  => esc_html__('Classic Full with Margins', 'interioz'),
																'is-top-content-single-full-margins with-parallax' 		   	  => esc_html__('Classic Full with Margins Parallax', 'interioz'),
																'post-header-overlay post-header-overlay-inline is-post-dark' => esc_html__('Overlay', 'interioz'),
																'is-top-content-single-medium with-overlay' 				  => esc_html__('Overlay Medium', 'interioz'),
																'is-top-content-single-full with-overlay' 					  => esc_html__('Overlay Full', 'interioz'),
																'is-top-content-single-full-margins with-overlay' 			  => esc_html__('Overlay Full with Margins', 'interioz'),
																'is-top-content-single-full-screen with-overlay' 			  => esc_html__('Overlay Fullscreen', 'interioz'),
																'is-top-content-single-medium with-title-full' 			   	  => esc_html__('Title Full', 'interioz'),
																'post-header-classic is-featured-image-left' 				  => esc_html__('Image Left', 'interioz'),
																'post-header-classic is-featured-image-right' 				  => esc_html__('Image Right', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_custom_post_header_style_global',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_custom_post_header_style_global',
								   array('label'       => esc_html__('Post Header Style', 'interioz'),
										 'description' => esc_html__('For portfolio posts and other custom post types. This setting may be overridden for individual posts.', 'interioz'),
										 'section'     => 'interioz_section_portfolio',
										 'settings'    => 'interioz_setting_custom_post_header_style_global',
										 'type'        => 'select',
										 'choices'     => array(
											""                                                                                                            => esc_html__('Default', 'interioz'),
											'is-header-float is-header-transparent'                                                                       => esc_html__('Transparent', 'interioz'),
											'is-header-float is-header-transparent is-header-float-margin'                                                => esc_html__('Transparent Margin', 'interioz'),
											'is-header-float is-header-transparent is-header-half-transparent'                                            => esc_html__('Half Transparent', 'interioz'),
											'is-header-float is-header-transparent is-header-half-transparent is-header-float-box is-header-float-margin' => esc_html__('Half Transparent Margin', 'interioz'),
											'is-header-float is-header-transparent-light'                                                                 => esc_html__('Transparent Light', 'interioz'),
											'is-header-float is-header-transparent-light is-header-float-margin'                                          => esc_html__('Transparent Light Margin', 'interioz'),
											'is-header-float is-header-float-box'                                                                         => esc_html__('Floating Box', 'interioz'),
											'is-header-float is-header-float-box is-header-float-margin'                                                  => esc_html__('Floating Box Margin', 'interioz'),
											'is-header-float is-header-float-box is-header-float-box-menu'                                                => esc_html__('Floating Box Menu', 'interioz')
										)));
		
		
		$wp_customize->add_setting('interioz_setting_portfolio_page_layout',
								   array('default'           => 'layout-medium',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_portfolio_page_layout',
								   array('label' 	   => esc_html__('Page Layout', 'interioz'),
										 'description' => esc_html__('For portfolio page template and portfolio category page.', 'interioz'),
										 'section' 	   => 'interioz_section_portfolio',
										 'settings'    => 'interioz_setting_portfolio_page_layout',
										 'type' 	   => 'select',
										 'choices' 	   => array('layout-medium' => esc_html__('Default', 'interioz'),
																'layout-fixed'  => esc_html__('Narrow', 'interioz'),
																'layout-full' 	=> esc_html__('Full Width', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_portfolio_page_grid_type',
								   array('default'           => 'fitRows_wide',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_portfolio_page_grid_type',
								   array('label'    => esc_html__('Grid Type', 'interioz'),
										 'section'  => 'interioz_section_portfolio',
										 'settings' => 'interioz_setting_portfolio_page_grid_type',
										 'type'     => 'select',
										 'choices'  => array('masonry' 		  => esc_html__('Masonry', 'interioz'),
															 'fitRows_square' => esc_html__('Fit Rows - (Square)', 'interioz'),
															 'fitRows_wide'   => esc_html__('Fit Rows - (Wide)', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_portfolio_page_post_width',
								   array('default'           => '380',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_portfolio_page_post_width',
								   array('label' 	   => esc_html__('Grid Post Width (px)', 'interioz'),
										 'description' => esc_html__('Default: 380', 'interioz'),
										 'section' 	   => 'interioz_section_portfolio',
										 'settings'    => 'interioz_setting_portfolio_page_post_width',
										 'type' 	   => 'number',
										 'input_attrs' => array('min'  => 120,
																'max'  => 1200,
																'step' => 10)));
		
		
		/* ================================================== */
		
		
		$wp_customize->add_setting('interioz_setting_shop_grid_type',
								   array('default'           => 'masonry',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_shop_grid_type',
								   array('label'    => esc_html__('Grid Type', 'interioz'),
										 'section'  => 'interioz_section_shop',
										 'settings' => 'interioz_setting_shop_grid_type',
										 'type'     => 'select',
										 'choices'  => array('masonry' 		  => esc_html__('Masonry', 'interioz'),
															 'fitRows_square' => esc_html__('Fit Rows - (Square)', 'interioz'),
															 'fitRows_wide'   => esc_html__('Fit Rows - (Wide)', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_shop_grid_item_width',
								   array('default'           => '360',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_shop_grid_item_width',
								   array('label' 	   => esc_html__('Grid Item Width (px)', 'interioz'),
										 'description' => esc_html__('Default: 360', 'interioz'),
										 'section' 	   => 'interioz_section_shop',
										 'settings'    => 'interioz_setting_shop_grid_item_width',
										 'type' 	   => 'number',
										 'input_attrs' => array('min'  => 100,
																'max'  => 700,
																'step' => 10)));
		
		
		$wp_customize->add_setting(
			'interioz_setting_products_per_page',
			array(
				'default'           => 8,
				'sanitize_callback' => 'interioz_sanitize',
				'transport'         => 'refresh'
			)
		);
		
		$wp_customize->add_control(
			'interioz_control_products_per_page',
			array(
				'label'       => esc_html__('Products Per Page', 'interioz'),
				'description' => esc_html__('Number of products displayed per page.', 'interioz'),
				'section'     => 'interioz_section_shop',
				'settings'    => 'interioz_setting_products_per_page',
				'type'        => 'number',
				'input_attrs' => array(
					'min'  => 1,
					'max'  => 100,
					'step' => 1
				)
			)
		);
		
		
		$wp_customize->add_setting(
			'interioz_setting_related_products_count',
			array(
				'default'           => 3,
				'sanitize_callback' => 'interioz_sanitize',
				'transport'         => 'refresh'
			)
		);
		
		$wp_customize->add_control(
			'interioz_control_related_products_count',
			array(
				'label'       => esc_html__('Related Products Count', 'interioz'),
				'description' => esc_html__('Number of products to show.', 'interioz'),
				'section'     => 'interioz_section_shop',
				'settings'    => 'interioz_setting_related_products_count',
				'type'        => 'number',
				'input_attrs' => array(
					'min'  => 1,
					'max'  => 15,
					'step' => 1
				)
			)
		);
		
		
		/* ================================================== */
		
		
		$wp_customize->add_setting('interioz_setting_feat_area_width',
								   array('default'           => 'is-featured-area-full',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_feat_area_width',
								   array('label'    => esc_html__('Featured Area Width', 'interioz'),
										 'section'  => 'interioz_section_featured_area_general',
										 'settings' => 'interioz_setting_feat_area_width',
										 'type'     => 'select',
										 'choices'  => array('is-featured-area-fixed'        => esc_html__('Fixed',             'interioz'),
															 'is-featured-area-full'         => esc_html__('Full',              'interioz'),
															 'is-featured-area-full-margins' => esc_html__('Full With Margins', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_featured_area_top_padding',
								   array('default'           => '0',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_featured_area_top_padding',
								   array('label'       => esc_html__('Featured Area Top Padding (px)', 'interioz'),
										 'section'     => 'interioz_section_featured_area_general',
										 'settings'    => 'interioz_setting_featured_area_top_padding',
										 'type'        => 'number',
										 'input_attrs' => array('min'  => 0,
																'max'  => 100,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_featured_area_grid_spacing',
								   array('default'           => '5',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_featured_area_grid_spacing',
								   array('label'       => esc_html__('Grid Spacing (px)', 'interioz'),
										 'section'     => 'interioz_section_featured_area_general',
										 'settings'    => 'interioz_setting_featured_area_grid_spacing',
										 'type'        => 'number',
										 'input_attrs' => array('min'  => 0,
																'max'  => 50,
																'step' => 1)));
		
		
		/* ================================================== */
		
		
		$wp_customize->add_setting('interioz_setting_main_slider_nav_position',
								   array('default'           => 'is-slider-buttons-center-margin',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_main_slider_nav_position',
								   array('label'    => esc_html__('Slider Nav Position', 'interioz'),
										 'section'  => 'interioz_section_featured_area_slider',
										 'settings' => 'interioz_setting_main_slider_nav_position',
										 'type'     => 'select',
										 'choices'  => array('is-slider-buttons-stick-to-edges' => esc_html__('Stick To Edges', 'interioz'),
															 'is-slider-buttons-center-margin'  => esc_html__('Center Margin', 'interioz'),
															 'is-slider-buttons-overflow'       => esc_html__('Overflow', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_main_slider_nav_shape',
								   array('default'           => 'is-slider-buttons-rounded',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_main_slider_nav_shape',
								   array('label'    => esc_html__('Slider Nav Shape', 'interioz'),
										 'section'  => 'interioz_section_featured_area_slider',
										 'settings' => 'interioz_setting_main_slider_nav_shape',
										 'type'     => 'select',
										 'choices'  => array('is-slider-buttons-rounded'     => esc_html__('Rounded', 'interioz'),
															 'is-slider-buttons-sharp-edges' => esc_html__('Sharp Edges', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_main_slider_nav_style',
								   array('default'           => 'is-slider-buttons-dark',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_main_slider_nav_style',
								   array('label'    => esc_html__('Slider Nav Style', 'interioz'),
										 'section'  => 'interioz_section_featured_area_slider',
										 'settings' => 'interioz_setting_main_slider_nav_style',
										 'type'     => 'select',
										 'choices'  => array('is-slider-buttons-dark'   => esc_html__('Dark', 'interioz'),
															 'is-slider-buttons-light'  => esc_html__('Light', 'interioz'),
															 'is-slider-buttons-border' => esc_html__('Border', 'interioz'),
															 'is-slider-buttons-darker' => esc_html__('Darker', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_main_slider_title_style',
								   array('default'           => 'is-slider-title-label',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_main_slider_title_style',
								   array('label'    => esc_html__('Slider Title Style', 'interioz'),
										 'section'  => 'interioz_section_featured_area_slider',
										 'settings' => 'interioz_setting_main_slider_title_style',
										 'type'     => 'select',
										 'choices'  => array('is-slider-title-default'        				 => esc_html__('Default',         'interioz'),
															 'is-slider-title-label' 		  				 => esc_html__('Label',           'interioz'),
															 'is-slider-title-label is-slider-title-rotated' => esc_html__('Label Rotated',   'interioz'),
															 'is-slider-title-inline-borders' 				 => esc_html__('Inline Borders',  'interioz'),
															 'is-slider-title-stamp'         				 => esc_html__('Stamp',           'interioz'),
															 'is-slider-title-border-bottom' 				 => esc_html__('Border Bottom',   'interioz'),
															 'is-slider-title-3d-shadow' 					 => esc_html__('3D Shadow',       'interioz'),
															 'is-slider-title-3d-hard-shadow' 				 => esc_html__('3D Hard Shadow',  'interioz'),
															 'is-slider-title-dark-shadow' 					 => esc_html__('Dark Shadow',     'interioz'),
															 'is-slider-title-retro-shadow' 				 => esc_html__('Retro Shadow',    'interioz'),
															 'is-slider-title-retro-skew' 				     => esc_html__('Retro Skew',      'interioz'),
															 'is-slider-title-comic-shadow' 				 => esc_html__('Comic Shadow',    'interioz'),
															 'is-slider-title-futurist-shadow' 				 => esc_html__('Futurist Shadow', 'interioz'),
															 'is-slider-title-outline' 				         => esc_html__('Outline',         'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_main_slider_parallax_effect',
								   array('default'           => 'is-slider-parallax',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_main_slider_parallax_effect',
								   array('label'    => esc_html__('Slider Parallax Effect', 'interioz'),
										 'section'  => 'interioz_section_featured_area_slider',
										 'settings' => 'interioz_setting_main_slider_parallax_effect',
										 'type'     => 'select',
										 'choices'  => array('is-slider-parallax' 	 => esc_html__('Yes', 'interioz'),
															 'is-slider-parallax-no' => esc_html__('No', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_font_slider_title',
								   array('default'           => interioz_default_fonts('slider_title'),
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_slider_title',
								   array('label'    => esc_html__('Slider Title Font', 'interioz'),
										 'section'  => 'interioz_section_featured_area_slider',
										 'settings' => 'interioz_setting_font_slider_title',
										 'type'     => 'select',
										 'choices'  => interioz_core_fonts()));
		
		
		$wp_customize->add_setting('interioz_setting_font_weight_slider_title',
								   array('default'           => '700',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_weight_slider_title',
								   array('label'    => esc_html__('Slider Title Font Weight', 'interioz'),
										 'section'  => 'interioz_section_featured_area_slider',
										 'settings' => 'interioz_setting_font_weight_slider_title',
										 'type'     => 'select',
										 'choices'  => $interioz_font_weights));
		
		
		$wp_customize->add_setting('interioz_setting_letter_spacing_main_slider_title',
								   array('default'           => '0',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_letter_spacing_main_slider_title',
								   array('label'       => esc_html__('Slider Title Letter Spacing (px)', 'interioz'),
										 'section'     => 'interioz_section_featured_area_slider',
										 'settings'    => 'interioz_setting_letter_spacing_main_slider_title',
										 'type'        => 'number',
										 'input_attrs' => array('min'  => -5,
																'max'  => 20,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_font_title_ratio',
								   array('default'           => '0.7',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_font_title_ratio',
								   array('label'       => esc_html__('Slider Title Text Ratio', 'interioz'),
										 'section'     => 'interioz_section_featured_area_slider',
										 'settings'    => 'interioz_setting_font_title_ratio',
										 'type'        => 'range',
										 'input_attrs' => array('min'  => 0.1,
																'max'  => 2,
																'step' => 0.05)));
		
		
		$wp_customize->add_setting('interioz_setting_main_slider_title_text_transform',
								   array('default'           => 'is-slider-title-none-uppercase',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_main_slider_title_text_transform',
								   array('label'    => esc_html__('Slider Title Text Transform', 'interioz'),
										 'section'  => 'interioz_section_featured_area_slider',
										 'settings' => 'interioz_setting_main_slider_title_text_transform',
										 'type'     => 'select',
										 'choices'  => array('is-slider-title-none-uppercase' => esc_html__('None', 'interioz'),
															 'is-slider-title-uppercase'      => esc_html__('Uppercase', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_main_slider_meta_style',
								   array('default'           => 'is-cat-link-borders-light is-cat-link-rounded',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_main_slider_meta_style',
								   array('label'    => esc_html__('Slider Meta Style', 'interioz'),
										 'section'  => 'interioz_section_featured_area_slider',
										 'settings' => 'interioz_setting_main_slider_meta_style',
										 'type'     => 'select',
										 'choices'  => array('is-cat-link-default' 								=> esc_html__('Default', 'interioz'),
															 'is-cat-link-borders' 								=> esc_html__('Borders', 'interioz'),
															 'is-cat-link-borders is-cat-link-rounded' 	        => esc_html__('Borders Rounded', 'interioz'),
															 'is-cat-link-borders-light' 						=> esc_html__('Borders Light', 'interioz'),
															 'is-cat-link-borders-light is-cat-link-rounded'    => esc_html__('Borders Light Rounded', 'interioz'),
															 'is-cat-link-solid' 								=> esc_html__('Solid', 'interioz'),
															 'is-cat-link-solid is-cat-link-rounded' 		    => esc_html__('Solid Rounded', 'interioz'),
															 'is-cat-link-solid-light' 							=> esc_html__('Solid Light', 'interioz'),
															 'is-cat-link-solid-light is-cat-link-rounded'      => esc_html__('Solid Light Rounded', 'interioz'),
															 'is-cat-link-ribbon' 								=> esc_html__('Ribbon', 'interioz'),
															 'is-cat-link-ribbon-left' 							=> esc_html__('Ribbon Left', 'interioz'),
															 'is-cat-link-ribbon-right' 						=> esc_html__('Ribbon Right', 'interioz'),
															 'is-cat-link-ribbon is-cat-link-ribbon-dark' 		=> esc_html__('Ribbon Dark', 'interioz'),
															 'is-cat-link-ribbon-left is-cat-link-ribbon-dark' 	=> esc_html__('Ribbon Dark Left', 'interioz'),
															 'is-cat-link-ribbon-right is-cat-link-ribbon-dark' => esc_html__('Ribbon Dark Right', 'interioz'),
															 'is-cat-link-border-bottom'					    => esc_html__('Border Bottom', 'interioz'),
															 'is-cat-link-line-before' 							=> esc_html__('Line Before', 'interioz'),
															 'is-cat-link-dots-bottom' 							=> esc_html__('Dots Bottom', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_color_slider_meta_bg_border',
								   array('default'           => "",
										 'sanitize_callback' => 'sanitize_hex_color',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,
																  'interioz_control_color_slider_meta_bg_border',
																  array('label'    => esc_html__('Slider Meta Bg/Border Color', 'interioz'),
																		'section'  => 'interioz_section_featured_area_slider',
																		'settings' => 'interioz_setting_color_slider_meta_bg_border')));
		
		
		$wp_customize->add_setting('interioz_setting_main_slider_more_link_visibility',
								   array('default'           => 'is-slider-more-link-show-on-hover',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_main_slider_more_link_visibility',
								   array('label'    => esc_html__('Slider More Link Visibility', 'interioz'),
										 'section'  => 'interioz_section_featured_area_slider',
										 'settings' => 'interioz_setting_main_slider_more_link_visibility',
										 'type'     => 'select',
										 'choices'  => array('is-slider-more-link-show' 		 => esc_html__('Show',          'interioz'),
															 'is-slider-more-link-show-on-hover' => esc_html__('Show on Hover', 'interioz'),
															 'is-slider-more-link-hidden' 		 => esc_html__('Hide',          'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_main_slider_more_link_style',
								   array('default'           => 'is-slider-more-link-border-bottom',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_main_slider_more_link_style',
								   array('label'    => esc_html__('Slider More Link Style', 'interioz'),
										 'section'  => 'interioz_section_featured_area_slider',
										 'settings' => 'interioz_setting_main_slider_more_link_style',
										 'type'     => 'select',
										 'choices'  => array('is-slider-more-link-minimal' 		 => esc_html__('Minimal',       'interioz'),
															 'is-slider-more-link-button-style'  => esc_html__('Button Like',   'interioz'),
															 'is-slider-more-link-border-bottom' => esc_html__('Border Bottom', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_main_slider_text_align',
								   array('default'           => 'is-slider-text-align-center',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_main_slider_text_align',
								   array('label'    => esc_html__('Slider Text Align', 'interioz'),
										 'section'  => 'interioz_section_featured_area_slider',
										 'settings' => 'interioz_setting_main_slider_text_align',
										 'type'     => 'select',
										 'choices'  => array('is-slider-text-align-center' => esc_html__('Center', 'interioz'),
															 'is-slider-text-align-left'   => esc_html__('Left', 'interioz'),
															 'is-slider-text-align-right'  => esc_html__('Right', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_main_slider_vertical_align',
								   array('default'           => 'is-slider-v-align-center',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_main_slider_vertical_align',
								   array('label'    => esc_html__('Slider Vertical Align', 'interioz'),
										 'section'  => 'interioz_section_featured_area_slider',
										 'settings' => 'interioz_setting_main_slider_vertical_align',
										 'type'     => 'select',
										 'choices'  => array('is-slider-v-align-center' => esc_html__('Center', 'interioz'),
															 'is-slider-v-align-top'    => esc_html__('Top', 'interioz'),
															 'is-slider-v-align-bottom' => esc_html__('Bottom', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_main_slider_horizontal_align',
								   array('default'           => 'is-slider-h-align-center',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_main_slider_horizontal_align',
								   array('label'    => esc_html__('Slider Horizontal Align', 'interioz'),
										 'section'  => 'interioz_section_featured_area_slider',
										 'settings' => 'interioz_setting_main_slider_horizontal_align',
										 'type'     => 'select',
										 'choices'  => array('is-slider-h-align-center' => esc_html__('Center', 'interioz'),
															 'is-slider-h-align-left'   => esc_html__('Left', 'interioz'),
															 'is-slider-h-align-right'  => esc_html__('Right', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_main_slider_dots_style',
								   array('default'           => 'is-slider-dots-rounded-line-grow',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_main_slider_dots_style',
								   array('label'    => esc_html__('Slider Dots Style', 'interioz'),
										 'section'  => 'interioz_section_featured_area_slider',
										 'settings' => 'interioz_setting_main_slider_dots_style',
										 'type'     => 'select',
										 'choices'  => array(""                                 => esc_html__('Circle Grow',       'interioz'),
															 'is-slider-dots-rounded-line-grow' => esc_html__('Rounded Line Grow', 'interioz'))));
		
		
		/* ================================================== */
		
		
		$wp_customize->add_setting('interioz_setting_link_box_title_style',
								   array('default'           => 'is-link-box-title-default',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_link_box_title_style',
								   array('label'    => esc_html__('Link Box Title Style', 'interioz'),
										 'section'  => 'interioz_section_featured_area_link_box',
										 'settings' => 'interioz_setting_link_box_title_style',
										 'type'     => 'select',
										 'choices'  => array('is-link-box-title-default' 						 => esc_html__('Default', 'interioz'),
															 'is-link-box-title-label' 							 => esc_html__('Label', 'interioz'),
															 'is-link-box-title-label is-link-box-title-rotated' => esc_html__('Label Rotated', 'interioz'),
															 'is-link-box-title-inline-borders' 				 => esc_html__('Inline Borders', 'interioz'),
															 'is-link-box-title-border-bottom' 					 => esc_html__('Border Bottom', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_font_link_box_title',
								   array('default'           => interioz_default_fonts('link_box_title'),
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_link_box_title',
								   array('label'    => esc_html__('Link Box Title Font', 'interioz'),
										 'section'  => 'interioz_section_featured_area_link_box',
										 'settings' => 'interioz_setting_font_link_box_title',
										 'type'     => 'select',
										 'choices'  => interioz_core_fonts()));
		
		
		$wp_customize->add_setting('interioz_setting_font_weight_link_box_title',
								   array('default'           => '700',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_weight_link_box_title',
								   array('label'    => esc_html__('Link Box Title Font Weight', 'interioz'),
										 'section'  => 'interioz_section_featured_area_link_box',
										 'settings' => 'interioz_setting_font_weight_link_box_title',
										 'type'     => 'select',
										 'choices'  => $interioz_font_weights));
		
		
		$wp_customize->add_setting('interioz_setting_letter_spacing_link_box_title',
								   array('default'           => '0',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_letter_spacing_link_box_title',
								   array('label'       => esc_html__('Link Box Title Letter Spacing (px)', 'interioz'),
										 'section'     => 'interioz_section_featured_area_link_box',
										 'settings'    => 'interioz_setting_letter_spacing_link_box_title',
										 'type'        => 'number',
										 'input_attrs' => array('min'  => -5,
																'max'  => 20,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_font_title_ratio_link_box',
								   array('default'           => '0.5',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_font_title_ratio_link_box',
								   array('label'       => esc_html__('Link Box Title Text Ratio', 'interioz'),
										 'section'     => 'interioz_section_featured_area_link_box',
										 'settings'    => 'interioz_setting_font_title_ratio_link_box',
										 'type'        => 'range',
										 'input_attrs' => array('min'  => 0.1,
																'max'  => 2,
																'step' => 0.05)));
		
		
		$wp_customize->add_setting('interioz_setting_link_box_text_transform',
								   array('default'           => 'is-link-box-title-transform-none',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_link_box_text_transform',
								   array('label'    => esc_html__('Link Box Text Transform', 'interioz'),
										 'section'  => 'interioz_section_featured_area_link_box',
										 'settings' => 'interioz_setting_link_box_text_transform',
										 'type'     => 'select',
										 'choices'  => array('is-link-box-title-transform-none' => esc_html__('None', 'interioz'),
															 'is-link-box-title-uppercase' 		=> esc_html__('Uppercase', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_link_box_text_align',
								   array('default'           => 'is-link-box-text-align-center',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_link_box_text_align',
								   array('label'    => esc_html__('Link Box Text Align', 'interioz'),
										 'section'  => 'interioz_section_featured_area_link_box',
										 'settings' => 'interioz_setting_link_box_text_align',
										 'type'     => 'select',
										 'choices'  => array('is-link-box-text-align-center' => esc_html__('Center', 'interioz'),
															 'is-link-box-text-align-left' 	 => esc_html__('Left', 'interioz'),
															 'is-link-box-text-align-right'  => esc_html__('Right', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_link_box_vertical_align',
								   array('default'           => 'is-link-box-v-align-center',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_link_box_vertical_align',
								   array('label'    => esc_html__('Link Box Vertical Align', 'interioz'),
										 'section'  => 'interioz_section_featured_area_link_box',
										 'settings' => 'interioz_setting_link_box_vertical_align',
										 'type'     => 'select',
										 'choices'  => array('is-link-box-v-align-center' => esc_html__('Center', 'interioz'),
															 'is-link-box-v-align-top' 	  => esc_html__('Top', 'interioz'),
															 'is-link-box-v-align-bottom' => esc_html__('Bottom', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_link_box_parallax_effect',
								   array('default'           => 'is-link-box-parallax',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_link_box_parallax_effect',
								   array('label'    => esc_html__('Link Box Parallax Effect', 'interioz'),
										 'section'  => 'interioz_section_featured_area_link_box',
										 'settings' => 'interioz_setting_link_box_parallax_effect',
										 'type'     => 'select',
										 'choices'  => array('is-link-box-parallax-no' => esc_html__('No', 'interioz'),
															 'is-link-box-parallax' => esc_html__('Yes', 'interioz'))));
		
		
		/* ================================================== */
		
		
		$wp_customize->add_setting('interioz_setting_intro_text_align',
								   array('default'           => 'is-intro-align-center',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_intro_text_align',
								   array('label'    => esc_html__('Intro Text Align', 'interioz'),
										 'section'  => 'interioz_section_featured_area_intro',
										 'settings' => 'interioz_setting_intro_text_align',
										 'type'     => 'select',
										 'choices'  => array('is-intro-align-center' => esc_html__('Center', 'interioz'),
															 'is-intro-align-left'   => esc_html__('Left', 'interioz'),
															 'is-intro-align-right'  => esc_html__('Right', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_intro_text_color',
								   array('default'           => 'is-intro-text-dark',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_intro_text_color',
								   array('label'    => esc_html__('Intro Text Color', 'interioz'),
										 'section'  => 'interioz_section_featured_area_intro',
										 'settings' => 'interioz_setting_intro_text_color',
										 'type'     => 'select',
										 'choices'  => array('is-intro-text-dark'  => esc_html__('Dark', 'interioz'),
															 'is-intro-text-light' => esc_html__('Light', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_intro_top_bottom_padding',
								   array('default'           => '50',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_intro_top_bottom_padding',
								   array('label'       => esc_html__('Intro Top-Bottom Padding', 'interioz'),
										 'section'     => 'interioz_section_featured_area_intro',
										 'settings'    => 'interioz_setting_intro_top_bottom_padding',
										 'type'        => 'range',
										 'input_attrs' => array('min'  => 20,
																'max'  => 400,
																'step' => 10)));
		
		
		$wp_customize->add_setting('interioz_setting_intro_mask_color',
								   array('default'           => '#25262e',
										 'sanitize_callback' => 'sanitize_hex_color',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,
																  'interioz_control_intro_mask_color',
																  array('label'    => esc_html__('Intro Mask Color', 'interioz'),
																		'section'  => 'interioz_section_featured_area_intro',
																		'settings' => 'interioz_setting_intro_mask_color')));
		
		
		$wp_customize->add_setting('interioz_setting_intro_mask_opacity',
								   array('default'           => '0',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_intro_mask_opacity',
								   array('label'       => esc_html__('Intro Mask Opacity', 'interioz'),
										 'section'     => 'interioz_section_featured_area_intro',
										 'settings'    => 'interioz_setting_intro_mask_opacity',
										 'type'        => 'range',
										 'input_attrs' => array('min'  => 0,
																'max'  => 1,
																'step' => 0.1)));
		
		
		$wp_customize->add_setting('interioz_setting_intro_parallax_bg_img',
								   array('default'           => 'is-intro-parallax-no',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_intro_parallax_bg_img',
								   array('label'    => esc_html__('Parallax Background Image', 'interioz'),
										 'section'  => 'interioz_section_featured_area_intro',
										 'settings' => 'interioz_setting_intro_parallax_bg_img',
										 'type'     => 'select',
										 'choices'  => array('is-intro-parallax-no' => esc_html__('No', 'interioz'),
															 'is-intro-parallax' 	=> esc_html__('Yes', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_intro_font_size',
								   array('default'           => '38',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_intro_font_size',
								   array('label'    => esc_html__('Intro Font Size (px)', 'interioz'),
										 'section'  => 'interioz_section_featured_area_intro',
										 'settings' => 'interioz_setting_intro_font_size',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 9,
																'max'  => 200,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_intro_font',
								   array('default'           => interioz_default_fonts('intro'),
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_intro_font',
								   array('label'    => esc_html__('Intro Font', 'interioz'),
										 'section'  => 'interioz_section_featured_area_intro',
										 'settings' => 'interioz_setting_intro_font',
										 'type'     => 'select',
										 'choices'  => interioz_core_fonts()));
		
		
		$wp_customize->add_setting('interioz_setting_intro_font_weight',
								   array('default'           => '400',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_intro_font_weight',
								   array('label'    => esc_html__('Intro Font Weight', 'interioz'),
										 'section'  => 'interioz_section_featured_area_intro',
										 'settings' => 'interioz_setting_intro_font_weight',
										 'type'     => 'select',
										 'choices'  => $interioz_font_weights));
		
		
		$wp_customize->add_setting('interioz_setting_intro_letter_spacing',
								   array('default'           => '0',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_intro_letter_spacing',
								   array('label'    => esc_html__('Intro Letter Spacing (px)', 'interioz'),
										 'section'  => 'interioz_section_featured_area_intro',
										 'settings' => 'interioz_setting_intro_letter_spacing',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => -10,
																'max'  => 50,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_intro_text_transform',
								   array('default'           => 'none',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_intro_text_transform',
								   array('label'    => esc_html__('Intro Text Transform', 'interioz'),
										 'section'  => 'interioz_section_featured_area_intro',
										 'settings' => 'interioz_setting_intro_text_transform',
										 'type'     => 'select',
										 'choices'  => array('none' 	 => esc_html__('None', 'interioz'),
															 'uppercase' => esc_html__('Uppercase', 'interioz'))));
		
		
		/* ================================================== */
		
		
		$wp_customize->add_setting('interioz_setting_page_style_global',
								   array('default'           => 'post-header-classic',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_page_style_global',
								   array('label'       => esc_html__('Page Style', 'interioz'),
										 'description' => esc_html__('This setting may be overridden for individual pages.', 'interioz'),
										 'section'     => 'interioz_section_pages',
										 'settings'    => 'interioz_setting_page_style_global',
										 'type'        => 'select',
										 'choices'     => array('post-header-classic' 						 	  			  => esc_html__('Classic', 'interioz'),
																'is-top-content-single-medium' 	  						   	  => esc_html__('Classic Medium', 'interioz'),
																'is-top-content-single-medium with-parallax' 	  			  => esc_html__('Classic Medium Parallax', 'interioz'),
																'is-top-content-single-full' 		  						  => esc_html__('Classic Full', 'interioz'),
																'is-top-content-single-full with-parallax' 				   	  => esc_html__('Classic Full Parallax', 'interioz'),
																'is-top-content-single-full-margins' 						  => esc_html__('Classic Full with Margins', 'interioz'),
																'is-top-content-single-full-margins with-parallax' 		   	  => esc_html__('Classic Full with Margins Parallax', 'interioz'),
																'post-header-overlay post-header-overlay-inline is-post-dark' => esc_html__('Overlay', 'interioz'),
																'is-top-content-single-medium with-overlay' 				  => esc_html__('Overlay Medium', 'interioz'),
																'is-top-content-single-full with-overlay' 					  => esc_html__('Overlay Full', 'interioz'),
																'is-top-content-single-full-margins with-overlay' 			  => esc_html__('Overlay Full with Margins', 'interioz'),
																'is-top-content-single-full-screen with-overlay' 			  => esc_html__('Overlay Fullscreen', 'interioz'),
																'is-top-content-single-medium with-title-full' 			   	  => esc_html__('Title Full', 'interioz'),
																'post-header-classic is-featured-image-left' 				  => esc_html__('Image Left', 'interioz'),
																'post-header-classic is-featured-image-right' 				  => esc_html__('Image Right', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_page_header_style_global',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_page_header_style_global',
								   array('label'       => esc_html__('Page Header Style', 'interioz'),
										 'description' => esc_html__('This setting may be overridden for individual pages.', 'interioz'),
										 'section'     => 'interioz_section_pages',
										 'settings'    => 'interioz_setting_page_header_style_global',
										 'type'        => 'select',
										 'choices'     => array(
											""                                                                                                            => esc_html__('Default', 'interioz'),
											'is-header-float is-header-transparent'                                                                       => esc_html__('Transparent', 'interioz'),
											'is-header-float is-header-transparent is-header-float-margin'                                                => esc_html__('Transparent Margin', 'interioz'),
											'is-header-float is-header-transparent is-header-half-transparent'                                            => esc_html__('Half Transparent', 'interioz'),
											'is-header-float is-header-transparent is-header-half-transparent is-header-float-box is-header-float-margin' => esc_html__('Half Transparent Margin', 'interioz'),
											'is-header-float is-header-transparent-light'                                                                 => esc_html__('Transparent Light', 'interioz'),
											'is-header-float is-header-transparent-light is-header-float-margin'                                          => esc_html__('Transparent Light Margin', 'interioz'),
											'is-header-float is-header-float-box'                                                                         => esc_html__('Floating Box', 'interioz'),
											'is-header-float is-header-float-box is-header-float-margin'                                                  => esc_html__('Floating Box Margin', 'interioz'),
											'is-header-float is-header-float-box is-header-float-box-menu'                                                => esc_html__('Floating Box Menu', 'interioz')
										)));
		
		
		/* ================================================== */
		
		
		$wp_customize->add_setting('interioz_setting_blog_homepage_header_style',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_blog_homepage_header_style',
			array(
				'label'       => esc_html__('Blog Homepage Header Style', 'interioz'),
				'description' => esc_html__('Select header style if you have set latest posts as your homepage, otherwise you can select header style in single page edit screen.', 'interioz'),
				'section'     => 'interioz_section_blog',
				'settings'    => 'interioz_setting_blog_homepage_header_style',
				'type'        => 'select',
				'choices'     => array(
					""                                                                                                            => esc_html__('Default', 'interioz'),
					'is-header-float is-header-transparent'                                                                       => esc_html__('Transparent', 'interioz'),
					'is-header-float is-header-transparent is-header-float-margin'                                                => esc_html__('Transparent Margin', 'interioz'),
					'is-header-float is-header-transparent is-header-half-transparent'                                            => esc_html__('Half Transparent', 'interioz'),
					'is-header-float is-header-transparent is-header-half-transparent is-header-float-box is-header-float-margin' => esc_html__('Half Transparent Margin', 'interioz'),
					'is-header-float is-header-transparent-light'                                                                 => esc_html__('Transparent Light', 'interioz'),
					'is-header-float is-header-transparent-light is-header-float-margin'                                          => esc_html__('Transparent Light Margin', 'interioz'),
					'is-header-float is-header-float-box'                                                                         => esc_html__('Floating Box', 'interioz'),
					'is-header-float is-header-float-box is-header-float-margin'                                                  => esc_html__('Floating Box Margin', 'interioz'),
					'is-header-float is-header-float-box is-header-float-box-menu'                                                => esc_html__('Floating Box Menu', 'interioz')
				)
			)
		);
		
		
		$interioz_layouts = array(
			'Regular'         => esc_html__('Regular', 'interioz'),
			'Grid'            => esc_html__('Grid', 'interioz'),
			'List'            => esc_html__('List', 'interioz'),
			'Circles'         => esc_html__('Circles', 'interioz'),
			'1st Full + Grid' => esc_html__('1st Full + Grid', 'interioz'),
			'1st Full + List' => esc_html__('1st Full + List', 'interioz')
		);
		
		
		$wp_customize->add_setting('interioz_setting_layout_blog',
								   array('default'           => 'Grid',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_layout_blog',
								   array('label'    => esc_html__('Blog', 'interioz'),
										 'section'  => 'interioz_section_blog',
										 'settings' => 'interioz_setting_layout_blog',
										 'type'     => 'select',
										 'choices'  => $interioz_layouts));
		
		
		$wp_customize->add_setting('interioz_setting_layout_category',
								   array('default'           => 'Grid',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_layout_category',
								   array('label'    => esc_html__('Category Archive', 'interioz'),
										 'section'  => 'interioz_section_blog',
										 'settings' => 'interioz_setting_layout_category',
										 'type'     => 'select',
										 'choices'  => $interioz_layouts));
		
		
		$wp_customize->add_setting('interioz_setting_layout_tag',
								   array('default'           => 'Grid',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_layout_tag',
								   array('label'    => esc_html__('Tag Archive', 'interioz'),
										 'section'  => 'interioz_section_blog',
										 'settings' => 'interioz_setting_layout_tag',
										 'type'     => 'select',
										 'choices'  => $interioz_layouts));
		
		
		$wp_customize->add_setting('interioz_setting_layout_author',
								   array('default'           => 'Grid',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_layout_author',
								   array('label'    => esc_html__('Author Archive', 'interioz'),
										 'section'  => 'interioz_section_blog',
										 'settings' => 'interioz_setting_layout_author',
										 'type'     => 'select',
										 'choices'  => $interioz_layouts));
		
		
		$wp_customize->add_setting('interioz_setting_layout_date',
								   array('default'           => 'Grid',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_layout_date',
								   array('label'    => esc_html__('Date Archive', 'interioz'),
										 'section'  => 'interioz_section_blog',
										 'settings' => 'interioz_setting_layout_date',
										 'type'     => 'select',
										 'choices'  => $interioz_layouts));
		
		
		$wp_customize->add_setting('interioz_setting_layout_search',
								   array('default'           => 'Grid',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_layout_search',
								   array('label'    => esc_html__('Search Results', 'interioz'),
										 'section'  => 'interioz_section_blog',
										 'settings' => 'interioz_setting_layout_search',
										 'type'     => 'select',
										 'choices'  => $interioz_layouts));
		
		
		$wp_customize->add_setting('interioz_setting_blog_text_align',
								   array('default'           => 'is-blog-text-align-left',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_blog_text_align',
								   array('label'    => esc_html__('Blog Text Align', 'interioz'),
										 'section'  => 'interioz_section_blog',
										 'settings' => 'interioz_setting_blog_text_align',
										 'type'     => 'select',
										 'choices'  => array('is-blog-text-align-center' => esc_html__('Center', 'interioz'),
															 'is-blog-text-align-left'   => esc_html__('Left', 'interioz'),
															 'is-blog-text-align-right'  => esc_html__('Right', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_grid_type',
								   array('default'           => 'fitRows',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_grid_type',
								   array('label'    => esc_html__('Grid Type', 'interioz'),
										 'section'  => 'interioz_section_blog',
										 'settings' => 'interioz_setting_grid_type',
										 'type'     => 'select',
										 'choices'  => array('masonry' => esc_html__('Masonry', 'interioz'),
															 'fitRows' => esc_html__('Fit Rows', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_grid_post_width',
								   array('default'           => '380',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_grid_post_width',
								   array('label'    => esc_html__('Grid Post Width (px)', 'interioz'),
										 'section'  => 'interioz_section_blog',
										 'settings' => 'interioz_setting_grid_post_width',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 120,
																'max'  => 1200,
																'step' => 10)));
		
		
		$wp_customize->add_setting('interioz_setting_sticky_posts',
								   array('default'           => 'include',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_sticky_posts',
								   array('label'    => esc_html__('Sticky Posts', 'interioz'),
										 'section'  => 'interioz_section_blog',
										 'settings' => 'interioz_setting_sticky_posts',
										 'type'     => 'select',
										 'choices'  => array('include' => esc_html__('Include to blog', 'interioz'),
															 'exclude' => esc_html__('Exclude from blog', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_more_link_style',
								   array('default'           => 'is-more-link-border-bottom-light',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_more_link_style',
								   array('label'    => esc_html__('More Link Style', 'interioz'),
										 'section'  => 'interioz_section_blog',
										 'settings' => 'interioz_setting_more_link_style',
										 'type'     => 'select',
										 'choices'  => array('is-more-link-button-minimal' 		 => esc_html__('Minimal', 'interioz'),
															 'is-more-link-button-style' 		 => esc_html__('Button Like', 'interioz'),
															 'is-more-link-border-bottom' 		 => esc_html__('Border Bottom', 'interioz'),
															 'is-more-link-border-bottom-light'  => esc_html__('Border Bottom Light', 'interioz'),
															 'is-more-link-border-bottom-dotted' => esc_html__('Border Bottom Dotted', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_more_link_text',
								   array('default' 			 => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport' 		 => 'refresh'));
		
		$wp_customize->add_control('interioz_control_more_link_text',
								   array('label'       => esc_html__('More Link Text', 'interioz'),
										 'description' => esc_html__('Default: Read More', 'interioz'),
										 'section'     => 'interioz_section_blog',
										 'settings'    => 'interioz_setting_more_link_text',
										 'type'        => 'text'));
		
		
		$wp_customize->add_setting('interioz_setting_automatic_excerpt',
								   array('default'           => 'standard',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_automatic_excerpt',
								   array('label' 	   => esc_html__('Automatic Excerpt', 'interioz'),
										 'description' => esc_html__('Generates an excerpt from the post content.', 'interioz'),
										 'section' 	   => 'interioz_section_blog',
										 'settings'    => 'interioz_setting_automatic_excerpt',
										 'type' 	   => 'select',
										 'choices' 	   => array('standard' => esc_html__('Yes - Only for standard format', 'interioz'),
																'Yes'      => esc_html__('Yes - For all post formats', 'interioz'),
																'No'       => esc_html__('No', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_excerpt_length',
								   array('default'           => '65',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_excerpt_length',
								   array('label'       => esc_html__('Excerpt Length', 'interioz'),
										 'description' => esc_html__('For regular layout. Default: 65 (words)', 'interioz'),
										 'section'     => 'interioz_section_blog',
										 'settings'    => 'interioz_setting_excerpt_length',
										 'type'        => 'number',
										 'input_attrs' => array('min'  => 20,
																'max'  => 1000,
																'step' => 5)));
		
		
		$wp_customize->add_setting('interioz_setting_excerpt_length_layout_grid',
								   array('default'           => '0',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_excerpt_length_layout_grid',
								   array('label'       => esc_html__('Blog Grid Excerpt Length', 'interioz'),
										 'description' => esc_html__('For grid, list and circles layouts. Default: 35 (words)', 'interioz'),
										 'section'     => 'interioz_section_blog',
										 'settings'    => 'interioz_setting_excerpt_length_layout_grid',
										 'type'        => 'number',
										 'input_attrs' => array('min'  => 20,
																'max'  => 1000,
																'step' => 5)));
		
		
		$wp_customize->add_setting('interioz_setting_font_size_excerpt',
								   array('default'           => '16',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_size_excerpt',
								   array('label'    => esc_html__('Excerpt Font Size (px)', 'interioz'),
										 'section'  => 'interioz_section_blog',
										 'settings' => 'interioz_setting_font_size_excerpt',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 9,
																'max'  => 200,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_font_size_blog_grid_excerpt',
								   array('default'           => '15',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_size_blog_grid_excerpt',
								   array('label'    => esc_html__('Blog Grid Excerpt Font Size (px)', 'interioz'),
										 'section'  => 'interioz_section_blog',
										 'settings' => 'interioz_setting_font_size_blog_grid_excerpt',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 9,
																'max'  => 200,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_font_size_blog_regular_post_title',
								   array('default'           => '34',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_size_blog_regular_post_title',
								   array('label'    => esc_html__('Blog Regular Post Title Font Size (px)', 'interioz'),
										 'section'  => 'interioz_section_blog',
										 'settings' => 'interioz_setting_font_size_blog_regular_post_title',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 9,
																'max'  => 200,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_font_size_blog_grid_post_title',
								   array('default'           => '18',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_size_blog_grid_post_title',
								   array('label'    => esc_html__('Blog Grid Post Title Font Size (px)', 'interioz'),
										 'section'  => 'interioz_section_blog',
										 'settings' => 'interioz_setting_font_size_blog_grid_post_title',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 9,
																'max'  => 200,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_numbered_pagination',
								   array('default'           => 'No',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_numbered_pagination',
								   array('label'    => esc_html__('Blog Navigation', 'interioz'),
										 'section'  => 'interioz_section_blog',
										 'settings' => 'interioz_setting_numbered_pagination',
										 'type'     => 'select',
										 'choices'  => array('No'  => esc_html__('Older/Newer Links',   'interioz'),
															 'Yes' => esc_html__('Numbered Pagination', 'interioz'))));
		
		
		/* ================================================== */
		
		
		$wp_customize->add_setting('interioz_setting_post_style_global',
								   array('default'           => 'is-top-content-single-full with-parallax',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_post_style_global',
								   array('label'       => esc_html__('Post Style', 'interioz'),
										 'description' => esc_html__('This setting may be overridden for individual posts.', 'interioz'),
										 'section'     => 'interioz_section_post',
										 'settings'    => 'interioz_setting_post_style_global',
										 'type'        => 'select',
										 'choices'     => array('post-header-classic' 						 	  			  => esc_html__('Classic', 'interioz'),
																'is-top-content-single-medium' 	  						   	  => esc_html__('Classic Medium', 'interioz'),
																'is-top-content-single-medium with-parallax' 	  			  => esc_html__('Classic Medium Parallax', 'interioz'),
																'is-top-content-single-full' 		  						  => esc_html__('Classic Full', 'interioz'),
																'is-top-content-single-full with-parallax' 				   	  => esc_html__('Classic Full Parallax', 'interioz'),
																'is-top-content-single-full-margins' 						  => esc_html__('Classic Full with Margins', 'interioz'),
																'is-top-content-single-full-margins with-parallax' 		   	  => esc_html__('Classic Full with Margins Parallax', 'interioz'),
																'post-header-overlay post-header-overlay-inline is-post-dark' => esc_html__('Overlay', 'interioz'),
																'is-top-content-single-medium with-overlay' 				  => esc_html__('Overlay Medium', 'interioz'),
																'is-top-content-single-full with-overlay' 					  => esc_html__('Overlay Full', 'interioz'),
																'is-top-content-single-full-margins with-overlay' 			  => esc_html__('Overlay Full with Margins', 'interioz'),
																'is-top-content-single-full-screen with-overlay' 			  => esc_html__('Overlay Fullscreen', 'interioz'),
																'is-top-content-single-medium with-title-full' 			   	  => esc_html__('Title Full', 'interioz'),
																'post-header-classic is-featured-image-left' 				  => esc_html__('Image Left', 'interioz'),
																'post-header-classic is-featured-image-right' 				  => esc_html__('Image Right', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_post_header_style_global',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_post_header_style_global',
								   array('label'       => esc_html__('Post Header Style', 'interioz'),
										 'description' => esc_html__('This setting may be overridden for individual posts.', 'interioz'),
										 'section'     => 'interioz_section_post',
										 'settings'    => 'interioz_setting_post_header_style_global',
										 'type'        => 'select',
										 'choices'     => array(
											""                                                                                                            => esc_html__('Default', 'interioz'),
											'is-header-float is-header-transparent'                                                                       => esc_html__('Transparent', 'interioz'),
											'is-header-float is-header-transparent is-header-float-margin'                                                => esc_html__('Transparent Margin', 'interioz'),
											'is-header-float is-header-transparent is-header-half-transparent'                                            => esc_html__('Half Transparent', 'interioz'),
											'is-header-float is-header-transparent is-header-half-transparent is-header-float-box is-header-float-margin' => esc_html__('Half Transparent Margin', 'interioz'),
											'is-header-float is-header-transparent-light'                                                                 => esc_html__('Transparent Light', 'interioz'),
											'is-header-float is-header-transparent-light is-header-float-margin'                                          => esc_html__('Transparent Light Margin', 'interioz'),
											'is-header-float is-header-float-box'                                                                         => esc_html__('Floating Box', 'interioz'),
											'is-header-float is-header-float-box is-header-float-margin'                                                  => esc_html__('Floating Box Margin', 'interioz'),
											'is-header-float is-header-float-box is-header-float-box-menu'                                                => esc_html__('Floating Box Menu', 'interioz')
										)));
		
		
		$wp_customize->add_setting('interioz_setting_post_title_style',
								   array('default'           => 'is-single-post-title-default',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_post_title_style',
								   array('label'    => esc_html__('Post Title Style', 'interioz'),
										 'section'  => 'interioz_section_post',
										 'settings' => 'interioz_setting_post_title_style',
										 'type'     => 'select',
										 'choices'  => array('is-single-post-title-default'      => esc_html__('Default', 'interioz'),
															 'is-single-post-title-with-margins' => esc_html__('Post Title With Margins', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_post_page_title_text_align',
								   array('default'           => 'is-post-title-align-center',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_post_page_title_text_align',
								   array('label'    => esc_html__('Post-Page Title Text Align', 'interioz'),
										 'section'  => 'interioz_section_post',
										 'settings' => 'interioz_setting_post_page_title_text_align',
										 'type'     => 'select',
										 'choices'  => array('is-post-title-align-center' => esc_html__('Center', 'interioz'),
															 'is-post-title-align-left'   => esc_html__('Left', 'interioz'),
															 'is-post-title-align-right'  => esc_html__('Right', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_post_featured_image_position',
								   array('default'           => 'below_title',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_post_featured_image_position',
								   array('label'       => esc_html__('Featured Image Position', 'interioz'),
										 'description' => esc_html__('Also for featured videos.', 'interioz'),
										 'section'     => 'interioz_section_post',
										 'settings'    => 'interioz_setting_post_featured_image_position',
										 'type'        => 'select',
										 'choices'     => array('below_title' => esc_html__('Below Title', 'interioz'),
																'above_title' => esc_html__('Above Title', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_post_media_width',
								   array('default'           => 'is-post-media-fixed',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_post_media_width',
								   array('label'       => esc_html__('Post Media Width', 'interioz'),
										 'description' => esc_html__('For images and embed media like video in content.', 'interioz'),
										 'section'     => 'interioz_section_post',
										 'settings'    => 'interioz_setting_post_media_width',
										 'type'        => 'select',
										 'choices'     => array('is-post-media-fixed'    => esc_html__('Fixed', 'interioz'),
																'is-post-media-overflow' => esc_html__('Overflow', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_tags',
								   array('default'           => 'Yes',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_tags',
								   array('label'    => esc_html__('Tags', 'interioz'),
										 'section'  => 'interioz_section_post',
										 'settings' => 'interioz_setting_tags',
										 'type'     => 'select',
										 'choices'  => $interioz_setting_yes_no));
		
		
		$wp_customize->add_setting('interioz_setting_tag_cloud_style',
								   array('default'           => 'is-tagcloud-minimal',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_tag_cloud_style',
								   array('label'    => esc_html__('Tag Cloud Style', 'interioz'),
										 'section'  => 'interioz_section_post',
										 'settings' => 'interioz_setting_tag_cloud_style',
										 'type'     => 'select',
										 'choices'  => array('is-tagcloud-minimal' => esc_html__('Minimal', 'interioz'),
															 'is-tagcloud-solid'   => esc_html__('Solid', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_share_links',
								   array('default'           => 'Yes',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_share_links',
								   array('label'    => esc_html__('Share Links', 'interioz'),
										 'section'  => 'interioz_section_post',
										 'settings' => 'interioz_setting_share_links',
										 'type'     => 'select',
										 'choices'  => $interioz_setting_yes_no));
		
		
		$wp_customize->add_setting('interioz_setting_share_links_style',
								   array('default'           => 'is-share-links-boxed',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_share_links_style',
								   array('label'    => esc_html__('Share Links Style', 'interioz'),
										 'section'  => 'interioz_section_post',
										 'settings' => 'interioz_setting_share_links_style',
										 'type'     => 'select',
										 'choices'  => array('is-share-links-minimal'     => esc_html__('Minimal', 'interioz'),
															 'is-share-links-boxed'       => esc_html__('Boxed', 'interioz'),
															 'is-share-links-boxed-color' => esc_html__('Boxed Color', 'interioz'),
															 'is-share-links-border'      => esc_html__('Border', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_share_links_align',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_share_links_align',
								   array('label'    => esc_html__('Share Links Align', 'interioz'),
										 'section'  => 'interioz_section_post',
										 'settings' => 'interioz_setting_share_links_align',
										 'type'     => 'select',
										 'choices'  => array(""                      => esc_html__('Left', 'interioz'),
															 'is-share-links-center' => esc_html__('Center', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_post_navigation',
								   array('default'           => 'Yes',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_post_navigation',
								   array('label'       => esc_html__('Post Navigation', 'interioz'),
										 'description' => esc_html__('For previous post/next post.', 'interioz'),
										 'section'     => 'interioz_section_post',
										 'settings'    => 'interioz_setting_post_navigation',
										 'type'        => 'select',
										 'choices'     => $interioz_setting_yes_no));
		
		
		$wp_customize->add_setting('interioz_setting_post_nav_image',
								   array('default'           => 'is-nav-single-rounded',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_post_nav_image',
								   array('label'    => esc_html__('Post Navigation Image', 'interioz'),
										 'section'  => 'interioz_section_post',
										 'settings' => 'interioz_setting_post_nav_image',
										 'type'     => 'select',
										 'choices'  => array('is-nav-single-rounded' => esc_html__('Rounded', 'interioz'),
															 'is-nav-single-square'  => esc_html__('Square', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_post_nav_animated',
								   array('default'           => 'is-nav-single-no-animated',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_post_nav_animated',
								   array('label'    => esc_html__('Post Navigation Animated', 'interioz'),
										 'section'  => 'interioz_section_post',
										 'settings' => 'interioz_setting_post_nav_animated',
										 'type'     => 'select',
										 'choices'  => array('is-nav-single-no-animated' => esc_html__('No', 'interioz'),
															 'is-nav-single-animated'    => esc_html__('Yes', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_author_info_box',
								   array('default'           => 'yes_with_bio_info',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_author_info_box',
								   array('label'       => esc_html__('Author Info Box', 'interioz'),
										 'description' => esc_html__('About post author module under post content.', 'interioz'),
										 'section'     => 'interioz_section_post',
										 'settings'    => 'interioz_setting_author_info_box',
										 'type'        => 'select',
										 'choices'     => array('yes_with_bio_info' => esc_html__('Yes - If biographical info available', 'interioz'),
																'yes'               => esc_html__('Yes - Always', 'interioz'),
																'no'                => esc_html__('No', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_author_info_box_style',
								   array('default'           => 'is-about-author-minimal',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_author_info_box_style',
								   array('label'    => esc_html__('Author Info Box Style', 'interioz'),
										 'section'  => 'interioz_section_post',
										 'settings' => 'interioz_setting_author_info_box_style',
										 'type'     => 'select',
										 'choices'  => array('is-about-author-minimal'      => esc_html__('Minimal', 'interioz'),
															 'is-about-author-boxed'        => esc_html__('Boxed', 'interioz'),
															 'is-about-author-boxed-dark'   => esc_html__('Boxed Dark', 'interioz'),
															 'is-about-author-border'       => esc_html__('Border', 'interioz'),
															 'is-about-author-border-arrow' => esc_html__('Border Arrow', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_author_info_box_align',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_author_info_box_align',
								   array('label'    => esc_html__('Author Info Box Align', 'interioz'),
										 'section'  => 'interioz_section_post',
										 'settings' => 'interioz_setting_author_info_box_align',
										 'type'     => 'select',
										 'choices'  => array(""                       => esc_html__('Left', 'interioz'),
															 'is-about-author-center' => esc_html__('Center', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_related_posts',
								   array('default'           => 'Yes',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_related_posts',
								   array('label'       => esc_html__('Related Posts', 'interioz'),
										 'description' => esc_html__('Display related posts module.', 'interioz'),
										 'section'     => 'interioz_section_post',
										 'settings'    => 'interioz_setting_related_posts',
										 'type'        => 'select',
										 'choices'     => $interioz_setting_yes_no));
		
		
		$wp_customize->add_setting('interioz_setting_related_posts_style',
								   array('default'           => 'overlay',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_related_posts_style',
								   array('label'    => esc_html__('Related Posts Style', 'interioz'),
										 'section'  => 'interioz_section_post',
										 'settings' => 'interioz_setting_related_posts_style',
										 'type'     => 'select',
										 'choices'  => array('overlay' => esc_html__('Overlay', 'interioz'),
															 'classic' => esc_html__('Classic', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_related_posts_parallax_effect',
								   array('default'           => 'is-related-posts-parallax',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_related_posts_parallax_effect',
								   array('label'    => esc_html__('Related Posts Parallax Effect', 'interioz'),
										 'section'  => 'interioz_section_post',
										 'settings' => 'interioz_setting_related_posts_parallax_effect',
										 'type'     => 'select',
										 'choices'  => array('is-related-posts-parallax' 	=> esc_html__('Yes', 'interioz'),
															 'is-related-posts-parallax-no' => esc_html__('No', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_related_posts_width',
								   array('default'           => 'is-related-posts-fixed',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_related_posts_width',
								   array('label'    => esc_html__('Related Posts Width', 'interioz'),
										 'section'  => 'interioz_section_post',
										 'settings' => 'interioz_setting_related_posts_width',
										 'type'     => 'select',
										 'choices'  => array('is-related-posts-overflow' => esc_html__('Overflow', 'interioz'),
															 'is-related-posts-fixed'    => esc_html__('Fixed',    'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_related_posts_category',
								   array('default'           => 'all',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_related_posts_category',
								   array('label'       => esc_html__('Related Posts Category', 'interioz'),
										 'description' => esc_html__('Display posts from all categories or within same category of current post.', 'interioz'),
										 'section'     => 'interioz_section_post',
										 'settings'    => 'interioz_setting_related_posts_category',
										 'type'        => 'select',
										 'choices'     => array('all'  => esc_html__('All categories', 'interioz'),
																'same' => esc_html__('Same category', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_related_posts_order',
								   array('default'           => 'rand',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_related_posts_order',
								   array('label'       => esc_html__('Related Posts Order', 'interioz'),
										 'description' => esc_html__('Display posts order by.', 'interioz'),
										 'section'     => 'interioz_section_post',
										 'settings'    => 'interioz_setting_related_posts_order',
										 'type'        => 'select',
										 'choices'     => array('rand'          => esc_html__('Random order', 'interioz'),
																'date'          => esc_html__('Order by date', 'interioz'),
																'comment_count' => esc_html__('Order by number of comments', 'interioz'))));
		
		
		$wp_customize->add_setting(
			'interioz_setting_related_posts_count',
			array(
				'default'           => 3,
				'sanitize_callback' => 'interioz_sanitize',
				'transport'         => 'refresh'
			)
		);
		
		$wp_customize->add_control(
			'interioz_control_related_posts_count',
			array(
				'label'       => esc_html__('Related Posts Count', 'interioz'),
				'description' => esc_html__('Number of posts to show.', 'interioz'),
				'section'     => 'interioz_section_post',
				'settings'    => 'interioz_setting_related_posts_count',
				'type'        => 'number',
				'input_attrs' => array(
					'min'  => 1,
					'max'  => 15,
					'step' => 1
				)
			)
		);
		
		
		$wp_customize->add_setting('interioz_setting_comments_style',
								   array('default'           => 'is-comments-minimal',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_comments_style',
								   array('label'    => esc_html__('Comments Style', 'interioz'),
										 'section'  => 'interioz_section_post',
										 'settings' => 'interioz_setting_comments_style',
										 'type'     => 'select',
										 'choices'  => array('is-comments-minimal'                                             => esc_html__('Minimal', 'interioz'),
															 'is-comments-boxed is-comments-boxed-solid'                       => esc_html__('Boxed', 'interioz'),
															 'is-comments-boxed is-comments-border'                            => esc_html__('Border', 'interioz'),
															 'is-comments-boxed is-comments-boxed-solid is-comments-image-out' => esc_html__('Boxed Image Out', 'interioz'),
															 'is-comments-boxed is-comments-border is-comments-image-out'      => esc_html__('Border Image Out', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_comment_image_shape',
								   array('default'           => 'is-comments-image-rounded',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_comment_image_shape',
								   array('label'    => esc_html__('Comment Image Shape', 'interioz'),
										 'section'  => 'interioz_section_post',
										 'settings' => 'interioz_setting_comment_image_shape',
										 'type'     => 'select',
										 'choices'  => array('is-comments-image-rounded'      => esc_html__('Circle', 'interioz'),
															 'is-comments-image-soft-rounded' => esc_html__('Soft Rounded', 'interioz'),
															 'is-comments-image-square'       => esc_html__('Square', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_comment_form_style',
								   array('default'           => 'is-comment-form-boxed is-comment-form-border',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_comment_form_style',
								   array('label'    => esc_html__('Comment Form Style', 'interioz'),
										 'section'  => 'interioz_section_post',
										 'settings' => 'interioz_setting_comment_form_style',
										 'type'     => 'select',
										 'choices'  => array('is-comment-form-minimal'                            => esc_html__('Minimal', 'interioz'),
															 'is-comment-form-boxed is-comment-form-boxed-solid'  => esc_html__('Boxed', 'interioz'),
															 'is-comment-form-boxed is-comment-form-border'       => esc_html__('Border', 'interioz'),
															 'is-comment-form-boxed is-comment-form-border-arrow' => esc_html__('Border Arrow', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_audio_embeds_position',
								   array('default'           => "",
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_audio_embeds_position',
								   array('label'    => esc_html__('Audio Embeds Position', 'interioz'),
										 'section'  => 'interioz_section_post',
										 'settings' => 'interioz_setting_audio_embeds_position',
										 'type'     => 'select',
										 'choices'  => array(""                       => esc_html__('Default', 'interioz'),
															 'is-audio-embeds-sticky' => esc_html__('Sticky', 'interioz'))));
		
		
		/* ================================================== */
		
		
		$wp_customize->add_setting('interioz_setting_meta_prefix_style',
								   array('default'           => 'is-meta-with-icons',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_meta_prefix_style',
								   array('label'    => esc_html__('Meta Prefix Style', 'interioz'),
										 'section'  => 'interioz_section_meta_style',
										 'settings' => 'interioz_setting_meta_prefix_style',
										 'type'     => 'select',
										 'choices'  => array('is-meta-with-none'   => esc_html__('None', 'interioz'),
															 'is-meta-with-icons'  => esc_html__('Icons', 'interioz'),
															 'is-meta-with-prefix' => esc_html__('Prefix Text', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_meta_cat_link_style',
								   array('default'           => 'is-cat-link-borders-light is-cat-link-rounded',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_meta_cat_link_style',
								   array('label'    => esc_html__('Category Link Style', 'interioz'),
										 'section'  => 'interioz_section_meta_style',
										 'settings' => 'interioz_setting_meta_cat_link_style',
										 'type'     => 'select',
										 'choices'  => array('is-cat-link-link-style' 						  	=> esc_html__('Link Style', 'interioz'),
															 'is-cat-link-regular' 							  	=> esc_html__('Regular Text', 'interioz'),
															 'is-cat-link-border-bottom' 					  	=> esc_html__('Border Bottom', 'interioz'),
															 'is-cat-link-borders' 							  	=> esc_html__('Borders', 'interioz'),
															 'is-cat-link-borders is-cat-link-rounded' 		  	=> esc_html__('Borders Round', 'interioz'),
															 'is-cat-link-borders-light' 					  	=> esc_html__('Borders Light', 'interioz'),
															 'is-cat-link-borders-light is-cat-link-rounded'  	=> esc_html__('Borders Light Round', 'interioz'),
															 'is-cat-link-solid' 							  	=> esc_html__('Solid', 'interioz'),
															 'is-cat-link-solid is-cat-link-rounded' 		  	=> esc_html__('Solid Round', 'interioz'),
															 'is-cat-link-solid-light' 						  	=> esc_html__('Solid Light', 'interioz'),
															 'is-cat-link-solid-light is-cat-link-rounded' 	  	=> esc_html__('Solid Light Round', 'interioz'),
															 'is-cat-link-underline' 						  	=> esc_html__('Underline', 'interioz'),
															 'is-cat-link-line-before' 						  	=> esc_html__('Line Before', 'interioz'),
															 'is-cat-link-ribbon' 						  	  	=> esc_html__('Ribbon', 'interioz'),
															 'is-cat-link-ribbon-left' 						  	=> esc_html__('Ribbon Left', 'interioz'),
															 'is-cat-link-ribbon-right' 					  	=> esc_html__('Ribbon Right', 'interioz'),
															 'is-cat-link-ribbon is-cat-link-ribbon-dark' 	  	=> esc_html__('Ribbon Dark', 'interioz'),
															 'is-cat-link-ribbon-left is-cat-link-ribbon-dark'  => esc_html__('Ribbon Dark Left', 'interioz'),
															 'is-cat-link-ribbon-right is-cat-link-ribbon-dark' => esc_html__('Ribbon Dark Right', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_font_size_meta',
								   array('default'           => '11',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_size_meta',
								   array('label'    => esc_html__('Meta Font Size (px)', 'interioz'),
										 'section'  => 'interioz_section_meta_style',
										 'settings' => 'interioz_setting_font_size_meta',
										 'type'     => 'number',
										 'input_attrs' => array('min'  => 8,
																'max'  => 24,
																'step' => 1)));
		
		
		$wp_customize->add_setting('interioz_setting_font_weight_meta',
								   array('default'           => '500',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_font_weight_meta',
								   array('label'    => esc_html__('Meta Font Weight', 'interioz'),
										 'section'  => 'interioz_section_meta_style',
										 'settings' => 'interioz_setting_font_weight_meta',
										 'type'     => 'select',
										 'choices'  => $interioz_font_weights));
		
		
		$wp_customize->add_setting('interioz_setting_text_transform_meta',
								   array('default'           => 'is-meta-uppercase',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control('interioz_control_text_transform_meta',
								   array('label'    => esc_html__('Meta Text Transform', 'interioz'),
										 'section'  => 'interioz_section_meta_style',
										 'settings' => 'interioz_setting_text_transform_meta',
										 'type'     => 'select',
										 'choices'  => array('is-meta-uppercase' => esc_html__('Uppercase', 'interioz'),
															 ""                  => esc_html__('None',      'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_color_cat_link_bg_border',
								   array('default'           => "",
										 'sanitize_callback' => 'sanitize_hex_color',
										 'transport'         => 'postMessage'));
		
		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,
																  'interioz_control_color_cat_link_bg_border',
																  array('label'    => esc_html__('Category Link Bg/Border Color', 'interioz'),
																		'section'  => 'interioz_section_meta_style',
																		'settings' => 'interioz_setting_color_cat_link_bg_border')));
		
		
		/* ================================================== */
		
		
		$wp_customize->add_setting('interioz_setting_meta_blog_cat',
								   array('default'           => 'below_title',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_meta_blog_cat',
								   array('label'    => esc_html__('Category', 'interioz'),
										 'section'  => 'interioz_section_meta_blog',
										 'settings' => 'interioz_setting_meta_blog_cat',
										 'type'     => 'select',
										 'choices'  => array('above_title'   => esc_html__('Above Title', 'interioz'),
															 'below_title'   => esc_html__('Below Title', 'interioz'),
															 'below_content' => esc_html__('Below Content', 'interioz'),
															 'hidden' 		 => esc_html__('Hidden', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_meta_blog_date',
								   array('default'           => 'below_title',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_meta_blog_date',
								   array('label'    => esc_html__('Date', 'interioz'),
										 'section'  => 'interioz_section_meta_blog',
										 'settings' => 'interioz_setting_meta_blog_date',
										 'type'     => 'select',
										 'choices'  => array('above_title'   => esc_html__('Above Title', 'interioz'),
															 'below_title'   => esc_html__('Below Title', 'interioz'),
															 'below_content' => esc_html__('Below Content', 'interioz'),
															 'hidden' 		 => esc_html__('Hidden', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_meta_blog_comment',
								   array('default'           => 'hidden',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_meta_blog_comment',
								   array('label'    => esc_html__('Comment', 'interioz'),
										 'section'  => 'interioz_section_meta_blog',
										 'settings' => 'interioz_setting_meta_blog_comment',
										 'type'     => 'select',
										 'choices'  => array('above_title'   => esc_html__('Above Title', 'interioz'),
															 'below_title'   => esc_html__('Below Title', 'interioz'),
															 'below_content' => esc_html__('Below Content', 'interioz'),
															 'hidden' 		 => esc_html__('Hidden', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_meta_blog_comment_hide_0',
								   array('default'   		 => 1,
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport' 		 => 'refresh'));
		
		$wp_customize->add_control('interioz_control_meta_blog_comment_hide_0',
								   array('label'    => esc_html__('Hide Comment if count is 0', 'interioz'),
										 'section'  => 'interioz_section_meta_blog',
										 'settings' => 'interioz_setting_meta_blog_comment_hide_0',
										 'type'     => 'checkbox'));
		
		
		$wp_customize->add_setting('interioz_setting_meta_blog_author',
								   array('default'           => 'hidden',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_meta_blog_author',
								   array('label'    => esc_html__('Author', 'interioz'),
										 'section'  => 'interioz_section_meta_blog',
										 'settings' => 'interioz_setting_meta_blog_author',
										 'type'     => 'select',
										 'choices'  => array('above_title'   => esc_html__('Above Title', 'interioz'),
															 'below_title'   => esc_html__('Below Title', 'interioz'),
															 'below_content' => esc_html__('Below Content', 'interioz'),
															 'hidden' 		 => esc_html__('Hidden', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_meta_blog_share',
								   array('default'           => 'below_title',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_meta_blog_share',
								   array('label'    => esc_html__('Share', 'interioz'),
										 'section'  => 'interioz_section_meta_blog',
										 'settings' => 'interioz_setting_meta_blog_share',
										 'type'     => 'select',
										 'choices'  => array('above_title'   => esc_html__('Above Title', 'interioz'),
															 'below_title'   => esc_html__('Below Title', 'interioz'),
															 'below_content' => esc_html__('Below Content', 'interioz'),
															 'hidden' 		 => esc_html__('Hidden', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_meta_blog_like',
								   array('default'           => 'below_title',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_meta_blog_like',
								   array('label'       => esc_html__('Like', 'interioz'),
										 'description' => esc_html__('Install and activate "I Recommend This" plugin.', 'interioz'),
										 'section'     => 'interioz_section_meta_blog',
										 'settings'    => 'interioz_setting_meta_blog_like',
										 'type'        => 'select',
										 'choices'     => array('above_title'   => esc_html__('Above Title', 'interioz'),
																'below_title'   => esc_html__('Below Title', 'interioz'),
																'below_content' => esc_html__('Below Content', 'interioz'),
																'hidden' 		=> esc_html__('Hidden', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_meta_blog_views_count',
								   array('default'           => 'below_title',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_meta_blog_views_count',
								   array('label'       => esc_html__('Views Count', 'interioz'),
										 'description' => esc_html__('Install and activate "Top 10 - Popular Posts" plugin.', 'interioz'),
										 'section'     => 'interioz_section_meta_blog',
										 'settings'    => 'interioz_setting_meta_blog_views_count',
										 'type'        => 'select',
										 'choices'     => array('above_title'   => esc_html__('Above Title', 'interioz'),
																'below_title'   => esc_html__('Below Title', 'interioz'),
																'below_content' => esc_html__('Below Content', 'interioz'),
																'hidden' 		=> esc_html__('Hidden', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_meta_blog_edit',
								   array('default'           => 'hidden',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_meta_blog_edit',
								   array('label'    => esc_html__('Edit', 'interioz'),
										 'section'  => 'interioz_section_meta_blog',
										 'settings' => 'interioz_setting_meta_blog_edit',
										 'type'     => 'select',
										 'choices'  => array('above_title'   => esc_html__('Above Title', 'interioz'),
															 'below_title'   => esc_html__('Below Title', 'interioz'),
															 'below_content' => esc_html__('Below Content', 'interioz'),
															 'hidden' 		 => esc_html__('Hidden', 'interioz'))));
		
		
		/* ================================================== */
		
		
		$wp_customize->add_setting('interioz_setting_meta_post_cat',
								   array('default'           => 'above_title',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_meta_post_cat',
								   array('label'    => esc_html__('Category', 'interioz'),
										 'section'  => 'interioz_section_meta_post',
										 'settings' => 'interioz_setting_meta_post_cat',
										 'type'     => 'select',
										 'choices'  => array('above_title'   => esc_html__('Above Title', 'interioz'),
															 'below_title'   => esc_html__('Below Title', 'interioz'),
															 'below_content' => esc_html__('Below Content', 'interioz'),
															 'hidden' 		 => esc_html__('Hidden', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_meta_post_date',
								   array('default'           => 'below_title',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_meta_post_date',
								   array('label'    => esc_html__('Date', 'interioz'),
										 'section'  => 'interioz_section_meta_post',
										 'settings' => 'interioz_setting_meta_post_date',
										 'type'     => 'select',
										 'choices'  => array('above_title'   => esc_html__('Above Title', 'interioz'),
															 'below_title'   => esc_html__('Below Title', 'interioz'),
															 'below_content' => esc_html__('Below Content', 'interioz'),
															 'hidden' 		 => esc_html__('Hidden', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_meta_post_comment',
								   array('default'           => 'below_title',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_meta_post_comment',
								   array('label'    => esc_html__('Comment', 'interioz'),
										 'section'  => 'interioz_section_meta_post',
										 'settings' => 'interioz_setting_meta_post_comment',
										 'type'     => 'select',
										 'choices'  => array('above_title'   => esc_html__('Above Title', 'interioz'),
															 'below_title'   => esc_html__('Below Title', 'interioz'),
															 'below_content' => esc_html__('Below Content', 'interioz'),
															 'hidden' 		 => esc_html__('Hidden', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_meta_post_comment_hide_0',
								   array('default'   		 => 1,
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport' 		 => 'refresh'));
		
		$wp_customize->add_control('interioz_control_meta_post_comment_hide_0',
								   array('label'    => esc_html__('Hide Comment if count is 0', 'interioz'),
										 'section'  => 'interioz_section_meta_post',
										 'settings' => 'interioz_setting_meta_post_comment_hide_0',
										 'type'     => 'checkbox'));
		
		
		$wp_customize->add_setting('interioz_setting_meta_post_author',
								   array('default'           => 'hidden',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_meta_post_author',
								   array('label'    => esc_html__('Author', 'interioz'),
										 'section'  => 'interioz_section_meta_post',
										 'settings' => 'interioz_setting_meta_post_author',
										 'type'     => 'select',
										 'choices'  => array('above_title'   => esc_html__('Above Title', 'interioz'),
															 'below_title'   => esc_html__('Below Title', 'interioz'),
															 'below_content' => esc_html__('Below Content', 'interioz'),
															 'hidden' 		 => esc_html__('Hidden', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_meta_post_share',
								   array('default'           => 'below_title',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_meta_post_share',
								   array('label'    => esc_html__('Share', 'interioz'),
										 'section'  => 'interioz_section_meta_post',
										 'settings' => 'interioz_setting_meta_post_share',
										 'type'     => 'select',
										 'choices'  => array('above_title'   => esc_html__('Above Title', 'interioz'),
															 'below_title'   => esc_html__('Below Title', 'interioz'),
															 'below_content' => esc_html__('Below Content', 'interioz'),
															 'hidden' 		 => esc_html__('Hidden', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_meta_post_like',
								   array('default'           => 'below_title',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_meta_post_like',
								   array('label'       => esc_html__('Like', 'interioz'),
										 'description' => esc_html__('Install and activate "I Recommend This" plugin.', 'interioz'),
										 'section'     => 'interioz_section_meta_post',
										 'settings'    => 'interioz_setting_meta_post_like',
										 'type'        => 'select',
										 'choices'     => array('above_title'   => esc_html__('Above Title', 'interioz'),
																'below_title'   => esc_html__('Below Title', 'interioz'),
																'below_content' => esc_html__('Below Content', 'interioz'),
																'hidden' 		=> esc_html__('Hidden', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_meta_post_views_count',
								   array('default'           => 'below_title',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_meta_post_views_count',
								   array('label'       => esc_html__('Views Count', 'interioz'),
										 'description' => esc_html__('Install and activate "Top 10 - Popular Posts" plugin.', 'interioz'),
										 'section'     => 'interioz_section_meta_post',
										 'settings'    => 'interioz_setting_meta_post_views_count',
										 'type'        => 'select',
										 'choices'     => array('above_title'   => esc_html__('Above Title', 'interioz'),
																'below_title'   => esc_html__('Below Title', 'interioz'),
																'below_content' => esc_html__('Below Content', 'interioz'),
																'hidden' 		=> esc_html__('Hidden', 'interioz'))));
		
		
		$wp_customize->add_setting('interioz_setting_meta_post_edit',
								   array('default'           => 'hidden',
										 'sanitize_callback' => 'interioz_sanitize',
										 'transport'         => 'refresh'));
		
		$wp_customize->add_control('interioz_control_meta_post_edit',
								   array('label'    => esc_html__('Edit', 'interioz'),
										 'section'  => 'interioz_section_meta_post',
										 'settings' => 'interioz_setting_meta_post_edit',
										 'type'     => 'select',
										 'choices'  => array('above_title'   => esc_html__('Above Title', 'interioz'),
															 'below_title'   => esc_html__('Below Title', 'interioz'),
															 'below_content' => esc_html__('Below Content', 'interioz'),
															 'hidden' 		 => esc_html__('Hidden', 'interioz'))));
		
		
		/* ================================================== */
		
		
		$wp_customize->get_setting('blogname')->transport 		 = 'postMessage';
		$wp_customize->get_setting('blogdescription')->transport = 'postMessage';
	}
	
	add_action('customize_register', 'interioz_customize_register__settings');

?>