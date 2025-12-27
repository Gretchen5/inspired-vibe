<?php

$arrow = get_sub_field('arrow');
$cta_button = get_sub_field('cta_button') ? get_sub_field('cta_button') : '';

?>

<section class="component--services-row-repeater py-5">
    <div class="container py-3">
        <div class="growth-engagement-repeater">
            <?php if (have_rows('growth_engagement_repeater')) : ?>
                <div class="row">
                    <?php while (have_rows('growth_engagement_repeater')) : the_row();
                        $heading = get_sub_field('heading');
                        $subheading = get_sub_field('subheading');
                        $list_item_1 = get_sub_field('list_item_1');
                        $list_item_2 = get_sub_field('list_item_2');
                        $list_item_3 = get_sub_field('list_item_3');
                        $description = get_sub_field('description');
                        $border_selection = get_sub_field('border_selection');
                    ?>
                        <div class="service-column col-12 py-4">
                            <div class="service-item">
                                <h2 class="text-alternate balboa-light fs-42 pb-3"><?php the_sub_field('heading'); ?></h2>
                                <p class="text-uppercase fs-20 fw-body-bold"><?php the_sub_field('subheading'); ?></p>
                                <ul class="services-row-repeater-arrow-list list-unstyled pb-4">
                                    <?php if ($list_item_1) : ?>
                                        <li class="pb-3"><?php echo $list_item_1; ?></li>
                                    <?php endif; ?>
                                    <?php if ($list_item_2) : ?>
                                        <li class="pb-3"><?php echo $list_item_2; ?></li>
                                    <?php endif; ?>
                                    <?php if ($list_item_3) : ?>
                                        <li><?php echo $list_item_3; ?></li>
                                    <?php endif; ?>
                                </ul>
                                <?php if ($description) : ?>
                                    <div class="description-container">
                                        <p><?php echo $description; ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <?php if ($border_selection) : ?>
                                <div class="dotted-line mt-5"></div>
                            <?php endif; ?>

                        </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="cta-button-container d-flex flex-column align-items-center justify-content-center text-center">
            <?php if ($cta_button) : ?>
                <a href="<?php echo esc_url($cta_button['url']); ?>" target="<?php echo esc_attr($cta_button['target']); ?>" class="cta-btn-primary mt-3"><?php echo $cta_button['title']; ?></a>
            <?php endif; ?>
        </div>
    </div>
</section>