<?php
$supertitle = get_sub_field('supertitle') ? get_sub_field('supertitle') : '';
$title = get_sub_field('title') ? get_sub_field('title') : '';
$description = get_sub_field('description') ? get_sub_field('description') : '';
$cta_button = get_sub_field('cta_button') ? get_sub_field('cta_button') : '';
?>

<div class="our-process">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="our-process-content">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <p class="h3 wow fadeInUp"><?php echo $supertitle; ?></p>
                        <h2 class="text-anime-style-3" data-cursor="-opaque"><?php echo $title; ?></h2>
                        <p class="wow fadeInUp" data-wow-delay="0.25s"><?php echo $description; ?></p>
                    </div>
                    <!-- Section Title End -->


                    <?php if ($cta_button) : ?>
                        <!-- Section Button Start -->
                        <div class="section-btn wow fadeInUp" data-wow-delay="0.5s">
                            <a href="<?php echo esc_url($cta_button['url']); ?>" class="btn-default"><?php echo $cta_button['title']; ?></a>
                        </div>
                        <!-- Section Button End -->
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-6">

                <?php if (have_rows('process_steps')) : ?>
                    <!-- Our Process List Start -->
                    <div class="our-process-list wow fadeInUp" data-wow-delay="0.25s">
                        <?php while (have_rows('process_steps')) : the_row();
                            $icon = get_sub_field('icon');
                            $step_title = get_sub_field('step_title');
                            $step_description = get_sub_field('step_description');
                        ?>
                            <!-- Process Item Start -->
                            <div class="our-process-item">
                                <div class="icon-box">
                                    <figure>
                                        <img src="<?php echo esc_url($icon['url']); ?>" alt="<?php echo esc_attr($icon['alt']); ?>">
                                    </figure>
                                </div>
                                <div class="process-item-content">
                                    <h3><?php echo $step_title; ?></h3>
                                    <p><?php echo $step_description; ?></p>
                                </div>
                            </div>
                            <!-- Process Item End -->
                        <?php endwhile; ?>
                    </div>
                <?php endif; ?>
                <!-- Our Process List End -->
            </div>
        </div>
    </div>
</div>