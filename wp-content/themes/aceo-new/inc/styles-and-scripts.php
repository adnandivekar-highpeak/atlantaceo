<?php

namespace ACEO;

// Styles and scripts.
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\styles_and_scripts' );

function styles_and_scripts() {

	wp_register_style( 'fonts', 'https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900', [], null, 'screen' );

	wp_register_style( 'css', get_template_directory_uri() . '/assets/dist/css/main.css', [], null, 'screen' );
	wp_register_script( 'js', get_template_directory_uri() . '/assets/dist/js/main.js', array('jquery', 'jquery-effects-core', 'jquery-ui-accordion'), null, true );

	wp_enqueue_style( 'fonts' );

	wp_enqueue_style( 'css' );
	wp_enqueue_script( 'js' );
	
}

// Removes Gutenberg assets.
add_action( 'wp_print_styles', function() {

	if ( ! is_admin() ) {
		wp_dequeue_style( 'wp-block-library' );
	}

} );
