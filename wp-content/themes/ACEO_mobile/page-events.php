<?php get_header(); ?>

<body>
    <div class="wrapper">
        <main class="int">
            <header>
                <a href="<?php echo get_bloginfo('url'); ?>" id="logo" class="int">Atlanta CEO</a>
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                <?php get_template_part('_part-main-nav'); ?>
            </header>
            <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
            <?php 
            $posts = get_posts(array(
                'post_type'         => 'event',
                'posts_per_page'    => -1,
                'meta_key'          => 'event_date',
                'orderby'           => 'meta_value_num',
                'order'             => 'DESC'
            ));

            if( $posts ): ?>
                <div id="main_content_blog">
                    <?php foreach( $posts as $post ): 
                        setup_postdata( $post )
                    ?>

                        <?php if( get_field('private_dinner') ): ?>
                                <div class="post">
                                    <div class="post_info"><span class="date"><?php the_field('event_date'); ?> <?php the_field('event_time'); ?></span><span class="loc"><?php the_field('event_location'); ?></span></div>
                                    <div class="post_content private_dinner">
                                            <h1><?php the_title(); ?></h1>
                                            <?php if (get_field('event_image')) { ?>
                                                <img src="<?php the_field('event_image'); ?>" alt="" class="event_image round desaturate">
                                            <?php } ?>
                                            <div class="post_body">
                                                <?php the_content(); ?>
                                            </div>
                                            <?php if(get_field('info')){ ?>
                                                <div class="event_info"><?php the_field('info'); ?></div>
                                        <?php } ?>
                                    </div>
                                </div>
                        <?php else: ?>
                                <div class="post">
                                    <div class="post_info"><span class="date"><?php the_field('event_date'); ?> <?php the_field('event_time'); ?></span><span class="loc"><?php the_field('event_location'); ?></span></div>
                                    <div class="post_content">
                                        <a href="<?php the_permalink(); ?>"><h1><?php the_title(); ?></h1></a>
                                            <?php if (get_field('event_image')) { ?>
                                                <img src="<?php the_field('event_image'); ?>" alt="" class="event_image round desaturate">
                                            <?php } ?>
                                            <?php the_excerpt(); ?>
                                        <a href="<?php the_permalink(); ?>" class="btn_alt custom_w">Full event info</a>
                                    </div>
                                </div>
                        <?php endif; ?>


                    <?php endforeach; ?>
                    <?php wp_reset_postdata(); ?>
                </div>
            <?php else : ?>
                <div id="main_content_blog">
                    <div class="post single">
                        <div class="post_content">
                            <h1>Not Found</h1>
                            <p>Sorry, but you are looking for something that isn't here.</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </main>

<?php get_footer(); ?>