<?php
/*
Template Name: Aceo Forums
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
                <div id="main_content_top">
                    <p class="highlight"><?php the_field('intro_text'); ?></p>
                </div>                
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                <?php get_template_part('_part-sub-nav'); ?>
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                <div id="main_content_int">
				
                    <?php if(get_field('title')) { ?>
                        <p class="highlight"><?php the_field('title'); ?></p>
                    <?php } ?>
                    <?php the_field('content_top'); ?>
                </div>
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                <?php if( have_rows('subsections') ): ?>
                    <div id="subsections" class="membership alt clearfix">
                        <?php while( have_rows('subsections') ): the_row(); ?>

                            <div class="col4 eq_h">
                                <?php if(get_sub_field('ico')) { ?>
                                    <img src="<?php the_sub_field('ico'); ?>" alt="">
                                <?php } ?>
                                <h2><?php the_sub_field('title'); ?></h2>
                                <p><?php the_sub_field('content'); ?></p>
                            </div>

                        <?php endwhile; ?>
                    </div>
                <?php endif; ?>
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                <?php if(get_field('content_bottom')) { ?>
                    <div id="main_content_sub">
                        <?php the_field('content_bottom'); ?>
                    </div>
                <?php } ?>
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                <?php if(get_field('button_1_link') || get_field('button_2_link')) { ?>
                    <div id="actions">
                        <?php if(get_field('button_1_link')) { ?>
                            <a href="<?php the_field('button_1_link'); ?>" class="btn custom_w" target="_blank"><?php the_field('button_1_label'); ?></a>
                        <?php } ?>
                        <?php if(get_field('button_2_link')) { ?>
                            <a href="<?php the_field('button_2_link'); ?>" class="btn_alt custom_w" target="_blank"><?php the_field('button_2_label'); ?></a>
                        <?php } ?>
                    </div>
                <?php } ?>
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
        </main>

<?php get_footer(); ?>