<?php

$heading = get_sub_field('heading');
$sub_heading = get_sub_field('sub_heading');
$link = get_sub_field('link') ? get_sub_field('link') : '';
$optional_small_text = get_sub_field('optional_small_text');
$desktop_background_video = get_sub_field('desktop_background_video');
$mobile_image = get_sub_field('mobile_image');
$background_color = get_sub_field('background_color') ? 'background-color: ' . get_sub_field('background_color') . ';' : '';

if ($desktop_background_video) {
    $video_class = "hero-video-background";
}
?>
<style>
    .hero-layout1 .hero-inner {
        position: relative;
        min-height: 850px;
        display: flex;
        align-items: center;
        background-color: var(--title-color);
        /* overflow: hidden; */
    }

    .hero-layout1 .hero-content {
        position: relative;
        z-index: 4;
        padding: 80px 0;
    }

    .hero-layout1 .hero-innertext {
        position: relative;
    }

    .hero-video-background {
        position: relative;
    }

    .hero-video-background .video-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        /* This will cover the entire area of the section without stretching the video */
        z-index: 1;
        /* Ensure the video stays in the background */
    }

    .video-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.25);
        /* Adjust opacity as needed */
        z-index: 2;
        /* Make sure this is above the video but below the text and buttons */
    }

    .hero-bg {
        background-attachment: fixed;
    }

    @media screen and (min-width: 768px) {
        .hero-bg {
            background-image: none !important;
        }
    }
</style>
<section class=" <?php echo $video_class; ?> ">
    <?php if ($desktop_background_video) { ?>
        <div class="curve-shape-home-masthead position-absolute">
            <img src="/wp-content/uploads/2024/09/Curve_Vertical_HomePage.png" alt="">
        </div>

        <video class="video-bg" autoplay loop muted>
            <source src="<?php echo $desktop_background_video; ?>" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        <div class="video-overlay"></div>
    <?php } ?>
    <div class="hero-layout1">
        <div>
            <div class="hero-inner">
                <div class="hero-bg" style="background-image: url(<?php echo $mobile_image['url']; ?>);"></div>
                <div class="container">
                    <div class="hero-content col-12 col-lg-10 d-flex flex-column text-left">
                        <h1 class="hero-title text-white"><?php echo $heading; ?></h1>
                        <p class="hero-text text-white"><?php echo $sub_heading; ?></p>
                        <?php if ($link) { ?>
                            <div class="cta-button-container py-4">
                                <a class="cta-btn-primary" href="<?php echo $link['url']; ?>" target="<?php echo $link['target']; ?>"><?php echo $link['title']; ?></a>
                            </div>
                        <?php } ?>
                        <?php if ($optional_small_text) : ?>
                            <small class="text-white mt-3 col-12 col-md-10"><?php echo $optional_small_text; ?></small>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>