	<?php
		wp_body_open();
	?>
<!-- Exit Popup -->
<div id="exit-popup" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); z-index:9999;">
  <div class="botexit" style="position:relative; width:400px; margin:100px auto; padding:30px; background:#fff; text-align:center; border-radius:10px;">
    <h2 style="margin-bottom:15px;">Leaving Already? Let’s Stay in Touch!</h2>
    <p style="margin-bottom:20px;">We'd love to help you design the space you’ve always wanted. <br>Fill out the quick form below!</p>
    <?php echo do_shortcode('[contact-form-7 id="1e6ac4b" title="career_copy"]'); ?>
    <button id="close-popup" style="margin-top:15px; background:none; border:none; color:#555; text-decoration:underline; cursor:pointer;">No Thanks</button>
  </div>
</div>


    <div id="page" class="hfeed site">
		<?php
			if (is_active_sidebar('interioz_sidebar__top_bar_left') || is_active_sidebar('interioz_sidebar__top_bar_right'))
			{
				?>
					<div class="top-bar">
						<div class="top-bar-wrap">
							<div class="top-bar-left">
								<?php
									dynamic_sidebar('interioz_sidebar__top_bar_left');
								?>
							</div> <!-- .top-bar-left -->
							<div class="top-bar-right">
								<?php
									dynamic_sidebar('interioz_sidebar__top_bar_right');
								?>
							</div> <!-- .top-bar-right -->
						</div> <!-- .top-bar-wrap -->
					</div> <!-- .top-bar -->
				<?php
			}
		?>
        <header id="masthead" class="site-header" role="banner">
			<?php
				$interioz_header_bg_video = get_theme_mod('interioz_setting_header_bg_video', "");
			?>
			<div class="header-wrap" data-parallax-video="<?php echo esc_url($interioz_header_bg_video); ?>">
				<div class="header-wrap-inner">
					<div class="site-branding">
						<div class="site-branding-wrap">
							<div class="site-branding-left">
								<?php
									dynamic_sidebar('interioz_sidebar__logo_before');
								?>
							</div> <!-- .site-branding-left -->
							
							<div class="site-branding-center">
								<?php
									$interioz_image_logo_id          = get_theme_mod('interioz_setting_image_logo', "");
									$interioz_image_logo_negative_id = get_theme_mod('interioz_setting_image_logo_negative', "");
									
									if ((! empty($interioz_image_logo_id)) || (! empty($interioz_image_logo_negative_id)))
									{
										?>
											<h1 class="site-title">
												<a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
													<span class="screen-reader-text"><?php bloginfo('name'); ?></span>
													
													<?php
														if (! empty($interioz_image_logo_id))
														{
															$image_logo_url = wp_get_attachment_image_url($interioz_image_logo_id , 'interioz_image_size_6');
															
															?>
																<img alt="<?php bloginfo('name'); ?>" src="<?php echo esc_url($image_logo_url); ?>">
															<?php
														}
														
														if (! empty($interioz_image_logo_negative_id))
														{
															$image_logo_negative_url = wp_get_attachment_image_url($interioz_image_logo_negative_id , 'interioz_image_size_6');
															
															?>
																<img class="logo-negative" alt="<?php bloginfo('name'); ?>" src="<?php echo esc_url($image_logo_negative_url); ?>">
															<?php
														}
													?>
												</a>
											</h1> <!-- .site-title -->
										<?php
									}
									else
									{
										$site_title = get_bloginfo('name');
										
										if ($site_title != "")
										{
											?>
												<h1 class="site-title">
													<a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
														<span class="screen-reader-text">
															<?php
																echo esc_html($site_title);
															?>
														</span>
														<span class="site-title-text">
															<?php
																echo esc_html($site_title);
															?>
														</span>
													</a>
												</h1> <!-- .site-title -->
											<?php
										}
									}
								?>
								<p class="site-description">
									<?php
										$interioz_tagline = get_bloginfo('description');
										echo esc_html($interioz_tagline);
									?>
								</p> <!-- .site-description -->
							</div> <!-- .site-branding-center -->
							<div class="site-branding-right">
								<?php
									dynamic_sidebar('interioz_sidebar__logo_after');
								?>
							</div> <!-- .site-branding-right -->
						</div> <!-- .site-branding-wrap -->
					</div> <!-- .site-branding -->
					
					<nav id="site-navigation" class="main-navigation site-navigation" role="navigation">
						<div class="menu-wrap">
							<div class="layout-medium">
								<a class="menu-toggle">
									<span class="lines"></span>
								</a> <!-- .menu-toggle -->
								<?php
									do_action('interioz_header_cart_icon');
									
									wp_nav_menu(
										array(
											'theme_location'  => 'interioz_theme_menu_location',
											'menu'            => 'interioz_theme_menu_location',
											'menu_class'      => "",
											'container'       => 'div',
											'container_class' => 'nav-menu',
											'fallback_cb'     => false
										)
									);
									
									$interioz_header_search = get_theme_mod('interioz_setting_header_search', "");
									
									if ($interioz_header_search != 'is-header-search-disabled')
									{
										?>
							           <ul class="social-links">               
							           

												<li> <a  href="tel:(+91)-9871849898">Call Us : (+91)-9871849898</a></li>
                                        </ul>
											<a class="search-toggle toggle-link"></a>
											
											<div class="search-container">
												<div class="search-box">
													<form class="search-form" method="get" action="<?php echo esc_url(home_url('/')); ?>">
														<label>
															<span>
																<?php
																	esc_html_e('Search for', 'interioz');
																?>
															</span>
															<input type="search" id="search-field" name="s" placeholder="<?php esc_attr_e('type and hit enter', 'interioz'); ?>">
														</label>
														<input type="submit" class="search-submit" value="<?php esc_attr_e('Search', 'interioz'); ?>">
													</form> <!-- .search-form -->
												</div> <!-- .search-box -->
											</div> <!-- .search-container -->
										<?php
									}
									
									if (is_active_sidebar('interioz_sidebar_4'))
									{
										?>
											<div class="social-container widget-area">
												<?php
													dynamic_sidebar('interioz_sidebar_4');
												?>
											</div> <!-- .social-container -->
										<?php
									}
								?>
							</div> <!-- .layout-medium -->
						</div> <!-- .menu-wrap -->
					</nav> <!-- #site-navigation .main-navigation .site-navigation -->
				</div> <!-- .header-wrap-inner -->
			</div> <!-- .header-wrap -->
        </header> <!-- #masthead .site-header -->
