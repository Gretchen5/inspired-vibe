<section class="section component--logo-rail bg-gray-250">
    <div class="dotted-line"></div>
    <div class="container">
        <?php if (have_rows('logo_rail')) { ?>
            <div id="slick-logo-carousel" class="slick-carousel">
                <?php while (have_rows('logo_rail')) {
                    the_row();

                    $logo = get_sub_field('logo');

                ?>
                    <div class="slide d-flex justify-content-center align-items-center">
                        <div class="slide-img-container d-flex justify-content-center align-items-center"> <?php if ($logo) { ?>
                                <img width="160px" src="<?php echo $logo['url']; ?>" alt="<?php echo $logo['alt']; ?>">
                            <?php } ?>
                        </div>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
</section>