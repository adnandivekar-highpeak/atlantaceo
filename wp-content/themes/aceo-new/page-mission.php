<?php
/*
Template Name: Mission
*/
?>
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
                <?php get_template_part('_part-sub-nav'); ?>
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                <div id="main_content_int">
                    <?php if (get_field('intro_text')) { ?>
                        <p class="highlight"><?php the_field('intro_text'); ?></p>
                    <?php } ?>
                    <?php the_content(); ?>
                </div>
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                <div id="subsections" class="mission_vision clearfix">
                    <?php if( have_rows('subsections') ): ?>
                      <?php while( have_rows('subsections') ): the_row(); ?>
                        <div class="col3 eq_h">
                            <img src="<?php the_sub_field('ico'); ?>" alt="">
                            <h2><?php the_sub_field('title'); ?></h2>
                            <p><?php the_sub_field('content'); ?></p>
                        </div>
                      <?php endwhile; ?>
                    <?php endif; ?>
                     <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                                    <?php if(get_field('testimonial_content')) { ?>
                                        <div id="testimonial">
                                            <div id="testimonial_int" class="clearfix">
                                                <?php if(get_field('testimonial_photo')) { ?>
                                                    <div class="photo">
                                                        <img src="<?php the_field('testimonial_photo'); ?>" alt="" class="round desaturate">
                                                    </div>
                                                <?php } ?>
                                                <div class="content">
                                                    <?php the_field('testimonial_content'); ?>
                                                    <p class="author"><?php the_field('testimonial_author'); ?></p>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                </div>

                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                <?php get_template_part('_part-call_to_action'); ?>

            </div>
        </main>

<?php get_footer(); ?>