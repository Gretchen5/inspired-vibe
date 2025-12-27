<?php
$heading = get_sub_field('heading');
$below_content_text_area = get_sub_field('below_content_text_area');
$link = get_sub_field('link') ? get_sub_field('link') : '';
?>


<section id="accordion" class="component--accordion section">
    <div class="accordion-container d-flex flex-column flex-md-row justify-content-center">
        <div class="accordion-wrapper col-12 col-md-10 bg-white pb-5 px-md-5">
            <h2><?php echo $heading; ?></h2>
            <div class="accordion accordion-flush panel-group mt-5" id="accordion" role="tablist" aria-multiselectable="true">
                <?php if (have_rows('accordion_repeater')) : $i = 1;
                    while (have_rows('accordion_repeater')) :
                        the_row();

                        $accordion_heading = get_sub_field('accordion_heading');
                        $tag_list = get_sub_field('tag_list');
                        $accordion_content = get_sub_field('accordion_content');
                        $image = get_sub_field('image') ? get_sub_field('image') : '';

                ?>
                        <div id="collapse<?php echo $i; ?>_container" class="accordion-item">
                            <div class="accordion-header pt-5" id="flush-heading<?php echo $i; ?>">
                                <p><?php echo $tag_list; ?></p>
                                <button class="accordion-button collapsed pt-0 px-0" type="button" data-bs-toggle="collapse" data-parent="#accordion" data-bs-target="#flush-collapse<?php echo $i; ?>" aria-expanded="false" aria-controls="flush-collapse<?php echo $i; ?>">

                                    <h3 class="mb-0"><?php echo $accordion_heading; ?></h3>
                                </button>
                            </div>
                            <div id="flush-collapse<?php echo $i; ?>" class="accordion-collapse collapse" aria-labelledby="flush-heading<?php echo $i; ?>" data-bs-parent="#accordion">
                                <div class="accordion-body pt-5">
                                    <div class="flexbox-container d-flex flex-column flex-md-row justify-content-center align-items-center gap-3">
                                        <div class="col-12 col-md-6"><?php echo $accordion_content; ?></div>
                                        <?php if ($image) { ?>
                                            <div class="col-12 col-md-6 d-flex justify-content-center"><img width="100%" src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>"></div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                <?php $i++;
                    endwhile;
                endif; ?>
            </div>
        </div>

    </div>
    <div class="below-accordion-container pt-5 d-flex flex-row align-items-center justify-content-center mx-auto">
        <p class="text-center"><?php echo $below_content_text_area; ?></p>
    </div>
    <?php if ($link) { ?>
        <div class="cta-button-container py-4 d-flex justify-content-center">
            <a class="cta-btn-primary" href="<?php echo $link['url']; ?>" target="<?php echo $link['target']; ?>"><?php echo $link['title']; ?></a>
        </div>
    <?php } ?>
</section>