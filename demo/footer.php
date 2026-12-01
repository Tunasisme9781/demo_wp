<footer>
    <div class="wrap fg">
        <div>
            <div class="logo">AquaPark</div>
            <p>Thiết kế, sản xuất và lắp đặt thiết bị công viên nước trọn gói.</p>
        </div>
        <div>
            <h3>Sản phẩm</h3>
            <a href="<?php echo esc_url(home_url('/san-pham/?loai=song-luoi')); ?>">Sông lười</a>
            <a href="<?php echo esc_url(home_url('/san-pham/?loai=water-house')); ?>">Water house</a>
            <a href="<?php echo esc_url(home_url('/san-pham/?loai=duong-truot')); ?>">Đường trượt nước</a>
            <a href="<?php echo esc_url(home_url('/san-pham/?loai=ho-song')); ?>">Hồ tạo sóng</a>
        </div>
        <div>
            <h3>Khám phá</h3>
            <a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a>
            <a href="<?php echo esc_url(home_url('/san-pham/')); ?>">Sản phẩm</a>
            <a href="<?php echo esc_url(home_url('/tin-tuc/')); ?>">Tin tức</a>
        </div>
        <div>
            <h3>Liên hệ</h3>
            <p>0900 000 000<br>info@aquapark.example<br>Hà Nội, Việt Nam</p>
        </div>
    </div>
    <div class="copy">© 2026 AquaPark. Hotline: 0900 000 000 · info@aquapark.example</div>
</footer>

<div class="toast" id="toast" role="status" aria-live="polite"></div>

<script src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/js/app.js"></script>

<?php wp_footer(); ?>

</body>
</html>
