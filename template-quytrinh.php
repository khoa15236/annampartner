<?php
/**
 * Template Name: Quy Trình (Consulting Process)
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
			<span class="eyebrow"><?php echo esc_html( annam_field( $page_id, 'quytrinh_01', 'LỘ TRÌNH ĐỒNG HÀNH SHARP' ) ); ?></span>
			<h1 style="margin: 0;"><?php echo esc_html( annam_field( $page_id, 'quytrinh_02', 'Quy trình tư vấn' ) ); ?></h1>
		</div>
	</div>
</div>

<!-- 2. Timeline Grid Section -->
<section class="section-padding" style="background-color: var(--bg-main);">
	<div class="container">
		<div class="section-title-wrap fade-up">
			<span class="eyebrow"><?php echo esc_html( annam_field( $page_id, 'quytrinh_03', 'TIÊU CHUẨN TỐI MẬT' ) ); ?></span>
			<h2 class="section-title"><?php echo esc_html( annam_field( $page_id, 'quytrinh_04', 'Phương pháp luận 5 giai đoạn' ) ); ?></h2>
			<p class="section-desc">
				<?php echo esc_html( annam_field( $page_id, 'quytrinh_05', 'Chúng tôi thiết lập quy chuẩn tương tác khép kín từ khâu tiếp nhận thông tin tới khi giải ngân và chuyển giao.' ) ); ?>
			</p>
		</div>

		<!-- Timeline Container -->
		<div class="timeline-track">
			
			<!-- Step 1: Left -->
			<div class="timeline-node left fade-up">
				<div class="timeline-node-dot"></div>
				<div class="timeline-box">
					<span class="timeline-step-num"><?php echo esc_html( annam_field( $page_id, 'quytrinh_06', 'GIẢI ĐOẠN 01' ) ); ?></span>
					<h3 class="timeline-node-title"><?php echo esc_html( annam_field( $page_id, 'quytrinh_07', 'Khảo sát &amp; Đánh giá bối cảnh' ) ); ?></h3>
					<p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.6;">
						<?php echo esc_html( annam_field( $page_id, 'quytrinh_08', 'ANNAM PARTNERS ký cam kết bảo mật NDA trước khi tiếp cận các chỉ số dòng tiền cơ bản. Tiến hành phân tích hiện trạng sức mua và nợ vay ban đầu.' ) ); ?>
					</p>
				</div>
			</div>

			<!-- Step 2: Right -->
			<div class="timeline-node right fade-up">
				<div class="timeline-node-dot"></div>
				<div class="timeline-box">
					<span class="timeline-step-num"><?php echo esc_html( annam_field( $page_id, 'quytrinh_09', 'GIẢI ĐOẠN 02' ) ); ?></span>
					<h3 class="timeline-node-title"><?php echo esc_html( annam_field( $page_id, 'quytrinh_10', 'Thẩm định chuyên sâu (Due Diligence)' ) ); ?></h3>
					<p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.6;">
						<?php echo esc_html( annam_field( $page_id, 'quytrinh_11', 'Đội ngũ chuyên gia pháp học và định giá lập báo cáo rà soát điểm yếu, rủi ro tiềm ẩn của doanh nghiệp để đưa ra mức định giá tiệm cận thực tế nhất.' ) ); ?>
					</p>
				</div>
			</div>

			<!-- Step 3: Left -->
			<div class="timeline-node left fade-up">
				<div class="timeline-node-dot"></div>
				<div class="timeline-box">
					<span class="timeline-step-num"><?php echo esc_html( annam_field( $page_id, 'quytrinh_12', 'GIẢI ĐOẠN 03' ) ); ?></span>
					<h3 class="timeline-node-title"><?php echo esc_html( annam_field( $page_id, 'quytrinh_13', 'Thiết kế cấu trúc dự kiến' ) ); ?></h3>
					<p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.6;">
						<?php echo esc_html( annam_field( $page_id, 'quytrinh_14', 'Xây dựng phương án kết hợp tối ưu: Tỷ lệ phát hành nợ chuyển đổi, gọi vốn trực tiếp, hay phân cấp pháp lý cho liên doanh hỗn hợp đa vùng.' ) ); ?>
					</p>
				</div>
			</div>

			<!-- Step 4: Right -->
			<div class="timeline-node right fade-up">
				<div class="timeline-node-dot"></div>
				<div class="timeline-box">
					<span class="timeline-step-num"><?php echo esc_html( annam_field( $page_id, 'quytrinh_15', 'GIẢI ĐOẠN 04' ) ); ?></span>
					<h3 class="timeline-node-title"><?php echo esc_html( annam_field( $page_id, 'quytrinh_16', 'Thương thảo &amp; Kết nối dòng vốn' ) ); ?></h3>
					<p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.6;">
						<?php echo esc_html( annam_field( $page_id, 'quytrinh_17', 'Đưa dự án tiếp cận các quỹ đầu tư tương hỗ. Trực tiếp đại diện khách hàng đàm phán các điều khoản cam kết giải ngân dài hạn.' ) ); ?>
					</p>
				</div>
			</div>

			<!-- Step 5: Left -->
			<div class="timeline-node left fade-up">
				<div class="timeline-node-dot"></div>
				<div class="timeline-box">
					<span class="timeline-step-num"><?php echo esc_html( annam_field( $page_id, 'quytrinh_18', 'GIẢI ĐOẠN 05' ) ); ?></span>
					<h3 class="timeline-node-title"><?php echo esc_html( annam_field( $page_id, 'quytrinh_19', 'Giải ngân &amp; Đồng hành quản trị' ) ); ?></h3>
					<p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.6;">
						<?php echo esc_html( annam_field( $page_id, 'quytrinh_20', 'Hỗ trợ kiểm soát chuyển tiền thực tế và giám sát hậu kỳ để cam kết dòng tài chính được phân bổ chuẩn xác mục tiêu phát triển.' ) ); ?>
					</p>
				</div>
			</div>

		</div>
	</div>
</section>

<!-- 3. CTA Option -->
<?php get_template_part( 'template-parts/section-cta' ); ?>

<?php
get_footer();
