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
            <?php get_template_part('_part-sub-nav'); ?>
            <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
            <div id="content">
                <div id="main_content_int" class="clearfix">
                    <?php if (get_field('intro_text')) { ?>
                        <p class="highlight"><?php the_field('intro_text'); ?></p>
                    <?php } ?>
                    <?php the_content(); ?>
                </div>
            </div>
            <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
            <div id="subsections" class="community_service clearfix">
                <?php if( have_rows('subsections') ): ?>
                  <?php while( have_rows('subsections') ): the_row(); ?>
                    <div class="col3 eq_h">
                        <img src="<?php the_sub_field('image'); ?>" alt="" class="round desaturate">
                    </div>
                  <?php endwhile; ?>
                <?php endif; ?>
            </div>
            <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
            <?php get_template_part('_part-call_to_action'); ?>
        </main>

<?php get_footer(); ?>