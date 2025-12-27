<div class="cta-contact-box">
    <div class="container">
        <?php if (have_rows('cta_sections')) : ?>
            <div class="row">
                <?php while (have_rows('cta_sections')) : the_row();
                    $icon = get_sub_field('icon') ? get_sub_field('icon') : '';
                    $title = get_sub_field('title');
                    $description = get_sub_field('description');
                    $animation_delay = get_sub_field('animation_delay') ? get_sub_field('animation_delay') : '0s';
                ?>
                    <div class="col-lg-4 col-md-6">
                        <!-- Cta Item Start -->
                        <div class="cta-contact-item wow fadeInUp" data-wow-delay="<?php echo $animation_delay; ?>">
                            <div class="icon-box">
                                <img src="<?php echo esc_url($icon['url']); ?>" alt="<?php echo esc_attr($icon['alt']); ?>">
                            </div>
                            <div class="cta-contact-content">
                                <h3><?php echo $title; ?></h3>
                                <p><?php echo $description; ?></p>
                            </div>
                        </div>
                        <!-- Cta Item End -->
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </div>
</div>