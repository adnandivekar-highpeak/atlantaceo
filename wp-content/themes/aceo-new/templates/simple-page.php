<?php
/*
    Template Name: Simple Page
*/

get_header(); ?>

    <div class="simplepage">

        <div class="simplepage-content wrapp">

            <h1 class="title36"><?php the_title(); ?></h1>

            <?php the_post(); the_content(); ?>

        </div>

        <?php \Bendras\Part\load( 'news' ); ?>

        <?php \Bendras\Part\load( 'companies' ); ?>

    </div>

<?php get_footer(); ?>