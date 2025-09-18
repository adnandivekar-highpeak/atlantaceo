            <?php if( have_rows('footer_boxes', 'option') ): ?>
              <?php while( have_rows('footer_boxes', 'option') ): the_row(); ?>

                <div class="call_to_action clearfix">
                    <div class="col_ico">
                        <img src="<?php the_sub_field('footer_box_icon', 'option'); ?>" alt="">
                    </div>
                    <div class="col_content">
                        <?php the_sub_field('footer_box_content', 'option'); ?>
                    </div>
                    <div class="col_btn">
                        <a href="<?php the_sub_field('footer_box_button_link', 'option'); ?>" class="btn_alt custom_w"><?php the_sub_field('footer_box_button_label', 'option'); ?></a>
                    </div>
                </div>

              <?php endwhile; ?>
            <?php endif; ?>