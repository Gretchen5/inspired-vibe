<?php
$heading = get_sub_field('heading');
$cta_button = get_sub_field('cta_button') ? get_sub_field('cta_button') : '';

?>

<section class="component--our-services-cards section pt-75 bg-secondary">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <?php if ($heading) : ?>
                    <div class="heading-container text-center pb-4">
                        <h2 class="balboa-light fs-60-clamp-2 text-white text-center pb-5 star-after position-relative d-inline-block"><?php echo $heading; ?></h2>
                    </div>
                <?php endif; ?>
                <div class="service-cards row gap-4 pb-5 justify-content-center">
                    <?php if (have_rows('services_cards')): ?>
                        <?php while (have_rows('services_cards')): the_row();
                            $icon = get_sub_field('icon');
                            $card_heading = get_sub_field('card_heading');
                            $card_description = get_sub_field('card_description');

                        ?>
                            <div class="card col-lg-3 col-md-5 col-11 d-flex flex-column border-0 align-items-center text-center bg-lt-gray px-4 py-5 custom-white-shadow">
                                <img class="pb-5" width="80" src="<?php echo esc_url($icon['url']); ?>" alt="<?php echo esc_attr($icon['alt']); ?>">
                                <h3 class="fw-body-semibold fs-24"><?php echo $card_heading; ?></h3>
                                <p class="text-wrap-balance"><?php echo $card_description; ?></p>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
                <?php if ($cta_button): ?>
                    <div class="below-cta d-flex flex-column justify-content-center align-items-center pt-5">
                        <a class="cta-btn-primary" href="<?php echo $cta_button['url']; ?>" target="<?php echo $cta_button['target']; ?>"><?php echo $cta_button['title']; ?></a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>