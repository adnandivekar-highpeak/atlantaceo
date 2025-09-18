<?php get_header(); ?>

    <div class="articles">
    
        <div class="articles-header wrapp">

            <h1 class="title36"><?php echo get_the_title( get_option('page_for_posts', true) ); ?></h1>

        </div>

        <div class="articles-main wrapp">

            <?php if ( have_posts() ) { ?>

                <div class="articles-main-items">

                    <?php while ( have_posts() ) : the_post(); ?>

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

                    <?php endwhile; ?>

                </div>

                <?php if (  $wp_query->max_num_pages > 1 ) { ?>
                    
                    <a class="loadmorebtn butt -yell"><?php _e( 'View more', 'aceo' ); ?></a>

                <?php } ?>

            <?php } ?>

        </div>

        <?php \Bendras\Part\load( 'companies' ); ?>

    </div>

<?php get_footer(); ?>