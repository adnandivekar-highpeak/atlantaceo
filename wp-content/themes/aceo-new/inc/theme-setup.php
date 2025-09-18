<?php

namespace ACEO;

// Theme setup.
add_action( 'after_setup_theme', __NAMESPACE__ . '\theme_setup' );

function theme_setup() {

	add_theme_support( 'title-tag' );

	add_theme_support( 'bendras', [
		'acf:areng',
		'cleanup:areng',
		'leap-to:areng',
		'part:areng',
		'svg:areng',
	] );

	add_image_size( 'xxxl', 2880 );
	add_image_size( 'xxl', 1920 );
	add_image_size( 'xl', 1366 );
	add_image_size( 'l', 1280 );
	add_image_size( 'm', 1024 );
	add_image_size( 's', 768 );
	add_image_size( 'xs', 360 );

}

register_nav_menus( array(
    'primary' => __( 'Primary Menu', 'cc'),
    'secondary' => __( 'Secondary Menu', 'cc' ),
 ) );

add_theme_support( 'post-thumbnails' );

// Option pages.
acf_add_options_page( array(
	'page_title' => 'Options',
	'menu_title' => 'Options',
	'menu_slug'  => 'options',
	'position'   => '26',
	'icon_url'   => 'dashicons-edit',
) );


// SVG directory.
add_filter( 'bendras_svgs_dir', function() {
	return 'assets/dist/svg/';
} );

function jaotama_social_services() {

	return array(
		'email',
		'facebook',
		'linkedin',
		'twiiter',
	);

}

function jaotama_icon_prefix() {

	return 'share-';

}

function filter_ptags_on_images($content) {
    $content = preg_replace('/<p>\s*(<a .*>)?\s*(<img .* \/>)\s*(<\/a>)?\s*<\/p>/iU', '\1\2\3', $content);
    return preg_replace('/<p>\s*(<iframe .*>*.<\/iframe>)\s*<\/p>/iU', '\1', $content);
}
add_filter('acf_the_content', __NAMESPACE__ . '\filter_ptags_on_images');
add_filter('the_content', __NAMESPACE__ . '\filter_ptags_on_images');
