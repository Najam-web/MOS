<?php

	function interioz_child_scripts()
	{
		wp_enqueue_style('interioz-parent-style', get_template_directory_uri(). '/style.css');
	}
	
	add_action('wp_enqueue_scripts', 'interioz_child_scripts');


/* Custom Functions */