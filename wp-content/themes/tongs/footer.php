<!-- footer -->
<?php $option = get_field('header_options');  ?>
<footer class="type<?php echo $option ;  ?>" role="contentinfo" data-wow-delay=".4s">
    <?php if($option=="Slider"){ ?> <div class="footer_frame"></div><?php } ?>
    <div class="container">
        <div class="row">
            <div class="col-md-4 col-sm-4 col-xs-12 fc-1">
                <?php echo get_field('footer_address_box','option');?>
				<ul class="social-media">
					<li><a href="https://www.facebook.com/tongsthairestaurant" target="_blank"><img src="/wp-content/uploads/2024/12/fb.png"></a></li>
                    <li><a href="https://www.instagram.com/tongsthai/" target="_blank"><img src="/wp-content/uploads/2024/12/ig.png"></li>
                    <li><a href="https://www.google.com/search?q=tongs+thai&sca_esv=a070f1a21c6d59ce&sxsrf=ADLYWII1k_8MDD1KexOsTie4c6X_BXgpiQ%3A1733525285723&source=hp&ei=JX9TZ7nYKMLDkPIP8ODTEA&iflsig=AL9hbdgAAAAAZ1ONNVsSfMH3N4AUbtXfRhz-Tenau4Fp&gs_ssp=eJzj4tZP1zcsSTGJt8goN2C0UjWosDAzTU4zNUwyMjFLTks2NLYCChmZJSebmlsYWJoZJSenmntxleTnpRcrlGQkZgIAQzESig&oq=tongs+&gs_lp=Egdnd3Mtd2l6IgZ0b25ncyAqAggAMg4QLhiABBjHARiOBRivATIHEAAYgAQYCjIIEAAYgAQYsQMyBRAAGIAEMgUQABiABDIFEAAYgAQyBRAAGIAEMggQABiABBixAzIFEAAYgAQyBxAAGIAEGApI6hVQAFiPBXAAeACQAQGYAaUBoAHUBKoBAzQuMrgBAcgBAPgBAZgCBaACvQPCAgoQIxiABBgnGIoFwgIEECMYJ8ICERAuGIAEGLEDGNEDGIMBGMcBwgIOEAAYgAQYsQMYgwEYigXCAggQLhiABBixA8ICCxAAGIAEGLEDGIMBwgIFEC4YgATCAgsQLhiABBixAxiDAZgDAJIHAzQuMaAHxVE&sclient=gws-wiz" target="_blank"><img src="/wp-content/uploads/2024/12/google.png"></li>
				</ul>
            </div>

            <div class="col-md-4 col-sm-4 col-xs-12 footer_icon  wow fadeInUp" data-wow-delay=".4s">
              <img src="<?php echo get_field('footer_center_image','option');?>" alt="Tong's Thai" />
            </div>

            <div class="col-md-4 col-sm-4 col-xs-12 text-right fc-3">
                <?php echo get_field('copyright_text','option');?>
            </div>
        </div>
    </div>
</footer>
<!-- /footer -->

<!-- analytics -->
<?php wp_footer(); ?>
</body>
</html>