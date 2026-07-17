<?php
/**
 * Template Name: Dịch Vụ (Our Services)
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
		<div class="banner-slide active" style="background-image: url('https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');"></div>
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
			<span class="eyebrow"><?php echo esc_html( annam_field( $page_id, 'dichvu_01', 'GIẢI PHÁP ĐẦU TƯ' ) ); ?></span>
			<h1 style="margin: 0;"><?php echo esc_html( annam_field( $page_id, 'dichvu_02', 'Dịch vụ tư vấn đầu tư' ) ); ?></h1>
		</div>
	</div>
</div>

<!-- 2. Services Detailed Sections -->
<section class="section-padding" style="background-color: var(--bg-main);">
	<div class="container" style="display: flex; flex-direction: column; gap: 90px;">
		
		<!-- Service 1: Financial Structuring (Cấu trúc tài chính) -->
		<div id="structuring" class="grid-2 fade-up" style="align-items: center;">
			<div>
				<div class="service-icon" style="width: 60px; height: 60px; margin-bottom: 20px;">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="width: 100%; height: 100%;"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
				</div>
				<h2 style="font-family: var(--font-display); font-size: 2.2rem; text-transform: uppercase; margin-bottom: 20px;"><?php echo esc_html( annam_field( $page_id, 'dichvu_03', 'Cấu trúc vốn & Tài chính doanh nghiệp' ) ); ?></h2>
				<p style="color: var(--text-muted); font-size: 1.02rem; line-height: 1.8; margin-bottom: 20px;">
					<?php echo esc_html( annam_field( $page_id, 'dichvu_04', 'Chúng tôi thực hiện đánh giá sức mạnh tài khoản cân đối và thiết kế mô hình tái tạo dòng tiền lý tưởng. Việc hoạch định cấu trúc nợ vay và tỷ lệ phát hành cổ phần hợp lý giúp doanh nghiệp bảo vệ giá trị trước lạm phát và áp lực lãi suất.' ) ); ?>
				</p>
				<ul style="margin-bottom: 30px; display: flex; flex-direction: column; gap: 8px;">
					<li style="display: flex; align-items: center; gap: 10px; font-size: 0.95rem; color: var(--text-main);">
						<span style="color: var(--color-gold);">&#10004;</span>
						<span><?php echo esc_html( annam_field( $page_id, 'dichvu_05', 'Tái cơ cấu đòn bẩy tài chính và nợ vay.' ) ); ?></span>
					</li>
					<li style="display: flex; align-items: center; gap: 10px; font-size: 0.95rem; color: var(--text-main);">
						<span style="color: var(--color-gold);">&#10004;</span>
						<span><?php echo esc_html( annam_field( $page_id, 'dichvu_06', 'Tối ưu hóa thuế quy mô tập đoàn.' ) ); ?></span>
					</li>
					<li style="display: flex; align-items: center; gap: 10px; font-size: 0.95rem; color: var(--text-main);">
						<span style="color: var(--color-gold);">&#10004;</span>
						<span><?php echo esc_html( annam_field( $page_id, 'dichvu_07', 'Định giá và lập kế hoạch gọi vốn tối ưu.' ) ); ?></span>
					</li>
				</ul>
				<a href="<?php echo esc_url( home_url('/lien-he') ); ?>" class="cta-btn primary"><?php echo esc_html( annam_field( $page_id, 'dichvu_08', 'Đăng ký tư vấn' ) ); ?></a>
			</div>
			
			<div style="background-color: var(--color-navy-deep); height: 350px; border-radius: 4px; display: flex; align-items: center; justify-content: center; position: relative; border: 1px solid var(--color-gold); order: -1;">
				<div class="hexagon-bg" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/image/hexagon-pattern.svg' ); ?>'); opacity: 0.1;"></div>
				<div style="text-align: center; color: #FFFFFF;">
					<span style="font-family: var(--font-display); font-size: 4.5rem; color: var(--color-gold); font-weight: 750; line-height: 1;">01</span>
					<p style="font-family: var(--font-eyebrow); font-size: 0.8rem; letter-spacing: 0.15em; text-transform: uppercase; margin-top: 10px; opacity: 0.8;"><?php echo esc_html( annam_field( $page_id, 'dichvu_09', 'CAPITAL STRUCTURE' ) ); ?></p>
				</div>
			</div>
		</div>

		<!-- Service 2: M&A (Tư vấn M&A) -->
		<div id="ma" class="grid-2 fade-up" style="align-items: center;">
			<div style="background-color: var(--color-navy-deep); height: 350px; border-radius: 4px; display: flex; align-items: center; justify-content: center; position: relative; border: 1px solid var(--color-gold);">
				<div class="hexagon-bg" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/image/hexagon-pattern.svg' ); ?>'); opacity: 0.1;"></div>
				<div style="text-align: center; color: #FFFFFF;">
					<span style="font-family: var(--font-display); font-size: 4.5rem; color: var(--color-gold); font-weight: 750; line-height: 1;">02</span>
					<p style="font-family: var(--font-eyebrow); font-size: 0.8rem; letter-spacing: 0.15em; text-transform: uppercase; margin-top: 10px; opacity: 0.8;"><?php echo esc_html( annam_field( $page_id, 'dichvu_10', 'MERGERS & ACQUISITIONS' ) ); ?></p>
				</div>
			</div>

			<div>
				<div class="service-icon" style="width: 60px; height: 60px; margin-bottom: 20px;">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="width: 100%; height: 100%;"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
				</div>
				<h2 style="font-family: var(--font-display); font-size: 2.2rem; text-transform: uppercase; margin-bottom: 20px;"><?php echo esc_html( annam_field( $page_id, 'dichvu_11', 'Tư vấn sáp nhập & Mua bán doanh nghiệp' ) ); ?></h2>
				<p style="color: var(--text-muted); font-size: 1.02rem; line-height: 1.8; margin-bottom: 20px;">
					<?php echo esc_html( annam_field( $page_id, 'dichvu_12', 'Là bên tư vấn độc lập đại diện cho bên Bán hoặc bên Mua, ANNAM PARTNERS hoạch định quy trình tối mật để thực thi định giá tài sản thực tế, tổ chức chuẩn bị hồ sơ thẩm định pháp lý và đàm phán hợp đồng chuyển nhượng bảo đảm lợi ích tối cao.' ) ); ?>
				</p>
				<ul style="margin-bottom: 30px; display: flex; flex-direction: column; gap: 8px;">
					<li style="display: flex; align-items: center; gap: 10px; font-size: 0.95rem; color: var(--text-main);">
						<span style="color: var(--color-gold);">&#10004;</span>
						<span><?php echo esc_html( annam_field( $page_id, 'dichvu_13', 'Định giá doanh nghiệp và định vị chiến lược giao dịch.' ) ); ?></span>
					</li>
					<li style="display: flex; align-items: center; gap: 10px; font-size: 0.95rem; color: var(--text-main);">
						<span style="color: var(--color-gold);">&#10004;</span>
						<span><?php echo esc_html( annam_field( $page_id, 'dichvu_14', 'Đại diện tìm kiếm đối tác và thương thảo kín.' ) ); ?></span>
					</li>
					<li style="display: flex; align-items: center; gap: 10px; font-size: 0.95rem; color: var(--text-main);">
						<span style="color: var(--color-gold);">&#10004;</span>
						<span><?php echo esc_html( annam_field( $page_id, 'dichvu_15', 'Lập báo cáo thẩm định chuyên sâu (Due Diligence).' ) ); ?></span>
					</li>
				</ul>
				<a href="<?php echo esc_url( home_url('/lien-he') ); ?>" class="cta-btn primary"><?php echo esc_html( annam_field( $page_id, 'dichvu_16', 'Tìm hiểu thêm' ) ); ?></a>
			</div>
		</div>

		<!-- Service 3: Fundraising (Thu hút vốn ngoại) -->
		<div id="fundraising" class="grid-2 fade-up" style="align-items: center;">
			<div>
				<div class="service-icon" style="width: 60px; height: 60px; margin-bottom: 20px;">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="width: 100%; height: 100%;"><path d="M21.21 15.89A10 10 0 1 1 8 2.83M22 12A10 10 0 0 0 12 2v10z"/></svg>
				</div>
				<h2 style="font-family: var(--font-display); font-size: 2.2rem; text-transform: uppercase; margin-bottom: 20px;"><?php echo esc_html( annam_field( $page_id, 'dichvu_17', 'Thu hút nguồn vốn ngoại quốc tế' ) ); ?></h2>
				<p style="color: var(--text-muted); font-size: 1.02rem; line-height: 1.8; margin-bottom: 20px;">
					<?php echo esc_html( annam_field( $page_id, 'dichvu_18', 'Thông qua cổng nguồn vốn chuyên dụng của chúng tôi, doanh nghiệp trong nước sẽ có đường dẫn trực tiếp đến các quỹ đầu tư tư nhân (Private Equity) khu vực Đông Bắc Á, GCC và các định chế quản lý tài sản chung của Châu Âu.' ) ); ?>
				</p>
				<ul style="margin-bottom: 30px; display: flex; flex-direction: column; gap: 8px;">
					<li style="display: flex; align-items: center; gap: 10px; font-size: 0.95rem; color: var(--text-main);">
						<span style="color: var(--color-gold);">&#10004;</span>
						<span><?php echo esc_html( annam_field( $page_id, 'dichvu_19', 'Tư vấn cấu trúc tiếp thị dự án tối mật.' ) ); ?></span>
					</li>
					<li style="display: flex; align-items: center; gap: 10px; font-size: 0.95rem; color: var(--text-main);">
						<span style="color: var(--color-gold);">&#10004;</span>
						<span><?php echo esc_html( annam_field( $page_id, 'dichvu_20', 'Quy trình thẩm định và bảo lãnh tín nhiệm dự án.' ) ); ?></span>
					</li>
					<li style="display: flex; align-items: center; gap: 10px; font-size: 0.95rem; color: var(--text-main);">
						<span style="color: var(--color-gold);">&#10004;</span>
						<span><?php echo esc_html( annam_field( $page_id, 'dichvu_21', 'Tối đa giải ngân tín dụng/đầu tư đúng thỏa thuận.' ) ); ?></span>
					</li>
				</ul>
				<a href="<?php echo esc_url( home_url('/lien-he') ); ?>" class="cta-btn primary"><?php echo esc_html( annam_field( $page_id, 'dichvu_22', 'Xúc tiến dòng vốn' ) ); ?></a>
			</div>
			
			<div style="background-color: var(--color-navy-deep); height: 350px; border-radius: 4px; display: flex; align-items: center; justify-content: center; position: relative; border: 1px solid var(--color-gold); order: -1;">
				<div class="hexagon-bg" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/image/hexagon-pattern.svg' ); ?>'); opacity: 0.1;"></div>
				<div style="text-align: center; color: #FFFFFF;">
					<span style="font-family: var(--font-display); font-size: 4.5rem; color: var(--color-gold); font-weight: 750; line-height: 1;">03</span>
					<p style="font-family: var(--font-eyebrow); font-size: 0.8rem; letter-spacing: 0.15em; text-transform: uppercase; margin-top: 10px; opacity: 0.8;"><?php echo esc_html( annam_field( $page_id, 'dichvu_23', 'GLOBAL CAPITAL INTAKE' ) ); ?></p>
				</div>
			</div>
		</div>

		<!-- Service 4: Joint Venture (Liên doanh) -->
		<div id="joint-venture" class="grid-2 fade-up" style="align-items: center;">
			<div style="background-color: var(--color-navy-deep); height: 350px; border-radius: 4px; display: flex; align-items: center; justify-content: center; position: relative; border: 1px solid var(--color-gold);">
				<div class="hexagon-bg" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/image/hexagon-pattern.svg' ); ?>'); opacity: 0.1;"></div>
				<div style="text-align: center; color: #FFFFFF;">
					<span style="font-family: var(--font-display); font-size: 4.5rem; color: var(--color-gold); font-weight: 750; line-height: 1;">04</span>
					<p style="font-family: var(--font-eyebrow); font-size: 0.8rem; letter-spacing: 0.15em; text-transform: uppercase; margin-top: 10px; opacity: 0.8;"><?php echo esc_html( annam_field( $page_id, 'dichvu_24', 'JOINT VENTURE CREATION' ) ); ?></p>
				</div>
			</div>

			<div>
				<div class="service-icon" style="width: 60px; height: 60px; margin-bottom: 20px;">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="width: 100%; height: 100%;"><circle cx="12" cy="12" r="10"/><path d="M12 8l4 4-4 4M8 12h8"/></svg>
				</div>
				<h2 style="font-family: var(--font-display); font-size: 2.2rem; text-transform: uppercase; margin-bottom: 20px;"><?php echo esc_html( annam_field( $page_id, 'dichvu_25', 'Thành lập liên doanh quốc tế' ) ); ?></h2>
				<p style="color: var(--text-muted); font-size: 1.02rem; line-height: 1.8; margin-bottom: 20px;">
					<?php echo esc_html( annam_field( $page_id, 'dichvu_26', 'Mạng lưới liên minh toàn diện giúp thiết kế cấu trúc pháp lý cho các liên doanh phân hiệu đa dạng địa bàn. Chúng tôi bảo lãnh năng lực địa phương và kiểm soát tốt các điều khoản nhượng quyền thương mại, nhượng bản quyền.' ) ); ?>
				</p>
				<ul style="margin-bottom: 30px; display: flex; flex-direction: column; gap: 8px;">
					<li style="display: flex; align-items: center; gap: 10px; font-size: 0.95rem; color: var(--text-main);">
						<span style="color: var(--color-gold);">&#10004;</span>
						<span><?php echo esc_html( annam_field( $page_id, 'dichvu_27', 'Dựng mô hình pháp lý liên kết điều hành liên bang.' ) ); ?></span>
					</li>
					<li style="display: flex; align-items: center; gap: 10px; font-size: 0.95rem; color: var(--text-main);">
						<span style="color: var(--color-gold);">&#10004;</span>
						<span><?php echo esc_html( annam_field( $page_id, 'dichvu_28', 'Hợp tác chuyển giao quyền sở hữu trí tuệ bản quyền.' ) ); ?></span>
					</li>
					<li style="display: flex; align-items: center; gap: 10px; font-size: 0.95rem; color: var(--text-main);">
						<span style="color: var(--color-gold);">&#10004;</span>
						<span><?php echo esc_html( annam_field( $page_id, 'dichvu_29', 'Hài hòa lợi ích cổ đông sáng lập các cấp.' ) ); ?></span>
					</li>
				</ul>
				<a href="<?php echo esc_url( home_url('/lien-he') ); ?>" class="cta-btn primary"><?php echo esc_html( annam_field( $page_id, 'dichvu_30', 'Hợp tác liên doanh' ) ); ?></a>
			</div>
		</div>
	</div>
</section>

<!-- 3. CTA Block -->
<?php get_template_part( 'template-parts/section-cta' ); ?>

<?php
get_footer();
