        <footer class="int">
            <div class="wrapper clearfix">
                <section class="col logo hide">
                    <img src="<?php bloginfo('stylesheet_directory'); ?>/img/logo2.png" alt="">
                </section>
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                <?php $i = 0; ?>
                <?php $the_query = new WP_Query( 'posts_per_page=4' ); ?>
                <?php while ($the_query -> have_posts()) : $the_query -> the_post(); ?>

                <?php if($i==0) { ?>
                    <section class="col blog">
                              <p ><a href='/news' style="color: #dfab00;!important">News</a></p>
                        <p><a href="<?php the_permalink() ?>"><?php the_title(); ?></a> <?php the_time('F jS, Y') ?></p>
                    </section>
                <?php } elseif($i==3) { ?>
                    <section class="col blog pad hide">
                        <p><a href="<?php the_permalink() ?>"><?php the_title(); ?></a> <?php the_time('F jS, Y') ?></p>
                    </section>
                <?php } else { ?>
                    <section class="col blog pad">
                        <p><a href="<?php the_permalink() ?>"><?php the_title(); ?></a> <?php the_time('F jS, Y') ?></p>
                    </section>
                <?php } ?>

                <?php 
                    $i++;
                    endwhile;
                    wp_reset_postdata();
                ?>
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                <section class="col copyright">
                    <?php the_field('copyright', 'option'); ?>
                    <?php if( have_rows('social_icons', 'option') ): ?>
                        <div id="social_links">
                            <ul>
                                <?php while( have_rows('social_icons', 'option') ): the_row(); ?>
                                    <li><a href="<?php the_sub_field('link'); ?>" target="_blank"><i class="fa fa-<?php the_sub_field('icon'); ?>" aria-hidden="true"></i></a></li>
                                <?php endwhile; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                </section>
            </div>
        </footer>
    </div>
    <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
    <script type="text/javascript" src="<?php bloginfo('stylesheet_directory'); ?>/js/jquery-1.11.2.min.js"></script>
    <script type="text/javascript" src="<?php bloginfo('stylesheet_directory'); ?>/js/jquery.easing.min.js"></script>
    <script type="text/javascript" src="<?php bloginfo('stylesheet_directory'); ?>/js/jquery.matchHeight.js"></script>
    <script type='text/javascript' src="<?php bloginfo('stylesheet_directory'); ?>/js/modernizr.custom.js"></script>
    <script type="text/javascript" src="<?php bloginfo('stylesheet_directory'); ?>/js/magnific_popup.js"></script>
    <script type="text/javascript" src="<?php bloginfo('stylesheet_directory'); ?>/js/script.js"></script>
    <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
    <?php wp_footer(); ?>
    
</body>

</html>
