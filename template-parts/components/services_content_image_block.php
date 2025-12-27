<?php

$image = get_sub_field('image');
$heading = get_sub_field('heading');
$text_area = get_sub_field('text_area');
$cta_button = get_sub_field('cta_button') ? get_sub_field('cta_button') : '';
$text_1 = get_sub_field('text_1');
$text_2 = get_sub_field('text_2');

?>


<section class="component--services-content-image-block py-5">
    <div class="container">
        <div class="flex-container d-flex flex-column flex-md-row gap-2 justify-content-center align-items-center">
            <div class="content-container col-12 col-md-7">
                <h2 class="text-alternate balboa-light"><?php echo $heading; ?></h2>
                <p><?php echo $text_area; ?></p>

                <?php if ($cta_button) { ?>
                    <div class="cta-button-container py-4">
                        <a class="cta-btn-primary" href="<?php echo $cta_button['url']; ?>" target="<?php echo $cta_button['target']; ?>"><?php echo $cta_button['title']; ?></a>
                    </div>
                <?php } ?>
            </div>
            <div class="img-and-text-container col-12 col-md-5">
                <div class="row d-flex flex-column flex-md-row justify-content-center align-items-center">
                    <?php if ($text_1) { ?>
                        <div class="img-container d-flex justify-content-end align-items-center col-12 col-md-5">
                            <?php if ($image) { ?>
                                <img width="100%" src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
                            <?php } ?>
                        </div>
                        <div class="text-container col-12 col-md-5">
                            <p class="h2"><?php echo $text_1; ?></p>
                            <hr class="text-primary opacity-1 w-75">
                            <p class="h2"><?php echo $text_2; ?></p>
                        </div>
                    <?php } else { ?>
                        <div class="img-container d-flex justify-content-end align-items-center">
                            <?php if ($image) { ?>
                                <img width="100%" src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
                            <?php } ?>
                        </div>
                    <?php } ?>
                </div>


            </div>
        </div>
    </div>
</section>