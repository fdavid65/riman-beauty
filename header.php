<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<div id="preloader"><div class="loader"></div></div>
<nav id="main-nav" class="navbar navbar-expand-lg fixed-top navbar-light <?php echo (is_front_page()) ? 'bg-transparent' : 'bg-light solid-bg'; ?> py-3">
    <div class="container">
        <?php 
        if ( has_custom_logo() ) {
            the_custom_logo();
        } else {
            echo '<a class="navbar-brand logo" href="' . esc_url(pll_home_url()) . '">' . get_bloginfo('name') . '</a>';
        }
        ?>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="<?php esc_attr_e('Toggle navigation', 'riman-beauty'); ?>">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <?php
            wp_nav_menu([
                'theme_location'    => 'primary',
                'container'         => false,
                'menu_class'        => 'navbar-nav ms-auto',
                'fallback_cb'       => 'WP_Bootstrap_Navwalker::fallback',
                'walker'            => new WP_Bootstrap_Navwalker(),
            ]);
            
            if ( function_exists( 'pll_the_languages' ) ) :
                $languages = pll_the_languages( array( 'raw' => 1 ) );
                $current_lang = null;
                $other_langs = array();

                foreach ( $languages as $lang ) {
                    if ( $lang['current_lang'] ) {
                        $current_lang = $lang;
                    } else {
                        $other_langs[] = $lang;
                    }
                }
            ?>
                <?php if ( ! empty( $current_lang ) && ! empty( $other_langs ) ) : ?>
                    <ul class="navbar-nav ms-lg-2">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="languageDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="<?php echo esc_url( $current_lang['flag'] ); ?>" alt="<?php echo esc_attr( $current_lang['name'] ); ?>" width="20">
                                <!-- === JAVÍTOTT SOR === -->
                                <span class="d-lg-none ms-2"><?php echo esc_html( strtoupper($current_lang['slug']) ); ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="languageDropdown">
                                <?php foreach ( $other_langs as $lang ) : ?>
                                    <li>
                                        <a class="dropdown-item" href="<?php echo esc_url( $lang['url'] ); ?>">
                                            <img src="<?php echo esc_url( $lang['flag'] ); ?>" alt="<?php echo esc_attr( $lang['name'] ); ?>" width="20" class="me-2">
                                            <?php echo esc_html( $lang['name'] ); ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                    </ul>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</nav>
<main>