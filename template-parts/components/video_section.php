<?php

$heading = get_sub_field('heading');
$video_embed = get_sub_field('video_embed');
$description = get_sub_field('description');
$background_color = get_sub_field('background_color') ? 'background-color: ' . get_sub_field('background_color') . ';' : '';

if(!$video_embed) {
	$ol_cols = 'col-12 flex-row';
} else {
	$ol_cols = 'col-12 col-md-4 flex-column';
}
?>

<section class="section component--video-section" style="<?php echo $background_color; ?>">
    <div class="container">
        <h2 class="balboa-bold text-center pb-2"><?php echo $heading; ?></h2>
        <div class="video-section-flexbox d-flex flex-column flex-md-row justify-content-center align-items-center gap-5">
			<?php if($video_embed) { ?>
            <div class="video-container col-12 col-md-6">
                <iframe width="100%" height="350" src="<?php echo $video_embed; ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
			<?php } ?>
            <div class="content-container <?php echo $ol_cols; ?> d-flex flex-wrap">
                <div class="col-12 col-lg-7 mx-auto pb-5">
					<p class="text-center"><?php echo $description; ?></p>
				</div>
                <?php if (have_rows('ordered_list')) {
                    $i = 1;
                ?>
                    <div class="ordered-list col-12 col-lg-9 d-flex flex-column flex-md-row gap-2 mx-auto">
                        <?php while (have_rows('ordered_list')) {
                            the_row();

                            $heading = get_sub_field('heading');
                            $tagline = get_sub_field('tagline');


                        ?>
                            <div class="d-flex justify-content-start justify-content-md-center gap-2 col-12 col-md-4 number-column-container">
                                <div class="number-container">
                                    <p class="balboa-medium mb-0 d-flex align-items-center" style="font-size: 90px;"><?php echo $i; ?></p>
                                </div>
                                <div class="list-items d-flex flex-column justify-content-center ps-2">
                                    <h3 class="mb-0"><?php echo $heading; ?></h3>
                                    <p class="mb-0"><?php echo $tagline; ?></p>
                                </div>
                            </div>
                        <?php $i++;
                        }
                        ?>
                    </div>
                <?php } ?>

            </div>
        </div>
    </div>

</section>