<?php
$heading = get_sub_field('heading');
$description = get_sub_field('description');
$heading_2 = get_sub_field('heading_2');
$description_2 = get_sub_field('description_2');

?>
<div class="dotted-line-card-repeater"></div>
<section class="component--card-repeater section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="heading-container text-center">
                    <?php if ($heading): ?>
                        <h2 class="heading pb-4"><?php echo $heading; ?></h2>
                    <?php endif; ?>
                    <?php if ($description): ?>
                        <p class="description col-md-10 col-12 mx-auto pb-4"><?php echo $description; ?></p>
                    <?php endif; ?>
                </div>

                <div class="card-repeater__cards row gap-3 pb-5 justify-content-center">
                    <?php if (have_rows('image_cards')): ?>
                        <?php while (have_rows('image_cards')): the_row();
                            $card_image = get_sub_field('card_image');
                            $card_heading = get_sub_field('card_heading');
                            $card_description = get_sub_field('card_description');
                        ?>
                            <div class="card col-md-5 col-lg-3 col-12 d-flex flex-column px-0 border-0">
                                <img src="<?php echo esc_url($card_image['url']); ?>" alt="<?php echo esc_attr($card_image['alt']); ?>">
                                <div class="card-body text-center">
                                    <h3 class="card-title text-secondary py-3 balboa-medium"><?php echo $card_heading; ?></h3>
                                    <p class="card-text text-wrap-balance"><?php echo $card_description; ?></p>
                                </div>

                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
                <div class="card-number-section pt-4">
                    <div class="heading-container pb-4 text-center">
                        <?php if ($heading_2): ?>
                            <h2 class="card-repeater__heading-2 pb-4"><?php echo $heading_2; ?></h2>
                        <?php endif; ?>
                        <?php if ($description_2): ?>
                            <p class="card-repeater__description-2 col-md-7 col-12 mx-auto pb-4"><?php echo $description_2; ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="card-number-repeater row gap-3 pb-5 justify-content-center align-items-center">
                        <?php if (have_rows('number_cards')): $count = 1; ?>
                            <?php while (have_rows('number_cards')): the_row();
                                $card_heading = get_sub_field('card_heading');
                                $card_description = get_sub_field('card_description');
                            ?>
                                <div class="card col-md-3 col-10 mx-auto mx-md-0 d-flex border-0 flex-row align-items-center justify-content-md-between justify-content-center px-0">
                                    <div class="card-number-container fw-body-semibold text-alternate col-4 col-md-2 fs-75 text-center"><?php echo $count; ?></div>
                                    <div class="card-body col-8 col-md-10">
                                        <h3 class="card-title fw-body-semibold fs-24 mb-0"><?php echo $card_heading; ?></h3>
                                        <p class="card-text lh-1 text-wrap-balance"><?php echo $card_description; ?></p>
                                    </div>

                                </div>
                            <?php $count++;
                            endwhile; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="dotted-line"></div>
</section>