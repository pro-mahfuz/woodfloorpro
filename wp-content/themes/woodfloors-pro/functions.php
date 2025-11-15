<?php
// Enqueue Tailwind CSS (JIT CDN) + Custom JS
add_action( 'wp_enqueue_scripts', 'woodfloors_enqueue_assets' );
function woodfloors_enqueue_assets() {
    // Tailwind CSS – correct CDN path
    wp_enqueue_style(
        'tailwind-css',
        get_template_directory_uri() . '/assets/css/tailwind.css',
        [],
        filemtime(get_template_directory() . '/assets/css/tailwind.css')
    );

    wp_enqueue_script(
        'theme-js',
        get_template_directory_uri() . '/js/main.js',
        ['jquery'],
        '1.0',
        true
    );
}

// Theme Setup
add_action('after_setup_theme', 'woodfloors_setup');
add_action('after_setup_theme', function() {
    add_image_size('service_image', 600, 600, true); // hard crop
});
function woodfloors_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', ['search-form', 'comment-form']);
    add_theme_support('woocommerce');
    add_theme_support('block-templates');
    add_theme_support('block-patterns');
    

    register_nav_menus([
        'primary' => 'Main Menu'
    ]);
}

// WooCommerce: Sale Badge
add_action('woocommerce_before_shop_loop_item_title', 'woodfloors_sale_badge');
function woodfloors_sale_badge() {
    global $product;
    if ($product->is_on_sale()) {
        echo '<span class="absolute top-2 left-2 bg-red-600 text-white text-xs px-2 py-1 rounded">SALE</span>';
    }
}


function woodfloors_register_patterns() {
    register_block_pattern(
        'woodfloors-pro/latest-products',
        [
            'title'       => __('Latest Products Grid', 'woodfloors-pro'),
            'description' => __('Show latest WooCommerce products in a TailwindCSS grid with pagination.', 'woodfloors-pro'),
            'categories'  => ['featured', 'products'],
            'content'     => file_get_contents(get_template_directory() . '/patterns/latest-products.php'),
        ]
    );
}
add_action('init', 'woodfloors_register_patterns');