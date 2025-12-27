<?php
$heading = get_sub_field('heading');
$link = get_sub_field('link') ? get_sub_field('link') : '';

?>

<section class="section component--text-cards bg-gray-250">
    <div class="container">
        <h2 class="text-center"><?php echo $heading; ?></h2>
        <?php if (have_rows('text_repeater')) { ?>
            <div class="card-repeater-container pt-4 d-flex flex-wrap justify-content-center align-items-center align-items-center gap-4">
                <?php while (have_rows('text_repeater')) {
                    the_row();

                    $text_area = get_sub_field('text_area');

                ?>
                    <div class="card border-0 bg-transparent">
                        <div class="card-body text-center text-md-start d-flex flex-column justify-content-center align-items center p-4">
                            <p class="px-3 fw-body-semibold card-text text-center"><?php echo $text_area; ?></p>
                        </div>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>
        <?php if ($link) { ?>
            <div class="cta-button-container py-4 d-flex justify-content-center">
                <a class="cta-btn-primary" href="<?php echo $link['url']; ?>" target="<?php echo $link['target']; ?>"><?php echo $link['title']; ?></a>
            </div>
        <?php } ?>
    </div>

</section>