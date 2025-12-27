<?php

/**
 * The template for displaying content in the index.php template.
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('col-10 article-dotted-border px-0 py-4'); ?>>
	<div class="card mb-4 border-0">
		<div class="card-body p-0">
			<div class="card-text entry-content d-flex flex-column flex-md-row gap-3">

				<?php
				if (has_post_thumbnail()) {
					echo '<div class="post-thumbnail col-12 col-md-4 px-0">' . get_the_post_thumbnail(get_the_ID(), 'large') . '</div>';
				} ?>

				<div class="post-content-container col-12 col-md-8">
					<h2 class="">
						<a class="text-alternate fs-40" href="<?php the_permalink(); ?>" title="<?php printf(esc_attr__('Permalink to %s', 'inspired-vibe'), the_title_attribute(array('echo' => false))); ?>" rel="bookmark"><?php the_title(); ?></a>
					</h2>
					<?php
					if ('post' === get_post_type()) :
					?>
						<div class="card-text entry-meta">
							<?php
							inspired_vibe_article_posted_on();

							// $num_comments = get_comments_number();
							// if (comments_open() && $num_comments >= 1) :
							// 	echo ' <a href="' . esc_url(get_comments_link()) . '" class="badge badge-pill bg-secondary float-end" title="' . esc_attr(sprintf(_n('%s Comment', '%s Comments', $num_comments, 'inspired-vibe'), $num_comments)) . '">' . $num_comments . '</a>';
							// endif;
							?>
						</div><!-- /.entry-meta -->
					<?php
					endif;
					?>

					<?php if (is_search()) {
						the_excerpt();
					} else {
						echo wp_trim_words(get_the_content(), 50, '...');
					}
					?>
					<?php wp_link_pages(array('before' => '<div class="page-link"><span>' . esc_html__('Pages:', 'inspired-vibe') . '</span>', 'after' => '</div>')); ?>
					<footer class="entry-meta-footer pt-3">
						<a href="<?php the_permalink(); ?>" class="cta-btn-primary"><?php esc_html_e('READ MORE', 'inspired-vibe'); ?></a>
					</footer><!-- /.entry-meta -->
				</div>

			</div><!-- /.card-text -->

		</div><!-- /.card-body -->
	</div><!-- /.col -->
</article><!-- /#post-<?php the_ID(); ?> -->