<?php
/*
Template Name: Partners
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
                        <p class="highlight_alt"><?php the_field('intro_text'); ?></p>
                    <?php } ?>
                    <?php the_content(); ?>
                </div>
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                <div id="subsections" class="partners">


                    <h1><?php the_field('title1'); ?></h1>
                    <?php if(get_field('intro1')) { ?>
                        <p><?php the_field('intro1'); ?></p>
                    <?php } ?>

                    <?php $i = 1; ?>

                    <div class="clearfix pad">

                    <?php if( have_rows('partners1') ): ?>
                      <?php while( have_rows('partners1') ): the_row(); ?>

                        <div class="col3 eq_h">
                            <a href="#member1_<?php echo $i; ?>" data-effect="mfp-zoom-in" class="member lnk_lightbox eq_h">
                                <img src="<?php the_sub_field('logo'); ?>" alt="" class="desaturate">
                            </a>
                        </div>
                        <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                        <div id="member1_<?php echo $i; ?>" class="member_info mfp-hide mfp-with-anim clearfix">
                            <div class="heading_company">
                                <div class="logo">
                                    <?php if(get_sub_field('link')) { ?>
                                        <a href="<?php the_sub_field('link'); ?>" target="_blank">
                                            <img src="<?php the_sub_field('logo'); ?>" alt="" class="desaturate">
                                        </a>
                                    <?php } else { ?>
                                        <img src="<?php the_sub_field('logo'); ?>" alt="" class="desaturate">
                                    <?php } ?>
                                </div>
                                <div class="link">
                                    <?php if(get_sub_field('link')) { ?>
                                        <a href="<?php the_sub_field('link'); ?>" target="_blank">
                                            <?php 
                                            if (strpos(get_sub_field('link'), 'http://') !== false) {
                                                echo rtrim(str_replace("http://", "", get_sub_field('link')),"/");
                                            } elseif (strpos(get_sub_field('link'), 'https://') !== false) {
                                                echo rtrim(str_replace("https://", "", get_sub_field('link')),"/");
                                            }
                                            ?>
                                        </a>
                                    <?php } ?>
                                </div>
                            </div>
                            <?php if(get_sub_field('description')) { ?>
                                <div class="company_info">
                                    <?php the_sub_field('description'); ?>
                                </div>
                            <?php } ?>

                            <?php if( have_rows('members') ): ?>
                              <?php while( have_rows('members') ): the_row(); ?>

                                    <div class="heading clearfix">
                                        <div class="photo">
                                            <?php if(get_sub_field('photo')) { ?>
                                                <img src="<?php the_sub_field('photo'); ?>" alt="" class="round desaturate">
                                            <?php } else { ?>
                                                <img src="<?php bloginfo('stylesheet_directory'); ?>/img/user.png" alt="" class="round desaturate">
                                            <?php } ?>
                                        </div>
                                        <div class="info partner">
                                            <h2><?php the_sub_field('name'); ?></h2>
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
                                    </div>

                              <?php endwhile; ?>
                            <?php endif; ?>

                        </div>

                        <?php $i++; ?>

                      <?php endwhile; ?>
                    <?php endif; ?>

                    </div>


                    <h1><?php the_field('title2'); ?> .. </h1>
                    <?php if(get_field('intro2')) { ?>
                        <p>
                            <?php the_field('intro2'); ?>
                        </p>
                    <?php } ?>

                    <?php $i = 1; ?>

                    <div class="clearfix pad">

                    <?php if( false && have_rows('partners2') ): ?>
                      <?php while( have_rows('partners2') ): the_row(); ?>

                        <div class="col3 eq_h">
                            <a href="#member2_<?php echo $i; ?>" data-effect="mfp-zoom-in" class="member lnk_lightbox eq_h">
                                <img src="<?php the_sub_field('logo'); ?>" alt="" class="desaturate">
                            </a>
                        </div>
                        <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                        <div id="member2_<?php echo $i; ?>" class="member_info mfp-hide mfp-with-anim clearfix">
                            <div class="heading_company">
                                <div class="logo">
                                    <?php if(get_sub_field('link')) { ?>
                                        <a href="<?php the_sub_field('link'); ?>" target="_blank">
                                            <img src="<?php the_sub_field('logo'); ?>" alt="" class="desaturate">
                                        </a>
                                    <?php } else { ?>
                                        <img src="<?php the_sub_field('logo'); ?>" alt="" class="desaturate">
                                    <?php } ?>
                                </div>
                                <div class="link">
                                    <?php if(get_sub_field('link')) { ?>
                                        <a href="<?php the_sub_field('link'); ?>" target="_blank">
                                            <?php 
                                            if (strpos(get_sub_field('link'), 'http://') !== false) {
                                                echo rtrim(str_replace("http://", "", get_sub_field('link')),"/");
                                            } elseif (strpos(get_sub_field('link'), 'https://') !== false) {
                                                echo rtrim(str_replace("https://", "", get_sub_field('link')),"/");
                                            }
                                            ?>
                                        </a>
                                    <?php } ?>
                                </div>                                
                            </div>
                            <?php if(get_sub_field('description')) { ?>
                                <div class="company_info">
                                    <?php the_sub_field('description'); ?>
                                </div>
                            <?php } ?>

                            <?php if( have_rows('members') ): ?>
                              <?php while( have_rows('members') ): the_row(); ?>

                                    <div class="heading clearfix">
                                        <div class="photo">
                                            <?php if(get_sub_field('photo')) { ?>
                                                <img src="<?php the_sub_field('photo'); ?>" alt="" class="round desaturate">
                                            <?php } else { ?>
                                                <img src="<?php bloginfo('stylesheet_directory'); ?>/img/user.png" alt="" class="round desaturate">
                                            <?php } ?>
                                        </div>
                                        <div class="info partner">
                                            <h2><?php the_sub_field('name'); ?></h2>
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
                                    </div>

                              <?php endwhile; ?>
                            <?php endif; ?>

                        </div>

                        <?php $i++; ?>

                      <?php endwhile; ?>
                    <?php endif; ?>

                    </div>


                    <h1><?php the_field('title3'); ?></h1>
                    <?php if(get_field('intro3')) { ?>
                        <p>
                            <?php the_field('intro3'); ?>
                        </p>
                    <?php } ?>

                    <?php $i = 1; ?>

                    <div class="clearfix pad">

                    <?php if( have_rows('partners3') ): ?>
                      <?php while( have_rows('partners3') ): the_row(); ?>

                        <div class="col3 eq_h">
                            <!--
                            <a href="#member3_<?php echo $i; ?>" data-effect="mfp-zoom-in" class="member lnk_lightbox eq_h">
                                <img src="<?php the_sub_field('logo'); ?>" alt="" class="desaturate">
                            </a>
                            -->
                            <a href="<?php the_sub_field('link'); ?>" target="_blank" class="member eq_h">
                                <img src="<?php the_sub_field('logo'); ?>" alt="" class="desaturate">
                            </a>
                        </div>
                        <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                        <div id="member3_<?php echo $i; ?>" class="member_info mfp-hide mfp-with-anim clearfix">
                            <div class="heading_company">
                                <div class="logo">
                                    <?php if(get_sub_field('link')) { ?>
                                        <a href="<?php the_sub_field('link'); ?>" target="_blank">
                                            <img src="<?php the_sub_field('logo'); ?>" alt="" class="desaturate">
                                        </a>
                                    <?php } else { ?>
                                        <img src="<?php the_sub_field('logo'); ?>" alt="" class="desaturate">
                                    <?php } ?>
                                </div>
                                <div class="link">
                                    <?php if(get_sub_field('link')) { ?>
                                        <a href="<?php the_sub_field('link'); ?>" target="_blank">
                                            <?php 
                                            if (strpos(get_sub_field('link'), 'http://') !== false) {
                                                echo rtrim(str_replace("http://", "", get_sub_field('link')),"/");
                                            } elseif (strpos(get_sub_field('link'), 'https://') !== false) {
                                                echo rtrim(str_replace("https://", "", get_sub_field('link')),"/");
                                            }
                                            ?>
                                        </a>
                                    <?php } ?>
                                </div>                                
                            </div>
                            <?php if(get_sub_field('description')) { ?>
                                <div class="company_info">
                                    <?php the_sub_field('description'); ?>
                                </div>
                            <?php } ?>

                            <?php if( have_rows('members') ): ?>
                              <?php while( have_rows('members') ): the_row(); ?>

                                    <div class="heading clearfix">
                                        <div class="photo">
                                            <?php if(get_sub_field('photo')) { ?>
                                                <img src="<?php the_sub_field('photo'); ?>" alt="" class="round desaturate">
                                            <?php } else { ?>
                                                <img src="<?php bloginfo('stylesheet_directory'); ?>/img/user.png" alt="" class="round desaturate">
                                            <?php } ?>
                                        </div>
                                        <div class="info partner">
                                            <h2><?php the_sub_field('name'); ?></h2>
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
                                    </div>

                              <?php endwhile; ?>
                            <?php endif; ?>

                        </div>

                        <?php $i++; ?>

                      <?php endwhile; ?>
                    <?php endif; ?>

                    </div>

		
					
                </div>
						<div id="testimonial">
                        <div id="testimonial_int" class="clearfix">
                                                            <div class="photo">
                                    <img src="https://atlantaceo.org/wp-content/uploads/2016/10/testimonial_01.jpg" alt="" class="round desaturate">
                                </div>
                                                        <div class="content">
                                <p>The Atlanta CEO Council has been an important part of the Atlanta business community fabric for almost 2 decades. It remains our great honor to partner with the Council as it uniquely serves the needs of top executives in some of the region’s best companies &amp; non-profits. There’s not another organization quite like it in our rapidly growing city and region.</p>
                                <p class="author">Peter Baron, Founder, Principal Carabiner Communications</p>
                            </div>
                        </div>
                    </div>
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                <?php get_template_part('_part-call_to_action'); ?>
            </div>
        </main>

<?php get_footer(); ?>