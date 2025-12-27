<?php

$heading = get_sub_field('heading');
$sub_heading = get_sub_field('sub_heading');
$description = get_sub_field('description');
$below_cta = get_sub_field('below_cta');
$link = get_sub_field('link') ? get_sub_field('link') : '';
?>

<section class="section component--roi-section">
    <div class="container">
        <div class="heading-container col-12 col-lg-8 mx-auto">
            <h2 class="text-secondary balboa-ulight text-center"><?php echo $heading; ?></h2>
            <h3 class="text-alternate text-center"><?php echo $sub_heading; ?></h3>
            <p class="text-center"><?php echo $description; ?></p>
        </div>
        <?php if (have_rows('circle_cards')) { ?>
            <div class="card-repeater-container pt-4 d-flex flex-wrap justify-content-center align-items-center align-items-center gap-4">
                <?php while (have_rows('circle_cards')) {
                    the_row();

                    $title = get_sub_field('title');
                    $description = get_sub_field('description');
                    $card_background_color = get_sub_field('card_background_color') ? 'background-color: ' . get_sub_field('card_background_color') . ';' : '';
                ?>
                    <div class="card border-0" style="<?php echo $card_background_color; ?>">
                        <div class="card-body text-center text-md-start d-flex flex-column justify-content-center align-items center p-4">
                            <h4 class="card-title balboa-bold text-white text-center"><?php echo $title; ?></h3>
                                <p class="px-3 fw-body-semibold card-text text-white text-center"><?php echo $description; ?></p>
                        </div>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>
        <div class="below-cta d-flex flex-column justify-content-center align-items-center pt-5">
            <p class="fw-body-bold-italic text-secondary text-center"><?php echo $below_cta; ?></p>
            <a class="cta-btn-primary" href="<?php echo $link['url']; ?>" target="<?php echo $link['target']; ?>"><?php echo $link['title']; ?></a>
        </div>
    </div>


</section>