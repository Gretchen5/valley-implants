<?php
$supertitle = get_sub_field('supertitle') ? get_sub_field('supertitle') : '';
$title = get_sub_field('title') ? get_sub_field('title') : '';
$description = get_sub_field('description') ? get_sub_field('description') : '';
$image = get_sub_field('image') ? get_sub_field('image') : '';
$video_url = get_sub_field('video_url') ? get_sub_field('video_url') : '';
?>

<div class="we-provide">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <!-- We Provide Content Start -->
                <div class="we-provide-content">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <p class="h3 wow fadeInUp"><?php echo $supertitle; ?></p>
                        <h2 class="text-anime-style-3" data-cursor="-opaque"><?php echo $title; ?></h2>
                        <p class="wow fadeInUp" data-wow-delay="0.25s"><?php echo $description; ?></p>
                    </div>
                    <!-- Section Title End -->
                </div>
                <!-- We Provide Content End -->
            </div>

            <div class="col-lg-6">
                <!-- We Provide Image Video Start -->
                <div class="we-provide-image-video">
                    <!-- We Provide Image Start -->
                    <div class="we-provide-image">
                        <a href="<?php echo $video_url; ?>" class="popup-video" data-cursor-text="Play">
                            <figure class="reveal">
                                <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
                            </figure>
                        </a>
                    </div>
                    <!-- We Provide Image End -->

                    <!-- Video Play Button Start -->
                    <div class="video-play-button">
                        <a href="<?php echo $video_url; ?>" class="popup-video" data-cursor-text="Play">
                            <i class="fa-solid fa-play"></i>
                        </a>
                    </div>
                    <!-- Video Play Button End -->
                </div>
                <!-- We Provide Image Video End -->
            </div>

            <div class="col-lg-12">
                <!-- We Provide Box Start -->
                <div class="we-provide-box">
                    <div class="row">
                        <?php $i = 1;
                        if (have_rows('care_steps')) : ?>
                            <?php while (have_rows('care_steps')) : the_row();
                                $step_title = get_sub_field('step_title');
                                $step_description = get_sub_field('step_description');
                                $animation_delay = get_sub_field('animation_delay') ? get_sub_field('animation_delay') : '0s';
                            ?>
                                <!-- We Provide Item Start -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="we-provide-item wow fadeInUp" data-wow-delay="<?php echo $animation_delay; ?>">
                                        <div class="provide-item-no">
                                            <h3><?php echo $i; ?></h3>
                                        </div>
                                        <div class="provide-item-content">
                                            <h3><?php echo $step_title; ?></h3>
                                            <p><?php echo $step_description; ?></p>
                                        </div>
                                    </div>
                                    <!-- We Provide Item End -->
                                </div>
                            <?php $i++;
                            endwhile; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- We Provide Box End -->
            </div>
        </div>
    </div>
</div>