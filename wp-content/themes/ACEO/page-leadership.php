<?php
/*
Template Name: Leadership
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
                <div id="subsections" class="leadership clearfix">

                    <div class="members clearfix">
                        <h1><?php the_field('members_title'); ?></h1>

                        <?php $i = 1; ?>
                        <?php if( have_rows('members') ): ?>
                          <?php while( have_rows('members') ): the_row(); ?>
                        
                            <div class="col3 eq_h">
                                <a href="#member_<?php echo $i; ?>" data-effect="mfp-zoom-in" class="member lnk_lightbox eq_h">
                                    <?php if(get_sub_field('photo')) { ?>
                                        <img src="<?php the_sub_field('photo'); ?>" alt="" class="round desaturate">
                                    <?php } else { ?>
                                        <img src="<?php bloginfo('stylesheet_directory'); ?>/img/user.png" alt="" class="round desaturate">
                                    <?php } ?>
                                    <h2><?php the_sub_field('name'); ?></h2>
                                    <p class="title"><?php the_sub_field('title'); ?></p>
                                </a>
                            </div>
                            <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                            <div id="member_<?php echo $i; ?>" class="member_info mfp-hide mfp-with-anim clearfix">
                                <div class="heading clearfix">
                                    <div class="photo">
                                        <?php if(get_sub_field('photo')) { ?>
                                            <img src="<?php the_sub_field('photo'); ?>" alt="" class="round desaturate">
                                        <?php } else { ?>
                                            <img src="<?php bloginfo('stylesheet_directory'); ?>/img/user.png" alt="" class="round desaturate">
                                        <?php } ?>
                                    </div>
                                    <div class="info">
                                        <h2><?php the_sub_field('name'); ?></h2>
                                        <h3><?php the_sub_field('title'); ?></h3>
                                    </div>
                                </div>
                                <div class="bio">
                                    <?php the_sub_field('bio'); ?>
                                </div>
                                <div class="social">
                                    <?php if(get_sub_field('linkedin_link')) { ?>
                                        <a href="<?php the_sub_field('linkedin_link'); ?>" class="social_link" target="_blank">
                                            <img src="<?php bloginfo('stylesheet_directory'); ?>/img/ico_social_linkedin.svg" alt="">
                                        </a>
                                    <?php } ?>
                                    <?php if(get_sub_field('linkedin_link_alt')) { ?>
                                        <a href="<?php the_sub_field('linkedin_link_alt'); ?>" class="social_link" target="_blank">
                                            <img src="<?php bloginfo('stylesheet_directory'); ?>/img/ico_social_linkedin.svg" alt="">
                                        </a>
                                    <?php } ?>
                                    <?php if(get_sub_field('twitter_link')) { ?>
                                        <a href="<?php the_sub_field('twitter_link'); ?>" class="social_link" target="_blank">
                                            <img src="<?php bloginfo('stylesheet_directory'); ?>/img/ico_social_twitter.svg" alt="">
                                        </a>
                                    <?php } ?>
                                    <?php if(get_sub_field('twitter_link_alt')) { ?>
                                        <a href="<?php the_sub_field('twitter_link_alt'); ?>" class="social_link" target="_blank">
                                            <img src="<?php bloginfo('stylesheet_directory'); ?>/img/ico_social_twitter.svg" alt="">
                                        </a>
                                    <?php } ?>
                                </div>
                            </div>
                        
                            <?php $i++; ?>
                          <?php endwhile; ?>
                        <?php endif; ?>
                    </div>

                    <div class="members2 clearfix">
                        <h1><?php the_field('members_title2'); ?></h1>
                        
                        <?php $i = 1; ?>
                        <?php if( have_rows('members2') ): ?>
                          <?php while( have_rows('members2') ): the_row(); ?>
                        
                            <div class="col3 eq_h">
                                <a href="#member2_<?php echo $i; ?>" data-effect="mfp-zoom-in" class="member lnk_lightbox eq_h">
                                    <?php if(get_sub_field('photo')) { ?>
                                        <img src="<?php the_sub_field('photo'); ?>" alt="" class="round desaturate">
                                    <?php } else { ?>
                                        <img src="<?php bloginfo('stylesheet_directory'); ?>/img/user.png" alt="" class="round desaturate">
                                    <?php } ?>
                                    <h2><?php the_sub_field('name'); ?></h2>
                                    <p class="title"><?php the_sub_field('title'); ?></p>
                                </a>
                            </div>
                            <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                            <div id="member2_<?php echo $i; ?>" class="member_info mfp-hide mfp-with-anim clearfix">
                                <div class="heading clearfix">
                                    <div class="photo">
                                        <?php if(get_sub_field('photo')) { ?>
                                            <img src="<?php the_sub_field('photo'); ?>" alt="" class="round desaturate">
                                        <?php } else { ?>
                                            <img src="<?php bloginfo('stylesheet_directory'); ?>/img/user.png" alt="" class="round desaturate">
                                        <?php } ?>
                                    </div>
                                    <div class="info">
                                        <h2><?php the_sub_field('name'); ?></h2>
                                        <h3><?php the_sub_field('title'); ?></h3>
                                    </div>
                                </div>
                                <div class="bio">
                                    <?php the_sub_field('bio'); ?>
                                </div>
                                <div class="social">
                                    <?php if(get_sub_field('linkedin_link')) { ?>
                                        <a href="<?php the_sub_field('linkedin_link'); ?>" class="social_link" target="_blank">
                                            <img src="<?php bloginfo('stylesheet_directory'); ?>/img/ico_social_linkedin.svg" alt="">
                                        </a>
                                    <?php } ?>
                                    <?php if(get_sub_field('linkedin_link_alt')) { ?>
                                        <a href="<?php the_sub_field('linkedin_link_alt'); ?>" class="social_link" target="_blank">
                                            <img src="<?php bloginfo('stylesheet_directory'); ?>/img/ico_social_linkedin.svg" alt="">
                                        </a>
                                    <?php } ?>
                                    <?php if(get_sub_field('twitter_link')) { ?>
                                        <a href="<?php the_sub_field('twitter_link'); ?>" class="social_link" target="_blank">
                                            <img src="<?php bloginfo('stylesheet_directory'); ?>/img/ico_social_twitter.svg" alt="">
                                        </a>
                                    <?php } ?>
                                    <?php if(get_sub_field('twitter_link_alt')) { ?>
                                        <a href="<?php the_sub_field('twitter_link_alt'); ?>" class="social_link" target="_blank">
                                            <img src="<?php bloginfo('stylesheet_directory'); ?>/img/ico_social_twitter.svg" alt="">
                                        </a>
                                    <?php } ?>
                                </div>
                            </div>
                        
                            <?php $i++; ?>
                          <?php endwhile; ?>
                        <?php endif; ?>
                    </div>

                </div>
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                <?php get_template_part('_part-call_to_action'); ?>
            </div>
        </main>

<?php get_footer(); ?>