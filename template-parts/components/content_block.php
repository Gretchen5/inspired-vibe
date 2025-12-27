<?php

$content_editor = get_sub_field('wysiwyg');
$background_color = get_sub_field('background_color') ? 'background-color: ' . get_sub_field('background_color') . ';' : '';

?>

<section class="component--content-block">
    <div class="background-color" style="<?php echo $background_color; ?>">

        <div class="container">
            <div class="content-block-wrapper d-flex flex-column align-items-center justify-content-center">
                <?php if ($content_editor) : ?>
                    <div class="content-editor-container">
                        <?php echo $content_editor; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</section>