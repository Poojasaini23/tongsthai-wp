<?php /* Template Name: Home page */ 

	get_header(); 
?>


    <?php if (have_posts()): while (have_posts()) : the_post(); ?>

        <div class="mainwrapper">
        	<div class="content">
            <?php the_content(); ?>
	        </div>
	    </div>

    <?php endwhile; endif; ?>


<?php get_footer(); ?>