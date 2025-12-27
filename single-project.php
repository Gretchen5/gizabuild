<?php

/**
 * The Template for displaying all single posts.
 */

get_header();

if (have_posts()) :
	while (have_posts()) :
		the_post();

		get_template_part('content-project', 'single');

		// If comments are open or we have at least one comment, load up the comment template.
		if (comments_open() || get_comments_number()) :
			comments_template();
		endif;
	endwhile;
endif;

wp_reset_postdata();

$count_posts = wp_count_posts();

if (is_singular('project')) :
	$next_post = get_next_post();
	$prev_post = get_previous_post();
?>
	<div class="post-navigation container d-flex justify-content-center gap-3 mx-auto mt-0">
		<?php
		if ($prev_post) {
			$prev_title = get_the_title($prev_post->ID);
		?>
			<div class="pr-3">
				<a class="previous-post btn btn-secondary" href="<?php echo esc_url(get_permalink($prev_post->ID)); ?>" title="<?php echo esc_attr($prev_title); ?>">
					<span class="arrow">&larr;</span>
					<span class="title"><?php echo wp_kses_post($prev_title); ?></span>
				</a>
			</div>
		<?php
		}
		if ($next_post) {
			$next_title = get_the_title($next_post->ID);
		?>
			<div class="pl-3">
				<a class="next-post btn btn-secondary" href="<?php echo esc_url(get_permalink($next_post->ID)); ?>" title="<?php echo esc_attr($next_title); ?>">
					<span class="title"><?php echo wp_kses_post($next_title); ?></span>
					<span class="arrow">&rarr;</span>
				</a>
			</div>
		<?php
		}
		?>
	</div><!-- /.post-navigation -->
<?php
endif;

$cta_heading = get_field('cta_heading', 'option');
$cta_description = get_field('cta_description', 'option');
$cta_button = get_field('cta_button', 'option');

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
