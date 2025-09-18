<div class="companiespart wrapp swiper-container">

    <?php if( have_rows('partner_logos', 'option') ): ?>

        <div class="swiper-wrapper">

            <?php while( have_rows('partner_logos', 'option') ): the_row(); ?>

                <div class="swiper-slide">

                    <img src="<?php the_sub_field('logo', 'option'); ?>">

                </div>

            <?php endwhile; ?>

        </div>

    <?php endif; ?>

</div>