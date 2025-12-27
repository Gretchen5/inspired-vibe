<section class="section component--quote-block bg-gray-250">
    <div class="container">
    <img class="top-quote" src="/wp-content/uploads/2024/09/quotes.svg" alt="">
    <?php if (have_rows('quotes')) { ?>
        <div id="slick-quote-carousel" class="slick-carousel">
            <?php while (have_rows('quotes')) {
                the_row();
                $quote = get_sub_field('quote');
            ?>
                <div class="slide">

                    <div class="slide-flex-container d-flex flex-column flex-md-row gap-3 justify-content-center align-items-center">
                        <div class="slide-content-container col-12 col-md-5">

                            <p class="fs-24 fw-body-semibold-italic text-center"><?php echo $quote; ?></p>

                        </div>
                    </div>

                </div>
            <?php } ?>
        </div>
    <?php } ?>
    <img class="bottom-quote" src="/wp-content/uploads/2024/09/quotes.svg" alt="">
    </div>
</section>