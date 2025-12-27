<?php
$heading = get_sub_field('heading');
$superheading = get_sub_field('superheading');
$text_area = get_sub_field('text_area');
$below_card_text_area = get_sub_field('below_card_text_area');
$link = get_sub_field('link') ? get_sub_field('link') : '';

?>

<section class="section component--inspired-packages">
    <div class="container pb-5">
        <p class="superheading text-center mb-0"><?php echo $superheading; ?></p>
        <h2 class="text-center"><?php echo $heading; ?></h2>
        <p class="text-area text-center col-12 col-md-6 mx-auto"><?php echo $text_area; ?></p>
        <?php if (have_rows('circle_cards')) { ?>
            <div class="card-repeater-container pt-4 d-flex justify-content-center align-items-center align-items-center gap-4">
                <?php while (have_rows('circle_cards')) {
                    the_row();

                    $card_heading = get_sub_field('card_heading');
                    $text_area = get_sub_field('text_area');
                    $background_color = get_sub_field('background_color') ? 'background-color: ' . get_sub_field('background_color') . ';' : '';
                ?>
                    <div class="card border-0" style="<?php echo $background_color; ?>">
                        <div class="card-body text-center text-md-start d-flex flex-column justify-content-center align-items center p-4">
                            <h3 class="card-title balboa-bold text-center"><?php echo $card_heading; ?></h3>
                            <p class="px-4 fw-body-semibold card-text text-center"><?php echo $text_area; ?></p>
                        </div>
                        <img class="right-arrow" src="/wp-content/uploads/2024/09/red-arrow-thin.svg" alt="right-arrow">
                    </div>
                <?php } ?>
                <img class="arrow-box" src="/wp-content/uploads/2024/09/arrow-box.svg" alt="">
            </div>
        <?php } ?>
        <?php if ($below_card_text_area) : ?>
            <div class="below-card-container mt-5 pt-5 d-flex flex-row align-items-center justify-content-center mx-auto">
                <p class="plus-sign me-1">+</p>
                <p card="below-card-text text-center"><?php echo $below_card_text_area; ?></p>
            </div>
        <?php endif; ?>

    </div>

</section>