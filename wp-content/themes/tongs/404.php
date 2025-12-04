<?php get_header(); ?>

	<main role="main" style="margin: 50px;">
		<!-- section -->
		<section>

			<!-- article -->
			<article id="post-404" style="padding: 20px;">

				<h1>404 Page Not Found</h1>
				<p style="font-size: 16px;">
					Sorry! We cannot find the page you were looking for. It may be that you have typed in a page that no longer exists or have made a mistake when typing the URL.
				</p>
				<p style="font-size: 16px;">
					Here are some links that you might find useful:
				</p>
				
				<?php 
				// Display the main navigation menu with CSS class for styling
				wp_nav_menu(array(
					'theme_location' => 'header-left-menu', 
					'menu_class' => 'error-menu', 
					'menu' => 'error-menu'
				)); 
				?>

			</article>
			<!-- /article -->

		</section>
		<!-- /section -->
	</main>



<?php get_footer(); ?>
