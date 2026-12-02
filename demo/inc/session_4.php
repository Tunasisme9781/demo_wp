<section id="news_home">
    <div class="wrap">
        <div class="sh">
            <div>
                <h2>Tin tức mới</h2>
                <p class="sub">Kinh nghiệm đầu tư và vận hành.</p>
            </div>
            <a class="more" href="<?php echo esc_url(get_category_link(24)); ?>">Xem tất cả →</a>

        </div>
        <div class="grid g3">
        <?php  $args = array(
				'post_type'   => 'post',   
				'posts_per_page' => 3,
				'orderby'   => 'date',     
				'order'     => 'ASC',     
				'cat'=> 24            
				);
			$query = new WP_Query($args);
			if ($query->have_posts()) :
			while ($query->have_posts()) : $query->the_post()
?>
            <article>
                <a class="thumb" href="<?php echo the_permalink() ?>">
                    <span id="cat_list" class="tag"> <?php
					$categories = get_the_category();
					foreach ($categories as $category) {
						echo $category->name . ', ';
					}	
					?></span>
					<?php the_post_thumbnail('large', array('alt' => get_the_title())); ?>
					</a>
                <div class="body">
                    <span class="date"><?php echo get_the_date(); ?></span>
                    <h3><a href="<?php echo the_permalink() ?>"><?php echo the_title() ?></a></h3>
                </div>
            </article>
			<?php endwhile;
			wp_reset_postdata();   // bắt buộc sau khi dùng WP_Query tùy chı̉nh
			endif; ?>
        </div>
    </div>
</section>
