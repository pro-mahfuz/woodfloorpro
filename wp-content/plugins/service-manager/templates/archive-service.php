<?php get_header(); 
?>

<div class="container mx-auto px-4 my-6">
    <h2 class="text-4xl font-bold text-center mb-12 text-amber-800">Our Services</h2>
    <div class="grid md:grid-cols-4 gap-4">
        
        <?php while (have_posts()) : the_post(); ?>
        <a href="<?php the_permalink(); ?>">
            <div class="relative overflow-hidden group box-border size-32 border-4 p-4">
                <div class="flex aspect-w-1 aspect-h-1 justify-center">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('medium', ['class' => 'w-80 h-80 object-cover group-hover:scale-105 transition', 'alt' => get_the_title()]); ?>
                    <?php endif; ?>
                </div>
                <div class="p-6">
                    <h3 class="text-xl text-center font-bold mb-2"><?php the_title(); ?></h3>
                    <div class="text-2xl font-bold text-amber-700 mb-3">
                        <?php the_excerpt(); ?>
                    </div>
                </div>
            </div>
        </a>
        <?php endwhile; ?>
    </div>
</div>

<?php get_footer(); ?>
