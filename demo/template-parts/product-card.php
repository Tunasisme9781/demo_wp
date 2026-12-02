<?php
/**
 * Thẻ sản phẩm dùng chung.
 *
 * File này chỉ hiện một sản phẩm. Nó được gọi bên trong vòng lặp,
 * sau khi WordPress đã chạy the_post() cho sản phẩm hiện tại.
 */

// Lấy danh mục sản phẩm thật của sản phẩm hiện tại.
$product_terms = get_the_terms(get_the_ID(), 'product_category');
$product_cat_name = $product_terms && !is_wp_error($product_terms)
    ? implode(', ', wp_list_pluck($product_terms, 'name'))
    : 'Sản phẩm';
$product_url = get_permalink();
$product_image_url = get_the_post_thumbnail_url(get_the_ID(), 'medium');
?>
<article class="card">
    <a class="thumb" href="<?php echo esc_url(get_permalink()); ?>" style="display:block;aspect-ratio:3/2;overflow:hidden">
        <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('large', array('alt' => get_the_title(), 'style' => 'width:100%;height:100%;object-fit:cover;object-position:center;display:block')); ?>
        <?php else : ?>
            <svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" role="img" aria-label="<?php echo esc_attr(get_the_title()); ?>" style="width:100%;height:100%;display:block"><use href="#p1" /></svg>
        <?php endif; ?>
    </a>

    <div class="body">
        <span class="cat"><?php echo esc_html($product_cat_name); ?></span>
        <h3><a href="<?php echo esc_url(get_permalink()); ?>"><?php echo esc_html(get_the_title()); ?></a></h3>

        <div class="foot">
            <span class="price">Liên hệ báo giá</span>
            <span style="display:flex;gap:8px;flex-wrap:wrap;justify-content:flex-end">
                <button class="add" type="button" data-id="<?php echo esc_attr(get_the_ID()); ?>" data-name="<?php echo esc_attr(get_the_title()); ?>" data-url="<?php echo esc_url($product_url); ?>" data-image="<?php echo esc_url($product_image_url); ?>" style="background:#fff;color:var(--blue);border:2px solid var(--blue);border-radius:999px;padding:7px 12px;font-weight:800;cursor:pointer">Thêm vào giỏ</button>
                <a href="<?php echo esc_url($product_url); ?>" style="background:var(--blue);color:#fff;border-radius:999px;padding:7px 14px;font-weight:800;text-decoration:none">Xem</a>
            </span>
        </div>
    </div>
</article>
