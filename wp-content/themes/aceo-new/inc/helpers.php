<?php

namespace ACEO;

// Returns the link HTML.
function get_link( $selector, $class = null, $id = null, $html = '' ) {

	$field = get_field( $selector );

	$url   = esc_url( $field['url'] );
	$title = esc_html( $field['title'] );

	$target_html = $field['target'] ? ' target="' . esc_attr( $field['target'] ) . '"' : '';
	$class_html  = $class           ? ' class="'  . esc_attr( $class )           . '"' : '';
	$id_html     = $id              ? ' id="'     . esc_attr( $id )              . '"' : '';

	return '<a href="' . $url . '"' . $target_html . $class_html . $id_html . '>' . $title . $html . '</a>';

}

// Outputs the link HTML.
function the_link( $selector, $class = null, $id = null, $html = '' ) {

	echo get_link( $selector, $class, $id, $html );

}

// Returns a better image tag.
function get_img( $attachment_id, $default_size = 'full', $sizes = null, $srcset = null, $lazyload = false, $show_caption = false, $class = '' ) {

	if ( ! isset( $attachment_id ) || empty( $attachment_id ) ) {
		return '';
	}

	if ( is_array( $attachment_id ) ) {
		$attachment_id = $attachment_id['id'];
	}

	$src = wp_get_attachment_image_src( $attachment_id, $default_size );
	$alt = trim( strip_tags( get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ) ) );

	$default_url    = $src[0];
	$default_width  = $src[1];
	$default_height = $src[2];

	if ( is_null( $sizes ) ) {
		$sizes = '(max-width: ' . $default_width . 'px) ' . $default_width . 'px, 100vw';
	}

	$image_data = wp_get_attachment_metadata( $attachment_id );

	if ( is_null( $srcset ) ) {
		$srcset = array('xs', 's', 'm', 'l', 'xl', 'xxl', 'xxxl');
	}

	if ( is_array( $srcset ) ) {

		foreach ( $image_data['sizes'] as $key => $value ) {

			if ( ! in_array( $key, $srcset ) ) {

				unset( $image_data['sizes'][ $key ] );

			}

		}

	}

	$srcset = wp_calculate_image_srcset( array( $default_width, $default_height ), $default_url, $image_data, $attachment_id );

	$caption = wp_get_attachment_caption( $attachment_id );

	$output = '';

	if ( $caption && $show_caption ) {

		$output .= '<figure class="' . $class . '">';

	}

	if ( $lazyload ) {

		$output .= '<img class="lazy ' . $class . '" src="" data-src="' . $default_url . '" srcset="" data-srcset="' . $srcset . '" sizes="' . $sizes . '" alt="' . $alt . '">';

	} else {

		$output .= '<img class="' . $class . '" src="' . $default_url . '" srcset="' . $srcset . '" sizes="' . $sizes . '" alt="' . $alt . '">';

	}

	if ( $caption && $show_caption ) {

		$output .= '<figcaption>' . $caption . '</figcaption>';

		$output .= '</figure>';

	}

	return $output;

}

// Outputs a better image tag.
function the_img( $attachment_id, $default_size = 'full', $sizes = null, $srcset = null, $lazyload = false, $show_caption = false, $class = '' ) {

	echo get_img( $attachment_id, $default_size, $sizes, $srcset, $lazyload, $show_caption, $class );

}

// Returns anchor.
function get_anchor( $text ) {
	return esc_html( strtolower( str_replace( array('ă', 'â', 'î', 'ș', 'ț', ' '), array('a', 'a', 'i', 's', 't', '-'), $text ) ) );
}

// Outputs anchor.
function the_anchor( $text ) {
	echo get_anchor( $text );
}

// Gets the host from any URL.
function get_host_from_url( $url ) {

	$url_data = parse_url( $url );

	return $url_data['host'];

}

function get_required_address_fields() {

	return [
		'address_name',
		'country',
		'county',
		'city',
		'zipcode',
		'address',
		'phone',
	];

}