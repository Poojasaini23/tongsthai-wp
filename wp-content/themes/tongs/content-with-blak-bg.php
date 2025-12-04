<?php /* Template Name: Black Template  */ get_header(); ?>

<?php while ( have_posts() ) : the_post();?>

    <div class="container-fluid black_bg re_2">
        <div class="row">
            <div class="container_950 padtp_55 padbm_55">
                <h1><?php the_title();?></h1>
                <?php the_content();?>
            </div>
        </div>
    </div>

<?php endwhile;
wp_reset_query();
?>
<?php get_footer(); ?>