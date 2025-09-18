<?php
/*
    Template Name: Partners
*/

get_header(); ?>

    <div class="partners">

        <?php \Bendras\Part\load( 'hero' ); ?>

        <div class="partners-nav linknav">

            <ul class="partners-nav-items linknav-items">

                <li class="current_page_item">

                    <a data-partner="1">Exclusive Partners</a>

                </li>
<!--
                <li>

                    <a data-partner="2">In-kind Partners</a>

                </li>
-->
                <li>

                    <a data-partner="3">Community Partners</a>

                </li>

            </ul>

        </div>

        <?php if( have_rows( 'partners1' ) ) { ?>

            <div class="partners-content wrapp active-content" id="partner1">

                <?php while ( have_rows( 'partners1' ) ) : the_row(); ?>

                    <div class="partners-content-brand">
                    <div class="brand_logo">
                        <?php \ACEO\the_img( get_sub_field('logo'), 'xl', '220px', array( 's', 'm', 'l' ), null, false ); ?>
                    </div>
                        <div class="partners-content-brand-lightbox">

                            <div class="partners-content-brand-lightbox-box">

                                <?php \Bendras\SVG\display_local( 'close-lightbox' ); ?>
                                <a href="<?php the_sub_field( 'link' ); ?>" target="_blank" rel="noreferrer noopener">
                                <?php \ACEO\the_img( get_sub_field('logo'), 'xl', '220px', array( 's', 'm', 'l' ), null, false ); ?>
                                </a>
                                <?php the_sub_field( 'description' ); ?>
                                <div class="wesite_link" >

                                    <a href="<?php the_sub_field( 'link' ); ?>" target="_blank" rel="noreferrer noopener">

                                        <?php \Bendras\SVG\display_local( 'web' ); ?>



                                    </a>


                                </div>


                                <?php if( have_rows( 'members' ) ) { ?>

                                    <?php while ( have_rows( 'members' ) ) : the_row(); ?>

                                        <div class="partners-content-brand-lightbox-member">

                                            <div class="personimg"><?php \ACEO\the_img( get_sub_field('photo'), 'xl', '100px', array( 's', 'm', 'l' ), null, false ); ?></div>

                                            <h4 class="para20"><?php the_sub_field( 'name' ); ?></h4>

                                            <?php the_sub_field( 'bio' ); ?>

                                            <?php if ( get_sub_field( 'linkedin_link' ) || get_sub_field( 'facebook_link' ) || get_sub_field( 'twitter_link' ) ) { ?>

                                                <div class="sm">

                                                    <?php if ( get_sub_field( 'facebook_link' ) ) { ?>

                                                        <a href="<?php the_sub_field( 'facebook_link' ); ?>"><?php \Bendras\SVG\display_local( 'facebook' ); ?></a>

                                                    <?php } ?>

                                                    <?php if ( get_sub_field( 'twitter_link' ) ) { ?>

                                                        <a href="<?php the_sub_field( 'twitter_link' ); ?>"><?php \Bendras\SVG\display_local( 'twitter' ); ?></a>

                                                    <?php } ?>

                                                    <?php if ( get_sub_field( 'linkedin_link' ) ) { ?>

                                                        <a href="<?php the_sub_field( 'linkedin_link' ); ?>"><?php \Bendras\SVG\display_local( 'linkedin' ); ?></a>

                                                    <?php } ?>

                                                </div>

                                            <?php } ?>

                                        </div>

                                    <?php endwhile; ?>

                                <?php } ?>

                            </div>

                        </div>

                    </div>

                <?php endwhile; ?>

                <?php $quote1 = get_field( 'quote_one' ); ?>

                <?php if ( $quote1['quote_one_txt'] ) { ?>

                    <div class="partners-content-quote -one">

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

                    <div class="partners-content-quote -second">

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

        <?php } ?>

        <?php if( have_rows( 'partners2' ) ) { ?>

            <div class="partners-content wrapp" id="partner2">

                <?php while ( have_rows( 'partners2' ) ) : the_row(); ?>

                    <div class="partners-content-brand">

                        <div class="brand_logo">
                            <?php \ACEO\the_img( get_sub_field('logo'), 'xl', '220px', array( 's', 'm', 'l' ), null, false ); ?>
                        </div>
                        <div class="partners-content-brand-lightbox">

                            <div class="partners-content-brand-lightbox-box">

                                <?php \Bendras\SVG\display_local( 'close-lightbox' ); ?>

                                <a href="<?php the_sub_field( 'link' ); ?>" target="_blank" rel="noreferrer noopener">
                                    <?php \ACEO\the_img( get_sub_field('logo'), 'xl', '220px', array( 's', 'm', 'l' ), null, false ); ?>
                                </a>
                                <?php the_sub_field( 'description' ); ?>
                                <div class="wesite_link" >

                                    <a href="<?php the_sub_field( 'link' ); ?>" target="_blank" rel="noreferrer noopener">

                                        <?php \Bendras\SVG\display_local( 'web' ); ?>



                                    </a>


                                </div>


                                <?php if( have_rows( 'members' ) ) { ?>

                                    <?php while ( have_rows( 'members' ) ) : the_row(); ?>

                                        <div class="partners-content-brand-lightbox-member">

                                            <div class="personimg"><?php \ACEO\the_img( get_sub_field('photo'), 'xl', '100px', array( 's', 'm', 'l' ), null, false ); ?></div>

                                            <h4 class="para20"><?php the_sub_field( 'name' ); ?></h4>

                                            <?php the_sub_field( 'bio' ); ?>

                                            <?php if ( get_sub_field( 'linkedin_link' ) || get_sub_field( 'facebook_link' ) || get_sub_field( 'twitter_link' ) ) { ?>

                                                <div class="sm">

                                                    <?php if ( get_sub_field( 'facebook_link' ) ) { ?>

                                                        <a href="<?php the_sub_field( 'facebook_link' ); ?>"><?php \Bendras\SVG\display_local( 'facebook' ); ?></a>

                                                    <?php } ?>

                                                    <?php if ( get_sub_field( 'twitter_link' ) ) { ?>

                                                        <a href="<?php the_sub_field( 'twitter_link' ); ?>"><?php \Bendras\SVG\display_local( 'twitter' ); ?></a>

                                                    <?php } ?>

                                                    <?php if ( get_sub_field( 'linkedin_link' ) ) { ?>

                                                        <a href="<?php the_sub_field( 'linkedin_link' ); ?>"><?php \Bendras\SVG\display_local( 'linkedin' ); ?></a>

                                                    <?php } ?>

                                                </div>

                                            <?php } ?>                                            

                                        </div>

                                    <?php endwhile; ?>

                                <?php } ?>

                            </div>

                        </div>

                    </div>

                <?php endwhile; ?>

            </div>

        <?php } ?>

        <?php if( have_rows( 'partners3' ) ) { ?>

            <div class="partners-content wrapp" id="partner3">

                <?php while ( have_rows( 'partners3' ) ) : the_row(); ?>

                    <div class="partners-content-brand">

                        <div class="brand_logo">
                            <?php \ACEO\the_img( get_sub_field('logo'), 'xl', '220px', array( 's', 'm', 'l' ), null, false ); ?>
                        </div>
                        <div class="partners-content-brand-lightbox">

                            <div class="partners-content-brand-lightbox-box">

                                <?php \Bendras\SVG\display_local( 'close-lightbox' ); ?>

                                <a href="<?php the_sub_field( 'link' ); ?>" target="_blank" rel="noreferrer noopener">
                                    <?php \ACEO\the_img( get_sub_field('logo'), 'xl', '220px', array( 's', 'm', 'l' ), null, false ); ?>
                                </a>
                                <?php the_sub_field( 'description' ); ?>
                                <div class="wesite_link" >

                                    <a href="<?php the_sub_field( 'link' ); ?>" target="_blank" rel="noreferrer noopener">

                                        <?php \Bendras\SVG\display_local( 'web' ); ?>



                                    </a>


                                </div>


                                <?php if( have_rows( 'members' ) ) { ?>

                                    <?php while ( have_rows( 'members' ) ) : the_row(); ?>

                                        <div class="partners-content-brand-lightbox-member">

                                            <div class="personimg"><?php \ACEO\the_img( get_sub_field('photo'), 'xl', '100px', array( 's', 'm', 'l' ), null, false ); ?></div>

                                            <h4 class="para20"><?php the_sub_field( 'name' ); ?></h4>

                                            <?php the_sub_field( 'bio' ); ?>

                                            <?php if ( get_sub_field( 'linkedin_link' ) || get_sub_field( 'facebook_link' ) || get_sub_field( 'twitter_link' ) ) { ?>

                                                <div class="sm">

                                                    <?php if ( get_sub_field( 'facebook_link' ) ) { ?>

                                                        <a href="<?php the_sub_field( 'facebook_link' ); ?>"><?php \Bendras\SVG\display_local( 'facebook' ); ?></a>

                                                    <?php } ?>

                                                    <?php if ( get_sub_field( 'twitter_link' ) ) { ?>

                                                        <a href="<?php the_sub_field( 'twitter_link' ); ?>"><?php \Bendras\SVG\display_local( 'twitter' ); ?></a>

                                                    <?php } ?>

                                                    <?php if ( get_sub_field( 'linkedin_link' ) ) { ?>

                                                        <a href="<?php the_sub_field( 'linkedin_link' ); ?>"><?php \Bendras\SVG\display_local( 'linkedin' ); ?></a>

                                                    <?php } ?>

                                                </div>

                                            <?php } ?>
                
                                        </div>

                                    <?php endwhile; ?>

                                <?php } ?>

                            </div>

                        </div>                        

                    </div>

                <?php endwhile; ?>

            </div>

        <?php } ?>

        <?php \Bendras\Part\load( 'news' ); ?>

    </div>

<?php get_footer(); ?>