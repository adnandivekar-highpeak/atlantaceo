<?php
/*
    Template Name: About
*/

get_header(); ?>

<div class="about -<?php echo strtolower( str_replace(' ', '-', get_the_title() ) ); ?>">

    <?php \Bendras\Part\load( 'hero' ); ?>

    <div class="about-nav linknav">

        <?php

        if ($post->post_parent) {
            $ancestors = get_post_ancestors($post->ID);
            $parent = $ancestors[count($ancestors) - 1];
        } else {
            $parent = $post->ID;
        }

        $children = wp_list_pages("title_li=&child_of=" . $parent . "&echo=0");

        if ($children) { ?>

            <ul class="about-nav-items linknav-items">

                <?php echo $children; ?>

            </ul>

        <?php } ?>

    </div>

    <div class="about-content wrapp -small">

        <?php if( get_field( 'intro_text' ) ) { ?>

            <h2 class="title36"><?php the_field( 'intro_text' ); ?></h2>

        <?php } ?>

        <?php the_content(); ?>

        <?php if ( get_field( 'title_testiabout' ) ) { ?>

            <h2 class="testititleab title36"><?php the_field( 'title_testiabout' ); ?></h2>

            <div class="about-testimonial testimonial">

                <div class="testimonial-content">

                    <?php \ACEO\the_img( get_field('pimg_testiabout'), 'xl', '200px', array( 's', 'm', 'l' ), null, false ); ?>

                    <p><?php the_field( 'quote_testiabout' ); ?></p>

                    <span class="author"><?php the_field( 'position_testiabout' ); ?></span>

                </div>

            </div>

        <?php } ?>

    </div>

    <?php if ( have_rows( 'gallery_about' ) ): ?>

        <div class="about-gallery">

            <div class="about-gallery-slider swiper-container wrapp -small">

                <div class="swiper-wrapper">

                    <?php

                    $num = 0;
                    $rows = count(get_field('gallery_about'));

                    ?>

                    <?php while ( have_rows( 'gallery_about' ) ) : the_row(); ?>

                        <?php $num++; ?>

                        <div class="swiper-slide">

                            <?php \ACEO\the_img( get_sub_field('image'), 'xl', '(max-width: 1024px) 920, 100vw', array( 's', 'm', 'l' ), null, false ); ?>

                            <span><?php echo $num . ' / ' . $rows; ?></span>

                        </div>

                    <?php endwhile ?>

                </div>

            </div>

            <div class="swiper-pagination"></div>

            <div class="swiper-arrows wrapp">

                <span class="left"><?php \Bendras\SVG\display_local( 'arrow' ); ?></span>

                <span class="right"><?php \Bendras\SVG\display_local( 'arrow' ); ?></span>

            </div>

        </div>

    <?php endif; ?>

    <?php if ( have_rows( 'subsections' ) ): ?>

        <div class="about-communityservice">

            <div class="about-communityservice-slider swiper-container wrapp -small">

                <h2 class="title36"><?php the_field( 'title_subsectionscomserv' ); ?></h2>

                <div class="swiper-wrapper">

                    <?php

                    $num = 0;
                    $rows = count(get_field('subsections'));

                    ?>

                    <?php while ( have_rows( 'subsections' ) ) : the_row(); ?>

                        <?php $num++; ?>

                        <div class="swiper-slide">

                            <?php \ACEO\the_img( get_sub_field('image'), 'xl', '(max-width: 1024px) 920, 100vw', array( 's', 'm', 'l' ), null, false ); ?>

                            <span><?php echo $num . ' / ' . $rows; ?></span>

                        </div>

                    <?php endwhile ?>

                </div>

            </div>

            <div class="swiper-pagination"></div>

            <div class="swiper-arrows wrapp">

                <span class="left"><?php \Bendras\SVG\display_local( 'arrow' ); ?></span>

                <span class="right"><?php \Bendras\SVG\display_local( 'arrow' ); ?></span>

            </div>

        </div>

    <?php endif; ?>

    <?php if ( get_field( 'testimonial_photo' ) ): ?>

        <div class="about-testimonial testimonial">

            <div class="testimonial-content">

                <?php \ACEO\the_img( get_field('testimonial_photo'), 'xl', '200px', array( 's', 'm', 'l' ), null, false ); ?>

                <?php the_field( 'testimonial_content' ); ?>

                <span class="author"><?php the_field( 'testimonial_author' ); ?></span>

            </div>

        </div>

    <?php endif; ?>

    <?php if ( have_rows( 'members' ) ) { ?>

        <div class="about-companies wrapp">

            <h2 class="title36"><?php the_field( 'members_title' ); ?></h2>

            <div class="about-companies-items">

                <?php while ( have_rows( 'members' ) ) : the_row(); ?>

                    <div class="about-companies-item">

                        <?php \ACEO\the_img( get_sub_field('logo'), 'xl', '220px', array( 's', 'm', 'l' ), null, false ); ?>

                        <h3><?php the_sub_field( 'name_company' ); ?></h3>

                        <div class="about-companies-item-links">

                            <a href="<?php the_sub_field( 'link' ); ?>" target="_blank" rel="noreferrer noopener">

                                <?php \Bendras\SVG\display_local( 'web' ); ?>

                                <span><?php _e( 'Website', 'aceo' ); ?></span>

                            </a>

                            <a href="<?php the_sub_field( 'linkedin_link' ); ?>" target="_blank" rel="noreferrer noopener">

                                <?php \Bendras\SVG\display_local( 'linkedin' ); ?>

                                <span><?php _e( 'Linkedin', 'aceo' ); ?></span>

                            </a>

                        </div>

                    </div>

                <?php endwhile; ?>

                <?php $quote1 = get_field( 'quote_one' ); ?>

                <?php if ( $quote1['quote_one_txt'] ) { ?>

                    <div class="about-companies-quote -one">

                        <p>

                            <?php \Bendras\SVG\display_local( 'quote' ); ?>

                            <?php echo $quote1['quote_one_txt']; ?>

                            <?php \Bendras\SVG\display_local( 'quote' ); ?>

                        </p>

                        <?php \ACEO\the_img( $quote1['image_person'], 'xl', '50px', array( 's', 'm', 'l' ), null, false ); ?>

                        <span><?php echo $quote1['person_one']; ?></span>

                    </div>

                <?php } ?>

                <?php $quote2 = get_field( 'quote_second' ); ?>

                <?php if ( $quote2['quote_second_txt'] ) { ?>

                    <div class="about-companies-quote -second">

                        <p>

                            <?php \Bendras\SVG\display_local( 'quote' ); ?>

                            <?php echo $quote2['quote_second_txt']; ?>

                            <?php \Bendras\SVG\display_local( 'quote' ); ?>

                        </p>

                        <?php \ACEO\the_img( $quote2['image_person'], 'xl', '50px', array( 's', 'm', 'l' ), null, false ); ?>

                        <span><?php echo $quote2['person_second']; ?></span>

                    </div>

                <?php } ?>

            </div>

        </div>

    <?php } ?>

    <?php if ( have_rows( 'members_bof' ) ) { ?>

        <div class="about-leadership wrapp -second-row">

            <h2 class="title36"><?php the_field( 'members_title_bof' ) ?></h2>

            <div class="about-leadership-items">

                <?php while ( have_rows( 'members_bof' ) ) : the_row(); ?>

                    <div class="about-leadership-item">

                        <?php if ( get_sub_field( 'photo' ) ) { ?>

                            <?php \ACEO\the_img( get_sub_field('photo'), 'xl', '100px', array( 's', 'm', 'l' ), null, false ); ?>

                        <?php } else { ?>

                            <img src="<?php echo get_template_directory_uri() . '/assets/img/no-image.png'; ?>" alt="" />

                        <?php } ?>

                        <h3><?php the_sub_field( 'name' ); ?></h3>

                        <span><?php the_sub_field( 'title' ); ?></span>

                        <div class="about-leadership-item-content">

                            <div class="about-leadership-item-content-box">

                                <?php \Bendras\SVG\display_local( 'close-lightbox' ); ?>

                                <?php if ( get_sub_field( 'photo' ) ) { ?>

                                    <?php \ACEO\the_img( get_sub_field('photo'), 'xl', '100px', array( 's', 'm', 'l' ), null, false ); ?>

                                <?php } else { ?>

                                    <img src="<?php echo get_template_directory_uri() . '/assets/img/no-image.png'; ?>" alt="" />

                                <?php } ?>

                                <div class="con">

                                    <h3 class="title36"><?php the_sub_field( 'name' ); ?></h3>

                                    <span class="position"><?php the_sub_field( 'title' ); ?></span>

                                    <?php the_sub_field( 'bio' ); ?>

                                    <?php if ( get_sub_field( 'linkedin_link' ) || get_sub_field( 'facebook_link' ) || get_sub_field( 'twitter_link' ) ) { ?>

                                        <div class="sm">

                                            <?php if ( get_sub_field( 'facebook_link' ) ) { ?>

                                                <a href="<?php the_sub_field( 'facebook_link' ); ?>" target="_blank"><?php \Bendras\SVG\display_local( 'facebook' ); ?></a>

                                            <?php } ?>

                                            <?php if ( get_sub_field( 'twitter_link' ) ) { ?>

                                                <a href="<?php the_sub_field( 'twitter_link' ); ?>" target="_blank"><?php \Bendras\SVG\display_local( 'twitter' ); ?></a>

                                            <?php } ?>

                                            <?php if ( get_sub_field( 'linkedin_link' ) ) { ?>

                                                <a href="<?php the_sub_field( 'linkedin_link' ); ?>" target="_blank"><?php \Bendras\SVG\display_local( 'linkedin' ); ?></a>

                                            <?php } ?>

                                        </div>

                                    <?php } ?>

                                </div>

                            </div>

                        </div>

                    </div>

                <?php endwhile; ?>

            </div>

        </div>

    <?php } ?>

    <?php if ( have_rows( 'members2' ) ) { ?>

        <div class="about-leadership wrapp -second-row">

            <h2 class="title36"><?php the_field( 'members_title2' ) ?></h2>

            <div class="about-leadership-items">

                <?php while ( have_rows( 'members2' ) ) : the_row(); ?>

                    <div class="about-leadership-item">

                        <?php if ( get_sub_field( 'photo' ) ) { ?>

                            <?php if ( get_sub_field( 'linkedin_link' ) ) { ?>

                                <a href="<?php the_sub_field( 'linkedin_link' ); ?>" target="_blank">

                                <?php \ACEO\the_img( get_sub_field('photo'), 'xl', '100px', array( 's', 'm', 'l' ), null, false ); ?>

                                </a>

                            <?php } else { ?>

                                <?php \ACEO\the_img( get_sub_field('photo'), 'xl', '100px', array( 's', 'm', 'l' ), null, false ); ?>

                            <?php } ?>

                        <?php } else { ?>

                            <img src="<?php echo get_template_directory_uri() . '/assets/img/no-image.png'; ?>" alt="" />

                        <?php } ?>

                        <h3><?php the_sub_field( 'name' ); ?></h3>

                        <span><?php the_sub_field( 'title' ); ?></span>

                        <div class="about-leadership-item-content">

                            <div class="about-leadership-item-content-box">

                                <?php \Bendras\SVG\display_local( 'close-lightbox' ); ?>

                                <?php if ( get_sub_field( 'photo' ) ) { ?>

                                    <?php \ACEO\the_img( get_sub_field('photo'), 'xl', '100px', array( 's', 'm', 'l' ), null, false ); ?>

                                <?php } else { ?>

                                    <img src="<?php echo get_template_directory_uri() . '/assets/img/no-image.png'; ?>" alt="" />

                                <?php } ?>

                                <div class="con">

                                    <h3 class="title36"><?php the_sub_field( 'name' ); ?></h3>

                                    <span class="position"><?php the_sub_field( 'title' ); ?></span>

                                    <?php the_sub_field( 'bio' ); ?>

                                    <?php if ( get_sub_field( 'linkedin_link' ) || get_sub_field( 'facebook_link' ) || get_sub_field( 'twitter_link' ) ) { ?>

                                        <div class="sm">

                                            <?php if ( get_sub_field( 'facebook_link' ) ) { ?>

                                                <a href="<?php the_sub_field( 'facebook_link' ); ?>" target="_blank"><?php \Bendras\SVG\display_local( 'facebook' ); ?></a>

                                            <?php } ?>

                                            <?php if ( get_sub_field( 'twitter_link' ) ) { ?>

                                                <a href="<?php the_sub_field( 'twitter_link' ); ?>" target="_blank"><?php \Bendras\SVG\display_local( 'twitter' ); ?></a>

                                            <?php } ?>

                                            <?php if ( get_sub_field( 'linkedin_link' ) ) { ?>

                                                <a href="<?php the_sub_field( 'linkedin_link' ); ?>" target="_blank"><?php \Bendras\SVG\display_local( 'linkedin' ); ?></a>

                                            <?php } ?>

                                        </div>

                                    <?php } ?>

                                </div>

                            </div>

                        </div>

                    </div>

                <?php endwhile; ?>

            </div>

        </div>

    <?php } ?>

    <?php \Bendras\Part\load( 'news' ); ?>

    <?php \Bendras\Part\load( 'companies' ); ?>

</div>

<?php get_footer(); ?>
