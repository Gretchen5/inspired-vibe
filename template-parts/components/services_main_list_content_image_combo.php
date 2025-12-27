<?php

// Services Main List fields
$heading_1 = get_sub_field('heading_1');
$subheading = get_sub_field('subheading');
$description = get_sub_field('description');


// Content Image Block fields
$image = get_sub_field('image');
$heading_2 = get_sub_field('heading_2');
$text_area = get_sub_field('text_area');
$cta_button = get_sub_field('cta_button') ? get_sub_field('cta_button') : '';

?>

<section class="component--services-main-list-content-image-combo pt-5">
    <div class="container">
        <div class="row">
            <div class="service-column col-12 py-4">
                <div class="service-item">
                    <h2 class="text-secondary balboa-light fs-60-clamp pb-3"><?php the_sub_field('heading_1'); ?></h2>
                    <p class="fs-20 fw-body-semibold-italic pb-3"><?php the_sub_field('subheading'); ?></p>
                    <?php if (have_rows('list_repeater')) : ?>
                        <ul class="services-row-repeater-arrow-list list-unstyled pb-4">
                            <?php while (have_rows('list_repeater')) : the_row();
                                $list_item = get_sub_field('list_item');
                            ?>
                                <?php if ($list_item) : ?>
                                    <li class="pb-3"><?php echo $list_item; ?></li>
                                <?php endif; ?>
                            <?php endwhile; ?>
                        </ul>
                    <?php endif; ?>
                    <?php if ($description) : ?>
                        <div class="description-container pb-3">
                            <p><?php echo $description; ?></p>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="dotted-line mt-5"></div>

            </div>

        </div>
    </div>
</section>

<section class="component--services-main-list-content-image-combo content-image-block py-5 mb-5">
    <div class="container">
        <div class="row">
            <div class="flex-container col-12 d-flex flex-column-reverse flex-md-row gap-3 justify-content-between align-items-center">
                <div class="content-container col-12 col-md-7">
                    <h2 class="text-secondary fs-60-clamp balboa-light"><?php echo $heading_2; ?></h2>
                    <div class="pb-5 pt-4"><?php echo $text_area; ?></div>
                    <?php if ($cta_button) : ?>
                        <a href="<?php echo esc_url($cta_button['url']); ?>" target="<?php echo esc_attr($cta_button['target']); ?>" class="cta-btn-primary"><?php echo $cta_button['title']; ?></a>
                    <?php endif; ?>

                </div>
                <div class="img-container col-12 col-md-4 d-flex justify-content-start align-items-center">
                    <?php if ($image) { ?>
                        <img width="90%" src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</section>