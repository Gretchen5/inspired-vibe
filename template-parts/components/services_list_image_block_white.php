<?php

$col_1_content = get_sub_field('column_1_content');
$col_2_heading = get_sub_field('column_2_heading');
$col_2_description = get_sub_field('column_2_description');
?>

<section class="component--services-list-image-block section">
    <div class="container pt-5">
        <div class="row gap-3 justify-content-center align-items-center">
            <div class="col-1-container col-12 col-lg-5">

                <?php if ($col_1_content) {
                    echo $col_1_content;
                } ?>
            </div>
            <div class="col-2-container col-12 col-lg-6">
                <?php if ($col_2_heading) : ?>
                    <h2 class="text-secondary fs-42 pb-4"><?php echo $col_2_heading; ?></h2>
                <?php endif; ?>
                <?php if ($col_2_description) : ?>
                    <p><?php echo $col_2_description; ?></p>
                <?php endif; ?>
                <?php if (have_rows('list_repeater')) : ?>
                    <ul class="services-white-list-repeater mb-0 list-unstyled px-0">
                        <?php while (have_rows('list_repeater')) : the_row();
                            $list_item_heading = get_sub_field('list_item_heading');
                            $list_item_description = get_sub_field('list_item_description');
                        ?>
                            <li class="pb-5 ps-0">
                                <h3 class="h5 fw-body-semibold text-secondary pb-3 mb-0 text-uppercase"><?php echo $list_item_heading; ?></h3>
                                <p class="mb-0"><?php echo $list_item_description; ?></p>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>