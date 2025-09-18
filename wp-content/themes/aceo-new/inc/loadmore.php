<?php 

function misha_my_load_more_scripts() {
 
	global $wp_query;
 
	wp_register_script( 'my_loadmore', get_stylesheet_directory_uri() . '/assets/src/js/loadmore.js', array('jquery') );

	wp_localize_script( 'my_loadmore', 'misha_loadmore_params', array(
		'ajaxurl' => site_url() . '/wp-admin/admin-ajax.php',
		'posts' => json_encode( $wp_query->query_vars ),
		'current_page' => get_query_var( 'paged' ) ? get_query_var('paged') : 1,
		'max_page' => $wp_query->max_num_pages
	) );
 
 	wp_enqueue_script( 'my_loadmore' );
}
 
add_action( 'wp_enqueue_scripts', 'misha_my_load_more_scripts' );

function misha_loadmore_ajax_handler(){
 
	$args = json_decode( stripslashes( $_POST['query'] ), true );
	$args['paged'] = $_POST['page'] + 1; // we need next page to be loaded
	$args['post_status'] = 'publish';

	query_posts( $args );
 
	if( have_posts() ) :
 
		while( have_posts() ): the_post(); ?>
 
			<div class="newspart-article">

				<?php if ( has_post_thumbnail() ) { ?>

					<a href="<?php the_permalink(); ?>" class="img"><?php the_post_thumbnail(); ?></a>

				<?php } else { ?>

					<a href="<?php the_permalink(); ?>" class="img"><img src="<?php echo get_template_directory_uri() . '/assets/img/placeholder-img.png'; ?>" alt="" /></a>

				<?php } ?>

				<div class="newspart-article-content">

					<a href="<?php the_permalink() ?>" class="title"><?php the_title(); ?></a>

					<div class="artilcefooter">

						<?php the_category(); ?>

						<span class="date"><?php echo '/ ' . human_time_diff(get_the_time('U'), current_time('timestamp')).' ago'; ?></span>

					</div>                   

				</div>

			</div>
			
		<?php endwhile;
 
	endif;
	die;
}
 
add_action('wp_ajax_loadmore', 'misha_loadmore_ajax_handler');

add_action('wp_ajax_nopriv_loadmore', 'misha_loadmore_ajax_handler');
