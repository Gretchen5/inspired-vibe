<?php

$image = get_sub_field('image') ? get_sub_field('image') : '';
$background_color = get_sub_field('background_color') ? 'background-color: ' . get_sub_field('background_color') . ';' : '';
$col_1_heading = get_sub_field('column_1_heading');
$col_1_description = get_sub_field('column_1_description');
$col_2_heading = get_sub_field('column_2_heading');

?>

<section class="component--services-list-image-block section" style="<?php echo $background_color; ?>">
    <div class="container">
        <div class="row gap-3 justify-content-center align-items-center">
            <div class="col-1-container col-12 col-lg-5 pt-4 pe-5 d-flex flex-column justify-content-center align-items-center align-items-lg-end">
                <?php if ($col_1_heading) : ?>
                    <h2 class="text-white text-center text-lg-end fs-42 pb-4"><?php echo $col_1_heading; ?></h2>
                <?php endif; ?>
                <?php if ($col_1_description) : ?>
                    <p class="fs-20 text-white text-center text-lg-end pb-5"><?php echo $col_1_description; ?></p>
                <?php endif; ?>
                <?php if ($image) : ?>
                    <img class="img-fluid" src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
                <?php endif; ?>
            </div>
            <div class="col-2-container col-12 col-lg-6 dotted-line pt-5 mt-5 mt-lg-0">
                <?php if ($col_2_heading) : ?>
                    <h2 class="text-white fs-42 pb-4 services-star-after-heading"><?php echo $col_2_heading; ?></h2>
                <?php endif; ?>
                <?php if (have_rows('list_repeater')) : ?>
                    <ul class="services-list-repeater pb-4 list-styled">
                        <?php while (have_rows('list_repeater')) : the_row();
                            $list_item_heading = get_sub_field('list_item_heading');
                            $list_item_description = get_sub_field('list_item_description');
                        ?>
                            <li class="pb-3 text-white ps-3">
                                <h3 class="h5 fw-body-semibold text-white pb-3 mb-0 text-uppercase"><?php echo $list_item_heading; ?></h3>
                                <p class="text-white"><?php echo $list_item_description; ?></p>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>