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
            <!--aaa -->
                <div id="subsections" class="leadership clearfix">

                    <!--				ken was here-->
                    <?php if (have_posts()) : ?>
                        <?php while (have_posts()) : the_post(); ?>


                            <div id="members clearfix">
                                <h1><?php the_field('members_title'); ?></h1>
                                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->

                                <?php if( have_rows('members') ): ?>

                                    <?php $i=1; ?>

                                    <?php while( have_rows('members') ): the_row(); ?>

                                        <div class="col3 eq_h">
                                            <a href="#member_<?php echo $i; ?>" data-effect="mfp-zoom-in" class="member lnk_lightbox eq_h" style="">
                                                <?php if(get_sub_field('logo')) { ?>
                                                    <img src="<?php the_sub_field('logo'); ?>" alt="" class=" desaturate" style="width: 200px;
    object-fit: contain;
    height: 100px;">
                                                <?php }; ?>
                                              
                                            </a>

                                        </div>

                                    <!-- popup starts here-->

                                        <div id="member_<?php echo $i; ?>" class="member_info mfp-hide mfp-with-anim clearfix">
                                            <div class="heading clearfix">
                                                <div class="photo">
                                                    <?php if(get_sub_field('logo')) { ?>
                                                        <img src="<?php the_sub_field('logo'); ?>" alt="" class="round desaturate">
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
                                                <?php if(get_sub_field('link')) { ?>
                                                    <a href="<?php the_sub_field('link'); ?>" class="social_link" target="_blank" style="max-width: 30px;">

                                                        <svg viewBox="0 0 420 420" width="30"
                                                             height="30" stroke="#000" fill="none" >
                                                            <path stroke-width="26"
                                                                  d="M209,15a195,195 0 1,0 2,0z"/>
                                                            <path stroke-width="18"
                                                                  d="m210,15v390m195-195H15M59,90a260,260 0 0,0 302,0 m0,240 a260,260 0 0,0-302,0M195,20a250,250 0 0,0 0,382 m30,0 a250,250 0 0,0 0-382"/>
                                                        </svg>

                                                    </a>
                                                <?php } ?>
                                            </div>
                                        </div>

                                    <!-- poup ends here-->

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


                        <?php endwhile; ?>
                    <?php else : ?>


            <div id="heading">
                <h1>Not Found</h1>
            </div>
        <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
            <div id="content">
                <p class="centered">Sorry, but you are looking for something that isn't here.</p>
            </div>

        <?php endif; ?>




</div>
			<?php get_template_part('_part-call_to_action'); ?>
</main>
<?php get_footer(); ?>