<?php

/**
 * The template for displaying content in the single.php template.
 *
 */

$background_image = get_field('background_image') ? 'background-image: url(' . get_field('background_image')  . ');' : '';
?>

<section class="blog-masthead">
	<div class="blog-hero-bg single-post-hero-ht" style="<?php echo $background_image; ?>">
	</div>
</section>

<article id="post-<?php the_ID(); ?>" class="py-5">
	<div class="container">
		<header class="entry-header">
			<h1 class="h2 text-alternate fs-60"><?php the_title(); ?></h1>
			<?php
			if ('post' === get_post_type()) :
			?>
				<div class="entry-meta">
					<?php inspired_vibe_article_posted_on(); ?>
				</div><!-- /.entry-meta -->
			<?php
			endif;
			?>
		</header><!-- /.entry-header -->
		<div class="entry-content iv-single-post-entry-content">
			<?php

			the_content();

			wp_link_pages(array('before' => '<div class="page-link"><span>' . esc_html__('Pages:', 'inspired-vibe') . '</span>', 'after' => '</div>'));
			?>
		</div><!-- /.entry-content -->

		<?php
		edit_post_link(__('Edit', 'inspired-vibe'), '<span class="edit-link">', '</span>');
		?>

		<?php
		// Get the current post ID and category
		$post_id = get_the_ID();
		$categories = wp_get_post_categories($post_id);

		if (!empty($categories)) {
			$args = array(
				'category__in' => $categories, // Match categories
				'post__not_in' => array($post_id), // Exclude current post
				'posts_per_page' => 3, // Show 3 related posts
				'orderby' => 'date', // Order by latest
			);

			$similar_posts = new WP_Query($args);

			if ($similar_posts->have_posts()) : ?>
				<section class="similar-posts pt-5">
					<h2 class="text-center pb-4">SIMILAR POSTS</h2>
					<div class="d-flex flex-column flex-md-row justify-content-center">
						<?php while ($similar_posts->have_posts()) : $similar_posts->the_post(); ?>
							<div class="card mb-4 border-0 col-md-4 col-12">
								<?php
								if (has_post_thumbnail()) {
									echo '<div class="post-thumbnail">' . get_the_post_thumbnail(get_the_ID(), 'large') . '</div>';
								} ?>
								<div class="card-body p-0">
									<div class="card-text entry-content">
										<h3 class="post-display-card-title">
											<a class="text-alternate" href="<?php the_permalink(); ?>" title="<?php printf(esc_attr__('Permalink to %s', 'inspired-vibe'), the_title_attribute(array('echo' => false))); ?>" rel="bookmark"><?php the_title(); ?></a>
										</h3>
										<?php
										if ('post' === get_post_type()) :
										?>
											<div class="entry-meta pb-3">
												<?php
												inspired_vibe_article_posted_on();
												?>
											</div><!-- /.entry-meta -->
										<?php
										endif;
										?>

										<?php if (is_search()) {
											the_excerpt();
										} else {
											echo wp_trim_words(get_the_content(), 25, '...');
										}
										?>
										<?php wp_link_pages(array('before' => '<div class="page-link"><span>' . esc_html__('Pages:', 'inspired-vibe') . '</span>', 'after' => '</div>')); ?>


									</div><!-- /.card-text -->

								</div><!-- /.card-body -->
							</div><!-- /.card -->
						<?php endwhile; ?>
				<?php endif;
			wp_reset_postdata();
		}
				?>
					</div><!-- /.d-flex -->
					<div class="cta-btn-container d-flex justify-content-center pt-4">
						<a href="/blog" class="cta-btn-primary">VIEW ALL BLOGS</a>
					</div>
				</section>
	</div>
</article><!-- /#post-<?php the_ID(); ?> -->