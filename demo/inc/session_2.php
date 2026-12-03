<?php



// Lấy đường dẫn trang tất cả sản phẩm cho nút xem tất cả.
$home_product_archive_url = get_post_type_archive_link('product');
if (!$home_product_archive_url) {
    $home_product_archive_url = home_url('/product/');
}

// Trang chủ là khối phụ nên dùng truy vấn phụ để lấy sản phẩm cho thanh trượt.
$home_product_query = new WP_Query(array(
    'post_type' => 'product',
    'posts_per_page' => 3,
    'orderby' => 'date',
    'order' => 'DESC',
));
?>
<section class="alt">
    <div class="wrap">
        <div class="sh">
            <div>
                <h2>Sản phẩm được chọn nhiều</h2>
                <p class="sub">Những mẫu bán chạy và mới nhất.</p>
            </div>
            <a class="more" href="<?php echo esc_url($home_product_archive_url); ?>">Xem tất cả →</a>
        </div>

        <div id="home-product-track" style="display:flex;gap:20px;overflow-x:auto;scroll-snap-type:x mandatory;padding:6px 2px 18px">
            <?php if ($home_product_query->have_posts()) : ?>
                <?php while ($home_product_query->have_posts()) : $home_product_query->the_post(); ?>
                    <div style="flex:0 0 min(320px,85vw);scroll-snap-align:start">
                        <?php get_template_part('template-parts/product-card'); ?>
                    </div>
                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
            <?php else : ?>
                <p>Chưa có sản phẩm nào được đăng.</p>
            <?php endif; ?>
        </div>
    </div>
</section>
