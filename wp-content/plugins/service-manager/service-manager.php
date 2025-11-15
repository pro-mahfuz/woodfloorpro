<?php
/**
 * Plugin Name: Services Manager
 * Description: Custom post type for services with title, featured image, and description. Shortcode: [services_grid].
 * Version: 1.0
 * Author: Your Name
 * Requires at least: 6.0
 * Tested up to: 6.6
 * License: GPL v2 or later
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Register Custom Post Type: Services
function services_manager_register_cpt() {
    $labels = [
        'name'                  => 'Services',
        'singular_name'         => 'Service',
        'menu_name'             => 'Services',
        'name_admin_bar'        => 'Service',
        'add_new'               => 'Add New',
        'add_new_item'          => 'Add New Service',
        'new_item'              => 'New Service',
        'edit_item'             => 'Edit Service',
        'view_item'             => 'View Service',
        'all_items'             => 'All Services',
        'search_items'          => 'Search Services',
        'parent_item_colon'     => 'Parent Services:',
        'not_found'             => 'No services found.',
        'not_found_in_trash'    => 'No services found in Trash.',
    ];

    $args = [
        'labels'                => $labels,
        'description'           => 'Custom post type for services with title, image, and description.',
        'public'                => true,
        'publicly_queryable'    => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'query_var'             => true,
        'rewrite'               => ['slug' => 'services'],
        'capability_type'       => 'post',
        'has_archive'           => true,
        'hierarchical'          => false,
        'menu_position'         => 20,
        'menu_icon'             => 'dashicons-admin-tools',
        'supports'              => ['title', 'editor', 'thumbnail'],  // Title, Description (editor), Picture (thumbnail)
        'show_in_rest'          => true,  // Gutenberg support
        'taxonomies'            => ['category'],  // Optional: Use categories for service types
    ];

    register_post_type('service', $args);
}
add_action('init', 'services_manager_register_cpt');

// Enqueue Frontend Styles (Optional: Basic grid styling)
function services_manager_enqueue_styles() {
    if (!is_admin()) {
        wp_enqueue_style('services-manager-style', plugin_dir_url(__FILE__) . 'style.css', [], '1.0');
    }
}
add_action('wp_enqueue_scripts', 'services_manager_enqueue_styles');

// Shortcode: [services_grid] - Display services in a grid
function services_manager_shortcode($atts) {
    $atts = shortcode_atts([
        'posts_per_page' => 6,
        'orderby'        => 'date',
        'order'          => 'ASC',
    ], $atts, 'services_grid');

    $args = [
        'post_type'      => 'service',
        'posts_per_page' => $atts['posts_per_page'],
        'orderby'        => $atts['orderby'],
        'order'          => $atts['order'],
        'post_status'    => 'publish',
    ];

    $query = new WP_Query($args);

    ob_start(); // Start output buffering
    if ($query->have_posts()) : ?>
        <section class="py-16 bg-gray-50">
            <div class="container mx-auto px-4">
                <h2 class="text-4xl font-bold text-center mb-12 text-amber-800">We Provide Services</h2>
                <div class="grid md:grid-cols-4 gap-4">
                    <?php
                    if ($query->have_posts()) : while ($query->have_posts()) : $query->the_post(); ?>
                    <a href="<?php the_permalink(); ?>">
                        <div class="relative overflow-hidden group box-border size-32 border-4 p-4">
                            <div class="flex aspect-w-1 aspect-h-1 justify-center">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('medium', [
                                        'class' => 'w-80 h-80 object-cover group-hover:scale-105 transition', 
                                        'style' => 'height: 250px; width: 250px',
                                        'alt' => get_the_title()
                                    ]); ?>
                                <?php endif; ?>
                            </div>
                            <div class="p-6">
                                <h3 class="text-xl text-center font-bold mb-2"><?php the_title(); ?></h3>
                                <!-- <div class="text-2xl font-bold text-amber-700 mb-3">
                                    <?php the_excerpt(); ?>
                                </div> -->
                            </div>
                        </div>
                    </a>   
                    <?php endwhile; wp_reset_postdata(); endif; ?>
                </div>
            </div>
        </section>
        
        <?php wp_reset_postdata(); ?>
    <?php else : ?>
        <p>No services found.</p>
    <?php endif;

    return ob_get_clean(); // Return the HTML
}
add_shortcode('services_grid', 'services_manager_shortcode');

// ---------------------------------------------
// Add Meta Box: Subtitle, Banner Image, Price
// ---------------------------------------------
function sm_add_service_meta_box() {
    add_meta_box(
        'sm_service_details',
        'Service Details',
        'sm_service_meta_callback',
        'service',
        'normal',
        'default'
    );
}
add_action('add_meta_boxes', 'sm_add_service_meta_box');


function sm_service_meta_callback($post) {
    wp_nonce_field('sm_save_service_meta', 'sm_service_meta_nonce');

    $subtitle = get_post_meta($post->ID, '_sm_subtitle', true);
    $banner   = get_post_meta($post->ID, '_sm_banner', true);
    $price    = get_post_meta($post->ID, '_sm_price', true);
    ?>

    <style>
        .sm-field { margin-bottom: 20px; }
        .sm-label { font-weight: bold; display:block; margin-bottom: 5px; }
    </style>

    <div class="sm-field">
        <label class="sm-label">Sub Title:</label>
        <input type="text" name="sm_subtitle" value="<?php echo esc_attr($subtitle); ?>" class="widefat">
    </div>

    <div class="sm-field">
        <label class="sm-label">Price ($):</label>
        <input type="text" name="sm_price" value="<?php echo esc_attr($price); ?>" class="widefat">
    </div>

    <div class="sm-field">
        <label class="sm-label">Banner Image URL:</label>
        <input type="text" name="sm_banner" value="<?php echo esc_url($banner); ?>" class="widefat">

        <button class="button sm-upload-banner" style="margin-top:10px;">Upload Banner</button>

        <?php if ($banner): ?>
            <div style="margin-top:10px;">
                <img src="<?php echo esc_url($banner); ?>" style="max-width: 300px; height:auto;">
            </div>
        <?php endif; ?>
    </div>

    <script>
        jQuery(document).ready(function($){
            var uploader;
            $('.sm-upload-banner').on('click', function(e){
                e.preventDefault();
                let button = $(this);
                if (uploader) uploader.open();

                uploader = wp.media({
                    title: 'Select Banner Image',
                    multiple: false
                });

                uploader.on('select', function(){
                    var attachment = uploader.state().get('selection').first().toJSON();
                    button.prev('input').val(attachment.url);
                });

                uploader.open();
            });
        });
    </script>

    <?php
}

// SAVE Meta
function sm_save_service_meta($post_id) {

    if (!isset($_POST['sm_service_meta_nonce']) || !wp_verify_nonce($_POST['sm_service_meta_nonce'], 'sm_save_service_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['sm_subtitle'])) {
        update_post_meta($post_id, '_sm_subtitle', sanitize_text_field($_POST['sm_subtitle']));
    }

    if (isset($_POST['sm_price'])) {
        update_post_meta($post_id, '_sm_price', sanitize_text_field($_POST['sm_price']));
    }

    if (isset($_POST['sm_banner'])) {
        update_post_meta($post_id, '_sm_banner', esc_url_raw($_POST['sm_banner']));
    }
}
add_action('save_post', 'sm_save_service_meta');


// ---------------------------------------------
// LOAD CUSTOM SINGLE & ARCHIVE TEMPLATES
// ---------------------------------------------
function sm_templates($template) {
    if (is_singular('service')) {
        return plugin_dir_path(__FILE__) . 'templates/single-service.php';
    }

    if (is_post_type_archive('service')) {
        return plugin_dir_path(__FILE__) . 'templates/archive-service.php';
    }

    return $template;
}
add_filter('template_include', 'sm_templates');
?>