<?php
/**
 * Template Name: Trang Chủ (Home Page)
 *
 * @package Annam_Partners
 */

get_header();

// 1. Hero Block
get_template_part('template-parts/section-hero');

$page_id = get_queried_object_id();
?>

<!-- 2. Introduction Teaser Section -->
<section class="intro-teaser section-padding" style="background-color: var(--bg-main);">
	<div class="container">
		<div class="grid-2">
			<div class="fade-up">
				<div
					style="display: inline-block; border-left: 3px solid var(--color-gold); padding-left: 16px; margin-bottom: 20px;">
					<span class="eyebrow"
						style="color: var(--color-gold); letter-spacing: 0.15em;"><?php echo esc_html(annam_field($page_id, 'trangchu_01', 'VỀ ANNAM PARTNERS')); ?></span>
				</div>
				<h2
					style="font-family: var(--font-display); font-size: clamp(2rem, 4vw, 2.8rem); text-transform: uppercase; margin-bottom: 25px; line-height: 1.2;">
					<?php echo esc_html(annam_field($page_id, 'trangchu_02', 'Định hình tầm nhìn chiến lược, gia tăng giá trị đầu tư bền vững')); ?>
				</h2>
				<p style="color: var(--text-muted); font-size: 1.05rem; margin-bottom: 30px; line-height: 1.8;">
					<?php echo esc_html(annam_field($page_id, 'trangchu_03', 'ANNAM PARTNERS tự hào là một trong những tổ chức tư vấn đầu tư uy tín hàng đầu, sở hữu đội ngũ chuyên gia tài chính kinh nghiệm dày dặn, tập trung kiến thiết các cơ cấu tài chính tối ưu nhất cho quý doanh nghiệp.')); ?>
				</p>
				<a href="<?php echo esc_url(home_url('/gioi-thieu')); ?>" class="cta-btn ghost"
					style="border-color: var(--color-gold); color: var(--color-gold);">
					<?php echo esc_html(annam_field($page_id, 'trangchu_04', 'Tìm hiểu thêm')); ?>
				</a>
			</div>

			<div class="fade-up"
				style="display: flex; align-items: center; justify-content: center; position: relative;">
				<div
					style="width: 100%; height: 380px; background: linear-gradient(135deg, var(--color-navy-deep) 0%, var(--navy-700) 100%); border-radius: 8px; overflow: hidden; border: 2px solid var(--color-gold); position: relative; padding: 10px; box-shadow: 0 20px 60px rgba(11, 24, 41, 0.3);">
					<div class="hexagon-bg"
						style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/image/hexagon-pattern.svg'); ?>'); opacity: 0.1;">
					</div>
					<div
						style="width: 100%; height: 100%; border: 1px solid rgba(201, 166, 103, 0.4); display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; padding: 30px; position: relative; z-index: 2;">
						<div style="position: relative; margin-bottom: 20px;">
							<svg viewBox="0 0 100 100" width="80" height="80" style="color: var(--color-gold);">
								<circle cx="50" cy="50" r="45" fill="none" stroke="currentColor" stroke-width="1"
									opacity="0.3" />
								<circle cx="50" cy="50" r="35" fill="none" stroke="currentColor" stroke-width="0.5"
									opacity="0.2" />
								<path d="M50 15 L50 85 M15 50 L85 50" stroke="currentColor" stroke-width="1"
									opacity="0.4" />
							</svg>
							<span
								style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-family: var(--font-display); font-size: 2.5rem; color: var(--color-gold); font-weight: 700; line-height: 1;">12+</span>
						</div>
						<h4
							style="color: #FFFFFF; font-family: var(--font-eyebrow); font-size: 0.85rem; letter-spacing: 0.1em; text-transform: uppercase; margin-top: 15px; margin-bottom: 10px;">
							<?php echo esc_html(annam_field($page_id, 'trangchu_05', 'Năm phát triển thị trường')); ?>
						</h4>
						<p
							style="color: var(--color-paper); font-size: 0.85rem; opacity: 0.7; max-width: 280px; line-height: 1.6;">
							<?php echo esc_html(annam_field($page_id, 'trangchu_06', 'Đồng hành cùng sự chuyển dịch kinh tế tư bản tại Việt Nam và Đông Nam Á.')); ?>
						</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- 3. Core Services Grid Section -->
<section class="services-teaser section-padding"
	style="background-color: var(--bg-secondary); border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color);">
	<div class="container">
		<div class="section-title-wrap fade-up">
			<span
				class="eyebrow"><?php echo esc_html(annam_field($page_id, 'trangchu_07', 'LĨNH VỰC HOẠT ĐỘNG')); ?></span>
			<h2 class="section-title">
				<?php echo esc_html(annam_field($page_id, 'trangchu_08', 'Dịch vụ tư vấn cao cấp')); ?></h2>
			<p class="section-desc">
				<?php echo esc_html(annam_field($page_id, 'trangchu_09', 'Chúng tôi cung cấp các gói tư vấn chuyên sâu dành cho doanh nghiệp trong nước và các quỹ đầu tư đa quốc gia.')); ?>
			</p>
		</div>

		<div class="grid-4 service-grid">
			<!-- Service item 1 -->
			<div class="service-card fade-up">
				<div class="service-icon">
					<!-- Icon 8-10deg rotated on hover -->
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
						stroke-linejoin="round" style="width: 100%; height: 100%;">
						<path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
					</svg>
				</div>
				<h3 class="service-title">
					<?php echo esc_html(annam_field($page_id, 'trangchu_10', 'Cấu trúc tài chính')); ?></h3>
				<p class="service-desc">
					<?php echo esc_html(annam_field($page_id, 'trangchu_11', 'Thiết kế cấu trúc dòng tiền, nợ vay và vốn chủ sở hữu giúp doanh nghiệp tối ưu năng lực tài chính và thuế quan.')); ?>
				</p>
			</div>

			<!-- Service item 2 -->
			<div class="service-card fade-up">
				<div class="service-icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
						stroke-linejoin="round" style="width: 100%; height: 100%;">
						<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
						<circle cx="9" cy="7" r="4" />
						<path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
					</svg>
				</div>
				<h3 class="service-title">
					<?php echo esc_html(annam_field($page_id, 'trangchu_12', 'Tư vấn M&A')); ?></h3>
				<p class="service-desc">
					<?php echo esc_html(annam_field($page_id, 'trangchu_13', 'Đồng hành định giá, thương thảo, lập hồ sơ giao dịch sáp nhập hợp nhất bảo đảm bảo mật và tối đa hoá phần lợi ích.')); ?>
				</p>
			</div>

			<!-- Service item 3 -->
			<div class="service-card fade-up">
				<div class="service-icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
						stroke-linejoin="round" style="width: 100%; height: 100%;">
						<path d="M21.21 15.89A10 10 0 1 1 8 2.83M22 12A10 10 0 0 0 12 2v10z" />
					</svg>
				</div>
				<h3 class="service-title">
					<?php echo esc_html(annam_field($page_id, 'trangchu_14', 'Thu hút vốn ngoại')); ?></h3>
				<p class="service-desc">
					<?php echo esc_html(annam_field($page_id, 'trangchu_15', 'Kết nối, thu thập chỉ số và bảo lãnh vốn đầu tư mạo hiểm cũng như dài hạn từ quỹ quản lý châu Âu và Bắc Á.')); ?>
				</p>
			</div>

			<!-- Service item 4 -->
			<div class="service-card fade-up">
				<div class="service-icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
						stroke-linejoin="round" style="width: 100%; height: 100%;">
						<circle cx="12" cy="12" r="10" />
						<path d="M12 8l4 4-4 4M8 12h8" />
					</svg>
				</div>
				<h3 class="service-title">
					<?php echo esc_html(annam_field($page_id, 'trangchu_16', 'Liên doanh quốc tế')); ?></h3>
				<p class="service-desc">
					<?php echo esc_html(annam_field($page_id, 'trangchu_17', 'Kiến thiết pháp nhân hỗn hợp và đàm phán hợp tác chuyển giao công nghệ vững vàng nền móng pháp lý bản địa.')); ?>
				</p>
			</div>
		</div>
	</div>
</section>

<!-- 4. Bento Enterprise Capability Section -->
<section class="capabilities-teaser section-padding" style="background-color: var(--bg-main);">
	<div class="container">
		<div class="section-title-wrap fade-up">
			<span
				class="eyebrow"><?php echo esc_html(annam_field($page_id, 'trangchu_18', 'CHỈ SỐ PHÁT TRIỂN')); ?></span>
			<h2 class="section-title">
				<?php echo esc_html(annam_field($page_id, 'trangchu_19', 'Năng lực cốt lõi')); ?></h2>
			<p class="section-desc">
				<?php echo esc_html(annam_field($page_id, 'trangchu_20', 'Bảo chứng bằng số liệu giao dịch và các dự án điều hành tái cấu trúc hiệu thành công.')); ?>
			</p>
		</div>

		<!-- Bento Grid -->
		<div class="bento-grid">
			<!-- Major card: occupies 2 cols x 2 rows -->
			<div class="bento-card feature-card fade-up">
				<!-- SVG Overlay Network diagram animation paths -->
				<svg class="network-svg-overlay" viewBox="0 0 400 300">
					<!-- Connector nodes path -->
					<path d="M 50 150 L 150 70 L 250 200 L 350 100 L 200 230 Z" />
					<circle cx="50" cy="150" r="5" fill="#C9A667" />
					<circle cx="150" cy="70" r="5" fill="#E4C58C" />
					<circle cx="250" cy="200" r="5" fill="#C9A667" />
					<circle cx="350" cy="100" r="5" fill="#FFFFFF" />
					<circle cx="200" cy="230" r="5" fill="#E4C58C" />
				</svg>

				<div>
					<span class="eyebrow"
						style="color: var(--color-gold-light);"><?php echo esc_html(annam_field($page_id, 'trangchu_21', 'ĐIỂM MẠNH NỔI BẬT')); ?></span>
					<h3><?php echo esc_html(annam_field($page_id, 'trangchu_22', 'Kiến tạo vị thế tài chính')); ?>
						<span
							class="feature-highlight"><?php echo esc_html(annam_field($page_id, 'trangchu_23', 'toàn cầu')); ?></span>
					</h3>
				</div>
				<div>
					<p style="font-size: 1.05rem; line-height: 1.8; opacity: 0.9; margin-bottom: 25px;">
						<?php echo esc_html(annam_field($page_id, 'trangchu_24', 'Không chỉ tư vấn đầu tư thuần túy, ANNAM PARTNERS cung cấp mạng lưới quan hệ sâu rộng giữa doanh nghiệp bản địa và dòng vốn đầu tư quốc tế. Chúng tôi định vị làm điểm tựa tài chính tin cậy đưa doanh nghiệp tự tin hội nhập.')); ?>
					</p>
					<a href="<?php echo esc_url(home_url('/nang-luc')); ?>" class="cta-btn ghost"
						style="color: #FFFFFF; border-color: #FFFFFF;">
						<?php echo esc_html(annam_field($page_id, 'trangchu_25', 'Xem báo cáo năng lực')); ?>
					</a>
				</div>
			</div>

			<!-- Minor card 1 -->
			<?php
			get_template_part('template-parts/section-capability-item', null, array(
				'title' => annam_field($page_id, 'trangchu_26', 'Giao dịch thành công'),
				'desc' => annam_field($page_id, 'trangchu_27', 'Các dự án kêu gọi đầu tư, sáp nhập tài chính hoàn tất bàn giao chuẩn chỉ.'),
				'percent' => '94',
				'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:100%;height:100%;"><polyline points="20 6 9 17 4 12"/></svg>',
			));
			?>

			<!-- Minor card 2 -->
			<?php
			get_template_part('template-parts/section-capability-item', null, array(
				'title' => annam_field($page_id, 'trangchu_28', 'Bảo toàn tài sản'),
				'desc' => annam_field($page_id, 'trangchu_29', 'Tỷ lệ kiểm soát phát triển tài sản ủy thác bình ổn trước rủi ro tỷ giá.'),
				'percent' => '88',
				'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:100%;height:100%;"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>',
			));
			?>

			<!-- Minor card 3 -->
			<?php
			get_template_part('template-parts/section-capability-item', null, array(
				'title' => annam_field($page_id, 'trangchu_30', 'Vòng xoay dòng tiền'),
				'desc' => annam_field($page_id, 'trangchu_31', 'Tỷ số tối ưu hóa chi phí sử dụng vốn lưu động thực tế thu về hàng năm.'),
				'percent' => '72',
				'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:100%;height:100%;"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>',
			));
			?>
		</div>
	</div>
</section>

<!-- 5. Featured Projects CPT Loop -->
<section class="featured-projects section-padding"
	style="background-color: var(--bg-secondary); border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color);">
	<div class="container">
		<div class="section-header-row">
			<div class="fade-up" style="max-width: 600px;">
				<span
					class="eyebrow"><?php echo esc_html(annam_field($page_id, 'trangchu_32', 'HỒ SƠ KHÁCH HÀNG')); ?></span>
				<h2
					style="font-family: var(--font-display); font-size: clamp(1.9rem, 4.5vw, 2.6rem); text-transform: uppercase;">
					<?php echo esc_html(annam_field($page_id, 'trangchu_33', 'Dự án tiêu biểu')); ?></h2>
			</div>
			<div class="fade-up">
				<a href="<?php echo esc_url(home_url('/du-an')); ?>" class="project-card-btn"
					style="font-size: 0.8rem; letter-spacing: 0.1em;">
					<?php echo esc_html(annam_field($page_id, 'trangchu_34', 'Xem tất cả dự án')); ?> &rarr;
				</a>
			</div>
		</div>

		<div class="grid-3 project-grid">
			<?php
			$project_query = new WP_Query(array(
				'post_type' => 'du_an',
				'posts_per_page' => 3,
				'post_status' => 'publish',
			));

			if ($project_query->have_posts()) {
				while ($project_query->have_posts()) {
					$project_query->the_post();
					$quy_mo = get_post_meta(get_the_ID(), 'quy_mo', true);
					$dia_diem = get_post_meta(get_the_ID(), 'dia_diem', true);
					$vai_tro = get_post_meta(get_the_ID(), 'vai_tro', true);
					$role_tag = !empty($vai_tro) ? $vai_tro : 'Consulting';
					?>
					<div class="project-card fade-up">
						<div class="project-thumb">
							<?php
							if (has_post_thumbnail()) {
								the_post_thumbnail('medium_large');
							} else {
								?>
								<img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=900&q=80"
									alt="<?php the_title_attribute(); ?>" loading="lazy" />
								<?php
							}
							?>
							<div class="project-card-meta"><?php echo esc_html($role_tag); ?></div>
						</div>
						<div class="project-info">
							<h3 class="project-card-title"><?php the_title(); ?></h3>

							<div class="project-preview-details">
								<?php if (!empty($quy_mo)): ?>
									<div class="project-spec-item">
										<span
											class="project-spec-label"><?php echo esc_html(annam_field($page_id, 'trangchu_35', 'Quy mô')); ?></span>
										<span class="project-spec-val"><?php echo esc_html($quy_mo); ?></span>
									</div>
								<?php endif; ?>

								<?php if (!empty($dia_diem)): ?>
									<div class="project-spec-item">
										<span
											class="project-spec-label"><?php echo esc_html(annam_field($page_id, 'trangchu_36', 'Địa điểm')); ?></span>
										<span class="project-spec-val"><?php echo esc_html($dia_diem); ?></span>
									</div>
								<?php endif; ?>
							</div>

							<a href="<?php the_permalink(); ?>" class="project-card-btn">
								<?php echo esc_html(annam_field($page_id, 'trangchu_37', 'Xem chi tiết')); ?>
								<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
									stroke-width="2.5">
									<path d="M5 12h14M12 5l7 7-7 7" />
								</svg>
							</a>
						</div>
					</div>
					<?php
				}
				wp_reset_postdata();
			} else {
				// Fallback mockup visual articles if no CPT is loaded yet
				$home_mockups = array(
					array('title' => annam_field($page_id, 'trangchu_38', 'Tập đoàn An Cường'), 'scale' => '15,000,000 USD', 'loc' => 'Bình Dương', 'role' => annam_field($page_id, 'trangchu_39', 'Tài cấu trúc vốn'), 'img' => 'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?ixlib=rb-4.0.3&auto=format&fit=crop&w=900&q=80'),
					array('title' => annam_field($page_id, 'trangchu_40', 'Chuỗi bán lẻ Kim Long Retail'), 'scale' => '28,000,000 USD', 'loc' => 'TP. Hồ Chí Minh', 'role' => annam_field($page_id, 'trangchu_41', 'Tư vấn M&A'), 'img' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&auto=format&fit=crop&w=900&q=80'),
					array('title' => annam_field($page_id, 'trangchu_42', 'Tổ hợp Logistics Miền Trung'), 'scale' => '40,000,000 USD', 'loc' => 'Đà Nẵng', 'role' => annam_field($page_id, 'trangchu_43', 'Liên doanh chiến lược'), 'img' => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?ixlib=rb-4.0.3&auto=format&fit=crop&w=900&q=80'),
				);

				foreach ($home_mockups as $mock) {
					?>
					<div class="project-card fade-up">
						<div class="project-thumb">
							<img src="<?php echo esc_url($mock['img']); ?>" alt="<?php echo esc_attr($mock['title']); ?>"
								loading="lazy" />
							<div class="project-card-meta"><?php echo esc_html($mock['role']); ?></div>
						</div>
						<div class="project-info">
							<h3 class="project-card-title"><?php echo esc_html($mock['title']); ?></h3>
							<div class="project-preview-details">
								<div class="project-spec-item">
									<span
										class="project-spec-label"><?php echo esc_html(annam_field($page_id, 'trangchu_44', 'Quy mô')); ?></span>
									<span class="project-spec-val"><?php echo esc_html($mock['scale']); ?></span>
								</div>
								<div class="project-spec-item">
									<span
										class="project-spec-label"><?php echo esc_html(annam_field($page_id, 'trangchu_45', 'Địa điểm')); ?></span>
									<span class="project-spec-val"><?php echo esc_html($mock['loc']); ?></span>
								</div>
							</div>
							<a href="#" class="project-card-btn">
								<?php echo esc_html(annam_field($page_id, 'trangchu_46', 'Xem chi tiết')); ?>
								<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
									stroke-width="2.5">
									<path d="M5 12h14M12 5l7 7-7 7" />
								</svg>
							</a>
						</div>
					</div>
					<?php
				}
			}
			?>
		</div>
	</div>
</section>

<!-- 6. Partners CPT loop Grid Section -->
<section class="partners-block section-padding" style="background-color: var(--bg-main);">
	<div class="container">
		<div class="section-title-wrap fade-up">
			<span
				class="eyebrow"><?php echo esc_html(annam_field($page_id, 'trangchu_47', 'DÙNG CHUNG PHÁT TRIỂN')); ?></span>
			<h2 class="section-title">
				<?php echo esc_html(annam_field($page_id, 'trangchu_48', 'Đối tác & Khách hàng')); ?></h2>
		</div>

		<div class="partner-logo-marquee-wrapper notranslate">
			<div class="partner-logo-marquee-track">
				<?php
				$partner_query = new WP_Query(array(
					'post_type' => 'doi_tac',
					'posts_per_page' => 20,
					'post_status' => 'publish',
				));

				$partners = array();

				if ($partner_query->have_posts()) {
					while ($partner_query->have_posts()) {
						$partner_query->the_post();
						$link = get_post_meta(get_the_ID(), 'link', true);
						$partners[] = array(
							'title' => get_the_title(),
							'has_thumb' => has_post_thumbnail(),
							'thumb' => has_post_thumbnail() ? get_the_post_thumbnail(get_the_ID(), 'thumbnail') : '',
							'link' => $link,
							'has_link' => !empty($link),
						);
					}
					wp_reset_postdata();
				} else {
					// Fallback mockup logos (8 items to perfectly fill 4K screens)
					for ($i = 1; $i <= 8; $i++) {
						$partners[] = array(
							'title' => 'Partner 0' . $i,
							'has_thumb' => false,
							'thumb' => '',
							'link' => '',
							'has_link' => false,
						);
					}
				}

				// Output the logos twice for seamless infinite marquee loop!
				for ($run = 0; $run < 2; $run++) {
					foreach ($partners as $partner) {
						$extra_class = $run === 1 ? ' marquee-clone' : '';

						if ($partner['has_link']) {
							echo '<a href="' . esc_url($partner['link']) . '" class="partner-logo-item-marquee' . $extra_class . '" target="_blank" rel="noopener noreferrer">';
						} else {
							echo '<div class="partner-logo-item-marquee' . $extra_class . '">';
						}

						if ($partner['has_thumb']) {
							echo $partner['thumb'];
						} else {
							echo '<span style="font-family: var(--font-eyebrow); font-size: 0.75rem; font-weight:700; color:var(--text-muted); text-transform: uppercase;">' . esc_html($partner['title']) . '</span>';
						}

						if ($partner['has_link']) {
							echo '</a>';
						} else {
							echo '</div>';
						}
					}
				}
				?>
			</div>
		</div>
	</div>
</section>

<!-- 7. CTA Block -->
<?php get_template_part('template-parts/section-cta'); ?>

<?php
get_footer();
