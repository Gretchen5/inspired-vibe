<?php

$heading = get_sub_field('heading');
$text_area = get_sub_field('text_area');
$image = get_sub_field('image') ? get_sub_field('image') : '';
$link = get_sub_field('link') ? get_sub_field('link') : '';
$closing_transition = get_sub_field('closing_transition') ? get_sub_field('closing_transition') : '';
?>

<section class="component--about-section position-relative">
    <div class="curve-shape position-relative">
        <img class="position-absolute" src="/wp-content/uploads/2024/09/curve_2_HomePage.png" alt="">
    </div>
    <div class="flexbox-container container d-flex flex-column flex-lg-row">
        <div class="content-container col-12 col-lg-6">
            <h2><?php echo $heading; ?></h2>
            <div class="about-content-container">
                <p class="pt-4 col-10"><?php echo $text_area; ?></p>
                <?php if (have_rows('list_item')) {

                ?>
                    <ul class="list-item list-unstyled pt-3">
                        <?php while (have_rows('list_item')) {
                            the_row();

                            $item = get_sub_field('item');

                        ?>
                            <li class="col-8 pb-4"><img width="35" class="me-2" src="/wp-content/uploads/2024/09/red-arrow-rt.svg" alt="red-arrow-rt"> <?php echo $item; ?></li>
                        <?php } ?>
                    </ul>
                <?php } ?>
                <?php if ($closing_transition) : ?>
                    <p class="col-10"><?php echo $closing_transition; ?></p>
                <?php endif; ?>
            </div>
            <?php if ($link) { ?>
                <div class="cta-button-container py-md-4 pb-5">
                    <a class="cta-btn-primary" href="<?php echo $link['url']; ?>" target="<?php echo $link['target']; ?>"><?php echo $link['title']; ?></a>
                </div>
            <?php } ?>
        </div>
        <div class="image-container col-12 col-lg-6">
            <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
        </div>
    </div>
</section>