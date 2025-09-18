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
            <div id="main_content_blog">
                <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>
                    <div class="post single">
                        <div class="post_info"><span class="date"><?php the_time('F jS, Y') ?></span> <span class="categs"><?php the_category(', '); ?></span></div>
                        <div class="post_content">
                            <h1><?php the_title(); ?></h1>
                            <div class="post_body">
                                <?php the_content(); ?>
                                <?php echo do_shortcode('[ssba]'); ?>
                            </div>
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
        </main>

<?php get_footer(); ?>