<?php
/**
 * Template Name: Blog (Blog Page)
 *
 * @package Annam_Partners
 */

get_header();

$page_id = get_queried_object_id();
?>

<!-- 1. Header Banner with decorative elements -->
<div class="page-banner">
	<div class="hexagon-bg" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/image/hexagon-pattern.svg' ); ?>');"></div>
	<div class="banner-glow-circle-1"></div>
	<div class="banner-glow-circle-2"></div>
	
	<div class="container page-banner-container">
		<div class="glass-banner-card fade-up">
			<span class="eyebrow"><?php echo esc_html( annam_field( $page_id, 'blog_01', 'TIN TỨC & SU KIỆN' ) ); ?></span>
			<h1>
				<?php echo esc_html( annam_field( $page_id, 'blog_02', 'Blog & Phân tích' ) ); ?>
			</h1>
			<div class="banner-divider"></div>
			<p>
				<?php echo esc_html( annam_field( $page_id, 'blog_03', 'Góc nhìn chuyên sâu từ đội ngũ chuyên gia ANNAM PARTNERS về thị trường đầu tư và xu hướng tài chính' ) ); ?>
			</p>
		</div>
	</div>
</div>

<!-- 2. Featured Post Section -->
<section class="section-padding featured-post-section">
	<div class="container">
		<?php
		$featured_query = new WP_Query( array(
			'post_type'      => 'post',
			'posts_per_page' => 1,
			'post_status'    => 'publish',
			'orderby'        => 'date',
			'order'          => 'DESC',
		) );

		if ( $featured_query->have_posts() ) {
			while ( $featured_query->have_posts() ) {
				$featured_query->the_post();
				?>
				<div class="fade-up featured-post-wrapper">
					<div class="hexagon-bg" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/image/hexagon-pattern.svg' ); ?>'); opacity: 0.03;"></div>
					
					<div class="featured-post-grid">
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="featured-post-thumb">
								<?php the_post_thumbnail( 'large' ); ?>
							</div>
						<?php else : ?>
							<div class="featured-post-thumb default-thumb">
								<div class="logo-fallback">AP</div>
							</div>
						<?php endif; ?>
						
						<div class="featured-post-body">
							<div class="featured-post-meta">
								<span class="featured-badge">
									<?php echo esc_html( annam_field( $page_id, 'blog_04', 'NỔI BẬT' ) ); ?>
								</span>
								<span class="featured-date">
									<?php echo get_the_date( 'd/m/Y' ); ?>
								</span>
							</div>
							
							<h2 class="featured-title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>
							
							<p class="featured-excerpt">
								<?php echo wp_trim_words( get_the_excerpt(), 30, '...' ); ?>
							</p>
							
							<div class="featured-footer">
								<a href="<?php the_permalink(); ?>" class="cta-btn primary">
									<?php echo esc_html( annam_field( $page_id, 'blog_05', 'Đọc bài viết' ) ); ?>
								</a>
								<?php
								$categories = get_the_category();
								if ( ! empty( $categories ) ) {
									echo '<span class="featured-category">' . esc_html( $categories[0]->name ) . '</span>';
								}
								?>
							</div>
						</div>
					</div>
				</div>
				<?php
			}
			wp_reset_postdata();
		}
		?>
	</div>
</section>

<!-- 3. Blog Posts Grid Section -->
<section class="section-padding blog-grid-section">
	<div class="container">
		<div class="section-header-row">
			<div class="fade-up">
				<span class="eyebrow"><?php echo esc_html( annam_field( $page_id, 'blog_06', 'BÀI VIẾT MỚI NHẤT' ) ); ?></span>
				<h2 class="grid-section-title"><?php echo esc_html( annam_field( $page_id, 'blog_07', 'Tin tức &amp; Phân tích' ) ); ?></h2>
			</div>
			<div class="fade-up">
				<div class="blog-filter-buttons">
					<button class="cta-btn ghost active" data-filter="all"><?php echo esc_html( annam_field( $page_id, 'blog_08', 'Tất cả' ) ); ?></button>
					<button class="cta-btn ghost" data-filter="investment"><?php echo esc_html( annam_field( $page_id, 'blog_09', 'Đầu tư' ) ); ?></button>
					<button class="cta-btn ghost" data-filter="ma"><?php echo esc_html( annam_field( $page_id, 'blog_10', 'M&A' ) ); ?></button>
				</div>
			</div>
		</div>

		<!-- Blog Posts Grid -->
		<div class="grid-3 blog-list-grid">
			<?php
			$blog_query = new WP_Query( array(
				'post_type'      => 'post',
				'posts_per_page' => 9,
				'post_status'    => 'publish',
				'paged'          => get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1,
			) );

			if ( $blog_query->have_posts() ) {
				while ( $blog_query->have_posts() ) {
					$blog_query->the_post();
					?>
					<div class="fade-up blog-card">
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="blog-card-thumb-wrapper">
								<?php the_post_thumbnail( 'medium_large' ); ?>
								<div class="blog-card-category-tag">
									<?php
									$categories = get_the_category();
									if ( ! empty( $categories ) ) {
										echo '<span class="category-badge">' . esc_html( $categories[0]->name ) . '</span>';
									}
									?>
								</div>
							</div>
						<?php else : ?>
							<div class="blog-card-thumb-wrapper fallback-thumb">
								<div class="hexagon-bg" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/image/hexagon-pattern.svg' ); ?>'); opacity: 0.05;"></div>
								<span class="logo-fallback">AP</span>
							</div>
						<?php endif; ?>
						
						<div class="blog-card-body">
							<div class="blog-card-meta">
								<span class="blog-card-date">
									<?php echo get_the_date( 'd/m/Y' ); ?>
								</span>
								<span class="blog-card-readtime">
									<?php echo esc_html( annam_field( $page_id, 'blog_11', '5 min đọc' ) ); ?>
								</span>
							</div>
							
							<h3 class="blog-card-title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h3>
							
							<p class="blog-card-excerpt">
								<?php echo wp_trim_words( get_the_excerpt(), 18, '...' ); ?>
							</p>
							
							<div class="blog-card-footer">
								<a href="<?php the_permalink(); ?>" class="blog-card-link">
									<?php echo esc_html( annam_field( $page_id, 'blog_12', 'Đọc tiếp' ) ); ?>
									<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
								</a>
							</div>
						</div>
					</div>
					<?php
				}
				?>
				</div> <!-- End grid-3 -->
				
				<?php
				// Pagination
				if ( $blog_query->max_num_pages > 1 ) : ?>
					<div class="blog-pagination-wrapper">
						<?php
						$pagination_args = array(
							'total'     => $blog_query->max_num_pages,
							'current'   => max( 1, get_query_var( 'paged' ) ),
							'prev_text' => '&larr; ' . esc_html__( 'Previous', 'annam' ),
							'next_text' => esc_html__( 'Next', 'annam' ) . ' &rarr;',
							'type'      => 'plain',
						);
						echo paginate_links( $pagination_args );
						?>
					</div>
				<?php endif;
				
				wp_reset_postdata();
			} else {
				// Fallback mockup blog posts if no posts exist
				for ( $i = 1; $i <= 3; $i++ ) {
					$mock_title = $i == 1 ? 'Xu hướng đầu tư tài chính năm 2026' : ($i == 2 ? 'Cơ hội sáp nhập & mua lại (M&A) tại thị trường Việt Nam' : 'Quản trị nguồn vốn hiệu quả trong bối cảnh lạm phát');
					$mock_excerpt = $i == 1 ? 'Phân tích các cơ hội đầu tư mới nổi và chiến lược tối ưu hóa danh mục đầu tư trong bối cảnh kinh tế biến động.' : ($i == 2 ? 'Tổng hợp xu hướng M&A nổi bật nhất nửa đầu năm nay và nhận định phát triển cho các ngành chuyển đổi số, y tế & logistics.' : 'Chia sẻ kinh nghiệm tái cấu trúc đòn bẩy tài sản và chiến lược dòng tiền thông minh giúp doanh nghiệp giữ biên lợi nhuận tốt.');
					?>
					<div class="fade-up blog-card">
						<div class="blog-card-thumb-wrapper fallback-thumb">
							<div class="hexagon-bg" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/image/hexagon-pattern.svg' ); ?>'); opacity: 0.05;"></div>
							<span class="logo-fallback">AP</span>
						</div>
						<div class="blog-card-body">
							<div class="blog-card-meta">
								<span class="blog-card-date">
									<?php echo date( 'd/m/Y' ); ?>
								</span>
								<span class="blog-card-readtime">
									<?php echo esc_html( annam_field( $page_id, 'blog_13', '5 min đọc' ) ); ?>
								</span>
							</div>
							
							<h3 class="blog-card-title">
								<a href="#"><?php echo esc_html( annam_field( $page_id, 'blog_14_' . $i, $mock_title ) ); ?></a>
							</h3>
							
							<p class="blog-card-excerpt">
								<?php echo esc_html( annam_field( $page_id, 'blog_15_' . $i, $mock_excerpt ) ); ?>
							</p>
							
							<div class="blog-card-footer">
								<a href="#" class="blog-card-link">
									<?php echo esc_html( annam_field( $page_id, 'blog_16', 'Đọc tiếp' ) ); ?>
									<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
								</a>
							</div>
						</div>
					</div>
					<?php
				}
				?>
				</div> <!-- End grid-3 -->
				<?php
			}
			?>
	</div>
</section>

<!-- 3. CTA Option -->
<?php get_template_part( 'template-parts/section-cta' ); ?>

<?php
get_footer();
