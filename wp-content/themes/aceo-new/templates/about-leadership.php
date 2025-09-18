<?php
/*
    Template Name: About Leadership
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

    <?php \Bendras\Part\load( 'news' ); ?>

    <?php \Bendras\Part\load( 'companies' ); ?>

</div>

<?php get_footer(); ?>
