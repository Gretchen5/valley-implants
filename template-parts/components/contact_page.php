<div class="page-contact-us">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <!-- Contact Info Box Start -->
                <?php if (have_rows('contact_info_repeater')) : ?>
                    <div class="contact-info-box page-contact-info-box">
                        <?php while (have_rows('contact_info_repeater')) : the_row();
                            $contact_info_icon = get_sub_field('contact_info_icon') ? get_sub_field('contact_info_icon') : '';
                            $contact_info = get_sub_field('contact_info') ? get_sub_field('contact_info') : '';
                            $animation_delay = get_sub_field('contact_info_animation_delay') ? get_sub_field('contact_info_animation_delay') : '';

                        ?>
                            <!-- Contact Info Item Start -->
                            <div class="contact-info-item wow fadeInUp" data-wow-delay="<?php echo esc_attr($animation_delay); ?>">
                                <!-- Icon Box Start -->
                                <div class="icon-box">
                                    <img src="<?php echo esc_url($contact_info_icon['url']); ?>" alt="<?php echo esc_attr($contact_info_icon['alt']); ?>">
                                </div>
                                <!-- Icon Box End -->

                                <!-- Contact Info Content Start -->
                                <div class="contact-info-content">
                                    <?php echo $contact_info; ?>
                                </div>
                                <!-- Contact Info Content End -->
                            </div>
                            <!-- Contact Info Item End -->
                        <?php endwhile; ?>

                        <!-- Contact Us social_platform Start -->
                        <?php $social_title = get_sub_field('social_title') ? get_sub_field('social_title') : ''; ?>
                        <div class="contact-info-social-list">
                            <span><?php echo $social_title; ?></span>
                            <?php if (have_rows('social_links')) : ?>
                                <ul>
                                    <?php while (have_rows('social_links')) : the_row();
                                        $social_platform = get_sub_field('social_platform') ? get_sub_field('social_platform') : '';
                                        $social_url = get_sub_field('social_url') ? get_sub_field('social_url') : '';
                                    ?>
                                        <li><a href="<?php echo esc_url($social_url); ?>" class="social-icon"><i class="fa-brands <?php echo esc_attr($social_platform); ?>"></i></a></li>

                                    <?php endwhile; ?>
                                </ul>
                                <!-- Contact Info Social List End -->
                        </div>
                    <?php endif; ?>
                    </div>
                    <!-- Contact Info Box End -->
                <?php endif; ?>
            </div>

            <div class="col-lg-7">
                <!-- Contact Form Start -->
                <?php
                $contact_form_supertitle = get_sub_field('contact_form_supertitle') ? get_sub_field('contact_form_supertitle') : '';
                $contact_form_title = get_sub_field('contact_form_title') ? get_sub_field('contact_form_title') : '';
                $contact_form_description = get_sub_field('contact_form_description') ? get_sub_field('contact_form_description') : '';
                $contact_form_shortcode = get_sub_field('contact_form_shortcode') ? get_sub_field('contact_form_shortcode') : '';

                ?>
                <div class="contact-us-form">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <p class="h3 wow fadeInUp"><?php echo $contact_form_supertitle; ?></p>
                        <h2 class="text-anime-style-2" data-cursor="-opaque"><?php echo $contact_form_title; ?></h2>
                        <p class="wow fadeInUp" data-wow-delay="0.25s"><?php echo $contact_form_description; ?></p>
                    </div>
                    <!-- Section Title End -->

                    <?php echo $contact_form_shortcode; ?>
                </div>
            </div>
        </div>
    </div>