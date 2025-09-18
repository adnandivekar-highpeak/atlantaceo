<?php get_header(); ?>

<body>
    <div id="bg_int"></div>
    <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
    <div class="wrapper">
        <main class="interior">
            <div id="static">
                <div id="sidebar_menu">
                    <nav class="main">
                        <?php get_template_part('_part-main-nav'); ?>
                    </nav>
                    <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                    <?php get_template_part('_part-section-submenu'); ?>
                </div>
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                <div id="sidebar_partners" class="col_partners">
                    <?php get_template_part('_part-partners-logos'); ?>
                </div>
            </div>
            <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
            <div id="main_content">
                <a href="<?php echo get_bloginfo('url'); ?>" id="logo_int">Atlanta CEO</a>
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                <div id="main_content_blog">
                    <?php if (have_posts()) : ?>
                    <?php while (have_posts()) : the_post(); ?>
                        <div class="post single">
                            <div class="post_info"><span class="date"><?php the_field('event_date'); ?></span><span class="loc"><?php the_field('event_location'); ?></span></div>
                            <div class="post_content">
                                <h1><?php the_title(); ?></h1>
                                <div class="post_body">
                                    <?php the_content(); ?>
                                </div>
                                <?php if(get_field('info')){ ?>
                                        <div class="event_info"><?php the_field('info'); ?></div>
                                <?php } ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                    <?php else : ?>
                        <div class="post single">
                            <div class="post_content">
                                <h1>Not Found</h1>
                                <p>Sorry, but you are looking for something that isn't here.</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                <?php get_template_part('_part-call_to_action'); ?>
            </div>
        </main>
        <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
<?php get_footer(); ?>