<?php get_header(); ?>

    <div class="home">

        <div class="home-hero">

            <?php \ACEO\the_img( get_field('background_image_hero'), 'xl', '(max-width: 1024px) 100vw, 100vw', array( 's', 'm', 'l' ), null, false ); ?>

            <div class="home-hero-content wrapp -small">

                <h1><?php the_field( 'title_col_1' ); ?></h1>

                <p><?php the_field( 'content_col_1' ); ?></p>

                <a href="<?php the_field( 'link_col_1' ); ?>" class="butt"><?php the_field( 'link_col_2_label' ); ?></a>

            </div>

        </div>

        <div class="home-intro">

            <div class="home-intro-video wrapp -small">

                <div class="video"><?php the_field( 'video_embed_code' ); ?></div>

                <div class="home-intro-video-img">

                     <?php \ACEO\the_img( get_field('video_image'), 'xl', '(max-width: 1024px) 920, 100vw', array( 's', 'm', 'l' ), null, false ); ?>

                    <?php \Bendras\SVG\display_local( 'play-video' ); ?>

                </div>

            </div>

            <div class="home-intro-content wrapp -small">

                <h2 class="title36"><?php the_field( 'expanded_title' ); ?></h2>

                <p class="para20"><?php the_field( 'expanded_content' ); ?></p>

            </div>

        </div>

        <div class="home-events">

            <?php \ACEO\the_img( get_field('image_background_events'), 'xl', '(max-width: 1024px) 100vw, 100vw', array( 's', 'm', 'l' ), null, false ); ?>

            <div class="home-events-content wrapp -small">

                <h2 class="title42"><?php the_field( 'title_events' ); ?></h2>

                <p class="para20"><?php the_field( 'description_events' ); ?></p>

                <a href="<?php the_field( 'expanded_content_button_link' ); ?>" class="butt -yell"><?php the_field( 'expanded_content_button_label' ); ?></a>

            </div>

        </div>

        <div class="home-membership">

            <h2 class="title42"><?php the_field( 'title_col_3' ); ?></h2>

            <p class="para20"><?php the_field( 'content_col_3' ); ?></p>

            <?php if ( have_rows( 'members2', 7092 ) ) { ?>

                <div class="home-membership-container">

                    <span class="line"></span>

                    <div class="home-membership-slider swiper-container wrapp">

                        <div class="swiper-wrapper">

                            <?php while ( have_rows( 'members2', 7092 ) ) : the_row();

                                if ( get_sub_field( 'photo' ) ) { ?>

                                    <div class="swiper-slide">

                                        <?php \ACEO\the_img( get_sub_field('photo'), 'xl', '100px', array( 's', 'm', 'l' ), null, false ); ?>

                                        <h3><?php the_sub_field( 'name' ); ?></h3>

                                        <span><?php the_sub_field( 'title' ); ?></span>

                                    </div>

                                <?php } ?>

                            <?php endwhile; ?>

                        </div>

                        <div class="swiper-arrows">
                            
                            <span class="left"><?php \Bendras\SVG\display_local( 'arrow' ); ?></span>

                            <span class="right"><?php \Bendras\SVG\display_local( 'arrow' ); ?></span>

                        </div>

                    </div>                    

                </div>

            <?php } ?>

            <a href="<?php the_field( 'link_col_3' ); ?>" class="butt -yell"><?php the_field( 'link_col_4_label' ); ?></a>

        </div>

        <?php \Bendras\Part\load( 'news' ); ?>

        <?php \Bendras\Part\load( 'companies' ); ?>

    </div>

<?php get_footer(); ?>