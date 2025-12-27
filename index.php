<?php

/**
 * Template Name: Blog Index
 * Description: The template for displaying the Blog index /blog.
 *
 */

get_header();

$page_id = get_option('page_for_posts');
$background_image = get_field('background_image', 'options') ? 'background-image: url(' . get_field('background_image', 'options')  . ');' : '';
$heading = get_field('heading', 'options');
$sub_heading = get_field('sub_heading', 'options');
?>
<section class="blog-masthead">
	<div class="blog-hero-bg" style="<?php echo $background_image; ?>">
		<div class="container">
			<div class="blog-hero-content col-12 col-lg-10 d-flex flex-column px-md-5">
				<h1 class="blog-hero-title text-white"><?php echo $heading; ?></h1>
				<p class="h1 blog-hero-text text-white"><?php echo $sub_heading; ?></p>
			</div>
		</div>
	</div>
</section>
<div class="row">
	<div class="container">
		<div class="col-md-12">
			<?php
			echo apply_filters('the_content', get_post_field('post_content', $page_id));

			edit_post_link(__('Edit', 'inspired-vibe'), '<span class="edit-link">', '</span>', $page_id);
			?>
		</div><!-- /.col -->
		<div class="col-md-12">
			<?php
			get_template_part('archive', 'loop');
			?>
		</div><!-- /.col -->
	</div><!-- /.container -->
</div><!-- /.row -->
<?php
get_footer();
