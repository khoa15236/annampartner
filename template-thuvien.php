<?php
/**
 * Template Name: Thư Viện (Library / Resources)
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
		<div class="banner-slide" style="background-image: url('https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2015&q=80');"></div>
		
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
			<span class="eyebrow"><?php echo esc_html( annam_field( $page_id, 'thuvien_01', 'TÀI LIỆU CHIẾN LƯỢC' ) ); ?></span>
			<h1 style="margin: 0;"><?php echo esc_html( annam_field( $page_id, 'thuvien_02', 'Thư viện tài liệu' ) ); ?></h1>
		</div>
	</div>
</div>

<!-- 2. Documentation Download Section -->
<section class="section-padding" style="background-color: var(--bg-main);">
	<div class="container">
		<div class="section-title-wrap fade-up">
			<span class="eyebrow"><?php echo esc_html( annam_field( $page_id, 'thuvien_03', 'TẢI TÀI LIỆU KHOA HỌC' ) ); ?></span>
			<h2 class="section-title"><?php echo esc_html( annam_field( $page_id, 'thuvien_04', 'Ấn phẩm &amp; Báo cáo phân tích' ) ); ?></h2>
			<p class="section-desc">
				<?php echo esc_html( annam_field( $page_id, 'thuvien_05', 'Các tài liệu, cẩm nang và nghiên cứu vĩ mô được tổng hợp bởi bộ phận phân tích đầu tư của ANNAM PARTNERS.' ) ); ?>
			</p>
		</div>

		<!-- Resource Grid list -->
		<div class="grid-3" style="margin-top: 50px;">
			
			<!-- Item 1: Profile -->
			<div class="fade-up" style="background-color: var(--bg-card); border: 1px solid var(--border-color); border-radius: 4px; overflow: hidden; display: flex; flex-direction: column; justify-content: space-between; height: 100%;">
				<div style="padding: 30px;">
					<span style="font-family: var(--font-eyebrow); font-size: 0.65rem; color: var(--text-accent); letter-spacing: 0.1em; text-transform: uppercase; display: block; margin-bottom: 8px;">BROCHURE 2026</span>
					<h3 style="font-family: var(--font-display); font-size: 1.45rem; text-transform: uppercase; margin-bottom: 12px;"><?php echo esc_html( annam_field( $page_id, 'thuvien_06', 'Hồ sơ năng lực doanh nghiệp' ) ); ?></h3>
					<p style="color: var(--text-muted); font-size: 0.88rem; line-height: 1.6;"><?php echo esc_html( annam_field( $page_id, 'thuvien_07', 'Tổng hợp chi tiết đầy đủ hồ sơ năng lực điều hành tài chính, các giải pháp tư vấn tiêu chuẩn và tiểu sử ban lãnh đạo.' ) ); ?></p>
				</div>
				<div style="padding: 24px 30px; border-top: 1px solid var(--border-color); background-color: var(--bg-secondary); display: flex; justify-content: space-between; align-items: center;">
					<span style="font-size: 0.8rem; color: var(--text-muted);">PDF (8.4 MB)</span>
					<a href="#" class="project-card-btn" style="font-size: 0.72rem; letter-spacing: 0.05em; font-weight:700;">
						<?php echo esc_html( annam_field( $page_id, 'thuvien_08', 'Tải xuống' ) ); ?> &darr;
					</a>
				</div>
			</div>

			<!-- Item 2: Report -->
			<div class="fade-up" style="background-color: var(--bg-card); border: 1px solid var(--border-color); border-radius: 4px; overflow: hidden; display: flex; flex-direction: column; justify-content: space-between; height: 100%;">
				<div style="padding: 30px;">
					<span style="font-family: var(--font-eyebrow); font-size: 0.65rem; color: var(--text-accent); letter-spacing: 0.1em; text-transform: uppercase; display: block; margin-bottom: 8px;">RESEARCH REPORT</span>
					<h3 style="font-family: var(--font-display); font-size: 1.45rem; text-transform: uppercase; margin-bottom: 12px;"><?php echo esc_html( annam_field( $page_id, 'thuvien_09', 'Báo cáo đầu tư bán niên' ) ); ?></h3>
					<p style="color: var(--text-muted); font-size: 0.88rem; line-height: 1.6;"><?php echo esc_html( annam_field( $page_id, 'thuvien_10', 'Phân tích các cơ hội sáp nhập tài sản công và xu thế chuyển dịch dòng tiền FDI ngoài khâu bất động sản truyền thống.' ) ); ?></p>
				</div>
				<div style="padding: 24px 30px; border-top: 1px solid var(--border-color); background-color: var(--bg-secondary); display: flex; justify-content: space-between; align-items: center;">
					<span style="font-size: 0.8rem; color: var(--text-muted);">PDF (5.1 MB)</span>
					<a href="#" class="project-card-btn" style="font-size: 0.72rem; letter-spacing: 0.05em; font-weight:700;">
						<?php echo esc_html( annam_field( $page_id, 'thuvien_11', 'Tải xuống' ) ); ?> &darr;
					</a>
				</div>
			</div>

			<!-- Item 3: Guidebook -->
			<div class="fade-up" style="background-color: var(--bg-card); border: 1px solid var(--border-color); border-radius: 4px; overflow: hidden; display: flex; flex-direction: column; justify-content: space-between; height: 100%;">
				<div style="padding: 30px;">
					<span style="font-family: var(--font-eyebrow); font-size: 0.65rem; color: var(--text-accent); letter-spacing: 0.1em; text-transform: uppercase; display: block; margin-bottom: 8px;">INVESTMENT GUIDE</span>
					<h3 style="font-family: var(--font-display); font-size: 1.45rem; text-transform: uppercase; margin-bottom: 12px;"><?php echo esc_html( annam_field( $page_id, 'thuvien_12', 'Hướng dẫn đầu tư M&A' ) ); ?></h3>
					<p style="color: var(--text-muted); font-size: 0.88rem; line-height: 1.6;"><?php echo esc_html( annam_field( $page_id, 'thuvien_13', 'Cẩm nang pháp lý căn bản bảo vệ đặc quyền cổ đông thiểu số và lộ trình Due Diligence khi mua bán doanh nghiệp.' ) ); ?></p>
				</div>
				<div style="padding: 24px 30px; border-top: 1px solid var(--border-color); background-color: var(--bg-secondary); display: flex; justify-content: space-between; align-items: center;">
					<span style="font-size: 0.8rem; color: var(--text-muted);">PDF (3.7 MB)</span>
					<a href="#" class="project-card-btn" style="font-size: 0.72rem; letter-spacing: 0.05em; font-weight:700;">
						<?php echo esc_html( annam_field( $page_id, 'thuvien_14', 'Tải xuống' ) ); ?> &darr;
					</a>
				</div>
			</div>

		</div>
	</div>
</section>

<!-- 3. CTA Option -->
<?php get_template_part( 'template-parts/section-cta' ); ?>

<?php
get_footer();
