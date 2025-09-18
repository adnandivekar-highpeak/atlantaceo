<?php get_header(); ?>

    <div class="errorpage">
    
        <div class="errorpage-main wrapp">

            <h1><?php the_field( 'title_error', 'options' ); ?></h1>

            <h2 class="title36"><?php the_field( 'subtitle_error', 'options' ); ?></h2>

            <p class="para20"><?php the_field( 'description_error', 'options' ); ?></p>

        </div>

        <?php \Bendras\Part\load( 'news' ); ?>

        <?php \Bendras\Part\load( 'companies' ); ?>

    </div>

<?php get_footer(); ?>