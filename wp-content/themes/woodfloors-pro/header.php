<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class('font-sans antialiased bg-amber-50 text-gray-800'); ?>>
    <!-- Top Bar -->
    <div class="bg-amber-900 text-white py-2 text-sm">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <span>Call: (555) 123-4567</span>
            <span>Free In-Home Estimate</span>
        </div>
    </div>

    <!-- Main Header -->
    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <?php if (has_custom_logo()) : the_custom_logo(); else: ?>
                    <h1 class="text-2xl font-bold text-amber-800">
                        <a href="<?php echo home_url(); ?>">WoodFloors Pro</a>
                    </h1>
                <?php endif; ?>
            </div>

            <nav class="hidden md:flex space-x-8">
                <?php
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container' => false,
                    'menu_class' => 'flex space-x-8',
                    'fallback_cb' => false,
                    'item_spacing' => 'preserve',
                    'walker' => new class extends Walker_Nav_Menu {
                        function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
                            $output .= '<a href="' . $item->url . '" class="text-gray-700 hover:text-amber-700 font-medium transition">' . $item->title . '</a>';
                        }
                    }
                ]);
                ?>
            </nav>

            <!-- <a href="<?php echo wc_get_cart_url(); ?>" class="bg-amber-700 text-white px-4 py-2 rounded hover:bg-amber-800 transition">
                Cart (<?php echo WC()->cart->get_cart_contents_count(); ?>)
            </a> -->
        </div>
    </header>