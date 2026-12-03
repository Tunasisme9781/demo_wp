<?php
/**
 * Template Name: Trang Ưu Đãi
 * Description: Thiết kế trang Ưu đãi mùa hè 2026 cho WordPress theme AquaPark.
 */

get_header();
?>

<?php
// Lấy đường dẫn trang tất cả sản phẩm để khách xem sản phẩm áp dụng.
$product_archive_url = get_post_type_archive_link('product');
?>

<main><?php
/**
 * Template Name: Trang Ưu Đãi
 * Description: Thiết kế trang Ưu đãi mùa hè 2026 cho WordPress theme AquaPark.
 */

get_header();
include get_template_directory() . '/inc/header.php';

// Khởi tạo toàn bộ liên kết động bằng hàm WordPress (không dùng link cứng)
$home_url       = home_url( '/' );
$uu_dai_page    = get_page_by_path( 'uu-dai' );
$uu_dai_url     = $uu_dai_page ? get_permalink( $uu_dai_page ) : get_permalink();
$products_url   = get_post_type_archive_link( 'product' );
$products_url   = $products_url ? $products_url : $home_url;
$cart_page      = get_page_by_path( 'gio-hang' );
$cart_url       = $cart_page ? get_permalink( $cart_page ) : $products_url;
$products_anchor = $uu_dai_url . '#san-pham-ap-dung';

// Tìm các sản phẩm áp dụng ưu đãi bằng WP_Query (không tạo thẻ sản phẩm cứng)
$all_product_ids = get_posts(
	array(
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => 100,
		'fields'         => 'ids',
		'no_found_rows'  => true,
	)
);

$target_keywords = array(
	'đường trượt đua nhiều làn',
	'duong truot dua nhieu lan',
	'trạm châm hóa chất tự động',
	'tram cham hoa chat tu dong',
);

$matched_product_ids = array();
if ( ! empty( $all_product_ids ) ) {
	foreach ( $all_product_ids as $pid ) {
		$title_norm = mb_strtolower( get_the_title( $pid ), 'UTF-8' );
		$slug_norm  = strtolower( str_replace( '-', ' ', (string) get_post_field( 'post_name', $pid ) ) );

		foreach ( $target_keywords as $kw ) {
			if ( false !== mb_strpos( $title_norm, $kw, 0, 'UTF-8' ) || false !== strpos( $slug_norm, $kw ) ) {
				$matched_product_ids[] = (int) $pid;
				break;
			}
		}
	}
}

$promo_query_args = array(
	'post_type'      => 'product',
	'post_status'    => 'publish',
	'posts_per_page' => 6,
);

if ( ! empty( $matched_product_ids ) ) {
	$promo_query_args['post__in']       = $matched_product_ids;
	$promo_query_args['orderby']        = 'post__in';
	$promo_query_args['posts_per_page'] = count( $matched_product_ids );
}

$promo_products = new WP_Query( $promo_query_args );

// Lấy danh mục sản phẩm động nếu taxonomy tồn tại
$product_terms = array();
if ( taxonomy_exists( 'product_cat' ) ) {
	$terms_result = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'number'     => 6,
		)
	);
	if ( ! is_wp_error( $terms_result ) && ! empty( $terms_result ) ) {
		$product_terms = $terms_result;
	}
}
?>

<main id="primary" class="ud-page">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>

			<!-- HERO: Ưu đãi mùa hè 2026 -->
			<section class="promo ud-hero" aria-labelledby="ud-hero-title">
				<div class="wrap">
					<nav class="ud-breadcrumb" aria-label="<?php esc_attr_e( 'Điều hướng', 'aquapark' ); ?>">
						<a href="<?php echo esc_url( $home_url ); ?>"><?php esc_html_e( 'Trang chủ', 'aquapark' ); ?></a>
						<span aria-hidden="true">/</span>
						<a href="<?php echo esc_url( $uu_dai_url ); ?>" aria-current="page"><?php the_title(); ?></a>
					</nav>

					<div class="ud-hero-grid">
						<div class="ud-hero-copy">
							<span class="ud-eyebrow"><?php esc_html_e( 'Ưu đãi mùa hè 2026', 'aquapark' ); ?></span>

							<h1 id="ud-hero-title" class="ud-hero-title">
								<?php the_title(); ?>
							</h1>

							<p class="sub ud-hero-lead">
								<?php esc_html_e( 'Giảm ngay 10% cho các hạng mục thiết bị công viên nước chủ lực — giải pháp đồng bộ cho dự án khai thác mùa cao điểm 2026.', 'aquapark' ); ?>
							</p>

							<ul class="ud-hero-meta" aria-label="<?php esc_attr_e( 'Thông tin ưu đãi chính', 'aquapark' ); ?>">
								<li>
									<span class="ud-meta-label"><?php esc_html_e( 'Mức ưu đãi', 'aquapark' ); ?></span>
									<strong class="ud-meta-val ud-meta-val--coral"><?php esc_html_e( 'Giảm 10%', 'aquapark' ); ?></strong>
								</li>
								<li>
									<span class="ud-meta-label"><?php esc_html_e( 'Hạn áp dụng', 'aquapark' ); ?></span>
									<strong class="ud-meta-val"><?php esc_html_e( 'Đến 31/12/2026', 'aquapark' ); ?></strong>
								</li>
								<li>
									<span class="ud-meta-label"><?php esc_html_e( 'Phạm vi', 'aquapark' ); ?></span>
									<strong class="ud-meta-val"><?php esc_html_e( '2 dòng sản phẩm', 'aquapark' ); ?></strong>
								</li>
							</ul>

							<div class="ud-hero-actions">
								<a class="btn ud-btn-primary" href="<?php echo esc_url( $products_anchor ); ?>">
									<?php esc_html_e( 'Xem sản phẩm áp dụng', 'aquapark' ); ?>
								</a>
								<a class="btn ud-btn-ghost" href="<?php echo esc_url( $products_url ); ?>">
									<?php esc_html_e( 'Tất cả sản phẩm', 'aquapark' ); ?>
								</a>
							</div>
						</div>

						<div class="ud-hero-visual">
							<div class="card ud-voucher">
								<div class="thumb ud-voucher-thumb">
									<?php if ( has_post_thumbnail() ) : ?>
										<?php the_post_thumbnail( 'large', array( 'class' => 'ud-voucher-img', 'loading' => 'eager' ) ); ?>
									<?php else : ?>
										<div class="ud-voucher-art" aria-hidden="true">
											<span class="ud-voucher-season"><?php esc_html_e( 'AQUAPARK • SUMMER 2026', 'aquapark' ); ?></span>
											<span class="ud-voucher-percent">-10%</span>
											<span class="ud-voucher-deadline"><?php esc_html_e( 'Áp dụng đến 31/12/2026', 'aquapark' ); ?></span>
										</div>
									<?php endif; ?>
									<span class="ud-badge-discount"><?php esc_html_e( 'GIẢM 10%', 'aquapark' ); ?></span>
								</div>

								<div class="ud-voucher-body">
									<div class="ud-voucher-head">
										<span><?php esc_html_e( 'Sản phẩm áp dụng', 'aquapark' ); ?></span>
										<span class="ud-deadline-pill"><?php esc_html_e( 'Hạn 31/12/2026', 'aquapark' ); ?></span>
									</div>
									<ul class="ud-applicable-list">
										<li><?php esc_html_e( 'Đường trượt đua nhiều làn', 'aquapark' ); ?></li>
										<li><?php esc_html_e( 'Trạm châm hóa chất tự động', 'aquapark' ); ?></li>
									</ul>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>

			<!-- NỘI DUNG TỪ WP-ADMIN (Page uu-dai) -->
			<section class="ud-section ud-section--cms" aria-label="<?php esc_attr_e( 'Chi tiết chương trình ưu đãi', 'aquapark' ); ?>">
				<div class="wrap">
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'card ud-cms-card' ); ?>>
						<div class="ud-section-head">
							<h2 class="h2"><?php esc_html_e( 'Thông tin chương trình', 'aquapark' ); ?></h2>
							<p class="sub"><?php esc_html_e( 'Nội dung cập nhật trực tiếp từ hệ thống quản trị AquaPark.', 'aquapark' ); ?></p>
						</div>
						<div class="ud-cms-content">
							<?php the_content(); ?>
						</div>
					</article>
				</div>
			</section>

			<!-- SẢN PHẨM ÁP DỤNG (WP_Query + template-parts/product-card) -->
			<section id="san-pham-ap-dung" class="ud-section ud-section--products" aria-labelledby="ud-products-heading">
				<div class="wrap">
					<div class="ud-section-head ud-section-head--split">
						<div>
							<h2 id="ud-products-heading" class="h2"><?php esc_html_e( 'Sản phẩm áp dụng ưu đãi giảm 10%', 'aquapark' ); ?></h2>
							<p class="sub">
								<?php esc_html_e( 'Áp dụng trực tiếp cho đường trượt đua nhiều làn và trạm châm hóa chất tự động đến hết ngày 31/12/2026.', 'aquapark' ); ?>
							</p>
						</div>
						<a class="btn ud-btn-outline" href="<?php echo esc_url( $products_url ); ?>">
							<?php esc_html_e( 'Xem toàn bộ danh mục', 'aquapark' ); ?>
						</a>
					</div>

					<?php if ( ! empty( $product_terms ) ) : ?>
						<div class="ud-terms" aria-label="<?php esc_attr_e( 'Danh mục sản phẩm', 'aquapark' ); ?>">
							<?php foreach ( $product_terms as $term ) : ?>
								<?php
								$term_link = get_term_link( $term );
								if ( is_wp_error( $term_link ) ) {
									continue;
								}
								?>
								<a class="ud-term-chip" href="<?php echo esc_url( $term_link ); ?>">
									<?php echo esc_html( $term->name ); ?>
								</a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<?php if ( $promo_products->have_posts() ) : ?>
						<div class="grid ud-products-grid">
							<?php
							while ( $promo_products->have_posts() ) :
								$promo_products->the_post();
								get_template_part( 'template-parts/product-card' );
							endwhile;
							wp_reset_postdata();
							?>
						</div>
					<?php else : ?>
						<div class="card ud-empty-card">
							<p class="sub"><?php esc_html_e( 'Danh sách sản phẩm áp dụng đang được cập nhật. Bạn có thể xem toàn bộ sản phẩm hiện có tại cửa hàng.', 'aquapark' ); ?></p>
							<a class="btn ud-btn-primary" href="<?php echo esc_url( $products_url ); ?>">
								<?php esc_html_e( 'Xem sản phẩm áp dụng', 'aquapark' ); ?>
							</a>
						</div>
					<?php endif; ?>
				</div>
			</section>

			<!-- ĐIỀU KIỆN ÁP DỤNG & CÁCH NHẬN ƯU ĐÃI -->
			<section class="ud-section ud-section--guide" aria-label="<?php esc_attr_e( 'Điều kiện và cách nhận ưu đãi', 'aquapark' ); ?>">
				<div class="wrap">
					<div class="grid ud-info-grid">
						<div class="card ud-info-card">
							<span class="ud-card-tag ud-card-tag--aqua"><?php esc_html_e( 'Quy định', 'aquapark' ); ?></span>
							<h2 class="h2"><?php esc_html_e( 'Điều kiện áp dụng', 'aquapark' ); ?></h2>
							<p class="sub"><?php esc_html_e( 'Áp dụng minh bạch cho đơn hàng đủ điều kiện trong thời gian khuyến mãi.', 'aquapark' ); ?></p>

							<ul class="ud-checklist">
								<li><?php esc_html_e( 'Mức ưu đãi: giảm trực tiếp 10% trên giá niêm yết sản phẩm.', 'aquapark' ); ?></li>
								<li><?php esc_html_e( 'Thời hạn chương trình: áp dụng đến hết ngày 31/12/2026.', 'aquapark' ); ?></li>
								<li><?php esc_html_e( 'Sản phẩm áp dụng: đường trượt đua nhiều làn và trạm châm hóa chất tự động.', 'aquapark' ); ?></li>
								<li><?php esc_html_e( 'Không áp dụng cộng dồn đồng thời với các chương trình chiết khấu khác.', 'aquapark' ); ?></li>
								<li><?php esc_html_e( 'Đơn hàng được xác nhận và hoàn tất đặt cọc trong thời hạn ưu đãi.', 'aquapark' ); ?></li>
							</ul>
						</div>

						<div class="card ud-info-card">
							<span class="ud-card-tag ud-card-tag--coral"><?php esc_html_e( 'Hướng dẫn', 'aquapark' ); ?></span>
							<h2 class="h2"><?php esc_html_e( 'Cách nhận ưu đãi', 'aquapark' ); ?></h2>
							<p class="sub"><?php esc_html_e( 'Chỉ 3 bước nhanh gọn để áp dụng mức giảm 10% cho dự án của bạn.', 'aquapark' ); ?></p>

							<ol class="ud-steps">
								<li>
									<span class="ud-step-num">01</span>
									<div>
										<strong><?php esc_html_e( 'Chọn sản phẩm áp dụng', 'aquapark' ); ?></strong>
										<p><?php esc_html_e( 'Mở chi tiết đường trượt đua nhiều làn hoặc trạm châm hóa chất tự động trong danh sách phía trên.', 'aquapark' ); ?></p>
									</div>
								</li>
								<li>
									<span class="ud-step-num">02</span>
									<div>
										<strong><?php esc_html_e( 'Thêm vào giỏ hàng', 'aquapark' ); ?></strong>
										<p><?php esc_html_e( 'Chọn cấu hình mong muốn, thêm sản phẩm vào giỏ hàng để kiểm tra tạm tính.', 'aquapark' ); ?></p>
									</div>
								</li>
								<li>
									<span class="ud-step-num">03</span>
									<div>
										<strong><?php esc_html_e( 'Xác nhận đơn trước 31/12/2026', 'aquapark' ); ?></strong>
										<p><?php esc_html_e( 'Hoàn tất gửi yêu cầu từ giỏ hàng để đội ngũ AquaPark áp dụng mức giảm 10%.', 'aquapark' ); ?></p>
									</div>
								</li>
							</ol>

							<div class="ud-card-actions">
								<a class="btn ud-btn-primary" href="<?php echo esc_url( $products_anchor ); ?>">
									<?php esc_html_e( 'Xem sản phẩm áp dụng', 'aquapark' ); ?>
								</a>
								<a class="btn ud-btn-outline" href="<?php echo esc_url( $cart_url ); ?>">
									<?php esc_html_e( 'Đi tới giỏ hàng', 'aquapark' ); ?>
								</a>
							</div>
						</div>
					</div>
				</div>
			</section>

			<!-- CTA CUỐI TRANG -->
			<section class="ud-section ud-section--cta" aria-labelledby="ud-cta-title">
				<div class="wrap">
					<div class="promo ud-cta-banner">
						<div class="ud-cta-copy">
							<span class="ud-eyebrow ud-eyebrow--light"><?php esc_html_e( 'Hạn áp dụng đến 31/12/2026', 'aquapark' ); ?></span>
							<h2 id="ud-cta-title" class="h2 ud-cta-title">
								<?php esc_html_e( 'Sẵn sàng nâng cấp dự án với ưu đãi giảm 10%?', 'aquapark' ); ?>
							</h2>
							<p class="sub ud-cta-sub">
								<?php esc_html_e( 'Chọn ngay đường trượt đua nhiều làn hoặc trạm châm hóa chất tự động trước khi chương trình kết thúc.', 'aquapark' ); ?>
							</p>
						</div>
						<div class="ud-cta-actions">
							<a class="btn ud-btn-sun" href="<?php echo esc_url( $products_anchor ); ?>">
								<?php esc_html_e( 'Xem sản phẩm áp dụng', 'aquapark' ); ?>
							</a>
							<a class="btn ud-btn-ghost-light" href="<?php echo esc_url( $cart_url ); ?>">
								<?php esc_html_e( 'Mở giỏ hàng', 'aquapark' ); ?>
							</a>
						</div>
					</div>
				</div>
			</section>

		<?php endwhile; ?>
	<?php endif; ?>
</main>

<?php
get_footer();
