<?php
/*
    Template Name: Membership
*/

get_header(); ?>

    <div class="membership -content">

        <?php \Bendras\Part\load( 'hero' ); ?>

        <div class="membership-nav linknav">

            <?php 

            if ($post->post_parent) {
                $ancestors = get_post_ancestors($post->ID);
                $parent = $ancestors[count($ancestors) - 1];
            } else {
                $parent = $post->ID;
            }

            $children = wp_list_pages("title_li=&child_of=" . $parent . "&echo=0");

            if ($children) { ?>

                <ul class="membership-nav-items linknav-items">

                    <?php echo $children; ?>

                </ul>

            <?php } ?>

        </div>

        <?php if ( have_rows( 'content' ) ) {

            while ( have_rows( 'content' ) ) : the_row(); ?>

                <div class="membership-content wrapp">

                    <h2 class="title36"><?php the_sub_field( 'title_content' ); ?></h2>

                    <p class="para20"><?php the_sub_field( 'description_content' ); ?></p>

                    <?php if ( have_rows( 'features_content' ) ) { ?>

                        <ul class="membership-content-features">

                            <?php while ( have_rows( 'features_content' ) ) : the_row(); ?>

                                <li>

                                    <?php \ACEO\the_img( get_sub_field('icon'), 'xl', '100px', array( 's', 'm', 'l' ), null, false ); ?>

                                    <span><?php the_sub_field( 'title' ); ?></span>

                                </li>

                            <?php endwhile; ?>

                        </ul>

                    <?php } ?>

                    <?php if ( $invtbtn = get_sub_field( 'request_an_invitation_btn_content' ) ) { ?>

                        <a href="<?php echo $invtbtn['url']; ?>" class="requestinvt butt -yell"><?php echo $invtbtn['title']; ?></a>

                    <?php } ?>

                    <?php if ( $quote = get_sub_field( 'quote_content' ) ) { ?>

                        <div class="membership-content-quote">

                            <?php \Bendras\SVG\display_local( 'quote' ); ?>

                            <p><?php echo $quote; ?></p>

                            <span class="author"><?php the_sub_field( 'author_quote_content' ); ?></span>

                            <?php \Bendras\SVG\display_local( 'quote' ); ?>

                        </div>

                    <?php } ?>

                </div>

            <?php endwhile; ?>

        <?php } ?>

        <?php if ( have_rows( 'faq' ) ) { ?>

            <div class="membership-faq">

                <?php while ( have_rows( 'faq' ) ) : the_row(); ?>
            
                    <div class="membership-faq-header">

                        <span><?php the_sub_field( 'question' ); ?></span>

                    </div>
                    
                    <div class="membership-faq-container">

                        <div class="membership-faq-container-answer">

                            <p><?php the_sub_field( 'answers' ); ?></p>

                        </div>

                    </div>

                <?php endwhile; ?>

            </div>

        <?php } ?>

        <?php if ( have_rows( 'testimonials_content' ) ) { ?>

            <div class="membership-testimonials">

                <?php while( have_rows( 'testimonials_content' ) ) : the_row(); ?>

                    <div class="membership-testimonials-item testimonial">

                        <div class="testimonial-content">
                    
                            <?php \ACEO\the_img( get_sub_field('person_photo'), 'xl', '100px', array( 's', 'm', 'l' ), null, false ); ?>

                            <p>

                                <?php \Bendras\SVG\display_local( 'quote' ); ?>

                                <?php the_sub_field( 'person_testimonial' ); ?>

                                <?php \Bendras\SVG\display_local( 'quote' ); ?>

                             </p>

                            <span class="author"><?php the_sub_field( 'person_position' ); ?></span>

                            

                        </div>

                    </div>

                <?php endwhile; ?>

            </div>

        <?php } ?>

        <?php if ( have_rows( 'videos_content' ) ) { ?>

            <div class="membership-videos wrapp">

                <?php while ( have_rows( 'videos_content' ) ) : the_row(); ?>

                    <div class="membership-videos-item">

                        <div class="membership-videos-item-video">

                            <div class="video"><?php the_sub_field( 'video_link' ); ?></div>

                            <div class="membership-videos-item-video-img">

                                <?php \ACEO\the_img( get_sub_field('thumbnail_image'), 'xl', '(max-width: 1024px) 920, 100vw', array( 's', 'm', 'l' ), null, false ); ?>

                                <?php \Bendras\SVG\display_local( 'play-video' ); ?>

                            </div>

                        </div>

                        <div class="membership-videos-item-content">

                            <h3><?php the_sub_field( 'video_name' ); ?></h3>

                            <span><?php the_sub_field( 'video_duration' ); ?></span>

                        </div>

                    </div>

                <?php endwhile; ?>

            </div>

            <?php if ( $videoBtn = get_field( 'request_an_invitation_btn_videos' ) ) { ?>

                <a href="<?php echo $videoBtn['url']; ?>" class="requestvideobtn butt -yell"><?php echo $videoBtn['title']; ?></a>

            <?php } ?>

        <?php } ?>

        <?php \Bendras\Part\load( 'news' ); ?>

        <?php \Bendras\Part\load( 'companies' ); ?>

    </div>

<?php get_footer(); ?>