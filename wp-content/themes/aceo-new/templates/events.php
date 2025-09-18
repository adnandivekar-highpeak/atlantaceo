<?php
/*
    Template Name: Events
*/

get_header(); ?>


    <div class="events">

        <?php \Bendras\Part\load( 'hero' ); ?>

        <div class="events-main">

            <?php if ( have_rows( 'type_of_events' ) ) { ?>

                <?php $count = -1; ?>

                <?php while ( have_rows( 'type_of_events' ) ) : the_row(); ?>

                    <?php $count++ ?>

                    <div class="events-item" id="<?php echo 's' . $count; ?>">

                        <?php if ( have_rows( 'image_gallery' ) ) { ?>

                            <div class="events-item-gallery">

                                <div class="events-item-gallery-slider wrapp swiper-container">

                                    <div class="swiper-wrapper">

                                        <?php while( have_rows( 'image_gallery' ) ) : the_row(); ?>

                                            <div class="swiper-slide">

                                                <?php \ACEO\the_img( get_sub_field('image'), 'xl', '(max-width: 1024px) 920, 100vw', array( 's', 'm', 'l' ), null, false ); ?>

                                            </div>

                                        <?php endwhile; ?>

                                    </div>

                                </div>

                                 <div class="swiper-arrows wrapp">

                                    <span class="left"><?php \Bendras\SVG\display_local( 'arrow' ); ?></span>

                                    <span class="right"><?php \Bendras\SVG\display_local( 'arrow' ); ?></span>

                                </div>

                                <div class="swiper-pagination"></div>

                            </div>

                        <?php } ?>

                        <div class="wrapp">

                            <h2 class="title36"><?php the_sub_field( 'title' ); ?></h2>

                            <p class="para20"><?php the_sub_field( 'description' ); ?></p>

                        </div>

                    </div>

                <?php endwhile; ?>

            <?php } ?>

            <?php if ( have_rows( 'features' ) ) { ?>

                <div class="events-features wrapp">

                    <?php while ( have_rows( 'features' ) ) : the_row(); ?>

                        <div class="events-features-item">

                            <span><?php the_sub_field( 'feature' ); ?></span>

                        </div>

                    <?php endwhile; ?>

                </div>

                <p class="events-footer wrapp para20"><?php the_field( 'description_footer_events' ); ?></p>

            <?php } ?>

            <?php if ( $gallery = get_field( 'restaurants' ) ) { ?>

                <div class="events-restaurants wrapp">

                    <div class="events-restaurants-main">

                        <?php foreach( $gallery as $image ): ?>

                            <div class="partners-content-brand">

                                <img src="<?php echo esc_url($image['sizes']['xxl']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />

                            </div>

                        <?php endforeach; ?>

                    </div>

                    <h2 class="title36"><?php the_field( 'title_restaurants' ); ?></h2>

                    <?php if ( get_field( 'description_restaurants' ) ) { ?>

                        <p class="para20"><?php the_field( 'description_restaurants' ); ?></p>

                    <?php } ?>

                </div>

            <?php } ?>

        </div>

        <?php \Bendras\Part\load( 'news' ); ?>

        <?php \Bendras\Part\load( 'companies' ); ?>

    </div>

<?php get_footer(); ?>
