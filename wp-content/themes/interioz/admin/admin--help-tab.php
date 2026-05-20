<?php

	function interioz__admin_head__add_help_tab_content()
	{
		$content  = '<div class="interioz-admin-help-tab">';
		$content .= 	'<h3>' . esc_html__('Interioz Theme by Pixelwars', 'interioz') . '</h3>';
		
		$content .= 	'<h4>' . esc_html__('Need Help?', 'interioz') . '</h4>';
		
		$content .= 	'<ul>';
		$content .= 		'<li><a target="_blank" href="https://docs.pixelwars.org/interioz.php">' . esc_html__('Documentation', 'interioz') . '</a></li>';
		
		$content .= 		'<li><a target="_blank" href="https://www.pixelwars.org/forums/">' . esc_html__('Get Support', 'interioz') . '</a></li>';
		
		$content .= 		'<li><a target="_blank" href="https://themeforest.net/user/pixelwars/portfolio">' . esc_html__('Changelog', 'interioz') . '</a></li>';
		$content .= 	'</ul>';
		
		$content .= 	'<h4>' . esc_html__('Follow Us', 'interioz') . '</h4>';
		
		$content .= 	'<div class="interioz-admin-help-tab--social-media-links">';
		$content .= 		'<p>';
		$content .= 			'<a target="_blank" href="https://www.facebook.com/pixelwarsdesign"><span class="dashicons dashicons-facebook-alt"></span></a>';
		
		$content .= 			'<a target="_blank" href="https://twitter.com/pixelwarsdesign"><span class="dashicons dashicons-twitter"></span></a>';
		
		$content .= 			'<a target="_blank" href="https://www.instagram.com/pixelwarsdesign/"><span class="dashicons dashicons-instagram"></span></a>';
		
		$content .= 			'<a target="_blank" href="https://www.youtube.com/c/pixelwarsdesign"><span class="dashicons dashicons-youtube"></span></a>';
		$content .= 		'</p>';
		$content .= 	'</div>';
		$content .= '</div>';
		
		return $content;
	}
	
	
	function interioz__admin_head__add_help_tab()
	{
		$screen = get_current_screen();
		
		$screen->add_help_tab(
			array(
				'id'       => 'interioz__help_tab',
				'title'    => esc_html__('Theme Help', 'interioz'),
				'content'  => interioz__admin_head__add_help_tab_content(),
				'priority' => 1,
			)
		);
	}
	
	add_action('admin_head', 'interioz__admin_head__add_help_tab');
