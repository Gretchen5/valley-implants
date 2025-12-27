<?php

$superheading = get_sub_field('superheading');
$heading = get_sub_field('heading');
$description = get_sub_field('description');

?>

<section class="our-blog">
    <div class="row section-row">
        <div class="col-lg-12">
            <!-- Section Title Start -->
            <div class="section-title">
                <p class="h3 wow fadeInUp"><?php echo $superheading; ?></p>
                <h2 class="text-anime-style-3" data-cursor="-opaque"><?php echo $heading; ?></h2>
                <p class="wow fadeInUp" data-wow-delay="0.25s"><?php echo $description; ?></p>
            </div>
            <!-- Section Title End -->
        </div>
    </div>
    <?php
    $featured_posts = get_sub_field('featured_posts');
    if ($featured_posts): ?>
        <div class="row featured-posts">
            <?php foreach ($featured_posts as $post):
                setup_postdata($post); ?>
                <!-- Blog Item Start -->
                <div class="col-lg-6">
                    <div class="blog-item wow fadeInUp">
                        <?php if (has_post_thumbnail()): ?>
                            <!-- Post Featured Image Start-->
                            <div class="post-featured-image" data-cursor-text="View">
                                <figure>
                                    <a href="<?php the_permalink(); ?>" class="image-anime">
                                        <img src="<?php the_post_thumbnail('medium'); ?>" alt="post-image">
                                    </a>
                                </figure>
                            </div>
                            <!-- Post Featured Image End -->
                        <?php endif; ?>
                        <!-- post Item Body Start -->
                        <div class="post-item-body">
                            <!-- Post Item Content Start -->
                            <div class="post-item-content">
                                <h3><a href="<?php the_permalink(); ?>">The Importance of Regular Dental Check-Ups</a></h3>
                                <p><?php the_excerpt(); ?>The goal of our clinic is to provide friendly, caring dentistry.</p>
                            </div>
                            <!-- Post Item Content End -->
                            <!-- Post Readmore Button Start-->
                            <div class="post-item-btn">
                                <a href="<?php the_permalink(); ?>" class="redmore-btn">read more</a>
                            </div>
                            <!-- Post Readmore Button End-->
                        </div>
                    </div>
                    <!-- post Item Body End -->
                </div>
            <?php endforeach; ?>
            <?php wp_reset_postdata(); ?>
            <!-- Blog Item End -->
        </div>
    <?php endif; ?>
</section>