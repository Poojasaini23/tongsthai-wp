<?php /* Template Name: Contact Us page */ get_header(); ?>

<?php while ( have_posts() ) : the_post();?>

    <div class="container_918 content padtp_55">
        <h1><?php the_title();?></h1>
	    <?php echo get_field('top_content');?>
       <br>
        <br>
        <div class="row">
            <div class="col-md-8 col-sm-8">
                <?php the_content();?>
            </div>
            <div class="col-md-4 col-sm-4 contact_form">
                <h3>Talk to Us Today </h3>
                <?php echo get_field('form_code');?>
            </div>
        </div>
    </div>


<?php endwhile;
wp_reset_query();
?>
<?php get_footer(); ?>