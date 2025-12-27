<?php
$background_image = get_sub_field('background_image') ? 'background-image: url(' . get_sub_field('background_image') . ');' : '';

$height = get_sub_field('height') ? 'height: ' . get_sub_field('height') . ';' : '';
$padding = get_sub_field('padding');

?>

<section class="component--decorative-image-block <?php echo $padding; ?>">
    <div class="background-image" style="<?php echo $background_image . ' ' . $height; ?>"></div>
</section>