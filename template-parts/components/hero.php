<?php

$hero_title = get_sub_field('hero_title');
$hero_subtitle = get_sub_field('hero_subtitle');
$hero_description = get_sub_field('hero_description');
$cta_button = get_sub_field('cta_button') ? get_sub_field('cta_button') : '';

?>

<div class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <!-- Hero Content Start -->
                <div class="hero-content">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h1 class="text-anime-style-3" data-cursor="-opaque"><?php echo $hero_title; ?></h1>
                        <p class="wow fadeInUp" data-wow-delay="0.25s"><?php echo $hero_subtitle; ?></p>
                    </div>
                    <!-- Section Title End -->

                    <!-- Hero Content Body Start -->
                    <div class="hero-content-body wow fadeInUp" data-wow-delay="0.5s">
                        <?php if (!empty($cta_button) && is_array($cta_button)) : ?>
                            <a href="<?php echo esc_url($cta_button['url']); ?>"
                                class="btn-default btn-highlighted"
                                target="<?php echo esc_attr($cta_button['target'] ?? '_self'); ?>">
                                <?php echo esc_html($cta_button['title']); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                    <!-- Hero Content Body End -->

                    <div class="section-title-2 text-white">
                        <p class="wow fadeInUp w-100" data-wow-delay="0.675s"><?php echo $hero_description; ?></p>
                    </div>


                    <?php if (have_rows('hero_features')) : ?>
                        <!-- Hero Content Footer Start -->
                        <div class="hero-content-footer">
                            <?php while (have_rows('hero_features')) : the_row();
                                $feature_text = get_sub_field('feature_text');
                                $feature_icon = get_sub_field('feature_icon') ? get_sub_field('feature_icon') : '';
                            ?>
                                <!-- Hero Footer Box Start -->
                                <div class="hero-footer-box wow fadeInUp" data-wow-delay="0.25s">
                                    <div class="icon-box">
                                        <img src="<?php echo esc_url($feature_icon['url']); ?>" alt="<?php echo esc_attr($feature_icon['alt']); ?>">
                                    </div>
                                    <div class="hero-footer-box-content">
                                        <p><?php the_sub_field('feature_text'); ?></p>
                                    </div>
                                </div>

                            <?php endwhile; ?>
                        </div>
                    <?php endif; ?>
                    <!-- Hero Footer Box End -->
                    <!-- Hero Content Footer End -->
                </div>
                <!-- Hero Content End -->
            </div>

            <div class="col-lg-6">

                <div class="hero-images">
                    <?php if (have_rows('hero_image_box')) :
                        while (have_rows('hero_image_box')) : the_row();
                            $start_number = get_sub_field('start_number');
                            $i = $start_number;
                    ?>

                            <!-- Hero Images Start -->
                            <!-- Hero Image Box Start -->
                            <div class="hero-image-box">
                                <?php
                                if (have_rows('hero_images')) : ?>
                                    <?php while (have_rows('hero_images')) : the_row();
                                        $image = get_sub_field('image') ? get_sub_field('image') : '';

                                    ?>
                                        <!-- Hero Image Start -->
                                        <div class="hero-img-<?php echo $i; ?>">
                                            <figure class="image-anime reveal">
                                                <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
                                            </figure>
                                        </div>
                                        <!-- Hero Image End -->
                                <?php $i++;
                                    endwhile;
                                endif; ?>
                            </div>
                            <!-- Hero Image Box End -->
                            <!-- Hero Image Box Start -->
                            <!-- Hero Image End -->
                    <?php endwhile;
                    endif; ?>
                </div>

            </div>
        </div>
    </div>
</div>