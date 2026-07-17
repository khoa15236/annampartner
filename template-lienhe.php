<?php
/**
 * Template Name: Liên Hệ (Contact Us)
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
			<span class="eyebrow"><?php echo esc_html( annam_field( $page_id, 'lienhe_01', 'KẾT NỐI TƯ VẤN' ) ); ?></span>
			<h1 style="margin: 0;"><?php echo esc_html( annam_field( $page_id, 'lienhe_02', 'Liên hệ hợp tác' ) ); ?></h1>
		</div>
	</div>
</div>

<!-- 2. Contact Coordinates and Form Section -->
<section class="section-padding" style="background-color: var(--bg-main);">
	<div class="container">
		<div class="grid-2">
			<!-- Left column: Coordinates -->
			<div class="fade-up contact-details">
				<div>
					<span class="eyebrow"><?php echo esc_html( annam_field( $page_id, 'lienhe_03', 'THÔNG TIN VPĐD' ) ); ?></span>
					<h2 style="font-family: var(--font-display); font-size: 2.3rem; text-transform: uppercase; margin-bottom: 25px;">
						<?php echo esc_html( annam_field( $page_id, 'lienhe_04', 'Văn phòng giao dịch chính' ) ); ?>
					</h2>
					<p style="color: var(--text-muted); font-size: 1.02rem; margin-bottom: 30px;">
						<?php echo esc_html( annam_field( $page_id, 'lienhe_05', 'Quý đối tác, chủ doanh nghiệp hoặc quỹ đầu tư có thể liên hệ trực tiếp hoặc gửi thư điện tử để đặt lịch thảo luận mật.' ) ); ?>
					</p>
				</div>

				<div class="contact-info-block">
					<div class="contact-info-icon">&#128205;</div>
					<div class="contact-info-text">
						<h4><?php echo esc_html( annam_field( $page_id, 'lienhe_06', 'Địa chỉ làm việc' ) ); ?></h4>
						<p><?php echo esc_html( annam_field( $page_id, 'lienhe_07', 'Tầng 18, Toà nhà Bitexco Office, Quận 1, TP. Hồ Chí Minh, Việt Nam' ) ); ?></p>
					</div>
				</div>

				<div class="contact-info-block">
					<div class="contact-info-icon">&#128222;</div>
					<div class="contact-info-text">
						<h4><?php echo esc_html( annam_field( $page_id, 'lienhe_08', 'Số điện thoại' ) ); ?></h4>
						<p><a href="tel:+842838210000">+84 28 3821 0000</a></p>
					</div>
				</div>

				<div class="contact-info-block">
					<div class="contact-info-icon">&#9993;</div>
					<div class="contact-info-text">
						<h4><?php echo esc_html( annam_field( $page_id, 'lienhe_09', 'Hộp thư hỗ trợ' ) ); ?></h4>
						<p><a href="mailto:info@annampartners.vn">info@annampartners.vn</a></p>
					</div>
				</div>
			</div>

			<!-- Right column: CF7 Form wrap -->
			<div class="fade-up contact-form-container">
				<span class="eyebrow" style="margin-bottom: 8px;"><?php echo esc_html( annam_field( $page_id, 'lienhe_10', 'THÔNG TIN BẤT ĐỘNG SẢN & VỐN' ) ); ?></span>
				<h3 style="font-family: var(--font-display); font-size: 1.85rem; text-transform: uppercase; margin-bottom: 25px; color: var(--text-main);">
					<?php echo esc_html( annam_field( $page_id, 'lienhe_11', 'Gửi thông điệp tư vấn' ) ); ?>
				</h3>

				<?php
				// Contact Form 7 execution
				$cf7_shortcode = '[contact-form-7 id="contact-form" title="Contact form 1"]';
				if ( shortcode_exists( 'contact-form-7' ) ) {
					echo do_shortcode( $cf7_shortcode );
				} else {
					// Fallback mockup form styled identically with CF7 inputs
					?>
					<form action="#" method="post" class="wpcf7-form">
						<span class="wpcf7-form-control-wrap">
							<input type="text" name="your-name" placeholder="<?php echo esc_attr( annam_field( $page_id, 'lienhe_12', 'Họ và tên của quý vị' ) ); ?>" required style="border-radius: 0;" />
						</span>
						<span class="wpcf7-form-control-wrap">
							<input type="email" name="your-email" placeholder="<?php echo esc_attr( annam_field( $page_id, 'lienhe_13', 'Địa chỉ Email liên hệ' ) ); ?>" required style="border-radius: 0;" />
						</span>
						<span class="wpcf7-form-control-wrap">
							<input type="text" name="your-subject" placeholder="<?php echo esc_attr( annam_field( $page_id, 'lienhe_14', 'Chủ đề giao dịch dự kiến' ) ); ?>" style="border-radius: 0;" />
						</span>
						<span class="wpcf7-form-control-wrap">
							<textarea name="your-message" rows="5" placeholder="<?php echo esc_attr( annam_field( $page_id, 'lienhe_15', 'Nội dung chi tiết hoặc đề xuất lịch hẹn thảo luận...' ) ); ?>" required style="border-radius: 0; resize: vertical;"></textarea>
						</span>
						<input type="submit" value="<?php echo esc_attr( annam_field( $page_id, 'lienhe_16', 'Gửi thư điện tử' ) ); ?>" style="border-radius: 0;" />
					</form>
					<?php
				}
				?>
			</div>
		</div>

		<!-- 3. Google Map Iframe (Class styles handle luxury theme-responsive tinting) -->
		<div class="fade-up map-wrapper" style="border: 1px solid var(--border-color); border-radius: 4px; overflow: hidden; box-shadow: var(--card-shadow);">
			<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.520114757303!2d106.70221371533405!3d10.771694792324317!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752f40a6b7d519%3A0xed484f23b202fe55!2sBitexco%20Financial%20Tower!5e0!3m2!1sen!2svn" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
		</div>
	</div>
</section>

<?php
get_footer();
