<?php

/**
 * The template for displaying content in the single.php template.
 */

$bg_color = get_field('post_heading_background_color');
$post_heading = get_field('post_heading');
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<header class="entry-header">
		<h1 class="entry-title text-center <?php echo $bg_color; ?> py-4"><?php echo $post_heading; ?></h1>
	</header><!-- /.entry-header -->
	<div class="entry-content pt-5 container-fluid">
		<div class="row flex-column">
			<?php if (have_rows('project_repeater')) : ?>
				<?php while (have_rows('project_repeater')) : the_row();
					$image = get_sub_field('image') ? 'background-image: url(' . get_sub_field('image') . ');' : '';
					$heading = get_sub_field('heading') ? get_sub_field('heading') : 'Project Title';
					$description = get_sub_field('description') ? get_sub_field('description') : 'Project Description';
				?>
					<div class="col-12 col-md-10 mx-auto">
						<div class="content-single-bg-image shadow" style="<?php echo $image; ?>"></div>
						<div class="project-details col-12 pt-3 pb-5 row flex-column">
							<h2 class="text-primary mb-0"><?php echo $heading; ?></h2>
							<div class="col-md-6">
								<p><?php echo $description; ?></p>
							</div>
						</div>
					</div>
				<?php endwhile; ?>
			<?php endif; ?>
		</div>

	</div>
	<?php

	the_content();

	wp_link_pages(
		array(
			'before' => '<div class="page-link"><span>' . esc_html__('Pages:', 'gizabuild') . '</span>',
			'after'  => '</div>',
		)
	);
	?>
	</div><!-- /.entry-content -->

	<?php
	edit_post_link(__('Edit', 'gizabuild'), '<span class="edit-link">', '</span>');
	?>
</article><!-- /#post-<?php the_ID(); ?> -->