<?php
$args = array(
    'post_type'      => 'post',  // Only pull blog posts
    'posts_per_page' => 3,       // Show 3 most recent posts
    'orderby'        => 'date',  // Order by newest first
    'order'          => 'DESC'
);

$recent_posts = new WP_Query($args);

$heading_color = get_sub_field('heading_color') ? 'color: ' . get_sub_field('heading_color') . ';' : '';
$heading = get_sub_field('heading') ? get_sub_field('heading') : 'OUR BLOG';

if ($recent_posts->have_posts()) : ?>
    <section class="component--recent-posts section bg-gray-100">
        <div class="container">
            <h2 class="text-center pb-5 fs-58" style="<?php echo $heading_color; ?>"><?php echo $heading; ?></h2>
            <div class="d-flex flex-column flex-md-row justify-content-center">
                <?php while ($recent_posts->have_posts()) : $recent_posts->the_post(); ?>
                    <div class="card mb-4 border-0 col-md-4 col-12 bg-transparent">
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="post-thumbnail">
                                <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('large'); ?></a>
                            </div>
                        <?php endif; ?>
                        <div class="card-body p-0">
                            <h3 class="post-display-card-title">
                                <a class="text-alternate fs-40" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>
                            <div class="entry-meta pb-3">
                                <?php
                                inspired_vibe_article_posted_on();
                                ?>
                            </div><!-- /.entry-meta -->
                            <p><?php echo wp_trim_words(get_the_content(), 20, '...'); ?></p>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
            <div class="cta-btn-container d-flex justify-content-center pt-4">
                <a href="/blog" class="cta-btn-primary">VIEW ALL BLOGS</a>
            </div>
        </div>
    </section>
<?php endif;
wp_reset_postdata();
?>