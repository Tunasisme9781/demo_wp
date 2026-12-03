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
		<?php
         $gia=get_field('gia');
		 $so_luong = get_field('so_luong');
		?>
            <span class="price">
			<?php
				if(($gia=="") || $gia==0) { $gia ='Liên hệ'; }
				
				if(($so_luong == "") || $so_luong == 0) {$so_luong = 'Hết hàng';}
				
			 ?></span>
			 <div class="product-meta">
    <span class="price">Giá: <?php echo esc_html($gia); ?></span>
    <span class="stock">Số lượng: <?php echo esc_html($so_luong); ?></span>
</div>
            <a href="<?php echo esc_url(get_permalink()); ?>" style="background:var(--blue);color:#fff;border-radius:999px;padding:7px 14px;font-weight:800;text-decoration:none">Xem</a>
        </div>
    </div>
</article>
