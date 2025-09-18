<?php get_header(); ?>

<body>
    <div class="wrapper">
        <main>
            <header class="home">
                <a href="<?php echo get_bloginfo('url'); ?>" id="logo">Atlanta CEO</a>
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                <?php get_template_part('_part-main-nav'); ?>
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                <a href="<?php the_field('video_link'); ?>" id="play_btn" target="_blank"></a>
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                <a href="<?php the_field('link_col_1'); ?>"><h1><?php the_field('title_col_1'); ?></h1></a>
                <p><?php the_field('content_col_1'); ?></p>
                <a href="<?php the_field('expanded_content_button_link'); ?>" class="btn"><?php the_field('expanded_content_button_label'); ?></a>
            </header>
            <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
            <div id="content">
                <section class="area_home">
                    <?php if (get_sub_field('ico_col_2')) { ?>
                        <img src="<?php the_sub_field('ico_col_2'); ?>" alt="" class="ico svg_inline">
                    <?php } else { ?>
                        <img src="<?php bloginfo('stylesheet_directory'); ?>/img/ico_01.svg" alt="" class="ico svg_inline">
                    <?php } ?>
                    <a href="<?php the_field('link_col_2'); ?>"><h2><?php the_field('title_col_2'); ?></h2></a>
                    <p><?php the_field('content_col_2'); ?></p>
                </section>
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                <section class="area_home">
                    <?php if (get_sub_field('ico_col_3')) { ?>
                        <img src="<?php the_sub_field('ico_col_3'); ?>" alt="" class="ico svg_inline">
                    <?php } else { ?>
                        <img src="<?php bloginfo('stylesheet_directory'); ?>/img/ico_02.svg" alt="" class="ico svg_inline">
                    <?php } ?>
                    <a href="<?php the_field('link_col_3'); ?>"><h2><?php the_field('title_col_3'); ?></h2></a>
                    <p><?php the_field('content_col_3'); ?></p>
                </section>
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                <section class="area_home">
                    <?php if (get_sub_field('ico_col_4')) { ?>
                        <img src="<?php the_sub_field('ico_col_4'); ?>" alt="" class="ico svg_inline">
                    <?php } else { ?>
                        <img src="<?php bloginfo('stylesheet_directory'); ?>/img/ico_03.svg" alt="" class="ico svg_inline">
                    <?php } ?>
                    <a href="<?php the_field('link_col_4'); ?>"><h2><?php the_field('title_col_4'); ?></h2></a>
                    <p><?php the_field('content_col_4'); ?></p>
                </section>
            </div>
        </main>

<?php get_footer(); ?>