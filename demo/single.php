<?php get_header(); ?>
<?php include get_template_directory() . '/inc/header.php'; ?>

<main>
<section>
    <div class="wrap">
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <?php
                // Lấy danh mục Tin tức của bài đang xem.
                $post_cats = get_the_category();
                ?>
                <article>
                    <?php if (!empty($post_cats)) : ?>
                        <p>
                            <?php foreach ($post_cats as $cat) : ?>
                                <a href="<?php echo esc_url(get_category_link($cat->term_id)); ?>"><?php echo esc_html($cat->name); ?></a>
                            <?php endforeach; ?>
                        </p>
                    <?php endif; ?>

                    <h2><?php echo esc_html(get_the_title()); ?></h2>
                    <p class="sub"><?php echo esc_html(get_the_date()); ?></p>

                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('large', array('alt' => get_the_title(), 'style' => 'width:100%;height:auto;border-radius:18px;margin:18px 0')); ?>
                    <?php endif; ?>

                    <div><?php the_content(); ?></div>
                </article>
            <?php endwhile; ?>
        <?php else : ?>
            <p>Không tìm thấy bài viết.</p>
        <?php endif; ?>
    </div>
</section>
</main>

<?php get_footer(); ?>
