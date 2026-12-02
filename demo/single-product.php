<?php get_header(); ?>
<?php include get_template_directory() . '/inc/header.php'; ?>

<?php
// Lấy đường dẫn trang tất cả sản phẩm để quay lại danh sách.
$product_archive_url = get_post_type_archive_link('product');
if (!$product_archive_url) {
    $product_archive_url = home_url('/product/');
}
?>

<main>
<section>
    <div class="wrap">
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <?php
                // Lấy danh mục thật của sản phẩm đang xem.
                $product_terms = get_the_terms(get_the_ID(), 'product_category');
                ?>
                <p><a href="<?php echo esc_url($product_archive_url); ?>">← Tất cả sản phẩm</a></p>

                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:28px;align-items:start">
                    <div>
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('large', array('alt' => get_the_title(), 'style' => 'width:100%;height:auto;border-radius:18px')); ?>
                        <?php else : ?>
                            <svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" role="img" aria-label="<?php echo esc_attr(get_the_title()); ?>" style="width:100%;height:auto;border-radius:18px"><use href="#p1" /></svg>
                        <?php endif; ?>
                    </div>

                    <div>
                        <?php if ($product_terms && !is_wp_error($product_terms)) : ?>
                            <p>
                                <?php foreach ($product_terms as $term) : ?>
                                    <?php $term_url = get_term_link($term); ?>
                                    <?php if (!is_wp_error($term_url)) : ?>
                                        <a href="<?php echo esc_url($term_url); ?>"><?php echo esc_html($term->name); ?></a>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </p>
                        <?php endif; ?>

                        <h2><?php echo esc_html(get_the_title()); ?></h2>
                        <p class="price">Liên hệ báo giá</p>
                        <div><?php the_content(); ?></div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else : ?>
            <p>Không tìm thấy sản phẩm. <a href="<?php echo esc_url($product_archive_url); ?>">Xem tất cả sản phẩm</a></p>
        <?php endif; ?>
    </div>
</section>
</main>

<?php get_footer(); ?>
