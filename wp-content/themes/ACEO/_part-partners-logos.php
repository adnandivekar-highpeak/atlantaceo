                    <h1><?php the_field('partners_title', 'option'); ?></h1>

                    <?php if( have_rows('partner_logos', 'option') ): ?>
                      <?php while( have_rows('partner_logos', 'option') ): the_row(); ?>

                        <img src="<?php the_sub_field('logo', 'option'); ?>" alt="">

                      <?php endwhile; ?>
                    <?php endif; ?>