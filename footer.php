	</main>
	<!-- Footer Start -->
	<footer class="main-footer">
		<div class="container">
			<!-- Footer Booking Box Start -->
			<div class="footer-booking-box">
				<div class="row align-items-center">
					<div class="col-lg-9">
						<!-- Footer Booking Title Start -->
						<div class="footer-booking-title">
							<h2>Your Healthier Smile Awaits - Schedule Now!</h2>
						</div>
						<!-- Footer Booking Title End -->
					</div>

					<div class="col-lg-3">
						<!-- Footer Booking Btn Start -->
						<div class="footer-booking-btn">
							<a href="#" class="btn-default btn-highlighted">Schedule a Consultation</a>
						</div>
						<!-- Footer Booking Btn End -->
					</div>
				</div>
			</div>
			<!-- Footer Booking Box End -->

			<?php
			$footer_logo = get_field('footer_logo', 'option') ? get_field('footer_logo', 'option') : '';

			?>

			<div class="row">
				<div class="col-lg-4 col-md-12">
					<!-- About Footer Start -->
					<div class="about-footer">
						<!-- Footer Logo Start -->
						<div class="footer-logo">
							<img src="<?php echo esc_url($footer_logo['url']); ?>" alt="<?php echo esc_attr($footer_logo['alt']); ?>">
						</div>
						<!-- Footer Logo End -->

						<!-- About Footer Content Start -->
						<div class="about-footer-content">
							<p><?php echo get_field('mission_statement', 'option'); ?></p>
						</div>
						<!-- Footer Social Links Start -->
						<div class="footer-social-links">
							<?php if (have_rows('footer_socials', 'option')) : ?>
								<ul>
									<?php while (have_rows('footer_socials', 'option')) : the_row();
										$social_link = get_sub_field('social_link') ? get_sub_field('social_link') : '';

									?>
										<li><a href="<?php echo $social_link['url']; ?>"><i class="fa-brands fa-<?php echo $social_link['title']; ?>"></i></a></li>
									<?php endwhile; ?>
								</ul>
							<?php endif; ?>
						</div>
						<!-- Footer Social Links End -->

					</div>
					<!-- About Footer End -->
				</div>

				<div class="col-lg-2 col-md-4 col-6">
					<!-- About Links Start -->
					<div class="footer-links">
						<h3>quick links</h3>
						<ul>
							<li><a href="#">home</a></li>
							<li><a href="#">about us</a></li>
							<li><a href="#">our services</a></li>
							<li><a href="#">contact us</a></li>
						</ul>
					</div>
					<!-- About Links End -->
				</div>

				<div class="col-lg-3 col-md-4 col-6">
					<!-- About Links Start -->
					<div class="footer-links">
						<h3>Services</h3>
						<ul>
							<li><a href="#">dental care</a></li>
							<li><a href="#">cosmetic dentistry</a></li>
							<li><a href="#">dental implants</a></li>
							<li><a href="#">teeth whitening</a></li>
						</ul>
					</div>
					<!-- About Links End -->
				</div>

				<div class="col-lg-3 col-md-4 col-12">
					<!-- Footer Contact Info Box Start -->
					<div class="footer-links footer-contact-box">
						<h3>contact info</h3>
						<!-- Info Box Start -->
						<div class="footer-info-box">
							<!-- Icon Box Start -->
							<div class="icon-box">
								<i class="fa-solid fa-phone"></i>
							</div>
							<!-- Icon Box End -->
							<?php echo get_field('footer_phone_numbers', 'option'); ?>
						</div>
						<!-- Info Box End -->

						<!-- Info Box Start -->
						<div class="footer-info-box">
							<!-- Icon Box Start -->
							<div class="icon-box">
								<i class="fa-solid fa-envelope"></i>
							</div>
							<!-- Icon Box End -->
							<p><?php echo get_field('footer_email_address', 'option'); ?></p>
						</div>
						<!-- Info Box End -->

						<!-- Info Box Start -->
						<div class="footer-info-box">
							<!-- Icon Box Start -->
							<div class="icon-box">
								<i class="fa-solid fa-location-dot"></i>
							</div>
							<!-- Icon Box End -->
							<p><?php echo get_field('footer_address', 'option'); ?></p>
						</div>
						<!-- Info Box End -->
					</div>
					<!-- Footer Contact Info Box End -->
				</div>
			</div>

			<!-- Footer Copyright Section Start -->
			<div class="footer-copyright">
				<div class="row align-items-center">
					<div class="col-lg-12">
						<!-- Footer Copyright Start -->
						<div class="footer-copyright-text">
							<p>© <?php echo get_bloginfo('name'); ?> <?php echo date('Y'); ?> | All rights reserved.</p>
						</div>
						<!-- Footer Copyright End -->
					</div>
				</div>
			</div>
			<!-- Footer Copyright Section End -->
		</div>
	</footer>
	<!-- Footer End -->
	</div><!-- /#wrapper -->
	<?php
	wp_footer();
	?>

	</body>

	</html>