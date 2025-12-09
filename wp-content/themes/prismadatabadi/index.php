<?php
// Silently redirect to front-page or show nothing.
// In a full theme, this would be a blog loop.
get_header();
?>
<div class="container mx-auto px-6 py-20">
    <h1 class="text-3xl font-bold text-slate-900">Latest Updates</h1>
    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
        <article class="mb-8 p-6 bg-white rounded-xl shadow-sm border border-slate-100">
            <h2 class="text-2xl font-bold mb-2"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <div class="text-slate-600">
                <?php the_excerpt(); ?>
            </div>
        </article>
    <?php endwhile; else : ?>
        <p><?php esc_html_e( 'Sorry, no posts matched your criteria.' ); ?></p>
    <?php endif; ?>
</div>
<?php get_footer(); ?>
