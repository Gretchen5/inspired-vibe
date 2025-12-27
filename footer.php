			</main><!-- /#main -->
			<section class="component--above-footer section free-guide" style="background-color: <?php echo get_field('free_guide_background_color', 'options'); ?>;">
				<div class="container">
					<div class="free-guide-wrapper d-flex flex-column justify-content-center align-items-center">
						<div class="image-wrapper">
							<div id="lottie-container" style="max-width: 400px; width: 100%; height: auto;"></div>
							<!-- <img style="max-width: 400px;" width="100%" height="auto" src="<?php echo get_field('burning_gif', 'options')['url']; ?>" alt="<?php echo get_field('burning_gif', 'options')['alt']; ?>"> -->
						</div>
						<div class="content-wrapper col-12 col-md-10 col-lg-8 d-flex flex-column justify-content-center align-items-center text-center">
							<?php if (get_field('free_guide_title', 'options')) { ?>
								<h4 class="text-white"><?php echo get_field('free_guide_title', 'options'); ?></h4>
							<?php } ?>
							<h2 class="text-secondary"><?php echo get_field('free_guide_heading', 'options'); ?></h2>
							<?php if (get_field('free_guide_text_area', 'options')) { ?>
								<p class="text-white"><?php echo get_field('free_guide_text_area', 'options'); ?></p>
							<?php } ?>
							<a class="iv-btn mt-3" href="<?php echo get_field('free_guide_link', 'options')['url']; ?>"><?php echo get_field('free_guide_link', 'options')['title']; ?></a>
						</div>
					</div>
				</div>
			</section>
			<section class="component--above-footer section call-to-action parallax-section" style="background-image: url('<?php echo get_field('cta_background_image', 'options'); ?>');">
				<div class="cta-overlay"></div>
				<div class="container">
					<div class="call-to-action-wrapper">
						<div class="content-wrapper d-flex flex-column justify-content-center align-items-center text-center">
							<h2 id="single-heading" class="text-white"><?php echo get_field('cta_heading', 'options'); ?></h2>
							<p class="text-white"><?php echo get_field('cta_text_area', 'options'); ?></p>
							<a class="iv-btn" href="<?php echo get_field('cta_link', 'options')['url']; ?>"><?php echo get_field('cta_link', 'options')['title']; ?></a>
						</div>
					</div>
				</div>
			</section>
			<footer id="footer" class="footer-area py-5" style="background-color: <?php echo get_field('footer_background_color', 'options'); ?>;">
				<div class="container">
					<div class="row justify-content-center justify-content-lg-between align-items-end">
						<div class="col-12 col-md-6">
							<div class="content-area-wrapper">
								<div class="footer-logo">
									<img src="<?php echo get_field('footer_logo', 'options')['url']; ?>" alt="<?php echo get_field('footer_logo', 'options')['alt']; ?>">
								</div>
								<div class="footer-text-area pt-4">
									<p class="text-white"><?php echo get_field('footer_text_area', 'options'); ?></p>
								</div>
							</div>
						</div>
						<div class="col-12 col-md-3">
							<div class="address-box text-white">
								<?php echo get_field('footer_address', 'options'); ?>
							</div>
						</div>
						<div class="col-12 col-md-3">
							<div class="contact-box text-white">
								<div class="social-box">
									<?php
									if (have_rows('footer_social', 'options')) {
										while (have_rows('footer_social', 'options')) {
											the_row();
											echo '<a href="' . get_sub_field('social_link', 'options')['url'] . '"><i class="fa-brands fa-' . get_sub_field('social_link', 'options')['title'] . '"></i></a>';
										}
									}
									?>
								</div>
								<?php echo get_field('footer_contact', 'options'); ?>
							</div>
						</div>
					</div>
				</div><!-- /.container -->
				<div class="row d-flex justify-content-center align-items-center text-center pt-5">
					<div class="col-md-6">
						<p class="text-white"><?php printf(esc_html__('&copy; %1$s %2$s. All rights reserved.', 'inspired-vibe'), wp_date('Y'), get_bloginfo('name', 'display')); ?></p>
					</div>
				</div><!-- /.row -->
			</footer><!-- /#footer -->
			</div><!-- /#wrapper -->
			<?php
			wp_footer();
			?>
			<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
			<script type="text/javascript" src="//code.jquery.com/jquery-1.11.0.min.js"></script>
			<script type="text/javascript" src="//code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
			<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/assets/plugins/slick/slick.min.js"></script>


			<script type="text/javascript">
				jQuery(document).ready(function($) {
					$('.marquee-slider').slick({
						slidesToShow: 1, // Show one item at a time
						slidesToScroll: 1,
						autoplay: true,
						autoplaySpeed: 0, // Remove pause between slides
						speed: 7000, // Adjust speed to make it continuous
						cssEase: 'linear', // Continuous effect
						infinite: true, // Loop the slider
						variableWidth: true, // Allow variable widths for each item
						arrows: false, // Hide arrows
						dots: false, // Hide dots
						pauseOnHover: false, // Keep scrolling on hover
						pauseOnFocus: false, // Keep scrolling on focus
					});
				});
				document.addEventListener("DOMContentLoaded", function() {
					const scrollContainers = document.querySelectorAll(".scrolling-images");

					scrollContainers.forEach(function(container) {
						const images = container.innerHTML;
						container.innerHTML += images; // Duplicate the image set for infinite scroll
						console.log(images);
					});
				});

				document.addEventListener('DOMContentLoaded', function() {
					// Get the marquee element
					const marquee = document.querySelector('.marquee');

					if (marquee) {
						// Duplicate the content of the marquee to make it seamless
						const marqueeContent = marquee.innerHTML;

						// Append the content again to create the endless effect
						marquee.innerHTML += marqueeContent;

						// Apply the marquee effect using CSS animation
						const style = document.createElement('style');
						style.innerHTML = `
							.marquee-container {
								overflow: hidden;
								position: relative;
								width: 100%;
							}

							.marquee {
								display: flex;
								white-space: nowrap;
								animation: marqueeScroll 30s linear infinite;
								will-change: transform;
							}

							@keyframes marqueeScroll {
								from {
									transform: translateX(0);
								}
								to {
									transform: translateX(-30%);
								}
							}
						`;
						document.head.appendChild(style);
					}
				});



				document.addEventListener('DOMContentLoaded', function() {
					// Initialize slick carousel for #slick-carousel
					if (document.querySelector('#slick-carousel')) {
						$('#slick-carousel').slick({
							dots: true,
							infinite: true,
							speed: 500,
							slidesToShow: 1,
							slidesToScroll: 1,
							autoplay: true,
							autoplaySpeed: 3000,
							arrows: true,
						});
					}

					// Initialize slick carousel for #slick-logo-carousel
					if (document.querySelector('#slick-logo-carousel')) {
						$('#slick-logo-carousel').slick({
							dots: false,
							infinite: true,
							speed: 500,
							slidesToShow: 5,
							slidesToScroll: 1,
							autoplay: true,
							autoplaySpeed: 3000,
							arrows: false,
						});
					}

					// Initialize slick carousel for #slick-logo-carousel
					if (document.querySelector('#slick-quote-carousel')) {
						$('#slick-quote-carousel').slick({
							dots: false,
							infinite: true,
							speed: 500,
							slidesToShow: 1,
							slidesToScroll: 1,
							autoplay: true,
							autoplaySpeed: 3000,
							arrows: false,
						});
					}
				});
			</script>
			<script>
				// Flip Card functionality for All Star Team component
				document.addEventListener('DOMContentLoaded', function() {
					const cards = document.querySelectorAll('.flip-card');
					console.log('[FlipCards] cards found:', cards.length);

					cards.forEach(card => {
						card.addEventListener('click', function() {
							if (window.innerWidth < 768) {
								this.classList.toggle('flipped');
								console.log('[FlipCards] toggled .flipped');
							}
						});
					});
				});
			</script>

			</script>
			</body>

			</html>