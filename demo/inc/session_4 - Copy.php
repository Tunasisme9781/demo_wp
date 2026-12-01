<section id="news_home">
    <div class="wrap">
        <div class="sh">
            <div>
                <h2>Tin tức mới</h2>
                <p class="sub">Kinh nghiệm đầu tư và vận hành.</p>
            </div>
            <a class="more" href="<?php echo esc_url(home_url('/tin-tuc/')); ?>">Xem tất cả →</a>
        </div>
        <div class="grid g3">
            <?php if (have_posts()) : ?>
			<?php while (have_posts()) : the_post(); ?>
            <article>
                <a class="thumb" href="<?php echo the_permalink() ?>">
                    <span id="cat_list" class="tag"> <?php
$categories = get_the_category();

foreach ($categories as $category) {
    echo $category->name . ', ';
}

					//print get_the_category(', '); 
					
					?></span>
					<?php the_post_thumbnail('medium'); ?>
				
					</a>
                <div class="body">
                    <span class="date"><?php echo get_the_date(); ?></span>
                    <h3><a href="<?php echo the_permalink() ?>"><?php echo the_title() ?></a></h3>
                </div>
            </article>
			<?php endwhile; ?>
			<?php else : ?>
			<p>Không có bài viết nào.</p>
			<?php endif; ?>
        </div>
    </div>
</section>
