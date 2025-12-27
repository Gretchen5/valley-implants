<?php

$supertitle = get_sub_field('supertitle') ? get_sub_field('supertitle') : '';
$title = get_sub_field('title') ? get_sub_field('title') : '';
$description = get_sub_field('description') ? get_sub_field('description') : '';

?>

<div class="our-team">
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
        <?php if (have_rows('team_members')) : ?>
            <div class="row">
                <?php while (have_rows('team_members')) : the_row();

                    $team_member_name = get_sub_field('team_member_name') ? get_sub_field('team_member_name') : '';
                    $team_member_position = get_sub_field('team_member_position') ? get_sub_field('team_member_position') : '';
                    $team_member_photo = get_sub_field('team_member_photo') ? get_sub_field('team_member_photo') : '';
                ?>
                    <div class="col-lg-3 col-md-6">
                        <!-- Team Member Item Start -->
                        <div class="team-member-item wow fadeInUp">
                            <!-- Team Image Start -->
                            <div class="team-image">
                                <figure class="image-anime">
                                    <img src="<?php echo esc_url($team_member_photo['url']); ?>" alt="<?php echo esc_attr($team_member_photo['alt']); ?>">
                                </figure>
                                <?php if (have_rows('social_links')) : ?>

                                    <!-- Team Social social_platform Start -->
                                    <div class="team-social-icon">
                                        <ul>
                                            <?php while (have_rows('social_links')) : the_row();
                                                $social_platform = get_sub_field('social_platform') ? get_sub_field('social_platform') : '';
                                                $social_url = get_sub_field('social_url') ? get_sub_field('social_url') : '';
                                            ?>
                                                <li><a href="<?php echo esc_url($social_url); ?>" class="social-icon"><i class="fa-brands <?php echo esc_attr($social_platform); ?>"></i></a></li>

                                            <?php endwhile; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>
                                <!-- Team Social Icon End -->
                            </div>
                            <!-- Team Image End -->

                            <!-- Team Content Start -->
                            <div class="team-content">
                                <h3><?php echo $team_member_name; ?></h3>
                                <p><?php echo $team_member_position; ?></p>
                            </div>
                            <!-- Team Content End -->
                        </div>
                        <!-- Team Member Item End -->
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
        <!-- Team Member List End -->
    </div>
</div>