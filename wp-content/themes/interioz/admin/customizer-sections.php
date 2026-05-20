<?php

	function interioz_customize_register__sections($wp_customize)
	{
		$wp_customize->add_panel(
			'interioz_panel_general',
			array(
				'title'       => esc_html__('General', 'interioz'),
				'description' => esc_html__('General options.', 'interioz'),
				'priority'    => 1
			)
		);
		
				$wp_customize->add_section(
					'interioz_section_layout',
					array(
						'title'       => esc_html__('Layout', 'interioz'),
						'description' => esc_html__('Theme layout settings.', 'interioz'),
						'panel'       => 'interioz_panel_general',
						'priority'    => 2
					)
				);
				
				$wp_customize->add_section(
					'interioz_section_fonts',
					array(
						'title'       => esc_html__('Fonts', 'interioz'),
						'description' => esc_html__('Theme font settings.', 'interioz'),
						'panel'       => 'interioz_panel_general',
						'priority'    => 3
					)
				);
				
				$wp_customize->add_section(
					'interioz_section_chars',
					array(
						'title'       => esc_html__('Characters', 'interioz'),
						'description' => esc_html__('Set character sets.', 'interioz'),
						'panel'       => 'interioz_panel_general',
						'priority'    => 4
					)
				);
				
				$wp_customize->add_section(
					'interioz_section_colors',
					array(
						'title'       => esc_html__('Colors', 'interioz'),
						'description' => esc_html__('Select theme colors.', 'interioz'),
						'panel'       => 'interioz_panel_general',
						'priority'    => 5
					)
				);
				
				$wp_customize->add_section(
					'interioz_section_buttons',
					array(
						'title'       => esc_html__('Buttons', 'interioz'),
						'description' => esc_html__('Theme buttons settings.', 'interioz'),
						'panel'       => 'interioz_panel_general',
						'priority'    => 6
					)
				);
		
		/* ================================================== */
		
		$wp_customize->add_panel(
			'interioz_panel_header',
			array(
				'title'       => esc_html__('Header', 'interioz'),
				'description' => esc_html__('Theme header settings.', 'interioz'),
				'priority'    => 21
			)
		);
		
				$wp_customize->add_section(
					'interioz_section_header_general',
					array(
						'title'       => esc_html__('General', 'interioz'),
						'description' => esc_html__('General header options.', 'interioz'),
						'panel'       => 'interioz_panel_header',
						'priority'    => 22
					)
				);
				
				$wp_customize->add_section(
					'interioz_section_header_menu',
					array(
						'title'       => esc_html__('Menu', 'interioz'),
						'description' => esc_html__('Navigation menu options.', 'interioz'),
						'panel'       => 'interioz_panel_header',
						'priority'    => 23
					)
				);
				
				$wp_customize->add_section(
					'interioz_section_header_top_bar',
					array(
						'title'       => esc_html__('Top Bar', 'interioz'),
						'description' => esc_html__('Theme top bar settings.', 'interioz'),
						'panel'       => 'interioz_panel_header',
						'priority'    => 24
					)
				);
				
				$wp_customize->add_section(
					'interioz_section_header_icon_box',
					array(
						'title'       => esc_html__('Icon Box', 'interioz'),
						'description' => esc_html__('Theme icon box settings.', 'interioz'),
						'panel'       => 'interioz_panel_header',
						'priority'    => 25
					)
				);
		
		/* ================================================== */
		
		$wp_customize->add_section(
			'interioz_section_footer',
			array(
				'title'       => esc_html__('Footer', 'interioz'),
				'description' => esc_html__('Theme footer settings.', 'interioz'),
				'priority'    => 26
			)
		);
		
		/* ================================================== */
		
		$wp_customize->add_panel(
			'interioz_panel_featured_area',
			array(
				'title'       => esc_html__('Featured Area', 'interioz'),
				'description' => esc_html__('Theme featured area settings.', 'interioz'),
				'priority'    => 27
			)
		);
		
				$wp_customize->add_section(
					'interioz_section_featured_area_general',
					array(
						'title'       => esc_html__('General', 'interioz'),
						'description' => esc_html__('Theme general featured area settings.', 'interioz'),
						'panel'       => 'interioz_panel_featured_area',
						'priority'    => 28
					)
				);
				
				$wp_customize->add_section(
					'interioz_section_featured_area_slider',
					array(
						'title'       => esc_html__('Slider', 'interioz'),
						'description' => esc_html__('Go to Widgets section and add Main Slider widget to any Featured Area.', 'interioz'),
						'panel'       => 'interioz_panel_featured_area',
						'priority'    => 29
					)
				);
				
				$wp_customize->add_section(
					'interioz_section_featured_area_link_box',
					array(
						'title'       => esc_html__('Link Box', 'interioz'),
						'description' => esc_html__('Go to Widgets section and drag and drop Link Box widgets to Blog/Page Featured Area.', 'interioz'),
						'panel'       => 'interioz_panel_featured_area',
						'priority'    => 30
					)
				);
				
				$wp_customize->add_section(
					'interioz_section_featured_area_intro',
					array(
						'title'       => esc_html__('Intro', 'interioz'),
						'description' => esc_html__('Go to Widgets section and drag and drop Intro widget to Blog/Page Featured Area.', 'interioz'),
						'panel'       => 'interioz_panel_featured_area',
						'priority'    => 31
					)
				);
		
		/* ================================================== */
		
		$wp_customize->add_section(
			'interioz_section_pages',
			array(
				'title'       => esc_html__('Pages', 'interioz'),
				'description' => esc_html__('Default page options.', 'interioz'),
				'priority'    => 32
			)
		);
		
		$wp_customize->add_section(
			'interioz_section_blog',
			array(
				'title'       => esc_html__('Blog', 'interioz'),
				'description' => esc_html__('Blog page options.', 'interioz'),
				'priority'    => 33
			)
		);
		
		$wp_customize->add_section(
			'interioz_section_post',
			array(
				'title'       => esc_html__('Single Post', 'interioz'),
				'description' => esc_html__('Individual post options.', 'interioz'),
				'priority'    => 34
			)
		);
		
		/* ================================================== */
		
		$wp_customize->add_panel(
			'interioz_panel_meta',
			array(
				'title'       => esc_html__('Meta', 'interioz'),
				'description' => esc_html__('Meta options.', 'interioz'),
				'priority'    => 35
			)
		);
		
				$wp_customize->add_section(
					'interioz_section_meta_style',
					array(
						'title'       => esc_html__('Style', 'interioz'),
						'description' => esc_html__('Meta style options.', 'interioz'),
						'panel'       => 'interioz_panel_meta',
						'priority'    => 36
					)
				);
				
				$wp_customize->add_section(
					'interioz_section_meta_blog',
					array(
						'title'       => esc_html__('Blog Meta', 'interioz'),
						'description' => esc_html__('Blog meta options.', 'interioz'),
						'panel'       => 'interioz_panel_meta',
						'priority'    => 37
					)
				);
				
				$wp_customize->add_section(
					'interioz_section_meta_post',
					array(
						'title'       => esc_html__('Single Post Meta', 'interioz'),
						'description' => esc_html__('Post meta options.', 'interioz'),
						'panel'       => 'interioz_panel_meta',
						'priority'    => 38
					)
				);
		
		/* ================================================== */
		
		$wp_customize->add_section(
			'interioz_section_sidebar',
			array(
				'title'       => esc_html__('Sidebar', 'interioz'),
				'description' => esc_html__('Theme sidebar settings.', 'interioz'),
				'priority'    => 39
			)
		);
		
		$wp_customize->add_section(
			'interioz_section_portfolio',
			array(
				'title'       => esc_html__('Portfolio', 'interioz'),
				'description' => esc_html__('Portfolio page options.', 'interioz'),
				'priority'    => 40
			)
		);
		
		$wp_customize->add_section(
			'interioz_section_shop',
			array(
				'title'       => esc_html__('Shop', 'interioz'),
				'description' => esc_html__('Shop page options.', 'interioz'),
				'priority'    => 41
			)
		);
		
		/* ================================================== */
		
		$wp_customize->add_panel(
			'widgets',
			array(
				'title'       => esc_html__('Widgets', 'interioz'),
				'description' => esc_html__('Widgets are independent sections of content that can be placed into widgetized areas provided by your theme (commonly called sidebars).', 'interioz'),
				'priority'    => 99
			)
		);
	}
	
	add_action('customize_register', 'interioz_customize_register__sections');
	
	
	function interioz_sanitize($value)
	{
		return $value;
	}

?>