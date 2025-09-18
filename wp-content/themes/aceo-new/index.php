<?php get_header(); ?>

<body>
    <div id="bg_int"></div>
    <!-- —————————————————————xxx——————————————————————————————————————————————————————————————————————————— -->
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
                <?php if (have_posts()) : ?>
                    <div id="main_content_blog">
                        <?php while (have_posts()) : the_post(); ?>
                            <div class="post">
                                <div class="post_info"><span class="date"><?php the_time('F jS, Y') ?></span></div>
                                <div class="post_content">
                                    <a href="<?php the_permalink(); ?>"><h1><?php the_title(); ?></h1></a>
                                    <p><?php the_excerpt(); ?></p>
                                    <a href="<?php the_permalink(); ?>" class="btn_alt custom_w">Read more</a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                    <div id="pagination">
                        <?php wp_pagenavi(); ?>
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
            </div>
        </main>

<?php get_footer(); ?>