<?php

$supertitle = get_sub_field('supertitle') ? get_sub_field('supertitle') : '';
$title = get_sub_field('title') ? get_sub_field('title') : '';
$description = get_sub_field('description') ? get_sub_field('description') : '';

?>

<div class="our-service">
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
            <?php if (have_rows('services')) : ?>
                <?php while (have_rows('services')) : the_row();
                    $service_icon = get_sub_field('service_icon') ? get_sub_field('service_icon') : '';
                    $service_title = get_sub_field('service_title');
                    $service_description = get_sub_field('service_description');
                    $service_link = get_sub_field('service_link') ? get_sub_field('service_link') : '';
                    $animation_delay = get_sub_field('animation_delay') ? get_sub_field('animation_delay') : '0s';
                ?>
                    <div class="col-lg-3 col-md-6">
                        <!-- Services Item Start -->
                        <div class="service-item wow fadeInUp" data-wow-delay="<?php echo $animation_delay; ?>">
                            <div class="icon-box">
                                <img src="<?php echo get_template_directory_uri(); ?>/_assets/images/icon-service-1.svg" alt="">
                            </div>
                            <div class="service-content">
                                <h3><?php echo $service_title; ?></h3>
                                <p><?php echo $service_description; ?></p>
                            </div>
                            <div class="service-btn">
                                <a href="<?php echo esc_url($service_link['url']); ?>" class="redmore-btn"><?php echo $service_link['title']; ?></a>
                            </div>
                        </div>
                        <!-- Services Item End -->
                    </div>

                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</div>