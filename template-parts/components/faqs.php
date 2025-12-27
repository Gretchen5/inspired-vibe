<?php
$heading = get_sub_field('heading');
$background_color = get_sub_field('background_color') ? 'background-color: ' . get_sub_field('background_color') . ';' : '';
?>

<section class="component--services-faq py-80" style="<?php echo esc_attr($background_color); ?>">
    <div class="container">
        <div class="row flex-column align-items-center justify-content-center gap-3 pt-3">
            <?php if ($heading) : ?>
                <div class="heading-container col-11">
                    <h2 class="text-alternate balboa-light fs-60 text-capitalize col-xl-10 col-xxl-8 ps-0"><?php echo esc_html($heading); ?></h2>
                </div>
            <?php endif; ?>
            <?php
            if (have_rows('faq_repeater')) :
                while (have_rows('faq_repeater')) : the_row();

                    $question = get_sub_field('question');
                    $answer = get_sub_field('answer');
            ?>
                    <div class="each-row col-11 py-4 article-dotted-border">
                        <?php if ($question) : ?>
                            <h3 class="balboa-light text-capitalize"><?php echo $question; ?></h3>
                        <?php endif; ?>
                        <?php if ($answer) : ?>
                            <p><?php echo $answer; ?></p>
                        <?php endif; ?>
                    </div>
            <?php
                endwhile;
            endif;
            ?>
        </div>
    </div>
</section>