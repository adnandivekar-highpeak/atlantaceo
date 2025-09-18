<?php
/*
    Template Name: Contact
*/

get_header(); ?>

    <div class="contact">

        <div class="contact-main wrapp">

            <h1 class="title36"><?php the_field( 'title' ); ?></h1>

            <p class="para20"><?php the_field( 'description' ); ?></p>

            <div class="contact-form">

                <?php echo do_shortcode('[contact-form-7 id="6491" title="Contact us"]'); ?>

            </div>

        </div>

        <?php \Bendras\Part\load( 'news' ); ?>

        <?php \Bendras\Part\load( 'companies' ); ?>

    </div>

<?php get_footer(); ?>