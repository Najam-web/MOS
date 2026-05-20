<?php

	function interioz_widgets_init()
	{
		register_sidebar(
			array(
				'id'            => 'interioz_sidebar_1',
				'name'          => esc_html__('Blog Sidebar', 'interioz'),
				'description'   => esc_html__('Add widgets.', 'interioz'),
				'before_widget' => '<aside id="%1$s" class="widget %2$s">',
				'after_widget'  => '</aside>',
				'before_title'  => '<h3 class="widget-title"><span>',
				'after_title'   => '</span></h3>'
			)
		);
		
		register_sidebar(
			array(
				'id'            => 'interioz_sidebar_2',
				'name'          => esc_html__('Post Sidebar', 'interioz'),
				'description'   => esc_html__('Add widgets.', 'interioz'),
				'before_widget' => '<aside id="%1$s" class="widget %2$s">',
				'after_widget'  => '</aside>',
				'before_title'  => '<h3 class="widget-title"><span>',
				'after_title'   => '</span></h3>'
			)
		);
		
		register_sidebar(
			array(
				'id'            => 'interioz_sidebar_3',
				'name'          => esc_html__('Page Sidebar', 'interioz'),
				'description'   => esc_html__('- Add widgets. - Select this sidebar in edit screen of a page to display it with this sidebar.', 'interioz'),
				'before_widget' => '<aside id="%1$s" class="widget %2$s">',
				'after_widget'  => '</aside>',
				'before_title'  => '<h3 class="widget-title"><span>',
				'after_title'   => '</span></h3>'
			)
		);
		
		register_sidebar(
			array(
				'id'            => 'interioz_sidebar_15',
				'name'          => esc_html__('Portfolio Sidebar', 'interioz'),
				'description'   => esc_html__('Select this sidebar in edit screen of your portfolio page. Also this sidebar can be used for portfolio categories and portfolio posts when activated from Customizer.', 'interioz'),
				'before_widget' => '<aside id="%1$s" class="widget %2$s">',
				'after_widget'  => '</aside>',
				'before_title'  => '<h3 class="widget-title"><span>',
				'after_title'   => '</span></h3>'
			)
		);
		
		register_sidebar(
			array(
				'id'            => 'interioz_sidebar_16',
				'name'          => esc_html__('Shop Sidebar', 'interioz'),
				'description'   => esc_html__('Enable sidebar for shop category page and single product page from Customizer > Sidebar.', 'interioz'),
				'before_widget' => '<aside id="%1$s" class="widget %2$s">',
				'after_widget'  => '</aside>',
				'before_title'  => '<h3 class="widget-title"><span>',
				'after_title'   => '</span></h3>'
			)
		);
		
		register_sidebar(
			array(
				'id'            => 'interioz_sidebar_course',
				'name'          => esc_html__('Course Sidebar', 'interioz'),
				'description'   => esc_html__('Enable sidebar for courses from Customizer > Sidebar > Course Sidebar. (Use with LearnPress plugin.)', 'interioz'),
				'before_widget' => '<aside id="%1$s" class="widget %2$s">',
				'after_widget'  => '</aside>',
				'before_title'  => '<h3 class="widget-title"><span>',
				'after_title'   => '</span></h3>'
			)
		);
		
		register_sidebar(
			array(
				'id'            => 'interioz_sidebar_13',
				'name'          => esc_html__('Blog Featured Area', 'interioz'),
				'description'   => esc_html__('Add Main Slider/Link Box/Intro widgets.', 'interioz'),
				'before_widget' => "",
				'after_widget'  => "",
				'before_title'  => '<span style="display: none;">',
				'after_title'   => '</span>'
			)
		);
		
		register_sidebar(
			array(
				'id'            => 'interioz_sidebar_14',
				'name'          => esc_html__('Page Featured Area', 'interioz'),
				'description'   => esc_html__('Add Main Slider/Link Box/Intro widgets.', 'interioz'),
				'before_widget' => "",
				'after_widget'  => "",
				'before_title'  => '<span style="display: none;">',
				'after_title'   => '</span>'
			)
		);
		
		register_sidebar(
			array(
				'id'            => 'interioz_sidebar_17',
				'name'          => esc_html__('Portfolio Featured Area', 'interioz'),
				'description'   => esc_html__('Add Main Slider/Link Box/Intro widgets.', 'interioz'),
				'before_widget' => "",
				'after_widget'  => "",
				'before_title'  => '<span style="display: none;">',
				'after_title'   => '</span>'
			)
		);
		
		register_sidebar(
			array(
				'id'            => 'interioz_sidebar_18',
				'name'          => esc_html__('Shop Featured Area', 'interioz'),
				'description'   => esc_html__('Add Main Slider/Link Box/Intro widgets.', 'interioz'),
				'before_widget' => "",
				'after_widget'  => "",
				'before_title'  => '<span style="display: none;">',
				'after_title'   => '</span>'
			)
		);
		
		register_sidebar(
			array(
				'id'            => 'interioz_sidebar_4',
				'name'          => esc_html__('Header Social Media Icons', 'interioz'),
				'description'   => esc_html__('Add Social Media Icon widget per icon.', 'interioz'),
				'before_widget' => "",
				'after_widget'  => "",
				'before_title'  => '<span style="display: none;">',
				'after_title'   => '</span>'
			)
		);
		
		register_sidebar(
			array(
				'id'            => 'interioz_sidebar_8',
				'name'          => esc_html__('Author Social Media Icons', 'interioz'),
				'description'   => esc_html__('Add Social Media Icon widget per icon.', 'interioz'),
				'before_widget' => "",
				'after_widget'  => "",
				'before_title'  => '<span style="display: none;">',
				'after_title'   => '</span>'
			)
		);
		
		register_sidebar(
			array(
				'id'            => 'interioz_sidebar__top_bar_left',
				'name'          => esc_html__('Top Bar Left', 'interioz'),
				'description'   => esc_html__('Add widget.', 'interioz'),
				'before_widget' => "",
				'after_widget'  => "",
				'before_title'  => '<span style="display: none;">',
				'after_title'   => '</span>'
			)
		);
		
		register_sidebar(
			array(
				'id'            => 'interioz_sidebar__top_bar_right',
				'name'          => esc_html__('Top Bar Right', 'interioz'),
				'description'   => esc_html__('Add widget.', 'interioz'),
				'before_widget' => "",
				'after_widget'  => "",
				'before_title'  => '<span style="display: none;">',
				'after_title'   => '</span>'
			)
		);
		
		register_sidebar(
			array(
				'id'            => 'interioz_sidebar__logo_before',
				'name'          => esc_html__('Logo Before', 'interioz'),
				'description'   => esc_html__('Add widget.', 'interioz'),
				'before_widget' => "",
				'after_widget'  => "",
				'before_title'  => '<span style="display: none;">',
				'after_title'   => '</span>'
			)
		);
		
		register_sidebar(
			array(
				'id'            => 'interioz_sidebar__logo_after',
				'name'          => esc_html__('Logo After', 'interioz'),
				'description'   => esc_html__('Add widget.', 'interioz'),
				'before_widget' => "",
				'after_widget'  => "",
				'before_title'  => '<span style="display: none;">',
				'after_title'   => '</span>'
			)
		);
		
		register_sidebar(
			array(
				'id'            => 'interioz_sidebar_5',
				'name'          => esc_html__('Footer Subscribe', 'interioz'),
				'description'   => esc_html__('Add widget.', 'interioz'),
				'before_widget' => "",
				'after_widget'  => "",
				'before_title'  => '<h3>',
				'after_title'   => '</h3>'
			)
		);
		
		register_sidebar(
			array(
				'id'            => 'interioz_sidebar_6',
				'name'          => esc_html__('Footer Instagram', 'interioz'),
				'description'   => esc_html__('Add widget.', 'interioz'),
				'before_widget' => "",
				'after_widget'  => "",
				'before_title'  => '<span style="display: none;">',
				'after_title'   => '</span>'
			)
		);
		
		register_sidebar(
			array(
				'id'            => 'interioz_sidebar_9',
				'name'          => esc_html__('Footer 1', 'interioz'),
				'description'   => esc_html__('Add widgets.', 'interioz'),
				'before_widget' => '<aside id="%1$s" class="widget %2$s">',
				'after_widget'  => '</aside>',
				'before_title'  => '<h3 class="widget-title"><span>',
				'after_title'   => '</span></h3>'
			)
		);
		
		register_sidebar(
			array(
				'id'            => 'interioz_sidebar_10',
				'name'          => esc_html__('Footer 2', 'interioz'),
				'description'   => esc_html__('Add widgets.', 'interioz'),
				'before_widget' => '<aside id="%1$s" class="widget %2$s">',
				'after_widget'  => '</aside>',
				'before_title'  => '<h3 class="widget-title"><span>',
				'after_title'   => '</span></h3>'
			)
		);
		
		register_sidebar(
			array(
				'id'            => 'interioz_sidebar_11',
				'name'          => esc_html__('Footer 3', 'interioz'),
				'description'   => esc_html__('Add widgets.', 'interioz'),
				'before_widget' => '<aside id="%1$s" class="widget %2$s">',
				'after_widget'  => '</aside>',
				'before_title'  => '<h3 class="widget-title"><span>',
				'after_title'   => '</span></h3>'
			)
		);
		
		register_sidebar(
			array(
				'id'            => 'interioz_sidebar_12',
				'name'          => esc_html__('Footer 4', 'interioz'),
				'description'   => esc_html__('Add widgets.', 'interioz'),
				'before_widget' => '<aside id="%1$s" class="widget %2$s">',
				'after_widget'  => '</aside>',
				'before_title'  => '<h3 class="widget-title"><span>',
				'after_title'   => '</span></h3>'
			)
		);
		
		register_sidebar(
			array(
				'id'            => 'interioz_sidebar_7',
				'name'          => esc_html__('Footer Copyright Text', 'interioz'),
				'description'   => esc_html__('Add Text widget.', 'interioz'),
				'before_widget' => "",
				'after_widget'  => "",
				'before_title'  => '<span style="display: none;">',
				'after_title'   => '</span>'
			)
		);
		
		
		$interioz_sidebars_with_commas = get_option('interioz_sidebars_with_commas');
		
		if ($interioz_sidebars_with_commas != "")
		{
			$sidebars = preg_split("/[\s]*[,][\s]*/", $interioz_sidebars_with_commas);
			
			foreach ($sidebars as $sidebar)
			{
				$sidebar_lowercase = strtolower($sidebar);
				$sidebar_id        = str_replace(" ", '_', $sidebar_lowercase); // Parameters: Old value, New value, String.
				
				register_sidebar(
					array(
						'id'            => $sidebar_id,
						'name'          => $sidebar,
						'description'   => esc_html__('Add widgets.', 'interioz'),
						'before_widget' => '<aside id="%1$s" class="widget %2$s">',
						'after_widget'  => '</aside>',
						'before_title'  => '<h3 class="widget-title"><span>',
						'after_title'   => '</span></h3>'
					)
				);
			}
		}
	}
	
	add_action('widgets_init', 'interioz_widgets_init');
