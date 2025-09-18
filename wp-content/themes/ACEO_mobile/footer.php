        <footer>
            <h1><?php the_field('partners_title', 'option'); ?></h1>
            <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
            <div id="partner_logos">
                <?php if( have_rows('partner_logos', 'option') ): ?>
                  <?php while( have_rows('partner_logos', 'option') ): the_row(); ?>
                    <img src="<?php the_sub_field('logo', 'option'); ?>" alt="">
                  <?php endwhile; ?>
                <?php endif; ?>
            </div>
            <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
            <div id="copyright">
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
            </div>
        </footer>
    </div>
    <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
    <script type="text/javascript" src="<?php bloginfo('stylesheet_directory'); ?>/js/jquery-1.11.2.min.js"></script>
    <script type="text/javascript" src="<?php bloginfo('stylesheet_directory'); ?>/js/jquery.easing.min.js"></script>
    <script type="text/javascript" src="<?php bloginfo('stylesheet_directory'); ?>/js/jquery.mmenu.min.js"></script>
    <script type="text/javascript" src="<?php bloginfo('stylesheet_directory'); ?>/js/jquery.matchHeight.js"></script>
    <script type='text/javascript' src="<?php bloginfo('stylesheet_directory'); ?>/js/modernizr.custom.js"></script>
    <script type='text/javascript' src="<?php bloginfo('stylesheet_directory'); ?>/js/dragscroll.js"></script>
    <script type="text/javascript" src="<?php bloginfo('stylesheet_directory'); ?>/js/magnific_popup.js"></script>
    <script type="text/javascript" src="<?php bloginfo('stylesheet_directory'); ?>/js/script_mobile.js"></script>
    <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
    <?php wp_footer(); ?>
    
</body>

</html>