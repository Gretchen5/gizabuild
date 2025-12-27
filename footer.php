<?php
// If Single or Archive (Category, Tag, Author or a Date based page).
if (is_single() || is_archive()) :
?>
	</div><!-- /.col -->

	<?php
	get_sidebar();
	?>

	</div><!-- /.row -->
<?php
endif;
?>
</main><!-- /#main -->


<?php
$footer_logo = get_field('footer_logo', 'option');
?>

<footer id="footer" class="giza-footer bg-gray-300 text-center text-md-start">
	<div class="container">
		<div class="row">
			<div class="logo-container col-md-6 col-12 pt-4">
				<img width="250" src="<?php echo esc_url($footer_logo['url']); ?>" alt="<?php echo esc_attr($footer_logo['alt']); ?>">
			</div>

			<?php
			if (has_nav_menu('footer-menu')) : // See function register_nav_menus() in functions.php
				/*
								Loading WordPress Custom Menu (theme_location) ... remove <div> <ul> containers and show only <li> items!!!
								Menu name taken from functions.php!!! ... register_nav_menu( 'footer-menu', 'Footer Menu' );
								!!! IMPORTANT: After adding all pages to the menu, don't forget to assign this menu to the Footer menu of "Theme locations" /wp-admin/nav-menus.php (on left side) ... Otherwise the themes will not know, which menu to use!!!
							*/
				wp_nav_menu(
					array(
						'container'       => 'nav',
						'container_class' => 'col-md-3 pt-4',
						//'fallback_cb'     => 'WP_Bootstrap4_Navwalker_Footer::fallback',
						'walker'          => new WP_Bootstrap4_Navwalker_Footer(),
						'theme_location'  => 'footer-menu',
						'items_wrap'      => '<ul class="footer-menu menu nav row justify-content-end">%3$s</ul>',
					)
				);
			endif;

			if (is_active_sidebar('third_widget_area')) :
			?>
				<div class="col-12 col-md-3 pt-4">
					<?php
					dynamic_sidebar('third_widget_area');

					if (current_user_can('manage_options')) :
					?>
						<span class="edit-link"><a href="<?php echo esc_url(admin_url('widgets.php')); ?>" class="badge bg-secondary"><?php esc_html_e('Edit', 'thethirdspaceartcenter'); ?></a></span><!-- Show Edit Widget link -->
					<?php
					endif;
					?>
				</div>
			<?php
			endif;
			?>
		</div><!-- /.row -->
		<div class="col-md-6 pb-3">
			<p><?php printf(esc_html__('&copy; %1$s %2$s. All rights reserved.', 'Giza Build'), wp_date('Y'), get_bloginfo('name', 'display')); ?></p>
		</div>
	</div><!-- /.container -->
</footer><!-- /#footer -->
</div><!-- /#wrapper -->
<?php
wp_footer();
?>
</body>

</html>