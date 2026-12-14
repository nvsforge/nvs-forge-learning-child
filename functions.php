<?php
/**
 * Child theme stylesheet and optional custom functions.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function nvs_forge_learning_child_styles() {
    wp_enqueue_style( 'nvs-forge-learning-child', get_stylesheet_uri(), array( 'nvs-forge-defaults' ), wp_get_theme()->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'nvs_forge_learning_child_styles', 110 );

// Add custom functions below.
