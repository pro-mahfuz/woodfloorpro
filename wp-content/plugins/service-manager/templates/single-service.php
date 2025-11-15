<?php get_header(); ?>

<?php 
$subtitle = get_post_meta(get_the_ID(), '_sm_subtitle', true);
$banner   = get_post_meta(get_the_ID(), '_sm_banner', true);
$price    = get_post_meta(get_the_ID(), '_sm_price', true);
$icon  = get_post_meta(get_the_ID(), '_sm_icon', true);
?>

<!-- Hero Section -->
<?php 
$hero_img = get_template_directory_uri() . '/images/banner_7.png';
$fallback_img = 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80';
?>
<?php if ($banner): ?>
<section class="relative w-full bg-center bg-cover bg-no-repeat overflow-hidden"
    style="background-image: url('<?php echo esc_url($banner); ?>'); height: 300px;">
    
    <!-- Dark Overlay -->
    <div class="absolute inset-0 bg-black/30"></div>

    <!-- Content -->
    <div class="container mx-auto px-4 h-full flex flex-col justify-center text-start text-white relative z-10">
        <div class="max-w-4xl">
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-bold mb-4 
                    [text-shadow:_0_4px_8px_rgba(0,0,0,0.6)] leading-tight">
                <?php the_title(); ?>
            </h1>
            <h4 class="text-2xl sm:text-2xl md:text-2xl font-bold mb-4 
                    [text-shadow:_0_4px_8px_rgba(0,0,0,0.6)] leading-tight">
                The flooring of next level
            </h4>
        </div>
    </div>
</section>
<?php endif; ?>





<div class="container mx-auto px-4 py-12">

    <?php while (have_posts()) : the_post(); ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-0">

            <div style="padding-right: 10px;" class="mx-auto">
                <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('service_image', [
                            'class' => 'w-full h-auto max-w-[600px] object-cover rounded-lg shadow',
                            'style' => 'height: 500px; width: 600px'
                        ]); ?>
                <?php endif; ?>
            </div>

            <div style="padding-left: 10px;">
                <div class="text-gray-700 prose max-w-none">
                    <h6 class="text-xl font-bold text-amber-800 mb-6"><?php the_title(); ?> in the UAE</h6>
                    <?php if ($subtitle): ?>
                        <h2 class="font-bold text-3xl text-gray-600 mb-6"><?php echo esc_html($subtitle); ?></h2>
                    <?php endif; ?>
                    <?php the_content(); ?>
                </div>

                <?php if ($price): ?>
                    <div class="p-6 bg-gray-100 rounded-xl shadow mb-10">
                        <p class="text-xl font-bold text-amber-700">Price: <?php echo esc_html($price); ?></p>

                        <?php if ($icon): ?>
                            <img src="<?php echo esc_url($icon); ?>" class="w-16 mt-3" />
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            </div>

        </div>
        <!-- <a href="<?php echo site_url('/'); ?>" class="text-amber-700 underline">← Back to Home</a> -->

    <?php endwhile; ?>

</div>



<!-- Featured Products -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4 text-center">

        

        <?php
        // Get service category
        $categories = get_the_terms(get_the_ID(), 'category');

        if (!empty($categories) && !is_wp_error($categories)) {

            $cat = $categories[0]; // first category
            
            // Query WooCommerce products under same category slug
            $args = [
                'post_type'      => 'product',
                'posts_per_page' => 8,
                'tax_query'      => [
                    [
                        'taxonomy' => 'product_cat',
                        'field'    => 'slug',
                        'terms'    => $cat->slug,
                    ],
                ],
            ];

            $products = new WP_Query($args);

            ?>
        

            <h2 class="text-4xl font-bold text-center mb-12 text-amber-800">Latest <?php echo esc_html($cat->name) ?> Products</h2>

            <?php

            if ($products->have_posts()) : ?>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 xl:grid-cols-8 gap-6">

                    <?php while ($products->have_posts()) : $products->the_post(); global $product; ?>

                        <div class="relative overflow-hidden group transition mb-8 p-6">
                            <div class="flex justify-center items-center">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('thumbnail', [
                                        'class' => 'w-[200px] h-[200px] object-cover group-hover:scale-105 transition-transform duration-300',
                                    ]); ?>
                                <?php else : ?>
                                    <img src="<?php echo esc_url(wc_placeholder_img_src()); ?>" alt="Placeholder"
                                        class="w-[200px] h-[200px] object-cover" />
                                <?php endif; ?>
                            </div>

                            <div class="p-4 text-center mt-4 md:mt-8">
                                <h3 class="text-base font-semibold mb-1 truncate"><?php the_title(); ?></h3>
                                <div class="text-lg font-bold text-amber-700">
                                    <?php echo wp_kses_post($product->get_price_html()); ?>
                                </div>
                            </div>
                        </div>

                    <?php endwhile; ?>

                </div>

            <?php endif;
            wp_reset_postdata();
        }
        ?>

    </div>
</section>


<!-- CTA -->
<?php 
$hero_img = get_template_directory_uri() . '/images/background_4.jpg';
?>
<section class="py-16 bg-amber-700 text-white relative bg-cover bg-center bg-no-repeat bg-gray-800 overflow-hidden"
         style="background-image: url('<?php echo esc_url($hero_img); ?>');">
    
    <!-- Dark Overlay (70% opacity) -->
    <div class="absolute inset-0 bg-black/30"></div>

    <!-- Content -->
    <div class="container mx-auto px-4 text-center relative z-10">
        <h1 class="text-4xl md:text-5xl font-bold mb-6">Ready to Upgrade Your Spaces?</h1>
        
        <!-- Phone -->
        <h3 class="text-xl md:text-2xl mb-4">
            For Free Estimate, Dial 
            <a href="tel:+13209876543" 
               class="inline-block underline hover:text-amber-300 transition font-bold text-2xl md:text-3xl">
                (320) 987-6543
            </a>
        </h3>
        
        <!-- Email -->
        <h3 class="text-xl md:text-2xl mb-8">
            Or Email 
            <a href="mailto:sale@Palatka.com" 
               class="inline-block underline hover:text-amber-300 transition font-bold text-2xl md:text-3xl">
                sale@Palatka.com
            </a>
        </h3>

        <!-- Optional: Contact Form 7 -->
        <!-- <?php echo do_shortcode('[contact-form-7 id="123" title="Quote Request"]'); ?> -->
    </div>
</section>



<?php get_footer(); ?>
