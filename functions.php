<?php
/**
 * RuangHijau Child Theme — functions.php
 * Enqueue custom styles & scripts
 */
function ruanghijau_enqueue_assets() {
    wp_enqueue_style(
        'astra-parent-style',
        get_template_directory_uri() . '/style.css'
    );
    wp_enqueue_style(
        'ruanghijau-custom',
        get_stylesheet_directory_uri() . '/css/custom.css',
        array('astra-parent-style'),
        '1.0.0'
    );
}
add_action( 'wp_enqueue_scripts', 'ruanghijau_enqueue_assets' );