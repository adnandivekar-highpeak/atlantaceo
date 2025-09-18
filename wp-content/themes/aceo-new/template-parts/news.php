<div class="newspart">

    <div class="wrapp">

        <h2 class="title36"><?php the_field( 'title_newspart', 'options' ); ?></h2>

        <?php 

        $the_query = new WP_Query( array(
            'posts_per_page' => 3,
        )); 

        ?>
        <?php if ( $the_query->have_posts() ) { ?>

            <div class="newspart-articles">

                <?php while ( $the_query->have_posts() ) : $the_query->the_post(); ?>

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

        <?php } ?>

        <a href="<?php echo get_permalink( get_option( 'page_for_posts' ) ); ?>" class="butt -yell"><?php the_field( 'button_label_newspart', 'options' ); ?></a>

    </div>

</div>

<?php wp_reset_query(); ?>