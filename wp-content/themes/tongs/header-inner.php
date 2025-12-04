<!doctype html>
<html <?php language_attributes(); ?> class="no-js">

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <title><?php wp_title(''); ?><?php if (wp_title('', false)) {
                                        echo ' :';
                                    } ?> <?php bloginfo('name'); ?></title>

    <link href="//www.google-analytics.com" rel="dns-prefetch">
    <link rel="shortcut icon" href="<?php echo $logo_image = get_field('favicon_ico', 'option'); ?>">
    <link rel="shortcut icon" href="<?php echo $logo_image = get_field('favicon_png', 'option'); ?>">

    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <meta name="theme-color" content="#ff1c13">

    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/bootstrap.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/slider-pro.min.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/font-awesome.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/animate.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/main.css?v=1.3" />
    <style>
    <?php echo get_field('custom_style_sheet', 'option');
    ?>
    </style>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
    <!-- Fonts -->
    <script type="text/javascript" src="<?php bloginfo('template_url'); ?>/js/jquery-1.9.1.min.js"></script>
    <script type="text/javascript" src="<?php bloginfo('template_url'); ?>/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="<?php bloginfo('template_url'); ?>/js/jquery.sliderPro.min.js"></script>
    <script type="text/javascript" src="<?php bloginfo('template_url'); ?>/js/SmoothScroll.min.js"></script>
    <script type="text/javascript" src="<?php bloginfo('template_url'); ?>/js/wow.js"></script>
    <script type="text/javascript" src="<?php bloginfo('template_url'); ?>/js/ResizeSensor.js"></script>
    <script type="text/javascript" src="<?php bloginfo('template_url'); ?>/js/ElementQueries.js"></script>

    <?php wp_head(); ?>

    <script>
    // conditionizr.com
    // configure environment tests
    conditionizr.config({
        assets: '<?php echo get_template_directory_uri(); ?>',
        tests: {}
    });
    </script>

</head>

<body <?php body_class(); ?>>

    <header class="header inner">
        <div class="top-header wow fadeInDown" data-wow-delay=".6s">
            <div class="container">
                <div class="row">
                    <div class="navbar navbar-default">
                        <div class="navbar-header">
                            <div class="fr_resp_new_logo">
                                <a href="<?php echo home_url(); ?>">
                                    <?php
                                    $logo_img = get_field('logo_image', 'option');

                                    if (!empty($logo_img)) {
                                    ?>

                                    <img src="<?php echo $logo_img; ?>" class="logo-img">
                                    <?php } else { ?>

                                    <img src="<?php echo get_template_directory_uri(); ?>/img/logo.png" alt="Logo"
                                        class="logo-img">
                                    <?php } ?>
                                </a>
                            </div>
                            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                                data-target=".navbar-collapse">
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                            </button>
                        </div>
                        <nav class="navbar-collapse collapse " role="navigation">
                            <div class="row">
                                <div class="col-sm-4 header_left_menu text-left">
                                    <?php
                                    $defaults = array(
                                        'menu' => 'header-left-menu',
                                        'menu_class' => 'nav navbar-nav'
                                    );
                                    wp_nav_menu($defaults);
                                    ?>
                                </div>
                                <div class="col-sm-4">
                                    <div class="fr_resp_logo">
                                        <a href="<?php echo home_url(); ?>">
                                            <?php
                                            $logo_img = get_field('logo_image', 'option');

                                            if (!empty($logo_img)) {
                                            ?>

                                            <img src="<?php echo $logo_img; ?>" class="logo-img">


                                            <?php } else { ?>

                                            <img src="<?php echo get_template_directory_uri(); ?>/img/logo.png"
                                                alt="Logo" class="logo-img">

                                            <?php } ?>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-sm-4 header_right_menu text-right">
                                    <?php wp_nav_menu(array(
                                        'menu' => 'header-right-menu',
                                        'menu_class' => 'nav navbar-nav'
                                    ));
                                    ?>
                                </div>
                            </div>

                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-slide">

            <?php $option = get_field('header_options');
            // var_dump($option);
            if (!$option) {
                $option = "Default";
            }
            ?>

            <?php if ($option == "Slider") { ?>
            <div class="product_slider slider-pro" id="prt-slider">
                <?php if (get_field('slider')) : ?>
                <div class="sp-slides">
                    <?php while (has_sub_field('slider')) : ?>

                    <div class="sp-slide">
                        <div class="sp-image-container text-center">
                            <?php
                                        $img_option = get_sub_field('image_option');
                                        $image = get_sub_field('slider_image');
                                        $image_url = get_sub_field('image_url');
                                        $slide_text = get_sub_field('slide_text');
                                        $btn_url = get_sub_field('slide_button_url');
                                        $btn_text = get_sub_field('slide_button_text');
                                        ?>
                            <?php if ($img_option == "Gallery Image") { ?>
                            <img src="<?php echo $image; ?>" alt="" />

                            <?php
                                        } elseif ($img_option == "Image Url") {
                                        ?>

                            <img src="<?php echo $image_url; ?>" alt="" />

                            <?php } ?>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
                <?php endif; ?>


            </div>

            <?php } ?>


            <?php if ($option == "Video MP4") { ?>
            <video autoplay muted loop playsinline preload="auto" id="myVideo"
                poster="<?php the_field("video_mp4"); ?>">
                <source src="<?php the_field("video_mp4"); ?>" type="video/mp4">
            </video>
            <?php } ?>


            <?php if ($option == "Video URL") { ?>
            <?php 
                    // Extract video ID from the full YouTube URL
                    $youtube_url = get_field("video_url");
                    preg_match("/[\\?\\&]v=([^\\?\\&]+)/", $youtube_url, $matches);
                    $video_id = $matches[1] ?? '';
                    ?>
            <?php if ($video_id) : ?>
            <div class="video-wrapper">
                <iframe
                    src="https://www.youtube.com/embed/<?php echo $video_id; ?>?autoplay=1&mute=1&controls=0&loop=1&playlist=<?php echo $video_id; ?>&modestbranding=1&showinfo=0&rel=0&disablekb=1"
                    frameborder="0" allow="autoplay; encrypted-media" allowfullscreen>
                </iframe>
            </div>
            <?php endif; ?>
            <?php } ?>




        </div>
        <?php if ($option == "Slider") { ?>
        <div class="footer_frame"></div>
        <?php } ?>
    </header>
    <div class="inner">
        <!-- /header -->