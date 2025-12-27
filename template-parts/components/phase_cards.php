<?php

$cta_button = get_sub_field('cta_button') ? get_sub_field('cta_button') : '';
?>

<section class="component--phase-cards py-5">
    <div class="container">
        <div class="row justify-content-center pt-3 gap-2">
            <?php
            if (have_rows('card_repeater')) :
                $i = 1;
                while (have_rows('card_repeater')) : the_row();
                    $heading = get_sub_field('heading');
                    $description = get_sub_field('description');
                    $background_color = get_sub_field('background_color');
            ?>
                    <div class="card col-md-4 col-xl-3 col-12 border-0 bg-transparent">
                        <div class="card-header p-3 <?php echo $background_color; ?>">
                            <p class="card-number text-gold text-center mb-0"><?php echo $i; ?></p>
                        </div>
                        <?php if ($heading) : ?>
                            <h3 class="phase-cards-heading pt-2 text-uppercase"><?php echo $heading; ?></h3>
                        <?php endif; ?>
                        <p><?php echo $description; ?></p>

                    </div>
            <?php
                    $i++;
                endwhile;
            endif;
            ?>
        </div>
        <?php if ($cta_button) : ?>
            <div class="cta-button-container text-center pt-3">
                <a href="<?php echo esc_url($cta_button['url']); ?>" class="btn btn-primary mt-3"><?php echo $cta_button['title']; ?></a>
            </div>
        <?php endif; ?>
    </div>
</section>