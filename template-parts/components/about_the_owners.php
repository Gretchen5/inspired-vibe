<?php

$heading = get_sub_field('heading');
$text_area = get_sub_field('text_area');
// $desktop_image = get_sub_field('desktop_image') ? 'background-image: url(' . get_sub_field('desktop_image') . ');' : '';
$desktop_image = get_sub_field('desktop_image');
$below_content_link = get_sub_field('below_content_link') ? get_sub_field('below_content_link') : '';

$left_name = get_sub_field('left_name');
$left_title = get_sub_field('left_title');
$left_about = get_sub_field('left_about');

$right_name = get_sub_field('right_name');
$right_title = get_sub_field('right_title');
$right_about = get_sub_field('right_about');

?>

<section class="section component--about-the-owners">
    <div class="component-container py-5 mx-4 h-100 d-flex flex-column align-items-center position-relative">
        <div class="heading-wrapper container d-flex flex-column justify-content-center align-items-center">
            <h2><?php echo $heading; ?></h2>
            <p class="description col-12 col-xxl-8 pt-3 pb-4 pb-md-0"><?php echo $text_area; ?></p>
        </div>
        <div class="column-container d-flex flex-column flex-md-row justify-content-center justify-content-md-between">
            <div class="bio-column bio-left col-11 col-sm-9 col-md-3 py-4 d-flex flex-column justify-content-center justify-content-md-start">

                <h3 class="text-center text-md-start"><?php echo $left_name; ?></h3>
                <p class="bio-title text-center text-md-start"><?php echo $left_title; ?></p>
                <p class="bio-about col-12 col-lg-12 text-center text-md-start"><?php echo $left_about; ?></p>
            </div>
            <div class="image-container col-md-6 d-flex justify-content-center">
                <img width="90%" src="<?php echo $desktop_image; ?>" alt="">
            </div>
            <div class="bio-column bio-right col-11 col-sm-9 col-md-3 py-3 d-flex flex-column justify-content-center justify-content-md-start">

                <h3 class="text-center text-md-start"><?php echo $right_name; ?></h3>
                <p class="bio-title text-center text-md-start"><?php echo $right_title; ?></p>
                <p class="bio-about text-center text-md-start col-12 col-lg-12"><?php echo $right_about; ?></p>
            </div>
        </div>
        <?php if ($below_content_link) { ?>
            <div class="cta-button-container">
                <a class="cta-btn-primary" href="<?php echo $below_content_link['url']; ?>" target="<?php echo $below_content_link['target']; ?>"><?php echo $below_content_link['title']; ?></a>
            </div>
        <?php } ?>
    </div>

</section>