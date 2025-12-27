<?php

$image = get_sub_field('image');
$heading = get_sub_field('heading');
$text_area = get_sub_field('text_area');
$link = get_sub_field('link') ? get_sub_field('link') : '';

?>

<section class="component--content-image-block bg-secondary">
    <div class="container">
        <div class="flex-container d-flex flex-column flex-md-row gap-3 justify-content-center align-items-center">
            <div class="content-container col-12 col-md-5">
                <h2><?php echo $heading; ?></h2>
                <p><?php echo $text_area; ?></p>

                <?php if ($link) { ?>
                    <div class="cta-button-container py-4">
                        <a class="cta-btn-primary" href="<?php echo $link['url']; ?>" target="<?php echo $link['target']; ?>"><?php echo $link['title']; ?></a>
                    </div>
                <?php } ?>
            </div>
            <div class="img-container col-12 col-md-5 d-flex justify-content-center align-items-center">
                <?php if ($image) { ?>
                    <img width="90%" src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
                <?php } ?>
            </div>
        </div>
    </div>
</section>