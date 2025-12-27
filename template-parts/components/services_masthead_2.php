<?php

$heading = get_sub_field('heading');
$subheading = get_sub_field('subheading');
$link = get_sub_field('link') ? get_sub_field('link') : '';
$image = get_sub_field('image');


?>

<section class="component--services-masthead-2">

    <div class="wave-image w-100 position-relative">
        <img class="position-absolute" width="100%" src="/wp-content/uploads/2025/08/Services_Banner_wave.png" alt="decorative bg image">
    </div>

    <div class="services-masthead-container container my-auto z-index-1">
        <div class="row flex-md-row flex-column-reverse justify-content-center align-items-center">
            <div class="col-12 col-md-6">
                <h1 class="balboa-xbold fs-70 lh-1"><?php echo $heading; ?></h1>
                <i class="lh-1"><?php echo $subheading; ?></i>
                <?php if ($link) { ?>
                    <div class="cta-button-container py-4">
                        <a class="cta-btn-primary" href="<?php echo esc_url($link['url']); ?>" target="<?php echo esc_attr($link['target']); ?>"><?php echo $link['title']; ?></a>
                    </div>
                <?php } ?>
            </div>
            <div class="star-image-container-col col-12 col-md-6">
                <div class="star-image-container img-container d-flex justify-content-center align-items-center position-relative z-index-1">
                    <img width="350" src="/wp-content/uploads/2024/09/IV-star_FINAL_2024-03.svg" alt="IV Star">
                </div>
            </div>
        </div>
        <div class="dotted-line"></div>
    </div>

</section>