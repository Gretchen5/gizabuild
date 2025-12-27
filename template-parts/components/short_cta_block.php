<?php

$heading = get_sub_field('heading');
$description = get_sub_field('description');
$cta_button = get_sub_field('cta_button') ? get_sub_field('cta_button') : get_sub_field('cta_button');
$subheading = get_sub_field('subheading');
?>

<section class="component--short-cta-block bg-gray-100 py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-8 mx-auto text-center">
                <?php if ($subheading) : ?>
                    <p class="subheading"><?php echo $subheading; ?></p>
                <?php endif; ?>
                <h2><?php echo $heading; ?></h2>
                <p><?php echo $description; ?></p>
                <?php if ($cta_button) : ?>
                    <div class="cta-button-container">
                        <a href="<?php echo esc_url($cta_button['url']); ?>" class="btn btn-primary"><?php echo esc_html($cta_button['title']); ?></a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>