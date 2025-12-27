<?php

$heading = get_sub_field('heading');
$video_url = get_sub_field('video_url');
$wave_image = get_sub_field('wave_image') ? get_sub_field('wave_image') : '';

?>

<section class="video-single position-relative mb-200">
    <div class="bg-lt-gray pt-80 position-relative z-1">
        <div class="container">
            <div class="row">
                <div class="video-single-content col-12 mx-auto text-center">
                    <h2 class="video-single-title balboa-light fs-60-clamp-2 text-secondary text-center pb-5"><?php echo $heading; ?></h2>
                    <div class="video-single-wrapper d-flex justify-content-center">
                        <iframe src="<?php echo $video_url; ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php if ($wave_image) : ?>
        <div class="wave-bg-image-gray position-absolute bottom-0 left-0 w-100">
            <img class="w-100 d-block lh-0" src="<?php echo esc_url($wave_image['url']); ?>" alt="<?php echo esc_attr($wave_image['alt']); ?>">
        </div>
    <?php endif; ?>
</section>