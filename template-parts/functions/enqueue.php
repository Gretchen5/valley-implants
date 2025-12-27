<?php
/**
 * Enqueue styles and scripts
 *
 * @package valley-implants
 */

if ( ! function_exists( 'valley_implants_enqueue_assets' ) ) {
    /**
     * Enqueue theme styles and scripts
     *
     * @return void
     */
    function valley_implants_enqueue_assets() {
        // Google Fonts
        wp_enqueue_style(
            'google-fonts',
            'https://fonts.googleapis.com/css2?family=Onest:wght@100..900&display=swap',
            array(),
            null
        );

        // Bootstrap CSS
        wp_enqueue_style(
            'bootstrap',
            get_template_directory_uri() . '/_assets/css/bootstrap.min.css',
            array(),
            '5.3.0'
        );

        // SlickNav CSS
        wp_enqueue_style(
            'slicknav',
            get_template_directory_uri() . '/_assets/css/slicknav.min.css',
            array(),
            '1.0.10'
        );

        // Swiper CSS
        wp_enqueue_style(
            'swiper',
            get_template_directory_uri() . '/_assets/css/swiper-bundle.min.css',
            array(),
            '8.4.7'
        );

        // Font Awesome
        wp_enqueue_style(
            'font-awesome',
            get_template_directory_uri() . '/_assets/css/all.css',
            array(),
            '6.4.0'
        );

        // Animate CSS
        wp_enqueue_style(
            'animate',
            get_template_directory_uri() . '/_assets/css/animate.css',
            array(),
            '4.1.1'
        );

        // Magnific Popup CSS
        wp_enqueue_style(
            'magnific-popup',
            get_template_directory_uri() . '/_assets/css/magnific-popup.css',
            array(),
            '1.1.0'
        );

        // Mouse Cursor CSS
        wp_enqueue_style(
            'mouse-cursor',
            get_template_directory_uri() . '/_assets/css/mousecursor.css',
            array(),
            '1.0.0'
        );

        // Custom CSS
        wp_enqueue_style(
            'valley-implants-custom',
            get_template_directory_uri() . '/_assets/css/custom.css',
            array(),
            wp_get_theme()->get('Version')
        );

        // jQuery (using WordPress bundled version)
        wp_enqueue_script('jquery');

        // Bootstrap JS
        wp_enqueue_script(
            'bootstrap',
            get_template_directory_uri() . '/_assets/js/bootstrap.min.js',
            array('jquery'),
            '5.3.0',
            true
        );

        // Validator JS
        wp_enqueue_script(
            'validator',
            get_template_directory_uri() . '/_assets/js/validator.min.js',
            array('jquery'),
            '1.0.0',
            true
        );

        // SlickNav JS
        wp_enqueue_script(
            'slicknav',
            get_template_directory_uri() . '/_assets/js/jquery.slicknav.js',
            array('jquery'),
            '1.0.10',
            true
        );

        // Swiper JS
        wp_enqueue_script(
            'swiper',
            get_template_directory_uri() . '/_assets/js/swiper-bundle.min.js',
            array('jquery'),
            '8.4.7',
            true
        );

        // Waypoints JS
        wp_enqueue_script(
            'waypoints',
            get_template_directory_uri() . '/_assets/js/jquery.waypoints.min.js',
            array('jquery'),
            '4.0.1',
            true
        );

        // CounterUp JS
        wp_enqueue_script(
            'counterup',
            get_template_directory_uri() . '/_assets/js/jquery.counterup.min.js',
            array('jquery', 'waypoints'),
            '1.0.0',
            true
        );

        // Magnific Popup JS
        wp_enqueue_script(
            'magnific-popup',
            get_template_directory_uri() . '/_assets/js/jquery.magnific-popup.min.js',
            array('jquery'),
            '1.1.0',
            true
        );

        // SmoothScroll JS
        wp_enqueue_script(
            'smoothscroll',
            get_template_directory_uri() . '/_assets/js/SmoothScroll.js',
            array('jquery'),
            '1.0.0',
            true
        );

        // Parallax JS
        wp_enqueue_script(
            'parallaxie',
            get_template_directory_uri() . '/_assets/js/parallaxie.js',
            array('jquery'),
            '1.0.0',
            true
        );

        // GSAP Core
        wp_enqueue_script(
            'gsap-core',
            get_template_directory_uri() . '/_assets/js/gsap.min.js',
            array(),
            '3.12.2',
            true
        );

        // GSAP ScrollTrigger
        wp_enqueue_script(
            'gsap-scrolltrigger',
            get_template_directory_uri() . '/_assets/js/ScrollTrigger.min.js',
            array('gsap-core'),
            '3.12.2',
            true
        );

        // GSAP SplitText
        wp_enqueue_script(
            'gsap-splittext',
            get_template_directory_uri() . '/_assets/js/SplitText.js',
            array('gsap-core'),
            '3.12.2',
            true
        );

        // MagicCursor JS - Must be loaded after jQuery and GSAP
        wp_enqueue_script(
            'magiccursor',
            get_template_directory_uri() . '/_assets/js/magiccursor.js',
            array('jquery', 'gsap-core'),
            '1.0.0',
            true
        );

        // YTPlayer JS
        wp_enqueue_script(
            'ytplayer',
            get_template_directory_uri() . '/_assets/js/jquery.mb.YTPlayer.min.js',
            array('jquery'),
            '3.3.8',
            true
        );

        // WOW JS
        wp_enqueue_script(
            'wow',
            get_template_directory_uri() . '/_assets/js/wow.js',
            array('jquery'),
            '1.3.0',
            true
        );

        // Custom JS
        wp_enqueue_script(
            'valley-implants-custom',
            get_template_directory_uri() . '/_assets/js/function.js',
            array('jquery'),
            wp_get_theme()->get('Version'),
            true
        );
    }
    add_action( 'wp_enqueue_scripts', 'valley_implants_enqueue_assets' );
} 