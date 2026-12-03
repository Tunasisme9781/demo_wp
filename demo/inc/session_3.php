<section style="padding-top: 0">
    <div class="wrap">
        <div class="promo">
            <div>
                <h2>Ưu đãi mùa hè 2026</h2>
                <p>Giảm 10% cho đường trượt đua nhiều làn và trạm châm hóa chất tự động. Áp dụng đến hết 31/12/2026.</p>
            </div>
            <?php
			$uu_dai_page = get_page_by_path('uu-dai');
			$uu_dai_url = $uu_dai_page ? get_permalink($uu_dai_page) : home_url('/uu-dai/');
			?>
<a class="btn" href="<?php echo esc_url(home_url('/uu-dai')); ?>">Xem ưu đãi</a>        </div>
    </div>
</section>
<section class="alt">
    <div class="wrap">
        <h2>Phản hồi</h2>
        <div class="grid g3 quotes">
            <?php
            // Lấy 3 bài Phản hồi trong wp-admin để hiện ở trang chủ
            $feedback_query = new WP_Query(array(
                'post_type' => 'feedback',
                'posts_per_page' => 3,
                'orderby' => 'date',
                'order' => 'ASC',
            ));
            if ($feedback_query->have_posts()) :
                while ($feedback_query->have_posts()) : $feedback_query->the_post();
            ?>
            <blockquote>
                <?php the_content(); ?>
                <cite><?php echo esc_html(get_the_title()); ?></cite>
            </blockquote>
            <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
    </div>
</section>
