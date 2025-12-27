<?php
$background_color = get_sub_field('background_color') ? 'background-color: ' . get_sub_field('background_color') . ';' : '';
$heading = get_sub_field('heading');
$wave_image = get_sub_field('wave_image') ? get_sub_field('wave_image') : '';
$wave_bottom_bg_color = get_sub_field('wave_bottom_bg_color') ? 'background-color: ' . get_sub_field('wave_bottom_bg_color') . ';' : '';
?>

<section class="component--column-repeater" style="<?php echo esc_attr($wave_bottom_bg_color); ?>">
    <div class="bg pt-80" style="<?php echo esc_attr($background_color); ?>">
        <div class="container">
            <div class="row flex-column align-items-center justify-content-center gap-3 pt-3 position-relative z-1">
                <?php if ($heading) : ?>
                    <div class="heading-container col-12">
                        <h2 class="balboa-light text-center fs-40"><?php echo esc_html($heading); ?></h2>
                    </div>
                <?php endif; ?>
                <div class="row justify-content-center pt-3">
                    <?php
                    if (have_rows('column_repeater')) :
                        while (have_rows('column_repeater')) : the_row();
                            $heading = get_sub_field('heading');
                            $description = get_sub_field('description');
                            $border_selection = get_sub_field('border_selection');
                    ?>
                            <div class="each-card col-lg col-12 text-center p-3 mb-4 <?php echo esc_attr($border_selection); ?>">
                                <?php if ($heading) : ?>
                                    <h3><?php echo $heading; ?></h3>
                                <?php endif; ?>
                                <?php if ($description) : ?>
                                    <p><?php echo $description; ?></p>
                                <?php endif; ?>
                            </div>
                    <?php
                        endwhile;
                    endif;
                    ?>
                </div>
            </div>
        </div>
    </div>
    <?php if ($wave_image) : ?>
        <div class="wave-bg-image-mauve">
            <img class="w-100" src="<?php echo esc_url($wave_image['url']); ?>" alt="<?php echo esc_attr($wave_image['alt']); ?>">
        </div>
    <?php endif; ?>
</section>