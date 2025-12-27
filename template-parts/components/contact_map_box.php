<?php

$supertitle = get_sub_field('supertitle') ? get_sub_field('supertitle') : '';
$title = get_sub_field('title') ? get_sub_field('title') : '';
$description = get_sub_field('description') ? get_sub_field('description') : '';
$google_map = get_sub_field('google_map') ? get_sub_field('google_map') : '';

?>

<div class="contact-us">
    <div class="container">
        <div class="row section-row">
            <div class="col-lg-12">
                <!-- Section Title Start -->
                <div class="section-title">
                    <p class="h3 wow fadeInUp"><?php echo $supertitle; ?></p>
                    <h2 class="text-anime-style-3" data-cursor="-opaque"><?php echo $title; ?></h2>
                    <p class="wow fadeInUp" data-wow-delay="0.25s"><?php echo $description; ?></p>
                </div>
                <!-- Section Title End -->
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">

                <?php if (have_rows('cta_cards')) : ?>
                    <!-- Contact Info Box Start -->
                    <div class="contact-info-box">
                        <?php while (have_rows('cta_cards')) : the_row();
                            $icon = get_sub_field('icon') ? get_sub_field('icon') : '';
                            $card_title = get_sub_field('card_title');
                            $card_description = get_sub_field('card_description');
                            $animation_delay = get_sub_field('animation_delay') ? get_sub_field('animation_delay') : '0s';
                        ?>

                            <!-- Cta Item Start -->
                            <div class="contact-info-item wow fadeInUp" data-wow-delay="<?php echo $animation_delay; ?>">
                                <div class="icon-box">
                                    <img src="<?php echo esc_url($icon['url']); ?>" alt="<?php echo esc_attr($icon['alt']); ?>">
                                </div>
                                <div class="contact-info-content">
                                    <h3><?php echo $card_title; ?></h3>
                                    <p><?php echo $card_description; ?></p>
                                </div>
                            </div>
                            <!-- Cta Item End -->

                        <?php endwhile; ?>
                    </div>
                <?php endif; ?>
                <!-- Contact Info Box end-->
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <!-- Google Map Iframe Start -->
                <div class="google-map-iframe">
                    <?php echo $google_map; ?>
                </div>
                <!-- Google Map Iframe End -->
            </div>
        </div>
    </div>
</div>