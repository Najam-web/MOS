<?php

	function pixelwars_core_meta_box__title_visibility($post)
	{
		wp_nonce_field(
			'pixelwars_core_meta_box__title_visibility',
			'pixelwars_core_meta_box_nonce__title_visibility'
		);
		
		$current_screen = get_current_screen();
		
		?>
			<div class="admin-inside-box pixelwars-core--meta-box">
				<?php
					if ($current_screen->id === 'page')
					{
						?>
							<p>
								<?php
									$title_visibility = get_post_meta(get_the_ID(), 'pixelwars_core_title_visibility', true);
								?>
								<label for="pixelwars_core_title_visibility">
									<input type="checkbox" id="pixelwars_core_title_visibility" name="pixelwars_core_title_visibility" <?php if ($title_visibility) { echo 'checked="checked"'; } ?>>
									
									<?php esc_html_e('Hide Title', 'pixelwars-core'); ?>
								</label>
							</p>
						<?php
					}
				?>
				
				<p>
					<label for="pixelwars_core__hide_footer"><?php esc_html_e('Hide Footer', 'pixelwars-core'); ?></label>
					<?php
						$hide_footer = get_post_meta(get_the_ID(), 'pixelwars_core__hide_footer', true);
					?>
					
					<select id="pixelwars_core__hide_footer" name="pixelwars_core__hide_footer">
						<option <?php if ($hide_footer == 'no')  { echo 'selected="selected"'; } ?> value="no"><?php  esc_html_e('No',  'pixelwars-core'); ?></option>
						<option <?php if ($hide_footer == 'yes') { echo 'selected="selected"'; } ?> value="yes"><?php esc_html_e('Yes', 'pixelwars-core'); ?></option>
					</select>
					
					<span class="howto">
						<?php
							esc_html_e('Hide site footer for this page.', 'pixelwars-core');
						?>
					</span>
				</p>
				
				<p>
					<label for="pixelwars_core_select_page_sidebar"><?php esc_html_e('Sidebar', 'pixelwars-core'); ?></label>
					<br>
					<?php
						$select_page_sidebar = get_post_meta(get_the_ID(), 'pixelwars_core_select_page_sidebar', true);
					?>
					<select id="pixelwars_core_select_page_sidebar" name="pixelwars_core_select_page_sidebar">
						<?php
							$current_screen = get_current_screen();
							
							if (($current_screen->id === 'post') || ($current_screen->id === 'portfolio') || ($current_screen->id === 'lp_course'))
							{
								?>
									<option <?php if ($select_page_sidebar == 'inherit') { echo 'selected="selected"'; } ?> value="inherit"><?php esc_html_e('Inherit from Customizer', 'pixelwars-core'); ?></option>
								<?php
							}
						?>
						<option <?php if ($select_page_sidebar == 'No Sidebar')                                { echo 'selected="selected"'; } ?> value="No Sidebar"><?php                                esc_html_e('No Sidebar',        'pixelwars-core'); ?></option>
						<option <?php if ($select_page_sidebar == 'pixelwars_core_sidebar__blog_sidebar')      { echo 'selected="selected"'; } ?> value="pixelwars_core_sidebar__blog_sidebar"><?php      esc_html_e('Blog Sidebar',      'pixelwars-core'); ?></option>
						<option <?php if ($select_page_sidebar == 'pixelwars_core_sidebar__post_sidebar')      { echo 'selected="selected"'; } ?> value="pixelwars_core_sidebar__post_sidebar"><?php      esc_html_e('Post Sidebar',      'pixelwars-core'); ?></option>
						<option <?php if ($select_page_sidebar == 'pixelwars_core_sidebar__page_sidebar')      { echo 'selected="selected"'; } ?> value="pixelwars_core_sidebar__page_sidebar"><?php      esc_html_e('Page Sidebar',      'pixelwars-core'); ?></option>
						<option <?php if ($select_page_sidebar == 'pixelwars_core_sidebar__portfolio_sidebar') { echo 'selected="selected"'; } ?> value="pixelwars_core_sidebar__portfolio_sidebar"><?php esc_html_e('Portfolio Sidebar', 'pixelwars-core'); ?></option>
						<option <?php if ($select_page_sidebar == 'pixelwars_core_sidebar__shop_sidebar')      { echo 'selected="selected"'; } ?> value="pixelwars_core_sidebar__shop_sidebar"><?php      esc_html_e('Shop Sidebar',      'pixelwars-core'); ?></option>
						<option <?php if ($select_page_sidebar == 'pixelwars_core_sidebar__course_sidebar')    { echo 'selected="selected"'; } ?> value="pixelwars_core_sidebar__course_sidebar"><?php    esc_html_e('Course Sidebar',    'pixelwars-core'); ?></option>
						<?php
							$pixelwars_core_sidebars_with_commas = get_option('pixelwars_core_sidebars_with_commas');
							
							if ($pixelwars_core_sidebars_with_commas != "")
							{
								$sidebars = preg_split("/[\s]*[,][\s]*/", $pixelwars_core_sidebars_with_commas);
								
								foreach ($sidebars as $sidebar)
								{
									$sidebar_lowercase = strtolower($sidebar);
									$sidebar_id        = str_replace(" ", '_', $sidebar_lowercase); // Parameters: Old value, New value, String.
									
									$selected = "";
									
									if ($select_page_sidebar == $sidebar_id)
									{
										$selected = 'selected="selected"';
									}
									
									echo '<option ' . $selected . ' value="' . esc_attr($sidebar_id) . '">' . esc_html($sidebar) . '</option>';
								}
							}
						?>
					</select>
					
					<span class="howto">
						<?php
							if ($current_screen->id === 'post')
							{
								esc_html_e('Inherit from Customizer: Appearance > Customize > Sidebar > Post Sidebar.', 'pixelwars-core');
								echo '<br>';
							}
							elseif ($current_screen->id === 'portfolio')
							{
								esc_html_e('Inherit from Customizer: Appearance > Customize > Sidebar > Portfolio Post Sidebar.', 'pixelwars-core');
								echo '<br>';
							}
							elseif ($current_screen->id === 'lp_course')
							{
								esc_html_e('Inherit from Customizer: Appearance > Customize > Sidebar > Course Sidebar.', 'pixelwars-core');
								echo '<br>';
							}
							
							esc_html_e('- Sidebar is a widget area. You can find all available sidebars in your Widgets page under Appearance menu and Widgets section in Customizer.', 'pixelwars-core');
							echo '<br>';
							
							esc_html_e('- Also you can create new sidebars from Appearance > Theme Options > Widget Areas.', 'pixelwars-core');
						?>
					</span>
				</p>
			</div>
		<?php
	}
	
	
	function pixelwars_core_save_meta_box__title_visibility($post_id)
	{
		if (! isset($_POST['pixelwars_core_meta_box_nonce__title_visibility']))
		{
			return $post_id;
		}
		
		$nonce = $_POST['pixelwars_core_meta_box_nonce__title_visibility'];
		
		if (! wp_verify_nonce($nonce, 'pixelwars_core_meta_box__title_visibility'))
        {
			return $post_id;
		}
		
		if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE)
        {
			return $post_id;
		}
		
		if ('page' == $_POST['post_type'])
		{
			if (! current_user_can('edit_page', $post_id))
			{
				return $post_id;
			}
		}
		else
		{
			if (! current_user_can('edit_post', $post_id))
			{
				return $post_id;
			}
		}
		
		if ($current_screen->id === 'page')
		{
			update_post_meta($post_id, 'pixelwars_core_title_visibility', $_POST['pixelwars_core_title_visibility']);
		}
		
		update_post_meta($post_id, 'pixelwars_core__hide_footer',        $_POST['pixelwars_core__hide_footer']);
		update_post_meta($post_id, 'pixelwars_core_select_page_sidebar', $_POST['pixelwars_core_select_page_sidebar']);
	}
	
	add_action('save_post', 'pixelwars_core_save_meta_box__title_visibility');
	
	
	function pixelwars_core_add_meta_boxes__title_visibility()
	{
		$post_types = get_post_types();
		unset($post_types['attachment']);
		
		add_meta_box(
			'pixelwars_core_add_meta_box__title_visibility',
			esc_html__('Theme Parts', 'pixelwars-core'),
			'pixelwars_core_meta_box__title_visibility',
			$post_types,
			'side',
			'high'
		);
	}
	
	add_action('add_meta_boxes', 'pixelwars_core_add_meta_boxes__title_visibility');


/* ============================================================================================================================================= */
/* ============================================================================================================================================= */


	function pixelwars_core__get_page_id()
	{
		$page_id = "";
		
		if (is_home()) // Blog page.
		{
			$page_id = get_option('page_for_posts'); // Reading Settings > Posts page.
		}
		elseif (is_post_type_archive('product') || is_tax('product_cat') || is_singular('product')) // WooCommerce plugin pages. (shop page, product category page, product page)
		{
			$page_id = get_option('woocommerce_shop_page_id');
		}
		elseif (is_singular())
		{
			$page_id = get_the_ID(); // Pages, Posts, Custom Post Types.
		}
		
		return $page_id;
	}


/* ============================================================================================================================================= */


	function pixelwars_core_title_visibility()
	{
		$title_visibility = get_post_meta(get_the_ID(), 'pixelwars_core_title_visibility', true);
		
		if ($title_visibility)
		{
			echo 'style="display: none;"';
		}
	}


/* ============================================================================================================================================= */


	function pixelwars_core__get_hide_footer()
	{
		$page_id     = pixelwars_core__get_page_id();
		$hide_footer = get_post_meta($page_id, 'pixelwars_core__hide_footer', true);
		
		return $hide_footer;
	}
	
	
	function pixelwars_core__wp_head__hide_footer()
	{
		$hide_footer = pixelwars_core__get_hide_footer();
		
		if ($hide_footer == 'yes')
		{
			?>

				<style>
					.site-footer {
						display: none !important;
					}
				</style>

			<?php
		}
	}
	
	add_action('wp_head', 'pixelwars_core__wp_head__hide_footer');


/* ============================================================================================================================================= */


	function pixelwars_core_sidebar($post_id = "")
	{
		return get_post_meta($post_id, 'pixelwars_core_select_page_sidebar', true);
	}


/* ============================================================================================================================================= */

