<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<?php wp_head(); ?>


</head>

<?php
$navbar_scheme   = get_theme_mod('navbar_scheme', 'navbar-light bg-light'); // Get custom meta-value.
$navbar_position = get_theme_mod('navbar_position', 'static'); // Get custom meta-value.

$search_enabled  = get_theme_mod('search_enabled', '1'); // Get custom meta-value.
?>

<body <?php body_class(); ?>>

	<?php wp_body_open(); ?>

	<a href="#main" class="visually-hidden-focusable"><?php esc_html_e('Skip to main content', 'valley-implants'); ?></a>

	<div id="wrapper">

		<!-- Preloader Start -->
		<!-- <div class="preloader">
		<div class="loading-container">
			<div class="loading"></div>
			<div id="loading-icon"><img src="<?php echo get_template_directory_uri(); ?>/_assets/images/loader.svg" alt=""></div>
		</div>
	</div> -->
		<!-- Preloader End -->
		<?php

		$header_logo_sticky = get_field('header_logo_sticky', 'option');
		$header_logo_primary = get_field('header_logo_primary', 'option');

		?>
		<!-- Header Start -->
		<header class="main-header">
			<div class="header-sticky">
				<nav class="navbar navbar-expand-lg">
					<div class="container">
						<!-- Logo Start -->
						<a class="navbar-brand" href="/">
							<img width="100%" height="100px" src="<?php echo esc_url($header_logo_primary['url']); ?>" alt="<?php echo esc_attr($header_logo_primary['alt']); ?>">
						</a>
						<!-- Logo End -->

						<!-- Main Menu Start -->
						<div class="collapse navbar-collapse main-menu">
							<div class="nav-menu-wrapper">
								<ul class="navbar-nav mr-auto" id="menu">
									<li class="nav-item"><a class="nav-link" href="/">Home</a></li>
									<li class="nav-item"><a class="nav-link" href="/about">About Us</a></li>
									<li class="nav-item submenu"><a class="nav-link" href="/services">Services</a>
										<ul>
											<li class="nav-item"><a class="nav-link" href="/services-details">Service Details</a></li>
											<li class="nav-item"><a class="nav-link" href="/blog">Blog</a></li>
										</ul>
									</li>
									<li class="nav-item submenu"><a class="nav-link" href="/services">Patients</a>
										<ul>
											<li class="nav-item"><a class="nav-link" href="https://patientviewer.com/WebFormsGWT/GWT/WebForms/WebForms.html?DOID=119765&RKID=41753&WSDID=162263&NFID=162278&NFID=162281&ReturnURL=valleyimplantsurgery.com" target="_blank">New Patient Registration</a></li>
											<li class="nav-item"><a class="nav-link" href="https://www.carecredit.com/apply/" target="_blank">CareCredit Financing</a></li>
											<li class="nav-item"><a class="nav-link" href="/insurance">Insurance</a></li>
										</ul>
									</li>
									<li class="nav-item"><a class="nav-link" href="/contact">Contact Us</a></li>
									<li class="nav-item highlighted-menu"><a class="nav-link" href="/schedule-appointment">Book Appointment</a></li>
								</ul>
							</div>
							<!-- Let’s Start Button Start -->
							<div class="header-btn d-inline-flex">
								<a href="/schedule-appointment" class="btn-default btn-highlighted">book appointment</a>
							</div>
							<!-- Let’s Start Button End -->
						</div>
						<!-- Main Menu End -->
						<div class="navbar-toggle"></div>
					</div>
				</nav>
				<div class="responsive-menu"></div>
			</div>
		</header>
		<!-- Header End -->


		<main id="main" class="main-container" <?php if (isset($navbar_position) && 'fixed_top' === $navbar_position) : echo ' style="padding-top: 100px;"';
												elseif (isset($navbar_position) && 'fixed_bottom' === $navbar_position) : echo ' style="padding-bottom: 100px;"';
												endif; ?>>