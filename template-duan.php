<?php
/**
 * Template Name: Dự Án (Projects List)
 *
 * @package Annam_Partners
 */

get_header();

$page_id = get_queried_object_id();
?>

<!-- 1. Header Banner -->
<div class="page-banner">
	<!-- Banner Slider -->
	<div class="hero-banner-slider">
		<div class="banner-slide active" style="background-image: url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');"></div>
		<div class="banner-slide" style="background-image: url('https://images.unsplash.com/photo-1541888946425-d81bb19240f5?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');"></div>
		
		<!-- Navigation Arrows -->
		<button class="slider-nav slider-prev" aria-label="Previous slide">
			<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
		</button>
		<button class="slider-nav slider-next" aria-label="Next slide">
			<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
		</button>
		
		<!-- Bullet Indicators -->
		<div class="slider-dots">
			<button class="slider-dot active" data-slide="0" aria-label="Go to slide 1"></button>
			<button class="slider-dot" data-slide="1" aria-label="Go to slide 2"></button>
		</div>
	</div>
	
	<div class="hexagon-bg" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/image/hexagon-pattern.svg' ); ?>');"></div>
	<div class="banner-glow-circle-1"></div>
	<div class="banner-glow-circle-2"></div>
	<div class="container page-banner-container">
		<div class="glass-banner-card fade-up" style="max-width: 600px; padding: 40px;">
			<span class="eyebrow"><?php echo esc_html( annam_field( $page_id, 'duan_01', 'HỒ SƠ THỰC THI' ) ); ?></span>
			<h1 style="margin: 0;"><?php echo esc_html( annam_field( $page_id, 'duan_02', 'Dự án thành công' ) ); ?></h1>
		</div>
	</div>
</div>

<!-- 2. Projects Grid Section -->
<section class="section-padding" style="background-color: var(--bg-main);">
	<div class="container">
		<div class="section-title-wrap fade-up">
			<span class="eyebrow"><?php echo esc_html( annam_field( $page_id, 'duan_03', 'THƯƠNG VỤ TIÊU BIỂU' ) ); ?></span>
			<h2 class="section-title"><?php echo esc_html( annam_field( $page_id, 'duan_04', 'Lịch sử tư vấn cấu trúc vốn' ) ); ?></h2>
			<p class="section-desc">
				<?php echo esc_html( annam_field( $page_id, 'duan_05', 'Hội tụ các thương vụ thu hút nguồn lực ngoại, tư vấn M&A và kết hợp liên doanh thành công tại Việt Nam.' ) ); ?>
			</p>
		</div>

		<div class="grid-3 project-grid">
			<?php
			$paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
			$project_query = new WP_Query( array(
				'post_type'      => 'du_an',
				'posts_per_page' => 9,
				'paged'          => $paged,
				'post_status'    => 'publish',
			) );

			if ( $project_query->have_posts() ) {
				while ( $project_query->have_posts() ) {
					$project_query->the_post();
					$quy_mo = get_post_meta( get_the_ID(), 'quy_mo', true );
					$dia_diem = get_post_meta( get_the_ID(), 'dia_diem', true );
					$vai_tro = get_post_meta( get_the_ID(), 'vai_tro', true );
					$role_tag = ! empty( $vai_tro ) ? $vai_tro : 'Advisory';
					?>
					<div class="project-card fade-up">
						<div class="project-thumb">
							<?php 
							if ( has_post_thumbnail() ) {
								the_post_thumbnail( 'medium_large' );
							} else {
								?>
								<img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=900&q=80" alt="<?php the_title_attribute(); ?>" loading="lazy" />
								<?php
							}
							?>
							<div class="project-card-meta"><?php echo esc_html( $role_tag ); ?></div>
						</div>
						<div class="project-info">
							<h3 class="project-card-title"><?php the_title(); ?></h3>
							
							<div class="project-preview-details">
								<?php if ( ! empty( $quy_mo ) ) : ?>
									<div class="project-spec-item">
										<span class="project-spec-label"><?php echo esc_html( annam_field( $page_id, 'duan_06', 'Quy mô' ) ); ?></span>
										<span class="project-spec-val"><?php echo esc_html( $quy_mo ); ?></span>
									</div>
								<?php endif; ?>
								
								<?php if ( ! empty( $dia_diem ) ) : ?>
									<div class="project-spec-item">
										<span class="project-spec-label"><?php echo esc_html( annam_field( $page_id, 'duan_07', 'Địa điểm' ) ); ?></span>
										<span class="project-spec-val"><?php echo esc_html( $dia_diem ); ?></span>
									</div>
								<?php endif; ?>
							</div>

							<a href="<?php the_permalink(); ?>" class="project-card-btn">
								<?php echo esc_html( annam_field( $page_id, 'duan_08', 'Xem chi tiết' ) ); ?>
								<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
							</a>
						</div>
					</div>
					<?php
				}
				?>
				</div>
				<div class="fade-up blog-pagination-wrapper">
					<?php
					echo paginate_links( array(
						'base'      => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
						'format'    => '?paged=%#%',
						'current'   => max( 1, $paged ),
						'total'     => $project_query->max_num_pages,
						'prev_text' => __( '« Trước', 'annam' ),
						'next_text' => __( 'Sau »', 'annam' ),
					) );
					?>
				</div>
				<?php
				wp_reset_postdata();
			} else {
				// Fallback mockup list if no dynamic posts are present
				$mockups = array(
					array( 'title' => annam_field( $page_id, 'duan_09', 'Thỏa thuận sáp nhập Công ty Dược An Phong' ), 'scale' => '22,000,000 USD', 'loc' => 'Hà Nội', 'role' => 'Lead Advisory', 'img' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-4.0.3&auto=format&fit=crop&w=900&q=80' ),
					array( 'title' => annam_field( $page_id, 'duan_10', 'Thu hút nguồn vốn ngoại Tập đoàn Thủy sản Viễn Đông' ), 'scale' => '35,000,000 USD', 'loc' => 'Trà Vinh', 'role' => 'M&A Advisory', 'img' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&auto=format&fit=crop&w=900&q=80' ),
					array( 'title' => annam_field( $page_id, 'duan_11', 'Cơ cấu lại đòn bẩy tài sản Cảng biển Vinalink' ), 'scale' => '50,000,000 USD', 'loc' => 'Hải Phòng', 'role' => 'Asset Structuring', 'img' => 'https://images.unsplash.com/photo-1724597500306-a4cbb7d1324e?ixlib=rb-4.0.3&auto=format&fit=crop&w=900&q=80' ),
					array( 'title' => annam_field( $page_id, 'duan_12', 'Tái tổ chức nợ vay Tổng công ty Nhựa Sài Gòn' ), 'scale' => '12,500,000 USD', 'loc' => 'Bình Dương', 'role' => 'Debt Restructuring', 'img' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=900&q=80' ),
					array( 'title' => annam_field( $page_id, 'duan_13', 'Xúc tiến liên doanh sản xuất Năng lượng xanh Nam Bộ' ), 'scale' => '80,000,000 USD', 'loc' => 'Cần Thơ', 'role' => 'Joint Venture', 'img' => 'https://images.unsplash.com/photo-1677273459827-e212995b079d?ixlib=rb-4.0.3&auto=format&fit=crop&w=900&q=80' ),
					array( 'title' => annam_field( $page_id, 'duan_14', 'Tập Hợp nguồn đầu tư chuỗi khách sạn Luxury Heritage' ), 'scale' => '45,000,000 USD', 'loc' => 'Khánh Hòa', 'role' => 'Investment Lead', 'img' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?ixlib=rb-4.0.3&auto=format&fit=crop&w=900&q=80' )
				);
				
				foreach ( $mockups as $mock ) {
					?>
					<div class="project-card fade-up">
						<div class="project-thumb">
							<img src="<?php echo esc_url( $mock['img'] ); ?>" alt="<?php echo esc_attr( $mock['title'] ); ?>" loading="lazy" />
							<div class="project-card-meta"><?php echo esc_html( $mock['role'] ); ?></div>
						</div>
						<div class="project-info">
							<h3 class="project-card-title"><?php echo esc_html( $mock['title'] ); ?></h3>
							
							<div class="project-preview-details">
								<div class="project-spec-item">
									<span class="project-spec-label"><?php echo esc_html( annam_field( $page_id, 'duan_15', 'Quy mô' ) ); ?></span>
									<span class="project-spec-val"><?php echo esc_html( $mock['scale'] ); ?></span>
								</div>
								<div class="project-spec-item">
									<span class="project-spec-label"><?php echo esc_html( annam_field( $page_id, 'duan_16', 'Địa điểm' ) ); ?></span>
									<span class="project-spec-val"><?php echo esc_html( $mock['loc'] ); ?></span>
								</div>
							</div>

							<a href="#" class="project-card-btn">
								<?php echo esc_html( annam_field( $page_id, 'duan_17', 'Xem chi tiết' ) ); ?>
								<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
							</a>
						</div>
					</div>
					<?php
				}
				?>
				</div>
				<?php
			}
			?>
	</div>
</section>

<!-- 3. CTA Section -->
<?php get_template_part( 'template-parts/section-cta' ); ?>

<?php
get_footer();
