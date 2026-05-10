<!DOCTYPE html>
<html>

    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
        <meta name="title" content="<?= the_title() ?> - <?= get_bloginfo() ?>">
        <meta name="description" content="<?php bloginfo('description'); ?>">
        <meta property="og:type" content="website">
        <meta property="og:url" content="<?php echo get_home_url(); ?>">
        <meta property="og:title" content="<?= the_title() ?> - <?= get_bloginfo() ?>">
        <meta property="og:description" content="<?php bloginfo('description'); ?>">
        <meta property="og:image" content="<?=get_template_directory_uri()."/assets/images/aim.png"?>">
        <meta property="twitter:card" content="thumbnail">
        <meta property="twitter:url" content="<?php echo get_home_url(); ?>">
        <meta property="twitter:title" content="<?= the_title() ?> - <?= get_bloginfo() ?>">
        <meta property="twitter:description" content="<?= the_title() ?> - <?= get_bloginfo() ?>">
        <meta property="twitter:image" content="<?=get_template_directory_uri()."/assets/images/aim.png"?>">
        <title><?= the_title() ?> - <?= get_bloginfo() ?></title>

        <!-- JS Files -->

        <?php wp_head(); ?>
    </head>

    <body <?php body_class(); ?> id="home-page">

        <header class="ease">
            <div class="contain">
                <div class="logo">
                    <?php if ( has_custom_logo() ){
                    $custom_logo_id = get_theme_mod('custom_logo');
                    $logourl = wp_get_attachment_image_src($custom_logo_id, 'full'); ?>
                    <a href="<?php echo get_home_url(); ?>"><img src="<?php echo esc_url($logourl[0]); ?>"
                            alt="<?=bloginfo()?>"></a>
                    <?php
            }
            else{
            ?>
                    <a href="<?php echo get_home_url(); ?>"><img
                            src="<?= get_template_directory_uri() ?>/images/logo.png" alt=" <?=bloginfo()?>"></a>
                    <?php
            }
            ?>
                </div>
                <div class="toggle"><span></span></div>
                <nav class="ease">
                    <?php wp_nav_menu(array('theme_location' => 'primary_menu', 'menu_id' => "","menu_class"=>"nav_neg",'container' => false)); ?>
                </nav>
                <div class=" clearfix">
                </div>
            </div>
        </header>
        <!-- header -->
        <div class="pBar hidden"><span id="myBar" style="width:0%"></span></div>