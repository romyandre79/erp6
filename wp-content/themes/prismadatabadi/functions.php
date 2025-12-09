<?php
function prismadatabadi_scripts() {
    wp_enqueue_style( 'prismadatabadi-style', get_stylesheet_uri() );
    // Add Tailwind CSS via CDN for modern styling
    wp_enqueue_script('tailwindcss', 'https://cdn.tailwindcss.com', array(), '3.3.0', false);
    
    // Add Google Fonts
    wp_enqueue_style( 'google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap', array(), null );
}
add_action( 'wp_enqueue_scripts', 'prismadatabadi_scripts' );

function prismadatabadi_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
}
add_action( 'after_setup_theme', 'prismadatabadi_setup' );
?>
