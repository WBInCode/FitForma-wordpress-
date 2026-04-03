<?php get_header(); ?>

<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
<article class="page-content">
    <div class="container">
        <header class="page-header">
            <h1 class="section-title"><?php the_title(); ?></h1>
        </header>
        <div class="page-body">
            <?php the_content(); ?>
        </div>
    </div>
</article>
<?php endwhile; endif; ?>

<?php get_footer(); ?>
