<?php

$heading = get_sub_field('heading');
$sub_heading = get_sub_field('sub_heading');
$link = get_sub_field('link') ? get_sub_field('link') : '';
$desktop_background_video = get_sub_field('desktop_background_video');
$mobile_image = get_sub_field('mobile_image');
$background_color = get_sub_field('background_color') ? 'background-color: ' . get_sub_field('background_color') . ';' : '';

?>

<section class="component--services-masthead position-relative overlay-alternate" style="background-image: url(<?php echo $mobile_image['url']; ?>);">
    <div class="curve-shape position-absolute d-none d-lg-block">
        <img src="/wp-content/uploads/2024/09/Curve_Short_WorkPage.png" alt="">
    </div>
    <div class="video-masthead" style="<?php echo $background_color; ?>">

        <div class="video-container w-100 h-100">
            <video class="w-100 position-absolute d-none d-lg-block" autoplay loop muted playsinline>
                <source src="<?php echo $desktop_background_video; ?>" type="video/mp4">
                Your browser does not support the video tag.
            </video>
            <div class="container my-auto">
                <div class="video-content-container container d-flex flex-column justify-content-center">
                    <h1 class="text-white"><?php echo $heading; ?></h1>
                    <p class="text-white col-12 col-md-10 col-lg-7"><?php echo $sub_heading; ?></p>
                    <?php if ($link) { ?>
                        <div class="cta-button-container py-4">
                            <a class="cta-btn-primary" href="<?php echo $link['url']; ?>" target="<?php echo $link['target']; ?>"><?php echo $link['title']; ?></a>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
</section>