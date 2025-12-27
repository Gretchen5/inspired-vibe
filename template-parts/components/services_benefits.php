<?php

$heading = get_sub_field('heading');
$background_color = get_sub_field('background_color') ? 'background-color: ' . get_sub_field('background_color') . ';' : '';
$image = get_sub_field('image') ? get_sub_field('image') : '';
?>

<section class="component--services-benefits py-5" style="<?php echo $background_color; ?>">
    <div class="container py-3">
        <div class="content-block-wrapper d-flex flex-column align-items-center justify-content-center text-center">
            <?php if ($heading) : ?>
                <h2 class="text-secondary fs-42 pb-4"><?php echo $heading; ?></h2>
            <?php endif; ?>
            <?php if ($image) : ?>
                <img width="80%" src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
            <?php endif; ?>
        </div>
    </div>
</section>