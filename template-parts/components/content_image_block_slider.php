<section class="section component--content-image-block-slider bg-gray-250">
    <?php if (have_rows('slider')) { ?>
        <div id="slick-carousel" class="container slick-carousel">
            <?php while (have_rows('slider')) {
                the_row();

                $image = get_sub_field('image');
                $title = get_sub_field('title');
                $heading = get_sub_field('heading');
                $text_area = get_sub_field('text_area');
                $link = get_sub_field('link') ? get_sub_field('link') : '';
            ?>
                <div class="slide">
                    <div class="slide-flex-container d-flex flex-column flex-md-row gap-3 justify-content-center align-items-center">
                        <div class="slide-img-container col-12 col-md-5">
                            <?php if ($image) { ?>
                                <img width="100%" src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
                            <?php } ?>
                        </div>
                        <div class="slide-content-container col-12 col-md-5">
                            <h2 class="text-center text-md-start"><?php echo $title; ?></h2>
                            <h3 class="text-center text-md-start"><?php echo $heading; ?></h3>
                            <p class="text-center text-md-start"><?php echo $text_area; ?></p>

                            <?php if ($link) { ?>
                                <a href="<?php echo $link['url']; ?>" target="<?php echo $link['target']; ?>" class="slide-link d-flex justify-content-center justify-content-md-start"><?php echo $link['title']; ?> <img width="30" class="ms-1" src="/wp-content/uploads/2024/09/red-arrow-rt.svg" alt="red-arrow-rt"></a>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php } ?>
</section>