<?php get_header(); ?>
<?php include get_template_directory() . '/inc/header.php'; ?>

<main>
<section>
    <div class="wrap">
        <h2><?php echo esc_html(single_term_title('', false)); ?></h2>
        <?php if (term_description()) : ?>
            <div class="sub"><?php echo wp_kses_post(term_description()); ?></div>
        <?php endif; ?>

        <div class="grid g4">
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>
                    <?php if (get_post_type() === 'product') : ?>
                        <?php get_template_part('template-parts/product-card'); ?>
                    <?php else : ?>
                        <article class="card">
                            <div class="body">
                                <h3><a href="<?php echo esc_url(get_permalink()); ?>"><?php echo esc_html(get_the_title()); ?></a></h3>
                                <p><?php echo esc_html(get_the_excerpt()); ?></p>
                            </div>
                        </article>
                    <?php endif; ?>
                <?php endwhile; ?>
            <?php else : ?>
                <p>Chưa có nội dung nào trong mục này.</p>
            <?php endif; ?>
        </div>
    </div>
</section>
</main>

<?php get_footer(); ?>
