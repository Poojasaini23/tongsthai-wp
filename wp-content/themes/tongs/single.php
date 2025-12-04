<?php get_header(); ?>
<main role="main">
    <!-- section -->
    <section class="container-fluid content padtp_55">
        <div class="container_918 page_single">
            <div class="row">
                <div class="col-md-12 text-left" id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <?php if (have_posts()): while (have_posts()) :the_post(); ?>
                        <h1><?php the_title(); ?></h1>
                        <div class="mrgbm_20 mrtp_20">
                            <?php echo get_the_post_thumbnail(); ?>
                        </div>
                        <?php the_content(); ?>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </div>
                <!-- /article -->
            </div>
           <br>
        </div>

    </section>
    <!-- /section -->
</main>
<div class="">
    <?php get_footer(); ?>
</div>