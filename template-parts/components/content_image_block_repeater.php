<?php
$heading = get_sub_field('heading');
$text_area = get_sub_field('text_area');
$link = get_sub_field('link') ? get_sub_field('link') : '';
?>

<section class="section component--content-image-block-repeater">
    <div class="dotted-line-1"></div>
    <div class="container">
        <div class="heading-wrapper pb-5">
            <h2 class="pb-3"><?php echo $heading; ?></h2>
            <p class="col-12 col-md-11"><?php echo $text_area; ?></p>
        </div>
        <?php if (have_rows('content_image_block')) { ?>
            <div class="flexbox-container d-flex flex-column gap-5">
                <?php while (have_rows('content_image_block')) {
                    the_row();
                    $heading = get_sub_field('heading');
                    $image = get_sub_field('image') ? get_sub_field('image') : '';
                    $text_area = get_sub_field('text_area');
                ?>
                    <div class="each-block col-12 d-flex flex-column flex-md-row gap-3">
                        <div class="image-container col-12 col-md-5">
                            <img width="100%" src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
                        </div>
                        <div class="content-container col-12 col-md-7 d-flex flex-column justify-content-center">
                            <h3><?php echo $heading; ?></h3>
                            <p class="col-12 col-md-11"><?php echo $text_area; ?></p>
                        </div>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
    <div class="dotted-line-2"></div>
</section>