<?php

$image = get_sub_field('image') ? get_sub_field('image') : '';
$supertitle = get_sub_field('supertitle') ? get_sub_field('supertitle') : '';
$title = get_sub_field('title') ? get_sub_field('title') : '';
$description = get_sub_field('description') ? get_sub_field('description') : '';
$cta_button = get_sub_field('cta_button') ? get_sub_field('cta_button') : '';
$number_of_patients = get_sub_field('number_of_patients') ? get_sub_field('number_of_patients') : '';
$number_of_years = get_sub_field('number_of_years') ? get_sub_field('number_of_years') : '';

?>

<div class="about-us">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <!-- About Image Start -->
                <div class="about-image">
                    <div class="about-img">
                        <figure class="image-anime reveal">
                            <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
                        </figure>
                    </div>

                    <!-- Happy Patients Counter Start -->
                    <div class="happy-patients-counter">
                        <div class="happy-patients-counter-box">
                            <div class="icon-box">
                                <img src="<?php echo get_template_directory_uri(); ?>/_assets/images/icon-happy-patients.svg" alt="">
                            </div>

                            <div class="happy-patients-counter-content">
                                <h3><span class="counter"><?php echo $number_of_patients; ?></span>+</h3>
                                <p>happy patients</p>
                            </div>
                        </div>
                    </div>
                    <!-- Happy Patients Counter End -->
                </div>
                <!-- About Image End -->
            </div>
            <div class="col-lg-6">
                <!-- About Us Content Start -->
                <div class="about-us-content">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <p class="h3 wow fadeInUp"><?php echo $supertitle; ?></p>
                        <h2 class="text-anime-style-3" data-cursor="-opaque"><?php echo $title; ?></h2>
                        <p class="wow fadeInUp" data-wow-delay="0.25s"><?php echo $description; ?></p>
                    </div>
                    <!-- Section Title End -->

                    <!-- About Content Body Start -->
                    <div class="about-content-body">
                        <div class="row align-items-center">
                            <div class="col-md-7">
                                <!-- About Content List Start -->
                                <div class="about-content-list wow fadeInUp" data-wow-delay="0.5s">
                                    <?php if (have_rows('about_content_list')) : ?>
                                        <ul>
                                            <?php while (have_rows('about_content_list')) : the_row();
                                                $list_item = get_sub_field('list_item');
                                            ?>
                                                <li><?php echo esc_html($list_item); ?></li>
                                            <?php endwhile; ?>
                                        </ul>
                                    <?php endif; ?>
                                </div>
                                <!-- About Content List End -->
                            </div>

                            <div class="col-md-5">
                                <!-- About Content Box Start -->
                                <div class="experience-counter wow fadeInUp" data-wow-delay="0.5s">
                                    <div class="icon-box">
                                        <img src="<?php echo get_template_directory_uri(); ?>/_assets/images/icon-experience-year.svg" alt="">
                                    </div>
                                    <div class="experience-counter-content">
                                        <h3><span class="counter"><?php echo $number_of_years; ?></span>+</h3>
                                        <p>years of experience</p>
                                    </div>
                                </div>
                                <!-- About Content Box End -->
                            </div>
                        </div>
                    </div>
                    <!-- About Content Body End -->
                    <?php if ($cta_button) : ?>
                        <!-- About Content Btn Start -->
                        <div class="about-content-btn wow fadeInUp" data-wow-delay="0.75s">
                            <a href="<?php echo esc_url($cta_button['url']); ?>" class="btn-default"><?php echo $cta_button['title']; ?></a>
                        </div>
                        <!-- About Content Btn End -->
                    <?php endif; ?>
                </div>
                <!-- About Us Content End -->
            </div>
        </div>
    </div>
</div>