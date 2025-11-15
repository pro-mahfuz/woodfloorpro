<?php
/**
 * Title: Latest Products Grid with Pagination
 * Slug: woodfloors-pro/latest-products
 * Categories: featured, products
 * Block Types: core/group
 * Viewport Width: 1200
 */
?>

<?php
// Get current page for pagination
$paged = get_query_var('paged') ? get_query_var('paged') : 1;

// Fetch WooCommerce products
$args = [
    'post_type'      => 'product',
    'posts_per_page' => 8,
    'post_status'    => 'publish',
    'paged'          => $paged,
];

$products = new WP_Query($args);
?>

<section class="py-16 bg-white">
    <div class="container mx-auto px-4">

        <!-- Heading -->
        <h2 class="text-4xl font-bold text-center mb-12 text-amber-800">
            Latest Products
        </h2>

        <!-- Product Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
            <?php if ($products->have_posts()) :
                while ($products->have_posts()) : $products->the_post();
                    global $product; ?>
                    
                    <div class="bg-white border border-gray-200 rounded-xl p-4 group hover:shadow-lg transition duration-300 text-center">
                        <a href="<?php the_permalink(); ?>">
                            <div class="w-full h-40 flex justify-center items-center mb-4 overflow-hidden rounded-lg">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('medium', [
                                        'class' => 'object-cover w-full h-full group-hover:scale-105 transition-transform duration-300'
                                    ]); ?>
                                <?php else : ?>
                                    <img src="<?php echo esc_url(wc_placeholder_img_src()); ?>" class="object-cover w-full h-full" />
                                <?php endif; ?>
                            </div>

                            <h3 class="text-lg font-semibold mb-2 truncate"><?php the_title(); ?></h3>
                            <div class="text-amber-700 font-bold text-lg"><?php echo wp_kses_post($product->get_price_html()); ?></div>
                        </a>
                    </div>

                <?php endwhile;
                wp_reset_postdata();
            endif; ?>
        </div>

        <!-- Pagination -->
        <div class="mt-8 flex justify-center space-x-2">
            <?php
            echo paginate_links([
                'total'   => $products->max_num_pages,
                'current' => $paged,
                'mid_size'=> 1,
                'prev_text' => '&laquo;',
                'next_text' => '&raquo;',
                'type'    => 'list',
            ]);
            ?>
        </div>

    </div>
</section>

<style>
ul.page-numbers {
    @apply flex space-x-2;
    list-style: none;
    padding: 0;
}

ul.page-numbers li a,
ul.page-numbers li span {
    @apply px-4 py-2 border rounded-md text-gray-700 hover:bg-amber-700 hover:text-white transition;
}

ul.page-numbers li .current {
    @apply bg-amber-700 text-white border-amber-700;
}
</style>
