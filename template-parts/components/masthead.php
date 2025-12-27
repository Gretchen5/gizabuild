<?php
$background_image = get_sub_field('background_image') ? 'background-image: url(' . get_sub_field('background_image') . ');' : '';
$background_position = get_sub_field('background_position') ? 'background-position: ' . get_sub_field('background_position') . ';' : '';
$overlay_selection = get_sub_field('overlay_selection');
$heading = get_sub_field('heading');
$description = get_sub_field('description');
$cta_button = get_sub_field('cta_button');

?>

<section class="component--masthead position-relative">
    <div class="background-image py-50" style="<?php echo $background_image . '' . $background_position; ?>">
        <div class="overlay" style="--overlay-opacity: <?php echo esc_attr($overlay_selection); ?>"></div>
        <div class="content-container position-relative z-2">
            <div class="row">
                <div class="col-12 col-md-5 mx-auto">
                    <div class="masthead-content container text-white text-center">
                        <h1><?php echo $heading; ?></h1>
                        <p class="px-0 px-md-5"><?php echo $description; ?></p>
                        <?php if ($cta_button) : ?>
                            <div class="cta-button-container">
                                <a href="<?php echo $cta_button['url']; ?>" class="btn btn-primary" target="<?php echo $cta_button['target']; ?>"><?php echo $cta_button['title']; ?></a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
</section>