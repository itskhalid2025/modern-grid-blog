<?php
// Enable featured images and title tag
add_theme_support( 'post-thumbnails' );
add_theme_support( 'title-tag' );

// Register sidebar
function mgb_widgets_init() {
    register_sidebar( [
        'name'          => 'Sidebar',
        'id'            => 'mgb-sidebar',
        'before_widget' => '<div class="widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ] );
}
add_action( 'widgets_init', 'mgb_widgets_init' );