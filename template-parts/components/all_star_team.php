<?php
$heading = get_sub_field('heading');
$text_area = get_sub_field('text_area');
$below_content_text_area = get_sub_field('below_content_text_area');
$link = get_sub_field('link') ? get_sub_field('link') : '';
$below_content_link = get_sub_field('below_content_link') ? get_sub_field('below_content_link') : '';
$heading_image = get_sub_field('heading_image') ? get_sub_field('heading_image') : '';
?>

<section class="component--all-star-team section scrolling-images-section">
    <div class="container">
        <div class="heading-wrapper row justify-content-between align-items-center mb-5">
            <div class="col-12 col-lg-9 text-center text-lg-start">
                <h2 class="balboa-light"><?php echo $heading; ?></h2>
                <p><?php echo $text_area; ?></p>
            </div>
            <div class="d-none d-lg-block col-lg-3">
                <div class="image-relative-container position-relative">
                    <img width="400px" height="auto" src="<?php echo $heading_image['url']; ?>" alt="">
                </div>
            </div>

        </div>
        <!-- Team Bio Image Section start -->
        <?php if (have_rows('team_members')) : ?>
            <div class="container-fluid px-0">
                <div class="row gx-0 gy-0 team-grid justify-content-center justify-content-lg-start">

                    <?php while (have_rows('team_members')) : the_row();
                        $photo = get_sub_field('photo') ? get_sub_field('photo') : '';
                        $team_member_name = get_sub_field('team_member_name');
                        $title = get_sub_field('title');
                        $bio = get_sub_field('bio');
                    ?>
                        <div class="col-9 col-md-6 col-lg-4 col-xxl-3 mb-4 mb-md-0">
                            <div class="flip-card h-100">
                                <div class="flip-inner" style="height: 100%;">
                                    <div class="flip-front d-flex justify-content-center">
                                        <?php if ($photo): ?>
                                            <img class="bio-image" src="<?php echo esc_url($photo['url']); ?>" alt="<?php echo esc_attr($photo['alt']); ?>">
                                        <?php endif; ?>
                                        <img src="/wp-content/uploads/2025/08/plus-icon.svg" class="plus-icon" alt="Plus Icon">
                                    </div>
                                    <div class="flip-back pt-4">
                                        <h3 class="team-member-name py-3"><?php echo esc_html($team_member_name); ?></h3>
                                        <p class="fw-body-bold"><?php echo esc_html($title); ?></p>
                                        <p><?php echo esc_html($bio); ?></p>
                                        <img src="/wp-content/uploads/2025/08/flip-card-icon.svg" class="back-icon d-lg-none" width="20" alt="Flip Card Icon">
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        <?php endif; ?>
        <!-- Team Bio Image Section end -->

        <div class="below-slider-section section text-center col-12 col-md-10 col-lg-6 d-flex flex-column justify-content-center align-items-center mx-auto">
            <p><?php echo $below_content_text_area; ?></p>
            <a href="<?php echo $below_content_link['url']; ?>" class="iv-btn"><?php echo $below_content_link['title']; ?></a>
        </div>

        <div class="scrolling-images-container">
            <div class="image-row">
                <div class="scrolling-images">
                    <?php
                    $top_slides = get_sub_field('top_slider');
                    if ($top_slides) :
                        foreach ($top_slides as $row) :
                            $top_slide_image = $row['top_slide_image'];
                            if ($top_slide_image): ?>
                                <img src="<?php echo esc_url($top_slide_image['url']); ?>" alt="<?php echo esc_attr($top_slide_image['alt']); ?>">
                            <?php endif;
                        endforeach;

                        // Duplicate for seamless scroll
                        foreach ($top_slides as $row) :
                            $top_slide_image = $row['top_slide_image'];
                            if ($top_slide_image): ?>
                                <img src="<?php echo esc_url($top_slide_image['url']); ?>" alt="<?php echo esc_attr($top_slide_image['alt']); ?>">
                    <?php endif;
                        endforeach;
                    endif; ?>
                </div>
            </div>
        </div>

        <!-- Bottom row of images (scrolling to the left) -->
        <div class="image-row two">
            <div class="scrolling-images reverse">
                <?php
                $bottom_slides = get_sub_field('bottom_slider');
                if ($bottom_slides) :
                    foreach ($bottom_slides as $row) :
                        $bottom_slide_image = $row['bottom_slide_image'];
                        if ($bottom_slide_image): ?>
                            <img src="<?php echo esc_url($bottom_slide_image['url']); ?>" alt="<?php echo esc_attr($bottom_slide_image['alt']); ?>">
                        <?php endif;
                    endforeach;

                    // Duplicate for seamless scroll
                    foreach ($bottom_slides as $row) :
                        $bottom_slide_image = $row['bottom_slide_image'];
                        if ($bottom_slide_image): ?>
                            <img src="<?php echo esc_url($bottom_slide_image['url']); ?>" alt="<?php echo esc_attr($bottom_slide_image['alt']); ?>">
                <?php endif;
                    endforeach;
                endif; ?>
            </div>
        </div>

    </div>
</section>