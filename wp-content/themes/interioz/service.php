<?php
   /**
   * Template Name: Service Inner Page
   */
   ?>  
<?php get_header("new"); ?>
    <section class="banner_sec" 
style="background: url('<?php echo get_the_post_thumbnail_url(get_the_ID(),'full'); ?>') center center / cover no-repeat;">

    <div class="banner_content">
        <h1><?php the_title(); ?></h1>
        <?php if( get_field('service_sub_heading') ): ?>
	<p><?php the_field('service_sub_heading'); ?></p>
<?php endif; ?>
       
    </div>

</section>
<?php the_content(); ?>
    
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<?php get_footer("new"); ?>