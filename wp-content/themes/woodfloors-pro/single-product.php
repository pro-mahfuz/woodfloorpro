<?php get_header(); global $product; ?>
<div class="container mx-auto px-4 py-12">
    <div class="grid md:grid-cols-2 gap-12">
        <div>
            <?php the_post_thumbnail('large', ['class' => 'w-full rounded-lg shadow-lg']); ?>
        </div>
        <div>
            <h1 class="text-3xl font-bold mb-4"><?php the_title(); ?></h1>
            <div class="text-3xl font-bold text-amber-700 mb-6"><?php echo $product->get_price_html(); ?></div>
            <div class="prose mb-6"><?php the_content(); ?></div>
            <?php woocommerce_template_single_add_to_cart(); ?>
        </div>
    </div>
</div>
<?php get_footer(); ?>