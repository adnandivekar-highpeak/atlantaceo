<div class="footer">

    <div class="wrapp">

        <footer class="footer-copy"><?php the_field('copyright', 'option'); ?></footer>

        <div class="footer-logo">

            <img src="<?php bloginfo('stylesheet_directory'); ?>/assets/img/logo2.png" alt="">

        </div>

        <div class="footer-contact">

            <a href="tel:<?php the_field('phone', 'option'); ?>" class="footer-contact-phone link"><?php the_field('phone', 'option'); ?></a>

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

    </div>

</div>

<div class="scripts">
    
    <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
    <!-- <script type="text/javascript" src="<?php bloginfo('stylesheet_directory'); ?>/js/jquery-1.11.2.min.js"></script>
    <script type="text/javascript" src="<?php bloginfo('stylesheet_directory'); ?>/js/jquery.easing.min.js"></script>
    <script type="text/javascript" src="<?php bloginfo('stylesheet_directory'); ?>/js/jquery.matchHeight.js"></script>
    <script type='text/javascript' src="<?php bloginfo('stylesheet_directory'); ?>/js/modernizr.custom.js"></script>
    <script type="text/javascript" src="<?php bloginfo('stylesheet_directory'); ?>/js/magnific_popup.js"></script>
    <script type="text/javascript" src="<?php bloginfo('stylesheet_directory'); ?>/js/script.js"></script> -->
    <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->

	<?php wp_footer(); ?>

</div>

</body>
</html>
