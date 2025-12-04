<?php /* Template Name: Gallery page */
get_header(); ?>


    <div class="container gallery-list">
        <div class="row">
            <?php
            $args = array(
                'post_type' => 'page',
                'post_status' => 'publish',
                'orderby' => array('menu_order', 'ID'),
                'order' => 'ASC',
                'meta_query' => array(
                    array(
                        'key' => '_wp_page_template',
                        'value' => 'gallery.php'
                    )
                )
            );
            $the_query = new WP_Query($args);
            if ($the_query->have_posts()) {
                $delay=2;
                while ($the_query->have_posts()) {
                        $the_query->the_post(); ?>
                        <div class="col-md-3 col-sm-6  wow fadeInLeft" data-wow-delay=".<?php echo $delay+=2; ?>s">
                            <a href="<?php echo get_permalink(get_the_ID()); ?>">
                              <?php echo get_the_post_thumbnail(get_the_ID()); ?>
                              <div class="title"><?php echo get_the_title(); ?></div>
                            </a>
                        </div>
                    <?php } ?>

                <?php
                /* Restore original Post Data */
                wp_reset_postdata();
            }

            ?>
        </div>
    </div>


    <?php if (have_posts()): while (have_posts()) : the_post(); 
        $content = get_the_content();
        if ( !empty(trim($content)) ) { ?>
        <div class="mainwrapper">
        	<div class="content">
                <?php the_content(); ?>
	        </div>
	    </div>
      <?php }
    endwhile; endif; ?>
    
    
<?php get_footer() ?>