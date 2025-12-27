<div class="page-service-single">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <!-- Service Single Content Start -->
                <div class="service-single-content">
                    <?php if (have_rows('service_page_gallery')) : ?>
                        <!-- Service Single Slider Start -->
                        <div class="service-single-slider">
                            <div class="swiper">
                                <div class="swiper-wrapper">
                                    <?php while (have_rows('service_page_gallery')) : the_row();

                                        $image = get_sub_field('service_gallery_image') ? get_sub_field('service_gallery_image') : '';

                                    ?>
                                        <!-- Service Image Slide Start -->
                                        <div class="swiper-slide">
                                            <div class="service-slider-image">
                                                <figure>
                                                    <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
                                                </figure>
                                            </div>
                                        </div>
                                        <!-- Service Image Slide End -->
                                    <?php endwhile; ?>
                                </div>
                                <div class="swiper-pagination"></div>
                            </div>
                        </div>
                    <?php endif; ?>
                    <!-- Service Single Slider End -->

                    <!-- Service Entry Content Start -->

                    <div class="service-entry">
                        <?php if (have_rows('service_entry_repeater')) : ?>
                            <?php while (have_rows('service_entry_repeater')) : the_row();
                                $description = get_sub_field('service_entry_description') ? get_sub_field('service_entry_description') : '';

                            ?>
                                <?php echo $description; ?>
                            <?php endwhile; ?>
                        <?php endif; ?>
                        <!-- Service Entry Image Start -->
                        <div class="service-entry-image">
                            <div class="row align-items-center">
                                <div class="col-md-6 col-12">
                                    <!-- Service Entry Image Start -->
                                    <?php $service_entry_image = get_sub_field('service_entry_image') ? get_sub_field('service_entry_image') : ''; ?>
                                    <div class="service-entry-img">
                                        <figure class="image-anime reveal">
                                            <img src="<?php echo esc_url($service_entry_image['url']); ?>" alt="<?php echo esc_attr($service_entry_image['alt']); ?>">
                                        </figure>
                                    </div>
                                    <!-- Service Entry Image End -->
                                </div>
                                <?php if (have_rows('service_entry_list_repeater')) : ?>
                                    <div class="col-md-6 col-12">

                                        <div class="service-entry-list">
                                            <ul class="wow fadeInUp" data-wow-delay="0.8s">
                                                <?php while (have_rows('service_entry_list_repeater')) : the_row();
                                                    $list_item = get_sub_field('list_item') ? get_sub_field('list_item') : '';
                                                ?>
                                                    <li><?php echo $list_item; ?></li>
                                                <?php endwhile; ?>
                                            </ul>
                                        </div>
                                    </div>

                                <?php endif; ?>
                            </div>
                        </div>
                        <!-- Service Entry Image End -->
                        <?php $service_entry_post_content = get_sub_field('service_entry_post_content'); ?>
                        <p class="wow fadeInUp" data-wow-delay="0.4s"><?php echo $service_entry_post_content; ?></p>
                    </div>
                    <!-- Service Entry Content End -->

                    <!-- Service Single Faqs Start -->

                    <?php
                    $supertitle = get_sub_field('faq_supertitle') ? get_sub_field('faq_supertitle') : '';
                    $title = get_sub_field('faq_title') ? get_sub_field('faq_title') : '';

                    ?>
                    <div class="service-single-faqs">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <p class="h3 wow fadeInUp"><?php echo $supertitle; ?></p>
                            <h2 class="text-anime-style-2" data-cursor="-opaque"><?php echo $title; ?></h2>
                        </div>
                        <!-- Section Title End -->

                        <!-- Our Faqs Accordion Start -->
                        <?php if (have_rows('faq_accordion')) : ?>
                            <div class="our-faqs-accordion" id="faqsaccordion">
                                <?php
                                $index = 0;
                                while (have_rows('faq_accordion')) : the_row();
                                    $question = get_sub_field('faq_question');
                                    $answer = get_sub_field('faq_answer');
                                    $is_first = ($index === 0);
                                    $heading_id = 'faqheading' . ($index + 1);
                                    $collapse_id = 'faqcollapse' . ($index + 1);
                                    $delay = 0.25 * $index . 's';
                                ?>
                                    <div class="accordion-item wow fadeInUp" <?php echo !$is_first ? 'data-wow-delay="' . esc_attr($delay) . '"' : ''; ?>>
                                        <h2 class="accordion-header" id="<?php echo esc_attr($heading_id); ?>">
                                            <button class="accordion-button <?php echo !$is_first ? 'collapsed' : ''; ?>" type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#<?php echo esc_attr($collapse_id); ?>"
                                                aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>"
                                                aria-controls="<?php echo esc_attr($collapse_id); ?>">
                                                <?php echo esc_html($question); ?>
                                            </button>
                                        </h2>
                                        <div id="<?php echo esc_attr($collapse_id); ?>"
                                            class="accordion-collapse collapse <?php echo $is_first ? 'show' : ''; ?>"
                                            aria-labelledby="<?php echo esc_attr($heading_id); ?>"
                                            data-bs-parent="#faqsaccordion">
                                            <div class="accordion-body">
                                                <?php echo wp_kses_post($answer); ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php $index++;
                                endwhile; ?>
                            </div>
                        <?php endif; ?>
                        <!-- Our Faqs Accordion End -->
                    </div>
                    <!-- Service Single Faqs End -->
                </div>
                <!-- Service Single Content End -->
            </div>

            <div class="col-lg-4">
                <!-- Service Sidebar Start -->
                <div class="service-sidebar">
                    <!-- Service Categories List Start -->
                    <?php $services_category_list_title = get_sub_field('services_category_list_title');  ?>
                    <div class="service-catagery-list wow fadeInUp">
                        <h3><?php echo $services_category_list_title; ?></h3>
                        <?php if (have_rows('service_category_list_repeater')) : ?>
                            <ul>
                                <?php while (have_rows('service_category_list_repeater')) : the_row();
                                    $services_button = get_sub_field('services_button') ? get_sub_field('services_button') : '';

                                ?>
                                    <li><a href="<?php echo esc_url($services_button['url']); ?>"><?php echo esc_html($services_button['title']); ?></a></li>
                                <?php endwhile; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                    <!-- Service Categories List End -->

                    <!-- Working Time Box Start -->
                    <div class="working-time-box wow fadeInUp" data-wow-delay="0.25s">
                        <!-- Working Box Title Start -->
                        <div class="working-box-title">
                            <h3>Working Hours</h3>
                        </div>
                        <!-- Working Box Title End -->

                        <!-- Working Time List Start -->
                        <?php $working_hours = get_sub_field('working_hours'); ?>
                        <div class="working-time-list">
                            <?php echo $working_hours; ?>
                        </div>
                        <!-- Working Time List End -->
                    </div>
                    <!-- Working Time Box End -->

                    <!-- Section CTA Box Start -->
                    <?php
                    $cta_section_content = get_sub_field('cta_section_content');
                    $cta_box_icon = get_sub_field('cta_box_icon') ? get_sub_field('cta_box_icon') : '';
                    ?>
                    <div class="section-cta-box wow fadeInUp" data-wow-delay="0.5s">
                        <div class="icon-box">
                            <img src="<?php echo esc_url($cta_box_icon['url']); ?>" alt="<?php echo esc_attr($cta_box_icon['alt']); ?>">
                        </div>
                        <div class="section-cta-content">
                            <?php echo $cta_section_content; ?>
                        </div>
                    </div>
                    <!-- Section CTA Box End -->
                </div>
                <!-- Service Sidebar End -->
            </div>
        </div>
    </div>
</div>