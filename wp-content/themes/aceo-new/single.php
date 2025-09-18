<?php get_header(); ?>

    <div class="article">
    
        <div class="article-hero wrapp">
        
            <h1 class="title36"><?php the_title(); ?></h1>

            <div class="article-hero-info">

                <?php the_category(); ?>

                <span class="date"><?php _e( '/ 16 Hours ago' ) ?></span>

            </div>             

        </div>

        <div class="article-content">

            <?php if ( have_rows('content') ) { ?>

                <?php while( have_rows('content') ) : the_row(); ?>

                    <?php if ( get_row_layout() == 'gallery' ) { ?>

                        <div class="article-content-gallery">

                            <div class="article-content-gallery-slider wrapp swiper-container">
                                
                                <div class="swiper-wrapper">

                                    <?php 

                                    $num = 0; 
                                    $gallery = get_sub_field('gallery');
                                    $rows = count( $gallery );

                                    ?>

                                    <?php foreach( $gallery as $gallery_image ): ?>

                                        <?php $num++; ?>

                                        <div class="swiper-slide">

                                            <?php \ACEO\the_img( $gallery_image, 'xl', '(max-width: 1024px) 920, 100vw', array( 's', 'm', 'l' ), null, false ); ?>

                                            <span><?php echo $num . ' / ' . $rows; ?></span>

                                        </div>

                                    <?php endforeach; ?>

                                </div>

                            </div>

                            <div class="swiper-pagination"></div>

                            <div class="swiper-arrows wrapp">
                                    
                                <span class="left"><?php \Bendras\SVG\display_local( 'arrow' ); ?></span>

                                <span class="right"><?php \Bendras\SVG\display_local( 'arrow' ); ?></span>

                            </div>                        

                        </div>

                    <?php } ?>

                    <?php if ( get_row_layout() == 'full_width_image' ) { ?>

                        <div class="article-content-fwi wrapp">

                            <?php \ACEO\the_img( get_sub_field('image'), 'xl', '730px', array( 's', 'm', 'l' ), null, false ); ?>

                        </div>

                    <?php } ?>

                    <?php if ( get_row_layout() == 'content_block' ) { ?>

                        <div class="article-content-txts wrapp">

                            <?php the_sub_field( 'content_article' ); ?>

                        </div>

                    <?php } ?>

                <?php endwhile; ?>

            <?php } else { ?>

                <div class="article-content-oc wrapp">

                    <?php the_post(); the_content(); ?>

                </div>

            <?php } ?>

        </div>

        <?php $related = get_posts( array(
            'numberposts' => 3,
            'post_type' => 'post',
            'suppress_filters' => false,
            'post__not_in' => array($post->ID) ) );

        if( $related ) { ?>

            <div class="newspart wrapp">

                <h2 class="para20"><?php the_field( 'news_page_title', 'options' ); ?></h2>

                <div class="newspart-articles">

                    <?php setup_postdata($post); ?>

                    <?php foreach( $related as $post ) { ?>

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

                    <?php } ?>

                    <?php wp_reset_postdata(); ?>

                </div>

                <a href="<?php echo get_permalink( get_option( 'page_for_posts' ) ); ?>" class="butt -yell"><?php the_field( 'button_label_newspart', 'options' ); ?></a>

            </div>

        <?php } ?>
  
        <?php \Bendras\Part\load( 'companies' ); ?>

    </div>

<?php get_footer(); ?>