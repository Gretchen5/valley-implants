<?php

$supertitle = get_sub_field('supertitle') ? get_sub_field('supertitle') : '';
$title = get_sub_field('title') ? get_sub_field('title') : '';
$description = get_sub_field('description') ? get_sub_field('description') : '';

?>

<div class="vision-mission">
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

                <!-- <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#vision" type="button" role="tab" aria-selected="true">our vision</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#mission" type="button" role="tab" aria-selected="false">our mission</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#approach" type="button" role="tab" aria-selected="false">value</button>
                        </li>
                    </ul> -->


                <!-- Sidebar Our Vision Mission Nav start -->
                <div class="our-projects-nav wow fadeInUp" data-wow-delay="0.25s">
                    <?php if (have_rows('tabs')) : ?>
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <?php
                            $i = 0;
                            while (have_rows('tabs')) : the_row();
                                $tab_id = get_sub_field('tab_id');
                                $tab_label = get_sub_field('tab_supertitle'); // or whatever you want to show
                                $active_class = ($i == 0) ? 'active' : '';
                            ?>
                                <li class="nav-item" role="presentation">
                                    <button
                                        class="nav-link <?php echo $active_class; ?>"
                                        id="tab-<?php echo esc_attr($i); ?>"
                                        data-bs-toggle="tab"
                                        data-bs-target="#<?php echo esc_attr($tab_id); ?>"
                                        type="button"
                                        role="tab"
                                        aria-controls="<?php echo esc_attr($tab_id); ?>"
                                        aria-selected="<?php echo ($i == 0) ? 'true' : 'false'; ?>">
                                        <?php echo esc_html($tab_label); ?>
                                    </button>
                                </li>
                            <?php
                                $i++;
                            endwhile;
                            ?>
                        </ul>
                    <?php endif; ?>
                </div>
                <!-- Sidebar Our Vision Mission Nav End -->

                <!-- Vision Mission Box Start -->
                <div class="vision-mission-box tab-content" id="myTabContent">
                    <!-- Our Vision Item Start -->
                    <?php if (have_rows('tabs')) :
                        $i = 0;
                        while (have_rows('tabs')) : the_row();
                            $tab_icon = get_sub_field('tab_icon') ? get_sub_field('tab_icon') : '';
                            $tab_supertitle = get_sub_field('tab_supertitle') ? get_sub_field('tab_supertitle') : '';
                            $tab_title = get_sub_field('tab_title') ? get_sub_field('tab_title') : '';
                            $tab_description_1 = get_sub_field('tab_description_1') ? get_sub_field('tab_description_1') : '';
                            $tab_description_2 = get_sub_field('tab_description_2') ? get_sub_field('tab_description_2') : '';
                            $image = get_sub_field('image') ? get_sub_field('image') : '';
                            $tab_id = get_sub_field('tab_id') ? get_sub_field('tab_id') : '';

                            $active_class = ($i == 0) ? 'show active' : '';
                    ?>
                            <div class="our-vision-item tab-pane fade <?php echo $active_class; ?>" id="<?php echo $tab_id; ?>" role="tabpanel">
                                <div class="row align-items-center">
                                    <div class="col-lg-6">
                                        <!-- Vision Mission Content Start -->
                                        <div class="vision-mission-content">
                                            <!-- Section Title Start -->
                                            <div class="section-title">
                                                <p class="h3 wow fadeInUp"><?php echo $tab_supertitle; ?></p>
                                                <h2 class="text-anime-style-3" data-cursor="-opaque"><?php echo $tab_title; ?></h2>
                                                <p class="wow fadeInUp" data-wow-delay="0.25s"><?php echo $tab_description_1; ?></p>
                                                <p class="wow fadeInUp" data-wow-delay="0.25s"><?php echo $tab_description_1; ?></p>
                                            </div>
                                            <!-- Section Title End -->
                                        </div>
                                        <!-- Vision Mission Content End -->
                                    </div>

                                    <div class="col-lg-6">
                                        <!-- Vision Image Start -->
                                        <div class="vision-image">
                                            <figure class="image-anime reveal">
                                                <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
                                            </figure>
                                        </div>
                                        <!-- Vision Image End -->
                                    </div>
                                </div>
                            </div>
                        <?php $i++;
                        endwhile; ?>
                    <?php endif; ?>
                    <!-- Our Vision Item End -->
                </div>
                <!-- Vision Mission Box End -->
            </div>
        </div>
    </div>
</div>