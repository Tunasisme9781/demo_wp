<?php
$products_url = get_post_type_archive_link('product');
if (!$products_url) {
    $products_url = home_url('/');
}

$guide_url = get_category_link(24);
if (!$guide_url || is_wp_error($guide_url)) {
    $guide_url = home_url('/');
}
?>
<div class="hero">
    <img
        class="hero-poster"
        src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/hero.jpg'); ?>"
        alt=""
        aria-hidden="true"
    >
    <video
        class="hero-video"
        autoplay
        muted
        loop
        playsinline
        aria-hidden="true"
        poster="<?php echo esc_url(get_template_directory_uri() . '/assets/images/hero.jpg'); ?>"
    >
        <source src="<?php echo esc_url(get_template_directory_uri() . '/assets/videos/hero.mp4'); ?>" type="video/mp4">
    </video>
    <div class="wrap hg">
        <div class="hero-copy">
            <span class="pill">Thiết bị công viên nước chính hãng</span>
            <h1>Biến mặt bằng của bạn thành <em>thiên đường nước</em></h1>
            <p>
                Sông lười, water house, đường trượt, hồ tạo sóng và hệ thống vận hành. Thiết kế, sản xuất, lắp đặt và
                bảo hành trọn gói.
            </p>
            <div class="cta">
                <a class="btn" href="<?php echo esc_url($products_url); ?>">Khám phá sản phẩm</a>
                <a class="btn ghost" href="<?php echo esc_url($guide_url); ?>">Cẩm nang đầu tư</a>
            </div>
            <div class="stats">
                <div><b>120+</b><span>Dự án</span></div>
                <div><b>15</b><span>Năm kinh nghiệm</span></div>
                <div><b>24 tháng</b><span>Bảo hành</span></div>
            </div>
        </div>
        <div class="heroart">
            <div class="thumb">
                <img
                    src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/hero.jpg'); ?>"
                    alt="Đường trượt nước"
                    decoding="async"
                >
            </div>
            <div class="heroart-chips">
                <span class="chip c1">★ 4,9/5 từ chủ đầu tư</span>
                <span class="chip c2">Giao lắp toàn quốc</span>
            </div>
        </div>
    </div>
    <svg class="wv" viewBox="0 0 1200 60" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 30c150-40 300 40 450 0s300 40 450 0 200 20 300 0v30H0z" />
    </svg>
</div>
