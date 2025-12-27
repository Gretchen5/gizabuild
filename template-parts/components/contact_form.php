<?php

$background_image = get_sub_field('background_image') ? 'background-image: url(' . get_sub_field('background_image') . ');' : '';
$superheading = get_sub_field('superheading');
$heading = get_sub_field('heading');

$phone_heading = get_sub_field('phone_heading');
$phone_number = get_sub_field('phone_number');
$email_link = get_sub_field('email_link');
$email_heading = get_sub_field('email_heading');

$contact_form = get_sub_field('contact_form');
$form_heading = get_sub_field('form_heading');
$form_description = get_sub_field('form_description');

?>
<!-- Contact Section Start -->
<section class="component--contact-form px-0 py-5 p-md-5">
    <div class="form-background-image contact-section position-relative col-12 col-md-10 mx-auto" style="<?php echo $background_image; ?>">
        <div class="overlay position-absolute w-100 h-100 top-0 start-0" style="opacity: .7;"></div>
        <div class="container">
            <div class="row align-items-center position-relative footer-form-content justify-content-center align-items-center">
                <div class="col-10 col-lg-4 pt-5 pt-lg-0 mx-auto mx-lg-0">
                    <!-- Contact Information -->
                    <div class="contact-Information">
                        <!-- Section Title Two Start -->
                        <div class="section-title-two text-white">
                            <span class="superheading text-white"><?php echo $superheading; ?></span>
                            <h2 class="title text-white"><?php echo $heading; ?></h2>
                        </div>
                        <!-- Section Title Two End -->


                        <!-- Contact Info Item Start -->
                        <div class="contact-info info-light" data-vivus-hover>
                            <div class="icon">
                                <img class="svgInject" src="<?php echo get_stylesheet_directory_uri(); ?>/images/linea-basic-smartphone.svg" alt="smartphone">
                            </div>
                            <div class="info">
                                <h3 class="title h4 text-white"><?php echo $phone_heading; ?></h3>
                                <span class="info-text"><a class="link-hover text-white" href="<?php echo $phone_number['url']; ?>"><?php echo $phone_number['title']; ?></a></span>
                            </div>
                        </div>
                        <!-- Contact Info Item End -->
                        <!-- Contact Info Item Start -->
                        <div class="contact-info info-light" data-vivus-hover>
                            <div class="icon">
                                <img class="svgInject" src="<?php echo get_stylesheet_directory_uri(); ?>/images/linea-basic-calendar.svg ?>" alt="calendar">
                            </div>
                            <div class="info">
                                <h3 class="title h4 text-white"><?php echo $email_heading; ?></h3>
                                <span class="info-text">
                                    <a class="text-white link-hover" href="<?php echo $email_link['url']; ?>" target="<?php echo $email_link['target']; ?>"><?php echo $email_link['title']; ?></a>
                                </span>
                            </div>
                        </div>
                        <!-- Contact Info Item End -->
                    </div>
                    <!-- Contact Information -->
                </div>
                <div class="col-12 col-sm-10 col-lg-6 mt-lg-0 mt-md-10 mt-8">
                    <!-- Contact Form Start -->
                    <div class="contact-form-area bg-white shadow-1 rounded-4 p-4 my-5">
                        <!-- Section Title Start -->
                        <div class="section-title text-center mb-7">
                            <h2 class="title h3 fz-28"><?php echo $form_heading; ?></h2>
                            <p class="sub-title"><?php echo $form_description; ?></p>
                        </div>
                        <!-- Section Title End -->
                        <div class="form-container d-flex justify-content-center align-items-center">
                            <?php echo $contact_form; ?>
                        </div>


                    </div>
                    <!-- Contact Form End -->
                </div>
            </div>
        </div>
</section>