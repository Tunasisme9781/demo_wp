<?php
// Lấy danh mục sản phẩm thật từ WordPress để hiện ở trang chủ.
$home_product_cats = get_terms(array(
    'taxonomy' => 'product_category',
    'hide_empty' => false,
));

// Các hình minh họa có sẵn trong header, dùng luân phiên cho từng danh mục.
$home_cat_icons = array('p1', 'p3', 'p5', 'p7', 'p9', 'p11');
?>
<section>
    <div class="wrap">
        <h2>Danh mục nổi bật</h2>
        <p class="sub">Các nhóm thiết bị cho mọi loại hình công viên nước.</p>
        <div class="grid tiles">
            <?php if (!is_wp_error($home_product_cats) && !empty($home_product_cats)) : ?>
                <?php foreach ($home_product_cats as $index => $cat) : ?>
                    <?php $cat_url = get_term_link($cat); ?>
                    <?php $cat_image_url = function_exists('z_taxonomy_image_url') ? z_taxonomy_image_url($cat->term_id, 'large', false) : ''; ?>
                    <?php if (!is_wp_error($cat_url)) : ?>
                        <a class="tile" href="<?php echo esc_url($cat_url); ?>">
                            <div class="thumb" style="aspect-ratio:3/2;overflow:hidden">
                                <?php if ($cat_image_url) : ?>
                                    <img src="<?php echo esc_url($cat_image_url); ?>" alt="<?php echo esc_attr($cat->name); ?>" style="width:100%;height:100%;object-fit:cover;object-position:center;display:block">
                                <?php else : ?>
                                    <svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" role="img" aria-label="<?php echo esc_attr($cat->name); ?>" style="width:100%;height:100%;display:block">
                                        <use href="#<?php echo esc_attr($home_cat_icons[$index % count($home_cat_icons)]); ?>" />
                                    </svg>
                                <?php endif; ?>
                            </div>
                            <div class="tb">
                                <b><?php echo esc_html($cat->name); ?></b>
                                <span><?php echo $cat->description !== '' ? esc_html($cat->description) : esc_html($cat->count . ' sản phẩm'); ?></span>
                            </div>
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php else : ?>
                <p>Chưa có danh mục sản phẩm nào.</p>
            <?php endif; ?>
        </div>
    </div>
</section>
