<?php
/**
 * Template Name: Giới Thiệu (About Us)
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
			style="background-image: url('https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-4.0.3&auto=format&fit=crop&w=2069&q=80');">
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
				class="eyebrow"><?php echo esc_html(annam_field($page_id, 'gioithieu_01', 'HÀNH TRÌNH KIẾN TẠO')); ?></span>
			<h1 style="margin: 0;">
				<?php echo esc_html(annam_field($page_id, 'gioithieu_02', 'Về ANNAM PARTNERS')); ?></h1>
		</div>
	</div>
</div>

<!-- 2. Story Section -->
<section class="section-padding" style="background-color: var(--bg-main);">
	<div class="container">
		<div class="grid-2">
			<div class="fade-up">
				<span
					class="eyebrow"><?php echo esc_html(annam_field($page_id, 'gioithieu_03', 'LỊCH SỬ PHÁT TRIỂN')); ?></span>
				<h2
					style="font-family: var(--font-display); font-size: 2.3rem; text-transform: uppercase; margin-bottom: 25px;">
					<?php echo esc_html(annam_field($page_id, 'gioithieu_04', 'Giao thoa giữa kinh nghiệm bản địa và năng lực tài chính quốc tế')); ?>
				</h2>
				<p style="color: var(--text-muted); font-size: 1.05rem; margin-bottom: 20px; line-height: 1.8;">
					<?php echo esc_html(annam_field($page_id, 'gioithieu_05', 'Được thành lập bởi nhóm các chuyên gia tài chính cấp cao từng nắm giữ vị trí cốt cán tại các quỹ quốc tế, ANNAM PARTNERS ra đời với khát vọng định hình lại chuẩn mực tư vấn đầu tư tại Việt Nam.')); ?>
				</p>
				<p style="color: var(--text-muted); font-size: 1.05rem; line-height: 1.8;">
					<?php echo esc_html(annam_field($page_id, 'gioithieu_06', 'Chúng tôi đóng vai trò là cầu nối niềm tin chiến lược, giúp doanh nghiệp nội địa tiếp cận dòng vốn ngoại danh giá và kết cấu lại năng lực quản trị theo mô hình hiện đại.')); ?>
				</p>
			</div>

			<div class="fade-up" style="display: flex; align-items: center; justify-content: center;">
				<div
					style="width: 100%; border: 1px solid var(--border-color); padding: 15px; border-radius: 4px; background-color: var(--bg-secondary); position: relative;">
					<div
						style="border: 2px solid var(--color-gold); border-radius: 4px; overflow: hidden; height: 350px;">
						<div
							style="background-color: var(--color-navy-deep); height: 100%; display: flex; flex-direction: column; justify-content: center; padding: 45px; text-align: center; color: #FFFFFF; position: relative;">
							<div class="hexagon-bg"
								style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/image/hexagon-pattern.svg'); ?>'); opacity: 0.15;">
							</div>
							<p
								style="font-family: var(--font-display); font-size: 1.85rem; font-style: italic; line-height: 1.5; color: var(--color-gold-light); position: relative; z-index: 5;">
								"<?php echo esc_html(annam_field($page_id, 'gioithieu_07', 'Đầu tư thông minh không chỉ dừng lại ở dòng vốn, đó là sự cộng hưởng tầm nhìn chiến lược.')); ?>"
							</p>
							<span
								style="font-family: var(--font-eyebrow); font-size: 0.72rem; letter-spacing: 0.15em; text-transform: uppercase; margin-top: 25px; color: #FFFFFF; display: block; position: relative; z-index: 5;">
								— BAN LÃNH ĐẠO ANNAM
							</span>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- 3. Vision & Mission Section -->
<section class="section-padding"
	style="background-color: var(--bg-secondary); border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color);">
	<div class="container">
		<div class="grid-2">
			<!-- Vision Card -->
			<div class="fade-up"
				style="background-color: var(--color-navy-deep); color: #FFFFFF; padding: 45px; border-radius: 4px; border: 1px solid var(--color-gold); position: relative; overflow: hidden;">
				<div class="hexagon-bg"
					style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/image/hexagon-pattern.svg'); ?>'); opacity: 0.08;">
				</div>
				<div style="position: relative; z-index: 5;">
					<span class="eyebrow"
						style="color: var(--color-gold-light);"><?php echo esc_html(annam_field($page_id, 'gioithieu_08', 'TẦM NHÌN')); ?></span>
					<h3
						style="color: #FFFFFF; font-family: var(--font-display); font-size: 2rem; text-transform: uppercase; margin-bottom: 20px;">
						<?php echo esc_html(annam_field($page_id, 'gioithieu_09', 'Tổ chức tư vấn đầu tư chuẩn mực')); ?>
					</h3>
					<p style="color: var(--color-paper); opacity: 0.85; line-height: 1.8;">
						<?php echo esc_html(annam_field($page_id, 'gioithieu_10', 'Trở thành định chế tư vấn đầu tư tư nhân uy tín nhất Việt Nam, được công nhận bởi các định chế tài chính quốc tế như một thước đo cho sự bảo mật, minh bạch và hiệu quả thương thảo.')); ?>
					</p>
				</div>
			</div>

			<!-- Mission Card -->
			<div class="fade-up"
				style="background-color: var(--bg-card); padding: 45px; border-radius: 4px; border: 1px solid var(--border-color); display: flex; flex-direction: column; justify-content: center;">
				<div>
					<span
						class="eyebrow"><?php echo esc_html(annam_field($page_id, 'gioithieu_11', 'SỨ MỆNH')); ?></span>
					<h3
						style="font-family: var(--font-display); font-size: 2rem; text-transform: uppercase; margin-bottom: 20px;">
						<?php echo esc_html(annam_field($page_id, 'gioithieu_12', 'Kiến thiết giá trị doanh nghiệp')); ?>
					</h3>
					<p style="color: var(--text-muted); line-height: 1.8;">
						<?php echo esc_html(annam_field($page_id, 'gioithieu_13', 'Khơi thông nguồn lực tài chính ngoài nước, tạo dựng cấu trúc nợ và vốn vững vàng giúp doanh nghiệp Việt gia tăng sức chống chịu và phát triển bứt phá tối ưu chuỗi giá trị toàn cầu.')); ?>
					</p>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- 4. Core Values Section -->
<section class="section-padding" style="background-color: var(--bg-main);">
	<div class="container">
		<div class="section-title-wrap fade-up">
			<span
				class="eyebrow"><?php echo esc_html(annam_field($page_id, 'gioithieu_14', 'GIÁ TRỊ CỐT LÕI')); ?></span>
			<h2 class="section-title">
				<?php echo esc_html(annam_field($page_id, 'gioithieu_15', 'Nền tảng hành động')); ?></h2>
			<p class="section-desc">
				<?php echo esc_html(annam_field($page_id, 'gioithieu_16', 'Kim chỉ nam dẫn lối cho mọi hoạt động tư vấn xúc tiến đầu tư bảo mật tối cao của chúng tôi.')); ?>
			</p>
		</div>

		<div class="grid-4" style="margin-top: 50px;">
			<!-- Value 1 -->
			<div class="fade-up"
				style="background-color: var(--bg-card); border: 1px solid var(--border-color); padding: 30px; border-radius: 4px; text-align: center;">
				<div
					style="font-family: var(--font-display); font-size: 2.2rem; color: var(--text-accent); font-weight: bold; margin-bottom: 15px;">
					I</div>
				<h4
					style="font-family: var(--font-display); font-size: 1.25rem; text-transform: uppercase; margin-bottom: 12px;">
					<?php echo esc_html(annam_field($page_id, 'gioithieu_17', 'Chính trực')); ?></h4>
				<p style="color: var(--text-muted); font-size: 0.88rem; line-height: 1.6;">
					<?php echo esc_html(annam_field($page_id, 'gioithieu_18', 'Minh bạch trong thông tin, cam kết bảo mật tuyệt đối các dữ liệu chiến lược của khách hàng.')); ?>
				</p>
			</div>

			<!-- Value 2 -->
			<div class="fade-up"
				style="background-color: var(--bg-card); border: 1px solid var(--border-color); padding: 30px; border-radius: 4px; text-align: center;">
				<div
					style="font-family: var(--font-display); font-size: 2.2rem; color: var(--text-accent); font-weight: bold; margin-bottom: 15px;">
					II</div>
				<h4
					style="font-family: var(--font-display); font-size: 1.25rem; text-transform: uppercase; margin-bottom: 12px;">
					<?php echo esc_html(annam_field($page_id, 'gioithieu_19', 'Chuyên nghiệp')); ?></h4>
				<p style="color: var(--text-muted); font-size: 0.88rem; line-height: 1.6;">
					<?php echo esc_html(annam_field($page_id, 'gioithieu_20', 'Sử dụng phương pháp luận quốc tế và sự phân tích sắc bén từ tư duy chuyên gia thực chiến.')); ?>
				</p>
			</div>

			<!-- Value 3 -->
			<div class="fade-up"
				style="background-color: var(--bg-card); border: 1px solid var(--border-color); padding: 30px; border-radius: 4px; text-align: center;">
				<div
					style="font-family: var(--font-display); font-size: 2.2rem; color: var(--text-accent); font-weight: bold; margin-bottom: 15px;">
					III</div>
				<h4
					style="font-family: var(--font-display); font-size: 1.25rem; text-transform: uppercase; margin-bottom: 12px;">
					<?php echo esc_html(annam_field($page_id, 'gioithieu_21', 'Đồng hành')); ?></h4>
				<p style="color: var(--text-muted); font-size: 0.88rem; line-height: 1.6;">
					<?php echo esc_html(annam_field($page_id, 'gioithieu_22', 'Không chỉ đứng ngoài tư vấn, chúng tôi trực tiếp thương thảo và cam kết chịu trách nhiệm đến cùng.')); ?>
				</p>
			</div>

			<!-- Value 4 -->
			<div class="fade-up"
				style="background-color: var(--bg-card); border: 1px solid var(--border-color); padding: 30px; border-radius: 4px; text-align: center;">
				<div
					style="font-family: var(--font-display); font-size: 2.2rem; color: var(--text-accent); font-weight: bold; margin-bottom: 15px;">
					IV</div>
				<h4
					style="font-family: var(--font-display); font-size: 1.25rem; text-transform: uppercase; margin-bottom: 12px;">
					<?php echo esc_html(annam_field($page_id, 'gioithieu_23', 'Hiệu quả')); ?></h4>
				<p style="color: var(--text-muted); font-size: 0.88rem; line-height: 1.6;">
					<?php echo esc_html(annam_field($page_id, 'gioithieu_24', 'Mục tiêu tối thượng là tối ưu hóa giá trị thu về trên từng thương vụ tài chính.')); ?>
				</p>
			</div>
		</div>
	</div>
</section>

<!-- 5. CTA Section -->
<?php get_template_part('template-parts/section-cta'); ?>

<?php
get_footer();
