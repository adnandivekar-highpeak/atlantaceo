<?php get_header(); ?>

<body>
    <main class="home">
        <div class="wrapper">
            <div id="content_home">
                <a href="<?php echo get_bloginfo('url'); ?>" id="logo">Atlanta CEO</a>
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                <section class="col menu">
                    <nav>
                        <?php get_template_part('_part-main-nav'); ?>
                    </nav>
                    <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                    <?php get_template_part('_part-section-submenu'); ?>
                </section>
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                <section class="col video hover_fx" id="col_video">
                    <div id="col_video_inner">
                        <a href="#" id="play_btn"></a>
                        <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                        <div class="section_content">
                            <div class="section_content_int">
                                <a href="<?php the_field('link_col_1'); ?>"><h1><?php the_field('title_col_1'); ?></h1>
                                <?php the_field('content_col_1'); ?></a> </div>
                        </div>
                        <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                        <div id="video_player">
                            <div class="wrapper_video">
                                <div class="overlay"></div>
                            </div>
                        </div>
                        <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                        <div id="video_info" class="clearfix">
                            <div class="l_col">
                                <h1><?php the_field('expanded_title'); ?></h1>
                                <?php the_field('expanded_content'); ?>
                            </div>
                            <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                            <div class="r_col">
                                <a href="<?php the_field('expanded_content_button_link'); ?>" class="btn"><?php the_field('expanded_content_button_label'); ?></a>
                            </div>
                        </div>
                        <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                        <a href="#" id="btn_video_close"><span>close</span></a>
                    </div>
                </section>
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                <section class="col hover_fx">
                    <div class="section_content">
                        <div class="section_content_int">
                            <?php if (get_sub_field('ico_col_2')) { ?>
                                <img src="<?php the_sub_field('ico_col_2'); ?>" alt="" class="ico">
                            <?php } else { ?>
                                <img src="<?php bloginfo('stylesheet_directory'); ?>/img/ico_01.svg" alt="" class="ico">
                            <?php } ?>
                            <a href="<?php the_field('link_col_2'); ?>"><h1><?php the_field('title_col_2'); ?></h1>
                            <?php the_field('content_col_2'); ?></a> 
                        </div>
                    </div>
                </section>
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                <section class="col hover_fx">
                    <div class="section_content">
                        <div class="section_content_int">
                            <?php if (get_sub_field('ico_col_3')) { ?>
                                <img src="<?php the_sub_field('ico_col_3'); ?>" alt="" class="ico">
                            <?php } else { ?>
                                <img src="<?php bloginfo('stylesheet_directory'); ?>/img/ico_02.svg" alt="" class="ico">
                            <?php } ?>
                            <a href="<?php the_field('link_col_3'); ?>"><h1><?php the_field('title_col_3'); ?></h1>
                            <?php the_field('content_col_3'); ?></a> 
                        </div>
                    </div>
                </section>
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                <section class="col last hover_fx" id="col_history">
                    <div class="section_content">
                        <div class="section_content_int">
                            <?php if (get_sub_field('ico_col_4')) { ?>
                                <img src="<?php the_sub_field('ico_col_4'); ?>" alt="" class="ico">
                            <?php } else { ?>
                                <img src="<?php bloginfo('stylesheet_directory'); ?>/img/ico_03.svg" alt="" class="ico">
                            <?php } ?>
                            <a href="<?php the_field('link_col_4'); ?>"><h1><?php the_field('title_col_4'); ?></h1>
                            <?php the_field('content_col_4'); ?></a> 
                        </div>
                    </div>
                </section>
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                <section class="col col_partners" id="col_partners">
                    <?php get_template_part('_part-partners-logos'); ?>
                </section>
            </div>
        </div>
    </main>

    <script type='text/javascript' > 
        var video_embed_code = '<?php the_field('video_embed_code'); ?>'; 
    </script>
<?php echo do_shortcode('[Modal-Window id="1"]');?> 
	<?php echo do_shortcode('[Modal-Window id="2"]');?> 
<?php get_footer('home'); ?>