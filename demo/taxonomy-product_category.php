<?php get_header(); ?>
<?php include get_template_directory() . '/inc/header.php'; ?>

<?php
// Lấy danh mục sản phẩm hiện tại từ địa chỉ trang.
$current_term = get_queried_object();
$current_term_id = $current_term && isset($current_term->term_id) ? (int) $current_term->term_id : 0;

// Lấy đường dẫn trang tất cả sản phẩm để quay lại danh sách chung.
$product_archive_url = get_post_type_archive_link('product');
if (!$product_archive_url) {
    $product_archive_url = home_url('/product/');
}

// Lấy các danh mục sản phẩm để tạo liên kết chuyển danh mục.
$product_cats = get_terms(array(
    'taxonomy' => 'product_category',
    'hide_empty' => false,
));
?>

<main>
<section>
    <div class="wrap">
        <h2><?php echo esc_html(single_term_title('', false)); ?></h2>
        <?php if ($current_term && !empty($current_term->description)) : ?>
            <p class="sub"><?php echo esc_html($current_term->description); ?></p>
        <?php else : ?>
            <p class="sub">Thiết bị công viên nước của AquaPark.</p>
        <?php endif; ?>

        <?php if (!is_wp_error($product_cats) && !empty($product_cats)) : ?>
        <div style="display:flex;gap:10px;flex-wrap:wrap;margin:18px 0 24px">
            <a href="<?php echo esc_url($product_archive_url); ?>" style="background:var(--blue);color:#fff;border-radius:999px;padding:7px 14px;font-weight:800;text-decoration:none">Tất cả</a>
            <?php foreach ($product_cats as $cat) : ?>
                <?php $cat_url = get_term_link($cat); ?>
                <?php if (!is_wp_error($cat_url)) : ?>
                    <a href="<?php echo esc_url($cat_url); ?>" style="background:<?php echo $current_term_id === (int) $cat->term_id ? 'var(--aqua)' : 'var(--blue)'; ?>;color:#fff;border-radius:999px;padding:7px 14px;font-weight:800;text-decoration:none"><?php echo esc_html($cat->name); ?></a>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="grid g4">
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>
                    <?php get_template_part('template-parts/product-card'); ?>
                <?php endwhile; ?>
            <?php else : ?>
                <p>Chưa có sản phẩm nào trong danh mục này. <a href="<?php echo esc_url($product_archive_url); ?>">Xem tất cả sản phẩm</a></p>
            <?php endif; ?>
        </div>
    </div>
</section>
</main>

<?php get_footer(); ?>
