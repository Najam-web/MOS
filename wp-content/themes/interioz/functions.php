<?php


   //session function
   
   function start_wp_session() {
    if (!session_id()) {
        session_start();
    }
}
add_action('init', 'start_wp_session', 1);
   
   //session function ends
    
	function interioz_after_setup_theme()
	{
		load_theme_textdomain('interioz', get_template_directory() . '/languages');
		
		register_nav_menus(
			array(
				'interioz_theme_menu_location' => esc_html__('Theme Navigation Menu', 'interioz')
			)
		);
		
		add_theme_support('title-tag');
		add_theme_support('automatic-feed-links');
		add_theme_support('html5', array('comment-list', 'comment-form', 'search-form', 'gallery', 'caption'));
		add_theme_support('post-formats', array('image', 'gallery', 'audio', 'video', 'quote', 'link', 'chat', 'status', 'aside'));
		add_theme_support('post-thumbnails');
		add_theme_support('customize-selective-refresh-widgets');
		
		add_theme_support('woocommerce');
		add_theme_support('wc-product-gallery-lightbox');
		add_theme_support('wc-product-gallery-zoom');
		add_theme_support('wc-product-gallery-slider');
	}
	
	add_action('after_setup_theme', 'interioz_after_setup_theme');


/* ============================================================================================================================================= */


	function interioz_default_fonts($font = "")
	{
		if     ($font == 'text_logo')      { $font = 'Syncopate'; }
		elseif ($font == 'menu')           { $font = 'Jost'; }
		elseif ($font == 'widget_title')   { $font = 'FONT_LOCAL_TeXGyreAdventor'; }
		elseif ($font == 'h1')             { $font = 'Plus Jakarta Sans'; }
		elseif ($font == 'h2_h6')          { $font = 'Jost'; }
		elseif ($font == 'slider_title')   { $font = 'FONT_LOCAL_Now'; }
		elseif ($font == 'body')           { $font = 'Jost'; }
		elseif ($font == 'intro')          { $font = ""; }
		elseif ($font == 'link_box_title') { $font = 'FONT_LOCAL_Now'; }
		elseif ($font == 'buttons')        { $font = 'Jost'; }
		elseif ($font == 'tagline')        { $font = ""; }
		elseif ($font == 'top_bar')        { $font = 'Jost'; }
		elseif ($font == 'icon_box_title') { $font = ""; }
		
		return $font;
	}
	
	
	include_once(get_template_directory() . '/admin/html-attributes.php');
	include_once(get_template_directory() . '/admin/enqueue-styles-scripts.php');
	include_once(get_template_directory() . '/admin/enqueue-inline-style.php');
	include_once(get_template_directory() . '/admin/enqueue-inline-script.php');
	include_once(get_template_directory() . '/admin/image-sizes.php');
	include_once(get_template_directory() . '/admin/override-post-class.php');
	include_once(get_template_directory() . '/admin/override-post-gallery.php');


/* ============================================================================================================================================= */


	/*
		To override this walker in a child theme without modifying the comments template
		simply create your own interioz_theme_comments(), and that function will be used instead.
		
		Used as a callback by wp_list_comments() for displaying the comments.
	*/
	
	function interioz_theme_comments($comment, $args, $depth)
	{
		$GLOBALS['comment'] = $comment;
		
		switch ($comment->comment_type)
		{
			case 'pingback' :
			
			case 'trackback' :
			
				?>
					<li id="comment-<?php comment_ID(); ?>" <?php comment_class(); ?>>
						<p>
							<?php
								esc_html_e('Pingback:', 'interioz');
							?>
							<?php
								comment_author_link();
							?>
							<?php
								edit_comment_link(esc_html__('(Edit)', 'interioz'), '<span class="edit-link">', '</span>');
							?>
						</p>
				<?php
			
			break;
			
			default :
			
				global $post;
				
				?>
					<li id="li-comment-<?php comment_ID(); ?>" <?php comment_class(); ?>>
						<article id="comment-<?php comment_ID(); ?>" class="comment">
							<header class="comment-meta comment-author vcard">
								<?php
									echo get_avatar($comment, 150);
								?>
								<cite class="fn">
									<?php
										echo get_comment_author_link();
									?>
								</cite>
								<span class="comment-date">
									<?php
										echo get_comment_date();
									?>
									<?php
										esc_html_e('at', 'interioz');
									?>
									<?php
										echo get_comment_time();
									?>
									<?php
										edit_comment_link(esc_html__('Edit', 'interioz'), '<span class="comment-edit-link">', '</span>');
									?>
								</span>
							</header>
							
							<section class="comment-content comment">
								<?php
									if ('0' == $comment->comment_approved)
									{
										?>
											<p class="comment-awaiting-moderation">
												<?php
													esc_html_e('Your comment is awaiting moderation.', 'interioz');
												?>
											</p>
										<?php
									}
								?>
								<?php
									comment_text();
								?>
							</section>
							
							<div class="reply">
								<?php
									comment_reply_link(array_merge($args,
																   array('reply_text' => esc_html__('Reply', 'interioz'),
																		 'after'      => ' ' . '<span>' . esc_html__('&#8595;', 'interioz') . '</span>',
																		 'depth'      => $depth,
																		 'max_depth'  => $args['max_depth'])));
								?>
							</div>
						</article>
				<?php
			
			break;
		}
	}


/* ============================================================================================================================================= */


	function interioz_post_tags()
	{
		$tags = get_theme_mod('interioz_setting_tags', 'Yes');
		
		if ($tags != 'No')
		{
			if (get_the_tags() != "")
			{
				?>
					<div class="post-tags tagcloud">
						<?php
							the_tags("", ' ', "");
						?>
					</div> <!-- .post-tags .tagcloud -->
				<?php
			}
		}
	}


/* ============================================================================================================================================= */


	if (! function_exists('interioz_archive_layout'))
	{
		function interioz_archive_layout()
		{
			$layout = 'Regular';
			
			if (is_home() || is_tax('post_format'))
			{
				$layout = get_theme_mod('interioz_setting_layout_blog', 'Grid');
			}
			elseif (is_tax())
			{
				$layout = 'Other'; // Custom taxonomy archives.
			}
			elseif (is_category())
			{
				$layout = get_theme_mod('interioz_setting_layout_category', 'Grid');
			}
			elseif (is_tag())
			{
				$layout = get_theme_mod('interioz_setting_layout_tag', 'Grid');
			}
			elseif (is_author())
			{
				$layout = get_theme_mod('interioz_setting_layout_author', 'Grid');
			}
			elseif (is_date())
			{
				$layout = get_theme_mod('interioz_setting_layout_date', 'Grid');
			}
			elseif (is_search())
			{
				$layout = get_theme_mod('interioz_setting_layout_search', 'Grid');
			}
			elseif (is_archive())
			{
				$layout = 'Other'; // Other archives.
			}
			
			return $layout;
		}
	}


/* ============================================================================================================================================= */


	function interioz_1st_full_yes_no()
	{
		$first_full = 'No';
		
		if (isset($_GET['first_full']))
		{
			if ($_GET['first_full'] == 'yes')
			{
				$first_full = 'Yes';
			}
			else
			{
				$first_full = 'No';
			}
		}
		else
		{
			$layout = interioz_archive_layout();
			
			if (($layout == '1st Full + Grid') || ($layout == '1st Full + List'))
			{
				$first_full = 'Yes';
			}
		}
		
		return $first_full;
	}


/* ============================================================================================================================================= */


	function interioz_blog_grid_post_width()
	{
		$grid_post_width = get_theme_mod('interioz_setting_grid_post_width', '380');
		
		echo esc_attr($grid_post_width);
	}
	
	
	function interioz_blog_grid_type()
	{
		$grid_type = 'masonry';
		
		if (isset($_GET['grid_type']))
		{
			if ($_GET['grid_type'] == 'fitRows')
			{
				$grid_type = 'fitRows';
			}
			else
			{
				$grid_type = 'masonry';
			}
		}
		else
		{
			$grid_type = get_theme_mod('interioz_setting_grid_type', 'fitRows');
		}
		
		return esc_attr($grid_type);
	}


/* ============================================================================================================================================= */


	function interioz_wp_head__theme_directory_url()
	{
		// Used for local_font_url in customizer.
		
		if (is_customize_preview())
		{
			$theme_directory_url = get_template_directory_uri(); // http://www.example.com/wp-content/themes/interioz
			
			// Remove URL prefix http: OR https:
			
			$theme_directory_url__http  = strpos($theme_directory_url, 'http:');  // Check for http:
			$theme_directory_url__https = strpos($theme_directory_url, 'https:'); // Check for https:
			
			if ($theme_directory_url__http !== false)
			{
				$theme_directory_url = substr($theme_directory_url, 5); // Remove http:
			}
			elseif ($theme_directory_url__https !== false)
			{
				$theme_directory_url = substr($theme_directory_url, 6); // Remove https:
			}
			
			// end Remove URL prefix http: OR https:
			
			?>

				<meta id="interioz_theme_directory_url" name="interioz_theme_directory_url" content="<?php echo esc_url($theme_directory_url); ?>">

			<?php
		}
	}
	
	add_action('wp_head', 'interioz_wp_head__theme_directory_url');


/* ============================================================================================================================================= */


	/*
		This function filters the post content when viewing a post with the "chat" post format.  It formats the 
		content with structured HTML markup to make it easy for theme developers to style chat posts. The 
		advantage of this solution is that it allows for more than two speakers (like most solutions). You can 
		have 100s of speakers in your chat post, each with their own, unique classes for styling.
		
		@author David Chandra
		@link http://www.turtlepod.org
		@author Justin Tadlock
		@link http://justintadlock.com
		@copyright Copyright (c) 2012
		@license http://www.gnu.org/licenses/old-licenses/gpl-2.0.html
		@link http://justintadlock.com/archives/2012/08/21/post-formats-chat
		
		@global array $_post_format_chat_ids An array of IDs for the chat rows based on the author.
		@param string $content The content of the post.
		@return string $chat_output The formatted content of the post.
	*/
	
	function interioz_theme_post_format_chat_content( $content )
	{
		global $_post_format_chat_ids;
		
		/* If this is not a 'chat' post, return the content. */
		if ( !has_post_format( 'chat' ) )
		{
			return $content;
		}
		
		/* Set the global variable of speaker IDs to a new, empty array for this chat. */
		$_post_format_chat_ids = array();
		
		/* Allow the separator (separator for speaker/text) to be filtered. */
		$separator = apply_filters( 'my_post_format_chat_separator', ':' );
		
		/* Open the chat transcript div and give it a unique ID based on the post ID. */
		$chat_output = "\n\t\t\t" . '<div id="chat-transcript-' . esc_attr( get_the_ID() ) . '" class="chat-transcript">';
		
		/* Split the content to get individual chat rows. */
		$chat_rows = preg_split( "/(\r?\n)+|(<br\s*\/?>\s*)+/", $content );
		
		/* Loop through each row and format the output. */
		foreach ( $chat_rows as $chat_row )
		{
			/* If a speaker is found, create a new chat row with speaker and text. */
			if ( strpos( $chat_row, $separator ) )
			{
				/* Split the chat row into author/text. */
				$chat_row_split = explode( $separator, trim( $chat_row ), 2 );
				
				/* Get the chat author and strip tags. */
				$chat_author = strip_tags( trim( $chat_row_split[0] ) );
				
				/* Get the chat text. */
				$chat_text = trim( $chat_row_split[1] );
				
				/* Get the chat row ID (based on chat author) to give a specific class to each row for styling. */
				$speaker_id = interioz_theme_post_format_chat_row_id( $chat_author );
				
				/* Open the chat row. */
				$chat_output .= "\n\t\t\t\t" . '<div class="chat-row ' . sanitize_html_class( "chat-speaker-{$speaker_id}" ) . '">';
				
				/* Add the chat row author. */
				$chat_output .= "\n\t\t\t\t\t" . '<div class="chat-author ' . sanitize_html_class( strtolower( "chat-author-{$chat_author}" ) ) . ' vcard"><cite class="fn">' . apply_filters( 'my_post_format_chat_author', $chat_author, $speaker_id ) . '</cite>' . $separator . '</div>';
				
				/* Add the chat row text. */
				$chat_output .= "\n\t\t\t\t\t" . '<div class="chat-text"><p>' . str_replace( array( "\r", "\n", "\t" ), '', apply_filters( 'my_post_format_chat_text', $chat_text, $chat_author, $speaker_id ) ) . '</p></div>';
				
				/* Close the chat row. */
				$chat_output .= "\n\t\t\t\t" . '</div><!-- .chat-row -->';
			}
			/*
				If no author is found, assume this is a separate paragraph of text that belongs to the
				previous speaker and label it as such, but let's still create a new row.
			*/
			else
			{
				/* Make sure we have text. */
				if ( !empty( $chat_row ) )
				{
					/* Open the chat row. */
					$chat_output .= "\n\t\t\t\t" . '<div class="chat-row ' . sanitize_html_class( "chat-speaker-{$speaker_id}" ) . '">';
					
					/* Don't add a chat row author.  The label for the previous row should suffice. */
					
					/* Add the chat row text. */
					$chat_output .= "\n\t\t\t\t\t" . '<div class="chat-text"><p>' . str_replace( array( "\r", "\n", "\t" ), '', apply_filters( 'my_post_format_chat_text', $chat_row, $chat_author, $speaker_id ) ) . '</p></div>';
					
					/* Close the chat row. */
					$chat_output .= "\n\t\t\t</div><!-- .chat-row -->";
				}
			}
		}
		
		/* Close the chat transcript div. */
		$chat_output .= "\n\t\t\t</div><!-- .chat-transcript -->\n";
		
		/* Return the chat content and apply filters for developers. */
		return apply_filters( 'my_post_format_chat_content', $chat_output );
	}
	
	/*
		This function returns an ID based on the provided chat author name. It keeps these IDs in a global 
		array and makes sure we have a unique set of IDs.  The purpose of this function is to provide an "ID"
		that will be used in an HTML class for individual chat rows so they can be styled. So, speaker "John" 
		will always have the same class each time he speaks. And, speaker "Mary" will have a different class 
		from "John" but will have the same class each time she speaks.
		
		@author David Chandra
		@link http://www.turtlepod.org
		@author Justin Tadlock
		@link http://justintadlock.com
		@copyright Copyright (c) 2012
		@license http://www.gnu.org/licenses/old-licenses/gpl-2.0.html
		@link http://justintadlock.com/archives/2012/08/21/post-formats-chat
		
		@global array $_post_format_chat_ids An array of IDs for the chat rows based on the author.
		@param string $chat_author Author of the current chat row.
		@return int The ID for the chat row based on the author.
	*/
	
	function interioz_theme_post_format_chat_row_id( $chat_author )
	{
		global $_post_format_chat_ids;
		
		/* Let's sanitize the chat author to avoid craziness and differences like "John" and "john". */
		$chat_author = strtolower( strip_tags( $chat_author ) );
		
		/* Add the chat author to the array. */
		$_post_format_chat_ids[] = $chat_author;
		
		/* Make sure the array only holds unique values. */
		$_post_format_chat_ids = array_unique( $_post_format_chat_ids );
		
		/* Return the array key for the chat author and add "1" to avoid an ID of "0". */
		return absint( array_search( $chat_author, $_post_format_chat_ids ) ) + 1;
	}
	
	/* Filter the content of chat posts. */
	add_filter( 'the_content', 'interioz_theme_post_format_chat_content' );


/* ============================================================================================================================================= */


	function interioz_blog_page_link_html($url)
	{
		?>
			<div class="section-launch">
				<a class="button" href="<?php echo esc_url($url); ?>">
					<?php
						esc_html_e('See All Posts', 'interioz');
					?>
				</a> <!-- .button -->
			</div> <!-- .section-launch -->
		<?php
	}
	
	function interioz_blog_page_link()
	{
		$front_page_displays = get_option('show_on_front');
		
		if ($front_page_displays == 'posts')
		{
			$home_url = home_url('/');
			interioz_blog_page_link_html($home_url);
		}
		else
		{
			$blog_page_id = get_option('page_for_posts');
			
			if ($blog_page_id)
			{
				$blog_page_url = get_page_link($blog_page_id);
				interioz_blog_page_link_html($blog_page_url);
			}
		}
	}


/* ============================================================================================================================================= */


	function interioz__register_elementor_locations($elementor_theme_manager)
	{
		$elementor_theme_manager->register_location('header');
		$elementor_theme_manager->register_location('footer');
		$elementor_theme_manager->register_location('single');
		$elementor_theme_manager->register_location('archive');
	}
	
	add_action('elementor/theme/register_locations', 'interioz__register_elementor_locations');


/* ============================================================================================================================================= */


	if (is_admin())
	{
		include_once(get_template_directory() . '/admin/theme-options.php');
	}
	
	include_once(get_template_directory() . '/admin/admin--notice.php');
	include_once(get_template_directory() . '/admin/admin--help-tab.php');
	include_once(get_template_directory() . '/admin/admin--demo-import.php');
	include_once(get_template_directory() . '/admin/functions-core.php');
	include_once(get_template_directory() . '/admin/pre-get-posts.php');
	
	include_once(get_template_directory() . '/admin/functions-layout-regular.php');
	include_once(get_template_directory() . '/admin/functions-layout-grid.php');
	include_once(get_template_directory() . '/admin/functions-singular.php');
	include_once(get_template_directory() . '/admin/functions-portfolio.php');
	include_once(get_template_directory() . '/admin/functions-woocommerce.php');
	
	include_once(get_template_directory() . '/admin/widget_area-register.php');
	include_once(get_template_directory() . '/admin/widget_area-sidebar-archive.php');
	include_once(get_template_directory() . '/admin/widget_area-sidebar-singular.php');
	
	include_once(get_template_directory() . '/admin/content-none.php');
	include_once(get_template_directory() . '/admin/archive-title.php');
	include_once(get_template_directory() . '/admin/automatic-excerpt.php');
	include_once(get_template_directory() . '/admin/post-meta.php');
	include_once(get_template_directory() . '/admin/about-author.php');
	include_once(get_template_directory() . '/admin/navigation-archive.php');
	include_once(get_template_directory() . '/admin/navigation-single.php');
	include_once(get_template_directory() . '/admin/customizer-sections.php');
	include_once(get_template_directory() . '/admin/customizer-settings.php');

/* =====================================================
   FINAL: CLEAN PAGE 20746 (NO ELEMENTOR, NO THEME CSS)
===================================================== */

add_action('wp', function () {

    if (!is_page(20746)) return;

    // 🔴 Completely stop Elementor
    add_filter('elementor/frontend/should_enqueue', '__return_false');
    add_filter('elementor/frontend/should_load', '__return_false');

    remove_all_actions('elementor/frontend/after_enqueue_styles');
    remove_all_actions('elementor/frontend/before_enqueue_styles');
    remove_all_actions('elementor/frontend/after_enqueue_scripts');
    remove_all_actions('elementor/frontend/before_enqueue_scripts');
});


add_action('wp_enqueue_scripts', function () {

    if (!is_page(20746)) return;

    // 🔴 Remove Elementor + HFE + Gutenberg
    $styles = [
        'elementor-frontend',
        'elementor-common',
        'elementor-icons',
        'e-theme-ui-light',
        'e-theme-ui-dark',
        'hfe-widgets-style',
        'wp-block-library',

        // 🔴 Interioz theme main.css HANDLE
        'interioz-main',   // <-- CONFIRMED in Interioz theme
    ];

    foreach ($styles as $style) {
        wp_dequeue_style($style);
        wp_deregister_style($style);
		 // Interioz responsive CSS handle
    wp_dequeue_style('interioz-768');
    wp_deregister_style('interioz-768');
		
		// Interioz Bootstrap CSS handle
    wp_dequeue_style('interioz-bootstrap');
    wp_deregister_style('interioz-bootstrap');
    }

    $scripts = [
        'elementor-frontend',
        'elementor-pro-frontend',
        'elementor-waypoints',
        'hfe-frontend'
    ];

    foreach ($scripts as $script) {
        wp_dequeue_script($script);
        wp_deregister_script($script);
    }

}, 1000);


function create_service_cpt() {

    register_post_type('service',
        array(
            'labels' => array(
                'name' => __('Services'),
                'singular_name' => __('Service')
            ),
            'public' => true,
            'has_archive' => true,
            'rewrite' => array('slug' => 'service'),
            'supports' => array('title','editor','thumbnail')
        )
    );

}
add_action('init', 'create_service_cpt');
 
	


//27-05-2026
add_action('wp_head', function() {

    $current_url = $_SERVER['REQUEST_URI'];

    // ✅ Kitchen Page (Page 2)
    if (strpos($current_url, '/services/kitchen-interior-design-in-gurgaon/') !== false) {
        ?>
        <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "name": "Best Kitchen Interior Design in Gurgaon | Matter of Space",
  "url": "https://www.matterofspace.in/services/kitchen-interior-design-in-gurgaon/",
  "description": "Upgrade your home with the best kitchen interior design in Gurgaon. Get modular, modern & luxury kitchen solutions. Book a free consultation today.",
  "inLanguage": "en",
  "isPartOf": {
    "@type": "WebSite",
    "name": "Matter of Space",
    "url": "https://www.matterofspace.in/"
  }
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "name": "Kitchen Interior Design in Gurgaon",
  "description": "Get the best kitchen interior design in Gurgaon with modern, modular and luxury solutions by Matter of Space.",
  "provider": {
    "@type": "LocalBusiness",
    "name": "Matter of Space",
    "url": "https://www.matterofspace.in/",
    "logo": "https://www.matterofspace.in/wp-content/themes/interioz/newimages/MS-logo.webp"
  },
  "areaServed": {
    "@type": "Place",
    "name": "Gurgaon, Haryana"
  },
  "serviceType": "Kitchen Interior Design",
  "url": "https://www.matterofspace.in/services/kitchen-interior-design-in-gurgaon/"
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Home",
      "item": "https://www.matterofspace.in/"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Services",
      "item": "https://www.matterofspace.in/services/"
    },
    {
      "@type": "ListItem",
      "position": 3,
      "name": "Kitchen Interior Design in Gurgaon",
      "item": "https://www.matterofspace.in/services/kitchen-interior-design-in-gurgaon/"
    }
  ]
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What makes Matter of Space different from other modular kitchen designers in Gurgaon?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "The majority of modular kitchen designers build their work on a limited catalogue. But, we make customised designs, each design, each material selection and choice, every fitting, is made to fit the measurements and habits of your kitchen. A kitchen project is given the same seriousness and attention as a whole house project by one of the finest interior designers in Gurgaon."
      }
    },
    {
      "@type": "Question",
      "name": "How long does a modular kitchen project typically take?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "An average modular kitchen will require between 21 and 35 working days from design sign-off to handover. Shorter or more complicated kitchens, including structural alterations or combining appliances, can require 45 to 60 days. We have a dedicated schedule before the commencement of work and follow it."
      }
    },
    {
      "@type": "Question",
      "name": "What is the typical cost of a modular kitchen in Gurgaon?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "As per our recent experiences, we can surely say that the majority of the costs are associated with size, hardware & appliances of your modular kitchen. Still, you can expect between ₹2.5 to ₹3.5 lakhs. And if you go all in for your modular kitchen with high-grade material, Italian fittings & in-built appliances, it will cost you somewhere between ₹6 and ₹15 lakhs."
      }
    },
    {
      "@type": "Question",
      "name": "Can you work on kitchen-only projects, or do you only take whole-home interior projects?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "We work on kitchen-only projects regularly. Both are approached with the care and quality of artistry, whether it is a standalone kitchen remodelling or a new modular kitchen as part of a whole-home design."
        }
      },
      {
      "@type": "Question",
      "name": "Do you provide a warranty on the modular kitchen you install?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. We make a warranty on structural items of the kitchen, shutters, carcass, and hardware. Certain warranty conditions are transferred in writing during the project agreement before the commencement of work."
        }
      },
      {
      "@type": "Question",
      "name": "Do you handle appliance procurement as well?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "We can recommend appliance requirements and communicate with suppliers, although the appliance purchases are frequently done by the client himself. We also make sure that the design of the house is correct in terms of appliances, and thus, nothing comes as a surprise when installing."
      }
    }
  ]
}
</script>

        <?php
    }

    // ✅ Residential Page
    elseif (strpos($current_url, '/services/residential-interior-design-in-gurgaon/') !== false) {
        ?>
        <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "name": "Best Residential Interior Design in Gurgaon | Matter of Space",
  "url": "https://www.matterofspace.in/services/residential-interior-design-in-gurgaon/",
  "description": "Transform your home with the best residential interior design in Gurgaon. Stylish, modern & luxury home interiors tailored to your lifestyle. Call now.",
  "inLanguage": "en",
  "isPartOf": {
    "@type": "WebSite",
    "name": "Matter of Space",
    "url": "https://www.matterofspace.in/"
  }
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "name": "Residential Interior Design in Gurgaon",
  "description": "Transform your home with the best residential interior design in Gurgaon. Stylish, modern & luxury home interiors tailored to your lifestyle. Call now.",
  "provider": {
    "@type": "LocalBusiness",
    "name": "Matter of Space",
    "url": "https://www.matterofspace.in/",
    "logo": "https://www.matterofspace.in/wp-content/themes/interioz/newimages/MS-logo.webp"
  },
  "areaServed": {
    "@type": "Place",
    "name": "Gurgaon, Haryana"
  },
  "serviceType": "Residential Interior Design",
  "url": "https://www.matterofspace.in/services/residential-interior-design-in-gurgaon/"
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Home",
      "item": "https://www.matterofspace.in/"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Services",
      "item": "https://www.matterofspace.in/services/"
    },
    {
      "@type": "ListItem",
      "position": 3,
      "name": "Residential Interior Design in Gurgaon",
      "item": "https://www.matterofspace.in/services/residential-interior-design-in-gurgaon/"
    }
  ]
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What makes Matter of Space different from other interior designers in Gurgaon?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Most studios separate design from execution. We don’t. The same team that designs your space manages its delivery, which means the design intent is never lost in translation. We also work with fixed budgets and milestone-based timelines agreed at the start, so there are no last-minute surprises."
      }
    },
    {
      "@type": "Question",
      "name": "Do you work on apartments as well as independent houses?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Absolutely. We work across all residential typologies, studio apartments, builder flats, penthouses, independent floors, and bungalows. The scale of the project changes; the standard of care we bring to it doesn’t."
      }
    },
    {
      "@type": "Question",
      "name": "How long does a typical residential interior project take?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "A compact apartment of 1,000-1,500 sq ft typically takes 10-14 weeks from design sign-off to handover. Larger homes of 3,000+ sq ft generally require 18-28 weeks depending on custom elements and structural changes. We provide a detailed milestone plan before execution begins, and we stick to it."
      }
    },
    {
      "@type": "Question",
      "name": "What is your approach to working with a client’s budget?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "We treat your budget as a fixed constraint, not a starting point for negotiation. During the design phase, every material, furniture piece, and finish is costed against your confirmed budget. Substitutions are offered before decisions are made, never after the fact. Transparent cost tracking is shared throughout the project."
        }
      },
      {
      "@type": "Question",
      "name": "Can I see what my home will look like before work begins?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. Every project includes full 3D visualisations of all key areas before execution starts. You will walk through your future home digitally, review every finish, and have the opportunity to refine it before a single nail is driven."
        }
      },
      {
      "@type": "Question",
      "name": "Do you offer services beyond Gurgaon?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "While we are based in Gurgaon and do most of our residential work across the Delhi NCR — Gurgaon, South Delhi, Noida, Faridabad, we do select projects in other cities for the right brief. Please reach out and we will be happy to discuss."
      }
    }
  ]
}
</script>

        <?php
    }

    // ✅ Commercial Page
    elseif (strpos($current_url, '/services/commercial-interior-design-in-gurgaon/') !== false) {
        ?>
        <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "name": "Best Commercial Interior Design in Gurgaon | Matter of Space",
  "url": "https://www.matterofspace.in/services/commercial-interior-design-in-gurgaon/",
  "description": "Looking for the best commercial interior design in Gurgaon? We design commercial, retail & workspaces that boost productivity. Get a free quote today.",
  "inLanguage": "en",
  "isPartOf": {
    "@type": "WebSite",
    "name": "Matter of Space",
    "url": "https://www.matterofspace.in/"
  }
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "name": "Commercial Interior Design in Gurgaon",
  "description": "Looking for the best commercial interior design in Gurgaon? We design commercial, retail & workspaces that boost productivity. Get a free quote today.",
  "provider": {
    "@type": "LocalBusiness",
    "name": "Matter of Space",
    "url": "https://www.matterofspace.in/",
    "logo": "https://www.matterofspace.in/wp-content/themes/interioz/newimages/MS-logo.webp"
  },
  "areaServed": {
    "@type": "Place",
    "name": "Gurgaon, Haryana"
  },
  "serviceType": "Commercial Interior Design",
  "url": "https://www.matterofspace.in/services/commercial-interior-design-in-gurgaon/"
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Home",
      "item": "https://www.matterofspace.in/"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Services",
      "item": "https://www.matterofspace.in/services/"
    },
    {
      "@type": "ListItem",
      "position": 3,
      "name": "Commercial Interior Design in Gurgaon",
      "item": "https://www.matterofspace.in/services/commercial-interior-design-in-gurgaon/"
    }
  ]
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What types of commercial spaces do you design?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Our commercial types are very broad: Corporate offices, co-working spaces, retail stores, restaurants and cafes, hotels, salons, wellness studios, clinics, educational spaces and showrooms. In case it is a workplace area we have probably designed something similar and would be glad to talk with you regarding your special needs."
      }
    },
    {
      "@type": "Question",
      "name": "How is Matter of Space different from other interior design firms in Gurgaon?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "In the majority of design companies, they give you an idea and back off. We remain engaged throughout the initial discussion to final handover. We run our team through creative design thinking alongside organized project management, which means that you have a space that does not only appear spectacular, it is also delivered in a way that is not as chaotic as the large interior projects."
      }
    },
    {
      "@type": "Question",
      "name": "Do you offer 3D visualisations before execution begins?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, always. We never proceed to execution without detailed 3D renderings and your complete approval. This would make sure that you get what you invest in and no one is thrown in, it is not compromising."
      }
    },
    {
      "@type": "Question",
      "name": "How long does a typical commercial interior project take?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Timelines depend on the scale, complexity, and scope of work. A boutique office fit-out might take 3-5 weeks. A full-floor corporate redesign could run 8–14 weeks. We establish a realistic schedule in the short term and we keep it strict within the short term since we are aware that your business can not be held eternally."
        }
      },
      {
      "@type": "Question",
      "name": "Do you manage vendors, contractors, and procurement on our behalf?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. On our turnkey offer, you are only required to deal with just one person: a designer, civil work, fabrication, electricals, furniture, and installation. It is in charge of the whole ecosystem where you can concentrate on your business."
        }
      },
      {
      "@type": "Question",
      "name": "Can you redesign an existing commercial space without a full overhaul?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Absolutely. We are constantly involved in partial redesigns, rebranding a current office, redesigning a retail floor, or updating portions of a larger space. We will evaluate what to keep and what will be changed to attain the outcome that you desire."
      }
    }
  ]
}
</script>

        <?php
    }

    // ✅ Luxury Page
    elseif (strpos($current_url, '/services/luxury-interior-designer-in-gurgaon/') !== false) {
        ?>
        <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "name": "Best Luxury Interior Design in Gurgaon | Matter of Space",
  "url": "https://www.matterofspace.in/services/luxury-interior-designer-in-gurgaon/",
  "description": "Experience premium living with the best luxury interior design in Gurgaon. High-end designs, bespoke interiors & elegant finishes. Book consultation.",
  "inLanguage": "en",
  "isPartOf": {
    "@type": "WebSite",
    "name": "Matter of Space",
    "url": "https://www.matterofspace.in/"
  }
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "name": "Luxury Interior Design in Gurgaon",
  "description": "Experience premium living with the best luxury interior design in Gurgaon. High-end designs, bespoke interiors & elegant finishes. Book consultation.",
  "provider": {
    "@type": "LocalBusiness",
    "name": "Matter of Space",
    "url": "https://www.matterofspace.in/",
    "logo": "https://www.matterofspace.in/wp-content/themes/interioz/newimages/MS-logo.webp"
  },
  "areaServed": {
    "@type": "Place",
    "name": "Gurgaon, Haryana"
  },
  "serviceType": "Luxury Interior Design",
  "url": "https://www.matterofspace.in/services/luxury-interior-designer-in-gurgaon/"
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Home",
      "item": "https://www.matterofspace.in/"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Services",
      "item": "https://www.matterofspace.in/services/"
    },
    {
      "@type": "ListItem",
      "position": 3,
      "name": "Luxury Interior Design in Gurgaon",
      "item": "https://www.matterofspace.in/services/luxury-interior-designer-in-gurgaon/"
    }
  ]
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "How to choose an interior designer in Gurgaon?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Avoid untested portfolios, black box operations and localization. Matter of Space prevails in this aspect as it has 10+ years and 500+ projects to its credit."
      }
    },
    {
      "@type": "Question",
      "name": "Why pick the best interior designer in Gurgaon?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "The best interior designer in Gurgaon guarantees prompt delivery, budgetary considerations and inspiring spaces. In Matter of Space, we are always willing to provide the trending luxury under the in-house fabrication."
      }
    },
    {
      "@type": "Question",
      "name": "What sets top interior designers in Gurgaon apart?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Customer inclusion, high-quality materials, and creative combinations of modern and traditional details are the priorities of the leading interior designers in Gurgaon to achieve longevity."
      }
    },
    {
      "@type": "Question",
      "name": "What is the difference between “Design-Only” and “Turnkey” services?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "The major percentage of the luxury interior designers in Gurgaon are attracted to Turnkey Services which is a hustle free, end to end experience.
Design-Only: The layouts of the architect, 3D visualisation, and technical drawing are supplied by the designer. You manage your own contractors. Fees range from ₹250 to ₹600 per sq. ft.
Turnkey: The company results in the whole, architecture, material sourcing, civil work, custom furniture production and final styling. This is to make sure that the 3D concept correctly corresponds to the physical outcome."
        }
      },
      {
      "@type": "Question",
      "name": "How do I verify if a “luxury” designer is actually high-end?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Experts in the industry recommend reviewing something beyond a pretty portfolio and verifying the presence of the following indicators of a leading firm:
In-house Manufacturing: At Matter of Space, we have a 9000 sq. ft. fabrication unit of our own so that we can have unique high quality finishes on our furniture.
Site Visits: You should request to visit a project being constructed as a check on the finishes, accuracy of the joints, polishing of the stone, and neatness of the site.
Transparency: Elite designers offer a breakdown of costs (labour, materials, designer fees) and not a lump-sum offer without particulars."
        }
      },
      {
      "@type": "Question",
      "name": "Which design trends are currently dominating the Gurgaon luxury market?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "As of 2026-2027 the trends in luxury interior are shifted in favour of:
Quiet Luxury: Quiet luxury isn’t about flashy decor items, it’s about natural colours, textures (stone, wood) & customised furniture.
Invisible Tech: You can also go for motorised blinds or automated climate control or multi-zone sound systems.
Biophilic Design: Indoor plantations and natural lighting can be used to provide interiors with wellness havens."
      }
    }
  ]
}
</script>

        <?php
    }

    // ✅ Office Page
    elseif (strpos($current_url, '/services/office-interior-designer-in-gurgaon/') !== false) {
        ?>
       <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "name": "Best Office Interior Designer in Gurgaon | Matter of Space",
  "url": "https://www.matterofspace.in/services/office-interior-designer-in-gurgaon/",
  "description": "Upgrade your space with the best office interior designer in Gurgaon. Modern, functional & premium office designs. Book a free consultation today.",
  "inLanguage": "en",
  "isPartOf": {
    "@type": "WebSite",
    "name": "Matter of Space",
    "url": "https://www.matterofspace.in/"
  }
}
</script>


<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "name": "Office Interior Design in Gurgaon",
  "description": "Upgrade your space with the best office interior designer in Gurgaon. Modern, functional & premium office designs. Book a free consultation today.",
  "provider": {
    "@type": "LocalBusiness",
    "name": "Matter of Space",
    "url": "https://www.matterofspace.in/",
    "logo": "https://www.matterofspace.in/wp-content/themes/interioz/newimages/MS-logo.webp"
  },
  "areaServed": {
    "@type": "Place",
    "name": "Gurgaon, Haryana"
  },
  "serviceType": "Office Interior Design",
  "url": "https://www.matterofspace.in/services/office-interior-designer-in-gurgaon/"
}
</script>


<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Home",
      "item": "https://www.matterofspace.in/"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Services",
      "item": "https://www.matterofspace.in/services/"
    },
    {
      "@type": "ListItem",
      "position": 3,
      "name": "Office Interior Design in Gurgaon",
      "item": "https://www.matterofspace.in/services/office-interior-designer-in-gurgaon/"
    }
  ]
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "How long does a complete office interior project take?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "The difference will depend on the scale and type, although a typical mid-size office fit-out project will require 45-90 days after a final design has been approved."
      }
    },
    {
      "@type": "Question",
      "name": "Do you handle both design and execution?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. Matter of Space offers all-round turnkey services. The design, material acquisition, the civil work and finely finishes are under our charge to allow you to remain centered on the business."
      }
    },
    {
      "@type": "Question",
      "name": "Can you design around specific wellness and ergonomic requirements?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Absolutely. Our office interior experts strive to deliver a corporate design that blends the well-being of your employees through ergonomic furniture, natural lighting, biophilic designs and acoustic management."
      }
    }
  ]
}
</script>


        <?php
    }

    // ✅ 2BHK Page
    elseif (strpos($current_url, '/services/2bhk-interior-design-in-gurgaon/') !== false) {
        ?>
       <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "name": "Best 2BHK Interior Design in Gurgaon | Matter of Space",
  "url": "https://www.matterofspace.in/services/2bhk-interior-design-in-gurgaon/",
  "description": "Get the best 2BHK interior design in Gurgaon with modern, space-saving & stylish solutions. Transform your home today. Book free consultation.",
  "inLanguage": "en",
  "isPartOf": {
    "@type": "WebSite",
    "name": "Matter of Space",
    "url": "https://www.matterofspace.in/"
  }
}
</script>


<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "name": "2BHK Interior Design in Gurgaon",
  "description": "Get the best 2BHK interior design in Gurgaon with modern, space-saving & stylish solutions. Transform your home today. Book free consultation.",
  "provider": {
    "@type": "LocalBusiness",
    "name": "Matter of Space",
    "url": "https://www.matterofspace.in/",
    "logo": "https://www.matterofspace.in/wp-content/themes/interioz/newimages/MS-logo.webp"
  },
  "areaServed": {
    "@type": "Place",
    "name": "Gurgaon, Haryana"
  },
  "serviceType": "2BHK Interior Design",
  "url": "https://www.matterofspace.in/services/2bhk-interior-design-in-gurgaon/"
}
</script>


<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Home",
      "item": "https://www.matterofspace.in/"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Services",
      "item": "https://www.matterofspace.in/services/"
    },
    {
      "@type": "ListItem",
      "position": 3,
      "name": "2 BHK Interior Design in Gurgaon",
      "item": "https://www.matterofspace.in/services/2bhk-interior-design-in-gurgaon/"
    }
  ]
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "How much does a 2BHK interior design cost in Gurgaon in 2025?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "The candid truth: it is dependent on size and completion and not necessarily on square footage. A 2BHK
turnkey project of 900-1,200 sq ft (in Gurgaon) would cost an average of ₹6 lakh to ₹14 lakh and come
with the:
Modular kitchen
Wardrobes
TV unit
False ceiling
Lighting design
Paint, and civil work
Premium finishes, imported hardware, or smart house integration may cost higher."
      }
    },
    {
      "@type": "Question",
      "name": "What does a 2BHK turnkey interior package from Matter of Space include?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Our turnkey packages are genuinely end-to-end. They include:
Site survey
3D design and walkthroughs
Full material sourcing
Modular kitchen design and fabrication
Wardrobe and storage units
TV unit and living room furniture
False ceiling design
Complete lighting plan
Painting (primer, putty, finish coats)
Electrical modifications
On-site supervision
A post-handover snag resolution period.
There are no hidden charges once scope is locked."
      }
    },
    {
      "@type": "Question",
      "name": "Can I see a completed 2BHK project before I decide?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, and we encourage it. We can also visit a recently developed and completed 2BHK project in Gurgaon depending on availability, in order to have the experience of quality of materials and workmanship first. Or, our fabrication and studio unit has material samples and fabrication swatches and a portfolio walk through, to your liking."
      }
    },
    {
      "@type": "Question",
      "name": "Will I be involved in design decisions, or does the team take over?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Every decision at Matter of Space goes through you first. We do not believe in back box designing and coming up with a complete idea. We work as a team and you would participate in the approval of ideas, choice of materials, furnishings design, selection of lighting and other decisions that might be required during the course of the project. The thing that we are removing off your plate is the execution stress: the vendor follow-ups, quality inspections and site coordination."
        }
      },
      {
      "@type": "Question",
      "name": "Do you offer a design-only consultation if I want to manage execution myself?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. Our Design Consultancy service is available independently of execution. Site visit, full design brief, 3D renders, single material specification sheet, and vendor recommendations will be provided, leaving you with everything you need to perform with contractors of your preference. A typical 2BHK begins at ₹50,000 as consultation pricing. Request a scope specific quote with us."
        }
      },
      {
      "@type": "Question",
      "name": "Do you handle 2BHK interior projects in older apartments or only new builds?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Both. Actually, it is not a bad thing to do a lot of renovation projects in Gurgaon, DLF Colony builder floors, older Palam Vihar apartments, and resale flats of sectors 57, 56, 47, and 43. The scopes of renovation differ beyond the scope of new buildings (due to uncertain conditions that exist on the site beforehand), thus we will never quote without making a site survey."
      }
    }
  ]
}
</script>

        <?php
    }

    // ✅ 3BHK Page
    elseif (strpos($current_url, '/services/3-bhk-interior-design-in-gurgaon/') !== false) {
        ?>
        <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "name": "Best 3BHK Interior Design in Gurgaon | Matter of Space",
  "url": "https://www.matterofspace.in/services/3-bhk-interior-design-in-gurgaon/",
  "description": "Transform your 3BHK with the best interior design in Gurgaon. Premium, modern & customized home interiors. Book your free consultation now.",
  "inLanguage": "en",
  "isPartOf": {
    "@type": "WebSite",
    "name": "Matter of Space",
    "url": "https://www.matterofspace.in/"
  }
}
</script>


<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "name": "3BHK Interior Design in Gurgaon",
  "description": "Transform your 3BHK with the best interior design in Gurgaon. Premium, modern & customized home interiors. Book your free consultation now.",
  "provider": {
    "@type": "LocalBusiness",
    "name": "Matter of Space",
    "url": "https://www.matterofspace.in/",
    "logo": "https://www.matterofspace.in/wp-content/themes/interioz/newimages/MS-logo.webp"
  },
  "areaServed": {
    "@type": "Place",
    "name": "Gurgaon, Haryana"
  },
  "serviceType": "3BHK Interior Design",
  "url": "https://www.matterofspace.in/services/3-bhk-interior-design-in-gurgaon/"
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Home",
      "item": "https://www.matterofspace.in/"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Services",
      "item": "https://www.matterofspace.in/services/"
    },
    {
      "@type": "ListItem",
      "position": 3,
      "name": "3 BHK Interior Design in Gurgaon",
      "item": "https://www.matterofspace.in/services/3-bhk-interior-design-in-gurgaon/"
    }
  ]
}
</script>



<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "How much does a complete 3 BHK interior design cost in Gurgaon in 2025?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "A 3 BHK, 1,200-1,800 sq. ft., in Gurgaon will cost about ₹12 lakhs to ₹22 lakhs in complete turnkey
interior depending upon the scale, material used and customization given."
      }
    },
    {
      "@type": "Question",
      "name": "How long does a full 3 BHK interior project take in Gurgaon?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "An average 3 BHK project based on the design sign-off and handover will last the following time range:
55-80 working days depending on the civil work complexity and scope."
      }
    },
    {
      "@type": "Question",
      "name": "What is included in Matter of Space’s 3 BHK interior design service?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Our service covers:
Concept design
Detailed floor plans
3D visualisations
Material and finish selection
Modular kitchen and wardrobe design
False ceilings
Lighting design
Civil coordination
Procurement
On-site execution
Final quality walkthrough"
      }
    },
    {
      "@type": "Question",
      "name": "Can I see my home in 3D before execution starts?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Absolutely. We render 3D, life-like views of the rooms in three dimensions, even prior to ordering of
materials or starting the construction process. You approve the design visually. Once you are satisfied,
we move to execution."
        }
      },
      {
      "@type": "Question",
      "name": "Do you also handle civil and renovation work, or only furniture and décor?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "We handle the full scope, including
Flooring
Tiling
Civil modifications (where society rules permit)
Electrical work
False ceilings
Painting
All carpentry
If you only need specific rooms done or want design consultancy without full execution, we offer those as separate services."
        }
      },
      {
      "@type": "Question",
      "name": "How do I start my 3BHK interior design planning?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "You must research & consult an interior designer in Gurgaon first. With Matter of Space, your first consultation is completely free. We visit your site, understand your brief, and share a ballpark estimate before you commit to anything."
      }
    }
  ]
}
</script>

        <?php
    }

});
 