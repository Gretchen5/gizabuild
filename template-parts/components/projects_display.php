<?php

$superheading = get_sub_field('superheading');
$heading = get_sub_field('heading');
$description = get_sub_field('description');
$cta_button = get_sub_field('cta_button') ? get_sub_field('cta_button') : '';
?>

<section class="component--projects-display pb-5">
    <div class="container">
        <div class="heading-container text-center pb-4 col-12 col-md-9 mx-auto">
            <?php if ($superheading): ?>
                <p class="subheading mb-1"><?php echo esc_html($superheading); ?></>
                <?php endif; ?>
                <?php if ($heading): ?>
                <h2 class="text-primary text-center"><?php echo esc_html($heading); ?></h2>
            <?php endif; ?>
            <?php if ($description): ?>
                <p><?php echo $description; ?></p>
            <?php endif; ?>
        </div>
        <?php
        $post_display = get_sub_field('post_display');

        if ($post_display): ?>
            <div class="project-grid row justify-content-center gap-3">
                <?php foreach ($post_display as $post):
                    setup_postdata($post); ?>

                    <div class="col-10 col-sm-5 col-lg-3 px-0 position-relative overflow-hidden rounded shadow">
                        <div class="project-tile" style="background-image: url('<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'large')); ?>'); background-size: cover; background-position: center;">
                            <div class="project-overlay position-absolute w-100 h-100 top-0 start-0"></div>
                            <a href="<?php the_permalink(); ?>" role="button" class="project-tile-btn btn d-flex align-items-center justify-content-center text-white text-center p-3 position-relative h-100">
                                <h2 class="mb-0"><?php the_title(); ?></h2>
                                <img class="finger-pointer position-absolute" src="/wp-content/uploads/2025/05/Asset-1.svg" alt="finger pointer clickable">
                            </a>
                        </div>
                    </div>

                <?php endforeach; ?>
                <?php wp_reset_postdata(); ?>
            </div>
        <?php endif; ?>

        <?php if ($cta_button) : ?>
            <div class="cta-button-container text-center pt-3">
                <a href="<?php echo esc_url($cta_button['url']); ?>" class="btn btn-primary mt-3"><?php echo $cta_button['title']; ?></a>
            </div>
        <?php endif; ?>
    </div>
</section>