<?php
	get_header();
	
	interioz_core_featured_area();
?>

<div id="main" class="site-main blog-6">
	<div class="layout-medium">
		<div id="primary" class="content-area <?php interioz_blog_sidebar_class(); ?>">
			<div id="content" class="site-content" role="main">
				<?php
					interioz_archive_title();
				?>
				<div class="blog-stream blog-regular">
					<?php
						if (have_posts()) :
							
							while (have_posts()) : the_post();
							
								?>
									<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
										<header class="entry-header">
											<?php
												interioz_meta('above_title');
											?>
											<h2 class="entry-title">
												<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
											</h2>
											<?php
												interioz_meta('below_title');
											?>
										</header> <!-- .entry-header -->
										<?php
											interioz_featured_media__layout_regular();
										?>
										<div class="entry-content">
											<?php
												interioz_content();
											?>
										</div> <!-- .entry-content -->
										<?php
											interioz_meta('below_content');
										?>
									</article>
								<?php
							endwhile;
						else :
						
							interioz_content_none();
						
						endif;
					?>
					<?php
						interioz_blog_navigation();
					?>
				</div> <!-- .blog-stream .blog-regular -->
			</div> <!-- #content .site-content -->
		</div> <!-- #primary .content-area -->
		
		<?php
			interioz_blog_sidebar();
		?>
	</div> <!-- .layout-medium -->
</div> <!-- #main .site-main -->

<?php

	get_footer();
