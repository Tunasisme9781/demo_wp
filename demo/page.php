<?php get_header(); ?>
<?php include get_template_directory() . '/inc/header.php'; ?>

<main>
    <section>
        <div class="wrap">
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>
                    <h1 class="h2"><?php the_title(); ?></h1>
                    <div class="art">
                        <?php the_content(); ?>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>