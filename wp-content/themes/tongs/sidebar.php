<!-- sidebar -->
<aside class="sidebar padtp_70 padbm_70" role="complementary">
    <div id="search-3" class="sidebar-widget widget_search">
        <form role="search" method="get" id="searchform">
            <div class="input-group">
                <?php get_template_part('searchform'); ?>
            </div>
        </form>
    </div>


	<div class="sidebar-widget">
		<?php if(!function_exists('dynamic_sidebar') || !dynamic_sidebar('widget-area-1')) ?>
	</div>

	<div class="sidebar-widget">
		<?php if(!function_exists('dynamic_sidebar') || !dynamic_sidebar('widget-area-2')) ?>
	</div>

</aside>
<!-- /sidebar -->