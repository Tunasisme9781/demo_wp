<footer>
    <div class="wrap fg">
        <div>
            <div class="logo">AquaPark</div>
            <p>Thiết kế, sản xuất và lắp đặt thiết bị công viên nước trọn gói.</p>
        </div>
        <div>
            <h3>Sản phẩm</h3>
            <?php
$footer_product_cats = get_terms(array(
    'taxonomy' => 'product_category',
    'hide_empty' => false,
));
?>
<?php if (!is_wp_error($footer_product_cats)) : ?>
    <?php foreach ($footer_product_cats as $cat) : ?>
        <?php $cat_url = get_term_link($cat); ?>
        <?php if (!is_wp_error($cat_url)) : ?>
            <a href="<?php echo esc_url($cat_url); ?>"><?php echo esc_html($cat->name); ?></a>
        <?php endif; ?>
    <?php endforeach; ?>
<?php endif; ?>
        </div>
        <div>
            <h3>Khám phá</h3>
            <a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a>
            <a href="<?php echo esc_url(get_post_type_archive_link('product')); ?>">Sản phẩm</a>
<a href="<?php echo esc_url(get_category_link(24)); ?>">Tin tức</a>
        </div>
        <div>
            <h3>Liên hệ</h3>
            <p>0900 000 000<br>info@aquapark.example<br>Hà Nội, Việt Nam</p>
        </div>
    </div>
    <div class="copy">© 2026 AquaPark. Hotline: 0900 000 000 · info@aquapark.example</div>
</footer>

<div class="toast" id="toast" role="status" aria-live="polite"></div>

<?php $app_js_version = filemtime(get_template_directory() . '/assets/js/app.js'); ?>
<script src="<?php echo esc_url(get_template_directory_uri() . '/assets/js/app.js?ver=' . $app_js_version); ?>"></script>

<?php wp_footer(); ?>

</body>
</html>
