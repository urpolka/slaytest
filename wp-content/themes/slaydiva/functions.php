<?php

function slaydiva_styles() {
    wp_enqueue_style('slaydiva-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'slaydiva_styles');
function register_my_menus() {
    register_nav_menus( array(
        'primary' => 'Главное меню',
    ) );
}
add_action( 'after_setup_theme', 'register_my_menus' );