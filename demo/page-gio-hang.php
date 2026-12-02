<?php get_header(); ?>
<?php include get_template_directory() . '/inc/header.php'; ?>

<?php
// Lấy đường dẫn trang tất cả sản phẩm để khách quay lại chọn thêm.
$product_archive_url = get_post_type_archive_link('product');
?>

<main>
    <section>
        <div class="wrap">
            <p class="crumb"><a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a> / Giỏ hàng</p>
            <h1 class="h2">Giỏ hàng</h1>
            <p class="sub">Các sản phẩm bạn chọn sẽ hiện ở đây để gửi yêu cầu báo giá.</p>

            <div id="empty">
                <p>Giỏ hàng đang trống.</p>
                <p><a class="btn" href="<?php echo esc_url($product_archive_url); ?>">Xem sản phẩm</a></p>
            </div>

            <div id="cartBox" hidden>
                <div class="cartgrid">
                    <div id="cartItems"></div>
                    <div>
                        <div class="total"><span>Tổng</span><span id="total">Liên hệ báo giá</span></div>
                        <p>Giá sản phẩm sẽ được báo theo cấu hình và số lượng thực tế.</p>
                        <p><a class="btn" href="<?php echo esc_url($product_archive_url); ?>">Chọn thêm sản phẩm</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
