<?php get_header(); ?>
<?php include get_template_directory() . '/inc/header.php'; ?>

<main>
    <section>
        <div class="wrap">
            <p class="crumb"><a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a> / <?php single_cat_title(); ?></p>
            <h1 class="h2"><?php single_cat_title(); ?></h1>

            <?php if (category_description()) : ?>
                <p class="sub"><?php echo wp_kses_post(category_description()); ?></p>
            <?php endif; ?>

            <?php if (have_posts()) : ?>
                <div class="grid g3">
                    <?php while (have_posts()) : the_post(); ?>
                        <article>
                            <a class="thumb" href="<?php echo esc_url(get_permalink()); ?>" style="display:block;aspect-ratio:3/2;overflow:hidden">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('medium', array('alt' => get_the_title(), 'style' => 'width:100%;height:100%;object-fit:cover;object-position:center;display:block')); ?>
                                <?php endif; ?>
                            </a>
                            <div class="body">
                                <span class="date"><?php echo esc_html(get_the_date()); ?></span>
                                <h3><a href="<?php echo esc_url(get_permalink()); ?>"><?php echo esc_html(get_the_title()); ?></a></h3>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>

                <?php the_posts_pagination(); ?>
            <?php else : ?>
                <p>Chưa có bài viết nào trong danh mục này.</p>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>
