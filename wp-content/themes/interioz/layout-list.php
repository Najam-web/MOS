<?php
	get_header();
	
	interioz_core_featured_area();
?>

<div id="main" class="site-main blog-3">
	<div class="layout-medium">
		<div id="primary" class="content-area <?php interioz_blog_sidebar_class(); ?>">
			<div id="content" class="site-content" role="main">
				<?php
					interioz_archive_title();
				?>
				
				<?php
					$interioz_1st_full = interioz_1st_full_yes_no();
				?>
				
				<div class="blog-stream blog-list blog-small <?php if ($interioz_1st_full == 'Yes') { echo 'first-full'; } ?>">
					<?php
						if (have_posts()) :
							
							while (have_posts()) : the_post();
								?>
									<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
										<?php
											if (has_post_thumbnail())
											{
												$feat_img = "";
												
												if ($interioz_1st_full == 'Yes')
												{
													$feat_img = wp_get_attachment_image_src(get_post_thumbnail_id(), 'interioz_image_size_1');
												}
												else
												{
													$feat_img = wp_get_attachment_image_src(get_post_thumbnail_id(), 'interioz_image_size_1');
												}
												
												?>
													<div class="featured-image" style="background-image: url(<?php echo esc_url($feat_img[0]); ?>);">
														<a href="<?php the_permalink(); ?>">
															<?php
																if ($interioz_1st_full == 'Yes')
																{
																	the_post_thumbnail('interioz_image_size_1');
																	$interioz_1st_full = 'No';
																}
																else
																{
																	the_post_thumbnail('interioz_image_size_1');
																}
															?>
														</a>
													</div> <!-- .featured-image -->
												<?php
											}
										?>
										<div class="hentry-middle">
											<header class="entry-header">
												<?php
													interioz_meta('above_title');
												?>
												<h2 class="entry-title">
													<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
												</h2> <!-- .entry-title -->
												<?php
													interioz_meta('below_title');
												?>
											</header> <!-- .entry-header -->
											<div class="entry-content">
												<?php
													interioz_content();
												?>
											</div> <!-- .entry-content -->
											<?php
												interioz_meta('below_content');
											?>
										</div> <!-- .hentry-middle -->
									</article>
								<?php
							endwhile;
						else :
						
							interioz_content_none();
						
						endif;
					?>
				</div> <!-- .blog-stream .blog-list .blog-small -->
				<?php
					interioz_blog_navigation();
				?>
			</div> <!-- #content .site-content -->
		</div> <!-- #primary .content-area -->
		
		<?php
			interioz_blog_sidebar();
		?>
	</div> <!-- .layout-medium -->
</div> <!-- #main .site-main -->

<?php

	get_footer();
