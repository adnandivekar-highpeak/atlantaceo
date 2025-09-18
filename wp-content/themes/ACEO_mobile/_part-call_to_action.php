            <?php if( have_rows('footer_boxes', 'option') ): ?>
              <?php while( have_rows('footer_boxes', 'option') ): the_row(); ?>

                <div class="call_to_action">
                    <img src="<?php the_sub_field('footer_box_icon', 'option'); ?>" alt="" class="ico">
                    <?php the_sub_field('footer_box_content', 'option'); ?>
                    <a href="<?php the_sub_field('footer_box_button_link', 'option'); ?>" class="btn"><?php the_sub_field('footer_box_button_label', 'option'); ?></a>
                </div>
                
              <?php endwhile; ?>
            <?php endif; ?>
