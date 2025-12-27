<?php

$heading = get_sub_field('heading');
$subheading = get_sub_field('subheading');
$description = get_sub_field('description');
$image = get_sub_field('image');
$cta_button = get_sub_field('cta_button') ? get_sub_field('cta_button') : '';
$alignment = get_sub_field('alignment');
$background_color = get_sub_field('background_color');

?>

<section class="component--content-image-block <?php echo esc_attr($background_color); ?>">
    <div class="container py-5">
        <div class="row d-flex <?php echo esc_attr($alignment); ?> gap-3 justify-content-center align-items-center">
            <div class="col-12 col-lg-5">
                <h2 class="text-primary"><?php echo $heading; ?></h2>
                <p class="subheading"><?php echo $subheading; ?></p>
                <?php echo $description; ?>
                <?php if ($cta_button) : ?>
                    <div class="cta-button-container">
                        <a href="<?php echo esc_url($cta_button['url']); ?>" class="btn btn-primary mt-3"><?php echo $cta_button['title']; ?></a>
                    </div>
                <?php endif; ?>
            </div>
            <div class="col-12 col-lg-5 d-flex justify-content-center">
                <img width="100%" src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" class="img-fluid shadow" />
            </div>
        </div>
    </div>
</section>