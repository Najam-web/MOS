<?php

	interioz_core_featured_area();
	
	while (have_posts()) : the_post();
	
	interioz_post_header($post_header_top = true); // Top header.

?>

<div id="main" class="site-main">
	<div class="<?php interioz_singular_layout_class(); ?>">
		<div id="primary" class="content-area <?php interioz_singular_sidebar_class(); ?>">
			<div id="content" class="site-content" role="main">
				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
					<div class="hentry-wrap">
						<?php
							interioz_post_header($post_header_top = false); // Inline header.
						?>
						<div class="entry-content">
							<?php
								interioz_portfolio_item__format_chooser();
								interioz_content();
							?>
						</div> <!-- .entry-content -->
					</div> <!-- .hentry-wrap -->
					<?php
						if (is_singular('post'))
						{
							interioz_post_tags();
							interioz_meta('below_content');
							interioz_core_share_links();
						}
						
						if (is_singular('post') || is_singular('portfolio'))
						{
							interioz_single_navigation();
						}
						
						if (is_singular('post'))
						{
							interioz_about_author();
							interioz_core_related_posts();
						}
					?>
				</article> <!-- .post -->
				<?php
					comments_template("", true);
				?>
			</div> <!-- #content .site-content -->
		</div> <!-- #primary .content-area -->
<?php
	endwhile;
	
			interioz_singular_sidebar();
		?>
	</div> <!-- layout -->
</div> <!-- #main .site-main -->
