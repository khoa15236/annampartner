<?php
/**
 * Template Name: Thành Tựu (Achievements)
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
			<span class="eyebrow"><?php echo esc_html( annam_field( $page_id, 'thanhtuu_01', 'BẢO CHỨNG TÍN NHIỆM' ) ); ?></span>
			<h1 style="margin: 0;"><?php echo esc_html( annam_field( $page_id, 'thanhtuu_02', 'Thành tựu nổi bật' ) ); ?></h1>
		</div>
	</div>
</div>

<!-- 2. Stats Dashboard Grid -->
<section class="section-padding" style="background-color: var(--bg-main);">
	<div class="container">
		<div class="section-title-wrap fade-up">
			<span class="eyebrow"><?php echo esc_html( annam_field( $page_id, 'thanhtuu_03', 'SỐ LIỆU BIẾT NÓI' ) ); ?></span>
			<h2 class="section-title"><?php echo esc_html( annam_field( $page_id, 'thanhtuu_04', 'Cột mốc thực thi giao dịch' ) ); ?></h2>
			<p class="section-desc">
				<?php echo esc_html( annam_field( $page_id, 'thanhtuu_05', 'Hành trình nỗ lực nâng tầm tài chính doanh nghiệp được minh chứng rõ rệt bằng các chỉ số tăng trưởng.' ) ); ?>
			</p>
		</div>

		<!-- Main Stats Row -->
		<div class="grid-4" style="margin-top: 50px; text-align: center;">
			
			<div class="fade-up" style="background-color: var(--bg-card); border: 1px solid var(--border-color); padding: 40px 20px; border-radius: 4px; border-top: 3px solid var(--color-gold);">
				<div style="font-family: var(--font-display); font-size: 3.5rem; color: var(--text-accent); font-weight: 700; line-height: 1.1;">$1.2B+</div>
				<h4 style="font-family: var(--font-eyebrow); font-size: 0.75rem; letter-spacing: 0.1em; text-transform: uppercase; margin-top: 15px;"><?php echo esc_html( annam_field( $page_id, 'thanhtuu_06', 'Giá trị giao dịch' ) ); ?></h4>
				<p style="color: var(--text-muted); font-size: 0.88rem; margin-top: 10px;"><?php echo esc_html( annam_field( $page_id, 'thanhtuu_07', 'Tổng giá trị nợ vay và vốn chủ sở hữu đã cấu trúc.' ) ); ?></p>
			</div>

			<div class="fade-up" style="background-color: var(--bg-card); border: 1px solid var(--border-color); padding: 40px 20px; border-radius: 4px; border-top: 3px solid var(--color-gold);">
				<div style="font-family: var(--font-display); font-size: 3.5rem; color: var(--text-accent); font-weight: 700; line-height: 1.1;">85+</div>
				<h4 style="font-family: var(--font-eyebrow); font-size: 0.75rem; letter-spacing: 0.1em; text-transform: uppercase; margin-top: 15px;"><?php echo esc_html( annam_field( $page_id, 'thanhtuu_08', 'Thương vụ hoàn tất' ) ); ?></h4>
				<p style="color: var(--text-muted); font-size: 0.88rem; margin-top: 10px;"><?php echo esc_html( annam_field( $page_id, 'thanhtuu_09', 'Các dự án thành công đưa vốn ngoại đổ vào sản xuất nội địa.' ) ); ?></p>
			</div>

			<div class="fade-up" style="background-color: var(--bg-card); border: 1px solid var(--border-color); padding: 40px 20px; border-radius: 4px; border-top: 3px solid var(--color-gold);">
				<div style="font-family: var(--font-display); font-size: 3.5rem; color: var(--text-accent); font-weight: 700; line-height: 1.1;">120+</div>
				<h4 style="font-family: var(--font-eyebrow); font-size: 0.75rem; letter-spacing: 0.1em; text-transform: uppercase; margin-top: 15px;"><?php echo esc_html( annam_field( $page_id, 'thanhtuu_10', 'Đoàn quỹ liên minh' ) ); ?></h4>
				<p style="color: var(--text-muted); font-size: 0.88rem; margin-top: 10px;"><?php echo esc_html( annam_field( $page_id, 'thanhtuu_11', 'Mạng lưới đối tác tài chính đa quốc gia uy tín.' ) ); ?></p>
			</div>

			<div class="fade-up" style="background-color: var(--bg-card); border: 1px solid var(--border-color); padding: 40px 20px; border-radius: 4px; border-top: 3px solid var(--color-gold);">
				<div style="font-family: var(--font-display); font-size: 3.5rem; color: var(--text-accent); font-weight: 700; line-height: 1.1;">98.6%</div>
				<h4 style="font-family: var(--font-eyebrow); font-size: 0.75rem; letter-spacing: 0.1em; text-transform: uppercase; margin-top: 15px;"><?php echo esc_html( annam_field( $page_id, 'thanhtuu_12', 'Tỷ lệ tín nhiệm' ) ); ?></h4>
				<p style="color: var(--text-muted); font-size: 0.88rem; margin-top: 10px;"><?php echo esc_html( annam_field( $page_id, 'thanhtuu_13', 'Doanh nghiệp đánh giá quy trình bảo mật đáp ứng tối ưu.' ) ); ?></p>
			</div>
			
		</div>
	</div>
</section>

<!-- 3. Milestones Timeline list -->
<section class="section-padding" style="background-color: var(--bg-secondary); border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color);">
	<div class="container">
		<div class="section-title-wrap fade-up">
			<span class="eyebrow"><?php echo esc_html( annam_field( $page_id, 'thanhtuu_14', 'LỊCH SỬ PHÁT TRIỂN' ) ); ?></span>
			<h2 class="section-title"><?php echo esc_html( annam_field( $page_id, 'thanhtuu_15', 'Cột mốc tiêu biểu' ) ); ?></h2>
		</div>

		<div class="grid-3" style="margin-top: 50px;">
			<!-- Year 1 -->
			<div class="fade-up" style="background-color: var(--bg-card); border: 1px solid var(--border-color); padding: 35px; border-radius: 4px;">
				<span class="eyebrow" style="font-size: 1.5rem; font-weight: bold; color: var(--text-accent);"><?php echo esc_html( annam_field( $page_id, 'thanhtuu_16', '2016 - 2018' ) ); ?></span>
				<h4 style="font-family: var(--font-display); font-size: 1.3rem; margin-top: 10px; margin-bottom: 12px;"><?php echo esc_html( annam_field( $page_id, 'thanhtuu_17', 'Đặt nền móng' ) ); ?></h4>
				<p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.65;">
					<?php echo esc_html( annam_field( $page_id, 'thanhtuu_18', 'Thành lập văn phòng tại TP.HCM. Xây dựng khuôn khổ kết nối đầu tư cho các dự án bất động sản khu nghiệp tầm trung.' ) ); ?>
				</p>
			</div>

			<!-- Year 2 -->
			<div class="fade-up" style="background-color: var(--bg-card); border: 1px solid var(--border-color); padding: 35px; border-radius: 4px;">
				<span class="eyebrow" style="font-size: 1.5rem; font-weight: bold; color: var(--text-accent);"><?php echo esc_html( annam_field( $page_id, 'thanhtuu_19', '2019 - 2022' ) ); ?></span>
				<h4 style="font-family: var(--font-display); font-size: 1.3rem; margin-top: 10px; margin-bottom: 12px;"><?php echo esc_html( annam_field( $page_id, 'thanhtuu_20', 'Bứt phá sáp nhập' ) ); ?></h4>
				<p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.65;">
					<?php echo esc_html( annam_field( $page_id, 'thanhtuu_21', 'Mở rộng cổng liên kết vốn Bắc Á. Hoàn tất các thương vụ M&A sản xuất tiêu dùng lớn vượt hạn ngạch 300M USD.' ) ); ?>
				</p>
			</div>

			<!-- Year 3 -->
			<div class="fade-up" style="background-color: var(--bg-card); border: 1px solid var(--border-color); padding: 35px; border-radius: 4px;">
				<span class="eyebrow" style="font-size: 1.5rem; font-weight: bold; color: var(--text-accent);"><?php echo esc_html( annam_field( $page_id, 'thanhtuu_22', '2023 - Hnay' ) ); ?></span>
				<h4 style="font-family: var(--font-display); font-size: 1.3rem; margin-top: 10px; margin-bottom: 12px;"><?php echo esc_html( annam_field( $page_id, 'thanhtuu_23', 'Đô thị &amp; Năng lượng' ) ); ?></h4>
				<p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.65;">
					<?php echo esc_html( annam_field( $page_id, 'thanhtuu_24', 'Tập trung xúc tiến cho chuỗi dự án năng lượng xanh sạch và cấu trúc tài sản hạ tầng quốc gia đón đầu xu hướng FDI.' ) ); ?>
				</p>
			</div>
		</div>
	</div>
</section>

<!-- 4. CTA Option -->
<?php get_template_part( 'template-parts/section-cta' ); ?>

<?php
get_footer();
