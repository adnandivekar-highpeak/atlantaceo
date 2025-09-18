<!DOCTYPE html>
<html <?php

use function Bendras\LeapTo\get_home;

language_attributes(); ?>>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

	<?php wp_head(); ?>

    <?php require_once 'inc/detect.php';
    $user_browser   = getBrowser(); ?>

    <?php \Bendras\Part\load( 'favicon' ); ?>

    </head>
    <?php if ( $user_browser == 'Safari' ) { ?>

        <body <?php body_class(); ?> id="safari">

    <?php } else { ?>

        <body <?php body_class(); ?>>

    <?php } ?>

    <div class="header">

        <div class="wrapp -small">

            <button class="hamburger header-hamburger hamburger--collapse"type="button">
                <span class="hamburger-box">
                    <span class="hamburger-inner"></span>
                </span>
            </button>

            <?php

            wp_nav_menu( array(
                'menu'  => 'Header left',
                'container'       => 'nav',
                'container_class' => 'header-nav -left',
                'menu_class'      => 'header-menu',
            ) );

            ?>

            <a href="<?php echo get_home_url(); ?>" class="header-logo">

                <img src="<?php echo get_template_directory_uri() . '/assets/img/logo-aceo.png'; ?>" alt="<?php _e( 'Atlanta CEO logo' ) ?>" />

            </a>

            <?php

            wp_nav_menu( array(
                'menu'  => 'Header right',
                'container'       => 'nav',
                'container_class' => 'header-nav -right',
                'menu_class'      => 'header-menu',
            ) );

            ?>

            <div class="header-content">

                <?php

                wp_nav_menu( array(
                    'menu'  => 'Header left',
                    'container'       => 'nav',
                    'container_class' => 'header-nav -left',
                    'menu_class'      => 'header-menu',
                ) );

                wp_nav_menu( array(
                    'menu'  => 'Header right',
                    'container'       => 'nav',
                    'container_class' => 'header-nav -right',
                    'menu_class'      => 'header-menu',
                ) );

                ?>

            </div>

        </div>

    </div>
