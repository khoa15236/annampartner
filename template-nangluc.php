<?php
/**
 * Template Name: Năng Lực (Corporate Capability)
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
		<div class="banner-slide active"
			style="background-image: url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');">
		</div>
		<div class="banner-slide"
			style="background-image: url('https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2015&q=80');">
		</div>

		<!-- Navigation Arrows -->
		<button class="slider-nav slider-prev" aria-label="Previous slide">
			<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
				stroke-linecap="round" stroke-linejoin="round">
				<path d="M15 18l-6-6 6-6" />
			</svg>
		</button>
		<button class="slider-nav slider-next" aria-label="Next slide">
			<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
				stroke-linecap="round" stroke-linejoin="round">
				<path d="M9 18l6-6-6-6" />
			</svg>
		</button>

		<!-- Bullet Indicators -->
		<div class="slider-dots">
			<button class="slider-dot active" data-slide="0" aria-label="Go to slide 1"></button>
			<button class="slider-dot" data-slide="1" aria-label="Go to slide 2"></button>
		</div>
	</div>

	<div class="hexagon-bg"
		style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/image/hexagon-pattern.svg'); ?>');">
	</div>
	<div class="banner-glow-circle-1"></div>
	<div class="banner-glow-circle-2"></div>
	<div class="container page-banner-container">
		<div class="glass-banner-card fade-up" style="max-width: 600px; padding: 40px;">
			<span
				class="eyebrow"><?php echo esc_html(annam_field($page_id, 'nangluc_01', 'NĂNG LỰC ĐIỀU HÀNH')); ?></span>
			<h1 style="margin: 0;"><?php echo esc_html(annam_field($page_id, 'nangluc_02', 'Hồ sơ năng lực')); ?>
			</h1>
		</div>
	</div>
</div>

<!-- 2. Bento Capabilities Section -->
<section class="section-padding" style="background-color: var(--bg-main);">
	<div class="container">
		<div class="section-title-wrap fade-up">
			<span
				class="eyebrow"><?php echo esc_html(annam_field($page_id, 'nangluc_03', 'ĐÁNH GIÁ CHỈ SỐ')); ?></span>
			<h2 class="section-title">
				<?php echo esc_html(annam_field($page_id, 'nangluc_04', 'Nền tảng bento chỉ số hiệu suất')); ?></h2>
			<p class="section-desc">
				<?php echo esc_html(annam_field($page_id, 'nangluc_05', 'Chúng tôi lượng hóa sự uy tín và năng lực hỗ trợ đầu tư bằng các mục tiêu chuyển dịch tăng trưởng thực tế.')); ?>
			</p>
		</div>

		<!-- Bento Grid -->
		<div class="bento-grid">
			<!-- Major card: occupies 2 cols x 2 rows -->
			<div class="bento-card feature-card fade-up">
				<!-- SVG Overlay Network diagram animation paths -->
				<svg class="network-svg-overlay" viewBox="0 0 500 400">
					<!-- Connector nodes path -->
					<path d="M 60 180 L 160 90 L 280 240 L 400 130 L 220 280 Z" />
					<circle cx="60" cy="180" r="6" fill="#C9A667" />
					<circle cx="160" cy="90" r="6" fill="#E4C58C" />
					<circle cx="280" cy="240" r="6" fill="#C9A667" />
					<circle cx="400" cy="130" r="6" fill="#FFFFFF" />
					<circle cx="220" cy="280" r="6" fill="#E4C58C" />
				</svg>

				<div>
					<span class="eyebrow"
						style="color: var(--color-gold-light);"><?php echo esc_html(annam_field($page_id, 'nangluc_06', 'ĐIỂM MẠNH PHÁT TRIỂN')); ?></span>
					<h3 style="color: #FFFFFF; font-size: 2.3rem;">
						<?php echo esc_html(annam_field($page_id, 'nangluc_07', 'Bảo chứng bằng mạng lưới giao dịch toàn cầu')); ?>
					</h3>
				</div>
				<div>
					<p style="font-size: 1.05rem; line-height: 1.8; opacity: 0.9; margin-bottom: 25px;">
						<?php echo esc_html(annam_field($page_id, 'nangluc_08', 'Với dữ liệu kết nối tới hơn 120 quỹ đầu tư tư nhân trên toàn cầu, cùng hệ sinh thái đối tác đa ngành tại Việt Nam, chúng tôi có khả năng cấu trúc vốn nhanh chóng và rút ngắn thời gian tiếp cận dòng tiền chỉ trong vòng 60-90 ngày làm việc.')); ?>
					</p>
					<a href="<?php echo esc_url(home_url('/lien-he')); ?>" class="cta-btn ghost"
						style="color: #FFFFFF; border-color: #FFFFFF;">
						<?php echo esc_html(annam_field($page_id, 'nangluc_09', 'Kết nối cùng chuyên gia')); ?>
					</a>
				</div>
			</div>

			<!-- Minor card 1 -->
			<?php
			get_template_part('template-parts/section-capability-item', null, array(
				'title' => annam_field($page_id, 'nangluc_10', 'Giao dịch thành công'),
				'desc' => annam_field($page_id, 'nangluc_11', 'Tỷ lệ chốt kèo giao dịch và thống nhất điều khoản pháp lý đại diện thành công.'),
				'percent' => '94',
				'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:100%;height:100%;"><polyline points="20 6 9 17 4 12"/></svg>',
			));
			?>

			<!-- Minor card 2 -->
			<?php
			get_template_part('template-parts/section-capability-item', null, array(
				'title' => annam_field($page_id, 'nangluc_12', 'Bảo toàn vốn nợ'),
				'desc' => annam_field($page_id, 'nangluc_13', 'Chỉ số bảo toàn nguồn vốn an toàn trước các thay đổi vĩ mô lãi suất ngân hàng.'),
				'percent' => '88',
				'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:100%;height:100%;"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>',
			));
			?>

			<!-- Minor card 3 -->
			<?php
			get_template_part('template-parts/section-capability-item', null, array(
				'title' => annam_field($page_id, 'nangluc_14', 'Tối ưu hóa chi phí'),
				'desc' => annam_field($page_id, 'nangluc_15', 'Mức độ sụt giảm chi phí giao dịch trung bình nhờ cấu trúc liên doanh chuẩn chỉ.'),
				'percent' => '72',
				'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:100%;height:100%;"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>',
			));
			?>
		</div>
	</div>
</section>

<!-- 3. Expanded Capabilities Details Section -->
<section class="section-padding"
	style="background-color: var(--bg-secondary); border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color);">
	<div class="container">
		<div class="grid-3">
			<!-- Extra stat 1 -->
			<div class="fade-up" style="display: flex; gap: 20px; align-items: flex-start;">
				<div class="progress-container" data-percent="82" style="flex-shrink: 0;">
					<svg class="progress-circle" width="60" height="60" viewBox="0 0 60 60">
						<circle class="progress-ring-bg" cx="30" cy="30" r="24" />
						<circle class="progress-ring-fill" cx="30" cy="30" r="24" />
					</svg>
					<div class="progress-number">82%</div>
				</div>
				<div>
					<h4
						style="font-family: var(--font-display); font-size: 1.3rem; text-transform: uppercase; margin-bottom: 10px;">
						<?php echo esc_html(annam_field($page_id, 'nangluc_16', 'Tính khả thi kỹ thuật')); ?></h4>
					<p style="color: var(--text-muted); font-size: 0.88rem; line-height: 1.6;">
						<?php echo esc_html(annam_field($page_id, 'nangluc_17', 'Thẩm định hồ sơ đạt tỷ lệ phát triển thực thi chính xác cao.')); ?>
					</p>
				</div>
			</div>

			<!-- Extra stat 2 -->
			<div class="fade-up" style="display: flex; gap: 20px; align-items: flex-start;">
				<div class="progress-container" data-percent="91" style="flex-shrink: 0;">
					<svg class="progress-circle" width="60" height="60" viewBox="0 0 60 60">
						<circle class="progress-ring-bg" cx="30" cy="30" r="24" />
						<circle class="progress-ring-fill" cx="30" cy="30" r="24" />
					</svg>
					<div class="progress-number">91%</div>
				</div>
				<div>
					<h4
						style="font-family: var(--font-display); font-size: 1.3rem; text-transform: uppercase; margin-bottom: 10px;">
						<?php echo esc_html(annam_field($page_id, 'nangluc_18', 'Tốc độ hoàn tất deal')); ?></h4>
					<p style="color: var(--text-muted); font-size: 0.88rem; line-height: 1.6;">
						<?php echo esc_html(annam_field($page_id, 'nangluc_19', 'Tiết kiệm thời gian chuẩn bị và đàm phán dòng tiền tối ưu.')); ?>
					</p>
				</div>
			</div>

			<!-- Extra stat 3 -->
			<div class="fade-up" style="display: flex; gap: 20px; align-items: flex-start;">
				<div class="progress-container" data-percent="85" style="flex-shrink: 0;">
					<svg class="progress-circle" width="60" height="60" viewBox="0 0 60 60">
						<circle class="progress-ring-bg" cx="30" cy="30" r="24" />
						<circle class="progress-ring-fill" cx="30" cy="30" r="24" />
					</svg>
					<div class="progress-number">85%</div>
				</div>
				<div>
					<h4
						style="font-family: var(--font-display); font-size: 1.3rem; text-transform: uppercase; margin-bottom: 10px;">
						<?php echo esc_html(annam_field($page_id, 'nangluc_20', 'Mạng lưới liên minh ngoại')); ?>
					</h4>
					<p style="color: var(--text-muted); font-size: 0.88rem; line-height: 1.6;">
						<?php echo esc_html(annam_field($page_id, 'nangluc_21', 'Mạng lưới phủ rộng các trung tâm vốn quy mô toàn cầu.')); ?>
					</p>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- 4. CTA Block -->
<?php get_template_part('template-parts/section-cta'); ?>

<?php
get_footer();
