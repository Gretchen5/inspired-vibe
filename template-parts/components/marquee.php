<?php
$heading = get_sub_field('heading');
$text_area = get_sub_field('text_area');
$link = get_sub_field('link') ? get_sub_field('link') : '';
?>

<style>
    .component--marquee {
    position: relative;
    overflow: hidden;
}

.marquee-slider {
    display: flex;
    align-items: center;
}

.marquee-item {
    display: inline-flex;
    align-items: center;
    margin-right: 20px;
    margin-bottom: 20px;
}

.marquee-item span {
    font-size: 35px;
    font-weight: normal;
    color: #333;
}

@media screen and (min-width: 992px) {
    .marquee-item span {
        font-size: 60px;
    }
}

.marquee-item img {
    display: inline-block;
    margin-left: 10px;
}

</style>
<section class="component--marquee pb-5">
    <h2 class="pb-4 text-center"><?php echo $heading; ?></h2>
    <div class="marquee-slider marquee-container">
        <?php if (have_rows('service_type')) { ?>
            <?php while (have_rows('service_type')) {
                the_row();
                $service = get_sub_field('service');
            ?>
                <div class="marquee-item d-flex align-items-center">
                    <span><?php echo $service; ?></span>
                    <img class="m-3" width="20" src="/wp-content/uploads/2024/09/red-dot.svg" alt="">
                </div>
            <?php } ?>
        <?php } ?>

    </div>
    <?php if ($link) { ?>
        <div class="cta-button-container d-flex justify-content-center py-2">
            <a class="cta-btn-primary" href="<?php echo $link['url']; ?>" target="<?php echo $link['target']; ?>"><?php echo $link['title']; ?></a>
        </div>
    <?php } ?>


</section>