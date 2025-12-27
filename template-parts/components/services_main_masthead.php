<?php
$background_image = get_sub_field('background_image') ? 'background-image: url(' . get_sub_field('background_image')  . ');' : '';
$heading = get_sub_field('heading');
$sub_heading = get_sub_field('sub_heading');
$cta_button = get_sub_field('cta_button') ? get_sub_field('cta_button') : '';

?>

<section class="services-main-masthead">
    <div class="services-main-bg" style="<?php echo $background_image; ?>">
        <div class="container">
            <div class="services-main-content col-12 d-flex flex-column px-md-5 position-relative z-index-1 py-80">
                <h1 class="services-main-title text-white"><?php echo $heading; ?></h1>
                <p class="h1 services-main-text pt-3 text-white"><?php echo $sub_heading; ?></p>
                <?php if ($cta_button) : ?>
                    <div class="cta-button-container py-5">
                        <a class="cta-btn-primary" href="<?php echo esc_url($cta_button['url']); ?>" target="<?php echo esc_attr($cta_button['target']); ?>"><?php echo $cta_button['title']; ?></a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>