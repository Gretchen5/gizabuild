<?php

/**
 * The Template for displaying Project Custom Post Type page.
 */

get_header();

?>
<?php
$background_image = get_field('background_image', 'option') ? 'background-image: url(' . get_field('background_image', 'option') . ');' : '';
$masthead_heading = get_field('masthead_heading', 'option');

?>

<section class="archive-project-component--masthead position-relative">
	<div class="background-image py-50" style="<?php echo $background_image; ?>">
		<div class="overlay" style="opacity: .3;"></div>
		<div class="content-container position-relative z-2">
			<div class="row">
				<div class="col-12 col-md-5 mx-auto">
					<div class="masthead-content container text-white text-center">
						<h1><?php echo $masthead_heading; ?></h1>
					</div>
				</div>
			</div>

		</div>
</section>
<section class="archive-project-posts py-5">
	<div class="container">
		<div class="row">
			<div class="col-12">
				<?php
				if (have_posts()) :
					get_template_part('archive', 'loop');
				else :
					// 404.
					get_template_part('content', 'none');
				endif;

				wp_reset_postdata(); // End of the loop.

				?>
			</div>
		</div>
	</div>
</section>

<?php

$cta_heading = get_field('cta_heading', 'option');
$cta_description = get_field('cta_description', 'option');
$cta_button = get_field('cta_button', 'option') ? get_field('cta_button', 'option') : get_field('cta_button', 'option');

?>

<section class="component--short-cta-block bg-gray-100 py-5">
	<div class="container">
		<div class="row">
			<div class="col-12 col-md-8 mx-auto text-center">
				<h2><?php echo $cta_heading; ?></h2>
				<p><?php echo $cta_description; ?></p>
				<?php if ($cta_button) : ?>
					<div class="cta-button-container">
						<a href="<?php echo esc_url($cta_button['url']); ?>" class="btn btn-primary"><?php echo esc_html($cta_button['title']); ?></a>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
