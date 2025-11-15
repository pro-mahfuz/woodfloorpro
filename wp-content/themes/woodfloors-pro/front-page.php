<?php get_header(); ?>

<!-- Hero Section -->
<?php 
$hero_img = get_template_directory_uri() . '/images/banner_7.png';
$fallback_img = 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80';
?>
<section class="relative h-screen bg-cover bg-center bg-no-repeat bg-gray-800 overflow-hidden"
         style="background-image: url('<?php echo esc_url($hero_img); ?>'), url('<?php echo esc_url($fallback_img); ?>');">
    
    <!-- Dark Overlay – 60% opacity (ideal for readability) -->
    <div class="absolute inset-0 bg-black/30"></div>

    <!-- Content -->
    <div class="container mx-auto px-4 h-full flex flex-col items-center justify-center text-center text-white relative z-10">
        <div class="max-w-4xl">
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-bold mb-4 
                       [text-shadow:_0_4px_8px_rgba(0,0,0,0.6)] leading-tight">
                Transform Your Space with Real Wood
            </h1>
            <p class="text-lg sm:text-xl mb-8 
                       [text-shadow:_0_2px_4px_rgba(0,0,0,0.5)] max-w-2xl mx-auto">
                Premium hardwood floors • Expert installation • Lifetime durability
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="<?php echo wc_get_page_permalink('shop'); ?>" 
                   class="bg-amber-700 hover:bg-amber-800 text-white px-8 py-3 rounded-lg text-lg font-medium transition 
                          [text-shadow:_0_2px_4px_rgba(0,0,0,0.3)]">
                    Order Now
                </a>
                <!-- <a href="<?php echo get_permalink(get_page_by_path('services')); ?>" 
                   class="bg-white hover:bg-gray-100 text-amber-700 px-8 py-3 rounded-lg text-lg font-medium transition 
                          [text-shadow:_0_2px_4px_rgba(0,0,0,0.2)]">
                    Get Free Quote
                </a> -->
            </div>
        </div>
    </div>
</section>

<!-- Services -->
<!-- <section class="py-16 bg-amber-50">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold text-center mb-12 text-amber-800">We Provide Flooring Services</h2>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-lg shadow text-center">
                <div class="w-16 h-16 bg-amber-700 text-white rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">Tool</div>
                <h3 class="text-xl font-bold mb-3">Professional Installation</h3>
                <p class="text-gray-600 mb-4">Expert fitting by certified craftsmen. Starting at $5/sq ft.</p>
                <a href="#" class="text-amber-700 font-bold hover:underline">Learn More</a>
            </div>
            <div class="bg-white p-8 rounded-lg shadow text-center">
                <div class="w-16 h-16 bg-amber-700 text-white rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">Wrench</div>
                <h3 class="text-xl font-bold mb-3">Repair & Refinishing</h3>
                <p class="text-gray-600 mb-4">Restore worn floors to like-new condition.</p>
                <a href="#" class="text-amber-700 font-bold hover:underline">Get Quote</a>
            </div>
            <div class="bg-white p-8 rounded-lg shadow text-center">
                <div class="w-16 h-16 bg-amber-700 text-white rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">Home</div>
                <h3 class="text-xl font-bold mb-3">Free Consultation</h3>
                <p class="text-gray-600 mb-4">In-home measurement & design advice.</p>
                <a href="#" class="text-amber-700 font-bold hover:underline">Book Now</a>
            </div>
        </div>
    </div>
</section> -->

<!-- Services Section -->

<?php echo do_shortcode('[services_grid posts_per_page="4"]'); ?>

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

<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold text-center mb-12 text-amber-800">Latest Products</h2>

        <?php
        // Get all product categories
        $product_categories = get_terms([
            'taxonomy'   => 'product_cat',
            'hide_empty' => true,
        ]);

        if (!empty($product_categories) && !is_wp_error($product_categories)) : ?>
            <!-- Tabs -->
            <div class="flex flex-wrap justify-center mb-8 space-x-4">
                <?php $first = true; foreach ($product_categories as $category) : ?>
                    <button style="padding: 6px 15px;"
                        class="tab-btn inline-block rounded-full border border-amber-700 text-amber-700 hover:bg-amber-700 hover:text-white transition 
                            <?php echo $first ? 'active bg-amber-700 text-white' : ''; ?>" 
                        data-tab="<?php echo esc_attr($category->slug); ?>">
                        <?php echo esc_html($category->name); ?>
                    </button>
                <?php $first = false; endforeach; ?>
            </div>

            <!-- Tab Content -->
            <?php 
            $first = true; 
            foreach ($product_categories as $category) :
                $args = [
                    'post_type'      => 'product',
                    'posts_per_page' => 16,
                    'tax_query'      => [
                        [
                            'taxonomy' => 'product_cat',
                            'field'    => 'slug',
                            'terms'    => $category->slug,
                        ],
                    ],
                ];
                $products = new WP_Query($args);
                if ($products->have_posts()) : ?>
                    <div class="tab-content <?php echo $first ? '' : 'hidden'; ?>" id="<?php echo esc_attr($category->slug); ?>">

                        <!-- Horizontal scrollable row -->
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
                                        <!-- <a href="<?php the_permalink(); ?>" class="block w-full bg-amber-700 text-white text-center py-2 rounded hover:bg-amber-800 transition">View Details</a> -->
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                <?php endif; 
                wp_reset_postdata(); 
                $first = false; 
            endforeach; 
            ?>

        <?php endif; ?>
    </div>

    <!-- JS for tab switching -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const tabs = document.querySelectorAll(".tab-btn");
            const contents = document.querySelectorAll(".tab-content");

            tabs.forEach(tab => {
                tab.addEventListener("click", () => {
                    const target = tab.getAttribute("data-tab");

                    // Remove active states
                    tabs.forEach(t => t.classList.remove("active", "bg-amber-700", "text-white"));
                    contents.forEach(c => c.classList.add("hidden"));

                    // Activate selected tab
                    tab.classList.add("active", "bg-amber-700", "text-white");
                    document.getElementById(target).classList.remove("hidden");
                });
            });
        });
    </script>
</section>


<?php get_footer(); ?>