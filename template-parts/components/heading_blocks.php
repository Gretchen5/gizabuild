<section class="component--heading-blocks py-3 py-md-5">
    <div class="container">
        <div class="row g-2">
            <?php if (have_rows('service_blocks')): ?>
                <?php while (have_rows('service_blocks')): the_row();
                    // Declare variables
                    $service_title = get_sub_field('service_title');
                    $service_bg_color = get_sub_field('service_bg_color');
                    $col_size = get_sub_field('column_size');
                    $border_radius_option = get_sub_field('border_radius_option');
                ?>
                    <div class="col-12 <?php echo esc_attr($col_size); ?>">
                        <div class="service-block <?php echo esc_attr($service_bg_color . ' ' . $border_radius_option); ?> d-flex align-items-center justify-content-center py-5">
                            <h3 class="text-center"><?php echo $service_title; ?></h3>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</section>