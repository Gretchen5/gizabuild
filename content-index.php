<?php

$excerpt = get_field('excerpt');

/**
 * The template for displaying content in the index.php template.
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('col-12'); ?>>
	<div class="card mb-4 border-0">
		<div class="card-body">
			<div class="card-text entry-content">
				<div class="row align-items-center justify-content-center">
					<div class="col-12 col-lg-6">

						<?php
						if (has_post_thumbnail()) {
							echo '<div class="post-thumbnail">' . get_the_post_thumbnail(get_the_ID(), 'large') . '</div>';
						}
						?>
					</div>
					<div class="col-12 col-lg-6">
						<h2 class="card-title">
							<a href="<?php the_permalink(); ?>" title="<?php printf(esc_attr__('Permalink to %s', 'gizabuild'), the_title_attribute(array('echo' => false))); ?>" rel="bookmark"><?php the_title(); ?></a>
						</h2>
						<p><?php echo $excerpt; ?></p>
						<?php

						if (is_search()) {
							the_excerpt();
						} else {
							the_content();
						}
						?>
						<?php wp_link_pages(array('before' => '<div class="page-link"><span>' . esc_html__('Pages:', 'gizabuild') . '</span>', 'after' => '</div>')); ?>
						<footer class="entry-meta">
							<a href="<?php the_permalink(); ?>" class="btn btn-primary"><?php esc_html_e('VIEW PROJECTS', 'gizabuild'); ?></a>
						</footer><!-- /.entry-meta -->
					</div>
				</div>
			</div><!-- /.card-text -->

		</div><!-- /.card-body -->
	</div><!-- /.col -->
</article><!-- /#post-<?php the_ID(); ?> -->