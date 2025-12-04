<?php get_header('inner'); ?>

<?php
$option = get_field('header_options');
// var_dump($option);
if (!$option) {
    $option = "Default";
}
if ($option == "Banner") {
    ?>
    <div class="banner no-resize" style="background-image: url(<?php echo get_field('banner'); ?>); ">

        <?php if (have_posts()): while (have_posts()) : the_post(); ?>

            <div class="container-fluid main_content">
                <div class="row wow fadeInDown">
                    <h1><?php the_title(); ?></h1>
                </div>
                <div class="row">
                    <div class="content_box  text-center padtp_40 padbm_30 wow fadeInUp" data-wow-delay=".7s">
                        <div class="cb-1">
                            <div class="cb-2">
                                <div class="cb-3">
                                    <?php the_content(); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <?php endwhile; endif; ?>
    </div>
    <div class="footer_frame"></div>
<?php } ?>

<?php if ($option == "Default") { ?>
    <div class="banner no-resize"
         style="background: url(<?php echo get_field('header_default_image', 'option') ?>) center; background-size: cover;">
    </div>
<?php } ?>
    </div>


<?php get_footer() ?>