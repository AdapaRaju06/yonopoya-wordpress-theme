<?php
function yenopoya_enqueue_assets() {
    wp_enqueue_style('yenopoya-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'yenopoya_enqueue_assets');
