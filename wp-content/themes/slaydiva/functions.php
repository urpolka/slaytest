<?php

function slaydiva_styles() {
    wp_enqueue_style('slaydiva-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'slaydiva_styles');
register_nav_menus(array('main-menu'=> 'вип Казахстан'));